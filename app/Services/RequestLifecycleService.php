<?php

namespace App\Services;

use App\Models\Appeal;
use App\Models\AppealEndorsement;
use App\Models\AuditEvent;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\RequestApproval;
use App\Models\RequestEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Status changes use the submitted approval evidence; they never create an approval. */
final class RequestLifecycleService
{
    public function __construct(
        private readonly ReservationLockCoordinator $locks,
        private readonly RequestApprovalService $approvals,
        private readonly RequestLifecycleNotificationService $lifecycleNotifications,
    ) {}

    public function canAppeal(User $actor, SpaceRequest $request): bool
    {
        if (! $this->requester($actor, $request) || $request->status !== 'Rejected') return false;
        $rejection = $this->rejection($request);
        if (! $rejection) return false;
        $deadline = $request->requester_action_due_at
            ?? app(\App\Support\BusinessDayClock::class)->after($rejection->occurred_at, 5);

        return now()->lessThanOrEqualTo($deadline);
    }

    public function canEndorseAppeal(User $actor, SpaceRequest $request): bool
    {
        if ($request->parent_request_id !== null || $request->status !== 'Appeal Pending'
            || ! $this->eligible($actor)) return false;
        $appeal = $request->appeals()->where('status', 'Pending Endorsement')->latest('id')->first();
        if (! $appeal) return false;
        $completedStages = $appeal->endorsements()->pluck('stage_number')->map(fn ($number) => (int) $number);
        $stage = collect($appeal->endorsement_route ?? [])->first(fn (array $candidate) =>
            ! $completedStages->contains((int) ($candidate['stage_number'] ?? 0)));

        return $stage !== null && $this->matchesEndorser($actor, $request, $stage);
    }

    public function canResolveAppeal(User $actor, SpaceRequest $request): bool
    {
        if ($request->parent_request_id !== null || $request->status !== 'Appeal Pending'
            || ! $this->eligible($actor)) return false;
        $appeal = $request->appeals()->where('status', 'Pending')->latest('id')->first();
        $rejection = $this->rejection($request);
        return $appeal !== null && $rejection !== null
            && (int) $appeal->reviewing_role_id === (int) $rejection->role_id
            && $this->sameReviewerScope($actor, $request, $rejection);
    }

    public function canViewResolvedAppeal(User $actor, SpaceRequest $request): bool
    {
        if ($request->parent_request_id !== null || ! $this->eligible($actor)
            || ! $request->appeals()->where('reviewed_by', $actor->id)
                ->where('reviewing_role_id', $actor->role_id)
                ->whereIn('status', ['Revision Authorized', 'Denied'])->exists()) return false;

        $code = $actor->role?->code;
        if (in_array($code, ['adviser', 'dean'], true)) {
            return (int) $actor->department_id === (int) $request->department_id
                && PersonnelAssignment::query()->where('user_id', $actor->id)->where('role_id', $actor->role_id)
                    ->where('department_id', $request->department_id)->where('active', true)->exists();
        }
        if ($code === 'vpa') return true;
        return $actor->office_id !== null && $actor->office?->active
            && (int) $actor->office->manager_role_id === (int) $actor->role_id
            && ((int) $request->facilityResource?->office_id === (int) $actor->office_id
                || $request->facilities()->where('office_id', $actor->office_id)->exists()
                || $request->items()->whereHas('resource', fn ($query) => $query->where('office_id', $actor->office_id))->exists()
                || $request->linkedChild?->items()->whereHas('resource', fn ($query) => $query->where('office_id', $actor->office_id))->exists());
    }

    public function canRevoke(User $actor, SpaceRequest $request): bool
    {
        if ($request->parent_request_id !== null
            || ! in_array($request->status, ['Approved', 'Booked'], true)
            || ! $this->eligible($actor)) return false;
        if ($actor->role?->code === 'vpa') return true;
        if (! in_array($actor->role?->code, [
            'comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds',
        ], true) || ! $actor->office?->active
            || (int) $actor->office->manager_role_id !== (int) $actor->role_id) return false;

        $resourceIds = $request->selectedFacilities()->pluck('id')
            ->merge($request->items()->pluck('resource_id'))
            ->merge($request->linkedChild?->items()->pluck('resource_id') ?? [])
            ->filter()->unique();

        return $resourceIds->isNotEmpty() && \App\Models\Resource::query()
            ->whereIn('id', $resourceIds)
            ->where('office_id', $actor->office_id)
            ->exists();
    }

