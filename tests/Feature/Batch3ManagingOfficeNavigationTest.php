<?php

namespace Tests\Feature;

use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

final class Batch3ManagingOfficeNavigationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_comlab_isso_and_other_managing_offices_receive_shared_equipment_tabs(): void
    {
        foreach (['COMLAB', 'ISSO', 'PROPERTIES'] as $officeCode) {
            $office = Office::where('code', $officeCode)->firstOrFail();
            $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id]);
            $this->actingAs($manager)->get(route('dashboard'))->assertOk()
                ->assertSee('Equipment Management')->assertSee('Inventory')->assertSee('Returns & Inspection');
            $this->actingAs($manager)->get(route('equipment-accountability.index'))->assertOk();
        }
    }

    public function test_newly_registered_managing_office_uses_assignment_not_office_name(): void
    {
        $role = Role::create(['name' => 'Future Equipment Manager', 'code' => 'future_equipment_manager_'.uniqid()]);
        $office = Office::create(['name' => 'Future Managing Office', 'code' => 'FUTURE-'.uniqid(), 'manager_role_id' => $role->id, 'active' => true]);
        $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => $office->id]);

        $this->actingAs($manager)->get(route('dashboard'))->assertOk()->assertSee('Equipment Management')->assertSee('Returns & Inspection');
        $this->actingAs($manager)->get(route('equipment-accountability.index'))->assertOk();
    }

    public function test_unauthorized_user_cannot_use_the_dynamic_accountability_route(): void
    {
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id]);

        $this->actingAs($student)->get(route('equipment-accountability.index'))->assertForbidden();
    }
}
