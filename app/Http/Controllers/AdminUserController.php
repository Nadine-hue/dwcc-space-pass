<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use App\Services\AccountManagementService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    private const DEPARTMENT_ROLES = ['student', 'adviser', 'dean'];

    private const OFFICE_ROLES = ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'];

    private const ADMIN_CREATE_ROLES = ['adviser', 'dean', 'vpa', 'comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'];

    public function index(Request $request): Response
    {
        $users = User::whereDoesntHave('role', fn ($q) => $q->where('code', 'system_administrator'))
            ->with(['role', 'department', 'office'])
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($x) => $x->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')))
            ->when($request->filled('role_id'), fn ($q) => $q->where('role_id', (int) $request->role_id))
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', (int) $request->department_id))
            ->when($request->filled('office_id'), fn ($q) => $q->where('office_id', (int) $request->office_id))
            ->when(in_array($request->status, ['active', 'inactive'], true), fn ($q) => $q->where('active', $request->status === 'active'))
            ->latest()->paginate(15)->withQueryString();

        return response()->view('admin.users.index', compact('users') + $this->formOptions(), 200, [
            'Cache-Control' => 'no-store, private',
            'Pragma' => 'no-cache',
        ]);
    }

    public function management(Request $request): Response
    {
        abort_unless($request->user()->active && $request->user()->role?->code === 'system_administrator', 403);

        $tab = $request->string('tab')->toString();
        if (! in_array($tab, ['users', 'schools', 'offices'], true)) {
            $tab = 'users';
        }

        $users = User::query()->whereDoesntHave('role', fn ($query) => $query->where('code', 'system_administrator'))
            ->with(['role', 'department', 'office.parentOffice'])
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($search) => $search->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')))
            ->when($request->filled('role_id'), fn ($query) => $query->where('role_id', (int) $request->role_id))
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', (int) $request->department_id))
            ->when($request->filled('office_id'), fn ($query) => $query->where('office_id', (int) $request->office_id))
            ->when(in_array($request->status, ['active', 'inactive'], true), fn ($query) => $query->where('active', $request->status === 'active'))
            ->latest()->paginate(15)->withQueryString();

        $departments = Department::query()->withCount('users')
            ->with(['personnelAssignments' => fn ($query) => $query->where('active', true)->with(['user', 'role'])])
            ->when($request->filled('school_search'), fn ($query) => $query->where(fn ($search) => $search->where('name', 'like', '%'.$request->school_search.'%')->orWhere('code', 'like', '%'.$request->school_search.'%')))
            ->when(in_array($request->school_status, ['active', 'inactive'], true), fn ($query) => $query->where('active', $request->school_status === 'active'))
            ->orderBy('name')->get();
        $allDepartments = Department::query()->where('active', true)->orderBy('name')->get();

        $offices = Office::query()->with(['parentOffice', 'managerRole', 'childOffices'])->withCount(['users', 'resources'])
            ->when($request->filled('office_search'), fn ($query) => $query->where('name', 'like', '%'.$request->office_search.'%'))
            ->when($request->office_relationship === 'independent', fn ($query) => $query->whereNull('parent_office_id'))
            ->when($request->office_relationship === 'dependent', fn ($query) => $query->whereNotNull('parent_office_id'))
            ->orderBy('name')->get();
        $allOffices = Office::query()->where('active', true)->orderBy('name')->get();

        return response()->view('admin.management', [
            'tab' => $tab,
            'users' => $users,
            'departments' => $departments,
            'offices' => $offices,
            'allDepartments' => $allDepartments,
            'allOffices' => $allOffices,
            'allRoles' => Role::query()->orderBy('name')->get(),
        ] + $this->formOptions(), 200, ['Cache-Control' => 'no-store, private', 'Pragma' => 'no-cache']);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User] + $this->formOptions());
    }

    public function edit(User $user): View
    {
        $this->assertManageable($user);

        return view('admin.users.form', ['user' => $user] + $this->formOptions());
    }

    public function store(Request $request, AccountManagementService $service)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $this->resolveAccountType($request);
        $data = $request->validate($this->rules());
        $data = $this->normalizeAssignments($request, $data);
        $created = $service->createWithTemporaryPassword($data, $request->user());

        return redirect()->route('admin.users.index')
            ->with('status', 'Account created. Share the temporary password securely; it is shown only once.')
            ->with('temporary_password', $created['temporary_password'])
            ->with('temporary_password_account', $created['user']->email);
    }

    public function toggle(Request $request, User $user, AccountManagementService $service)
    {
        $this->assertManageable($user);
        abort_if($user->is($request->user()), 403, 'Use profile settings for your own account.');
        $service->setActive($user, ! $user->active, $request->user());

        return back()->with('status', 'Account status updated.');
    }

    public function update(Request $request, User $user, AccountManagementService $service)
    {
        $this->assertManageable($user);
        abort_if($user->is($request->user()), 403, 'Use profile settings for your own account.');
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $this->resolveAccountType($request, $user);
        $data = $request->validate($this->rules($user));
        $data = $this->normalizeAssignments($request, $data);
        $service->update($user, $data, $request->user());

        return redirect()->route('admin.users.index')->with('status', 'Account updated.');
    }

    private function rules(?User $user = null): array
    {
        $manageableRoles = self::ADMIN_CREATE_ROLES;
        if ($user?->role?->code === 'student') {
            $manageableRoles[] = 'student';
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'ends_with:@dwcc.edu.ph', Rule::unique('users', 'email')->ignore($user?->id)],
            'role_id' => ['required', Rule::exists('roles', 'id')->where(fn ($q) => $q->whereIn('code', $manageableRoles))],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
        ];
    }

    private function normalizeAssignments(Request $request, array $data): array
    {
        $role = Role::findOrFail($data['role_id']);
        $requiresDepartment = in_array($role->code, self::DEPARTMENT_ROLES, true);
        $requiresOffice = in_array($role->code, self::OFFICE_ROLES, true);

        if (! $requiresDepartment && $request->filled('department_id')) {
            throw ValidationException::withMessages(['department_id' => 'School is not applicable to this role.']);
        }

        $data['department_id'] = $requiresDepartment ? ($data['department_id'] ?? null) : null;

        if (! $requiresOffice && $request->filled('office_id')) {
            throw ValidationException::withMessages(['office_id' => 'Office is not applicable to this role.']);
        }

        if ($requiresOffice) {
            $mappedOffices = Office::query()->where('manager_role_id', $role->id)
                ->where('active', true)->orderBy('id')->get();
            if ($mappedOffices->isEmpty()) {
                throw ValidationException::withMessages(['office_id' => 'No active office is assigned to this role.']);
            }
            if ($request->filled('office_id')) {
                $mappedOffice = $mappedOffices->firstWhere('id', (int) $request->input('office_id'));
            } elseif ($mappedOffices->count() === 1) {
                $mappedOffice = $mappedOffices->first();
            } else {
                $mappedOffice = null;
            }
            if (! $mappedOffice) {
                throw ValidationException::withMessages(['office_id' => 'Select an active office assigned to this role.']);
            }
            $data['office_id'] = $mappedOffice->id;
        } else {
            $data['office_id'] = null;
        }

        return $data;
    }

    private function formOptions(): array
    {
        $officeRoles = self::OFFICE_ROLES;

        return [
            'roles' => $this->manageableRoles(),
            'departments' => Department::where('active', true)->orderBy('name')->get(),
            'offices' => Office::with('parentOffice')->where('active', true)->orderBy('name')->get(),
            'occupiedOfficeAssignments' => User::query()->whereNotNull('office_id')->where('active', true)
                ->whereHas('role', fn ($query) => $query->whereIn('code', $officeRoles))
                ->pluck('id', 'office_id'),
            'vpaAssignedUserId' => User::query()->where('active', true)->whereHas('role', fn ($query) => $query->where('code', 'vpa'))->value('id'),
        ];
    }

    private function resolveAccountType(Request $request, ?User $user = null): void
    {
        if (! $request->exists('account_type')) {
            return;
        }

        $types = ['adviser', 'dean', 'office_personnel', 'vpa'];
        if ($user?->role?->code === 'student') {
            $types[] = 'student';
        }
        $type = $request->validate(['account_type' => ['required', Rule::in($types)]])['account_type'];
        if ($type === 'student' && $user?->role?->code !== 'student') {
            throw ValidationException::withMessages(['account_type' => 'Student accounts can only be edited when they already exist.']);
        }
        if ($type === 'office_personnel') {
            $office = Office::query()->whereKey($request->input('office_id'))->where('active', true)->first();
            $role = $office?->managerRole;
            if (! $role || ! in_array($role->code, self::OFFICE_ROLES, true)) {
                throw ValidationException::withMessages(['office_id' => 'Select an active office with an assigned personnel role.']);
            }
        } else {
            $role = Role::query()->where('code', $type)->firstOrFail();
        }

        $request->merge(['role_id' => $role->id]);
    }

    private function manageableRoles()
    {
        return Role::whereIn('code', self::ADMIN_CREATE_ROLES)->orderBy('name')->get();
    }

    private function assertManageable(User $user): void
    {
        abort_if($user->role?->code === 'system_administrator', 404);
    }
}
