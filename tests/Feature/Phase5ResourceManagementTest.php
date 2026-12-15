<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Department;
use App\Models\EquipmentMovement;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\ResourceUnavailability;
use App\Models\Role;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Services\EquipmentPickerCatalog;
use App\Services\RequestDraftService;
use App\Services\ResourceManagementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase5ResourceManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_equipment_picker_groups_matching_resources_and_sums_available_units(): void
    {
        $owner = $this->manager('comlab');
        $otherOffice = Office::where('code', 'ISSO')->firstOrFail();
        $first = Resource::forceCreate([
            'office_id' => $owner->office_id, 'kind' => 'Equipment', 'name' => 'Arduino Kit',
            'code' => 'PICKER-ARD-'.strtoupper(bin2hex(random_bytes(4))), 'total_quantity' => 3,
            'unavailable_quantity' => 0, 'active' => true,
        ]);
        $second = Resource::forceCreate([
            'office_id' => $owner->office_id, 'kind' => 'Equipment', 'name' => 'Arduino Kit',
            'code' => 'PICKER-ARD-'.strtoupper(bin2hex(random_bytes(4))), 'total_quantity' => 4,
            'unavailable_quantity' => 0, 'active' => true,
        ]);
        Resource::forceCreate([
            'office_id' => $otherOffice->id, 'kind' => 'Equipment', 'name' => 'Arduino Kit',
            'code' => 'PICKER-ARD-'.strtoupper(bin2hex(random_bytes(4))), 'total_quantity' => 5,
            'unavailable_quantity' => 0, 'active' => true,
        ]);

        $inventory = \Mockery::mock(ResourceManagementService::class);
        $inventory->shouldReceive('inventoryFor')->andReturnUsing(
            fn (Resource $resource): array => ['available' => in_array((int) $resource->id, [$first->id, $second->id], true) ? 2 : 0],
        );

        $catalog = app(EquipmentPickerCatalog::class);
        $group = $catalog->groups($inventory)->first(
            fn (Resource $resource): bool => $resource->name === 'Arduino Kit' && (int) $resource->office_id === (int) $owner->office_id,
        );

        $this->assertNotNull($group);
        $this->assertSame([(int) $first->id, (int) $second->id], $group->group_resource_ids);
        $this->assertSame(4, $group->available_quantity);
        $this->assertCount(2, $catalog->members((int) $group->id));
    }

    public function test_grouped_equipment_quantity_is_stored_against_real_resource_rows(): void
    {
        $owner = $this->manager('comlab');
        $first = Resource::forceCreate([
            'office_id' => $owner->office_id, 'kind' => 'Equipment', 'name' => 'Portable Arduino Kit',
            'code' => 'PICKER-ARD-'.strtoupper(bin2hex(random_bytes(4))), 'total_quantity' => 2,
            'unavailable_quantity' => 0, 'active' => true,
        ]);
        $second = Resource::forceCreate([
            'office_id' => $owner->office_id, 'kind' => 'Equipment', 'name' => 'Portable Arduino Kit',
            'code' => 'PICKER-ARD-'.strtoupper(bin2hex(random_bytes(4))), 'total_quantity' => 3,
            'unavailable_quantity' => 0, 'active' => true,
        ]);
        $requester = User::factory()->create([
            'role_id' => Role::where('code', 'student')->value('id'),
            'department_id' => Department::firstOrFail()->id,
        ]);

        $request = app(RequestDraftService::class)->createReservation($requester, [
            'reservation_form' => '1',
            'intent' => 'draft',
            'items_present' => '1',
            'items' => [],
            'equipment_groups' => [(int) $first->id => 4],
        ]);

        $this->assertSame('Equipment', $request->type);
        $this->assertSame([
            (int) $first->id => 2,
            (int) $second->id => 2,
        ], $request->items()->orderBy('resource_id')->pluck('requested_quantity', 'resource_id')->map(fn ($quantity) => (int) $quantity)->all());
    }

    public function test_comlab_and_isso_can_create_and_edit_facilities_with_audit_events(): void
    {
        foreach (['comlab', 'isso'] as $code) {
            $user = $this->manager($code);
            $resourceCode = strtoupper($code).'-FAC-'.strtoupper(bin2hex(random_bytes(4)));
            $response = $this->actingAs($user)->post(route('resources.store'), ['kind' => 'Facility', 'name' => strtoupper($code).' Hall', 'code' => $resourceCode, 'capacity' => 30, 'office_id' => 999]);
            $response->assertRedirect();
            $resource = Resource::where('name', strtoupper($code).' Hall')->firstOrFail();
            $this->assertSame($resourceCode, $resource->code);
            $this->assertSame($user->office_id, $resource->office_id);
            $updatedCode = $resourceCode.'-EDIT';
            $this->actingAs($user)->put(route('resources.update', $resource), ['name' => 'Updated '.$code, 'code' => $updatedCode, 'capacity' => 40, 'category' => 'Facilities', 'description' => 'Updated'])->assertRedirect();
            $this->assertDatabaseHas('resources', ['id' => $resource->id, 'name' => 'Updated '.$code, 'code' => $updatedCode, 'capacity' => 40]);
            $this->assertDatabaseHas('audit_events', ['action' => 'resource.created', 'auditable_id' => $resource->id]);
            $this->assertDatabaseHas('audit_events', ['action' => 'resource.updated', 'auditable_id' => $resource->id]);
        }
    }

    public function test_resource_management_role_kind_matrix_matches_approved_assignments(): void
    {
        $allowedKinds = [
            'comlab' => ['Facility', 'Equipment'],
            'isso' => ['Facility', 'Equipment'],
            'properties_personnel' => ['Equipment'],
            'gs_supervisor' => ['Equipment'],
            'isso_lights_sounds' => ['Equipment', 'Service'],
        ];
        $policy = app(ResourcePolicy::class);

        foreach ($allowedKinds as $role => $allowed) {
            $user = $this->manager($role);
            foreach (['Facility', 'Equipment', 'Service'] as $kind) {
                $this->assertSame(
                    in_array($kind, $allowed, true),
                    $policy->canManageKind($user, $kind),
                    "{$role} should ".(in_array($kind, $allowed, true) ? 'manage' : 'not manage')." {$kind}.",
                );
            }
        }
    }

    public function test_lights_sounds_can_manage_services_but_cross_kind_and_office_requests_are_forbidden(): void
    {
        $lightsSounds = $this->manager('isso_lights_sounds');
        $serviceCode = 'P5-SERVICE-'.strtoupper(bin2hex(random_bytes(4)));
        $this->actingAs($lightsSounds)->get(route('resources.create', ['kind' => 'Service']))
            ->assertOk()->assertSee('Technical service name');
        $this->actingAs($lightsSounds)->post(route('resources.store'), [
            'kind' => 'Service',
            'name' => 'Lights and Sounds service',
            'code' => $serviceCode,
        ])->assertRedirect();
        $service = Resource::where('code', $serviceCode)->firstOrFail();
        $this->actingAs($lightsSounds)->put(route('resources.update', $service), [
            'name' => 'Updated Lights and Sounds service',
            'code' => $serviceCode.'-EDIT',
        ])->assertRedirect();
        $this->assertDatabaseHas('resources', [
            'id' => $service->id,
            'name' => 'Updated Lights and Sounds service',
            'office_id' => $lightsSounds->office_id,
        ]);

        $propertiesManager = $this->manager('properties_personnel');
        $misassignedFacility = Resource::forceCreate([
            'office_id' => $propertiesManager->office_id,
            'kind' => 'Facility',
            'name' => 'Misassigned facility record',
            'code' => 'P5-MISASSIGNED-'.strtoupper(bin2hex(random_bytes(4))),
            'capacity' => 10,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
            'active' => true,
        ]);
        $this->actingAs($propertiesManager)->put(route('resources.update', $misassignedFacility), [
            'name' => 'Unauthorized facility edit',
            'code' => $misassignedFacility->code,
            'capacity' => 20,
        ])->assertForbidden();

        $comlabManager = $this->manager('comlab');
        $this->actingAs($comlabManager)->get(route('resources.create', ['kind' => 'Service']))->assertForbidden();
        $this->actingAs($comlabManager)->post(route('resources.store'), [
            'kind' => 'Service',
            'name' => 'Unauthorized service',
            'code' => 'P5-UNAUTHORIZED-SERVICE',
        ])->assertForbidden();
        $this->actingAs($comlabManager)->put(route('resources.update', $service), [
            'name' => 'Unauthorized service edit',
            'code' => $service->code,
        ])->assertForbidden();

        $wrongOfficeManager = User::factory()->create([
            'role_id' => Role::where('code', 'comlab')->value('id'),
            'office_id' => Office::where('code', 'ISSO')->value('id'),
            'department_id' => null,
        ]);
        $this->actingAs($wrongOfficeManager)->post(route('resources.store'), [
            'kind' => 'Equipment',
            'name' => 'Wrong office equipment',
            'code' => 'P5-WRONG-OFFICE',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ])->assertForbidden();
    }

    public function test_all_five_equipment_roles_can_create_and_edit_only_their_equipment(): void
    {
        foreach (['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'] as $index => $code) {
            $user = $this->manager($code);
            $resourceCode = strtoupper($code).'-EQP-'.strtoupper(bin2hex(random_bytes(4)));
            $this->actingAs($user)->post(route('resources.store'), ['kind' => 'Equipment', 'name' => $code.' stock', 'code' => $resourceCode, 'total_quantity' => 8, 'unavailable_quantity' => 1])->assertRedirect();
            $resource = Resource::where('name', $code.' stock')->firstOrFail();
            $this->assertSame($resourceCode, $resource->code);
            $this->actingAs($user)->get(route('resources.edit', $resource))->assertOk()->assertSee('name="total_quantity" type="number"', false);
            $updatedCode = $resourceCode.'-EDIT';
            $this->actingAs($user)->put(route('resources.update', $resource), ['name' => $code.' updated', 'code' => $updatedCode, 'total_quantity' => 10, 'unavailable_quantity' => 2])->assertRedirect();
            $this->assertDatabaseHas('resources', ['id' => $resource->id, 'code' => $updatedCode, 'total_quantity' => 10, 'unavailable_quantity' => 2, 'office_id' => $user->office_id]);
        }
    }

    public function test_administrator_is_read_only_and_students_reviewers_and_cross_office_users_are_denied(): void
    {
        $admin = User::factory()->create(['role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $owner = $this->manager('comlab');
        $otherOwner = $this->manager('isso');
        $resource = $this->resource($owner, 'Facility', 'P5-AUTH', 1, 20);
        $this->actingAs($admin)->get(route('resources.index'))->assertOk();
        $this->actingAs($admin)->get(route('resources.edit', $resource))->assertForbidden();
        $this->actingAs($admin)->post(route('resources.store'), ['kind' => 'Equipment', 'name' => 'Denied', 'code' => 'P5-DENIED', 'total_quantity' => 1, 'unavailable_quantity' => 0])->assertForbidden();
        $this->actingAs(User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]))->get(route('resources.index'))->assertForbidden();
        $this->actingAs(User::factory()->create(['role_id' => Role::where('code', 'adviser')->value('id'), 'department_id' => Department::first()->id]))->get(route('resources.index'))->assertForbidden();
        $this->actingAs($otherOwner)->get(route('resources.show', $resource))->assertForbidden();
        $this->actingAs($otherOwner)->patch(route('resources.toggle', $resource))->assertForbidden();
    }

    public function test_invalid_kind_direct_create_and_tampered_ownership_are_rejected(): void
    {
        $user = $this->manager('comlab');
        $this->actingAs($user)->get(route('resources.create'))->assertNotFound();
        $this->actingAs($user)->get(route('resources.create', ['kind' => 'Service']))->assertForbidden();
        $this->actingAs($user)->post(route('resources.store'), ['kind' => 'Service', 'name' => 'Service', 'code' => 'P5-SERVICE'])->assertForbidden();
        $response = $this->actingAs($user)->post(route('resources.store'), ['kind' => 'Facility', 'name' => 'Tampered', 'code' => str_repeat('x', 151), 'capacity' => 1, 'office_id' => Office::where('code', 'ISSO')->value('id')]);
        $response->assertSessionHasErrors('code');
        $this->assertDatabaseMissing('resources', ['name' => 'Tampered']);
    }

    public function test_update_requires_full_kind_specific_fields_and_rejects_invalid_quantities(): void
    {
        $user = $this->manager('properties_personnel');
        $resource = $this->resource($user, 'Equipment', 'P5-VALIDATION', 4, 2);
        $this->actingAs($user)->put(route('resources.update', $resource), ['name' => 'Incomplete'])->assertSessionHasErrors(['total_quantity', 'unavailable_quantity']);
        $this->actingAs($user)->put(route('resources.update', $resource), ['name' => 'Invalid', 'code' => 'P5-INVALID', 'total_quantity' => 1, 'unavailable_quantity' => 2])->assertSessionHasErrors('unavailable_quantity');
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'name' => 'Resource P5-VALIDATION', 'total_quantity' => 4]);
    }

    public function test_borrowed_reserved_and_linked_equipment_obligations_are_counted_once(): void
    {
        $owner = $this->manager('comlab');
        $resource = $this->resource($owner, 'Equipment', 'P5-OBLIGATIONS', 10, 1);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]);
        $parent = $this->request($requester, 'Facility', 'Approved', null, 1);
        $child = $this->request($requester, 'Equipment', 'Approved', $parent->id, 5);
        RequestItem::create(['request_id' => $child->id, 'resource_id' => $resource->id, 'requested_quantity' => 5, 'released_quantity' => 3, 'returned_quantity' => 1, 'lost_quantity' => 0]);
        $resource->refresh();
        $inventory = app(ResourceManagementService::class)->inventoryFor($resource);
        $this->assertSame(2, $inventory['borrowed']);
        $this->assertSame(2, $inventory['reserved']);
        $this->assertSame(5, $inventory['available']);
        $child->update(['status' => 'Completed']);
        $inventory = app(ResourceManagementService::class)->inventoryFor($resource);
        $this->assertSame(2, $inventory['borrowed']);
        $this->assertSame(2, $inventory['reserved']);
        $pending = $this->request($requester, 'Equipment', 'Pending Approval', null, 4);
        RequestItem::create(['request_id' => $pending->id, 'resource_id' => $resource->id, 'requested_quantity' => 4, 'released_quantity' => 1, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $inventory = app(ResourceManagementService::class)->inventoryFor($resource);
        $this->assertSame(2, $inventory['reserved']);
        $parentItem = RequestItem::create(['request_id' => $parent->id, 'resource_id' => $resource->id, 'requested_quantity' => 5, 'released_quantity' => 3, 'returned_quantity' => 1, 'lost_quantity' => 0]);
        $inventory = app(ResourceManagementService::class)->inventoryFor($resource);
        $this->assertSame(3, $inventory['borrowed']);
        $this->assertTrue($inventory['integrity_conflict']);
        $this->assertNotNull($parentItem->id);
        $parentItem->update(['released_quantity' => 2]);
        $this->assertTrue(app(ResourceManagementService::class)->inventoryFor($resource)['integrity_conflict']);
        $this->actingAs($owner)->put(route('resources.update', $resource), ['name' => $resource->name, 'code' => $resource->code, 'total_quantity' => 10, 'unavailable_quantity' => 1])->assertSessionHasErrors('total_quantity');
    }

    public function test_resource_activation_deactivation_is_blocked_by_obligations_and_audited_when_safe(): void
    {
        $owner = $this->manager('isso');
        $resource = $this->resource($owner, 'Equipment', 'P5-TOGGLE', 3, 0);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]);
        $request = $this->request($requester, 'Equipment', 'Approved', null, 1);
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $toggleData = ['reason' => 'Other', 'remarks' => 'Resource status review completed.'];
        $this->actingAs($owner)->patch(route('resources.toggle', $resource), $toggleData)->assertSessionHasErrors('active');
        $request->update(['status' => 'Completed']);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource), $toggleData)->assertRedirect();
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'active' => false]);
        $this->assertDatabaseHas('audit_events', ['action' => 'resource.deactivated', 'auditable_id' => $resource->id]);
    }

    public function test_fully_reconciled_equipment_can_be_deactivated_while_parent_request_remains_approved(): void
    {
        $owner = $this->manager('isso');
        $resource = $this->resource($owner, 'Equipment', 'P5-RECONCILED-DEACTIVATION', 2, 0);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]);
        $request = $this->request($requester, 'Equipment', 'Approved', null, 1);
        $request->update(['starts_at' => now()->subHours(2), 'ends_at' => now()->subHour()]);
        $item = RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        EquipmentMovement::create(['request_item_id' => $item->id, 'resource_id' => $resource->id, 'actor_id' => $owner->id, 'type' => 'return', 'quantity' => 1, 'item_condition' => 'Good', 'remarks' => json_encode(['movement_type' => 'return']), 'occurred_at' => now(), 'idempotency_key' => (string) Str::uuid()]);

        $this->actingAs($owner)->patch(route('resources.toggle', $resource), ['reason' => 'Other', 'remarks' => 'Fully reconciled inventory review.'])->assertRedirect();
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'active' => false]);
        $this->assertSame('Approved', $request->fresh()->status);
    }

    public function test_equipment_status_forms_require_reason_remarks_and_preserve_reactivation_history(): void
    {
        $owner = $this->manager('properties_personnel');
        $resource = $this->resource($owner, 'Equipment', 'P5-STATUS-FORM', 3, 0);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource))->assertSessionHasErrors(['reason', 'remarks']);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource), ['reason' => 'Other', 'remarks' => 'Retirement review recorded.'])->assertRedirect();
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'active' => false]);
        $resource->refresh();
        $this->actingAs($owner)->patch(route('resources.toggle', $resource), ['reason' => 'Equipment approved for reuse', 'remarks' => 'Returned to borrowing inventory.'])->assertRedirect();
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'active' => true]);
        $this->assertSame(2, AuditEvent::where('auditable_type', Resource::class)->where('auditable_id', $resource->id)->whereIn('action', ['resource.activated', 'resource.deactivated'])->count());
    }

    public function test_unavailability_rejects_conflicting_overlap_allows_adjacent_and_revalidates_reactivation(): void
    {
        $owner = $this->manager('gs_supervisor');
        $resource = $this->resource($owner, 'Equipment', 'P5-BLOCKS', 3, 0);
        $first = ['quantity' => 2, 'starts_at' => '2030-01-01 08:00:00', 'ends_at' => '2030-01-01 10:00:00', 'reason' => 'Repair'];
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), $first)->assertRedirect();
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 1, 'starts_at' => '2030-01-01 10:00:00', 'ends_at' => '2030-01-01 11:00:00', 'reason' => 'Adjacent'])->assertRedirect();
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 2, 'starts_at' => '2030-01-01 09:00:00', 'ends_at' => '2030-01-01 12:00:00', 'reason' => 'Overlap'])->assertSessionHasErrors('quantity');
        $block = $resource->unavailability()->firstOrFail();
        $this->actingAs($owner)->patch(route('resources.unavailability.toggle', $block))->assertRedirect();
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 2, 'starts_at' => '2030-01-01 09:00:00', 'ends_at' => '2030-01-01 12:00:00', 'reason' => 'New overlap'])->assertRedirect();
        $this->actingAs($owner)->patch(route('resources.unavailability.toggle', $block))->assertSessionHasErrors('quantity');
        $this->assertDatabaseHas('audit_events', ['action' => 'resource_unavailability.created', 'auditable_id' => $block->id]);
    }

    public function test_active_unavailability_is_accounted_for_when_reducing_inventory_and_unauthorized_actions_fail(): void
    {
        $owner = $this->manager('isso_lights_sounds');
        $other = $this->manager('properties_personnel');
        $resource = $this->resource($owner, 'Equipment', 'P5-REDUCE', 3, 0);
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 2, 'starts_at' => '2030-02-01 08:00:00', 'ends_at' => '2030-02-01 10:00:00', 'reason' => 'Maintenance'])->assertRedirect();
        $this->actingAs($owner)->put(route('resources.update', $resource), ['name' => $resource->name, 'code' => $resource->code, 'total_quantity' => 1, 'unavailable_quantity' => 0])->assertSessionHasErrors('total_quantity');
        $block = $resource->unavailability()->firstOrFail();
        $this->actingAs($other)->patch(route('resources.unavailability.toggle', $block))->assertForbidden();
        $this->actingAs($other)->put(route('resources.unavailability.update', $block), ['quantity' => 1, 'starts_at' => '2030-02-01 08:00:00', 'ends_at' => '2030-02-01 11:00:00', 'reason' => 'Tamper'])->assertForbidden();
    }

    public function test_facility_unavailability_supports_edit_deactivate_reactivate_and_audit_history(): void
    {
        $owner = $this->manager('comlab');
        $resource = $this->resource($owner, 'Facility', 'P5-FACILITY-BLOCK', 1, 0);
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 1, 'starts_at' => '2030-03-01 08:00:00', 'ends_at' => '2030-03-01 10:00:00', 'reason' => 'Campus event'])->assertRedirect();
        $block = $resource->unavailability()->firstOrFail();
        $this->actingAs($owner)->put(route('resources.unavailability.update', $block), ['quantity' => 1, 'starts_at' => '2030-03-01 09:00:00', 'ends_at' => '2030-03-01 11:00:00', 'reason' => 'Updated event'])->assertRedirect();
        $this->actingAs($owner)->patch(route('resources.unavailability.toggle', $block))->assertRedirect();
        $this->actingAs($owner)->patch(route('resources.unavailability.toggle', $block))->assertRedirect();
        $this->assertDatabaseHas('resource_unavailability', ['id' => $block->id, 'active' => true, 'reason' => 'Updated event']);
        foreach (['resource_unavailability.created', 'resource_unavailability.updated', 'resource_unavailability.deactivated', 'resource_unavailability.activated'] as $action) {
            $this->assertDatabaseHas('audit_events', ['action' => $action, 'auditable_id' => $block->id]);
        }
    }

    public function test_facility_unavailability_respects_submitted_pending_and_approved_holds(): void
    {
        $owner = $this->manager('comlab');
        $requester = User::factory()->create([
            'role_id' => Role::where('code', 'student')->value('id'),
            'department_id' => Department::first()->id,
        ]);
        $statuses = ['Submitted', 'Pending Approval', 'Approved'];

        foreach ($statuses as $index => $status) {
            $resource = $this->resource($owner, 'Facility', 'P5-FACILITY-HOLD-'.$index, 1, 0);
            SpaceRequest::create([
                'public_reference' => 'P5-FACILITY-HOLD-REQUEST-'.$index,
                'type' => 'Facility',
                'requester_id' => $requester->id,
                'department_id' => $requester->department_id,
                'facility_resource_id' => $resource->id,
                'title' => 'Facility hold '.$status,
                'purpose' => 'Availability guard',
                'starts_at' => '2034-03-01 08:00:00',
                'ends_at' => '2034-03-01 10:00:00',
                'applied_on' => '2034-02-01',
                'status' => $status,
                'requester_name_snapshot' => $requester->name,
                'requester_role_snapshot' => 'student',
                'department_snapshot' => $requester->department->code,
            ]);

            $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), [
                'quantity' => 1,
                'starts_at' => '2034-03-01 09:00:00',
                'ends_at' => '2034-03-01 11:00:00',
                'reason' => 'Maintenance',
            ])->assertSessionHasErrors('starts_at');
        }

        $completedResource = $this->resource($owner, 'Facility', 'P5-FACILITY-COMPLETED', 1, 0);
        SpaceRequest::create([
            'public_reference' => 'P5-FACILITY-COMPLETED-REQUEST',
            'type' => 'Facility',
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'facility_resource_id' => $completedResource->id,
            'title' => 'Completed facility request',
            'purpose' => 'No longer blocks',
            'starts_at' => '2034-03-01 08:00:00',
            'ends_at' => '2034-03-01 10:00:00',
            'applied_on' => '2034-02-01',
            'status' => 'Completed',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $requester->department->code,
        ]);

        $this->actingAs($owner)->post(route('resources.unavailability.store', $completedResource), [
            'quantity' => 1,
            'starts_at' => '2034-03-01 09:00:00',
            'ends_at' => '2034-03-01 11:00:00',
            'reason' => 'Maintenance after completion',
        ])->assertRedirect();
    }

    public function test_unavailability_proposed_state_includes_borrowed_reserved_and_replaces_old_edit_contribution(): void
    {
        $owner = $this->manager('comlab');
        $resource = $this->resource($owner, 'Equipment', 'P5-PROPOSED', 5, 0);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]);
        $borrowed = $this->request($requester, 'Equipment', 'Completed', null, 3);
        RequestItem::create(['request_id' => $borrowed->id, 'resource_id' => $resource->id, 'requested_quantity' => 3, 'released_quantity' => 3, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $reserved = $this->request($requester, 'Equipment', 'Approved', null, 1);
        RequestItem::create(['request_id' => $reserved->id, 'resource_id' => $resource->id, 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 2, 'starts_at' => '2031-01-01 08:00:00', 'ends_at' => '2031-01-01 10:00:00', 'reason' => 'Too much'])->assertSessionHasErrors('quantity');
        $block = ResourceUnavailability::create(['resource_id' => $resource->id, 'created_by' => $owner->id, 'quantity' => 1, 'starts_at' => '2031-02-01 08:00:00', 'ends_at' => '2031-02-01 10:00:00', 'reason' => 'Existing', 'active' => true]);
        $this->actingAs($owner)->put(route('resources.unavailability.update', $block), ['quantity' => 1, 'starts_at' => '2031-02-01 08:00:00', 'ends_at' => '2031-02-01 10:00:00', 'reason' => 'Same'])->assertRedirect();
        $reactivation = ResourceUnavailability::create(['resource_id' => $resource->id, 'created_by' => $owner->id, 'quantity' => 2, 'starts_at' => '2031-03-01 08:00:00', 'ends_at' => '2031-03-01 10:00:00', 'reason' => 'Obligation conflict', 'active' => false]);
        $this->actingAs($owner)->patch(route('resources.unavailability.toggle', $reactivation))->assertSessionHasErrors('quantity');
    }

    public function test_expired_unavailability_is_preserved_but_excluded_from_current_recorded_balance(): void
    {
        $owner = $this->manager('gs_supervisor');
        $resource = $this->resource($owner, 'Equipment', 'P5-EXPIRED', 4, 0);
        ResourceUnavailability::create(['resource_id' => $resource->id, 'created_by' => $owner->id, 'quantity' => 3, 'starts_at' => '2020-01-01 08:00:00', 'ends_at' => '2020-01-01 10:00:00', 'reason' => 'Historical', 'active' => true]);
        ResourceUnavailability::create(['resource_id' => $resource->id, 'created_by' => $owner->id, 'quantity' => 1, 'starts_at' => '2032-01-01 08:00:00', 'ends_at' => '2032-01-01 10:00:00', 'reason' => 'Future', 'active' => true]);
        $inventory = app(ResourceManagementService::class)->inventoryFor($resource);
        $this->assertSame(1, $inventory['temporary_unavailable']);
        $this->assertSame(3, $inventory['available']);
        $this->assertDatabaseHas('resource_unavailability', ['reason' => 'Historical', 'active' => true]);
    }

    public function test_dedicated_resource_filters_preserve_context_and_equipment_breakdown_labels(): void
    {
        $owner = $this->manager('isso');
        $facility = $this->resource($owner, 'Facility', 'P5-FILTER-F', 1, 0);
        $equipment = $this->resource($owner, 'Equipment', 'P5-FILTER-E', 4, 1);
        $facilityResponse = $this->actingAs($owner)->get('/resources?kind=Facility&q=FILTER&status=active');
        $facilityResponse->assertOk()->assertSee('Facility Management')->assertSee('Facilities')->assertSee('name="kind" value="Facility"', false)->assertDontSee('Equipment Inventory');
        $equipmentResponse = $this->actingAs($owner)->get('/resources?kind=Equipment&q=FILTER&status=active');
        $equipmentResponse->assertOk()->assertSee('Equipment Management')->assertSee('Equipment Inventory')->assertSee('Temporary unavailable')->assertSee('Recorded balance')->assertSee('name="kind" value="Equipment"', false);
        $this->assertTrue($facility->exists && $equipment->exists);
    }

    public function test_resource_listing_and_details_generate_distinct_resource_edit_links(): void
    {
        $owner = $this->manager('isso');
        $resource = $this->resource($owner, 'Equipment', 'P5-LINKS', 10, 0);
        $listing = $this->actingAs($owner)->get('/resources?kind=Equipment');
        $listing->assertOk()->assertSee(route('resources.show', $resource), false)->assertSee(route('resources.edit', ['resource' => $resource->getRouteKey()]), false)->assertDontSee(route('resources.unavailability.edit', ['unavailability' => 1]), false);
        $details = $this->actingAs($owner)->get(route('resources.show', $resource));
        $details->assertOk()->assertSee(route('resources.edit', ['resource' => $resource->getRouteKey()]), false);
    }

    public function test_equipment_details_uses_status_modal_and_single_inventory_disclaimer(): void
    {
        $owner = $this->manager('isso');
        $resource = $this->resource($owner, 'Equipment', 'P5-MODAL', 3, 0);

        $response = $this->actingAs($owner)->get(route('resources.show', $resource));

        $response->assertOk()
            ->assertSee('data-equipment-status-dialog', false)
            ->assertSee('data-equipment-status-open', false)
            ->assertSee('Deactivate Equipment')
            ->assertDontSee('eq-status-action')
            ->assertSee('aria-modal="true"', false);
        $this->assertSame(1, substr_count($response->getContent(), 'Recorded balance is a conservative inventory summary'));
    }

    public function test_equipment_status_modal_renders_action_specific_notices_and_backend_errors(): void
    {
        $owner = $this->manager('isso');
        $resource = $this->resource($owner, 'Equipment', 'P5-MODAL-NOTICES', 3, 0);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]);
        $request = $this->request($requester, 'Equipment', 'Approved', null, 1);
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);

        $failedPage = $this->actingAs($owner)->from(route('resources.show', $resource))->followingRedirects()->patch(route('resources.toggle', $resource), ['reason' => 'Other', 'remarks' => 'Eligibility review completed.']);
        $failedPage->assertSee('Unable to deactivate equipment')
            ->assertSee('outstanding approved unit(s) for this equipment.')
            ->assertSee('Eligibility review completed.')
            ->assertSee('Deactivation restrictions')
            ->assertDontSee('@else')
            ->assertDontSee('@endif');

        $request->update(['status' => 'Completed']);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource), ['reason' => 'Other', 'remarks' => 'Deactivation completed safely.'])->assertRedirect();
        $resource->refresh();
        $reactivatedPage = $this->actingAs($owner)->get(route('resources.show', $resource));
        $reactivatedPage->assertSee('Reactivation does not clear damage, loss, maintenance, or other unavailability restrictions.')
            ->assertDontSee('Deactivation restrictions')
            ->assertDontSee('Equipment will be unavailable for borrowing until reactivated.')
            ->assertDontSee('@else')
            ->assertDontSee('@endif');
    }

    public function test_approved_equipment_request_details_render_without_feedback_reason(): void
    {
        $owner = $this->manager('isso');
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'), 'department_id' => Department::first()->id]);
        $resource = $this->resource($owner, 'Equipment', 'P5-REQUEST-DETAILS', 2, 0);
        $request = $this->request($requester, 'Equipment', 'Approved', null, 1);
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);

        $this->actingAs($requester)->get(route('requests.show', $request))
            ->assertOk()
            ->assertSee($request->public_reference)
            ->assertSee('Equipment accountability')
            ->assertDontSee('Reviewer feedback')
            ->assertDontSee('Undefined variable')
            ->assertDontSee('@else')
            ->assertDontSee('@endif');
    }

    public function test_facility_unavailability_hides_and_server_assigns_quantity_one(): void
    {
        $owner = $this->manager('comlab');
        $resource = $this->resource($owner, 'Facility', 'P5-FACILITY-QTY', 1, 0);
        $this->actingAs($owner)->get(route('resources.create', ['kind' => 'Facility']))->assertOk()->assertDontSee('name="quantity"', false);
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['starts_at' => '2035-01-01 08:00:00', 'ends_at' => '2035-01-01 10:00:00', 'reason' => 'Event', 'quantity' => 99])->assertRedirect();
        $block = $resource->unavailability()->firstOrFail();
        $this->assertSame(1, (int) $block->quantity);
        $this->actingAs($owner)->put(route('resources.unavailability.update', $block), ['starts_at' => '2035-01-01 08:00:00', 'ends_at' => '2035-01-01 11:00:00', 'reason' => 'Updated', 'quantity' => 99])->assertRedirect();
        $this->assertDatabaseHas('resource_unavailability', ['id' => $block->id, 'quantity' => 1]);
    }

    public function test_equipment_unavailability_obligation_aware_overlap_boundaries_are_enforced(): void
    {
        $owner = $this->manager('isso');
        $resource = $this->resource($owner, 'Equipment', 'P5-BOUNDARIES', 10, 0);
        $base = ['quantity' => 5, 'starts_at' => '2036-01-01 08:00:00', 'ends_at' => '2036-01-01 10:00:00', 'reason' => 'Maintenance'];
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), $base)->assertRedirect();
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 6, 'starts_at' => '2036-01-01 09:00:00', 'ends_at' => '2036-01-01 11:00:00', 'reason' => 'Too much'])->assertSessionHasErrors('quantity');
        $this->assertSame(1, $resource->unavailability()->count());
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 5, 'starts_at' => '2036-01-01 09:00:00', 'ends_at' => '2036-01-01 11:00:00', 'reason' => 'Full overlap'])->assertRedirect();
        $this->actingAs($owner)->post(route('resources.unavailability.store', $resource), ['quantity' => 10, 'starts_at' => '2036-01-01 12:00:00', 'ends_at' => '2036-01-01 13:00:00', 'reason' => 'Non overlapping'])->assertRedirect();
        $this->assertSame(3, $resource->unavailability()->count());
    }

    private function manager(string $code): User
    {
        $role = Role::where('code', $code)->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->where('active', true)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id, 'office_id' => $office->id, 'department_id' => null]);
    }

    private function resource(User $owner, string $kind, string $code, int $total, int $unavailable): Resource
    {
        return Resource::forceCreate(['office_id' => $owner->office_id, 'kind' => $kind, 'name' => 'Resource '.$code, 'code' => $code, 'capacity' => $kind === 'Facility' ? 20 : null, 'total_quantity' => $kind === 'Facility' ? 1 : $total, 'unavailable_quantity' => $kind === 'Facility' ? 0 : $unavailable, 'active' => true]);
    }

    private function request(User $requester, string $type, string $status, ?int $parentId, int $quantity): SpaceRequest
    {
        return SpaceRequest::create(['public_reference' => 'P5-'.uniqid(), 'type' => $type, 'requester_id' => $requester->id, 'department_id' => $requester->department_id, 'parent_request_id' => $parentId, 'title' => 'Phase 5 fixture', 'classification' => 'Academic', 'purpose' => 'Testing', 'starts_at' => '2030-01-01 08:00:00', 'ends_at' => '2030-01-01 10:00:00', 'applied_on' => '2029-12-01', 'status' => $status, 'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => $requester->role->code, 'department_snapshot' => $requester->department->code]);
    }
}
