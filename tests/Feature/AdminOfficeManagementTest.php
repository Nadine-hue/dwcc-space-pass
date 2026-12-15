<?php

namespace Tests\Feature;

use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminOfficeManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_add_unassigned_office_and_preserves_existing_authority_mapping(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $isso = Office::query()->where('code', 'ISSO')->firstOrFail();
        $originalRole = $isso->manager_role_id;

        $this->actingAs($admin)->get(route('admin.offices.index'))->assertOk()
            ->assertSee('Technical Support');
        $this->actingAs($admin)->get(route('admin.offices.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.offices.store'), [
            'name' => 'New Support Unit',
            'parent_office_id' => $isso->id,
            'manager_role_id' => $originalRole, // Must not grant authority by direct HTTP input.
        ])->assertRedirect(route('admin.offices.index'));

        $office = Office::query()->where('name', 'New Support Unit')->firstOrFail();
        $this->assertSame($isso->id, $office->parent_office_id);
        $this->assertNull($office->manager_role_id);
        $this->assertSame($originalRole, $isso->fresh()->manager_role_id);
        $this->actingAs($admin)->get(route('admin.offices.edit', $office))->assertOk();

        $student = User::factory()->create(['role_id' => Role::query()->where('code', 'student')->value('id')]);
        $this->actingAs($student)->put(route('admin.offices.update', $office), [
            'name' => 'Unauthorized Rename',
        ])->assertForbidden();
        $this->assertSame('New Support Unit', $office->fresh()->name);
    }

    public function test_office_hierarchy_rejects_cycles_and_protects_fixed_relationships(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $isso = Office::query()->where('code', 'ISSO')->firstOrFail();
        $technicalSupport = Office::query()->where('code', 'LIGHTS_SOUNDS')->firstOrFail();
        $this->assertSame($isso->id, $technicalSupport->parent_office_id);

        $this->actingAs($admin)->put(route('admin.offices.update', $isso), [
            'name' => $isso->name,
            'parent_office_id' => $technicalSupport->id,
        ])->assertSessionHasErrors('parent_office_id');
        $this->assertNull($isso->fresh()->parent_office_id);

        $this->actingAs($admin)->put(route('admin.offices.update', $technicalSupport), [
            'name' => $technicalSupport->name,
            'parent_office_id' => null,
        ])->assertSessionHasErrors('parent_office_id');
        $this->assertSame($isso->id, $technicalSupport->fresh()->parent_office_id);
    }

    public function test_dynamic_offices_cannot_become_their_own_parent_or_form_a_cycle(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $this->actingAs($admin)->post(route('admin.offices.store'), ['name' => 'Cycle Alpha'])
            ->assertRedirect(route('admin.offices.index'));
        $alpha = Office::query()->where('name', 'Cycle Alpha')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.offices.store'), [
            'name' => 'Cycle Beta', 'parent_office_id' => $alpha->id,
        ])->assertRedirect(route('admin.offices.index'));
        $beta = Office::query()->where('name', 'Cycle Beta')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.offices.update', $alpha), [
            'name' => $alpha->name, 'parent_office_id' => $alpha->id,
        ])->assertSessionHasErrors('parent_office_id');
        $this->actingAs($admin)->put(route('admin.offices.update', $alpha), [
            'name' => $alpha->name, 'parent_office_id' => $beta->id,
        ])->assertSessionHasErrors('parent_office_id');

        $this->assertNull($alpha->fresh()->parent_office_id);
        $this->assertSame($alpha->id, $beta->fresh()->parent_office_id);
    }
}
