<?php

namespace App\Http\Controllers;

use App\Models\AuditEvent;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\ResourceUnavailability;
use App\Models\ScheduleBlock;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Services\AvailabilityService;
use App\Support\RequestStatus;
use App\Support\ReservationInterval;
use App\Support\ReservationTimePolicy;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ScheduleBlock::class);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $role = $user->role?->code;
        $managerRoles = ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'];
        $managerOffice = in_array($role, $managerRoles, true)
            ? app(ResourcePolicy::class)->managerOffice($user)
            : null;
        if (in_array($role, $managerRoles, true) && ! $managerOffice) {
            abort(403);
        }
        if (in_array($role, $managerRoles, true) && $request->routeIs('calendar')) {
            abort(404);
        }

        $modes = match ($role) {
            'comlab', 'isso' => ['Facility', 'Equipment'],
            'properties_personnel', 'gs_supervisor' => ['Equipment'],
            'isso_lights_sounds' => ['Equipment', 'Service'],
            'student', 'adviser', 'dean', 'vpa', 'system_administrator' => ['Facility'],
            default => [],
        };
        abort_if($modes === [], 403);

        $requestedMode = $request->query('mode');
        if ($requestedMode !== null && (! is_string($requestedMode) || ! in_array($requestedMode, $modes, true))) {
            abort(403);
        }
        $mode = $requestedMode ?? $modes[0];

        $statusFilterOptions = [
            'All schedule states',
            'Temporary reservation',
            'Confirmed',
            'Institutional priority',
            'Unavailable',
        ];
        $requestedStatusFilter = $request->query('status_filter');
        $statusFilter = is_string($requestedStatusFilter) && in_array($requestedStatusFilter, $statusFilterOptions, true)
            ? $requestedStatusFilter
            : $statusFilterOptions[0];
        $requestStatuses = $this->requestStatusesForCalendarFilter($statusFilter);

        $view = in_array($request->query('view'), ['monthly', 'weekly', 'daily'], true) ? $request->query('view') : 'monthly';
        $date = $this->calendarDate($request->query('date'), $request->query('month'));
        $month = $date->startOfMonth();
        $from = match ($view) {
            'weekly' => $date->startOfWeek(CarbonImmutable::MONDAY),
            'daily' => $date->startOfDay(),
            default => $month->startOfWeek(CarbonImmutable::MONDAY),
        };
        $to = match ($view) {
            'weekly' => $from->addWeek(),
            'daily' => $from->addDay(),
            default => $from->addDays(42),
        };

        $resourceQuery = Resource::query()->with('office.managerRole')->where('kind', $mode);
        if ($managerOffice) {
            $resourceQuery->where('office_id', $managerOffice->id);
        }
        $resources = $resourceQuery->orderBy('name')->orderBy('id')->get();
        $visibleResourceIds = $request->integer('resource_id') > 0
            ? [$request->integer('resource_id')]
            : $resources->modelKeys();
        $selectedResource = $request->integer('resource_id') ?: null;
        if ($selectedResource && ! $resources->contains('id', $selectedResource)) {
            abort(404);
        }
        $scheduleResources = $resources->filter(fn (Resource $resource) => Gate::forUser($user)->allows('create', [ScheduleBlock::class, $resource]));
        $events = collect();

        if ($requestStatuses !== [] && $mode === 'Facility') {
            $facilityRequests = SpaceRequest::query()
                ->with([
                    'facilityResource.office.managerRole',
                    'facilities.office.managerRole',
                    'linkedChild.items.resource.office.managerRole',
                ])
                ->where('type', 'Facility')
                ->whereNull('parent_request_id')
                ->whereIn('status', $requestStatuses)
                ->whereNotNull('starts_at')->whereNotNull('ends_at')
                ->where('starts_at', '<', $to)->where('ends_at', '>', $from)
                ->where(function ($query) use ($visibleResourceIds): void {
                    $query->whereIn('facility_resource_id', $visibleResourceIds)
                        ->orWhereHas('facilities', fn ($facilities) => $facilities->whereIn('resources.id', $visibleResourceIds));
                })
                ->orderBy('starts_at')->orderBy('id')->get();

            foreach ($facilityRequests as $record) {
                $assignedResources = $record->facilities->keyBy('id');
                if ($record->facilityResource) {
                    $assignedResources->put($record->facilityResource->id, $record->facilityResource);
                }
                foreach ($assignedResources->filter(fn (Resource $resource) => in_array((int) $resource->id, $visibleResourceIds, true)) as $resource) {
                    $event = $this->requestEvent($user, $record, $resource, $managerOffice, $record->starts_at, $record->ends_at, $resource->name);
                    if ($event !== null) {
                        $events->push($event);
                    }
                }
            }
        }

        if ($requestStatuses !== [] && $mode === 'Equipment') {
            $equipmentRequests = SpaceRequest::query()
                ->with([
                    'items' => fn ($query) => $query->where('fulfillment_status', 'Active')
                        ->whereIn('resource_id', $visibleResourceIds)
                        ->with('resource.office.managerRole'),
                    'parent',
                ])
                ->where('type', 'Equipment')
                ->where(function ($query) use ($requestStatuses): void {
                    $query->where(fn ($standalone) => $standalone->whereNull('parent_request_id')->whereIn('status', $requestStatuses))
                        ->orWhereHas('parent', fn ($parent) => $parent->whereIn('status', $requestStatuses));
                })
                ->whereHas('items', fn ($query) => $query->where('fulfillment_status', 'Active')
                    ->whereIn('resource_id', $visibleResourceIds)
                    ->whereHas('resource', fn ($resource) => $resource->where('kind', 'Equipment')))
                ->where(function ($query) use ($from, $to): void {
                    $query->where(fn ($standalone) => $standalone->whereNull('parent_request_id')
                        ->whereNotNull('starts_at')->whereNotNull('ends_at')
                        ->where('starts_at', '<', $to)->where('ends_at', '>', $from))
                        ->orWhereHas('parent', fn ($parent) => $parent->whereNotNull('starts_at')->whereNotNull('ends_at')
                            ->where('starts_at', '<', $to)->where('ends_at', '>', $from));
                })
                ->orderBy('starts_at')->orderBy('id')->get();

            foreach ($equipmentRequests as $record) {
                $requestDetails = $record->parent ?? $record;
                $startsAt = $requestDetails->starts_at;
                $endsAt = $requestDetails->ends_at;
                foreach ($record->items->unique('resource_id') as $item) {
                    if (! $item->resource) {
                        continue;
                    }
                    $event = $this->requestEvent(
                        $user,
                        $requestDetails,
                        $item->resource,
                        $managerOffice,
                        $startsAt,
                        $endsAt,
                        $item->resource->name.' (Qty: '.$item->requested_quantity.')'
                    );
                    if ($event !== null) {
                        $events->push($event);
                    }
                }
            }
        }

        if ($requestStatuses !== [] && $mode === 'Service') {
            $serviceRequests = SpaceRequest::query()->with('serviceResource.office.managerRole')
                ->where('type', 'Service')
                ->whereNull('parent_request_id')
                ->whereIn('status', $requestStatuses)
                ->whereIn('service_resource_id', $visibleResourceIds)
                ->whereNotNull('starts_at')->whereNotNull('ends_at')
                ->where('starts_at', '<', $to)->where('ends_at', '>', $from)
                ->orderBy('starts_at')->orderBy('id')->get();

            foreach ($serviceRequests as $record) {
                if ($record->serviceResource) {
                    $event = $this->requestEvent(
                        $user,
                        $record,
                        $record->serviceResource,
                        $managerOffice,
                        $record->starts_at,
                        $record->ends_at,
                        $record->serviceResource->name
                    );
                    if ($event !== null) {
                        $events->push($event);
                    }
                }
            }
        }

        $blocks = collect();
        if ($mode === 'Facility' && in_array($statusFilter, ['All schedule states', 'Confirmed', 'Institutional priority', 'Unavailable'], true)) {
            $blockQuery = ScheduleBlock::query()->with('resource')->where('active', true)
                ->whereIn('resource_id', $visibleResourceIds)
                ->where('starts_at', '<', $to)->where('ends_at', '>', $from);
            if ($statusFilter === 'Institutional priority') {
                $blockQuery->whereIn('kind', ['Institutional Priority', 'Institutional priority']);
            } elseif ($statusFilter === 'Unavailable') {
                $blockQuery->where('kind', 'Unavailable');
            }
            $blocks = $blockQuery->orderBy('starts_at')->orderBy('id')->get();
        }

        $unavailability = collect();
        if (in_array($statusFilter, ['All schedule states', 'Unavailable'], true)) {
            $unavailability = ResourceUnavailability::query()->with('resource')
                ->where('active', true)->whereIn('resource_id', $visibleResourceIds)
                ->where('starts_at', '<', $to)->where('ends_at', '>', $from)
                ->orderBy('starts_at')->orderBy('id')->get();
        }

        $events = $blocks->map(fn (ScheduleBlock $block) => [
            'type' => 'schedule', 'resource' => $block->resource?->name ?? 'Facility', 'title' => $block->title,
            'purpose' => null, 'status' => $block->kind, 'starts_at' => $block->starts_at, 'ends_at' => $block->ends_at,
        ])->concat($unavailability->map(fn (ResourceUnavailability $period) => [
            'type' => 'unavailability', 'resource' => $period->resource?->name ?? $mode,
            'title' => $mode.' unavailable', 'purpose' => null, 'status' => 'Unavailable',
            'starts_at' => $period->starts_at, 'ends_at' => $period->ends_at,
        ]))->concat($events)->sortBy(fn (array $event) => $event['starts_at'])->values();

        return view('calendar.index', [
            'month' => $month, 'date' => $date, 'viewMode' => $view,
            'events' => $events, 'resources' => $resources, 'scheduleResources' => $scheduleResources,
            'selectedResource' => $selectedResource,
            'calendarStart' => $from, 'calendarEnd' => $to,
            'modes' => $modes, 'mode' => $mode, 'statusFilter' => $statusFilter,
            'statusFilterOptions' => $statusFilterOptions,
            'isSchedule' => $request->routeIs('schedule'),
            'canSchedule' => Gate::allows('create', ScheduleBlock::class),
        ]);
    }

    public function schedule(Request $request): View
    {
        Gate::authorize('viewAny', ScheduleBlock::class);

        return $this->index($request);
    }

    public function store(Request $request, AvailabilityService $availability)
    {
        $validator = Validator::make($request->all(), [
            'resource_id' => ['required', 'integer', 'exists:resources,id'],
            'kind' => ['required', 'string', 'in:Institutional Priority,Institutional priority,Unavailable'],
            'starts_at' => ['required', 'date'], 'ends_at' => ['required', 'date', 'after:starts_at'],
            'title' => ['required', 'string', 'max:255'], 'reason' => ['required', 'string', 'max:5000'],
        ]);
        $data = $validator->validate();

        $actor = $request->user();
        $resource = Resource::query()->with('office')->findOrFail($data['resource_id']);
        Gate::authorize('create', [$this->scheduleBlockClass(), $resource]);
        $institutionalPriority = in_array($data['kind'], ['Institutional Priority', 'Institutional priority'], true)
            && in_array($actor->role?->code, ['comlab', 'isso'], true);
        $timeErrors = app(ReservationTimePolicy::class)->errors(
            $data['starts_at'], $data['ends_at'], 'Facility', $institutionalPriority
        );
        if ($timeErrors !== []) {
            throw ValidationException::withMessages($timeErrors);
        }

        $block = DB::transaction(function () use ($actor, $resource, $data, $availability, $institutionalPriority) {
            $lockedResource = Resource::query()->with('office')->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            Gate::authorize('create', [$this->scheduleBlockClass(), $lockedResource]);
            $timeErrors = app(ReservationTimePolicy::class)->errors(
                $data['starts_at'], $data['ends_at'], 'Facility', $institutionalPriority
            );
            if ($timeErrors !== []) {
                throw ValidationException::withMessages($timeErrors);
            }
            $interval = ReservationInterval::from($data['starts_at'], $data['ends_at']);
            $result = $availability->facility($lockedResource, $interval->startsAt, $interval->endsAt);
            if (! $result->available) {
                throw ValidationException::withMessages(['starts_at' => $result->conflicts[0]->message ?? 'The facility is not available for this period.']);
            }

            $block = ScheduleBlock::create([
                'resource_id' => $lockedResource->id, 'kind' => $data['kind'],
                'starts_at' => $interval->startsAt, 'ends_at' => $interval->endsAt,
                'title' => $data['title'], 'reason' => $data['reason'], 'created_by' => $actor->id, 'active' => true,
            ]);
            AuditEvent::create([
                'actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code,
                'actor_department_snapshot' => $actor->department?->code, 'action' => 'schedule_block.created',
                'auditable_type' => ScheduleBlock::class, 'auditable_id' => $block->id, 'outcome' => 'success',
                'details' => ['resource_id' => $lockedResource->id, 'kind' => $block->kind],
                'correlation_id' => (string) Str::uuid(), 'occurred_at' => now(),
            ]);

            return $block;
        });

        return redirect()->route('schedule', ['month' => $block->starts_at->timezone(config('app.timezone'))->format('Y-m')])->with('status', 'Institutional schedule block recorded.');
    }

    private function requestStatusesForCalendarFilter(string $statusFilter): array
    {
        return match ($statusFilter) {
            'All schedule states' => RequestStatus::CALENDAR_VISIBLE,
            'Temporary reservation' => RequestStatus::CALENDAR_TEMPORARY,
            'Confirmed' => RequestStatus::CALENDAR_CONFIRMED,
            default => [],
        };
    }

    private function requestEvent(
        User $user,
        SpaceRequest $request,
        Resource $resource,
        ?Office $managerOffice,
        mixed $startsAt,
        mixed $endsAt,
        string $resourceLabel
    ): ?array {
        $canReveal = $this->canRevealRequest($user, $request, $resource, $managerOffice);
        $calendarStatus = $this->calendarStatus($request, $resource, $canReveal);
        if ($calendarStatus === null) {
            return null;
        }
        $linkedEquipment = [];
        if ($canReveal && $resource->kind === 'Facility' && $request->relationLoaded('linkedChild')) {
            $linkedChild = $request->linkedChild;
            if ($linkedChild !== null) {
                $linkedEquipment = $linkedChild->items
                    ->filter(fn ($item) => ($item->fulfillment_status ?? 'Active') === 'Active'
                        && $item->resource !== null
                        && ($managerOffice === null
                            || ((int) $item->resource->office_id === (int) $managerOffice->id
                                && (int) $item->resource->office?->manager_role_id === (int) $user->role_id)))
                    ->map(fn ($item) => $item->resource->name.' (Qty: '.$item->requested_quantity.')')
                    ->values()
                    ->all();
            }
        }

        return [
            'type' => 'request',
            'resource' => $resourceLabel,
            'title' => $canReveal
                ? ($request->title ?: 'Untitled activity')
                : ($calendarStatus === 'Reserved' ? 'Reserved campus activity' : 'Unavailable schedule'),
            'purpose' => $canReveal ? $request->purpose : null,
            'status' => $calendarStatus,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'linked_equipment' => $linkedEquipment,
        ];
    }

    private function canRevealRequest(User $user, SpaceRequest $request, Resource $resource, ?Office $managerOffice): bool
    {
        $requestDetails = $request->parent_request_id !== null ? ($request->parent ?? $request) : $request;
        $role = $user->role?->code;

        if ((int) $requestDetails->requester_id === (int) $user->id || $role === 'system_administrator') {
            return true;
        }

        if (in_array($role, ['adviser', 'dean'], true)) {
            return $requestDetails->type === 'Facility'
                && $user->department_id !== null
                && $requestDetails->department_id !== null
                && (int) $requestDetails->department_id === (int) $user->department_id;
        }

        if ($role === 'vpa') {
            return $requestDetails->type === 'Facility';
        }

        return $managerOffice !== null
            && in_array($role, ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'], true)
            && (int) $resource->office_id === (int) $managerOffice->id
            && (int) $resource->office?->manager_role_id === (int) $user->role_id;
    }

    private function calendarStatus(SpaceRequest $request, Resource $resource, bool $canReveal): ?string
    {
        if (! $canReveal) {
            $requestDetails = $request->parent_request_id !== null ? ($request->parent ?? $request) : $request;
            $isReserved = match ($resource->kind) {
                'Facility' => RequestStatus::blocksFacility($requestDetails->status),
                'Equipment' => $requestDetails->type === 'Facility'
                    ? RequestStatus::reservesLinkedEquipment($requestDetails->status)
                    : RequestStatus::reservesEquipment($requestDetails->status),
                default => RequestStatus::blocking($requestDetails->status),
            };

            // Nonblocking request history is not an availability event. Hiding it
            // avoids describing a completed, rejected, or cancelled request as unavailable.
            return $isReserved ? 'Reserved' : null;
        }

        if ($request->lifecycle_status && $request->lifecycle_status !== 'Not Started') {
            return $request->lifecycle_status;
        }

        return $request->workflow_status === 'Booked' ? 'Booked' : $request->status;
    }

    private function calendarDate(mixed $date, mixed $month): CarbonImmutable
    {
        if (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            try {
                $parsed = CarbonImmutable::createFromFormat('!Y-m-d', $date, config('app.timezone'));
                if ($parsed && $parsed->format('Y-m-d') === $date) {
                    return $parsed;
                }
            } catch (\Throwable) {
            }
        }

        if (is_string($month) && preg_match('/^\d{4}-\d{2}$/D', $month)) {
            try {
                $parsed = CarbonImmutable::createFromFormat('!Y-m', $month, config('app.timezone'));
                if ($parsed && $parsed->format('Y-m') === $month) {
                    return $parsed;
                }
            } catch (\Throwable) {
            }
        }

        return CarbonImmutable::now(config('app.timezone'))->startOfDay();
    }

    private function scheduleBlockClass(): string
    {
        return ScheduleBlock::class;
    }
}
