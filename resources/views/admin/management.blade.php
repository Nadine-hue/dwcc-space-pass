<x-layouts.app title="Management">


    @php
        $activeTab = $tab ?? 'users';
        $officeChildren = $offices->groupBy('parent_office_id');
        $officeTree = [];
        $walkOffices = function ($parentId, $depth = 0) use (&$walkOffices, &$officeTree, $officeChildren): void {
            foreach ($officeChildren->get($parentId, collect())->sortBy('name') as $office) {
                $officeTree[] = ['office' => $office, 'depth' => $depth];
                $walkOffices($office->id, $depth + 1);
            }
        };
        foreach ($offices->whereNull('parent_office_id')->sortBy('name') as $rootOffice) {
            $officeTree[] = ['office' => $rootOffice, 'depth' => 0];
            $walkOffices($rootOffice->id, 1);
        }
        foreach ($offices->sortBy('name') as $office) {
            if (! collect($officeTree)->contains(fn ($entry) => $entry['office']->id === $office->id)) {
                $officeTree[] = ['office' => $office, 'depth' => 0];
            }
        }
    @endphp

    <div class="management-workspace" data-management-workspace>
        <div class="management-header">
            @include('components.admin-management-tabs', ['activeTab' => $activeTab])
            <button class="management-button management-button-primary management-add-user" type="button" data-management-create>+ Add User</button>
        </div>

        @if(session('status'))
            <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="sp-alert sp-alert-error" role="alert">
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="management-panel {{ $activeTab === 'users' ? '' : '' }}" data-management-panel="users" @if($activeTab !== 'users') hidden @endif>
            <form method="GET" action="{{ route('admin.management.index') }}" class="sp-filter-bar management-filter-bar" data-management-filter="users" data-auto-submit>
                <input type="hidden" name="tab" value="users">
                <input class="management-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email..." aria-label="Search name or email" data-user-filter="search">
                <select name="role_id" aria-label="Role" data-user-filter="role"><option value="">All roles</option>@foreach($allRoles as $role)<option value="{{ $role->id }}" @selected((string)request('role_id') === (string)$role->id)>{{ $role->name }}</option>@endforeach</select>
                <select name="department_id" aria-label="School" data-user-filter="school"><option value="">All schools</option>@foreach($allDepartments as $department)<option value="{{ $department->id }}" @selected((string)request('department_id') === (string)$department->id)>{{ $department->name }}</option>@endforeach</select>
                <select name="office_id" aria-label="Office" data-user-filter="office"><option value="">All offices</option>@foreach($allOffices as $office)<option value="{{ $office->id }}" @selected((string)request('office_id') === (string)$office->id)>{{ $office->name }}</option>@endforeach</select>
                <select name="status" aria-label="Status" data-user-filter="status"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select>
                @if(filled(request('q')) || filled(request('role_id')) || filled(request('department_id')) || filled(request('office_id')) || filled(request('status')))
                    <a class="management-clear" href="{{ route('admin.management.index', ['tab' => 'users']) }}">Clear</a>
                @endif
            </form>
            <div class="management-card">
                <div class="sp-table-wrap">
                    <table class="management-table" aria-label="Manageable accounts">
                        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>School</th><th>Office</th><th>Status</th><th style="text-align:right">Actions</th></tr></thead>
                        <tbody>
                        @forelse($users as $managedUser)
                            @php
                                $accountType = in_array($managedUser->role?->code, ['student','adviser','dean','vpa'], true) ? $managedUser->role->code : 'office_personnel';
                                $canEditUser = in_array($managedUser->role?->code, ['student','adviser','dean','vpa','comlab','isso','properties_personnel','gs_supervisor','isso_lights_sounds'], true);
                            @endphp
                            <tr data-user-row data-name="{{ strtolower($managedUser->name) }}" data-email="{{ strtolower($managedUser->email) }}" data-role="{{ $managedUser->role_id }}" data-school="{{ $managedUser->department_id }}" data-office="{{ $managedUser->office_id }}" data-status="{{ $managedUser->active ? 'active' : 'inactive' }}">
                                <td><div class="user-identity"><span class="user-avatar" aria-hidden="true">{{ strtoupper(mb_substr($managedUser->name, 0, 1)) }}</span><strong>{{ $managedUser->name }}</strong></div></td>
                                <td>{{ $managedUser->email }}</td>
                                @php
                                    $roleCode = $managedUser->role?->code;
                                    $roleClass = in_array($roleCode, ['student','adviser','dean','vpa'], true) ? 'role-'.$roleCode : 'role-office';
                                @endphp
                                <td><span class="role-pill {{ $roleClass }}">{{ $managedUser->role?->name ?? 'Not assigned' }}</span></td>
                                <td class="{{ $managedUser->department ? '' : 'muted' }}">{{ $managedUser->department?->name ?? 'Not assigned' }}</td>
                                <td class="{{ $managedUser->office ? '' : 'muted' }}">{{ $managedUser->office?->name ?? 'Not assigned' }}</td>
                                <td><span class="status-badge {{ $managedUser->active ? 'is-active' : 'is-inactive' }}">{{ $managedUser->active ? 'Active' : 'Inactive' }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        @if($canEditUser)
                                            <button class="ghost-action" type="button" data-edit-user
                                                data-action="{{ route('admin.users.update', $managedUser) }}"
                                                data-name="{{ $managedUser->name }}"
                                                data-email="{{ $managedUser->email }}"
                                                data-account-type="{{ $accountType }}"
                                                data-department="{{ $managedUser->department_id }}"
                                                data-office="{{ $managedUser->office_id }}">Edit</button>
                                        @endif
                                        @if(!$managedUser->active && !$managedUser->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.toggle', $managedUser) }}">
                                                @csrf @method('PATCH')
                                                <button class="ghost-action is-success" type="submit">Activate</button>
                                            </form>
                                        @elseif($managedUser->active && !$managedUser->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.toggle', $managedUser) }}">
                                                @csrf @method('PATCH')
                                                <button class="ghost-action is-danger" type="submit">Deactivate</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="management-empty">No manageable accounts match this view.</div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users instanceof \Illuminate\Contracts\Pagination\Paginator)
                    <div class="management-table-footer">
                        <span>Showing {{ $users->firstItem() ?? 0 }}&ndash;{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} accounts</span>
                        <nav aria-label="User pages">{{ $users->links() }}</nav>
                    </div>
                @endif
            </div>
        </section>
        <section class="management-panel" data-management-panel="schools" @if($activeTab !== 'schools') hidden @endif>
            <form method="GET" action="{{ route('admin.management.index') }}" class="sp-filter-bar management-filter-bar" data-management-filter="schools" data-auto-submit>
                <input type="hidden" name="tab" value="schools">
                <input class="management-search" type="search" name="school_search" value="{{ request('school_search') }}" placeholder="Search school name or code..." aria-label="Search school name or code" data-school-filter="search">
                <select name="school_status" aria-label="Status" data-school-filter="status"><option value="">All statuses</option><option value="active" @selected(request('school_status') === 'active')>Active</option><option value="inactive" @selected(request('school_status') === 'inactive')>Inactive</option></select>
                @if(filled(request('school_search')) || filled(request('school_status')))
                    <a class="management-clear" href="{{ route('admin.management.index', ['tab' => 'schools']) }}">Clear</a>
                @endif
            </form>
            <div class="management-card">
                <div class="sp-table-wrap">
                    <table class="management-table" aria-label="Schools">
                        <thead><tr><th>School Code</th><th>School Name</th><th>Total Accounts</th><th>Registered Advisers</th><th>Assigned Dean</th><th>Status</th><th style="text-align:right">Actions</th></tr></thead>
                        <tbody>
                        @forelse($departments as $department)
                            @php
                                $activeAssignments = $department->personnelAssignments->filter(fn ($assignment) => $assignment->user?->active);
                                $adviser = $activeAssignments->first(fn ($assignment) => $assignment->role?->code === 'adviser')?->user?->name;
                                $dean = $activeAssignments->first(fn ($assignment) => $assignment->role?->code === 'dean')?->user?->name;
                            @endphp
                            <tr data-school-row data-name="{{ strtolower($department->name) }}" data-code="{{ strtolower($department->code) }}" data-status="{{ $department->active ? 'active' : 'inactive' }}">
                                <td><span class="code-badge">{{ $department->code }}</span></td>
                                <td><strong>{{ $department->name }}</strong></td>
                                <td class="management-count">{{ $department->users_count }}</td>
                                <td class="muted">{{ $adviser ?? 'Not assigned' }}</td>
                                <td class="muted">{{ $dean ?? 'Not assigned' }}</td>
                                <td><span class="status-badge {{ $department->active ? 'is-active' : 'is-inactive' }}">{{ $department->active ? 'Active' : 'Inactive' }}</span></td>
                                <td><div class="row-actions"><button class="ghost-action" type="button" data-edit-school data-action="{{ route('admin.departments.update', $department) }}" data-name="{{ $department->name }}" data-code="{{ $department->code }}">Edit</button><form method="POST" action="{{ route('admin.departments.toggle', $department) }}">@csrf @method('PATCH')<button class="ghost-action {{ $department->active ? 'is-danger' : 'is-success' }}" type="submit">{{ $department->active ? 'Deactivate' : 'Activate' }}</button></form></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="management-empty">No schools are configured.</div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="management-table-meta">Showing {{ $departments->isEmpty() ? 0 : 1 }}&ndash;{{ $departments->count() }} of {{ $departments->count() }} schools</div>
            </div>
        </section>

        <section class="management-panel" data-management-panel="offices" @if($activeTab !== 'offices') hidden @endif>
            <form method="GET" action="{{ route('admin.management.index') }}" class="sp-filter-bar management-filter-bar" data-management-filter="offices" data-auto-submit>
                <input type="hidden" name="tab" value="offices">
                <input class="management-search" type="search" name="office_search" value="{{ request('office_search') }}" placeholder="Search office name..." aria-label="Search office name" data-office-filter="search">
                <select name="office_relationship" aria-label="Relationship" data-office-filter="relationship"><option value="">All relationships</option><option value="independent" @selected(request('office_relationship') === 'independent')>Independent</option><option value="dependent" @selected(request('office_relationship') === 'dependent')>Dependent</option></select>
                @if(filled(request('office_search')) || filled(request('office_relationship')))
                    <a class="management-clear" href="{{ route('admin.management.index', ['tab' => 'offices']) }}">Clear</a>
                @endif
            </form>
            <div class="management-card">
                <div class="sp-table-wrap">
                    <table class="management-table" aria-label="Offices">
                        <thead><tr><th>Office Name</th><th>Relationship</th><th>Assigned Role</th><th>Accounts</th><th>Resources</th><th style="text-align:right">Actions</th></tr></thead>
                        <tbody>
                        @forelse($officeTree as $entry)
                            @php
                                $office = $entry['office'];
                                $depth = $entry['depth'];
                            @endphp
                            <tr data-office-row data-name="{{ strtolower($office->name) }}" data-relationship="{{ $office->parent_office_id ? 'dependent' : 'independent' }}">
                                <td><strong class="{{ $depth > 0 ? 'office-dependent' : '' }}">{{ $office->name }}</strong></td>
                                <td><span class="relationship-badge {{ $office->parent_office_id ? 'is-dependent' : '' }}">{{ $office->parent_office_id ? 'Under: '.$office->parentOffice?->name : 'Independent' }}</span></td>
                                <td class="muted">{{ $office->managerRole?->name ?? 'Not assigned' }}</td>
                                <td class="management-count">{{ $office->users_count }}</td>
                                <td class="management-count">{{ $office->resources_count }}</td>
                                <td><div class="row-actions"><button class="ghost-action" type="button" data-edit-office data-action="{{ route('admin.offices.update', $office) }}" data-office-id="{{ $office->id }}" data-name="{{ $office->name }}" data-parent="{{ $office->parent_office_id }}">Edit</button></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="management-empty">No offices are configured.</div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="management-table-meta">Showing {{ count($officeTree) === 0 ? 0 : 1 }}&ndash;{{ count($officeTree) }} of {{ count($officeTree) }} offices</div>
            </div>
        </section>

    <dialog class="management-dialog" data-management-dialog="user" aria-labelledby="management-user-dialog-title">
        <div class="management-dialog-header"><h2 id="management-user-dialog-title">Create Account</h2><button class="management-dialog-close" type="button" data-management-close aria-label="Close dialog">&times;</button></div>
        <form class="management-form" method="POST" action="{{ route('admin.users.store') }}" data-management-user-form>
            @csrf
            <input type="hidden" name="_method" value="POST" data-management-method>
            <label>Full Name <span class="required-mark">*</span><input name="name" required maxlength="255" placeholder="Juan Dela Cruz"></label>
            <label>Institutional Email <span class="required-mark">*</span><input name="email" type="email" required pattern=".+@dwcc\.edu\.ph" placeholder="name@dwcc.edu.ph"></label>
            <label>Account Type <span class="required-mark">*</span>
                <select name="account_type" required data-management-account-type>
                    <option value="">Select account type</option>
                    <option value="student" data-management-student-option hidden disabled>Student</option>
                    <option value="office_personnel">Office Personnel</option>
                    <option value="adviser">Adviser</option>
                    <option value="dean">Dean</option>
                    <option value="vpa">VPA</option>
                </select>
            </label>
            <label data-management-user-department hidden>School <span class="required-mark">*</span><select name="department_id" data-management-user-department-select><option value="">Select school</option>@foreach($allDepartments as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach</select></label>
            <label data-management-user-office hidden>Office <span class="required-mark">*</span><select name="office_id" data-management-user-office-select><option value="">Select office</option>@foreach($allOffices as $office)<option value="{{ $office->id }}">{{ $office->name }}</option>@endforeach</select></label>
            <div class="management-dialog-footer"><button class="management-button management-button-secondary" type="button" data-management-cancel>Cancel</button><button class="management-button management-button-primary" type="submit" data-management-submit>Create Account</button></div>
        </form>
    </dialog>

    <dialog class="management-dialog" data-management-dialog="school" aria-labelledby="management-school-dialog-title">
        <div class="management-dialog-header"><h2 id="management-school-dialog-title">Add School</h2><button class="management-dialog-close" type="button" data-management-close aria-label="Close dialog">&times;</button></div>
        <form class="management-form" method="POST" action="{{ route('admin.departments.store') }}" data-management-school-form>
            @csrf
            <input type="hidden" name="_method" value="POST" data-management-method>
            <label>School Name <span class="required-mark">*</span><input name="name" required maxlength="150" placeholder="School of Information Technology"></label>
            <label>School Code <span class="required-mark">*</span><input name="code" required maxlength="50" data-uppercase-code placeholder="SIT"></label>
            <div class="management-dialog-footer"><button class="management-button management-button-secondary" type="button" data-management-cancel>Cancel</button><button class="management-button management-button-primary" type="submit" data-management-submit>Add School</button></div>
        </form>
    </dialog>

    <dialog class="management-dialog" data-management-dialog="office" aria-labelledby="management-office-dialog-title">
        <div class="management-dialog-header"><h2 id="management-office-dialog-title">Add Office</h2><button class="management-dialog-close" type="button" data-management-close aria-label="Close dialog">&times;</button></div>
        <form class="management-form" method="POST" action="{{ route('admin.offices.store') }}" data-management-office-form>
            @csrf
            <input type="hidden" name="_method" value="POST" data-management-method>
            <label>Office Name <span class="required-mark">*</span><input name="name" required maxlength="150" placeholder="Student Affairs Office"></label>
            <span class="management-field-group-label">Relationship Type <span class="required-mark">*</span></span>
            <div class="relationship-toggle">
                <label><input type="radio" name="relationship_type" value="independent" checked data-office-relationship-independent> Independent</label>
                <label><input type="radio" name="relationship_type" value="dependent" data-office-relationship-dependent> Dependent</label>
            </div>
            <label data-management-office-parent hidden>Parent Office <span class="required-mark">*</span><select name="parent_office_id" data-management-office-parent-select><option value="">Select parent office</option>@foreach($allOffices as $office)<option value="{{ $office->id }}">{{ $office->name }}</option>@endforeach</select></label>
            <div class="management-dialog-footer"><button class="management-button management-button-secondary" type="button" data-management-cancel>Cancel</button><button class="management-button management-button-primary" type="submit" data-management-submit>Add Office</button></div>
        </form>
    </dialog>

    <dialog class="management-dialog management-discard-dialog" data-management-discard-dialog aria-labelledby="management-discard-title">
        <div class="management-dialog-header"><h2 id="management-discard-title">Discard unsaved changes?</h2></div>
        <div class="management-discard-body"><p>Your changes have not been saved.</p></div>
        <div class="management-dialog-footer management-discard-footer">
            <button class="management-button management-button-secondary" type="button" data-management-discard-cancel autofocus>Continue editing</button>
            <button class="management-button management-button-danger" type="button" data-management-discard-confirm>Discard changes</button>
        </div>
    </dialog>
    </div>

    @push('scripts')
        <script>
            (() => {
                const workspace = document.querySelector('[data-management-workspace]');
                if (!workspace) return;

                const createButton = workspace.querySelector('[data-management-create]');
                const tabs = [...workspace.querySelectorAll('[data-management-tab]')];
                const panels = [...workspace.querySelectorAll('[data-management-panel]')];
                let activeTab = '{{ $activeTab }}';
                const createLabels = { users: '+ Add User', schools: '+ Add School', offices: '+ Add Office' };
                const syncCreateButton = () => {
                    const label = createLabels[activeTab];
                    createButton.hidden = !label;
                    if (label) createButton.textContent = label;
                };

                const setTab = (tab, updateUrl = true) => {
                    activeTab = tab;
                    tabs.forEach(button => {
                        const active = button.dataset.managementTab === tab;
                        button.classList.toggle('is-active', active);
                        button.setAttribute('aria-selected', String(active));
                    });
                    panels.forEach(panel => panel.hidden = panel.dataset.managementPanel !== tab);
                    syncCreateButton();
                    if (updateUrl) history.replaceState({}, '', `{{ route('admin.management.index') }}?tab=${tab}`);
                };

                tabs.forEach(tab => tab.addEventListener('click', () => setTab(tab.dataset.managementTab)));

                const setupFilters = (panelName, filterMap, rowSelector) => {
                    const panel = workspace.querySelector(`[data-management-panel="${panelName}"]`);
                    const inputs = [...panel.querySelectorAll('[data-' + panelName.slice(0,-1) + '-filter]')];
                    const clear = panel.querySelector('[data-management-clear]');
                    const rows = [...panel.querySelectorAll(rowSelector)];
                    const readFilters = () => Object.fromEntries(inputs.map(input => [input.dataset[panelName === 'users' ? 'userFilter' : panelName === 'schools' ? 'schoolFilter' : 'officeFilter'], input.value.trim().toLowerCase()]));
                    const apply = () => {
                        const filters = readFilters();
                        let active = false;
                        rows.forEach(row => {
                            const matches = Object.entries(filters).every(([key, value]) => {
                                if (!value) return true;
                                if (key === 'search') {
                                    const text = panelName === 'schools' ? `${row.dataset.name} ${row.dataset.code}` : `${row.dataset.name} ${row.dataset.email || ''}`;
                                    return text.includes(value);
                                }
                                return row.dataset[key] === value;
                            });
                            row.hidden = !matches;
                            if (Object.values(filters).some(Boolean)) active = true;
                        });
                        if (clear) clear.hidden = !active;
                    };
                    inputs.forEach(input => {
                        input.addEventListener('input', apply);
                        input.addEventListener('change', apply);
                    });
                    clear?.addEventListener('click', () => { inputs.forEach(input => input.value = ''); apply(); });
                };

                setupFilters('users', null, '[data-user-row]');
                setupFilters('schools', null, '[data-school-row]');
                setupFilters('offices', null, '[data-office-row]');

                const dialogs = [...document.querySelectorAll('[data-management-dialog]')];
                let activeDirtyDialog = null;
                let pendingCloseDialog = null;
                const discardDialog = document.querySelector('[data-management-discard-dialog]');
                const openDialog = dialog => { activeDirtyDialog = null; dialog.showModal(); };
                const closeSafely = dialog => {
                    if (activeDirtyDialog === dialog && dialog.querySelector('form')?.dataset.modified === 'true') {
                        pendingCloseDialog = dialog;
                        discardDialog.showModal();
                        return;
                    }
                    dialog.close();
                };
                discardDialog.querySelector('[data-management-discard-cancel]').addEventListener('click', () => {
                    pendingCloseDialog = null;
                    discardDialog.close();
                });
                discardDialog.querySelector('[data-management-discard-confirm]').addEventListener('click', () => {
                    const dialog = pendingCloseDialog;
                    pendingCloseDialog = null;
                    activeDirtyDialog = null;
                    discardDialog.close();
                    dialog?.close();
                });
                discardDialog.addEventListener('cancel', () => { pendingCloseDialog = null; });
                discardDialog.addEventListener('click', event => {
                    if (event.target === discardDialog) { pendingCloseDialog = null; discardDialog.close(); }
                });
                dialogs.forEach(dialog => {
                    const form = dialog.querySelector('form');
                    form?.addEventListener('input', () => { form.dataset.modified = 'true'; activeDirtyDialog = dialog; });
                    form?.addEventListener('change', () => { form.dataset.modified = 'true'; activeDirtyDialog = dialog; });
                    dialog.querySelectorAll('[data-management-close],[data-management-cancel]').forEach(button => button.addEventListener('click', () => closeSafely(dialog)));
                    dialog.addEventListener('click', event => { if (event.target === dialog) closeSafely(dialog); });
                    dialog.addEventListener('cancel', event => { event.preventDefault(); closeSafely(dialog); });
                });

                const userDialog = document.querySelector('[data-management-dialog="user"]');
                const userForm = userDialog.querySelector('[data-management-user-form]');
                const accountType = userForm.querySelector('[data-management-account-type]');
                const studentOption = accountType.querySelector('[data-management-student-option]');
                const departmentField = userForm.querySelector('[data-management-user-department]');
                const departmentSelect = userForm.querySelector('[data-management-user-department-select]');
                const officeField = userForm.querySelector('[data-management-user-office]');
                const officeSelect = userForm.querySelector('[data-management-user-office-select]');
                const syncUserFields = () => {
                    const type = accountType.value;
                    const needsDepartment = type === 'student' || type === 'adviser' || type === 'dean';
                    const needsOffice = type === 'office_personnel';
                    departmentField.hidden = !needsDepartment;
                    departmentSelect.disabled = !needsDepartment;
                    departmentSelect.required = needsDepartment;
                    officeField.hidden = !needsOffice;
                    officeSelect.disabled = !needsOffice;
                    officeSelect.required = needsOffice;
                };
                accountType.addEventListener('change', syncUserFields);
                createButton?.addEventListener('click', () => {
                    if (activeTab === 'users') {
                        userForm.reset(); userForm.dataset.modified = 'false'; activeDirtyDialog = null;
                        studentOption.hidden = true; studentOption.disabled = true;
                        userForm.action = '{{ route('admin.users.store') }}';
                        userForm.querySelector('[data-management-method]').value = 'POST';
                        userDialog.querySelector('h2').textContent = 'Create Account';
                        userForm.querySelector('[data-management-submit]').textContent = 'Create Account';
                        syncUserFields(); openDialog(userDialog); userForm.querySelector('[name="name"]').focus();
                    } else if (activeTab === 'schools') {
                        const dialog = document.querySelector('[data-management-dialog="school"]');
                        const form = dialog.querySelector('form'); form.reset(); form.dataset.modified = 'false';
                        form.action = '{{ route('admin.departments.store') }}'; form.querySelector('[data-management-method]').value = 'POST';
                        dialog.querySelector('h2').textContent = 'Add School'; form.querySelector('[data-management-submit]').textContent = 'Add School';
                        openDialog(dialog); form.querySelector('[name="name"]').focus();
                    } else {
                        const dialog = document.querySelector('[data-management-dialog="office"]');
                        const form = dialog.querySelector('form'); form.reset(); form.dataset.modified = 'false';
                        form.action = '{{ route('admin.offices.store') }}'; form.querySelector('[data-management-method]').value = 'POST';
                        dialog.querySelector('h2').textContent = 'Add Office'; form.querySelector('[data-management-submit]').textContent = 'Add Office';
                        syncOfficeFields(form); openDialog(dialog); form.querySelector('[name="name"]').focus();
                    }
                });

                workspace.querySelectorAll('[data-edit-user]').forEach(button => button.addEventListener('click', () => {
                    userForm.reset(); userForm.dataset.modified = 'false'; activeDirtyDialog = null;
                    userForm.action = button.dataset.action;
                    userForm.querySelector('[data-management-method]').value = 'PUT';
                    userForm.elements.name.value = button.dataset.name;
                    userForm.elements.email.value = button.dataset.email;
                    const editingStudent = button.dataset.accountType === 'student';
                    studentOption.hidden = !editingStudent; studentOption.disabled = !editingStudent;
                    accountType.value = button.dataset.accountType;
                    departmentSelect.value = button.dataset.department || '';
                    officeSelect.value = button.dataset.office || '';
                    syncUserFields();
                    userDialog.querySelector('h2').textContent = 'Edit User';
                    userForm.querySelector('[data-management-submit]').textContent = 'Update Account';
                    openDialog(userDialog); userForm.querySelector('[name="name"]').focus();
                }));

                document.querySelectorAll('[data-uppercase-code]').forEach(input => input.addEventListener('input', () => { input.value = input.value.toUpperCase(); }));
                workspace.querySelectorAll('[data-edit-school]').forEach(button => button.addEventListener('click', () => {
                    const dialog = document.querySelector('[data-management-dialog="school"]'); const form = dialog.querySelector('form');
                    form.reset(); form.dataset.modified = 'false'; form.action = button.dataset.action; form.querySelector('[data-management-method]').value = 'PUT';
                    form.elements.name.value = button.dataset.name; form.elements.code.value = button.dataset.code;
                    dialog.querySelector('h2').textContent = 'Edit School'; form.querySelector('[data-management-submit]').textContent = 'Save Changes';
                    openDialog(dialog); form.elements.name.focus();
                }));

                const syncOfficeFields = form => {
                    const dependent = form.querySelector('[data-office-relationship-dependent]').checked;
                    const parentField = form.querySelector('[data-management-office-parent]');
                    const parentSelect = form.querySelector('[data-management-office-parent-select]');
                    parentField.hidden = !dependent; parentSelect.required = dependent; parentSelect.disabled = !dependent;
                };
                workspace.querySelectorAll('[data-edit-office]').forEach(button => button.addEventListener('click', () => {
                    const dialog = document.querySelector('[data-management-dialog="office"]'); const form = dialog.querySelector('form');
                    form.reset(); form.dataset.modified = 'false'; form.action = button.dataset.action; form.querySelector('[data-management-method]').value = 'PUT';
                    form.elements.name.value = button.dataset.name;
                    const dependent = Boolean(button.dataset.parent);
                    form.querySelector('[data-office-relationship-dependent]').checked = dependent;
                    form.querySelector('[data-office-relationship-independent]').checked = !dependent;
                    form.querySelector('[data-management-office-parent-select]').value = button.dataset.parent || '';
                    [...form.querySelector('[data-management-office-parent-select]').options].forEach(option => { option.disabled = option.value === button.dataset.officeId; });
                    syncOfficeFields(form);
                    dialog.querySelector('h2').textContent = 'Edit Office'; form.querySelector('[data-management-submit]').textContent = 'Save Changes';
                    openDialog(dialog); form.elements.name.focus();
                }));
                document.querySelectorAll('[data-office-relationship-independent],[data-office-relationship-dependent]').forEach(radio => radio.addEventListener('change', () => {
                    const form = radio.closest('form'); syncOfficeFields(form);
                }));

                setTab(activeTab, false);
            })();
        </script>
    @endpush
</x-layouts.app>
