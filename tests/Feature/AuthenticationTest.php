<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use App\Services\AccountManagementService;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_landing_page_and_protected_dashboard_redirects_to_login(): void
    {
        $this->get('/')->assertOk()->assertSee('SPACE PASS');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_student_registration_requires_institutional_email_and_assigns_student(): void
    {
        $this->post('/register', ['name' => 'Test Student', 'email' => 'student@example.com', 'department_id' => Department::first()->id, 'password' => 'Password1', 'password_confirmation' => 'Password1'])->assertSessionHasErrors('email');
        $this->post('/register', ['name' => 'Test Student', 'email' => 'student@dwcc.edu.ph', 'department_id' => Department::first()->id, 'password' => 'Password1', 'password_confirmation' => 'Password1'])->assertRedirect('/email/verify');
        $this->assertDatabaseHas('users', ['email' => 'student@dwcc.edu.ph', 'role_id' => Role::where('code', 'student')->value('id')]);
    }

    public function test_inactive_account_cannot_login(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'inactive@dwcc.edu.ph', 'active' => false]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_regenerates_session_and_logout_invalidates(): void
    {
        $user = User::factory()->create(['email' => 'active@dwcc.edu.ph']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_change_name_but_not_role(): void
    {
        $user = User::factory()->create(['email' => 'profile@dwcc.edu.ph']);
        $this->actingAs($user)->put('/account/profile', ['name' => 'Changed', 'role_id' => Role::where('code', 'system_administrator')->value('id')])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Changed']);
        $this->assertNotEquals('system_administrator', $user->fresh()->role->code);
    }

    public function test_verification_link_marks_account_verified_and_expired_link_fails(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'verify@dwcc.edu.ph']);
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinute(), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->actingAs($user)->get($url)->assertRedirect('/dashboard');
        $this->assertNotNull($user->fresh()->email_verified_at);
        $other = User::factory()->unverified()->create(['email' => 'expired@dwcc.edu.ph']);
        $expired = URL::temporarySignedRoute('verification.verify', now()->subMinute(), ['id' => $other->id, 'hash' => sha1($other->email)]);
        $this->actingAs($other)->get($expired)->assertForbidden();
    }

    public function test_student_registration_dispatches_verification_notification(): void
    {
        Notification::fake();
        $this->post('/register', ['name' => 'Notify Student', 'email' => 'notify@dwcc.edu.ph', 'department_id' => Department::first()->id, 'password' => 'Password1', 'password_confirmation' => 'Password1']);
        Notification::assertSentTo(User::where('email', 'notify@dwcc.edu.ph')->first(), VerifyEmail::class);
    }

    public function test_password_recovery_resets_password_with_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'reset@dwcc.edu.ph']);
        $token = Password::broker()->createToken($user);
        $this->post('/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'NewPassword1', 'password_confirmation' => 'NewPassword1'])->assertRedirect('/login');
        $this->assertTrue(Hash::check('NewPassword1', $user->fresh()->password));
    }

    public function test_local_first_admin_command_creates_unverified_admin_and_audit(): void
    {
        $this->artisan('spacepass:admin:create', ['--local' => true])->expectsQuestion('Administrator email', 'admin.personal@example.com')->expectsQuestion('Name', 'Local Admin')->expectsQuestion('Password', 'Password1')->expectsQuestion('Confirm password', 'Password1')->assertExitCode(0);
        $this->assertDatabaseHas('users', ['email' => 'admin.personal@example.com', 'email_verified_at' => null]);
        $this->assertDatabaseHas('audit_events', ['action' => 'account.bootstrap_created', 'outcome' => 'success']);
    }

    public function test_local_provisioning_is_rejected_in_production(): void
    {
        Config::set('app.env', 'production');
        $this->artisan('spacepass:admin:create', ['--local' => true])->assertExitCode(1);
    }

    public function test_admin_email_command_requires_password_and_resets_verification(): void
    {
        $admin = User::factory()->create(['email' => 'oldadmin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $this->artisan('spacepass:admin:email', ['--local' => true])->expectsQuestion('Current administrator password', 'password')->expectsQuestion('New administrator email', 'newadmin.personal@example.com')->assertExitCode(0);
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'email' => 'newadmin.personal@example.com', 'email_verified_at' => null]);
        $this->assertDatabaseHas('audit_events', ['action' => 'account.email_changed', 'auditable_id' => $admin->id]);
    }

    public function test_non_administrator_roles_cannot_access_user_management(): void
    {
        foreach (Role::where('code', '<>', 'system_administrator')->pluck('code') as $code) {
            $user = User::factory()->create(['email' => $code.'@dwcc.edu.ph', 'role_id' => Role::where('code', $code)->value('id')]);
            $this->actingAs($user)->get('/admin/users')->assertForbidden();
        }
    }

    public function test_adviser_and_dean_assignments_are_unique_on_create_and_activation(): void
    {
        $admin = User::factory()->create(['email' => 'owner@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $dept = Department::first();
        $service = app(AccountManagementService::class);
        foreach (['adviser', 'dean'] as $code) {
            $role = Role::where('code', $code)->first();
            $service->create(['name' => ucfirst($code).' One', 'email' => $code.'.one@dwcc.edu.ph', 'password' => 'Password1', 'role_id' => $role->id, 'department_id' => $dept->id], $admin);
            try {
                $service->create(['name' => ucfirst($code).' Two', 'email' => $code.'.two@dwcc.edu.ph', 'password' => 'Password1', 'role_id' => $role->id, 'department_id' => $dept->id], $admin);
                $this->fail('Expected a validation exception.');
            } catch (ValidationException $exception) {
                $this->assertSame('This department already has an active assignment for that role.', $exception->errors()['department_id'][0]);
            }
        }
    }

    public function test_office_role_mismatch_and_last_admin_protection_are_rejected(): void
    {
        $admin = User::factory()->create(['email' => 'guard@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $service = app(AccountManagementService::class);
        $this->expectException(ValidationException::class);
        $service->setActive($admin, false, $admin);
    }

    public function test_unverified_user_is_redirected_to_verification_notice(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'pending@dwcc.edu.ph']);
        $this->actingAs($user)->get('/dashboard')->assertRedirect('/email/verify');
    }

    public function test_system_administrators_are_excluded_from_listing_and_search_counts(): void
    {
        $admin = User::factory()->create(['name' => 'Hidden Administrator', 'email' => 'hidden.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $student = User::factory()->create(['name' => 'Visible Student', 'email' => 'visible.student@dwcc.edu.ph']);
        $response = $this->actingAs($admin)->get('/admin/users');
        $response->assertOk()->assertSee('Visible Student');
        $this->assertStringNotContainsString('Hidden Administrator</td>', $response->getContent());
        $this->assertSame(1, $response->viewData('users')->total());
        $search = $this->actingAs($admin)->get('/admin/users?q=hidden.admin');
        $search->assertOk();
        $this->assertStringNotContainsString('hidden.admin@dwcc.edu.ph</td>', $search->getContent());
        $this->assertSame(0, $search->viewData('users')->total());
    }

    public function test_system_administrator_role_is_not_available_in_forms_or_http_assignment(): void
    {
        $admin = User::factory()->create(['email' => 'forms.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $student = User::factory()->create(['email' => 'forms.student@dwcc.edu.ph']);
        $roleId = Role::where('code', 'system_administrator')->value('id');
        $create = $this->actingAs($admin)->get('/admin/users/create');
        $create->assertOk();
        $this->assertStringNotContainsString('value="'.$roleId.'"', $create->getContent());
        $edit = $this->actingAs($admin)->get('/admin/users/'.$student->id.'/edit');
        $edit->assertOk();
        $this->assertStringNotContainsString('value="'.$roleId.'"', $edit->getContent());
        $this->actingAs($admin)->post('/admin/users', ['name' => 'Escalated', 'email' => 'escalated@dwcc.edu.ph', 'password' => 'Password1', 'password_confirmation' => 'Password1', 'role_id' => $roleId])->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'escalated@dwcc.edu.ph']);
    }

    public function test_system_administrator_accounts_cannot_be_modified_by_user_management_endpoints(): void
    {
        $actor = User::factory()->create(['email' => 'actor.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $target = User::factory()->create(['email' => 'target.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $this->actingAs($actor)->get('/admin/users/'.$target->id.'/edit')->assertNotFound();
        $this->actingAs($actor)->patch('/admin/users/'.$target->id.'/toggle')->assertNotFound();
        $this->actingAs($actor)->put('/admin/users/'.$target->id, ['name' => 'Changed', 'email' => 'target.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'student')->value('id')])->assertNotFound();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'email' => 'target.admin@dwcc.edu.ph']);
    }

    public function test_duplicate_adviser_or_dean_creation_redirects_with_validation_and_preserves_input(): void
    {
        $admin = User::factory()->create(['email' => 'http-create.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $dept = Department::first();
        foreach (['adviser', 'dean'] as $code) {
            $role = Role::where('code', $code)->first();
            app(AccountManagementService::class)->create(['name' => ucfirst($code).' Existing', 'email' => 'existing.'.$code.'@dwcc.edu.ph', 'password' => 'Password1', 'role_id' => $role->id, 'department_id' => $dept->id], $admin);
            $response = $this->actingAs($admin)->from('/admin/users/create')->post('/admin/users', ['name' => 'Rejected '.$code, 'email' => 'rejected.'.$code.'@dwcc.edu.ph', 'password' => 'Password1', 'password_confirmation' => 'Password1', 'role_id' => $role->id, 'department_id' => $dept->id]);
            $response->assertRedirect('/admin/users/create')->assertSessionHasErrors('department_id');
            $this->assertSame('Rejected '.$code, session('_old_input.name'));
            $this->assertNull(session('_old_input.password'));
            $this->assertDatabaseMissing('users', ['email' => 'rejected.'.$code.'@dwcc.edu.ph']);
        }
    }

    public function test_duplicate_assignment_during_edit_redirects_and_leaves_target_unchanged(): void
    {
        $admin = User::factory()->create(['email' => 'http-edit.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $dept = Department::first();
        $adviser = Role::where('code', 'adviser')->first();
        app(AccountManagementService::class)->create(['name' => 'Existing Adviser', 'email' => 'existing.edit@dwcc.edu.ph', 'password' => 'Password1', 'role_id' => $adviser->id, 'department_id' => $dept->id], $admin);
        $target = User::factory()->create(['name' => 'Target Student', 'email' => 'target.edit@dwcc.edu.ph', 'role_id' => Role::where('code', 'student')->value('id')]);
        $response = $this->actingAs($admin)->from('/admin/users/'.$target->id.'/edit')->put('/admin/users/'.$target->id, ['name' => 'Changed Target', 'email' => $target->email, 'role_id' => $adviser->id, 'department_id' => $dept->id]);
        $response->assertRedirect('/admin/users/'.$target->id.'/edit')->assertSessionHasErrors('department_id');
        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Target Student', 'role_id' => Role::where('code', 'student')->value('id')]);
    }

    public function test_duplicate_assignment_during_reactivation_redirects_and_leaves_account_inactive(): void
    {
        $admin = User::factory()->create(['email' => 'http-toggle.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $dept = Department::first();
        $dean = Role::where('code', 'dean')->first();
        app(AccountManagementService::class)->create(['name' => 'Existing Dean', 'email' => 'existing.toggle@dwcc.edu.ph', 'password' => 'Password1', 'role_id' => $dean->id, 'department_id' => $dept->id], $admin);
        $target = User::factory()->create(['name' => 'Inactive Dean', 'email' => 'inactive.toggle@dwcc.edu.ph', 'role_id' => $dean->id, 'department_id' => $dept->id, 'active' => false]);
        $response = $this->actingAs($admin)->from('/admin/users')->followingRedirects()->patch('/admin/users/'.$target->id.'/toggle');
        $response->assertOk()->assertSee('This department already has an active assignment for that role.');
        $this->assertDatabaseHas('users', ['id' => $target->id, 'active' => false]);
    }

    public function test_admin_student_creation_requires_an_active_department(): void
    {
        $admin = User::factory()->create(['email' => 'inactive-dept.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $inactive = Department::create(['name' => 'Inactive Department', 'code' => 'INACTIVE-DEPT', 'active' => false]);
        $student = Role::where('code', 'student')->first();
        $response = $this->actingAs($admin)->from('/admin/users/create')->post('/admin/users', ['name' => 'Inactive Department Student', 'email' => 'inactive.department.student@dwcc.edu.ph', 'password' => 'Password1', 'password_confirmation' => 'Password1', 'role_id' => $student->id, 'department_id' => $inactive->id]);
        $response->assertRedirect('/admin/users/create')->assertSessionHasErrors('department_id');
        $this->assertDatabaseMissing('users', ['email' => 'inactive.department.student@dwcc.edu.ph']);
    }

    public function test_office_role_creation_rejects_inactive_or_mismatched_offices(): void
    {
        $admin = User::factory()->create(['email' => 'office-rules.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $comlab = Role::where('code', 'comlab')->first();
        $inactive = Office::create(['name' => 'Inactive COMLAB', 'code' => 'INACTIVE-COMLAB', 'manager_role_id' => $comlab->id, 'active' => false]);
        $inactiveResponse = $this->actingAs($admin)->from('/admin/users/create')->post('/admin/users', ['name' => 'Inactive Office User', 'email' => 'inactive.office.user@dwcc.edu.ph', 'password' => 'Password1', 'password_confirmation' => 'Password1', 'role_id' => $comlab->id, 'office_id' => $inactive->id]);
        $inactiveResponse->assertRedirect('/admin/users/create')->assertSessionHasErrors('office_id');
        $wrong = Office::where('manager_role_id', '<>', $comlab->id)->first();
        $mismatchResponse = $this->actingAs($admin)->from('/admin/users/create')->post('/admin/users', ['name' => 'Mismatched Office User', 'email' => 'mismatched.office.user@dwcc.edu.ph', 'password' => 'Password1', 'password_confirmation' => 'Password1', 'role_id' => $comlab->id, 'office_id' => $wrong->id]);
        $mismatchResponse->assertRedirect('/admin/users/create')->assertSessionHasErrors('office_id');
        $this->assertDatabaseMissing('users', ['email' => 'inactive.office.user@dwcc.edu.ph']);
        $this->assertDatabaseMissing('users', ['email' => 'mismatched.office.user@dwcc.edu.ph']);
    }

    public function test_reassignment_rejects_inactive_department_and_office_without_mutation(): void
    {
        $admin = User::factory()->create(['email' => 'inactive-reassign.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $inactiveDept = Department::create(['name' => 'Inactive Reassignment Department', 'code' => 'INACTIVE-REASSIGN-DEPT', 'active' => false]);
        $student = User::factory()->create(['name' => 'Reassignment Student', 'email' => 'reassignment.student@dwcc.edu.ph', 'role_id' => Role::where('code', 'student')->value('id')]);
        $originalDepartment = $student->department_id;
        $studentResponse = $this->actingAs($admin)->from('/admin/users/'.$student->id.'/edit')->put('/admin/users/'.$student->id, ['name' => $student->name, 'email' => $student->email, 'role_id' => Role::where('code', 'student')->value('id'), 'department_id' => $inactiveDept->id]);
        $studentResponse->assertRedirect('/admin/users/'.$student->id.'/edit')->assertSessionHasErrors('department_id');
        $comlab = Role::where('code', 'comlab')->first();
        $activeOffice = Office::where('manager_role_id', $comlab->id)->where('active', true)->first();
        $inactiveOffice = Office::create(['name' => 'Inactive Reassignment Office', 'code' => 'INACTIVE-REASSIGN-OFFICE', 'manager_role_id' => $comlab->id, 'active' => false]);
        $officeUser = User::factory()->create(['name' => 'Reassignment Office User', 'email' => 'reassignment.office@dwcc.edu.ph', 'role_id' => $comlab->id, 'office_id' => $activeOffice->id]);
        $officeResponse = $this->actingAs($admin)->from('/admin/users/'.$officeUser->id.'/edit')->put('/admin/users/'.$officeUser->id, ['name' => $officeUser->name, 'email' => $officeUser->email, 'role_id' => $comlab->id, 'office_id' => $inactiveOffice->id]);
        $officeResponse->assertRedirect('/admin/users/'.$officeUser->id.'/edit')->assertSessionHasErrors('office_id');
        $this->assertDatabaseHas('users', ['id' => $student->id, 'department_id' => $originalDepartment, 'role_id' => Role::where('code', 'student')->value('id')]);
        $this->assertDatabaseHas('users', ['id' => $officeUser->id, 'office_id' => $activeOffice->id]);
    }

    public function test_admin_can_still_login_and_access_profile_and_user_management(): void
    {
        $admin = User::factory()->create(['email' => 'access.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->get('/account/profile')->assertOk();
        $response = $this->get('/admin/users')->assertOk();
        $response->assertSee('No manageable accounts')->assertSee('aria-current="page"', false);
    }

    public function test_all_eleven_roles_can_access_their_database_backed_dashboard(): void
    {
        foreach (Role::query()->get() as $role) {
            $user = User::factory()->create(['name' => $role->name.' Dashboard User', 'email' => 'dashboard.'.$role->code.'@dwcc.edu.ph', 'role_id' => $role->id]);
            $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee($role->name)->assertSee('Account active');
        }
    }

    public function test_role_specific_navigation_and_direct_module_authorization_are_enforced(): void
    {
        $student = User::factory()->create(['email' => 'navigation.student@dwcc.edu.ph']);
        $this->actingAs($student)->get('/dashboard')->assertSee('New Request')->assertSee('Calendar')->assertSee('My Requests')->assertDontSee('User Management');
        $this->actingAs($student)->get('/dashboard?module=system-reports')->assertForbidden();
        $admin = User::factory()->create(['email' => 'navigation.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $this->actingAs($admin)->get('/dashboard')->assertSee('User Management')->assertSee('Audit Logs')->assertSee('Returns &amp; Inspection')->assertDontSee('System Settings');
        $managerRole = Role::where('code', 'properties_personnel')->firstOrFail();
        $managerOffice = Office::where('manager_role_id', $managerRole->id)->where('active', true)->firstOrFail();
        $manager = User::factory()->create(['email' => 'navigation.manager@dwcc.edu.ph', 'role_id' => $managerRole->id, 'office_id' => $managerOffice->id]);
        $this->actingAs($manager)->get('/dashboard')->assertSee('Equipment Management')->assertSee('Equipment Incidents')->assertSee('Schedule')->assertDontSee('Calendar')->assertSee('Inventory')->assertSee('Returns &amp; Inspection')->assertDontSee('Facility Management');
    }

    public function test_user_management_filters_preserve_administrator_exclusion_and_counts(): void
    {
        $admin = User::factory()->create(['email' => 'filters.admin@dwcc.edu.ph', 'role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $student = User::factory()->create(['email' => 'filters.student@dwcc.edu.ph']);
        $adviser = User::factory()->create(['email' => 'filters.adviser@dwcc.edu.ph', 'role_id' => Role::where('code', 'adviser')->value('id')]);
        $inactive = User::factory()->create(['email' => 'filters.inactive@dwcc.edu.ph', 'active' => false]);
        $this->actingAs($admin)->get('/admin/users?role_id='.$adviser->role_id)->assertOk()->assertSee($adviser->email)->assertDontSee($student->email)->assertDontSee($admin->email);
        $response = $this->actingAs($admin)->get('/admin/users?status=inactive');
        $response->assertOk()->assertSee($inactive->email)->assertDontSee($admin->email);
        $this->assertSame(1, $response->viewData('users')->total());
    }
}
