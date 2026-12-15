const controls = (container) => [...container.querySelectorAll('input, select, textarea')];

function showFields(container, visible, required = visible) {
    if (!container) return;
    container.hidden = !visible;
    for (const control of controls(container)) {
        control.disabled = !visible;
        control.required = required && visible;
    }
}

function quantity(input) {
    if (!input || (!input.value && !input.validity.badInput)) return 0;
    const value = input.valueAsNumber;
    return Number.isSafeInteger(value) && value >= 0 && input.validity.valid ? value : NaN;
}

function hasRemarks(input) {
    return input?.value.trim().length >= 8;
}

function readRow(row, enabled = true) {
    const checkboxes = [...row.querySelectorAll('[data-inspection-condition]')];
    const checked = checkboxes.filter((input) => enabled && input.checked);
    checkboxes.forEach((input) => { input.disabled = !enabled; });
    const condition = checked[0]?.value;
    const incident = condition === 'Damaged' || condition === 'Lost';
    showFields(row.querySelector('[data-row-incident]'), incident);
    showFields(row.querySelector('[data-row-damage]'), condition === 'Damaged');
    return {
        condition,
        valid: checked.length <= 1 && (!incident || hasRemarks(row.querySelector('[data-row-notes]')))
            && (condition !== 'Damaged' || Boolean(row.querySelector('[data-row-usability]').value)),
    };
}

