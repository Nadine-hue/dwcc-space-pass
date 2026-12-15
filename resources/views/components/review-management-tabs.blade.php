@php
    $user = auth()->user();
    $canReview = \App\Support\RoleNavigation::allows($user, 'approval-queue');
    $canMonitor = \App\Support\RoleNavigation::allows($user, 'request-monitoring');
    $canReadHistory = \App\Support\RoleNavigation::allows($user, 'request-history');
    $canAppeal = \App\Support\RoleNavigation::allows($user, 'appeal');
    $query = request()->query();
    unset($query['page']);
    $isQueue = request()->routeIs('approvals.index', 'approvals.show');
    $isHistory = request()->routeIs('approvals.history');
    $isAppeals = request()->routeIs('appeals.*');
@endphp

@if($canReview || $canMonitor || $canReadHistory)
    <nav class="sp-role-tabs management-tabs" aria-label="Review sections">
        @if($canReview || $canMonitor)
            <a class="sp-role-tab management-tab {{ $isQueue ? 'is-active' : '' }}" href="{{ route('approvals.index', $query) }}" @if($isQueue) aria-current="page" @endif>{{ auth()->user()->role?->code === 'system_administrator' ? 'Request Monitoring' : 'Approval Queue' }}</a>
        @endif
        @if($canReadHistory)
            <a class="sp-role-tab management-tab {{ $isHistory ? 'is-active' : '' }}" href="{{ route('approvals.history', $query) }}" @if($isHistory) aria-current="page" @endif>Request History</a>
        @endif
        @if($canAppeal && ($canReview || $canMonitor || $canReadHistory))
            <a class="sp-role-tab management-tab {{ $isAppeals ? 'is-active' : '' }}" href="{{ route('appeals.index', $query) }}" @if($isAppeals) aria-current="page" @endif>Appeals</a>
        @endif
    </nav>
@endif
