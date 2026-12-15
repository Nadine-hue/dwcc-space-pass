<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\DashboardDataService;
use App\Support\RequestStatus;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class MyRequestsOwnershipTest extends TestCase
{
    use DatabaseTransactions;

    public function test_students_and_advisers_see_only_their_own_parent_requests_and_drafts(): void
    {
        $department = Department::firstOrFail();
        $first = $this->user('student', $department);
        $second = $this->user('student', $department);
        $adviser = $this->user('adviser', $department);
        $firstDraft = $this->record($first, 'Facility', 'Student one draft', 'Draft');
        $secondDraft = $this->record($second, 'Facility', 'Student two draft', 'Draft');
        $adviserDraft = $this->record($adviser, 'Facility', 'Adviser own draft', 'Draft');
        $firstApproved = $this->record($first, 'Facility', 'Student one approved', 'Approved');
        $adviserApproved = $this->record($adviser, 'Facility', 'Adviser own approved', 'Approved');

        $studentPage = $this->actingAs($first)->get(route('requests.index'))->assertOk()
            ->assertSee($firstDraft->public_reference)->assertSee($firstApproved->public_reference)
            ->assertDontSee($secondDraft->public_reference)->assertDontSee($adviserDraft->public_reference)
            ->assertSee('View saved drafts (1)');
        $this->assertSame(2, $studentPage->viewData('requests')->total());
        $this->actingAs($first)->get(route('requests.drafts'))->assertOk()
            ->assertSee($firstDraft->public_reference)->assertDontSee($secondDraft->public_reference);

        $adviserPage = $this->actingAs($adviser)->get(route('requests.index'))->assertOk()
            ->assertSee($adviserDraft->public_reference)->assertSee($adviserApproved->public_reference)
            ->assertDontSee($firstDraft->public_reference)->assertDontSee($secondDraft->public_reference)
            ->assertSee('View saved drafts (1)');
        $this->assertSame(2, $adviserPage->viewData('requests')->total());
        $this->actingAs($adviser)->get(route('requests.drafts'))->assertOk()
            ->assertSee($adviserDraft->public_reference)->assertDontSee($firstDraft->public_reference);
        $cards = collect(app(DashboardDataService::class)->for($adviser)['cards'])->pluck('value', 'label');
        $this->assertSame(2, $cards['Total Requests']);
        $this->assertSame(1, $cards['Approved Requests']);
        $this->assertSame(0, $cards['Rejected Requests']);
        $this->assertArrayHasKey('Pending Reviews', $cards->all());
    }

    public function test_personal_listing_preserves_requests_across_existing_lifecycle_statuses(): void
    {
        $student = $this->user('student', Department::firstOrFail());
        foreach (RequestStatus::ALL as $status) {
            $this->record($student, 'Facility', 'Own '.$status, $status);
        }
        $page = $this->actingAs($student)->get(route('requests.index'))->assertOk();
        $this->assertSame(count(RequestStatus::ALL), $page->viewData('requests')->total());
        foreach (RequestStatus::ALL as $status) $page->assertSee('Own '.$status);
    }

    public function test_search_type_status_and_schedule_filters_are_owner_scoped(): void
    {
        $department = Department::firstOrFail();
        $student = $this->user('student', $department);
        $other = $this->user('student', $department);
        $adviser = $this->user('adviser', $department);
        $office = Office::firstOrFail();
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
            'name' => 'Owned Search Hall', 'code' => 'OWN-FAC-'.Str::random(8), 'active' => true]);
        $equipment = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'Owned Search Projector', 'code' => 'OWN-EQP-'.Str::random(8), 'active' => true]);
        $ownFacility = $this->record($student, 'Facility', 'Student academic event', 'Approved', '2030-03-12 09:00:00', $facility);
        $ownEquipment = $this->record($student, 'Equipment', 'Student equipment event', 'Rejected', '2030-04-12 09:00:00');
        RequestItem::create(['request_id' => $ownEquipment->id, 'resource_id' => $equipment->id, 'requested_quantity' => 1]);
        $linked = $this->record($student, 'Equipment', 'Linked child', 'Approved', '2030-03-12 09:00:00');
        $linked->forceFill(['parent_request_id' => $ownFacility->id])->save();
        RequestItem::create(['request_id' => $linked->id, 'resource_id' => $equipment->id, 'requested_quantity' => 1]);
        $foreign = $this->record($other, 'Facility', 'Foreign unique event', 'Approved', '2030-03-12 09:00:00', $facility);
        $adviserOwn = $this->record($adviser, 'Facility', 'Adviser personal event', 'Approved', '2030-03-12 09:00:00', $facility);

        foreach ([$ownFacility->public_reference, 'Student academic event', $facility->name, $facility->code,
            $equipment->name, $equipment->code] as $search) {
            $page = $this->actingAs($student)->get(route('requests.index', ['search' => $search]))->assertOk();
            $this->assertSame($search === $equipment->name || $search === $equipment->code ? 2 : 1,
                $page->viewData('requests')->total());
            $page->assertDontSee($foreign->public_reference)->assertDontSee($adviserOwn->public_reference);
        }
        $this->actingAs($student)->get(route('requests.index', ['search' => 'Foreign unique event']))
            ->assertOk()->assertSee('No matching requests')->assertDontSee($foreign->public_reference);
        $filtered = $this->actingAs($student)->get(route('requests.index', [
            'type' => 'Facility', 'status' => 'Approved', 'schedule_from' => '2030-03-01',
            'schedule_to' => '2030-03-31',
        ]))->assertOk()->assertSee($ownFacility->public_reference)
            ->assertDontSee($ownEquipment->public_reference)->assertDontSee($foreign->public_reference);
        $this->assertSame(1, $filtered->viewData('requests')->total());
        $this->actingAs($student)->get(route('requests.index', ['type' => 'Equipment']))
            ->assertOk()->assertSee($ownEquipment->public_reference)->assertDontSee($linked->public_reference);
        $this->actingAs($adviser)->get(route('requests.index', ['search' => $facility->code]))
            ->assertOk()->assertSee($adviserOwn->public_reference)
            ->assertDontSee($ownFacility->public_reference)->assertDontSee($foreign->public_reference);
    }

    public function test_pagination_preserves_valid_filters_without_paginating_other_owners(): void
    {
        $department = Department::firstOrFail();
        $student = $this->user('student', $department);
        $other = $this->user('student', $department);
        for ($index = 0; $index < 17; $index++) {
            $this->record($student, 'Facility', 'Own searchable '.$index, 'Approved');
        }
        $foreign = $this->record($other, 'Facility', 'Own searchable foreign', 'Approved');
        $filters = ['search' => 'Own searchable', 'type' => 'Facility', 'status' => 'Approved',
            'schedule_from' => '2030-01-01', 'schedule_to' => '2030-12-31', 'requester_id' => $other->id];
        $first = $this->actingAs($student)->get(route('requests.index', $filters))->assertOk()
            ->assertDontSee($foreign->public_reference);
        $this->assertSame(17, $first->viewData('requests')->total());
        $this->assertCount(15, $first->viewData('requests')->items());
        $this->assertStringContainsString('search=Own%20searchable', $first->viewData('requests')->nextPageUrl());
        $this->assertStringNotContainsString('requester_id', $first->viewData('requests')->nextPageUrl());
        $second = $this->actingAs($student)->get(route('requests.index', $filters + ['page' => 2]))->assertOk()
            ->assertDontSee($foreign->public_reference);
        $this->assertSame(17, $second->viewData('requests')->total());
        $this->assertCount(2, $second->viewData('requests')->items());
        $this->actingAs($student)->get(route('requests.index', ['status' => 'Invented']))
            ->assertSessionHasErrors('status');
        $this->actingAs($student)->get(route('requests.index', ['schedule_from' => '2030-05-01',
            'schedule_to' => '2030-04-30']))->assertSessionHasErrors('schedule_to');
    }

    private function user(string $role, Department $department): User
    {
        return User::factory()->create(['role_id' => Role::where('code', $role)->value('id'),
            'department_id' => $department->id]);
    }

    private function record(User $owner, string $type, string $title, string $status,
        string $startsAt = '2030-03-12 09:00:00', ?Resource $facility = null): SpaceRequest
    {
        return SpaceRequest::create(['public_reference' => 'OWN-'.Str::upper(Str::random(12)),
            'type' => $type, 'requester_id' => $owner->id, 'department_id' => $owner->department_id,
            'facility_resource_id' => $facility?->id, 'title' => $title, 'classification' => $type === 'Facility' ? 'Academic' : null,
            'purpose' => 'Ownership regression', 'starts_at' => $startsAt, 'ends_at' => '2030-12-31 11:00:00',
            'applied_on' => '2030-01-01', 'status' => $status,
            'requester_name_snapshot' => $owner->name, 'requester_role_snapshot' => $owner->role->name,
            'department_snapshot' => $owner->department?->name]);
    }
}
