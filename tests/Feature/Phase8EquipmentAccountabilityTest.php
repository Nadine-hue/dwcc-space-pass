<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\EquipmentIncident;
use App\Models\EquipmentMovement;
use App\Models\Notification;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\EquipmentAccountabilityService;
use App\Support\EquipmentAccountabilityStatus;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Phase8EquipmentAccountabilityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_partial_and_full_release_and_good_returns_complete_standalone_request(): void
    {
        [$manager, $request, $item] = $this->fixture(5);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, $this->data($request, 2, ['recipient' => 'Student Borrower']));
        $request->refresh();
        $service->release($manager, $item, $this->data($request, 3, ['recipient' => 'Student Borrower']));
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 2, ['condition' => 'Good']));
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 3, ['condition' => 'Good']));

        $this->assertSame([5, 5, 0], [$item->fresh()->released_quantity, $item->fresh()->returned_quantity, $item->fresh()->lost_quantity]);
        $this->assertSame('Completed', $request->fresh()->status);
        $this->assertNotNull($request->fresh()->completed_at);
        $this->assertSame(4, EquipmentMovement::where('request_item_id', $item->id)->count());
        $this->assertSame(4, Notification::where('request_id', $request->id)->where('type', 'equipment_update')->count());
    }

    public function test_partial_damage_and_loss_remain_outstanding_without_completion(): void
    {
        [$manager, $request, $item, $resource] = $this->fixture(4);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, $this->data($request, 4, ['recipient' => 'Student Borrower']));
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Damaged', 'notes' => 'Cracked housing on return.']));
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Lost', 'notes' => 'Missing after the activity.']));

        $this->assertSame([4, 1, 1], [$item->fresh()->released_quantity, $item->fresh()->returned_quantity, $item->fresh()->lost_quantity]);
        $this->assertSame(2, $resource->fresh()->unavailable_quantity);
        $this->assertSame(2, EquipmentIncident::where('request_item_id', $item->id)->count());
        $this->assertSame('Approved', $request->fresh()->status);
        $this->assertSame(3, Notification::where('request_id', $request->id)->where('type', 'equipment_update')->count());
    }

    public function test_excess_stale_duplicate_and_cross_office_actions_are_rejected_without_mutation(): void
    {
        [$manager, $request, $item] = $this->fixture(2);
        $service = app(EquipmentAccountabilityService::class);
        foreach ([
            fn () => $service->receive($manager, $item, $this->data($request, 3, ['condition' => 'Good'])),
            fn () => $service->receive($manager, $item, array_replace($this->data($request, 1, ['condition' => 'Good']), ['optimistic_version' => 99])),
        ] as $action) {
            try { $action(); $this->fail('Expected validation failure.'); } catch (ValidationException) {}
        }
        $key = (string) Str::uuid();
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Good', 'idempotency_key' => $key]));
        $request->refresh();
        try { $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Good', 'idempotency_key' => $key])); $this->fail('Expected duplicate rejection.'); } catch (ValidationException) {}

        $otherOffice = Office::query()->whereKeyNot($item->resource->office_id)->whereNotNull('manager_role_id')->firstOrFail();
        $outsider = User::factory()->create(['role_id' => $otherOffice->manager_role_id, 'office_id' => $otherOffice->id, 'department_id' => null]);
        $payload = $this->data($request->fresh(), 1, ['condition_rows' => ['unit-1' => 'Good']]);
        unset($payload['condition'], $payload['notes'], $payload['recipient']);
        $this->actingAs($outsider)->post(route('equipment-accountability.return', $item), $payload)->assertForbidden();
        $this->assertSame(1, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));
    }

    public function test_linked_equipment_uses_approved_parent_and_never_completes_parent(): void
    {
        [$manager, $parent, $item] = $this->fixture(1, true);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, $this->data($parent, 1, ['recipient' => 'Student Borrower']));
        $parent->refresh();
        $service->receive($manager, $item, $this->data($parent, 1, ['condition' => 'Good']));
        $this->assertSame('Approved', $parent->fresh()->status);
        $this->assertSame('Approved', $item->request->fresh()->status);
        $parent->update(['status' => 'Pending Approval']);
        try { $service->release($manager, $item, $this->data($parent->fresh(), 1, ['recipient' => 'Borrower'])); $this->fail('Expected parent approval validation.'); } catch (ValidationException) {}
    }

    public function test_scoped_pages_show_actions_history_overdue_and_admin_monitoring_is_read_only(): void
    {
        [$manager, $request, $item] = $this->fixture(1);
        app(EquipmentAccountabilityService::class)->release($manager, $item, $this->data($request, 1, ['recipient' => 'Borrower']));
        $request->update(['starts_at' => now()->subHours(2), 'ends_at' => now()->subHour()]);
        $this->actingAs($manager)->get(route('equipment-accountability.index', ['state' => 'overdue', 'q' => $request->public_reference]))
            ->assertOk()->assertSee($request->public_reference)->assertSee('Overdue')->assertSee('View');
        $this->actingAs($request->requester)->get(route('requests.show', $request))->assertOk()->assertSee('Equipment accountability');
        $admin = User::factory()->create(['role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id, 'department_id' => null, 'office_id' => null]);
        $this->actingAs($admin)->get(route('equipment-accountability.index'))->assertOk()->assertSee('monitoring is read-only')->assertDontSee('Record release')->assertDontSee('Record Never Collected');
        $this->get(route('equipment-accountability.show', $item))->assertOk()->assertSee('Released')
            ->assertDontSee('Confirm Inspection')->assertDontSee('Record never collected');
    }

    public function test_return_and_inspection_remain_eligible_before_or_after_scheduled_end(): void
    {
        $now = CarbonImmutable::parse('2026-12-01 15:39:00', config('app.timezone'));
        CarbonImmutable::setTestNow($now);
        try {
            foreach ([false, true] as $linked) {
                [$manager, $request, $item] = $this->fixture(1, $linked);
                $service = app(EquipmentAccountabilityService::class);

                $request->update(['starts_at' => $now->subHours(2), 'ends_at' => $now->addMinutes(30)]);
                $service->receive($manager, $item, $this->data($request->fresh(), 1, ['condition' => 'Good']));
                $this->assertSame(1, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));
            }
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_release_at_pickup_and_late_pickup_before_deadline_are_allowed_but_deadline_is_closed(): void
    {
        $now = CarbonImmutable::parse('2026-12-01 15:39:00', config('app.timezone'));
        CarbonImmutable::setTestNow($now);
        try {
            [$manager, $request, $item] = $this->fixture(3);
            $service = app(EquipmentAccountabilityService::class);
            $request->update(['starts_at' => $now, 'ends_at' => $now->addHour()]);
            $service->receive($manager, $item, $this->data($request->fresh(), 1, ['condition' => 'Good']));
            CarbonImmutable::setTestNow($now->addHour());
            $service->receive($manager, $item, $this->data($request->fresh(), 1, ['condition' => 'Good']));
            $this->assertSame(2, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_release_uses_only_overlapping_equipment_unavailability_and_keeps_returns_available(): void
    {
        $now = CarbonImmutable::parse('2026-12-01 15:39:00', config('app.timezone'));
        CarbonImmutable::setTestNow($now);
        try {
            [$manager, $request, $item, $resource] = $this->fixture(2);
            $resource->update(['total_quantity' => 2]);
            $request->update(['starts_at' => $now, 'ends_at' => $now->addHours(2)]);
            $resource->unavailability()->create(['quantity' => 2, 'starts_at' => $now->addDay(), 'ends_at' => $now->addDay()->addHour(), 'reason' => 'Unrelated future restriction', 'created_by' => $manager->id, 'active' => true]);
            $service = app(EquipmentAccountabilityService::class);
            $service->receive($manager, $item, $this->data($request->fresh(), 1, ['condition' => 'Good']));

            $resource->unavailability()->create(['quantity' => 1, 'starts_at' => $now->addHour(), 'ends_at' => $now->addHours(3), 'reason' => 'Overlapping restriction', 'created_by' => $manager->id, 'active' => true]);
            $this->assertSame(1, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_mixed_good_and_lost_accounting_is_closed_with_incident_and_restores_only_good_stock(): void
    {
        [$manager, $request, $item, $resource] = $this->fixture(3);
        $resource->update(['total_quantity' => 3]);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, $this->data($request, 3, ['recipient' => 'Borrower']));
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 2, ['condition' => 'Good']));
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Lost', 'notes' => 'Keyboard missing after event.']));

        $summary = EquipmentAccountabilityStatus::for($item->fresh()->load('incidents'), $request->fresh());
        $this->assertSame('With Incident', $summary['label']);
        $this->assertSame([2, 0, 1, 0], [$summary['good'], $summary['damaged'], $summary['lost'], $summary['outstanding']]);
        $this->assertSame(1, $resource->fresh()->unavailable_quantity);
        $this->assertSame('Completed', $request->fresh()->status);
    }

    public function test_future_return_requires_explicit_exception_confirmation(): void
    {
        $now = CarbonImmutable::parse('2026-12-01 15:39:00', config('app.timezone'));
        CarbonImmutable::setTestNow($now);
        try {
            [$manager, $request, $item, $resource] = $this->fixture(1);
            $resource->update(['total_quantity' => 1]);
            $request->update(['starts_at' => $now->addHours(2), 'ends_at' => $now->addHours(4)]);
            $payload = $this->data($request->fresh(), 1, ['condition_rows' => ['unit-1' => 'Good']]);
            unset($payload['condition'], $payload['notes'], $payload['recipient']);
            $this->actingAs($manager)->post(route('equipment-accountability.return', $item), $payload)
                ->assertSessionHasErrors('early_return_confirmation');
            $this->assertSame(0, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));

            $request->update(['starts_at' => $now, 'ends_at' => $now->addHours(2)]);
            $other = SpaceRequest::create([
                'public_reference' => 'P8-'.Str::upper(Str::random(12)), 'type' => 'Equipment',
                'requester_id' => $request->requester_id, 'department_id' => $request->department_id,
                'title' => 'Competing approved reservation', 'purpose' => 'Protect approved stock',
                'starts_at' => $now->addMinutes(15), 'ends_at' => $now->addHours(3), 'applied_on' => today(),
                'status' => 'Approved', 'requester_name_snapshot' => $request->requester_name_snapshot,
                'requester_role_snapshot' => 'student', 'department_snapshot' => $request->department_snapshot,
                'optimistic_version' => 0,
            ]);
            RequestItem::create(['request_id' => $other->id, 'resource_id' => $resource->id, 'requested_quantity' => 1]);
            $this->assertSame(0, (int) EquipmentMovement::where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_status_precedence_and_incident_only_filter_are_consistent(): void
    {
        [$manager, $request, $item] = $this->fixture(2);
        $service = app(EquipmentAccountabilityService::class);
        $this->assertSame('Pending Return', EquipmentAccountabilityStatus::for($item, $request)['label']);
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Good']));
        $this->assertSame('Partial Return', EquipmentAccountabilityStatus::for($item->fresh()->load('incidents'), $request->fresh())['label']);
        $request->refresh();
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Damaged', 'notes' => 'Key cap broken during use.', 'damage_usable' => true]));
        $this->assertSame('With Incident', EquipmentAccountabilityStatus::for($item->fresh()->load('incidents'), $request->fresh())['label']);
        $request->update(['ends_at' => now()->subMinute()]);
        $this->assertSame('With Incident', EquipmentAccountabilityStatus::for($item->fresh()->load('incidents'), $request->fresh())['label']);

        [$otherManager, $otherRequest, $otherItem] = $this->fixture(2);
        $service->receive($otherManager, $otherItem, $this->data($otherRequest, 1, ['condition' => 'Good']));
        $this->assertSame('Partial Return', EquipmentAccountabilityStatus::for($otherItem->fresh()->load('incidents'), $otherRequest->fresh())['label']);

        $page = $this->actingAs($manager)->get(route('equipment-accountability.index', ['view' => 'incidents']));
        $page->assertOk()->assertSee($request->public_reference)->assertDontSee($otherRequest->public_reference);
    }

    private function fixture(int $quantity, bool $linked = false): array
    {
        $office = Office::where('code', 'PROPERTIES')->firstOrFail();
        $department = Department::firstOrFail();
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => $department->id, 'office_id' => null]);
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment', 'name' => 'Phase 8 test equipment', 'code' => 'P8-'.Str::upper(Str::random(10)), 'total_quantity' => 20, 'unavailable_quantity' => 0, 'active' => true]);
        $base = ['public_reference' => 'P8-'.Str::upper(Str::random(12)), 'requester_id' => $requester->id, 'department_id' => $department->id, 'title' => 'Equipment accountability test', 'purpose' => 'Phase 8 regression', 'starts_at' => now()->subHour(), 'ends_at' => now()->addDay(), 'applied_on' => today(), 'status' => 'Approved', 'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => 'student', 'department_snapshot' => $department->code, 'optimistic_version' => 0];
        $parent = SpaceRequest::create($base + ['type' => $linked ? 'Facility' : 'Equipment']);
        $itemRequest = $parent;
        if ($linked) $itemRequest = SpaceRequest::create(array_replace($base, ['public_reference' => 'P8-'.Str::upper(Str::random(12)), 'type' => 'Equipment', 'parent_request_id' => $parent->id]));
        $item = RequestItem::create(['request_id' => $itemRequest->id, 'resource_id' => $resource->id, 'requested_quantity' => $quantity, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        return [$manager, $parent->load('requester'), $item->load('request.parent', 'resource'), $resource];
    }

    private function data(SpaceRequest $request, int $quantity, array $extra = []): array
    {
        return array_replace(['quantity' => $quantity, 'optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'recipient' => null, 'condition' => null, 'notes' => null, 'password' => 'password'], $extra);
    }

    private function expectValidation(callable $action, string $field): void
    {
        try {
            $action();
            $this->fail('Expected validation failure for '.$field.'.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }
}
