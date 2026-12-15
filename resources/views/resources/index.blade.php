@php($kind = request('kind'))
<x-layouts.app :title="$kind === 'Facility' ? 'Facility Management' : ($kind === 'Equipment' ? 'Equipment Management' : 'Resource Overview')">
    <div class="management-workspace resource-management-workspace">
    @include('components.office-management-tabs', ['kind' => $kind])
    <div class="management-header">
        <div>
            <p class="management-breadcrumb">{{ auth()->user()->role?->code === 'system_administrator' ? 'Administration' : 'Owned resources' }}</p>
            <h2 class="management-title">{{ $kind === 'Facility' ? 'Facility Management' : ($kind === 'Equipment' ? 'Equipment Management' : ($kind === 'Service' ? 'Technical Services' : 'Resource Overview')) }}</h2>
            <p class="management-description">{{ $kind === 'Facility' ? 'Manage facilities owned by your assigned office.' : ($kind === 'Equipment' ? 'Manage equipment inventory owned by your assigned office.' : ($kind === 'Service' ? 'Manage technical services owned by your assigned office.' : 'View database-backed facilities, equipment and technical services.')) }}</p>
        </div>
        <div class="sp-inline-actions sp-resource-header-actions">
            @if(auth()->user()->role?->code !== 'system_administrator' && $kind)
                <a class="sp-button sp-button-primary management-button" href="{{ route('resources.create', ['kind' => $kind]) }}">{{ $kind === 'Equipment' ? 'Add Equipment' : 'Add '.$kind }}</a>
            @endif
            @if($kind === 'Equipment' && auth()->user()->role?->code !== 'system_administrator')
                <a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.collections.index') }}">Manage Collections and Categories</a>
            @endif
        </div>
    </div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="GET" data-management-filter="resources" class="management-filter-bar {{ $kind === 'Equipment' ? 'sp-equipment-filter-grid' : 'sp-filter-grid' }}" aria-label="Filter resources">
        @if($kind)<input type="hidden" name="kind" value="{{ $kind }}">@endif
        <label>Search<input name="q" value="{{ request('q') }}" placeholder="Search name or code"></label>
        @if(!$kind)
            <label>Type<select name="kind"><option value="">All types</option><option value="Facility" @selected(request('kind') === 'Facility')>Facility</option><option value="Equipment" @selected(request('kind') === 'Equipment')>Equipment</option><option value="Service" @selected(request('kind') === 'Service')>Technical service</option></select></label>
        @endif
        @if($kind === 'Equipment')
            <label>Collection<select name="collection_id"><option value="">All collections</option>@foreach($collections as $collection)<option value="{{ $collection->id }}" @selected((string) request('collection_id') === (string) $collection->id)>{{ $collection->name }}</option>@endforeach</select></label>
            <label>Category<select name="category_id"><option value="">All categories</option>@foreach($collections as $collection)@foreach($collection->categories as $category)<option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $collection->name }} · {{ $category->name }}</option>@endforeach @endforeach</select></label>
        @endif
        <label>Status<select name="status"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select></label>
        @if(auth()->user()->role?->code === 'system_administrator')
            <label>Office<select name="office_id"><option value="">All offices</option>@foreach($offices as $office)<option value="{{ $office->id }}" @selected((string) request('office_id') === (string) $office->id)>{{ $office->name }}</option>@endforeach</select></label>
        @endif
        <div class="sp-filter-actions management-filter-actions">
            <button class="sp-button sp-button-secondary management-button management-button-secondary" type="submit">Apply filters</button>
            <a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.index', $kind ? ['kind' => $kind] : []) }}">Clear</a>
        </div>
    </form>
    @php($listingTitle = $kind === 'Facility' ? 'Facilities' : ($kind === 'Equipment' ? 'Equipment Inventory' : ($kind === 'Service' ? 'Technical Services' : 'Resources')))
    <x-card class="management-card" :title="$listingTitle" :description="$resources->total().' record(s) match the current filters.'">
        <div class="sp-table-wrap">
            <table class="sp-table management-table">
                @if($kind === 'Facility')
                    <thead><tr><th>Facility</th><th>Owner office</th><th>Capacity</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($resources as $resource)
                            <tr>
                                <td><strong>{{ $resource->name }}</strong><small>{{ $resource->code }}</small></td>
                                <td>{{ $resource->office?->name }}</td>
                                <td>{{ $resource->capacity }}</td>
                                <td><x-status-badge :tone="$resource->active ? 'success' : 'neutral'">{{ $resource->active ? 'Active' : 'Inactive' }}</x-status-badge></td>
                                <td><div class="sp-inline-actions"><a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.show', $resource) }}">View</a>
                                @if(auth()->user()->role?->code !== 'system_administrator')
                                    <a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.edit', $resource) }}">Edit</a>
                                @endif
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="No facilities" description="No facilities match this office and filter scope." /></td></tr>
                        @endforelse
                    </tbody>
                @elseif($kind === 'Equipment')
                    <thead><tr><th>Resource Code / Serial</th><th>Collection</th><th>Category</th><th>Assigned Facility</th><th>Qty</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($resources as $resource)
                            <tr>
                                <td><strong>{{ $resource->name }}</strong>
                                    @if($resource->is_set)
                                        <small>{{ $resource->total_quantity }} individually managed set(s)</small>
                                        <small>{{ $resource->total_component_count }} component(s) across all sets</small>
                                    @elseif($resource->recording_method === 'per_item')
                                        @forelse($resource->serials as $serial)<small>{{ $resource->propertyCode?->code ?: $serial->serial_number ?: 'No identifier' }}</small>@empty<small>{{ $resource->propertyCode?->code ?: 'No identifier' }}</small>@endforelse
                                    @else
                                        <small>{{ $resource->code }}</small>
                                    @endif
                                </td>
                                <td>{{ $resource->collection?->name ?? 'Unassigned' }}</td>
                                <td>{{ $resource->equipmentCategory?->name ?? $resource->category ?? 'Uncategorized' }}</td>
                                <td>{{ $resource->facilityResource?->name ?? 'Unassigned' }}</td>
                                <td>
                                    <strong>{{ $resource->inventory['available'] }} / {{ $resource->total_quantity }}</strong>
                                    <small>Recorded balance · Permanently unavailable {{ $resource->unavailable_quantity }} · Temporarily unavailable {{ $resource->inventory['temporary_unavailable'] }}</small>
                                </td>
                                <td><x-status-badge :tone="$resource->active ? 'success' : 'neutral'">{{ $resource->active ? 'Active' : 'Inactive' }}</x-status-badge></td>
                                <td><div class="sp-inline-actions"><a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.show', $resource) }}">View Equipment</a>
                                @if($resource->is_set)<a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.sets.index', $resource) }}">Manage Sets</a>@endif
                                @if(auth()->user()->role?->code !== 'system_administrator')
                                    <a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.edit', $resource) }}">Edit</a>
                                @endif
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-empty-state title="No equipment" description="No equipment inventory matches this office and filter scope." /></td></tr>
                        @endforelse
                    </tbody>
                @else
                    <thead><tr><th>Resource</th><th>Type</th><th>Owner office</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($resources as $resource)
                            <tr>
                                <td><strong>{{ $resource->name }}</strong><small>{{ $resource->code }}</small></td>
                                <td>{{ $resource->kind }}</td>
                                <td>{{ $resource->office?->name }}</td>
                                <td><x-status-badge :tone="$resource->active ? 'success' : 'neutral'">{{ $resource->active ? 'Active' : 'Inactive' }}</x-status-badge></td>
                                <td><div class="sp-inline-actions"><a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.show', $resource) }}">View</a>
                                @if(auth()->user()->role?->code !== 'system_administrator')
                                    <a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('resources.edit', $resource) }}">Edit</a>
                                @endif
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="No resources" description="No Facility, Equipment, or Service resources match this scope." /></td></tr>
                        @endforelse
                    </tbody>
                @endif
            </table>
        </div>
        <div class="management-table-footer">{{ $resources->links() }}</div>
    </x-card>
    </div>
</x-layouts.app>
