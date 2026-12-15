<tr data-inspection-row>
    <th scope="row">{{ $label }}</th>
    @foreach(['Good' => 'Good', 'Damaged' => 'Damaged', 'Lost' => 'Missing / Lost'] as $condition => $caption)
        <td>
            <input type="checkbox" class="sp-inspection-checkbox" name="{{ $field }}[conditions][]" value="{{ $condition }}"
                aria-label="{{ $label }}: {{ $caption }}" data-inspection-condition
                @checked(in_array($condition, (array) ($saved['conditions'] ?? []), true))>
        </td>
    @endforeach
    <td>
        <div data-row-incident hidden>
            <label><span>Incident remarks <span class="sp-required" aria-hidden="true">*</span></span>
                <textarea name="{{ $field }}[notes]" data-row-notes minlength="8" maxlength="5000" autocomplete="off">{{ is_string($saved['notes'] ?? null) ? $saved['notes'] : '' }}</textarea>
            </label>
        </div>
        <div data-row-damage hidden>
            <label><span>Usability <span class="sp-required" aria-hidden="true">*</span></span>
                <select name="{{ $field }}[usability]" data-row-usability>
                    <option value="">Select usability</option>
                    <option value="usable" @selected(($saved['usability'] ?? null) === 'usable')>Usable</option>
                    <option value="unusable" @selected(($saved['usability'] ?? null) === 'unusable')>Unusable</option>
                </select>
            </label>
        </div>
    </td>
</tr>
