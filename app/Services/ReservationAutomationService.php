<?php

namespace App\Services;

use App\Models\ApprovalRouteStep;
use App\Models\AuditEvent;
use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\RequestEvent;
use App\Models\User;
use App\Support\BusinessDayClock;
use App\Support\NotificationDestination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class ReservationAutomationService
{
    public function __construct(
        private readonly BusinessDayClock $businessDays,
        private readonly AccountStrikeService $strikes,
        private readonly RequestApprovalService $approvals,
        private readonly RequestLifecycleNotificationService $notifications,
    ) {}

    public function run(): array
    {
        return [
            'reviewer_reminders' => $this->remindReviewers(),
            'requester_cancellations' => $this->cancelInactiveRequesters(),
            'no_show_strikes' => $this->recordNoShows(),
        ];
    }

    private function remindReviewers(): int
    {
        $count = 0;
        $steps = ApprovalRouteStep::query()->with('request')
            ->where('status', 'Pending')
            ->whereNotNull('activated_at')
            ->whereNull('reminded_at')
            ->where('activated_at', '<=', now())
            ->orderBy('id')
            ->get();

        foreach ($steps as $step) {
            $request = $step->request;
            if (! $request || $request->parent_request_id !== null
                || ! in_array($request->status, ['Submitted', 'Pending Approval'], true)
                || ! $this->businessDays->hasElapsed($step->activated_at, 3)) {
                continue;
            }

            $stage = $this->approvals->currentStage($request);
            if (($stage['key'] ?? null) !== $step->stage_key) {
                continue;
            }

            DB::transaction(function () use ($step, $request, &$count): void {
                $locked = ApprovalRouteStep::query()->whereKey($step->id)->lockForUpdate()->first();
                if (! $locked || $locked->status !== 'Pending' || $locked->reminded_at !== null) {
                    return;
                }

                $users = User::query()->where('active', true)
                    ->whereNotNull('email_verified_at')
                    ->where('role_id', $locked->role_id)
                    ->when($locked->assigned_user_id, fn ($query) => $query->whereKey($locked->assigned_user_id))
                    ->when($locked->department_id, fn ($query) => $query->where('department_id', $locked->department_id))
                    ->when($locked->office_id, fn ($query) => $query->where('office_id', $locked->office_id))
                    ->get();

                foreach ($users as $user) {
                    $notificationId = (string) Str::uuid();
                    Notification::query()->firstOrCreate(
                        ['id' => $notificationId],
                        [
                            'type' => 'reviewer_reminder',
                            'notifiable_type' => User::class,
                            'notifiable_id' => $user->id,
                            'request_id' => $request->id,
                            'delivery_channel' => 'database',
                            'delivery_status' => 'created',
                            'data' => [
                                'title' => 'Reservation review reminder',
                                'text' => 'A reservation has been waiting in your review queue for three business days.',
                                'reference' => $request->public_reference,
                                'url' => NotificationDestination::relativeRoute('approvals.index'),
                            ],
                        ],
                    );
                }

                $locked->forceFill(['reminded_at' => now()])->save();
                $count++;
            }, 3);
        }

        return $count;
    }

    private function cancelInactiveRequesters(): int
    {
        $count = 0;
        SpaceRequest::query()->whereNull('parent_request_id')
            ->whereIn('status', ['Rejected', 'Returned for Revision', 'Awaiting Requester Decision'])
            ->whereNotNull('requester_action_due_at')
            ->where('requester_action_due_at', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($requests) use (&$count): void {
                foreach ($requests as $request) {
                    $cancelled = DB::transaction(function () use ($request): bool {
                        $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->first();
                        if (! $record || ! in_array($record->status,
                            ['Rejected', 'Returned for Revision', 'Awaiting Requester Decision'], true)
                            || ! $record->requester_action_due_at
                            || $record->requester_action_due_at->isFuture()) {
                            return false;
                        }

                        $from = $record->status;
                        $deadline = $record->requester_action_due_at->toIso8601String();
                        $record->forceFill([
                            'status' => 'Cancelled',
                            'workflow_status' => 'Cancelled',
                            'cancellation_reason' => 'Automatically cancelled after five business days without requester action.',
                            'cancelled_at' => now(),
                            'requester_action_due_at' => null,
                            'optimistic_version' => $record->optimistic_version + 1,
                        ])->save();

                        $child = SpaceRequest::query()->where('parent_request_id', $record->id)
                            ->lockForUpdate()->first();
                        if ($child) {
                            $child->forceFill([
                                'status' => 'Cancelled',
                                'workflow_status' => 'Cancelled',
                                'cancellation_reason' => $record->cancellation_reason,
                                'cancelled_at' => $record->cancelled_at,
                                'requester_action_due_at' => null,
                                'optimistic_version' => $child->optimistic_version + 1,
                            ])->save();
                            $this->event($child, 'request.status_changed', $from, 'Cancelled',
                                ['parent_request_id' => $record->id]);
                        }

                        $this->event($record, 'request.auto_cancelled', $from, 'Cancelled', [
                            'reason' => 'requester_response_deadline_expired',
                            'requester_action_due_at' => $deadline,
                        ]);
                        $this->event($record, 'request.status_changed', $from, 'Cancelled', [
                            'reason' => 'requester_response_deadline_expired',
                        ]);
                        $this->audit($record, 'request.auto_cancelled', [
                            'from_status' => $from,
                            'to_status' => 'Cancelled',
                            'reason' => 'requester_response_deadline_expired',
                        ]);

                        $this->strikes->issue(
                            $record->requester,
                            $record,
                            'requester_inactivity',
                            'No response was provided within five business days after the request was rejected or returned for action.',
                            'requester-inactivity:'.$record->id.':'.$record->workflow_round.':'.$record->revision_number,
                        );

                        return true;
                    }, 3);

                    if ($cancelled) {
                        $count++;
                    }
                }
            });

        return $count;
    }

    private function recordNoShows(): int
    {
        // A scheduled clock is not evidence of actual non-use. No-show is an
        // explicit authorized action handled by RequestAttendanceService.
        return 0;
    }

    private function event(
        SpaceRequest $request,
        string $type,
        ?string $from,
        ?string $to,
        array $details,
    ): void {
        RequestEvent::create([
            'request_id' => $request->id,
            'actor_id' => null,
            'event_type' => $type,
            'from_status' => $from,
            'to_status' => $to,
            'details' => $details,
            'occurred_at' => now(),
        ]);
    }

    private function audit(SpaceRequest $request, string $action, array $details): void
    {
        AuditEvent::create([
            'actor_id' => null,
            'actor_role_snapshot' => 'system',
            'action' => $action,
            'auditable_type' => SpaceRequest::class,
            'auditable_id' => $request->id,
            'outcome' => 'success',
            'details' => $details,
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
    }
}
