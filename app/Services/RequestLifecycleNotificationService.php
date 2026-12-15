<?php

namespace App\Services;

use App\Models\Appeal;
use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Support\NotificationDestination;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;

/** Stores in-system notices in the same transaction as the successful event. */
final class RequestLifecycleNotificationService
{
    public function owner(SpaceRequest $request, string $eventKey, string $type, string $title,
        string $text, ?User $actor = null, ?string $reason = null, string $action = 'request'): void
    {
        $this->record($request, $request->requester_id, $eventKey, $type, $title, $text,
            $action, $actor, $reason);
    }

    public function submission(SpaceRequest $request, string $eventKey, ?array $stage = null): void
    {
        $this->owner($request, $eventKey, 'request_submitted', 'Request submitted',
            'Your request was submitted and is now awaiting approval.', null, null, 'request');
        $this->stageReviewers($request, $stage, $eventKey, 'request_submitted',
            'Request awaiting review', 'A newly submitted request is ready for your review.');
    }

    public function intermediateApproval(SpaceRequest $request, string $eventKey, array $stage): void
    {
        $this->owner($request, $eventKey, 'request_approval_progress', 'Approval recorded',
            'An approval was recorded and the request is moving to its next approval stage.');
        $this->stageReviewers($request, $stage, $eventKey, 'request_approval_progress',
            'Request awaiting your approval', 'The request has reached your approval stage.');
    }

    public function finalApproval(SpaceRequest $request, string $eventKey, ?User $actor = null): void
    {
        $this->owner($request, $eventKey, 'request_approved', 'Request approved',
            'Your request has received final approval.', $actor);
        $this->managingPersonnel($request, $eventKey, 'request_approved',
            'Request approved', 'A request involving resources managed by your office received final approval.', $actor);
    }

    public function affectedRecipients(SpaceRequest $request, string $eventKey, string $type,
        string $title, string $text, ?User $actor = null, ?string $reason = null): void
    {
        $this->owner($request, $eventKey, $type, $title, $text, $actor, $reason);
        $this->routeReviewers($request)->reject(fn (User $user) => (int) $user->id === (int) $request->requester_id)->each(fn (User $user) => $this->record($request, $user->id,
            $eventKey, $type, $title, $text, 'approval', $actor, $reason));
        $this->managingPersonnel($request, $eventKey, $type, $title, $text, $actor, $reason);
    }

    public function equipmentMovement(SpaceRequest $request, string $eventKey, string $type,
        string $title, string $text, ?User $actor = null, ?string $reason = null): void
    {
        $this->owner($request, $eventKey, $type, $title, $text, $actor, $reason);
    }

    public function conditionDueProcess(SpaceRequest $request, string $eventKey, string $condition): void
    {
        $this->owner($request, $eventKey, 'condition_due_process',
            'Reservation issue requires resolution',
            'A post-use condition report requires your response before you can submit another reservation.',
            null, $condition, 'request');

        User::query()->whereIn('id', $request->approvals()
            ->where('workflow_round', $request->workflow_round)
            ->where('decision', 'Approved')
            ->whereHas('actor.role', fn ($query) => $query->whereIn('code', ['adviser', 'dean']))
            ->pluck('actor_id'))
            ->where('active', true)
            ->whereNotNull('email_verified_at')
            ->get()
            ->each(fn (User $user) => $this->record($request, $user->id, $eventKey,
                'condition_due_process', 'Reservation issue requires resolution',
                'A post-use condition report requires custodian resolution.',
                'approval'));
    }

    public function appealReviewers(SpaceRequest $request, Appeal $appeal, callable $authorized): void
    {
        User::query()->where('role_id', $appeal->reviewing_role_id)->where('active', true)
            ->with(['role', 'department', 'office'])->get()
            ->filter($authorized)
            ->reject(fn (User $user) => (int) $user->id === (int) $request->requester_id)
            ->each(fn (User $user) => $this->record($request, $user->id, 'appeal:'.$appeal->id,
                'appeal_submitted', 'Appeal awaiting review',
                'The requester appealed the rejection. Review the appeal before deciding whether to authorize a revision.',
                'appeal'));
    }

