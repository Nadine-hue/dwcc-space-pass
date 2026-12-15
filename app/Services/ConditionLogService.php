<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\ConditionLog;
use App\Models\Request as SpaceRequest;
use App\Models\RequestEvent;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\User;
use App\Policies\ResourcePolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ConditionLogService
{
    public function __construct(
        private readonly ResourcePolicy $resources,
        private readonly RequestLifecycleNotificationService $notifications,
    ) {}

    public function record(
        User $actor,
        SpaceRequest $request,
        Resource $resource,
        ?RequestItem $item,
        string $phase,
        string $condition,
        int $quantity,
        ?string $notes = null,
        ?string $password = null,
    ): ConditionLog {
        return DB::transaction(function () use ($actor, $request, $resource, $item, $phase, $condition, $quantity, $notes, $password) {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $lockedActor = User::query()->with(['role', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            if ($password !== null && ! Hash::check($password, $lockedActor->password)) {
                $this->invalid('password', 'The current password is incorrect.');
            }

            abort_unless($lockedActor->active && $lockedActor->hasVerifiedEmail()
                && $this->resources->owns($lockedActor, $lockedResource), 403);
            if ($record->status !== 'Approved') {
                $this->invalid('request', 'Condition reports can be recorded only for an approved reservation.');
            }
            if (! in_array($phase, ['before', 'after'], true)
                || ! in_array($condition, ['Good', 'Damaged', 'Lost'], true)
                || $quantity < 1) {
                $this->invalid('condition', 'Choose a valid condition and quantity.');
            }
            if ($lockedResource->kind === 'Facility') {
                if ($item !== null || ! $record->selectedFacilities()->contains('id', (int) $lockedResource->id) || $quantity !== 1) {
                    $this->invalid('resource', 'The facility does not belong to this reservation.');
                }
                if (ConditionLog::query()->where('request_id', $record->id)
                    ->where('resource_id', $lockedResource->id)->where('phase', $phase)->exists()) {
                    $this->invalid('phase', 'A condition report for this phase has already been recorded.');
                }
            } elseif ($lockedResource->kind === 'Equipment') {
                $lockedItem = $item ? RequestItem::query()->whereKey($item->id)->lockForUpdate()->firstOrFail() : null;
                $allowedRequestIds = array_filter([
                    $record->id,
                    $record->type === 'Facility' ? $record->linkedChild()->value('id') : null,
                ]);
                if (! $lockedItem || ! in_array((int) $lockedItem->request_id, $allowedRequestIds, true)
                    || (int) $lockedItem->resource_id !== (int) $lockedResource->id
                    || $quantity > (int) $lockedItem->requested_quantity) {
                    $this->invalid('resource', 'The equipment does not belong to this reservation.');
                }
                $alreadyLogged = ConditionLog::query()->where('request_id', $record->id)
                    ->where('request_item_id', $lockedItem->id)
                    ->where('phase', $phase)
                    ->sum('quantity');
                if ($alreadyLogged + $quantity > (int) $lockedItem->requested_quantity) {
                    $this->invalid('quantity', 'The condition report quantity exceeds the reserved equipment quantity.');
                }
                $item = $lockedItem;
            } else {
                $this->invalid('resource', 'Condition logs are available only for facilities and equipment.');
            }

            $log = ConditionLog::create([
                'request_id' => $record->id,
                'request_item_id' => $item?->id,
                'resource_id' => $lockedResource->id,
                'liable_user_id' => $record->requester_id,
                'logged_by' => $lockedActor->id,
                'phase' => $phase,
                'condition' => $condition,
                'quantity' => $quantity,
                'notes' => $notes,
                'logged_at' => now(),
            ]);

            $fromLifecycle = $record->lifecycle_status;
            if ($phase === 'after' && in_array($condition, ['Damaged', 'Lost'], true)) {
                $record->lifecycle_status = 'Ongoing Due Process';
            } elseif ($record->starts_at?->isPast() && $record->lifecycle_status === 'Not Started') {
                $record->lifecycle_status = 'Ongoing';
            }
            $record->optimistic_version++;
            $record->save();

            RequestEvent::create([
                'request_id' => $record->id,
                'actor_id' => $lockedActor->id,
                'event_type' => 'condition.'.$phase.'.recorded',
                'from_status' => $fromLifecycle,
                'to_status' => $record->lifecycle_status,
                'details' => [
                    'condition_log_id' => $log->id,
                    'resource_id' => $lockedResource->id,
                    'request_item_id' => $item?->id,
                    'condition' => $condition,
                    'quantity' => $quantity,
                ],
                'occurred_at' => now(),
            ]);
            AuditEvent::create([
                'actor_id' => $lockedActor->id,
                'actor_role_snapshot' => $lockedActor->role?->code,
                'actor_department_snapshot' => $lockedActor->department?->code,
                'action' => 'condition.'.$phase.'.recorded',
                'auditable_type' => ConditionLog::class,
                'auditable_id' => $log->id,
                'outcome' => 'success',
                'details' => ['request_id' => $record->id, 'resource_id' => $lockedResource->id,
                    'condition' => $condition, 'quantity' => $quantity],
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);

            if ($phase === 'after' && in_array($condition, ['Damaged', 'Lost'], true)) {
                $this->notifications->conditionDueProcess($record, 'condition-due-process:'.$log->id, $condition);
            } elseif ($phase === 'after') {
                $this->completeIfReady($record, $lockedActor);
            }

            return $log;
        }, 3);
    }

    public function resolve(User $actor, ConditionLog $conditionLog, string $notes, string $password): ConditionLog
    {
        return DB::transaction(function () use ($actor, $conditionLog, $notes, $password) {
            $log = ConditionLog::query()->whereKey($conditionLog->id)->lockForUpdate()->firstOrFail();
            $record = SpaceRequest::query()->whereKey($log->request_id)->lockForUpdate()->firstOrFail();
            $lockedActor = User::query()->with(['role', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $resource = Resource::query()->whereKey($log->resource_id)->lockForUpdate()->firstOrFail();
            if (! Hash::check($password, $lockedActor->password)) {
                $this->invalid('password', 'The current password is incorrect.');
            }
            abort_unless($lockedActor->active && $lockedActor->hasVerifiedEmail()
                && $this->resources->owns($lockedActor, $resource), 403);
            if ($log->phase !== 'after' || ! in_array($log->condition, ['Damaged', 'Lost'], true)
                || $log->resolved_at !== null) {
                $this->invalid('condition_log', 'This condition report is already resolved or cannot be resolved.');
            }
            if (mb_strlen(trim($notes)) < 8 || mb_strlen(trim($notes)) > 5000) {
                $this->invalid('resolution_notes', 'Enter resolution notes between eight and 5,000 characters.');
            }

            if ($log->condition === 'Damaged') {
                $resource->unavailable_quantity = max(0,
                    (int) $resource->unavailable_quantity - (int) $log->quantity);
                $resource->save();
            }
            $log->forceFill([
                'resolved_by' => $lockedActor->id,
                'resolution_notes' => trim($notes),
                'resolved_at' => now(),
            ])->save();
            RequestEvent::create([
                'request_id' => $record->id,
                'actor_id' => $lockedActor->id,
                'event_type' => 'condition.issue_resolved',
                'from_status' => $record->lifecycle_status,
                'details' => ['condition_log_id' => $log->id, 'resource_id' => $resource->id,
                    'condition' => $log->condition],
                'occurred_at' => now(),
            ]);
            AuditEvent::create([
                'actor_id' => $lockedActor->id,
                'actor_role_snapshot' => $lockedActor->role?->code,
                'actor_department_snapshot' => $lockedActor->department?->code,
                'action' => 'condition.issue_resolved',
                'auditable_type' => ConditionLog::class,
                'auditable_id' => $log->id,
                'outcome' => 'success',
                'details' => ['request_id' => $record->id, 'resource_id' => $resource->id,
                    'condition' => $log->condition, 'resolution_notes' => trim($notes)],
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);

            $this->completeIfReady($record, $lockedActor);
            return $log->fresh();
        }, 3);
    }

    private function completeIfReady(SpaceRequest $request, User $actor): void
    {
        if ($request->status === 'Completed' || $request->type === 'Facility'
            || ConditionLog::query()->where('request_id', $request->id)
                ->whereIn('condition', ['Damaged', 'Lost'])->whereNull('resolved_at')->exists()) {
            return;
        }

        $ids = $request->type === 'Facility'
            ? $request->linkedChild()->pluck('id')->push($request->id)->all()
            : [$request->id];
        $items = RequestItem::query()->whereIn('request_id', $ids)
            ->where('fulfillment_status', 'Active')->get();
        if ($items->contains(fn (RequestItem $item) =>
            (int) $item->released_quantity !== (int) $item->requested_quantity
            || (int) $item->returned_quantity + (int) $item->lost_quantity !== (int) $item->released_quantity)) {
            return;
        }
        $resourceIds = $request->type === 'Facility'
            ? array_filter(array_merge($request->selectedFacilities()->pluck('id')->all(), $items->pluck('resource_id')->all()))
            : $items->pluck('resource_id')->all();
        foreach (array_unique($resourceIds) as $resourceId) {
            foreach (['before', 'after'] as $phase) {
                if (! ConditionLog::query()->where('request_id', $request->id)
                    ->where('resource_id', $resourceId)->where('phase', $phase)->exists()) {
                    return;
                }
            }
        }

        $fromStatus = $request->status;
        $request->forceFill([
            'status' => 'Completed',
            'lifecycle_status' => 'Completed/Successful',
            'completed_at' => now(),
            'optimistic_version' => $request->optimistic_version + 1,
        ])->save();
        RequestEvent::create([
            'request_id' => $request->id,
            'actor_id' => $actor->id,
            'event_type' => 'request.completed',
            'from_status' => $fromStatus,
            'to_status' => 'Completed',
            'details' => ['reason' => 'Post-event condition and custody checks completed.'],
            'occurred_at' => now(),
        ]);
        if ($child = $request->linkedChild()->lockForUpdate()->first()) {
            $child->forceFill([
                'status' => 'Completed',
                'lifecycle_status' => 'Completed/Successful',
                'completed_at' => $request->completed_at,
                'optimistic_version' => $child->optimistic_version + 1,
            ])->save();
        }
        AuditEvent::create([
            'actor_id' => $actor->id,
            'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code,
            'action' => 'request.completed',
            'auditable_type' => SpaceRequest::class,
            'auditable_id' => $request->id,
            'outcome' => 'success',
            'details' => ['reason' => 'post_event_condition_and_custody_checks_completed'],
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
