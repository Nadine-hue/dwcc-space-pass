@php
    $user = auth()->user();
    $kind = ($resource ?? null)?->kind ?? request()->query('kind');
    $isFacilityPage = request()->routeIs('resources.*') && $kind === 'Facility';
    $isEquipmentPage = request()->routeIs('resources.*') && $kind === 'Equipment';
    $isServicePage = request()->routeIs('resources.*') && $kind === 'Service';
    $isInventoryPage = request()->routeIs('resources.collections.*', 'resources.categories.*');
    $isAccountabilityPage = request()->routeIs('equipment-accountability.*');
    $query = request()->query();
    unset($query['page']);
    $resourceFilters = array_intersect_key($query, array_flip(['q', 'status', 'office_id']));
    $equipmentFilters = array_intersect_key($query, array_flip(['q', 'status', 'office_id', 'collection_id', 'category_id']));
    $accountabilityFilters = array_intersect_key($query, array_flip(['search', 'status', 'from', 'to', 'view']));
    $canManageFacility = \App\Support\RoleNavigation::allows($user, 'facility-management');
    $canManageEquipment = \App\Support\RoleNavigation::allows($user, 'equipment-management');
    $canManageService = \App\Support\RoleNavigation::allows($user, 'service-management');
@endphp

@if(auth()->check() && ($canManageFacility || $canManageEquipment || $canManageService) && (request()->routeIs('resources.index', 'resources.show', 'resources.collections.*', 'resources.categories.*') || request()->routeIs('equipment-accountability.index')))
    <nav class="sp-role-tabs management-tabs" aria-label="Office management sections">
        @if($canManageFacility)
            <a class="sp-role-tab management-tab {{ $isFacilityPage ? 'is-active' : '' }}" href="{{ route('resources.index', array_merge($resourceFilters, ['kind' => 'Facility'])) }}" @if($isFacilityPage) aria-current="page" @endif>Facilities</a>
        @endif
        @if($canManageEquipment)
            <a class="sp-role-tab management-tab {{ $isEquipmentPage ? 'is-active' : '' }}" href="{{ route('resources.index', array_merge($equipmentFilters, ['kind' => 'Equipment'])) }}" @if($isEquipmentPage) aria-current="page" @endif>Equipment</a>
        @endif
        @if($canManageEquipment)
            <a class="sp-role-tab management-tab {{ $isInventoryPage ? 'is-active' : '' }}" href="{{ route('resources.collections.index', $resourceFilters) }}" @if($isInventoryPage) aria-current="page" @endif>Collections &amp; Categories</a>
            <a class="sp-role-tab management-tab {{ $isAccountabilityPage && request()->query('view') !== 'incidents' ? 'is-active' : '' }}" href="{{ route('equipment-accountability.index', $accountabilityFilters) }}" @if($isAccountabilityPage && request()->query('view') !== 'incidents') aria-current="page" @endif>Returns &amp; Inspection</a>
        @endif
        @if(\App\Support\RoleNavigation::allows($user, 'equipment-incidents'))
            <a class="sp-role-tab management-tab {{ $isAccountabilityPage && request()->query('view') === 'incidents' ? 'is-active' : '' }}" href="{{ route('equipment-accountability.index', array_merge($accountabilityFilters, ['view' => 'incidents'])) }}" @if($isAccountabilityPage && request()->query('view') === 'incidents') aria-current="page" @endif>Equipment Incidents</a>
        @endif
        @if($canManageService)
            <a class="sp-role-tab management-tab {{ $isServicePage ? 'is-active' : '' }}" href="{{ route('resources.index', array_merge($resourceFilters, ['kind' => 'Service'])) }}" @if($isServicePage) aria-current="page" @endif>Technical Services</a>
        @endif
    </nav>
@endif
