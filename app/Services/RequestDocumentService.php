<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\AuditEvent;
use App\Models\DocumentVersion;
use App\Models\Request as SpaceRequest;
use App\Models\RequestDocument;
use App\Models\RequestEvent;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class RequestDocumentService
{
    private const HISTORICAL_TYPES = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
    private const MAX_UPLOAD_BYTES = 52428800;

    /** Must run in the same database transaction as draft/submission writes. */
    public function store(SpaceRequest $request, User $actor, string $kind, UploadedFile $file, array &$newPaths): RequestDocument
    {
        $allowedKind = ($request->type === 'Facility' && in_array($kind, ['loi', 'floor_plan'], true))
            || ($request->type === 'Equipment' && $kind === 'loi');
        $allowedKind = $allowedKind || $this->isSupportingKind($kind);
        if (! $allowedKind || $request->parent_request_id !== null
            || (int) $request->requester_id !== (int) $actor->id || $request->status !== 'Draft') {
            abort(403);
        }
        if (! $file->isValid() || $file->getSize() < 1 || $file->getSize() > self::MAX_UPLOAD_BYTES) $this->invalid($kind, 'Upload a valid PDF no larger than 50 MB.');
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getRealPath());
        if ($extension !== 'pdf' || $mime !== 'application/pdf') $this->invalid($kind, 'Use a valid PDF file.');
        $content = file_get_contents($file->getRealPath());
        if (! str_starts_with($content ?: '', '%PDF-') || ! str_contains(substr($content ?: '', -1024), '%%EOF')) {
            $this->invalid($kind, 'The PDF file is incomplete or malformed.');
        }
        $hash = hash_file('sha256', $file->getRealPath());
        if (! is_string($hash)) $this->invalid($kind, 'The uploaded file could not be checked.');

        $document = RequestDocument::query()->where('request_id', $request->id)->where('kind', $kind)->lockForUpdate()->first();
        if (! $document) {
            $document = RequestDocument::create(['request_id' => $request->id, 'kind' => $kind, 'title' => $this->titleFor($kind)]);
        }
        $previous = $document->currentVersion;
        $versionNumber = (int) $document->versions()->max('version_number') + 1;
        $path = 'request-documents/'.$request->id.'/'.Str::uuid().'.'.$extension;
        if (! Storage::disk('local')->putFileAs('request-documents/'.$request->id, $file, basename($path))) {
            $this->invalid($kind, 'The document could not be stored. Try again.');
        }
        $newPaths[] = $path;
        $version = DocumentVersion::create([
            'document_id' => $document->id, 'version_number' => $versionNumber,
            'storage_path' => $path, 'content_sha256' => $hash, 'created_by' => $actor->id, 'created_at' => now(),
        ]);
        Attachment::create([
            'document_version_id' => $version->id, 'uploaded_by' => $actor->id, 'disk' => 'local', 'path' => $path,
            'original_name' => Str::limit(preg_replace('/[\x00-\x1F\x7F]/', '', basename(str_replace('\\', '/', $file->getClientOriginalName()))), 255, ''),
            'detected_mime' => $mime, 'byte_size' => $file->getSize(), 'sha256' => $hash, 'created_at' => now(),
        ]);
        $document->update(['current_version_id' => $version->id]);
        if ($previous) $previous->update(['superseded_at' => now()]);
        RequestEvent::create(['request_id' => $request->id, 'actor_id' => $actor->id,
            'event_type' => $previous ? 'document.replaced' : 'document.uploaded',
            'details' => ['kind' => $kind, 'version' => $versionNumber, 'sha256' => $hash], 'occurred_at' => now()]);
        AuditEvent::create(['actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code, 'action' => $previous ? 'request_document.replaced' : 'request_document.uploaded',
            'auditable_type' => SpaceRequest::class, 'auditable_id' => $request->id, 'outcome' => 'success',
            'details' => ['kind' => $kind, 'version' => $versionNumber, 'sha256' => $hash],
            'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
        return $document;
    }

    public function ensureRequestForms(SpaceRequest $request): void
    {
        DB::transaction(function () use ($request): void {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $record->loadMissing(['facilities', 'items']);
            $child = $record->type === 'Facility'
                ? SpaceRequest::query()->where('parent_request_id', $record->id)->lockForUpdate()->first()
                : null;
            if ($child) $child->loadMissing('items');
            if ($child && $child->items->isEmpty()) $child = null;

            $loi = $record->documents()->where('kind', 'loi')->first();
            $main = $record->documents()->where('kind', 'main')->first();
            if (! $main || ! $main->currentVersion) {
                $snapshot = [
                    'reference' => $record->public_reference,
                    'type' => $record->type,
                    'requester_id' => (int) $record->requester_id,
                    'department_id' => (int) $record->department_id,
                    'title' => $record->title,
                    'classification' => $record->classification,
                    'purpose' => $record->purpose,
                    'location' => $record->location,
                    'facility_resource_id' => $record->facility_resource_id,
                    'starts_at' => $record->starts_at?->toIso8601String(),
                    'ends_at' => $record->ends_at?->toIso8601String(),
                    'items' => $record->type === 'Equipment'
                        ? $this->requestItems($record) : [],
                ];
                if ($record->type === 'Facility') {
                    $snapshot['facility_resource_ids'] = $record->selectedFacilities()
                        ->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                    $snapshot = collect($snapshot)->only([
                        'reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                        'purpose', 'location', 'facility_resource_id', 'facility_resource_ids',
                        'starts_at', 'ends_at', 'items',
                    ])->all();
                }
                if ($record->type === 'Service') {
                    $snapshot['service_resource_id'] = $record->service_resource_id;
                    $snapshot = collect($snapshot)->only([
                        'reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                        'purpose', 'location', 'facility_resource_id', 'service_resource_id',
                        'starts_at', 'ends_at', 'items',
                    ])->all();
                }
                $this->storeSnapshot($record, 'main', $snapshot, $record->requester_id);
            }

            if ($child && $loi) {
                $linked = $child->documents()->where('kind', 'linked_equipment')->first();
                if (! $linked || ! $linked->currentVersion) {
                    $this->storeSnapshot($child, 'linked_equipment', [
                        'parent_request_id' => (int) $record->id,
                        'parent_reference' => $record->public_reference,
                        'loi_document_id' => (int) $loi->id,
                        'starts_at' => $child->starts_at?->toIso8601String(),
                        'ends_at' => $child->ends_at?->toIso8601String(),
                        'items' => $this->requestItems($child),
                    ], $record->requester_id);
                }
            }
        }, 3);
    }

    private function requestItems(SpaceRequest $request): array
    {
        return $request->items()->orderBy('resource_id')->get()
            ->map(fn ($item) => ['resource_id' => (int) $item->resource_id,
                'quantity' => (int) $item->requested_quantity])->all();
    }

    private function storeSnapshot(SpaceRequest $request, string $kind, array $content, int $actorId): void
    {
        $document = RequestDocument::query()->where('request_id', $request->id)
            ->where('kind', $kind)->lockForUpdate()->first();
        $title = $kind === 'linked_equipment' ? 'Linked Equipment Request Form'
            : $request->type.' Request Form';
        if (! $document) {
            $document = RequestDocument::create([
                'request_id' => $request->id,
                'kind' => $kind,
                'title' => $title,
                'shared_group_key' => $request->parent_request_id ? 'facility-'.$request->parent_request_id : null,
            ]);
        }
        $previous = $document->currentVersion;
        $version = DocumentVersion::create([
            'document_id' => $document->id,
            'version_number' => (int) $document->versions()->max('version_number') + 1,
            'content_snapshot' => $content,
            'content_sha256' => hash('sha256', json_encode($content, JSON_THROW_ON_ERROR)),
            'created_by' => $actorId,
            'created_at' => now(),
        ]);
        $document->update(['title' => $title, 'current_version_id' => $version->id]);
        if ($previous) $previous->update(['superseded_at' => now()]);
    }

    public function cleanupNewFiles(array $paths): void
    {
        foreach ($paths as $path) Storage::disk('local')->delete($path);
    }

    /** Clear a draft's current document without deleting its historical evidence or private file. */
    public function removeCurrent(SpaceRequest $request, User $actor, int $documentId): void
    {
        if ($request->parent_request_id !== null || (int) $request->requester_id !== (int) $actor->id
            || $request->status !== 'Draft') abort(403);
        $document = RequestDocument::query()->whereKey($documentId)->where('request_id', $request->id)
            ->lockForUpdate()->firstOrFail();
        $allowedKind = ($request->type === 'Facility' && in_array($document->kind, ['loi', 'floor_plan'], true))
            || ($request->type === 'Equipment' && $document->kind === 'loi')
            || $this->isSupportingKind($document->kind);
        if (! $allowedKind) abort(403);
        $previous = $document->currentVersion;
        if (! $previous) return;
        $document->update(['current_version_id' => null]);
        $previous->update(['superseded_at' => now()]);
        RequestEvent::create(['request_id' => $request->id, 'actor_id' => $actor->id,
            'event_type' => 'document.removed',
            'details' => ['kind' => $document->kind, 'version' => $previous->version_number], 'occurred_at' => now()]);
        AuditEvent::create(['actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code, 'action' => 'request_document.removed',
            'auditable_type' => SpaceRequest::class, 'auditable_id' => $request->id, 'outcome' => 'success',
            'details' => ['kind' => $document->kind, 'version' => $previous->version_number],
            'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
    }

    /** Return the single private attachment only when its current version is intact. */
    public function currentAttachment(SpaceRequest $request, RequestDocument $document): ?Attachment
    {
        $allowedKind = ($request->type === 'Facility' && in_array($document->kind, ['loi', 'floor_plan'], true))
            || ($request->type === 'Equipment' && $document->kind === 'loi');
        $allowedKind = $allowedKind || $this->isSupportingKind($document->kind);
        if ((int) $document->request_id !== (int) $request->id
            || $request->parent_request_id !== null || ! $allowedKind) return null;
        $version = $document->currentVersion;
        if (! $version || (int) $version->document_id !== (int) $document->id
            || $version->storage_path === null || $version->content_snapshot !== null) return null;
        $attachments = $version->attachments;
        if ($attachments->count() !== 1) return null;
        $attachment = $attachments->first();
        $extension = strtolower(pathinfo((string) $attachment->path, PATHINFO_EXTENSION));
        if ($attachment->disk !== 'local' || $attachment->path !== $version->storage_path
            || ! preg_match('~^request-documents/'.preg_quote((string) $request->id, '~').'/[a-f0-9-]+\.(pdf|png|jpe?g)$~i', $attachment->path)
            || (self::HISTORICAL_TYPES[$extension] ?? null) !== $attachment->detected_mime
            || ! is_string($attachment->original_name) || $attachment->original_name === ''
            || preg_match('/[\x00-\x1F\x7F\/\\\\]/', $attachment->original_name)
            || $attachment->byte_size < 1 || $attachment->byte_size > self::MAX_UPLOAD_BYTES
            || ! preg_match('/^[a-f0-9]{64}$/i', (string) $attachment->sha256)
            || ! hash_equals((string) $version->content_sha256, (string) $attachment->sha256)) return null;
        try {
            $disk = Storage::disk('local');
            if (! $disk->exists($attachment->path) || $disk->size($attachment->path) !== (int) $attachment->byte_size) return null;
            $actual = hash_file('sha256', $disk->path($attachment->path));
            return is_string($actual) && hash_equals(strtolower($attachment->sha256), strtolower($actual)) ? $attachment : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }

    private function isSupportingKind(string $kind): bool
    {
        return str_starts_with($kind, 'supporting_') && preg_match('/^supporting_[a-f0-9-]{8,36}$/', $kind) === 1;
    }

    private function titleFor(string $kind): string
    {
        return match ($kind) {
            'loi' => 'Letter of Intent',
            'floor_plan' => 'Floor plan',
            default => 'Additional signed supporting document',
        };
    }
}
