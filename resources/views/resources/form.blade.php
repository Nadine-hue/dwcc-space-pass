<x-layouts.app :title="($resource->exists ? 'Edit ' : 'Add ').$kind">
    @php
        $setInstances = old('set_instances');
        if ($setInstances === null && $resource->exists && $resource->is_set) {
            $setInstances = $resource->setInstances()->with(['propertyCode', 'components.propertyCode'])->orderBy('id')->get()->map(function ($instance) {
                return [
                    'id' => $instance->id,
                    'set_name' => $instance->set_name,
                    'property_code' => $instance->propertyCode?->code ?? '',
                    'serial_number' => $instance->serial_number,
                    'manufacturer_name' => $instance->manufacturer_name,
                    'brand' => $instance->brand,
                    'model' => $instance->model,
                    'technical_specifications' => $instance->technical_specifications,
                    'accountable_person_name' => $instance->accountable_person_name,
                    'date_purchased' => $instance->date_purchased?->format('Y-m-d'),
                    'date_deployed' => $instance->date_deployed?->format('Y-m-d'),
                    'condition' => $instance->condition,
                    'components' => $instance->components()->orderBy('id')->get()->map(function ($component) {
                        return [
                            'id' => $component->id,
                            'component_type' => $component->component_type,
                            'property_code' => $component->propertyCode?->code ?: ($component->property_code ?? ''),
                            'serial_number' => $component->serial_number,
                            'manufacturer_name' => $component->manufacturer_name,
                            'brand' => $component->brand,
                            'model' => $component->model,
                            'accountable_person_name' => $component->accountable_person_name,
                            'date_purchased' => $component->date_purchased?->format('Y-m-d'),
                            'date_deployed' => $component->date_deployed?->format('Y-m-d'),
                            'condition' => $component->condition,
                        ];
                    })->all(),
                ];
            })->all();
        }
        if (! is_array($setInstances) || $setInstances === []) {
            $setInstances = [[
                'set_name' => '',
                'property_code' => '',
                'serial_number' => '',
                'manufacturer_name' => '',
                'brand' => '',
                'model' => '',
                'accountable_person_name' => '',
                'date_purchased' => '',
                'date_deployed' => '',
                'condition' => 'Good',
                'components' => [[
                    'component_type' => 'Component',
                    'property_code' => '',
                    'serial_number' => '',
                    'manufacturer_name' => '',
                    'brand' => '',
                    'model' => '',
                    'accountable_person_name' => '',
                    'date_purchased' => '',
                    'date_deployed' => '',
                    'condition' => 'Good',
                ]],
            ]];
        }

        $manufacturerBrand = old('manufacturer_brand');
        if ($manufacturerBrand === null) {
            $manufacturerBrand = $resource->serials->first()?->manufacturer_name ?: $resource->brand;
        }
        $additionalOpen = $errors->any()
            || filled(old('brand'))
            || filled(old('model'))
            || filled(old('accountable_person_name'))
            || filled(old('date_purchased'))
            || filled(old('date_deployed'))
            || filled(old('equipment_condition'))
            || filled(old('description'));
        $timeInputValue = static function ($value): string {
            $value = (string) ($value ?? '');
            return preg_match('/^((?:[01]\d|2[0-3]):[0-5]\d):00$/', $value, $matches) ? $matches[1] : $value;
        };
        $openingTime = $timeInputValue(old('opening_time', $resource->opening_time ?? config('reservations.operating_hours.opening')));
        $closingTime = $timeInputValue(old('closing_time', $resource->closing_time ?? config('reservations.operating_hours.closing')));
    @endphp

    <div class="sp-content-heading">
        <div>
            <p class="sp-eyebrow">{{ $kind }} Management</p>
            <h2>{{ $resource->exists ? 'Edit '.$kind : 'Add '.$kind }}</h2>
        </div>
        <a class="sp-button sp-button-secondary" href="{{ $resource->exists ? route('resources.show', $resource) : route('resources.index', ['kind' => $kind]) }}">Back</a>
    </div>

    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert">
            <strong>Check the highlighted fields.</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <x-card :title="$resource->exists ? $kind.' information' : 'New '.$kind">
        <form method="POST" action="{{ $resource->exists ? route('resources.update', $resource) : route('resources.store') }}" class="sp-form sp-form-grid sp-equipment-form" @if($kind === 'Equipment') data-equipment-form @endif>
            @csrf
            @if($kind === 'Equipment')
                <input type="hidden" name="set_instances_payload" value="" data-set-payload>
                <input type="hidden" name="set_instances_expected_count" value="" data-set-expected-count>
                <input type="hidden" name="set_components_expected_count" value="" data-components-expected-count>
            @endif
            @if($resource->exists)
                @method('PUT')
            @else
                <input type="hidden" name="kind" value="{{ $kind }}">
            @endif

            @if($kind === 'Facility')
                <label>Name <span class="sp-required" aria-label="Required">*</span><input name="name" value="{{ old('name', $resource->name) }}" maxlength="255" required></label>
                <label>Property or facility code <span class="sp-required" aria-label="Required">*</span><input name="code" value="{{ old('code', $resource->code) }}" maxlength="80" required></label>
                <label>Owner office <span class="sp-form-readonly">{{ $office?->name ?? 'Assigned by server' }}</span></label>
                <label>Capacity <span class="sp-required" aria-label="Required">*</span><input name="capacity" type="number" min="1" max="4294967295" step="1" value="{{ old('capacity', $resource->capacity) }}" required></label>
                <label>Opening time<input name="opening_time" type="time" value="{{ $openingTime }}"></label>
                <label>Closing time<input name="closing_time" type="time" value="{{ $closingTime }}"></label>
            @elseif($kind === 'Equipment')
                <section class="sp-equipment-section sp-form-full" data-equipment-config aria-labelledby="equipment-config-heading">
                    <div class="sp-section-heading"><h3 id="equipment-config-heading">Equipment Configuration</h3></div>

                    <fieldset class="sp-choice-field">
                        <legend>How is this equipment recorded?</legend>
                        <div class="sp-choice-options">
                            <label><input type="radio" name="recording_method" value="per_item" @checked(old('recording_method', $resource->recording_method ?? 'per_item') === 'per_item')><span><strong>Per item</strong><small>Computers, laptops, projectors, cameras</small></span></label>
                            <label><input type="radio" name="recording_method" value="quantity" @checked(old('recording_method', $resource->recording_method ?? 'per_item') === 'quantity')><span><strong>By quantity</strong><small>Chairs, tables, monoblocks</small></span></label>
                        </div>
                    </fieldset>

                    <fieldset class="sp-choice-field" data-set-choice>
                        <legend>Is this equipment a set?</legend>
                        <div class="sp-choice-options">
                            <label><input type="radio" name="is_set" value="1" @checked((bool) old('is_set', $resource->is_set ?? false))><span>Yes</span></label>
                            <label><input type="radio" name="is_set" value="0" @checked(!(bool) old('is_set', $resource->is_set ?? false))><span>No</span></label>
                        </div>
                    </fieldset>

                    <fieldset class="sp-choice-field">
                        <legend>How can this equipment be borrowed?</legend>
                        <div class="sp-choice-options">
                            <label><input type="radio" name="borrow_mode" value="separate" @checked(old('borrow_mode', $resource->borrow_mode ?? 'separate') === 'separate')><span>Borrow separately</span></label>
                            <label><input type="radio" name="borrow_mode" value="facility_only" @checked(old('borrow_mode', $resource->borrow_mode ?? 'separate') === 'facility_only')><span>Use within assigned facility only</span></label>
                        </div>
                    </fieldset>
                </section>

                <section class="sp-equipment-section sp-form-full" aria-labelledby="equipment-basic-heading">
                    <div class="sp-section-heading"><h3 id="equipment-basic-heading">Basic Information</h3></div>
                    <div class="sp-equipment-grid">
                        <label>Equipment name <span class="sp-required" aria-label="Required">*</span><input name="name" value="{{ old('name', $resource->name) }}" maxlength="255" placeholder="For example, Desktop Computer" required></label>
                        <label>Managing office <span class="sp-form-readonly">{{ $office?->name ?? 'Assigned by server' }}</span></label>

                        <label>Collection<select name="collection_id" data-resource-collection><option value="">Select a collection</option>@foreach($collections as $collection)<option value="{{ $collection->id }}" @selected((string) old('collection_id', $resource->collection_id) === (string) $collection->id)>{{ $collection->name }}</option>@endforeach</select></label>
                        <div data-category-field>
                            <label>Category
                                <select name="category_id" data-resource-category>
                                    <option value="">Select a category</option>
                                    @foreach($collections as $collection)
                                        @foreach($collection->categories as $category)
                                            @if($category->active)
                                                <option value="{{ $category->id }}" data-collection-id="{{ $collection->id }}" @selected((string) old('category_id', $resource->category_id) === (string) $category->id)>{{ $category->name }}</option>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </select>
                            </label>
                            <button class="sp-button sp-button-secondary sp-add-category-button" type="button" data-add-category-open>+ Add category</button>
                        </div>

                        <label data-quantity-field>Quantity <span class="sp-required" aria-label="Required">*</span><input name="total_quantity" type="number" min="1" max="4294967295" step="1" value="{{ old('total_quantity', $resource->total_quantity ?? 1) }}"></label>
                        <label data-quantity-field>Property identification code <small class="sp-field-optional">(Optional)</small><input name="code" value="{{ old('code', $resource->code) }}" maxlength="150" data-quantity-code></label>

                        <label data-per-item-details>Manufacturer serial number <small class="sp-field-optional">(Optional)</small><input name="serial_number" value="{{ old('serial_number', $resource->serials->first()?->serial_number) }}" maxlength="150" data-per-item-field></label>
                        <label data-per-item-details>Property identification code <small class="sp-field-optional">(Optional)</small><input name="code" value="{{ old('code', $resource->code) }}" maxlength="150" data-property-field></label>

                        <label data-per-item-details>Manufacturer / Brand<input name="manufacturer_brand" value="{{ $manufacturerBrand }}" maxlength="150" data-manufacturer-brand><input type="hidden" name="manufacturer_name" value="{{ old('manufacturer_name', $resource->serials->first()?->manufacturer_name) }}" data-manufacturer-name><input type="hidden" name="brand" value="{{ old('brand', $resource->brand) }}" data-brand></label>
                        <label data-per-item-details>Model<input name="model" value="{{ old('model', $resource->model) }}" maxlength="150"></label>
                        <label data-per-item-details>Accountable person<input name="accountable_person_name" value="{{ old('accountable_person_name', $resource->accountable_person_name) }}" maxlength="255"></label>
                        <label data-per-item-details>Date purchased (D/P)<input name="date_purchased" type="date" value="{{ old('date_purchased', $resource->date_purchased?->format('Y-m-d')) }}"></label>
                        <label data-per-item-details>Date deployed (D/D)<input name="date_deployed" type="date" value="{{ old('date_deployed', $resource->date_deployed?->format('Y-m-d')) }}"></label>
                        <label data-per-item-details>Equipment condition<select name="equipment_condition"><option value="">Not recorded</option>@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(old('equipment_condition', $resource->equipment_condition) === $condition)>{{ $condition }}</option>@endforeach</select></label>

                        <label data-assigned-facility><span>Assigned facility</span><select name="facility_resource_id"><option value="">Select an assigned facility</option>@foreach($facilities as $facility)<option value="{{ $facility->id }}" @selected((string) old('facility_resource_id', $resource->facility_resource_id) === (string) $facility->id)>{{ $facility->name }}</option>@endforeach</select></label>
                    </div>
                    <p class="sp-help" data-per-item-guide>Enter at least one identifier: Manufacturer Serial Number or Property Identification Code.</p>
                </section>

                <section class="sp-equipment-section sp-form-full" data-set-fields hidden aria-labelledby="equipment-set-heading">
                    <div class="sp-section-heading">
                        <div><p class="sp-eyebrow">Equipment sets</p><h3 id="equipment-set-heading">Equipment Sets and Components</h3></div>
                    </div>
                    <details class="sp-equipment-section sp-form-full" data-set-generator>
                        <summary><span><strong>Generate Multiple Sets</strong><small>Create repeated sets with shared defaults; identifiers stay internal labels.</small></span></summary>
                        <div class="sp-equipment-grid">
                            <label>Number of sets<input type="number" min="1" max="100" value="30" data-generate-count></label>
                            <label>Set name prefix<input type="text" maxlength="120" value="Desktop Set" data-generate-name-prefix></label>
                            <label>Internal identifier prefix<input type="text" maxlength="100" value="CL1-PC" data-generate-id-prefix><small>Never saved as a manufacturer serial number or official property code.</small></label>
                            <label>Starting sequence<input type="number" min="1" max="999999" value="1" data-generate-start></label>
                            <label>Manufacturer / brand<input type="text" maxlength="150" data-generate-manufacturer></label>
                            <label>Model<input type="text" maxlength="150" data-generate-model></label>
                            <label>Date purchased<input type="date" data-generate-purchased></label>
                            <label>Date deployed<input type="date" data-generate-deployed></label>
                            <label>Default condition<select data-generate-condition>@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}">{{ $condition }}</option>@endforeach</select></label>
                            <fieldset class="sp-form-full" data-generate-components>
                                <legend>Default components per set</legend>
                                @foreach(['System unit', 'Monitor', 'Keyboard', 'Mouse', 'UPS'] as $componentType)
                                    <label class="sp-checkbox-label"><input type="checkbox" value="{{ $componentType }}" @checked($componentType !== 'UPS') data-generate-component> {{ $componentType }}{{ $componentType === 'UPS' ? ' (optional)' : '' }}</label>
                                @endforeach
                            </fieldset>
                            <div class="sp-form-full" aria-live="polite" data-generate-preview>
                                <p>Sets to generate: <strong data-generate-summary-count>30</strong></p>
                                <p>Component rows: <strong data-generate-summary-components>120</strong></p>
                                <p data-generate-preview-names>Preview: Desktop Set 001 (CL1-PC-001), Desktop Set 002 (CL1-PC-002), Desktop Set 003 (CL1-PC-003) …</p>
                            </div>
                            <p class="sp-form-full sp-form-error" role="alert" data-generate-error hidden></p>
                            <div class="sp-inline-actions sp-form-full">
                                <button class="sp-button sp-button-primary" type="button" data-generate-sets>Generate Sets</button>
                                <button class="sp-button sp-button-secondary" type="button" data-cancel-generation>Cancel</button>
                            </div>
                        </div>
                    </details>
                    <div data-set-instance-list>
                        @foreach($setInstances as $setIndex => $setInstance)
                            <fieldset class="sp-set-instance" data-set-instance>
                                @if(isset($setInstance['id']))<input type="hidden" name="set_instances[{{ $setIndex }}][id]" value="{{ $setInstance['id'] }}">@endif
                                <legend data-set-legend>Set {{ $setIndex + 1 }}</legend>
                                <details class="sp-set-instance-details" data-set-editor @if(!isset($setInstance['id']) || $errors->any()) open @endif>
                                    <summary data-set-summary>{{ $setInstance['set_name'] ?: 'Set '.($setIndex + 1) }}</summary>
                                    <div class="sp-set-editor-content">
                                <div class="sp-set-header">
                                    <label>Set name<input name="set_instances[{{ $setIndex }}][set_name]" value="{{ $setInstance['set_name'] ?? '' }}" maxlength="150"></label>
                                    <label>Internal identifier<input name="set_instances[{{ $setIndex }}][internal_identifier]" value="{{ data_get($setInstance, 'technical_specifications.internal_identifier', $setInstance['internal_identifier'] ?? '') }}" maxlength="100" placeholder="Internal label only"></label>
                                    <label>Set Property Code <small class="sp-field-optional">(Optional)</small><input name="set_instances[{{ $setIndex }}][property_code]" value="{{ $setInstance['property_code'] ?? '' }}" maxlength="150"></label>
                                    <label>Set serial number<input name="set_instances[{{ $setIndex }}][serial_number]" value="{{ $setInstance['serial_number'] ?? '' }}" maxlength="150"></label>
                                    <label>Set manufacturer<input name="set_instances[{{ $setIndex }}][manufacturer_name]" value="{{ $setInstance['manufacturer_name'] ?? '' }}" maxlength="150"></label>
                                    <label>Set model<input name="set_instances[{{ $setIndex }}][model]" value="{{ $setInstance['model'] ?? '' }}" maxlength="150"></label>
                                    <label>Set D/P<input name="set_instances[{{ $setIndex }}][date_purchased]" type="date" value="{{ $setInstance['date_purchased'] ?? '' }}"></label>
                                    <label>Set D/D<input name="set_instances[{{ $setIndex }}][date_deployed]" type="date" value="{{ $setInstance['date_deployed'] ?? '' }}"></label>
                                    <label>Set condition<select name="set_instances[{{ $setIndex }}][condition]">@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(($setInstance['condition'] ?? 'Good') === $condition)>{{ $condition }}</option>@endforeach</select></label>
                                    <button class="sp-icon-remove sp-remove-set" type="button" data-remove-set aria-label="Remove set">&times;</button>
                                </div>
                                <div class="sp-component-list" data-component-list>
                                    @foreach($setInstance['components'] ?? [] as $componentIndex => $component)
                                        <fieldset class="sp-set-component" data-set-component>
                                            @if(isset($component['id']))<input type="hidden" name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][id]" value="{{ $component['id'] }}">@endif
                                            <legend>{{ $component['component_type'] ?: 'Component' }}</legend>
                                            <div class="sp-equipment-grid sp-component-grid">
                                                <label>Component name or type<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][component_type]" value="{{ $component['component_type'] ?? '' }}" maxlength="50"></label>
                                                <label>Property code<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][property_code]" value="{{ $component['property_code'] ?? '' }}" maxlength="150"></label>
                                                <label>Manufacturer serial number<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][serial_number]" value="{{ $component['serial_number'] ?? '' }}" maxlength="150"></label>
                                                <label>Manufacturer / Brand<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][manufacturer_name]" value="{{ $component['manufacturer_name'] ?: ($component['brand'] ?? '') }}" maxlength="150"></label>
                                                <label>Model<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][model]" value="{{ $component['model'] ?? '' }}" maxlength="150"></label>
                                                <label>Component D/P<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][date_purchased]" type="date" value="{{ $component['date_purchased'] ?? '' }}"></label>
                                                <label>Component D/D<input name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][date_deployed]" type="date" value="{{ $component['date_deployed'] ?? '' }}"></label>
                                                <label>Equipment condition<select name="set_instances[{{ $setIndex }}][components][{{ $componentIndex }}][condition]">@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(($component['condition'] ?? 'Good') === $condition)>{{ $condition }}</option>@endforeach</select></label>
                                            </div>
                                            <button class="sp-icon-remove sp-remove-component" type="button" data-remove-component aria-label="Remove component">&times;</button>
                                        </fieldset>
                                    @endforeach
                                </div>
                                <button class="sp-button sp-button-secondary" type="button" data-add-component>+ Add component</button>
                                    </div>
                                </details>
                            </fieldset>
                        @endforeach
                    </div>
                    <p class="sp-form-error" role="alert" data-set-form-error hidden></p>
                    <button class="sp-button sp-button-secondary" type="button" data-add-set-instance>+ Add set</button>
                </section>

                <details class="sp-equipment-section sp-form-full sp-additional-information" data-additional-information @if($additionalOpen) open @endif>
                    <summary>
                        <span><strong>Additional Information</strong><small>Optional information</small></span>
                    </summary>
                    <div class="sp-equipment-grid" data-quantity-additional>
                        <label>Manufacturer / Brand<input name="additional_brand" value="{{ $manufacturerBrand }}" maxlength="150" data-quantity-brand></label>
                        <label>Model<input name="model" value="{{ old('model', $resource->model) }}" maxlength="150"></label>
                        <label>Accountable person<input name="accountable_person_name" value="{{ old('accountable_person_name', $resource->accountable_person_name) }}" maxlength="255"></label>
                        <label>Date purchased (D/P)<input name="date_purchased" type="date" value="{{ old('date_purchased', $resource->date_purchased?->format('Y-m-d')) }}"></label>
                        <label>Date deployed (D/D)<input name="date_deployed" type="date" value="{{ old('date_deployed', $resource->date_deployed?->format('Y-m-d')) }}"></label>
                        <label>Equipment condition<select name="equipment_condition"><option value="">Not recorded</option>@foreach(['Good','Damaged','Lost','Missing','Unusable'] as $condition)<option value="{{ $condition }}" @selected(old('equipment_condition', $resource->equipment_condition) === $condition)>{{ $condition }}</option>@endforeach</select></label>
                    </div>

                    <label>Description<textarea name="description" rows="3" maxlength="5000" placeholder="Optional description">{{ old('description', $resource->description) }}</textarea></label>
                </details>
            @elseif($kind === 'Service')
                <label>Technical service name <span class="sp-required" aria-label="Required">*</span><input name="name" value="{{ old('name', $resource->name) }}" maxlength="255" required></label>
                <label>Service code <small class="sp-field-optional">(Optional)</small><input name="code" value="{{ old('code', $resource->code) }}" maxlength="150"></label>
                <label>Managing office <span class="sp-form-readonly">{{ $office?->name ?? 'Assigned by server' }}</span></label>
                <label class="sp-form-full">Description<textarea name="description" rows="3" maxlength="5000" placeholder="Optional description">{{ old('description', $resource->description) }}</textarea></label>
            @else
                <p class="sp-form-full sp-help">Facility or other resource information.</p>
            @endif

            <div class="sp-inline-actions sp-form-full sp-form-actions">
                <a class="sp-button sp-button-secondary" href="{{ $resource->exists ? route('resources.show', $resource) : route('resources.index', ['kind' => $kind]) }}">Cancel</a>
                <x-button type="submit">{{ $resource->exists ? 'Save changes' : 'Add '.$kind }}</x-button>
            </div>
        </form>
    </x-card>

    @if($kind === 'Equipment')
        <dialog class="sp-confirm-dialog" data-category-add-dialog>
            <form method="POST" action="{{ route('resources.categories.store') }}" class="sp-form">
                @csrf
                <p class="sp-eyebrow">Equipment catalog</p>
                <h2>Add category</h2>
                <label>Category name<input name="name" maxlength="150" required></label>
                <p class="sp-alert sp-alert-error" data-category-error></p>
                <div class="sp-dialog-actions">
                    <button class="sp-button sp-button-secondary" type="button" data-category-dialog-close>Cancel</button>
                    <button class="sp-button sp-button-primary" type="submit">Add category</button>
                </div>
            </form>
        </dialog>
    @endif
</x-layouts.app>
