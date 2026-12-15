<?php

namespace Tests\Feature;

use App\Http\Requests\SaveFacilityDraftRequest;
use App\Http\Requests\SaveReservationDraftRequest;
use App\Http\Requests\SaveServiceDraftRequest;
use App\Models\Department;
use App\Models\EquipmentMovement;
use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\AvailabilityMonthService;
use App\Services\AvailabilityService;
use App\Services\RequestWorkflowService;
use App\Services\ResourceManagementService;
use App\Support\RoleNavigation;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase6CSubmissionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_standalone_equipment_submission_activates_one_hold_and_route(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->payload($equipment);
        $response = $this->actingAs($student)->post(route('requests.equipment.store'), $payload);
        $response->assertRedirect();
        $record = SpaceRequest::where('requester_id', $student->id)->where('title', 'Equipment request')->whereNull('parent_request_id')->firstOrFail();
        $this->assertSame('Pending Approval', $record->status);
        $this->assertSame('Class activity', $record->purpose);
        $this->assertSame(1, $record->items()->count());
        $this->assertSame(1, $record->events()->where('event_type', 'request.submitted')->count());
        $this->assertSame('parallel', $record->events()->first()->details['route'][0]['mode']);
        $this->assertDatabaseCount('request_approvals', 0);
        $this->assertDatabaseCount('equipment_movements', 0);
        $this->assertSame(5, $equipment->fresh()->total_quantity);
        $this->actingAs($student)->get(route('requests.show', $record))->assertOk()->assertSee('Pending Approval');
    }

    public function test_identical_retry_returns_existing_submission(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->payload($equipment);
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertRedirect();
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertRedirect();
        $this->assertDatabaseCount('requests', 1);
        $this->assertDatabaseCount('request_items', 1);
        $this->assertDatabaseCount('request_events', 3);
        $this->assertDatabaseCount('idempotency_keys', 1);
    }

    public function test_incomplete_submission_does_not_create_a_hold(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $this->actingAs($student)->post(route('requests.equipment.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(), 'title' => 'Incomplete',
            'items' => [$equipment->id => 2],
        ])->assertSessionHasErrors(['purpose', 'starts_at', 'ends_at']);
        $this->assertDatabaseCount('requests', 0);
        $this->assertDatabaseCount('idempotency_keys', 0);
    }

    public function test_equipment_drafts_can_be_saved_with_or_without_a_purpose(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $this->actingAs($student)->get(route('requests.equipment.create'))
            ->assertOk()->assertSee('name="purpose"', false)->assertSee('Objective / purpose');

        $standaloneWithoutPurpose = $this->payload($equipment);
        $standaloneWithoutPurpose['intent'] = 'draft';
        $standaloneWithoutPurpose['title'] = 'Standalone draft without purpose';
        unset($standaloneWithoutPurpose['purpose']);
        $this->actingAs($student)->post(route('requests.equipment.store'), $standaloneWithoutPurpose)->assertRedirect();
        $standaloneDraft = SpaceRequest::where('title', 'Standalone draft without purpose')->firstOrFail();
        $this->assertSame('Draft', $standaloneDraft->status);
        $this->assertNull($standaloneDraft->purpose);

        $standaloneWithPurpose = $this->payload($equipment);
        $standaloneWithPurpose['intent'] = 'draft';
        $standaloneWithPurpose['title'] = 'Standalone draft with purpose';
        $standaloneWithPurpose['purpose'] = 'Equipment for the student orientation';
        $this->actingAs($student)->post(route('requests.equipment.store'), $standaloneWithPurpose)->assertRedirect();
        $this->assertSame('Equipment for the student orientation',
            SpaceRequest::where('title', 'Standalone draft with purpose')->firstOrFail()->purpose);

        $withoutPurpose = $this->reservationEquipmentPayload($equipment);
        $withoutPurpose['intent'] = 'draft';
        unset($withoutPurpose['purpose']);
        $this->actingAs($student)->post(route('requests.reservations.store'), $withoutPurpose)->assertRedirect();
        $draftWithoutPurpose = SpaceRequest::where('requester_id', $student->id)->latest('id')->firstOrFail();
        $this->assertSame('Draft', $draftWithoutPurpose->status);
        $this->assertNull($draftWithoutPurpose->purpose);

        $withPurpose = $this->reservationEquipmentPayload($equipment);
        $withPurpose['intent'] = 'draft';
        $withPurpose['purpose'] = 'Equipment for the student orientation';
        $this->actingAs($student)->post(route('requests.reservations.store'), $withPurpose)->assertRedirect();
        $draftWithPurpose = SpaceRequest::where('requester_id', $student->id)->latest('id')->firstOrFail();
        $this->assertSame('Equipment for the student orientation', $draftWithPurpose->purpose);
    }

    public function test_activity_location_is_not_editable_and_legacy_draft_location_is_preserved(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->reservationEquipmentPayload($equipment);
        $payload['intent'] = 'draft';
        $payload['title'] = 'Location-free request draft';
        $payload['location'] = 'Untrusted new location';

        $this->actingAs($student)->post(route('requests.reservations.store'), $payload)->assertRedirect();
        $draft = SpaceRequest::where('requester_id', $student->id)->where('title', 'Location-free request draft')->firstOrFail();
        $this->assertNull($draft->location, 'New requests must not persist a removed form field.');
        $draft->forceFill(['location' => 'Legacy activity room'])->save();
        $update = $this->reservationEquipmentPayload($equipment);
        $update['intent'] = 'draft';
        $update['title'] = 'Updated request draft';
        $update['optimistic_version'] = $draft->optimistic_version;
        unset($update['location']);

        $this->actingAs($student)->patch(route('requests.update', $draft), $update)->assertRedirect();
        $this->assertSame('Legacy activity room', $draft->fresh()->location);
        $this->get(route('requests.edit', $draft->fresh()))
            ->assertOk()
            ->assertDontSee('name="location"', false);
        $this->get(route('requests.show', $draft->fresh()))
            ->assertOk()
            ->assertSee('Legacy activity room');

        // A revision reuses the same draft persistence path before resubmission.
        $draft->forceFill(['status' => 'Pending Approval'])->save();
        $revision = $this->reservationEquipmentPayload($equipment);
        $revision['intent'] = 'submit';
        $revision['title'] = 'Revised request without location';
        $revision['submission_key'] = (string) Str::uuid();
        $revision['optimistic_version'] = $draft->fresh()->optimistic_version;

        $this->actingAs($student)->patch(route('requests.update', $draft), $revision)->assertRedirect();
        $this->assertSame('Legacy activity room', $draft->fresh()->location);
    }

    public function test_all_reservation_types_render_and_save_without_activity_location(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $facility = Resource::forceCreate([
            'office_id' => $equipment->office_id,
            'kind' => 'Facility',
            'name' => 'Location-free reservation facility',
            'code' => 'P6C-LOCATION-FAC-'.Str::random(8),
            'capacity' => 20,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
            'active' => true,
        ]);

        $this->actingAs($student)->get(route('requests.reservations.create'))
            ->assertOk()
            ->assertSee('Facility Only')
            ->assertSee('Equipment Only')
            ->assertSee('Facility with Equipment')
            ->assertDontSee('name="location"', false);

        $facilityOnly = $this->reservationEquipmentPayload($equipment);
        unset($facilityOnly['items']);
        $facilityOnly['intent'] = 'draft';
        $facilityOnly['request_type'] = 'facility_only';
        $facilityOnly['facility_resource_ids'] = [$facility->id];
        $facilityOnly['classification'] = 'Academic';

        $equipmentOnly = $this->reservationEquipmentPayload($equipment);
        $equipmentOnly['intent'] = 'draft';

        $facilityWithEquipment = $this->reservationEquipmentPayload($equipment);
        $facilityWithEquipment['intent'] = 'draft';
        $facilityWithEquipment['request_type'] = 'both';
        $facilityWithEquipment['facility_resource_ids'] = [$facility->id];
        $facilityWithEquipment['classification'] = 'Academic';

        foreach ([$facilityOnly, $equipmentOnly, $facilityWithEquipment] as $index => $payload) {
            $submitProbe = $payload;
            $submitProbe['intent'] = 'submit';
            $submitProbe['title'] = '';
            $submitProbe['submission_key'] = (string) Str::uuid();
            $response = $this->actingAs($student)->post(route('requests.reservations.store'), $submitProbe);
            $response->assertSessionHasErrors('title');
            $this->assertFalse(session('errors')->has('location'), 'The removed activity-location field must not block any reservation type.');

            $payload['title'] = 'Location-free request type '.$index;
            $this->actingAs($student)->post(route('requests.reservations.store'), $payload)->assertRedirect();
            $saved = SpaceRequest::where('requester_id', $student->id)
                ->where('title', $payload['title'])->firstOrFail();
            $this->assertNull($saved->location);
        }
    }

    public function test_equipment_submission_without_purpose_does_not_change_an_existing_draft(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $draftPayload = $this->reservationEquipmentPayload($equipment);
        $draftPayload['intent'] = 'draft';
        $draftPayload['title'] = 'Saved equipment request';
        $draftPayload['purpose'] = 'The saved purpose';
        $this->actingAs($student)->post(route('requests.reservations.store'), $draftPayload)->assertRedirect();
        $draft = SpaceRequest::where('requester_id', $student->id)->firstOrFail();

        $submitPayload = $this->reservationEquipmentPayload($equipment);
        unset($submitPayload['purpose']);
        $submitPayload['title'] = 'Changed title must not persist';
        $submitPayload['optimistic_version'] = $draft->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $draft), $submitPayload)
            ->assertSessionHasErrors('purpose')
            ->assertSessionHasOldInput('title', 'Changed title must not persist');

        $this->assertSame('Draft', $draft->fresh()->status);
        $this->assertSame('Saved equipment request', $draft->fresh()->title);
        $this->assertSame('The saved purpose', $draft->fresh()->purpose);
        $this->assertSame((int) $draft->optimistic_version, (int) $draft->fresh()->optimistic_version);

        $invalidOtherField = $this->reservationEquipmentPayload($equipment);
        $invalidOtherField['title'] = '';
        $invalidOtherField['purpose'] = 'Entered purpose should remain visible';
        $invalidOtherField['optimistic_version'] = $draft->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $draft), $invalidOtherField)
            ->assertSessionHasErrors('title')
            ->assertSessionHasOldInput('purpose', 'Entered purpose should remain visible');
        $this->get(route('requests.equipment.create'))->assertOk()->assertSee('Entered purpose should remain visible');
    }

    public function test_standalone_equipment_patch_submission_requires_purpose_without_changing_draft(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $draftPayload = $this->payload($equipment);
        $draftPayload['intent'] = 'draft';
        $draftPayload['title'] = 'Standalone saved draft';
        $this->actingAs($student)->post(route('requests.equipment.store'), $draftPayload)->assertRedirect();
        $draft = SpaceRequest::where('title', 'Standalone saved draft')->firstOrFail();

        $submitPayload = $this->payload($equipment);
        unset($submitPayload['purpose']);
        $submitPayload['title'] = 'Standalone changed title';
        $submitPayload['optimistic_version'] = $draft->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $draft), $submitPayload)
            ->assertSessionHasErrors('purpose')
            ->assertSessionHasOldInput('title', 'Standalone changed title');

        $this->assertSame('Draft', $draft->fresh()->status);
        $this->assertSame('Standalone saved draft', $draft->fresh()->title);
        $this->assertSame('Class activity', $draft->fresh()->purpose);
        $this->assertSame((int) $draft->optimistic_version, (int) $draft->fresh()->optimistic_version);
    }

    public function test_facility_only_and_service_submissions_do_not_gain_equipment_purpose_requirement(): void
    {
        $facilityRules = (new SaveFacilityDraftRequest)->rules();
        $serviceRules = (new SaveServiceDraftRequest)->rules();
        $reservationRules = SaveReservationDraftRequest::rulesFor(
            Request::create('/', 'POST', [
                'reservation_form' => '1', 'intent' => 'submit', 'request_type' => 'facility_only',
            ]),
        );

        $this->assertFalse(Validator::make(['intent' => 'submit'], $facilityRules)->fails());
        $this->assertFalse(Validator::make(['intent' => 'submit'], $serviceRules)->fails());
        $this->assertFalse(Validator::make([
            'reservation_form' => '1', 'intent' => 'submit', 'request_type' => 'facility_only',
        ], $reservationRules)->fails());
    }

    public function test_invalid_submission_intent_is_rejected_without_overwriting_an_equipment_draft(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $draftPayload = $this->payload($equipment);
        $draftPayload['intent'] = 'draft';
        $draftPayload['title'] = 'Existing equipment draft';
        $this->actingAs($student)->post(route('requests.equipment.store'), $draftPayload)->assertRedirect();
        $draft = SpaceRequest::where('title', 'Existing equipment draft')->firstOrFail();

        $invalidPayload = $this->payload($equipment);
        $invalidPayload['intent'] = 'approve';
        $invalidPayload['title'] = 'Must not overwrite draft';
        $invalidPayload['optimistic_version'] = $draft->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $draft), $invalidPayload)
            ->assertSessionHasErrors('intent');

        $this->assertSame('Existing equipment draft', $draft->fresh()->title);
        $this->assertSame('Draft', $draft->fresh()->status);
    }

    public function test_requester_roles_can_access_service_request_forms_and_preserve_dean_request_access(): void
    {
        $department = Department::firstOrFail();

        foreach (['student', 'adviser', 'dean'] as $roleCode) {
            $requester = User::factory()->create([
                'role_id' => Role::where('code', $roleCode)->firstOrFail()->id,
                'department_id' => $department->id,
            ]);

            $this->actingAs($requester)->get(route('requests.services.create'))
                ->assertOk()->assertSee('Technical service')->assertDontSee('name="location"', false);
            $this->assertTrue(RoleNavigation::allows($requester, 'reservation-request'));
            $this->assertFalse(RoleNavigation::allows($requester, 'facility-request'));
            $this->assertFalse(RoleNavigation::allows($requester, 'equipment-request'));
            $this->assertFalse(RoleNavigation::allows($requester, 'service-request'));
            $this->assertTrue(RoleNavigation::allows($requester, 'my-requests'));

            $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
            $this->post(route('requests.services.store'), [
                'intent' => 'draft',
                'title' => ucfirst($roleCode).' service draft',
                'purpose' => 'Technical service draft test',
                'starts_at' => $start->format('Y-m-d\TH:i'),
                'ends_at' => $start->addHour()->format('Y-m-d\TH:i'),
            ])->assertRedirect();

            $draft = SpaceRequest::query()->where('requester_id', $requester->id)
                ->where('type', 'Service')->firstOrFail();
            $this->assertSame('Draft', $draft->status);
        }

        $this->actingAs(User::factory()->create([
            'role_id' => Role::where('code', 'comlab')->firstOrFail()->id,
            'office_id' => Office::where('code', 'COMLAB')->firstOrFail()->id,
            'department_id' => null,
        ]))->get(route('requests.services.create'))->assertForbidden();
        $this->post(route('requests.services.store'), [
            'intent' => 'draft',
            'title' => 'Unauthorized Service draft',
        ])->assertForbidden();
    }

    public function test_service_selection_is_lights_sounds_owned_for_drafts_edits_and_submissions(): void
    {
        [$student] = $this->equipmentFixture();
        $lightsSoundsOffice = Office::where('code', 'LIGHTS_SOUNDS')->firstOrFail();
        User::factory()->create([
            'role_id' => Role::where('code', 'isso_lights_sounds')->firstOrFail()->id,
            'office_id' => $lightsSoundsOffice->id,
            'department_id' => null,
        ]);
        $validService = Resource::forceCreate([
            'office_id' => $lightsSoundsOffice->id,
            'kind' => 'Service',
            'name' => 'Active Lights and Sounds service',
            'code' => 'P6C-LS-'.Str::random(8),
            'active' => true,
        ]);
        $foreignService = Resource::forceCreate([
            'office_id' => Office::where('code', 'COMLAB')->firstOrFail()->id,
            'kind' => 'Service',
            'name' => 'Foreign office service',
            'code' => 'P6C-FOREIGN-'.Str::random(8),
            'active' => true,
        ]);
        $inactiveService = Resource::forceCreate([
            'office_id' => $lightsSoundsOffice->id,
            'kind' => 'Service',
            'name' => 'Inactive Lights and Sounds service',
            'code' => 'P6C-INACTIVE-'.Str::random(8),
            'active' => false,
        ]);
        $this->actingAs($student)->get(route('requests.services.create'))
            ->assertOk()
            ->assertSee('value="'.$validService->id.'"', false)
            ->assertDontSee('value="'.$foreignService->id.'"', false)
            ->assertDontSee('value="'.$inactiveService->id.'"', false);

        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(10, 0);
        $draftPayload = [
            'intent' => 'draft',
            'title' => 'Owned Service draft',
            'service_resource_id' => $validService->id,
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHour()->format('Y-m-d\TH:i'),
        ];
        $this->actingAs($student)->post(route('requests.services.store'), $draftPayload)->assertRedirect();
        $draft = SpaceRequest::where('requester_id', $student->id)->where('title', 'Owned Service draft')->firstOrFail();
        $this->assertSame((int) $validService->id, (int) $draft->service_resource_id);

        foreach ([$foreignService, $inactiveService] as $service) {
            $invalidPayload = array_replace($draftPayload, [
                'title' => 'Rejected Service selection '.$service->id,
                'service_resource_id' => $service->id,
            ]);
            $this->actingAs($student)->post(route('requests.services.store'), $invalidPayload)
                ->assertSessionHasErrors('service_resource_id');
            $this->assertDatabaseMissing('requests', ['title' => $invalidPayload['title']]);
        }

        foreach ([$foreignService, $inactiveService] as $service) {
            $this->actingAs($student)->patch(route('requests.update', $draft), array_replace($draftPayload, [
                'title' => 'Must not replace owned draft',
                'service_resource_id' => $service->id,
                'optimistic_version' => $draft->optimistic_version,
            ]))->assertSessionHasErrors('service_resource_id');
            $this->assertSame('Owned Service draft', $draft->fresh()->title);
            $this->assertSame((int) $validService->id, (int) $draft->fresh()->service_resource_id);

            $submissionPayload = array_replace($draftPayload, [
                'intent' => 'submit',
                'title' => 'Rejected Service submission '.$service->id,
                'submission_key' => (string) Str::uuid(),
                'service_resource_id' => $service->id,
            ]);
            $this->actingAs($student)->post(route('requests.services.store'), $submissionPayload)
                ->assertSessionHasErrors('service_resource_id');
            $this->assertDatabaseMissing('requests', ['title' => $submissionPayload['title']]);
        }
    }

    public function test_service_submission_remains_valid_without_an_equipment_purpose_requirement(): void
    {
        [$student] = $this->equipmentFixture();
        $office = Office::where('code', 'LIGHTS_SOUNDS')->firstOrFail();
        User::factory()->create([
            'role_id' => Role::where('code', 'isso_lights_sounds')->firstOrFail()->id,
            'office_id' => $office->id,
            'department_id' => null,
        ]);
        $service = Resource::forceCreate([
            'office_id' => $office->id,
            'kind' => 'Service',
            'name' => 'Phase 6C technical service',
            'code' => 'P6C-SERVICE-'.Str::random(8),
            'active' => true,
        ]);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(10, 0);

        $this->actingAs($student)->post(route('requests.services.store'), [
            'intent' => 'submit',
            'submission_key' => (string) Str::uuid(),
            'title' => 'Technical service submission',
            'service_resource_id' => $service->id,
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $request = SpaceRequest::query()->where('requester_id', $student->id)
            ->where('type', 'Service')->firstOrFail();
        $this->assertSame('Pending Approval', $request->status);
        $this->assertNull($request->purpose);
        $route = app(RequestWorkflowService::class)->route($request);
        $this->assertSame(['service_office'], collect($route)->pluck('key')->all());
        $this->assertSame([[
            'role' => 'isso_lights_sounds',
            'office_id' => $office->id,
            'office_name' => $office->name,
        ]], $route[0]['reviewers']);
    }

    public function test_past_due_unissued_equipment_holds_remain_reserved_without_becoming_borrowed(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $request = SpaceRequest::create([
            'public_reference' => 'P6C-'.Str::upper(Str::random(12)),
            'type' => 'Equipment',
            'requester_id' => $student->id,
            'department_id' => $student->department_id,
            'title' => 'Past-due equipment request',
            'purpose' => 'Inventory status verification',
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->subDay(),
            'applied_on' => today(),
            'status' => 'Approved',
            'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $student->department?->code ?? '',
            'optimistic_version' => 0,
        ]);
        RequestItem::create([
            'request_id' => $request->id,
            'resource_id' => $equipment->id,
            'requested_quantity' => 2,
            'released_quantity' => 0,
            'returned_quantity' => 0,
            'lost_quantity' => 0,
        ]);
        $inventory = app(ResourceManagementService::class);
        $availability = app(AvailabilityService::class);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $end = $start->addHours(2);

        foreach (['Submitted', 'Pending Approval', 'Approved'] as $status) {
            $request->forceFill(['status' => $status])->save();
            $result = $inventory->inventoryFor($equipment);
            $this->assertSame([0, 2, 3], [
                $result['borrowed'], $result['reserved'], $result['available'],
            ], "{$status} requests must retain past-due unissued holds until resolved.");
            $availabilityResult = $availability->equipment($equipment, $start, $end);
            $this->assertSame(0, $availabilityResult->outstandingBorrowed);
            $this->assertSame(0, $availabilityResult->reservedPeak);
            $this->assertSame(3, $availabilityResult->available);
        }

        foreach (['Draft', 'Awaiting Requester Decision', 'Returned for Revision', 'Rejected',
            'Appeal Pending', 'Cancelled', 'Revoked', 'Expired', 'Completed'] as $status) {
            $request->forceFill(['status' => $status])->save();
            $result = $inventory->inventoryFor($equipment);
            $this->assertSame([0, 0, 5], [
                $result['borrowed'], $result['reserved'], $result['available'],
            ], "{$status} requests must release unissued holds.");
            $this->assertSame(5, $availability->equipment($equipment, $start, $end)->available);
        }
    }

    public function test_past_due_linked_unissued_equipment_is_a_hold_not_a_physical_loan(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $facility = Resource::forceCreate([
            'office_id' => $equipment->office_id,
            'kind' => 'Facility',
            'name' => 'Linked request facility',
            'code' => 'P6C-LINKED-FACILITY-'.Str::random(8),
            'capacity' => 20,
            'total_quantity' => 1,
            'unavailable_quantity' => 0,
            'active' => true,
        ]);
        $parent = SpaceRequest::create([
            'public_reference' => 'P6C-'.Str::upper(Str::random(12)),
            'type' => 'Facility',
            'requester_id' => $student->id,
            'department_id' => $student->department_id,
            'facility_resource_id' => $facility->id,
            'title' => 'Past-due linked facility request',
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->subDay(),
            'applied_on' => today(),
            'status' => 'Approved',
            'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $student->department?->code ?? '',
            'optimistic_version' => 0,
        ]);
        $child = SpaceRequest::create([
            'public_reference' => 'P6C-'.Str::upper(Str::random(12)),
            'type' => 'Equipment',
            'parent_request_id' => $parent->id,
            'requester_id' => $student->id,
            'department_id' => $student->department_id,
            'title' => 'Past-due linked equipment request',
            'starts_at' => $parent->starts_at,
            'ends_at' => $parent->ends_at,
            'applied_on' => today(),
            'status' => 'Approved',
            'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'student',
            'department_snapshot' => $student->department?->code ?? '',
            'optimistic_version' => 0,
        ]);
        RequestItem::create([
            'request_id' => $child->id,
            'resource_id' => $equipment->id,
            'requested_quantity' => 2,
            'released_quantity' => 0,
            'returned_quantity' => 0,
            'lost_quantity' => 0,
        ]);

        $inventory = app(ResourceManagementService::class)->inventoryFor($equipment);
        $this->assertSame([0, 2, 3], [$inventory['borrowed'], $inventory['reserved'], $inventory['available']]);

        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $availability = app(AvailabilityService::class)->equipment($equipment, $start, $start->addHours(2));
        $this->assertSame(0, $availability->outstandingBorrowed);
        $this->assertSame(0, $availability->reservedPeak);
        $this->assertSame(3, $availability->available);
    }

    public function test_past_due_standalone_accountability_releases_only_reconciled_holds_without_erasing_issued_loans(): void
    {
        [$student, $baseEquipment] = $this->equipmentFixture();
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $end = $start->addHours(2);
        $availabilityService = app(AvailabilityService::class);
        $inventoryService = app(ResourceManagementService::class);
        $cases = [
            ['type' => 'return', 'expectedBorrowed' => 0, 'expectedReserved' => 1, 'unavailable' => 0, 'expectedAvailable' => 4],
            ['type' => 'loss', 'expectedBorrowed' => 0, 'expectedReserved' => 1, 'unavailable' => 1, 'expectedAvailable' => 3],
            ['type' => 'never_collected', 'expectedBorrowed' => 0, 'expectedReserved' => 1, 'unavailable' => 0, 'expectedAvailable' => 4],
            ['type' => 'release', 'expectedBorrowed' => 1, 'expectedReserved' => 1, 'unavailable' => 0, 'expectedAvailable' => 3],
        ];

        foreach ($cases as $index => $case) {
            $equipment = $index === 0 ? $baseEquipment : Resource::forceCreate([
                'office_id' => $baseEquipment->office_id,
                'kind' => 'Equipment',
                'name' => 'Past-due accountability fixture '.$index,
                'code' => 'P6C-ACCOUNTABILITY-'.Str::random(8),
                'total_quantity' => 5,
                'unavailable_quantity' => 0,
                'active' => true,
            ]);
            $equipment->forceFill(['unavailable_quantity' => $case['unavailable']])->save();
            $request = SpaceRequest::create([
                'public_reference' => 'P6C-'.Str::upper(Str::random(12)),
                'type' => 'Equipment',
                'requester_id' => $student->id,
                'department_id' => $student->department_id,
                'title' => 'Past-due '.$case['type'].' accountability',
                'purpose' => 'Inventory reconciliation verification',
                'starts_at' => now()->subDays(2),
                'ends_at' => now()->subDay(),
                'applied_on' => today(),
                'status' => 'Approved',
                'requester_name_snapshot' => $student->name,
                'requester_role_snapshot' => 'student',
                'department_snapshot' => $student->department?->code ?? '',
                'optimistic_version' => 0,
            ]);
            $item = RequestItem::create([
                'request_id' => $request->id,
                'resource_id' => $equipment->id,
                'requested_quantity' => 2,
                'released_quantity' => $case['type'] === 'release' ? 1 : 0,
                'returned_quantity' => 0,
                'lost_quantity' => 0,
            ]);
            EquipmentMovement::create([
                'request_item_id' => $item->id,
                'resource_id' => $equipment->id,
                'actor_id' => $student->id,
                'type' => $case['type'],
                'quantity' => 1,
                'item_condition' => match ($case['type']) {
                    'return' => 'Good',
                    'loss' => 'Lost',
                    'never_collected' => 'Not Collected',
                    default => 'Released',
                },
                'remarks' => '{}',
                'occurred_at' => now(),
                'idempotency_key' => (string) Str::uuid(),
            ]);

            $availability = $availabilityService->equipment($equipment, $start, $end);
            $inventory = $inventoryService->inventoryFor($equipment);

            $this->assertSame($case['expectedBorrowed'], $availability->outstandingBorrowed, "{$case['type']} must not alter actual physical custody.");
            $this->assertSame($case['expectedReserved'], $inventory['reserved'], "{$case['type']} must release only its reconciled unissued quantity.");
            $this->assertSame($case['expectedAvailable'], $availability->available, "{$case['type']} must produce consistent available stock.");
            $this->assertSame($case['expectedAvailable'], $availability->recordedBalance, "{$case['type']} calendar and inventory balances must agree.");
        }
    }

    public function test_equipment_reservations_follow_the_equipment_status_rules(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->reservationEquipmentPayload($equipment);
        $payload['intent'] = 'draft';
        $this->actingAs($student)->post(route('requests.reservations.store'), $payload)->assertRedirect();
        $request = SpaceRequest::where('requester_id', $student->id)->firstOrFail();
        $availability = app(AvailabilityService::class);
        $inventory = app(ResourceManagementService::class);

        foreach (['Submitted', 'Pending Approval', 'Approved'] as $status) {
            $request->forceFill(['status' => $status])->save();
            $result = $availability->equipment($equipment, $payload['starts_at'], $payload['ends_at']);
            $this->assertSame(2, $result->reservedPeak, "{$status} equipment requests must reserve their quantity.");
            $this->assertSame(3, $result->available, "{$status} equipment requests must reduce available stock.");
            $this->assertSame(3, $inventory->inventoryFor($equipment)['available']);
        }

        foreach (['Draft', 'Awaiting Requester Decision', 'Returned for Revision', 'Rejected', 'Appeal Pending', 'Cancelled', 'Revoked', 'Expired', 'Completed'] as $status) {
            $request->forceFill(['status' => $status])->save();
            $result = $availability->equipment($equipment, $payload['starts_at'], $payload['ends_at']);
            $this->assertSame(0, $result->reservedPeak, "{$status} equipment requests must not reserve stock.");
            $this->assertSame(5, $result->available, "{$status} equipment requests must not reduce available stock.");
            $this->assertSame(5, $inventory->inventoryFor($equipment)['available']);
        }
    }

    public function test_equipment_availability_month_accounts_for_pending_reservation_boundaries(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->reservationEquipmentPayload($equipment);
        $payload['intent'] = 'draft';
        $this->actingAs($student)->post(route('requests.reservations.store'), $payload)->assertRedirect();
        $request = SpaceRequest::where('requester_id', $student->id)->firstOrFail();
        $request->items()->update(['requested_quantity' => 5]);
        $request->forceFill(['status' => 'Pending Approval'])->save();
        $date = substr($payload['starts_at'], 0, 10);

        $result = app(AvailabilityMonthService::class)->evaluate(
            substr($date, 0, 7), 'start', $date, null, null, 'Equipment', null,
            [$equipment->id => 1], null, false,
        );

        $day = collect($result['days'])->firstWhere('date', $date);
        $this->assertTrue($day['available'], 'The pending request starts at 09:00, so the earlier part of the day remains selectable.');
        $slots = collect($result['slots'])->keyBy('time');
        $this->assertTrue($slots->get('08:00')['available']);
        $this->assertFalse($slots->get('09:00')['available'], 'A fully reserved pending interval must not remain selectable.');
    }

    public function test_editing_an_equipment_reservation_does_not_count_its_existing_quantity_twice(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->reservationEquipmentPayload($equipment);
        $payload['items'][$equipment->id] = 2;
        $this->actingAs($student)->post(route('requests.reservations.store'), $payload)->assertRedirect();
        $request = SpaceRequest::where('requester_id', $student->id)->firstOrFail();
        $this->assertSame('Pending Approval', $request->status);

        $updated = $this->reservationEquipmentPayload($equipment);
        $updated['submission_key'] = (string) Str::uuid();
        $updated['title'] = 'Updated equipment request';
        $updated['items'][$equipment->id] = 4;
        $updated['optimistic_version'] = $request->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $request), $updated)->assertRedirect();

        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertSame(4, (int) $request->fresh()->items()->firstOrFail()->requested_quantity);
    }

    public function test_facility_with_linked_equipment_uses_private_loi_and_parent_workflow(): void
    {
        Storage::fake('local');
        $department = Department::create(['name' => 'Phase 6C Linked '.Str::random(8), 'code' => 'P6C-'.Str::random(8), 'active' => true]);
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => $department->id]);
        $deanRole = Role::where('code', 'dean')->firstOrFail();
        $dean = User::factory()->create(['role_id' => $deanRole->id, 'department_id' => $department->id, 'email_verified_at' => now()]);
        PersonnelAssignment::create(['department_id' => $department->id, 'role_id' => $deanRole->id,
            'user_id' => $dean->id, 'assigned_by' => $dean->id, 'active' => true, 'starts_at' => now()]);
        User::factory()->create(['role_id' => Role::where('code', 'vpa')->firstOrFail()->id, 'department_id' => null]);
        $isso = Office::where('code', 'ISSO')->firstOrFail();
        $properties = Office::where('code', 'PROPERTIES')->firstOrFail();
        foreach ([$isso, $properties] as $office) {
            User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        }
        $facility = Resource::forceCreate(['office_id' => $isso->id, 'kind' => 'Facility', 'name' => 'ISSO test room',
            'code' => 'P6C-F-'.Str::random(8), 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $equipment = Resource::forceCreate(['office_id' => $properties->id, 'kind' => 'Equipment', 'name' => 'Projector',
            'code' => 'P6C-E-'.Str::random(8), 'total_quantity' => 4, 'unavailable_quantity' => 0, 'active' => true]);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $file = UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF\n");
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'intent' => 'draft', 'title' => 'Academic event',
            'purpose' => 'Non-academic program', 'classification' => 'NonAcademic',
            'facility_resource_id' => $facility->id, 'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'), 'items' => [$equipment->id => 2],
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
            'loi' => $file, 'floor_plan' => UploadedFile::fake()->createWithContent('plan.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();
        $parent = SpaceRequest::where('title', 'Academic event')->firstOrFail();
        $loi = $parent->documents()->where('kind', 'loi')->firstOrFail();
        $savedPath = $loi->currentVersion->attachments()->firstOrFail()->path;
        Storage::disk('local')->assertExists($savedPath);
        $this->actingAs($student)->get(route('requests.edit', $parent))->assertOk()
            ->assertSee('intent.pdf')->assertSee('plan.pdf')->assertSee('Replace File')->assertSee('View')->assertSee('Download');
        $this->actingAs($student)->post(route('requests.update', $parent), [
            '_method' => 'PATCH', 'intent' => 'draft', 'optimistic_version' => $parent->optimistic_version,
            'title' => 'Academic event revised', 'purpose' => 'Non-academic program',
            'classification' => 'NonAcademic', 'facility_resource_id' => $facility->id,
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'),
            'items' => [$equipment->id => 2],
        ])->assertRedirect();
        $this->assertSame($savedPath, $loi->fresh()->currentVersion->attachments()->firstOrFail()->path);
        $this->actingAs($student)->post(route('requests.update', $parent), [
            '_method' => 'PATCH', 'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'optimistic_version' => $parent->fresh()->optimistic_version,
            'title' => 'Academic event revised',
            'purpose' => 'Non-academic program', 'classification' => 'NonAcademic',
            'facility_resource_id' => $facility->id, 'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'), 'items' => [$equipment->id => 2],
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $parent->refresh();
        $this->assertSame('Pending Approval', $parent->status);
        $this->assertSame('Pending Approval', $parent->linkedChild?->status);
        $availability = app(AvailabilityService::class)->equipment(
            $equipment, $parent->starts_at, $parent->ends_at,
        );
        $this->assertSame(2, $availability->reservedPeak);
        $this->assertSame(2, $availability->available);
        $route = $parent->events()->where('event_type', 'request.submitted')->firstOrFail()->details['route'];
        $this->assertSame(['dean', 'other_equipment_owners', 'isso', 'vpa'], array_column($route, 'key'));
        $this->assertSame('parallel', $route[1]['mode']);
        $this->assertSame(3, $parent->documents()->count());
        $loi = $parent->documents()->where('kind', 'loi')->firstOrFail();
        $this->assertSame(1, $parent->linkedChild->documents()->where('kind', 'linked_equipment')->count());
        $attachment = $loi->currentVersion->attachments()->firstOrFail();
        Storage::disk('local')->assertExists($attachment->path);
        $this->assertSame(0, $parent->approvals()->count());
        $this->assertSame(0, $parent->approvalActions()->count());
        $this->actingAs($student)->get(route('requests.documents.download', [$parent, $loi]))->assertOk();
        $this->actingAs($student)->get(route('requests.documents.view', [$parent, $loi]))->assertOk()
            ->assertHeader('content-disposition', 'inline; filename=intent.pdf');
        $this->actingAs($student)->get(route('requests.documents.download', [$parent->linkedChild, $loi]))->assertNotFound();
        $this->actingAs($student)->get(route('requests.show', $parent))->assertOk()
            ->assertSee('intent.pdf')->assertSee('View')->assertSee('Download');
        $stranger = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id]);
        $this->actingAs($stranger)->get(route('requests.documents.download', [$parent, $loi]))->assertForbidden();
    }

    public function test_document_version_replacement_keeps_the_previous_version(): void
    {
        Storage::fake('local');
        $attachmentCount = DB::table('attachments')->count();
        $student = User::factory()->create();
        $first = UploadedFile::fake()->createWithContent('first.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF\n");
        $this->actingAs($student)->post(route('requests.facilities.store'), ['title' => 'Versioned draft', 'loi' => $first])->assertRedirect();
        $record = SpaceRequest::where('title', 'Versioned draft')->firstOrFail();
        $second = UploadedFile::fake()->createWithContent('second.pdf', "%PDF-1.4\n1 0 obj\n<</Type /Catalog>>\nendobj\n%%EOF\n");
        $this->actingAs($student)->post(route('requests.update', $record), [
            '_method' => 'PATCH', 'intent' => 'draft', 'title' => 'Versioned draft',
            'optimistic_version' => $record->optimistic_version, 'loi' => $second,
        ])->assertRedirect();
        $document = $record->documents()->firstOrFail();
        $this->assertSame(2, $document->versions()->count());
        $this->assertSame(2, $document->fresh()->currentVersion->version_number);
        $this->assertNotNull($document->versions()->where('version_number', 1)->firstOrFail()->superseded_at);
        $this->assertDatabaseCount('attachments', $attachmentCount + 2);
    }

    public function test_multiple_additional_pdf_documents_are_stored_as_private_request_documents(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'intent' => 'draft', 'title' => 'Multiple supporting documents',
            'supporting_documents' => [
                UploadedFile::fake()->createWithContent('signed-approval.pdf', "%PDF-1.4\n%%EOF\n"),
                UploadedFile::fake()->createWithContent('activity-plan.pdf', "%PDF-1.4\n%%EOF\n"),
            ],
        ])->assertRedirect();
        $record = SpaceRequest::where('title', 'Multiple supporting documents')->firstOrFail();
        $documents = $record->documents()->with('currentVersion.attachments')->get();
        $this->assertCount(2, $documents);
        $this->assertTrue($documents->every(fn ($document) => str_starts_with($document->kind, 'supporting_')));
        $this->assertSame(['application/pdf', 'application/pdf'], $documents->map(fn ($document) => $document->currentVersion->attachments->first()->detected_mime)->sort()->values()->all());
        foreach ($documents as $document) {
            Storage::disk('local')->assertExists($document->currentVersion->attachments->first()->path);
        }
    }

    public function test_invalid_browser_replacement_keeps_the_saved_version_and_private_file(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'intent' => 'draft', 'title' => 'Replacement draft',
            'loi' => UploadedFile::fake()->createWithContent('original.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();
        $record = SpaceRequest::where('title', 'Replacement draft')->firstOrFail();
        $document = $record->documents()->where('kind', 'loi')->firstOrFail();
        $path = $document->currentVersion->attachments()->firstOrFail()->path;
        $this->actingAs($student)->post(route('requests.update', $record), [
            '_method' => 'PATCH', 'intent' => 'draft', 'optimistic_version' => $record->optimistic_version,
            'title' => 'Should not save',
            'loi' => UploadedFile::fake()->createWithContent('invalid.pdf', 'not a pdf'),
        ])->assertSessionHasErrors('loi');
        $this->assertSame('Replacement draft', $record->fresh()->title);
        $this->assertSame(1, $document->versions()->count());
        $this->assertSame($path, $document->fresh()->currentVersion->attachments()->firstOrFail()->path);
        Storage::disk('local')->assertExists($path);
        $this->actingAs($student)->get(route('requests.documents.download', [$record, $document]))->assertOk();
        $stranger = User::factory()->create();
        $this->actingAs($stranger)->get(route('requests.documents.view', [$record, $document]))->assertForbidden();
    }

    public function test_saved_document_can_be_removed_from_a_draft_without_deleting_history(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'intent' => 'draft', 'title' => 'Removable draft',
            'loi' => UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();
        $record = SpaceRequest::where('title', 'Removable draft')->firstOrFail();
        $document = $record->documents()->where('kind', 'loi')->firstOrFail();
        $version = $document->currentVersion;
        $path = $version->attachments()->firstOrFail()->path;

        $this->actingAs($student)->post(route('requests.update', $record), [
            '_method' => 'PATCH', 'intent' => 'draft', 'title' => 'Removable draft',
            'optimistic_version' => $record->optimistic_version,
            'remove_documents' => [$document->id],
        ])->assertRedirect();

        $this->assertNull($document->fresh()->current_version_id);
        $this->assertNotNull($version->fresh()->superseded_at);
        $this->assertDatabaseHas('request_events', ['request_id' => $record->id, 'event_type' => 'document.removed']);
        Storage::disk('local')->assertExists($path);
    }

    public function test_missing_and_corrupt_saved_documents_fail_submission_without_a_hold(): void
    {
        Storage::fake('local');
        $idempotencyCount = DB::table('idempotency_keys')->count();
        $student = User::factory()->create();
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
            'name' => 'Integrity room', 'code' => 'P6C-I-'.Str::random(8),
            'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $payload = ['title' => 'Integrity draft', 'purpose' => 'Document check',
            'classification' => 'NonAcademic', 'facility_resource_id' => $facility->id,
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i')];
        $this->actingAs($student)->post(route('requests.facilities.store'), $payload + [
            'intent' => 'draft',
            'loi' => UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n%%EOF\n"),
            'floor_plan' => UploadedFile::fake()->createWithContent('plan.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();
        $record = SpaceRequest::where('title', 'Integrity draft')->firstOrFail();
        $documents = $record->documents()->with('currentVersion.attachments')->get()->keyBy('kind');
        $loi = $documents['loi'];
        $floor = $documents['floor_plan'];
        $loiPath = $loi->currentVersion->attachments->first()->path;
        $floorPath = $floor->currentVersion->attachments->first()->path;
        Storage::disk('local')->delete($loiPath);
        $submit = fn () => $this->actingAs($student)->post(route('requests.update', $record), $payload + [
            '_method' => 'PATCH', 'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'optimistic_version' => $record->fresh()->optimistic_version,
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder']]);
        $submit()->assertSessionHasErrors('loi');
        $this->actingAs($student)->get(route('requests.documents.view', [$record, $loi]))->assertNotFound();
        Storage::disk('local')->put($loiPath, str_repeat('X', strlen("%PDF-1.4\n%%EOF\n")));
        $submit()->assertSessionHasErrors('loi');
        $this->actingAs($student)->get(route('requests.documents.download', [$record, $loi]))->assertNotFound();
        Storage::disk('local')->put($loiPath, "%PDF-1.4\n%%EOF\n");
        Storage::disk('local')->put($floorPath, str_repeat('X', strlen("%PDF-1.4\n%%EOF\n")));
        $submit()->assertSessionHasErrors('floor_plan');
        $this->assertSame('Draft', $record->fresh()->status);
        $this->assertSame(0, $record->events()->where('event_type', 'request.submitted')->count());
        $this->assertDatabaseCount('idempotency_keys', $idempotencyCount);
    }

    public function test_new_non_pdf_supporting_documents_are_rejected(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $image = imagecreatetruecolor(2, 2);
        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        ob_start();
        imagejpeg($image);
        $jpeg = ob_get_clean();
        imagedestroy($image);
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'title' => 'Image documents',
            'loi' => UploadedFile::fake()->createWithContent('intent.png', $png),
            'floor_plan' => UploadedFile::fake()->createWithContent('layout.jpg', $jpeg),
        ])->assertSessionHasErrors(['loi', 'floor_plan']);
        $this->assertDatabaseMissing('requests', ['title' => 'Image documents']);
    }

    public function test_oversized_document_is_rejected_before_draft_write(): void
    {
        Storage::fake('local');
        $requestCount = DB::table('requests')->count();
        $student = User::factory()->create();
        $hugePdf = UploadedFile::fake()->createWithContent('large.pdf', '%PDF-1.4'.str_repeat('A', 52428801).'%%EOF');
        $this->actingAs($student)->post(route('requests.facilities.store'), ['title' => 'Too big', 'loi' => $hugePdf])
            ->assertSessionHasErrors('loi');
        $this->assertDatabaseCount('requests', $requestCount);
        $this->assertSame([], Storage::disk('local')->allFiles('request-documents'));
    }

    public function test_missing_reviewer_rolls_back_file_and_submission(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $isso = Office::where('code', 'ISSO')->firstOrFail();
        $facility = Resource::forceCreate(['office_id' => $isso->id, 'kind' => 'Facility', 'name' => 'No reviewer room',
            'code' => 'P6C-NR-'.Str::random(8), 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $file = UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF\n");
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(), 'title' => 'Needs reviewer',
            'purpose' => 'Class program', 'classification' => 'NonAcademic', 'facility_resource_id' => $facility->id,
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'),
            'loi' => $file,
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertSessionHasErrors('request');
        $this->assertDatabaseCount('requests', 0);
        $this->assertDatabaseCount('request_documents', 0);
        $this->assertDatabaseCount('request_events', 0);
        $this->assertDatabaseMissing('audit_events', ['action' => 'request.submitted']);
        $this->assertSame([], Storage::disk('local')->allFiles('request-documents'));
    }

    public function test_invalid_document_extension_is_rejected_without_persistence(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent('unsafe.txt', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF\n");
        $this->actingAs($student)->post(route('requests.facilities.store'), ['title' => 'Bad document', 'loi' => $file])
            ->assertSessionHasErrors('loi');
        $this->assertDatabaseCount('requests', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('request-documents'));
    }

    public function test_all_four_facility_route_shapes(): void
    {
        $department = Department::create(['name' => 'Phase 6C Route '.Str::random(8), 'code' => 'P6C-'.Str::random(8), 'active' => true]);
        $student = User::factory()->create(['department_id' => $department->id, 'email_verified_at' => now()]);
        foreach (['adviser', 'dean'] as $code) {
            $role = Role::where('code', $code)->firstOrFail();
            $reviewer = User::factory()->create(['role_id' => $role->id, 'department_id' => $department->id, 'email_verified_at' => now()]);
            PersonnelAssignment::create(['department_id' => $department->id, 'role_id' => $role->id,
                'user_id' => $reviewer->id, 'assigned_by' => $reviewer->id, 'active' => true, 'starts_at' => now()]);
        }
        User::factory()->create(['role_id' => Role::where('code', 'vpa')->firstOrFail()->id, 'department_id' => null]);
        foreach (['ISSO', 'COMLAB'] as $code) {
            $office = Office::where('code', $code)->firstOrFail();
            User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        }
        $cases = [
            ['ISSO', 'Academic', ['department_either', 'isso', 'vpa']],
            ['ISSO', 'NonAcademic', ['dean', 'isso', 'vpa']],
            ['COMLAB', 'Academic', ['adviser', 'dean', 'comlab', 'vpa']],
            ['COMLAB', 'NonAcademic', ['adviser', 'dean', 'comlab', 'vpa']],
        ];
        foreach ($cases as [$officeCode, $classification, $expected]) {
            $office = Office::where('code', $officeCode)->firstOrFail();
            $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
                'name' => 'Route test '.$officeCode.$classification, 'code' => 'P6C-R-'.Str::random(8),
                'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
            $request = SpaceRequest::create(['public_reference' => 'P6C-'.Str::random(12), 'type' => 'Facility',
                'requester_id' => $student->id, 'department_id' => $department->id, 'facility_resource_id' => $facility->id,
                'classification' => $classification, 'title' => 'Route test', 'applied_on' => now()->toDateString(),
                'status' => 'Draft', 'requester_name_snapshot' => $student->name,
                'requester_role_snapshot' => 'student', 'department_snapshot' => $department->name]);
            $route = app(RequestWorkflowService::class)->route($request);
            $this->assertSame($expected, array_column($route, 'key'));
            $this->assertSame('sequential', $route[count($route) - 2]['mode']);
            $this->assertSame([$officeCode === 'ISSO' ? 'isso' : 'comlab'],
                array_column($route[count($route) - 2]['reviewers'], 'role'));
        }
    }

    public function test_standalone_owner_stage_deduplicates_offices(): void
    {
        [$student, $first] = $this->equipmentFixture();
        $sameOffice = Resource::forceCreate(['office_id' => $first->office_id, 'kind' => 'Equipment',
            'name' => 'Same owner item', 'code' => 'P6C-S-'.Str::random(8),
            'total_quantity' => 5, 'unavailable_quantity' => 0, 'active' => true]);
        $otherOffice = Office::where('id', '<>', $first->office_id)->where('active', true)->firstOrFail();
        User::factory()->create(['role_id' => $otherOffice->manager_role_id, 'office_id' => $otherOffice->id,
            'department_id' => null]);
        $other = Resource::forceCreate(['office_id' => $otherOffice->id, 'kind' => 'Equipment',
            'name' => 'Other owner item', 'code' => 'P6C-O-'.Str::random(8),
            'total_quantity' => 5, 'unavailable_quantity' => 0, 'active' => true]);
        $payload = $this->payload($first);
        $payload['intent'] = 'draft';
        $payload['items'] = [$first->id => 1, $sameOffice->id => 1, $other->id => 1];
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertRedirect();
        $route = app(RequestWorkflowService::class)->route(SpaceRequest::firstOrFail());
        $this->assertCount(1, $route);
        $this->assertSame('parallel', $route[0]['mode']);
        $this->assertCount(2, $route[0]['reviewers']);
        $this->assertNotContains('system_administrator', array_column($route[0]['reviewers'], 'role'));
    }

    public function test_second_equipment_submission_keeps_its_draft_when_stock_is_consumed(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $first = $this->payload($equipment);
        $first['intent'] = 'draft';
        $first['items'][$equipment->id] = 4;
        $this->actingAs($student)->post(route('requests.equipment.store'), $first)->assertRedirect();
        $firstDraft = SpaceRequest::where('status', 'Draft')->firstOrFail();
        $second = $this->payload($equipment);
        $second['intent'] = 'draft';
        $second['items'][$equipment->id] = 2;
        $this->actingAs($student)->post(route('requests.equipment.store'), $second)->assertRedirect();
        $draft = SpaceRequest::where('status', 'Draft')->where('id', '<>', $firstDraft->id)->firstOrFail();
        $first['intent'] = 'submit';
        $first['optimistic_version'] = $firstDraft->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $firstDraft), $first)->assertRedirect();
        $second['intent'] = 'submit';
        $second['optimistic_version'] = $draft->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $draft), $second)->assertSessionHasErrors('items');
        $this->assertSame('Draft', $draft->fresh()->status);
        $this->assertSame(2, $draft->items()->firstOrFail()->requested_quantity);
        $this->assertDatabaseCount('idempotency_keys', 1);
    }

    public function test_stale_draft_edit_is_rejected_and_post_submission_revision_preserves_history(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->payload($equipment);
        $payload['intent'] = 'draft';
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertRedirect();
        $draft = SpaceRequest::firstOrFail();
        $this->actingAs($student)->patch(route('requests.update', $draft), [
            'title' => 'Fresh edit', 'optimistic_version' => $draft->optimistic_version,
        ])->assertRedirect();
        $this->actingAs($student)->patch(route('requests.update', $draft), [
            'title' => 'Stale edit', 'optimistic_version' => $draft->optimistic_version,
        ])->assertSessionHasErrors('request');
        $this->assertSame('Fresh edit', $draft->fresh()->title);
        $payload['intent'] = 'submit';
        $payload['title'] = 'Fresh edit';
        $payload['optimistic_version'] = $draft->fresh()->optimistic_version;
        $this->actingAs($student)->patch(route('requests.update', $draft), $payload)->assertRedirect();
        $this->actingAs($student)->patch(route('requests.update', $draft), [
            'title' => 'Eligible revision', 'optimistic_version' => $draft->fresh()->optimistic_version,
        ])->assertRedirect();
        $this->assertSame('Draft', $draft->fresh()->status);
        $this->assertSame(2, $draft->fresh()->workflow_round);
        $this->actingAs($student)->delete(route('requests.destroy', $draft))->assertSessionHasErrors('request');
    }

    public function test_reused_submission_key_with_changed_payload_is_rejected(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->payload($equipment);
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertRedirect();
        $payload['purpose'] = 'Different activity';
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertSessionHasErrors('request');
        $this->assertDatabaseCount('requests', 1);
        $this->assertDatabaseCount('idempotency_keys', 1);
    }

    public function test_unverified_inactive_and_other_requesters_cannot_submit_a_draft(): void
    {
        [$student, $equipment] = $this->equipmentFixture();
        $payload = $this->payload($equipment);
        $payload['intent'] = 'draft';
        $this->actingAs($student)->post(route('requests.equipment.store'), $payload)->assertRedirect();
        $draft = SpaceRequest::firstOrFail();
        $payload['intent'] = 'submit';
        $other = User::factory()->create();
        $this->actingAs($other)->patch(route('requests.update', $draft), $payload)->assertForbidden();
        $this->assertSame('Draft', $draft->fresh()->status);
        $student->update(['active' => false]);
        $this->actingAs($student)->patch(route('requests.update', $draft), $payload)->assertRedirect(route('login'));
        $student->forceFill(['active' => true, 'email_verified_at' => null])->save();
        $this->actingAs($student)->patch(route('requests.update', $draft), $payload)->assertRedirect(route('verification.notice'));
        $this->assertSame('Draft', $draft->fresh()->status);
    }

    private function equipmentFixture(): array
    {
        $department = Department::firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => $department->id]);
        $office = Office::where('active', true)->firstOrFail();
        User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $equipment = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'Submission fixture', 'code' => 'P6C-'.Str::random(10), 'total_quantity' => 5,
            'unavailable_quantity' => 0, 'active' => true]);

        return [$student, $equipment];
    }

    private function payload(Resource $equipment): array
    {
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);

        return ['intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
            'title' => 'Equipment request', 'purpose' => 'Class activity',
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'),
            'items' => [$equipment->id => 2], 'items_present' => '1'];
    }

    private function reservationEquipmentPayload(Resource $equipment): array
    {
        $payload = $this->payload($equipment);
        $payload['reservation_form'] = '1';
        $payload['request_type'] = 'equipment_only';
        $payload['policy_acknowledgements'] = ['advance_planning', 'equipment_custody', 'accountability', 'return_reminder'];

        return $payload;
    }
}
