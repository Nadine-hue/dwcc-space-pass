<?php

namespace App\Http\Controllers;

use App\Models\EquipmentSetComponent;
use App\Models\EquipmentSetInstance;
use App\Models\Resource;
use App\Services\ResourceManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentSetController extends Controller
{
    private const BAD_CONDITIONS = ['Lost', 'Missing', 'Unusable'];
    private const REQUIRED_DESKTOP_COMPONENTS = ['System unit', 'Monitor', 'Keyboard', 'Mouse'];

    public function index(Request $request, Resource $resource, ResourceManagementService $service): View
    {
        Gate::authorize('view', $resource);
        abort_unless($resource->kind === 'Equipment' && $resource->is_set, 404);
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['available', 'unavailable', 'temporarily_unavailable', 'deactivated'])],
        ]);
        $query = $resource->setInstances()->with(['propertyCode', 'components.propertyCode']);
        if (filled($filters['q'] ?? null)) {
            $term = '%'.trim($filters['q']).'%';
            $query->where(fn ($sets) => $sets
                ->where('set_name', 'like', $term)
                ->orWhere('serial_number', 'like', $term)
                ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(technical_specifications, '$.internal_identifier'))) LIKE LOWER(?)", [$term])
                ->orWhereHas('propertyCode', fn ($code) => $code->where('code', 'like', $term))
                ->orWhereHas('components', fn ($component) => $component->where('serial_number', 'like', $term)->orWhere('property_code', 'like', $term))
                ->orWhereHas('components.propertyCode', fn ($code) => $code->where('code', 'like', $term)));
        }
        $status = $filters['status'] ?? null;
        if ($status === 'deactivated') {
            $query->where('active', false);
        } elseif ($status === 'temporarily_unavailable') {
            $query->whereNotNull('temporary_unavailability_reason')->whereNotNull('temporarily_unavailable_at');
        } elseif ($status === 'available') {
            $query->where('active', true)->whereNull('temporary_unavailability_reason')->whereNull('temporarily_unavailable_at')->whereNotIn('condition', self::BAD_CONDITIONS);
            foreach (self::REQUIRED_DESKTOP_COMPONENTS as $type) {
                $query->whereHas('components', fn ($component) => $component->whereRaw('LOWER(TRIM(component_type)) = ?', [mb_strtolower($type)])->where('active', true)->whereNotIn('condition', self::BAD_CONDITIONS));
            }
            if (! $resource->active) $query->whereRaw('1 = 0');
        } elseif ($status === 'unavailable') {
            $query->where(function ($sets) use ($resource): void {
                $sets->where(function ($activeSets) use ($resource): void {
                    $activeSets->where('active', true)->where(function ($causes) use ($resource): void {
                        $causes->whereNotNull('temporary_unavailability_reason')
                            ->orWhereIn('condition', self::BAD_CONDITIONS);
                        foreach (self::REQUIRED_DESKTOP_COMPONENTS as $type) {
                            $causes->orWhereDoesntHave('components', fn ($component) => $component->whereRaw('LOWER(TRIM(component_type)) = ?', [mb_strtolower($type)])->where('active', true)->whereNotIn('condition', self::BAD_CONDITIONS));
                        }
                    });
                });
                if (! $resource->active) {
                    $sets->orWhere('active', true);
                    return;
                }
            });
        }

        $sets = $query->orderBy('id')->paginate(20)->withQueryString();
        $sets->getCollection()->each(function (EquipmentSetInstance $set) use ($resource): void {
            $missing = collect(self::REQUIRED_DESKTOP_COMPONENTS)->reject(fn ($type) => $set->components->contains(fn ($component) =>
                mb_strtolower(trim($component->component_type)) === mb_strtolower($type)
                && $component->active && ! in_array($component->condition, self::BAD_CONDITIONS, true)));
            $eligible = $resource->active && $set->active && $set->temporary_unavailability_reason === null
                && $set->temporarily_unavailable_at === null && ! in_array($set->condition, self::BAD_CONDITIONS, true) && $missing->isEmpty();
            $status = ! $set->active ? 'Deactivated'
                : ($set->temporary_unavailability_reason !== null ? 'Temporarily Unavailable' : ($eligible ? 'Available' : 'Unavailable'));
            $set->setAttribute('management_status', $status);
            $set->setAttribute('missing_required_components', $missing->values());
        });
        $resource->setAttribute('inventory', $service->inventoryFor($resource));
        $componentCounts = $resource->setInstances()
            ->withCount([
                'components as active_components_count' => fn ($components) => $components->where('active', true),
                'components as historical_components_count' => fn ($components) => $components->where('active', false),
            ])
            ->get(['id'])
            ->reduce(fn (array $counts, EquipmentSetInstance $set): array => [
                'active' => $counts['active'] + $set->active_components_count,
                'historical' => $counts['historical'] + $set->historical_components_count,
            ], ['active' => 0, 'historical' => 0]);

        return view('resources.sets.index', [
            'resource' => $resource,
            'sets' => $sets,
            'filters' => $filters,
            'canManage' => $request->user()->can('update', $resource),
            'componentCounts' => $componentCounts,
        ]);
    }

    public function edit(Request $request, Resource $resource, EquipmentSetInstance $set): View
    {
        $this->authorizeSetMutation($request, $resource, $set);
        $set->load('propertyCode');

        return view('resources.sets.edit', compact('resource', 'set'));
    }

    public function update(Request $request, Resource $resource, EquipmentSetInstance $set, ResourceManagementService $service)
    {
        $this->authorizeSetMutation($request, $resource, $set);
        $data = $request->validate([
            'set_name' => ['required', 'string', 'max:150'],
            'internal_identifier' => ['nullable', 'string', 'max:100'],
            'property_code' => ['nullable', 'string', 'max:150'],
            'serial_number' => ['nullable', 'string', 'max:150'],
            'manufacturer_name' => ['nullable', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:150'],
            'model' => ['nullable', 'string', 'max:150'],
            'date_purchased' => ['nullable', 'date'],
            'date_deployed' => ['nullable', 'date', 'after_or_equal:date_purchased'],
            'condition' => ['required', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
        ]);
        $service->updateIndividualSet($request->user(), $resource, $set, $data);

        return redirect()->route('resources.sets.index', $resource)->with('status', 'Equipment set updated.');
    }

    public function toggle(Request $request, Resource $resource, EquipmentSetInstance $set, ResourceManagementService $service)
    {
        $this->authorizeSetMutation($request, $resource, $set);
        $data = $request->validate([
            'active' => ['required', 'boolean'],
            'reason' => ['required', 'string', 'min:8', 'max:500'],
        ]);
        $updated = $service->toggleIndividualSet($request->user(), $resource, $set, (bool) $data['active'], $data['reason']);
        $label = $updated->active ? 'Equipment set reactivated.' : 'Equipment set deactivated.';

        return redirect()->route('resources.sets.index', $resource)->with('status', $label);
    }

    public function temporaryAvailability(Request $request, Resource $resource, EquipmentSetInstance $set, ResourceManagementService $service)
    {
        $this->authorizeSetMutation($request, $resource, $set);
        $data = $request->validate([
            'action' => ['required', Rule::in(['mark', 'restore'])],
            'reason' => ['required_if:action,mark', 'nullable', 'string', 'max:255'],
        ]);
        $service->setTemporaryAvailability($request->user(), $resource, $set, $data['action'] === 'mark' ? ($data['reason'] ?? '') : null);

        return redirect()->route('resources.sets.index', $resource)->with('status', $data['action'] === 'mark'
            ? 'Equipment set marked temporarily unavailable.' : 'Equipment set availability restored.');
    }

    public function components(Request $request, Resource $resource, EquipmentSetInstance $set): View
    {
        Gate::authorize('view', $resource);
        abort_unless($resource->kind === 'Equipment' && $resource->is_set && (int) $set->resource_id === (int) $resource->id, 404);
        $set->load(['propertyCode', 'components' => fn ($query) => $query->with('propertyCode')->orderBy('id')]);

        return view('resources.sets.components', [
            'resource' => $resource,
            'set' => $set,
            'canManage' => $request->user()->can('update', $resource),
        ]);
    }

    public function storeComponent(Request $request, Resource $resource, EquipmentSetInstance $set, ResourceManagementService $service)
    {
        $this->authorizeSetMutation($request, $resource, $set);
        $data = $this->componentData($request);
        $service->saveSetComponent($request->user(), $resource, $set, $data);

        return redirect()->route('resources.sets.components', [$resource, $set])->with('status', 'Component added to the equipment set.');
    }

    public function editComponent(Request $request, Resource $resource, EquipmentSetInstance $set, EquipmentSetComponent $component): View
    {
        $this->authorizeSetMutation($request, $resource, $set);
        abort_unless((int) $component->set_instance_id === (int) $set->id && $component->active, 404);
        $component->load('propertyCode');

        return view('resources.sets.edit-component', [
            'resource' => $resource,
            'set' => $set,
            'equipmentComponent' => $component,
        ]);
    }

    public function updateComponent(Request $request, Resource $resource, EquipmentSetInstance $set, EquipmentSetComponent $component, ResourceManagementService $service)
    {
        $this->authorizeSetMutation($request, $resource, $set);
        abort_unless((int) $component->set_instance_id === (int) $set->id && $component->active, 404);
        $action = $request->validate(['save_action' => ['required', Rule::in(['save', 'replace'])]])['save_action'];
        $service->saveSetComponent($request->user(), $resource, $set, $this->componentData($request), $component, $action === 'replace');

        return redirect()->route('resources.sets.components', [$resource, $set])->with('status', $action === 'replace'
            ? 'Replacement component recorded. The previous component identity remains in history.'
            : 'Component updated.');
    }

    private function componentData(Request $request): array
    {
        return $request->validate([
            'component_type' => ['required', 'string', 'max:50'],
            'property_code' => ['nullable', 'string', 'max:150'],
            'serial_number' => ['nullable', 'string', 'max:150'],
            'manufacturer_name' => ['nullable', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:150'],
            'model' => ['nullable', 'string', 'max:150'],
            'date_purchased' => ['nullable', 'date'],
            'date_deployed' => ['nullable', 'date', 'after_or_equal:date_purchased'],
            'condition' => ['required', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
        ]);
    }

    private function authorizeSetMutation(Request $request, Resource $resource, EquipmentSetInstance $set): void
    {
        Gate::authorize('update', $resource);
        abort_unless($resource->kind === 'Equipment' && $resource->is_set && (int) $set->resource_id === (int) $resource->id, 404);
    }
}
