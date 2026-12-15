<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\EquipmentMovement;
use App\Models\EquipmentIncident;
use App\Models\EquipmentSetComponent;
use App\Models\EquipmentSetInstance;
use App\Models\Notification;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\ResourceSerial;
use App\Models\Role;
use App\Models\User;
use App\Services\EquipmentAccountabilityService;
use App\Services\RequestAttendanceService;
use App\Services\ReservationAutomationService;
use App\Services\ResourceManagementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

final class Batch3Prompt23IntegrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_authorized_no_show_releases_approved_reservation_and_notifies_parties(): void
    {
        [$manager, $request] = $this->facilityFixture();

        app(RequestAttendanceService::class)->recordNoShow($manager, $request, 'password', 'The requester did not attend.');

        $request = $request->fresh();
        $this->assertSame('Completed', $request->status);
        $this->assertSame('No Show', $request->attendance_status);
        $this->assertSame('Completed/Successful', $request->lifecycle_status);
        $this->assertNotNull($request->completed_at);
        $this->assertDatabaseHas('request_events', ['request_id' => $request->id, 'event_type' => 'attendance.no_show_recorded']);
        $this->assertGreaterThanOrEqual(1, Notification::where('request_id', $request->id)->where('type', 'reservation_no_show')->count());
    }

    public function test_serialised_assets_require_exact_identity_and_return_the_same_identity(): void
    {
        [$manager, $request, $item, $resource] = $this->equipmentFixture();
        $serial = ResourceSerial::create(['resource_id' => $resource->id, 'serial_number' => 'SER-'.Str::upper(Str::random(8)), 'normalized_serial' => 'SERIAL', 'active' => true]);
        $service = app(EquipmentAccountabilityService::class);
        $data = ['quantity' => 1, 'optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'recipient' => 'Borrower', 'password' => 'password', 'asset_ids' => [$serial->id]];
        $service->release($manager, $item, $data);
        $this->expectException(ValidationException::class);
        $service->receive($manager, $item, ['quantity' => 1, 'optimistic_version' => $request->fresh()->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'condition' => 'Good', 'password' => 'password']);
    }

    public function test_scheduler_does_not_classify_elapsed_reservation_as_no_show(): void
    {
        [$manager, $request] = $this->facilityFixture();
        app(ReservationAutomationService::class)->run();

        $this->assertSame('Approved', $request->fresh()->status);
        $this->assertSame('Pending', $request->fresh()->attendance_status);
    }

    public function test_mark_all_as_good_returns_all_outstanding_pooled_units(): void
    {
        [$manager, $request, $item] = $this->equipmentFixture();
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, ['quantity' => 1, 'optimistic_version' => 0, 'idempotency_key' => (string) Str::uuid(), 'recipient' => 'Borrower', 'password' => 'password']);
        $service->markAllGood($manager, $item, ['optimistic_version' => $request->fresh()->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'password' => 'password']);

        $this->assertSame(1, $item->fresh()->returned_quantity);
        $this->assertSame('Good', EquipmentMovement::where('request_item_id', $item->id)->latest('id')->value('item_condition'));
    }

    public function test_standalone_return_only_completion_does_not_require_allocation_or_before_use_logs(): void
    {
        [$manager, $request, $item] = $this->equipmentFixture();
        $request->update(['attendance_status' => 'Pending']);
        app(EquipmentAccountabilityService::class)->receive($manager, $item, [
            'quantity' => 1,
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(),
            'condition' => 'Good',
            'password' => 'password',
        ]);

        $this->assertSame('Completed', $request->fresh()->status);
        $this->assertSame(0, EquipmentMovement::where('request_item_id', $item->id)->where('type', 'release')->count());
        $this->assertSame(0, \App\Models\ConditionLog::where('request_item_id', $item->id)->where('phase', 'before')->count());
    }

    public function test_never_collected_reconciliation_completes_without_fabricating_custody(): void
    {
        [$manager, $request, $item] = $this->equipmentFixture();
        app(EquipmentAccountabilityService::class)->reconcileNeverCollected($manager, $item, [
            'quantity' => 1,
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(),
            'password' => 'password',
            'notes' => 'Confirmed never collected by managing office.',
        ]);

        $this->assertSame('Completed', $request->fresh()->status);
        $this->assertSame(0, EquipmentMovement::where('request_item_id', $item->id)->where('type', 'release')->count());
        $this->assertSame(1, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'never_collected')->sum('quantity'));
    }

    public function test_fully_accounted_damaged_return_completes_but_preserves_unresolved_incident(): void
    {
        [$manager, $request, $item] = $this->equipmentFixture();
        app(EquipmentAccountabilityService::class)->receive($manager, $item, [
            'quantity' => 1,
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(),
            'condition' => 'Damaged',
            'damage_usable' => false,
            'notes' => 'Damage recorded during return inspection.',
            'password' => 'password',
        ]);

        $this->assertSame('Completed', $request->fresh()->status);
        $this->assertDatabaseHas('equipment_incidents', ['request_item_id' => $item->id, 'type' => 'Damaged', 'resolved_at' => null]);
    }

    public function test_set_component_missing_inspection_updates_set_availability_and_history(): void
    {
        [$manager, $request, $item, $resource] = $this->equipmentFixture();
        $resource->update(['is_set' => true]);
        $instance = EquipmentSetInstance::create(['resource_id' => $resource->id, 'set_name' => 'Batch 3 set', 'condition' => 'Good', 'active' => true]);
        $component = EquipmentSetComponent::create(['set_instance_id' => $instance->id, 'component_type' => 'Monitor', 'condition' => 'Good', 'active' => true]);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, ['quantity' => 1, 'optimistic_version' => 0, 'idempotency_key' => (string) Str::uuid(), 'recipient' => 'Borrower', 'password' => 'password', 'set_instance_ids' => [$instance->id]]);
        $service->receive($manager, $item, ['quantity' => 1, 'optimistic_version' => $request->fresh()->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'condition' => 'Good', 'password' => 'password', 'set_instance_ids' => [$instance->id], 'component_conditions' => [$component->id => 'Missing'], 'component_notes' => [$component->id => 'Monitor missing on return.']]);

        $this->assertFalse($component->fresh()->active);
        $this->assertSame(1, $resource->fresh()->unavailable_quantity);
        $this->assertDatabaseHas('equipment_incidents', ['request_item_id' => $item->id, 'type' => 'Lost']);
    }

    public function test_serial_replacement_preserves_original_identity_and_audit_history(): void
    {
        [$manager, $request, $item, $resource] = $this->equipmentFixture();
        $original = ResourceSerial::create(['resource_id' => $resource->id, 'serial_number' => 'OLD-'.Str::upper(Str::random(8)), 'normalized_serial' => 'old', 'active' => true]);
        $replacement = app(ResourceManagementService::class)->replaceSerial($manager, $resource, $original, ['serial_number' => 'NEW-'.Str::upper(Str::random(8)), 'notes' => 'Replacement asset received.', 'password' => 'password']);

        $this->assertFalse($original->fresh()->active);
        $this->assertTrue($replacement->fresh()->active);
        $this->assertStringContainsString((string) $original->serial_number, (string) $replacement->condition_notes);
        $this->assertDatabaseHas('audit_events', ['action' => 'resource.serial_replaced', 'auditable_id' => $resource->id]);
    }

    public function test_partial_good_recovery_resolves_loss_without_reopening_request(): void
    {
        [$manager, $request, $item, $resource] = $this->equipmentFixture();
        $serial = ResourceSerial::create(['resource_id' => $resource->id, 'serial_number' => 'REC-'.Str::upper(Str::random(8)), 'normalized_serial' => 'recovery', 'active' => true]);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, ['quantity' => 1, 'optimistic_version' => 0, 'idempotency_key' => (string) Str::uuid(), 'recipient' => 'Borrower', 'password' => 'password', 'asset_ids' => [$serial->id]]);
        $service->receive($manager, $item, ['quantity' => 1, 'optimistic_version' => $request->fresh()->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'condition' => 'Lost', 'notes' => 'Asset was not located at return.', 'password' => 'password', 'asset_ids' => [$serial->id]]);
        $incident = EquipmentIncident::where('request_item_id', $item->id)->where('type', 'Lost')->firstOrFail();
        $movement = $service->recover($manager, $incident, ['quantity' => 1, 'optimistic_version' => $request->fresh()->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'condition' => 'Good', 'notes' => 'Asset found during inventory reconciliation.', 'password' => 'password', 'asset_ids' => [$serial->id]]);

        $this->assertSame('recovery', $movement->type);
        $this->assertSame(1, $incident->fresh()->recovered_quantity);
        $this->assertNotNull($incident->fresh()->resolved_at);
        $this->assertSame('Completed', $request->fresh()->status);
        $this->assertDatabaseHas('request_events', ['request_id' => $request->id, 'event_type' => 'equipment.recovered']);
    }

    private function facilityFixture(): array
    {
        $department = Department::where('active', true)->firstOrFail();
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => $department->id]);
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility', 'name' => 'Batch 3 facility', 'code' => 'B3-F-'.Str::random(8), 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $request = SpaceRequest::create(['public_reference' => 'B3-'.Str::random(10), 'type' => 'Facility', 'requester_id' => $requester->id, 'department_id' => $department->id, 'facility_resource_id' => $facility->id, 'title' => 'Batch 3 no-show', 'purpose' => 'Focused test', 'starts_at' => now()->subMinute(), 'ends_at' => now()->addHour(), 'applied_on' => today(), 'status' => 'Approved', 'workflow_status' => 'Booked', 'lifecycle_status' => 'Not Started', 'attendance_status' => 'Pending', 'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => 'student', 'department_snapshot' => $department->code, 'optimistic_version' => 0]);
        $request->facilities()->attach($facility->id);
        return [$manager, $request];
    }

    private function equipmentFixture(): array
    {
        $department = Department::where('active', true)->firstOrFail();
        $office = Office::where('code', 'PROPERTIES')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => $department->id]);
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment', 'name' => 'Batch 3 equipment', 'code' => 'B3-E-'.Str::random(8), 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $request = SpaceRequest::create(['public_reference' => 'B3-'.Str::random(10), 'type' => 'Equipment', 'requester_id' => $requester->id, 'department_id' => $department->id, 'title' => 'Batch 3 identity', 'purpose' => 'Focused test', 'starts_at' => now()->subMinute(), 'ends_at' => now()->addHour(), 'applied_on' => today(), 'status' => 'Approved', 'workflow_status' => 'Booked', 'lifecycle_status' => 'Ongoing', 'attendance_status' => 'Attended', 'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => 'student', 'department_snapshot' => $department->code, 'optimistic_version' => 0]);
        $item = RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 1]);
        return [$manager, $request, $item, $resource];
    }
}
