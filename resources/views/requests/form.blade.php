@php
    $request = $request ?? null;
    $kind = $kind ?? 'Facility';
    $isEdit = $request?->exists ?? false;
    $isReservation = $kind === 'Reservation';
    $isFacility = $kind === 'Facility';
    $isEquipment = $kind === 'Equipment';
    $isService = $kind === 'Service';
    $facilities = $facilities ?? collect();
    $storedFacilityIds = $isEdit && $request->type === 'Facility'
        ? $request->selectedFacilities()->pluck('id')->all()
        : [];
    $selectedFacilityIds = collect(old('facility_resource_ids', $storedFacilityIds))
        ->map(fn ($id) => (int) $id)->all();
    $storedStart = old('starts_at', $request?->starts_at?->format('Y-m-d\\TH:i') ?? '');
    $storedEnd = old('ends_at', $request?->ends_at?->format('Y-m-d\\TH:i') ?? '');
    $startDate = old('start_date', substr((string) $storedStart, 0, 10));
    $minimumEndDateTime = ($startDate ?: now(config('reservations.timezone'))->toDateString()).'T00:00';
    $policyAcknowledgements = old('policy_acknowledgements', []);
    $policyAcknowledgements = is_array($policyAcknowledgements) ? $policyAcknowledgements : [];
    $equipment = $equipment ?? collect();
    $services = $services ?? collect();
    $linkedItems = $request?->type === 'Facility' ? ($request->linkedChild?->items ?? collect()) : collect();
    $storedItems = $request?->type === 'Facility' ? $linkedItems : ($request?->items ?? collect());
    $selectedItems = collect(old('items', $storedItems->mapWithKeys(fn ($item) => [$item->resource_id => $item->requested_quantity])->all()));
    $selectedEquipmentQuantities = $equipment->mapWithKeys(function ($item) use ($selectedItems) {
        $memberIds = $item->group_resource_ids ?? [(int) $item->id];
        $storedQuantity = collect($memberIds)->sum(fn ($id) => (int) $selectedItems->get($id, 0));

        return [$item->id => (int) old('equipment_groups.'.$item->id, $storedQuantity)];
    });
    $selectedEquipmentTypeCount = $selectedEquipmentQuantities->filter(fn ($quantity) => $quantity > 0)->count();
    $selectedEquipmentUnitCount = $selectedEquipmentQuantities->sum();
    $hasSelectedEquipment = $selectedItems->contains(fn ($quantity) => (int) $quantity > 0)
        || collect(old('equipment_groups', []))->contains(fn ($quantity) => (int) $quantity > 0);
    $defaultRequestType = match (true) {
        $selectedFacilityIds !== [] && $hasSelectedEquipment => 'both',
        $selectedFacilityIds !== [] => 'facility_only',
        default => 'equipment_only',
    };
    $requestType = old('request_type', $defaultRequestType);
    if (! in_array($requestType, ['facility_only', 'equipment_only', 'both'], true)) $requestType = $defaultRequestType;
    $requestHasFacilities = in_array($requestType, ['facility_only', 'both'], true);
    $requestHasEquipment = in_array($requestType, ['equipment_only', 'both'], true);
    $facilityMinimumDate = app(\App\Support\BusinessDayClock::class)
        ->after(now(config('reservations.timezone')), 4)->toDateString();
    $minimumStartDate = $isReservation && ! $requestHasFacilities
        ? now(config('reservations.timezone'))->toDateString()
        : $facilityMinimumDate;
    $previewKind = $requestHasFacilities ? 'Facility' : 'Equipment';
    $formAction = $action ?? ($isEdit && Route::has('requests.update') ? route('requests.update', $request) : match ($kind) {
        'Reservation' => route('requests.reservations.store'),
        'Facility' => route('requests.facilities.store'),
        'Service' => route('requests.services.store'),
        default => route('requests.equipment.store'),
    });
    $documentKinds = $isReservation || $isFacility
        ? ['loi' => 'LOI / Activity Proposal', 'floor_plan' => 'Floor plan']
        : ($isEquipment ? ['loi' => 'LOI / Activity Proposal'] : []);
    $savedDocuments = $isEdit && in_array($kind, ['Reservation', 'Facility', 'Equipment'], true) && ! $request->parent_request_id
        ? $request->documents()->with('currentVersion.attachments')->get()->keyBy('kind')
        : collect();
    $cancelUrl = $cancelUrl ?? (Route::has('requests.index') ? route('requests.index') : url()->previous());
