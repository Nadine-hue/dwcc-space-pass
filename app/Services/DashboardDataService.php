<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\User;
use App\Support\EquipmentAccountabilityStatus;
use Illuminate\Database\Eloquent\Builder;

class DashboardDataService
{
    public function __construct(private readonly RequestApprovalService $approvals) {}

    public function for(User $user): array
    {
        $requests = $this->visibleRequests($user)
            ->with(['facilityResource', 'facilities.office', 'items.resource.office', 'items.movements', 'items.incidents'])
            ->latest()
            ->get();
        $operationalRequests = $requests;
        $requests = $requests->filter(fn (SpaceRequest $request) => $request->parent_request_id === null)->values();
        if (! in_array($user->role?->code, ['student', 'system_administrator'], true)) {
            $requests = $requests->filter(fn (SpaceRequest $request) =>
                $this->approvals->canViewReview($user, $request))->values();
        }
        $now = now();
        $upcoming = $requests->filter(fn (SpaceRequest $request): bool => $request->ends_at?->gte($now)
            && in_array($request->status, ['Submitted', 'Pending Approval', 'Approved'], true))
            ->sortBy('starts_at')
            ->take(6)
            ->values();
        $notifications = Notification::query()
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id)
            ->with(['request', 'requesterDecisionCycle'])
            ->latest()
            ->limit(3)
            ->get();

