import './equipment-inspection';

const sanitizeIntegerInput = (input) => {
    if (!(input instanceof HTMLInputElement) || input.type !== 'number' || input.step === 'any') return;
    if (input.closest('[data-inspection-form], [data-recovery-form]')) return;

    const raw = input.value;
    if (/^-?0+$/.test(raw)) {
        if (raw !== '0') input.value = '0';
        return;
    }

    const normalized = raw.replace(/^(-?)0+(?=\d)/, '$1');
    if (normalized !== raw) input.value = normalized;

    if (input.max !== '' && Number.isFinite(Number(input.max)) && Number(input.value) > Number(input.max)) {
        input.value = Number(input.max) === 0 ? '' : input.max;
    }
};

document.addEventListener('input', (event) => sanitizeIntegerInput(event.target));
document.addEventListener('change', (event) => sanitizeIntegerInput(event.target));

document.querySelectorAll('[data-release-quantity]').forEach((quantityInput) => {
    const form = quantityInput.form;
    const boxes = [...form.querySelectorAll('[data-release-set]')];
    const count = form.querySelector('[data-release-count]');
    const submit = form.querySelector('[data-release-submit]');
    const maximum = Number(form.querySelector('[data-release-maximum]')?.value || 0);
    const update = () => {
        const selected = boxes.filter((box) => box.checked).length;
        quantityInput.value = String(selected);
        if (count) count.textContent = String(selected);
        if (submit) submit.disabled = selected < 1 || selected > maximum;
        boxes.forEach((box) => { box.disabled = !box.checked && selected >= maximum; });
    };
    boxes.forEach((box) => box.addEventListener('change', update));
    update();
});

const reportChartToggle = document.querySelector('[data-report-chart-toggle]');
if (reportChartToggle) {
    const reportCharts = document.getElementById(reportChartToggle.getAttribute('aria-controls') || '');
    if (reportCharts) {
        reportChartToggle.addEventListener('click', () => {
            const showCharts = reportChartToggle.getAttribute('aria-pressed') !== 'true';
            reportChartToggle.setAttribute('aria-pressed', String(showCharts));
            reportCharts.hidden = !showCharts;
            const label = reportChartToggle.querySelector('[data-report-chart-toggle-label]');
            if (label) label.textContent = showCharts ? 'Hide Charts' : 'Show Charts';
            else {
                const textNode = [...reportChartToggle.childNodes].find((node) => node.nodeType === Node.TEXT_NODE);
                if (textNode) textNode.textContent = showCharts ? 'Hide Charts' : 'Show Charts';
            }
        });
    }
}

const notificationPollUrl = document.body?.dataset.notificationPollUrl;
if (notificationPollUrl) {
    let notificationPollInFlight = false;
    let notificationPollTimer;
    let countBadge = document.querySelector('[data-unread-notification-count]');
    const notificationList = document.querySelector('[data-notification-list]');
    const pollNotifications = async () => {
        if (notificationPollInFlight || document.visibilityState === 'hidden') return;
        notificationPollInFlight = true;
        try {
            const url = new URL(notificationPollUrl, window.location.href);
            if (notificationList) {
                url.searchParams.set('list', '1');
                const currentPage = new URLSearchParams(window.location.search).get('page');
                if (currentPage) url.searchParams.set('page', currentPage);
            }
            const response = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            if (response.status === 401 || response.status === 419) {
                clearInterval(notificationPollTimer);
                return;
            }
            if (!response.ok) return;
            const payload = await response.json();
            const unreadCount = Number(payload.unread_count ?? 0);
            if (unreadCount > 0 && !countBadge) {
                countBadge = document.createElement('span');
                countBadge.className = 'sp-header-notification-count';
                countBadge.dataset.unreadNotificationCount = '';
                document.querySelector('.sp-header-notification-link')?.append(countBadge);
            }
            if (countBadge) {
                countBadge.textContent = String(unreadCount);
                if (unreadCount < 1) { countBadge.remove(); countBadge = null; }
            }
            if (notificationList && typeof payload.html === 'string' && !document.activeElement?.closest('form, dialog')
                && !document.querySelector('dialog[open]')) {
                const scrollY = window.scrollY;
                notificationList.innerHTML = payload.html;
                window.scrollTo({ top: scrollY, behavior: 'auto' });
            }
        } catch (_) {
            // A temporary network failure leaves the last known count and list intact.
        } finally {
            notificationPollInFlight = false;
        }
    };
    notificationPollTimer = window.setInterval(pollNotifications, 10000);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') pollNotifications();
    });
}

const inactivityLogoutUrl = document.body?.dataset.inactivityLogoutUrl;
if (inactivityLogoutUrl) {
    let inactivityTimer;
    const expireSession = async () => {
        await fetch(inactivityLogoutUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        });
        window.location.assign('/login');
    };
    const resetInactivityTimer = () => {
        window.clearTimeout(inactivityTimer);
        inactivityTimer = window.setTimeout(expireSession, 5 * 60 * 1000);
    };
    ['pointerdown', 'keydown', 'scroll', 'touchstart', 'input'].forEach((eventName) => {
        document.addEventListener(eventName, resetInactivityTimer, { passive: true });
    });
    resetInactivityTimer();
}

document.addEventListener('contextmenu', (event) => event.preventDefault());

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const input = toggle.closest('.sp-password-control')?.querySelector('input');
        if (!(input instanceof HTMLInputElement)) return;
        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        toggle.textContent = isVisible ? 'Show' : 'Hide';
        toggle.setAttribute('aria-label', `${isVisible ? 'Show' : 'Hide'} password`);
    });
});

document.querySelectorAll('[data-auth-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) return;
        const submit = form.querySelector('button[type="submit"]');
        if (!(submit instanceof HTMLButtonElement) || submit.dataset.submitting === 'true') {
            if (submit?.dataset.submitting === 'true') event.preventDefault();
            return;
        }
        submit.dataset.submitting = 'true';
        submit.disabled = true;
        submit.classList.add('is-loading');
        submit.setAttribute('aria-busy', 'true');
        submit.textContent = submit.dataset.loadingLabel || 'Please wait…';
    });
});

const passwordConfirmDialog = document.querySelector('[data-password-confirm-dialog]');
if (passwordConfirmDialog instanceof HTMLDialogElement) {
    const dialogForm = passwordConfirmDialog.querySelector('[data-password-confirm-dialog-form]');
    const title = passwordConfirmDialog.querySelector('[data-password-confirm-title]');
    document.querySelectorAll('[data-open-password-confirm]').forEach((button) => {
        button.addEventListener('click', () => {
            const sourceForm = button.closest('[data-password-confirm-form]');
            if (!sourceForm || !dialogForm) return;
            dialogForm.action = sourceForm.action;
            dialogForm.querySelectorAll('input[type="hidden"]').forEach((input) => input.remove());
            sourceForm.querySelectorAll('input[type="hidden"]').forEach((input) => {
                const clone = input.cloneNode();
                dialogForm.prepend(clone);
            });
            if (title) title.textContent = button.dataset.prompt || 'Confirm action';
            dialogForm.querySelector('[name="password"]').value = '';
            passwordConfirmDialog.showModal();
            dialogForm.querySelector('[name="password"]').focus();
        });
    });
    passwordConfirmDialog.querySelector('[data-close-password-confirm]')?.addEventListener('click', () => passwordConfirmDialog.close());
}

const catalogDialog = document.querySelector('[data-catalog-dialog]');
if (catalogDialog instanceof HTMLDialogElement) {
    const openButtons = document.querySelectorAll('[data-catalog-dialog-open]');
    const closeButton = catalogDialog.querySelector('[data-catalog-dialog-close]');
    const firstInput = catalogDialog.querySelector('input[name="name"]');
    openButtons.forEach((button) => button.addEventListener('click', () => {
        catalogDialog.showModal();
        firstInput?.focus();
    }));
    closeButton?.addEventListener('click', () => catalogDialog.close());
    catalogDialog.addEventListener('click', (event) => {
        if (event.target === catalogDialog) catalogDialog.close();
    });
    if (catalogDialog.dataset.reopenOnError === 'true') {
        catalogDialog.showModal();
        catalogDialog.querySelector(':invalid')?.focus();
    }
}

document.querySelectorAll('[data-catalog-category-row]').forEach((row) => {
    const display = row.querySelector('[data-category-display]');
    const editForm = row.querySelector('[data-category-edit-form]');
    const editButton = row.querySelector('[data-category-edit]');
    const deleteForm = row.querySelector('[data-category-delete]');
    const cancelButton = editForm?.querySelector('[data-category-cancel]');
    const editInput = editForm?.querySelector('input[name="name"]');
    if (!display || !(editForm instanceof HTMLFormElement) || !editButton) return;

    const setEditing = (isEditing) => {
        display.hidden = isEditing;
        editForm.hidden = !isEditing;
        editButton.hidden = isEditing;
        editButton.setAttribute('aria-expanded', String(isEditing));
        if (deleteForm) deleteForm.hidden = isEditing;
    };

    editButton.addEventListener('click', () => {
        setEditing(true);
        editInput?.focus();
    });
    cancelButton?.addEventListener('click', () => {
        editForm.reset();
        setEditing(false);
        editButton.focus();
    });
});

const collectionSelect = document.querySelector('[data-resource-collection]');
const categorySelect = document.querySelector('[data-resource-category]');
if (collectionSelect && categorySelect) {
    const filterCategories = () => {
        [...categorySelect.options].forEach((option) => {
            if (!option.value) return;
            option.hidden = option.dataset.collectionId !== collectionSelect.value;
            if (option.hidden && option.selected) categorySelect.value = '';
        });
    };
    collectionSelect.addEventListener('change', filterCategories);
    filterCategories();
}

