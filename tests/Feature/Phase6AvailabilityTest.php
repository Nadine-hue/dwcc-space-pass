<?php

namespace Tests\Feature;

use App\Models\ApprovalAction;
use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestApproval;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\ResourceUnavailability;
use App\Models\Role;
use App\Models\ScheduleBlock;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\ResourceManagementService;
use App\Support\RequestStatus;
use App\Support\ReservationEditContext;
use App\Support\ReservationInterval;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Phase6AvailabilityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_facility_availability_uses_half_open_intervals_and_facility_blocking_statuses(): void
    {
        $owner = $this->user('comlab');
        $resource = $this->resource($owner, 'Facility', 'P6-FACILITY');
        $requester = $this->user('student');
        $request = $this->request($requester, 'Facility', 'Approved', null, $resource->id, '2030-01-01 08:00:00', '2030-01-01 10:00:00');

        $service = app(AvailabilityService::class);
        $this->assertFalse($service->facility($resource, '2030-01-01 09:00:00', '2030-01-01 11:00:00')->available);
        $this->assertTrue($service->facility($resource, '2030-01-01 10:00:00', '2030-01-01 11:00:00')->available);
        $draftResource = $this->resource($owner, 'Facility', 'P6-DRAFT-FACILITY');
        $draft = $this->request($requester, 'Facility', 'Draft', null, $draftResource->id, '2030-01-01 08:00:00', '2030-01-01 10:00:00');
        $context = ReservationEditContext::authorize($requester, $draft);
        $this->assertTrue($service->facility($draftResource, '2030-01-01 09:00:00', '2030-01-01 11:00:00', $context)->available);

        $pendingResource = $this->resource($owner, 'Facility', 'P6-PENDING-FACILITY');
        $this->request($requester, 'Facility', 'Pending Approval', null, $pendingResource->id, '2030-01-01 09:00:00', '2030-01-01 11:00:00');
        $this->assertFalse($service->facility($pendingResource, '2030-01-01 09:00:00', '2030-01-01 11:00:00')->available);
    }

    public function test_facility_conflict_status_matrix_blocks_only_submitted_pending_and_approved(): void
    {
        $owner = $this->user('comlab');
        $requester = $this->user('student');
        $blockingStatuses = ['Submitted', 'Pending Approval', 'Approved'];

        $statuses = [
            'Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision',
            'Rejected', 'Appeal Pending', 'Cancelled', 'Revoked', 'Expired', 'Completed',
        ];
        foreach ($statuses as $index => $status) {
            $resource = $this->resource($owner, 'Facility', 'P6-FACILITY-STATUS-'.$index);
            $this->request($requester, 'Facility', $status, null, $resource->id, '2030-10-01 08:00:00', '2030-10-01 10:00:00');

            $result = app(AvailabilityService::class)->facility($resource, '2030-10-01 09:00:00', '2030-10-01 11:00:00');

            $this->assertSame(! in_array($status, $blockingStatuses, true), $result->available, $status);
        }
    }

    public function test_equipment_availability_combines_temporary_and_reserved_peaks_once(): void
    {
        $owner = $this->user('isso');
        $resource = $this->resource($owner, 'Equipment', 'P6-EQUIPMENT', 10, 1);
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'total_quantity' => 10, 'unavailable_quantity' => 1]);
        ResourceUnavailability::create(['resource_id' => $resource->id, 'quantity' => 4, 'starts_at' => '2030-02-01 09:00:00', 'ends_at' => '2030-02-01 12:00:00', 'reason' => 'Maintenance', 'created_by' => $owner->id, 'active' => true]);
        $requester = $this->user('student');
        $request = $this->request($requester, 'Equipment', 'Approved', null, null, '2030-02-01 10:00:00', '2030-02-01 11:00:00');
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 3, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $result = app(AvailabilityService::class)->equipment($resource, '2030-02-01 10:00:00', '2030-02-01 11:00:00');
        $this->assertSame(4, $result->temporaryPeak);
        $this->assertSame(3, $result->reservedPeak);
        $this->assertSame(7, $result->combinedPeak);
        $this->assertSame(2, $result->available);
        $this->assertTrue($result->reservable);
    }

    public function test_linked_equipment_uses_child_ownership_and_flags_parent_owned_rows(): void
    {
        $owner = $this->user('comlab');
        $resource = $this->resource($owner, 'Equipment', 'P6-LINKED', 10, 0);
        $requester = $this->user('student');
        $parent = $this->request($requester, 'Facility', 'Approved', null, null, '2030-03-01 08:00:00', '2030-03-01 12:00:00');
        $child = $this->request($requester, 'Equipment', 'Draft', $parent->id, null, '2030-03-01 08:00:00', '2030-03-01 12:00:00');
        RequestItem::create(['request_id' => $child->id, 'resource_id' => $resource->id, 'requested_quantity' => 2, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $result = app(AvailabilityService::class)->equipment($resource, '2030-03-01 09:00:00', '2030-03-01 10:00:00');
        $this->assertSame(2, $result->reservedPeak);
        $this->assertNotContains('PARENT_OWNS_EQUIPMENT', array_column(array_map(fn ($c) => $c->toArray(), $result->conflicts), 'code'));
        RequestItem::create(['request_id' => $parent->id, 'resource_id' => $resource->id, 'requested_quantity' => 2, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $inventory = app(ResourceManagementService::class)->inventoryFor($resource);
        $this->assertTrue($inventory['integrity_conflict']);
        $this->assertSame(2, $inventory['reserved']);
    }

    public function test_automatic_expiration_is_limited_to_submitted_and_pending_requests(): void
    {
        $now = now()->toImmutable();
        $this->assertTrue(RequestStatus::eligibleForAutomaticExpiration('Submitted', $now->subMinute(), $now));
        $this->assertTrue(RequestStatus::eligibleForAutomaticExpiration('Pending Approval', $now->subMinute(), $now));
        $this->assertFalse(RequestStatus::eligibleForAutomaticExpiration('Approved', $now->subMinute(), $now));
        $this->assertFalse(RequestStatus::eligibleForAutomaticExpiration('Submitted', $now->addMinute(), $now));
        $interval = ReservationInterval::from('2030-04-01 08:00:00', '2030-04-01 10:00:00');
        $this->assertFalse($interval->overlaps(ReservationInterval::from('2030-04-01 10:00:00', '2030-04-01 11:00:00')));
    }

    public function test_zero_permanent_unavailability_is_reported_without_reducing_date_specific_quantity(): void
    {
        $owner = $this->user('isso');
        $resource = $this->resource($owner, 'Equipment', 'P6-ZERO-PERM', 10, 0);
        $result = app(AvailabilityService::class)->equipment($resource, '2030-05-01 08:00:00', '2030-05-01 09:00:00');
        $this->assertSame(0, $result->permanentUnavailable);
        $this->assertSame(10, $result->available);
    }

    public function test_inactive_and_wrong_kind_equipment_results_are_not_reservable(): void
    {
        $owner = $this->user('isso');
        $inactive = $this->resource($owner, 'Equipment', 'P6-INACTIVE', 10, 0);
        $inactive->update(['active' => false]);
        $wrongKind = $this->resource($owner, 'Facility', 'P6-WRONG-KIND', 1, 0);
        $inactiveResult = app(AvailabilityService::class)->equipment($inactive, '2030-05-01 08:00:00', '2030-05-01 09:00:00');
        $wrongKindResult = app(AvailabilityService::class)->equipment($wrongKind, '2030-05-01 08:00:00', '2030-05-01 09:00:00');
        $this->assertFalse($inactiveResult->reservable);
        $this->assertSame(0, $inactiveResult->available);
        $this->assertFalse($wrongKindResult->reservable);
        $this->assertSame(0, $wrongKindResult->available);
    }

    public function test_invalid_interval_and_integrity_conflict_are_fail_closed(): void
    {
        $owner = $this->user('comlab');
        $resource = $this->resource($owner, 'Equipment', 'P6-INTEGRITY', 10, 0);
        $invalid = app(AvailabilityService::class)->equipment($resource, 'not-a-date', '2030-05-01 09:00:00');
        $this->assertFalse($invalid->reservable);
        $this->assertSame(0, $invalid->available);
        $requester = $this->user('student');
        $parent = $this->request($requester, 'Facility', 'Approved', null, null, '2030-05-01 08:00:00', '2030-05-01 10:00:00');
        RequestItem::create(['request_id' => $parent->id, 'resource_id' => $resource->id, 'requested_quantity' => 2, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $conflict = app(AvailabilityService::class)->equipment($resource, '2030-05-01 08:00:00', '2030-05-01 10:00:00');
        $this->assertFalse($conflict->reservable);
        $this->assertSame(0, $conflict->available);
        $this->assertContains('ALLOCATION_INTEGRITY_CONFLICT', array_column(array_map(fn ($item) => $item->toArray(), $conflict->conflicts), 'code'));
    }

    public function test_self_exclusion_requires_authorized_owner_and_never_excludes_another_request(): void
    {
        $owner = $this->user('comlab');
        $resource = $this->resource($owner, 'Facility', 'P6-SELF-EXCLUSION');
        $requester = $this->user('student');
        $request = $this->request($requester, 'Facility', 'Pending Approval', null, $resource->id, '2030-06-01 08:00:00', '2030-06-01 10:00:00');
        $service = app(AvailabilityService::class);
        $this->assertFalse($service->facility($resource, '2030-06-01 09:00:00', '2030-06-01 11:00:00')->available);
        $this->assertTrue($service->facility($resource, '2030-06-01 09:00:00', '2030-06-01 11:00:00', ReservationEditContext::authorize($requester, $request))->available);
        $this->expectException(AuthorizationException::class);
        ReservationEditContext::authorize($this->user('student'), $request);
    }

    public function test_requester_edit_context_requires_current_owner_status_and_no_prior_approval(): void
    {
        $requester = $this->user('student');
        foreach (['Draft', 'Submitted', 'Pending Approval', 'Returned for Revision'] as $status) {
            $request = $this->request($requester, 'Facility', $status, null, null, '2030-09-01 08:00:00', '2030-09-01 09:00:00');
            $this->assertSame($requester->id, ReservationEditContext::authorize($requester, $request)->actor->id, $status);
        }
        $approved = $this->request($requester, 'Facility', 'Approved', null, null, '2030-09-02 08:00:00', '2030-09-02 09:00:00');
        try {
            ReservationEditContext::authorize($requester, $approved);
            $this->fail('Approved requests must not be editable.');
        } catch (AuthorizationException) {
            $this->addToAssertionCount(1);
        }

        $submitted = $this->request($requester, 'Facility', 'Submitted', null, null, '2030-09-03 08:00:00', '2030-09-03 09:00:00');
        $action = ApprovalAction::create(['request_id' => $submitted->id, 'actor_id' => $requester->id, 'action_type' => 'endorse', 'stage_key' => 'initial', 'workflow_round' => 1, 'revision_number' => 1, 'consent_text_version' => 'test', 'consent_snapshot' => 'test', 'reauthenticated_at' => now(), 'confirmed_at' => now(), 'request_lock_version' => 0, 'outcome' => 'approved']);
        RequestApproval::create(['request_id' => $submitted->id, 'approval_action_id' => $action->id, 'stage_key' => 'initial', 'workflow_round' => 1, 'revision_number' => 1, 'role_id' => $requester->role_id, 'actor_id' => $requester->id, 'decision' => 'approved', 'occurred_at' => now()]);
        try {
            ReservationEditContext::authorize($requester, $submitted);
            $this->fail('Submitted requests with approvals must not be editable.');
        } catch (AuthorizationException) {
            $this->addToAssertionCount(1);
        }

        $inactive = $this->user('student');
        $inactive->update(['active' => false]);
        $inactiveRequest = $this->request($inactive, 'Facility', 'Draft', null, null, '2030-09-04 08:00:00', '2030-09-04 09:00:00');
        $this->expectException(AuthorizationException::class);
        ReservationEditContext::authorize($inactive, $inactiveRequest);
    }

    public function test_linked_child_cannot_bypass_parent_request_edit_authorization(): void
    {
        $requester = $this->user('student');
        $parent = $this->request($requester, 'Facility', 'Submitted', null, null, '2030-09-05 08:00:00', '2030-09-05 09:00:00');
        $child = $this->request($requester, 'Equipment', 'Draft', $parent->id, null, '2030-09-05 08:00:00', '2030-09-05 09:00:00');
        $this->expectException(AuthorizationException::class);
        ReservationEditContext::authorize($requester, $child);
    }

    public function test_all_request_statuses_use_the_approved_blocking_matrix(): void
    {
        $this->assertCount(12, RequestStatus::ALL);
        foreach (RequestStatus::ALL as $status) {
            $this->assertSame($status === 'Approved', RequestStatus::blocking($status), $status);
        }
    }

    public function test_non_simultaneous_temporary_and_reserved_peaks_are_not_added(): void
    {
        $owner = $this->user('isso');
        $resource = $this->resource($owner, 'Equipment', 'P6-NON-SIMULTANEOUS', 10, 0);
        ResourceUnavailability::create(['resource_id' => $resource->id, 'quantity' => 5, 'starts_at' => '2030-07-01 09:00:00', 'ends_at' => '2030-07-01 12:00:00', 'reason' => 'Morning', 'created_by' => $owner->id, 'active' => true]);
        $requester = $this->user('student');
        $request = $this->request($requester, 'Equipment', 'Approved', null, null, '2030-07-01 13:00:00', '2030-07-01 17:00:00');
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 5, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $result = app(AvailabilityService::class)->equipment($resource, '2030-07-01 09:00:00', '2030-07-01 17:00:00');
        $this->assertSame(5, $result->temporaryPeak);
        $this->assertSame(5, $result->reservedPeak);
        $this->assertSame(5, $result->combinedPeak);
        $this->assertSame(5, $result->available);
    }

    public function test_active_schedule_blocks_conflict_and_adjacent_periods_remain_available(): void
    {
        $owner = $this->user('comlab');
        $resource = $this->resource($owner, 'Facility', 'P6-SCHEDULE');
        ScheduleBlock::create(['resource_id' => $resource->id, 'kind' => 'Institutional Booking', 'starts_at' => '2030-08-01 10:00:00', 'ends_at' => '2030-08-01 12:00:00', 'title' => 'Campus event', 'reason' => 'Testing', 'created_by' => $owner->id, 'active' => true]);
        $service = app(AvailabilityService::class);
        $this->assertFalse($service->facility($resource, '2030-08-01 11:00:00', '2030-08-01 13:00:00')->available);
        $this->assertTrue($service->facility($resource, '2030-08-01 12:00:00', '2030-08-01 13:00:00')->available);
    }

    private function user(string $roleCode): User
    {
        $role = Role::where('code', $roleCode)->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->first();

        return User::factory()->create(['role_id' => $role->id, 'office_id' => $office?->id, 'department_id' => $roleCode === 'student' ? Department::first()->id : null]);
    }

    private function resource(User $owner, string $kind, string $code, int $total = 10, int $permanentlyUnavailable = 0): Resource
    {
        return Resource::forceCreate(['office_id' => $owner->office_id, 'kind' => $kind, 'name' => $code, 'code' => $code, 'capacity' => $kind === 'Facility' ? 20 : null, 'total_quantity' => $kind === 'Facility' ? 1 : $total, 'unavailable_quantity' => $kind === 'Facility' ? 0 : $permanentlyUnavailable, 'active' => true]);
    }

    private function request(User $requester, string $type, string $status, ?int $parentId, ?int $facilityId, string $startsAt, string $endsAt): SpaceRequest
    {
        return SpaceRequest::create(['public_reference' => 'P6-'.uniqid(), 'type' => $type, 'requester_id' => $requester->id, 'department_id' => $requester->department_id, 'facility_resource_id' => $facilityId, 'parent_request_id' => $parentId, 'title' => 'Phase 6 fixture', 'classification' => 'Academic', 'purpose' => 'Testing', 'starts_at' => $startsAt, 'ends_at' => $endsAt, 'applied_on' => '2029-12-01', 'status' => $status, 'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => $requester->role->code, 'department_snapshot' => $requester->department?->code]);
    }
}