        return [
            'cards' => $this->cards($user, $requests, $operationalRequests),
            'requests' => $requests->take(4)->values(),
            'upcoming' => $upcoming,
            'notifications' => $notifications,
            'auditEvents' => collect(),
            'resources' => $this->resources($user),
            'roleDescription' => $this->roleDescription($user),
            'hasWorkflowData' => $requests->isNotEmpty(),
        ];
    }

    private function visibleRequests(User $user): Builder
    {
        $query = SpaceRequest::query();
        $role = $user->role?->code;

        if ($role === 'system_administrator') {
            return $query->whereRaw('1 = 0');
        }

        if ($role === 'student') {
            return $query->where('requester_id', $user->id);
        }

        if (in_array($role, ['adviser', 'dean'], true)) {
            return $query->where(function (Builder $scope) use ($user): void {
                $scope->where('requester_id', $user->id)
                    ->when($user->department_id !== null, function (Builder $assignedDepartment) use ($user): void {
                        $assignedDepartment
                            ->orWhere(function (Builder $department) use ($user): void {
                                $department->where('department_id', $user->department_id)
                                    ->where('type', 'Facility');
                            })
                            ->orWhere(function (Builder $linkedEquipment) use ($user): void {
                                $linkedEquipment->where('type', 'Equipment')
                                    ->whereHas('parent', function (Builder $parent) use ($user): void {
                                        $parent->where('type', 'Facility')
                                            ->where('department_id', $user->department_id);
                                    });
                            });
                    });
            });
        }

        if ($role === 'vpa') {
            return $query->where(function (Builder $scope): void {
                $scope->where('type', 'Facility')
                    ->orWhere(function (Builder $linkedEquipment): void {
                        $linkedEquipment->where('type', 'Equipment')
                            ->whereHas('parent', fn (Builder $parent) => $parent->where('type', 'Facility'));
                    });
            });
        }

        return $query->where(function (Builder $scope) use ($user): void {
            $scope->whereHas('facilityResource', fn (Builder $resource) => $this->ownedResourceScope($resource, $user))
                ->orWhereHas('facilities', fn (Builder $resource) => $this->ownedResourceScope($resource, $user))
                ->orWhereHas('items.resource', fn (Builder $resource) => $this->ownedResourceScope($resource, $user));
        });
    }

    private function cards(User $user, $requests, $operationalRequests): array
    {
        $role = $user->role?->code;
        if ($role === 'system_administrator') {
            return [
                ['label' => 'Total Users', 'value' => User::count()],
                ['label' => 'Active Users', 'value' => User::where('active', true)->count()],
                ['label' => 'Students', 'value' => User::whereHas('role', fn (Builder $query) => $query->where('code', 'student'))->count()],
                ['label' => 'Personnel', 'value' => User::whereHas('role', fn (Builder $query) => $query->whereNotIn('code', ['student', 'adviser']))->count()],
                ['label' => 'Inactive Users', 'value' => User::where('active', false)->count()],
                ['label' => 'Pending Deactivation Requests', 'value' => \App\Models\DeactivationRequest::where('status', 'Pending')->count()],
            ];
        }

        $pending = ! in_array($role, ['student', 'system_administrator'], true)
            ? $requests->filter(fn (SpaceRequest $request) => $this->approvals->canAct($user, $request))->count()
            : $requests->whereIn('status', ['Submitted', 'Pending Approval'])->count();
        if (in_array($role, ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'], true)) {
            $resources = $this->resources($user);
            $borrowed = $overdue = 0;
            foreach ($operationalRequests as $request) {
                foreach ($request->items as $item) {
                    if (! $item->resource || ! $this->ownsResource($item->resource, $user)) continue;

                    if ($request->type === 'Equipment' && $request->parent_request_id === null) {
                        $balance = EquipmentAccountabilityStatus::for($item, $request);
                        $borrowed += $balance['confirmedOutstanding'];
                        $overdue += (int) $balance['overdue'];
                    } else {
                        $custody = max(0, $item->released_quantity - $item->returned_quantity - $item->lost_quantity);
                        $borrowed += $custody;
                        $overdue += (int) ($custody > 0 && $request->ends_at?->isPast());
                    }
                }
            }
            return [
                ['label' => 'Pending Requests', 'value' => $pending],
                ['label' => 'Active Resources', 'value' => $resources->where('active', true)->count()],
                ['label' => 'Borrowed Units', 'value' => $borrowed],
                ['label' => 'Overdue Items', 'value' => $overdue],
            ];
        }

        $personalRequests = $role === 'adviser'
            ? $requests->where('requester_id', $user->id) : $requests;
        return [
            ['label' => 'Total Requests', 'value' => $personalRequests->count()],
            ['label' => $role === 'adviser' ? 'Pending Reviews' : 'Pending Requests', 'value' => $pending],
            ['label' => 'Approved Requests', 'value' => $personalRequests->where('status', 'Approved')->count()],
            ['label' => 'Rejected Requests', 'value' => $personalRequests->where('status', 'Rejected')->count()],
        ];
    }

    private function resources(User $user)
    {
        return Resource::query()
            ->whereHas('office', fn (Builder $office) => $this->ownedOfficeScope($office, $user))
            ->get();
    }

    private function ownsResource(Resource $resource, User $user): bool
    {
        return (int) $resource->office_id === (int) $user->office_id
            && $resource->office?->active === true
            && (int) $resource->office?->manager_role_id === (int) $user->role_id;
    }

    private function ownedResourceScope(Builder $resource, User $user): void
    {
        $resource->where('office_id', $user->office_id)
            ->whereHas('office', fn (Builder $office) => $this->ownedOfficeScope($office, $user));
    }

    private function ownedOfficeScope(Builder $office, User $user): void
    {
        $office->whereKey($user->office_id)
            ->where('active', true)
            ->where('manager_role_id', $user->role_id);
    }

    private function roleDescription(User $user): string
    {
        return match ($user->role?->code) {
            'student' => 'Own facility requests, equipment borrowing, appeals and personal reports.',
            'adviser' => 'Assigned department endorsements and own requests.',
            'dean' => 'Assigned department facility and LOI reviews.',
            'vpa' => 'Final facility and linked-equipment approval.',
            'comlab' => 'COMLAB facilities and equipment, schedules, custody and returns.',
            'isso' => 'AVR, Gymnasium and ISSO equipment, schedules, custody and returns.',
            'properties_personnel' => 'Small Projector inventory, custody, returns and incidents.',
            'gs_supervisor' => 'Chairs, tables and fans with quantity accountability.',
            'isso_lights_sounds' => 'Sound, Light and LED Wall equipment, schedules, custody, returns, incidents and reports.',
            'system_administrator' => 'Account management and configuration; reservation history and event logs are restricted.',
            default => 'Authenticated Space Pass workspace.',
        };
    }
}