const equipmentForm = document.querySelector('form[data-equipment-form]');
if (equipmentForm) {
    const quantityFields = document.querySelectorAll('[data-quantity-field]');
    const perItemDetails = document.querySelectorAll('[data-per-item-details]');
    const perItemGuide = document.querySelector('[data-per-item-guide]');
    const setChoice = document.querySelector('[data-set-choice]');
    const setFields = document.querySelector('[data-set-fields]');
    const assignedFacility = document.querySelector('[data-assigned-facility]');
    const quantityAdditional = document.querySelector('[data-quantity-additional]');
    const manufacturerBrand = document.querySelector('[data-manufacturer-brand]');
    const quantityBrand = document.querySelector('[data-quantity-brand]');
    const manufacturerName = document.querySelector('[data-manufacturer-name]');
    const brandField = document.querySelector('[data-brand]');
    const additionalInformation = document.querySelector('[data-additional-information]');

    const setContainerDisabled = (container, disabled) => {
        container?.querySelectorAll('input, select, textarea, button').forEach((field) => {
            field.disabled = disabled;
        });
    };

    const syncEquipmentSections = () => {
        const recording = document.querySelector('input[name="recording_method"]:checked')?.value || 'per_item';
        const isSet = document.querySelector('input[name="is_set"]:checked')?.value === '1';
        const borrowMode = document.querySelector('input[name="borrow_mode"]:checked')?.value || 'separate';
        const perItem = recording === 'per_item';

        quantityFields.forEach((field) => {
            field.hidden = perItem;
            setContainerDisabled(field, perItem);
        });

        perItemDetails.forEach((field) => {
            field.toggleAttribute('hidden', !perItem);
            setContainerDisabled(field, !perItem);
            const identifierField = field.querySelector('[data-per-item-field], [data-property-field]');
            if (identifierField) identifierField.disabled = !perItem || isSet;
        });
        if (perItemGuide) perItemGuide.hidden = !perItem;

        if (setChoice) setChoice.hidden = !perItem;
        if (setFields) setFields.hidden = !perItem || !isSet;
        setContainerDisabled(setFields, !perItem || !isSet);
        if (perItemGuide) {
            perItemGuide.hidden = !perItem;
            perItemGuide.textContent = perItem && isSet
                ? 'Equipment sets use set-level and component-level identifiers below. Parent Manufacturer Serial Number and Property Identification Code fields are unavailable for sets; untagged components may be tracked through their parent set.'
                : 'Enter at least one identifier: Manufacturer Serial Number or Property Identification Code.';
        }

        if (assignedFacility) {
            const facilityOnly = borrowMode === 'facility_only';
            assignedFacility.hidden = !facilityOnly;
            const select = assignedFacility.querySelector('select');
            select?.toggleAttribute('required', facilityOnly);
            setContainerDisabled(assignedFacility, !facilityOnly);
        }

        if (quantityAdditional) {
            quantityAdditional.hidden = perItem;
            setContainerDisabled(quantityAdditional, perItem);
        }

        if (manufacturerBrand && quantityBrand) {
            quantityBrand.value = manufacturerBrand.value;
        }
    };

    document.querySelectorAll('input[name="recording_method"], input[name="is_set"], input[name="borrow_mode"]')
        .forEach((radio) => radio.addEventListener('change', syncEquipmentSections));

    manufacturerBrand?.addEventListener('input', () => {
        if (manufacturerName) manufacturerName.value = manufacturerBrand.value;
        if (brandField) brandField.value = manufacturerBrand.value;
        if (quantityBrand) quantityBrand.value = manufacturerBrand.value;
    });
    quantityBrand?.addEventListener('input', () => {
        if (manufacturerBrand) manufacturerBrand.value = quantityBrand.value;
        if (manufacturerName) manufacturerName.value = quantityBrand.value;
        if (brandField) brandField.value = quantityBrand.value;
    });

    syncEquipmentSections();

    const renumberSet = (setIndex, setElement) => {
        setElement.querySelectorAll('[name]').forEach((field) => {
            field.name = field.name.replace(/set_instances\[\d+\]/g, `set_instances[${setIndex}]`);
        });
        const legend = setElement.querySelector(':scope > legend');
        if (legend) legend.textContent = `Set ${setIndex + 1}`;
        const summary = setElement.querySelector('[data-set-summary]');
        const setName = setElement.querySelector('input[name$="[set_name]"]')?.value.trim();
        const identifier = setElement.querySelector('input[name$="[internal_identifier]"]')?.value.trim();
        if (summary) summary.textContent = `${setName || `Set ${setIndex + 1}`}${identifier ? ` · Internal ID ${identifier}` : ''}`;
        setElement.querySelectorAll('[data-set-component]').forEach((component, componentIndex) => {
            component.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/components\[\d+\]/g, `components[${componentIndex}]`);
            });
        });
    };

    const addSetButton = document.querySelector('[data-add-set-instance]');
    const setList = document.querySelector('[data-set-instance-list]');
    setList?.addEventListener('input', (event) => {
        const setElement = event.target.closest('[data-set-instance]');
        if (!setElement) return;
        renumberSet([...setList.querySelectorAll('[data-set-instance]')].indexOf(setElement), setElement);
    });
    const generator = document.querySelector('[data-set-generator]');
    const generatorCount = generator?.querySelector('[data-generate-count]');
    const generatorNamePrefix = generator?.querySelector('[data-generate-name-prefix]');
    const generatorIdPrefix = generator?.querySelector('[data-generate-id-prefix]');
    const generatorStart = generator?.querySelector('[data-generate-start]');
    const generatorManufacturer = generator?.querySelector('[data-generate-manufacturer]');
    const generatorModel = generator?.querySelector('[data-generate-model]');
    const generatorPurchased = generator?.querySelector('[data-generate-purchased]');
    const generatorDeployed = generator?.querySelector('[data-generate-deployed]');
    const generatorCondition = generator?.querySelector('[data-generate-condition]');
    const generatorSummaryCount = generator?.querySelector('[data-generate-summary-count]');
    const generatorSummaryComponents = generator?.querySelector('[data-generate-summary-components]');
    const generatorPreview = generator?.querySelector('[data-generate-preview-names]');
    const generatorError = generator?.querySelector('[data-generate-error]');
    const selectedDefaultComponents = () => [...(generator?.querySelectorAll('[data-generate-component]:checked') || [])].map((field) => field.value);
    const sequenceLabel = (value) => String(value).padStart(3, '0');
    const updateGeneratorPreview = () => {
        if (!generator) return;
        const count = Math.max(0, Number.parseInt(generatorCount?.value || '0', 10) || 0);
        const start = Math.max(1, Number.parseInt(generatorStart?.value || '1', 10) || 1);
        const componentCount = selectedDefaultComponents().length;
        if (generatorSummaryCount) generatorSummaryCount.textContent = String(count);
        if (generatorSummaryComponents) generatorSummaryComponents.textContent = String(count * componentCount);
        if (generatorPreview) {
            const namePrefix = generatorNamePrefix?.value.trim() || 'Set';
            const idPrefix = generatorIdPrefix?.value.trim();
            const preview = Array.from({ length: Math.min(3, count) }, (_, offset) => {
                const sequence = sequenceLabel(start + offset);
                return `${namePrefix} ${sequence}${idPrefix ? ` (${idPrefix}-${sequence})` : ''}`;
            });
            generatorPreview.textContent = `Preview: ${preview.join(', ')}${count > 3 ? `, … through ${namePrefix} ${sequenceLabel(start + count - 1)}${idPrefix ? ` (${idPrefix}-${sequenceLabel(start + count - 1)})` : ''}` : ''}`;
        }
    };
    generator?.addEventListener('input', updateGeneratorPreview);
    generator?.addEventListener('change', updateGeneratorPreview);
    generator?.querySelector('[data-cancel-generation]')?.addEventListener('click', () => {
        generator.open = false;
        if (generatorError) {
            generatorError.hidden = true;
            generatorError.textContent = '';
        }
    });
    generator?.querySelector('[data-generate-sets]')?.addEventListener('click', () => {
        if (!setList) return;
        const count = Number.parseInt(generatorCount?.value || '0', 10);
        const start = Number.parseInt(generatorStart?.value || '0', 10);
        const namePrefix = generatorNamePrefix?.value.trim() || 'Set';
        const idPrefix = generatorIdPrefix?.value.trim();
        const componentTypes = selectedDefaultComponents();
        const currentSets = [...setList.querySelectorAll('[data-set-instance]')];
        if (generatorError) {
            generatorError.hidden = true;
            generatorError.textContent = '';
        }
        if (!Number.isInteger(count) || count < 1 || count > 100 || !Number.isInteger(start) || start < 1 || start + count - 1 > 999999 || currentSets.length + count > 500 || componentTypes.length === 0) {
            if (generatorError) {
                generatorError.textContent = 'Choose 1–100 sets, a valid sequence, and at least one default component. A parent record can contain at most 500 sets.';
                generatorError.hidden = false;
            }
            return;
        }
        const existingIds = new Set();
        setList.querySelectorAll('input[name$="[internal_identifier]"], input[name$="[property_code]"], input[name$="[serial_number]"]').forEach((field) => {
            if (field.value.trim()) existingIds.add(field.value.trim().toLocaleLowerCase());
        });
        setList.querySelectorAll('[data-set-component] input[name$="[property_code]"], [data-set-component] input[name$="[serial_number]"]').forEach((field) => {
            if (field.value.trim()) existingIds.add(field.value.trim().toLocaleLowerCase());
        });
        const requestedIds = Array.from({ length: count }, (_, offset) => idPrefix ? `${idPrefix}-${sequenceLabel(start + offset)}` : '').filter(Boolean);
        if (requestedIds.some((identifier, index) => existingIds.has(identifier.toLocaleLowerCase()) || requestedIds.slice(0, index).some((prior) => prior.toLocaleLowerCase() === identifier.toLocaleLowerCase()))) {
            if (generatorError) {
                generatorError.textContent = 'An internal identifier already appears in this equipment form. Change the prefix or sequence before generating.';
                generatorError.hidden = false;
            }
            return;
        }
        const templateSet = setList.querySelector('[data-set-instance]');
        const templateComponent = templateSet?.querySelector('[data-set-component]');
        if (!templateSet || !templateComponent) return;
        for (let offset = 0; offset < count; offset += 1) {
            const setIndex = setList.querySelectorAll('[data-set-instance]').length;
            const sequence = sequenceLabel(start + offset);
            const setElement = templateSet.cloneNode(true);
            setElement.querySelectorAll('input[type="hidden"][name*="[id]"]').forEach((field) => field.remove());
            setElement.querySelectorAll('input:not([type="hidden"]), textarea').forEach((field) => { field.value = ''; });
            setElement.querySelectorAll('select').forEach((field) => { field.value = generatorCondition?.value || 'Good'; });
            const setName = setElement.querySelector('input[name$="[set_name]"]');
            const internalIdentifier = setElement.querySelector('input[name$="[internal_identifier]"]');
            if (setName) setName.value = `${namePrefix} ${sequence}`;
            if (internalIdentifier) internalIdentifier.value = idPrefix ? `${idPrefix}-${sequence}` : '';
            const setManufacturer = setElement.querySelector('input[name$="[manufacturer_name]"]');
            const setBrand = setElement.querySelector('input[name$="[brand]"]');
            const setModel = setElement.querySelector('input[name$="[model]"]');
            const setPurchased = setElement.querySelector('input[name$="[date_purchased]"]');
            const setDeployed = setElement.querySelector('input[name$="[date_deployed]"]');
            if (setManufacturer) setManufacturer.value = generatorManufacturer?.value.trim() || '';
            if (setBrand) setBrand.value = generatorManufacturer?.value.trim() || '';
            if (setModel) setModel.value = generatorModel?.value.trim() || '';
            if (setPurchased) setPurchased.value = generatorPurchased?.value || '';
            if (setDeployed) setDeployed.value = generatorDeployed?.value || '';
            const componentList = setElement.querySelector('[data-component-list]');
            componentList.replaceChildren();
            componentTypes.forEach((componentType) => {
                const component = templateComponent.cloneNode(true);
                component.querySelectorAll('input[type="hidden"][name*="[id]"]').forEach((field) => field.remove());
                component.querySelectorAll('input:not([type="hidden"]), textarea').forEach((field) => { field.value = ''; });
                component.querySelectorAll('select').forEach((field) => { field.value = generatorCondition?.value || 'Good'; });
                const typeField = component.querySelector('input[name$="[component_type]"]');
                if (typeField) typeField.value = componentType;
                const componentManufacturer = component.querySelector('input[name$="[manufacturer_name]"]');
                const componentModel = component.querySelector('input[name$="[model]"]');
                const componentPurchased = component.querySelector('input[name$="[date_purchased]"]');
                const componentDeployed = component.querySelector('input[name$="[date_deployed]"]');
                if (componentManufacturer) componentManufacturer.value = generatorManufacturer?.value.trim() || '';
                if (componentModel) componentModel.value = generatorModel?.value.trim() || '';
                if (componentPurchased) componentPurchased.value = generatorPurchased?.value || '';
                if (componentDeployed) componentDeployed.value = generatorDeployed?.value || '';
                const componentLegend = component.querySelector(':scope > legend');
                if (componentLegend) componentLegend.textContent = componentType;
                componentList.append(component);
            });
            const editor = setElement.querySelector('[data-set-editor]');
            if (editor) editor.open = false;
            renumberSet(setIndex, setElement);
            setList.append(setElement);
        }
        updateGeneratorPreview();
        const preview = generator.querySelector('[data-generate-preview]');
        if (preview) {
            const notice = document.createElement('p');
            notice.setAttribute('role', 'status');
            notice.textContent = `Generated ${count} sets and ${count * componentTypes.length} component rows. Review each expandable set before saving.`;
            preview.append(notice);
        }
    });
    updateGeneratorPreview();
    addSetButton?.addEventListener('click', () => {
        const firstSet = setList?.querySelector('[data-set-instance]');
        if (!firstSet || !setList) return;
        const clone = firstSet.cloneNode(true);
        const index = setList.querySelectorAll('[data-set-instance]').length;
        clone.querySelectorAll('[name]').forEach((field) => field.disabled = false);
        clone.querySelectorAll('input[type="hidden"][name*="[id]"]').forEach((field) => field.remove());
        clone.querySelectorAll('input:not([type="hidden"]), textarea').forEach((field) => {
            if (!field.name.includes('[component_type]')) field.value = '';
        });
        clone.querySelectorAll('select').forEach((field) => field.value = 'Good');
        renumberSet(index, clone);
        setList.append(clone);
    });

    setList?.addEventListener('click', (event) => {
        const removeSet = event.target.closest('[data-remove-set]');
        if (removeSet) {
            const setElement = removeSet.closest('[data-set-instance]');
            if (setList.querySelectorAll('[data-set-instance]').length <= 1) {
                setElement.querySelectorAll('input,select,textarea').forEach((field) => field.value = '');
                return;
            }
            setElement.remove();
            setList.querySelectorAll('[data-set-instance]').forEach((setElement, index) => renumberSet(index, setElement));
            return;
        }

        const addComponent = event.target.closest('[data-add-component]');
        if (addComponent) {
            const setElement = addComponent.closest('[data-set-instance]');
            const componentList = setElement.querySelector('[data-component-list]');
            const firstComponent = componentList.querySelector('[data-set-component]');
            if (!firstComponent) return;
            const clone = firstComponent.cloneNode(true);
            clone.querySelectorAll('input[type="hidden"][name*="[id]"]').forEach((field) => field.remove());
            clone.querySelectorAll('input:not([type="hidden"]), textarea').forEach((field) => {
                field.value = '';
            });
            clone.querySelectorAll('select').forEach((field) => field.value = 'Good');
            const componentIndex = componentList.querySelectorAll('[data-set-component]').length;
            clone.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/components\[\d+\]/g, `components[${componentIndex}]`);
            });
            const legend = clone.querySelector(':scope > legend');
            if (legend) legend.textContent = 'Component';
            componentList.append(clone);
            const setIndex = [...setList.querySelectorAll('[data-set-instance]')].indexOf(setElement);
            renumberSet(setIndex, setElement);
        }

        const removeComponent = event.target.closest('[data-remove-component]');
        if (removeComponent) {
            const component = removeComponent.closest('[data-set-component]');
            const componentList = component.closest('[data-component-list]');
            if (componentList.querySelectorAll('[data-set-component]').length <= 1) {
                component.querySelectorAll('input,select,textarea').forEach((field) => field.value = '');
                return;
            }
            component.remove();
            const setElement = componentList.closest('[data-set-instance]');
            const setIndex = [...setList.querySelectorAll('[data-set-instance]')].indexOf(setElement);
            renumberSet(setIndex, setElement);
        }
    });

    equipmentForm.addEventListener('submit', (event) => {
        const error = equipmentForm.querySelector('[data-set-form-error]');
        if (error) {
            error.hidden = true;
            error.textContent = '';
        }
        const isSet = document.querySelector('input[name="is_set"]:checked')?.value === '1';
        if (!isSet || !setList) return;

        // Re-sync after browser autofill or back/forward cache restoration, then
        // derive every nested index from the current DOM order before serialization.
        syncEquipmentSections();
        const sets = [...setList.querySelectorAll('[data-set-instance]')];
        sets.forEach((setElement, setIndex) => {
            renumberSet(setIndex, setElement);
            [...setElement.querySelectorAll('[data-set-component]')].forEach((row, componentIndex) => {
                row.querySelectorAll('[name]').forEach((field) => {
                    const fieldName = field.name.match(/\[([^\]]+)\]$/)?.[1];
                    if (fieldName) {
                        field.name = `set_instances[${setIndex}][components][${componentIndex}][${fieldName}]`;
                    }
                });
            });
        });
        const componentRows = [...setList.querySelectorAll('[data-set-component]')];
        const setFields = sets.flatMap((row) => [...row.querySelectorAll('[name]')].filter((field) => !field.closest('[data-set-component]')));
        const componentFields = componentRows.flatMap((row) => [...row.querySelectorAll('[name]')]);
        const fieldNames = componentFields.map((field) => field.name);
        const setFieldNames = setFields.map((field) => field.name);
        const persistedSetIds = sets.flatMap((row) => [...row.querySelectorAll('input[type="hidden"][name$="[id]"]')].map((field) => field.value).filter(Boolean));
        const persistedIds = componentRows.flatMap((row) => [...row.querySelectorAll('input[type="hidden"][name$="[id]"]')]
            .map((field) => field.value).filter(Boolean));
        const componentTypeFields = componentRows.flatMap((row) => [...row.querySelectorAll('input[name$="[component_type]"]')]);
        const formData = new FormData(equipmentForm);
        const serializedComponentKeys = [...formData.keys()]
            .map((name) => name.match(/^set_instances\[(\d+)\]\[components\]\[(\d+)\]\[component_type\]$/))
            .filter(Boolean)
            .map((match) => `${match[1]}:${match[2]}`);
        const serializedSetKeys = [...formData.keys()]
            .map((name) => name.match(/^set_instances\[(\d+)\]\[set_name\]$/))
            .filter(Boolean)
            .map((match) => match[1]);
        const expectedSetKeys = sets.map((_, setIndex) => String(setIndex));
        const expectedComponentKeys = sets.flatMap((setElement, setIndex) =>
            [...setElement.querySelectorAll('[data-set-component]')].map((_, componentIndex) => `${setIndex}:${componentIndex}`));
        const hasDuplicateName = new Set(fieldNames).size !== fieldNames.length;
        const hasDuplicateSetFieldName = new Set(setFieldNames).size !== setFieldNames.length;
        const hasDuplicateId = new Set(persistedIds).size !== persistedIds.length || new Set(persistedSetIds).size !== persistedSetIds.length;
        const hasDisabledOrUnownedField = [...setFields, ...componentFields].some((field) => field.disabled || field.form !== equipmentForm);
        const hasDistinctSerializedIndexes = serializedComponentKeys.length === componentRows.length
            && new Set(serializedComponentKeys).size === serializedComponentKeys.length
            && expectedComponentKeys.every((key) => serializedComponentKeys.includes(key))
            && serializedSetKeys.length === sets.length
            && new Set(serializedSetKeys).size === serializedSetKeys.length
            && expectedSetKeys.every((key) => serializedSetKeys.includes(key));
        if (hasDuplicateName || hasDuplicateSetFieldName || hasDuplicateId || hasDisabledOrUnownedField || !hasDistinctSerializedIndexes) {
            event.preventDefault();
            if (error) {
                error.textContent = hasDuplicateId
                    ? 'A saved set or component is attached to more than one row. No changes were saved; duplicate identifiers were blocked.'
                    : `Set submission check failed: ${sets.length} sets, ${componentRows.length} component rows, ${serializedSetKeys.length} serialized sets, ${serializedComponentKeys.length} serialized components. No changes were saved.`;
                error.hidden = false;
            }
            return;
        }

        const serializeRow = (row, pattern) => {
            const values = {};
            row.querySelectorAll('[name]').forEach((field) => {
                const match = field.name.match(pattern);
                if (match) values[match[1]] = field.value;
            });
            return values;
        };
        const serializedSets = sets.map((setElement) => {
            const record = serializeRow(setElement, /^set_instances\[\d+\]\[([^\]]+)\]$/);
            record.components = [...setElement.querySelectorAll('[data-set-component]')]
                .map((row) => serializeRow(row, /^set_instances\[\d+\]\[components\]\[\d+\]\[([^\]]+)\]$/));
            return record;
        });
        const payload = JSON.stringify(serializedSets);
        if (payload.length > 2_000_000) {
            event.preventDefault();
            if (error) {
                error.textContent = 'The complete equipment set submission exceeds the safe request size. Remove excess optional details and try again.';
                error.hidden = false;
            }
            return;
        }
        const payloadField = equipmentForm.querySelector('[data-set-payload]');
        const expectedSetCount = equipmentForm.querySelector('[data-set-expected-count]');
        const expectedComponentCount = equipmentForm.querySelector('[data-components-expected-count]');
        if (!payloadField || !expectedSetCount || !expectedComponentCount) {
            event.preventDefault();
            if (error) {
                error.textContent = 'The equipment set payload control is missing. No changes were submitted.';
                error.hidden = false;
            }
            return;
        }
        payloadField.value = payload;
        expectedSetCount.value = String(sets.length);
        expectedComponentCount.value = String(componentRows.length);
        // One JSON field keeps large set inventories below common max_input_vars limits.
        setList.querySelectorAll('[name^="set_instances["]').forEach((field) => { field.disabled = true; });
    });

    const addCategoryButton = document.querySelector('[data-add-category-open]');
    const categoryDialog = document.querySelector('[data-category-add-dialog]');
    addCategoryButton?.addEventListener('click', () => categoryDialog?.showModal());
    categoryDialog?.querySelector('[data-category-dialog-close]')?.addEventListener('click', () => categoryDialog.close());
    categoryDialog?.querySelector('form')?.addEventListener('submit', async (event) => {
        event.preventEventDefault?.();
        event.preventDefault();
        const form = event.currentTarget;
        const collectionId = document.querySelector('[data-resource-collection]')?.value;
        if (!collectionId) {
            form.querySelector('[data-category-error]').textContent = 'Select a collection first.';
            return;
        }
        const payload = new FormData(form);
        payload.set('collection_id', collectionId);
        const response = await fetch(form.action, {
            method: 'POST',
            body: payload,
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            form.querySelector('[data-category-error]').textContent = data.message || 'Unable to add the category.';
            return;
        }
        const data = await response.json();
        const option = new Option(data.category.name, data.category.id);
        option.dataset.collectionId = collectionId;
        categorySelect?.append(option);
        if (categorySelect) {
            categorySelect.value = String(data.category.id);
        }
        categoryDialog.close();
        form.reset();
    });
}

