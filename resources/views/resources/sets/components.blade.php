<x-layouts.app :title="'Manage Components · '.$set->set_name">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">{{ $resource->name }} · {{ $set->set_name }}</p><h2>Manage Components</h2><p class="sp-lede">Components are part of this set and are not independently borrowable.</p></div><a class="sp-button sp-button-secondary" href="{{ route('resources.sets.index', $resource) }}">Back to Manage Sets</a></div>
    @if(session('status'))<div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="sp-alert sp-alert-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <x-card :title="$set->set_name ?: 'Equipment Set '.$set->id" :description="'Condition: '.$set->condition.' · '.($set->propertyCode?->code ?: ($set->serial_number ?: 'No official set identifier'))">
        <div class="sp-managed-component-summary">
            @forelse($set->components as $equipmentComponent)
                <article class="sp-managed-component {{ $equipmentComponent->active ? '' : 'is-inactive' }}" data-equipment-component-id="{{ $equipmentComponent->id }}">
                    <div><h3>{{ $equipmentComponent->component_type }}</h3><x-status-badge :tone="$equipmentComponent->active && !in_array($equipmentComponent->condition, ['Lost','Missing','Unusable'], true) ? 'success' : 'warning'">{{ $equipmentComponent->active ? $equipmentComponent->condition : 'Inactive · '.$equipmentComponent->condition }}</x-status-badge></div>
                    <dl class="sp-managed-set-metadata">
                        <div><dt>Property identification code</dt><dd>{{ $equipmentComponent->propertyCode?->code ?: ($equipmentComponent->property_code ?: 'Not recorded') }}</dd></div>
                        <div><dt>Manufacturer serial number</dt><dd>{{ $equipmentComponent->serial_number ?: 'Not recorded' }}</dd></div>
                        <div><dt>Manufacturer / model</dt><dd>{{ collect([$equipmentComponent->manufacturer_name ?: $equipmentComponent->brand, $equipmentComponent->model])->filter()->implode(' · ') ?: 'Not recorded' }}</dd></div>
                        <div><dt>Purchased / deployed</dt><dd>{{ $equipmentComponent->date_purchased?->format('M j, Y') ?: 'Not recorded' }} / {{ $equipmentComponent->date_deployed?->format('M j, Y') ?: 'Not recorded' }}</dd></div>
                    </dl>
                    @if($canManage && $equipmentComponent->active)<a class="sp-button sp-button-secondary" href="{{ route('resources.sets.components.edit', [$resource, $set, $equipmentComponent]) }}">Edit Component / Replace</a>@endif
                </article>
            @empty
                <x-empty-state title="No components recorded" description="Add the physical components belonging to this set." />
            @endforelse
        </div>
    </x-card>
    @if($canManage)
        <x-card title="Add a component" description="Record actual identifiers only; leave serial and property code blank until assigned."
            >
            <form method="POST" action="{{ route('resources.sets.components.store', [$resource, $set]) }}" class="sp-form sp-form-grid">
                @csrf
                <label>Component type<input name="component_type" value="{{ old('component_type') }}" maxlength="50" required></label>
                <label>Property identification code<input name="property_code" value="{{ old('property_code') }}" maxlength="150"></label>
                <label>Manufacturer serial number<input name="serial_number" value="{{ old('serial_number') }}" maxlength="150"></label>
                <label>Manufacturer / brand<input name="manufacturer_name" value="{{ old('manufacturer_name') }}" maxlength="150"></label>
                <label>Brand<input name="brand" value="{{ old('brand') }}" maxlength="150"></label>
                <label>Model<input name="model" value="{{ old('model') }}" maxlength="150"></label>
                <label>Date purchased<input type="date" name="date_purchased" value="{{ old('date_purchased') }}"></label>
                <label>Date deployed<input type="date" name="date_deployed" value="{{ old('date_deployed') }}"></label>
                <label>Condition<select name="condition" required>@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(old('condition', 'Good') === $condition)>{{ $condition }}</option>@endforeach</select></label>
                <div class="sp-inline-actions sp-form-full"><button class="sp-button sp-button-primary" type="submit">Add Component</button></div>
            </form>
        </x-card>
    @endif
</x-layouts.app>
