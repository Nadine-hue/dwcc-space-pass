<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Batch1TemporaryPasswordTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_created_account_receives_unique_one_time_password_without_audit_disclosure(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Temporary Password VPA',
            'email' => 'temporary-vpa@dwcc.edu.ph',
            'account_type' => 'vpa',
            'password' => 'ClientSupplied1',
        ])->assertRedirect(route('admin.users.index'));

        $temporaryPassword = session('temporary_password');
        $this->assertIsString($temporaryPassword);
        $this->assertSame(24, strlen($temporaryPassword));
        $created = User::query()->where('email', 'temporary-vpa@dwcc.edu.ph')->firstOrFail();
        $this->assertTrue($created->must_change_password);
        $this->assertTrue(Hash::check($temporaryPassword, $created->password));
        $this->assertFalse(Hash::check('ClientSupplied1', $created->password));

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()->assertSee($temporaryPassword)
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()->assertDontSee($temporaryPassword);

        // New personnel accounts are initially unverified; password rotation
        // must take precedence over the normal email-verification redirect.
        $this->actingAs($created)->get(route('dashboard'))
            ->assertRedirect(route('account.password.edit'));
        $this->actingAs($created)->get(route('account.password.edit'))->assertOk();

        $audit = $created->getMorphClass();
        $this->assertDatabaseHas('audit_events', [
            'action' => 'account.created', 'auditable_type' => $audit, 'auditable_id' => $created->id,
        ]);
        $this->assertFalse(\Illuminate\Support\Facades\DB::table('audit_events')
            ->where('auditable_type', $audit)->where('auditable_id', $created->id)
            ->where('details', 'like', '%'.$temporaryPassword.'%')->exists());
    }

    public function test_temporary_password_blocks_application_until_changed_with_current_password(): void
    {
        $vpaRole = Role::query()->where('code', 'vpa')->firstOrFail();
        $user = User::factory()->create([
            'role_id' => $vpaRole->id,
            'password' => 'Temporary1',
            'must_change_password' => true,
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertRedirect(route('account.password.edit'));
        $this->actingAs($user)->get(route('account.password.edit'))->assertOk()
            ->assertSee('Change your temporary password');
        $this->actingAs($user)->post(route('notifications.read-all'))->assertForbidden();
        $this->actingAs($user)->put(route('account.password'), [
            'current_password' => 'WrongPassword1',
            'password' => 'NewPassword1',
            'password_confirmation' => 'NewPassword1',
        ])->assertSessionHasErrors('current_password');
        $this->assertTrue($user->fresh()->must_change_password);

        $this->actingAs($user)->put(route('account.password'), [
            'current_password' => 'Temporary1',
            'password' => 'NewPassword1',
            'password_confirmation' => 'NewPassword1',
        ])->assertRedirect(route('dashboard'));
        $this->assertFalse($user->fresh()->must_change_password);
        $this->assertTrue(Hash::check('NewPassword1', $user->fresh()->password));
        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }
}
