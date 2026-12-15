<?php

namespace Tests\Feature;

use App\Models\EquipmentSetComponent;
use App\Models\EquipmentSetInstance;
use App\Models\Office;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\ResourceManagementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Batch4EquipmentSetManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_thirty_set_json_submission_persists_all_one_hundred_twenty_components(): void
    {
        $owner = $this->manager();
        $sets = [];
        $componentTypes = ['System unit', 'Monitor', 'Keyboard', 'Mouse'];
        for ($setIndex = 1; $setIndex <= 30; $setIndex++) {
            $sequence = str_pad((string) $setIndex, 3, '0', STR_PAD_LEFT);
            $sets[] = [
                'set_name' => "Desktop Set {$sequence}",
                'internal_identifier' => "TEST-CL1-PC-{$sequence}-".strtoupper(uniqid()),
                'condition' => 'Good',
                'components' => array_map(fn (string $type): array => [
                    'component_type' => $type,
                    'condition' => 'Good',
                    'manufacturer_name' => 'Test Manufacturer',
                    'model' => 'Test Model',
                ], $componentTypes),
            ];
        }
        $suffix = strtoupper(uniqid());
        $response = $this->actingAs($owner)->post(route('resources.store'), [
            'kind' => 'Equipment',
            'name' => 'Desktop Computers - COMLAB 1 '.$suffix,
            'recording_method' => 'per_item',
            'is_set' => '1',
            'borrow_mode' => 'separate',
            'set_instances_payload' => json_encode($sets, JSON_THROW_ON_ERROR),
            'set_instances_expected_count' => '30',
            'set_components_expected_count' => '120',
        ]);

        $response->assertRedirect();
        $resource = Resource::query()->where('name', 'Desktop Computers - COMLAB 1 '.$suffix)->firstOrFail();
        $this->assertSame(30, $resource->setInstances()->count());
        $this->assertSame(120, EquipmentSetComponent::query()->whereHas('setInstance', fn ($query) => $query->where('resource_id', $resource->id))->count());
        $this->assertSame(30, (int) $resource->fresh()->total_quantity);
        $this->assertSame(0, (int) $resource->fresh()->unavailable_quantity);
        $this->assertSame(30, app(ResourceManagementService::class)->inventoryFor($resource->fresh())['available']);
    }

    public function test_json_payload_with_incorrect_expected_counts_is_rejected_without_creating_a_resource(): void
    {
        $owner = $this->manager();
        $before = Resource::query()->count();
        $response = $this->actingAs($owner)->post(route('resources.store'), [
            'kind' => 'Equipment', 'name' => 'Incomplete Set Payload',
            'recording_method' => 'per_item', 'is_set' => '1', 'borrow_mode' => 'separate',
            'set_instances_payload' => json_encode([[
                'set_name' => 'Desktop Set 001', 'internal_identifier' => 'INCOMPLETE-'.uniqid(), 'condition' => 'Good',
                'components' => array_map(fn (string $type): array => ['component_type' => $type, 'condition' => 'Good'], ['System unit', 'Monitor', 'Keyboard', 'Mouse']),
            ]], JSON_THROW_ON_ERROR),
            'set_instances_expected_count' => '2',
            'set_components_expected_count' => '4',
        ]);

        $response->assertSessionHasErrors('set_instances_payload');
        $this->assertSame($before, Resource::query()->count());
    }

    public function test_set_management_edits_and_replaces_only_selected_identities_and_toggles_parent_balance(): void
    {
        $owner = $this->manager();
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment', 'name' => 'Managed Desktop Set '.uniqid(),
            'recording_method' => 'per_item', 'is_set' => true, 'borrow_mode' => 'separate',
            'set_instances' => [$this->desktopSet('Set One'), $this->desktopSet('Set Two')],
        ]);
        $sets = $resource->setInstances()->orderBy('id')->get();
        $first = $sets[0];
        $second = $sets[1];
        $originalComponent = $first->components()->where('component_type', 'Keyboard')->firstOrFail();

        $this->actingAs($owner)->get(route('resources.sets.index', $resource))
            ->assertOk()->assertSee('Set One')->assertSee('Set Two')->assertSee('Manage Components');
        $this->actingAs($owner)->put(route('resources.sets.update', [$resource, $first]), [
            'set_name' => 'Set One Updated', 'internal_identifier' => 'INTERNAL-ONE-'.uniqid(),
            'condition' => 'Good', 'model' => 'Desktop Model',
        ])->assertRedirect();
        $this->assertSame('Set One Updated', $first->fresh()->set_name);
        $this->assertSame($second->set_name, $second->fresh()->set_name);

        $this->actingAs($owner)->put(route('resources.sets.components.update', [$resource, $first, $originalComponent]), [
            'component_type' => 'Keyboard', 'condition' => 'Good', 'model' => 'Keyboard Updated', 'save_action' => 'save',
        ])->assertRedirect();
        $this->assertSame($originalComponent->id, $first->components()->where('component_type', 'Keyboard')->firstOrFail()->id);

        $this->actingAs($owner)->put(route('resources.sets.components.update', [$resource, $first, $originalComponent]), [
            'component_type' => 'Keyboard', 'condition' => 'Good', 'model' => 'Replacement Keyboard',
            'serial_number' => 'REPLACEMENT-'.uniqid(), 'save_action' => 'replace',
        ])->assertRedirect();
        $this->assertFalse($originalComponent->fresh()->active);
        $this->assertSame(5, $first->components()->count());
        $this->assertSame(4, $second->components()->count());

        $this->actingAs($owner)->patch(route('resources.sets.toggle', [$resource, $first]), [
            'active' => false, 'reason' => 'Owner approved set retirement',
        ])->assertRedirect();
        $this->assertFalse($first->fresh()->active);
        $this->assertSame(2, (int) $resource->fresh()->total_quantity);
        $this->assertSame(1, (int) $resource->fresh()->unavailable_quantity);

        $this->actingAs($owner)->patch(route('resources.sets.toggle', [$resource, $first]), [
            'active' => true, 'reason' => 'Set returned to active inventory',
        ])->assertRedirect();
        $this->assertTrue($first->fresh()->active);
        $this->assertSame(0, (int) $resource->fresh()->unavailable_quantity);
    }

    public function test_temporary_unavailability_restoration_and_activation_are_independent_and_audited(): void
    {
        $owner = $this->manager();
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment', 'name' => 'Temporary status set '.uniqid(),
            'recording_method' => 'per_item', 'is_set' => true, 'borrow_mode' => 'separate',
            'set_instances' => [$this->desktopSet('Set One'), $this->desktopSet('Set Two')],
        ]);
        $set = $resource->setInstances()->orderBy('id')->firstOrFail();

        $this->actingAs($owner)->patch(route('resources.sets.temporary-availability', [$resource, $set]), [
            'action' => 'mark', 'reason' => " \t ",
        ])->assertSessionHasErrors('reason');

        $this->actingAs($owner)->patch(route('resources.sets.temporary-availability', [$resource, $set]), [
            'action' => 'mark', 'reason' => 'Repair inspection',
        ])->assertRedirect();
        $this->assertSame('Repair inspection', $set->fresh()->temporary_unavailability_reason);
        $this->assertNotNull($set->fresh()->temporarily_unavailable_at);
        $this->assertSame(1, (int) $resource->fresh()->unavailable_quantity);
        $this->assertSame(1, app(ResourceManagementService::class)->inventoryFor($resource->fresh())['available']);

        $this->actingAs($owner)->patch(route('resources.sets.toggle', [$resource, $set]), [
            'active' => false, 'reason' => 'Approved permanent deactivation',
        ])->assertRedirect();
        $this->assertSame('Repair inspection', $set->fresh()->temporary_unavailability_reason);

        $this->actingAs($owner)->patch(route('resources.sets.toggle', [$resource, $set]), [
            'active' => true, 'reason' => 'Approved return to active inventory',
        ])->assertRedirect();
        $this->assertSame('Repair inspection', $set->fresh()->temporary_unavailability_reason);
        $this->assertSame(1, (int) $resource->fresh()->unavailable_quantity);

        $this->actingAs($owner)->patch(route('resources.sets.temporary-availability', [$resource, $set]), [
            'action' => 'restore',
        ])->assertRedirect();
        $this->assertNull($set->fresh()->temporary_unavailability_reason);
        $this->assertNull($set->fresh()->temporarily_unavailable_at);
        $this->assertSame(0, (int) $resource->fresh()->unavailable_quantity);
        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $owner->id,
            'action' => 'equipment_set.temporarily_unavailable',
            'auditable_type' => EquipmentSetInstance::class,
            'auditable_id' => $set->id,
        ]);
        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $owner->id,
            'action' => 'equipment_set.availability_restored',
            'auditable_type' => EquipmentSetInstance::class,
            'auditable_id' => $set->id,
        ]);
    }

    public function test_populated_manage_components_view_renders_active_and_historical_component_records(): void
    {
        $owner = $this->manager();
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment', 'name' => 'Manage Components View '.uniqid(),
            'recording_method' => 'per_item', 'is_set' => true, 'borrow_mode' => 'separate',
            'set_instances' => [$this->desktopSet('Desktop Set 001')],
        ]);
        $set = $resource->setInstances()->firstOrFail();
        $keyboard = $set->components()->where('component_type', 'Keyboard')->firstOrFail();

        app(ResourceManagementService::class)->saveSetComponent($owner, $resource, $set, [
            'component_type' => 'Keyboard', 'condition' => 'Good', 'model' => 'Replacement Keyboard',
        ], $keyboard, true);

        $historicalKeyboard = $keyboard->fresh();
        $response = $this->actingAs($owner)->get(route('resources.sets.components', [$resource, $set]));

        $response->assertOk()
            ->assertSee('System unit')
            ->assertSee('Monitor')
            ->assertSee('Keyboard')
            ->assertSee('Mouse')
            ->assertSee('Inactive · Good')
            ->assertSee('Edit Component / Replace')
            ->assertSee('data-equipment-component-id="'.$historicalKeyboard->id.'"', false)
            ->assertSee('data-equipment-component-id="'.$keyboard->fresh()->id.'"', false);

        $this->assertFalse($historicalKeyboard->active);
        $this->assertTrue($keyboard->fresh()->active);
        $this->assertSame(5, $set->components()->count());
    }

    private function desktopSet(string $name): array
    {
        return [
            'set_name' => $name, 'condition' => 'Good',
            'components' => array_map(fn (string $type): array => ['component_type' => $type, 'condition' => 'Good'], ['System unit', 'Monitor', 'Keyboard', 'Mouse']),
        ];
    }

    private function manager(): User
    {
        $role = Role::query()->where('code', 'comlab')->firstOrFail();
        $office = Office::query()->where('manager_role_id', $role->id)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id, 'office_id' => $office->id, 'department_id' => null]);
    }
}
