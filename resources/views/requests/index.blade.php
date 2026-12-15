<x-layouts.app title="My requests">
    <div class="management-workspace requester-management-workspace">
    @include('components.request-management-tabs')
    <div class="management-header">
        <div>
            <p class="management-breadcrumb">Request workspace</p>
            <h2 class="management-title">My Requests</h2>
            <p class="management-description">View and track your submitted reservation requests.</p>
        </div>
    </div>
    @if(session('status'))
        <div class="sp-notice sp-notice-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-notice sp-notice-error" role="alert">{{ $errors->first() }}</div>
    @endif
    <form class="sp-filter-grid sp-approval-filters management-filter-bar" data-management-filter="requester" action="{{ route('requests.index') }}" method="get" aria-label="Search my requests">
        <label>Search<input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Reference, title, resource or code"></label>
        <label>Request Type<select name="type"><option value="">All</option><option value="Facility" @selected(($filters['type'] ?? '') === 'Facility')>Facility</option><option value="Equipment" @selected(($filters['type'] ?? '') === 'Equipment')>Equipment</option><option value="Service" @selected(($filters['type'] ?? '') === 'Service')>Service</option></select></label>
        <label>Status<select name="status" onchange="this.form.submit()"><option value="">All statuses</option>@foreach(\App\Support\RequestStatus::ALL as $status)@continue($status === 'Draft')<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select></label>
        <label>Date From<input type="date" name="schedule_from" value="{{ $filters['schedule_from'] ?? '' }}"></label>
        <label>Date To<input type="date" name="schedule_to" value="{{ $filters['schedule_to'] ?? '' }}"></label>
        <div class="sp-filter-actions"><button class="sp-button sp-button-primary" type="submit">Search</button><a class="sp-button sp-button-secondary" href="{{ route('requests.index') }}">Reset Filters</a></div>
    </form>
    <x-card class="management-card" title="Your requests" :description="$requests->total().' submitted request(s) in your account.'">
        <div class="sp-table-wrap">
            <table class="sp-table management-table">
                <thead><tr><th>Reference</th><th>Type</th><th>Title</th><th>Status</th><th>Schedule</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td>{{ $request->public_reference }}</td>
                            <td>{{ \App\Support\RequestDisplayClassification::label($request) }}</td>
                            <td>{{ $request->title ?: 'Untitled request' }} @if($request->type === 'Service' && $request->serviceResource)<small>{{ $request->serviceResource->name }}</small>@endif</td>
                            <td><x-status-badge>{{ $request->status }}</x-status-badge>@if($request->status === 'Returned for Revision' && $request->revision_reason)<small>{{ $request->revision_reason }}</small>@endif</td>
                            <td>{{ $request->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Not scheduled' }}</td>
                            <td>
                                <div class="sp-inline-actions"><a class="sp-button sp-button-secondary" href="{{ route('requests.show', ['request' => $request, 'from' => 'requests']) }}">View details</a>
                                    @can('update', $request)<a class="sp-button sp-button-secondary" href="{{ route('requests.edit', $request) }}">{{ $request->status === 'Draft' ? 'Continue Draft' : ($request->status === 'Returned for Revision' ? 'Revise request' : 'Edit and resubmit') }}</a>@endcan
                                    @if($request->status === 'Draft' && (int) $request->requester_id === (int) auth()->id())
                                        @include('requests.partials.delete-draft-action', ['draft' => $request, 'returnTo' => 'index'])
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state :title="count(array_filter($filters, fn ($value) => filled($value))) ? 'No matching requests' : 'No requests yet'" description="Your own facility and equipment requests will appear here when they match these filters." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="management-table-footer">{{ $requests->links() }}</div>
    </x-card>
    </div>
</x-layouts.app>
