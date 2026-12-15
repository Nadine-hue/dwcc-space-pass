<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\ResourceUnavailability;
use App\Models\Role;
use App\Models\ScheduleBlock;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\RequestDraftService;
use App\Services\RequestWorkflowService;
use App\Support\BusinessDayClock;
use App\Support\ReservationTimePolicy;
use App\Support\RoleNavigation;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase6BReservationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_student_can_save_an_incomplete_facility_draft(): void
    {
        $student = $this->user('student');
        $response = $this->actingAs($student)->post(route('requests.facilities.store'), ['title' => 'Draft activity']);
        $response->assertRedirect();
        $this->assertDatabaseHas('requests', ['requester_id' => $student->id, 'type' => 'Facility', 'status' => 'Draft', 'title' => 'Draft activity']);
    }

    public function test_adviser_can_save_standalone_equipment_and_linked_equipment_drafts(): void
    {
        $adviser = $this->user('adviser');
        $equipment = $this->resource($adviser, 'Equipment', 'P6B-EQ', 10);
        $this->actingAs($adviser)->post(route('requests.equipment.store'), ['title' => 'Equipment draft', 'items' => [$equipment->id => 2]])->assertRedirect();
        $draft = SpaceRequest::where('requester_id', $adviser->id)->where('type', 'Equipment')->latest('id')->firstOrFail();
        $this->assertDatabaseHas('request_items', ['request_id' => $draft->id, 'resource_id' => $equipment->id, 'requested_quantity' => 2]);

        $facility = $this->resource($adviser, 'Facility', 'P6B-FAC', 1);
        $this->actingAs($adviser)->post(route('requests.facilities.store'), ['facility_resource_id' => $facility->id, 'title' => 'Linked draft', 'equipment_items' => [$equipment->id => 1]])->assertRedirect();
        $parent = SpaceRequest::where('title', 'Linked draft')->firstOrFail();
        $child = $parent->linkedChild()->with('items')->firstOrFail();
        $this->assertSame('Equipment', $child->type);
        $this->assertSame(1, $child->items->first()->requested_quantity);
    }

    public function test_drafts_do_not_block_date_specific_availability(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-AVAILABLE', 1);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(4)->setTime(8, 0);
        $end = $start->setTime(10, 0);
        $this->actingAs($student)->post(route('requests.facilities.store'), ['facility_resource_id' => $facility->id, 'title' => 'Non-blocking draft', 'starts_at' => $start->format('Y-m-d\\TH:i'), 'ends_at' => $end->format('Y-m-d\\TH:i')])->assertRedirect();
        $result = app(AvailabilityService::class)->facility($facility, $start, $end);
        $this->assertTrue($result->available);
    }

    public function test_linked_equipment_is_restored_and_updates_without_duplicates(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-RESTORE-FAC', 1);
        $equipment = $this->resource($student, 'Equipment', 'P6B-RESTORE-EQ', 10);
        $response = $this->actingAs($student)->post(route('requests.facilities.store'), ['facility_resource_id' => $facility->id, 'title' => 'Restore linked equipment', 'items' => [$equipment->id => 3]])->assertRedirect();
        $parent = SpaceRequest::where('title', 'Restore linked equipment')->firstOrFail();
        $child = $parent->linkedChild()->with('items')->firstOrFail();
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $equipment->id, 'requested_quantity' => 3]);
        $this->actingAs($student)->get(route('requests.edit', $parent))->assertOk()->assertSee('name="items['.$equipment->id.']"', false)->assertSee('value="3"', false);
        $this->actingAs($student)->patch(route('requests.update', $parent), ['optimistic_version' => $parent->fresh()->optimistic_version, 'facility_resource_id' => $facility->id, 'title' => 'Restore linked equipment', 'items' => [$equipment->id => 5]])->assertRedirect();
        $this->assertDatabaseCount('requests', 2);
        $this->assertDatabaseCount('request_items', 1);
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $equipment->id, 'requested_quantity' => 5]);
    }

    public function test_browser_form_linked_items_persist_update_and_explicitly_remove(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-BROWSER-FAC', 1);
        $keyboard = $this->resource($student, 'Equipment', 'P6B-KEYBOARD', 10);
        $projector = $this->resource($student, 'Equipment', 'P6B-PROJECTOR', 10);
        $page = $this->actingAs($student)->get(route('requests.facilities.create'))->assertOk();
        $page->assertSee('id="request-draft-form"', false)
            ->assertSee('form="request-draft-form" type="number" name="items['.$keyboard->id.']"', false)
            ->assertSee('name="items_present" value="1"', false);

        $payload = ['facility_resource_id' => $facility->id, 'title' => 'Keyboard draft', 'items_present' => '1', 'items' => [$keyboard->id => '3']];
        $this->actingAs($student)->post(route('requests.facilities.store'), $payload)->assertRedirect();
        $parent = SpaceRequest::where('title', 'Keyboard draft')->firstOrFail();
        $child = $parent->linkedChild()->firstOrFail();
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $keyboard->id, 'requested_quantity' => 3]);
        $this->assertDatabaseMissing('request_items', ['request_id' => $parent->id]);
        $this->actingAs($student)->get(route('requests.drafts'))->assertOk()->assertSee('Keyboard draft')->assertSee('Continue Draft');
        $this->actingAs($student)->get(route('requests.edit', $parent))->assertOk()->assertSee('value="3"', false);

        $this->actingAs($student)->patch(route('requests.update', $parent), ['optimistic_version' => $parent->fresh()->optimistic_version, 'facility_resource_id' => $facility->id, 'title' => 'Keyboard draft', 'items_present' => '1', 'items' => [$keyboard->id => '5']])->assertRedirect();
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $keyboard->id, 'requested_quantity' => 5]);
        $this->actingAs($student)->patch(route('requests.update', $parent), ['optimistic_version' => $parent->fresh()->optimistic_version, 'facility_resource_id' => $facility->id, 'title' => 'Keyboard draft', 'items_present' => '1', 'items' => [$keyboard->id => '5', $projector->id => '2']])->assertRedirect();
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $projector->id, 'requested_quantity' => 2]);
        $this->assertDatabaseCount('request_items', 2);
        $this->actingAs($student)->patch(route('requests.update', $parent), ['optimistic_version' => $parent->fresh()->optimistic_version, 'facility_resource_id' => $facility->id, 'title' => 'Renamed draft'])->assertRedirect();
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $keyboard->id, 'requested_quantity' => 5]);
        $this->actingAs($student)->patch(route('requests.update', $parent), ['optimistic_version' => $parent->fresh()->optimistic_version, 'facility_resource_id' => $facility->id, 'title' => 'Renamed draft', 'items_present' => '1', 'items' => [$keyboard->id => '0', $projector->id => '2']])->assertRedirect();
        $this->assertDatabaseMissing('request_items', ['request_id' => $child->id, 'resource_id' => $keyboard->id]);
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $projector->id, 'requested_quantity' => 2]);
        $this->actingAs($student)->patch(route('requests.update', $parent), ['optimistic_version' => $parent->fresh()->optimistic_version, 'facility_resource_id' => $facility->id, 'title' => 'Renamed draft', 'items_present' => '1', 'items' => [$projector->id => '0']])->assertRedirect();
        $this->assertDatabaseMissing('requests', ['id' => $child->id]);
        $this->assertDatabaseCount('request_items', 0);
        $this->actingAs($student)->get(route('requests.edit', $parent))->assertOk()->assertSee('value="0"', false);
    }

    public function test_unified_request_page_renders_facility_picker_and_three_request_types(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-PICKER-FACILITY', 1);
        $facility->update(['description' => 'Lecture and activity space', 'opening_time' => '08:00:00', 'closing_time' => '17:00:00']);

        $this->actingAs($student)->get(route('requests.reservations.create'))->assertOk()
            ->assertSee('<title>New Request', false)
            ->assertSee('Facility Only')->assertSee('Equipment Only')->assertSee('Facility with Equipment')
            ->assertDontSee('Both (Facility &amp; Equipment)')
            ->assertSee('Choose Facilities')->assertSee('facilities selected')
            ->assertSee('FACILITY PICKER')->assertSee('Choose facilities')
            ->assertSee('Search facilities')->assertSee('Managing Office')
            ->assertSee('Lecture and activity space')->assertSee('Capacity: 30 pax')->assertSee('Operating hours: 08:00 to 17:00')
            ->assertSee('data-facility-picker-input', false)
            ->assertSee('form="request-draft-form"', false)
            ->assertSee('data-facility-availability-state="unchecked"', false)
            ->assertDontSee('data-facility-choice', false)
            ->assertSee('data-picker-modal', false)
            ->assertSee('Supporting documents')
            ->assertSee('data-loi-required-help', false)->assertSee('data-loi-optional-help', false)
            ->assertSee('Additional signed supporting documents')->assertSee('name="supporting_documents[]"', false)
            ->assertSee('Review and acknowledge before submission')
            ->assertSee('value="advance_planning"', false)->assertSee('value="letter_of_intent"', false)
            ->assertSee('value="equipment_custody"', false)->assertSee('value="accountability"', false)
            ->assertSee('value="return_reminder"', false)
            ->assertSee('Choose Equipment');
    }

    public function test_facility_picker_availability_returns_all_candidates_without_marking_them_selected(): void
    {
        $student = $this->user('student');
        $selected = $this->resource($student, 'Facility', 'P6B-PICKER-SELECTED', 1);
        $unavailable = $this->resource($student, 'Facility', 'P6B-PICKER-UNAVAILABLE', 1);
        $start = CarbonImmutable::now(config('reservations.timezone'))->addDays(12)->setTime(10, 0);
        $end = $start->addHour();
        ResourceUnavailability::create([
            'resource_id' => $unavailable->id,
            'quantity' => 1,
            'starts_at' => $start,
            'ends_at' => $end,
            'reason' => 'Picker availability regression fixture',
            'created_by' => $student->id,
            'active' => true,
        ]);

        $response = $this->actingAs($student)->get(route('requests.availability.preview', [
            'kind' => 'Facility',
            'reservation_form' => '1',
            'starts_at' => $start->format('Y-m-d\\TH:i'),
            'ends_at' => $end->format('Y-m-d\\TH:i'),
            'facility_resource_ids' => [$selected->id],
            'facility_preview_ids' => [$selected->id, $unavailable->id],
        ]))->assertOk()->assertJsonPath('facility.available', true)
            ->assertJsonPath('additional_facilities', [])
            ->assertJsonPath('facility_options.'.$selected->id.'.available', true)
            ->assertJsonPath('facility_options.'.$unavailable->id.'.available', false);
    }

    public function test_multiple_facility_draft_persists_and_routes_other_office_review(): void
    {
        $requester = $this->user('dean');
        $comlab = $this->manager('comlab');
        $isso = $this->manager('isso');
        User::factory()->create([
            'role_id' => Role::where('code', 'vpa')->firstOrFail()->id,
            'office_id' => null,
            'department_id' => null,
        ]);
        $firstFacility = $this->resource($requester, 'Facility', 'P6B-MULTI-COMLAB', 1, $comlab->office_id);
        $secondFacility = $this->resource($requester, 'Facility', 'P6B-MULTI-ISSO', 1, $isso->office_id);

        $draft = app(RequestDraftService::class)->createReservation($requester, [
            'reservation_form' => '1',
            'intent' => 'draft',
            'request_type' => 'facility_only',
            'title' => 'Multiple facility review routing',
            'classification' => 'Academic',
            'facility_resource_ids' => [$firstFacility->id, $secondFacility->id],
        ]);

        $this->assertSame([$firstFacility->id, $secondFacility->id], $draft->selectedFacilities()->pluck('id')->all());
        $this->assertSame((int) $firstFacility->id, (int) $draft->facility_resource_id);
        $stages = app(RequestWorkflowService::class)->route($draft);
        $otherOfficeStage = collect($stages)->firstWhere('key', 'other_equipment_owners');
        $this->assertNotNull($otherOfficeStage);
        $this->assertSame('parallel', $otherOfficeStage['mode']);
        $this->assertContains((int) $isso->office_id, collect($otherOfficeStage['reviewers'])->pluck('office_id')->all());
        $this->assertSame('comlab', collect($stages)->firstWhere('key', 'comlab')['reviewers'][0]['role']);
    }

    public function test_standalone_equipment_is_preserved_when_item_fields_are_omitted(): void
    {
        $student = $this->user('student');
        $keyboard = $this->resource($student, 'Equipment', 'P6B-OMITTED-EQ', 10);
        $this->actingAs($student)->post(route('requests.equipment.store'), [
            'title' => 'Equipment to preserve', 'items_present' => '1', 'items' => [$keyboard->id => 3],
        ])->assertRedirect();
        $draft = SpaceRequest::where('title', 'Equipment to preserve')->firstOrFail();
        $this->actingAs($student)->patch(route('requests.update', $draft), ['title' => 'Updated title'])->assertRedirect();
        $this->assertDatabaseHas('request_items', [
            'request_id' => $draft->id, 'resource_id' => $keyboard->id, 'requested_quantity' => 3,
        ]);
    }

    public function test_own_draft_deletion_removes_linked_records_and_preserves_inventory(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-DELETE-FAC', 1);
        $keyboard = $this->resource($student, 'Equipment', 'P6B-DELETE-EQ', 10);
        $this->actingAs($student)->post(route('requests.facilities.store'), ['facility_resource_id' => $facility->id, 'title' => 'Delete linked', 'items_present' => '1', 'items' => [$keyboard->id => 3]])->assertRedirect();
        $parent = SpaceRequest::where('title', 'Delete linked')->firstOrFail();
        $child = $parent->linkedChild()->firstOrFail();
        $this->actingAs($student)->get(route('requests.drafts'))->assertOk()->assertSee('Delete Draft')->assertSee('Delete this draft?');
        $this->actingAs($student)->delete(route('requests.destroy', $parent))->assertRedirect(route('requests.drafts'));
        $this->assertDatabaseMissing('requests', ['id' => $parent->id]);
        $this->assertDatabaseMissing('requests', ['id' => $child->id]);
        $this->assertDatabaseCount('request_items', 0);
        $this->assertDatabaseHas('resources', ['id' => $keyboard->id, 'total_quantity' => 10, 'unavailable_quantity' => 0]);
        $this->assertDatabaseHas('audit_events', ['actor_id' => $student->id, 'action' => 'request_draft.deleted', 'auditable_id' => $parent->id]);
        $this->actingAs($student)->get(route('requests.drafts'))->assertOk()->assertSee('No draft requests')->assertDontSee('Delete linked');
    }

    public function test_my_requests_page_exposes_confirmed_draft_deletion_and_returns_to_that_page(): void
    {
        $student = $this->user('student');
        $this->actingAs($student)->post(route('requests.facilities.store'), ['title' => 'Visible deletion draft'])->assertRedirect();
        $draft = SpaceRequest::where('title', 'Visible deletion draft')->firstOrFail();
        $this->actingAs($student)->get(route('requests.index'))->assertOk()
            ->assertSee('Continue Draft')->assertSee('Delete Draft')
            ->assertSee('Delete this draft?')
            ->assertSee('View saved drafts (1)')
            ->assertSee('action="'.route('requests.destroy', $draft).'"', false)
            ->assertSee('name="return_to" value="index"', false);
        $this->actingAs($student)->delete(route('requests.destroy', $draft), ['return_to' => 'index'])
            ->assertRedirect(route('requests.index'));
        $this->assertDatabaseMissing('requests', ['id' => $draft->id]);
        $this->actingAs($student)->get(route('requests.index'))->assertOk()
            ->assertSee('Draft deleted.')->assertSee('View saved drafts (0)')
            ->assertSee('No requests yet')->assertDontSee('Visible deletion draft');
    }

    public function test_my_requests_does_not_offer_deletion_for_non_drafts_or_another_owners_draft(): void
    {
        $adviser = $this->user('adviser');
        $other = $this->user('student');
        $this->actingAs($adviser)->post(route('requests.facilities.store'), ['title' => 'Submitted own record'])->assertRedirect();
        SpaceRequest::where('title', 'Submitted own record')->firstOrFail()->update(['status' => 'Submitted']);
        $this->actingAs($other)->post(route('requests.facilities.store'), ['title' => 'Other owner draft'])->assertRedirect();
        $page = $this->actingAs($adviser)->get(route('requests.index'))->assertOk();
        $page->assertSee('Submitted own record')->assertDontSee('Other owner draft')
            ->assertDontSee('Delete Draft')->assertDontSee('Continue Draft');
        $page->assertSee('My Requests');
        $this->assertDatabaseCount('requests', 2);
    }

    public function test_requester_sidebar_uses_svg_icons_without_corrupted_glyphs(): void
    {
        $student = $this->user('student');
        $html = $this->actingAs($student)->get(route('requests.index'))->assertOk()->getContent();
        preg_match('/<aside class="sp-sidebar".*?<\/aside>/s', $html, $matches);
        $sidebar = $matches[0] ?? '';
        $this->assertNotSame('', $sidebar);
        $this->assertStringContainsString('New Request', $sidebar);
        $this->assertStringNotContainsString('FACI Request', $sidebar);
        $this->assertStringNotContainsString('Equipment Request', $sidebar);
        $this->assertStringNotContainsString('Technical Service Request', $sidebar);
        $this->assertStringContainsString('My Requests', $sidebar);
        $this->assertGreaterThanOrEqual(5, substr_count($sidebar, '<svg'));
        $this->assertStringNotContainsString('Ã', $sidebar);
        $this->assertStringNotContainsString('Â', $sidebar);
        $this->assertStringNotContainsString('â', $sidebar);
    }

    public function test_draft_deletion_rejects_other_users_non_drafts_and_linked_children(): void
    {
        $owner = $this->user('student');
        $other = $this->user('student');
        $facility = $this->resource($owner, 'Facility', 'P6B-DELETE-AUTH', 1);
        $keyboard = $this->resource($owner, 'Equipment', 'P6B-DELETE-CHILD', 10);
        $this->actingAs($owner)->post(route('requests.facilities.store'), ['facility_resource_id' => $facility->id, 'title' => 'Protected draft', 'items_present' => '1', 'items' => [$keyboard->id => 1]])->assertRedirect();
        $parent = SpaceRequest::where('title', 'Protected draft')->firstOrFail();
        $child = $parent->linkedChild()->firstOrFail();
        $this->actingAs($other)->delete(route('requests.destroy', $parent))->assertForbidden();
        $this->actingAs($owner)->delete(route('requests.destroy', $child))->assertForbidden();
        $parent->update(['status' => 'Submitted']);
        $this->actingAs($owner)->delete(route('requests.destroy', $parent))->assertForbidden();
        $this->assertDatabaseHas('requests', ['id' => $parent->id, 'status' => 'Submitted']);
        $this->assertDatabaseHas('requests', ['id' => $child->id]);
    }

    public function test_protected_history_prevents_draft_deletion(): void
    {
        $student = $this->user('student');
        $this->actingAs($student)->post(route('requests.equipment.store'), ['title' => 'Historical draft'])->assertRedirect();
        $draft = SpaceRequest::where('title', 'Historical draft')->firstOrFail();
        AuditEvent::create(['actor_id' => $student->id, 'action' => 'draft.created', 'auditable_type' => SpaceRequest::class, 'auditable_id' => $draft->id, 'outcome' => 'success', 'occurred_at' => now()]);
        DB::table('request_events')->insert(['request_id' => $draft->id, 'actor_id' => $student->id, 'event_type' => 'protected_event', 'occurred_at' => now()]);
        $this->actingAs($student)->delete(route('requests.destroy', $draft))->assertSessionHasErrors('request');
        $this->assertDatabaseHas('requests', ['id' => $draft->id]);
        $this->assertDatabaseHas('audit_events', ['actor_id' => $student->id, 'auditable_id' => $draft->id, 'action' => 'draft.created']);
    }

    public function test_adviser_can_delete_standalone_equipment_draft_without_changing_stock(): void
    {
        $adviser = $this->user('adviser');
        $equipment = $this->resource($adviser, 'Equipment', 'P6B-DELETE-STANDALONE', 7);
        $this->actingAs($adviser)->post(route('requests.equipment.store'), ['title' => 'Standalone deletion', 'items_present' => '1', 'items' => [$equipment->id => 2]])->assertRedirect();
        $draft = SpaceRequest::where('title', 'Standalone deletion')->firstOrFail();
        $this->assertDatabaseHas('request_items', ['request_id' => $draft->id, 'resource_id' => $equipment->id, 'requested_quantity' => 2]);
        $this->actingAs($adviser)->delete(route('requests.destroy', $draft))->assertRedirect(route('requests.drafts'));
        $this->assertDatabaseMissing('requests', ['id' => $draft->id]);
        $this->assertDatabaseCount('request_items', 0);
        $this->assertDatabaseHas('resources', ['id' => $equipment->id, 'total_quantity' => 7, 'unavailable_quantity' => 0]);
        $this->assertDatabaseCount('equipment_movements', 0);
        $this->assertDatabaseCount('equipment_incidents', 0);
    }

    public function test_linked_child_history_rolls_back_draft_deletion(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-ROLLBACK-FAC', 1);
        $equipment = $this->resource($student, 'Equipment', 'P6B-ROLLBACK-EQ', 7);
        $this->actingAs($student)->post(route('requests.facilities.store'), ['facility_resource_id' => $facility->id, 'title' => 'Rollback draft', 'items_present' => '1', 'items' => [$equipment->id => 2]])->assertRedirect();
        $parent = SpaceRequest::where('title', 'Rollback draft')->firstOrFail();
        $child = $parent->linkedChild()->firstOrFail();
        DB::table('request_events')->insert(['request_id' => $child->id, 'actor_id' => $student->id, 'event_type' => 'protected_event', 'occurred_at' => now()]);
        $beforeAudit = AuditEvent::count();
        $this->actingAs($student)->delete(route('requests.destroy', $parent))->assertSessionHasErrors('request');
        $this->assertDatabaseHas('requests', ['id' => $parent->id]);
        $this->assertDatabaseHas('requests', ['id' => $child->id]);
        $this->assertDatabaseHas('request_items', ['request_id' => $child->id, 'resource_id' => $equipment->id, 'requested_quantity' => 2]);
        $this->assertSame($beforeAudit, AuditEvent::count());
    }

    public function test_reservation_times_enforce_past_hours_and_valid_boundaries(): void
    {
        $student = $this->user('student');
        $past = CarbonImmutable::now(config('app.timezone'))->subHour();
        $future = CarbonImmutable::now(config('app.timezone'))->addDay()->setTime(8, 0);
        $this->actingAs($student)->post(route('requests.equipment.store'), ['starts_at' => $past->format('Y-m-d\\TH:i'), 'ends_at' => $future->format('Y-m-d\\TH:i')])->assertSessionHasErrors('starts_at');
        $this->actingAs($student)->post(route('requests.equipment.store'), ['starts_at' => $future->setTime(6, 0)->format('Y-m-d\\TH:i'), 'ends_at' => $future->setTime(8, 0)->format('Y-m-d\\TH:i')])->assertSessionHasErrors('starts_at');
        $boundaryStart = CarbonImmutable::now(config('app.timezone'))->addDay()->setTime(7, 0);
        $boundaryEnd = $boundaryStart->setTime(17, 0);
        $this->actingAs($student)->post(route('requests.equipment.store'), ['title' => 'Boundary equipment', 'starts_at' => $boundaryStart->format('Y-m-d\\TH:i'), 'ends_at' => $boundaryEnd->format('Y-m-d\\TH:i')])->assertRedirect();
        $this->assertDatabaseHas('requests', ['title' => 'Boundary equipment', 'type' => 'Equipment']);
    }

    public function test_arbitrary_minute_facility_draft_values_persist_and_rehydrate(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-MINUTE-FAC', 1);
        $start = CarbonImmutable::now(config('reservations.timezone'))->addDays(5)->setTime(8, 17);
        $end = $start->setTime(10, 43);
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'facility_resource_id' => $facility->id, 'title' => 'Minute-precision draft',
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $end->format('Y-m-d\TH:i'),
        ])->assertRedirect();
        $draft = SpaceRequest::where('title', 'Minute-precision draft')->firstOrFail();
        $this->assertSame($start->format('Y-m-d H:i'), $draft->starts_at->format('Y-m-d H:i'));
        $this->assertSame($end->format('Y-m-d H:i'), $draft->ends_at->format('Y-m-d H:i'));
        $this->actingAs($student)->get(route('requests.edit', $draft))->assertOk()
            ->assertSee('name="starts_at"', false)->assertSee('value="'.$start->format('Y-m-d\TH:i').'"', false)
            ->assertSee('name="ends_at"', false)->assertSee('value="'.$end->format('Y-m-d\TH:i').'"', false);
    }

    public function test_facility_notice_rule_and_schedule_booking_are_visible_in_the_selected_month(): void
    {
        $student = $this->user('student');
        $tooSoon = CarbonImmutable::now(config('app.timezone'))->addDays(3)->setTime(8, 0);
        $this->actingAs($student)->post(route('requests.facilities.store'), ['starts_at' => $tooSoon->format('Y-m-d\\TH:i'), 'ends_at' => $tooSoon->setTime(10, 0)->format('Y-m-d\\TH:i')])->assertSessionHasErrors('starts_at');

        $role = Role::where('code', 'comlab')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id]);
        $facility = $this->resource($manager, 'Facility', 'P6B-CALENDAR', 1, $manager->office_id);
        $bookingStart = CarbonImmutable::now(config('app.timezone'))->addDay()->setTime(8, 0);
        $this->actingAs($manager)->post(route('schedule.blocks.store'), ['resource_id' => $facility->id, 'kind' => 'Institutional Priority', 'starts_at' => $bookingStart->format('Y-m-d\\TH:i'), 'ends_at' => $bookingStart->setTime(10, 0)->format('Y-m-d\\TH:i'), 'title' => 'Calendar booking', 'reason' => 'Regression test'])->assertRedirect();
        $this->actingAs($manager)->get(route('schedule', ['month' => $bookingStart->format('Y-m')]))->assertOk()->assertSee('Calendar booking')->assertSee('P6B-CALENDAR');
    }

    public function test_regular_facility_notice_allows_four_days_and_months_without_a_maximum(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-NOTICE', 1);
        Carbon::setTestNow(CarbonImmutable::parse('2026-12-07 08:00', config('reservations.timezone')));
        try {
            $minimum = app(BusinessDayClock::class)
                ->after(CarbonImmutable::now(config('reservations.timezone')), 4)->setTime(8, 0);
            $this->actingAs($student)->post(route('requests.facilities.store'), [
                'facility_resource_id' => $facility->id,
                'title' => 'Facility minimum notice',
                'starts_at' => $minimum->format('Y-m-d\\TH:i'),
                'ends_at' => $minimum->setTime(10, 0)->format('Y-m-d\\TH:i'),
            ])->assertRedirect();

            $tooSoon = $minimum->subDay();
            $this->actingAs($student)->post(route('requests.facilities.store'), [
                'facility_resource_id' => $facility->id,
                'title' => 'Facility insufficient notice',
                'starts_at' => $tooSoon->format('Y-m-d\\TH:i'),
                'ends_at' => $tooSoon->setTime(10, 0)->format('Y-m-d\\TH:i'),
            ])->assertSessionHasErrors('starts_at');

            $start = CarbonImmutable::now(config('reservations.timezone'))->addDays(60)->setTime(8, 0);
            $this->actingAs($student)->post(route('requests.facilities.store'), [
                'facility_resource_id' => $facility->id,
                'title' => 'Facility 60',
                'starts_at' => $start->format('Y-m-d\\TH:i'),
                'ends_at' => $start->setTime(10, 0)->format('Y-m-d\\TH:i'),
            ])->assertRedirect();
        } finally {
            Carbon::setTestNow();
        }
        $this->assertDatabaseHas('requests', ['title' => 'Facility 60', 'type' => 'Facility']);
    }

    public function test_standalone_equipment_allows_same_day_but_preserves_past_hours_and_facility_rules(): void
    {
        Carbon::setTestNow(CarbonImmutable::parse('2026-12-07 08:00', config('reservations.timezone')));
        try {
            $today = CarbonImmutable::now(config('reservations.timezone'))->setTime(9, 0);
            $tomorrow = $today->addDay();
            $policy = app(ReservationTimePolicy::class);

            $this->assertSame([], $policy->errors($today, $today->setTime(10, 0), 'Equipment'));
            $this->assertSame([], $policy->errors($tomorrow, $tomorrow->setTime(10, 0), 'Equipment'));
            $this->assertArrayHasKey('starts_at', $policy->errors(CarbonImmutable::now(config('reservations.timezone'))->subMinute(), $today->setTime(10, 0), 'Equipment'));
            $this->assertArrayHasKey('starts_at', $policy->errors($today->setTime(7, 59), $today->setTime(10, 0), 'Equipment'));
            $this->assertArrayHasKey('ends_at', $policy->errors($today, $today->setTime(17, 1), 'Equipment'));
            $this->assertSame('Requests must be submitted at least four business days in advance.',
                $policy->errors($today, $today->setTime(10, 0), 'Facility')['starts_at']);

            $page = $this->actingAs($this->user('student'))->get(route('requests.equipment.create'))->assertOk();
            $page->assertSee('min="2026-12-07T00:00"', false);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_authorized_institutional_priority_allows_short_notice_but_not_past_or_outside_hours(): void
    {
        Carbon::setTestNow(CarbonImmutable::parse('2026-12-01 08:00', config('reservations.timezone')));
        try {
            $role = Role::where('code', 'comlab')->firstOrFail();
            $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id]);
            $facility = $this->resource($manager, 'Facility', 'P6B-PRIORITY', 1, $manager->office_id);
            foreach ([0, 1, 2, 3] as $days) {
                $start = CarbonImmutable::now(config('reservations.timezone'))->addDays($days)->setTime(9, 0);
                $this->actingAs($manager)->post(route('schedule.blocks.store'), [
                    'resource_id' => $facility->id, 'kind' => 'Institutional Priority',
                    'starts_at' => $start->format('Y-m-d\\TH:i'), 'ends_at' => $start->setTime(10, 0)->format('Y-m-d\\TH:i'),
                    'title' => 'Priority '.$days, 'reason' => 'Institutional need',
                ])->assertRedirect();
            }
            $past = CarbonImmutable::now(config('reservations.timezone'))->subDay()->setTime(9, 0);
            $this->actingAs($manager)->post(route('schedule.blocks.store'), [
                'resource_id' => $facility->id, 'kind' => 'Institutional Priority',
                'starts_at' => $past->format('Y-m-d\\TH:i'), 'ends_at' => $past->setTime(10, 0)->format('Y-m-d\\TH:i'),
                'title' => 'Past priority', 'reason' => 'Institutional need',
            ])->assertSessionHasErrors('starts_at');
            $outside = CarbonImmutable::now(config('reservations.timezone'))->addDay()->setTime(6, 0);
            $this->actingAs($manager)->post(route('schedule.blocks.store'), [
                'resource_id' => $facility->id, 'kind' => 'Institutional Priority',
                'starts_at' => $outside->format('Y-m-d\\TH:i'), 'ends_at' => $outside->setTime(8, 0)->format('Y-m-d\\TH:i'),
                'title' => 'Outside hours', 'reason' => 'Institutional need',
            ])->assertSessionHasErrors('starts_at');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_unauthorized_ordinary_facility_request_cannot_use_priority_short_notice(): void
    {
        $student = $this->user('student');
        $start = CarbonImmutable::now(config('app.timezone'))->addDay()->setTime(8, 0);
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'starts_at' => $start->format('Y-m-d\\TH:i'), 'ends_at' => $start->setTime(10, 0)->format('Y-m-d\\TH:i'),
            'kind' => 'Institutional Priority', 'institutional_priority' => true,
        ])->assertSessionHasErrors('starts_at')->assertSessionHasErrors(['starts_at' => 'Requests must be submitted at least four business days in advance.']);
    }

    public function test_date_picker_guidance_reflects_regular_and_priority_policies(): void
    {
        $student = $this->user('student');
        $minimum = app(BusinessDayClock::class)
            ->after(CarbonImmutable::now(config('reservations.timezone')), 4)->toDateString();
        $this->actingAs($student)->get(route('requests.facilities.create'))
            ->assertOk()
            ->assertSee('min="'.$minimum.'"', false)
            ->assertSee('name="start_date"', false)
            ->assertSee('type="time"', false)
            ->assertSee('at least four business days in advance.', false)
            ->assertSee('Reservations further in advance are also accepted.', false);

        $role = Role::where('code', 'comlab')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id]);
        $this->actingAs($manager)->get(route('schedule'))
            ->assertOk()
            ->assertSee('Institutional Priority reservations may be scheduled on short notice', false)
            ->assertSee('name="kind"', false)
            ->assertSee('value="Institutional Priority"', false);
    }

    public function test_institutional_priority_conflicts_are_rejected(): void
    {
        Carbon::setTestNow(CarbonImmutable::parse('2026-12-01 08:00', config('reservations.timezone')));
        try {
            $role = Role::where('code', 'isso')->firstOrFail();
            $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id]);
            $facility = $this->resource($manager, 'Facility', 'P6B-CONFLICT', 1, $manager->office_id);
            $start = CarbonImmutable::now(config('reservations.timezone'))->setTime(9, 0);
            $payload = ['resource_id' => $facility->id, 'kind' => 'Institutional Priority', 'starts_at' => $start->format('Y-m-d\\TH:i'), 'ends_at' => $start->setTime(10, 0)->format('Y-m-d\\TH:i'), 'title' => 'Priority conflict', 'reason' => 'Institutional need'];
            $this->actingAs($manager)->post(route('schedule.blocks.store'), $payload)->assertRedirect();
            $this->actingAs($manager)->post(route('schedule.blocks.store'), $payload)->assertSessionHasErrors('starts_at');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_another_requester_cannot_edit_a_draft(): void
    {
        $owner = $this->user('student');
        $other = $this->user('student');
        $draft = SpaceRequest::create(['public_reference' => 'P6B-AUTH', 'type' => 'Facility', 'requester_id' => $owner->id, 'department_id' => $owner->department_id, 'title' => 'Private draft', 'applied_on' => now()->toDateString(), 'status' => 'Draft', 'requester_name_snapshot' => $owner->name, 'requester_role_snapshot' => 'student', 'department_snapshot' => $owner->department?->name]);
        $this->actingAs($other)->get(route('requests.edit', $draft))->assertForbidden();
        $this->assertDatabaseHas('requests', ['id' => $draft->id, 'requester_id' => $owner->id]);
    }

    public function test_calendar_is_readable_and_schedule_creation_is_office_scoped(): void
    {
        $student = $this->user('student');
        $this->actingAs($student)->get(route('calendar'))->assertOk();
        $this->actingAs($student)->post(route('schedule.blocks.store'), [])->assertForbidden();
    }

    public function test_owner_office_can_see_facility_request_title_but_other_office_cannot(): void
    {
        $student = $this->user('student');
        $role = Role::where('code', 'comlab')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id]);
        $otherRole = Role::where('code', 'isso')->firstOrFail();
        $otherManager = User::factory()->create(['role_id' => $otherRole->id, 'office_id' => Office::where('manager_role_id', $otherRole->id)->firstOrFail()->id]);
        $facility = $this->resource($manager, 'Facility', 'P6B-TITLE-SCOPE', 1, $manager->office_id);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(10)->setTime(9, 0);
        SpaceRequest::create([
            'public_reference' => 'P6B-TITLE-SCOPE', 'type' => 'Facility', 'requester_id' => $student->id,
            'department_id' => $student->department_id, 'facility_resource_id' => $facility->id,
            'title' => 'Private academic activity', 'starts_at' => $start, 'ends_at' => $start->addHour(),
            'applied_on' => now()->toDateString(), 'status' => 'Submitted',
            'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student',
            'department_snapshot' => $student->department?->name ?? '',
        ]);
        $params = ['view' => 'daily', 'date' => $start->toDateString()];
        $this->actingAs($manager)->get(route('schedule', $params))->assertOk()->assertSee('Private academic activity');
        $this->actingAs($otherManager)->get(route('schedule', $params))->assertOk()->assertDontSee('Reserved campus activity')->assertDontSee('Private academic activity');

        $observer = $this->user('student');
        $this->actingAs($observer)->get(route('calendar', $params))
            ->assertOk()->assertSee('Reserved campus activity')->assertDontSee('Private academic activity');
    }

    public function test_availability_calendar_disables_full_facility_day_but_keeps_partial_day(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-DATE-FAC', 1);
        $full = CarbonImmutable::now(config('reservations.timezone'))->addDays(10)->startOfDay();
        $partial = $full->addDay();
        foreach ([[$full->setTime(7, 0), $full->setTime(17, 0)], [$partial->setTime(10, 0), $partial->setTime(12, 0)]] as [$from, $to]) {
            ResourceUnavailability::create([
                'resource_id' => $facility->id, 'quantity' => 1, 'starts_at' => $from,
                'ends_at' => $to, 'reason' => 'Test period', 'created_by' => $student->id, 'active' => true,
            ]);
        }
        $query = ['month' => $full->format('Y-m'), 'mode' => 'start', 'kind' => 'Facility', 'facility_resource_id' => $facility->id];
        $this->actingAs($student)->getJson(route('requests.availability.month', $query))
            ->assertOk()->assertJsonFragment(['date' => $full->toDateString(), 'available' => false]);
        $this->actingAs($student)->getJson(route('requests.availability.month', $query + ['date' => $partial->toDateString()]))
            ->assertOk()->assertJsonFragment(['date' => $partial->toDateString(), 'available' => true]);
    }

    public function test_facility_month_preview_treats_pending_requests_as_blocking(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-MONTH-PENDING', 1);
        $day = CarbonImmutable::now(config('app.timezone'))->addDays(10)->startOfDay();
        SpaceRequest::create([
            'public_reference' => 'P6B-MONTH-PENDING-REQUEST',
            'type' => 'Facility',
            'requester_id' => $student->id,
            'department_id' => $student->department_id,
            'facility_resource_id' => $facility->id,
            'title' => 'Pending facility hold',
            'purpose' => 'Preview status coverage',
            'starts_at' => $day->setTime(7, 0),
            'ends_at' => $day->setTime(18, 0),
            'applied_on' => now()->toDateString(),
            'status' => 'Pending Approval',
            'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $student->department?->name ?? '',
        ]);

        $this->actingAs($student)->getJson(route('requests.availability.month', [
            'month' => $day->format('Y-m'),
            'date' => $day->toDateString(),
            'mode' => 'start',
            'kind' => 'Facility',
            'facility_resource_id' => $facility->id,
        ]))->assertOk()->assertJsonFragment(['date' => $day->toDateString(), 'available' => false]);
    }

    public function test_facility_month_preview_uses_the_facility_conflict_status_matrix(): void
    {
        $student = $this->user('student');
        $statuses = [
            'Draft' => true,
            'Submitted' => false,
            'Pending Approval' => false,
            'Approved' => false,
            'Returned for Revision' => true,
            'Rejected' => true,
            'Appeal Pending' => true,
            'Cancelled' => true,
            'Revoked' => true,
            'Expired' => true,
            'Completed' => true,
        ];
        $day = CarbonImmutable::now(config('app.timezone'))->addDays(10)->startOfDay();

        foreach ($statuses as $index => $available) {
            $facility = $this->resource($student, 'Facility', 'P6B-MONTH-STATUS-'.$index, 1);
            SpaceRequest::create([
                'public_reference' => 'P6B-MONTH-STATUS-REQUEST-'.$index,
                'type' => 'Facility',
                'requester_id' => $student->id,
                'department_id' => $student->department_id,
                'facility_resource_id' => $facility->id,
                'title' => 'Facility month status '.$index,
                'starts_at' => $day->setTime(7, 0),
                'ends_at' => $day->setTime(18, 0),
                'applied_on' => now()->toDateString(),
                'status' => $index,
                'requester_name_snapshot' => $student->name,
                'requester_role_snapshot' => 'student',
                'department_snapshot' => $student->department?->name ?? '',
            ]);

            $this->actingAs($student)->getJson(route('requests.availability.month', [
                'month' => $day->format('Y-m'),
                'date' => $day->toDateString(),
                'mode' => 'start',
                'kind' => 'Facility',
                'facility_resource_id' => $facility->id,
            ]))->assertOk()->assertJsonFragment([
                'date' => $day->toDateString(),
                'available' => $available,
            ]);
        }
    }

    public function test_equipment_date_choices_change_with_requested_quantity(): void
    {
        $student = $this->user('student');
        $equipment = $this->resource($student, 'Equipment', 'P6B-DATE-EQ', 10);
        $day = CarbonImmutable::now(config('reservations.timezone'))->addDays(10)->startOfDay();
        ResourceUnavailability::create([
            'resource_id' => $equipment->id, 'quantity' => 8,
            'starts_at' => $day->setTime(7, 0), 'ends_at' => $day->setTime(17, 0),
            'reason' => 'Test period', 'created_by' => $student->id, 'active' => true,
        ]);
        $query = ['month' => $day->format('Y-m'), 'mode' => 'start', 'kind' => 'Equipment'];
        $this->actingAs($student)->getJson(route('requests.availability.month', $query + ['items' => [$equipment->id => 3]]))
            ->assertOk()->assertJsonFragment(['date' => $day->toDateString(), 'available' => false]);
        $this->actingAs($student)->getJson(route('requests.availability.month', $query + ['items' => [$equipment->id => 2]]))
            ->assertOk()->assertJsonFragment(['date' => $day->toDateString(), 'available' => true]);
    }

    public function test_equipment_date_choices_include_blocking_request_allocations(): void
    {
        $student = $this->user('student');
        $equipment = $this->resource($student, 'Equipment', 'P6B-RESERVED-EQ', 10);
        $day = CarbonImmutable::now(config('reservations.timezone'))->addDays(12)->startOfDay();
        $request = SpaceRequest::create([
            'public_reference' => 'P6B-RESERVED-EQ', 'type' => 'Equipment', 'requester_id' => $student->id,
            'department_id' => $student->department_id, 'title' => 'Blocking equipment request',
            'starts_at' => $day->setTime(7, 0), 'ends_at' => $day->setTime(17, 0),
            'applied_on' => now()->toDateString(), 'status' => 'Approved',
            'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student',
            'department_snapshot' => $student->department?->name ?? '',
        ]);
        $request->items()->create(['resource_id' => $equipment->id, 'requested_quantity' => 8]);
        $query = ['month' => $day->format('Y-m'), 'mode' => 'start', 'kind' => 'Equipment'];
        $this->actingAs($student)->getJson(route('requests.availability.month', $query + ['items' => [$equipment->id => 3]]))
            ->assertOk()->assertJsonFragment(['date' => $day->toDateString(), 'available' => false]);
        $this->actingAs($student)->getJson(route('requests.availability.month', $query + ['items' => [$equipment->id => 2]]))
            ->assertOk()->assertJsonFragment(['date' => $day->toDateString(), 'available' => true]);
    }

    public function test_monthly_weekly_and_daily_calendar_show_real_blocks_and_unavailability(): void
    {
        $student = $this->user('student');
        $role = Role::where('code', 'comlab')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $role->id, 'office_id' => Office::where('manager_role_id', $role->id)->firstOrFail()->id]);
        $facility = $this->resource($manager, 'Facility', 'P6B-VIEWS', 1, $manager->office_id);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(9)->setTime(9, 0);
        ScheduleBlock::create(['resource_id' => $facility->id, 'kind' => 'Institutional Priority', 'starts_at' => $start, 'ends_at' => $start->setTime(10, 0), 'title' => 'Real campus booking', 'reason' => 'Calendar fixture', 'created_by' => $manager->id, 'active' => true]);
        ResourceUnavailability::create(['resource_id' => $facility->id, 'quantity' => 1, 'starts_at' => $start->addDay(), 'ends_at' => $start->addDay()->setTime(11, 0), 'reason' => 'Facility maintenance', 'created_by' => $manager->id, 'active' => true]);

        $date = $start->format('Y-m-d');
        $monthly = $this->actingAs($student)->get(route('calendar', ['view' => 'monthly', 'date' => $date, 'resource_id' => $facility->id]))->assertOk();
        $monthly->assertSee('Monthly')->assertSee('Weekly')->assertSee('Daily')->assertSee('Real campus booking')->assertSee('Facility unavailable')->assertSee('name="resource_id"', false);
        $weekly = $this->actingAs($student)->get(route('calendar', ['view' => 'weekly', 'date' => $date, 'resource_id' => $facility->id]))->assertOk();
        $weekly->assertSee('Real campus booking')->assertSee('9:00 AM')->assertSee('view=weekly', false);
        $daily = $this->actingAs($student)->get(route('calendar', ['view' => 'daily', 'date' => $date, 'resource_id' => $facility->id]))->assertOk();
        $daily->assertSee('Real campus booking')->assertSee('10:00 AM')->assertDontSee('Facility maintenance');
        $nextDay = $start->addDay()->format('Y-m-d');
        $this->actingAs($student)->get(route('calendar', ['view' => 'daily', 'date' => $nextDay, 'resource_id' => $facility->id]))
            ->assertOk()->assertSee('Facility unavailable')->assertDontSee('Facility maintenance');
    }

    public function test_manager_schedule_modes_are_role_gated_and_office_scoped(): void
    {
        $comlab = $this->manager('comlab');
        $isso = $this->manager('isso');
        $properties = $this->manager('properties_personnel');
        foreach (['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'] as $roleCode) {
            $manager = $this->manager($roleCode);
            $this->assertTrue(RoleNavigation::allows($manager, 'schedule'), $roleCode);
            $this->assertTrue(RoleNavigation::allows($manager, 'equipment-management'), $roleCode);
            $this->assertFalse(RoleNavigation::allows($manager, 'calendar'), $roleCode);
            $this->actingAs($manager)->get(route('schedule', ['mode' => 'Equipment']))->assertOk();
        }
        $facility = $this->resource($comlab, 'Facility', 'P6B-SCHEDULE-FAC', 1, $comlab->office_id);
        $equipment = $this->resource($comlab, 'Equipment', 'P6B-SCHEDULE-EQP', 5, $comlab->office_id);
        $foreignEquipment = $this->resource($isso, 'Equipment', 'P6B-SCHEDULE-FOREIGN-EQP', 5, $isso->office_id);
        $startsAt = CarbonImmutable::now(config('app.timezone'))->addDays(12)->setTime(10, 0);
        $endsAt = $startsAt->addHour();
        $requester = $this->user('student');
        $requestData = [
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'applied_on' => now()->toDateString(),
            'status' => 'Approved',
            'workflow_status' => 'Booked',
            'lifecycle_status' => 'Ongoing',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'adviser',
            'department_snapshot' => $requester->department?->name ?? '',
        ];

        $equipmentRequest = SpaceRequest::create($requestData + [
            'public_reference' => 'P6B-SCHEDULE-EQP-REQUEST',
            'type' => 'Equipment',
            'title' => 'Owned equipment request',
        ]);
        $equipmentRequest->items()->create([
            'resource_id' => $equipment->id,
            'requested_quantity' => 2,
        ]);

        $foreignRequest = SpaceRequest::create($requestData + [
            'public_reference' => 'P6B-SCHEDULE-FOREIGN-REQUEST',
            'type' => 'Equipment',
            'title' => 'Foreign office equipment request',
        ]);
        $foreignRequest->items()->create(['resource_id' => $foreignEquipment->id, 'requested_quantity' => 1]);

        $date = $startsAt->format('Y-m-d');
        $this->actingAs($comlab)->get(route('schedule', ['mode' => 'Equipment', 'view' => 'daily', 'date' => $date]))
            ->assertOk()
            ->assertSee('Owned equipment request')
            ->assertSee($equipment->name)
            ->assertDontSee('Foreign office equipment request')
            ->assertDontSee($foreignEquipment->name);

        $this->actingAs($comlab)->get(route('schedule', ['mode' => 'Facility', 'view' => 'daily', 'date' => $date]))
            ->assertOk()->assertSee($facility->name);
        $this->actingAs($comlab)->get(route('schedule', ['mode' => 'Equipment', 'resource_id' => $foreignEquipment->id]))
            ->assertNotFound();
        $this->actingAs($comlab)->get(route('schedule', ['mode' => 'Service']))->assertForbidden();
        $this->actingAs($properties)->get(route('schedule', ['mode' => 'Facility']))->assertForbidden();
        $this->actingAs($this->user('student'))->get(route('calendar', ['mode' => 'Equipment']))->assertForbidden();
        $this->actingAs($this->user('vpa'))->get(route('calendar', ['mode' => 'Equipment']))->assertForbidden();
        $this->actingAs($comlab)->get(route('calendar'))->assertNotFound();
        $misassignedManager = User::factory()->create([
            'role_id' => $properties->role_id,
            'office_id' => $comlab->office_id,
            'department_id' => null,
        ]);
        $this->assertFalse(RoleNavigation::allows($misassignedManager, 'schedule'));
        $this->actingAs($misassignedManager)->get(route('schedule'))->assertForbidden();

        $inactiveOffice = Office::create([
            'name' => 'Inactive Schedule Office',
            'code' => 'INACTIVE-SCHEDULE-'.uniqid(),
            'manager_role_id' => $properties->role_id,
            'active' => false,
        ]);
        $inactiveManager = User::factory()->create([
            'role_id' => $properties->role_id,
            'office_id' => $inactiveOffice->id,
            'department_id' => null,
        ]);
        $this->assertFalse(RoleNavigation::allows($inactiveManager, 'schedule'));
        $this->actingAs($inactiveManager)->get(route('schedule'))->assertForbidden();
    }

    public function test_lights_sounds_can_view_owned_service_events_and_other_roles_are_denied(): void
    {
        $lightsSounds = $this->manager('isso_lights_sounds');
        $service = $this->resource($lightsSounds, 'Service', 'P6B-OWNED-SERVICE', 1, $lightsSounds->office_id);
        $otherManager = $this->manager('isso');
        $foreignService = $this->resource($otherManager, 'Service', 'P6B-FOREIGN-SERVICE', 1, $otherManager->office_id);
        $requester = $this->user('adviser');
        $startsAt = CarbonImmutable::now(config('app.timezone'))->addDays(12)->setTime(10, 0);
        SpaceRequest::create([
            'public_reference' => 'P6B-OWNED-SERVICE-REQUEST',
            'type' => 'Service',
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'service_resource_id' => $service->id,
            'title' => 'Approved technical service detail',
            'purpose' => 'Protected service purpose',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHour(),
            'applied_on' => now()->toDateString(),
            'status' => 'Pending Approval',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'adviser',
            'department_snapshot' => $requester->department?->name ?? '',
        ]);
        SpaceRequest::create([
            'public_reference' => 'P6B-FOREIGN-SERVICE-REQUEST',
            'type' => 'Service',
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'service_resource_id' => $foreignService->id,
            'title' => 'Foreign technical service detail',
            'purpose' => 'Must stay office scoped',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHour(),
            'applied_on' => now()->toDateString(),
            'status' => 'Pending Approval',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'adviser',
            'department_snapshot' => $requester->department?->name ?? '',
        ]);

        $this->actingAs($lightsSounds)->get(route('schedule', [
            'mode' => 'Service',
            'view' => 'daily',
            'date' => $startsAt->format('Y-m-d'),
        ]))->assertOk()
            ->assertSee('Approved technical service detail')
            ->assertSee('Protected service purpose')
            ->assertSee($service->name)
            ->assertDontSee('Foreign technical service detail')
            ->assertDontSee($foreignService->name);

        $this->actingAs($this->manager('properties_personnel'))->get(route('schedule', ['mode' => 'Service']))->assertForbidden();
        $this->actingAs($this->manager('comlab'))->get(route('schedule', ['mode' => 'Service']))->assertForbidden();
        $this->actingAs($this->user('student'))->get(route('calendar', ['mode' => 'Service']))->assertForbidden();
        $this->actingAs($this->user('system_administrator'))->get(route('calendar', ['mode' => 'Service']))->assertForbidden();
    }

    public function test_calendar_redacts_unrelated_details_and_reveals_requester_and_authorized_roles(): void
    {
        $owner = $this->manager('comlab');
        $facility = $this->resource($owner, 'Facility', 'P6B-DETAILS-FACILITY', 1, $owner->office_id);
        $requester = $this->user('student');
        $startsAt = CarbonImmutable::now(config('app.timezone'))->addDays(12)->setTime(10, 0);
        $facilityRequest = SpaceRequest::create([
            'public_reference' => 'P6B-DETAILS-REQUEST',
            'type' => 'Facility',
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'facility_resource_id' => $facility->id,
            'title' => 'Protected facility activity',
            'purpose' => 'Protected facility purpose',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHour(),
            'applied_on' => now()->toDateString(),
            'status' => 'Submitted',
            'hide_event_details' => true,
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $requester->department?->name ?? '',
        ]);
        $equipment = $this->resource($owner, 'Equipment', 'P6B-DETAILS-EQUIPMENT', 4, $owner->office_id);
        $otherManager = $this->manager('isso');
        $otherEquipment = $this->resource($otherManager, 'Equipment', 'P6B-OTHER-DETAILS-EQUIPMENT', 4, $otherManager->office_id);
        $linkedRequest = SpaceRequest::create([
            'public_reference' => 'P6B-DETAILS-LINKED',
            'type' => 'Equipment',
            'parent_request_id' => $facilityRequest->id,
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'title' => 'Linked equipment request',
            'applied_on' => now()->toDateString(),
            'status' => 'Submitted',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $requester->department?->name ?? '',
        ]);
        RequestItem::create([
            'request_id' => $linkedRequest->id,
            'resource_id' => $equipment->id,
            'requested_quantity' => 2,
        ]);
        RequestItem::create([
            'request_id' => $linkedRequest->id,
            'resource_id' => $otherEquipment->id,
            'requested_quantity' => 1,
        ]);
        $date = $startsAt->format('Y-m-d');
        $calendar = fn (User $user) => $this->actingAs($user)->get(route('calendar', ['view' => 'daily', 'date' => $date]));

        $calendar($this->user('student'))->assertOk()
            ->assertSee('Reserved campus activity')
            ->assertSee('Reserved')
            ->assertDontSee('Submitted')
            ->assertDontSee('Pending Approval')
            ->assertDontSee('Protected facility activity')
            ->assertDontSee('Protected facility purpose')
            ->assertDontSee('P6B-DETAILS-EQUIPMENT')
            ->assertDontSee('P6B-OTHER-DETAILS-EQUIPMENT');
        $calendar($requester)->assertOk()
            ->assertSee('Protected facility activity')
            ->assertSee('Protected facility purpose')
            ->assertSee('P6B-DETAILS-EQUIPMENT (Qty: 2)')
            ->assertSee('P6B-OTHER-DETAILS-EQUIPMENT (Qty: 1)');
        $otherDepartment = Department::query()->where('id', '!=', $requester->department_id)->firstOrFail();
        foreach (['adviser', 'dean'] as $roleCode) {
            $role = Role::where('code', $roleCode)->firstOrFail();
            $unrelatedReviewer = User::factory()->create([
                'role_id' => $role->id,
                'department_id' => $otherDepartment->id,
            ]);
            $calendar($unrelatedReviewer)->assertOk()
                ->assertSee('Reserved campus activity')
                ->assertDontSee('Protected facility activity')
                ->assertDontSee('Protected facility purpose')
                ->assertDontSee('P6B-DETAILS-EQUIPMENT')
                ->assertDontSee('P6B-OTHER-DETAILS-EQUIPMENT');
        }
        foreach (['adviser', 'dean', 'vpa', 'system_administrator'] as $roleCode) {
            $calendar($this->user($roleCode))->assertOk()
                ->assertSee('Protected facility activity')
                ->assertSee('Protected facility purpose')
                ->assertSee('P6B-DETAILS-EQUIPMENT (Qty: 2)')
                ->assertSee('P6B-OTHER-DETAILS-EQUIPMENT (Qty: 1)');
        }
        $administrator = $this->user('system_administrator');
        $calendar($administrator)->assertOk()
            ->assertDontSee($requester->name);
        $this->actingAs($owner)->get(route('schedule', ['view' => 'daily', 'date' => $date]))
            ->assertOk()->assertSee('Protected facility activity')->assertSee('Protected facility purpose')
            ->assertSee('P6B-DETAILS-EQUIPMENT (Qty: 2)')
            ->assertDontSee('P6B-OTHER-DETAILS-EQUIPMENT');
    }

    public function test_calendar_generic_status_does_not_call_nonblocking_completed_requests_reserved(): void
    {
        $owner = $this->manager('comlab');
        $facility = $this->resource($owner, 'Facility', 'P6B-CALENDAR-COMPLETED-FACILITY', 1, $owner->office_id);
        $requester = $this->user('student');
        $startsAt = CarbonImmutable::now(config('app.timezone'))->subDays(3)->setTime(10, 0);
        SpaceRequest::create([
            'public_reference' => 'P6B-CALENDAR-COMPLETED',
            'type' => 'Facility',
            'requester_id' => $requester->id,
            'department_id' => $requester->department_id,
            'facility_resource_id' => $facility->id,
            'title' => 'Completed private activity',
            'purpose' => 'Completed private purpose',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHour(),
            'applied_on' => now()->toDateString(),
            'status' => 'Completed',
            'workflow_status' => 'Completed',
            'lifecycle_status' => 'Completed/Successful',
            'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $requester->department?->name ?? '',
        ]);

        $viewer = $this->user('adviser');
        $viewer->forceFill(['department_id' => Department::whereKeyNot($requester->department_id)->value('id')])->save();

        $this->actingAs($viewer)
            ->get(route('calendar', ['view' => 'daily', 'date' => $startsAt->format('Y-m-d')]))
            ->assertOk()
            ->assertDontSee('Completed private activity')
            ->assertDontSee('Completed private purpose')
            ->assertDontSee('Completed/Successful')
            ->assertDontSee('Unavailable schedule');
    }

    public function test_calendar_status_visibility_and_temporary_confirmed_filters_match_the_source(): void
    {
        $student = $this->user('student');
        $facility = $this->resource($student, 'Facility', 'P6B-STATUS-FACILITY', 1);
        $startsAt = CarbonImmutable::now(config('app.timezone'))->addDays(12)->setTime(10, 0);
        $visibleStatuses = ['Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Approved', 'Completed'];
        $hiddenStatuses = [
            'Draft', 'Returned for Revision', 'Rejected', 'Appeal Pending',
            'Cancelled', 'Revoked', 'Expired',
        ];
        foreach (array_merge($visibleStatuses, $hiddenStatuses) as $status) {
            SpaceRequest::create([
                'public_reference' => 'P6B-STATUS-'.str_replace(' ', '-', $status),
                'type' => 'Facility',
                'requester_id' => $student->id,
                'department_id' => $student->department_id,
                'facility_resource_id' => $facility->id,
                'title' => 'Calendar status '.$status,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->addHour(),
                'applied_on' => now()->toDateString(),
                'status' => $status,
                'requester_name_snapshot' => $student->name,
                'requester_role_snapshot' => 'student',
                'department_snapshot' => $student->department?->name ?? '',
            ]);
        }

        $baseQuery = ['view' => 'daily', 'date' => $startsAt->format('Y-m-d')];
        $allStates = $this->actingAs($student)->get(route('calendar', $baseQuery + ['status_filter' => 'All schedule states']))->assertOk();
        foreach ($visibleStatuses as $status) {
            $allStates->assertSee('Calendar status '.$status);
        }
        foreach ($hiddenStatuses as $status) {
            $allStates->assertDontSee('Calendar status '.$status);
        }

        $temporary = $this->actingAs($student)->get(route('calendar', $baseQuery + ['status_filter' => 'Temporary reservation']))->assertOk();
        $temporary->assertSee('Calendar status Submitted')->assertSee('Calendar status Pending Approval')
            ->assertDontSee('Calendar status Approved')->assertDontSee('Calendar status Completed');

        $confirmed = $this->actingAs($student)->get(route('calendar', $baseQuery + ['status_filter' => 'Confirmed']))->assertOk();
        $confirmed->assertSee('Calendar status Approved')->assertDontSee('Calendar status Submitted')
            ->assertDontSee('Calendar status Pending Approval')->assertDontSee('Calendar status Completed');
    }

    private function user(string $roleCode): User
    {
        $role = Role::where('code', $roleCode)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id, 'department_id' => Department::first()->id]);
    }

    private function manager(string $roleCode): User
    {
        $role = Role::where('code', $roleCode)->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->where('active', true)->firstOrFail();

        return User::factory()->create(['role_id' => $role->id, 'office_id' => $office->id, 'department_id' => null]);
    }

    private function resource(User $owner, string $kind, string $code, int $total, ?int $officeId = null): Resource
    {
        return Resource::forceCreate(['office_id' => $officeId ?? Office::where('active', true)->firstOrFail()->id, 'kind' => $kind, 'name' => $code, 'code' => $code, 'capacity' => $kind === 'Facility' ? 30 : null, 'total_quantity' => $kind === 'Facility' ? 1 : $total, 'unavailable_quantity' => 0, 'active' => true]);
    }
}
