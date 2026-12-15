<x-layouts.app :title="'Manage Sets · '.$resource->name">
    <div class="sp-content-heading">
        <div>
            <p class="sp-eyebrow">{{ $resource->office?->name }} · Individual equipment inventory</p>
            <h2>Manage {{ $resource->name }}</h2>
            <p class="sp-lede">Search, inspect, edit, deactivate, or reactivate independently tracked sets.</p>
        </div>
        <div class="sp-inline-actions">
            <a class="sp-button sp-button-secondary" href="{{ route('resources.show', $resource) }}">View Equipment</a>
            @if($canManage)<a class="sp-button sp-button-secondary" href="{{ route('resources.edit', $resource) }}">Edit Equipment</a>@endif
        </div>
    </div>
    @if(session('status'))<div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="sp-alert sp-alert-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="eq-metrics-grid sp-managed-sets-summary" aria-label="Equipment set summary">
        <article class="eq-stat"><span>Total sets</span><strong>{{ $resource->total_quantity }}</strong></article>
        <article class="eq-stat is-highlight"><span>Recorded balance</span><strong>{{ $resource->inventory['available'] }}/{{ $resource->total_quantity }}</strong></article>
        <article class="eq-stat"><span>Active components</span><strong>{{ $componentCounts['active'] }}</strong></article>
        <article class="eq-stat"><span>Historical / inactive components</span><strong>{{ $componentCounts['historical'] }}</strong></article>
    </div>
    <p class="sp-managed-facility"><strong>Assigned facility</strong><span>{{ $resource->facilityResource?->name ?? 'Unrestricted' }}</span></p>

    <form method="GET" class="sp-filter-grid sp-managed-set-filters" aria-label="Search equipment sets">
        <label class="sp-managed-set-search">Search set name or identifier<input name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Name, internal ID, property code, or serial"></label>
        <label>Status<select name="status"><option value="">All sets</option><option value="available" @selected(($filters['status'] ?? '') === 'available')>Available</option><option value="unavailable" @selected(($filters['status'] ?? '') === 'unavailable')>Unavailable</option><option value="temporarily_unavailable" @selected(($filters['status'] ?? '') === 'temporarily_unavailable')>Temporarily Unavailable</option><option value="deactivated" @selected(($filters['status'] ?? '') === 'deactivated')>Deactivated</option></select></label>
        <div class="sp-filter-actions"><button class="sp-button sp-button-secondary" type="submit">Apply filters</button><a class="sp-button sp-button-secondary" href="{{ route('resources.sets.index', $resource) }}">Clear</a></div>
    </form>

    <x-card :title="$sets->total().' of '.$resource->setInstances()->count().' sets'" description="Each set remains one borrowable unit. Components are tracked beneath their set.">
        <div class="sp-managed-set-list">
            @forelse($sets as $set)
                @php($internalId = data_get($set->technical_specifications, 'internal_identifier'))
                <details class="sp-managed-set" data-managed-set>
                    <summary>
                        <span><strong>{{ $set->set_name ?: 'Equipment Set '.$set->id }}</strong><small>{{ $internalId ? 'Internal ID '.$internalId.' · ' : '' }}{{ $set->propertyCode?->code ?: ($set->serial_number ?: 'No official set identifier') }}</small></span>
                        <x-status-badge :tone="$set->management_status === 'Available' ? 'success' : ($set->management_status === 'Deactivated' ? 'neutral' : 'warning')">{{ $set->management_status }}</x-status-badge>
                        <span class="sp-managed-set-chevron" aria-hidden="true"></span>
                    </summary>
                    <div class="sp-managed-set-body">
                        <dl class="sp-managed-set-metadata">
                            <div><dt>Condition</dt><dd>{{ $set->condition }}</dd></div>
                            <div><dt>Manufacturer / model</dt><dd>{{ collect([$set->manufacturer_name ?: $set->brand, $set->model])->filter()->implode(' · ') ?: 'Not recorded' }}</dd></div>
                            <div><dt>Purchased / deployed</dt><dd>{{ $set->date_purchased?->format('M j, Y') ?: 'Not recorded' }} / {{ $set->date_deployed?->format('M j, Y') ?: 'Not recorded' }}</dd></div>
                            <div><dt>Required desktop components</dt><dd>{{ $set->missing_required_components->isEmpty() ? 'Complete' : 'Missing or unusable: '.$set->missing_required_components->implode(', ') }}</dd></div>
                            @if($set->temporary_unavailability_reason)<div><dt>Temporary unavailability</dt><dd>{{ $set->temporary_unavailability_reason }}{{ $set->temporarily_unavailable_at ? ' · '.$set->temporarily_unavailable_at->timezone(config('app.timezone'))->format('M j, Y g:i A') : '' }}</dd></div>@endif
                        </dl>
                        <ul class="sp-managed-component-summary">
                            @forelse($set->components->sortBy('id') as $equipmentComponent)
                                <li><strong>{{ $equipmentComponent->component_type }}</strong><span>{{ $equipmentComponent->condition }}{{ ! $equipmentComponent->active ? ' · Inactive' : '' }}</span><small>{{ $equipmentComponent->propertyCode?->code ?: ($equipmentComponent->property_code ?: ($equipmentComponent->serial_number ?: 'No identifier')) }}</small></li>
                            @empty<li>No components recorded.</li>@endforelse
                        </ul>
                        <div class="sp-managed-set-actions">
                            @if($canManage)
                                <a class="sp-button sp-button-secondary" href="{{ route('resources.sets.edit', [$resource, $set]) }}">Edit Set</a>
                                <a class="sp-button sp-button-secondary" href="{{ route('resources.sets.components', [$resource, $set]) }}">Manage Components</a>
                                <button class="sp-button sp-button-secondary" type="button" data-equipment-set-dialog-open="temporary-{{ $set->id }}">{{ $set->temporary_unavailability_reason ? 'Restore Availability' : 'Mark Temporarily Unavailable' }}</button>
                                <button class="sp-button {{ $set->active ? 'sp-button-danger' : 'sp-button-primary' }}" type="button" data-equipment-set-dialog-open="activation-{{ $set->id }}">{{ $set->active ? 'Deactivate Set' : 'Reactivate Set' }}</button>

                                <dialog class="sp-confirm-dialog sp-set-confirm-dialog" data-equipment-set-dialog="temporary-{{ $set->id }}" data-auto-open="{{ (string) old('set_id') === (string) $set->id && $errors->has('reason') && old('action') ? 'true' : 'false' }}" aria-modal="true" aria-labelledby="temporary-title-{{ $set->id }}">
                                    <h2 id="temporary-title-{{ $set->id }}">{{ $set->temporary_unavailability_reason ? 'Restore availability' : 'Mark temporarily unavailable' }}</h2>
                                    <p><strong>{{ $set->set_name ?: 'Equipment Set '.$set->id }}</strong></p>
                                    <p>{{ $set->temporary_unavailability_reason ? 'This restores the set’s temporary availability status. Deactivation and condition restrictions remain in effect.' : 'This removes the set from available inventory until availability is restored.' }}</p>
                                    <form method="POST" action="{{ route('resources.sets.temporary-availability', [$resource, $set]) }}" class="sp-form">
                                        @csrf @method('PATCH')<input type="hidden" name="set_id" value="{{ $set->id }}">
                                        @if($set->temporary_unavailability_reason)<input type="hidden" name="action" value="restore">@else
                                            <input type="hidden" name="action" value="mark">
                                            <label class="sp-set-action-reason">Reason <span aria-hidden="true">*</span><input name="reason" maxlength="255" required placeholder="Repair, inspection, or other reason" value="{{ old('set_id') == $set->id ? old('reason') : '' }}">@error('reason')<small class="eq-field-error">{{ $message }}</small>@enderror</label>
                                        @endif
                                        <div class="eq-dialog-actions"><button class="sp-button sp-button-secondary" type="button" data-equipment-set-dialog-close>Cancel</button><button class="sp-button sp-button-primary" type="submit">Confirm</button></div>
                                    </form>
                                </dialog>
                                <dialog class="sp-confirm-dialog sp-set-confirm-dialog" data-equipment-set-dialog="activation-{{ $set->id }}" data-auto-open="{{ (string) old('set_id') === (string) $set->id && $errors->has('reason') && old('active') !== null ? 'true' : 'false' }}" aria-modal="true" aria-labelledby="activation-title-{{ $set->id }}">
                                    <h2 id="activation-title-{{ $set->id }}">{{ $set->active ? 'Deactivate set' : 'Reactivate set' }}</h2>
                                    <p><strong>{{ $set->set_name ?: 'Equipment Set '.$set->id }}</strong></p>
                                    <p>{{ $set->active ? 'The set will be excluded from active inventory. Its identity and history will be retained.' : 'The set will return to active inventory, subject to its condition and temporary availability status.' }}</p>
                                    <form method="POST" action="{{ route('resources.sets.toggle', [$resource, $set]) }}" class="sp-form">
                                        @csrf @method('PATCH')<input type="hidden" name="active" value="{{ $set->active ? 0 : 1 }}"><input type="hidden" name="set_id" value="{{ $set->id }}">
                                        <label class="sp-set-action-reason">Reason <span aria-hidden="true">*</span><textarea name="reason" minlength="8" maxlength="500" required placeholder="Explain this status change">{{ old('set_id') == $set->id ? old('reason') : '' }}</textarea>@error('reason')<small class="eq-field-error">{{ $message }}</small>@enderror</label>
                                        <div class="eq-dialog-actions"><button class="sp-button sp-button-secondary" type="button" data-equipment-set-dialog-close>Cancel</button><button class="sp-button {{ $set->active ? 'sp-button-danger' : 'sp-button-primary' }}" type="submit">Confirm</button></div>
                                    </form>
                                </dialog>
                            @else
                                <a class="sp-button sp-button-secondary" href="{{ route('resources.sets.components', [$resource, $set]) }}">View Components</a>
                            @endif
                        </div>
                    </div>
                </details>
            @empty
                <x-empty-state title="No equipment sets" description="No sets match this search and status filter." />
            @endforelse
        </div>
        {{ $sets->links() }}
    </x-card>
</x-layouts.app>
