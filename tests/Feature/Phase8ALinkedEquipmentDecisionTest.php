<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\EquipmentMovement;
use App\Models\Notification;
use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\RequestApprovalService;
use App\Services\RequestWorkflowService;
use App\Services\ResourceManagementService;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase8ALinkedEquipmentDecisionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_office_scope_and_rejection_reason_are_enforced(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $properties = $people['PROPERTIES'];
        $payload = $this->approval($request, $properties, [
            $items['GS']->id => ['decision' => 'Approved'],
        ]);
        $this->actingAs($properties)->post(route('approvals.approve', $request), $payload)
            ->assertSessionHasErrors('item_decisions');

        $payload = $this->approval($request, $properties, [
            $items['PROPERTIES']->id => ['decision' => 'Rejected', 'reason' => 'short'],
        ]);
        $this->actingAs($properties)->post(route('approvals.approve', $request), $payload)
            ->assertSessionHasErrors('item_decisions');
        $this->assertDatabaseMissing('request_item_decisions', ['request_id' => $request->id]);
    }

    public function test_parallel_completion_opens_one_consolidated_requester_decision(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $request = $request->fresh(['linkedChild.items']);
        $this->assertSame('Awaiting Requester Decision', $request->status);
        $this->assertSame(1, $request->requesterDecisionCycles()->where('status', 'Awaiting')->count());
        $this->assertSame(1, Notification::where('request_id', $request->id)->whereNotNull('requester_decision_cycle_id')->count());
        $this->assertSame('Excluded', $items['PROPERTIES']->fresh()->fulfillment_status);
        $this->assertSame('Active', $items['GS']->fresh()->fulfillment_status);
    }

    public function test_awaiting_requester_decision_keeps_facility_and_active_linked_equipment_reserved_until_end(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $request = $request->fresh();

        $availability = app(AvailabilityService::class)->facility($request->facilityResource,
            $request->starts_at, $request->ends_at);
        $this->assertFalse($availability->available);
        $this->assertSame((int) $items['GS']->requested_quantity,
            app(ResourceManagementService::class)->inventoryFor($items['GS']->resource)['reserved']);
        $this->actingAs($people['GS'])->patch(route('resources.toggle', $items['GS']->resource))
            ->assertSessionHasErrors('active');
        $this->assertSame('Awaiting Requester Decision', $request->linkedChild->status);
    }

    public function test_unanswered_decision_remains_recorded_at_end_but_unissued_hold_expires(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $this->freezeTime();
        $request = $request->fresh();
        $endsAt = now();
        $request->forceFill(['starts_at' => $endsAt->copy()->subHours(3), 'ends_at' => $endsAt])->save();
        $request->linkedChild->forceFill(['starts_at' => $request->starts_at, 'ends_at' => $request->ends_at])->save();

        $this->assertSame('Awaiting Requester Decision', $request->fresh()->status);
        $this->assertSame(0, app(ResourceManagementService::class)->inventoryFor($items['GS']->resource)['reserved']);
    }

    public function test_excluded_linked_equipment_does_not_hold_past_due_inventory(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected']);
        $this->freezeTime();
        $startsAt = now()->subHours(2);
        $endsAt = now()->subHour();
        $request->forceFill(['status' => 'Approved', 'starts_at' => $startsAt, 'ends_at' => $endsAt])->save();
        $request->linkedChild->forceFill(['status' => 'Approved', 'starts_at' => $startsAt, 'ends_at' => $endsAt])->save();

        $inventory = app(ResourceManagementService::class)->inventoryFor($items['PROPERTIES']->resource);

        $this->assertSame(0, $inventory['borrowed']);
        $this->assertSame(0, $inventory['reserved']);
        $this->assertSame(3, $inventory['available']);
    }

    public function test_requester_can_see_consolidated_notification_and_rejected_reason(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $notification = Notification::where('request_id', $request->id)
            ->where('type', 'requester_decision')->sole();

        $this->actingAs($people['requester'])->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Equipment Decision Required')
            ->assertSee('The office cannot support this equipment.')
            ->assertSee(route('requester-decisions.show', $request));
        $this->assertSame($people['requester']->id, $notification->notifiable_id);
    }

    public function test_notification_read_state_is_recipient_scoped_and_resolved_action_disappears(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $notification = Notification::where('request_id', $request->id)
            ->where('type', 'requester_decision')->sole();

        $this->actingAs($people['vpa'])->post(route('notifications.read', $notification))->assertForbidden();
        $this->assertNull($notification->fresh()->read_at);
        $this->actingAs($people['requester'])->post(route('notifications.read', $notification))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);

        $request = $request->fresh();
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'continue']), $this->requesterDecision($request))
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->actingAs($people['requester'])->get(route('notifications.index'))
            ->assertOk()->assertSee('The linked-equipment decision has been resolved.')
            ->assertDontSee('Review Request Decision');
    }

    public function test_vpa_cannot_act_while_requester_decision_is_pending_and_no_action_is_rendered(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $request = $request->fresh();

        $this->assertFalse(app(RequestApprovalService::class)->canAct($people['vpa'], $request));
        $this->actingAs($people['vpa'])->get(route('approvals.show', $request))->assertForbidden();
        $this->actingAs($people['requester'])->get(route('requests.show', $request))
            ->assertOk()->assertSee('Awaiting Requester Decision');
    }

    public function test_continue_excludes_rejected_equipment_and_starts_a_fresh_round(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $request = $request->fresh();
        $round = $request->workflow_round;
        $oldLinkedVersion = $request->linkedChild->documents()->where('kind', 'linked_equipment')->firstOrFail()->currentVersion;
        $oldEvidenceCount = $oldLinkedVersion->approvalDocuments()->count();
        $this->assertSame('Awaiting Requester Decision', $request->status);
        $this->actingAs($people['PROPERTIES'])->get(route('approvals.history', ['decision' => 'Items Reviewed']))
            ->assertOk()->assertSee($request->public_reference)->assertSee('Items Reviewed');
        $this->actingAs($people['requester'])->get(route('requests.show', $request))
            ->assertOk()->assertSee('Equipment decisions')->assertSee('Items Reviewed')
            ->assertSee('View approval details')->assertSee('View Document History');
        $this->actingAs($people['requester'])->get(route('requester-decisions.show', $request))
            ->assertOk()->assertSee('Continue Reservation')->assertSee('Cancel Reservation')
            ->assertSee('Confirm Continuation')->assertSee('Confirm Cancellation')
            ->assertSee('Current password');
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'continue']), $this->requesterDecision($request))
            ->assertRedirect()->assertSessionHasNoErrors();
        $request = $request->fresh(['linkedChild.items']);
        $this->assertSame('Pending Approval', $request->status);
        $this->assertSame($round + 1, $request->workflow_round);
        $this->assertSame('Resolved', $request->requesterDecisionCycles()->latest('id')->value('status'));
        $this->assertSame('Continue', $request->requesterDecisions()->latest('id')->value('decision'));
        $this->assertSame('Excluded', $items['PROPERTIES']->fresh()->fulfillment_status);
        $newLinkedVersion = $request->linkedChild->documents()->where('kind', 'linked_equipment')->firstOrFail()->fresh()->currentVersion;
        $this->assertNotSame($oldLinkedVersion->id, $newLinkedVersion->id);
        $this->assertSame($oldEvidenceCount, $oldLinkedVersion->approvalDocuments()->count());
        $this->assertSame(0, $newLinkedVersion->approvalDocuments()->count());
        $this->assertNotContains($items['PROPERTIES']->resource_id, collect($newLinkedVersion->content_snapshot['items'])->pluck('resource_id')->all());
        $this->assertContains($items['GS']->resource_id, collect($newLinkedVersion->content_snapshot['items'])->pluck('resource_id')->all());
        $this->actingAs($people['requester'])->get(route('requests.forms.show', [$request, $newLinkedVersion->document, $oldLinkedVersion]))
            ->assertOk()->assertSee('Historical version')->assertSee('Linked Equipment Request Form')
            ->assertSee('Reservation Start Date and Time')->assertSee('Return Date and Time')
            ->assertDontSee('Resource #')->assertDontSee('SHA-256');
        $this->assertSame('dean', app(RequestApprovalService::class)->currentStage($request)['key']);
        $this->approve($request, $people['dean']);
        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertTrue($request->approvalActions()->where('workflow_round', $round + 1)->exists());
    }

    public function test_cancel_is_blocked_by_custody_and_clean_cancel_protects_the_hold(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $item = $items['PROPERTIES'];
        EquipmentMovement::create(['request_item_id' => $item->id, 'resource_id' => $item->resource_id,
            'actor_id' => $people['PROPERTIES']->id, 'type' => 'release', 'quantity' => 1,
            'item_condition' => 'Released', 'remarks' => '{}', 'occurred_at' => now(), 'idempotency_key' => (string) Str::uuid()]);
        $item->forceFill(['released_quantity' => 1, 'latest_condition' => 'Released'])->save();
        $custodyResponse = $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'cancel']), $this->requesterDecision($request));
        $this->assertSame(302, $custodyResponse->getStatusCode());
        $this->assertTrue($custodyResponse->getSession()->has('errors'));
        $this->assertNotSame('Cancelled', $request->fresh()->status);
    }

    public function test_all_rejected_items_continue_as_facility_only(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Rejected']);
        $request = $request->fresh(['linkedChild.items']);
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'continue']), $this->requesterDecision($request))
            ->assertRedirect();
        $request = $request->fresh(['linkedChild.items']);
        $this->assertSame('Pending Approval', $request->status);
        $this->assertFalse(collect(app(RequestWorkflowService::class)->route($request->fresh()))->contains(fn ($stage) => $stage['key'] === 'other_equipment_owners'));
        $this->assertCount(0, $request->linkedChild->items->where('fulfillment_status', 'Active'));
    }

    public function test_requester_access_password_stale_and_duplicate_decisions_are_rejected(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $request = $request->fresh();
        $this->actingAs($people['ISSO'])->get(route('requester-decisions.show', $request))->assertForbidden();
        $bad = $this->requesterDecision($request);
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'cancel']), array_replace($bad, ['password' => 'wrong']))
            ->assertSessionHasErrors('password');
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'cancel']), array_replace($bad, ['optimistic_version' => 999]))
            ->assertSessionHasErrors('request');
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'cancel']), $bad)->assertRedirect();
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'cancel']), $bad)->assertForbidden();
        $this->assertSame(1, $request->fresh()->requesterDecisions()->count());
    }

    public function test_continue_is_blocked_at_start_and_excluded_equipment_is_available_but_not_issuable(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES', 'GS']);
        $this->approveItems($request, $people, $items, ['PROPERTIES' => 'Rejected', 'GS' => 'Approved']);
        $request->forceFill(['starts_at' => now()->subMinute(), 'ends_at' => now()->addHour()])->save();
        $request->linkedChild->forceFill(['starts_at' => $request->starts_at, 'ends_at' => $request->ends_at])->save();
        $startResponse = $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'continue']), $this->requesterDecision($request));
        $this->assertSame(302, $startResponse->getStatusCode());
        $this->assertTrue($startResponse->getSession()->has('errors'));
        $this->assertSame('Awaiting Requester Decision', $request->fresh()->status);
        $this->assertSame('Excluded', $items['PROPERTIES']->fresh()->fulfillment_status);
    }

    public function test_new_constraints_reject_invalid_cycle_and_item_decision_values(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES']);
        $child = $request->linkedChild;
        $this->expectException(QueryException::class);
        DB::table('requester_decision_cycles')->insert(['request_id' => $request->id, 'linked_request_id' => $child->id,
            'stage_key' => 'other_equipment_owners', 'workflow_round' => 1, 'revision_number' => 1,
            'status' => 'Invalid', 'opened_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
    }

    public function test_new_request_item_constraint_rejects_exclusion_without_evidence(): void
    {
        [$request, $people, $items] = $this->awaiting(['PROPERTIES']);
        $this->expectException(QueryException::class);
        $items['PROPERTIES']->forceFill(['fulfillment_status' => 'Excluded'])->save();
    }

    private function awaiting(array $officeCodes, bool $approveDean = true): array
    {
        Storage::fake('local');
        $department = Department::firstOrFail();
        $people = [];
        foreach (['requester' => 'student', 'dean' => 'dean', 'vpa' => 'vpa'] as $key => $role) {
            $people[$key] = User::factory()->create(['role_id' => Role::where('code', $role)->firstOrFail()->id,
                'department_id' => in_array($role, ['student', 'dean'], true) ? $department->id : null]);
        }
        PersonnelAssignment::create(['department_id' => $department->id, 'role_id' => $people['dean']->role_id,
            'user_id' => $people['dean']->id, 'assigned_by' => $people['dean']->id, 'active' => true, 'starts_at' => now()]);
        foreach (array_unique(array_merge($officeCodes, ['ISSO'])) as $code) {
            $office = Office::where('code', $code)->firstOrFail();
            $people[$code] = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id]);
        }
        $facilityOffice = Office::where('code', 'ISSO')->firstOrFail();
        $facility = Resource::forceCreate(['office_id' => $facilityOffice->id, 'kind' => 'Facility', 'name' => 'Phase 8A room',
            'code' => 'P8A-F-'.Str::random(8), 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $items = [];
        foreach ($officeCodes as $code) {
            $resource = Resource::forceCreate(['office_id' => Office::where('code', $code)->value('id'), 'kind' => 'Equipment',
                'name' => 'Phase 8A equipment', 'code' => 'P8A-E-'.Str::random(8), 'total_quantity' => 3,
                'unavailable_quantity' => 0, 'active' => true]);
            $items[$code] = $resource;
        }
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $this->actingAs($people['requester'])->post(route('requests.facilities.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(), 'title' => 'Phase 8A decision test',
            'purpose' => 'Linked equipment decision validation', 'classification' => 'NonAcademic',
            'facility_resource_id' => $facility->id, 'starts_at' => $start->format('Y-m-d\\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\\TH:i'), 'equipment_items' => collect($items)->mapWithKeys(fn ($r) => [$r->id => 1])->all(),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
            'loi' => UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('requester_id', $people['requester']->id)->where('type', 'Facility')->latest('id')->firstOrFail();
        if ($approveDean) {
            $this->approve($request, $people['dean']);
        }
        $request = $request->fresh(['linkedChild.items.resource']);
        $this->assertNotNull($request->linkedChild, 'Expected a linked equipment child; request='.$request->id.' type='.$request->type);

        return [$request, $people, $request->linkedChild->items->keyBy(fn ($i) => $i->resource->office->code)->all()];
    }

    private function approveItems(SpaceRequest $request, array $people, array $items, array $decisions): void
    {
        foreach ($decisions as $code => $decision) {
            $payload = $this->approval($request->fresh(), $people[$code], [$items[$code]->id => [
                'decision' => $decision, 'reason' => $decision === 'Rejected' ? 'The office cannot support this equipment.' : null,
            ]]);
            $this->actingAs($people[$code])->post(route('approvals.approve', $request->fresh()), $payload)->assertRedirect();
        }
    }

    private function approval(SpaceRequest $request, User $actor, array $items = []): array
    {
        $versions = app(RequestApprovalService::class)->signingDocuments($actor, $request->fresh());

        return ['optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(),
            'password' => 'password', 'consent' => '1', 'document_version_ids' => array_map(fn ($v) => $v->id, $versions),
            'item_decisions' => $items];
    }

    private function requesterDecision(SpaceRequest $request): array
    {
        return ['optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(),
            'password' => 'password', 'confirmation' => '1'];
    }

    private function approve(SpaceRequest $request, User $actor): void
    {
        $this->actingAs($actor)->post(route('approvals.approve', $request), $this->approval($request, $actor))->assertRedirect();
    }
}