const signatureDialog = document.querySelector('[data-signature-dialog]');
if (signatureDialog instanceof HTMLDialogElement) {
    const openButton = document.querySelector('[data-signature-dialog-open]');
    const form = signatureDialog.querySelector('[data-signature-form]');
    const file = signatureDialog.querySelector('[data-signature-file]');
    const preview = signatureDialog.querySelector('[data-signature-preview]');
    let previewUrl;
    const clearPreview = () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = undefined;
        preview.removeAttribute('src');
        preview.hidden = true;
    };
    file?.addEventListener('change', () => {
        clearPreview();
        if (!file.files?.[0] || !['image/png', 'image/jpeg'].includes(file.files[0].type)) return;
        previewUrl = URL.createObjectURL(file.files[0]);
        preview.src = previewUrl;
        preview.hidden = false;
    });
    signatureDialog.addEventListener('close', () => {
        form?.reset();
        clearPreview();
        openButton?.focus();
    });
    openButton?.addEventListener('click', () => signatureDialog.showModal());
    signatureDialog.querySelector('[data-signature-dialog-close]')?.addEventListener('click', () => signatureDialog.close());
    if (signatureDialog.hasAttribute('data-reopen-on-error')) signatureDialog.showModal();
}
const accountDropdown = document.querySelector('[data-account-dropdown]');
if (accountDropdown) {
    const trigger = accountDropdown.querySelector('[data-account-toggle]');
    const menu = accountDropdown.querySelector('[data-account-menu]');
    const items = () => [...menu.querySelectorAll('[role="menuitem"]')];
    const close = (restoreFocus = false) => {
        menu.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        if (restoreFocus) trigger.focus();
    };
    const open = () => {
        menu.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        items()[0]?.focus();
    };
    trigger.addEventListener('click', () => menu.hidden ? open() : close(true));
    trigger.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            open();
        }
    });
    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') { event.preventDefault(); close(true); return; }
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const options = items();
            const current = options.indexOf(document.activeElement);
            const next = (current + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
            options[next]?.focus();
        }
    });
    document.addEventListener('pointerdown', (event) => {
        if (!accountDropdown.contains(event.target)) close();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) { event.preventDefault(); close(true); }
    });
    accountDropdown.addEventListener('focusout', (event) => {
        if (!accountDropdown.contains(event.relatedTarget)) close();
    });
}
const submissionForm = document.querySelector('[data-request-form]');
if (submissionForm) {
    submissionForm.querySelectorAll('[data-document-file]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = input.closest('[data-document-field]')?.querySelector('[data-document-file-names]');
            if (!target) return;
            const names = [...(input.files || [])].map((file) => file.name);
            target.textContent = names.length ? `Selected: ${names.join(', ')}` : (input.multiple ? 'No files selected.' : 'No new file selected.');
        });
    });
    submissionForm.addEventListener('submit', (event) => {
        if (event.submitter?.matches('[data-submit-request]')) {
            const button = event.submitter;
            setTimeout(() => { button.disabled = true; button.textContent = 'Submitting…'; }, 0);
        }
    });

    const reviewDialog = document.querySelector('[data-request-review]');
    if (reviewDialog instanceof HTMLDialogElement) {
        const details = reviewDialog.querySelector('[data-request-review-details]');
        const equipment = reviewDialog.querySelector('[data-request-review-equipment]');
        const value = (name) => submissionForm.elements.namedItem(name)?.value?.trim() || '';
        const selectedText = (name) => submissionForm.elements.namedItem(name)?.selectedOptions?.[0]?.textContent?.trim() || '';
        const addDetail = (label, content) => {
            const wrapper = document.createElement('div');
            const term = document.createElement('dt');
            const description = document.createElement('dd');
            term.textContent = label;
            description.textContent = content || 'Not provided';
            wrapper.append(term, description);
            details.append(wrapper);
        };
        const attachmentName = (name) => {
            const input = submissionForm.elements.namedItem(name);
            return input?.files?.[0]?.name || input?.dataset?.savedName || '';
        };
        submissionForm.querySelector('[data-review-request]')?.addEventListener('click', () => {
            if (!submissionForm.reportValidity()) return;
            details.replaceChildren();
            equipment.replaceChildren();
            const identity = submissionForm.querySelectorAll('.sp-request-identity strong');
            addDetail('Requester', identity[0]?.textContent?.trim());
            addDetail('Department', identity[1]?.textContent?.trim());
            addDetail('Activity / request title', value('title'));
            const selectedFacilities = [...submissionForm.querySelectorAll('[name="facility_resource_ids[]"]:checked:not(:disabled)')];
            if (submissionForm.hasAttribute('data-reservation-form')) {
                const requestType = submissionForm.querySelector('[name="request_type"]:checked')?.value;
                addDetail('Request type', ({ facility_only: 'Facility Only', equipment_only: 'Equipment Only', both: 'Facility with Equipment' })[requestType] || 'Not selected');
                addDetail('Classification', selectedFacilities.length ? selectedText('classification') : 'Not applicable');
                addDetail('Requested facilities', selectedFacilities
                    .map((input) => input.closest('label')?.textContent?.trim().replace(/\s+/g, ' '))
                    .filter(Boolean).join(', ') || 'None');
            } else if (submissionForm.dataset.kind === 'Facility') {
                addDetail('Classification', selectedText('classification'));
                addDetail('Facility', selectedText('facility_resource_id'));
            }
            if (submissionForm.dataset.kind === 'Service') addDetail('Technical service', selectedText('service_resource_id'));
            addDetail('Start Date and Time', value('starts_at').replace('T', ' '));
            addDetail('End Date and Time', value('ends_at').replace('T', ' '));
            if (submissionForm.dataset.kind === 'Facility' || (submissionForm.hasAttribute('data-reservation-form') && selectedFacilities.length > 0)) {
                addDetail('Letter of Intent', attachmentName('loi'));
                if (attachmentName('floor_plan')) addDetail('Floor plan', attachmentName('floor_plan'));
            }
            const supporting = submissionForm.querySelector('[name="supporting_documents[]"]');
            const supportingNames = [...(supporting?.files || [])].map((file) => file.name);
            if (supportingNames.length) addDetail('Additional supporting documents', supportingNames.join(', '));
            const includesEquipment = !submissionForm.hasAttribute('data-reservation-form')
                || ['equipment_only', 'both'].includes(submissionForm.querySelector('[name="request_type"]:checked')?.value);
            if (submissionForm.dataset.kind !== 'Service' && includesEquipment) {
                const heading = document.createElement('h4');
                heading.textContent = submissionForm.hasAttribute('data-reservation-form') ? 'Requested equipment' : (submissionForm.dataset.kind === 'Facility' ? 'Linked Equipment Request Form' : 'Requested equipment');
                equipment.append(heading);
                const list = document.createElement('ul');
                document.querySelectorAll('[data-equipment-row]').forEach((row) => {
                    const quantity = row.querySelector('[data-equipment-quantity]');
                    if (!quantity || Number(quantity.value) <= 0) return;
                    const item = document.createElement('li');
                    item.textContent = `${row.dataset.resourceName || 'Equipment'} × ${quantity.value}`;
                    list.append(item);
                });
                if (list.children.length) equipment.append(list);
                else {
                    const empty = document.createElement('p');
                    empty.textContent = submissionForm.dataset.kind === 'Facility' ? 'No linked equipment selected.' : 'No equipment selected.';
                    equipment.append(empty);
                }
            }
            reviewDialog.showModal();
            reviewDialog.querySelector('[data-request-review-back]')?.focus();
        });
        reviewDialog.querySelector('[data-request-review-back]')?.addEventListener('click', () => {
            reviewDialog.close();
            submissionForm.querySelector('[data-review-request]')?.focus();
        });
    }
}
// Warn before role navigation discards edits in an active form.
document.addEventListener('click', (event) => {
    const link = event.target.closest('.sp-top-navigation a, .sp-top-brand');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const activeForms = [...document.forms].filter((form) => form.method.toLowerCase() !== 'get');
    const changed = activeForms.some((form) => [...form.elements].some((field) => {
        if (!(field instanceof HTMLElement) || !('name' in field) || !field.name || field.disabled) return false;
        if (field instanceof HTMLInputElement && ['submit', 'button', 'reset', 'image'].includes(field.type)) return false;
        if (field instanceof HTMLInputElement && field.type === 'file') return Boolean(field.files?.length);
        if (field instanceof HTMLInputElement && ['checkbox', 'radio'].includes(field.type)) return field.checked !== field.defaultChecked;
        if (field instanceof HTMLSelectElement) return [...field.options].some((option) => option.selected !== option.defaultSelected);
        return 'defaultValue' in field && field.value !== field.defaultValue;
    }));
    if (changed && !window.confirm('You have unsaved changes. Leave this page and discard them?')) {
        event.preventDefault();
    }
});

