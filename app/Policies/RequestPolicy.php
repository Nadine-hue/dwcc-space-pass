<?php

namespace App\Policies;

use App\Models\Request as SpaceRequest;
use App\Models\User;
use App\Services\RequestApprovalService;
use App\Services\RequestLifecycleService;

class RequestPolicy
{
    public function __construct(private readonly RequestApprovalService $approvals,
        private readonly RequestLifecycleService $lifecycle) {}

    public function create(User $user, string $type): bool
    {
        return $user->active && in_array($type, ['Facility', 'Equipment', 'Service'], true)
            && in_array($user->role?->code, ['student', 'adviser', 'dean'], true)
            && ! $user->hasUnresolvedConditionIssue();
    }

    public function appeal(User $user, SpaceRequest $request): bool
    {
        return $this->lifecycle->canAppeal($user, $request);
    }

    public function view(User $user, SpaceRequest $request): bool
    {
        $root = $request->parent ?: $request;

        return $this->approvals->canViewReview($user, $root)
            || $this->lifecycle->canEndorseAppeal($user, $root)
            || $this->lifecycle->canResolveAppeal($user, $root)
            || $this->lifecycle->canRevoke($user, $root);
    }

    public function update(User $user, SpaceRequest $request): bool
    {
        if (! $user->active || (int) $request->requester_id !== (int) $user->id || $request->parent_request_id !== null) {
            return false;
        }
        if ($request->status === 'Returned for Revision') {
            return true;
        }
        if (! in_array($request->status, ['Draft', 'Submitted', 'Pending Approval'], true)) {
            return false;
        }

        return ! $request->approvals()->where('workflow_round', $request->workflow_round)->exists();
    }

    public function delete(User $user, SpaceRequest $request): bool
    {
        return $user->active
            && in_array($user->role?->code, ['student', 'adviser', 'dean'], true)
            && (int) $request->requester_id === (int) $user->id
            && $request->parent_request_id === null
            && in_array($request->type, ['Facility', 'Equipment', 'Service'], true)
            && $request->status === 'Draft';
    }
}
