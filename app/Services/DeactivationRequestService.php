<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\AuditEvent;
use App\Models\DeactivationRequest;
use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\Role;
use App\Models\User;
use App\Support\NotificationDestination;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class DeactivationRequestService
{
    public function __construct(private readonly AccountManagementService $accounts) {}

    public function submit(User $actor, string $reason, UploadedFile $proof): DeactivationRequest
    {
        $this->validateProof($proof);
        $extension = strtolower($proof->getClientOriginalExtension());
        $path = 'deactivation-proofs/'.$actor->id.'/'.Str::uuid().'.'.$extension;
        if (! Storage::disk('local')->putFileAs(dirname($path), $proof, basename($path))) {
            $this->invalid('proof', 'The proof file could not be stored. Try again.');
        }

        try {
            return DB::transaction(function () use ($actor, $reason, $proof, $path): DeactivationRequest {
                $user = User::query()->whereKey($actor->id)->lockForUpdate()->firstOrFail();
                if (! $user->active || ! $user->hasVerifiedEmail()
                    || $user->role?->code === 'system_administrator') {
                    abort(403);
                }
                if ($user->deactivationRequests()->whereIn('status', ['Pending', 'Approved'])->exists()) {
                    $this->invalid('deactivation', 'You already have a deactivation request awaiting completion.');
                }
                $hash = hash_file('sha256', Storage::disk('local')->path($path));
                if (! is_string($hash)) {
                    $this->invalid('proof', 'The proof file could not be verified.');
                }
                $mime = (new \finfo(FILEINFO_MIME_TYPE))->file(Storage::disk('local')->path($path));
                if (! in_array($mime, ['application/pdf', 'image/png', 'image/jpeg'], true)) {
                    $this->invalid('proof', 'Upload a valid PDF, PNG, or JPEG proof file.');
                }

                $attachment = Attachment::create([
                    'document_version_id' => null,
                    'uploaded_by' => $user->id,
                    'disk' => 'local',
                    'path' => $path,
                    'original_name' => Str::limit(
                        preg_replace('/[\x00-\x1F\x7F]/', '', basename(str_replace('\\', '/', $proof->getClientOriginalName()))),
                        255,
                        '',
                    ),
                    'detected_mime' => $mime,
                    'byte_size' => $proof->getSize(),
                    'sha256' => $hash,
                    'created_at' => now(),
                ]);
                $request = DeactivationRequest::create([
                    'user_id' => $user->id,
                    'proof_attachment_id' => $attachment->id,
                    'reason' => trim($reason),
                    'status' => 'Pending',
                ]);

                $adminRole = Role::query()->where('code', 'system_administrator')->firstOrFail();
                foreach ($adminRole->users()->where('active', true)->whereNotNull('email_verified_at')->get() as $admin) {
                    Notification::create([
                        'id' => (string) Str::uuid(),
                        'type' => 'deactivation_request',
                        'notifiable_type' => User::class,
                        'notifiable_id' => $admin->id,
                        'delivery_channel' => 'database',
                        'delivery_status' => 'created',
                        'data' => [
                            'title' => 'Account deactivation request',
                            'text' => 'A user submitted a deactivation request for review.',
                            'url' => NotificationDestination::relativeRoute('admin.deactivation-requests.index'),
                        ],
                    ]);
                }

                $this->audit($user, $request, 'account.deactivation_requested');

                return $request->load('proofAttachment');
            }, 3);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
    }

    public function reject(User $actor, DeactivationRequest $request, string $notes, string $password): DeactivationRequest
    {
        return DB::transaction(function () use ($actor, $request, $notes, $password) {
            $admin = $this->admin($actor, $password);
            $record = DeactivationRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            if ($record->status !== 'Pending') {
                $this->invalid('deactivation', 'This request is no longer awaiting review.');
            }
            $record->forceFill([
                'status' => 'Rejected',
                'reviewed_by' => $admin->id,
                'review_notes' => trim($notes),
                'reviewed_at' => now(),
            ])->save();
            $this->audit($admin, $record, 'account.deactivation_rejected');

            return $record->fresh();
        }, 3);
    }

    public function approve(User $actor, DeactivationRequest $request, string $notes, string $password): DeactivationRequest
    {
        $admin = $this->admin($actor, $password);
        $record = DB::transaction(function () use ($admin, $request, $notes) {
            $locked = DeactivationRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === 'Pending') {
                $locked->forceFill([
                    'status' => 'Approved',
                    'reviewed_by' => $admin->id,
                    'review_notes' => trim($notes),
                    'reviewed_at' => now(),
                ])->save();
                $this->audit($admin, $locked, 'account.deactivation_approved');
            } elseif ($locked->status !== 'Approved') {
                $this->invalid('deactivation', 'This request is not awaiting approval.');
            }

            return $locked->fresh(['user']);
        }, 3);

        if (! $record->history_sent_at) {
            $history = $this->bookingHistory($record->user);
            Mail::raw($history, function ($message) use ($record): void {
                $message->to($record->user->email, $record->user->name)
                    ->subject('Copy of your Space Pass reservation history');
            });

            DB::transaction(function () use ($record, $admin): void {
                $locked = DeactivationRequest::query()->whereKey($record->id)->lockForUpdate()->firstOrFail();
                if (! $locked->history_sent_at) {
                    $locked->forceFill(['history_sent_at' => now()])->save();
                    $this->audit($admin, $locked, 'account.booking_history_emailed');
                }
            }, 3);
        }

        $this->accounts->setActive($record->user, false, $admin);
        DB::table('sessions')->where('user_id', $record->user_id)->delete();

        return DB::transaction(function () use ($record, $admin) {
            $locked = DeactivationRequest::query()->whereKey($record->id)->lockForUpdate()->firstOrFail();
            $locked->forceFill([
                'status' => 'Completed',
                'reviewed_by' => $admin->id,
                'deactivated_at' => now(),
            ])->save();
            $this->audit($admin, $locked, 'account.deactivation_completed');

            return $locked->fresh();
        }, 3);
    }

    public function proof(DeactivationRequest $request): Attachment
    {
        $attachment = $request->proofAttachment;
        if (! $attachment || $attachment->disk !== 'local'
            || ! preg_match('~^deactivation-proofs/'.$request->user_id.'/[a-f0-9-]+\.(pdf|png|jpe?g)$~i', $attachment->path)
            || ! in_array($attachment->detected_mime, ['application/pdf', 'image/png', 'image/jpeg'], true)
            || $attachment->byte_size < 1 || $attachment->byte_size > 2097152
            || ! Storage::disk('local')->exists($attachment->path)) {
            abort(404);
        }
        $actual = hash_file('sha256', Storage::disk('local')->path($attachment->path));
        if (! is_string($actual) || ! hash_equals(strtolower($attachment->sha256), strtolower($actual))) {
            abort(404);
        }

        return $attachment;
    }

    private function bookingHistory(User $user): string
    {
        $requests = SpaceRequest::query()->whereNull('parent_request_id')
            ->where('requester_id', $user->id)
            ->with(['facilityResource', 'items.resource', 'linkedChild.items.resource', 'events'])
            ->orderBy('starts_at')->get();
        $lines = [
            'Reservation history for '.$user->name,
            'Generated '.now()->format('Y-m-d H:i:s T'),
            '',
        ];

        foreach ($requests as $request) {
            $resourceNames = collect([$request->facilityResource?->name])
                ->merge($request->items->map(fn ($item) => $item->resource?->name))
                ->merge($request->linkedChild?->items->map(fn ($item) => $item->resource?->name) ?? collect())
                ->filter()->unique()->join(', ');
            $lines[] = $request->public_reference.' | '.$request->title.' | '.$request->type.' | '.$request->status;
            $lines[] = 'Schedule: '.($request->starts_at?->format('Y-m-d H:i') ?? 'Not set')
                .' to '.($request->ends_at?->format('Y-m-d H:i') ?? 'Not set');
            $lines[] = 'Resources: '.($resourceNames ?: 'Not specified');
            $lines[] = 'Purpose: '.$request->purpose;
            foreach ($request->events->sortBy('occurred_at') as $event) {
                $lines[] = '  '.$event->occurred_at?->format('Y-m-d H:i').' | '.$event->event_type
                    .($event->to_status ? ' | '.$event->to_status : '');
            }
            $lines[] = '';
        }

        return implode("\n", $lines);
    }

    private function admin(User $actor, string $password): User
    {
        $admin = User::query()->with('role')->whereKey($actor->id)->lockForUpdate()->firstOrFail();
        if (! $admin->active || ! $admin->hasVerifiedEmail() || $admin->role?->code !== 'system_administrator'
            || ! Hash::check($password, $admin->password)) {
            abort(403);
        }

        return $admin;
    }

    private function validateProof(UploadedFile $file): void
    {
        if (! $file->isValid() || $file->getSize() < 1 || $file->getSize() > 2097152) {
            $this->invalid('proof', 'Upload a valid screenshot or PDF no larger than 2 MiB.');
        }
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getRealPath());
        $allowed = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
        if (($allowed[$extension] ?? null) !== $mime) {
            $this->invalid('proof', 'The proof file extension and file contents do not match.');
        }
        if ($mime === 'application/pdf') {
            $content = file_get_contents($file->getRealPath());
            if (! str_starts_with($content ?: '', '%PDF-') || ! str_contains(substr($content ?: '', -1024), '%%EOF')) {
                $this->invalid('proof', 'The PDF file is incomplete or malformed.');
            }
        } elseif (@getimagesize($file->getRealPath()) === false) {
            $this->invalid('proof', 'The image file is incomplete or malformed.');
        }
    }

    private function audit(User $actor, DeactivationRequest $request, string $action): void
    {
        AuditEvent::create([
            'actor_id' => $actor->id,
            'actor_role_snapshot' => $actor->role?->code ?? 'system',
            'actor_department_snapshot' => $actor->department?->code,
            'action' => $action,
            'auditable_type' => DeactivationRequest::class,
            'auditable_id' => $request->id,
            'outcome' => 'success',
            'details' => ['deactivation_request_id' => $request->id, 'user_id' => $request->user_id],
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
