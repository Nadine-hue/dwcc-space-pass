@php
    $continueKey = (string) \Illuminate\Support\Str::uuid();
    $cancelKey = (string) \Illuminate\Support\Str::uuid();
    $rejectedItems = $cycle->itemDecisions->where('decision', 'Rejected');
    $rejectedIds = $rejectedItems->pluck('request_item_id');
    $itemRequest = $request->type === 'Equipment' ? $request : $request->linkedChild;
    $standalone = $request->type === 'Equipment';
    $remainingItems = $itemRequest?->items?->where('fulfillment_status', 'Active')->reject(fn ($item) => $rejectedIds->contains($item->id)) ?? collect();
    $failedDecision = old('decision_context');
@endphp
<x-layouts.app :title="'Requester decision '.$request->public_reference">
    @vite(['resources/css/requester-decision.css', 'resources/js/requester-decision.js'])
    <div class="sp-content-heading">
        <div><p class="sp-eyebrow">Action Required</p><h2>{{ $request->public_reference }}</h2><p class="sp-lede">An owning office rejected some linked equipment. Choose how to proceed with this reservation.</p></div>
        <a class="sp-button sp-button-secondary" href="{{ route('requests.show', $request) }}">Back to Request</a>
    </div>
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><strong>Decision could not be saved.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="sp-card sp-request-card sp-requester-decision" aria-labelledby="decision-heading">
        <div class="sp-card-heading"><div><h2 id="decision-heading">Continue or cancel your reservation</h2><p>{{ $standalone ? 'Approved offices and pending offices are retained while you decide. You may remove pending equipment, but this action cannot add equipment or change the schedule.' : 'The facility and remaining eligible equipment are retained while you decide. This decision cannot add equipment or change the schedule.' }}</p></div></div>
        <section aria-labelledby="rejected-heading"><h3 id="rejected-heading">Rejected equipment</h3>
            <div class="sp-notification-rejections"><div class="sp-notification-rejection-list">
                @foreach($rejectedItems as $decision)<div><div><strong>{{ $decision->item?->resource?->name ?? 'Equipment unavailable' }}</strong><span>{{ $decision->item?->resource?->office?->name ?? 'Owning office unavailable' }}</span></div><strong>Quantity {{ $decision->item?->requested_quantity ?? '—' }}</strong><p><span>Rejection reason</span>{{ $decision->reason ?: 'No reason recorded.' }}</p></div>@endforeach
            </div></div>
        </section>
        @if($remainingItems->isNotEmpty())
            <section aria-labelledby="remaining-heading"><h3 id="remaining-heading">Remaining eligible equipment</h3><ul class="sp-requester-remaining-list">@foreach($remainingItems as $item)<li><strong>{{ $item->resource?->name ?? 'Equipment unavailable' }}</strong><span>Quantity {{ $item->requested_quantity }} · {{ $item->resource?->office?->name ?? 'Owning office unavailable' }}</span></li>@endforeach</ul></section>
        @endif
        @if($standalone && $remainingItems->isNotEmpty())<div class="sp-requester-remaining-list"><strong>Pending office equipment removal</strong>@foreach($remainingItems as $item)<label><input type="checkbox" name="remove_item_ids[]" value="{{ $item->id }}" form="continue-requester-decision"> Remove {{ $item->resource?->name ?? 'equipment' }} from {{ $item->resource?->office?->name ?? 'the pending office' }}</label>@endforeach</div>@endif
        <div class="sp-requester-decision-actions">
            <div class="sp-requester-choice"><div><h3>Continue Reservation</h3><p>{{ $standalone ? 'Keep waiting for pending offices or remove selected pending equipment and begin a fresh approval round.' : 'Exclude rejected equipment and begin a fresh approval round for the revised request.' }}</p></div><button type="button" class="sp-button sp-button-primary" data-requester-decision-open="continue" aria-haspopup="dialog">Continue Reservation</button></div>
            @if($request->status === 'Awaiting Requester Decision')<div class="sp-requester-choice sp-requester-choice-cancel"><div><h3>Cancel Reservation</h3><p>Cancel the entire facility and linked equipment reservation.</p></div><button type="button" class="sp-button sp-button-danger" data-requester-decision-open="cancel" aria-haspopup="dialog">Cancel Reservation</button></div>@endif
        </div>
    </section>
    @foreach(['continue' => ['Confirm Continuation', 'Rejected equipment will be excluded from the revised request. A fresh approval round will begin; prior versions and decisions remain in history.', 'I confirm continuing without the rejected equipment.', 'sp-button-primary'], 'cancel' => ['Confirm Cancellation', 'The entire facility and linked equipment reservation will be cancelled. This action cannot be undone.', 'I confirm cancelling the entire reservation.', 'sp-button-danger']] as $action => [$heading, $explanation, $confirmation, $buttonStyle])
        <dialog class="sp-confirm-dialog sp-requester-confirm-dialog" data-requester-decision-dialog="{{ $action }}" aria-labelledby="{{ $action }}-dialog-title"
        @if($failedDecision === $action && $errors->any())
             data-reopen-on-error
        @endif
        >
            <h3 id="{{ $action }}-dialog-title">{{ $heading }}</h3><p>{{ $explanation }}</p>
            <form id="{{ $action === 'continue' ? 'continue-requester-decision' : 'cancel-requester-decision' }}" method="POST" action="{{ route('requester-decisions.resolve', [$request, $action]) }}" class="sp-requester-confirm-form">
                @csrf
                <input type="hidden" name="optimistic_version" value="{{ $request->optimistic_version }}"><input type="hidden" name="idempotency_key" value="{{ $action === 'continue' ? $continueKey : $cancelKey }}"><input type="hidden" name="decision_context" value="{{ $action }}">
                <label for="{{ $action }}-password">Current password</label>
                <input id="{{ $action }}-password" type="password" name="password" required autocomplete="current-password"
                @if($failedDecision === $action && $errors->has('password'))
                     aria-invalid="true" aria-describedby="{{ $action }}-password-error"
                @endif
                >
                @if($failedDecision === $action) @error('password')<span id="{{ $action }}-password-error" class="sp-form-error">{{ $message }}</span>@enderror @endif
                <label class="sp-requester-confirm-check"><input type="checkbox" name="confirmation" value="1" required><span>{{ $confirmation }}</span></label>
                @if($failedDecision === $action) @error('confirmation')<span class="sp-form-error">{{ $message }}</span>@enderror @endif
                <div class="sp-requester-dialog-actions"><button type="button" class="sp-button sp-button-secondary" data-requester-decision-close>Back</button><button type="submit" class="sp-button {{ $buttonStyle }}">{{ $heading }}</button></div>
            </form>
        </dialog>
    @endforeach
</x-layouts.app>
