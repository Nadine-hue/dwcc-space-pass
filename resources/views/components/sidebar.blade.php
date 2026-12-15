@php
    $sidebarContext = \App\Support\RequestNavigationContext::resolve(
        auth()->user(),
        request()->query('from'),
        request()->routeIs('approvals.show') ? 'approvals' : null,
    );
    $reviewQueueActive = request()->routeIs('approvals.index')
        || (request()->routeIs('approvals.show', 'requests.show', 'requests.forms.show') && $sidebarContext === 'approvals');
    $requestHistoryActive = request()->routeIs('approvals.history')
        || (request()->routeIs('approvals.show', 'requests.show', 'requests.forms.show') && $sidebarContext === 'history');
    $myRequestsActive = request()->routeIs('requests.index', 'requests.drafts', 'requests.edit')
        || (request()->routeIs('requests.show', 'requests.forms.show') && $sidebarContext === 'requests');
    $equipmentCatalogActive = request()->routeIs('resources.collections.*', 'resources.categories.*');
    $equipmentManagementActive = request()->routeIs('equipment-accountability.*')
        || (request()->routeIs('resources.*') && request()->query('kind') === 'Equipment')
        || (request()->routeIs('resources.show', 'resources.edit') && request()->route('resource')?->kind === 'Equipment');
