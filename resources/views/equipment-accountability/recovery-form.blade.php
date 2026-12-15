<form method="POST" action="{{ route('equipment-accountability.recover', $incident) }}" class="sp-form sp-inspection-form" data-recovery-form autocomplete="off">
    @csrf
    <input type="hidden" name="accountability_action" value="recover-{{ $incident->id }}">
    <input type="hidden" name="optimistic_version" value="{{ $root->optimistic_version }}">
    <input type="hidden" name="idempotency_key" value="{{ (string) Str::uuid() }}">
    @if($options['mode'] === 'component')
        <p>{{ $options['component']->component_type }} · {{ $options['component']->property_code ?: $options['component']->serial_number }}</p>
    @elseif($options['mode'] === 'quantity')
        <label>Recovered quantity
            <input type="number" name="quantity" min="1" max="{{ $incident->quantity - $incident->recovered_quantity }}"
                step="1" inputmode="numeric" value="{{ old('accountability_action') === 'recover-'.$incident->id && is_numeric(old('quantity')) ? old('quantity') : '' }}" required>
        </label>
    @elseif($set)
        <strong>{{ $set['label'] }}</strong>
        <input type="hidden" name="inspection_keys[]" value="{{ $setKey }}">
        <fieldset>
            <legend>Recovered components</legend>
            @foreach($set['components'] as $component)
                <label>{{ $component->component_type }} · {{ $component->property_code ?: $component->serial_number }}
                    <select name="recovery_components[{{ $component->id }}]" required>
                        <option value="">Select condition</option>
                        @foreach(['Good' => 'Good', 'damaged-usable' => 'Damaged — usable', 'damaged-unusable' => 'Damaged — unusable'] as $value => $caption)
                            <option value="{{ $value }}" @selected(old('recovery_components.'.$component->id) === $value)>{{ $caption }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
        </fieldset>
    @else
        <fieldset><legend>Original recovered identities</legend>
            @foreach($options['choices'] as $key => $choice)
                <label class="sp-confirmation-label">
                    <input type="checkbox" name="inspection_keys[]" value="{{ $key }}" class="sp-confirmation-checkbox"
                        @checked(old('accountability_action') === 'recover-'.$incident->id && in_array($key, (array) old('inspection_keys', []), true))>
                    {{ $choice['label'] }}
                </label>
            @endforeach
        </fieldset>
    @endif
    @if($set && $set['components']->isNotEmpty())
        <input type="hidden" name="condition" value="Good">
    @else
        <fieldset><legend>Recovered condition</legend>
            @foreach(['Good', 'Damaged'] as $condition)
                <label class="sp-confirmation-label">
                    <input type="radio" name="condition" value="{{ $condition }}" class="sp-confirmation-checkbox"
                        @checked(old('accountability_action') === 'recover-'.$incident->id && old('condition') === $condition) required>
                    {{ $condition }}
                </label>
            @endforeach
            <label data-recovery-damage hidden><span>Damage usability <span class="sp-required" aria-hidden="true">*</span></span>
                <select name="damage_usable">
                    <option value="">Select usability</option>
                    <option value="1" @selected(old('damage_usable') === '1')>Usable</option>
                    <option value="0" @selected(old('damage_usable') === '0')>Unusable</option>
                </select>
            </label>
        </fieldset>
    @endif
    <label><span>Recovery remarks <span class="sp-required" aria-hidden="true">*</span></span>
        <textarea name="notes" minlength="8" maxlength="5000" autocomplete="off" required>{{ old('accountability_action') === 'recover-'.$incident->id && is_string(old('notes')) ? old('notes') : '' }}</textarea>
    </label>
    <label><span>Current password <span class="sp-required" aria-hidden="true">*</span></span>
        <input type="password" name="password" autocomplete="current-password" required>
    </label>
    <button class="sp-button sp-button-primary" type="submit" data-recovery-submit>Confirm Recovery</button>
</form>
