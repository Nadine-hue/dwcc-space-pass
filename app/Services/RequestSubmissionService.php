<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\DocumentVersion;
use App\Models\IdempotencyKey;
use App\Models\Request as SpaceRequest;
use App\Models\RequestDocument;
use App\Models\RequestEvent;
use App\Models\Role;
use App\Models\User;
use App\Support\ReservationEditContext;
use App\Support\ReservationTimePolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class RequestSubmissionService
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly ReservationLockCoordinator $locks,
        private readonly RequestWorkflowService $workflow,
        private readonly ReservationTimePolicy $timePolicy,
        private readonly RequestDocumentService $documents,
        private readonly RequestApprovalService $approvals,
        private readonly RequestLifecycleNotificationService $lifecycleNotifications,
        private readonly RequestReferenceSequenceService $references,
    ) {}

    /** Caller may include draft and document writes in the same outer transaction. */
    public function submit(User $actor, SpaceRequest $request, string $key, string $fingerprint): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $key, $fingerprint): SpaceRequest {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $currentActor = User::query()->with(['role', 'department'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $existing = IdempotencyKey::query()->where('actor_id', $currentActor->id)->where('key', $key)->lockForUpdate()->first();
            if ($existing) {
                if ($existing->action !== 'request.submit' || $existing->request_hash !== $fingerprint
                    || (int) $existing->request_id !== (int) $record->id) {
                    $this->invalid('request', 'This submission key was already used for different request details.');
                }
                if ($record->status === 'Pending Approval') {
                    return $record;
                }
                $this->invalid('request', 'This submission has already been processed.');
            }
            if (! $currentActor->active || ! $currentActor->hasVerifiedEmail()
                || ! in_array($currentActor->role?->code, ['student', 'adviser', 'dean'], true)
                || $currentActor->hasUnresolvedConditionIssue()
                || $record->status !== 'Draft' || $record->parent_request_id !== null
                || (int) $record->requester_id !== (int) $currentActor->id
                || (int) $record->department_id !== (int) $currentActor->department_id
                || $record->requester_role_snapshot !== $currentActor->role?->code
                || $record->approvals()->where('workflow_round', $record->workflow_round)->exists()
                || $record->approvalActions()->where('workflow_round', $record->workflow_round)->exists()) {
                abort(403);
            }
            if (! in_array($record->type, ['Facility', 'Equipment', 'Service'], true)) {
                abort(403);
            }
            if (blank($record->title)) {
                $this->invalid('title', 'Enter an activity or request title.');
            }
            if (! $record->starts_at || ! $record->ends_at) {
                $this->invalid('starts_at', 'Enter both reservation dates and times.');
            }
            $errors = $this->timePolicy->errors($record->starts_at, $record->ends_at, $record->type);
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            $child = $record->type === 'Facility' ? SpaceRequest::query()->where('parent_request_id', $record->id)->lockForUpdate()->first() : null;
            if ($child && ($child->type !== 'Equipment' || $child->status !== 'Draft'
                || (int) $child->requester_id !== (int) $currentActor->id
                || (int) $child->department_id !== (int) $record->department_id
                || $child->approvals()->where('workflow_round', $child->workflow_round)->exists()
                || $child->approvalActions()->where('workflow_round', $child->workflow_round)->exists())) {
                $this->invalid('request', 'Linked equipment has inconsistent history.');
            }
            if ($record->type === 'Facility' && $record->items()->exists()) {
                $this->invalid('request', 'Facility equipment allocations must be linked to the equipment request.');
            }
            $items = $record->type === 'Facility' ? ($child?->items()->get() ?? collect()) : $record->items()->get();
            if ($record->type === 'Equipment' && $items->isEmpty()) {
                $this->invalid('items', 'Select at least one equipment item.');
            }
            if ($record->type === 'Service' && ($items->isNotEmpty() || ! $record->service_resource_id)) {
                $this->invalid('service_resource_id', 'Select one technical service and do not attach equipment.');
            }
            if ($child && $items->isEmpty()) {
                $child = null;
            }
            $record->public_reference = $this->references->assign($record, $child !== null);
            $record->save();

            $selectedFacilities = $record->type === 'Facility' ? $record->selectedFacilities() : collect();
            $resourceIds = $items->pluck('resource_id')->all();
            if ($record->type === 'Facility') {
                if ($selectedFacilities->isEmpty() || ! $record->facility_resource_id
                    || ! $selectedFacilities->contains('id', (int) $record->facility_resource_id)
                    || ! in_array($record->classification, ['Academic', 'NonAcademic'], true)) {
                    $this->invalid('facility_resource_id', 'Select at least one facility and a classification.');
                }
                $resourceIds = array_merge($resourceIds, $selectedFacilities->pluck('id')->all());
                $loi = $record->documents()->where('kind', 'loi')->with('currentVersion.attachments')->first();
                if (! $loi || ! $this->documents->currentAttachment($record, $loi)) {
                    $this->invalid('loi', 'Upload a valid Letter of Intent. The saved file may be missing or changed.');
                }
                $floorPlan = $record->documents()->where('kind', 'floor_plan')->with('currentVersion.attachments')->first();
                if ($floorPlan && ! $this->documents->currentAttachment($record, $floorPlan)) {
                    $this->invalid('floor_plan', 'The saved floor plan is missing or changed. Replace it before submitting.');
                }
                if ($child && ($child->starts_at?->toDateTimeString() !== $record->starts_at?->toDateTimeString()
                    || $child->ends_at?->toDateTimeString() !== $record->ends_at?->toDateTimeString())) {
                    $this->invalid('items', 'Linked equipment dates must match the facility request.');
                }
            }
            if ($record->type === 'Service') {
                $resourceIds[] = $record->service_resource_id;
            }
            $resources = $this->locks->lockResources($resourceIds);
            $context = ReservationEditContext::authorize($currentActor, $record);
            if ($record->type === 'Facility') {
                foreach ($selectedFacilities as $facilityRecord) {
                    $facility = $resources->get((int) $facilityRecord->id);
                    if (! $facility || $facility->kind !== 'Facility' || ! $facility->active || ! $facility->office?->active) {
                        $this->invalid('facility_resource_id', 'A selected facility is unavailable.');
                    }
                    $availability = $this->availability->facility($facility, $record->starts_at, $record->ends_at, $context);
                    if (! $availability->available) {
                        $this->invalid('facility_resource_id', $availability->conflicts[0]->message);
                    }
                }
            }
            if ($record->type === 'Service') {
                $service = $resources->get((int) $record->service_resource_id);
                if (! $service || $service->kind !== 'Service' || ! $service->active || ! $service->office?->active) {
                    $this->invalid('service_resource_id', 'The selected technical service is unavailable.');
                }
                $availability = $this->availability->service($service, $record->starts_at, $record->ends_at, $context);
                if (! $availability->available) {
                    $this->invalid('service_resource_id', $availability->conflicts[0]->message);
                }
            }
            foreach ($items as $item) {
                $resource = $resources->get((int) $item->resource_id);
                if (! $resource || $resource->kind !== 'Equipment' || ! $resource->active || ! $resource->office?->active || $item->requested_quantity < 1) {
                    $this->invalid('items', 'A selected equipment item is unavailable.');
                }
                $allowFacilityRestricted = $record->type === 'Facility'
                    && $selectedFacilities->contains('id', (int) $resource->facility_resource_id);
                if ($resource->borrow_mode === 'facility_only' && ! $allowFacilityRestricted) {
                    $this->invalid('items', 'Facility-only equipment must be requested with its assigned facility.');
                }
                $available = $this->availability->equipment($resource, $record->starts_at, $record->ends_at, $context, [], $allowFacilityRestricted);
                if (! $available->reservable || $item->requested_quantity > $available->available) {
                    $this->invalid('items', $available->conflicts[0]->message ?? 'The requested equipment quantity is unavailable.');
                }
            }
            $record->load(['facilityResource.office.managerRole', 'facilities.office.managerRole', 'requester.role', 'serviceResource.office.managerRole', 'items.resource.office.managerRole', 'linkedChild.items.resource.office.managerRole']);
            $route = $this->workflow->route($record);
            $mainSnapshot = [
                'reference' => $record->public_reference, 'type' => $record->type,
                'requester_id' => $record->requester_id, 'department_id' => $record->department_id,
                'title' => $record->title, 'classification' => $record->classification,
                'purpose' => $record->purpose, 'location' => $record->location,
                'facility_resource_id' => $record->facility_resource_id,
                'facility_resource_ids' => $selectedFacilities->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
                'starts_at' => $record->starts_at?->toIso8601String(), 'ends_at' => $record->ends_at?->toIso8601String(),
                'items' => $record->type === 'Equipment' ? $items->map(fn ($item) => ['resource_id' => $item->resource_id, 'quantity' => $item->requested_quantity])->all() : [],
            ];
            if ($record->type === 'Service') {
                $mainSnapshot['service_resource_id'] = $record->service_resource_id;
                $mainSnapshot = collect($mainSnapshot)->only([
                    'reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                    'purpose', 'location', 'facility_resource_id', 'service_resource_id', 'starts_at', 'ends_at', 'items',
                ])->all();
            }
            $mainVersion = $this->snapshot($record, 'main', $mainSnapshot, $currentActor);
            $linkedVersion = null;
            if ($child) {
                $linkedVersion = $this->snapshot($child, 'linked_equipment', [
                    'parent_request_id' => $record->id, 'parent_reference' => $record->public_reference,
                    'loi_document_id' => $loi->id,
                    'starts_at' => $child->starts_at?->toIso8601String(), 'ends_at' => $child->ends_at?->toIso8601String(),
                    'items' => $items->map(fn ($item) => ['resource_id' => $item->resource_id, 'quantity' => $item->requested_quantity])->all(),
                ], $currentActor);
                $loi->update(['shared_group_key' => 'facility-'.$record->id]);
            }
            if ($record->type === 'Facility' && $currentActor->role?->code === 'adviser') {
                $this->approvals->selfEndorse($currentActor, $record, array_values(array_filter([$mainVersion, $linkedVersion])));
            }
            $now = now();
            $record->forceFill(['status' => 'Pending Approval', 'workflow_status' => 'Pending', 'submitted_at' => $now,
                'requester_action_due_at' => null,
                'optimistic_version' => $record->optimistic_version + 1])->save();
            if ($child) {
                $child->forceFill(['status' => 'Pending Approval', 'workflow_status' => 'Pending', 'submitted_at' => $now,
                    'requester_action_due_at' => null,
                    'optimistic_version' => $child->optimistic_version + 1])->save();
            }
            $this->storeRouteSteps($record, $route);
            RequestEvent::create(['request_id' => $record->id, 'actor_id' => $currentActor->id,
                'event_type' => 'request.submitted', 'from_status' => 'Draft', 'to_status' => 'Pending Approval',
                'details' => ['workflow_round' => $record->workflow_round, 'current_stage' => $route[0]['key'],
                    'route' => $route, 'linked_request_id' => $child?->id,
                    'main_document_sha256' => $mainVersion->content_sha256,
                    'linked_document_sha256' => $linkedVersion?->content_sha256,
                    'loi_sha256' => $record->type === 'Facility' ? $loi->currentVersion->content_sha256 : null],
                'occurred_at' => $now]);
            RequestEvent::create(['request_id' => $record->id, 'actor_id' => $currentActor->id,
                'event_type' => 'workflow.initialized',
                'details' => ['workflow_round' => $record->workflow_round, 'current_stage' => $route[0]['key'], 'route' => $route],
                'occurred_at' => $now]);
            RequestEvent::create(['request_id' => $record->id, 'actor_id' => $currentActor->id,
                'event_type' => 'request.status_changed', 'from_status' => 'Draft', 'to_status' => 'Pending Approval',
                'details' => ['reason' => 'initial_submission'], 'occurred_at' => $now]);
            if ($child) {
                RequestEvent::create(['request_id' => $child->id, 'actor_id' => $currentActor->id,
                    'event_type' => 'request.status_changed', 'from_status' => 'Draft', 'to_status' => 'Pending Approval',
                    'details' => ['reason' => 'parent_submission', 'parent_request_id' => $record->id], 'occurred_at' => $now]);
            }
            AuditEvent::create(['actor_id' => $currentActor->id, 'actor_role_snapshot' => $currentActor->role?->code,
                'actor_department_snapshot' => $currentActor->department?->code, 'action' => 'request.submitted',
                'auditable_type' => SpaceRequest::class, 'auditable_id' => $record->id, 'outcome' => 'success',
                'details' => ['reference' => $record->public_reference, 'route' => $route, 'linked_request_id' => $child?->id,
                    'main_document_sha256' => $mainVersion->content_sha256,
                    'linked_document_sha256' => $linkedVersion?->content_sha256],
                'correlation_id' => (string) Str::uuid(), 'occurred_at' => $now]);
            IdempotencyKey::create(['actor_id' => $currentActor->id, 'key' => $key, 'action' => 'request.submit',
                'request_id' => $record->id, 'request_hash' => $fingerprint,
                'response_snapshot' => ['request_id' => $record->id], 'created_at' => $now]);
            $submitted = $record->fresh();
            $stage = $this->approvals->currentStage($submitted);
            if ($stage) {
                $submitted->approvalRouteSteps()
                    ->where('workflow_round', $submitted->workflow_round)
                    ->where('revision_number', $submitted->revision_number)
                    ->where('stage_key', $stage['key'])
                    ->where('status', 'Pending')
                    ->whereNull('activated_at')
                    ->update(['activated_at' => now()]);
            }
            if ($record->workflow_round > 1) {
                $this->lifecycleNotifications->revisedSubmission($submitted, $stage);
            } else {
                $this->lifecycleNotifications->submission($submitted, 'submitted:'.$submitted->workflow_round, $stage);
            }

            return $record->fresh();
        }, 3);
    }

    private function storeRouteSteps(SpaceRequest $request, array $route): void
    {
        foreach ($route as $stageIndex => $stage) {
            foreach ($stage['reviewers'] as $reviewer) {
                $role = Role::query()->where('code', $reviewer['role'])->firstOrFail();
                $request->approvalRouteSteps()->create([
                    'workflow_round' => $request->workflow_round,
                    'revision_number' => $request->revision_number,
                    'step_number' => $stageIndex + 1,
                    'stage_key' => $stage['key'],
                    'stage_mode' => $stage['mode'],
                    'role_id' => $role->id,
                    'assigned_user_id' => $reviewer['user_id'] ?? null,
                    'department_id' => $reviewer['department_id'] ?? null,
                    'office_id' => $reviewer['office_id'] ?? null,
                    'status' => 'Pending',
                    'activated_at' => $stageIndex === 0 ? now() : null,
                ]);
            }
        }
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }

    private function snapshot(SpaceRequest $request, string $kind, array $content, User $actor): DocumentVersion
    {
        $document = RequestDocument::query()->where('request_id', $request->id)->where('kind', $kind)->lockForUpdate()->first();
        if (! $document) {
            $document = RequestDocument::create(['request_id' => $request->id, 'kind' => $kind,
                'title' => $kind === 'main' ? $request->type.' Request Form' : 'Linked Equipment Request Form',
                'shared_group_key' => $request->parent_request_id ? 'facility-'.$request->parent_request_id : null]);
        }
        $previous = $document->currentVersion;
        $version = DocumentVersion::create(['document_id' => $document->id,
            'version_number' => (int) $document->versions()->max('version_number') + 1,
            'content_snapshot' => $content, 'content_sha256' => hash('sha256', json_encode($content, JSON_THROW_ON_ERROR)),
            'created_by' => $actor->id, 'created_at' => now()]);
        $document->update(['current_version_id' => $version->id]);
        if ($previous) {
            $previous->update(['superseded_at' => now()]);
        }

        return $version;
    }
}
