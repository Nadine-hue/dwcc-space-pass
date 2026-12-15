<x-layouts.app title="User management">
    @include('components.admin-management-tabs')
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Administration</p><h2>User management</h2></div><div class="sp-inline-actions"><a class="sp-button sp-button-primary" href="{{ route('admin.users.create') }}">Create account</a></div></div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success">{{ session('status') }}</div>
    @endif
    @php($temporaryPassword = session()->pull('temporary_password'))
    @if($temporaryPassword)
        <div class="sp-alert sp-alert-success" role="status" aria-live="polite">
            <strong>One-time temporary password for {{ session()->pull('temporary_password_account') }}</strong>
            <p><code>{{ $temporaryPassword }}</code></p>
            <p>Copy it now and share it privately with the account holder. It will not be displayed again.</p>
        </div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="GET" class="sp-filter-grid" aria-label="Filter manageable accounts">
        <label>Search<input name="q" value="{{ request('q') }}" placeholder="Search name or email" aria-label="Search users"></label>
        <label>Role<select name="role_id"><option value="">All manageable roles</option>@foreach($roles as $role)<option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ $role->name }}</option>@endforeach</select></label>
        <label>School<select name="department_id"><option value="">All schools</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->name }}</option>@endforeach</select></label>
        <label>Office<select name="office_id"><option value="">All offices</option>@foreach($offices as $office)<option value="{{ $office->id }}" @selected((string) request('office_id') === (string) $office->id)>{{ $office->name }}</option>@endforeach</select></label>
        <label>Status<select name="status"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select></label>
        <div class="sp-filter-actions"><button class="sp-button sp-button-secondary" type="submit">Apply filters</button><a class="sp-button sp-button-secondary" href="{{ route('admin.users.index') }}">Clear</a></div>
    </form>
    <x-card title="Manageable accounts" :description="$users->total().' non-administrator account(s) match the current filters.'"><div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>School</th><th>Office</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    @forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role?->name }}</td><td>{{ $user->department?->name ?? 'Not assigned' }}</td><td>{{ $user->office?->name ?? 'Not assigned' }}</td><td><x-status-badge :tone="$user->active ? 'success' : 'neutral'">{{ $user->active ? 'Active' : 'Inactive' }}</x-status-badge></td><td><div class="sp-inline-actions"><a class="sp-button sp-button-secondary" href="{{ route('admin.users.edit',$user) }}">Edit</a>
    @if(!$user->is(auth()->user()))
        <form method="POST" action="{{ route('admin.users.toggle',$user) }}">@csrf @method('PATCH')<button class="sp-button sp-button-secondary" type="submit">{{ $user->active ? 'Deactivate' : 'Activate' }}</button></form>
    @endif
    </div></td></tr>
    @empty<tr><td colspan="7"><x-empty-state title="No manageable accounts" description="No non-administrator user accounts match these filters." /></td></tr>@endforelse</tbody></table></div>{{ $users->links() }}</x-card>
</x-layouts.app>
