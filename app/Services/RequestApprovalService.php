<?php

namespace App\Services;

use App\Models\ApprovalAction;
use App\Models\ApprovalActionDocument;
use App\Models\ApprovalRouteStep;
use App\Models\AuditEvent;
use App\Models\DocumentVersion;
use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\RequestApproval;
use App\Models\RequesterDecisionCycle;
use App\Models\RequestEvent;
use App\Models\RequestItem;
use App\Models\RequestItemDecision;
use App\Models\User;
use App\Support\BusinessDayClock;
use App\Support\NotificationDestination;
use App\Support\ReservationEditContext;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Executes decisions against the immutable route saved at submission. */
final class RequestApprovalService
{
    public function __construct(
        private readonly ReservationLockCoordinator $locks,
        private readonly RequestDocumentService $documents,
        private readonly AvailabilityService $availability,
        private readonly SignatureImageService $signatureImages,
        private readonly RequestLifecycleNotificationService $lifecycleNotifications,
    ) {}

    /** Records the applicable adviser self-endorsement on signed facility submission. */
    public function selfEndorse(User $actor, SpaceRequest $request, array $versions): ApprovalAction
    {
        $action = $this->recordAction($request, $actor, 'adviser', 'self_endorse', [],
            'I endorse my own facility request for approval routing.', $versions);
        $this->recordApproval($request, $actor, 'adviser', $action, null, 'Self-endorsed');

        return $action;
    }

    public function route(SpaceRequest $request): array
    {
        $event = $request->events()->where('event_type', 'workflow.initialized')
            ->orderByDesc('id')->get()->first(fn (RequestEvent $event) => (int) ($event->details['workflow_round'] ?? 0) === (int) $request->workflow_round);
        $route = $event?->details['route'] ?? null;
        if (! is_array($route) || $route === []) {
            return [];
        }
        foreach ($route as $stage) {
            if (! is_array($stage) || ! is_string($stage['key'] ?? null)
                || ! in_array($stage['mode'] ?? null, ['sequential', 'parallel', 'alternative'], true)
                || ! is_array($stage['reviewers'] ?? null) || $stage['reviewers'] === []) {
                return [];
            }
        }

        return $route;
    }

    public function currentStage(SpaceRequest $request): ?array
    {
        foreach ($this->route($request) as $stage) {
            if (! $this->stageComplete($request, $stage)) {
                return $stage;
            }
        }

        return null;
    }

    public function canAct(User $actor, SpaceRequest $request): bool
    {
        if (! $actor->active || ! $actor->hasVerifiedEmail()
            || $request->parent_request_id !== null
            || ! in_array($request->status, ['Submitted', 'Pending Approval'], true)
            || $actor->role?->code === 'system_administrator'
            || ! $this->canViewReview($actor, $request)
            || ! $this->routeOwnershipMatches($request)) {
            return false;
        }
        $stage = $this->currentStage($request);
        if (! $stage) {
            return false;
        }

        return $this->eligibleReviewer($actor, $request, $stage);
    }

    /** Approval-module visibility: own, administrative, current-stage, or prior-review evidence. */
    public function canViewReview(User $actor, SpaceRequest $request): bool
    {
        $record = $request->parent ?: $request;
        if (! $actor->active || ! $actor->hasVerifiedEmail()) {
            return false;
        }
        if ($actor->role?->code === 'system_administrator') {
            return true;
        }
        if ((int) $record->requester_id === (int) $actor->id) {
            return true;
        }
        if ($record->approvalActions()->where('actor_id', $actor->id)->exists()
            || $record->approvals()->where('actor_id', $actor->id)->exists()) {
            return true;
        }
        if ($record->status === 'Rejected' && $this->routeOwnershipMatches($record)) {
            foreach ($this->route($record) as $stage) {
                if ($this->reviewerMatches($actor, $record, $stage)) {
                    return true;
                }
            }

            return false;
        }
        if (! in_array($record->status, ['Submitted', 'Pending Approval'], true)
            || ! $this->routeOwnershipMatches($record)) {
            return false;
        }
        $stage = $this->currentStage($record);

        return $stage !== null && $this->reviewerMatches($actor, $record, $stage);
    }

    /** Presentation helper; act() verifies these same IDs again under row locks. */
    public function signingDocuments(User $actor, SpaceRequest $request): array
    {
        if (! $this->canAct($actor, $request)) {
            return [];
        }
        $this->documents->ensureRequestForms($request);
        $request->unsetRelation('documents');
        $request->unsetRelation('linkedChild');
        $stage = $this->currentStage($request);
        $child = $request->type === 'Facility' && $request->linkedChild?->items()->exists()
            ? $request->linkedChild : null;
        $versions = $request->documents()->with('currentVersion.document')->get()
            ->pluck('currentVersion')->filter()->all();
        if ($child) {
            $versions = array_merge($versions, $child->documents()->with('currentVersion.document')
                ->get()->pluck('currentVersion')->filter()->all());
        }

        return $this->signedVersions($request, $actor, $stage, $versions, $child);
    }

    public function assignedLinkedItems(User $actor, SpaceRequest $request): Collection
    {
        if (! Schema::hasColumn('request_items', 'fulfillment_status')) {
            return collect();
        }
        if (! $this->canAct($actor, $request)) {
            return collect();
        }
        $stage = $this->currentStage($request);
        $officeReviewer = collect($stage['reviewers'] ?? [])->contains(fn (array $reviewer) => ($reviewer['role'] ?? null) === $actor->role?->code
            && (int) ($reviewer['office_id'] ?? 0) === (int) $actor->office_id);
        if (! $officeReviewer) {
            return collect();
        }
        $itemRequest = $request->linkedChild;
        if ($request->type === 'Equipment') {
            $itemRequest = $request;
        }

        return $itemRequest?->items()->with('resource.office')
            ->when(Schema::hasColumn('request_items', 'fulfillment_status'), fn ($query) => $query->where('fulfillment_status', 'Active'))
            ->whereHas('resource', fn ($query) => $query->where('office_id', $actor->office_id))->orderBy('id')->get() ?? collect();
    }