@endphp

<x-layouts.app :title="$isReservation ? ($isEdit ? 'Edit Request' : 'New Request') : (($isEdit ? 'Edit ' : 'New ').$kind.' Request')">
    <div class="sp-content-heading">
        <div>
            <p class="sp-eyebrow">Request workspace</p>
            <h2>{{ $isReservation ? ($isEdit ? 'Edit Request' : 'New Request') : ($isEdit ? 'Edit '.strtolower($kind).' request' : 'Create a '.strtolower($kind).' request') }}</h2>
            <p class="sp-lede">@if($isEdit && $request->status !== 'Draft')You can save eligible changes as a revised draft or resubmit for a fresh approval round. Earlier decisions remain in history.@else Provide the activity details the reviewing office needs. You can save a draft and return before submitting.@endif</p>
        </div>
        <a class="sp-button sp-button-secondary" href="{{ $cancelUrl }}">Back to requests</a>
    </div>

    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><strong>Check the request details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="sp-request-layout">
        <main>
            <section class="sp-card sp-request-card">
                <div class="sp-request-notice"><span class="sp-request-notice-icon" aria-hidden="true">i</span><div><strong>Before you submit</strong>
                    <p>
                        @if($isReservation)
                            Choose Facility Only, Equipment Only, or Facility with Equipment. Facility selections require an LOI / activity proposal.
                        @elseif($isFacility)
                            Facility requests need an LOI / activity proposal.
                        @elseif($isEquipment)
                            Select equipment and quantities for your request.
                        @else
                            Select a technical service and its scheduled time.
                        @endif
                        @if($isEdit && $request->status !== 'Draft')
                            Saving a revised draft releases its unissued reservation hold. Resubmission rechecks availability and starts a fresh approval round; earlier evidence remains in history.
                        @else
                            A saved draft does not reserve a resource; submission starts approval review and holds the selected resources.
                        @endif
                    </p>
                </div></div>
                <div class="sp-card-heading"><div><h2>{{ $isReservation ? 'New Request' : ($isFacility ? ($facilityFormTitle ?? 'Facility request') : $kind.' request') }}</h2><p>Fields marked <span class="sp-required">*</span> are needed for submission.</p></div></div>
                <form id="request-draft-form" method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="sp-form sp-form-grid" data-request-form data-availability-picker-form data-kind="{{ $isReservation ? $previewKind : $kind }}" @if($isReservation) data-reservation-form data-current-date="{{ now(config('reservations.timezone'))->toDateString() }}" data-facility-minimum-date="{{ $facilityMinimumDate }}" @endif data-availability-url="{{ route('requests.availability.preview') }}" data-availability-month-url="{{ route('requests.availability.month') }}" data-availability-timezone="{{ config('reservations.timezone') }}" @if($isEdit) data-request-id="{{ $request->id }}" @endif>
                    @csrf
                    @if($isEdit && Route::has('requests.update'))
                         @method('PATCH')
                    @endif
                    <input type="hidden" name="submission_key" value="{{ old('submission_key', (string) \Illuminate\Support\Str::uuid()) }}">
                    @if($isEdit)<input type="hidden" name="optimistic_version" value="{{ old('optimistic_version', $request->optimistic_version) }}">@endif
                    @if($isReservation)<input type="hidden" name="reservation_form" value="1">@else<input type="hidden" name="type" value="{{ $kind }}">@endif
                    <div class="sp-form-full sp-request-identity"><div><span>Requester</span><strong>{{ $requester?->name ?? auth()->user()?->name ?? 'Current authenticated user' }}</strong></div><div><span>School</span><strong>{{ $department?->name ?? auth()->user()?->department?->name ?? 'Assigned school' }}</strong></div><div><span>Status</span><strong>{{ $request?->status ?? 'Draft' }}</strong></div></div>
                    @if($isEquipment)
                        <input type="hidden" name="items_present" value="1">
                        <div class="sp-form-full sp-picker-summary" data-picker-summary>
                            <div><strong>Requested equipment</strong><p data-picker-count>{{ $selectedEquipmentTypeCount }} types · {{ $selectedEquipmentUnitCount }} units selected</p></div>
                            <button type="button" class="sp-button sp-button-secondary" data-picker-open>Choose equipment</button>
                        </div>
                    @endif
                    <label class="sp-form-full">Request Title <span class="sp-required">*</span><input name="title" value="{{ old('title', $request?->title) }}" maxlength="255" placeholder="e.g. Student Leadership Forum" required></label>
                    @error('title')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @if($isEquipment || $isReservation)
                        <label class="sp-form-full" @if($isReservation) data-reservation-purpose @if(! $requestHasEquipment) hidden @endif @endif>
                            Objective / purpose
                            @if($isEquipment)<span class="sp-required">*</span>@else<span class="sp-required" data-reservation-required-mark @if(! $requestHasEquipment) hidden @endif>*</span>@endif
                            <textarea name="purpose" rows="3" maxlength="10000" placeholder="Describe the purpose of this request." @if($isEquipment || ($isReservation && $requestHasEquipment)) required @endif>{{ old('purpose', $request?->purpose) }}</textarea>
                        </label>
                        @error('purpose')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @endif
                    @if($isReservation)
                        <div class="sp-form-full sp-schedule-fields">
                            <label>Start Date &amp; Time <span class="sp-required">*</span><input type="datetime-local" name="starts_at" value="{{ $storedStart }}" min="{{ $minimumStartDate }}T08:00" data-school-hours required></label>
                            <label>End Date &amp; Time <span class="sp-required">*</span><input type="datetime-local" name="ends_at" value="{{ $storedEnd }}" min="{{ $minimumEndDateTime }}" data-school-hours required></label>
                        </div>
                        @error('starts_at')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                        @error('ends_at')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                        <p class="sp-form-full sp-help">School hours: 08:00–17:00 (24-hour time, {{ config('reservations.timezone') }}). {{ config('reservations.guidance.facility') }}</p>
                        <label class="sp-form-full sp-check-field"><input type="checkbox" name="hide_event_details" value="1" @checked(old('hide_event_details', $request?->hide_event_details))> Hide event details from general calendar viewers</label>
                        <p class="sp-form-full sp-help sp-availability-feedback" data-availability-feedback role="status" aria-live="polite">Choose a start and end time to check availability. You may save an incomplete draft.</p>
                        <fieldset class="sp-form-full sp-request-type">
                            <legend>Request type <span class="sp-required">*</span></legend>
                            <div class="sp-request-type-options">
                                <label><input type="radio" name="request_type" value="facility_only" required @checked($requestType === 'facility_only')><span>Facility Only</span></label>
                                <label><input type="radio" name="request_type" value="equipment_only" required @checked($requestType === 'equipment_only')><span>Equipment Only</span></label>
                                <label><input type="radio" name="request_type" value="both" required @checked($requestType === 'both')><span>Facility with Equipment</span></label>
                            </div>
                        </fieldset>
                        @error('request_type')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @endif
                    @if($isReservation || $isFacility)
                        <label data-reservation-classification @if($isReservation && ! $requestHasFacilities) hidden @endif>Classification <span class="sp-required" data-reservation-required-mark @if($isReservation && ! $requestHasFacilities) hidden @endif>*</span><select name="classification" @if(! $isReservation || $requestHasFacilities) required @endif @if($isReservation && ! $requestHasFacilities) disabled @endif><option value="">Select classification</option>@foreach(($classifications ?? ['Academic', 'NonAcademic']) as $classification)<option value="{{ $classification }}" @selected(old('classification', $request?->classification) === $classification)>{{ $classification }}</option>@endforeach</select></label>
                        @error('classification')<p class="sp-form-error">{{ $message }}</p>@enderror
                    @endif
                    @if($isReservation)
                        <fieldset class="sp-form-full sp-facility-selection" data-reservation-facilities @if(! $requestHasFacilities) hidden disabled @endif>
                            <legend class="sr-only">Facilities</legend>
                            <div class="sp-picker-summary" data-facility-picker-summary>
                                <div><strong>Choose Facilities</strong><p data-facility-picker-count>{{ count($selectedFacilityIds) }} facilities selected</p></div>
                                <button type="button" class="sp-button sp-button-secondary" data-facility-picker-open>Choose facilities</button>
                            </div>
                        </fieldset>
                        @error('facility_resource_ids')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                        @foreach($errors->get('facility_resource_ids.*') as $facilityErrors)
                            @foreach($facilityErrors as $message)<p class="sp-form-full sp-form-error">{{ $message }}</p>@endforeach
                        @endforeach
                    @elseif($isFacility)
                        <label class="sp-form-full">Primary facility <select name="facility_resource_id" required><option value="">Select a primary facility</option>@forelse($facilities as $facility)<option value="{{ $facility->id }}" @selected((string) old('facility_resource_id', $request?->facility_resource_id) === (string) $facility->id)>{{ $facility->name }}{{ $facility->capacity ? ' · '.$facility->capacity.' seats' : '' }}</option>@empty<option value="">No facilities are available</option>@endforelse</select></label>
                    @elseif($isService)
                        <label>Technical service <span class="sp-required">Required</span><select name="service_resource_id" required><option value="">Select a technical service</option>@forelse($services as $service)<option value="{{ $service->id }}" @selected((string) old('service_resource_id', $request?->service_resource_id) === (string) $service->id)>{{ $service->name }}{{ $service->office?->name ? ' · '.$service->office->name : '' }}</option>@empty<option value="">No services are available</option>@endforelse</select></label>
                    @endif
                    @unless($isReservation)
                        <div class="sp-form-full sp-schedule-fields">
                            <label>Start Date &amp; Time <span class="sp-required">*</span><input type="datetime-local" name="starts_at" value="{{ $storedStart }}" min="{{ $minimumStartDate }}T00:00" required></label>
                            <label>End Date &amp; Time <span class="sp-required">*</span><input type="datetime-local" name="ends_at" value="{{ $storedEnd }}" min="{{ $minimumEndDateTime }}" required></label>
                        </div>
                        @error('starts_at')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                        @error('ends_at')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                        <p class="sp-form-full sp-help">School hours: 08:00–17:00 (24-hour time, {{ config('reservations.timezone') }}).@if($isFacility) {{ config('reservations.guidance.facility') }}@endif</p>
                        <p class="sp-form-full sp-help sp-availability-feedback" data-availability-feedback role="status" aria-live="polite">Choose a start and end time to check availability. You may save an incomplete draft.</p>
                    @endunless
                    @if($documentKinds)
                        <section class="sp-form-full sp-supporting-panel" aria-labelledby="supporting-documents-title">
                            <div class="sp-supporting-panel-heading"><h3 id="supporting-documents-title">Supporting documents</h3><span class="sp-document-limit">PDF only · Max. 50 MB per file</span></div>
                            <div class="sp-supporting-grid">
                                @foreach($documentKinds as $documentKind => $documentLabel)
                                    @php($savedDocument = $savedDocuments->get($documentKind))
                                    @php($savedAttachment = $savedDocument?->currentVersion?->attachments?->first())
                                    <div class="sp-document-field" data-document-field @if($isReservation && $documentKind === 'loi') data-reservation-loi-field @if(! $requestHasFacilities) hidden @endif @elseif($isReservation && $documentKind === 'floor_plan') data-reservation-floor-plan @if(! $requestHasFacilities) hidden @endif @endif>
                                        <label class="sp-document-label" for="upload-{{ $documentKind }}">
                                            <span class="sp-document-label-title">{{ $documentLabel }} @if($documentKind === 'loi' && $isFacility)<span class="sp-required">*</span>@elseif($documentKind === 'loi' && $isReservation)<span class="sp-required" data-reservation-loi-mark @if(! $requestHasFacilities) hidden @endif>*</span><span class="sp-document-optional" data-loi-optional-help @if($requestHasFacilities) hidden @endif>Optional</span>@elseif($documentKind === 'loi' && $isEquipment)<span class="sp-document-optional">Optional</span>@elseif($documentKind === 'floor_plan')<span class="sp-document-optional">Optional</span>@endif</span>
                                        </label>
                                        @if($savedAttachment)
                                            <div class="sp-saved-document"><strong>Saved: {{ $savedAttachment->original_name }}</strong>
                                                <span>{{ strtoupper(pathinfo($savedAttachment->original_name, PATHINFO_EXTENSION)) }} - {{ number_format($savedAttachment->byte_size / 1024, 1) }} KiB - Version {{ $savedDocument->currentVersion->version_number }}</span>
                                                <div class="sp-saved-document-actions"><a class="sp-button sp-button-secondary" href="{{ route('requests.documents.view', [$request, $savedDocument]) }}" target="_blank" rel="noopener">View</a><a class="sp-button sp-button-secondary" href="{{ route('requests.documents.download', [$request, $savedDocument]) }}">Download</a></div>
                                                <label class="sp-check-field"><input type="checkbox" name="remove_documents[]" value="{{ $savedDocument->id }}"> Remove saved file from this draft</label>
                                            </div>
                                        @endif
                                        <div class="sp-file-control">
                                            <label class="sp-file-button" for="upload-{{ $documentKind }}">
                                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m0 0L7.5 7.5M12 3l4.5 4.5"/><path d="M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5"/></svg>
                                                <span class="sp-file-action">{{ $savedAttachment ? 'Choose replacement PDF' : 'Choose PDF file' }}</span>
                                                <span class="sp-file-names" data-document-file-names aria-live="polite">No new file selected.</span>
                                            </label>
                                            <input class="sp-file-input" id="upload-{{ $documentKind }}" type="file" name="{{ $documentKind }}" accept=".pdf,application/pdf" data-saved-name="{{ $savedAttachment?->original_name }}" data-document-file @if($isReservation && $documentKind === 'loi') data-reservation-loi @endif @if($documentKind === 'loi' && ($isFacility || ($isReservation && $requestHasFacilities)) && ! $savedAttachment) required @endif @if($isReservation && ! $requestHasFacilities) disabled @endif>
                                        </div>
                                        @error($documentKind)<span class="sp-form-error">{{ $message }}</span>@enderror
                                    </div>
                                @endforeach
                                <div class="sp-document-field sp-document-field-additional" data-document-field>
                                    <label class="sp-document-label" for="upload-supporting-documents">
                                        <span class="sp-document-label-title">Additional supporting documents <span class="sp-document-optional">Optional</span></span>
                                    </label>
                                    <p class="sp-document-help">Multiple files allowed.</p>
                                    <div class="sp-file-control">
                                        <label class="sp-file-button" for="upload-supporting-documents">
                                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m0 0L7.5 7.5M12 3l4.5 4.5"/><path d="M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5"/></svg>
                                            <span class="sp-file-action">Choose PDF files</span>
                                            <span class="sp-file-names" data-document-file-names aria-live="polite">No files selected.</span>
                                        </label>
                                        <input class="sp-file-input" id="upload-supporting-documents" type="file" name="supporting_documents[]" accept=".pdf,application/pdf" multiple data-document-file>
                                    </div>
                                    @error('supporting_documents')<span class="sp-form-error">{{ $message }}</span>@enderror
                                    @error('supporting_documents.*')<span class="sp-form-error">{{ $message }}</span>@enderror
                                    @if($savedDocuments->filter(fn ($document, $documentKind) => str_starts_with((string) $documentKind, 'supporting_'))->isNotEmpty())
                                        <div class="sp-saved-document"><strong>Previously submitted supporting documents</strong>
                                            @foreach($savedDocuments->filter(fn ($document, $documentKind) => str_starts_with((string) $documentKind, 'supporting_')) as $savedSupporting)
                                                @php($savedSupportingAttachment = $savedSupporting->currentVersion?->attachments?->first())
                                                @if($savedSupportingAttachment)<span>{{ $savedSupportingAttachment->original_name }} - Version {{ $savedSupporting->currentVersion->version_number }}</span>@endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </section>
                    @endif
                    @unless($isReservation)
                        <label class="sp-form-full sp-check-field"><input type="checkbox" name="hide_event_details" value="1" @checked(old('hide_event_details', $request?->hide_event_details))> Hide event details from general calendar viewers</label>
                    @endunless
                    @error('service_resource_id')<p class="sp-form-error">{{ $message }}</p>@enderror
                    @if($isFacility || $isReservation)
                        <input type="hidden" name="items_present" value="1">
                        <div class="sp-form-full sp-picker-summary" data-picker-summary @if($isReservation) data-reservation-equipment @if(! $requestHasEquipment) hidden @endif @endif>
                            <div><strong>Choose Equipment</strong><p data-picker-count>{{ $selectedEquipmentTypeCount }} types · {{ $selectedEquipmentUnitCount }} units selected</p></div>
                            <button type="button" class="sp-button sp-button-secondary" data-picker-open>Choose equipment</button>
                        </div>
                    @endif
                    @error('items')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @error('equipment_groups')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @error('facility_resource_id')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @error('request')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @error('reservation')<p class="sp-form-full sp-form-error">{{ $message }}</p>@enderror
                    @if($isFacility || $isEquipment || $isReservation)
                        <fieldset class="sp-form-full sp-policy-checklist">
                            <legend>Review and acknowledge before submission</legend>
                            <label class="sp-check-field"><input type="checkbox" name="policy_acknowledgements[]" value="advance_planning" required @checked(in_array('advance_planning', $policyAcknowledgements, true))><span><strong>Advance planning.</strong> Submit requests at least four business days ahead.</span></label>
                            <label class="sp-check-field" @if($isReservation) data-reservation-ack="facility" @if(! $requestHasFacilities) hidden @endif @endif><input type="checkbox" name="policy_acknowledgements[]" value="letter_of_intent" required @checked(in_array('letter_of_intent', $policyAcknowledgements, true)) @if($isReservation && ! $requestHasFacilities) disabled @endif><span><strong>Letter of Intent.</strong> Ensure your approved Letter of Intent (LOI) is properly completed and attached.</span></label>
                            <label class="sp-check-field" @if($isReservation) data-reservation-ack="equipment" @if(! $requestHasEquipment) hidden @endif @endif><input type="checkbox" name="policy_acknowledgements[]" value="equipment_custody" required @checked(in_array('equipment_custody', $policyAcknowledgements, true)) @if($isReservation && ! $requestHasEquipment) disabled @endif><span><strong>No take-home equipment.</strong> Equipment cannot be taken off-campus unless personally discussed and endorsed by authorized personnel.</span></label>
                            <label class="sp-check-field"><input type="checkbox" name="policy_acknowledgements[]" value="accountability" required @checked(in_array('accountability', $policyAcknowledgements, true))><span><strong>Accountability and strikes.</strong> No-notice cancellations, unresponded change/appeal windows (5 business days plus a grace warning), or unattended bookings incur strikes (3 strikes = suspension). Damaged or lost items trigger <strong>Ongoing Due Process</strong>, blocking new bookings until cleared.</span></label>
                            <label class="sp-check-field" @if($isReservation) data-reservation-ack="equipment" @if(! $requestHasEquipment) hidden @endif @endif><input type="checkbox" name="policy_acknowledgements[]" value="return_reminder" required @checked(in_array('return_reminder', $policyAcknowledgements, true)) @if($isReservation && ! $requestHasEquipment) disabled @endif><span><strong>Equipment return deadline.</strong> Equipment must be returned within the approved end date and time.</span></label>
                        </fieldset>
                    @endif
                    <div class="sp-form-full sp-request-actions"><a class="sp-button sp-button-secondary" href="{{ $cancelUrl }}">Cancel</a><button class="sp-button sp-button-secondary" type="submit" name="intent" value="draft" formnovalidate data-save-draft>{{ $isEdit ? ($request->status !== 'Draft' ? 'Update revised draft' : 'Update draft') : 'Save draft' }}</button><button class="sp-button sp-button-primary" type="button" data-review-request>Review and Submit</button></div>
                    <noscript><button class="sp-button sp-button-primary" type="submit" name="intent" value="submit">Submit request</button></noscript>
                </form>
                <dialog class="sp-confirm-dialog sp-request-review-dialog" data-request-review aria-labelledby="request-review-title">
                    <p class="sp-eyebrow">Request review</p>
                    <h3 id="request-review-title">Review {{ strtolower($kind) }} request</h3>
                    <p>Confirm these details before submission. The server will check availability and required fields again.</p>
                    <dl class="sp-details-list" data-request-review-details></dl>
                    <div data-request-review-equipment></div>
                    <div class="sp-inline-actions"><button class="sp-button sp-button-secondary" type="button" data-request-review-back>Back to edit</button><button class="sp-button sp-button-primary" type="submit" form="request-draft-form" name="intent" value="submit" data-submit-request>{{ $isEdit && $request->status !== 'Draft' ? 'Resubmit request' : 'Submit request' }}</button></div>
                </dialog>
            </section>
        </main>
        <aside class="sp-request-aside"><section class="sp-card"><div class="sp-card-heading"><div><h2>Request progress</h2><p>Complete the details, then review the documents before submission.</p></div></div><ol class="sp-progress-list"><li class="is-current"><span>1</span><div><strong>Request details</strong><small>Activity, resource and schedule</small></div></li><li><span>2</span><div><strong>Review documents</strong><small>Confirm the information provided</small></div></li><li><span>3</span><div><strong>Approval review</strong><small>Assigned offices review after submission</small></div></li></ol></section>
            <section class="sp-card sp-document-guidelines" aria-labelledby="required-documents-guidelines-title">
                <div class="sp-card-heading"><div><h2 id="required-documents-guidelines-title">Required Documents Guidelines</h2><p>Before uploading your supporting documents, ensure the following:</p></div></div>
                <ul class="sp-document-guidelines-list">
                    <li><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10.2 3.4 3.4 7.6-7.4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>All documents must be properly completed and signed before uploading.</span></li>
                    <li><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10.2 3.4 3.4 7.6-7.4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Ensure all required signatures and approvals are present.</span></li>
                    <li><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10.2 3.4 3.4 7.6-7.4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Documents must be clear, readable, and complete.</span></li>
                    <li><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10.2 3.4 3.4 7.6-7.4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Follow the prescribed file naming convention.</span></li>
                    <li><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10.2 3.4 3.4 7.6-7.4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Upload PDF files only, with a maximum of 50 MB per document.</span></li>
                </ul>
                <div class="sp-document-filename-guide">
                    <strong>File Naming Convention</strong>
                    <code>DocumentType_School_ActivityName.pdf</code>
                    <div class="sp-document-filename-examples" aria-label="Filename examples">
                        <code>LOI_IT_Seminar.pdf</code><code>FloorPlan_IT_Seminar.pdf</code><code>ActivityProposal_IT_Seminar.pdf</code><code>SupportingDocument_IT_Seminar.pdf</code>
                    </div>
                </div>
            </section>
            @if($isFacility || $isReservation)
                <section class="sp-card sp-office-equipment-note"><p>Selected facilities and equipment may be managed by different offices. Each involved managing office reviews its assigned resources.</p></section>
            @endif
        </aside>
    </div>

    @if($isEquipment || $isFacility || $isReservation)
        @include('requests.partials.equipment-picker', ['equipment' => $equipment, 'selectedItems' => $selectedItems, 'title' => 'Choose equipment', 'disableEquipment' => $isReservation && ! $requestHasEquipment])
    @endif
    @if($isReservation)
        @include('requests.partials.facility-picker', ['facilities' => $facilities, 'selectedFacilityIds' => $selectedFacilityIds, 'disableFacilities' => ! $requestHasFacilities])
    @endif
</x-layouts.app>
