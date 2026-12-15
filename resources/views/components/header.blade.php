@props(['title' => 'Space Pass'])

@php
    $currentUser = auth()->user();
    $primaryNavigation = \App\Support\RoleNavigation::primaryFor($currentUser);
    $unreadNotifications = $currentUser->notifications()->whereNull('read_at')->count();
@endphp

<a class="sp-skip-link" href="#main-content">Skip to main content</a>
<header class="sp-header">
    <a class="sp-top-brand" href="{{ route('dashboard') }}" aria-label="DWCC Space Pass dashboard">
        <img src="{{ asset('assets/dwcc-seal.png') }}" alt="">
        <strong>DWCC Space Pass</strong>
    </a>
    <nav class="sp-top-navigation" aria-label="Primary navigation">
        @foreach($primaryNavigation as $item)
            @php
                $navigationKey = $item['key'];
                $destination = \App\Support\RoleNavigation::destinationFor($currentUser, $navigationKey);
                if ($destination === null || ! \Illuminate\Support\Facades\Route::has($destination)) {
                    throw new \LogicException("Missing route mapping for navigation key [{$navigationKey}].");
                }
                $navigationUrl = route($destination, \App\Support\RoleNavigation::parametersFor($currentUser, $navigationKey));
                $navigationActive = \App\Support\RoleNavigation::isActiveFor(
                    $currentUser,
                    $navigationKey,
                    request()->route()?->getName(),
                    request()->query(),
                );
            @endphp
            <a class="{{ $navigationActive ? 'is-active' : '' }}" href="{{ $navigationUrl }}" @if($navigationActive) aria-current="page" @endif>{{ $item['label'] }}</a>
        @endforeach
    </nav>
    <div class="sp-header-actions">
        <a class="sp-icon-button sp-header-notification-link" href="{{ route('notifications.index') }}" aria-label="Notifications{{ $unreadNotifications > 0 ? ', '.$unreadNotifications.' unread' : '' }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>
            @if($unreadNotifications > 0)<span class="sp-header-notification-count" data-unread-notification-count>{{ $unreadNotifications }}</span>@endif
        </a>
        <div class="sp-account-dropdown" data-account-dropdown>
            <button class="sp-user-chip sp-account-trigger" type="button" data-account-toggle title="Access is limited by your authenticated role and assigned scope." aria-label="Account menu for {{ $currentUser->name }}" aria-haspopup="menu" aria-controls="sp-account-menu" aria-expanded="false">
                <span class="sp-avatar" aria-hidden="true">{{ strtoupper(mb_substr($currentUser->name, 0, 1)) }}</span>
                <span class="sp-user-copy"><strong class="sp-user-name">{{ $currentUser->name }}</strong><small class="sp-user-role">{{ $currentUser->role?->name }}</small></span>
            </button>
            <div class="sp-account-menu" id="sp-account-menu" role="menu" aria-label="Account" data-account-menu hidden>
                <a role="menuitem" href="{{ route('account.profile') }}">My Profile</a>
                @if(\App\Http\Requests\SignatureUploadRequest::canRegister($currentUser))<a role="menuitem" href="{{ route('account.signature') }}">Electronic Signature</a>@endif
                <form method="POST" action="{{ route('logout') }}">@csrf <button role="menuitem" type="submit">Log out</button></form>
            </div>
        </div>
    </div>
</header>
