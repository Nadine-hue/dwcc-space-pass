<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\Department;
use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccountManagementService
{
    public function create(array $data, User $actor): User
    {
        return $this->createWithTemporaryPassword($data, $actor)['user'];
    }

    /** @return array{user: User, temporary_password: string} */
    public function createWithTemporaryPassword(array $data, User $actor): array
    {
        $temporaryPassword = Str::random(24);
        $user = DB::transaction(function () use ($data, $actor, $temporaryPassword) {
            $role = Role::lockForUpdate()->findOrFail($data['role_id']);
            $this->assertManageableRole($role);
            $this->validateAssignment($role, $data);
            $attributes = Arr::only($data, ['name', 'email', 'role_id', 'department_id', 'office_id']);
            $user = User::create($attributes + [
                'password' => $temporaryPassword,
                'active' => true,
                'must_change_password' => true,
            ]);
            $this->syncAssignment($user, $role, $data, $actor);
            $this->audit($actor, $user, 'account.created');

            return $user;
        });

        return ['user' => $user, 'temporary_password' => $temporaryPassword];
    }

    public function setActive(User $user, bool $active, User $actor): void
    {
        DB::transaction(function () use ($user, $active, $actor) {
            $locked = User::lockForUpdate()->findOrFail($user->id);
            if (! $active && $locked->role?->code === 'system_administrator' && $locked->active && User::where('role_id', $locked->role_id)->where('active', true)->where('id', '<>', $locked->id)->lockForUpdate()->doesntExist()) {
                $this->businessRule('active', 'The last active System Administrator cannot be deactivated.');
            }
            if ($locked->role?->code === 'system_administrator') {
                $this->businessRule('role_id', 'System Administrator accounts are managed only through secure provisioning commands.');
            }
            $role = Role::lockForUpdate()->findOrFail($locked->role_id);
            if ($active) {
                $this->validateAssignment($role, ['department_id' => $locked->department_id, 'office_id' => $locked->office_id], $locked->id);
                $this->activateAssignment($locked, $role, $actor);
            } else {
                PersonnelAssignment::where('user_id', $locked->id)->where('active', true)->update(['active' => false, 'ends_at' => now()]);
            }
            $locked->update(['active' => $active]);
            $this->audit($actor, $locked, $active ? 'account.activated' : 'account.deactivated');
        });
    }

    public function update(User $user, array $data, User $actor): User
    {
        return DB::transaction(function () use ($user, $data, $actor) {
            $locked = User::lockForUpdate()->findOrFail($user->id);
            $role = Role::lockForUpdate()->findOrFail($data['role_id']);
            if ($locked->role?->code === 'system_administrator' && $role->code !== 'system_administrator' && $locked->active && User::where('role_id', $locked->role_id)->where('active', true)->where('id', '<>', $locked->id)->lockForUpdate()->doesntExist()) {
                $this->businessRule('role_id', 'The last active System Administrator cannot be reassigned.');
            }
            if ($locked->role?->code === 'system_administrator') {
                $this->businessRule('role_id', 'System Administrator accounts are managed only through secure provisioning commands.');
            }
            $this->assertManageableRole($role, $locked->role?->code === 'student' && $role->code === 'student');
            $this->validateAssignment($role, $data, $locked->id);
            if ($locked->active) {
                PersonnelAssignment::where('user_id', $locked->id)->where('active', true)->update(['active' => false, 'ends_at' => now()]);
                $this->activateAssignment($locked, $role, $actor, $data);
            }
            $attributes = collect($data)->except('password', 'password_confirmation')->all();
            if (array_key_exists('email', $attributes) && $attributes['email'] !== $locked->email) {
                $attributes['email_verified_at'] = null;
                $attributes['remember_token'] = null;
                DB::table('sessions')->where('user_id', $locked->id)->delete();
            }
            $locked->forceFill($attributes)->save();
            $this->audit($actor, $locked, 'account.updated');

            return $locked->fresh();
        });
    }

    private function validateAssignment(Role $role, array $data, ?int $ignoreUser = null): void
    {
        $departmental = in_array($role->code, ['adviser', 'dean'], true);
        $departmentRequired = in_array($role->code, ['student', 'adviser', 'dean'], true);
        $officeBased = ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'];
        if ($departmentRequired && empty($data['department_id'])) {
            $this->businessRule('department_id', 'This role requires an active school.');
        }
        if (! empty($data['department_id'])) {
            $department = Department::lockForUpdate()->find($data['department_id']);
            if (! $department || ! $department->active) {
                $this->businessRule('department_id', 'Select an active school.');
            }
        }
        if (in_array($role->code, $officeBased, true) && empty($data['office_id'])) {
            $this->businessRule('office_id', 'Office personnel require an active mapped office.');
        }
        if (! empty($data['office_id'])) {
            $office = Office::lockForUpdate()->find($data['office_id']);
            if (! $office || ! $office->active) {
                $this->businessRule('office_id', 'Select an active office.');
            }
            if (in_array($role->code, $officeBased, true)) {
                $occupied = User::query()
                    ->where('office_id', $office->id)
                    ->where('active', true)
                    ->whereIn('role_id', Role::query()->whereIn('code', $officeBased)->select('id'))
                    ->when($ignoreUser, fn ($q) => $q->where('id', '<>', $ignoreUser))
                    ->lockForUpdate()
                    ->exists();
                if ($occupied) {
                    $this->businessRule('office_id', 'This office already has an active personnel account. Deactivate the existing account before assigning a new one.');
                }
            }
        }
        if ($departmental) {
            $exists = PersonnelAssignment::where('department_id', $data['department_id'])->where('role_id', $role->id)->where('active', true)->when($ignoreUser, fn ($q) => $q->where('user_id', '<>', $ignoreUser))->lockForUpdate()->exists();
            if ($exists) {
                $this->businessRule('department_id', 'This school already has an active assignment for that role.');
            }
        }
        if ($role->code === 'vpa') {
            $exists = User::query()->where('role_id', $role->id)->where('active', true)
                ->when($ignoreUser, fn ($q) => $q->where('id', '<>', $ignoreUser))
                ->lockForUpdate()->exists();
            if ($exists) {
                $this->businessRule('role_id', 'An active Vice President of Administration account already exists. Deactivate the existing account before assigning a new one.');
            }
        }
        if (! empty($data['office_id']) && in_array($role->code, $officeBased, true) && ! Office::whereKey($data['office_id'])->where('manager_role_id', $role->id)->exists()) {
            $this->businessRule('office_id', 'The selected office does not match the role.');
        }
    }

    private function assertManageableRole(Role $role, bool $allowExistingStudent = false): void
    {
        if ($allowExistingStudent && $role->code === 'student') {
            return;
        }
        if (! in_array($role->code, ['adviser', 'dean', 'vpa', 'comlab', 'isso',
            'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'], true)) {
            $this->businessRule('role_id', 'Only Advisers, Deans, VPA, and office personnel accounts can be created or reassigned here.');
        }
    }

    private function businessRule(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }

    private function syncAssignment(User $user, Role $role, array $data, User $actor): void
    {
        if (in_array($role->code, ['adviser', 'dean'], true)) {
            PersonnelAssignment::create(['department_id' => $data['department_id'], 'role_id' => $role->id, 'user_id' => $user->id, 'assigned_by' => $actor->id, 'active' => true, 'starts_at' => now()]);
        }
    }

    private function activateAssignment(User $user, Role $role, User $actor, ?array $data = null): void
    {
        $data ??= ['department_id' => $user->department_id];
        if (! in_array($role->code, ['adviser', 'dean'], true)) {
            return;
        }
        $existing = PersonnelAssignment::where('user_id', $user->id)->where('role_id', $role->id)->where('department_id', $data['department_id'])->latest('id')->first();
        if ($existing) {
            $existing->update(['active' => true, 'ends_at' => null, 'assigned_by' => $actor->id]);

            return;
        }
        PersonnelAssignment::create(['department_id' => $data['department_id'], 'role_id' => $role->id, 'user_id' => $user->id, 'assigned_by' => $actor->id, 'active' => true, 'starts_at' => now()]);
    }

    private function audit(User $actor, User $subject, string $action): void
    {
        AuditEvent::create(['actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code, 'actor_department_snapshot' => $actor->department?->code, 'action' => $action, 'auditable_type' => User::class, 'auditable_id' => $subject->id, 'outcome' => 'success', 'details' => ['subject_user_id' => $subject->id], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
    }
}
