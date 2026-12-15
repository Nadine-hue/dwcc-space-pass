<x-layouts.app title="Accountability details">
    <div class="sp-accountability-back">
        <a class="sp-button sp-button-secondary" href="{{ route('equipment-accountability.index') }}">Back to Returns &amp; Inspection</a>
    </div>
    <div class="sp-content-heading">
        <div>
            <h2>Accountability details</h2>
            <p class="sp-lede">{{ $root->public_reference }} · {{ $item->resource?->name }} · {{ $item->resource?->code }}</p>
        </div>
        <div>
            @if($root->attendance_status === 'No Show')
                Reservation no-show
            @elseif($accountability['label'])
                @include('equipment-accountability.status')
            @endif
        </div>
    </div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><ul>
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif
    @if(!$readOnly && $root->status === 'Approved' && $item->resource?->is_set && $accountability['remaining'] > 0)
        <section class="sp-card" aria-labelledby="release-equipment-heading">
            <div class="sp-card-heading"><h2 id="release-equipment-heading">Release equipment sets</h2></div>
            <p>Select the exact active sets being issued. The server rechecks availability and assignment before recording release.</p>
            <form method="POST" action="{{ route('equipment-accountability.release', $item) }}" class="sp-form" autocomplete="off">
                @csrf
                <input type="hidden" name="quantity" value="0" data-release-quantity>
                <input type="hidden" value="{{ $accountability['remaining'] }}" data-release-maximum>
                <input type="hidden" name="optimistic_version" value="{{ $root->optimistic_version }}">
                <input type="hidden" name="idempotency_key" value="{{ (string) Str::uuid() }}">
                <fieldset><legend>Sets to release</legend>
                    @foreach($releaseChoices as $key => $choice)
                        <label class="sp-confirmation-label"><input type="checkbox" name="set_instance_ids[]" value="{{ $choice['id'] }}" class="sp-confirmation-checkbox" data-release-set>
                            {{ $choice['label'] }}
                        </label>
                    @endforeach
                </fieldset>
                <p aria-live="polite">Selected sets: <strong data-release-count>0</strong> / remaining approved quantity {{ $accountability['remaining'] }}</p>
                <label><span>Recipient <span class="sp-required" aria-hidden="true">*</span></span><input name="recipient" maxlength="255" required></label>
                <label>Release remarks<textarea name="before_notes" maxlength="5000"></textarea></label>
                <label><span>Current password <span class="sp-required" aria-hidden="true">*</span></span><input type="password" name="password" autocomplete="current-password" required></label>
                <button type="submit" class="sp-button sp-button-primary" data-release-submit disabled>Record Equipment Release</button>
            </form>
        </section>
    @endif
    <section class="sp-card" aria-labelledby="accountability-overview">
        <div class="sp-card-heading"><h2 id="accountability-overview">Overview</h2></div>
        <dl class="sp-accountability-summary">
            <div><dt>Requester</dt><dd>{{ $root->requester?->name ?? $root->requester_name_snapshot }}</dd></div>
            <div><dt>Managing office</dt><dd>{{ $item->resource?->office?->name }}</dd></div>
            <div><dt>Reservation schedule</dt><dd>{{ $root->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} – {{ $root->ends_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</dd></div>
            @if(filled($root->purpose))
                <div><dt>Purpose</dt><dd>{{ $root->purpose }}</dd></div>
            @endif
        </dl>
        <dl class="sp-accountability-summary">
            <div><dt>Approved</dt><dd>{{ $accountability['approved'] ?? $accountability['requested'] }}</dd></div>
            <div><dt>Accounted</dt><dd>{{ $accountability['accounted'] ?? $accountability['returned'] + $accountability['lost'] + $accountability['notCollected'] }}</dd></div>
            <div><dt>Outstanding</dt><dd>{{ $accountability['outstanding'] }}</dd></div>
            <div><dt>Good</dt><dd>{{ $accountability['good'] }}</dd></div>
            <div><dt>Damaged</dt><dd>{{ $accountability['damaged'] }}</dd></div>
            <div><dt>Lost</dt><dd>{{ $accountability['lost'] }}</dd></div>
            <div><dt>Never Collected</dt><dd>{{ $accountability['notCollected'] }}</dd></div>
        </dl>
    </section>
    @include('equipment-accountability.inspection')
    @if($unresolvedIncidents->isNotEmpty())
        <div class="sp-alert sp-alert-warning sp-accountability-incidents">
            <strong>Unresolved incidents</strong>
            @include('equipment-accountability.unresolved-incidents', ['incidents' => $unresolvedIncidents])
        </div>
    @endif
    @if(!$readOnly && $root->status === 'Approved' && ($accountability['unconfirmedOutstanding'] ?? 0) > 0
        && ($mode === 'quantity' || $reconciliationChoices->isNotEmpty()))
        <section class="sp-card">
            <details @if(old('accountability_action') === 'never-collected') open @endif>
                <summary>Record never collected</summary>
                <form method="POST" action="{{ route('equipment-accountability.never-collected', $item) }}" class="sp-form" autocomplete="off">
                    @csrf
                    <input type="hidden" name="accountability_action" value="never-collected">
                    <input type="hidden" name="optimistic_version" value="{{ $root->optimistic_version }}">
                    <input type="hidden" name="idempotency_key" value="{{ (string) Str::uuid() }}">
                    @if($mode === 'quantity')
                        <label>Confirmed never collected quantity
                            <input type="number" name="quantity" value="{{ is_numeric(old('quantity')) ? old('quantity') : '' }}" min="1" max="{{ $accountability['unconfirmedOutstanding'] }}" step="1" required>
                        </label>
                    @else
                        <fieldset><legend>Physical identities confirmed never collected</legend>
                            @foreach($reconciliationChoices as $key => $choice)
                                <label class="sp-confirmation-label">
                                    <input type="checkbox" name="inspection_keys[]" value="{{ $key }}" class="sp-confirmation-checkbox"
                                        @checked(in_array($key, (array) old('inspection_keys', []), true))>
                                    {{ $choice['label'] }}
                                </label>
                            @endforeach
                        </fieldset>
                    @endif
                    <label><span>Verification remarks <span class="sp-required" aria-hidden="true">*</span></span>
                        <textarea name="notes" minlength="8" maxlength="5000" required autocomplete="off">{{ old('accountability_action') === 'never-collected' && is_string(old('notes')) ? old('notes') : '' }}</textarea>
                    </label>
                    <label><span>Current password <span class="sp-required" aria-hidden="true">*</span></span>
                        <input type="password" name="password" autocomplete="current-password" required>
                    </label>
                    <button type="submit" class="sp-button sp-button-secondary">Confirm never collected</button>
                </form>
            </details>
        </section>
    @endif
    @if($item->movements->isNotEmpty() || $item->incidents->isNotEmpty())
        <details class="sp-card sp-accountability-history">
            <summary>Accountability history</summary>
            @include('requests.partials.equipment-accountability-history')
        </details>
    @endif
    @foreach($recoveries as $recovery)
        @include('equipment-accountability.recovery', $recovery)
    @endforeach
</x-layouts.app>