    public function appealSubmitted(SpaceRequest $request, Appeal $appeal, callable $authorized,
        array $endorsementRoute = []): void
    {
        $this->owner($request, 'appeal:'.$appeal->id, 'appeal_submitted_confirmation',
            'Appeal submitted', 'Your appeal was submitted and is awaiting review.', null,
            $appeal->reason, 'appeal');
        $firstEndorsement = $endorsementRoute[0] ?? null;
        if ($firstEndorsement) {
            $this->appealEndorsementRequired($request, $appeal, $firstEndorsement, true);
        } else {
            $this->appealReviewers($request, $appeal, $authorized);
        }
    }

    public function appealEndorsementRequired(SpaceRequest $request, Appeal $appeal,
        array $stage, bool $initial = false): void
    {
        $reviewer = User::query()->whereKey($stage['user_id'] ?? 0)
            ->where('active', true)->whereNotNull('email_verified_at')
            ->whereHas('role', fn ($query) => $query->where('code', $stage['role'] ?? ''))
            ->where('department_id', $request->department_id)->first();
        if (! $reviewer || ! $reviewer->role?->personnelAssignments()
            ->where('user_id', $reviewer->id)->where('department_id', $request->department_id)
            ->where('active', true)->exists()) {
            return;
        }

        $roleLabel = ucfirst((string) $stage['role']);
        $this->record($request, $reviewer->id,
            'appeal:'.$appeal->id.':endorsement:'.$stage['stage_number'],
            $initial ? 'appeal_submitted' : 'appeal_endorsement_required',
            'Appeal awaiting '.$roleLabel.' endorsement',
            'Add your supporting endorsement notes before the appeal returns to the rejecting custodian.',
            'appeal');
    }

    public function appealAuthorized(SpaceRequest $request, Appeal $appeal, User $actor, string $reason): void
    {
        $eventKey = 'appeal-resolution:'.$appeal->id;
        $this->owner($request, $eventKey, 'appeal_authorized', 'Appeal authorized for revision',
            'You may revise and resubmit the same request.', $actor, $reason, 'appeal');
        $this->managingPersonnel($request, $eventKey, 'appeal_authorized',
            'Appeal authorized for revision',
            'An appeal involving resources managed by your office was authorized for revision.', $actor, $reason);
    }

    public function revisedReviewers(SpaceRequest $request, callable $authorized): void
    {
        User::query()->where('active', true)->with(['role', 'department', 'office'])->get()
            ->filter($authorized)
            ->each(fn (User $user) => $this->record($request, $user->id,
                'resubmitted:'.$request->workflow_round, 'revised_request_submitted',
                'Revised request awaiting review', 'A revised request is ready for your current approval stage.',
                'request'));
    }

    public function revisedSubmission(SpaceRequest $request, ?array $stage): void
    {
        $this->owner($request, 'resubmitted:'.$request->workflow_round,
            'revised_request_confirmation', 'Request resubmitted',
            'Your revised request was submitted and is awaiting approval.');
        $this->stageReviewers($request, $stage, 'resubmitted:'.$request->workflow_round,
            'revised_request_submitted', 'Revised request awaiting review',
            'A revised request is ready for your current approval stage.');
    }

    private function stageReviewers(SpaceRequest $request, ?array $stage, string $eventKey,
        string $type, string $title, string $text): void
    {
        if ($stage === null) {
            return;
        }
        $this->usersForReviewers($stage['reviewers'] ?? [])->reject(fn (User $user) => (int) $user->id === (int) $request->requester_id)->each(fn (User $user) => $this->record($request, $user->id, $eventKey.':reviewer:'.$user->id,
            $type, $title, $text, 'approval'));
    }

    private function usersForReviewers(array $reviewers): Collection
    {
        $users = collect();
        foreach ($reviewers as $reviewer) {
            $query = User::query()->where('active', true)->whereNotNull('email_verified_at')
                ->whereHas('role', fn ($role) => $role->where('code', $reviewer['role'] ?? ''));
            if (isset($reviewer['user_id'])) {
                $query->whereKey($reviewer['user_id']);
            }
            if (isset($reviewer['office_id'])) {
                $query->where('office_id', $reviewer['office_id']);
            }
            $users = $users->merge($query->with(['role', 'department', 'office'])->get());
        }

        return $users->unique('id')->values();
    }

