<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\ApprovalAction;
use App\Models\ApprovalRouteStep;
use App\Models\DocumentVersion;
use App\Models\Request as SpaceRequest;
use App\Models\RequestApproval;
use App\Models\RequestItemDecision;
use App\Models\RequestDocument;
use App\Models\RequestEvent;
use App\Models\RequesterDecision;
use App\Models\RequesterDecisionCycle;
use App\Models\RequesterDecisionDocumentVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class RequesterDecisionService
{
    public function resolve(User $actor, SpaceRequest $request, string $decision, array $input): SpaceRequest
    {
        if (! in_array($decision, ['continue', 'cancel'], true)) abort(404);
        return DB::transaction(function () use ($actor, $request, $decision, $input): SpaceRequest {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $currentActor = User::query()->with(['role', 'department'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            if (! $currentActor->active || ! $currentActor->hasVerifiedEmail()
                || (int) $record->requester_id !== (int) $currentActor->id
                || $record->parent_request_id !== null
                || ! ($record->status === 'Awaiting Requester Decision'
                    || ($record->type === 'Equipment' && $record->status === 'Pending Approval'))) abort(403);
            $cycle = RequesterDecisionCycle::query()->where('request_id', $record->id)
                ->whereIn('status', $record->type === 'Equipment' && $record->status === 'Pending Approval'
                    ? ['Collecting', 'Awaiting'] : ['Awaiting'])->lockForUpdate()->latest('id')->first();
            if (! $cycle) $this->invalid('request', 'This requester decision has already been resolved.');
            if ((int) ($input['optimistic_version'] ?? -1) !== (int) $record->optimistic_version) {
                $this->invalid('request', 'This request changed. Reload it before deciding.');
            }
            $key = trim((string) ($input['idempotency_key'] ?? ''));
            if (! preg_match('/^[a-f0-9-]{36}$/i', $key)) $this->invalid('idempotency_key', 'Reload and try again.');
            if (RequesterDecision::query()->where('requester_id', $currentActor->id)->where('idempotency_key', $key)->exists()) {
                $this->invalid('request', 'This requester decision has already been processed.');
            }
            if (! is_string($input['password'] ?? null) || ! Hash::check($input['password'], $currentActor->password)) {
                $this->invalid('password', 'The current password is incorrect.');
            }
            if (! filter_var($input['confirmation'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                $this->invalid('confirmation', 'Confirm the selected requester decision.');
            }
            if ($decision === 'continue' && $record->type === 'Equipment') {
                return $this->continueStandalone($record, $currentActor, $cycle, $input);
            }
            $now = now();
            $toRound = null; $toRevision = null; $versions = [];
            if ($decision === 'continue') {
                if ($record->starts_at === null || ! now(config('reservations.timezone', config('app.timezone')))->lt($record->starts_at)) {
                    $this->invalid('request', 'Continue is unavailable once the reservation start time is reached.');
                }
                $this->assertNoCustody($record);
                $this->recheckAllocation($record);
                $record->revision_number++;
                $record->workflow_round++;
                $toRound = $record->workflow_round; $toRevision = $record->revision_number;
                $record->forceFill(['status' => 'Pending Approval', 'workflow_status' => 'Pending',
                    'requester_action_due_at' => null, 'optimistic_version' => $record->optimistic_version + 1])->save();
                $child = $record->linkedChild()->lockForUpdate()->first();
                if ($child) $child->forceFill(['status' => 'Pending Approval', 'workflow_status' => 'Pending',
                    'requester_action_due_at' => null, 'revision_number' => $record->revision_number,
                    'workflow_round' => $record->workflow_round, 'optimistic_version' => $child->optimistic_version + 1])->save();
                $versions = $this->createSnapshots($record, $child, $currentActor);
                $route = app(RequestWorkflowService::class)->route($record->fresh(['facilityResource.office', 'linkedChild.items.resource.office']));
                RequestEvent::create(['request_id' => $record->id, 'actor_id' => $currentActor->id,
                    'event_type' => 'workflow.initialized', 'details' => ['workflow_round' => $toRound,
                    'current_stage' => $route[0]['key'] ?? null, 'route' => $route], 'occurred_at' => $now]);
                RequestEvent::create(['request_id' => $record->id, 'actor_id' => $currentActor->id,
                    'event_type' => 'requester_decision.continued', 'from_status' => 'Awaiting Requester Decision',
                    'to_status' => 'Pending Approval', 'details' => ['cycle_id' => $cycle->id, 'workflow_round' => $toRound,
                    'revision_number' => $toRevision], 'occurred_at' => $now]);
                $this->storeRouteSteps($record, $route, $toRound, $toRevision);
            } else {
                $this->assertNoCustody($record);
                $record->forceFill(['status' => 'Cancelled', 'workflow_status' => 'Cancelled',
                    'requester_action_due_at' => null, 'cancellation_reason' => 'Cancelled by requester after linked equipment rejection.',
                    'cancelled_at' => $now, 'optimistic_version' => $record->optimistic_version + 1])->save();
                if ($child = $record->linkedChild()->lockForUpdate()->first()) $child->forceFill([
                    'status' => 'Cancelled', 'workflow_status' => 'Cancelled', 'requester_action_due_at' => null,
                    'cancellation_reason' => 'Parent request cancelled by requester.',
                    'cancelled_at' => $now, 'optimistic_version' => $child->optimistic_version + 1])->save();
                RequestEvent::create(['request_id' => $record->id, 'actor_id' => $currentActor->id,
                    'event_type' => 'requester_decision.cancelled', 'from_status' => 'Awaiting Requester Decision',
                    'to_status' => 'Cancelled', 'details' => ['cycle_id' => $cycle->id], 'occurred_at' => $now]);
            }
            $evidence = RequesterDecision::create(['cycle_id' => $cycle->id, 'request_id' => $record->id,
                'requester_id' => $currentActor->id, 'decision' => $decision === 'continue' ? 'Continue' : 'Cancel',
                'from_workflow_round' => $cycle->workflow_round, 'from_revision_number' => $cycle->revision_number,
                'to_workflow_round' => $toRound, 'to_revision_number' => $toRevision,
                'request_lock_version' => $input['optimistic_version'], 'idempotency_key' => $key,
                'confirmation_text_version' => 'phase8a-requester-v1',
                'confirmation_snapshot' => $decision === 'continue' ? 'Continue without rejected equipment.' : 'Cancel the entire reservation.',
                'reauthenticated_at' => $now, 'decided_at' => $now, 'created_at' => $now]);
            foreach ($versions as $kind => $version) RequesterDecisionDocumentVersion::create([
                'requester_decision_id' => $evidence->id, 'document_version_id' => $version->id, 'document_kind' => $kind,
            ]);
            $cycle->forceFill(['status' => 'Resolved', 'resolved_at' => $now])->save();
            AuditEvent::create(['actor_id' => $currentActor->id, 'actor_role_snapshot' => $currentActor->role?->code,
                'actor_department_snapshot' => $currentActor->department?->code, 'action' => 'requester_decision.'.strtolower($evidence->decision),
                'auditable_type' => SpaceRequest::class, 'auditable_id' => $record->id, 'outcome' => 'success',
                'details' => ['cycle_id' => $cycle->id, 'decision' => $evidence->decision, 'workflow_round' => $toRound,
                    'revision_number' => $toRevision], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => $now]);
            return $record->fresh();
        }, 3);
    }

    private function continueStandalone(SpaceRequest $record, User $actor,
        RequesterDecisionCycle $cycle, array $input): SpaceRequest
    {
        if ($cycle->status === 'Collecting') {
            $cycle->forceFill(['status' => 'Awaiting', 'awaiting_at' => now()])->save();
        }
        if ($record->starts_at === null || ! now(config('reservations.timezone', config('app.timezone')))->lt($record->starts_at)) {
            $this->invalid('request', 'Continue is unavailable once the reservation start time is reached.');
        }
        $this->assertNoCustody($record);
        $record->load(['items.resource.office.managerRole']);
        $oldItems = $record->items->where('fulfillment_status', 'Active');
        $oldSignatures = $oldItems->groupBy(fn ($item) => (int) $item->resource?->office_id)
            ->map(fn ($items) => $items->map(fn ($item) => [(int) $item->resource_id, (int) $item->requested_quantity])
                ->sortBy(fn ($row) => $row[0])->values()->all());
        $oldRound = $record->workflow_round;
        $oldRevision = $record->revision_number;
        $oldApprovals = RequestApproval::query()->with('actor.office')->where('request_id', $record->id)
            ->where('workflow_round', $oldRound)->where('revision_number', $oldRevision)
            ->where('stage_key', 'equipment_owners')->whereIn('decision', ['Approved', 'Items Reviewed'])->get();
        $rejectedOffices = $cycle->itemDecisions()->where('decision', 'Rejected')->pluck('office_id')->map(fn ($id) => (int) $id)->all();
        $protectedApprovedOffices = $oldApprovals->pluck('actor.office_id')->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => in_array($id, $rejectedOffices, true))->values()->all();
        $active = $record->items->where('fulfillment_status', 'Active');
        $removeIds = collect($input['remove_item_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values();
        if ($removeIds->contains(fn ($id) => ! $active->contains('id', $id))) {
            $this->invalid('remove_item_ids', 'Only active, unissued equipment may be removed.');
        }
        if ($active->whereIn('id', $removeIds)->contains(fn ($item) => in_array((int) $item->resource?->office_id, $protectedApprovedOffices, true))) {
            $this->invalid('remove_item_ids', 'Equipment already approved by an unaffected office cannot be removed in this decision.');
        }
        if ($removeIds->isNotEmpty()) {
            $action = ApprovalAction::create([
                'request_id' => $record->id, 'actor_id' => $actor->id, 'action_type' => 'requester_item_removal',
                'stage_key' => 'requester_decision', 'workflow_round' => $oldRound, 'revision_number' => $oldRevision,
                'consent_text_version' => 'phase8a-requester-v2',
                'consent_snapshot' => 'Requester removed pending equipment from the revised standalone reservation.',
                'reauthenticated_at' => now(), 'confirmed_at' => now(),
                'idempotency_key' => 'requester-removal-'.$record->id.'-'.$record->optimistic_version,
                'request_lock_version' => $record->optimistic_version, 'outcome' => 'success',
            ]);
            foreach ($active->whereIn('id', $removeIds) as $item) {
                $decision = RequestItemDecision::create([
                    'cycle_id' => $cycle->id, 'request_id' => $record->id, 'linked_request_id' => $record->id,
                    'request_item_id' => $item->id, 'approval_action_id' => $action->id,
                    'office_id' => $item->resource?->office_id, 'actor_id' => $actor->id, 'role_id' => $actor->role_id,
                    'stage_key' => 'requester_decision', 'workflow_round' => $oldRound,
                    'revision_number' => $oldRevision, 'decision' => 'Rejected',
                    'reason' => 'Removed by requester from the pending standalone equipment request.',
                    'decided_at' => now(), 'created_at' => now(),
                ]);
                $item->forceFill(['fulfillment_status' => 'Excluded', 'excluded_at' => now(),
                    'excluded_by_item_decision_id' => $decision->id])->save();
            }
        }
        if ($record->items()->where('fulfillment_status', 'Active')->count() === 0) {
            $this->invalid('remove_item_ids', 'A standalone request must retain at least one equipment item.');
        }

        $record->forceFill(['workflow_round' => $oldRound + 1, 'revision_number' => $oldRevision + 1,
            'status' => 'Pending Approval', 'workflow_status' => 'Pending', 'requester_action_due_at' => null,
            'optimistic_version' => $record->optimistic_version + 1])->save();
        $this->recheckStandaloneAllocation($record);
        $versions = $this->createSnapshots($record, null, $actor);
        $route = app(RequestWorkflowService::class)->route($record->fresh(['items.resource.office.managerRole']));
        RequestEvent::create(['request_id' => $record->id, 'actor_id' => $actor->id,
            'event_type' => 'workflow.initialized', 'details' => ['workflow_round' => $record->workflow_round,
            'current_stage' => $route[0]['key'] ?? null, 'route' => $route, 'standalone_equipment' => true], 'occurred_at' => now()]);
        $this->storeRouteSteps($record, $route, $record->workflow_round, $record->revision_number);

        $newItems = $record->items()->with('resource.office')->where('fulfillment_status', 'Active')->get();
        $newSignatures = $newItems->groupBy(fn ($item) => (int) $item->resource?->office_id)
            ->map(fn ($items) => $items->map(fn ($item) => [(int) $item->resource_id, (int) $item->requested_quantity])
                ->sortBy(fn ($row) => $row[0])->values()->all());
        $stage = collect($route)->firstWhere('key', 'equipment_owners');
        foreach ($oldApprovals as $approval) {
            $officeId = (int) $approval->actor?->office_id;
            $stillAssigned = collect($stage['reviewers'] ?? [])->contains(fn ($reviewer) => (int) ($reviewer['office_id'] ?? 0) === $officeId);
            if (! $stillAssigned || ($oldSignatures[$officeId] ?? null) !== ($newSignatures[$officeId] ?? null)) continue;
            $carry = ApprovalAction::create([
                'request_id' => $record->id, 'actor_id' => $approval->actor_id, 'action_type' => 'approval_rollover',
                'stage_key' => 'equipment_owners', 'workflow_round' => $record->workflow_round,
                'revision_number' => $record->revision_number, 'consent_text_version' => 'phase8a-rollover-v1',
                'consent_snapshot' => 'Unchanged managing-office approval carried forward after requester equipment removal.',
                'reauthenticated_at' => now(), 'confirmed_at' => now(),
                'request_lock_version' => $record->optimistic_version, 'outcome' => 'success',
            ]);
            RequestApproval::create(['request_id' => $record->id, 'approval_action_id' => $carry->id,
                'stage_key' => 'equipment_owners', 'workflow_round' => $record->workflow_round,
                'revision_number' => $record->revision_number, 'role_id' => $approval->role_id,
                'actor_id' => $approval->actor_id, 'decision' => 'Approved',
                'remarks' => 'Approval preserved because this office equipment scope was unchanged.', 'occurred_at' => now()]);
            ApprovalRouteStep::query()->where('request_id', $record->id)->where('workflow_round', $record->workflow_round)
                ->where('revision_number', $record->revision_number)->where('stage_key', 'equipment_owners')
                ->where('office_id', $officeId)->update(['status' => 'Approved', 'approval_action_id' => $carry->id,
                    'completed_at' => now(), 'activated_at' => now()]);
        }
        $next = app(RequestApprovalService::class)->currentStage($record->fresh());
        $status = $next ? 'Pending Approval' : 'Approved';
        $record->forceFill(['status' => $status, 'workflow_status' => $status === 'Approved' ? 'Booked' : 'Pending',
            'optimistic_version' => $record->optimistic_version + 1])->save();
        $evidence = RequesterDecision::create(['cycle_id' => $cycle->id, 'request_id' => $record->id,
            'requester_id' => $actor->id, 'decision' => 'Continue', 'from_workflow_round' => $oldRound,
            'from_revision_number' => $oldRevision, 'to_workflow_round' => $record->workflow_round,
            'to_revision_number' => $record->revision_number, 'request_lock_version' => $input['optimistic_version'],
            'idempotency_key' => $input['idempotency_key'], 'confirmation_text_version' => 'phase8a-requester-v2',
            'confirmation_snapshot' => 'Continue with the remaining standalone equipment.',
            'reauthenticated_at' => now(), 'decided_at' => now(), 'created_at' => now()]);
        foreach ($versions as $kind => $version) RequesterDecisionDocumentVersion::create([
            'requester_decision_id' => $evidence->id, 'document_version_id' => $version->id, 'document_kind' => $kind,
        ]);
        $cycle->forceFill(['status' => 'Resolved', 'resolved_at' => now()])->save();
        RequestEvent::create(['request_id' => $record->id, 'actor_id' => $actor->id,
            'event_type' => 'requester_decision.continued', 'from_status' => 'Awaiting Requester Decision',
            'to_status' => $status, 'details' => ['cycle_id' => $cycle->id, 'removed_item_ids' => $removeIds->all(),
            'workflow_round' => $record->workflow_round, 'revision_number' => $record->revision_number], 'occurred_at' => now()]);
        AuditEvent::create(['actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code, 'action' => 'requester_decision.continue',
            'auditable_type' => SpaceRequest::class, 'auditable_id' => $record->id, 'outcome' => 'success',
            'details' => ['cycle_id' => $cycle->id, 'removed_item_ids' => $removeIds->all()],
            'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
        return $record->fresh();
    }

    private function recheckStandaloneAllocation(SpaceRequest $record): void
    {
        $resources = app(ReservationLockCoordinator::class)->lockResources(
            $record->items()->where('fulfillment_status', 'Active')->pluck('resource_id')->all());
        foreach ($record->items()->where('fulfillment_status', 'Active')->with('resource')->get() as $item) {
            $resource = $resources->get((int) $item->resource_id);
            $result = app(AvailabilityService::class)->equipment($resource, $record->starts_at, $record->ends_at,
                \App\Support\ReservationEditContext::forLockedApproval($record));
            if (! $resource || ! $result->reservable || $result->available < $item->requested_quantity) {
                $this->invalid('request', 'Remaining equipment is no longer available.');
            }
        }
    }

    private function assertNoCustody(SpaceRequest $record): void
    {
        $ids = [$record->id, $record->linkedChild()->value('id')];
        if (DB::table('request_items')->whereIn('request_id', array_filter($ids))
            ->whereRaw('released_quantity - returned_quantity - lost_quantity > 0')->exists()) {
            $this->invalid('request', 'This decision is unavailable while equipment is still in custody.');
        }
    }

    private function recheckAllocation(SpaceRequest $record): void
    {
        $resources = app(ReservationLockCoordinator::class)->lockResources(array_merge(
            $record->selectedFacilities()->pluck('id')->all(),
            $record->linkedChild()->with('items')->first()?->items->pluck('resource_id')->all() ?? []));
        $facilities = $record->selectedFacilities();
        if ($facilities->isEmpty()) $this->invalid('request', 'No facility is selected for continuation.');
        foreach ($facilities as $facilityRecord) {
            $facility = $resources->get((int) $facilityRecord->id);
            if (! $facility || ! app(AvailabilityService::class)->facility($facility, $record->starts_at, $record->ends_at,
                \App\Support\ReservationEditContext::forLockedApproval($record))->available) {
                $this->invalid('request', 'A selected facility is no longer available for continuation.');
            }
        }
        $child = $record->linkedChild()->with('items.resource')->first();
        foreach ($child?->items->where('fulfillment_status', 'Active') ?? [] as $item) {
            $result = app(AvailabilityService::class)->equipment($resources->get((int) $item->resource_id), $record->starts_at, $record->ends_at,
                \App\Support\ReservationEditContext::forLockedApproval($record));
            if (! $result->reservable || $result->available < $item->requested_quantity) $this->invalid('request', 'Remaining equipment is no longer available.');
        }
    }

    private function createSnapshots(SpaceRequest $record, ?SpaceRequest $child, User $actor): array
    {
        $mainItems = $record->type === 'Equipment'
            ? $record->items()->where('fulfillment_status', 'Active')->orderBy('resource_id')->get()->map(fn ($item) => [
                'resource_id' => (int) $item->resource_id, 'quantity' => (int) $item->requested_quantity])->all()
            : [];
        $snapshots = ['main' => ['reference' => $record->public_reference, 'type' => $record->type,
            'requester_id' => $record->requester_id, 'department_id' => $record->department_id, 'title' => $record->title,
            'classification' => $record->classification, 'purpose' => $record->purpose, 'location' => $record->location,
            'facility_resource_id' => $record->facility_resource_id,
            'facility_resource_ids' => $record->selectedFacilities()->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
            'starts_at' => $record->starts_at?->toIso8601String(),
            'ends_at' => $record->ends_at?->toIso8601String(), 'items' => $mainItems]];
        if ($child) $snapshots['linked_equipment'] = ['parent_request_id' => $record->id, 'parent_reference' => $record->public_reference,
            'loi_document_id' => $record->documents()->where('kind', 'loi')->value('id'), 'starts_at' => $child->starts_at?->toIso8601String(),
            'ends_at' => $child->ends_at?->toIso8601String(), 'items' => $child->items()->where('fulfillment_status', 'Active')->orderBy('resource_id')->get()->map(fn ($item) => [
                'resource_id' => (int) $item->resource_id, 'quantity' => (int) $item->requested_quantity])->all()];
        $result = [];
        foreach ($snapshots as $kind => $content) {
            $document = RequestDocument::query()->where('request_id', ($kind === 'linked_equipment' ? $child : $record)->id)->where('kind', $kind)->lockForUpdate()->first();
            if (! $document) continue;
            $previous = $document->currentVersion;
            $version = DocumentVersion::create(['document_id' => $document->id, 'version_number' => (int) $document->versions()->max('version_number') + 1,
                'content_snapshot' => $content, 'content_sha256' => hash('sha256', json_encode($content, JSON_THROW_ON_ERROR)),
                'created_by' => $actor->id, 'created_at' => now()]);
            $document->update(['current_version_id' => $version->id]);
            if ($previous) $previous->update(['superseded_at' => now()]);
            $result[$kind] = $version;
        }
        return $result;
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }

    private function storeRouteSteps(SpaceRequest $record, array $route, int $workflowRound, int $revisionNumber): void
    {
        foreach ($route as $stageIndex => $stage) {
            foreach ($stage['reviewers'] as $reviewer) {
                $role = \App\Models\Role::query()->where('code', $reviewer['role'])->firstOrFail();
                $record->approvalRouteSteps()->create([
                    'workflow_round' => $workflowRound,
                    'revision_number' => $revisionNumber,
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
}
