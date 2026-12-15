<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class VpaaRemovalTest extends TestCase
{
    use DatabaseTransactions;

    public function test_reference_seeder_does_not_create_vpaa_and_preserves_vpa(): void
    {
        // Legacy rows may still exist in the isolated test fixture; move one out
        // of the target code within this rolled-back transaction before seeding.
        Role::query()->where('code', 'vpaa')->update(['code' => 'legacy_vpaa_test']);
        $this->assertDatabaseMissing('roles', ['code' => 'vpaa']);
        $vpaId = Role::query()->where('code', 'vpa')->value('id');
        $this->assertNotNull($vpaId);

        $this->seed(ReferenceDataSeeder::class);

        $this->assertDatabaseMissing('roles', ['code' => 'vpaa']);
        $this->assertDatabaseHas('roles', ['id' => $vpaId, 'code' => 'vpa']);
    }

    public function test_admin_cannot_create_or_reassign_legacy_vpaa_role_even_if_stale_role_row_exists(): void
    {
        $administrator = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $student = User::factory()->create();
        $legacyRole = Role::query()->firstOrCreate(['code' => 'vpaa'], ['name' => 'VPAA']);

        $this->actingAs($administrator)->get(route('admin.users.create'))
            ->assertOk()->assertDontSee('option value="vpaa"', false);

        $this->actingAs($administrator)->post(route('admin.users.store'), [
            'name' => 'Unassignable Reviewer',
            'email' => 'unassignable.reviewer@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'role_id' => $legacyRole->id,
        ])->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'unassignable.reviewer@dwcc.edu.ph']);

        $this->actingAs($administrator)->put(route('admin.users.update', $student), [
            'name' => $student->name,
            'email' => $student->email,
            'role_id' => $legacyRole->id,
        ])->assertSessionHasErrors('role_id');
        $this->assertSame('student', $student->fresh()->role->code);
    }

    public function test_deleted_legacy_vpaa_account_session_cannot_access_protected_pages(): void
    {
        $legacyRole = Role::query()->firstOrCreate(['code' => 'vpaa'], ['name' => 'VPAA']);
        $legacyUser = User::factory()->create(['role_id' => $legacyRole->id]);

        $this->post(route('login'), ['email' => $legacyUser->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $legacyUser->delete();
        Auth::forgetGuards();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('requests.facilities.create'))->assertRedirect(route('login'));
        $this->get(route('approvals.index'))->assertRedirect(route('login'));
    }

    public function test_vpa_remains_assignable_and_can_access_approval_queue(): void
    {
        $administrator = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $vpaRole = Role::query()->where('code', 'vpa')->firstOrFail();

        $this->actingAs($administrator)->get(route('admin.users.create'))
            ->assertOk()->assertSee('option value="vpa" data-vpa-option', false);
        $this->actingAs($administrator)->post(route('admin.users.store'), [
            'name' => 'VPA Reviewer',
            'email' => 'vpa.removal.regression@dwcc.edu.ph',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'account_type' => 'vpa',
        ])->assertRedirect(route('admin.users.index'));

        $vpa = User::query()->where('email', 'vpa.removal.regression@dwcc.edu.ph')->firstOrFail();
        $this->assertSame($vpaRole->id, $vpa->role_id);
        $vpa->forceFill(['email_verified_at' => now()])->save();
        $temporaryPassword = session('temporary_password');
        $this->assertIsString($temporaryPassword);
        $this->actingAs($vpa)->get(route('approvals.index'))
            ->assertRedirect(route('account.password.edit'));
        $this->actingAs($vpa)->put(route('account.password'), [
            'current_password' => $temporaryPassword,
            'password' => 'NewPassword1',
            'password_confirmation' => 'NewPassword1',
        ])->assertRedirect(route('dashboard'));
        $this->actingAs($vpa)->get(route('approvals.index'))->assertOk();
    }
}
