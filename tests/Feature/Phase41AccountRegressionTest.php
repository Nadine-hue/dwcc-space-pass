<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase41AccountRegressionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_account_forms_are_dynamic_and_exclude_administrator_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'phase41-forms-admin@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
        $response = $this->actingAs($admin)->get('/admin/users/create');
        $response->assertOk();
        foreach (['adviser', 'dean', 'vpa', 'comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'] as $code) {
            $accountType = in_array($code, ['adviser', 'dean', 'vpa'], true) ? $code : 'office_personnel';
            $response->assertSee('option value="'.$accountType.'"', false);
        }
        $response->assertDontSee('option value="student"', false)
            ->assertDontSee('option value="vpaa"', false)
            ->assertDontSee('option value="system_administrator"', false)
            ->assertSee('data-vpa-option', false);
        foreach (Office::where('active', true)->get() as $office) {
            $response->assertSee('value="'.$office->id.'"', false);
        }
        $response->assertSee('Select school', false)
            ->assertSee('data-department-field', false)
            ->assertSee('data-office-field', false)
            ->assertSee('data-office-assignment', false)
            ->assertDontSee('>Not applicable<', false);

    }

    public function test_account_assignment_is_role_and_office_specific(): void
    {
        $admin = User::factory()->create([
            'email' => 'phase41-assignment-admin@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
        $role = Role::where('code', 'comlab')->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->where('active', true)->firstOrFail();
        $response = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Assigned COMLAB User',
            'email' => 'phase41-assigned-comlab@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'account_type' => 'office_personnel',
            'office_id' => $office->id,
        ]);
        $response->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['email' => 'phase41-assigned-comlab@dwcc.edu.ph', 'role_id' => $role->id, 'office_id' => $office->id]);
    }

    public function test_system_administrator_can_create_and_update_adviser_accounts(): void
    {
        $admin = User::factory()->create([
            'email' => 'phase41-adviser-admin@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
        $department = Department::create([
            'name' => 'Admin Adviser Test',
            'code' => 'ADMIN-ADVISER-TEST',
            'active' => true,
        ]);
        $adviser = Role::where('code', 'adviser')->firstOrFail();

        $this->actingAs($admin)->get('/admin/users/create')->assertOk()
            ->assertSee('option value="adviser"', false);
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Created Adviser',
            'email' => 'phase41-created-adviser@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'account_type' => 'adviser',
            'department_id' => $department->id,
        ])->assertRedirect('/admin/users');

        $user = User::where('email', 'phase41-created-adviser@dwcc.edu.ph')->firstOrFail();
        $this->actingAs($admin)->get('/admin/users/'.$user->id.'/edit')->assertOk()
            ->assertSee('option value="adviser"', false);
        $this->actingAs($admin)->put('/admin/users/'.$user->id, [
            'name' => 'Updated Adviser',
            'email' => $user->email,
            'account_type' => 'adviser',
            'department_id' => $department->id,
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Adviser',
            'role_id' => $adviser->id,
            'department_id' => $department->id,
        ]);
        $this->assertDatabaseHas('personnel_assignments', [
            'user_id' => $user->id,
            'role_id' => $adviser->id,
            'department_id' => $department->id,
            'active' => true,
        ]);
    }

    public function test_administrator_is_excluded_from_user_management_data_and_direct_assignment(): void
    {
        $admin = User::factory()->create([
            'email' => 'phase41-exclusion-admin@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
        $otherAdmin = User::factory()->create([
            'name' => 'Excluded Administrator',
            'email' => 'phase41-excluded@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
        $response = $this->actingAs($admin)->get('/admin/users?q=phase41-excluded');
        $response->assertOk()->assertDontSee($otherAdmin->email);
        $response->assertViewHas('users', fn ($users) => $users->total() === 0);
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Rejected Administrator',
            'email' => 'phase41-rejected-admin@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'role_id' => $otherAdmin->role_id,
        ])->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'phase41-rejected-admin@dwcc.edu.ph']);
    }

    public function test_tampered_department_and_office_assignments_are_rejected(): void
    {
        $admin = User::factory()->create([
            'email' => 'phase41-tamper-admin@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
        $departmentRole = Role::where('code', 'adviser')->firstOrFail();
        $officeRole = Role::where('code', 'comlab')->firstOrFail();
        $department = Department::query()->firstOrFail();
        $office = Office::where('manager_role_id', $officeRole->id)->where('active', true)->firstOrFail();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Tampered Department',
            'email' => 'phase41-tampered-department@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'account_type' => 'office_personnel',
            'department_id' => $department->id,
            'office_id' => $office->id,
        ])->assertSessionHasErrors('department_id');

        $unmappedOffice = Office::create(['name' => 'Phase41 Unmapped '.Str::random(8),
            'code' => 'P41-'.Str::upper(Str::random(8)), 'active' => true]);
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Tampered Office',
            'email' => 'phase41-tampered-office@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'account_type' => 'office_personnel',
            'office_id' => $unmappedOffice->id,
        ])->assertSessionHasErrors('office_id');

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Ignored Office',
            'email' => 'phase41-ignored-office@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'account_type' => 'adviser',
            'department_id' => $department->id,
            'office_id' => $office->id,
        ])->assertSessionHasErrors('office_id');
    }
}
