<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResourceRequest;
use App\Http\Requests\StoreResourceUnavailabilityRequest;
use App\Http\Requests\UpdateResourceRequest;
use App\Http\Requests\UpdateResourceUnavailabilityRequest;
use App\Models\AuditEvent;
use App\Models\Collection;
use App\Models\Office;
use App\Models\Resource;
use App\Models\ResourceSerial;
use App\Models\ResourceUnavailability;
use App\Policies\ResourcePolicy;
use App\Services\ResourceManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request, ResourceManagementService $service): View
    {
        Gate::authorize('viewAny', Resource::class);
        $user = $request->user();
        $filters = $request->validate([
            'kind' => ['nullable', Rule::in(['Facility', 'Equipment', 'Service'])],
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'office_id' => ['nullable', 'integer'],
            'collection_id' => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
        ]);
        $kind = $filters['kind'] ?? null;
        $resources = Resource::query()->with(['office', 'collection', 'equipmentCategory', 'facilityResource', 'serials', 'propertyCode', 'setInstances.propertyCode'])
            ->whereIn('kind', ['Facility', 'Equipment', 'Service'])
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->when(filled($filters['q'] ?? null), function ($query) use ($filters): void {
                $term = '%'.$filters['q'].'%';
                $query->where(fn ($search) => $search
                    ->where('name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhereHas('serials', fn ($serial) => $serial->where('serial_number', 'like', $term))
                    ->orWhereHas('setInstances', fn ($instance) => $instance->where('serial_number', 'like', $term)->orWhere('set_name', 'like', $term)
                        ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(technical_specifications, '$.internal_identifier'))) LIKE LOWER(?)", [$term]))
                    ->orWhereHas('setInstances.propertyCode', fn ($code) => $code->where('code', 'like', $term))
                    ->orWhereHas('setInstances.components.propertyCode', fn ($code) => $code->where('code', 'like', $term))
                    ->orWhereHas('setInstances.components', fn ($component) => $component
                        ->where('serial_number', 'like', $term)
                        ->orWhere('property_code', 'like', $term)));
            })
            ->when(isset($filters['status']), fn ($q) => $q->where('active', $filters['status'] === 'active'))
            ->when($kind === 'Equipment' && isset($filters['collection_id']), fn ($q) => $q->where('collection_id', $filters['collection_id']))
            ->when($kind === 'Equipment' && isset($filters['category_id']), fn ($q) => $q->where('category_id', $filters['category_id']))
            ->when(isset($filters['office_id']) && $user->role?->code === 'system_administrator', fn ($q) => $q->where('office_id', (int) $filters['office_id']))
            ->when($user->role?->code !== 'system_administrator', function ($q) use ($user) {
                $allowed = match ($user->role?->code) {
                    'comlab', 'isso' => ['Facility', 'Equipment'],
                    'isso_lights_sounds' => ['Equipment', 'Service'],
                    default => ['Equipment'],
                };

                return $q->whereIn('kind', $allowed)->whereHas('office', fn ($office) => $office->whereKey($user->office_id)->where('active', true)->where('manager_role_id', $user->role_id));
            })
            ->orderBy('kind')->orderBy('name')->paginate(15)->withQueryString();
        $resources->getCollection()->each(function ($resource) use ($service): void {
            $resource->setAttribute('inventory', $service->inventoryFor($resource));
            if ($resource->is_set) {
                $resource->setAttribute('total_component_count', $resource->setInstances()->withCount('components')->get()->sum('components_count'));
            }
        });
        $collections = $kind === 'Equipment'
            ? Collection::query()
                ->where('active', true)
                ->when($user->role?->code !== 'system_administrator', fn ($query) => $query->where('office_id', $user->office_id))
                ->with(['categories' => fn ($query) => $query->where('active', true)->orderBy('name')])
                ->orderBy('name')->get()
            : collect();

        return view('resources.index', [
            'resources' => $resources,
            'collections' => $collections,
            'filters' => $filters,
            'offices' => $user->role?->code === 'system_administrator' ? Office::where('active', true)->orderBy('name')->get() : collect(),
        ]);
    }

    public function create(Request $request): View
    {
        $kind = $request->string('kind')->toString();
        abort_unless(in_array($kind, ['Facility', 'Equipment', 'Service'], true), 404);
        Gate::authorize('create', [Resource::class, $kind]);
        $office = app(ResourcePolicy::class)->managerOffice($request->user());

        return view('resources.form', [
            'resource' => new Resource(['kind' => $kind]), 'kind' => $kind, 'office' => $office,
            'collections' => Collection::where('office_id', $office?->id)->where('active', true)
                ->with(['categories' => fn ($query) => $query->where('active', true)->orderBy('name')])
                ->orderBy('name')->get(),
            'facilities' => Resource::where('office_id', $office?->id)->where('kind', 'Facility')->where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreResourceRequest $request, ResourceManagementService $service)
    {
        $data = $request->validated();
        Gate::authorize('create', [Resource::class, $data['kind']]);
        $resource = $service->create($request->user(), $data);

        return redirect()->route('resources.show', $resource)->with('status', 'Resource '.$resource->code.' created.');
    }

    public function show(Resource $resource, ResourceManagementService $service): View
    {
        Gate::authorize('view', $resource);
        $resource->load(['office', 'collection', 'equipmentCategory', 'facilityResource', 'serials', 'setInstances.propertyCode', 'setInstances.components.propertyCode', 'unavailability.createdBy']);
        $resource->setInstances->each(function ($instance): void {
            $badConditions = ['Lost', 'Missing', 'Unusable'];
            $requiredTypes = ['system unit', 'monitor', 'keyboard', 'mouse'];
            $missingTypes = collect($requiredTypes)->reject(fn ($type) => $instance->components->contains(fn ($component) =>
                    mb_strtolower(trim($component->component_type)) === $type
                    && $component->active && ! in_array($component->condition, $badConditions, true)));
            $ready = $instance->active && ! in_array($instance->condition, $badConditions, true) && $missingTypes->isEmpty();
            $instance->setAttribute('borrowable_set', $ready);
            $reason = in_array($instance->condition, $badConditions, true)
                ? 'Unavailable: set condition is '.$instance->condition
                : ($missingTypes->isNotEmpty() ? 'Unavailable: missing usable '. $missingTypes->map(fn ($type) => ucfirst($type))->implode(', ')
                    : ($instance->active ? 'Eligible set' : 'Unavailable: set or component condition is not eligible'));
            $instance->setAttribute('availability_explanation', $reason);
        });
        request()->merge(['kind' => $resource->kind]);
        $resource->setAttribute('inventory', $service->inventoryFor($resource));
        $statusHistory = AuditEvent::query()->where('auditable_type', Resource::class)->where('auditable_id', $resource->id)->whereIn('action', ['resource.activated', 'resource.deactivated'])->with('actor')->latest('occurred_at')->get();

        return view('resources.show', compact('resource', 'statusHistory'));
    }

    public function edit(Resource $resource): View
    {
        Gate::authorize('update', $resource);
        request()->merge(['kind' => $resource->kind]);
        $resource->load([
            'serials',
            'setInstances.propertyCode',
            'setInstances.components.propertyCode',
        ]);

        return view('resources.form', [
            'resource' => $resource, 'kind' => $resource->kind, 'office' => $resource->office,
            'collections' => Collection::where('office_id', $resource->office_id)->where('active', true)
                ->with(['categories' => fn ($query) => $query->where('active', true)->orderBy('name')])
                ->orderBy('name')->get(),
            'facilities' => Resource::where('office_id', $resource->office_id)->where('kind', 'Facility')->where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateResourceRequest $request, Resource $resource, ResourceManagementService $service)
    {
        Gate::authorize('update', $resource);
        $updated = $service->update($request->user(), $resource, $request->validated());

        return redirect()->route('resources.show', $updated)->with('status', 'Resource updated.');
    }

    public function toggle(Request $request, Resource $resource, ResourceManagementService $service)
    {
        Gate::authorize('toggle', $resource);
        $data = $resource->kind === 'Equipment'
            ? $request->validate([
                'reason' => ['required', 'string', 'max:100'],
                'remarks' => ['required', 'string', 'min:8', 'max:5000'],
            ])
            : [];
        $updated = $service->toggle($request->user(), $resource, $data);

        return redirect()->route('resources.show', $updated)->with('status', $updated->active ? 'Equipment reactivated successfully.' : 'Equipment deactivated successfully.');
    }

    public function replaceSerial(Request $request, Resource $resource, ResourceManagementService $service)
    {
        $validated = $request->validate([
            'original_serial_id' => ['required', 'integer'],
            'serial_number' => ['required', 'string', 'max:150'],
            'manufacturer_name' => ['nullable', 'string', 'max:150'],
            'notes' => ['required', 'string', 'min:8', 'max:5000'],
            'password' => ['required', 'string'],
        ]);
        $original = ResourceSerial::query()->whereKey($validated['original_serial_id'])->firstOrFail();
        $replacement = $service->replaceSerial($request->user(), $resource, $original, $validated);

        return back()->with('status', "Serial {$replacement->serial_number} was registered as the replacement while the original identity remains historical.");
    }

    public function storeUnavailability(StoreResourceUnavailabilityRequest $request, Resource $resource, ResourceManagementService $service)
    {
        Gate::authorize('manageUnavailability', $resource);
        $service->addUnavailability($request->user(), $resource, $request->validated());

        return back()->with('status', 'Unavailability period added.');
    }

    public function toggleUnavailability(Request $request, ResourceUnavailability $unavailability, ResourceManagementService $service)
    {
        $service->toggleUnavailability($request->user(), $unavailability);

        return back()->with('status', 'Unavailability status updated.');
    }

    public function editUnavailability(ResourceUnavailability $unavailability): View
    {
        Gate::authorize('manageUnavailability', $unavailability->resource);
        request()->merge(['kind' => $unavailability->resource->kind]);

        return view('resources.unavailability-form', compact('unavailability'));
    }

    public function updateUnavailability(UpdateResourceUnavailabilityRequest $request, ResourceUnavailability $unavailability, ResourceManagementService $service)
    {
        Gate::authorize('manageUnavailability', $unavailability->resource);
        $service->updateUnavailability($request->user(), $unavailability, $request->validated());

        return redirect()->route('resources.show', $unavailability->resource)->with('status', 'Unavailability period updated.');
    }
}