const accountForm = document.querySelector('[data-account-form]');

if (accountForm) {
    const typeSelect = accountForm.querySelector('[data-account-type]');
    const departmentSelect = accountForm.querySelector('[data-department-select]');
    const departmentField = accountForm.querySelector('[data-department-field]');
    const officeSelect = accountForm.querySelector('[data-office-select]');
    const officeField = accountForm.querySelector('[data-office-field]');
    const officeAssignment = accountForm.querySelector('[data-office-assignment]');
    const officeTypeField = accountForm.querySelector('[data-office-type-field]');
    const officeType = accountForm.querySelector('[data-office-type]');
    const mainOfficeField = accountForm.querySelector('[data-main-office-field]');
    const mainOffice = accountForm.querySelector('[data-main-office]');
    const currentUserId = accountForm.dataset.currentUserId || '';
    const vpaAssignedUserId = accountForm.dataset.vpaAssignedUserId || '';
    const vpaOption = accountForm.querySelector('[data-vpa-option]');

    const syncAssignmentFields = () => {
        const accountType = typeSelect?.value || '';
        const needsDepartment = ['student', 'adviser', 'dean'].includes(accountType);
        const needsOffice = accountType === 'office_personnel';

        if (vpaOption) {
            const assignedToOther = vpaAssignedUserId && vpaAssignedUserId !== currentUserId;
            vpaOption.disabled = Boolean(assignedToOther);
            if (assignedToOther && !vpaOption.textContent.includes('Already assigned')) {
                vpaOption.textContent += ' — Already assigned';
            }
        }

        if (departmentField) {
            departmentField.hidden = !needsDepartment;
        }

        if (departmentSelect) {
            departmentSelect.disabled = !needsDepartment;
            departmentSelect.required = needsDepartment;
            if (!needsDepartment) departmentSelect.value = '';
        }

        if (officeField) {
            officeField.hidden = !needsOffice;
        }

        if (officeSelect) {
            officeSelect.disabled = !needsOffice;
            [...officeSelect.options].forEach(option => {
                if (!option.value) return;
                const occupiedBy = option.dataset.occupiedUserId || '';
                option.disabled = !needsOffice || (occupiedBy && occupiedBy !== currentUserId);
            });
            if (!needsOffice) officeSelect.value = '';
            const selectedOffice = needsOffice && officeSelect.value ? officeSelect.selectedOptions[0] : null;
            const parentName = selectedOffice?.dataset.parentOffice || '';
            officeTypeField.hidden = !selectedOffice;
            officeType.textContent = selectedOffice ? (parentName ? 'Subordinate Office' : 'Independent Office') : '';
            mainOfficeField.hidden = !parentName;
            mainOffice.textContent = parentName;
            officeAssignment.hidden = !selectedOffice || Boolean(selectedOffice.dataset.managerRoleId);
            officeAssignment.textContent = officeAssignment.hidden ? '' : 'This office has no assigned personnel role yet. Choose an office with an approved role assignment.';
        }
    };

    typeSelect?.addEventListener('change', syncAssignmentFields);
    officeSelect?.addEventListener('change', syncAssignmentFields);
    syncAssignmentFields();
}

const pickerModal = document.querySelector('[data-picker-modal]');
const pickerOpen = document.querySelector('[data-picker-open]');
const pickerCloseButtons = document.querySelectorAll('[data-picker-close]');

