<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\RequestEvent;
use App\Models\Resource;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Support\NotificationDestination;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class RequestAttendanceService
{
    public function __construct(
        private readonly ResourcePolicy $resources,
        private readonly RequestLifecycleNotificationService $notifications,
    ) {}

    public function canNotifyAbsence(User $actor, SpaceRequest $request): bool
    {
        return $request->type !== 'Equipment'
            && $this->hasPendingAttendance($actor, $request)
            && (int) $request->requester_id === (int) $actor->id
            && $request->starts_at->isFuture();
    }

    public function canRecordAttendance(User $actor, SpaceRequest $request): bool
    {
        return $request->type !== 'Equipment'
            && $this->hasPendingAttendance($actor, $request)
            && ! $request->starts_at->isFuture()
            && ! $request->ends_at?->isPast()
            && $this->managesReservation($actor, $request);
    }

    public function canRecordNoShow(User $actor, SpaceRequest $request): bool
    {
        return $this->canReviewNoShow($actor, $request) && $this->noShowBlocker($request) === null;
    }

    private function hasPendingAttendance(User $actor, SpaceRequest $request): bool
    {
        return $actor->active && $actor->hasVerifiedEmail()
            && $request->parent_request_id === null
            && $request->status === 'Approved' && $request->workflow_status === 'Booked'
            && $request->attendance_status === 'Pending' && $request->starts_at !== null;
    }

    private function managesReservation(User $actor, SpaceRequest $request): bool
    {
        $request->loadMissing('serviceResource', 'items.resource', 'linkedChild.items.resource');
        $resources = $request->selectedFacilities()->toBase()
            ->concat([$request->serviceResource])
            ->concat($this->reservationItems($request)->pluck('resource'))->filter();

        return $resources->contains(fn (Resource $resource) => $this->resources->owns($actor, $resource));
    }

    private function reservationItems(SpaceRequest $request): Collection
    {
        return $request->items->toBase()->concat($request->linkedChild?->items ?? []);
    }

    private function canReviewNoShow(User $actor, SpaceRequest $request): bool
    {
        return $this->hasPendingAttendance($actor, $request)
            && ! $request->starts_at->isFuture()
            && $this->managesReservation($actor, $request);
    }

    private function noShowBlocker(SpaceRequest $request): ?string
    {
        $request->loadMissing('items.movements', 'linkedChild.items.movements', 'conditionLogs', 'linkedChild.conditionLogs');
        $items = $this->reservationItems($request);
        $usedEquipment = false;
        foreach ($items as $item) {
            $released = max((int) $item->released_quantity, $item->movements->where('type', 'release')->sum('quantity'));
            $returned = max((int) $item->returned_quantity, $item->movements->where('type', 'return')->sum('quantity'));
            $lost = max((int) $item->lost_quantity, $item->movements->where('type', 'loss')->sum('quantity'));
            if ($released > $returned + $lost) {
                return 'No-show cannot be recorded while equipment custody remains outstanding.';
            }
            $usedEquipment = $usedEquipment || $released > 0 || $returned > 0 || $lost > 0;
        }

        $child = $request->linkedChild;
        if ($usedEquipment || $child?->attendance_status === 'Attended'
            || $request->conditionLogs->contains('phase', 'after')
            || $child?->conditionLogs->contains('phase', 'after')) {
            return 'No-show cannot be recorded after actual usage, a return, or a loss is recorded.';
        }

        return null;
    }

    public function recordAttendance(User $actor, SpaceRequest $request, string $password): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $password) {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $user = User::query()->with(['role', 'department', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            if (! Hash::check($password, $user->password)) {
                throw ValidationException::withMessages(['password' => 'The current password is incorrect.']);
            }
            abort_unless($this->canRecordAttendance($user, $record), 403);

            $record->forceFill([
                'attendance_status' => 'Attended',
                'attendance_recorded_at' => now(),
                'attendance_notes' => 'Attendance recorded by the managing custodian.',
                'optimistic_version' => $record->optimistic_version + 1,
            ])->save();
            RequestEvent::create([
                'request_id' => $record->id,
                'actor_id' => $user->id,
                'event_type' => 'attendance.attended_recorded',
                'details' => [],
                'occurred_at' => now(),
            ]);
            AuditEvent::create([
                'actor_id' => $user->id,
                'actor_role_snapshot' => $user->role?->code,
                'actor_department_snapshot' => $user->department?->code,
                'action' => 'attendance.attended_recorded',
                'auditable_type' => SpaceRequest::class,
                'auditable_id' => $record->id,
                'outcome' => 'success',
                'details' => [],
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);
            $this->notifications->affectedRecipients($record, 'attendance:'.$record->id.':attended',
                'attendance_recorded', 'Attendance recorded',
                'The managing custodian recorded attendance for this reservation.', $user);

            return $record->fresh();
        }, 3);
    }

    public function recordNoShow(User $actor, SpaceRequest $request, string $password, ?string $notes = null): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $password, $notes) {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $user = User::query()->with(['role', 'department', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            if (! Hash::check($password, $user->password)) {
                throw ValidationException::withMessages(['password' => 'The current password is incorrect.']);
            }
            abort_unless($this->canReviewNoShow($user, $record), 403);
            $blocker = $this->noShowBlocker($record);
            if ($blocker !== null) {
                throw ValidationException::withMessages(['request' => $blocker]);
            }

            $reason = trim((string) ($notes ?: 'No attendance was recorded for the approved reservation.'));
            if (mb_strlen($reason) < 8 || mb_strlen($reason) > 1000) {
                throw ValidationException::withMessages(['notes' => 'Enter a no-show remark between eight and 1,000 characters.']);
            }
            $from = $record->status;
            $record->forceFill([
                'status' => 'Completed',
                'attendance_status' => 'No Show',
                'attendance_recorded_at' => now(),
                'attendance_notes' => $reason,
                'lifecycle_status' => 'Completed/Successful',
                'completed_at' => now(),
                'optimistic_version' => $record->optimistic_version + 1,
            ])->save();
            RequestEvent::create(['request_id' => $record->id, 'actor_id' => $user->id, 'event_type' => 'attendance.no_show_recorded', 'from_status' => $from, 'to_status' => 'Completed', 'details' => ['notes' => $reason], 'occurred_at' => now()]);
            AuditEvent::create(['actor_id' => $user->id, 'actor_role_snapshot' => $user->role?->code, 'actor_department_snapshot' => $user->department?->code, 'action' => 'attendance.no_show_recorded', 'auditable_type' => SpaceRequest::class, 'auditable_id' => $record->id, 'outcome' => 'success', 'details' => ['notes' => $reason], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
            $this->notifications->affectedRecipients($record, 'attendance:'.$record->id.':no-show', 'reservation_no_show', 'Reservation recorded as no-show', 'The reservation was recorded as a no-show and its availability was released.', $user, $reason);

            return $record->fresh();
        }, 3);
    }

    public function notifyAbsence(User $actor, SpaceRequest $request, string $notes): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $notes) {
            $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $user = User::query()->with(['role', 'department'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            abort_unless($this->canNotifyAbsence($user, $record), 403);
            if (mb_strlen(trim($notes)) < 8 || mb_strlen(trim($notes)) > 1000) {
                throw ValidationException::withMessages(['notes' => 'Enter a notice between eight and 1,000 characters.']);
            }

            $record->forceFill([
                'attendance_status' => 'Notified',
                'attendance_recorded_at' => now(),
                'attendance_notes' => trim($notes),
                'optimistic_version' => $record->optimistic_version + 1,
            ])->save();
            RequestEvent::create([
                'request_id' => $record->id,
                'actor_id' => $user->id,
                'event_type' => 'attendance.absence_notified',
                'details' => ['notes' => trim($notes)],
                'occurred_at' => now(),
            ]);
            AuditEvent::create([
                'actor_id' => $user->id,
                'actor_role_snapshot' => $user->role?->code,
                'actor_department_snapshot' => $user->department?->code,
                'action' => 'attendance.absence_notified',
                'auditable_type' => SpaceRequest::class,
                'auditable_id' => $record->id,
                'outcome' => 'success',
                'details' => ['notes' => trim($notes)],
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);

            $resourceIds = array_filter(array_merge(
                [$record->service_resource_id],
                $record->selectedFacilities()->pluck('id')->all(),
                $record->items()->pluck('resource_id')->all(),
                $record->linkedChild?->items()->pluck('resource_id')->all() ?? [],
            ));
            $resources = Resource::query()->whereIn('id', $resourceIds)->get();
            $officeIds = $resources->pluck('office_id')->filter()->unique();
            $recipients = User::query()->where('active', true)->whereNotNull('email_verified_at')
                ->whereIn('office_id', $officeIds)->with(['role', 'office'])->get()
                ->filter(fn (User $candidate) => $resources->contains(fn (Resource $resource) => app(ResourcePolicy::class)->owns($candidate, $resource)));
            foreach ($recipients as $recipient) {
                Notification::create([
                    'id' => (string) Str::uuid(),
                    'type' => 'reservation_absence_notice',
                    'notifiable_type' => User::class,
                    'notifiable_id' => $recipient->id,
                    'request_id' => $record->id,
                    'delivery_channel' => 'database',
                    'delivery_status' => 'created',
                    'data' => [
                        'title' => 'Reservation absence notice',
                        'text' => 'The requestor notified the custodians that they will not attend the booked reservation.',
                        'reference' => $record->public_reference,
                        'url' => NotificationDestination::relativeRoute('requests.show', $record),
                    ],
                ]);
            }

            return $record->fresh();
        }, 3);
    }
}
