@props(['label', 'value', 'dashboard' => false, 'href' => null])
@php
    $dashboardCardIcon = match ($label) {
        'Registered Accounts', 'Total Accounts' => 'users',
        'Configured Roles' => 'shield-check',
        'Total Events', 'Audit Events' => 'clipboard-list',
        'Successful Events' => 'approved-requests',
        'Failed Events' => 'rejected-requests',
        'Matching Requests' => 'report-clipboard',
        'Pending Approval' => 'report-clock',
        'Approved' => 'report-approved',
        'Rejected' => 'report-rejected',
        'Active Accounts' => 'user-check',
        'Inactive Accounts' => 'inactive-users',
        'Verified Accounts' => 'approved-requests',
        'Unverified Accounts' => 'rejected-requests',
        'Schools' => 'graduation-cap',
        'Managing Offices' => 'building',
        'Audit Events' => 'clipboard-list',
        'Total Users' => 'users', 'Active Users' => 'active-users', 'Students' => 'students',
        'Personnel' => 'personnel', 'Inactive Users' => 'inactive-users',
        'Pending Deactivation Requests' => 'pending-deactivation', 'Total Requests' => 'requests',
        'Pending Requests', 'Pending Reviews' => 'pending-requests',
        'Approved Requests' => 'approved-requests', 'Rejected Requests' => 'rejected-requests',
        'Active Resources' => 'resources', 'Borrowed Units' => 'borrowed', 'Overdue Items' => 'overdue',
        default => 'requests',
    };
    $isOverdue = $dashboard && $label === 'Overdue Items' && (int) $value > 0;
    $cardClasses = 'sp-kpi-card'.($dashboard ? ' sp-dashboard-kpi' : '').($isOverdue ? ' is-overdue' : '');
@endphp
@if($href)<a href="{{ $href }}" aria-label="View {{ $label }}" {{ $attributes->merge(['class' => $cardClasses]) }}>@else<div {{ $attributes->merge(['class' => $cardClasses]) }}>@endif
    @if($dashboard)
        <span class="sp-kpi-icon-badge" data-kpi-icon="{{ $dashboardCardIcon }}" aria-hidden="true">
            @switch($dashboardCardIcon)
                @case('report-clipboard')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h3"/></svg>@break
                @case('report-clock')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>@break
                @case('report-approved')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>@break
                @case('report-rejected')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg>@break
                @case('users')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.5V20"/></svg>@break
                @case('shield-check')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 20 6v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6l8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>@break
                @case('user-check')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 9.5-4.8M15 19l2 2 4-4"/></svg>@break
                @case('graduation-cap')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11v5c3.5 2.5 8.5 2.5 12 0v-5M22 9v6"/></svg>@break
                @case('building')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V5l7-3 7 3v16M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4"/></svg>@break
                @case('clipboard-list')<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h3"/></svg>@break
                @case('active-users')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 11l2 2 4-4"/></svg>@break
                @case('students')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11v5c3.5 2.5 8.5 2.5 12 0v-5M22 9v6"/></svg>@break
                @case('personnel')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/></svg>@break
                @case('inactive-users')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 9h5"/></svg>@break
                @case('pending-deactivation')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2M8 3l-2 2M16 3l2 2"/></svg>@break
                @case('resources')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.5 7.5 4 7.5-4M12 12v9"/></svg>@break
                @case('borrowed')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8.5 12 4l8 4.5v9L12 22l-8-4.5v-9Z"/><path d="M4.5 8.5 12 13l7.5-4.5M12 13v8M8 6.2l8 4.6M16.5 3.5v5M14 6h5"/></svg>@break
                @case('overdue')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>@break
                @case('pending-requests')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h4"/><circle cx="18" cy="17" r="3"/><path d="M18 15.5v1.7l1 .6"/></svg>@break
                @case('approved-requests')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h3"/><path d="m13 17 2 2 4-4"/></svg>@break
                @case('rejected-requests')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h6"/><path d="m14 16 4 4m0-4-4 4"/></svg>@break
                @default<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h7"/></svg>
            @endswitch
        </span>
    @endif
    <p>{{ $label }}</p><strong>{{ $dashboard ? $value : str_pad((string) $value, 2, '0', STR_PAD_LEFT) }}</strong>
@if($href)</a>@else</div>@endif