function wireInspection(form) {
    const mode = form.dataset.mode;
    const eligible = Number(form.dataset.eligible);
    const outstanding = Number(form.dataset.outstanding);
    const submit = form.querySelector('[data-inspection-submit]');
    const count = (key) => form.querySelector(`[data-inspection-count="${key}"]`);
    const groups = form.querySelector('[data-damage-groups]');
    const damageTemplate = form.querySelector('[data-damage-template]');
    let nextGroup = groups?.children.length ?? 0;
    let submitting = false;

    function addGroup() {
        if (!groups || groups.children.length >= 30) return;
        const content = damageTemplate.content.cloneNode(true);
        content.querySelectorAll('[name]').forEach((input) => { input.name = input.name.replace('__INDEX__', nextGroup); });
        groups.append(content);
        nextGroup += 1;
    }

    function update() {
        let good = 0;
        let damaged = 0;
        let lost = 0;
        let valid = true;
        let message = '';
        if (mode === 'quantity') {
            good = quantity(count('good'));
            damaged = quantity(count('damaged'));
            lost = quantity(count('lost'));
            showFields(form.querySelector('[data-inspection-damage]'), damaged > 0, false);
            showFields(form.querySelector('[data-inspection-loss]'), lost > 0);
            if (damaged > 0) {
                let breakdown = 0;
                for (const group of groups.children) {
                    const split = [...group.querySelectorAll('[data-damage-quantity]')];
                    const quantities = split.map(quantity);
                    const subtotal = quantities[0] + quantities[1];
                    breakdown += subtotal;
                    if (subtotal > 0) {
                        const notes = group.querySelector('[data-damage-notes]');
                        notes.required = true;
                        if (!hasRemarks(notes)) valid = false;
                    }
                }
                if (breakdown !== damaged) {
                    valid = false;
                    message = 'Usable and unusable quantities must add up to the damaged quantity.';
                }
            }
            if (lost > 0 && !hasRemarks(form.elements.loss_notes)) valid = false;
        } else if (mode === 'individual') {
            for (const row of form.querySelectorAll('[data-inspection-row]')) {
                const result = readRow(row);
                good += Number(result.condition === 'Good');
                damaged += Number(result.condition === 'Damaged');
                lost += Number(result.condition === 'Lost');
                valid = valid && result.valid;
            }
        } else {
            for (const set of form.querySelectorAll('[data-inspection-set]')) {
                const missing = set.querySelector('[data-whole-loss]').checked;
                const missingDetails = set.querySelector('[data-whole-loss-details]');
                showFields(missingDetails, missing);
                const rows = [...set.querySelectorAll('[data-inspection-row]')].map((row) => readRow(row, !missing));
                if (missing) {
                    lost += 1;
                    valid = valid && hasRemarks(missingDetails.querySelector('textarea'));
                } else if (rows.some((row) => row.condition)) {
                    if (rows.some((row) => !row.condition)) {
                        valid = false;
                        message = 'Inspect every component of each selected set.';
                    } else if (rows.every((row) => row.condition === 'Good')) {
                        good += 1;
                    } else {
                        damaged += 1;
                    }
                    valid = valid && rows.every((row) => row.valid);
                }
            }
        }
        const total = good + damaged + lost;
        if (!Number.isSafeInteger(total) || total > eligible) {
            valid = false;
            message = `Use whole numbers totaling no more than ${eligible} eligible units.`;
        }
        if (total === 0 && !message) message = 'Select at least one inspection outcome.';

        const early = form.querySelector('[data-early-return]');
        showFields(early, good + damaged > 0);
        if (early && !early.hidden && (!form.elements.early_return_confirmation.checked || !hasRemarks(form.elements.early_return_notes))) {
            valid = false;
            message ||= 'Confirm actual borrowing and enter the early return justification.';
        }
        const values = { good, damaged, lost, total, remaining: outstanding - total };
        for (const [key, value] of Object.entries(values)) {
            form.querySelector(`[data-inspection-result="${key}"]`).textContent = Number.isFinite(value) && value >= 0 ? value : '—';
        }
        form.querySelector('[data-inspection-message]').textContent = message || (!valid ? 'Complete the incident remarks and usability fields.' : '');
        submit.disabled = submitting || !valid || total < 1;
        return !submit.disabled;
    }

    function clear(keepGeneral = false) {
        for (const control of controls(form)) {
            if (keepGeneral && ['notes', 'password', 'early_return_notes', 'early_return_confirmation'].includes(control.name)) continue;
            if (control.type === 'checkbox') control.checked = false;
            else if (control.type !== 'hidden') control.value = '';
        }
        while (groups?.children.length > 1) groups.lastElementChild.remove();
    }

    form.addEventListener('input', (event) => {
        const target = event.target;
        if (target.matches('[data-inspection-condition]') && target.checked) {
            target.closest('[data-inspection-row]').querySelectorAll('[data-inspection-condition]').forEach((input) => {
                if (input !== target) input.checked = false;
            });
        }
        if (target.matches('[data-whole-loss]') && target.checked) {
            target.closest('[data-inspection-set]').querySelectorAll('[data-inspection-condition]').forEach((input) => { input.checked = false; });
        }
        update();
    });
    form.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (button?.matches('[data-inspection-clear]')) clear();
        if (button?.matches('[data-inspection-all]')) {
            clear(true);
            if (mode === 'quantity') {
                count('good').value = eligible;
            } else if (mode === 'individual') {
                [...form.querySelectorAll('[data-inspection-condition][value="Good"]')].slice(0, eligible)
                    .forEach((input) => { input.checked = true; });
            } else {
                [...form.querySelectorAll('[data-inspection-set]')].filter((set) => set.querySelector('[data-inspection-condition]'))
                    .slice(0, eligible).forEach((set) => {
                        set.querySelectorAll('[data-inspection-condition][value="Good"]').forEach((input) => { input.checked = true; });
                    });
            }
        }
        if (button?.matches('[data-add-damage]')) addGroup();
        if (button?.matches('[data-remove-damage]')) {
            button.closest('[data-damage-group]').remove();
            if (groups.children.length === 0) addGroup();
        }
        if (button) update();
    });
    form.addEventListener('submit', (event) => {
        if (!update() || !form.checkValidity()) {
            event.preventDefault();
            return;
        }
        submitting = true;
        submit.disabled = true;
    });
    window.addEventListener('pageshow', () => { submitting = false; update(); });
    if (groups && groups.children.length === 0) addGroup();
    update();
}

document.querySelectorAll('[data-inspection-form]').forEach(wireInspection);
document.querySelectorAll('[data-recovery-form]').forEach((form) => {
    const update = () => showFields(form.querySelector('[data-recovery-damage]'), form.elements.condition.value === 'Damaged');
    form.addEventListener('input', update);
    form.addEventListener('submit', (event) => {
        const button = form.querySelector('[data-recovery-submit]');
        if (button.disabled) event.preventDefault();
        else button.disabled = true;
    });
    window.addEventListener('pageshow', () => { form.querySelector('[data-recovery-submit]').disabled = false; update(); });
    update();
});
