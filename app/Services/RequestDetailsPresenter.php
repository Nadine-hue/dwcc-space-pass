<?php

namespace App\Services;

use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Support\EquipmentAccountabilityStatus;
use Illuminate\Validation\ValidationException;

final class RequestDetailsPresenter
{
    public function __construct(
        private readonly RequestAttendanceService $attendance,
        private readonly ResourcePolicy $resources,
    ) {}

    public function present(SpaceRequest $request, User $actor, RequestApprovalService $approvals,
        SignatureImageService $images): array
    {
        $request->load([
            'requester.department', 'facilityResource.office', 'facilities.office.managerRole', 'serviceResource.office', 'items.resource.office', 'items.exclusionDecision',
            'linkedChild.items.resource.office', 'linkedChild.items.exclusionDecision',
            'linkedChild.items.movements.actor.role', 'linkedChild.items.incidents.resolver',
            'linkedChild.documents.currentVersion.attachments', 'items.movements.actor.role', 'items.incidents.resolver',
            'documents.currentVersion.attachments', 'events.actor.role', 'approvals.role',
            'approvals.actor.role', 'approvals.actor.office', 'approvals.action',
            'approvalActions.actor.role', 'approvalActions.actor.office',
            'approvalActions.documents.documentVersion.document.request',
            'approvalActions.documents.signatureVersion', 'requesterDecisions.requester',
            'appeals.submitter', 'appeals.reviewer',
            'conditionLogs.resource', 'conditionLogs.logger.role', 'conditionLogs.resolver.role',
        ]);

        $canAct = $approvals->canAct($actor, $request);
        $currentSignature = null;
        $signatureError = null;
        if ($canAct) {
            try {
                $currentSignature = $images->current($actor);
            } catch (ValidationException) {
                $signatureError = 'The current signature image failed its integrity check. Replace it in My profile before approving.';
            }
        }

        $items = $request->items->toBase()->concat($request->linkedChild?->items ?? []);
        $canViewAllAccountability = (int) $request->requester_id === (int) $actor->id
            || $actor->role?->code === 'system_administrator';
        $visibleAccountability = $canViewAllAccountability ? $items : $items->filter(
            fn (RequestItem $item) => $item->resource && $this->resources->owns($actor, $item->resource)
        );
        $equipmentRows = $request->type === 'Equipment' ? $visibleAccountability->map(fn (RequestItem $item) => [
            'item' => $item,
            'status' => EquipmentAccountabilityStatus::for($item, $request),
        ]) : collect();
        $equipmentTotals = [];
        foreach (['approved', 'accounted', 'good', 'damaged', 'lost', 'notCollected', 'outstanding'] as $quantity) {
            $equipmentTotals[$quantity] = $equipmentRows->sum('status.'.$quantity);
        }
        $equipmentTotals['incidents'] = $equipmentRows->sum(fn (array $row) => $row['status']['unresolvedIncidents']->count());

        return [
            'request' => $request,
            'workflowRoute' => $approvals->route($request),
            'currentStage' => $approvals->currentStage($request),
            'decisionFeedback' => $request->approvals
                ->whereIn('decision', ['Rejected', 'Returned for Revision'])
                ->sortByDesc('occurred_at')->first(),
            'canAct' => $canAct,
            'currentSignature' => $currentSignature,
            'signatureError' => $signatureError,
            'signingDocuments' => $canAct ? $approvals->signingDocuments($actor, $request) : [],
            'assignedLinkedItems' => $canAct ? $approvals->assignedLinkedItems($actor, $request) : collect(),
            'approvals' => $request->approvals->sortBy('occurred_at'),
            'pendingStandaloneDecision' => $request->type === 'Equipment'
                && $request->status === 'Pending Approval'
                && $request->requesterDecisionCycles()->where('status', 'Collecting')->exists(),
            'canNotifyAbsence' => $this->attendance->canNotifyAbsence($actor, $request),
            'canRecordAttendance' => $this->attendance->canRecordAttendance($actor, $request),
            'canRecordNoShow' => $this->attendance->canRecordNoShow($actor, $request),
            'visibleAccountabilityItemIds' => $visibleAccountability->pluck('id')->all(),
            'equipmentRows' => $equipmentRows,
            'equipmentTotals' => $equipmentTotals,
            'visibleConditionLogs' => $request->conditionLogs->filter(
                fn ($log) => $log->resource?->kind !== 'Equipment' || $canViewAllAccountability
                    || ($log->resource && $this->resources->owns($actor, $log->resource))
            ),
            'hasUnresolvedIncidents' => $visibleAccountability
                ->flatMap(fn ($item) => $item->incidents)
                ->contains(fn ($incident) => $incident->resolved_at === null && in_array($incident->type, ['Damaged', 'Lost'], true)),
        ];
    }
}
