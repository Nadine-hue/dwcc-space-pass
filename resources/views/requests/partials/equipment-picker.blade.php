@php
    $pickerCollections = $equipment->pluck('collection')->filter()->unique('id')->sortBy('name');
    $pickerOffices = $equipment->pluck('office')->filter()->unique('id')->sortBy('name');
    $pickerQuantities = $equipment->mapWithKeys(function ($item) use ($selectedItems) {
        $memberIds = $item->group_resource_ids ?? [(int) $item->id];
        $storedQuantity = collect($memberIds)->sum(fn ($id) => (int) $selectedItems->get($id, 0));

        return [$item->id => (int) old('equipment_groups.'.$item->id, $storedQuantity)];
    });
    $selectedTypeCount = $pickerQuantities->filter(fn ($quantity) => $quantity > 0)->count();
    $selectedUnitCount = $pickerQuantities->sum();
@endphp
<div class="sp-modal" data-picker-modal hidden role="dialog" aria-modal="true" aria-labelledby="equipment-picker-title">
    <div class="sp-modal-panel">
        <div class="sp-modal-header sp-picker-header">
            <div>
                <p class="sp-eyebrow">Equipment picker</p>
                <h2 id="equipment-picker-title">{{ $title ?? 'Choose equipment' }}</h2>
                <p class="sp-lede">Choose a type and quantity. The managing office assigns specific items during approval and custody allocation.</p>
            </div>
            <button type="button" class="sp-picker-close" data-picker-close aria-label="Close equipment picker">×</button>
        </div>
        <div class="sp-picker-toolbar">
            <label>Search equipment<input type="search" data-picker-search placeholder="Search name, description, or collection"></label>
            <label>Collection<select data-picker-collection><option value="">All collections</option>@foreach($pickerCollections as $collection)<option value="{{ $collection->id }}">{{ $collection->name }}</option>@endforeach</select></label>
            <label>Managing Office<select data-picker-office><option value="">All offices</option>@foreach($pickerOffices as $office)<option value="{{ $office->id }}">{{ $office->name }}</option>@endforeach</select></label>
        </div>
        <div class="sp-equipment-list" data-equipment-list>
            @forelse($equipment as $item)
                @php
                    $memberIds = $item->group_resource_ids ?? [(int) $item->id];
                    $selectedQuantity = $pickerQuantities->get($item->id, 0);
                    $searchText = implode(' ', [
                        $item->name,
                        $item->search_description ?? '',
                        $item->collection?->name ?? '',
                    ]);
                    $availableQuantity = (int) ($item->available_quantity ?? 0);
                @endphp
                <div class="sp-equipment-row" data-equipment-row
                    data-collection="{{ $item->collection_id }}"
                    data-office="{{ $item->office_id }}"
                    data-search="{{ \Illuminate\Support\Str::lower($searchText) }}"
                    data-resource-name="{{ $item->name }}"
                    data-facility-only="{{ $item->borrow_mode === 'facility_only' ? '1' : '0' }}"
                    data-assigned-facility-id="{{ $item->facility_resource_id }}">
                    <div class="sp-equipment-info">
                        <div class="sp-equipment-title-line">
                            <h3>{{ $item->name }}</h3>
                            <span class="sp-availability-badge {{ $availableQuantity > 0 ? 'is-available' : 'is-unavailable' }}">
                                {{ $availableQuantity }} available
                            </span>
                        </div>
                        @if(filled($item->description))
                            <p>{{ $item->description }}</p>
                        @elseif(filled($item->search_description ?? null))
                            <p>{{ $item->search_description }}</p>
                        @endif
                        <div class="sp-equipment-office">
                            @if($item->facilityResource)
                                <span>{{ $item->facilityResource->name }}</span>
                                <span aria-hidden="true">•</span>
                                <span>Managed by {{ $item->office?->name }}</span>
                            @else
                                <span>Managed by {{ $item->office?->name }} — General Inventory</span>
                            @endif
                            @if($item->collection)
                                <span class="sp-equipment-collection">{{ $item->collection->name }}</span>
                            @endif
                        </div>
                        @if($item->borrow_mode === 'facility_only')
                            <p class="sp-help">Select this equipment only with {{ $item->facilityResource?->name ?? 'its assigned facility' }}.</p>
                        @endif
                    </div>
                    <div class="sp-quantity-control">
                        <label class="sr-only" for="equipment-group-{{ $item->id }}">Quantity for {{ $item->name }}</label>
                        <div class="sp-quantity-stepper">
                            <button type="button" data-quantity-step="-1" aria-label="Decrease {{ $item->name }} quantity" @disabled($availableQuantity < 1 || ($disableEquipment ?? false))>−</button>
                            <input id="equipment-group-{{ $item->id }}" form="request-draft-form" type="number"
                                name="equipment_groups[{{ $item->id }}]"
                                value="{{ $selectedQuantity }}"
                                min="0" max="{{ $availableQuantity }}" step="1"
                                data-equipment-quantity
                                data-resource-id="{{ $item->id }}"
                                data-equipment-member-ids="{{ json_encode($memberIds) }}"
                                data-base-disabled="{{ $availableQuantity < 1 || ($disableEquipment ?? false) ? '1' : '0' }}"
                                @disabled($availableQuantity < 1 || ($disableEquipment ?? false))>
                            <button type="button" data-quantity-step="1" aria-label="Increase {{ $item->name }} quantity" @disabled($availableQuantity < 1 || ($disableEquipment ?? false))>+</button>
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state title="No equipment available" description="There is no active equipment in the current inventory." />
            @endforelse
            <p class="sp-picker-empty" data-picker-empty hidden>No equipment matches these filters.</p>
        </div>
        <div class="sp-modal-footer">
            <p data-picker-feedback class="sp-help" role="status"></p>
            <div class="sp-picker-footer-actions">
                <span data-picker-selection-count>{{ $selectedTypeCount }} types · {{ $selectedUnitCount }} units selected</span>
                <button type="button" class="sp-button sp-button-secondary" data-picker-close>Save and close</button>
            </div>
        </div>
    </div>
</div>
