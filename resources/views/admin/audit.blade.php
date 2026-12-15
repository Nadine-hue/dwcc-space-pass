<x-layouts.app title="Audit Logs">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Administrative monitoring</p><h2>Audit Logs</h2><p class="sp-lede">Recorded application actions, outcomes and actors. This is a read-only record.</p></div></div>
    <section class="sp-card sp-request-card">
        <form method="GET" action="{{ route('admin.audit.index') }}" class="sp-inline-actions">
            <label>Search action or actor <input name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100"></label>
            <label>Outcome <select name="outcome"><option value="">All outcomes</option>@foreach(['success' => 'Success', 'failed' => 'Failed', 'denied' => 'Denied'] as $value => $label)<option value="{{ $value }}" @selected(($filters['outcome'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></label>
            <button class="sp-button sp-button-primary" type="submit">Filter</button>
        </form>
        <div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>Time</th><th>Actor</th><th>Action</th><th>Outcome</th><th>Record</th></tr></thead><tbody>
            @forelse($events as $event)<tr><td>{{ $event->occurred_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Unavailable' }}</td><td>{{ $event->actor?->name ?? 'System' }}<small>{{ $event->actor_role_snapshot }}</small></td><td>{{ $event->action }}</td><td>{{ $event->outcome }}</td><td>{{ $event->auditable_type ? class_basename($event->auditable_type).' #'.$event->auditable_id : '—' }}</td></tr>
            @empty<tr><td colspan="5"><x-empty-state title="No audit events" description="No recorded events match these filters." /></td></tr>@endforelse
        </tbody></table></div>
        {{ $events->links() }}
    </section>
</x-layouts.app>
