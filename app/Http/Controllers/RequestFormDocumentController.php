<?php

namespace App\Http\Controllers;

use App\Models\DocumentVersion;
use App\Models\Request as SpaceRequest;
use App\Models\RequestDocument;
use App\Models\Resource;
use App\Services\RequestApprovalService;
use App\Services\SignatureImageService;
use App\Support\RequestNavigationContext;
use Illuminate\Http\Request;

final class RequestFormDocumentController extends Controller
{
    public function show(Request $httpRequest, SpaceRequest $request, RequestDocument $document, DocumentVersion $version, RequestApprovalService $approvals, SignatureImageService $images)
    {
        abort_unless($httpRequest->user()->can('view', $request), 403);
        $linked = $request->linkedChild()->first();
        abort_unless(in_array((int) $document->request_id, array_filter([(int) $request->id, $linked?->id]), true), 404);
        abort_unless((int) $version->document_id === (int) $document->id, 404);
        abort_unless(in_array($document->kind, ['main', 'linked_equipment'], true), 404);

        $snapshot = $version->content_snapshot;
        abort_unless(is_array($snapshot) && $approvals->snapshotMatches($document->kind, $version), 404);

        $resourceIds = collect($snapshot['items'] ?? [])->pluck('resource_id')
            ->merge($snapshot['facility_resource_ids'] ?? [])
            ->push($snapshot['facility_resource_id'] ?? null)->filter()->unique()->all();
        $resources = Resource::query()->with('office')->whereIn('id', $resourceIds)->get()->keyBy('id');
        $evidence = $version->approvalDocuments()->with(['action', 'signatureVersion', 'documentVersion'])->orderBy('signed_at')->get()
            ->filter(fn ($record) => (int) $record->action?->request_id === (int) $request->id);
        abort_if($evidence->contains(fn ($record) => ! hash_equals(
            strtolower((string) $version->content_sha256), strtolower((string) $record->document_sha256)
        )), 404);
        abort_if($evidence->contains(fn ($record) => $record->signatureVersion
            && ((int) $record->signatureVersion->user_id !== (int) $record->signer_user_id
                || ! $images->validated($record->signatureVersion))), 404);

        $route = $approvals->route($request);
        $supportingDocuments = $request->documents()->where(function ($query): void {
            $query->whereIn('kind', ['loi', 'floor_plan'])->orWhere('kind', 'like', 'supporting_%');
        })
            ->with('currentVersion')->get();
        $fallback = (int) $request->requester_id === (int) $httpRequest->user()->id ? 'requests' : null;
        $navigationContext = RequestNavigationContext::resolve($httpRequest->user(), $httpRequest->query('from'), $fallback);

        return response()->view('requests.form-document', compact('request', 'document', 'version', 'snapshot', 'resources', 'evidence', 'route', 'supportingDocuments', 'navigationContext'))
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Content-Type-Options', 'nosniff');
    }
}
