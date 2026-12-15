<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\User;
use App\Support\EquipmentAccountabilityStatus;
use App\Support\RequestDisplayClassification;
use App\Support\RequestStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/** Read-only reporting. Every output is derived from the same authorized row set. */
final class ReservationReportService
{
    public const COLUMNS = ['Request ID', 'Request Type', 'Date Applied', 'Activity / Purpose', 'School', 'Reserved Resource', 'Start', 'End', 'Status', 'Current Stage'];

    public const ACCOUNTABILITY_COLUMNS = ['Equipment', 'Item status', 'Approved', 'Returned', 'Damaged', 'Missing/Lost', 'Remaining to return', 'Overdue', 'Expected return'];

    private const MANAGERS = ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'];

    private const REPORT_TYPES = ['Facility', 'Equipment', 'Service'];

    public function __construct(private readonly RequestApprovalService $approvals) {}

    public function availableTypes(User $user): array
    {
        $types = [
            'Facility' => 'Facility Requests',
            'Equipment' => 'Equipment Requests',
        ];

        if (in_array($user->role?->code, ['isso_lights_sounds', 'system_administrator'], true)) {
            $types['Service'] = 'Technical Service Reports';
        }

        return $types;
    }

    /**
     * Reject known report types before validation can turn an authorization
     * failure into a redirect or an unprocessable-entity response.
     */
    public function authorizeRequestedType(User $user, mixed $type): void
    {
        if (is_string($type) && in_array($type, self::REPORT_TYPES, true)) {
            abort_unless(array_key_exists($type, $this->availableTypes($user)), 403);
        }
    }

    public function defaultType(User $user): string
    {
        return in_array($user->role?->code, ['properties_personnel', 'gs_supervisor', 'isso_lights_sounds'], true) ? 'Equipment' : 'Facility';
    }

    public function results(User $user, array $filters): array
    {
        abort_unless($user->active && $user->hasVerifiedEmail(), 403);
        $type = $filters['type'] ?? $this->defaultType($user);
        abort_unless(array_key_exists($type, $this->availableTypes($user)), 403);
        if (! empty($filters['resource']) && in_array($user->role?->code, self::MANAGERS, true)) {
            abort_unless(Resource::query()->whereKey((int) $filters['resource'])
                ->where('office_id', $user->office_id)
                ->whereHas('office', fn (Builder $office) => $office->where('active', true)
                    ->where('manager_role_id', $user->role_id))->exists(), 403);
        }

        $query = $this->scopedQuery($user, $type)->with([
            'department', 'facilityResource', 'facilities.office', 'serviceResource', 'items.resource.office', 'items.movements', 'items.incidents', 'parent.linkedChild.items', 'linkedChild.items', 'requester',
        ]);
        $this->applyFilters($query, $filters, $user);
        $records = $query->orderByDesc('starts_at')->orderByDesc('id')->get();
        $rows = $records->map(fn (SpaceRequest $record) => $this->row($record, $user));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $paginator = new LengthAwarePaginator($rows->forPage($page, 6)->values(), $rows->count(), 6, $page);
        $paginator->withPath('/reports')->appends(collect($filters)->except('page')->all());

        $counts = [
            'matching' => $records->count(),
            'pending' => $records->whereIn('status', ['Submitted', 'Pending Approval'])->count(),
            'awaiting_requester' => $records->where('status', 'Awaiting Requester Decision')->count(),
            'approved' => $records->where('status', 'Approved')->count(),
            'rejected' => $records->where('status', 'Rejected')->count(),
        ];
        $summaryCards = [
            ['key' => 'matching', 'label' => 'Matching Requests', 'value' => $counts['matching']],
            ['key' => 'pending', 'label' => 'Pending Approval', 'value' => $counts['pending']],
            ['key' => 'approved', 'label' => 'Approved', 'value' => $counts['approved']],
            ['key' => 'rejected', 'label' => 'Rejected', 'value' => $counts['rejected']],
        ];
        $statusDistribution = $records->countBy('status')->sortKeys();
        $monthlyCounts = $records->filter(fn ($record) => $record->starts_at !== null)
            ->countBy(fn ($record) => $record->starts_at->format('Y-m'))->sortKeys();
        $trendStart = $monthlyCounts->keys()->first();
        $trendEnd = $monthlyCounts->keys()->last();

        $monthlyTrend = collect();
        if ($trendStart !== null && $trendEnd !== null) {
            $month = CarbonImmutable::createFromFormat('!Y-m', $trendStart);
            $lastMonth = CarbonImmutable::createFromFormat('!Y-m', $trendEnd);
            while ($month <= $lastMonth) {
                $key = $month->format('Y-m');
                $monthlyTrend->put($key, (int) $monthlyCounts->get($key, 0));
                $month = $month->addMonth();
            }
        }
        $trendPeriod = $monthlyTrend->isEmpty() ? null : (function () use ($trendStart, $trendEnd): string {
            $startLabel = CarbonImmutable::createFromFormat('!Y-m', $trendStart)->format('F Y');
            $endLabel = CarbonImmutable::createFromFormat('!Y-m', $trendEnd)->format('F Y');

            return $startLabel === $endLabel ? $startLabel : $startLabel.' – '.$endLabel;
        })();
        $chartData = [
            'statusDistribution' => $statusDistribution
                ->map(fn (int $count, string $status) => ['status' => $status, 'count' => $count])->values(),
            'monthlyDistribution' => $monthlyTrend
                ->map(fn (int $count, string $month) => [
                    'month' => $month,
                    'month_label' => CarbonImmutable::createFromFormat('!Y-m', $month)->format('M'),
                    'year' => CarbonImmutable::createFromFormat('!Y-m', $month)->format('Y'),
                    'count' => $count,
                ])->values(),
        ];
        $accountability = $this->accountability($records, $user);

        return compact('type', 'records', 'rows', 'paginator', 'counts', 'summaryCards', 'chartData', 'accountability', 'trendPeriod') + [
            'types' => $this->availableTypes($user),
            'statuses' => RequestStatus::ALL,
            'departments' => Department::query()->whereIn('id', $records->pluck('department_id')->filter()->unique())->orderBy('name')->get(),
            'resources' => $this->resourceOptions($records, $user),
            'statusDistribution' => $statusDistribution,
            'monthlyTrend' => $monthlyTrend,
        ];
    }

