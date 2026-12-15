<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\EquipmentIncident;
use App\Models\EquipmentMovement;
use App\Models\EquipmentPropertyCode;
use App\Models\EquipmentSetInstance;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\ResourceSerial;
use App\Models\Role;
use App\Models\User;
use App\Services\EquipmentAccountabilityService;
use App\Services\DashboardDataService;
use App\Services\ReservationAutomationService;
use App\Support\EquipmentAccountabilityStatus;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class Batch3ReturnOnlyAccountabilityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_approved_equipment_can_be_returned_without_allocation_or_custody_record(): void
    {
        [$manager, $request, $item] = $this->fixture(2);
        $movement = app(EquipmentAccountabilityService::class)->receive($manager, $item, $this->data($request, 1, ['condition' => 'Good']));

        $fresh = $item->fresh()->load('movements');
        $this->assertSame('return', $movement->type);
        $this->assertSame(0, $fresh->released_quantity);
        $this->assertSame(0, $fresh->returned_quantity);
        $this->assertSame('Partial Return', EquipmentAccountabilityStatus::for($fresh, $request->fresh())['label']);
        $this->assertDatabaseMissing('equipment_movements', ['request_item_id' => $item->id, 'type' => 'release']);

        app(EquipmentAccountabilityService::class)->receive($manager, $item, $this->data($request->fresh(), 1, ['condition' => 'Good']));
        $this->assertSame('Completed', EquipmentAccountabilityStatus::for($item->fresh()->load('movements'), $request->fresh())['label']);
    }

    public function test_return_only_damage_requires_remarks_and_explicit_usability(): void
    {
        [$manager, $request, $item] = $this->fixture(1);
        $service = app(EquipmentAccountabilityService::class);

        $this->expectException(ValidationException::class);
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Damaged', 'notes' => 'short']));
    }

    public function test_partial_never_collected_reconciliation_is_a_distinct_audited_movement(): void
    {
        [$manager, $request, $item] = $this->fixture(2);
        $movement = app(EquipmentAccountabilityService::class)->reconcileNeverCollected($manager, $item, [
            'quantity' => 1,
            'optimistic_version' => 0,
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
            'password' => 'password',
            'notes' => 'Requester confirmed one unit was never collected.',
        ]);

        $fresh = $item->fresh()->load('movements');
        $this->assertSame('never_collected', $movement->type);
        $this->assertSame(1, EquipmentAccountabilityStatus::for($fresh, $request->fresh())['outstanding']);
        $this->assertSame(0, $fresh->returned_quantity);
        $this->assertSame(0, $fresh->lost_quantity);
    }

    public function test_returns_route_is_active_without_release_route_and_page_uses_return_states(): void
    {
        $manager = $this->manager();
        $this->fixture(1);
        $this->actingAs($manager)->get(route('equipment-accountability.index'))->assertOk()
            ->assertSee('Pending Return')
            ->assertSee('Returns &amp; Inspection', false)
            ->assertDontSee('Record custody allocation')
            ->assertDontSee('Allocation opens');
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('equipment-accountability.release'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('equipment-accountability.return'));
    }

    public function test_rendered_checkbox_payload_accepts_good_return_without_quantity_or_usability(): void
    {
        [$manager, $request, $item] = $this->fixture(1);
        $this->actingAs($manager)->post(route('equipment-accountability.return', $item), [
            '_token' => csrf_token(),
            'optimistic_version' => 0,
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
            'password' => 'password',
            'condition_rows' => ['unit-1' => 'Good'],
            'row_usability' => ['unit-1' => ''],
        ])->assertRedirect();
        $this->assertDatabaseHas('equipment_movements', ['request_item_id' => $item->id, 'type' => 'return', 'quantity' => 1]);
    }

    public function test_past_end_returns_remain_eligible_without_assuming_custody_of_the_remaining_units(): void
    {
        [$manager, $request, $item] = $this->fixture(2, true);
        $service = app(EquipmentAccountabilityService::class);
        $service->receive($manager, $item, $this->data($request, 1, ['condition' => 'Good']));
        $balance = EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh());
        $this->assertSame('Overdue', $balance['label']);
        $this->assertSame(0, $balance['confirmedOutstanding']);
        $this->assertSame(1, $balance['unconfirmedOutstanding']);
        $service->receive($manager, $item, $this->data($request->fresh(), 1, ['condition' => 'Good']));
        $this->assertSame('Completed', EquipmentAccountabilityStatus::for($item->fresh()->load('movements'), $request->fresh())['label']);
    }

    public function test_deadline_and_mixed_custody_use_the_same_status_in_office_reports_and_dashboard(): void
    {
        $this->travelTo(now()->startOfSecond());
        [$manager, $request, $item] = $this->fixture(4);
        [, $unconfirmed, $unconfirmedItem] = $this->fixture(1);
        app(EquipmentAccountabilityService::class)->release($manager, $item, $this->data($request, 2, ['recipient' => 'Borrower']));
        app(EquipmentAccountabilityService::class)->receive($manager, $item, $this->data($request->fresh(), 1));
        $request->update(['ends_at' => now()]);
        $unconfirmed->update(['ends_at' => now()]);

        $balance = EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh());
        $this->assertSame(['Partial Return', 'warning', 1, 2], [
            $balance['label'], $balance['tone'], $balance['confirmedOutstanding'], $balance['unconfirmedOutstanding'],
        ]);
        $this->assertSame('Pending Return', EquipmentAccountabilityStatus::for($unconfirmedItem, $unconfirmed)['label']);
        $dashboard = app(DashboardDataService::class);
        $overdueBefore = collect($dashboard->for($manager)['cards'])->firstWhere('label', 'Overdue Items')['value'];

        $this->travel(1)->seconds();
        $balance = EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh());
        $this->assertSame(['Overdue', 'danger', 3, 1, 2], [
            $balance['label'], $balance['tone'], $balance['outstanding'],
            $balance['confirmedOutstanding'], $balance['unconfirmedOutstanding'],
        ]);
        $availability = app(\App\Services\AvailabilityService::class)->equipment($item->resource, now()->addDay(), now()->addDays(2));
        $this->assertSame(7, $availability->available);
        $this->assertSame('Overdue', EquipmentAccountabilityStatus::for($unconfirmedItem, $unconfirmed)['label']);
        $this->assertSame($overdueBefore + 2, collect($dashboard->for($manager)['cards'])->firstWhere('label', 'Overdue Items')['value']);
        $this->actingAs($manager)->get(route('equipment-accountability.index', ['state' => 'overdue', 'q' => $request->public_reference]))
            ->assertOk()->assertSee($request->public_reference)->assertSee('sp-badge-danger', false)
            ->assertSee('1 confirmed · 2 unconfirmed');
        $this->get(route('equipment-accountability.index', ['state' => 'overdue', 'q' => $unconfirmed->public_reference]))
            ->assertOk()->assertSee($unconfirmed->public_reference)->assertSee('sp-badge-danger', false)->assertDontSee('For Verification');
        $this->get(route('reports.print', ['type' => 'Equipment', 'search' => $unconfirmed->public_reference]))
            ->assertOk()->assertSee('Overdue');
        $this->get(route('requests.show', $request))->assertOk()->assertSee('Released')->assertSee('Accountability history')
            ->assertDontSee('Historical Release')->assertDontSee('>Allocated<', false);

        app(ReservationAutomationService::class)->run();
        $this->assertSame('Approved', $unconfirmed->fresh()->status);
        $this->assertNotSame('No Show', $unconfirmed->fresh()->attendance_status);
        $this->assertSame(0, $unconfirmedItem->movements()->count());
    }

    public function test_never_collected_is_password_protected_and_cannot_consume_confirmed_custody(): void
    {
        [$manager, $request, $item] = $this->fixture(3);
        $service = app(EquipmentAccountabilityService::class);
        $service->release($manager, $item, $this->data($request, 2, ['recipient' => 'Borrower']));
        $service->receive($manager, $item, $this->data($request->fresh(), 1));
        $route = route('equipment-accountability.never-collected', $item);
        $data = $this->data($request->fresh(), 1, ['notes' => 'Verified that one unit was never collected.']);

        $this->actingAs($manager)->post($route, [...$data, 'password' => 'incorrect'])->assertSessionHasErrors('password');
        $this->post($route, [...$data, 'quantity' => 2])->assertSessionHasErrors('quantity');
        $this->post($route, $data)->assertRedirect()->assertSessionHasNoErrors();
        $balance = EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh());
        $this->assertSame([1, 1, 1, 0], [
            $balance['returned'], $balance['notCollected'], $balance['confirmedOutstanding'], $balance['unconfirmedOutstanding'],
        ]);
        $service->receive($manager, $item, $this->data($request->fresh(), 1));
        $this->assertSame('Completed', $request->fresh()->status);
    }

    public function test_all_never_collected_completes_without_creating_custody(): void
    {
        [$manager, $request, $item] = $this->fixture(2, true);
        app(EquipmentAccountabilityService::class)->reconcileNeverCollected(
            $manager, $item, $this->data($request, 2, ['notes' => 'Confirmed that neither unit was collected.'])
        );
        $balance = EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh());
        $this->assertSame(['Completed', 'success', 2, 2, 0, 0], [
            $balance['label'], $balance['tone'], $balance['accounted'], $balance['notCollected'],
            $balance['outstanding'], $balance['released'],
        ]);
        $this->assertSame(['never_collected'], $item->movements()->pluck('type')->all());
    }

    public function test_resolved_incidents_recovery_and_component_counts_do_not_duplicate_accounted_units(): void
    {
        $request = new SpaceRequest(['type' => 'Equipment', 'status' => 'Completed', 'ends_at' => now()->subDay()]);
        $item = new RequestItem(['requested_quantity' => 4, 'released_quantity' => 3, 'returned_quantity' => 2, 'lost_quantity' => 1]);
        $turns = [
            ['release', 'Released', 3], ['return', 'Good', 1], ['return', 'Damaged', 1],
            ['loss', 'Lost', 1], ['never_collected', 'Not Collected', 1], ['recovery', 'Good', 1],
        ];
        $movements = collect($turns)->map(fn ($m, $i) => new EquipmentMovement([
            'actor_id' => 1, 'idempotency_key' => 'movement-'.$i, 'type' => $m[0], 'item_condition' => $m[1], 'quantity' => $m[2],
        ]));
        $duplicate = clone $movements[1];
        $item->setRelation('movements', $movements->push($duplicate));
        $item->setRelation('incidents', collect([
            new EquipmentIncident(['type' => 'Lost', 'quantity' => 1, 'recovered_quantity' => 1, 'resolved_at' => now()]),
            new EquipmentIncident(['type' => 'Damaged', 'quantity' => 2, 'resolved_at' => now()]),
        ]));
        $balance = EquipmentAccountabilityStatus::for($item, $request);
        $this->assertSame(['Completed', 4, 1, 1, 1, 1, 0], [
            $balance['label'], $balance['accounted'], $balance['good'], $balance['damaged'],
            $balance['lost'], $balance['notCollected'], $balance['outstanding'],
        ]);
        $item->incidents[1]->resolved_at = null;
        $balance = EquipmentAccountabilityStatus::for($item, $request);
        $this->assertSame('With Incident', $balance['label']);
        $this->assertCount(1, $balance['unresolvedIncidents']);
        $this->assertSame(1, $balance['damaged']);
    }

    public function test_quantity_controls_stay_compact_for_small_and_large_reservations(): void
    {
        foreach ([1, 100, 300, 1000] as $quantity) {
            [$manager, $request, $item] = $this->fixture($quantity, true);
            $item->resource->update(['recording_method' => 'quantity']);
            EquipmentPropertyCode::create([
                'resource_id' => $item->resource_id, 'code' => 'POOLED-'.uniqid(), 'normalized_code' => uniqid(), 'active' => true,
            ]);
            $page = $this->actingAs($manager)->get(route('equipment-accountability.show', $item))
                ->assertOk()->assertSee('data-mode="quantity"', false)
                ->assertSee('data-eligible="'.$quantity.'"', false)
                ->assertSee('Confirm Inspection')->assertSee('Mark All as Good')->assertSee('Projected outstanding')
                ->assertDontSee('Unit 1')->assertDontSee('data-early-return', false)->assertDontSee('@endphp', false);
            $this->assertSame(3, substr_count($page->getContent(), 'data-inspection-count='));
        }
    }

    public function test_single_unit_serial_and_property_code_are_aliases_not_two_inspection_choices(): void
    {
        [$manager, $request, $item, $serial, $code] = $this->identifiedFixture();
        $item->update(['requested_quantity' => 1]);
        $item->resource->update(['total_quantity' => 1]);
        $this->actingAs($manager)->get(route('equipment-accountability.show', $item))
            ->assertOk()->assertSee($serial->serial_number)->assertSee($code->code)
            ->assertDontSee('name="inspection_rows[code-', false);
        $this->post(route('equipment-accountability.return', $item), $this->inspectionAuth($request) + [
            'inspection_rows' => ['serial-'.$serial->id => ['conditions' => ['Good']], 'code-'.$code->id => ['conditions' => ['Good']]],
        ])->assertSessionHasErrors('inspection');
        $this->assertSame(0, $item->movements()->count());
    }

    public function test_mixed_batch_inspection_tracks_damage_usability_and_rejects_stale_or_replayed_submissions(): void
    {
        [$manager, $request, $item] = $this->fixture(300);
        $url = route('equipment-accountability.return', $item);
        $this->actingAs($manager);
        $data = $this->inspectionAuth($request) + [
            'counts' => ['good' => 200, 'damaged' => 10, 'lost' => 5],
            'damage_groups' => [
                ['usable' => 4, 'unusable' => 0, 'notes' => 'Cosmetic scratches, safe for use.'],
                ['usable' => 0, 'unusable' => 6, 'notes' => 'Structural cracks make these unsafe.'],
            ],
            'loss_notes' => 'Five chairs could not be located.',
        ];
        $this->post($url, $data)->assertRedirect()->assertSessionHasNoErrors();
        $balance = EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh());
        $this->assertSame([200, 10, 5, 215, 85], [
            $balance['good'], $balance['damaged'], $balance['lost'], $balance['accounted'], $balance['outstanding'],
        ]);
        $this->assertSame(11, $item->resource->fresh()->unavailable_quantity);
        $this->assertSame(4, $item->movements()->count());
        $this->assertSame(3, $item->incidents()->count());
        $this->assertFalse($item->movements()->where('type', 'release')->exists());
        $this->post($url, $data)->assertSessionHasErrors('inspection');
        $this->post($url, array_replace($data, [
            'optimistic_version' => $request->fresh()->optimistic_version,
            'counts' => ['good' => 1], 'damage_groups' => [],
        ]))->assertSessionHasErrors('request');
        $this->assertSame(4, $item->movements()->count());
    }

    public function test_quantity_validation_and_transaction_rollback_never_persist_part_of_an_inspection(): void
    {
        [$manager, $request, $item] = $this->fixture(3);
        $show = route('equipment-accountability.show', $item);
        $url = route('equipment-accountability.return', $item);
        $this->actingAs($manager);
        foreach ([-1, '1.25', 'letters', 4, 0] as $invalid) {
            $this->post($url, $this->inspectionAuth($request) + ['counts' => ['good' => $invalid]])->assertSessionHasErrors();
            $this->assertSame(0, $item->movements()->count());
        }
        $this->from($show)->post($url, $this->inspectionAuth($request) + [
            'counts' => ['good' => 1, 'damaged' => 1, 'lost' => 1],
            'damage_groups' => [['unusable' => 1, 'notes' => 'Damage note preserved.']],
        ])->assertSessionHasErrors('inspection')->assertSessionHasInput('counts.good', 1);
        $this->get($show)->assertOk()->assertSee('Damage note preserved.')->assertDontSee('value="password"', false);
        \App\Models\ConditionLog::create([
            'request_id' => $request->id, 'request_item_id' => $item->id, 'resource_id' => $item->resource_id,
            'liable_user_id' => $manager->id, 'logged_by' => $manager->id, 'phase' => 'after', 'condition' => 'Good',
            'quantity' => 1, 'logged_at' => now(),
        ]);
        $this->post($url, $this->inspectionAuth($request) + [
            'counts' => ['good' => 2, 'lost' => 1], 'loss_notes' => 'One unit could not be found.',
        ])->assertSessionHasErrors('quantity');
        $this->assertSame(0, $item->movements()->count());
        $this->assertSame(0, $item->incidents()->count());
        $this->assertSame(0, $request->fresh()->optimistic_version);
    }

    public function test_physical_identities_are_exclusive_and_verified_for_return_reconciliation_and_recovery(): void
    {
        [$manager, $request, $item, $serial, $code] = $this->identifiedFixture();
        $serialKey = 'serial-'.$serial->id;
        $codeKey = 'code-'.$code->id;
        $this->actingAs($manager);
        $this->get(route('equipment-accountability.show', $item))->assertOk()
            ->assertSee($serial->serial_number)->assertSee($code->code)->assertSee('Clear Selection');
        $url = route('equipment-accountability.return', $item);
        $this->post($url, $this->inspectionAuth($request) + [
            'inspection_rows' => [$serialKey => ['conditions' => ['Good', 'Lost']]],
        ])->assertSessionHasErrors('inspection_rows.'.$serialKey.'.conditions');
        $this->post($url, $this->inspectionAuth($request) + [
            'inspection_rows' => ['serial-0' => ['conditions' => ['Good']]],
        ])->assertSessionHasErrors('inspection');
        $this->post($url, $this->inspectionAuth($request) + [
            'inspection_rows' => [$serialKey => ['conditions' => ['Lost'], 'notes' => 'The laptop was not located.']],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->post($url, $this->inspectionAuth($request->fresh()) + [
            'inspection_rows' => [$serialKey => ['conditions' => ['Good']]],
        ])->assertSessionHasErrors('inspection');
        $never = route('equipment-accountability.never-collected', $item);
        $this->post($never, $this->inspectionAuth($request->fresh()) + ['inspection_keys' => [$serialKey], 'notes' => 'Incorrect original identity.'])
            ->assertSessionHasErrors('quantity');
        $this->post($never, $this->inspectionAuth($request->fresh()) + ['inspection_keys' => [$codeKey], 'notes' => 'Confirmed with the responsible office.'])
            ->assertSessionHasNoErrors();
        $incident = $item->incidents()->sole();
        $recover = route('equipment-accountability.recover', $incident);
        $recovery = ['inspection_keys' => [$serialKey], 'condition' => 'Good', 'notes' => 'Original laptop located in storage.'];
        $this->post($recover, array_replace($this->inspectionAuth($request->fresh()), ['password' => 'wrong']) + $recovery)
            ->assertSessionHasErrors('password');
        $this->post($recover, $this->inspectionAuth($request->fresh()) + $recovery)->assertSessionHasNoErrors();
        $this->assertSame('Completed', $request->fresh()->status);
        $this->assertNotNull($incident->fresh()->resolved_at);
        $this->assertSame(['loss', 'never_collected', 'recovery'], $item->movements()->orderBy('id')->pluck('type')->all());
    }

    public function test_set_inspection_and_component_recovery_preserve_unit_counts_and_availability(): void
    {
        [$manager, $request, $item, $set, $components] = $this->setFixture();
        $this->actingAs($manager)->get(route('equipment-accountability.show', $item))->assertOk()
            ->assertSee('Physical set one')->assertSee('Monitor')->assertSee('Keyboard')->assertSee('Clear Selection');
        $url = route('equipment-accountability.return', $item);
        $key = 'set-'.$set->id;
        $this->post($url, $this->inspectionAuth($request) + [
            'inspection_sets' => [$key => ['components' => [$components[0]->id => ['conditions' => ['Good']]]]],
        ])->assertSessionHasErrors('inspection');
        $this->post($url, $this->inspectionAuth($request) + [
            'inspection_sets' => [$key => ['components' => [
                $components[0]->id => ['conditions' => ['Good']],
                $components[1]->id => ['conditions' => ['Lost'], 'notes' => 'Keyboard absent from the returned set.'],
            ]]],
        ])->assertSessionHasNoErrors();
        $this->assertSame(1, (int) $item->movements()->sum('quantity'));
        $this->assertSame(1, $item->resource->fresh()->unavailable_quantity);
        $this->assertFalse($components[1]->fresh()->active);
        $this->assertSame('With Incident', EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh())['label']);
        $incident = $item->incidents()->sole();
        $this->post(route('equipment-accountability.recover', $incident), $this->inspectionAuth($request->fresh()) + [
            'condition' => 'Good', 'notes' => 'Original keyboard recovered and tested.',
        ])->assertSessionHasNoErrors();
        $this->assertTrue($components[1]->fresh()->active);
        $this->assertSame(0, $item->resource->fresh()->unavailable_quantity);
        $this->assertSame(0, $item->movements()->unitRecoveries()->count());
        $this->assertSame('Completed', EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh())['label']);
    }

    public function test_recovering_pooled_loss_does_not_reopen_that_quantity_while_other_units_are_still_overdue(): void
    {
        [$manager, $request, $item] = $this->fixture(2, true);
        $item->resource->update(['recording_method' => 'quantity']);
        $this->actingAs($manager)->post(route('equipment-accountability.return', $item), $this->inspectionAuth($request) + [
            'counts' => ['lost' => 1], 'loss_notes' => 'One unit could not be located.',
        ])->assertSessionHasNoErrors();
        $incident = $item->incidents()->sole();
        $this->post(route('equipment-accountability.recover', $incident), $this->inspectionAuth($request->fresh()) + [
            'quantity' => 1, 'condition' => 'Good', 'notes' => 'Original unit located and inspected.',
        ])->assertSessionHasNoErrors();
        $resource = $item->resource->fresh();
        $this->assertSame(0, $resource->unavailable_quantity);
        $this->assertSame(1, app(\App\Services\ResourceManagementService::class)->inventoryFor($resource)['borrowed']);
        $this->assertSame(1, EquipmentAccountabilityStatus::for($item->fresh(), $request->fresh())['outstanding']);
        $this->assertSame('Approved', $request->fresh()->status);
    }

    public function test_real_browser_exercises_rendered_inspection_controls_when_edge_is_configured(): void
    {
        $edge = getenv('ACCOUNTABILITY_EDGE');
        if (! $edge) $this->markTestSkipped('Set ACCOUNTABILITY_EDGE to run the optional headless browser check.');
        $pages = [];
        foreach (['quantity' => $this->fixture(300, true), 'individual' => $this->identifiedFixture(), 'set' => $this->setFixture(), 'early' => $this->fixture(1)] as $mode => [$manager, $request, $item]) {
            if ($mode === 'early') $request->update(['starts_at' => now()->addHour(), 'ends_at' => now()->addHours(2)]);
            $page = $this->actingAs($manager)->get(route('equipment-accountability.show', $item))->assertOk();
            $document = new \DOMDocument;
            $document->loadHTML($page->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $form = (new \DOMXPath($document))->query('//form[@data-inspection-form]')->item(0);
            $form->setAttribute('action', 'about:blank');
            foreach ((new \DOMXPath($document))->query('.//input[@name="_token"]', $form) as $token) {
                $token->remove();
            }
            $pages[$mode] = $document->saveHTML($form);
        }
        $browser = new Process(['node', base_path('tests/Browser/equipment-inspection.mjs'), $edge], base_path(), input: json_encode($pages, JSON_THROW_ON_ERROR));
        $browser->setTimeout(40)->run();
        $this->assertTrue($browser->isSuccessful(), $browser->getErrorOutput());
        $this->assertStringContainsString('Quantity, individual, set, and early return browser checks passed.', $browser->getOutput());
    }

    private function identifiedFixture(): array
    {
        [$manager, $request, $item] = $this->fixture(2);
        $item->resource->update(['recording_method' => 'per_item']);
        $serial = ResourceSerial::create([
            'resource_id' => $item->resource_id, 'serial_number' => 'LPT-'.uniqid(), 'normalized_serial' => uniqid(), 'active' => true,
        ]);
        $code = EquipmentPropertyCode::create([
            'resource_id' => $item->resource_id, 'code' => 'PROP-'.uniqid(), 'normalized_code' => uniqid(), 'active' => true,
        ]);
        return [$manager, $request, $item, $serial, $code];
    }

    private function setFixture(): array
    {
        [$manager, $request, $item] = $this->fixture(1);
        $item->resource->update(['is_set' => true, 'total_quantity' => 1]);
        $set = EquipmentSetInstance::create([
            'resource_id' => $item->resource_id, 'set_name' => 'Physical set one', 'condition' => 'Good', 'active' => true,
        ]);
        $components = collect(['Monitor', 'Keyboard'])->map(
            fn ($type) => $set->components()->create(['component_type' => $type, 'condition' => 'Good', 'active' => true])
        );
        return [$manager, $request, $item, $set, $components];
    }

    private function inspectionAuth(SpaceRequest $request): array
    {
        return ['optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) \Illuminate\Support\Str::uuid(), 'password' => 'password'];
    }

    private function fixture(int $quantity, bool $overdue = false): array
    {
        $manager = $this->manager();
        $resource = Resource::forceCreate(['office_id' => $manager->office_id, 'kind' => 'Equipment', 'name' => 'Return-only equipment', 'code' => 'B3-RETURN-'.uniqid(), 'total_quantity' => max(10, $quantity), 'unavailable_quantity' => 0, 'active' => true]);
        $request = SpaceRequest::create(['public_reference' => 'B3-RETURN-'.strtoupper(uniqid()), 'type' => 'Equipment', 'requester_id' => $manager->id, 'department_id' => $manager->department_id, 'title' => 'Return-only test', 'purpose' => 'Batch 3', 'starts_at' => now()->subHour(), 'ends_at' => $overdue ? now()->subMinute() : now()->addHour(), 'applied_on' => today(), 'status' => 'Approved', 'requester_name_snapshot' => $manager->name, 'requester_role_snapshot' => $manager->role->code, 'department_snapshot' => $manager->department->code, 'optimistic_version' => 0]);
        $item = RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => $quantity, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        return [$manager, $request, $item];
    }

    private function data(SpaceRequest $request, int $quantity, array $extra = []): array
    {
        return array_replace(['quantity' => $quantity, 'optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) \Illuminate\Support\Str::uuid(), 'condition' => 'Good', 'notes' => null, 'password' => 'password'], $extra);
    }

    private function manager(): User
    {
        $role = Role::where('code', 'properties_personnel')->firstOrFail();
        return User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id, 'department_id' => Department::first()->id]);
    }
}
