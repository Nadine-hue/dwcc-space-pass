<x-layouts.app :title="'Edit Component · '.$equipmentComponent->component_type">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">{{ $resource->name }} · {{ $set->set_name }}</p><h2>Manage Component</h2><p class="sp-lede">Save edits to this identity or record a replacement while retaining the previous component record.</p></div></div>
    @if($errors->any())<div class="sp-alert sp-alert-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <x-card :title="$equipmentComponent->component_type">
        <form method="POST" action="{{ route('resources.sets.components.update', [$resource, $set, $equipmentComponent]) }}" class="sp-form sp-form-grid">
            @csrf @method('PUT')
            <label>Component type<input name="component_type" value="{{ old('component_type', $equipmentComponent->component_type) }}" maxlength="50" required></label>
            <label>Property identification code<input name="property_code" value="{{ old('property_code', $equipmentComponent->propertyCode?->code ?: $equipmentComponent->property_code) }}" maxlength="150"></label>
            <label>Manufacturer serial number<input name="serial_number" value="{{ old('serial_number', $equipmentComponent->serial_number) }}" maxlength="150"></label>
            <label>Manufacturer / brand<input name="manufacturer_name" value="{{ old('manufacturer_name', $equipmentComponent->manufacturer_name ?: $equipmentComponent->brand) }}" maxlength="150"></label>
            <label>Brand<input name="brand" value="{{ old('brand', $equipmentComponent->brand) }}" maxlength="150"></label>
            <label>Model<input name="model" value="{{ old('model', $equipmentComponent->model) }}" maxlength="150"></label>
            <label>Date purchased<input type="date" name="date_purchased" value="{{ old('date_purchased', $equipmentComponent->date_purchased?->format('Y-m-d')) }}"></label>
            <label>Date deployed<input type="date" name="date_deployed" value="{{ old('date_deployed', $equipmentComponent->date_deployed?->format('Y-m-d')) }}"></label>
            <label>Condition<select name="condition" required>@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(old('condition', $equipmentComponent->condition) === $condition)>{{ $condition }}</option>@endforeach</select></label>
            <div class="sp-inline-actions sp-form-full">
                <a class="sp-button sp-button-secondary" href="{{ route('resources.sets.components', [$resource, $set]) }}">Cancel</a>
                <button class="sp-button sp-button-secondary" type="submit" name="save_action" value="replace" onclick="return confirm('Record this as a new physical component and preserve the old identity?')">Replace Component</button>
                <button class="sp-button sp-button-primary" type="submit" name="save_action" value="save">Save Changes</button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