if (pickerModal) {
    let pickerTrigger = null;
    const closePicker = () => { pickerModal.hidden = true; document.body.style.overflow = ''; pickerTrigger?.focus(); };
    pickerOpen?.addEventListener('click', (event) => { pickerTrigger = event.currentTarget; pickerModal.hidden = false; document.body.style.overflow = 'hidden'; pickerModal.querySelector('[data-picker-search]')?.focus(); });
    pickerCloseButtons.forEach((button) => button.addEventListener('click', closePicker));
    pickerModal.addEventListener('click', (event) => { if (event.target === pickerModal) closePicker(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !pickerModal.hidden) closePicker(); });
    const collection = pickerModal.querySelector('[data-picker-collection]');
    const office = pickerModal.querySelector('[data-picker-office]');
    const search = pickerModal.querySelector('[data-picker-search]');
    const rows = [...pickerModal.querySelectorAll('[data-equipment-row]')];
    const quantityInputs = rows.map((row) => row.querySelector('[data-equipment-quantity]')).filter(Boolean);
    const countLabel = pickerModal.querySelector('[data-picker-selection-count]');
    const emptyState = pickerModal.querySelector('[data-picker-empty]');
    const updateSelectionCount = () => {
        const selected = quantityInputs.filter((input) => Number(input.value) > 0);
        const unitCount = selected.reduce((total, input) => total + Number(input.value), 0);
        const text = `${selected.length} type${selected.length === 1 ? '' : 's'} · ${unitCount} unit${unitCount === 1 ? '' : 's'} selected`;
        if (countLabel) countLabel.textContent = text;
        const formCount = document.querySelector('[data-picker-count]');
        if (formCount) formCount.textContent = text;
    };
    const syncRows = () => {
        const collectionId = collection?.value || '';
        const officeId = office?.value || '';
        const searchTerm = search?.value.trim().toLocaleLowerCase() || '';
        let visibleCount = 0;
        rows.forEach((row) => {
            const matches = (!collectionId || row.dataset.collection === collectionId)
                && (!officeId || row.dataset.office === officeId)
                && (!searchTerm || row.dataset.search.includes(searchTerm));
            row.hidden = !matches;
            if (matches) visibleCount++;
        });
        if (emptyState) emptyState.hidden = visibleCount > 0;
    };
    collection?.addEventListener('change', syncRows);
    office?.addEventListener('change', syncRows);
    search?.addEventListener('input', syncRows);
    pickerModal.querySelectorAll('[data-quantity-step]').forEach((button) => button.addEventListener('click', () => {
        const input = button.closest('[data-equipment-row]')?.querySelector('[data-equipment-quantity]');
        if (!input || input.disabled) return;
        const current = Number(input.value) || 0;
        const next = Math.max(0, Math.min(Number(input.max), current + Number(button.dataset.quantityStep)));
        input.value = String(next);
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }));
    quantityInputs.forEach((input) => {
        input.addEventListener('blur', () => {
            if (input.value === '') input.value = '0';
            updateSelectionCount();
        });
        input.addEventListener('input', updateSelectionCount);
    });
    syncRows();
    updateSelectionCount();
}

const facilityPickerModal = document.querySelector('[data-facility-picker-modal]');
if (facilityPickerModal) {
    let facilityPickerTrigger = null;
    const closeFacilityPicker = () => {
        facilityPickerModal.hidden = true;
        document.body.style.overflow = '';
        facilityPickerTrigger?.focus();
    };
    document.querySelector('[data-facility-picker-open]')?.addEventListener('click', (event) => {
        facilityPickerTrigger = event.currentTarget;
        facilityPickerModal.hidden = false;
        document.body.style.overflow = 'hidden';
        facilityPickerModal.querySelector('[data-facility-picker-search]')?.focus();
    });
    facilityPickerModal.querySelectorAll('[data-facility-picker-close]').forEach((button) => button.addEventListener('click', closeFacilityPicker));
    facilityPickerModal.addEventListener('click', (event) => { if (event.target === facilityPickerModal) closeFacilityPicker(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !facilityPickerModal.hidden) closeFacilityPicker(); });

    const office = facilityPickerModal.querySelector('[data-facility-picker-office]');
    const search = facilityPickerModal.querySelector('[data-facility-picker-search]');
    const rows = [...facilityPickerModal.querySelectorAll('[data-facility-picker-row]')];
    const emptyState = facilityPickerModal.querySelector('[data-facility-picker-empty]');
    const updateCount = () => {
        const count = facilityPickerModal.querySelectorAll('[data-facility-picker-input]:checked').length;
        const label = `${count} facilit${count === 1 ? 'y' : 'ies'} selected`;
        facilityPickerModal.querySelector('[data-facility-picker-selection-count]')?.replaceChildren(document.createTextNode(label));
        document.querySelector('[data-facility-picker-count]')?.replaceChildren(document.createTextNode(label));
    };
    const syncRows = () => {
        const officeId = office?.value || '';
        const term = search?.value.trim().toLocaleLowerCase() || '';
        let visibleCount = 0;
        rows.forEach((row) => {
            const matches = (!officeId || row.dataset.office === officeId) && (!term || row.dataset.search.includes(term));
            row.hidden = !matches;
            if (matches) visibleCount++;
        });
        if (emptyState) emptyState.hidden = visibleCount > 0;
    };
    office?.addEventListener('change', syncRows);
    search?.addEventListener('input', syncRows);
    facilityPickerModal.querySelectorAll('[data-facility-picker-input]').forEach((input) => input.addEventListener('change', updateCount));
    syncRows();
    updateCount();
}

