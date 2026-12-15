<x-layouts.app title="School Management">
    @include('components.admin-management-tabs')
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Administrative directory</p><h2>School Management</h2><p class="sp-lede">Active Adviser and Dean designations come from User Management. Account totals include inactive users.</p></div><a class="sp-button sp-button-primary" href="{{ route('admin.departments.create') }}">Add school</a></div>
    @if(session('status'))<div class="sp-alert sp-alert-success">{{ session('status') }}</div>@endif
    @if($errors->has('active'))<div class="sp-alert sp-alert-error">{{ $errors->first('active') }}</div>@endif
    <section class="sp-card sp-request-card"><div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>School</th><th>Accounts</th><th>Designated Adviser</th><th>Designated Dean</th><th>Actions</th></tr></thead><tbody>
        @forelse($departments as $department)
            @php($activeAssignments = $department->personnelAssignments->filter(fn ($assignment) => $assignment->user?->active))
            <tr><td><strong>{{ $department->name }}</strong><small>{{ $department->code }} · {{ $department->active ? 'Active' : 'Inactive' }}</small></td><td>{{ $department->users_count }}</td><td>{{ $activeAssignments->first(fn ($assignment) => $assignment->role?->code === 'adviser')?->user?->name ?? 'Unassigned' }}</td><td>{{ $activeAssignments->first(fn ($assignment) => $assignment->role?->code === 'dean')?->user?->name ?? 'Unassigned' }}</td><td><div class="sp-inline-actions"><a class="sp-button sp-button-secondary" href="{{ route('admin.departments.edit', $department) }}">Edit</a><form method="POST" action="{{ route('admin.departments.toggle', $department) }}">@csrf @method('PATCH')<button class="sp-button sp-button-secondary" type="submit">{{ $department->active ? 'Deactivate' : 'Activate' }}</button></form></div></td></tr>
        @empty<tr><td colspan="5"><x-empty-state title="No schools" description="No schools are configured." /></td></tr>@endforelse
    </tbody></table></div></section>
</x-layouts.app>
