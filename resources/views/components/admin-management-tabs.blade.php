@php
    $activeAdminTab = $activeTab ?? (request()->routeIs('appeals.*') ? 'appeals' : request('tab', 'users'));
    $adminTabs = [
        'users' => ['User Management', route('admin.management.index', ['tab' => 'users'])],
        'schools' => ['School Management', route('admin.management.index', ['tab' => 'schools'])],
        'offices' => ['Office Management', route('admin.management.index', ['tab' => 'offices'])],
    ];
@endphp

<nav class="sp-role-tabs management-tabs" role="tablist" aria-label="Management sections">
    @foreach($adminTabs as $key => [$label, $url])
        <a class="sp-role-tab management-tab {{ $activeAdminTab === $key ? 'is-active' : '' }}" role="tab" aria-selected="{{ $activeAdminTab === $key ? 'true' : 'false' }}" data-management-tab="{{ $key }}" href="{{ $url }}" @if($activeAdminTab === $key) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
