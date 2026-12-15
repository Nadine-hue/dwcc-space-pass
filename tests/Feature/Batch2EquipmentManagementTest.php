<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Department;
use App\Models\EquipmentIncident;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\EquipmentPickerCatalog;
use App\Services\RequestDraftService;
use App\Services\ResourceManagementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Batch2EquipmentManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_per_item_equipment_accepts_serial_only_property_only_and_both(): void
    {
        $owner = $this->manager('comlab');

        $serialOnly = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Serial Only Laptop',
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'serial_number' => 'SN-SERIAL-ONLY-'.uniqid(),
            'manufacturer_name' => 'Dell',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);
        $this->assertNull($serialOnly->code);
        $this->assertDatabaseHas('resource_serials', [
            'resource_id' => $serialOnly->id,
            'serial_number' => $serialOnly->serials->first()->serial_number,
            'manufacturer_name' => 'Dell',
        ]);

        $propertyOnly = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Property Only Projector',
            'code' => 'P2-PROPERTY-ONLY-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);
        $this->assertSame($propertyOnly->code, $propertyOnly->propertyCode?->code);
        $this->assertDatabaseMissing('resource_serials', ['resource_id' => $propertyOnly->id]);
    }

    public function test_per_item_equipment_requires_one_identifier(): void
    {
        $owner = $this->manager('comlab');

        try {
            app(ResourceManagementService::class)->create($owner, [
                'kind' => 'Equipment',
                'name' => 'Missing Identifiers',
                'recording_method' => 'per_item',
                'is_set' => false,
                'borrow_mode' => 'separate',
                'total_quantity' => 1,
                'unavailable_quantity' => 0,
            ]);
            $this->fail('Per-item equipment without a serial or property code must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('serial_number', $exception->errors());
        }
    }

    public function test_quantity_equipment_can_register_without_property_code(): void
    {
        $owner = $this->manager('isso');
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Monoblock Chairs',
            'recording_method' => 'quantity',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 100,
            'unavailable_quantity' => 0,
        ]);

        $this->assertNull($resource->code);
        $this->assertSame(100, $resource->total_quantity);
        $this->assertDatabaseMissing('equipment_property_codes', ['resource_id' => $resource->id]);
    }

    public function test_facility_create_excludes_equipment_set_payload_and_normalizes_database_times(): void
    {
        $owner = $this->manager('comlab');
        $code = 'FAC-TIME-'.strtoupper(uniqid());
        $this->actingAs($owner)->get(route('resources.create', ['kind' => 'Facility']))
            ->assertOk()->assertDontSee('data-equipment-form', false)->assertDontSee('name="set_instances_payload"', false);

        $this->actingAs($owner)->post(route('resources.store'), [
            'kind' => 'Facility',
            'name' => 'Facility with database times',
            'code' => $code,
            'capacity' => '30',
            'opening_time' => '08:00:00',
            'closing_time' => '17:00:00',
            // Facilities must ignore even malformed equipment-only payloads.
            'set_instances_payload' => ['not' => 'JSON text'],
            'set_instances_expected_count' => 'not-a-count',
            'recording_method' => ['not-an-equipment-value'],
            'is_set' => 'not-a-boolean',
        ])->assertRedirect();

        $this->assertDatabaseHas('resources', [
            'code' => $code,
            'kind' => 'Facility',
            'capacity' => 30,
            'opening_time' => '08:00:00',
            'closing_time' => '17:00:00',
        ]);
    }

    public function test_facility_update_preserves_assigned_equipment_sets_when_equipment_payload_is_present(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility', 'name' => 'Original facility', 'code' => 'FAC-ORIGINAL-'.strtoupper(uniqid()),
            'capacity' => 20, 'opening_time' => '08:00', 'closing_time' => '17:00',
        ]);
        $sets = [[
            'set_name' => 'Computer set preserved',
            'internal_identifier' => 'SET-PRESERVED-'.strtoupper(uniqid()),
            'condition' => 'Good',
            'components' => array_map(fn (string $type): array => ['component_type' => $type, 'condition' => 'Good'], ['System unit', 'Monitor', 'Keyboard', 'Mouse']),
        ]];
        $equipment = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment', 'name' => 'Assigned desktop set', 'recording_method' => 'per_item',
            'is_set' => true, 'borrow_mode' => 'facility_only', 'facility_resource_id' => $facility->id,
            'set_instances' => $sets,
        ]);
        $set = $equipment->setInstances()->firstOrFail();
        $componentIds = $set->components()->orderBy('id')->pluck('id')->all();
        $this->actingAs($owner)->get(route('resources.edit', $facility))->assertOk()
            ->assertDontSee('data-equipment-form', false)->assertDontSee('name="set_instances_payload"', false)
            ->assertSee('name="opening_time" type="time" value="08:00"', false)
            ->assertSee('name="closing_time" type="time" value="17:00"', false);

        $this->actingAs($owner)->put(route('resources.update', $facility), [
            'name' => 'Renamed facility',
            'code' => 'FAC-UPDATED-'.strtoupper(uniqid()),
            'capacity' => '30',
            'opening_time' => '08:00:00',
            'closing_time' => '17:00:00',
            'set_instances_payload' => ['invalid' => 'equipment payload'],
            'set_instances' => 'invalid equipment data',
            'is_set' => 'not-a-boolean',
        ])->assertRedirect();

        $this->assertSame('Renamed facility', $facility->fresh()->name);
        $this->assertSame(30, $facility->fresh()->capacity);
        $this->assertSame('08:00:00', $facility->fresh()->opening_time);
        $this->assertSame('17:00:00', $facility->fresh()->closing_time);
        $this->assertSame($facility->id, $equipment->fresh()->facility_resource_id);
        $this->assertSame($set->id, $equipment->fresh()->setInstances()->sole()->id);
        $this->assertSame($componentIds, $set->fresh()->components()->orderBy('id')->pluck('id')->all());

        $editUrl = route('resources.edit', $facility);
        $this->from($editUrl)->put(route('resources.update', $facility), [
            'name' => 'Renamed facility', 'code' => $facility->fresh()->code, 'capacity' => '30',
            'opening_time' => '17:00:00', 'closing_time' => '08:00:00',
        ])->assertRedirect($editUrl)->assertSessionHasErrors('closing_time');
        $this->get($editUrl)->assertOk()
            ->assertSee('name="opening_time" type="time" value="17:00"', false)
            ->assertSee('name="closing_time" type="time" value="08:00"', false);
        $this->assertSame('08:00:00', $facility->fresh()->opening_time);
        $this->assertSame('17:00:00', $facility->fresh()->closing_time);
    }

    public function test_facility_rejects_invalid_operating_time_order_and_keeps_entered_values(): void
    {
        $owner = $this->manager('comlab');
        $formUrl = route('resources.create', ['kind' => 'Facility']);
        $this->actingAs($owner)->get($formUrl)->assertOk();

        $this->from($formUrl)->post(route('resources.store'), [
            'kind' => 'Facility', 'name' => 'Invalid operating interval',
            'code' => 'FAC-INVALID-TIME-'.strtoupper(uniqid()), 'capacity' => '10',
            'opening_time' => '17:00', 'closing_time' => '08:00',
        ])->assertRedirect($formUrl)->assertSessionHasErrors('closing_time');

        $this->get($formUrl)->assertOk()
            ->assertSee('name="opening_time" type="time" value="17:00"', false)
            ->assertSee('name="closing_time" type="time" value="08:00"', false);
    }

    public function test_serial_numbers_may_repeat_for_different_manufacturers(): void
    {
        $owner = $this->manager('comlab');
        $serial = 'SHARED-SERIAL-'.uniqid();

        app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Dell Device',
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'serial_number' => $serial,
            'manufacturer_name' => 'Dell',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);
        app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'HP Device',
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'serial_number' => $serial,
            'manufacturer_name' => 'HP',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);

        $this->assertDatabaseCount('resource_serials', 2);
    }

    public function test_duplicate_serial_for_same_manufacturer_is_rejected(): void
    {
        $owner = $this->manager('comlab');
        $serial = 'DUP-SERIAL-'.uniqid();

        app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'First Dell Device',
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'serial_number' => $serial,
            'manufacturer_name' => 'Dell',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);

        try {
            app(ResourceManagementService::class)->create($owner, [
                'kind' => 'Equipment',
                'name' => 'Second Dell Device',
                'recording_method' => 'per_item',
                'is_set' => false,
                'borrow_mode' => 'separate',
                'serial_number' => $serial,
                'manufacturer_name' => 'Dell',
                'total_quantity' => 1,
                'unavailable_quantity' => 0,
            ]);
            $this->fail('Duplicate manufacturer serial numbers for the same manufacturer must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('serial_number', $exception->errors());
        }
    }

    public function test_set_components_may_be_registered_without_identifiers(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility',
            'name' => 'Untagged Component Lab',
            'code' => 'B2-UNTAGGED-FAC-'.uniqid(),
            'capacity' => 30,
        ]);
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Untagged Desktop Set',
            'recording_method' => 'per_item',
            'is_set' => true,
            'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'set_instances' => [[
                'condition' => 'Good',
                'components' => [
                    ['component_type' => 'Keyboard', 'serial_number' => null, 'property_code' => null, 'condition' => 'Good'],
                    ['component_type' => 'Mouse', 'serial_number' => null, 'property_code' => null, 'condition' => 'Good'],
                ],
            ]],
        ]);

        $this->assertSame(1, $resource->setInstances()->count());
        $this->assertSame(0, $resource->propertyCode()->count());
        $this->assertSame(0, $resource->setInstances()->first()->components()->whereNotNull('serial_number')->count());
    }

    public function test_equipment_form_uses_compact_conditional_controls_and_no_photo_field(): void
    {
        $owner = $this->manager('comlab');

        $this->actingAs($owner)->get(route('resources.create', ['kind' => 'Equipment']))
            ->assertOk()
            ->assertSee('How is this equipment recorded?', false)
            ->assertSee('How can this equipment be borrowed?', false)
            ->assertSee('Property identification code', false)
            ->assertSee('Manufacturer serial number', false)
            ->assertDontSee('Technical specifications', false)
            ->assertDontSee('Equipment photo', false)
            ->assertDontSee('name="photo"', false)
            ->assertDontSee('Storage or deployment facility', false)
            ->assertSee('Date purchased (D/P)', false)
            ->assertSee('Date deployed (D/D)', false)
            ->assertSee('Additional Information', false)
            ->assertSee('data-additional-information', false)
            ->assertDontSee('data-add-specification', false)
            ->assertDontSee('name="technical_specifications', false);
    }

    public function test_edit_without_specification_fields_preserves_existing_saved_specifications(): void
    {
        $owner = $this->manager('comlab');
        $savedSpecifications = [
            ['name' => 'Processor', 'value' => 'Intel Core i5'],
            ['name' => 'RAM', 'value' => '8 GB'],
        ];
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Specification Preservation',
            'code' => 'B2-SPEC-PRESERVE-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
            'technical_specifications' => $savedSpecifications,
        ]);

        $this->actingAs($owner)->put(route('resources.update', $resource), [
            'name' => 'Specification Preservation Updated',
            'code' => $resource->code,
            'recording_method' => 'per_item',
            'is_set' => '0',
            'borrow_mode' => 'separate',
            'serial_number' => $resource->serials->first()?->serial_number,
        ])->assertRedirect();

        $this->assertSame('Specification Preservation Updated', $resource->fresh()->name);
        $this->assertSame($savedSpecifications, $resource->fresh()->technical_specifications);
    }

    public function test_validation_errors_preserve_entered_equipment_values(): void
    {
        $owner = $this->manager('comlab');

        $this->actingAs($owner)->post(route('resources.store'), [
            'kind' => 'Equipment',
            'name' => 'Preserved Desktop',
            'code' => 'B2-PRESERVE-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => '0',
            'borrow_mode' => 'facility_only',
            'brand' => 'Preserved Brand',
            'model' => 'Preserved Model',
        ])->assertSessionHasErrors('facility_resource_id')
            ->assertSessionHasInput('name', 'Preserved Desktop')
            ->assertSessionHasInput('brand', 'Preserved Brand')
            ->assertSessionHasInput('model', 'Preserved Model');
    }

    public function test_edit_form_preserves_existing_set_instances_components_and_property_codes(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility',
            'name' => 'Edit Set Facility',
            'code' => 'B2-EDIT-FAC-'.uniqid(),
            'capacity' => 30,
        ]);
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'name' => 'Editable Desktop Set',
            'code' => 'B2-EDIT-CAT-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => true,
            'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'set_instances' => [[
                'property_code' => 'B2-EDIT-SET-'.uniqid(),
                'condition' => 'Good',
                'components' => [
                    ['component_type' => 'System unit', 'property_code' => 'B2-EDIT-SU-'.uniqid(), 'serial_number' => 'SN-EDIT', 'brand' => 'Dell', 'model' => 'OptiPlex', 'condition' => 'Good'],
                    ['component_type' => 'Monitor', 'property_code' => 'B2-EDIT-MON-'.uniqid(), 'serial_number' => 'MON-EDIT', 'condition' => 'Good'],
                ],
            ]],
        ]);

        $this->actingAs($owner)->get(route('resources.edit', $resource))
            ->assertOk()
            ->assertSee('Editable Desktop Set', false)
            ->assertSee('SN-EDIT', false)
            ->assertSee('Dell', false)
            ->assertSee('OptiPlex', false)
            ->assertSee('data-set-instance', false)
            ->assertDontSee('Equipment photo', false);

        $instance = $resource->setInstances()->firstOrFail();
        $component = $instance->components()->where('component_type', 'System unit')->firstOrFail();
        $this->actingAs($owner)->put(route('resources.update', $resource), [
            'name' => 'Editable Desktop Set Updated',
            'code' => $resource->code,
            'recording_method' => 'per_item',
            'is_set' => '1',
            'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'set_instances' => [[
                'id' => $instance->id,
                'property_code' => $instance->propertyCode->code,
                'condition' => 'Good',
                'components' => [[
                    'id' => $component->id,
                    'component_type' => 'System unit',
                    'property_code' => $component->propertyCode->code,
                    'serial_number' => 'SN-EDIT-UPDATED',
                    'brand' => 'Dell',
                    'model' => 'OptiPlex',
                    'condition' => 'Good',
                ], [
                    'component_type' => 'Monitor',
                    'property_code' => 'B2-EDIT-MON-NEW-'.uniqid(),
                    'serial_number' => 'MON-NEW',
                    'condition' => 'Good',
                ]],
            ]],
        ])->assertRedirect();

        $this->assertSame(1, $resource->setInstances()->count());
        $this->assertSame('SN-EDIT-UPDATED', $component->fresh()->serial_number);
        $this->assertSame('Editable Desktop Set Updated', $resource->fresh()->name);
    }

    public function test_four_components_survive_http_create_edit_and_detail_hydration(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility', 'name' => 'Four Component Lab', 'code' => 'B2-FOUR-FAC-'.uniqid(), 'capacity' => 30,
        ]);
        $suffix = strtoupper(uniqid());
        $components = [
            ['component_type' => 'System unit', 'property_code' => "TEST-CPU-{$suffix}", 'serial_number' => "TEST-CPU-SN-{$suffix}", 'manufacturer_name' => 'Dell', 'model' => 'OptiPlex 7090', 'condition' => 'Good'],
            ['component_type' => 'Monitor', 'property_code' => "TEST-MON-{$suffix}", 'serial_number' => "TEST-MON-SN-{$suffix}", 'manufacturer_name' => 'Dell', 'model' => 'P2422H', 'condition' => 'Good'],
            ['component_type' => 'Keyboard', 'property_code' => "TEST-KB-{$suffix}", 'serial_number' => "TEST-KB-SN-{$suffix}", 'manufacturer_name' => 'Logitech', 'model' => 'K120', 'condition' => 'Good'],
            ['component_type' => 'Mouse', 'property_code' => "TEST-MS-{$suffix}", 'serial_number' => "TEST-MS-SN-{$suffix}", 'manufacturer_name' => 'Logitech', 'model' => 'B100', 'condition' => 'Good'],
        ];
        $secondComponents = array_map(fn (array $component): array => array_replace($component, [
            'property_code' => $component['property_code'].'-SECOND',
            'serial_number' => $component['serial_number'].'-SECOND',
        ]), $components);
        $payload = [
            'kind' => 'Equipment', 'name' => 'Four Component Desktop '.$suffix,
            'recording_method' => 'per_item', 'is_set' => '1', 'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'set_instances' => [[
                'set_name' => 'Complete Desktop '.$suffix,
                'property_code' => 'TEST-SET-'.$suffix,
                'serial_number' => 'TEST-SET-SN-'.$suffix,
                'manufacturer_name' => 'Dell', 'model' => 'OptiPlex 7090', 'condition' => 'Good',
                'components' => $components,
            ], [
                'set_name' => 'Independent Desktop '.$suffix,
                'property_code' => 'TEST-SET-SECOND-'.$suffix,
                'serial_number' => 'TEST-SET-SN-SECOND-'.$suffix,
                'manufacturer_name' => 'Dell', 'model' => 'OptiPlex 7090', 'condition' => 'Good',
                'components' => $secondComponents,
            ]],
        ];

        $this->actingAs($owner)->post(route('resources.store'), $payload)->assertRedirect();
        $resource = Resource::query()->where('name', $payload['name'])->firstOrFail();
        $instances = $resource->setInstances()->with(['propertyCode', 'components.propertyCode'])->orderBy('id')->get();
        $instance = $instances->firstOrFail();
        $secondInstance = $instances->get(1);
        $this->assertNotNull($secondInstance);
        $this->assertCount(4, $instance->components);
        $this->assertCount(4, $secondInstance->components);
        $this->assertSame(2, app(ResourceManagementService::class)->inventoryFor($resource->fresh())['available']);

        $editUrl = route('resources.edit', $resource);
        $this->actingAs($owner)->get($editUrl)->assertOk()
            ->assertSee('TEST-CPU-'.$suffix, false)->assertSee('TEST-MON-'.$suffix, false)
            ->assertSee('TEST-KB-'.$suffix, false)->assertSee('TEST-MS-'.$suffix, false);
        $showUrl = route('resources.show', $resource);
        $this->actingAs($owner)->get($showUrl)->assertOk()
            ->assertSee('TEST-CPU-SN-'.$suffix, false)->assertSee('TEST-MON-SN-'.$suffix, false)
            ->assertSee('TEST-KB-SN-'.$suffix, false)->assertSee('TEST-MS-SN-'.$suffix, false);

        $updatedComponents = $instance->components->map(function ($component) use ($suffix): array {
            return [
                'id' => $component->id, 'component_type' => $component->component_type,
                'property_code' => $component->propertyCode?->code,
                'serial_number' => $component->serial_number, 'manufacturer_name' => $component->manufacturer_name,
                'model' => $component->component_type === 'Keyboard' ? 'K120 Updated' : $component->model,
                'condition' => $component->condition,
            ];
        })->all();
        $updatedSecondComponents = $secondInstance->components->map(fn ($component): array => [
            'id' => $component->id, 'component_type' => $component->component_type,
            'property_code' => $component->propertyCode?->code,
            'serial_number' => $component->serial_number, 'manufacturer_name' => $component->manufacturer_name,
            'model' => $component->model, 'condition' => $component->condition,
        ])->all();
        $updatedSets = [[
            'id' => $instance->id, 'set_name' => $instance->set_name,
            'property_code' => $instance->propertyCode->code, 'serial_number' => $instance->serial_number,
            'manufacturer_name' => $instance->manufacturer_name, 'model' => $instance->model,
            'condition' => 'Good', 'components' => $updatedComponents,
        ], [
            'id' => $secondInstance->id, 'set_name' => $secondInstance->set_name,
            'property_code' => $secondInstance->propertyCode->code, 'serial_number' => $secondInstance->serial_number,
            'manufacturer_name' => $secondInstance->manufacturer_name, 'model' => $secondInstance->model,
            'condition' => 'Good', 'components' => $updatedSecondComponents,
        ]];
        $this->actingAs($owner)->put(route('resources.update', $resource), [
            'name' => $resource->name, 'recording_method' => 'per_item', 'is_set' => '1',
            'borrow_mode' => 'facility_only', 'facility_resource_id' => $facility->id,
            'set_instances' => $updatedSets,
        ])->assertRedirect();

        $instance->refresh();
        $secondInstance->refresh();
        $this->assertCount(4, $instance->components()->get());
        $this->assertCount(4, $secondInstance->components()->get());
        $this->assertSame('K120 Updated', $instance->components()->where('component_type', 'Keyboard')->value('model'));
        $this->assertSame(2, app(ResourceManagementService::class)->inventoryFor($resource->fresh())['available']);

        $duplicateIds = $updatedComponents;
        $duplicateIds[1]['id'] = $duplicateIds[0]['id'];
        $duplicateSets = $updatedSets;
        $duplicateSets[0]['components'] = $duplicateIds;
        $this->actingAs($owner)->put(route('resources.update', $resource), [
            'name' => $resource->name, 'recording_method' => 'per_item', 'is_set' => '1',
            'borrow_mode' => 'facility_only', 'facility_resource_id' => $facility->id,
            'set_instances' => $duplicateSets,
        ])->assertSessionHasErrors();
        $this->assertCount(4, $instance->components()->get());
    }

    public function test_category_names_are_unique_per_office_collection_and_can_activate_without_hiding_references(): void
    {
        $owner = $this->manager('comlab');
        $collection = Collection::query()->create([
            'office_id' => $owner->office_id,
            'name' => 'Desktop '.uniqid(),
            'active' => true,
        ]);
        $category = Category::query()->create([
            'collection_id' => $collection->id,
            'name' => '  Desktop Computers ',
            'active' => true,
        ]);
        $resource = Resource::forceCreate([
            'office_id' => $owner->office_id,
            'collection_id' => $collection->id,
            'category_id' => $category->id,
            'kind' => 'Equipment',
            'name' => 'Existing desktop',
            'code' => 'B2-CATEGORY-'.uniqid(),
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
            'active' => true,
        ]);

        $this->actingAs($owner)->post(route('resources.categories.store'), [
            'collection_id' => $collection->id,
            'name' => 'desktop computers',
        ])->assertSessionHasErrors('name');
        $this->assertDatabaseMissing('categories', [
            'collection_id' => $collection->id,
            'name' => 'desktop computers',
        ]);

        $this->actingAs($owner)->patch(route('resources.categories.toggle', $category))
            ->assertRedirect();
        $this->assertFalse($category->fresh()->active);
        $this->assertModelExists($resource);

        $this->actingAs($owner)->get(route('resources.create', ['kind' => 'Equipment']))
            ->assertOk()
            ->assertSee('name="category_id"', false)
            ->assertDontSee('Desktop Computers');
    }

    public function test_inline_category_creation_returns_the_new_active_category(): void
    {
        $owner = $this->manager('comlab');
        $collection = Collection::query()->create([
            'office_id' => $owner->office_id,
            'name' => 'Peripherals '.uniqid(),
            'active' => true,
        ]);

        $this->actingAs($owner)->postJson(route('resources.categories.store'), [
            'collection_id' => $collection->id,
            'name' => 'Keyboards',
        ])->assertOk()
            ->assertJsonPath('category.name', 'Keyboards');
        $this->assertDatabaseHas('categories', [
            'collection_id' => $collection->id,
            'name' => 'Keyboards',
            'active' => true,
        ]);
    }

    public function test_facility_only_equipment_requires_a_facility_and_appears_in_linked_picker(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility',
            'name' => 'COMLAB Assigned',
            'code' => 'B2-FAC-'.uniqid(),
            'capacity' => 30,
        ]);

        $this->actingAs($owner)->post(route('resources.store'), [
            'kind' => 'Equipment',
            'code' => 'B2-FAC-EQP-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => '0',
            'borrow_mode' => 'facility_only',
            'collection_id' => null,
            'category_id' => null,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ])->assertSessionHasErrors('facility_resource_id');

        $facilityOnly = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => 'B2-FAC-EQP-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);

        $separate = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => 'B2-PORTABLE-'.uniqid(),
            'recording_method' => 'quantity',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 2,
            'unavailable_quantity' => 0,
        ]);

        $groups = app(EquipmentPickerCatalog::class)->groups(app(ResourceManagementService::class));
        $this->assertTrue($groups->contains(fn (Resource $resource): bool => (int) $resource->id === $facilityOnly->id));
        $this->assertTrue($groups->contains(fn (Resource $resource): bool => (int) $resource->id === $separate->id));
    }

    public function test_desktop_set_preserves_set_and_component_property_codes_and_derives_unavailability(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility',
            'name' => 'Set Lab',
            'code' => 'B2-SET-FAC-'.uniqid(),
            'capacity' => 30,
        ]);
        $setCode = 'B2-SET-CATALOG-'.uniqid();
        $setPropertyCode = 'B2-DESKTOP-'.uniqid();
        $componentCode = 'B2-SU-'.uniqid();

        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => $setCode,
            'recording_method' => 'per_item',
            'is_set' => true,
            'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
            'set_instances' => [[
                'property_code' => $setPropertyCode,
                'condition' => 'Good',
                'components' => [
                    ['component_type' => 'System unit', 'property_code' => $componentCode, 'serial_number' => 'SN-'.uniqid(), 'condition' => 'Lost'],
                    ['component_type' => 'Monitor', 'property_code' => 'B2-MON-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                    ['component_type' => 'Keyboard', 'property_code' => 'B2-KB-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                    ['component_type' => 'Mouse', 'property_code' => 'B2-MOUSE-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                ],
            ]],
        ]);

        $this->assertSame(1, $resource->total_quantity);
        $this->assertSame(1, $resource->fresh()->unavailable_quantity);
        $this->assertDatabaseHas('equipment_property_codes', ['code' => $setPropertyCode]);
        $this->assertDatabaseHas('equipment_property_codes', ['code' => $componentCode]);
        $this->assertFalse($resource->setInstances()->firstOrFail()->active);

        $duplicate = app(ResourceManagementService::class);
        try {
            $duplicate->create($owner, [
                'kind' => 'Equipment',
                'code' => 'B2-DUPLICATE-'.uniqid(),
                'recording_method' => 'per_item',
                'is_set' => true,
                'borrow_mode' => 'facility_only',
                'facility_resource_id' => $facility->id,
                'total_quantity' => 1,
                'unavailable_quantity' => 0,
                'set_instances' => [[
                    'property_code' => $setPropertyCode,
                    'condition' => 'Good',
                    'components' => [
                        ['component_type' => 'System unit', 'property_code' => 'B2-DUP-SU-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                        ['component_type' => 'Monitor', 'property_code' => 'B2-DUP-MON-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                        ['component_type' => 'Keyboard', 'property_code' => 'B2-DUP-KB-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                        ['component_type' => 'Mouse', 'property_code' => 'B2-DUP-MOUSE-'.uniqid(), 'serial_number' => null, 'condition' => 'Good'],
                    ],
                ]],
            ]);
            $this->fail('A duplicate set property code must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('property_code', $exception->errors());
        }
    }

    public function test_legacy_quantity_equipment_remains_usable_without_new_classification(): void
    {
        $owner = $this->manager('isso');
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => 'B2-LEGACY-'.uniqid(),
            'total_quantity' => 4,
            'unavailable_quantity' => 1,
        ]);

        $this->assertSame(4, $resource->total_quantity);
        $this->assertSame(1, $resource->unavailable_quantity);
        $this->assertNull($resource->recording_method);
        $this->assertFalse($resource->is_set);
        $this->assertNull($resource->borrow_mode);
    }

    public function test_property_code_is_globally_unique_across_resource_set_and_component_records(): void
    {
        $owner = $this->manager('comlab');
        $code = 'B2-GLOBAL-'.uniqid();
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => $code,
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);
        $this->assertDatabaseHas('equipment_property_codes', ['resource_id' => $resource->id, 'code' => $code]);

        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility',
            'name' => 'Code Facility',
            'code' => 'B2-CODE-FAC-'.uniqid(),
            'capacity' => 10,
        ]);
        try {
            app(ResourceManagementService::class)->create($owner, [
                'kind' => 'Equipment',
                'code' => 'B2-CODE-DUP-'.uniqid(),
                'recording_method' => 'per_item',
                'is_set' => true,
                'borrow_mode' => 'facility_only',
                'facility_resource_id' => $facility->id,
                'set_instances' => [[
                    'property_code' => $code,
                    'condition' => 'Good',
                    'components' => [
                        ['component_type' => 'System unit', 'property_code' => 'B2-GC-SU-'.uniqid(), 'condition' => 'Good'],
                        ['component_type' => 'Monitor', 'property_code' => 'B2-GC-MON-'.uniqid(), 'condition' => 'Good'],
                        ['component_type' => 'Keyboard', 'property_code' => 'B2-GC-KB-'.uniqid(), 'condition' => 'Good'],
                        ['component_type' => 'Mouse', 'property_code' => 'B2-GC-MOUSE-'.uniqid(), 'condition' => 'Good'],
                    ],
                ]],
            ]);
            $this->fail('A set code matching an individual resource code must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('property_code', $exception->errors());
        }
    }

    public function test_property_code_normalized_key_rejects_case_and_whitespace_variants(): void
    {
        $owner = $this->manager('isso');
        $code = '  B2-NORMALIZED-'.uniqid().'  ';
        app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => trim($code),
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);

        try {
            app(ResourceManagementService::class)->create($owner, [
                'kind' => 'Equipment',
                'code' => mb_strtolower(trim($code)),
                'recording_method' => 'per_item',
                'is_set' => false,
                'borrow_mode' => 'separate',
                'total_quantity' => 1,
                'unavailable_quantity' => 0,
            ]);
            $this->fail('A normalized duplicate property code must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('code', $exception->errors());
        }
    }

    public function test_facility_only_equipment_is_rejected_by_the_draft_backend(): void
    {
        $owner = $this->manager('comlab');
        $facility = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Facility',
            'name' => 'Facility Only Backend Lab',
            'code' => 'B2-BACKEND-FAC-'.uniqid(),
            'capacity' => 20,
        ]);
        $equipment = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => 'B2-BACKEND-EQP-'.uniqid(),
            'recording_method' => 'per_item',
            'is_set' => false,
            'borrow_mode' => 'facility_only',
            'facility_resource_id' => $facility->id,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
        ]);
        $requester = User::factory()->create([
            'role_id' => Role::query()->where('code', 'student')->value('id'),
            'department_id' => Department::query()->firstOrFail()->id,
        ]);

        try {
            app(RequestDraftService::class)->createEquipment($requester, [
                'intent' => 'draft',
                'items_present' => '1',
                'items' => [(int) $equipment->id => 1],
            ]);
            $this->fail('Facility-only equipment must not be accepted as a standalone equipment draft.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('items', $exception->errors());
        }

        $linked = app(RequestDraftService::class)->createReservation($requester, [
            'reservation_form' => '1',
            'intent' => 'draft',
            'request_type' => 'both',
            'facility_resource_ids' => [(int) $facility->id],
            'items' => [(int) $equipment->id => 1],
            'items_present' => '1',
            'classification' => 'Academic',
        ]);
        $this->assertSame('Facility', $linked->type);
        $this->assertSame((int) $equipment->id, (int) $linked->linkedChild->items->firstOrFail()->resource_id);

        $otherFacility = app(ResourceManagementService::class)->create($this->manager('comlab'), [
            'kind' => 'Facility', 'name' => 'Other Facility', 'code' => 'B2-OTHER-'.uniqid(), 'capacity' => 10,
        ]);
        try {
            app(RequestDraftService::class)->createReservation($requester, [
                'reservation_form' => '1', 'intent' => 'draft', 'request_type' => 'both',
                'facility_resource_ids' => [(int) $otherFacility->id],
                'items' => [(int) $equipment->id => 1], 'items_present' => '1', 'classification' => 'Academic',
            ]);
            $this->fail('Restricted equipment must match a selected assigned facility.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('items', $exception->errors());
        }
    }

    public function test_deactivation_blocks_active_obligations_and_unresolved_incidents_but_not_completed_history(): void
    {
        $owner = $this->manager('isso');
        $resource = app(ResourceManagementService::class)->create($owner, [
            'kind' => 'Equipment',
            'code' => 'B2-DEACT-'.uniqid(),
            'recording_method' => 'quantity',
            'is_set' => false,
            'borrow_mode' => 'separate',
            'total_quantity' => 2,
            'unavailable_quantity' => 0,
        ]);
        $requester = User::factory()->create([
            'role_id' => Role::query()->where('code', 'student')->value('id'),
            'department_id' => Department::query()->firstOrFail()->id,
        ]);

        foreach (['Submitted', 'Pending Approval', 'Approved', 'Awaiting Requester Decision'] as $status) {
            $request = SpaceRequest::query()->create([
                'public_reference' => 'B2-DEACT-'.uniqid(),
                'type' => 'Equipment',
                'requester_id' => $requester->id,
                'department_id' => $requester->department_id,
                'title' => 'Deactivation obligation',
                'classification' => 'Academic',
                'purpose' => 'Test',
                'starts_at' => '2035-01-01 08:00:00',
                'ends_at' => '2035-01-01 10:00:00',
                'applied_on' => '2034-12-01',
                'status' => $status,
                'requester_name_snapshot' => $requester->name,
                'requester_role_snapshot' => 'student',
                'department_snapshot' => $requester->department->code,
            ]);
            $item = RequestItem::query()->create([
                'request_id' => $request->id,
                'resource_id' => $resource->id,
                'requested_quantity' => 1,
                'released_quantity' => 0,
                'returned_quantity' => 0,
                'lost_quantity' => 0,
            ]);

            $toggle = $this->actingAs($owner)->patch(route('resources.toggle', $resource));
            if ($status === 'Awaiting Requester Decision') {
                $toggle->assertRedirect();
                $this->assertFalse($resource->fresh()->active);
                $this->actingAs($owner)->patch(route('resources.toggle', $resource))->assertRedirect();
                $this->assertTrue($resource->fresh()->active);
            } else {
                $toggle->assertSessionHasErrors('active');
            }
            $item->delete();
            $request->delete();
        }

        $completed = SpaceRequest::query()->create([
            'public_reference' => 'B2-DEACT-COMPLETE-'.uniqid(),
            'type' => 'Equipment',
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'title' => 'Completed history',
            'classification' => 'Academic',
            'purpose' => 'Test',
            'starts_at' => '2034-01-01 08:00:00',
            'ends_at' => '2034-01-01 10:00:00',
            'applied_on' => '2033-12-01',
            'status' => 'Completed',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $requester->department->code,
        ]);
        $item = RequestItem::query()->create([
            'request_id' => $completed->id,
            'resource_id' => $resource->id,
            'requested_quantity' => 1,
            'released_quantity' => 1,
            'returned_quantity' => 1,
            'lost_quantity' => 0,
        ]);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource))->assertRedirect();
        $this->assertFalse($resource->fresh()->active);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource))->assertRedirect();
        EquipmentIncident::query()->create([
            'request_id' => $completed->id,
            'request_item_id' => $item->id,
            'resource_id' => $resource->id,
            'reported_by' => $owner->id,
            'type' => 'Damaged',
            'quantity' => 1,
            'details' => 'Unresolved accountability verification',
            'occurred_at' => now(),
        ]);
        $this->actingAs($owner)->patch(route('resources.toggle', $resource))
            ->assertSessionHasErrors('active');
    }

    private function manager(string $roleCode): User
    {
        $role = Role::query()->where('code', $roleCode)->firstOrFail();
        $office = Office::query()->where('manager_role_id', $role->id)->firstOrFail();

        return User::factory()->create([
            'role_id' => $role->id,
            'office_id' => $office->id,
            'department_id' => null,
        ]);
    }
}
