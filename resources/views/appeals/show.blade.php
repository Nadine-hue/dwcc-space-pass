@php
    $latestAppeal = $request->appeals->sortByDesc('id')->first();
    $rejection = $request->approvals->where('decision', 'Rejected')->sortByDesc('id')->first();
    $resources = $request->type === 'Facility'
        ? collect([$request->facilityResource?->name])->merge($request->linkedChild?->items?->map(fn ($item) => $item->resource?->name) ?? collect())
        : $request->items->map(fn ($item) => $item->resource?->name);
    $reviewingOffice = $rejection?->actor?->office?->name ?? ($rejection?->role?->name ?? 'Not assigned');
    $canAppeal = $lifecycle->canAppeal(auth()->user(), $request);
    $canEndorse = $lifecycle->canEndorseAppeal(auth()->user(), $request);
    $canResolve = $lifecycle->canResolveAppeal(auth()->user(), $request);
@endphp
<x-layouts.app :title="'Appeal · '.$request->public_reference">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Appeal review</p><h2>{{ $request->public_reference }}</h2><p class="sp-lede">{{ $request->title }}</p></div><a class="sp-button sp-button-secondary" href="{{ route('appeals.index') }}">Back to appeals</a></div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    <section class="sp-card" aria-labelledby="appeal-request-heading">
        <div class="sp-card-heading"><h2 id="appeal-request-heading">Request Information</h2><x-status-badge>{{ $request->status }}</x-status-badge></div>
        <dl class="sp-details-list">
            <div><dt>Request reference</dt><dd>{{ $request->public_reference }}</dd></div>
            <div><dt>Requester</dt><dd>{{ $request->requester?->name }}</dd></div>
            <div><dt>Request type</dt><dd>{{ $request->type }}</dd></div>
            <div><dt>Facility classification</dt><dd>{{ $request->type === 'Facility' ? ($request->classification === 'NonAcademic' ? 'Non-Academic' : $request->classification) : 'Not applicable' }}</dd></div>
            <div><dt>Requested resources</dt><dd>{{ $resources->filter()->join(', ') ?: 'Not specified' }}</dd></div>
            <div><dt>Reviewing office or role</dt><dd>{{ $reviewingOffice }}</dd></div>
            <div><dt>Appeal submitted</dt><dd>{{ $latestAppeal?->submitted_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Not submitted' }}</dd></div>
            <div><dt>Workflow round</dt><dd>{{ $request->workflow_round }} · Revision {{ $request->revision_number }}</dd></div>
            <div><dt>Appeal status</dt><dd>{{ $latestAppeal?->status ?? 'Not appealed' }}</dd></div>
        </dl>
        <div class="sp-appeal-reasons"><div><h3>Original rejection reason</h3><p>{{ $request->rejection_reason ?: 'No reason recorded.' }}</p></div><div><h3>Requester’s appeal reason</h3><p>{{ $latestAppeal?->reason ?? 'No appeal has been submitted.' }}</p></div></div>
        @if($latestAppeal?->endorsements->isNotEmpty())
            <section class="sp-card" aria-labelledby="appeal-endorsements-heading">
                <div class="sp-card-heading"><h2 id="appeal-endorsements-heading">Supporting Endorsement Notes</h2></div>
                <ol>@foreach($latestAppeal->endorsements as $endorsement)
                    <li><strong>{{ $endorsement->actor?->name ?? ucfirst($endorsement->role_code) }} · {{ ucfirst($endorsement->role_code) }}</strong>
                        <time datetime="{{ $endorsement->endorsed_at?->toIso8601String() }}">{{ $endorsement->endorsed_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</time>
                        <p>{{ $endorsement->notes }}</p>
                    </li>
                @endforeach</ol>
            </section>
        @endif
        @if($request->appeals->count() > 1)
            <details class="sp-appeal-history"><summary>Earlier appeal decisions</summary>@foreach($request->appeals->sortByDesc('id')->skip(1) as $appeal)<p><strong>{{ $appeal->status }}</strong> · {{ $appeal->reason }}@if($appeal->resolution) · {{ $appeal->resolution }}@endif</p>@endforeach</details>
        @endif
        @if($latestAppeal?->resolved_at)<p class="sp-help"><strong>Latest resolution:</strong> {{ $latestAppeal->resolution }} · {{ $latestAppeal->reviewer?->name }} · {{ $latestAppeal->resolved_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</p>@endif
        @can('view', $request)<p><a href="{{ route('requests.show', $request) }}">View full request and approval history</a></p>@endcan
    </section>
    @if($canEndorse)
        <section class="sp-card" aria-labelledby="appeal-endorsement-heading">
            <div class="sp-card-heading"><h2 id="appeal-endorsement-heading">Add Supporting Endorsement Notes</h2></div>
            <p>Your notes will be sent to the next assigned endorser, then the appeal will return to the rejecting custodian.</p>
            <form class="sp-form" method="POST" action="{{ route('appeals.endorse', $request) }}">@csrf
                <input type="hidden" name="optimistic_version" value="{{ $request->optimistic_version }}">
                <label for="endorsement-reason">Supporting notes <span class="sp-required">At least 8 characters</span><textarea id="endorsement-reason" name="reason" minlength="8" maxlength="5000" required>{{ old('reason') }}</textarea></label>
                <label for="endorsement-password">Current password</label><input id="endorsement-password" name="password" type="password" required autocomplete="current-password">
                <label class="sp-check-field sp-appeal-confirm"><input type="checkbox" name="confirmation" value="1" required> I confirm these supporting notes.</label>
                <button class="sp-button sp-button-primary" type="submit">Record Endorsement Notes</button>
            </form>
        </section>
    @endif
    @if($canAppeal || $canResolve)
        <section class="sp-card" aria-labelledby="appeal-decision-heading">
            <div class="sp-card-heading"><h2 id="appeal-decision-heading">Appeal Decision</h2></div>
            <p>{{ $canResolve ? 'Choose whether to authorize a revision or leave this request rejected. This does not approve a reservation.' : 'An appeal asks the rejecting reviewer to consider authorizing a revision. It does not unlock editing.' }}</p>
            <div class="sp-inline-actions sp-appeal-actions">
                @if($canResolve)<button class="sp-button sp-button-danger-outline" type="button" data-approval-dialog-open="deny">Deny Appeal</button><button class="sp-button sp-button-primary" type="button" data-approval-dialog-open="authorize">Authorize Revision</button>@else<button class="sp-button sp-button-primary" type="button" data-approval-dialog-open="submit">Submit Appeal</button>@endif
            </div>
        </section>
        @foreach(($canResolve ? ['deny' => 'Deny Appeal', 'authorize' => 'Authorize Revision'] : ['submit' => 'Submit Appeal']) as $action => $label)
            <dialog class="sp-confirm-dialog sp-approval-dialog sp-appeal-dialog" data-approval-dialog="{{ $action }}" data-auto-open="{{ $errors->any() && old('appeal_decision') === $action ? 'true' : 'false' }}" aria-labelledby="appeal-dialog-{{ $action }}">
                <h3 id="appeal-dialog-{{ $action }}">{{ $label }}</h3>
                <p><strong>Request {{ $request->public_reference }}</strong> · {{ $action === 'authorize' ? 'The requester may revise and resubmit; the reservation is not approved.' : ($action === 'deny' ? 'The request will remain rejected.' : 'The rejecting reviewer will decide whether revision is permitted.') }}</p>
                @if($errors->any() && old('appeal_decision') === $action)
                    <div class="sp-alert sp-alert-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                <form class="sp-form" method="POST" action="{{ $action === 'submit' ? route('appeals.store', $request) : route('appeals.'.$action, $request) }}">@csrf
                    <input type="hidden" name="optimistic_version" value="{{ $request->optimistic_version }}"><input type="hidden" name="appeal_decision" value="{{ $action }}">
                    <label for="{{ $action }}-reason">Reason</label><textarea id="{{ $action }}-reason" name="reason" required minlength="8" maxlength="5000">{{ old('appeal_decision') === $action ? old('reason') : '' }}</textarea>
                    <label for="{{ $action }}-password">Current password</label><input id="{{ $action }}-password" name="password" type="password" required autocomplete="current-password">
                    <label class="sp-check-field sp-appeal-confirm"><input type="checkbox" name="confirmation" value="1" required> I confirm this {{ strtolower($label) }} decision.</label>
                    <div class="sp-inline-actions sp-appeal-actions"><button class="sp-button sp-button-secondary" type="button" data-approval-dialog-close>Cancel</button><button class="sp-button {{ $action === 'deny' ? 'sp-button-danger' : 'sp-button-primary' }}" type="submit">{{ $action === 'authorize' ? 'Confirm Authorization' : ($action === 'deny' ? 'Confirm Denial' : 'Submit Appeal') }}</button></div>
                </form>
            </dialog>
        @endforeach
    @endif
</x-layouts.app>
