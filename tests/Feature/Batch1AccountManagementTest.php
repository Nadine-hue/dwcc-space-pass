<?php

namespace Tests\Feature;

use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class Batch1AccountManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unified_form_creates_vpa_without_school_or_office_assignment(): void
    {
        $admin = $this->administrator();
        $vpa = Role::query()->where('code', 'vpa')->firstOrFail();

        $listing = $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()
            ->assertDontSee('Create VPA account');
        $this->assertSame(1, substr_count($listing->getContent(), 'href="'.route('admin.users.create').'"'));

        $this->actingAs($admin)->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Back to User Management')
            ->assertSee('href="'.route('admin.users.index').'"', false)
            ->assertSee('name="account_type"', false)
            ->assertSee('Vice President of Administration')
            ->assertSee('Office Personnel')
            ->assertSee('Cancel');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Direct VPA Account',
            'email' => 'batch1-vpa@dwcc.edu.ph',
            'account_type' => 'vpa',
            'role_id' => Role::query()->where('code', 'dean')->value('id'),
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'batch1-vpa@dwcc.edu.ph',
            'role_id' => $vpa->id,
            'department_id' => null,
            'office_id' => null,
        ]);
    }

    public function test_multiple_offices_for_one_role_require_a_matching_explicit_selection(): void
    {
        $admin = $this->administrator();
        $comlab = Role::query()->where('code', 'comlab')->firstOrFail();
        $additionalOffice = Office::query()->create([
            'name' => 'COMLAB Additional '.Str::random(6),
            'code' => 'CL-'.Str::upper(Str::random(8)),
            'manager_role_id' => $comlab->id,
            'active' => true,
        ]);
        $account = [
            'name' => 'Second COMLAB Account',
            'email' => 'batch1-comlab@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'role_id' => $comlab->id,
        ];

        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()
            ->assertSee('value="'.$additionalOffice->id.'"', false);
        $this->actingAs($admin)->post(route('admin.users.store'), $account)
            ->assertSessionHasErrors('office_id');
        $this->assertDatabaseMissing('users', ['email' => $account['email']]);

        $this->actingAs($admin)->post(route('admin.users.store'), $account + [
            'office_id' => $additionalOffice->id,
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => $account['email'],
            'role_id' => $comlab->id,
            'office_id' => $additionalOffice->id,
        ]);
    }

    public function test_office_options_include_dynamic_parent_metadata_and_unassigned_offices_cannot_grant_roles(): void
    {
        $admin = $this->administrator();
        $isso = Office::query()->where('code', 'ISSO')->firstOrFail();
        $technicalSupport = Office::query()->where('code', 'LIGHTS_SOUNDS')->firstOrFail();
        $properties = Office::query()->where('code', 'PROPERTIES')->firstOrFail();
        $newOffice = Office::query()->create([
            'name' => 'New Subordinate '.Str::random(6),
            'code' => 'NS-'.Str::upper(Str::random(8)),
            'parent_office_id' => $isso->id,
            'manager_role_id' => null,
            'active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $response->assertSee('value="'.$technicalSupport->id.'" data-manager-role-id="'.$technicalSupport->manager_role_id.'" data-parent-office="'.$isso->name.'"', false)
            ->assertSee('Technical Support — under '.$isso->name)
            ->assertSee('value="'.$properties->id.'" data-manager-role-id="'.$properties->manager_role_id.'" data-parent-office=""', false)
            ->assertSee('value="'.$newOffice->id.'" data-manager-role-id="" data-parent-office="'.$isso->name.'"', false);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Unassigned Office User',
            'email' => 'unassigned-office@dwcc.edu.ph',
            'account_type' => 'office_personnel',
            'office_id' => $newOffice->id,
        ])->assertSessionHasErrors('office_id');
        $this->assertDatabaseMissing('users', ['email' => 'unassigned-office@dwcc.edu.ph']);
    }

    public function test_occupied_office_is_visible_but_disabled_and_existing_personnel_can_retain_it(): void
    {
        $admin = $this->administrator();
        $office = Office::query()->where('code', 'ISSO')->firstOrFail();
        $role = Role::query()->where('code', 'isso')->firstOrFail();
        $existing = User::factory()->create(['role_id' => $role->id, 'office_id' => $office->id, 'active' => true]);

        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()
            ->assertSee('value="'.$office->id.'"', false)
            ->assertSee('value="'.$office->id.'"', false)
            ->assertSee('Already assigned');
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Duplicate ISSO Personnel', 'email' => 'duplicate-isso@dwcc.edu.ph',
            'account_type' => 'office_personnel', 'office_id' => $office->id,
        ])->assertSessionHasErrors('office_id');

        $this->actingAs($admin)->put(route('admin.users.update', $existing), [
            'name' => $existing->name, 'email' => 'existing-isso@dwcc.edu.ph',
            'account_type' => 'office_personnel', 'office_id' => $office->id,
        ])->assertRedirect(route('admin.users.index'));
    }

    public function test_office_personnel_type_derives_existing_office_role_and_edit_keeps_back_navigation(): void
    {
        $admin = $this->administrator();
        $office = Office::query()->where('code', 'LIGHTS_SOUNDS')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Technical Support Personnel',
            'email' => 'technical-personnel@dwcc.edu.ph',
            'account_type' => 'office_personnel',
            'office_id' => $office->id,
            'role_id' => Role::query()->where('code', 'vpa')->value('id'),
        ])->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'technical-personnel@dwcc.edu.ph')->firstOrFail();
        $this->assertSame($office->manager_role_id, $created->role_id);
        $this->assertSame($office->id, $created->office_id);
        $this->assertTrue($created->must_change_password);
        $this->actingAs($admin)->get(route('admin.users.edit', $created))
            ->assertOk()->assertSee('Back to User Management')
            ->assertSee('value="office_personnel" selected', false);
    }

    public function test_vpa_is_unique_active_role_and_existing_account_can_retain_it(): void
    {
        $admin = $this->administrator();
        $vpa = Role::query()->where('code', 'vpa')->firstOrFail();
        $existing = User::factory()->create(['role_id' => $vpa->id, 'active' => true]);

        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()
            ->assertSee('Vice President of Administration — Already assigned')
            ->assertSee('data-vpa-option', false);
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Duplicate VPA', 'email' => 'duplicate-vpa@dwcc.edu.ph', 'account_type' => 'vpa',
        ])->assertSessionHasErrors(['role_id' => 'An active Vice President of Administration account already exists. Deactivate the existing account before assigning a new one.']);

        $this->actingAs($admin)->put(route('admin.users.update', $existing), [
            'name' => $existing->name, 'email' => 'existing-vpa@dwcc.edu.ph', 'account_type' => 'vpa',
        ])->assertRedirect(route('admin.users.index'));
    }

    private function administrator(): User
    {
        return User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
    }
}
