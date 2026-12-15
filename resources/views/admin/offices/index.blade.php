<x-layouts.app title="Office Management">
    @include('components.admin-management-tabs')
    <div class="sp-content-heading">
        <div>
            <p class="sp-eyebrow">Administration</p>
            <h2>Office Management</h2>
            <p class="sp-lede">Manage office names and their reporting relationships. Existing approval roles remain unchanged.</p>
        </div>
        <a class="sp-button sp-button-primary" href="{{ route('admin.offices.create') }}">Add Office</a>
    </div>

    <section class="sp-card sp-request-card">
        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead><tr><th>Office</th><th>Relationship</th><th>Assigned role</th><th>Accounts</th><th>Resources</th><th></th></tr></thead>
                <tbody>
                    @forelse($offices as $office)
                        <tr>
                            <td><strong>{{ $office->name }}</strong><small>{{ $office->code }}</small></td>
                            <td>{{ $office->parentOffice?->name ? 'Under '.$office->parentOffice->name : 'Independent' }}</td>
                            <td>{{ $office->managerRole?->name ?? 'Unassigned' }}</td>
                            <td>{{ $office->users_count }}</td>
                            <td>{{ $office->resources_count }}</td>
                            <td><a href="{{ route('admin.offices.edit', $office) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state title="No offices" description="Add an office to begin the directory." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