    private function scopedQuery(User $user, string $type): Builder
    {
        $role = $user->role?->code;
        $query = SpaceRequest::query()->where('type', $type);
        if ($role === 'system_administrator') {
            return $query;
        }
        if ($role === 'student') {
            return $query->where('requester_id', $user->id);
        }

        if ($role === 'adviser' || $role === 'dean') {
            return $query->where(function (Builder $q) use ($user, $role, $type): void {
                if (in_array($role, ['adviser', 'dean'], true)) {
                    $q->where('requester_id', $user->id);
                }
                if ($user->department_id !== null) {
                    if ($type === 'Facility') {
                        $q->orWhere('department_id', $user->department_id);
                    }
                    if ($type === 'Equipment') {
                        $q->orWhereHas('parent', fn (Builder $parent) => $parent
                            ->where('type', 'Facility')->where('department_id', $user->department_id));
                    }
                }
            });
        }
        if ($role === 'vpa') {
            return $query->where(fn (Builder $q) => $q->where('type', 'Facility')
                ->orWhereHas('parent', fn (Builder $parent) => $parent->where('type', 'Facility')));
        }

        if (in_array($role, self::MANAGERS, true)) {
            // Office assignment must still match the active office's manager role.
            $office = $user->office()->where('active', true)->where('manager_role_id', $user->role_id)->first();
            if (! $office) {
                return $query->whereRaw('1 = 0');
            }
            if ($type === 'Facility') {
                return $query->where(fn (Builder $scope) => $scope
                    ->whereHas('facilityResource', fn (Builder $r) => $r->where('office_id', $office->id))
                    ->orWhereHas('facilities', fn (Builder $r) => $r->where('office_id', $office->id)));
            }
            if ($type === 'Service') {
                return $query->whereHas('serviceResource', fn (Builder $r) => $r->where('office_id', $office->id));
            }

            return $query->whereHas('items.resource', fn (Builder $r) => $r->where('office_id', $office->id));
        }

        return $query->whereRaw('1 = 0');
    }