    private function routeReviewers(SpaceRequest $request): Collection
    {
        $stage = app(RequestApprovalService::class)->currentStage($request);
        $assigned = $this->usersForReviewers($stage['reviewers'] ?? []);
        $pastActors = User::query()->whereIn('id', $request->approvalActions()->pluck('actor_id'))
            ->where('active', true)->whereNotNull('email_verified_at')
            ->with(['role', 'department', 'office'])->get();

        return $assigned->merge($pastActors)->unique('id')->values();
    }

    private function managingPersonnel(SpaceRequest $request, string $eventKey, string $type,
        string $title, string $text, ?User $actor = null, ?string $reason = null): void
    {
        $resourceIds = array_filter(array_merge(
            [$request->service_resource_id], $request->selectedFacilities()->pluck('id')->all(),
            $request->items()->pluck('resource_id')->all(),
            $request->linkedChild?->items()->pluck('resource_id')->all() ?? [],
        ));
        $resources = Resource::query()->whereIn('id', $resourceIds)->get();
        $officeIds = $resources->pluck('office_id')->filter()->unique();
        if ($officeIds->isEmpty()) {
            return;
        }
        $policy = app(ResourcePolicy::class);
        User::query()->where('active', true)->whereNotNull('email_verified_at')
            ->whereIn('office_id', $officeIds)->with(['role', 'department', 'office'])->get()
            ->filter(fn (User $user) => $resources->contains(fn (Resource $resource) => $policy->owns($user, $resource)))
            ->filter(fn (User $user) => (int) $user->id !== (int) $request->requester_id)
            ->each(fn (User $user) => $this->record($request, $user->id,
                $eventKey, $type, $title, $text,
                $user->can('view', $request) ? 'approval' : 'resource', $actor, $reason));
    }

    private function record(SpaceRequest $request, int $recipientId, string $eventKey, string $type,
        string $title, string $text, string $action, ?User $actor = null, ?string $reason = null): void
    {
        $resources = Resource::query()->whereIn('id', array_filter(array_merge(
            [$request->service_resource_id], $request->selectedFacilities()->pluck('id')->all(),
            $request->items()->pluck('resource_id')->all(),
            $request->linkedChild?->items()->pluck('resource_id')->all() ?? [],
        )))->get();
        $resource = $resources->pluck('name')->join(', ');
        $managedResource = $action === 'resource' ? $resources->first(fn (Resource $candidate) => app(ResourcePolicy::class)->owns(User::findOrFail($recipientId), $candidate)) : null;
        $id = Uuid::uuid5(Uuid::NAMESPACE_URL,
            'dwcc-space-pass:request:'.$request->id.':'.$eventKey.':user:'.$recipientId)->toString();
        Notification::query()->firstOrCreate(['id' => $id], [
            'type' => $type, 'notifiable_type' => User::class, 'notifiable_id' => $recipientId,
            'request_id' => $request->id, 'delivery_channel' => 'database', 'delivery_status' => 'created',
            'data' => ['title' => $title, 'text' => $text, 'reference' => $request->public_reference,
                'request_type' => $request->type, 'status' => $request->status,
                'purpose' => $request->purpose, 'resource' => $resource ?: 'Not specified',
                'rejecting_role' => $actor?->role?->name, 'reason' => $reason,
                'action' => $action, 'event_key' => $eventKey,
                'resource_id' => $managedResource?->id,
                'url' => $action === 'approval' ? NotificationDestination::relativeRoute('approvals.show', $request)
                    : ($action === 'appeal' ? NotificationDestination::relativeRoute('appeals.show', $request)
                        : ($action === 'resource' && $managedResource ? NotificationDestination::relativeRoute('resources.show', $managedResource)
                            : NotificationDestination::relativeRoute('requests.show', $request)))],
        ]);
    }
}