const requestForm = document.querySelector('[data-request-form][data-availability-url]');
if (requestForm) {
    const start = requestForm.querySelector('[name="starts_at"]');
    const end = requestForm.querySelector('[name="ends_at"]');
    const facility = requestForm.querySelector('[name="facility_resource_id"]');
    // The Facility Picker modal sits outside the form and uses the HTML form
    // attribute. Read its controls from the form association, not descendants.
    const facilityInputs = [...requestForm.elements].filter((input) => input.name === 'facility_resource_ids[]');
    const facilityPickerInputs = facilityInputs.filter((input) => input.hasAttribute('data-facility-picker-input'));
    const additionalFacilities = [...requestForm.querySelectorAll('[name="additional_facility_resource_ids[]"]')];
    const service = requestForm.querySelector('[name="service_resource_id"]');
    const isReservationForm = requestForm.hasAttribute('data-reservation-form');
    const requestTypeInputs = [...requestForm.querySelectorAll('[name="request_type"]')];
    const facilityFieldset = requestForm.querySelector('[data-reservation-facilities]');
    const classificationField = requestForm.querySelector('[data-reservation-classification]');
    const purposeField = requestForm.querySelector('[data-reservation-purpose]');
    const purposeInput = purposeField?.querySelector('[name="purpose"]');
    const loiField = requestForm.querySelector('[data-reservation-loi-field]');
    const loiInput = requestForm.querySelector('[data-reservation-loi]');
    const loiRequiredMark = requestForm.querySelector('[data-reservation-loi-mark]');
    const loiOptionalHelp = requestForm.querySelector('[data-loi-optional-help]');
    const floorPlanField = requestForm.querySelector('[data-reservation-floor-plan]');
    const equipmentSummary = requestForm.querySelector('[data-reservation-equipment]');
    const acknowledgementFields = [...requestForm.querySelectorAll('[data-reservation-ack]')];
    const feedback = requestForm.querySelector('[data-availability-feedback]');
    const quantityInputs = [...document.querySelectorAll('[data-equipment-quantity]')];
    const initialEndMinimum = end?.min || '';
    let timer;
    let controller;
    let previewVersion = 0;
    const selectedRequestType = () => requestTypeInputs.find((input) => input.checked)?.value || '';
    const selectedFacilityIds = () => facilityInputs.filter((input) => input.checked && !input.disabled).map((input) => input.value);
    const activeQuantityInputs = () => quantityInputs.filter((input) => !input.disabled);
    const equipmentMemberIds = (input) => {
        if (input.dataset.equipmentMemberIds) return JSON.parse(input.dataset.equipmentMemberIds).map(Number);
        const id = input.name.match(/^items\[(\d+)\]$/)?.[1];
        return id ? [Number(id)] : [];
    };
    const syncReservationFields = () => {
        if (!isReservationForm) return;
        const requestType = selectedRequestType();
        const hasFacilities = ['facility_only', 'both'].includes(requestType);
        const hasEquipment = ['equipment_only', 'both'].includes(requestType);
        if (start) {
            const today = requestForm.dataset.currentDate || new Date().toLocaleDateString('en-CA');
            const facilityMinimum = requestForm.dataset.facilityMinimumDate || today;
            start.min = `${hasFacilities ? facilityMinimum : today}T08:00`;
        }
        requestForm.dataset.kind = hasFacilities ? 'Facility' : 'Equipment';
        if (facilityFieldset) {
            facilityFieldset.hidden = !hasFacilities;
            facilityFieldset.disabled = !hasFacilities;
        }
        facilityPickerInputs.forEach((input) => { input.disabled = !hasFacilities; });
        if (classificationField) {
            classificationField.hidden = !hasFacilities;
            const select = classificationField.querySelector('select');
            if (select) {
                select.required = hasFacilities;
                select.disabled = !hasFacilities;
            }
            classificationField.querySelector('[data-reservation-required-mark]')?.toggleAttribute('hidden', !hasFacilities);
        }
        if (purposeInput) {
            purposeField.hidden = !hasEquipment;
            purposeInput.required = hasEquipment;
            purposeField.querySelector('[data-reservation-required-mark]')?.toggleAttribute('hidden', !hasEquipment);
        }
        if (loiField) loiField.hidden = !hasFacilities;
        if (loiInput) {
            loiInput.required = hasFacilities && !loiInput.dataset.savedName;
            loiInput.disabled = !hasFacilities;
        }
        loiRequiredMark?.toggleAttribute('hidden', !hasFacilities);
        loiOptionalHelp?.toggleAttribute('hidden', hasFacilities);
        if (floorPlanField) {
            floorPlanField.hidden = !hasFacilities;
            const input = floorPlanField.querySelector('input[type="file"]');
            if (input) input.disabled = !hasFacilities;
        }
        if (equipmentSummary) equipmentSummary.hidden = !hasEquipment;
        quantityInputs.forEach((input) => { input.disabled = !hasEquipment; });
        if (isReservationForm) {
            quantityInputs.forEach((input) => {
                const row = input.closest('[data-equipment-row]');
                if (!row || row.dataset.facilityOnly !== '1') return;
                const eligible = requestType === 'both'
                    && selectedFacilityIds().includes(String(row.dataset.assignedFacilityId));
                input.disabled = !hasEquipment || input.dataset.baseDisabled === '1' || !eligible;
                row.querySelectorAll('[data-quantity-step]').forEach((button) => { button.disabled = input.disabled; });
            });
        }
        acknowledgementFields.forEach((field) => {
            const visible = field.dataset.reservationAck === 'facility' ? hasFacilities : hasEquipment;
            field.hidden = !visible;
            const checkbox = field.querySelector('input[type="checkbox"]');
            if (checkbox) checkbox.disabled = !visible;
        });
    };

    const setFeedback = (message, tone = 'neutral') => {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.classList.toggle('is-available', tone === 'available');
        feedback.classList.toggle('is-conflict', tone === 'conflict');
        feedback.classList.toggle('is-neutral', tone === 'neutral');
        feedback.dataset.availabilityState = tone;
    };
    const syncFacilityInputAvailability = () => {
        const facilitiesAllowed = ['facility_only', 'both'].includes(selectedRequestType());
        facilityPickerInputs.forEach((input) => {
            const state = input.closest('[data-facility-picker-row]')?.querySelector('[data-facility-availability]')?.dataset.facilityAvailabilityState;
            // Keep an unavailable checked choice enabled so it can be removed.
            // Unknown status remains selectable for incomplete draft creation.
            input.disabled = !facilitiesAllowed || (state === 'unavailable' && !input.checked);
        });
    };
    const setFacilityAvailability = (input, state, message) => {
        const badge = input.closest('[data-facility-picker-row]')?.querySelector('[data-facility-availability]');
        if (badge) {
            badge.textContent = message;
            badge.dataset.facilityAvailabilityState = state;
            badge.classList.remove('is-available', 'is-unavailable', 'is-checking', 'is-unchecked', 'is-unknown');
            badge.classList.add(`is-${state}`);
        }
        syncFacilityInputAvailability();
    };
    const resetFacilityAvailability = (state, message) => facilityPickerInputs.forEach((input) => setFacilityAvailability(input, state, message));
    const setFacilityPickerFeedback = (message) => {
        const pickerFeedback = facilityPickerModal?.querySelector('[data-facility-picker-feedback]');
        if (pickerFeedback) pickerFeedback.textContent = message;
    };
    const resetEquipmentPreview = () => quantityInputs.forEach((input) => {
        if (input.dataset.defaultMax) input.max = input.dataset.defaultMax;
        else input.removeAttribute('max');
    });
    quantityInputs.forEach((input) => {
        input.dataset.defaultMax = input.getAttribute('max') || '';
    });
    const clampQuantity = (input) => {
        if (!input.max) return;
        const quantity = Number(input.value);
        const maximum = Number(input.max);
        if (Number.isFinite(quantity) && Number.isFinite(maximum) && quantity > maximum) input.value = String(maximum);
    };
    const validateSchoolHours = () => {
        let valid = true;
        [start, end].forEach((input) => {
            if (!input?.matches('[data-school-hours]')) return;
            const time = input.value.slice(11, 16);
            const outsideHours = time && (time < '08:00' || time > '17:00');
            input.setCustomValidity(outsideHours ? 'Reservations must be scheduled between 08:00 and 17:00.' : '');
            if (outsideHours) valid = false;
        });
        return valid;
    };
    quantityInputs.forEach((input) => input.addEventListener('input', () => clampQuantity(input)));

    const preview = async () => {
        const version = ++previewVersion;
        controller?.abort();
        resetEquipmentPreview();
        if (end) end.min = start?.value && start.value > initialEndMinimum ? start.value : initialEndMinimum;
        if (!validateSchoolHours()) {
            setFeedback('Reservations must be scheduled between 08:00 and 17:00.', 'conflict');
            resetFacilityAvailability('unchecked', 'Availability not checked');
            setFacilityPickerFeedback('Choose a valid school-hours schedule. You can select facilities for a draft, but availability is not confirmed.');
            return;
        }
        if (!start?.value || !end?.value) {
            setFeedback('Choose a start and end time to check availability. You may save an incomplete draft.');
            resetFacilityAvailability('unchecked', 'Choose a schedule to check');
            setFacilityPickerFeedback('You can select facilities for an incomplete draft. Availability is not confirmed until a valid schedule is entered.');
            return;
        }
        if (end.value <= start.value) {
            setFeedback('End date and time must be after the start date and time. You may still save a draft.', 'conflict');
            resetFacilityAvailability('unchecked', 'Choose a valid schedule');
            setFacilityPickerFeedback('Enter an end time after the start time. You can still select facilities for a draft.');
            return;
        }

        resetFacilityAvailability('checking', 'Checking availability…');

        setFacilityPickerFeedback('Checking availability for this scheduleâ€¦');
        const params = new URLSearchParams({ kind: requestForm.dataset.kind, starts_at: start.value, ends_at: end.value });
        if (requestForm.dataset.requestId) params.set('request_id', requestForm.dataset.requestId);
        if (isReservationForm) {
            params.set('reservation_form', '1');
            selectedFacilityIds().forEach((id) => params.append('facility_resource_ids[]', id));
            facilityPickerInputs.forEach((input) => params.append('facility_preview_ids[]', input.value));
        } else {
            if (facility?.value) params.set('facility_resource_id', facility.value);
            additionalFacilities.filter((input) => input.checked).forEach((input) => params.append('additional_facility_resource_ids[]', input.value));
        }
        if (service?.value) params.set('service_resource_id', service.value);
        [...new Set(activeQuantityInputs().flatMap(equipmentMemberIds))]
            .forEach((id) => params.append('equipment_ids[]', String(id)));
        controller = new AbortController();
        setFeedback('Checking availability…');
        try {
            const response = await fetch(`${requestForm.dataset.availabilityUrl}?${params}`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('Availability preview could not be loaded.');
            const result = await response.json();
            if (version !== previewVersion) return;
            if (!result.valid) {
                resetFacilityAvailability('unknown', 'Availability not confirmed');
                const errorMessage = Object.values(result.errors || {}).join(' ') || 'Check the selected date and time.';
                setFeedback(errorMessage, 'conflict');
                setFacilityPickerFeedback(`${errorMessage} Availability is not confirmed; adjust the schedule and try again.`);
                return;
            }
            if (!result.complete) {
                resetFacilityAvailability('unchecked', 'Choose a schedule to check');
                setFeedback('Choose a start and end time to check availability.');
                setFacilityPickerFeedback('You can select facilities for an incomplete draft. Availability is not confirmed until a valid schedule is entered.');
                return;
            }
            let unavailableCount = 0;
            facilityPickerInputs.forEach((input) => {
                const availability = result.facility_options?.[input.value];
                if (!availability) {
                    setFacilityAvailability(input, 'unknown', 'Availability not confirmed');
                } else if (availability.available) {
                    setFacilityAvailability(input, 'available', 'Available for this schedule');
                } else {
                    unavailableCount += 1;
                    const reason = availability.conflicts?.map((conflict) => conflict.message).filter(Boolean).join(' ');
                    setFacilityAvailability(input, 'unavailable', reason ? `Unavailable: ${reason}` : 'Unavailable for this schedule');
                }
            });
            setFacilityPickerFeedback(unavailableCount
                ? `${unavailableCount} ${unavailableCount === 1 ? 'facility is' : 'facilities are'} unavailable and cannot be newly selected. You may remove an existing selection or choose another schedule.`
                : 'Availability checked. Facilities marked available can be selected.');
            const messages = [];
            let hasConflict = false;
            let needsSelection = false;
            const facilityResults = [result.facility, ...Object.values(result.additional_facilities || {})].filter(Boolean);
            const facilityConflict = facilityResults.find((entry) => !entry.available);
            const includesFacility = isReservationForm
                ? ['facility_only', 'both'].includes(selectedRequestType())
                : requestForm.dataset.kind === 'Facility';
            const includesEquipment = isReservationForm
                ? ['equipment_only', 'both'].includes(selectedRequestType())
                : requestForm.dataset.kind === 'Equipment';
            if (facilityConflict) {
                hasConflict = true;
                messages.push(facilityConflict.conflicts.map((conflict) => conflict.message).join(' ') || 'Select a different date or time.');
            } else if (includesFacility && facilityResults.length === 0) {
                needsSelection = true;
                messages.push('Choose a facility to check its availability.');
            }
            if (requestForm.dataset.kind === 'Service') {
                if (!service?.value) {
                    needsSelection = true;
                    messages.push('Choose a technical service to check its availability.');
                } else if (result.service && !result.service.available) {
                    hasConflict = true;
                    messages.push(result.service.conflicts.map((conflict) => conflict.message).join(' ') || 'The technical service is unavailable for this period.');
                }
            }
            if (includesEquipment && !activeQuantityInputs().some((input) => Number(input.value) > 0)) {
                needsSelection = true;
                messages.push('Choose equipment to check its availability.');
            }
            activeQuantityInputs().forEach((input) => {
                const stocks = equipmentMemberIds(input).map((id) => result.equipment?.[id]).filter(Boolean);
                if (!stocks.length) return;
                const row = input.closest('[data-equipment-row]');
                const requested = Number(input.value);
                const available = stocks.reduce((total, stock) => total + Number(stock.available || 0), 0);
                input.max = String(available);
                clampQuantity(input);
                if (requested > 0 && available === 0 && !stocks.some((stock) => stock.reservable)) {
                    hasConflict = true;
                    messages.push(stocks.find((stock) => stock.conflicts?.length)?.conflicts[0].message || 'Selected equipment is unavailable for this interval.');
                }
                if (requested > available && requested > 0) {
                    hasConflict = true;
                    messages.push(`${row?.dataset.resourceName || 'Selected equipment'} was limited to the ${available} currently available.`);
                }
            });
            const tone = hasConflict ? 'conflict' : (needsSelection ? 'neutral' : 'available');
            setFeedback(messages.join(' ') || 'Selected schedule is available. Availability is checked again when saving.', tone);
        } catch (error) {
            if (version === previewVersion && error.name !== 'AbortError') {
                resetFacilityAvailability('unknown', 'Availability could not be confirmed');
                setFeedback('Availability preview is unavailable. You may save a draft; availability will be checked again later.');
                setFacilityPickerFeedback('Availability check failed. Check your connection or adjust the schedule and try again. You may still select facilities for a draft; availability is not confirmed.');
            }
        }
    };
    const schedulePreview = () => { ++previewVersion; clearTimeout(timer); controller?.abort(); timer = setTimeout(preview, 300); };
    syncReservationFields();
    requestTypeInputs.forEach((input) => input.addEventListener('change', () => {
        syncReservationFields();
        syncFacilityInputAvailability();
        schedulePreview();
    }));
    facilityInputs.forEach((input) => input.addEventListener('change', () => {
        syncReservationFields();
        schedulePreview();
    }));
    [facility, ...additionalFacilities].forEach((input) => input?.addEventListener('change', schedulePreview));
    [start, end, facility, service, ...additionalFacilities].forEach((input) => input?.addEventListener('change', schedulePreview));
    [start, end].forEach((input) => input?.addEventListener('input', schedulePreview));
    [start, end].forEach((input) => input?.addEventListener('input', validateSchoolHours));
    quantityInputs.forEach((input) => input.addEventListener('change', schedulePreview));
    document.querySelector('[data-facility-picker-open]')?.addEventListener('click', () => {
        syncReservationFields();
        syncFacilityInputAvailability();
        schedulePreview();
    });
    requestForm.addEventListener('submit', (event) => {
        if (event.submitter?.value !== 'submit' || !['facility_only', 'both'].includes(selectedRequestType())) return;
        const selectedUnavailable = facilityPickerInputs.some((input) => input.checked
            && input.closest('[data-facility-picker-row]')?.querySelector('[data-facility-availability]')?.dataset.facilityAvailabilityState === 'unavailable');
        if (selectedUnavailable) {
            event.preventDefault();
            setFeedback('A selected facility is unavailable for this schedule. Choose a different facility or schedule.', 'conflict');
        }
    });
    if (start?.value || end?.value) schedulePreview();
}

document.querySelectorAll('[data-availability-picker-form][data-availability-month-url]').forEach((form) => {
    const fields = { start: form.querySelector('[name="starts_at"]'), end: form.querySelector('[name="ends_at"]') };
    const host = form.querySelector('[data-schedule-fields]');
    if (!host || !fields.start || !fields.end) return;
    const schedule = !form.hasAttribute('data-request-form');
    const availabilityFeedback = form.querySelector('[data-availability-feedback]');
    const resource = form.querySelector('[name="facility_resource_id"], [name="service_resource_id"], [name="resource_id"]');
    const additionalFacilities = [...form.querySelectorAll('[name="additional_facility_resource_ids[]"]')];
    const kind = form.querySelector('[name="kind"]');
    const quantities = [...document.querySelectorAll('[data-equipment-quantity]')];
    const campusParts = new Intl.DateTimeFormat('en-US', { timeZone: form.dataset.availabilityTimezone || 'Asia/Manila', year: 'numeric', month: '2-digit' }).formatToParts(new Date());
    const todayMonth = campusParts.find((part) => part.type === 'year').value + '-' + campusParts.find((part) => part.type === 'month').value;
    const monthNames = Array.from({ length: 12 }, (_, index) => new Intl.DateTimeFormat('en-US', { month: 'long' }).format(new Date(2024, index, 1)));
    const formatTime = (value) => {
        if (!/^\d{2}:\d{2}$/.test(value)) return 'Choose time';
        const parts = value.split(':').map(Number);
        return String(parts[0] % 12 || 12) + ':' + String(parts[1]).padStart(2, '0') + (parts[0] < 12 ? ' AM' : ' PM');
    };
    const formatDate = (value) => /^\d{4}-(0[1-9]|1[0-2])-\d{2}$/.test(value)
        ? new Intl.DateTimeFormat('en-US', { year: 'numeric', month: 'short', day: 'numeric', timeZone: 'UTC' }).format(new Date(value + 'T12:00:00Z'))
        : 'Choose date';
    const controls = {};
    let checkVersion = 0;
    let checkController;
    const setAvailabilityFeedback = (message, tone = 'neutral') => {
        if (!schedule || !availabilityFeedback) return;
        availabilityFeedback.textContent = message;
        availabilityFeedback.classList.toggle('is-available', tone === 'available');
        availabilityFeedback.classList.toggle('is-conflict', tone === 'conflict');
        availabilityFeedback.classList.toggle('is-neutral', tone === 'neutral');
        availabilityFeedback.dataset.availabilityState = tone;
    };
    const invalidate = () => { ++checkVersion; checkController?.abort(); };
    const button = (label, className) => {
        const element = document.createElement('button');
        element.type = 'button';
        element.className = className;
        element.textContent = label;
        return element;
    };
    const close = (control, restoreFocus = false) => {
        control.datePanel.hidden = true;
        control.timePanel.hidden = true;
        control.dateButton.setAttribute('aria-expanded', 'false');
        control.timeButton.setAttribute('aria-expanded', 'false');
        if (restoreFocus) control.lastTrigger?.focus();
    };
    const open = (control, panel, trigger) => {
        Object.values(controls).forEach((entry) => close(entry));
        panel.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        control.lastTrigger = trigger;
        panel.querySelector('button:not(:disabled), select, input')?.focus();
    };
    const sync = (control) => {
        control.dateButton.textContent = formatDate(control.date);
        control.timeButton.textContent = control.input.value.startsWith(control.date + 'T') ? formatTime(control.input.value.slice(11, 16)) : 'Choose time';
        control.timeButton.disabled = !control.date;
    };
    const refresh = async (mode) => {
        const control = controls[mode];
        const version = ++control.version;
        control.controller?.abort();
        control.controller = new AbortController();
        control.grid.replaceChildren();
        control.slots.replaceChildren();
        control.dateStatus.textContent = 'Checking availability...';
        control.timeStatus.textContent = control.date ? 'Checking available times...' : 'Choose a date first.';
        if (schedule && !resource?.value) {
            control.dateStatus.textContent = 'Choose an owned facility first.';
            control.timeStatus.textContent = 'Choose an owned facility first.';
            return;
        }
        const params = new URLSearchParams({ month: control.month, mode, kind: schedule ? kind?.value || '' : form.dataset.kind || '' });
        if (control.date.startsWith(control.month + '-')) params.set('date', control.date);
        if (fields.start.value) params.set('starts_at', fields.start.value);
        if (fields.end.value) params.set('ends_at', fields.end.value);
        if (resource?.value) params.set(schedule ? 'resource_id' : (form.dataset.kind === 'Service' ? 'service_resource_id' : 'facility_resource_id'), resource.value);
        if (!schedule) additionalFacilities.filter((input) => input.checked).forEach((input) => params.append('additional_facility_resource_ids[]', input.value));
        if (form.dataset.requestId) params.set('request_id', form.dataset.requestId);
        if (!schedule) quantities.forEach((input) => {
            const id = input.name.match(/^items\[(\d+)\]$/)?.[1];
            if (id && Number(input.value) > 0) params.set('items[' + id + ']', input.value);
        });
        try {
            const response = await fetch(form.dataset.availabilityMonthUrl + '?' + params, {
                headers: { Accept: 'application/json' }, credentials: 'same-origin', signal: control.controller.signal,
            });
            if (!response.ok) throw new Error('Month availability failed.');
            const result = await response.json();
            if (version !== control.version || control.month !== result.month) return;
            const parts = control.month.split('-').map(Number);
            control.year.value = String(parts[0]);
            control.monthSelect.value = String(parts[1]).padStart(2, '0');
            const offset = (new Date(Date.UTC(parts[0], parts[1] - 1, 1)).getUTCDay() + 6) % 7;
            for (let index = 0; index < offset; index++) {
                const spacer = document.createElement('span');
                spacer.setAttribute('aria-hidden', 'true');
                control.grid.append(spacer);
            }
            result.days.forEach((entry) => {
                const day = button(String(Number(entry.date.slice(-2))), 'sp-picker-day');
                day.disabled = !entry.available;
                day.classList.toggle('is-selected', entry.date === control.date);
                day.setAttribute('aria-label', formatDate(entry.date) + (entry.available ? '' : ', unavailable'));
                if (entry.date === control.date) day.setAttribute('aria-current', 'date');
                day.addEventListener('click', () => {
                    invalidate();
                    if (control.date !== entry.date) {
                        control.date = entry.date;
                        control.input.value = '';
                        control.input.dispatchEvent(new Event('change', { bubbles: true }));
                    } else {
                        refresh(mode);
                    }
                    sync(control);
                    close(control, true);
                });
                control.grid.append(day);
            });
            control.dateStatus.textContent = result.days.some((entry) => entry.available) ? '' : 'No available dates this month.';
            if (control.date.startsWith(result.month + '-')) {
                result.slots.forEach((entry) => {
                    const slot = button(formatTime(entry.time), 'sp-picker-slot');
                    slot.disabled = !entry.available;
                    if (!entry.available) {
                        slot.classList.add('is-unavailable');
                        slot.setAttribute('aria-label', formatTime(entry.time) + ', unavailable');
                    }
                    slot.addEventListener('click', () => choose(mode, entry.time));
                    control.slots.append(slot);
                });
                control.timeStatus.textContent = result.slots.some((entry) => entry.available)
                    ? 'Select a suggested time or enter any minute below.'
                    : 'No suggested times are available. Check another minute or select a different date.';
            } else control.timeStatus.textContent = 'Choose a date first.';
        } catch (error) {
            if (version === control.version && error.name !== 'AbortError') {
                control.dateStatus.textContent = 'Unable to check availability. Please try again.';
                control.timeStatus.textContent = 'Unable to check availability. Please try again.';
            }
        }
    };
    const refreshBoth = () => { refresh('start'); refresh('end'); };
    additionalFacilities.forEach((input) => input.addEventListener('change', refreshBoth));
    const choose = async (mode, time) => {
        const control = controls[mode];
        if (!control.date || !time) {
            control.timeStatus.textContent = 'Choose a date and time first.';
            setAvailabilityFeedback('Choose a date and time to check availability.');
            return;
        }
        if (schedule && !resource?.value) {
            control.timeStatus.textContent = 'Choose an owned facility first.';
            setAvailabilityFeedback('Choose a facility to check availability.');
            return;
        }
        const candidate = control.date + 'T' + time;
        const startsAt = mode === 'start' ? candidate : fields.start.value;
        const endsAt = mode === 'end' ? candidate : fields.end.value;
        if (mode === 'end' && !startsAt) {
            control.timeStatus.textContent = 'Choose a start date and time first.';
            setAvailabilityFeedback('Choose a start date and time first.');
            return;
        }
        if (mode === 'start' && endsAt && endsAt <= startsAt) {
            control.timeStatus.textContent = 'Clear the current end time before choosing a later start.';
            setAvailabilityFeedback('Clear the current end time before choosing a later start.', 'conflict');
            return;
        }
        const next = new Date(startsAt + ':00');
        next.setMinutes(next.getMinutes() + 1);
        const checkedEnd = endsAt || next.getFullYear() + '-' + String(next.getMonth() + 1).padStart(2, '0') + '-' + String(next.getDate()).padStart(2, '0') + 'T' + String(next.getHours()).padStart(2, '0') + ':' + String(next.getMinutes()).padStart(2, '0');
        invalidate();
        const version = checkVersion;
        checkController = new AbortController();
        const params = new URLSearchParams({ kind: schedule ? kind?.value || '' : form.dataset.kind || '', starts_at: startsAt, ends_at: checkedEnd });
        if (resource?.value) params.set(schedule ? 'resource_id' : (form.dataset.kind === 'Service' ? 'service_resource_id' : 'facility_resource_id'), resource.value);
        if (!schedule) additionalFacilities.filter((input) => input.checked).forEach((input) => params.append('additional_facility_resource_ids[]', input.value));
        if (form.dataset.requestId) params.set('request_id', form.dataset.requestId);
        if (!schedule) quantities.forEach((input) => {
            const id = input.name.match(/^items\[(\d+)\]$/)?.[1];
            if (id && Number(input.value) > 0) params.append('equipment_ids[]', id);
        });
        control.timeStatus.textContent = 'Checking this exact time...';
        setAvailabilityFeedback('Checking availability...');
        try {
            const response = await fetch(form.dataset.availabilityUrl + '?' + params, {
                headers: { Accept: 'application/json' }, credentials: 'same-origin', signal: checkController.signal,
            });
            if (!response.ok) throw new Error('Exact availability failed.');
            const result = await response.json();
            if (version !== checkVersion) return;
            const unavailableItems = quantities.some((input) => {
                const id = input.name.match(/^items\[(\d+)\]$/)?.[1];
                const stock = result.equipment?.[id];
                return Number(input.value) > 0 && (!stock?.reservable || Number(input.value) > stock.available);
            });
            const facilityResults = [result.facility, ...Object.values(result.additional_facilities || {})].filter(Boolean);
            const facilityConflict = facilityResults.find((entry) => !entry.available);
            if (!result.valid || !result.complete || facilityConflict
                || (form.dataset.kind === 'Service' && result.service?.available === false) || unavailableItems) {
                const message = Object.values(result.errors || {}).join(' ')
                    || facilityConflict?.conflicts?.[0]?.message
                    || result.service?.conflicts?.[0]?.message
                    || (unavailableItems ? 'Selected equipment quantity is unavailable for this interval.' : 'Select a different date or time.');
                control.timeStatus.textContent = message;
                setAvailabilityFeedback(message, 'conflict');
                return;
            }
            control.input.value = candidate;
            sync(control);
            control.timeStatus.textContent = 'Selected schedule is available. Availability is checked again when saving.';
            close(control, true);
            control.input.dispatchEvent(new Event('change', { bubbles: true }));
            setAvailabilityFeedback('Selected schedule is available. Availability is checked again when saving.', 'available');
        } catch (error) {
            if (version === checkVersion && error.name !== 'AbortError') {
                control.timeStatus.textContent = 'Unable to check availability. Please try again.';
                setAvailabilityFeedback('Unable to check availability. Please try again.');
            }
        }
    };
    for (const [mode, input] of Object.entries(fields)) {
        const label = mode === 'start' ? host.dataset.startLabel : host.dataset.endLabel;
        const savedDate = input.value.slice(0, 10);
        const control = {
            input,
            date: /^\d{4}-(0[1-9]|1[0-2])-\d{2}$/.test(savedDate) ? savedDate : '',
            month: /^\d{4}-(0[1-9]|1[0-2])$/.test(input.value.slice(0, 7)) ? input.value.slice(0, 7) : todayMonth,
            version: 0,
            controller: null,
        };
        const dateField = document.createElement('div');
        dateField.className = 'sp-schedule-field';
        const timeField = document.createElement('div');
        timeField.className = 'sp-schedule-field';
        const dateLabel = document.createElement('span');
        dateLabel.className = 'sp-form-field-label';
        dateLabel.textContent = label + ' Date';
        const timeLabel = dateLabel.cloneNode();
        timeLabel.textContent = label + ' Time';
        control.dateButton = button('', 'sp-picker-trigger');
        control.timeButton = button('', 'sp-picker-trigger');
        control.dateButton.setAttribute('aria-label', label + ' Date');
        control.timeButton.setAttribute('aria-label', label + ' Time');
        control.dateButton.setAttribute('aria-expanded', 'false');
        control.timeButton.setAttribute('aria-expanded', 'false');
        control.datePanel = document.createElement('div');
        control.datePanel.className = 'sp-picker-popover sp-date-popover';
        control.datePanel.hidden = true;
        control.timePanel = document.createElement('div');
        control.timePanel.className = 'sp-picker-popover sp-time-popover';
        control.timePanel.hidden = true;
        control.dateButton.setAttribute('aria-controls', 'sp-' + mode + '-date-' + (schedule ? 'schedule' : 'request'));
        control.timeButton.setAttribute('aria-controls', 'sp-' + mode + '-time-' + (schedule ? 'schedule' : 'request'));
        control.datePanel.id = control.dateButton.getAttribute('aria-controls');
        control.timePanel.id = control.timeButton.getAttribute('aria-controls');
        const nav = document.createElement('div');
        nav.className = 'sp-picker-nav';
        const previous = button('Previous', 'sp-picker-nav-button');
        previous.setAttribute('aria-label', 'Previous month for ' + label.toLowerCase() + ' date');
        const next = button('Next', 'sp-picker-nav-button');
        next.setAttribute('aria-label', 'Next month for ' + label.toLowerCase() + ' date');
        const month = document.createElement('select');
        month.setAttribute('aria-label', label + ' month');
        monthNames.forEach((name, index) => month.add(new Option(name, String(index + 1).padStart(2, '0'))));
        const year = document.createElement('input');
        year.type = 'number';
        year.min = '1';
        year.max = '9999';
        year.step = '1';
        year.setAttribute('aria-label', label + ' year');
        month.value = control.month.slice(5, 7);
        year.value = control.month.slice(0, 4);
        nav.append(previous, month, year, next);
        const weekdays = document.createElement('div');
        weekdays.className = 'sp-picker-weekdays';
        ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].forEach((name) => {
            const cell = document.createElement('span');
            cell.textContent = name;
            weekdays.append(cell);
        });
        const grid = document.createElement('div');
        grid.className = 'sp-picker-days';
        grid.setAttribute('role', 'group');
        grid.setAttribute('aria-label', label + ' dates');
        const legend = document.createElement('small');
        legend.className = 'sp-help';
        legend.textContent = 'Available dates can be selected. Unavailable dates are disabled.';
        const dateStatus = document.createElement('small');
        dateStatus.className = 'sp-help';
        dateStatus.setAttribute('role', 'status');
        control.datePanel.append(nav, weekdays, grid, legend, dateStatus);
        const slots = document.createElement('div');
        slots.className = 'sp-picker-times';
        slots.setAttribute('role', 'group');
        slots.setAttribute('aria-label', label + ' suggested times');
        const custom = document.createElement('div');
        custom.className = 'sp-picker-custom';
        const customLabel = document.createElement('strong');
        customLabel.textContent = 'Any minute';
        const hour = document.createElement('select');
        hour.setAttribute('aria-label', label + ' hour');
        for (let value = 1; value <= 12; value++) hour.add(new Option(String(value), String(value)));
        const minute = document.createElement('input');
        minute.type = 'number';
        minute.min = '0';
        minute.max = '59';
        minute.step = '1';
        minute.placeholder = '00';
        minute.setAttribute('aria-label', label + ' minute');
        const period = document.createElement('select');
        period.setAttribute('aria-label', label + ' AM or PM');
        period.add(new Option('AM', 'AM'));
        period.add(new Option('PM', 'PM'));
        const useCustom = button('Check time', 'sp-button sp-button-secondary');
        custom.append(customLabel, hour, minute, period, useCustom);
        const clear = button('Clear ' + label.toLowerCase() + ' time', 'sp-picker-clear');
        const timeStatus = document.createElement('small');
        timeStatus.className = 'sp-help';
        timeStatus.setAttribute('role', 'status');
        control.timePanel.append(slots, custom, clear, timeStatus);
        dateField.append(dateLabel, control.dateButton, control.datePanel);
        timeField.append(timeLabel, control.timeButton, control.timePanel);
        host.append(dateField, timeField);
        Object.assign(control, { monthSelect: month, year, grid, slots, dateStatus, timeStatus });
        controls[mode] = control;
        sync(control);
        const setMonth = (value) => { control.month = value; refresh(mode); };
        previous.addEventListener('click', () => {
            const parts = control.month.split('-').map(Number);
            setMonth((parts[1] === 1 ? parts[0] - 1 : parts[0]) + '-' + String(parts[1] === 1 ? 12 : parts[1] - 1).padStart(2, '0'));
        });
        next.addEventListener('click', () => {
            const parts = control.month.split('-').map(Number);
            setMonth((parts[1] === 12 ? parts[0] + 1 : parts[0]) + '-' + String(parts[1] === 12 ? 1 : parts[1] + 1).padStart(2, '0'));
        });
        const jump = () => {
            const value = String(Number(year.value)).padStart(4, '0') + '-' + month.value;
            if (/^\d{4}-(0[1-9]|1[0-2])$/.test(value) && Number(year.value) >= 1) setMonth(value);
        };
        month.addEventListener('change', jump);
        year.addEventListener('change', jump);
        control.dateButton.addEventListener('click', () => control.datePanel.hidden ? open(control, control.datePanel, control.dateButton) : close(control, true));
        control.timeButton.addEventListener('click', () => control.timePanel.hidden ? open(control, control.timePanel, control.timeButton) : close(control, true));
        useCustom.addEventListener('click', () => {
            const number = Number(minute.value);
            if (minute.value === '' || !Number.isInteger(number) || number < 0 || number > 59) {
                timeStatus.textContent = 'Enter a minute from 00 to 59.';
                return;
            }
            const twentyFourHour = Number(hour.value) % 12 + (period.value === 'PM' ? 12 : 0);
            choose(mode, String(twentyFourHour).padStart(2, '0') + ':' + String(number).padStart(2, '0'));
        });
        clear.addEventListener('click', () => {
            invalidate();
            input.value = '';
            timeStatus.textContent = label + ' time cleared.';
            sync(control);
            close(control, true);
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        [hour, minute, period].forEach((field) => field.addEventListener('input', invalidate));
    }
    form.addEventListener('change', (event) => {
        if (event.target.closest('[data-schedule-fields]')) return;
        invalidate();
        if (schedule) setAvailabilityFeedback('Choose a date and time to check availability.');
        refreshBoth();
    });
    quantities.forEach((input) => input.addEventListener('input', () => { invalidate(); refreshBoth(); }));
    document.addEventListener('pointerdown', (event) => {
        if (!host.contains(event.target)) Object.values(controls).forEach((control) => close(control));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') Object.values(controls).forEach((control) => {
            if (!control.datePanel.hidden || !control.timePanel.hidden) close(control, true);
        });
    });
    form.addEventListener('submit', (event) => {
        if (schedule && (!fields.start.value || !fields.end.value)) {
            event.preventDefault();
            setAvailabilityFeedback('Choose start and end dates and times.', 'conflict');
            controls[!fields.start.value ? 'start' : 'end'].dateButton.focus();
        }
    });
    refreshBoth();
});

