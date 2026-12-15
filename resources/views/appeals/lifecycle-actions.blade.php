@php
    $lifecycle = app(\App\Services\RequestLifecycleService::class);
    $canCancel = $lifecycle->canCancel(auth()->user(), $request);
    $canRevoke = $lifecycle->canRevoke(auth()->user(), $request);
@endphp
@if($canCancel || $canRevoke)
    <section class="sp-card" aria-labelledby="lifecycle-actions-heading">
        <div class="sp-card-heading"><h2 id="lifecycle-actions-heading">Request actions</h2></div>
        @foreach(['cancel' => $canCancel, 'revoke' => $canRevoke] as $action => $available)
            @if($available)
                <form class="sp-form" method="POST" action="{{ route('requests.'.$action, $request) }}">@csrf
                    <input type="hidden" name="optimistic_version" value="{{ $request->optimistic_version }}">
                    <label for="{{ $action }}-reason">{{ ucfirst($action) }} reason</label>
                    <textarea id="{{ $action }}-reason" name="reason" minlength="8" maxlength="5000" required></textarea>
                    <label for="{{ $action }}-password">Current password</label>
                    <input id="{{ $action }}-password" type="password" name="password" required autocomplete="current-password">
                    <label class="sp-confirmation-label"><input class="sp-confirmation-checkbox" type="checkbox" name="confirmation" value="1" required> I confirm this {{ $action }} action and its reason.</label>
                    <button class="sp-button sp-button-secondary" type="submit">{{ ucfirst($action) }} request</button>
                </form>
            @endif
        @endforeach
    </section>
@endif
@if((int) $request->requester_id === (int) auth()->id() && $request->appeals->isNotEmpty() && ! $lifecycle->canAppeal(auth()->user(), $request))
    <p><a class="sp-button sp-button-secondary" href="{{ route('appeals.show', $request) }}">View appeal history</a></p>
@endif
