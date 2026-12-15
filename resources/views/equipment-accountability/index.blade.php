<x-layouts.app title="Returns and inspection">
    @include('components.office-management-tabs', ['kind' => 'Equipment'])
    <div class="sp-content-heading">
        <div><p class="sp-eyebrow">Equipment management</p><h2>Returns &amp; Inspection</h2></div>
    </div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    <form method="GET" class="sp-filter-grid" aria-label="Filter accountability records">
        <label>Search<input name="q" value="{{ request('q') }}" placeholder="Reference, requester, equipment"></label>
        @if(request('view') === 'incidents')
            <input type="hidden" name="view" value="incidents">
        @endif
        <label>Status
            <select name="state" onchange="this.form.submit()">
                <option value="">All approved equipment</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('state') === $key)>{{ $label }}</option>
                @endforeach
                <option value="no-show" @selected(request('state') === 'no-show')>Reservation no-show</option>
            </select>
        </label>
        <div class="sp-filter-actions"><a class="sp-button sp-button-secondary" href="{{ route('equipment-accountability.index', request()->only('view')) }}">Clear</a></div>
    </form>
    @if($readOnly)
        <div class="sp-alert" role="note">System Administrator monitoring is read-only.</div>
    @endif
    <section class="sp-card sp-table-card">
        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead><tr><th>Request</th><th>Requester</th><th>Equipment / schedule</th><th>Approved</th><th>Returned</th><th>Outstanding</th><th>Status</th><th>Official Action</th></tr></thead>
                <tbody>
                    @forelse($items as $row)
                        @php
                            ['item' => $item, 'root' => $root, 'accountability' => $accountability] = $row;
                        @endphp
                        <tr>
                            <td><a href="{{ route('requests.show', $root) }}">{{ $root->public_reference }}</a></td>
                            <td>{{ $root->requester?->name ?? $root->requester_name_snapshot }}</td>
                            <td>{{ $item->resource?->name }}<small>{{ $root->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} – {{ $root->ends_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</small></td>
                            <td>{{ $accountability['approved'] ?? $accountability['requested'] }}</td>
                            <td>{{ $accountability['returned'] }}</td>
                            <td>{{ $accountability['outstanding'] }}</td>
                            <td>
                                @if($root->attendance_status === 'No Show')
                                    Reservation no-show
                                @elseif($accountability['label'])
                                    @include('equipment-accountability.status')
                                @else
                                    —
                                @endif
                            </td>
                            <td><a class="sp-button sp-button-secondary" href="{{ route('equipment-accountability.show', $item) }}">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><x-empty-state title="No approved equipment accountability records" description="Authorized equipment records appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="sp-inline-actions" style="padding:1rem">
                <a class="sp-button sp-button-secondary" href="{{ $items->previousPageUrl() ?: '#' }}" @if(!$items->previousPageUrl()) aria-disabled="true" @endif>Previous</a>
                <span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
                <a class="sp-button sp-button-secondary" href="{{ $items->nextPageUrl() ?: '#' }}" @if(!$items->nextPageUrl()) aria-disabled="true" @endif>Next</a>
            </div>
        @endif
    </section>
</x-layouts.app>
