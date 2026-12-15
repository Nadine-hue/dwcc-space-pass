<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Request as SpaceRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SchoolManagementTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        return User::factory()->create([
            'email' => 'school-management-admin@dwcc.edu.ph',
            'role_id' => Role::where('code', 'system_administrator')->value('id'),
        ]);
    }

    public function test_admin_can_create_edit_and_toggle_a_school_and_selectors_use_active_schools(): void
    {
        $admin = $this->admin();
        $schoolData = ['name' => 'Scalable Test School', 'code' => 'STS-'.strtoupper(substr(uniqid(), -6))];

        $this->actingAs($admin)->get(route('admin.departments.create'))
            ->assertOk()->assertSee('Add school');
        $this->actingAs($admin)->post(route('admin.departments.store'), $schoolData)
            ->assertRedirect(route('admin.departments.index'));
        $school = Department::where('code', $schoolData['code'])->firstOrFail();

        $this->app['auth']->logout();
        $this->get(route('register'))->assertOk()->assertSee($school->name);
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()->assertSee($school->name);

        $this->actingAs($admin)->put(route('admin.departments.update', $school), [
            'name' => 'Renamed Test School', 'code' => $schoolData['code'],
        ])->assertRedirect(route('admin.departments.index'));
        $school->refresh();
        $this->assertSame('Renamed Test School', $school->name);

        $this->actingAs($admin)->patch(route('admin.departments.toggle', $school))
            ->assertRedirect();
        $school->refresh();
        $this->assertFalse($school->active);
        $this->get(route('register'))->assertDontSee($school->name);
        $this->app['auth']->logout();
        $this->post(route('register'), [
            'name' => 'Inactive School Student', 'email' => 'inactive-school@dwcc.edu.ph',
            'department_id' => $school->id, 'password' => 'Password1', 'password_confirmation' => 'Password1',
        ])->assertSessionHasErrors('department_id');

        $this->actingAs($admin)->patch(route('admin.departments.toggle', $school));
        $this->assertTrue($school->refresh()->active);
    }

    public function test_school_name_and_code_must_be_unique(): void
    {
        $admin = $this->admin();
        $school = Department::firstOrFail();

        $this->actingAs($admin)->post(route('admin.departments.store'), [
            'name' => $school->name, 'code' => 'UNIQUE-'.strtoupper(substr(uniqid(), -6)),
        ])->assertSessionHasErrors('name');
        $this->actingAs($admin)->post(route('admin.departments.store'), [
            'name' => 'Unique Name '.uniqid(), 'code' => $school->code,
        ])->assertSessionHasErrors('code');
    }

    public function test_deactivation_is_blocked_when_active_dependencies_exist(): void
    {
        $admin = $this->admin();
        $school = Department::where('code', 'IT')->firstOrFail();
        User::factory()->create([
            'role_id' => Role::where('code', 'student')->value('id'),
            'department_id' => $school->id,
            'active' => true,
        ]);
        $users = $school->users()->count();
        $requests = $school->requests()->count();
        $assignments = $school->personnelAssignments()->count();

        $this->actingAs($admin)->patch(route('admin.departments.toggle', $school))
            ->assertSessionHasErrors('active');
        $this->assertTrue($school->refresh()->active);
        $this->assertSame($users, $school->users()->count());
        $this->assertSame($requests, $school->requests()->count());
        $this->assertSame($assignments, $school->personnelAssignments()->count());
    }

    public function test_deactivation_allows_only_inactive_accounts_and_completed_history_and_reactivation(): void
    {
        $admin = $this->admin();
        $school = Department::create(['name' => 'Historical School '.uniqid(), 'code' => 'HST-'.strtoupper(substr(uniqid(), -6)), 'active' => true]);
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->value('id'),
            'department_id' => $school->id,
            'active' => false,
        ]);
        SpaceRequest::create([
            'public_reference' => 'HIST-'.strtoupper(substr(uniqid(), -8)), 'type' => 'Facility',
            'requester_id' => $student->id, 'department_id' => $school->id, 'title' => 'Completed history',
            'applied_on' => now()->toDateString(), 'status' => 'Completed',
            'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student',
            'department_snapshot' => $school->code, 'completed_at' => now(),
        ]);

        $this->actingAs($admin)->patch(route('admin.departments.toggle', $school))->assertRedirect();
        $this->assertFalse($school->refresh()->active);
        $this->assertDatabaseHas('users', ['id' => $student->id, 'active' => false]);
        $this->assertDatabaseHas('requests', ['department_id' => $school->id, 'status' => 'Completed']);

        $this->actingAs($admin)->patch(route('admin.departments.toggle', $school))->assertRedirect();
        $this->assertTrue($school->refresh()->active);
    }
}