@endphp
<aside class="sp-sidebar" id="primary-navigation" aria-label="Primary navigation">
    <div class="sp-brand"><img class="sp-brand-logo" src="{{ asset('assets/dwcc-seal.png') }}" alt="Divine Word College of Calapan seal"><div><p class="sp-brand-name">DWCC Space Pass</p><p class="sp-brand-subtitle">Divine Word College of Calapan</p></div></div>
    <nav class="sp-nav" aria-label="Application">
        <a class="sp-nav-link {{ request()->routeIs('dashboard') && !request()->filled('module') ? 'is-active' : '' }}" href="{{ route('dashboard') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></span><span>Dashboard</span></a>
        @foreach(\App\Support\RoleNavigation::for(auth()->user()) as $item)
            @if($item['key'] === 'calendar')
                <a class="sp-nav-link {{ request()->routeIs('calendar') ? 'is-active' : '' }}" href="{{ route('calendar') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M7 2v4M17 2v4M3 9h18"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'schedule')
                <a class="sp-nav-link {{ request()->routeIs('schedule') ? 'is-active' : '' }}" href="{{ route('schedule') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3v18M18 3v18M3 7h18M3 17h18"/><path d="M10 12h4"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'reservation-request')
                <a class="sp-nav-link {{ request()->routeIs('requests.reservations.*', 'requests.facilities.*', 'requests.equipment.*') ? 'is-active' : '' }}" href="{{ route('requests.reservations.create') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 9h8M8 13h8M8 17h5"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'my-requests')
                <a class="sp-nav-link {{ $myRequestsActive ? 'is-active' : '' }}" href="{{ route('requests.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3h10l4 4v14H5z"/><path d="M15 3v5h4M8 13h8M8 17h8"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'notifications')
                <a class="sp-nav-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}" href="{{ route('notifications.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif(in_array($item['key'], ['reports', 'system-reports'], true))
                <a class="sp-nav-link {{ request()->routeIs('reports.*', 'admin.reports.*') ? 'is-active' : '' }}" href="{{ $item['key'] === 'system-reports' ? route('admin.reports.system') : route('reports.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20h16M6 17v-5M11 17V8M16 17V4"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'appeal')
                <a class="sp-nav-link {{ request()->routeIs('appeals.*') ? 'is-active' : '' }}" href="{{ route('appeals.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3h14v18H5zM8 9h8M8 13h8M8 17h5"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif(in_array($item['key'], ['approval-queue', 'request-monitoring'], true))
                <a class="sp-nav-link {{ $reviewQueueActive ? 'is-active' : '' }}" href="{{ route('approvals.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h14v17H5zM8 3h8v3H8zM8 11h8M8 15h5"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'request-history')
                <a class="sp-nav-link {{ $requestHistoryActive ? 'is-active' : '' }}" href="{{ route('approvals.history') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3h10l4 4v14H5zM8 13h8M8 17h8"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'user-management')
                <a class="sp-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 8h4M17 12h4"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'deactivation-requests')
                <a class="sp-nav-link {{ request()->routeIs('admin.deactivation-requests.*') ? 'is-active' : '' }}" href="{{ route('admin.deactivation-requests.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="m8 8 8 8M16 8l-8 8"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'audit-logs')
                <a class="sp-nav-link {{ request()->routeIs('admin.audit.*') ? 'is-active' : '' }}" href="{{ route('admin.audit.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3h14v18H5zM8 8h8M8 12h8M8 16h6"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'department-management')
                <a class="sp-nav-link {{ request()->routeIs('admin.departments.*') ? 'is-active' : '' }}" href="{{ route('admin.departments.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 21V5h16v16M9 9h2M15 9h2M9 14h2M15 14h2M3 21h18"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'office-management')
                <a class="sp-nav-link {{ request()->routeIs('admin.offices.*') ? 'is-active' : '' }}" href="{{ route('admin.offices.index') }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 21V5h16v16M9 9h2M15 9h2M9 14h2M15 14h2M3 21h18"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif($item['key'] === 'equipment-management')
                <a class="sp-nav-link {{ $equipmentManagementActive ? 'is-active' : '' }}" href="{{ route('resources.index', ['kind' => 'Equipment']) }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10"/></svg></span><span>{{ $item['label'] }}</span></a>
                @if(\App\Support\RoleNavigation::allows(auth()->user(), 'equipment-management'))
                    <div class="sp-nav-subnav" aria-label="Equipment Management sections">
                        <a class="sp-nav-link sp-nav-subitem {{ request()->routeIs('resources.index') && request()->query('kind') === 'Equipment' ? 'is-active' : '' }}" href="{{ route('resources.index', ['kind' => 'Equipment']) }}">Inventory</a>
                        <a class="sp-nav-link sp-nav-subitem {{ request()->routeIs('equipment-accountability.*') && request()->query('view') !== 'incidents' ? 'is-active' : '' }}" href="{{ route('equipment-accountability.index') }}">Returns &amp; Inspection</a>
                    </div>
                @endif
            @elseif(in_array($item['key'], ['resource-overview','facility-management','service-management'], true))
                @php($resourceKind = $item['key'] === 'facility-management' ? 'Facility' : ($item['key'] === 'equipment-management' ? 'Equipment' : ($item['key'] === 'service-management' ? 'Service' : null)))
                <a class="sp-nav-link {{ ($resourceKind === 'Equipment' && $equipmentCatalogActive) || (request()->routeIs('resources.*') && request()->query('kind') === $resourceKind) ? 'is-active' : '' }}" href="{{ route('resources.index', $resourceKind ? ['kind' => $resourceKind] : []) }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10"/></svg></span><span>{{ $item['label'] }}</span></a>
            @elseif(in_array($item['key'], ['equipment-release-return', 'equipment-incidents'], true))
                <a class="sp-nav-link {{ request()->routeIs('equipment-accountability.*') && ($item['key'] === 'equipment-incidents') === (request()->query('view') === 'incidents') ? 'is-active' : '' }}" href="{{ route('equipment-accountability.index', $item['key'] === 'equipment-incidents' ? ['view' => 'incidents'] : []) }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V4h8v3M3 12h18"/></svg></span><span>{{ $item['label'] }}</span></a>
            @else
                <a class="sp-nav-link {{ request()->query('module') === $item['key'] ? 'is-active' : '' }}" href="{{ route('dashboard', ['module' => $item['key']]) }}"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h5"/></svg></span><span>{{ $item['label'] }}</span></a>
            @endif
        @endforeach
    </nav>
    <div class="sp-sidebar-note"><p>DWCC Space Pass</p><span>Access is limited by your authenticated role and assigned scope.</span></div>
</aside>
