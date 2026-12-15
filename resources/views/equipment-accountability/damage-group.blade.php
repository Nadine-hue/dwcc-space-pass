<div class="sp-inspection-damage-group" data-damage-group>
    <label><span>Still usable <span class="sp-required" aria-hidden="true">*</span></span>
        <input type="number" name="damage_groups[{{ $index }}][usable]" value="{{ is_numeric($group['usable'] ?? null) ? $group['usable'] : '' }}"
            data-damage-quantity min="0" max="{{ $inspectable }}" step="1" inputmode="numeric">
    </label>
    <label><span>Unusable <span class="sp-required" aria-hidden="true">*</span></span>
        <input type="number" name="damage_groups[{{ $index }}][unusable]" value="{{ is_numeric($group['unusable'] ?? null) ? $group['unusable'] : '' }}"
            data-damage-quantity min="0" max="{{ $inspectable }}" step="1" inputmode="numeric">
    </label>
    <label><span>Damage remarks <span class="sp-required" aria-hidden="true">*</span></span>
        <textarea name="damage_groups[{{ $index }}][notes]" data-damage-notes minlength="8" maxlength="5000" autocomplete="off">{{ is_string($group['notes'] ?? null) ? $group['notes'] : '' }}</textarea>
    </label>
    <button type="button" class="sp-button sp-button-secondary" data-remove-damage>Remove group</button>
</div>
