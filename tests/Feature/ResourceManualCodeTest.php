<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\ResourceManagementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ResourceManualCodeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_facility_and_equipment_codes_are_manual_required_and_editable(): void
    {
        $user = $this->manager('isso');

        foreach (['Facility', 'Equipment'] as $kind) {
            $code = 'MANUAL-'.$kind.'-'.strtoupper(bin2hex(random_bytes(4)));
            $name = $kind.' manual code test';
            $payload = $this->payload($kind, $name, $code);

            $this->actingAs($user)->get(route('resources.create', ['kind' => $kind]))
                ->assertOk()
                ->assertSee('name="code"', false)
                ->assertDontSee('Automatically generated upon saving.');
            $missingPayload = $this->payload($kind, $name.' missing code', null);
            if ($kind === 'Equipment') {
                $missingPayload += ['recording_method' => 'per_item', 'is_set' => '0', 'borrow_mode' => 'separate'];
            }
            $this->actingAs($user)->post(route('resources.store'), $missingPayload)
                ->assertSessionHasErrors($kind === 'Facility' ? 'code' : 'serial_number');

            $this->actingAs($user)->post(route('resources.store'), $payload)->assertRedirect();
            $resource = Resource::where('name', $name)->firstOrFail();
            $this->assertSame($code, $resource->code);

            $updatedCode = $code.'-EDIT';
            $this->actingAs($user)->put(route('resources.update', $resource), $this->payload($kind, $name.' updated', $updatedCode))
                ->assertRedirect();
            $this->assertDatabaseHas('resources', ['id' => $resource->id, 'name' => $name.' updated', 'code' => $updatedCode]);

            $this->actingAs($user)->post(route('resources.store'), $this->payload($kind, $name.' duplicate code', $updatedCode))
                ->assertSessionHasErrors('code');
        }
    }

    public function test_equipment_form_has_only_the_category_dropdown(): void
    {
        $user = $this->manager('isso');

        $this->actingAs($user)->get(route('resources.create', ['kind' => 'Equipment']))
            ->assertOk()
            ->assertSee('name="category_id"', false)
            ->assertDontSee('name="category"', false);
    }

    public function test_manual_codes_remain_compatible_with_linked_equipment_requests(): void
    {
        $owner = $this->manager('isso');
        $facility = app(ResourceManagementService::class)->create(
            $owner,
            $this->payload('Facility', 'Linked facility', 'MANUAL-FAC-'.strtoupper(bin2hex(random_bytes(4))))
        );
        $equipment = app(ResourceManagementService::class)->create(
            $owner,
            $this->payload('Equipment', 'Linked equipment', 'MANUAL-EQP-'.strtoupper(bin2hex(random_bytes(4))))
        );
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->value('id'),
            'department_id' => Department::firstOrFail()->id,
        ]);
        $common = [
            'requester_id' => $student->id,
            'department_id' => $student->department_id,
            'title' => 'Linked resource code test',
            'classification' => 'Academic',
            'purpose' => 'Test',
            'starts_at' => '2038-01-01 08:00:00',
            'ends_at' => '2038-01-01 10:00:00',
            'applied_on' => '2037-12-01',
            'status' => 'Draft',
            'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => $student->role->code,
            'department_snapshot' => $student->department->code,
        ];
        $parent = SpaceRequest::create($common + [
            'type' => 'Facility',
            'public_reference' => 'RCG-P-'.bin2hex(random_bytes(4)),
            'facility_resource_id' => $facility->id,
        ]);
        $child = SpaceRequest::create($common + [
            'type' => 'Equipment',
            'public_reference' => 'RCG-E-'.bin2hex(random_bytes(4)),
            'parent_request_id' => $parent->id,
        ]);
        $item = RequestItem::create([
            'request_id' => $child->id,
            'resource_id' => $equipment->id,
            'requested_quantity' => 1,
            'released_quantity' => 0,
            'returned_quantity' => 0,
            'lost_quantity' => 0,
        ]);

        $this->assertSame($facility->code, $parent->facilityResource->code);
        $this->assertSame($parent->id, $child->parent->id);
        $this->assertSame($equipment->code, $item->resource->code);
    }

    private function manager(string $roleCode): User
    {
        $role = Role::where('code', $roleCode)->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id, 'office_id' => $office->id, 'department_id' => null]);
    }

    private function payload(string $kind, string $name, ?string $code): array
    {
        $payload = ['kind' => $kind, 'name' => $name, 'code' => $code];

        return $kind === 'Facility'
            ? $payload + ['capacity' => 20]
            : $payload + ['total_quantity' => 4, 'unavailable_quantity' => 0];
    }
}