    /** Approve, reject, or request revision. The supplied version must be the displayed version. */
    public function act(User $actor, SpaceRequest $request, string $type, array $input): SpaceRequest
    {
        if (! in_array($type, ['approve', 'reject', 'revise'], true)) {
            abort(404);
        }

        return DB::transaction(function () use ($actor, $request, $type, $input): SpaceRequest {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $signer = User::query()->with(['role', 'department', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $child = $record->type === 'Facility'
                ? SpaceRequest::query()->where('parent_request_id', $record->id)->lockForUpdate()->first() : null;
            // An empty historical child is not part of the submitted allocation.
            if ($child && ! $child->items()->exists()) {
                $child = null;
            }
            if (! $this->canAct($signer, $record)) {
                abort(403);
            }
            $this->assertVersion($record, $input);
            $stage = $this->currentStage($record);
            if (! $stage) {
                $this->invalid('request', 'The approval route is already complete.');
            }
            $lockedResources = $this->locks->lockResources($this->resourceIds($record, $child));
            if (! $this->routeOwnershipMatches($record, $lockedResources)) {
                abort(403);
            }
            if ($child && ($child->type !== 'Equipment' || $child->status !== $record->status
                || (int) $child->requester_id !== (int) $record->requester_id)) {
                $this->invalid('request', 'The linked equipment request needs review before a decision.');
            }
            $this->assertNoReleasedItems($record, $child);
            $assignedItems = $type === 'approve' ? $this->assignedLinkedItems($signer, $record) : collect();
            $itemInput = $assignedItems->isNotEmpty() ? $this->validateItemDecisions($assignedItems, $input) : [];
            if ($type === 'approve') {
                $this->assertAvailable($record, $child, $lockedResources);
            }
            $this->confirmPassword($signer, $input);
            $reason = $type === 'approve' ? null : trim((string) ($input['reason'] ?? ''));
            if ($type === 'approve' && ! filter_var($input['consent'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                $this->invalid('consent', 'Confirm your consent to approve the displayed document versions.');
            }
            if ($type !== 'approve' && mb_strlen($reason) < 8) {
                $this->invalid('reason', 'Enter a reason of at least eight characters.');
            }
            $versions = $this->verifiedDocumentVersions($record, $child);
            $signedVersions = $type === 'approve'
                ? $this->signedVersions($record, $signer, $stage, $versions, $child) : [];
            if ($type === 'approve') {
                $this->assertReviewedVersions($signedVersions, $input);
            }
            $hasItemRejection = collect($itemInput)->contains(fn ($decision) => $decision['decision'] === 'Rejected');
            $actionType = $type === 'approve' && $hasItemRejection ? 'item_review' : $type;
            $action = $this->recordAction($record, $signer, $stage['key'], $actionType, $input,
                $type === 'approve'
                    ? 'I approve the displayed request and document versions.'
                        .$this->linkedItemScope($record, $signer, $stage, $child)
                    : $reason,
                $signedVersions);
            $now = now();
            if ($type === 'approve') {
                $cycle = $assignedItems->isNotEmpty()
                    ? $this->recordItemDecisions($record, $child, $signer, $stage, $action, $assignedItems, $itemInput)
                    : null;
                $this->recordApproval($record, $signer, $stage['key'], $action, $input['remarks'] ?? null,
                    $hasItemRejection ? 'Items Reviewed' : 'Approved');
                $this->updateRouteStep($record, $stage, $signer, $action, 'Approved');
                $next = $this->currentStage($record);
                $cycleHasRejection = $cycle?->itemDecisions()->where('decision', 'Rejected')->exists() ?? false;
                if ($cycleHasRejection && ($record->type === 'Equipment' || ($next['key'] ?? null) !== $stage['key'])) {
                    $status = 'Awaiting Requester Decision';
                    $this->openRequesterDecision($record, $child, $cycle, $signer);
                } else {
                    $status = $next ? 'Pending Approval' : 'Approved';
                    if ($cycle && ($next['key'] ?? null) !== $stage['key']) {
                        $cycle->forceFill(['status' => 'Completed', 'completed_at' => $now])->save();
                    }
                }
                if (($next['key'] ?? null) !== $stage['key']) {
                    $this->event($record, $signer, 'workflow.stage_advanced', null, null,
                        ['from_stage' => $stage['key'], 'to_stage' => $next['key'] ?? null,
                            'workflow_round' => $record->workflow_round]);
                }
            } else {
                $status = $type === 'reject' ? 'Rejected' : 'Returned for Revision';
                $record->{$type === 'reject' ? 'rejection_reason' : 'revision_reason'} = $reason;
                RequestApproval::create([
                    'request_id' => $record->id, 'approval_action_id' => $action->id,
                    'stage_key' => $stage['key'], 'workflow_round' => $record->workflow_round,
                    'revision_number' => $record->revision_number, 'role_id' => $signer->role_id,
                    'actor_id' => $signer->id, 'decision' => $status,
                    'remarks' => $reason, 'occurred_at' => $now,
                ]);
                $this->terminateCollectingCycle($record, $action, $reason);
                $this->updateRouteStep($record, $stage, $signer, $action, $status);
            }
            $oldStatus = $record->status;
            $oldWorkflowStatus = $record->workflow_status;
            $record->workflow_status = $this->nextWorkflowStatus(
                $record, $signer, $type, $status, $stage, $next ?? null,
            );
            $record->requester_action_due_at = in_array($status, [
                'Rejected', 'Returned for Revision', 'Awaiting Requester Decision',
            ], true) ? app(BusinessDayClock::class)->after(now(), 5) : null;
            $record->status = $status;
            $record->optimistic_version++;
            $record->save();
            if ($child) {
                $child->status = $status;
                $child->workflow_status = $record->workflow_status;
                $child->optimistic_version++;
                $child->save();
                if ($oldStatus !== $status) {
                    $this->event($child, $signer, 'request.status_changed', $oldStatus, $status,
                        ['parent_request_id' => $record->id, 'approval_action_id' => $action->id]);
                }
            }
            $this->event($record, $signer, 'approval.'.$type, null, null,
                ['stage_key' => $stage['key'], 'workflow_round' => $record->workflow_round,
                    'revision_number' => $record->revision_number, 'approval_action_id' => $action->id,
                    'reason' => $reason]);
            if ($oldStatus !== $status) {
                $this->event($record, $signer, 'request.status_changed', $oldStatus, $status,
                    ['approval_action_id' => $action->id, 'stage_key' => $stage['key']]);
            }
            if ($oldWorkflowStatus !== $record->workflow_status) {
                $this->event($record, $signer, 'workflow.status_changed', $oldWorkflowStatus,
                    $record->workflow_status, ['approval_action_id' => $action->id, 'stage_key' => $stage['key']]);
            }
            if ($type === 'approve' && $next !== null) {
                ApprovalRouteStep::query()->where('request_id', $record->id)
                    ->where('workflow_round', $record->workflow_round)
                    ->where('revision_number', $record->revision_number)
                    ->where('stage_key', $next['key'])
                    ->where('status', 'Pending')
                    ->whereNull('activated_at')
                    ->update(['activated_at' => now()]);
            }
            $this->audit($record, $signer, $type, $action, $reason);
            if ($type === 'reject') {
                $this->lifecycleNotifications->owner($record, 'approval:'.$action->id, 'request_rejected',
                    $record->type.' request rejected', 'Your request was rejected by '.$signer->role?->name.'.',
                    $signer, $reason);
            } elseif ($type === 'revise') {
                $this->lifecycleNotifications->owner($record, 'approval:'.$action->id, 'request_revision',
                    'Request returned for revision', 'A reviewer returned your request for revision.', $signer, $reason);
            } elseif ($status === 'Approved') {
                $this->lifecycleNotifications->finalApproval($record, 'approval:'.$action->id, $signer);
            } elseif ($type === 'approve' && $status === 'Pending Approval') {
                $nextStage = $this->currentStage($record);
                if ($nextStage) {
                    $this->lifecycleNotifications->intermediateApproval($record,
                        'approval:'.$action->id, $nextStage);
                }
            }

            return $record->fresh();
        }, 3);
    }

    private function updateRouteStep(
        SpaceRequest $request,
        array $stage,
        User $actor,
        ApprovalAction $action,
        string $decision,
    ): void {
        $reviewer = collect($stage['reviewers'])->first(fn (array $candidate) => ($candidate['role'] ?? null) === $actor->role?->code
            && (! isset($candidate['user_id']) || (int) $candidate['user_id'] === (int) $actor->id)
            && (! isset($candidate['department_id']) || (int) $candidate['department_id'] === (int) $actor->department_id)
            && (! isset($candidate['office_id']) || (int) $candidate['office_id'] === (int) $actor->office_id));
        if (! $reviewer) {
            return;
        }

        $stepQuery = $request->approvalRouteSteps()
            ->where('workflow_round', $request->workflow_round)
            ->where('revision_number', $request->revision_number)
            ->where('stage_key', $stage['key'])
            ->where('role_id', $actor->role_id)
            ->where('status', 'Pending')
            ->where('assigned_user_id', $reviewer['user_id'] ?? null)
            ->where('department_id', $reviewer['department_id'] ?? null)
            ->where('office_id', $reviewer['office_id'] ?? null);
        $step = $stepQuery->lockForUpdate()->first();

        if ($step) {
            $step->forceFill([
                'status' => $decision === 'Rejected' ? 'Rejected'
                    : ($actor->role?->code === 'adviser' || $actor->role?->code === 'dean' ? 'Endorsed' : 'Approved'),
                'approval_action_id' => $action->id,
                'completed_at' => now(),
            ])->save();
        }

        if (($stage['mode'] ?? null) === 'alternative' && $this->stageComplete($request, $stage)) {
            $request->approvalRouteSteps()
                ->where('workflow_round', $request->workflow_round)
                ->where('revision_number', $request->revision_number)
                ->where('stage_key', $stage['key'])
                ->where('status', 'Pending')
                ->update(['status' => 'Skipped', 'completed_at' => now()]);
        }
    }

    private function nextWorkflowStatus(
        SpaceRequest $request,
        User $actor,
        string $actionType,
        string $requestStatus,
        array $stage,
        ?array $nextStage,
    ): string {
        if ($actionType === 'reject') {
            return 'Rejected';
        }
        if ($actionType === 'revise') {
            return 'Returned for Revision';
        }
        if ($requestStatus === 'Awaiting Requester Decision') {
            return 'Awaiting Requester Decision';
        }

        if ($stage['key'] === 'vpa' || $nextStage === null) {
            return 'Booked';
        }
        if (($nextStage['key'] ?? null) === 'vpa') {
            return 'Approved';
        }
        if (in_array($actor->role?->code, ['adviser', 'dean'], true)) {
            return 'Endorsed';
        }

        return $request->workflow_status ?: 'Pending';
    }

    private function eligibleReviewer(User $actor, SpaceRequest $request, array $stage): bool
    {
        if ($this->hasApproval($request, $stage['key'], $actor)) {
            return false;
        }

        return $this->reviewerMatches($actor, $request, $stage);
    }

    private function reviewerMatches(User $actor, SpaceRequest $request, array $stage): bool
    {
        $code = $actor->role?->code;
        if (! $code || $code === 'system_administrator' || ! $actor->active || ! $actor->hasVerifiedEmail()) {
            return false;
        }
        foreach ($stage['reviewers'] as $reviewer) {
            if (($reviewer['role'] ?? null) !== $code) {
                continue;
            }
            if (isset($reviewer['user_id']) && (int) $reviewer['user_id'] !== (int) $actor->id) {
                continue;
            }
            if (isset($reviewer['department_id'])) {
                if ((int) $reviewer['department_id'] !== (int) $request->department_id
                    || (int) $actor->department_id !== (int) $request->department_id
                    || ! $actor->role?->personnelAssignments()->where('user_id', $actor->id)
                        ->where('department_id', $request->department_id)->where('active', true)->exists()) {
                    continue;
                }
            }
            if (isset($reviewer['office_id'])) {
                if ((int) $reviewer['office_id'] !== (int) $actor->office_id
                    || ! $actor->office?->active || (int) $actor->office->manager_role_id !== (int) $actor->role_id) {
                    continue;
                }
            }

            return true;
        }

        return false;
    }

    private function routeOwnershipMatches(SpaceRequest $request, ?Collection $lockedResources = null): bool
    {
        $route = $this->route($request);
        if ($route === []) {
            return false;
        }
        if ($request->type === 'Equipment') {
            $items = $request->items()->when(Schema::hasColumn('request_items', 'fulfillment_status'),
                fn ($query) => $query->where('fulfillment_status', 'Active'))->with('resource.office')->get();
            if ($items->isEmpty() || $items->contains(fn ($item) => ! ($lockedResources?->get((int) $item->resource_id) ?? $item->resource)?->office?->active)) {
                return false;
            }
            $owners = $items
                ->map(fn ($item) => ($lockedResources?->get((int) $item->resource_id) ?? $item->resource)?->office_id)
                ->filter()->unique()->sort()->values()->all();
            $expected = collect($route)->firstWhere('key', 'office_custodians')
                ?? collect($route)->firstWhere('key', 'equipment_owners');
            $recorded = collect($expected['reviewers'] ?? [])->pluck('office_id')->map(fn ($id) => (int) $id)
                ->sort()->values()->all();

            return $expected !== null && $recorded !== [] && array_diff($owners, $recorded) === [];
        }
        if ($request->type === 'Service') {
            $service = $lockedResources?->get((int) $request->service_resource_id) ?? $request->serviceResource;
            $service?->loadMissing('office');
            if (! $service || $service->kind !== 'Service' || ! $service->office?->active) {
                return false;
            }
            $stage = collect($route)->firstWhere('key', 'service_office');

            return $stage !== null
                && (int) ($stage['reviewers'][0]['office_id'] ?? 0) === (int) $service->office_id;
        }
        if ($request->type !== 'Facility') {
            return false;
        }
        $facilities = $request->selectedFacilities()->map(function ($facility) use ($lockedResources) {
            $resource = $lockedResources?->get((int) $facility->id) ?? $facility;
            $resource->loadMissing('office');

            return $resource;
        });
        if ($facilities->isEmpty() || $facilities->contains(fn ($facility) => $facility->kind !== 'Facility' || ! $facility->office?->active)) {
            return false;
        }
        $facility = $lockedResources?->get((int) $request->facility_resource_id) ?? $request->facilityResource;
        if (! $facility?->office?->active) {
            return false;
        }
        $officeId = (int) $facility->office_id;
        $officeStage = collect($route)->first(fn (array $stage) => in_array($stage['key'], ['isso', 'comlab', 'office_custodians'], true));
        if (! $officeStage || (int) ($officeStage['reviewers'][0]['office_id'] ?? 0) !== $officeId) {
            return false;
        }
        $child = $request->linkedChild;
        $linkedItems = $child?->items()->when(Schema::hasColumn('request_items', 'fulfillment_status'), fn ($query) => $query->where('fulfillment_status', 'Active'))->with('resource.office')->get() ?? collect();
        if ($linkedItems->contains(fn ($item) => ! ($lockedResources?->get((int) $item->resource_id) ?? $item->resource)?->office?->active)) {
            return false;
        }
        $others = $linkedItems->isNotEmpty()
            ? $linkedItems->map(fn ($item) => ($lockedResources?->get((int) $item->resource_id) ?? $item->resource)?->office_id)
                ->filter(fn ($id) => $id !== null && (int) $id !== $officeId)
                ->unique()->sort()->values()->all()
            : [];
        $ownerStage = collect($route)->firstWhere('key', 'other_equipment_owners');
        $recorded = collect($ownerStage['reviewers'] ?? [])->pluck('office_id')
            ->map(fn ($id) => (int) $id)->sort()->values()->all();

        return array_diff($others, $recorded) === [];
    }

    private function stageComplete(SpaceRequest $request, array $stage): bool
    {
        $approvals = $this->validApprovals($request, $stage['key'])->with(['role', 'actor'])->get();
        $completed = collect($stage['reviewers'])->filter(fn (array $reviewer) => $approvals->contains(
            fn ($approval) => $approval->role?->code === ($reviewer['role'] ?? null)
                && (! isset($reviewer['user_id']) || (int) $approval->actor_id === (int) $reviewer['user_id'])
                && (! isset($reviewer['department_id']) || (int) $approval->actor?->department_id === (int) $reviewer['department_id'])
                && (! isset($reviewer['office_id']) || (int) $approval->actor?->office_id === (int) $reviewer['office_id'])
        ))->count();

        return $stage['mode'] === 'alternative'
            ? $completed > 0
            : $completed === count($stage['reviewers']);
    }

    private function hasApproval(SpaceRequest $request, string $stageKey, User $actor): bool
    {
        return $this->validApprovals($request, $stageKey)->where('actor_id', $actor->id)->exists();
    }

    private function validApprovals(SpaceRequest $request, string $stageKey)
    {
        return $request->approvals()->where('workflow_round', $request->workflow_round)
            ->where('revision_number', $request->revision_number)->where('stage_key', $stageKey)
            ->whereIn('decision', ['Approved', 'Items Reviewed'])
            ->whereHas('action', fn ($query) => $query->where('request_id', $request->id)
                ->where('workflow_round', $request->workflow_round)
                ->where('revision_number', $request->revision_number)
                ->where('stage_key', $stageKey)->where('outcome', 'success')
                ->whereIn('action_type', ['approve', 'self_endorse', 'item_review', 'approval_rollover']));
    }

    private function verifiedDocumentVersions(SpaceRequest $record, ?SpaceRequest $child): array
    {
        $this->documents->ensureRequestForms($record);
        $record->unsetRelation('documents');
        if ($child) {
            $child->unsetRelation('documents');
        }
        $parents = [$record];
        if ($child) {
            $parents[] = $child;
        }
        $versions = [];
        foreach ($parents as $parent) {
            foreach ($parent->documents()->with('currentVersion.attachments')->orderBy('id')->get() as $document) {
                $version = $document->currentVersion;
                if (! $version || (int) $version->document_id !== (int) $document->id) {
                    $this->invalid('request', 'A reviewed document version is unavailable.');
                }
                if (in_array($document->kind, ['loi', 'floor_plan'], true) || str_starts_with($document->kind, 'supporting_')) {
                    if ($parent->id !== $record->id || ! $this->documents->currentAttachment($record, $document)) {
                        $this->invalid('request', 'A supporting document is missing or has changed.');
                    }
                } else {
                    if (! in_array($document->kind, ['main', 'linked_equipment'], true)
                        || ($document->kind === 'main' && $parent->id !== $record->id)
                        || ($document->kind === 'linked_equipment' && $parent->id !== $child?->id)
                        || ! is_array($version->content_snapshot) || $version->storage_path !== null
                        || ! $this->snapshotMatches($document->kind, $version)) {
                        $this->invalid('request', 'A reviewed request document is missing or has changed.');
                    }
                }
                $versions[$document->kind] = $version;
            }
        }
        if (! isset($versions['main']) || ($record->type === 'Facility' && ! isset($versions['loi']))
            || ($child && ! isset($versions['linked_equipment']))) {
            $this->invalid('request', 'Required submitted documents are missing.');
        }
        $this->assertLiveMatchesSnapshot($record, $child, $versions);
        ksort($versions);

        return array_values($versions);
    }

    private function assertLiveMatchesSnapshot(SpaceRequest $record, ?SpaceRequest $child, array $versions): void
    {
        $live = [
            'reference' => $record->public_reference, 'type' => $record->type,
            'requester_id' => $record->requester_id, 'department_id' => $record->department_id,
            'title' => $record->title, 'classification' => $record->classification,
            'purpose' => $record->purpose, 'location' => $record->location,
            'facility_resource_id' => $record->facility_resource_id,
            'starts_at' => $record->starts_at?->toIso8601String(),
            'ends_at' => $record->ends_at?->toIso8601String(),
            'items' => $record->type === 'Equipment' ? $this->liveItems($record, true) : [],
        ];
        if (is_array($versions['main']->content_snapshot)
            && array_key_exists('facility_resource_ids', $versions['main']->content_snapshot)) {
            $live['facility_resource_ids'] = $record->selectedFacilities()->pluck('id')
                ->map(fn ($id) => (int) $id)->values()->all();
        }
        if ($record->type === 'Service') {
            $live['service_resource_id'] = $record->service_resource_id;
        }
        $snapshot = $versions['main']->content_snapshot;
        if (! is_array($snapshot) || $this->normalizedSnapshot($snapshot) !== $this->normalizedSnapshot($live)) {
            $this->invalid('request', 'The submitted request differs from its reviewed document version.');
        }
        if ($child) {
            $linked = [
                'parent_request_id' => $record->id, 'parent_reference' => $record->public_reference,
                'loi_document_id' => $versions['loi']->document_id,
                'starts_at' => $child->starts_at?->toIso8601String(),
                'ends_at' => $child->ends_at?->toIso8601String(),
                'items' => $this->liveItems($child),
            ];
            $snapshot = $versions['linked_equipment']->content_snapshot;
            $activeLinked = $linked;
            $activeLinked['items'] = $this->liveItems($child, true);
            if (! is_array($snapshot) || ($this->normalizedSnapshot($snapshot) !== $this->normalizedSnapshot($linked)
                && $this->normalizedSnapshot($snapshot) !== $this->normalizedSnapshot($activeLinked))) {
                $this->invalid('request', 'Linked equipment differs from its reviewed document version.');
            }
        }
    }

    private function liveItems(SpaceRequest $request, bool $activeOnly = false): array
    {
        return $request->items()->when($activeOnly && Schema::hasColumn('request_items', 'fulfillment_status'), fn ($query) => $query->where('fulfillment_status', 'Active'))->orderBy('resource_id')->get()
            ->map(fn ($item) => ['resource_id' => (int) $item->resource_id,
                'quantity' => (int) $item->requested_quantity])->all();
    }

    private function normalizedSnapshot(array $content): array
    {
        if (isset($content['items']) && is_array($content['items'])) {
            foreach ($content['items'] as &$item) {
                if (is_array($item)) {
                    ksort($item);
                }
            }
            unset($item);
            usort($content['items'], fn ($a, $b) => (int) ($a['resource_id'] ?? 0) <=> (int) ($b['resource_id'] ?? 0));
        }
        ksort($content);

        return $content;
    }

    private function assertReviewedVersions(array $versions, array $input, bool $required = true): void
    {
        if (! array_key_exists('document_version_ids', $input) && ! $required) {
            return;
        }
        $ids = $input['document_version_ids'] ?? null;
        if (! is_array($ids) || $ids === [] || count($ids) !== count(array_unique($ids))) {
            $this->invalid('document_version_ids', 'Reload and review the current document versions.');
        }
        $expected = array_map(fn (DocumentVersion $version) => (int) $version->id, $versions);
        $provided = array_map(fn ($id) => ctype_digit((string) $id) ? (int) $id : 0, $ids);
        sort($expected);
        sort($provided);
        if ($expected !== $provided) {
            $this->invalid('document_version_ids', 'A reviewed document version changed. Reload the request.');
        }
    }

    /** Phase 6C wrote hashes before MySQL normalized JSON object key order. */
    public function snapshotMatches(string $kind, DocumentVersion $version): bool
    {
        $content = $version->content_snapshot;
        $originalContent = $content;
        if (is_array($originalContent) && hash_equals(strtolower((string) $version->content_sha256),
            hash('sha256', json_encode($originalContent, JSON_THROW_ON_ERROR)))) {
            return true;
        }
        $order = $kind === 'main'
            ? ['reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                'purpose', 'location', 'facility_resource_id', 'starts_at', 'ends_at', 'items']
            : ['parent_request_id', 'parent_reference', 'loi_document_id', 'starts_at', 'ends_at', 'items'];
        if ($kind === 'main' && is_array($content)
            && ($content['type'] ?? null) === 'Facility'
            && array_key_exists('facility_resource_ids', $content)) {
            $order = ['reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                'purpose', 'location', 'facility_resource_id', 'facility_resource_ids', 'starts_at', 'ends_at', 'items'];
        }
        if ($kind === 'main' && is_array($content) && ($content['type'] ?? null) === 'Service') {
            $order = ['reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                'purpose', 'location', 'facility_resource_id', 'service_resource_id', 'starts_at', 'ends_at', 'items'];
        }
        if ($kind === 'main' && is_array($content) && array_key_exists('facility_resource_ids', $content)) {
            $order = ['reference', 'type', 'requester_id', 'department_id', 'title', 'classification',
                'purpose', 'location', 'facility_resource_id', 'facility_resource_ids', 'starts_at', 'ends_at', 'items'];
        }
        if (! is_array($content) || count($content) !== count($order)
            || array_diff($order, array_keys($content)) !== []) {
            return false;
        }
        $ordered = [];
        foreach ($order as $key) {
            $ordered[$key] = $content[$key];
        }
        if (! is_array($ordered['items'])) {
            return false;
        }
        $ordered['items'] = array_map(function ($item) {
            if (! is_array($item) || count($item) !== 2
                || ! array_key_exists('resource_id', $item) || ! array_key_exists('quantity', $item)) {
                return null;
            }

            return ['resource_id' => $item['resource_id'], 'quantity' => $item['quantity']];
        }, $ordered['items']);
        if (in_array(null, $ordered['items'], true)) {
            return false;
        }

        return hash_equals(strtolower((string) $version->content_sha256),
            hash('sha256', json_encode($ordered, JSON_THROW_ON_ERROR)));
    }

    /** The source signs the main request and only stage-relevant attachments. */
    private function signedVersions(SpaceRequest $record, User $actor, array $stage,
        array $versions, ?SpaceRequest $child): array
    {
        $kinds = ['main'];
        if ($record->type === 'Facility') {
            if ($stage['key'] === 'dean') {
                $kinds[] = 'loi';
            }
            if ($child && ($stage['key'] === 'vpa'
                || collect($stage['reviewers'])->contains(fn (array $reviewer) => ($reviewer['role'] ?? null) === $actor->role?->code
                    && isset($reviewer['office_id'])))) {
                $kinds[] = 'linked_equipment';
            }
        } elseif ($record->type === 'Equipment' && isset($versions['loi'])) {
            $kinds[] = 'loi';
        }
        foreach ($versions as $version) {
            if (str_starts_with((string) $version->document?->kind, 'supporting_')) {
                $kinds[] = $version->document->kind;
            }
        }

        return array_values(array_filter($versions, fn (DocumentVersion $version) => in_array($version->document?->kind, $kinds, true)));
    }

    /** Record stable resource and quantity evidence; request_item rows can change on revision. */
    private function linkedItemScope(SpaceRequest $record, User $actor, array $stage, ?SpaceRequest $child): string
    {
        $itemRequest = $child ?: ($record->type === 'Equipment' ? $record : null);
        if (! $itemRequest) {
            return '';
        }
        $isOfficeReviewer = collect($stage['reviewers'])->contains(fn (array $reviewer) => ($reviewer['role'] ?? null) === $actor->role?->code && isset($reviewer['office_id']));
        if (! $isOfficeReviewer && $stage['key'] !== 'vpa') {
            return '';
        }
        $items = $itemRequest->items()->with('resource.office')->orderBy('resource_id')->get()
            ->filter(fn ($item) => $stage['key'] === 'vpa'
                || (int) $item->resource?->office_id === (int) $actor->office_id)
            ->map(fn ($item) => [
                'resource_id' => (int) $item->resource_id,
                'resource_name' => $item->resource?->name,
                'quantity' => (int) $item->requested_quantity,
                'office_code' => $item->resource?->office?->code,
                'office_name' => $item->resource?->office?->name,
            ])->values()->all();

        return ' Linked equipment scope: '.json_encode($items, JSON_THROW_ON_ERROR).'.';
    }

    /** Require a complete, office-scoped decision for every active linked row. */
    private function validateItemDecisions(Collection $items, array $input): array
    {
        $raw = $input['item_decisions'] ?? null;
        if (! is_array($raw)) {
            // Preserve the accepted Phase 7 POST contract for non-Phase-8A clients.
            // The Phase 8A form always sends the explicit complete row set.
            return $items->mapWithKeys(fn ($item) => [(int) $item->id => ['decision' => 'Approved', 'reason' => null]])->all();
        }
        $result = [];
        foreach ($items as $item) {
            $value = $raw[(string) $item->id] ?? $raw[$item->id] ?? null;
            if (! is_array($value) || ! in_array($value['decision'] ?? null, ['Approved', 'Rejected'], true)) {
                $this->invalid('item_decisions', 'Record a decision for every assigned equipment row.');
            }
            $decision = $value['decision'];
            $reason = trim((string) ($value['reason'] ?? ''));
            if ($decision === 'Rejected' && (int) $item->released_quantity > 0) {
                $this->invalid('item_decisions', 'Issued equipment cannot be rejected in approval review.');
            }
            if ($decision === 'Rejected' && mb_strlen($reason) < 8) {
                $this->invalid('item_decisions', 'Every rejected equipment row needs a reason of at least eight characters.');
            }
            $result[(int) $item->id] = ['decision' => $decision, 'reason' => $decision === 'Rejected' ? $reason : null];
        }
        if (count($result) !== count($items) || count($raw) !== count($items)) {
            $this->invalid('item_decisions', 'Only the currently assigned equipment rows may be decided.');
        }

        return $result;
    }

    private function recordItemDecisions(SpaceRequest $record, ?SpaceRequest $child, User $actor,
        array $stage, ApprovalAction $action, Collection $items, array $decisions): RequesterDecisionCycle
    {
        $itemRequest = $child ?: ($record->type === 'Equipment' ? $record : null);
        if (! $itemRequest) {
            $this->invalid('item_decisions', 'Equipment review is unavailable.');
        }
        $cycle = RequesterDecisionCycle::query()->where('request_id', $record->id)
            ->where('workflow_round', $record->workflow_round)->where('stage_key', $stage['key'])
            ->lockForUpdate()->first();
        $cycle ??= RequesterDecisionCycle::create([
            'request_id' => $record->id, 'linked_request_id' => $itemRequest->id, 'stage_key' => $stage['key'],
            'workflow_round' => $record->workflow_round, 'revision_number' => $record->revision_number,
            'status' => 'Collecting', 'opened_at' => now(),
        ]);
        foreach ($items->sortBy('id') as $item) {
            $decision = $decisions[(int) $item->id];
            $existing = RequestItemDecision::query()->where('cycle_id', $cycle->id)
                ->where('request_item_id', $item->id)->exists();
            if ($existing) {
                $this->invalid('item_decisions', 'An equipment row was already decided in this review cycle.');
            }
            $itemDecision = RequestItemDecision::create([
                'cycle_id' => $cycle->id, 'request_id' => $record->id, 'linked_request_id' => $itemRequest->id,
                'request_item_id' => $item->id, 'approval_action_id' => $action->id,
                'office_id' => $item->resource?->office_id, 'actor_id' => $actor->id, 'role_id' => $actor->role_id,
                'stage_key' => $stage['key'], 'workflow_round' => $record->workflow_round,
                'revision_number' => $record->revision_number, 'decision' => $decision['decision'],
                'reason' => $decision['reason'], 'decided_at' => now(), 'created_at' => now(),
            ]);
            if ($decision['decision'] === 'Rejected') {
                $lockedItem = RequestItem::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();
                if ($lockedItem->fulfillment_status !== 'Active' || (int) $lockedItem->released_quantity > 0) {
                    $this->invalid('item_decisions', 'This equipment row is no longer eligible for rejection.');
                }
                $lockedItem->forceFill(['fulfillment_status' => 'Excluded', 'excluded_at' => now(),
                    'excluded_by_item_decision_id' => $itemDecision->id])->save();
            }
        }

        return $cycle->fresh();
    }

    private function openRequesterDecision(SpaceRequest $record, ?SpaceRequest $child,
        ?RequesterDecisionCycle $cycle, User $actor): void
    {
        $itemRequest = $child ?: ($record->type === 'Equipment' ? $record : null);
        if (! $itemRequest || ! $cycle) {
            $this->invalid('request', 'The equipment decision cycle is unavailable.');
        }
        $cycle->forceFill(['status' => 'Awaiting', 'awaiting_at' => now()])->save();
        $rejected = $cycle->itemDecisions()->where('decision', 'Rejected')->with('item.resource.office')->get();
        $remaining = $itemRequest->items()->where('fulfillment_status', 'Active')->with('resource.office')->get();
        $payload = [
            'cycle_id' => $cycle->id, 'reference' => $record->public_reference,
            'title' => $record->title, 'starts_at' => $record->starts_at?->toIso8601String(),
            'ends_at' => $record->ends_at?->toIso8601String(),
            'rejected_items' => $rejected->map(fn ($decision) => [
                'name' => $decision->item?->resource?->name, 'quantity' => (int) $decision->item?->requested_quantity,
                'office' => $decision->item?->resource?->office?->name, 'reason' => $decision->reason,
            ])->values()->all(),
            'remaining_items' => $remaining->map(fn ($item) => [
                'name' => $item->resource?->name, 'quantity' => (int) $item->requested_quantity,
            ])->values()->all(), 'url' => NotificationDestination::relativeRoute('requester-decisions.show', $record),
        ];
        Notification::query()->firstOrCreate([
            'requester_decision_cycle_id' => $cycle->id,
        ], [
            'id' => (string) Str::uuid(), 'type' => 'requester_decision', 'notifiable_type' => User::class,
            'notifiable_id' => $record->requester_id, 'request_id' => $record->id,
            'requester_decision_cycle_id' => $cycle->id, 'data' => $payload,
            'delivery_channel' => 'database', 'delivery_status' => 'created',
        ]);
        $cycle->forceFill(['notified_at' => now()])->save();
        $this->event($record, $actor, 'requester_decision.opened', 'Pending Approval', 'Awaiting Requester Decision', $payload);
    }

    private function terminateCollectingCycle(SpaceRequest $record, ApprovalAction $action, string $reason): void
    {
        if (! Schema::hasTable('requester_decision_cycles')) {
            return;
        }
        $cycle = RequesterDecisionCycle::query()->where('request_id', $record->id)
            ->where('status', 'Collecting')->lockForUpdate()->latest('id')->first();
        if ($cycle) {
            $cycle->forceFill(['status' => 'Terminated', 'terminated_at' => now(),
                'termination_reason' => $reason, 'terminated_by_action_id' => $action->id])->save();
        }
    }

    private function recordAction(SpaceRequest $request, User $actor, string $stage, string $type,
        array $input, string $consent, array $versions): ApprovalAction
    {
        $now = now();
        $key = trim((string) ($input['idempotency_key'] ?? ''));
        if ($key !== '' && (strlen($key) > 128 || ApprovalAction::query()
            ->where('actor_id', $actor->id)->where('idempotency_key', $key)->exists())) {
            $this->invalid('request', 'This decision has already been processed.');
        }
        $action = ApprovalAction::create([
            'request_id' => $request->id, 'actor_id' => $actor->id, 'action_type' => $type,
            'stage_key' => $stage, 'workflow_round' => $request->workflow_round,
            'revision_number' => $request->revision_number, 'consent_text_version' => 'phase7-consent-v1',
            'consent_snapshot' => $consent, 'reauthenticated_at' => $now, 'confirmed_at' => $now,
            'idempotency_key' => $key !== '' ? $key : null,
            'request_lock_version' => $request->optimistic_version, 'outcome' => 'success',
        ]);
        // The actor row is locked by the decision transaction. Signature replacement
        // takes the same lock, so every document in this action binds one stable version.
        $signature = $versions !== [] ? $this->signatureImages->current($actor) : null;
        foreach ($versions as $version) {
            ApprovalActionDocument::create([
                'approval_action_id' => $action->id, 'document_version_id' => $version->id,
                'signature_version_id' => $signature?->id, 'signer_user_id' => $actor->id,
                'document_sha256' => $version->content_sha256,
                'signer_name_snapshot' => $actor->name, 'signer_role_snapshot' => $actor->role->code,
                'signed_at' => $now,
            ]);
        }

        return $action;
    }

    private function recordApproval(SpaceRequest $request, User $actor, string $stage,
        ApprovalAction $action, mixed $remarks, string $decision = 'Approved'): void
    {
        RequestApproval::create([
            'request_id' => $request->id, 'approval_action_id' => $action->id, 'stage_key' => $stage,
            'workflow_round' => $request->workflow_round, 'revision_number' => $request->revision_number,
            'role_id' => $actor->role_id, 'actor_id' => $actor->id, 'decision' => $decision,
            'remarks' => is_string($remarks) ? trim($remarks) : null, 'occurred_at' => now(),
        ]);
    }

    private function resourceIds(SpaceRequest $record, ?SpaceRequest $child): array
    {
        return array_values(array_unique(array_filter(array_merge(
            [$record->facility_resource_id, $record->service_resource_id],
            $record->selectedFacilities()->pluck('id')->all(),
            $record->items()->pluck('resource_id')->all(),
            $child?->items()->pluck('resource_id')->all() ?? [],
        ))));
    }

    private function assertAvailable(SpaceRequest $record, ?SpaceRequest $child, Collection $resources): void
    {
        $context = ReservationEditContext::forLockedApproval($record);
        if ($record->type === 'Facility') {
            $facilities = $record->selectedFacilities();
            if ($facilities->isEmpty()) {
                $this->invalid('request', 'No facility is selected.');
            }
            foreach ($facilities as $facilityRecord) {
                $facility = $resources->get((int) $facilityRecord->id);
                if (! $facility || $facility->kind !== 'Facility' || ! $facility->active || ! $facility->office?->active) {
                    $this->invalid('request', 'A selected facility is no longer active.');
                }
                $result = $this->availability->facility($facility, $record->starts_at, $record->ends_at, $context);
                if (! $result->available) {
                    $this->invalid('request', $result->conflicts[0]->message ?? 'A selected facility is no longer available.');
                }
            }
        }
        if ($record->type === 'Service') {
            $service = $resources->get((int) $record->service_resource_id);
            if (! $service || ! $service->active || ! $service->office?->active) {
                $this->invalid('request', 'The selected technical service is no longer active.');
            }
            $result = $this->availability->service($service, $record->starts_at, $record->ends_at, $context);
            if (! $result->available) {
                $this->invalid('request', $result->conflicts[0]->message ?? 'The technical service is no longer available.');
            }
        }
        foreach (($child ? $child->items()->when(Schema::hasColumn('request_items', 'fulfillment_status'), fn ($query) => $query->where('fulfillment_status', 'Active'))->get() : $record->items()->get()) as $item) {
            $resource = $resources->get((int) $item->resource_id);
            if (! $resource || ! $resource->active || ! $resource->office?->active) {
                $this->invalid('request', 'A selected equipment item is no longer active.');
            }
            $result = $this->availability->equipment($resource, $record->starts_at, $record->ends_at, $context);
            if (! $result->reservable || $result->available < $item->requested_quantity) {
                $this->invalid('request', $result->conflicts[0]->message ?? 'The selected equipment is no longer available.');
            }
        }
    }

    private function assertNoReleasedItems(SpaceRequest $record, ?SpaceRequest $child): void
    {
        foreach ([$record, $child] as $part) {
            if ($part?->items()->where('released_quantity', '>', 0)->exists()) {
                $this->invalid('request', 'Issued equipment requires an operations review before this decision.');
            }
        }
    }

    private function assertVersion(SpaceRequest $request, array $input): void
    {
        if (! isset($input['optimistic_version']) || ! ctype_digit((string) $input['optimistic_version'])
            || (int) $input['optimistic_version'] !== (int) $request->optimistic_version) {
            $this->invalid('request', 'This request changed. Reload it before taking action.');
        }
    }

    private function confirmPassword(User $actor, array $input): void
    {
        if (! is_string($input['password'] ?? null) || ! Hash::check($input['password'], $actor->password)) {
            $this->invalid('password', 'The current password is incorrect.');
        }
    }

    private function event(SpaceRequest $request, User $actor, string $type,
        ?string $from, ?string $to, array $details): void
    {
        RequestEvent::create(['request_id' => $request->id, 'actor_id' => $actor->id,
            'event_type' => $type, 'from_status' => $from, 'to_status' => $to,
            'details' => $details, 'occurred_at' => now()]);
    }

    private function audit(SpaceRequest $request, User $actor, string $type,
        ApprovalAction $action, ?string $reason): void
    {
        AuditEvent::create([
            'actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code,
            'action' => 'request.'.$type, 'auditable_type' => SpaceRequest::class,
            'auditable_id' => $request->id, 'outcome' => 'success',
            'details' => ['approval_action_id' => $action->id, 'stage_key' => $action->stage_key,
                'workflow_round' => $request->workflow_round, 'revision_number' => $request->revision_number,
                'reason' => $reason], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now(),
        ]);
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