document.querySelectorAll('[data-draft-delete-open]').forEach((button) => {
    const dialog = document.getElementById(button.dataset.dialogId);
    if (!(dialog instanceof HTMLDialogElement)) return;
    button.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-draft-delete-close]').forEach((closeButton) => {
        closeButton.addEventListener('click', () => dialog.close());
    });
});

document.querySelectorAll('[data-approval-dialog-open]').forEach((button) => {
    const dialog = document.querySelector(`[data-approval-dialog="${button.dataset.approvalDialogOpen}"]`);
    if (!(dialog instanceof HTMLDialogElement)) return;
    button.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-approval-dialog-close]').forEach((closeButton) => {
        closeButton.addEventListener('click', () => dialog.close());
    });
    if (dialog.dataset.autoOpen === 'true' && !dialog.open) dialog.showModal();
    dialog.querySelectorAll('form').forEach((form) => form.addEventListener('submit', (event) => {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }
        form.dataset.submitting = 'true';
        const submit = form.querySelector('button[type="submit"]');
        if (submit) submit.disabled = true;
    }));
});

document.querySelectorAll('[data-equipment-set-dialog-open]').forEach((button) => {
    const dialog = document.querySelector(`[data-equipment-set-dialog="${button.dataset.equipmentSetDialogOpen}"]`);
    if (!(dialog instanceof HTMLDialogElement)) return;
    button.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-equipment-set-dialog-close]').forEach((closeButton) => {
        closeButton.addEventListener('click', () => dialog.close());
    });
    if (dialog.dataset.autoOpen === 'true' && !dialog.open) dialog.showModal();
});