    private function applyFilters(Builder $query, array $filters, User $user): void
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['department'])) {
            $query->where('department_id', (int) $filters['department']);
        }
        if (! empty($filters['resource'])) {
            $resourceId = (int) $filters['resource'];
            $query->where(fn (Builder $q) => $q->where('facility_resource_id', $resourceId)
                ->orWhereHas('facilities', fn (Builder $facilities) => $facilities->where('resources.id', $resourceId))
                ->orWhere('service_resource_id', $resourceId)
                ->orWhereHas('items', fn (Builder $items) => $items->where('resource_id', $resourceId)));
        }
        if (! empty($filters['from'])) {
            $query->whereDate('ends_at', '>=', $filters['from']);
        }
        if (! empty($filters['to'])) {
            $query->whereDate('starts_at', '<=', $filters['to']);
        }
        if (! empty($filters['after'])) {
            $query->whereTime('starts_at', '>=', $filters['after']);
        }
        if (! empty($filters['before'])) {
            $query->whereTime('starts_at', '<=', $filters['before']);
        }
        if (! empty($filters['search'])) {
            $term = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['search']).'%';
            $query->where(function (Builder $q) use ($term, $user): void {
                $q->where('public_reference', 'like', $term)
                    ->orWhere('title', 'like', $term)
                    ->orWhere('purpose', 'like', $term)
                    ->orWhereHas('items.resource', fn (Builder $r) => $r->where('name', 'like', $term))
                    ->orWhereHas('facilityResource', fn (Builder $r) => $r->where('name', 'like', $term))
                    ->orWhereHas('facilities', fn (Builder $r) => $r->where('name', 'like', $term))
                    ->orWhereHas('serviceResource', fn (Builder $r) => $r->where('name', 'like', $term));

                if ($user->role?->code !== 'student') {
                    $q->orWhere('requester_name_snapshot', 'like', $term)
                        ->orWhere('department_snapshot', 'like', $term);
                }
            });
        }
    }

    private function row(SpaceRequest $request, User $user): array
    {
        $root = $request->parent ?: $request;
        $stage = in_array($root->status, ['Submitted', 'Pending Approval'], true)
            ? $this->approvals->currentStage($root) : null;
        $visibleItems = $request->items->when(in_array($user->role?->code, self::MANAGERS, true),
            fn (Collection $items) => $items->filter(fn ($item) => (int) $item->resource?->office_id === (int) $user->office_id));
        $resource = match ($request->type) {
            'Facility' => $request->selectedFacilities()
                ->when(in_array($user->role?->code, self::MANAGERS, true),
                    fn (Collection $facilities) => $facilities->filter(fn ($facility) => (int) $facility->office_id === (int) $user->office_id))
                ->pluck('name')->implode('; '),
            'Service' => $request->serviceResource?->name ?? '',
            default => $visibleItems->map(fn ($item) => ($item->resource?->name ?? 'Unknown equipment').' × '.$item->requested_quantity)->implode('; '),
        };

        return [
            $request->public_reference ?? (string) $request->id,
            RequestDisplayClassification::label($request),
            $request->applied_on?->format('Y-m-d') ?? '',
            $request->title ?: ($request->purpose ?? ''),
            $request->department?->name ?? $request->department_snapshot ?? '',
            $resource,
            $request->starts_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') ?? '',
            $request->ends_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') ?? '',
            $request->status,
            $stage['label'] ?? ($root->status === 'Approved' || $root->status === 'Completed' ? 'Completed' : $root->status),
        ];
    }

    private function accountability(Collection $records, User $user): Collection
    {
        return $records->flatMap(fn (SpaceRequest $request) => $request->items
            ->filter(fn ($item) => ! in_array($user->role?->code, self::MANAGERS, true)
                || (int) $item->resource?->office_id === (int) $user->office_id)
            ->map(function ($item) use ($request) {
                $accountability = EquipmentAccountabilityStatus::for($item, $request);

                return [
                    'equipment' => $item->resource?->name ?? 'Unknown equipment',
                    'status' => $request->attendance_status === 'No Show' ? 'Reservation no-show' : ($accountability['label'] ?? '—'),
                    'requested' => $accountability['approved'] ?? $accountability['requested'],
                    'returned' => $accountability['returned'],
                    'damaged' => $accountability['damaged'],
                    'lost' => $accountability['lost'],
                    'outstanding' => $accountability['outstanding'],
                    'overdue' => $accountability['overdue'],
                    'expected' => $request->ends_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') ?? '',
                ];
            }))->values();
    }

    private function resourceOptions(Collection $records, User $user): Collection
    {
        $ids = $records->flatMap(fn (SpaceRequest $record) => $record->selectedFacilities()->pluck('id'))
            ->merge($records->pluck('service_resource_id'))
            ->merge($records->flatMap(fn ($r) => $r->items->pluck('resource_id')))->filter()->unique();

        return Resource::query()->whereIn('id', $ids)
            ->when(in_array($user->role?->code, self::MANAGERS, true), fn (Builder $q) => $q->where('office_id', $user->office_id))
            ->orderBy('name')->get();
    }
}
