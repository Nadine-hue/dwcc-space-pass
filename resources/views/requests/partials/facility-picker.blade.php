@php
    $facilityOffices = $facilities->pluck('office')->filter()->unique('id')->sortBy('name');
@endphp
<div class="sp-modal" data-facility-picker-modal hidden role="dialog" aria-modal="true" aria-labelledby="facility-picker-title">
    <div class="sp-modal-panel">
        <div class="sp-modal-header sp-picker-header">
            <div>
                <p class="sp-eyebrow">FACILITY PICKER</p>
                <h2 id="facility-picker-title">Choose facilities</h2>
                <p class="sp-lede">Choose one or more facilities for your activity.</p>
            </div>
            <button type="button" class="sp-picker-close" data-facility-picker-close aria-label="Close facility picker">&times;</button>
        </div>
        <div class="sp-picker-toolbar sp-facility-picker-toolbar">
            <label>Search facilities<input type="search" data-facility-picker-search placeholder="Search facility name or description"></label>
            <label>Managing Office<select data-facility-picker-office><option value="">All offices</option>@foreach($facilityOffices as $office)<option value="{{ $office->id }}">{{ $office->name }}</option>@endforeach</select></label>
        </div>
        <div class="sp-equipment-list sp-facility-picker-list" data-facility-picker-list>
            @forelse($facilities as $facility)
                @php($searchText = implode(' ', [$facility->name, $facility->description ?? '', $facility->capacity ?? '', $facility->office?->name ?? '']))
                @php($openingTime = filled($facility->opening_time) ? substr((string) $facility->opening_time, 0, 5) : null)
                @php($closingTime = filled($facility->closing_time) ? substr((string) $facility->closing_time, 0, 5) : null)
                <article class="sp-equipment-row sp-facility-picker-row" data-facility-picker-row data-office="{{ $facility->office_id }}" data-search="{{ \Illuminate\Support\Str::lower($searchText) }}" data-facility-id="{{ $facility->id }}">
                    <div class="sp-equipment-info">
                        <div class="sp-equipment-title-line">
                            <h3>{{ $facility->name }}</h3>
                            <span class="sp-facility-availability is-unchecked" data-facility-availability data-facility-availability-state="unchecked" role="status">Availability not checked</span>
                        </div>
                        <p>{{ $facility->capacity !== null ? 'Capacity: '.$facility->capacity.' pax' : 'Capacity not recorded' }}</p>
                        <p>Operating hours: {{ $openingTime && $closingTime ? $openingTime.' to '.$closingTime : 'Not recorded' }}</p>
                        <div class="sp-equipment-office"><span>Managed by {{ $facility->office?->name ?? 'Office not assigned' }}</span></div>
                        @if(filled($facility->description))<p>{{ $facility->description }}</p>@endif
                    </div>
                    <label class="sp-facility-picker-choice" for="facility-picker-{{ $facility->id }}">
                        <input id="facility-picker-{{ $facility->id }}" type="checkbox" name="facility_resource_ids[]" value="{{ $facility->id }}" form="request-draft-form" data-facility-picker-input @checked(in_array((int) $facility->id, $selectedFacilityIds, true)) @disabled($disableFacilities)>
                        <span>Select</span>
                    </label>
                </article>
            @empty
                <x-empty-state title="No facilities available" description="There are no active facilities managed by active offices." />
            @endforelse
            <p class="sp-picker-empty" data-facility-picker-empty hidden>No facilities match these filters.</p>
        </div>
        <div class="sp-modal-footer">
            <p class="sp-help" data-facility-picker-feedback role="status" aria-live="polite">Availability is checked when a complete schedule is entered.</p>
            <div class="sp-picker-footer-actions">
                <span data-facility-picker-selection-count>{{ count($selectedFacilityIds) }} facilities selected</span>
                <button type="button" class="sp-button sp-button-primary" data-facility-picker-close>Done</button>
            </div>
        </div>
    </div>
</div>
