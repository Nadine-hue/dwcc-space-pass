@php
    $roleCode = auth()->user()->role?->code;
    $requestListPage = request()->routeIs('requests.index', 'requests.drafts');
    $query = request()->query();
    unset($query['page']);
@endphp

@if($requestListPage && in_array($roleCode, ['student', 'adviser', 'dean'], true))
    <nav class="sp-role-tabs management-tabs" aria-label="Request sections">
        <a class="sp-role-tab management-tab {{ request()->routeIs('requests.reservations.create') ? 'is-active' : '' }}" href="{{ route('requests.reservations.create') }}" @if(request()->routeIs('requests.reservations.create')) aria-current="page" @endif>New Request</a>
        <a class="sp-role-tab management-tab {{ request()->routeIs('requests.index') ? 'is-active' : '' }}" href="{{ route('requests.index', $query) }}" @if(request()->routeIs('requests.index')) aria-current="page" @endif>My Requests</a>
        <a class="sp-role-tab management-tab {{ request()->routeIs('requests.drafts') ? 'is-active' : '' }}" href="{{ route('requests.drafts', $query) }}" @if(request()->routeIs('requests.drafts')) aria-current="page" @endif>Drafts</a>
    </nav>
@endif
