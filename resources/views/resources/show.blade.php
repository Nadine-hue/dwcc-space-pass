<x-layouts.app :title="$resource->name">
    @include('components.office-management-tabs', ['resource' => $resource])
    <div class="eq-show-page">
        <header class="eq-page-heading">
            <a class="eq-button eq-button-secondary" href="{{ route('resources.index', ['kind' => $resource->kind]) }}">Back to {{ $resource->kind === 'Equipment' ? 'Inventory' : 'Facility Management' }}</a>
            <div class="eq-page-identity">
                <p class="eq-eyebrow">{{ $resource->kind }} · {{ $resource->office?->name }}</p>
                <h1>{{ $resource->name }}</h1>
                @if(filled($resource->code) || filled($resource->serials->first()?->serial_number))<p class="eq-page-description">{{ $resource->code ?: $resource->serials->first()->serial_number }}</p>@endif
                @if(filled($resource->description))<p class="eq-page-description">{{ $resource->description }}</p>@endif
            </div>
            <span class="eq-status-pill {{ $resource->active ? 'is-active' : 'is-inactive' }}">
                {{ $resource->active ? 'Active' : 'Inactive' }}
            </span>
        </header>

        @if($resource->kind === 'Equipment')
            <section class="eq-card" aria-labelledby="eq-inventory-overview-heading">
                <div class="eq-card-header"><h2 id="eq-inventory-overview-heading">Inventory overview</h2></div>
                <div class="eq-metrics-grid" aria-label="Equipment inventory summary">
                    <div class="eq-stat"><span>Total quantity</span><strong>{{ $resource->total_quantity }}</strong></div>
                    <div class="eq-stat is-highlight"><span>Recorded balance</span><strong>{{ $resource->inventory['available'] }}</strong></div>
                    <div class="eq-stat"><span>Borrowed / overdue holds</span><strong>{{ $resource->inventory['borrowed'] }}</strong></div>
                    <div class="eq-stat"><span>Reserved quantity</span><strong>{{ $resource->inventory['reserved'] }}</strong></div>
                    <div class="eq-stat"><span>Temporary unavailable quantity</span><strong>{{ $resource->inventory['temporary_unavailable'] }}</strong></div>
                    <div class="eq-stat"><span>Permanent unavailable quantity</span><strong>{{ $resource->unavailable_quantity }}</strong></div>
                </div>
                <p class="eq-info-banner"><span>Recorded balance is a conservative inventory summary and is not guaranteed availability for every requested date and time.</span></p>
            </section>
        @endif

        @if(session('status'))
            <div class="eq-alert" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())<div class="eq-alert" role="alert"><strong>Equipment status change was not completed.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <section class="eq-card" aria-labelledby="eq-details-heading">
            <div class="eq-card-header">
                <h2 id="eq-details-heading">{{ $resource->kind }} details</h2>
                <div class="eq-header-actions">
                    <a class="eq-button eq-button-secondary" href="{{ route('resources.edit', ['resource' => $resource->getRouteKey()]) }}">Edit</a>
                    @if($resource->kind === 'Equipment')
                        <button class="eq-button {{ $resource->active ? 'eq-button-danger' : 'eq-button-secondary' }}" type="button" data-equipment-status-open aria-haspopup="dialog">{{ $resource->active ? 'Deactivate' : 'Reactivate' }}</button>
                    @else
                        <form method="POST" action="{{ route('resources.toggle', $resource) }}">@csrf @method('PATCH')<button class="eq-button {{ $resource->active ? 'eq-button-danger' : 'eq-button-secondary' }}" type="submit">{{ $resource->active ? 'Deactivate' : 'Activate' }}</button></form>
                    @endif
                </div>
            </div>

            <div class="eq-metadata-grid">
                @if(false && $resource->kind === 'Equipment')
                    <div class="eq-metadata-item">
                        <span>Equipment name</span>
                        <strong>{{ $resource->name }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Managing office</span>
                        <strong>{{ $resource->office?->name ?: 'Not assigned' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Collection</span>
                        <strong>{{ $resource->collection?->name ?: 'Not assigned' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Category</span>
                        <strong>{{ $resource->equipmentCategory?->name ?? $resource->category ?? 'Not assigned' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Recording method</span>
                        <strong>{{ $resource->recording_method === 'per_item' ? 'Per item' : ($resource->recording_method === 'quantity' ? 'By quantity' : 'Legacy equipment') }}</strong>
                    </div>
                    @if(filled($resource->code))
                        <div class="eq-metadata-item">
                            <span>Property identification code</span>
                            <strong>{{ $resource->code }}</strong>
                        </div>
                    @endif
                    @if(filled($resource->serials->first()?->serial_number))
                        <div class="eq-metadata-item">
                            <span>Manufacturer serial number</span>
                            <strong>{{ $resource->serials->first()->serial_number }}</strong>
                        </div>
                    @endif
                    <div class="eq-metadata-item">
                        <span>Brand</span>
                        <strong>{{ $resource->brand ?: 'Not recorded' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Model</span>
                        <strong>{{ $resource->model ?: 'Not recorded' }}</strong>
                    </div>
                    @if($resource->serials->first()?->manufacturer_name)
                        <div class="eq-metadata-item">
                            <span>Manufacturer</span>
                            <strong>{{ $resource->serials->first()->manufacturer_name }}</strong>
                        </div>
                    @endif
                    <div class="eq-metadata-item">
                        <span>Accountable person</span>
                        <strong>{{ $resource->accountable_person_name ?: 'Not recorded' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Borrowing mode</span>
                        <strong>{{ $resource->borrow_mode === 'facility_only' ? 'Use within assigned facility only' : ($resource->borrow_mode === 'separate' ? 'Borrow separately' : 'Not recorded') }}</strong>
                    </div>
                    @if($resource->borrow_mode === 'facility_only')
                        <div class="eq-metadata-item">
                            <span>Assigned facility</span>
                            <strong>{{ $resource->facilityResource?->name ?: 'Not assigned' }}</strong>
                        </div>
                    @endif
                    @if($resource->recording_method === 'quantity')
                        <div class="eq-metadata-item">
                            <span>Quantity</span>
                            <strong>{{ $resource->total_quantity }}</strong>
                        </div>
                    @endif
                    <div class="eq-metadata-item">
                        <span>D/P</span>
                        <strong>{{ $resource->date_purchased?->format('M j, Y') ?: 'Not recorded' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>D/D</span>
                        <strong>{{ $resource->date_deployed?->format('M j, Y') ?: 'Not recorded' }}</strong>
                    </div>
                    <div class="eq-metadata-item">
                        <span>Condition</span>
                        <strong>{{ $resource->equipment_condition ?: 'Not recorded' }}</strong>
                    </div>
                @endif
                @if($resource->kind !== 'Equipment')
                    <div class="eq-metadata-item"><span>Owner office</span><strong>{{ $resource->office?->name }}</strong></div>
                    <div class="eq-metadata-item"><span>Description</span><strong>{{ $resource->description ?: 'Not provided' }}</strong></div>
                @endif
            </div>

            @if($resource->kind === 'Equipment')
                <div class="eq-metadata-grid">
                    <div class="eq-metadata-item"><span>Managing office</span><strong>{{ $resource->office?->name }}</strong></div>
                    @if(filled($resource->code))<div class="eq-metadata-item"><span>Property identification code</span><strong>{{ $resource->code }}</strong></div>@endif
                    @if(filled($resource->equipmentCategory?->name ?? $resource->category))<div class="eq-metadata-item"><span>Category</span><strong>{{ $resource->equipmentCategory?->name ?? $resource->category }}</strong></div>@endif
                    @if(filled($resource->collection?->name))<div class="eq-metadata-item"><span>Collection</span><strong>{{ $resource->collection->name }}</strong></div>@endif
                    @if(filled($resource->brand))<div class="eq-metadata-item"><span>Brand</span><strong>{{ $resource->brand }}</strong></div>@endif
                    @if(filled($resource->model))<div class="eq-metadata-item"><span>Model</span><strong>{{ $resource->model }}</strong></div>@endif
                    @if(filled($resource->borrow_mode))<div class="eq-metadata-item"><span>Borrowing mode</span><strong>{{ $resource->borrow_mode === 'facility_only' ? 'Use within assigned facility only' : 'Borrow separately' }}</strong></div>@endif
                    @if(filled($resource->equipment_condition))<div class="eq-metadata-item"><span>Condition</span><strong>{{ $resource->equipment_condition }}</strong></div>@endif
                </div>
                <details class="eq-card"><summary>Additional Equipment Details</summary><div class="eq-metadata-grid">
                    @if(filled($resource->recording_method))<div class="eq-metadata-item"><span>Recording method</span><strong>{{ $resource->recording_method === 'per_item' ? 'Per item' : ($resource->recording_method === 'quantity' ? 'By quantity' : 'Legacy equipment') }}</strong></div>@endif
                    @if(filled($resource->serials->first()?->serial_number))<div class="eq-metadata-item"><span>Manufacturer serial number</span><strong>{{ $resource->serials->first()->serial_number }}</strong></div>@endif
                    @if(filled($resource->serials->first()?->manufacturer_name))<div class="eq-metadata-item"><span>Manufacturer</span><strong>{{ $resource->serials->first()->manufacturer_name }}</strong></div>@endif
                    @if(filled($resource->accountable_person_name))<div class="eq-metadata-item"><span>Accountable person</span><strong>{{ $resource->accountable_person_name }}</strong></div>@endif
                    @if($resource->borrow_mode === 'facility_only' && filled($resource->facilityResource?->name))<div class="eq-metadata-item"><span>Assigned facility</span><strong>{{ $resource->facilityResource->name }}</strong></div>@endif
                    @if($resource->recording_method === 'quantity')<div class="eq-metadata-item"><span>Quantity</span><strong>{{ $resource->total_quantity }}</strong></div>@endif
                    @if($resource->date_purchased)<div class="eq-metadata-item"><span>D/P</span><strong>{{ $resource->date_purchased->format('M j, Y') }}</strong></div>@endif
                    @if($resource->date_deployed)<div class="eq-metadata-item"><span>D/D</span><strong>{{ $resource->date_deployed->format('M j, Y') }}</strong></div>@endif
                </div></details>
                @if($statusHistory->isNotEmpty())<details class="eq-card"><summary>Status-change history</summary><ul class="eq-history-list">@foreach($statusHistory as $event)<li><strong>{{ $event->details['new_status'] ?? ucfirst(str_replace('resource.','',$event->action)) }}</strong> by {{ $event->actor?->name ?? 'Authorized personnel' }} on {{ $event->occurred_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} @if($event->details['reason'] ?? null) — {{ $event->details['reason'] }}@endif @if($event->details['remarks'] ?? null)<br><span>{{ $event->details['remarks'] }}</span>@endif</li>@endforeach</ul></details>@endif
            @endif

            @if($resource->kind !== 'Equipment' && $resource->category)
                <p class="eq-category-line"><span>Category</span><strong>{{ $resource->category }}</strong></p>
            @endif

            @if($resource->kind !== 'Equipment')<div class="eq-resource-status">
                <span>Resource status</span>
                <span class="eq-status-pill {{ $resource->active ? 'is-active' : 'is-inactive' }}">
                    {{ $resource->active ? 'Active' : 'Inactive' }}
                </span>
            </div>@endif

            @if($resource->kind === 'Equipment')
                @if(false)<div class="eq-metrics-grid" aria-label="Equipment inventory summary">
                    <div class="eq-stat">
                        <span>Total quantity</span>
                        <strong>{{ $resource->total_quantity }}</strong>
                    </div>
                    <div class="eq-stat is-highlight">
                        <span>Recorded balance</span>
                        <strong>{{ $resource->inventory['available'] }}</strong>
                    </div>
                    <div class="eq-stat">
                        <span>Permanent unavailable quantity</span>
                        <strong>{{ $resource->unavailable_quantity }}</strong>
                    </div>
                    <div class="eq-stat">
                        <span>Temporary unavailable quantity</span>
                        <strong>{{ $resource->inventory['temporary_unavailable'] }}</strong>
                    </div>
                    <div class="eq-stat">
                        <span>Borrowed quantity</span>
                        <strong>{{ $resource->inventory['borrowed'] }}</strong>
                    </div>
                    <div class="eq-stat">
                        <span>Reserved quantity</span>
                        <strong>{{ $resource->inventory['reserved'] }}</strong>
                    </div>
                </div>@endif
                @if($resource->is_set)
                    <div class="eq-set-inventory">
                        <h3>Individually tracked sets</h3>
                        <p>{{ $resource->setInstances->count() }} sets · {{ $resource->setInstances->sum(fn ($set) => $set->components->count()) }} component records · components are not independently borrowable.</p>
                        <a class="eq-button eq-button-secondary" href="{{ route('resources.sets.index', $resource) }}">Manage Sets</a>
                    </div>
                @endif
            @else
                <div class="eq-metrics-grid eq-facility-metrics">
                    <div class="eq-stat">
                        <span>Capacity in people</span>
                        <strong>{{ $resource->capacity }}</strong>
                    </div>
                </div>
            @endif

            @if($resource->kind !== 'Equipment')<p class="eq-info-banner">
                <svg viewBox="0 0 20 20" aria-hidden="true">
                    <circle cx="10" cy="10" r="7.5" fill="none" stroke="currentColor" stroke-width="1.5"></circle>
                    <path d="M10 9v4m0-7h.01" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"></path>
                </svg>
                <span>Recorded balance is a conservative inventory summary and is not guaranteed availability for every requested date and time.</span>
            </p>@endif
        </section>

        @if($resource->kind === 'Equipment')
            @php
                $statusReasons = $resource->active
                    ? ['Beyond repair', 'Obsolete equipment', 'Permanent loss', 'Disposal', 'Transfer of ownership', 'No longer offered for borrowing', 'Incorrect inventory entry', 'Permanent retirement', 'Other']
                    : ['Equipment repaired or restored', 'Equipment returned to borrowing inventory', 'Previous deactivation corrected', 'Equipment approved for reuse', 'Other'];
                $statusAction = $resource->active ? 'Deactivate' : 'Reactivate';
                $statusErrorMessages = collect(['reason', 'remarks', 'active'])->flatMap(fn ($field) => $errors->get($field))->filter()->values();
                $statusFormError = $statusErrorMessages->isNotEmpty() || old('reason') !== null || old('remarks') !== null;
            @endphp
            <dialog class="sp-confirm-dialog eq-status-dialog" data-equipment-status-dialog data-auto-open="{{ $statusFormError ? 'true' : 'false' }}" role="dialog" aria-modal="true" aria-labelledby="equipment-status-dialog-title">
                <div class="eq-status-dialog-header">
                    <h2 id="equipment-status-dialog-title">{{ $statusAction }} Equipment</h2>
                    <button class="eq-dialog-close" type="button" data-equipment-status-close aria-label="Close dialog">&times;</button>
                </div>
                <div class="eq-status-summary">
                    <strong>{{ $resource->name }}</strong>
                    <dl>
                        <div><dt>Identifier</dt><dd>{{ $resource->code ?: ($resource->serials->first()?->serial_number ?: 'Not recorded') }}</dd></div>
                        <div><dt>Managing office</dt><dd>{{ $resource->office?->name ?: 'Not assigned' }}</dd></div>
                        <div><dt>Current status</dt><dd>{{ $resource->active ? 'Active' : 'Inactive' }}</dd></div>
                    </dl>
                </div>
                @if($statusFormError)
                    <div class="eq-status-error" role="alert">
                        <strong>Unable to {{ strtolower($statusAction) }} equipment</strong>
                        @if($statusErrorMessages->isNotEmpty())
                            <ul>@foreach($statusErrorMessages as $message)<li>{{ $message }}</li>@endforeach</ul>
                        @else
                            <p>Review the entered reason and remarks, then try again.</p>
                        @endif
                    </div>
                @endif
                <form method="POST" action="{{ route('resources.toggle', $resource) }}" data-equipment-status-form>
                    @csrf @method('PATCH')
                    <label>Reason <span class="eq-req">*</span>
                        <select name="reason" required>
                            <option value="">Select a reason</option>
                            @foreach($statusReasons as $reason)<option value="{{ $reason }}" @selected(old('reason') === $reason)>{{ $reason }}</option>@endforeach
                        </select>
                        @error('reason')<small class="eq-field-error">{{ $message }}</small>@enderror
                    </label>
                    <label>Explanatory remarks <span class="eq-req">*</span>
                        <textarea name="remarks" minlength="8" maxlength="5000" required>{{ old('remarks') }}</textarea>
                        @error('remarks')<small class="eq-field-error">{{ $message }}</small>@enderror
                    </label>
                    @if($resource->active)
                        <div class="eq-status-restriction" role="note">
                            <svg aria-hidden="true" viewBox="0 0 20 20"><circle cx="10" cy="10" r="7.5" fill="none" stroke="currentColor" stroke-width="1.5"></circle><path d="M10 6.5v4.25m0 2.5h.01" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"></path></svg>
                            <div><strong>Deactivation restrictions</strong><p>Equipment with outstanding approved reservations or unresolved accountability obligations cannot be deactivated.</p></div>
                        </div>
                        <p class="eq-status-notice">Equipment will be unavailable for borrowing until reactivated. All historical records and audit history will be preserved.</p>
                    @else
                        <p class="eq-status-notice">Reactivation does not clear damage, loss, maintenance, or other unavailability restrictions.</p>
                    @endif
                    <div class="eq-dialog-actions">
                        <button class="eq-button eq-button-secondary" type="button" data-equipment-status-close>Cancel</button>
                        <button class="eq-button {{ $resource->active ? 'eq-button-danger' : 'eq-button-primary' }}" type="submit">{{ $statusAction }}</button>
                    </div>
                </form>
            </dialog>
        @endif

        @if(in_array($resource->kind, ['Facility', 'Equipment'], true))
            <section class="eq-card eq-unavailability-card" aria-labelledby="eq-unavailability-heading">
                <div class="eq-section-heading">
                    <div>
                        <h2 id="eq-unavailability-heading">{{ $resource->kind === 'Facility' ? 'Facility unavailability' : 'Equipment unavailability' }}</h2>
                        <p>Current and future periods affect the conservative recorded balance; expired periods remain historical records.</p>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('resources.unavailability.store', $resource) }}"
                    class="eq-unavailability-form {{ $resource->kind === 'Equipment' ? 'is-equipment' : 'is-facility' }}"
                >
                    @csrf
                    @if($resource->kind === 'Equipment')
                        <label class="eq-field eq-quantity">
                            <span>Quantity <span class="eq-req">*</span></span>
                            <input name="quantity" type="number" min="1" max="{{ $resource->total_quantity }}" step="1" value="{{ old('quantity') }}" required>
                        </label>
                    @endif
                    <label class="eq-field eq-start">
                        <span>Starts at <span class="eq-req">*</span></span>
                        <input name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" required>
                    </label>
                    <label class="eq-field eq-end">
                        <span>Ends at <span class="eq-req">*</span></span>
                        <input name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" required>
                    </label>
                    <label class="eq-field eq-reason">
                        <span>Reason <span class="eq-req">*</span></span>
                        <input name="reason" maxlength="500" value="{{ old('reason') }}" placeholder="Why is this unavailable?" required>
                    </label>
                    <div class="eq-submit-wrap">
                        <button class="eq-button eq-button-primary" type="submit">Add period</button>
                    </div>
                </form>

                <div class="eq-table-wrap">
                    <table class="eq-table">
                        <thead>
                            <tr>
                                <th scope="col">Period</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Reason</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resource->unavailability as $block)
                                @php
                                    $periodStatus = !$block->active
                                        ? 'Inactive'
                                        : ($block->ends_at?->timezone(config('app.timezone'))->lessThanOrEqualTo(now(config('app.timezone')))
                                            ? 'Expired'
                                            : ($block->starts_at?->timezone(config('app.timezone'))->isFuture() ? 'Scheduled' : 'Ongoing'));
                                @endphp
                                <tr>
                                    <td>{{ $block->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} – {{ $block->ends_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
                                    <td>{{ $block->quantity }}</td>
                                    <td>{{ $block->reason }}</td>
                                    <td>{{ $periodStatus }}</td>
                                    <td>
                                        <div class="eq-row-actions">
                                            <a class="eq-button eq-button-secondary" href="{{ route('resources.unavailability.edit', ['unavailability' => $block->getRouteKey()]) }}">Edit</a>
                                            <form method="POST" action="{{ route('resources.unavailability.toggle', $block) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="eq-button eq-button-secondary" type="submit">
                                                    {{ $block->active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="eq-empty-cell">
                                        <div class="eq-empty-state">
                                            <h3>No unavailability periods</h3>
                                            <p>No scheduled periods have been recorded.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
                @if($resource->kind === 'Equipment' && !$resource->is_set && $resource->serials->where('active', true)->isNotEmpty())
                    @can('update', $resource)
                        <div class="eq-set-inventory" aria-labelledby="replacement-heading">
                            <h3 id="replacement-heading">Replace a serialised asset</h3>
                            <p class="eq-help-text">The original serial remains inactive and historical; the replacement receives a new identity.</p>
                            <form method="POST" action="{{ route('resources.replace-serial', $resource) }}" class="eq-form-grid">
                                @csrf
                                <label>Original asset<select name="original_serial_id" required><option value="" selected disabled>Select active asset</option>@foreach($resource->serials->where('active', true) as $serial)<option value="{{ $serial->id }}">{{ $serial->serial_number }}</option>@endforeach</select></label>
                                <label>Replacement serial<input name="serial_number" maxlength="150" required></label>
                                <label>Manufacturer <span class="eq-optional">(Optional)</span><input name="manufacturer_name" maxlength="150"></label>
                                <label>Replacement remarks<textarea name="notes" minlength="8" maxlength="5000" required></textarea></label>
                                <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                                <button class="eq-button eq-button-secondary" type="submit">Register replacement</button>
                            </form>
                        </div>
                    @endcan
                @endif
    </div>

    @push('scripts')
        <script>
            (() => {
                const dialog = document.querySelector('[data-equipment-status-dialog]');
                const opener = document.querySelector('[data-equipment-status-open]');
                if (!(dialog instanceof HTMLDialogElement) || !opener) return;
                const form = dialog.querySelector('[data-equipment-status-form]');
                const closeButtons = dialog.querySelectorAll('[data-equipment-status-close]');
                let lastFocused = opener;

                const focusable = () => [...dialog.querySelectorAll('button:not([disabled]), select, textarea, input:not([disabled]), a[href]')]
                    .filter((element) => element.offsetParent !== null);
                const close = () => {
                    if (dialog.open) dialog.close();
                };
                const open = () => {
                    lastFocused = document.activeElement instanceof HTMLElement ? document.activeElement : opener;
                    if (!dialog.open) dialog.showModal();
                    focusable()[0]?.focus();
                };

                opener.addEventListener('click', open);
                closeButtons.forEach((button) => button.addEventListener('click', close));
                dialog.addEventListener('click', (event) => {
                    const bounds = dialog.getBoundingClientRect();
                    if (event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) close();
                });
                dialog.addEventListener('cancel', (event) => {
                    event.preventDefault();
                    close();
                });
                dialog.addEventListener('keydown', (event) => {
                    if (event.key !== 'Tab') return;
                    const elements = focusable();
                    if (!elements.length) return;
                    const first = elements[0];
                    const last = elements[elements.length - 1];
                    if (event.shiftKey && document.activeElement === first) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                });
                dialog.addEventListener('close', () => {
                    lastFocused?.focus?.();
                });
                form?.addEventListener('submit', (event) => {
                    if (form.dataset.submitting === 'true') {
                        event.preventDefault();
                        return;
                    }
                    if (!form.checkValidity()) return;
                    form.dataset.submitting = 'true';
                    const submit = form.querySelector('button[type="submit"]');
                    if (submit) {
                        submit.disabled = true;
                        submit.textContent = 'Processing…';
                    }
                });
                if (dialog.dataset.autoOpen === 'true') open();
            })();
        </script>
    @endpush

    @push('styles')
        <style>
            .eq-status-dialog { width: min(calc(100% - 2rem), 32.5rem); max-height: min(90dvh, 44rem); overflow: auto; padding: 1.25rem; }
            .eq-status-dialog::backdrop { background: rgb(24 53 39 / .6); }
            .eq-status-dialog-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
            .eq-status-dialog-header h2 { margin: 0; color: #1b4332; font-size: 1.2rem; }
            .eq-dialog-close { display: inline-flex; width: 2rem; height: 2rem; align-items: center; justify-content: center; border: 0; border-radius: .4rem; background: transparent; color: #526b5e; font-size: 1.5rem; line-height: 1; cursor: pointer; }
            .eq-dialog-close:hover { background: #edf3e7; color: #1b4332; }
            .eq-status-summary { margin-bottom: 1rem; border: 1px solid #dbe9e2; border-radius: .6rem; padding: .8rem; background: #f7fbf6; color: #1e293b; }
            .eq-status-summary > strong { display: block; color: #1b4332; }
            .eq-status-summary dl { display: grid; gap: .35rem; margin: .65rem 0 0; }
            .eq-status-summary dl div { display: grid; grid-template-columns: 8.5rem minmax(0, 1fr); gap: .75rem; font-size: .8rem; }
            .eq-status-summary dt { color: #64748b; font-weight: 600; }
            .eq-status-summary dd { margin: 0; overflow-wrap: anywhere; }
            .eq-status-dialog form { display: grid; gap: .7rem; }
            .eq-status-dialog label { display: grid; gap: .3rem; color: #334155; font-size: .82rem; font-weight: 650; }
            .eq-status-dialog select, .eq-status-dialog textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: .65rem .75rem; background: #fff; color: #1e293b; font: inherit; font-size: .85rem; }
            .eq-status-dialog textarea { min-height: 7rem; resize: vertical; }
            .eq-status-dialog select:focus-visible, .eq-status-dialog textarea:focus-visible { outline: 2px solid #1f4e3d; outline-offset: 2px; border-color: #1f4e3d; }
            .eq-status-notice { margin: 0; border-radius: .5rem; padding: .7rem .8rem; background: #f8fafc; color: #526b5e; font-size: .78rem; line-height: 1.5; }
            .eq-status-restriction { display: flex; align-items: flex-start; gap: .55rem; border: 1px solid #fecaca; border-radius: .5rem; padding: .7rem .8rem; background: #fef2f2; color: #991b1b; font-size: .78rem; line-height: 1.45; }
            .eq-status-restriction svg { width: 1rem; height: 1rem; flex: none; margin-top: .05rem; }
            .eq-status-restriction strong { display: block; color: #7f1d1d; font-weight: 700; }
            .eq-status-restriction p { margin: .2rem 0 0; }
            .eq-status-error { margin-bottom: .85rem; border: 1px solid #fecaca; border-radius: .5rem; padding: .7rem .8rem; background: #fef2f2; color: #991b1b; font-size: .8rem; line-height: 1.45; }
            .eq-status-error strong { color: #7f1d1d; font-weight: 700; }
            .eq-status-error ul { margin: .35rem 0 0 1.1rem; padding: 0; }
            .eq-status-error p { margin: .35rem 0 0; }
            .eq-field-error { color: #b91c1c; font-size: .76rem; font-weight: 600; }
            .eq-dialog-actions { position: sticky; bottom: -.25rem; display: flex; justify-content: flex-end; gap: .6rem; margin-top: .15rem; border-top: 1px solid #e2e8f0; padding: .8rem 0 .1rem; background: #fff; }
            .eq-show-page {
                display: grid;
                gap: 1.25rem;
                max-width: 72rem;
                margin: 0 auto;
                color: #1e293b;
            }

            .eq-show-page .eq-page-heading,
            .eq-show-page .eq-card-header,
            .eq-show-page .eq-section-heading {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }

            .eq-show-page .eq-page-identity,
            .eq-show-page .eq-section-heading > div {
                min-width: 0;
            }

            .eq-show-page .eq-eyebrow {
                margin: 0 0 .35rem;
                color: #64748b;
                font-size: .75rem;
                font-weight: 700;
                letter-spacing: .06em;
                text-transform: uppercase;
            }

            .eq-show-page .eq-page-heading h1 {
                margin: 0;
                color: #1b4332;
                font-size: clamp(1.5rem, 3vw, 2rem);
                line-height: 1.2;
            }

            .eq-show-page .eq-page-description {
                margin: .45rem 0 0;
                color: #64748b;
                font-size: .9rem;
            }

            .eq-show-page .eq-status-pill {
                display: inline-flex;
                flex: none;
                align-items: center;
                border-radius: 9999px;
                padding: 2px 10px;
                font-size: .75rem;
                font-weight: 600;
            }

            .eq-show-page .eq-status-pill.is-active {
                background: #dcfce7;
                color: #166534;
            }

            .eq-show-page .eq-status-pill.is-inactive {
                background: #f1f5f9;
                color: #475569;
            }

            .eq-show-page .eq-alert {
                margin: 0;
                border: 1px solid #bbf7d0;
                border-radius: 8px;
                padding: .75rem 1rem;
                background: #f0fdf4;
                color: #166534;
            }

            .eq-show-page .eq-card {
                min-width: 0;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 1.25rem;
                background: #ffffff;
                box-shadow: 0 4px 14px rgb(15 23 42 / .04);
            }

            .eq-show-page .eq-card-header {
                align-items: flex-start;
                flex-wrap: wrap;
                margin-bottom: 1rem;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: .85rem;
            }

            .eq-show-page .eq-card-header h2,
            .eq-show-page .eq-section-heading h2 {
                margin: 0;
                color: #1b4332;
                font-size: 1.1rem;
                line-height: 1.35;
            }

            .eq-show-page .eq-section-heading {
                align-items: flex-start;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: .85rem;
            }

            .eq-show-page .eq-section-heading p {
                margin: .35rem 0 0;
                color: #64748b;
                font-size: .82rem;
                line-height: 1.5;
            }

            .eq-show-page .eq-header-actions,
            .eq-show-page .eq-row-actions {
                display: flex;
                flex: none;
                align-items: center;
                flex-wrap: wrap;
                gap: .5rem;
            }

            .eq-show-page .eq-header-actions form,
            .eq-show-page .eq-row-actions form {
                margin: 0;
            }

            .eq-show-page .eq-button {
                display: inline-flex;
                min-height: 40px;
                align-items: center;
                justify-content: center;
                border: 1px solid transparent;
                border-radius: 6px;
                padding: 0 16px;
                font: inherit;
                font-size: .84rem;
                font-weight: 650;
                text-decoration: none;
                white-space: nowrap;
                cursor: pointer;
                transition: background-color .15s ease, border-color .15s ease, color .15s ease;
            }

            .eq-show-page .eq-button:focus-visible,
            .eq-show-page input:focus-visible {
                outline: 2px solid #1f4e3d;
                outline-offset: 2px;
            }

            .eq-show-page .eq-button-primary {
                border-color: #1f4e3d;
                background: #1f4e3d;
                color: #ffffff;
            }

            .eq-show-page .eq-button-primary:hover {
                border-color: #1b4332;
                background: #1b4332;
            }

            .eq-show-page .eq-button-secondary {
                border-color: #cbd5e1;
                background: #ffffff;
                color: #1f4e3d;
            }

            .eq-show-page .eq-button-secondary:hover {
                border-color: #94a3b8;
                background: #f8fafc;
            }

            .eq-show-page .eq-button-danger {
                border-color: #fecaca;
                background: #ffffff;
                color: #b91c1c;
            }

            .eq-show-page .eq-button-danger:hover {
                border-color: #fca5a5;
                background: #fee2e2;
                color: #b91c1c;
            }

            .eq-show-page .eq-metadata-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1rem;
                border-bottom: 1px solid #e2e8f0;
                padding: .15rem 0 1rem;
            }

            .eq-show-page .eq-metadata-item {
                display: grid;
                align-content: start;
                gap: .3rem;
                min-width: 0;
            }

            .eq-show-page .eq-metadata-item > span,
            .eq-show-page .eq-category-line > span,
            .eq-show-page .eq-resource-status > span:first-child,
            .eq-show-page .eq-stat > span {
                color: #64748b;
                font-size: .76rem;
                font-weight: 600;
            }

            .eq-show-page .eq-metadata-item strong,
            .eq-show-page .eq-category-line strong {
                overflow-wrap: anywhere;
                color: #1e293b;
                font-size: .88rem;
                font-weight: 600;
            }

            .eq-show-page .eq-category-line {
                display: flex;
                align-items: baseline;
                gap: .6rem;
                margin: .75rem 0 0;
                font-size: .85rem;
            }

            .eq-show-page .eq-resource-status {
                display: flex;
                align-items: center;
                gap: .65rem;
                margin-top: .85rem;
            }

            .eq-show-page .eq-metrics-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: .75rem;
                margin-top: .9rem;
            }

            .eq-show-page .eq-stat {
                display: grid;
                align-content: center;
                gap: .4rem;
                min-height: 5.2rem;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 12px 16px;
                background: #f8fafc;
            }

            .eq-show-page .eq-stat strong {
                color: #1e293b;
                font-size: 1.25rem;
                line-height: 1.15;
            }

            .eq-show-page .eq-stat.is-highlight {
                border-color: #bbf7d0;
                background: #f0fdf4;
            }

            .eq-show-page .eq-stat.is-highlight strong {
                color: #1b4332;
            }

            .eq-show-page .eq-facility-metrics {
                grid-template-columns: minmax(12rem, 1fr);
            }

            .eq-show-page .eq-info-banner {
                display: flex;
                align-items: flex-start;
                gap: .55rem;
                margin: 1rem 0 0;
                border: 1px solid #dbe9e2;
                border-radius: 8px;
                padding: .65rem .8rem;
                background: #e8f3ee;
                color: #526b5e;
                font-size: .78rem;
                line-height: 1.5;
            }

            .eq-show-page .eq-info-banner svg {
                width: 1rem;
                height: 1rem;
                flex: none;
                margin-top: .08rem;
                color: #1f4e3d;
            }

            .eq-show-page .eq-unavailability-card {
                margin-top: 0;
            }

            .eq-show-page .eq-unavailability-form {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr) minmax(0, 1.5fr);
                align-items: end;
                gap: .8rem;
                margin-top: 1rem;
            }

            .eq-show-page .eq-unavailability-form.is-facility {
                grid-template-columns: minmax(0, 1.5fr) minmax(0, 1.5fr) minmax(0, 1fr) auto;
            }

            .eq-show-page .eq-field {
                display: grid;
                min-width: 0;
                gap: .4rem;
                color: #334155;
                font-size: .82rem;
                font-weight: 600;
            }

            .eq-show-page .eq-field input {
                width: 100%;
                min-width: 0;
                height: 40px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                padding: 0 10px;
                background: #ffffff;
                color: #1e293b;
                font: inherit;
                font-size: .82rem;
            }

            .eq-show-page .eq-field input:focus-visible {
                border-color: #1f4e3d;
            }

            .eq-show-page .eq-req {
                color: #b91c1c;
                font-weight: 700;
            }

            .eq-show-page .eq-quantity {
                grid-column: 1;
            }

            .eq-show-page .eq-start {
                grid-column: 2;
            }

            .eq-show-page .eq-end {
                grid-column: 3;
            }

            .eq-show-page .eq-reason {
                grid-column: 1 / span 2;
            }

            .eq-show-page .eq-submit-wrap {
                display: flex;
                grid-column: 3;
                justify-content: flex-end;
            }

            .eq-show-page .eq-submit-wrap .eq-button {
                height: 40px;
                padding: 0 24px;
            }

            .eq-show-page .is-facility .eq-start {
                grid-column: 1;
            }

            .eq-show-page .is-facility .eq-end {
                grid-column: 2;
            }

            .eq-show-page .is-facility .eq-reason {
                grid-column: 1 / span 3;
            }

            .eq-show-page .is-facility .eq-submit-wrap {
                grid-column: 4;
            }

            .eq-show-page .eq-table-wrap {
                margin-top: 20px;
                overflow-x: auto;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
            }

            .eq-show-page .eq-table {
                width: 100%;
                min-width: 720px;
                border-collapse: collapse;
                table-layout: fixed;
                text-align: left;
                font-size: .84rem;
            }

            .eq-show-page .eq-table thead {
                background: #f8fafc;
            }

            .eq-show-page .eq-table th {
                border-bottom: 1px solid #e2e8f0;
                padding: .75rem .85rem;
                color: #64748b;
                font-size: .75rem;
                font-weight: 700;
                letter-spacing: .04em;
                text-align: left;
                text-transform: uppercase;
            }

            .eq-show-page .eq-table td {
                border-top: 1px solid #f1f5f9;
                padding: .8rem .85rem;
                color: #334155;
                overflow-wrap: anywhere;
                vertical-align: middle;
            }

            .eq-show-page .eq-table th:nth-child(1),
            .eq-show-page .eq-table td:nth-child(1) { width: 25%; }
            .eq-show-page .eq-table th:nth-child(2),
            .eq-show-page .eq-table td:nth-child(2) { width: 10%; text-align: center; }
            .eq-show-page .eq-table th:nth-child(3),
            .eq-show-page .eq-table td:nth-child(3) { width: 23%; }
            .eq-show-page .eq-table th:nth-child(4),
            .eq-show-page .eq-table td:nth-child(4) { width: 14%; }
            .eq-show-page .eq-table th:nth-child(5),
            .eq-show-page .eq-table td:nth-child(5) { width: 28%; }

            .eq-show-page .eq-row-actions {
                flex-wrap:wrap;
                gap:.4rem;
            }

            .eq-show-page .eq-row-actions .eq-button {
                min-height: 36px;
                padding: 0 10px;
                font-size: .76rem;
            }

            .eq-show-page .eq-empty-cell {
                padding: 0 !important;
                text-align: center;
            }

            .eq-show-page .eq-empty-state {
                display: grid;
                min-height: 128px;
                align-content: center;
                justify-items: center;
                gap: .4rem;
                padding: 32px 16px;
                color: #64748b;
            }

            .eq-show-page .eq-empty-state h3 {
                margin: 0;
                color: #334155;
                font-size: .95rem;
            }

            .eq-show-page .eq-empty-state p {
                margin: 0;
                font-size: .82rem;
            }

            @media (max-width: 800px) {
                .eq-show-page .eq-page-heading,
                .eq-show-page .eq-card-header {
                    align-items: flex-start;
                }

                .eq-show-page .eq-metrics-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .eq-show-page .eq-unavailability-form {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .eq-show-page .eq-quantity,
                .eq-show-page .eq-start,
                .eq-show-page .eq-end,
                .eq-show-page .is-facility .eq-start,
                .eq-show-page .is-facility .eq-end {
                    grid-column: span 1;
                }

                .eq-show-page .eq-reason,
                .eq-show-page .is-facility .eq-reason {
                    grid-column: 1;
                }

                .eq-show-page .eq-submit-wrap,
                .eq-show-page .is-facility .eq-submit-wrap {
                    grid-column: 2;
                    align-items: end;
                }

                .eq-show-page .eq-unavailability-form.is-facility {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 560px) {
                .eq-show-page .eq-card {
                    padding: 1rem;
                }

                .eq-show-page .eq-page-heading,
                .eq-show-page .eq-card-header {
                    flex-direction: column;
                    align-items: stretch;
                }

                .eq-show-page .eq-header-actions {
                    justify-content: flex-start;
                }

                .eq-status-summary dl div { grid-template-columns: 1fr; gap: .1rem; }
                .eq-dialog-actions { flex-direction: column-reverse; }
                .eq-dialog-actions .eq-button { width: 100%; }

                .eq-show-page .eq-metadata-grid {
                    grid-template-columns: 1fr;
                }

                .eq-show-page .eq-metrics-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .eq-show-page .eq-unavailability-form,
                .eq-show-page .eq-unavailability-form.is-facility {
                    grid-template-columns: 1fr;
                }

                .eq-show-page .eq-quantity,
                .eq-show-page .eq-start,
                .eq-show-page .eq-end,
                .eq-show-page .eq-reason,
                .eq-show-page .eq-submit-wrap,
                .eq-show-page .is-facility .eq-start,
                .eq-show-page .is-facility .eq-end,
                .eq-show-page .is-facility .eq-reason,
                .eq-show-page .is-facility .eq-submit-wrap {
                    grid-column: 1;
                }

                .eq-show-page .eq-submit-wrap,
                .eq-show-page .is-facility .eq-submit-wrap {
                    justify-content: flex-start;
                }
            }
        </style>
    @endpush
</x-layouts.app>
