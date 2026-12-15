<x-layouts.app :title="$user->exists ? 'Edit account' : 'Create account'">
    @php
        $roleCode = $user->role?->code;
        $accountType = old('account_type', in_array($roleCode, ['student', 'adviser', 'dean', 'vpa'], true) ? $roleCode : ($roleCode ? 'office_personnel' : ''));
    @endphp
    <a class="sp-button sp-button-secondary sp-form-back" href="{{ route('admin.users.index') }}">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M5 12h14"/></svg>
        Back to User Management
    </a>
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Administration</p><h2>{{ $user->exists ? 'Edit account' : 'Create account' }}</h2></div></div>
    @if($errors->any())
        <div class="sp-alert sp-alert-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <x-card title="Account details">
        <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="sp-form" data-account-form data-current-user-id="{{ $user->id }}" data-vpa-assigned-user-id="{{ $vpaAssignedUserId }}">
            @csrf @if($user->exists) @method('PUT') @endif
            <label>Name<input name="name" value="{{ old('name', $user->name) }}" required></label>
            <label>Institutional email<input name="email" type="email" value="{{ old('email', $user->email) }}" required></label>
            <label for="account-type">Account type
                <select id="account-type" name="account_type" required data-account-type>
                    <option value="">Select account type</option>
                    @if($user->exists && $roleCode === 'student')<option value="student" @selected($accountType === 'student')>Student</option>@endif
                    <option value="adviser" @selected($accountType === 'adviser')>Adviser</option>
                    <option value="dean" @selected($accountType === 'dean')>Dean</option>
                    <option value="office_personnel" @selected($accountType === 'office_personnel')>Office Personnel</option>
                    <option value="vpa" data-vpa-option data-assigned-user-id="{{ $vpaAssignedUserId }}" @disabled($vpaAssignedUserId && $vpaAssignedUserId != $user->id) @selected($accountType === 'vpa')>Vice President of Administration{{ $vpaAssignedUserId && $vpaAssignedUserId != $user->id ? ' — Already assigned' : '' }}</option>
                </select>
            </label>
            <label for="account-department" data-department-field hidden>School
                <select id="account-department" name="department_id" data-department-select disabled>
                    <option value="">Select school</option>
                    @foreach($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id', $user->department_id)==$department->id)>{{ $department->name }}</option>@endforeach
                </select>
            </label>
            <div class="sp-form-assignment-field" data-office-field hidden>
                <label for="account-office" class="sp-form-field-label">Assigned Office</label>
                <select id="account-office" name="office_id" data-office-select disabled required>
                    <option value="">Select office</option>
                    @foreach($offices as $office)
                        @php($occupiedUserId = $occupiedOfficeAssignments[$office->id] ?? null)
                        <option value="{{ $office->id }}" data-manager-role-id="{{ $office->manager_role_id }}" data-parent-office="{{ $office->parentOffice?->name }}" data-occupied-user-id="{{ $occupiedUserId }}" @disabled($occupiedUserId && $occupiedUserId != $user->id) @selected(old('office_id', $user->office_id)==$office->id)>{{ $office->name }}{{ $office->parentOffice ? ' — under '.$office->parentOffice->name : '' }}{{ $occupiedUserId && $occupiedUserId != $user->id ? ' — Already assigned' : '' }}</option>
                    @endforeach
                </select>
                <div class="sp-form-assignment-field" data-office-type-field hidden><span class="sp-form-field-label">Office Type</span><p class="sp-form-readonly" data-office-type aria-live="polite"></p></div>
                <div class="sp-form-assignment-field" data-main-office-field hidden><span class="sp-form-field-label">Main Office</span><p class="sp-form-readonly" data-main-office aria-live="polite"></p></div>
                <p class="sp-help" data-office-assignment hidden></p>
            </div>
            @unless($user->exists)<p class="sp-help">A unique temporary password will be generated and shown once after the account is created. The account holder must change it at first sign-in.</p>@endunless
            <div class="sp-inline-actions"><x-button type="submit">{{ $user->exists ? 'Update account' : 'Create account' }}</x-button><a class="sp-button sp-button-secondary" href="{{ route('admin.users.index') }}">Cancel</a></div>
        </form>
    </x-card>
</x-layouts.app>
