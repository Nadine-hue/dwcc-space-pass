<x-layouts.app title="Request History">
    @include('components.review-management-tabs')
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Review workspace</p><h2>Request History</h2><p class="sp-lede">Requests you personally reviewed, including previous revision rounds.</p></div></div>
    <form class="sp-filter-grid sp-approval-filters" action="{{ route('approvals.history') }}" method="get" aria-label="Search request history">
        <label>Search<input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Reference, requester, resource or code"></label>
        @if($filterOptions['showType'])<label>Request Type<select name="type"><option value="">All types</option><option value="Facility" @selected(($filters['type'] ?? '') === 'Facility')>Facility</option><option value="Equipment" @selected(($filters['type'] ?? '') === 'Equipment')>Equipment</option></select></label>@endif
        @if($filterOptions['showClassification'])<label class="sp-facility-classification"
            @if(($filters['type'] ?? '') === 'Equipment')
                 hidden
            @endif
            >Facility Type<select name="classification" @disabled(($filters['type'] ?? '') === 'Equipment')><option value="">All facility types</option><option value="Academic" @selected(($filters['classification'] ?? '') === 'Academic')>Academic</option><option value="NonAcademic" @selected(($filters['classification'] ?? '') === 'NonAcademic')>Non-Academic</option></select></label>@endif
        <label>Managing Office<select name="office_id"><option value="">All offices</option>@foreach($filterOptions['offices'] as $office)<option value="{{ $office->id }}" @selected((string) ($filters['office_id'] ?? '') === (string) $office->id)>{{ $office->name }}</option>@endforeach</select></label>
        <label>My Decision<select name="decision"><option value="">All decisions</option>@foreach(['Approved', 'Rejected', 'Returned for Revision', 'Items Reviewed', 'Self-endorsed'] as $decision)<option value="{{ $decision }}" @selected(($filters['decision'] ?? '') === $decision)>{{ $decision }}</option>@endforeach</select></label>
        <label>Current Request Status<select name="status"><option value="">All statuses</option>@foreach(\App\Support\RequestStatus::ALL as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select></label>
        <label>Date Reviewed From<input type="date" name="reviewed_from" value="{{ $filters['reviewed_from'] ?? '' }}"></label><label>Date Reviewed To<input type="date" name="reviewed_to" value="{{ $filters['reviewed_to'] ?? '' }}"></label>
        <div class="sp-filter-actions"><button class="sp-button sp-button-primary" type="submit">Search</button><a class="sp-button sp-button-secondary" href="{{ route('approvals.history') }}">Reset Filters</a></div>
    </form>
    <section class="sp-card sp-table-card sp-approval-section" aria-labelledby="history-heading"><div class="sp-card-heading"><div><h2 id="history-heading">Your reviews</h2></div><x-status-badge>{{ $records->total() }}</x-status-badge></div>
        <div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>Request</th><th>Requester</th><th>Type / facility type</th><th>My Decision</th><th>Date Reviewed</th><th>Current Request Status</th><th>Action</th></tr></thead><tbody>
            @forelse($records as $record)<tr><td><strong>{{ $record->public_reference }}</strong><small>{{ $record->title ?: 'Untitled request' }}</small></td><td>{{ $record->requester_name_snapshot }}</td><td>{{ \App\Support\RequestDisplayClassification::label($record) }}<small>{{ $record->type === 'Facility' ? ($record->classification === 'NonAcademic' ? 'Non-Academic' : ($record->classification ?: '—')) : '' }}</small></td><td>{{ $record->personal_decision_label }}</td><td>{{ $record->personalDecision->confirmed_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td><td><x-status-badge>{{ $record->status }}</x-status-badge></td><td><a class="sp-button sp-button-secondary" href="{{ route('requests.show', ['request' => $record, 'from' => 'history']) }}">View Details</a></td></tr>
            @empty<tr><td colspan="7"><x-empty-state title="No matching review history" description="Your recorded decisions will appear here." /></td></tr>@endforelse
        </tbody></table></div>{{ $records->links() }}
    </section>
    <script>document.querySelector('select[name="type"]')?.addEventListener('change', function () { const field = document.querySelector('.sp-facility-classification'); if (field) { field.hidden = this.value === 'Equipment'; field.querySelector('select').disabled = field.hidden; } }); if (document.querySelector('select[name="type"]')?.value === 'Equipment') { const field = document.querySelector('.sp-facility-classification'); if (field) { field.hidden = true; field.querySelector('select').disabled = true; } }</script>
</x-layouts.app>
