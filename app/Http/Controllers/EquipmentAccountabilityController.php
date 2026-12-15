<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordEquipmentMovementRequest;
use App\Models\RequestItem;
use App\Models\EquipmentIncident;
use App\Models\ConditionLog;
use App\Policies\ResourcePolicy;
use App\Services\EquipmentAccountabilityService;
use App\Support\EquipmentAccountabilityStatus;
use App\Support\EquipmentInspectionCatalog;
use App\Support\EquipmentSetMovementLedger;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class EquipmentAccountabilityController extends Controller
{
    public function show(RequestItem $item, Request $request, ResourcePolicy $policy)
    {
        $item->load(['resource.office', 'resource.serials', 'resource.setInstances.components', 'resource.setInstances.propertyCode',
            'request.requester', 'request.parent.requester', 'movements.actor', 'incidents.movement', 'incidents.resolver']);
        $admin = $request->user()->role?->code === 'system_administrator';
        abort_unless($policy->viewAny($request->user()) && ($admin || $policy->owns($request->user(), $item->resource)), 403);
        $root = $item->request->parent ?: $item->request;
        $accountability = EquipmentAccountabilityStatus::for($item, $root);
        $catalog = new EquipmentInspectionCatalog($item);
        $choices = $catalog->choices();
        $releaseChoices = collect();
        $facilityAllows = $item->resource->borrow_mode !== 'facility_only'
            || ($root->type === 'Facility' && $root->selectedFacilities()->contains('id', (int) $item->resource->facility_resource_id));
        if ($catalog->mode($choices) === 'set' && $item->resource->active && $facilityAllows) {
            $outstandingSets = EquipmentSetMovementLedger::outstandingSetIds($item->resource);
            $requiredComponents = ['System unit', 'Monitor', 'Keyboard', 'Mouse'];
            $releaseChoices = $choices->reject(function (array $choice) use ($item, $outstandingSets, $requiredComponents): bool {
                $set = $item->resource->setInstances->firstWhere('id', $choice['id']);
                if (! $set || isset($outstandingSets[(int) $set->id]) || ! $set->active
                    || $set->temporary_unavailability_reason !== null || $set->temporarily_unavailable_at !== null
                    || in_array($set->condition, ['Lost', 'Missing', 'Unusable'], true)) return true;
                foreach ($requiredComponents as $required) {
                    if (! $choice['components']->contains(fn ($component) => mb_strtolower(trim($component->component_type)) === mb_strtolower($required)
                        && $component->active && ! in_array($component->condition, ['Lost', 'Missing', 'Unusable'], true))) return true;
                }
                return false;
            });
        }
        return view('equipment-accountability.show', [
            'item' => $item, 'root' => $root, 'accountability' => $accountability, 'readOnly' => $admin,
            'inspectable' => $accountability['inspectable'] ?? $accountability['outstanding'],
            'unresolvedIncidents' => EquipmentAccountabilityStatus::unresolvedIncidents($item),
            'mode' => $catalog->mode($choices),
            'releaseChoices' => $choices,
            'inspectionChoices' => $catalog->eligible($choices),
            'reconciliationChoices' => $catalog->eligible($choices, neverCollected: true),
            'beforeStart' => $root->starts_at?->isFuture() ?? false,
            'recoveries' => $admin ? collect() : $item->incidents->where('type', 'Lost')->whereNull('resolved_at')
                ->filter(fn ($incident) => $incident->quantity > $incident->recovered_quantity)
                ->map(fn ($incident) => ['incident' => $incident, 'options' => $catalog->recovery($incident)]),
        ]);
    }

    public function recover(Request $request, EquipmentIncident $incident, EquipmentAccountabilityService $service)
    {
        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1'], 'condition' => ['required', 'in:Good,Damaged'],
            'damage_usable' => ['sometimes', 'boolean'], 'notes' => ['required', 'string', 'min:8', 'max:5000'],
            'asset_ids' => ['sometimes', 'array'], 'asset_ids.*' => ['integer', 'distinct', 'min:1'],
            'set_instance_ids' => ['sometimes', 'array'], 'set_instance_ids.*' => ['integer', 'distinct', 'min:1'],
            'asset_identifiers' => ['sometimes', 'array'], 'asset_identifiers.*' => ['string', 'distinct', 'max:255'],
            'inspection_keys' => ['sometimes', 'array', 'min:1', 'max:5000'],
            'inspection_keys.*' => ['string', 'distinct', 'max:32'],
            'recovery_components' => ['sometimes', 'array', 'max:5000'],
            'recovery_components.*' => ['in:Good,damaged-usable,damaged-unusable'],
            'optimistic_version' => ['required', 'integer', 'min:0'], 'idempotency_key' => ['required', 'uuid'], 'password' => ['required', 'string'],
        ]);
        if ($request->has('damage_usable')) $validated['damage_usable'] = $request->boolean('damage_usable');
        $service->recover($request->user(), $incident, $validated);
        return back()->with('status', 'Equipment recovery recorded.');
    }
    public function index(Request $request, ResourcePolicy $policy)
    {
        abort_unless($policy->viewAny($request->user()), 403);
        $admin = $request->user()->role?->code === 'system_administrator';
        $office = $admin ? null : $policy->managerOffice($request->user());
        $items = RequestItem::query()->whereHas('resource', fn ($q) => $q->where('kind', 'Equipment')->when($office, fn ($q) => $q->where('office_id', $office->id)))
            ->whereHas('request', fn ($q) => $q
                ->where('status', 'Approved')
                ->orWhere('attendance_status', 'No Show')
                ->orWhere('status', 'Completed')
                ->orWhereHas('parent', fn ($p) => $p->where('status', 'Approved')->orWhere('attendance_status', 'No Show')))
            ->with(['resource.office', 'resource.serials', 'resource.setInstances.components', 'request.requester', 'request.parent', 'movements.actor', 'incidents.reporter',
                'conditionLogs.resolver'])
            ->when($request->input('view') === 'incidents', fn ($q) => $q->whereHas('incidents'))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($q) => $q->whereHas('resource', fn ($r) => $r->where('name', 'like', '%'.$request->string('q').'%')->orWhere('code', 'like', '%'.$request->string('q').'%'))->orWhereHas('request', fn ($r) => $r->where('public_reference', 'like', '%'.$request->string('q').'%')->orWhere('title', 'like', '%'.$request->string('q').'%'))))
            ->get()->map(function (RequestItem $item): array {
                $root = $item->request->parent ?: $item->request;
                return ['item' => $item, 'root' => $root, 'accountability' => EquipmentAccountabilityStatus::for($item, $root)];
            })->filter(function (array $row) use ($request): bool {
                $state = $request->string('state')->toString();
                $noShow = $row['root']->attendance_status === 'No Show';
                if ($state === 'no-show' || $noShow) return $state === '' || ($state === 'no-show' && $noShow);
                $label = $row['accountability']['label'];
                $legacyLabel = match ($label) {
                    'Awaiting Return', 'Allocated' => 'Pending Return',
                    'Partially Returned' => 'Partial Return',
                    'Returned' => 'Completed',
                    'Closed with Incident' => 'With Incident',
                    default => $label,
                };
                if ($state === 'returned') return in_array($legacyLabel, ['Completed', 'With Incident'], true);
                return ! isset(EquipmentAccountabilityStatus::FILTERS[$state])
                    || $legacyLabel === EquipmentAccountabilityStatus::FILTERS[$state];
            });
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 15;
        $items = new LengthAwarePaginator($items->forPage($page, $perPage)->values(), $items->count(), $perPage, $page, ['path' => $request->url(), 'query' => $request->query()]);
        $conditionLogs = ConditionLog::query()->whereNull('resolved_at')
            ->whereIn('condition', ['Damaged', 'Lost'])
            ->whereHas('resource', fn ($q) => $q->where('kind', 'Equipment')->when($office, fn ($q) => $q->where('office_id', $office->id)))
            ->with(['request', 'resource', 'liableUser'])
            ->latest('logged_at')->get();
        return view('equipment-accountability.index', [
            'items' => $items,
            'statuses' => EquipmentAccountabilityStatus::FILTERS,
            'conditionLogs' => $conditionLogs,
            'readOnly' => $admin,
        ]);
    }

    public function receive(RecordEquipmentMovementRequest $request, RequestItem $item, EquipmentAccountabilityService $service)
    {
        $service->inspect($request->user(), $item, $request->validated());

        return back()->with('status', 'Return and inspection recorded.');
    }

    public function release(RecordEquipmentMovementRequest $request, RequestItem $item, EquipmentAccountabilityService $service)
    {
        $service->release($request->user(), $item, $request->validated());

        return back()->with('status', 'Equipment release recorded.');
    }

    public function markAllGood(Request $request, RequestItem $item, EquipmentAccountabilityService $service)
    {
        $validated = $request->validate([
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'uuid'],
            'password' => ['required', 'string'],
        ]);
        $service->markAllGood($request->user(), $item, $validated);

        return back()->with('status', 'All outstanding units were inspected as Good and returned.');
    }

    public function reconcileNeverCollected(Request $request, RequestItem $item, EquipmentAccountabilityService $service)
    {
        $validated = $request->validate([
            'quantity' => ['required_without:inspection_keys', 'integer', 'min:1'],
            'inspection_keys' => ['sometimes', 'array', 'min:1', 'max:5000'],
            'inspection_keys.*' => ['string', 'distinct', 'max:32'],
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'uuid'],
            'password' => ['required', 'string'],
            'notes' => ['required', 'string', 'min:8', 'max:5000'],
        ]);
        $service->reconcileNeverCollected($request->user(), $item, $validated);
        return back()->with('status', 'Never-collected equipment reconciliation recorded.');
    }
}