const calendar = document.querySelector('[data-calendar-grid]');
if (calendar) {
    const events = [...calendar.querySelectorAll('[data-calendar-event]')];
    const status = document.querySelector('[data-calendar-status]'); const resource = document.querySelector('[data-calendar-resource]');
    const syncEvents = () => events.forEach((event) => { event.hidden = Boolean(status?.value && event.dataset.status !== status.value) || Boolean(resource?.value && event.dataset.resource !== resource.value); });
    status?.addEventListener('change', syncEvents); resource?.addEventListener('change', syncEvents);
    document.querySelectorAll('[data-calendar-view]').forEach((button) => button.addEventListener('click', () => { document.querySelectorAll('[data-calendar-view]').forEach((item) => { item.classList.toggle('is-active', item === button); item.setAttribute('aria-selected', String(item === button)); }); calendar.dataset.view = button.dataset.calendarView; }));
    document.querySelector('[data-calendar-today]')?.addEventListener('click', () => document.querySelector('[data-calendar-days] button.is-selected')?.click());
}

document.querySelectorAll('[data-calendar-period-form]').forEach((form) => {
    const month = form.querySelector('[data-calendar-month]');
    const year = form.querySelector('[data-calendar-year]');
    const period = form.querySelector('[data-calendar-period-value]');
    if (!month || !year || !period) return;

    const submitPeriod = () => {
        period.value = `${year.value}-${month.value}`;
        form.requestSubmit();
    };

    month.addEventListener('change', submitPeriod);
    year.addEventListener('change', submitPeriod);
});
