<section class="sp-card" aria-labelledby="accountability-inspection">
    <div class="sp-card-heading"><h2 id="accountability-inspection">Inspection</h2></div>
    @if($readOnly || $root->status !== 'Approved' || $item->fulfillment_status === 'Excluded' || $inspectable < 1)
        <p class="sp-form-note">Return inspection is read-only.</p>
    @elseif($mode !== 'quantity' && $inspectionChoices->isEmpty())
        <p class="sp-form-note">No eligible physical identities are recorded for this inspection. Review the inventory and movement history.</p>
    @else
        <form method="POST" action="{{ route('equipment-accountability.return', $item) }}" class="sp-form sp-inspection-form"
            data-inspection-form data-mode="{{ $mode }}" data-eligible="{{ $inspectable }}" data-outstanding="{{ $accountability['outstanding'] }}" autocomplete="off">
            @csrf
            <input type="hidden" name="optimistic_version" value="{{ $root->optimistic_version }}">
            <input type="hidden" name="idempotency_key" value="{{ (string) Str::uuid() }}">
            <div class="sp-inline-actions">
                <button type="button" class="sp-button sp-button-secondary" data-inspection-all>Mark All as Good</button>
                <button type="button" class="sp-button sp-button-secondary" data-inspection-clear>{{ $mode === 'quantity' ? 'Clear' : 'Clear Selection' }}</button>
            </div>
            @if($mode === 'quantity')
                <div class="sp-inspection-quantities">
                    @foreach(['good' => 'Good', 'damaged' => 'Damaged', 'lost' => 'Missing / Lost'] as $key => $label)
                        <label>{{ $label }} quantity
                            <input type="number" name="counts[{{ $key }}]" value="{{ is_numeric(old('counts.'.$key)) ? old('counts.'.$key) : '' }}"
                                min="0" max="{{ $inspectable }}" step="1" inputmode="numeric" data-inspection-count="{{ $key }}">
                        </label>
                    @endforeach
                </div>
                <fieldset data-inspection-damage hidden>
                    <legend>Damage details</legend>
                    <div data-damage-groups>
                        @foreach(array_values(array_filter((array) old('damage_groups', [[]]), 'is_array')) as $index => $group)
                            @include('equipment-accountability.damage-group')
                        @endforeach
                    </div>
                    <template data-damage-template>
                        @include('equipment-accountability.damage-group', ['index' => '__INDEX__', 'group' => []])
                    </template>
                    <button type="button" class="sp-button sp-button-secondary" data-add-damage>Add damage group</button>
                </fieldset>
                <label data-inspection-loss hidden><span>Loss remarks <span class="sp-required" aria-hidden="true">*</span></span>
                    <textarea name="loss_notes" minlength="8" maxlength="5000" autocomplete="off">{{ is_string(old('loss_notes')) ? old('loss_notes') : '' }}</textarea>
                </label>
            @elseif($mode === 'individual')
                <div class="sp-table-wrap" tabindex="0" role="region" aria-label="Individual equipment inspection">
                    <table class="sp-table sp-inspection-table">
                        @include('equipment-accountability.condition-head', ['heading' => 'Physical identifier'])
                        <tbody>
                            @foreach($inspectionChoices as $key => $choice)
                                @include('equipment-accountability.condition-row', [
                                    'label' => $choice['label'].(isset($choice['alias_label']) ? ' · '.$choice['alias_label'] : ''), 'field' => 'inspection_rows['.$key.']',
                                    'saved' => (array) old('inspection_rows.'.$key, []),
                                ])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="sp-form-note">Inspect every component of each returned set. Record any absent components as Missing / Lost.</p>
                @foreach($inspectionChoices as $key => $choice)
                    <details class="sp-inspection-set" data-inspection-set @if(old('inspection_sets.'.$key)) open @endif>
                        <summary>{{ $choice['label'] }}</summary>
                        <label class="sp-confirmation-label">
                            <input class="sp-confirmation-checkbox" type="checkbox" name="inspection_sets[{{ $key }}][whole_loss]" value="1"
                                data-whole-loss @checked(old('inspection_sets.'.$key.'.whole_loss'))>
                            Entire set is missing
                        </label>
                        <label data-whole-loss-details hidden><span>Loss remarks <span class="sp-required" aria-hidden="true">*</span></span>
                            <textarea name="inspection_sets[{{ $key }}][notes]" minlength="8" maxlength="5000" autocomplete="off">{{ is_string(old('inspection_sets.'.$key.'.notes')) ? old('inspection_sets.'.$key.'.notes') : '' }}</textarea>
                        </label>
                        @if($choice['components']->isEmpty())
                            <p>There are no components registered for this set.</p>
                        @else
                            <div class="sp-table-wrap" tabindex="0" role="region" aria-label="{{ $choice['label'] }} component inspection">
                                <table class="sp-table sp-inspection-table">
                                    @include('equipment-accountability.condition-head', ['heading' => 'Component'])
                                    <tbody>
                                        @foreach($choice['components'] as $component)
                                            @include('equipment-accountability.condition-row', [
                                                'label' => implode(' · ', array_filter([$component->component_type, $component->property_code ?: $component->serial_number])),
                                                'field' => 'inspection_sets['.$key.'][components]['.$component->id.']',
                                                'saved' => (array) old('inspection_sets.'.$key.'.components.'.$component->id, []),
                                            ])
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </details>
                @endforeach
            @endif
            <div aria-live="polite" aria-atomic="true">
                <strong>Pending inspection</strong>
                <dl class="sp-accountability-summary">
                    @foreach(['good' => 'Good', 'damaged' => 'Damaged', 'lost' => 'Missing / Lost', 'total' => 'Accounted this inspection', 'remaining' => 'Projected outstanding'] as $key => $label)
                        <div><dt>{{ $label }}</dt><dd data-inspection-result="{{ $key }}">{{ $key === 'remaining' ? $accountability['outstanding'] : 0 }}</dd></div>
                    @endforeach
                </dl>
                <p class="sp-form-note" data-inspection-message></p>
            </div>
            <label>Additional inspection remarks <small>(optional)</small>
                <textarea name="notes" maxlength="5000" autocomplete="off">{{ is_string(old('notes')) ? old('notes') : '' }}</textarea>
            </label>
            @if($beforeStart)
                <fieldset data-early-return hidden>
                    <legend>Early physical return</legend>
                    <label class="sp-confirmation-label">
                        <input type="checkbox" name="early_return_confirmation" value="1" class="sp-confirmation-checkbox"
                            @checked(old('early_return_confirmation'))>
                        I confirm this reflects actual borrowing and physical return.
                    </label>
                    <label><span>Early return justification <span class="sp-required" aria-hidden="true">*</span></span>
                        <textarea name="early_return_notes" minlength="8" maxlength="5000" autocomplete="off">{{ is_string(old('early_return_notes')) ? old('early_return_notes') : '' }}</textarea>
                    </label>
                </fieldset>
            @endif
            <label><span>Current password <span class="sp-required" aria-hidden="true">*</span></span>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button class="sp-button sp-button-primary" type="submit" data-inspection-submit disabled>Confirm Inspection</button>
            <noscript><p>Enable JavaScript to review and submit inspection outcomes.</p></noscript>
        </form>
    @endif
</section>
