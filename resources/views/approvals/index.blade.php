<x-layouts.app :title="$admin ? 'Request Monitoring' : 'Approval Queue'">
    <div class="management-workspace review-management-workspace">
    @include('components.review-management-tabs')
    <div class="management-header"><div><p class="management-breadcrumb">Review workspace</p><h2 class="management-title">{{ $admin ? 'Request Monitoring' : 'Approval Queue' }}</h2><p class="management-description">{{ $admin ? 'Read-only overview of submitted requests.' : 'Requests currently waiting for your decision.' }}</p></div></div>
    <form class="sp-filter-grid sp-approval-filters management-filter-bar" data-management-filter="review" action="{{ route('approvals.index') }}" method="get" aria-label="Filter requests">
        <label>Search<input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Reference, requester or resource"></label>
        @if($filterOptions['showType'])<label>Request Type<select name="type"><option value="">All types</option><option value="Facility" @selected(($filters['type'] ?? '') === 'Facility')>Facility</option><option value="Equipment" @selected(($filters['type'] ?? '') === 'Equipment')>Equipment</option></select></label>@endif
        @if($filterOptions['showClassification'])<label class="sp-facility-classification"
            @if(($filters['type'] ?? '') === 'Equipment')
                 hidden
            @endif
            >Facility Type<select name="classification" @disabled(($filters['type'] ?? '') === 'Equipment')><option value="">All facility types</option><option value="Academic" @selected(($filters['classification'] ?? '') === 'Academic')>Academic</option><option value="NonAcademic" @selected(($filters['classification'] ?? '') === 'NonAcademic')>Non-Academic</option></select></label>@endif
        @if($admin)<label>Managing Office<select name="office_id"><option value="">All offices</option>@foreach($filterOptions['offices'] as $office)<option value="{{ $office->id }}" @selected((string) ($filters['office_id'] ?? '') === (string) $office->id)>{{ $office->name }}</option>@endforeach</select></label>@endif
        @if($admin)<label>Current Request Status<select name="status"><option value="">All statuses</option>@foreach(\App\Support\RequestStatus::ALL as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select></label>@endif
        <div class="sp-filter-actions management-filter-actions"><button class="sp-button sp-button-primary management-button" type="submit">Search</button><a class="sp-button sp-button-secondary management-button management-button-secondary" href="{{ route('approvals.index') }}">Reset Filters</a></div>
    </form>
    <section class="sp-card sp-table-card sp-approval-section management-card" aria-labelledby="actionable-heading"><div class="sp-card-heading"><div><h2 id="actionable-heading">{{ $admin ? 'Requests' : 'Waiting for your decision' }}</h2></div><x-status-badge>{{ $actionable->total() }}</x-status-badge></div>
        <div class="sp-table-wrap"><table class="sp-table management-table"><thead><tr><th>Request</th><th>Requester / School</th><th>Request type / facility classification</th><th>Schedule</th><th>Status</th><th>Action</th></tr></thead><tbody>
            @forelse($actionable as $record)<tr><td><strong>{{ $record->public_reference }}</strong><small>{{ $record->title ?: 'Untitled request' }}</small></td><td>{{ $record->requester_name_snapshot }}<small>{{ $record->department_snapshot }}</small></td><td>{{ \App\Support\RequestDisplayClassification::label($record) }}@if($record->type === 'Facility')<small>{{ $record->classification === 'NonAcademic' ? 'Non-Academic' : ($record->classification ?: '—') }}</small>@endif</td><td>{{ $record->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Not set' }}</td><td><x-status-badge>{{ $record->status }}</x-status-badge></td><td><a class="sp-button management-button {{ $admin ? 'sp-button-secondary management-button-secondary' : 'sp-button-primary' }}" href="{{ route('approvals.show', $record) }}">{{ $admin ? 'View Details' : 'Review' }}</a></td></tr>
            @empty<tr><td colspan="6"><x-empty-state title="No matching requests" description="Adjust the filters or check back when a request is assigned." /></td></tr>@endforelse
        </tbody></table></div>{{ $actionable->links() }}
    </section>
    <script>document.querySelector('select[name="type"]')?.addEventListener('change', function () { const field = document.querySelector('.sp-facility-classification'); if (field) { field.hidden = this.value === 'Equipment'; field.querySelector('select').disabled = field.hidden; } }); if (document.querySelector('select[name="type"]')?.value === 'Equipment') { const field = document.querySelector('.sp-facility-classification'); if (field) { field.hidden = true; field.querySelector('select').disabled = true; } }</script>
    </div>
</x-layouts.app>
