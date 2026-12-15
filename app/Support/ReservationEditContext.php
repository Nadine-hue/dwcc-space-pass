<?php

namespace App\Support;

use App\Models\Request;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

final readonly class ReservationEditContext
{
    private function __construct(public User $actor, public Request $request, public ?Request $parent) {}

    public static function authorize(User $actor, Request $request): self
    {
        $freshActor = User::query()->find($actor->getKey());
        $requestQuery = Request::query();
        if (DB::transactionLevel() > 0) {
            $requestQuery->lockForUpdate();
        }
        $freshRequest = $requestQuery->find($request->getKey());
        if (! $freshActor || ! $freshActor->active || ! $freshRequest || (int) $freshRequest->requester_id !== (int) $freshActor->id) {
            throw new AuthorizationException('The request cannot be edited by this actor.');
        }

        // Linked equipment is owned by the facility parent and is never an
        // independently editable request. Callers must invoke this context
        // again inside their mutation transaction after taking the same
        // request/resource locks used by the mutation itself.
        if ($freshRequest->parent_request_id !== null) {
            throw new AuthorizationException('Nested linked requests cannot be edited.');
        }

        if (! in_array($freshRequest->status, ['Draft', 'Submitted', 'Pending Approval', 'Returned for Revision'], true)) {
            throw new AuthorizationException('The request cannot be edited in its current status.');
        }
        if (in_array($freshRequest->status, ['Submitted', 'Pending Approval'], true)
            && $freshRequest->approvals()->where('workflow_round', $freshRequest->workflow_round)->exists()) {
            throw new AuthorizationException('The request cannot be edited after an approval has been recorded.');
        }

        $parent = null;
        if ($freshRequest->type === 'Facility') {
            $child = Request::query()->where('parent_request_id', $freshRequest->id)->first();
            if ($child && ($child->type !== 'Equipment' || (int) $child->requester_id !== (int) $freshRequest->requester_id)) {
                throw new AuthorizationException('The linked equipment relationship is invalid.');
            }
        }

        return new self($freshActor, $freshRequest, $parent);
    }

    /** The approval service uses this only after locking the canonical hold. */
    public static function forLockedApproval(Request $request): self
    {
        if (DB::transactionLevel() < 1 || $request->parent_request_id !== null
            || ! in_array($request->status, ['Submitted', 'Pending Approval', 'Awaiting Requester Decision'], true)) {
            throw new AuthorizationException('A current locked reservation is required.');
        }
        $requester = $request->requester;
        if (! $requester) throw new AuthorizationException('The reservation requester is missing.');
        return new self($requester, $request, null);
    }

    public function requestIds(): array
    {
        return array_values(array_unique(array_filter([$this->request->id, $this->parent?->id, $this->request->linkedChild?->id])));
    }
}