    public function canCancel(User $actor, SpaceRequest $request): bool
    {
        return $this->requester($actor, $request)
            && in_array($request->status, ['Approved', 'Draft', 'Submitted', 'Pending Approval', 'Returned for Revision'], true);
    }

    public function submitAppeal(User $actor, SpaceRequest $request, array $input): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $input) {
            [$record, $currentActor, $child] = $this->lockRecord($actor, $request);
            abort_unless($this->canAppeal($currentActor, $record), 403);
            $this->verifyAction($currentActor, $record, $input);
            $rejection = $this->rejection($record);
            $reason = $this->reason($input);
            $this->lockResources($record, $child);
            $endorsementRoute = $this->appealEndorsementRoute(
                $record,
                strtolower((string) ($record->requester_role_snapshot ?: $currentActor->role?->code)),
            );
            $appeal = Appeal::create(['request_id' => $record->id, 'submitted_by' => $currentActor->id,
                'reason' => $reason, 'status' => $endorsementRoute === [] ? 'Pending' : 'Pending Endorsement',
                'reviewing_role_id' => $rejection->role_id, 'endorsement_route' => $endorsementRoute,
                'submitted_at' => now()]);
            $this->changeStatus($record, $child, $currentActor, 'Appeal Pending', 'appeal.submitted',
                ['appeal_id' => $appeal->id, 'rejecting_approval_id' => $rejection->id, 'reason' => $reason]);
            $this->lifecycleNotifications->appealSubmitted($record, $appeal,
                fn (User $user) => $this->canResolveAppeal($user, $record), $endorsementRoute);
            return $record->fresh();
        }, 3);
    }

    public function endorseAppeal(User $actor, SpaceRequest $request, array $input): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $input) {
            [$record, $currentActor] = $this->lockRecord($actor, $request);
            abort_unless($this->canEndorseAppeal($currentActor, $record), 403);
            $this->verifyAction($currentActor, $record, $input);
            $reason = $this->reason($input);
            $appeal = $record->appeals()->where('status', 'Pending Endorsement')
                ->latest('id')->lockForUpdate()->firstOrFail();
            $completedStages = $appeal->endorsements()->pluck('stage_number')->map(fn ($number) => (int) $number);
            $stage = collect($appeal->endorsement_route ?? [])->first(fn (array $candidate) =>
                ! $completedStages->contains((int) ($candidate['stage_number'] ?? 0)));
            abort_unless($stage !== null && $this->matchesEndorser($currentActor, $record, $stage), 403);

            AppealEndorsement::create([
                'appeal_id' => $appeal->id,
                'stage_number' => $stage['stage_number'],
                'actor_id' => $currentActor->id,
                'role_code' => $stage['role'],
                'notes' => $reason,
                'endorsed_at' => now(),
            ]);
            $record->optimistic_version++;
            $record->save();
            $this->event($record, $currentActor, 'appeal.endorsed', 'Appeal Pending', 'Appeal Pending', [
                'appeal_id' => $appeal->id, 'role' => $stage['role'], 'notes' => $reason,
            ]);

            $completedStages = $appeal->endorsements()->pluck('stage_number')->map(fn ($number) => (int) $number);
            $nextStage = collect($appeal->endorsement_route ?? [])->first(fn (array $candidate) =>
                ! $completedStages->contains((int) ($candidate['stage_number'] ?? 0)));
            if ($nextStage) {
                $this->lifecycleNotifications->appealEndorsementRequired($record, $appeal, $nextStage);
            } else {
                $appeal->status = 'Pending';
                $appeal->save();
                $this->lifecycleNotifications->appealReviewers($record, $appeal,
                    fn (User $user) => $this->canResolveAppeal($user, $record));
            }

            return $record->fresh();
        }, 3);
    }

    public function resolveAppeal(User $actor, SpaceRequest $request, string $decision, array $input): SpaceRequest
    {
        abort_unless(in_array($decision, ['authorize', 'deny'], true), 404);
        return DB::transaction(function () use ($actor, $request, $decision, $input) {
            [$record, $currentActor, $child] = $this->lockRecord($actor, $request);
            abort_unless($this->canResolveAppeal($currentActor, $record), 403);
            $this->verifyAction($currentActor, $record, $input);
            $reason = $this->reason($input);
            $this->lockResources($record, $child);
            $appeal = $record->appeals()->where('status', 'Pending')->latest('id')->lockForUpdate()->firstOrFail();
            $appeal->forceFill(['status' => $decision === 'authorize' ? 'Revision Authorized' : 'Denied',
                'reviewed_by' => $currentActor->id, 'resolution' => $reason, 'resolved_at' => now()])->save();
            if ($decision === 'authorize') $record->revision_reason = $reason;
            $this->changeStatus($record, $child, $currentActor,
                $decision === 'authorize' ? 'Returned for Revision' : 'Rejected',
                'appeal.'.$decision, ['appeal_id' => $appeal->id, 'reason' => $reason]);
            if ($decision === 'authorize') {
                $this->lifecycleNotifications->appealAuthorized($record, $appeal, $currentActor, $reason);
            } else {
                $this->lifecycleNotifications->owner($record, 'appeal-resolution:'.$appeal->id,
                    'appeal_denied', 'Appeal denied', 'Your request remains rejected.',
                    $currentActor, $reason, 'appeal');
            }
            return $record->fresh();
        }, 3);
    }

    public function revoke(User $actor, SpaceRequest $request, array $input): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $input) {
            [$record, $currentActor, $child] = $this->lockRecord($actor, $request);
            abort_unless($this->canRevoke($currentActor, $record), 403);
            $this->verifyAction($currentActor, $record, $input);
            $this->assertBeforeUsage($record, $child, false);
            $reason = $this->reason($input);
            $this->lockResources($record, $child);
            $record->revocation_reason = $reason;
            $this->changeStatus($record, $child, $currentActor, 'Revoked', 'request.revoked', ['reason' => $reason]);
            $this->lifecycleNotifications->affectedRecipients($record, 'revoked:'.$record->optimistic_version,
                'request_revoked', 'Request revoked', 'An approved request was revoked.', $currentActor, $reason);
            return $record->fresh();
        }, 3);
    }

    public function cancel(User $actor, SpaceRequest $request, array $input): SpaceRequest
    {
        return DB::transaction(function () use ($actor, $request, $input) {
            [$record, $currentActor, $child] = $this->lockRecord($actor, $request);
            abort_unless($this->canCancel($currentActor, $record), 403);
            $this->verifyAction($currentActor, $record, $input);
            $this->assertBeforeUsage($record, $child);
            $reason = $this->reason($input);
            $this->lockResources($record, $child);
            $ids = array_filter([$record->id, $child?->id]);
            $items = DB::table('request_items')->whereIn('request_id', $ids)->orderBy('id')->lockForUpdate()->get();
            if ($items->contains(fn ($item) => $item->released_quantity > $item->returned_quantity + $item->lost_quantity)) {
                $this->invalid('request', 'Return or account for all issued equipment before cancelling.');
            }
            $record->cancellation_reason = $reason;
            $record->cancelled_at = now();
            $this->changeStatus($record, $child, $currentActor, 'Cancelled', 'request.cancelled', ['reason' => $reason]);
            $this->lifecycleNotifications->affectedRecipients($record, 'cancelled:'.$record->optimistic_version,
                'request_cancelled', 'Request cancelled', 'A request was cancelled.', $currentActor, $reason);
            return $record->fresh();
        }, 3);
    }

    private function lockRecord(User $actor, SpaceRequest $request): array
    {
        $record = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
        $currentActor = User::query()->with(['role', 'department', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
        $child = SpaceRequest::query()->where('parent_request_id', $record->id)->lockForUpdate()->first();
        if ($child && ($record->type !== 'Facility' || $child->type !== 'Equipment'
            || $child->status !== $record->status || (int) $child->requester_id !== (int) $record->requester_id)) {
            $this->invalid('request', 'Linked request state needs review before this action.');
        }
        return [$record, $currentActor, $child];
    }

    private function lockResources(SpaceRequest $record, ?SpaceRequest $child): void
    {
        $this->locks->lockResources(array_merge(
            [$record->service_resource_id], $record->selectedFacilities()->pluck('id')->all(),
            $record->items()->pluck('resource_id')->all(), $child?->items()->pluck('resource_id')->all() ?? [],
        ));
    }

    private function rejection(SpaceRequest $request): ?RequestApproval
    {
        return $request->approvals()->where('workflow_round', $request->workflow_round)
            ->where('decision', 'Rejected')->latest('id')->first();
    }

    private function sameReviewerScope(User $actor, SpaceRequest $request, RequestApproval $decision): bool
    {
        if ((int) $actor->role_id !== (int) $decision->role_id) return false;
        $code = $actor->role?->code;
        if (in_array($code, ['adviser', 'dean'], true)) {
            return (int) $actor->department_id === (int) $request->department_id
                && PersonnelAssignment::query()->where('user_id', $actor->id)->where('role_id', $actor->role_id)
                    ->where('department_id', $request->department_id)->where('active', true)->exists();
        }
        if ($code === 'vpa') return true;
        $stage = collect($this->approvals->route($request))->firstWhere('key', $decision->stage_key);
        $officeIds = collect($stage['reviewers'] ?? [])->filter(fn (array $reviewer) =>
            ($reviewer['role'] ?? null) === $code && isset($reviewer['office_id']))
            ->pluck('office_id')->map(fn ($id) => (int) $id);
        return $officeIds->contains((int) $actor->office_id)
            && $actor->office?->active && (int) $actor->office->manager_role_id === (int) $actor->role_id;
    }

    private function appealEndorsementRoute(SpaceRequest $request, string $requesterRole): array
    {
        $route = $this->approvals->route($request);
        $stagesByRole = collect($route)->filter(fn (array $stage) =>
            in_array($stage['key'], ['adviser', 'dean'], true))->keyBy('key');
        $alternativeStage = collect($route)->firstWhere('key', 'department_either');
        $reviewers = [];

        foreach (['adviser', 'dean'] as $role) {
            if ($role === $requesterRole) continue;
            $stage = $stagesByRole->get($role);
            $candidates = $stage['reviewers'] ?? collect($alternativeStage['reviewers'] ?? [])
                ->filter(fn (array $reviewer) => ($reviewer['role'] ?? null) === $role)->all();
            foreach ($candidates as $reviewer) {
                $reviewers[] = [
                    'stage_number' => count($reviewers) + 1,
                    'role' => $role,
                    'user_id' => isset($reviewer['user_id']) ? (int) $reviewer['user_id'] : null,
                    'department_id' => isset($reviewer['department_id']) ? (int) $reviewer['department_id'] : (int) $request->department_id,
                ];
                break;
            }
        }

        return $reviewers;
    }

    private function matchesEndorser(User $actor, SpaceRequest $request, array $stage): bool
    {
        if (($stage['role'] ?? null) !== $actor->role?->code
            || (isset($stage['user_id']) && (int) $stage['user_id'] !== (int) $actor->id)) return false;
        if (isset($stage['department_id'])) {
            return (int) $stage['department_id'] === (int) $request->department_id
                && (int) $actor->department_id === (int) $request->department_id
                && $actor->role?->personnelAssignments()->where('user_id', $actor->id)
                    ->where('department_id', $request->department_id)->where('active', true)->exists();
        }

        return false;
    }

    private function eligible(User $actor): bool
    {
        return $actor->active && $actor->hasVerifiedEmail() && $actor->role !== null;
    }

    private function requester(User $actor, SpaceRequest $request): bool
    {
        return $this->eligible($actor) && in_array($actor->role?->code, ['student', 'adviser', 'dean'], true)
            && $request->parent_request_id === null && (int) $request->requester_id === (int) $actor->id;
    }

    private function verifyAction(User $actor, SpaceRequest $record, array $input): void
    {
        if (! isset($input['optimistic_version']) || ! ctype_digit((string) $input['optimistic_version'])
            || (int) $input['optimistic_version'] !== (int) $record->optimistic_version) {
            $this->invalid('request', 'This request changed. Reload it before taking action.');
        }
        if (! is_string($input['password'] ?? null) || ! Hash::check($input['password'], $actor->password)) {
            $this->invalid('password', 'The current password is incorrect.');
        }
        if (! filter_var($input['confirmation'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $this->invalid('confirmation', 'Confirm this action and its reason.');
        }
    }

    private function reason(array $input): string
    {
        $reason = trim((string) ($input['reason'] ?? ''));
        if (mb_strlen($reason) < 8 || mb_strlen($reason) > 5000) {
            $this->invalid('reason', 'Enter a reason between eight and 5,000 characters.');
        }
        return $reason;
    }

    private function assertBeforeUsage(SpaceRequest $record, ?SpaceRequest $child, bool $checkReservationStart = true): void
    {
        $timezone = (string) config('reservations.timezone', config('app.timezone', 'Asia/Manila'));
        if ($checkReservationStart && $record->starts_at && ! now($timezone)->lessThan($record->starts_at->copy()->setTimezone($timezone))) {
            $this->invalid('request', 'This action is unavailable after the reservation start time.');
        }
        if (in_array($record->attendance_status, ['Attended'], true)
            || ($child && in_array($child->attendance_status, ['Attended'], true))) {
            $this->invalid('request', 'This action is unavailable after actual usage begins.');
        }
    }

    private function changeStatus(SpaceRequest $record, ?SpaceRequest $child, User $actor,
        string $status, string $eventType, array $details): void
    {
        $from = $record->status;
        $record->status = $status;
        $record->workflow_status = match ($status) {
            'Appeal Pending' => 'Appeal Pending',
            'Rejected' => 'Rejected',
            'Returned for Revision' => 'Returned for Revision',
            'Cancelled' => 'Cancelled',
            'Revoked' => 'Revoked',
            default => $record->workflow_status,
        };
        $record->requester_action_due_at = in_array($status, [
            'Rejected', 'Returned for Revision',
        ], true) ? app(\App\Support\BusinessDayClock::class)->after(now(), 5) : null;
        $record->optimistic_version++;
        $record->save();
        if ($child) {
            $child->status = $status;
            $child->workflow_status = $record->workflow_status;
            $child->requester_action_due_at = $record->requester_action_due_at;
            $child->optimistic_version++;
            if ($status === 'Cancelled') {
                $child->cancellation_reason = $record->cancellation_reason;
                $child->cancelled_at = $record->cancelled_at;
            }
            if ($status === 'Revoked') $child->revocation_reason = $record->revocation_reason;
            if ($status === 'Returned for Revision') $child->revision_reason = $record->revision_reason;
            $child->save();
            $this->event($child, $actor, 'request.status_changed', $from, $status,
                ['parent_request_id' => $record->id]);
        }
        $this->event($record, $actor, $eventType, $from, $status, $details);
        $this->event($record, $actor, 'request.status_changed', $from, $status, $details);
        AuditEvent::create(['actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code, 'action' => $eventType,
            'auditable_type' => SpaceRequest::class, 'auditable_id' => $record->id, 'outcome' => 'success',
            'details' => $details + ['from_status' => $from, 'to_status' => $status,
                'workflow_round' => $record->workflow_round, 'revision_number' => $record->revision_number],
            'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
    }

    private function event(SpaceRequest $request, User $actor, string $type,
        ?string $from, ?string $to, array $details): void
    {
        RequestEvent::create(['request_id' => $request->id, 'actor_id' => $actor->id,
            'event_type' => $type, 'from_status' => $from, 'to_status' => $to,
            'details' => $details, 'occurred_at' => now()]);
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
