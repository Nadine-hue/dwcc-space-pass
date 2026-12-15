<?php

namespace Tests\Feature;

use App\Models\ApprovalAction;
use App\Models\Department;
use App\Models\Notification;
use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\RequestApproval;
use App\Models\RequestEvent;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Services\AvailabilityService;
use App\Services\EquipmentAccountabilityService;
use App\Services\RequestLifecycleNotificationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase9LifecycleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_requester_appeal_is_reviewed_by_rejecting_role_and_only_authorization_unlocks_revision(): void
    {
        [$request, $student, $reviewer] = $this->fixture('Rejected');
        $otherRole = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => null]);
        $replacementReviewer = User::factory()->create(['role_id' => $reviewer->role_id,
            'department_id' => null]);
        $managingOffices = Office::whereIn('code', ['ISSO', 'PROPERTIES'])->get();
        $managers = $managingOffices->map(fn (Office $office) => User::factory()->create([
            'role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]));
        $this->actingAs($otherRole)->post(route('appeals.store', $request), $this->payload($request))->assertForbidden();
        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request))->assertRedirect();
        $this->assertSame('Appeal Pending', $request->fresh()->status);
        $this->assertFalse($student->can('update', $request->fresh()));
        $this->actingAs($otherRole)->post(route('appeals.authorize', $request), $this->payload($request->fresh()))->assertForbidden();
        $this->actingAs($reviewer)->post(route('appeals.deny', $request), $this->payload($request->fresh()))->assertRedirect();
        $this->assertSame('Rejected', $request->fresh()->status);
        $this->assertSame('Denied', $request->appeals()->latest('id')->firstOrFail()->status);
        $denialNotice = Notification::where('request_id', $request->id)->where('type', 'appeal_denied')->sole();
        $this->assertSame($student->id, $denialNotice->notifiable_id);
        $this->assertSame('A sufficiently detailed lifecycle reason.', $denialNotice->data['reason']);
        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request->fresh()))->assertRedirect();
        $this->actingAs($replacementReviewer)->post(route('appeals.authorize', $request), $this->payload($request->fresh()))->assertRedirect();
        $this->assertSame('Returned for Revision', $request->fresh()->status);
        $this->assertTrue($student->can('update', $request->fresh()));
        $this->assertSame('Revision Authorized', $request->appeals()->latest('id')->firstOrFail()->status);
        $authorizationNotice = Notification::where('request_id', $request->id)
            ->where('type', 'appeal_authorized')->where('notifiable_id', $student->id)->sole();
        $this->assertSame($student->id, $authorizationNotice->notifiable_id);
        $this->assertSame($managers->pluck('id')->sort()->values()->all(),
            Notification::where('request_id', $request->id)->where('type', 'appeal_authorized')
                ->where('notifiable_id', '!=', $student->id)->pluck('notifiable_id')->sort()->values()->all());
        $this->assertSame(0, Notification::where('request_id', $request->id)
            ->where('type', 'request_approved')->count());
        $this->assertSame(2, $request->appeals()->count());
    }

    public function test_custodian_rejection_allows_involved_office_view_and_routes_appeal_through_endorsers(): void
    {
        [$request, $student] = $this->fixture('Rejected');
        $department = Department::findOrFail($request->department_id);
        $adviserRole = Role::where('code', 'adviser')->firstOrFail();
        $deanRole = Role::where('code', 'dean')->firstOrFail();
        $adviser = User::factory()->create(['role_id' => $adviserRole->id, 'department_id' => $department->id]);
        $dean = User::factory()->create(['role_id' => $deanRole->id, 'department_id' => $department->id]);
        foreach ([$adviser, $dean] as $endorser) {
            PersonnelAssignment::create(['user_id' => $endorser->id, 'role_id' => $endorser->role_id,
                'department_id' => $department->id, 'assigned_by' => $student->id,
                'starts_at' => now()->subDay(), 'active' => true]);
        }

        $isso = Office::where('code', 'ISSO')->with('managerRole')->firstOrFail();
        $properties = Office::where('code', 'PROPERTIES')->with('managerRole')->firstOrFail();
        $rejector = User::factory()->create(['role_id' => $isso->manager_role_id,
            'office_id' => $isso->id, 'department_id' => null]);
        $propertiesCustodian = User::factory()->create(['role_id' => $properties->manager_role_id,
            'office_id' => $properties->id, 'department_id' => null]);
        $rejectionAction = $request->approvalActions()->firstOrFail();
        $rejectionAction->forceFill(['actor_id' => $rejector->id, 'stage_key' => 'isso'])->save();
        $request->approvals()->firstOrFail()->forceFill([
            'actor_id' => $rejector->id, 'role_id' => $rejector->role_id, 'stage_key' => 'isso',
        ])->save();
        RequestEvent::create(['request_id' => $request->id, 'actor_id' => $student->id,
            'event_type' => 'workflow.initialized', 'details' => ['workflow_round' => 1, 'route' => [
                ['key' => 'department_either', 'mode' => 'alternative', 'reviewers' => [
                    ['role' => 'adviser', 'user_id' => $adviser->id, 'department_id' => $department->id],
                    ['role' => 'dean', 'user_id' => $dean->id, 'department_id' => $department->id],
                ]],
                ['key' => 'other_equipment_owners', 'mode' => 'parallel', 'reviewers' => [
                    ['role' => $properties->managerRole->code, 'office_id' => $properties->id,
                        'office_name' => $properties->name],
                ]],
                ['key' => 'isso', 'mode' => 'sequential', 'reviewers' => [
                    ['role' => $isso->managerRole->code, 'office_id' => $isso->id,
                        'office_name' => $isso->name],
                ]],
                ['key' => 'vpa', 'mode' => 'sequential', 'reviewers' => [['role' => 'vpa']]],
            ]], 'occurred_at' => now()]);

        $this->actingAs($propertiesCustodian)->get(route('requests.show', $request))->assertOk()
            ->assertSee('Rejecting office')->assertSee($isso->name)
            ->assertDontSee('Approve and Sign')->assertDontSee('data-approval-dialog="reject"', false);
        $this->actingAs($student)->get(route('requests.show', $request))->assertOk()
            ->assertSee('Submit Appeal')->assertSee(route('appeals.show', $request));
        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request))
            ->assertRedirect();
        $appeal = $request->appeals()->latest('id')->firstOrFail();
        $this->assertSame('Pending Endorsement', $appeal->status);
        $this->assertSame([$adviser->id], Notification::where('request_id', $request->id)
            ->where('type', 'appeal_submitted')->pluck('notifiable_id')->all());

        $this->actingAs($dean)->get(route('appeals.show', $request))->assertForbidden();
        $this->actingAs($adviser)->post(route('appeals.endorse', $request),
            $this->payload($request->fresh(), ['reason' => 'The Adviser supports reconsideration.']))->assertRedirect();
        $this->assertSame([$adviser->id], $appeal->endorsements()->pluck('actor_id')->all());
        $this->assertSame(1, Notification::where('request_id', $request->id)
            ->where('type', 'appeal_endorsement_required')->where('notifiable_id', $dean->id)->count());

        $this->actingAs($dean)->post(route('appeals.endorse', $request),
            $this->payload($request->fresh(), ['reason' => 'The Dean supports reconsideration.']))->assertRedirect();
        $this->assertSame('Pending', $appeal->fresh()->status);
        $this->assertSame(1, Notification::where('request_id', $request->id)
            ->where('type', 'appeal_submitted')->where('notifiable_id', $rejector->id)->count());
        $this->actingAs($rejector)->get(route('appeals.show', $request))->assertOk()
            ->assertSee('The Adviser supports reconsideration.')
            ->assertSee('The Dean supports reconsideration.')
            ->assertSee('Authorize Revision');
    }

    public function test_appeal_notifications_follow_persisted_decisions_and_do_not_offer_stale_actions(): void
    {
        [$request, $student, $reviewer] = $this->fixture('Rejected');
        $outsider = User::factory()->create(['role_id' => Role::where('code', 'dean')->value('id'),
            'department_id' => $request->department_id]);
        $secondReviewer = User::factory()->create(['role_id' => $reviewer->role_id, 'department_id' => null]);
        $inactiveReviewer = User::factory()->create(['role_id' => $reviewer->role_id,
            'department_id' => null, 'active' => false]);
        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request))->assertRedirect();
        $appealNotice = Notification::where('request_id', $request->id)->where('type', 'appeal_submitted')
            ->where('notifiable_id', $reviewer->id)->sole();
        $this->assertSame($reviewer->id, $appealNotice->notifiable_id);
        $appealConfirmation = Notification::where('request_id', $request->id)
            ->where('type', 'appeal_submitted_confirmation')->sole();
        $this->assertSame($student->id, $appealConfirmation->notifiable_id);
        $expectedReviewers = collect([$reviewer->id, $secondReviewer->id])->sort()->values()->all();
        $actualReviewers = Notification::where('request_id', $request->id)->where('type', 'appeal_submitted')
            ->pluck('notifiable_id')->sort()->values()->all();
        $this->assertSame($expectedReviewers, $actualReviewers);
        $this->assertSame(0, Notification::where('request_id', $request->id)
            ->where('type', 'appeal_submitted')->whereIn('notifiable_id', [$outsider->id, $inactiveReviewer->id, $student->id])->count());
        $this->assertNull($appealNotice->read_at);
        $this->actingAs($reviewer)->get(route('notifications.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee('Review Appeal')->assertSee('Action required')
            ->assertSee('sp-header-notification-count', false);
        $this->actingAs($outsider)->get(route('notifications.index'))->assertOk()
            ->assertDontSee($request->public_reference);
        $this->actingAs($outsider)->post(route('notifications.read', $appealNotice))->assertForbidden();
        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request->fresh()))->assertForbidden();
        $this->assertSame($expectedReviewers, Notification::where('request_id', $request->id)
            ->where('type', 'appeal_submitted')->pluck('notifiable_id')->sort()->values()->all());
        $this->assertSame(1, Notification::where('request_id', $request->id)
            ->where('type', 'appeal_submitted_confirmation')->where('notifiable_id', $student->id)->count());

        $this->actingAs($reviewer)->get(route('appeals.show', $request))->assertOk()
            ->assertSee('Request Information')->assertSee('Appeal Decision')
            ->assertSee('data-approval-dialog="authorize"', false)
            ->assertSee('data-approval-dialog="deny"', false)
            ->assertSee('Confirm Authorization')->assertSee('Confirm Denial');
        $this->actingAs($reviewer)->post(route('appeals.deny', $request),
            $this->payload($request->fresh(), ['confirmation' => '0', 'appeal_decision' => 'deny']))
            ->assertSessionHasErrors('confirmation')->assertSessionHas('_old_input.appeal_decision', 'deny');
        $this->followingRedirects()->actingAs($reviewer)->post(route('appeals.deny', $request),
            $this->payload($request->fresh(), ['confirmation' => '0', 'appeal_decision' => 'deny']))
            ->assertOk()->assertSee('data-auto-open="true"', false)
            ->assertSee('The confirmation field must be accepted.');
        $this->followRedirects = false;
        $this->actingAs($reviewer)->post(route('appeals.deny', $request),
            $this->payload($request->fresh(), ['password' => 'wrong']))->assertSessionHasErrors('password');
        $this->assertSame('Pending', $request->appeals()->firstOrFail()->status);
        $this->assertSame('Appeal Pending', $request->fresh()->status);
        $this->actingAs($reviewer)->post(route('appeals.deny', $request), $this->payload($request->fresh()))->assertRedirect();
        $deniedNotice = Notification::where('request_id', $request->id)->where('type', 'appeal_denied')->sole();
        $this->assertSame($student->id, $deniedNotice->notifiable_id);
        $this->actingAs($reviewer)->get(route('notifications.index'))->assertOk()
            ->assertSee('View Appeal')->assertDontSee('Review Appeal')->assertDontSee('Action required');
        $this->actingAs($student)->get(route('notifications.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee('View Appeal');
        $this->actingAs($reviewer)->post(route('notifications.read', $appealNotice))->assertRedirect();
        $this->assertNotNull($appealNotice->fresh()->read_at);
        $this->actingAs($reviewer)->get(route('notifications.index'))->assertOk()
            ->assertDontSee('sp-header-notification-count', false);
        $this->actingAs($reviewer)->post(route('appeals.deny', $request), $this->payload($request->fresh()))->assertForbidden();
        $this->assertSame(1, Notification::where('request_id', $request->id)->where('type', 'appeal_denied')->count());

        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request->fresh()))->assertRedirect();
        $this->actingAs($reviewer)->post(route('appeals.authorize', $request), $this->payload($request->fresh()))->assertRedirect();
        $authorizedNotice = Notification::where('request_id', $request->id)->where('type', 'appeal_authorized')->sole();
        $this->assertSame($student->id, $authorizedNotice->notifiable_id);
        $this->assertSame('Returned for Revision', $request->fresh()->status);
        $this->assertSame('Rejected', $request->approvals()->firstOrFail()->decision);
    }

    public function test_notification_event_key_deduplicates_and_rolled_back_notice_is_not_visible(): void
    {
        [$request, $student] = $this->fixture('Rejected');
        $service = app(RequestLifecycleNotificationService::class);
        $service->owner($request, 'test-event:one', 'request_rejected', 'Rejected', 'First notice');
        $service->owner($request, 'test-event:one', 'request_rejected', 'Rejected', 'First notice');
        $this->assertSame(1, Notification::where('request_id', $request->id)->count());
        try {
            DB::transaction(function () use ($service, $request): void {
                $service->owner($request, 'test-event:rollback', 'request_revision', 'Revision', 'Rolled back');
                throw new \RuntimeException('Test rollback');
            });
        } catch (\RuntimeException $exception) {
            $this->assertSame('Test rollback', $exception->getMessage());
        }
        $this->assertSame(0, Notification::where('request_id', $request->id)
            ->where('type', 'request_revision')->count());
        $this->assertSame($student->id, Notification::where('request_id', $request->id)->sole()->notifiable_id);
    }

    public function test_appealed_request_remains_visible_to_owner_and_only_the_assigned_office_reviewer(): void
    {
        [$request, $student, $reviewer] = $this->fixture('Rejected');
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $reviewer->forceFill(['role_id' => $office->manager_role_id, 'office_id' => $office->id])->save();
        $request->approvals()->firstOrFail()->forceFill(['role_id' => $reviewer->role_id, 'stage_key' => 'isso'])->save();
        RequestEvent::create(['request_id' => $request->id, 'actor_id' => $student->id,
            'event_type' => 'workflow.initialized', 'details' => ['workflow_round' => 1,
                'route' => [['key' => 'isso', 'mode' => 'sequential',
                    'reviewers' => [['role' => 'isso', 'office_id' => $office->id]]]]],
            'occurred_at' => now()]);

        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request))->assertRedirect();
        $this->assertSame('Appeal Pending', $request->fresh()->status);
        $this->assertSame('Pending', $request->appeals()->firstOrFail()->status);
        $this->actingAs($student)->get(route('requests.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee('Appeal Pending');
        $this->actingAs($student)->get(route('appeals.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee('Pending');
        $this->actingAs($student)->get(route('requests.show', $request))->assertOk()->assertSee('View appeal history');
        $this->actingAs($student)->get(route('appeals.show', $request))->assertOk()
            ->assertSee('A sufficiently detailed lifecycle reason.')->assertDontSee('Submit appeal');
        $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request->fresh()))->assertForbidden();
        $this->assertSame(1, $request->appeals()->count());

        $dean = User::factory()->create(['role_id' => Role::where('code', 'dean')->value('id'),
            'department_id' => $request->department_id]);
        PersonnelAssignment::create(['user_id' => $dean->id, 'role_id' => $dean->role_id,
            'department_id' => $dean->department_id, 'assigned_by' => $student->id,
            'starts_at' => now()->subDay(), 'active' => true]);
        $this->actingAs($dean)->get(route('appeals.index'))->assertOk()
            ->assertSee('Pending Appeals')->assertSee('No pending appeals assigned to you.')
            ->assertSee('Resolved Appeals')->assertSee('My requests')->assertDontSee($request->public_reference);
        $this->actingAs($dean)->get(route('appeals.show', $request))->assertForbidden();
        $reviewer->forceFill(['office_id' => Office::where('code', 'PROPERTIES')->value('id')])->save();
        $this->actingAs($reviewer)->get(route('appeals.index'))->assertDontSee($request->public_reference);
        $this->actingAs($reviewer)->get(route('appeals.show', $request))->assertForbidden();
        $reviewer->forceFill(['office_id' => $office->id])->save();
        $this->actingAs($reviewer)->get(route('appeals.index'))->assertOk()
            ->assertSee('Pending Appeals')->assertSee($request->public_reference)->assertSee('Review Appeal');
        $this->actingAs($reviewer)->get(route('approvals.index'))->assertOk()->assertDontSee($request->public_reference);
        $this->actingAs($reviewer)->post(route('appeals.deny', $request), $this->payload($request->fresh()))->assertRedirect();
        $this->actingAs($reviewer)->get(route('appeals.index'))->assertOk()
            ->assertSee('Resolved Appeals')->assertSee($request->public_reference)->assertSee('Denied');
        $this->actingAs($reviewer)->get(route('appeals.show', $request))->assertOk();
        $this->actingAs($dean)->get(route('appeals.index'))->assertDontSee($request->public_reference);
    }

    public function test_vpa_and_dean_appeals_respect_rejecting_role_and_department(): void
    {
        foreach (['vpa', 'dean'] as $roleCode) {
            [$request, $student, $reviewer] = $this->fixture('Rejected');
            $reviewer->forceFill(['role_id' => Role::where('code', $roleCode)->value('id')])->save();
            $request->approvals()->firstOrFail()->forceFill(['role_id' => $reviewer->role_id,
                'stage_key' => $roleCode])->save();
            if ($roleCode === 'dean') {
                $reviewer->forceFill(['department_id' => $request->department_id])->save();
                PersonnelAssignment::create(['user_id' => $reviewer->id, 'role_id' => $reviewer->role_id,
                    'department_id' => $request->department_id, 'assigned_by' => $student->id,
                    'starts_at' => now()->subDay(), 'active' => true]);
            }
            $this->actingAs($student)->post(route('appeals.store', $request), $this->payload($request))->assertRedirect();
            $this->actingAs($reviewer)->get(route('appeals.index'))->assertOk()->assertSee($request->public_reference);
            if ($roleCode === 'dean') {
                $other = User::factory()->create(['role_id' => $reviewer->role_id]);
                $this->actingAs($other)->get(route('appeals.index'))->assertDontSee($request->public_reference);
                $this->actingAs($other)->get(route('appeals.show', $request))->assertForbidden();
            }
            $this->actingAs($reviewer)->post(route('appeals.authorize', $request), $this->payload($request->fresh()))->assertRedirect();
            $this->actingAs($reviewer)->get(route('appeals.index'))->assertSee('Revision Authorized')
                ->assertSee($request->public_reference);
            $this->assertSame('Returned for Revision', $request->fresh()->status);
            $this->assertSame('Rejected', $request->approvals()->firstOrFail()->decision);
        }
    }

    public function test_standalone_equipment_appeal_and_adviser_dual_view(): void
    {
        [$own, $adviser] = $this->fixture('Rejected', 'Equipment');
        $adviser->forceFill(['role_id' => Role::where('code', 'adviser')->value('id')])->save();
        $this->actingAs($adviser)->post(route('appeals.store', $own), $this->payload($own))->assertRedirect();

        [$assigned, $student, $reviewer] = $this->fixture('Rejected');
        $adviser->forceFill(['department_id' => $assigned->department_id])->save();
        $assigned->approvals()->firstOrFail()->forceFill(['role_id' => $adviser->role_id,
            'stage_key' => 'adviser', 'actor_id' => $adviser->id])->save();
        PersonnelAssignment::create(['user_id' => $adviser->id, 'role_id' => $adviser->role_id,
            'department_id' => $assigned->department_id, 'assigned_by' => $student->id,
            'starts_at' => now()->subDay(), 'active' => true]);
        $this->actingAs($student)->post(route('appeals.store', $assigned), $this->payload($assigned))->assertRedirect();
        $this->actingAs($adviser)->get(route('appeals.index'))->assertOk()
            ->assertSee('My requests')->assertSee($own->public_reference)
            ->assertSee('Pending Appeals')->assertSee($assigned->public_reference);
        $this->actingAs($adviser)->get(route('appeals.show', $assigned))->assertOk();
        $this->actingAs($adviser)->post(route('appeals.deny', $assigned), $this->payload($assigned->fresh()))->assertRedirect();
        $this->actingAs($adviser)->get(route('appeals.index'))->assertOk()
            ->assertSee('Resolved Appeals')->assertSee($assigned->public_reference);
    }

    public function test_revocation_requires_recorded_approving_role_and_preserves_outstanding_custody(): void
    {
        [$request, $student, $reviewer, $item] = $this->fixture('Approved', 'Equipment');
        $request->forceFill(['starts_at' => now()->subMinute(), 'ends_at' => now()->addHours(2)])->save();
        $resource = $item->resource;
        $properties = Office::where('code', 'PROPERTIES')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $properties->manager_role_id,
            'office_id' => $properties->id, 'department_id' => null]);
        $accountability = app(EquipmentAccountabilityService::class);
        $accountability->release($manager, $item, [
            'quantity' => 2, 'recipient' => 'Student Borrower', 'password' => 'password',
            'optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(),
        ]);
        $request->refresh();
        $availability = app(AvailabilityService::class);
        $beforeReturn = $availability->equipment($resource, $request->starts_at, $request->ends_at);
        $this->assertSame(2, $beforeReturn->available);

        $accountability->receive($manager, $item->fresh(), [
            'quantity' => 1, 'condition' => 'Good', 'password' => 'password',
            'optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(),
        ]);
        $request->refresh();
        $afterReturn = $availability->equipment($resource, $request->starts_at, $request->ends_at);
        $this->assertSame(3, $afterReturn->available);

        $otherRole = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => null]);
        $this->actingAs($otherRole)->post(route('requests.revoke', $request), $this->payload($request))->assertForbidden();
        $this->actingAs($reviewer)->post(route('requests.revoke', $request), $this->payload($request))->assertRedirect();
        $this->assertSame('Revoked', $request->fresh()->status);
        $this->assertSame([2, 1, 0], [$item->fresh()->released_quantity, $item->fresh()->returned_quantity, $item->fresh()->lost_quantity]);
        $afterRevocation = $availability->equipment($resource, $request->starts_at, $request->ends_at);
        $this->assertSame(1, $afterRevocation->borrowed);
        $this->assertSame(0, $afterRevocation->reservedPeak);
        $this->assertSame(4, $afterRevocation->available);
        $this->actingAs($reviewer)->post(route('requests.revoke', $request), $this->payload($request->fresh()))->assertForbidden();
        $this->assertSame(1, $request->events()->where('event_type', 'request.revoked')->count());
    }

    public function test_cancellation_requires_owner_current_version_password_and_no_outstanding_custody(): void
    {
        [$request, $student, $reviewer, $item] = $this->fixture('Approved');
        $item->forceFill(['released_quantity' => 2, 'returned_quantity' => 1])->save();
        $this->actingAs($reviewer)->post(route('requests.cancel', $request), $this->payload($request))->assertForbidden();
        $this->actingAs($student)->post(route('requests.cancel', $request),
            $this->payload($request, ['optimistic_version' => 999]))->assertSessionHasErrors('request');
        $this->actingAs($student)->post(route('requests.cancel', $request),
            $this->payload($request, ['password' => 'wrong']))->assertSessionHasErrors('password');
        $this->actingAs($student)->post(route('requests.cancel', $request), $this->payload($request))->assertSessionHasErrors('request');
        $this->assertSame('Approved', $request->fresh()->status);
        $item->forceFill(['returned_quantity' => 2])->save();
        $this->actingAs($student)->post(route('requests.cancel', $request), $this->payload($request->fresh()))->assertRedirect();
        $this->assertSame('Cancelled', $request->fresh()->status);
        $this->assertNotNull($request->fresh()->cancelled_at);
        $this->assertSame(1, $request->events()->where('event_type', 'request.cancelled')->count());
    }

    public function test_cancellation_and_revocation_notify_requester_reviewers_and_only_involved_offices(): void
    {
        $facilityOffice = Office::where('code', 'ISSO')->firstOrFail();
        $equipmentOffice = Office::where('code', 'PROPERTIES')->firstOrFail();
        $unrelatedOffice = Office::where('code', 'COMLAB')->firstOrFail();
        $managers = collect([$facilityOffice, $equipmentOffice, $unrelatedOffice])->map(fn (Office $office) => User::factory()->create(['role_id' => $office->manager_role_id,
            'office_id' => $office->id, 'department_id' => null]));

        foreach (['cancelled', 'revoked'] as $event) {
            [$request, $student, $reviewer] = $this->fixture('Approved');
            $actor = $event === 'cancelled' ? $student : $reviewer;
            $this->actingAs($actor)->post(route($event === 'cancelled' ? 'requests.cancel' : 'requests.revoke', $request),
                $this->payload($request))->assertRedirect();
            $notices = Notification::where('request_id', $request->id)
                ->where('type', 'request_'.$event)->get();
            $recipientIds = $notices->pluck('notifiable_id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            $resources = collect([$request->facilityResource, $request->linkedChild?->items()->first()?->resource])->filter();
            $policy = app(ResourcePolicy::class);
            $expected = User::query()->where('active', true)->whereNotNull('email_verified_at')
                ->whereIn('office_id', $resources->pluck('office_id')->unique())
                ->get()->filter(fn (User $user) => $resources->contains(fn (Resource $resource) => $policy->owns($user, $resource)))
                ->pluck('id')->push($student->id, $reviewer->id)->map(fn ($id) => (int) $id)->unique()->sort()->values()->all();
            $this->assertSame($expected, $recipientIds);
            $this->assertNotContains($managers[2]->id, $recipientIds);
            $this->assertSame(1, $notices->where('notifiable_id', $managers[1]->id)->count());
            $this->assertTrue($notices->every(fn (Notification $notice) => $notice->data['reason'] === 'A sufficiently detailed lifecycle reason.'));
            $officeNotice = $notices->firstWhere('notifiable_id', $managers[1]->id);
            $this->assertSame('resource', $officeNotice->data['action']);
            $this->actingAs($managers[1])->get(route('notifications.index'))->assertOk()
                ->assertSee('View Managed Resource');
            $this->actingAs($managers[2])->get($officeNotice->data['url'])->assertForbidden();
        }
    }

    public function test_cancellation_requires_pre_start_but_revocation_tracks_actual_usage(): void
    {
        [$cancelRequest, $student] = $this->fixture('Approved');
        $cancelRequest->forceFill(['starts_at' => now()->subMinute(), 'ends_at' => now()->addHours(2)])->save();
        $this->actingAs($student)->post(route('requests.cancel', $cancelRequest), $this->payload($cancelRequest))
            ->assertSessionHasErrors('request');
        $this->assertSame('Approved', $cancelRequest->fresh()->status);

        [$revokeRequest, , $reviewer] = $this->fixture('Approved');
        $revokeRequest->forceFill(['starts_at' => now()->subMinute(), 'ends_at' => now()->addHours(2), 'workflow_status' => 'Booked'])->save();
        $this->actingAs($reviewer)->post(route('requests.revoke', $revokeRequest), $this->payload($revokeRequest))
            ->assertRedirect();
        $this->assertSame('Revoked', $revokeRequest->fresh()->status);
    }

    private function fixture(string $status, string $type = 'Facility'): array
    {
        $department = Department::where('active', true)->firstOrFail();
        $office = Office::where('code', 'PROPERTIES')->firstOrFail();
        $facilityOffice = Office::where('code', 'ISSO')->firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $reviewer = User::factory()->create(['role_id' => Role::where('code', 'vpa')->firstOrFail()->id,
            'department_id' => null]);
        $facility = Resource::forceCreate(['office_id' => $facilityOffice->id, 'kind' => 'Facility',
            'name' => 'Lifecycle test facility', 'code' => 'P9-F-'.Str::random(10),
            'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'Lifecycle test item', 'code' => 'P9-'.Str::random(10),
            'total_quantity' => 5, 'unavailable_quantity' => 0, 'active' => true]);
        $request = SpaceRequest::create(['public_reference' => 'P9-'.Str::random(12), 'type' => $type,
            'requester_id' => $student->id, 'department_id' => $department->id,
            'facility_resource_id' => $type === 'Facility' ? $facility->id : null,
            'classification' => $type === 'Facility' ? 'Academic' : null,
            'title' => 'Lifecycle test request', 'purpose' => 'Testing approved lifecycle',
            'applied_on' => now()->toDateString(), 'status' => $status,
            'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'Student',
            'department_snapshot' => $department->name, 'optimistic_version' => 0, 'revision_number' => 1, 'workflow_round' => 1, 'starts_at' => now()->addDays(6),
            'ends_at' => now()->addDays(6)->addHours(3)]);
        $child = $type === 'Facility' ? SpaceRequest::create(['public_reference' => 'P9-E-'.Str::random(12), 'type' => 'Equipment',
            'requester_id' => $student->id, 'department_id' => $department->id,
            'parent_request_id' => $request->id, 'title' => 'Linked lifecycle equipment',
            'purpose' => 'Testing approved lifecycle', 'applied_on' => now()->toDateString(),
            'status' => $status, 'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'Student', 'department_snapshot' => $department->name,
            'starts_at' => $request->starts_at, 'ends_at' => $request->ends_at,
            'optimistic_version' => 0, 'revision_number' => 1, 'workflow_round' => 1]) : null;
        $item = RequestItem::create(['request_id' => $child?->id ?? $request->id, 'resource_id' => $resource->id,
            'requested_quantity' => 3, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $action = ApprovalAction::create(['request_id' => $request->id, 'actor_id' => $reviewer->id,
            'action_type' => $status === 'Rejected' ? 'reject' : 'approve', 'stage_key' => 'vpa',
            'workflow_round' => 1, 'revision_number' => 1, 'consent_text_version' => 'test-v1',
            'consent_snapshot' => 'Recorded test decision', 'reauthenticated_at' => now(),
            'confirmed_at' => now(), 'request_lock_version' => 0, 'outcome' => 'recorded']);
        RequestApproval::create(['request_id' => $request->id, 'approval_action_id' => $action->id,
            'stage_key' => 'vpa', 'workflow_round' => 1, 'revision_number' => 1,
            'role_id' => $reviewer->role_id, 'actor_id' => $reviewer->id,
            'decision' => $status, 'remarks' => 'Recorded test decision', 'occurred_at' => now()]);

        return [$request, $student, $reviewer, $item];
    }

    private function payload(SpaceRequest $request, array $changes = []): array
    {
        return array_replace(['optimistic_version' => $request->optimistic_version,
            'password' => 'password', 'confirmation' => '1',
            'reason' => 'A sufficiently detailed lifecycle reason.'], $changes);
    }
}
