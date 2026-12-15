<x-layouts.app :title="'Edit Set · '.$set->set_name">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">{{ $resource->name }}</p><h2>Edit Set</h2><p class="sp-lede">Only this set record will be updated; component and movement identities remain attached.</p></div></div>
    @if($errors->any())<div class="sp-alert sp-alert-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <x-card title="Set details">
        <form method="POST" action="{{ route('resources.sets.update', [$resource, $set]) }}" class="sp-form sp-form-grid">
            @csrf @method('PUT')
            <label>Set name<input name="set_name" value="{{ old('set_name', $set->set_name) }}" maxlength="150" required></label>
            <label>Internal identifier<input name="internal_identifier" value="{{ old('internal_identifier', data_get($set->technical_specifications, 'internal_identifier')) }}" maxlength="100"><small>Internal label only; not an official property code or manufacturer serial.</small></label>
            <label>Property identification code<input name="property_code" value="{{ old('property_code', $set->propertyCode?->code) }}" maxlength="150"></label>
            <label>Manufacturer serial number<input name="serial_number" value="{{ old('serial_number', $set->serial_number) }}" maxlength="150"></label>
            <label>Manufacturer / brand<input name="manufacturer_name" value="{{ old('manufacturer_name', $set->manufacturer_name ?: $set->brand) }}" maxlength="150"></label>
            <label>Brand<input name="brand" value="{{ old('brand', $set->brand) }}" maxlength="150"></label>
            <label>Model<input name="model" value="{{ old('model', $set->model) }}" maxlength="150"></label>
            <label>Date purchased<input type="date" name="date_purchased" value="{{ old('date_purchased', $set->date_purchased?->format('Y-m-d')) }}"></label>
            <label>Date deployed<input type="date" name="date_deployed" value="{{ old('date_deployed', $set->date_deployed?->format('Y-m-d')) }}"></label>
            <label>Condition<select name="condition" required>@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(old('condition', $set->condition) === $condition)>{{ $condition }}</option>@endforeach</select></label>
            <div class="sp-inline-actions sp-form-full"><a class="sp-button sp-button-secondary" href="{{ route('resources.sets.index', $resource) }}">Cancel</a><button class="sp-button sp-button-primary" type="submit">Save Changes</button></div>
        </form>
    </x-card>
</x-layouts.app>
