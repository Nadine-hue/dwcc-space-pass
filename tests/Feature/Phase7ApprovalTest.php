<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\SignatureVersion;
use App\Models\Office;
use App\Models\Notification;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\RequestApprovalService;
use App\Services\AvailabilityService;
use App\Policies\ResourcePolicy;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase7ApprovalTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_four_facility_routes_advance_in_order_and_finish_approved(): void
    {
        foreach ([['ISSO', 'Academic'], ['ISSO', 'NonAcademic'],
            ['COMLAB', 'Academic'], ['COMLAB', 'NonAcademic']] as $index => [$office, $classification]) {
            [$request, $people] = $this->facility($office, $classification, false, 'student', $index);
            $expected = match ([$office, $classification]) {
                ['ISSO', 'Academic'] => ['department_either', 'isso', 'vpa'],
                ['ISSO', 'NonAcademic'] => ['dean', 'isso', 'vpa'],
                default => ['adviser', 'dean', strtolower($office), 'vpa'],
            };
            $service = app(RequestApprovalService::class);
            $this->assertSame($expected, array_column($service->route($request), 'key'));
            $initialized = $request->events()->where('event_type', 'workflow.initialized')->sole();
            $this->assertSame($expected, array_column($initialized->details['route'], 'key'));
            foreach ($expected as $key) {
                $actor = match ($key) {
                    'department_either' => $people['adviser'],
                    'isso', 'comlab' => $people[$key],
                    default => $people[$key],
                };
                $this->assertSame($key, $service->currentStage($request->fresh())['key']);
                $this->approve($request->fresh(), $actor);
            }
            $this->assertSame('Approved', $request->fresh()->status);
            $this->assertSame(count($expected), $request->approvals()->count());
            $this->assertSame(count($expected), $request->approvalActions()->count());
            $approvedRecipients = Notification::where('request_id', $request->id)->where('type', 'request_approved')
                ->pluck('notifiable_id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            $managingRole = Office::where('code', $office)->firstOrFail()->manager_role_id;
            $expectedRecipients = User::query()->where('active', true)->whereNotNull('email_verified_at')
                ->where('office_id', Office::where('code', $office)->value('id'))->where('role_id', $managingRole)
                ->pluck('id')->push($people['requester']->id)->map(fn ($id) => (int) $id)->unique()->sort()->values()->all();
            $this->assertSame($expectedRecipients, $approvedRecipients);
        }
    }

    public function test_final_approval_notifies_requester_and_all_involved_managing_offices_only(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic', true, 'student', 0, true);
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $additionalManager = User::factory()->create(['role_id' => $office->manager_role_id,
            'office_id' => $office->id, 'department_id' => null]);
        $service = app(RequestApprovalService::class);

        $this->approve($request->fresh(), $people['dean']);
        $this->assertSame(0, Notification::where('request_id', $request->id)->where('type', 'request_approved')->count());
        $this->approve($request->fresh(), $people['properties_personnel']);
        $this->approve($request->fresh(), $people['isso']);
        $this->assertSame('vpa', $service->currentStage($request->fresh())['key']);
        $this->approve($request->fresh(), $people['vpa']);

        $recipientIds = Notification::where('request_id', $request->id)->where('type', 'request_approved')
            ->pluck('notifiable_id')->map(fn ($id) => (int) $id)->sort()->values()->all();
        $resources = collect([$request->facilityResource, $request->linkedChild?->items()->first()?->resource])->filter();
        $policy = app(ResourcePolicy::class);
        $expectedIds = User::query()->where('active', true)->whereNotNull('email_verified_at')
            ->whereIn('office_id', $resources->pluck('office_id')->unique())
            ->get()->filter(fn (User $user) => $resources->contains(fn (Resource $resource) => $policy->owns($user, $resource)))
            ->pluck('id')->push($people['requester']->id)->map(fn ($id) => (int) $id)->unique()->sort()->values()->all();

        $this->assertSame($expectedIds, $recipientIds);
        $this->assertNotContains($people['comlab']->id, $recipientIds);
        $officeNotice = Notification::where('request_id', $request->id)
            ->where('type', 'request_approved')->where('notifiable_id', $additionalManager->id)->sole();
        $this->assertSame('approval', $officeNotice->data['action']);
        $this->actingAs($additionalManager)->get(route('notifications.index'))
            ->assertOk()->assertSee(route('approvals.show', $request));
        $this->actingAs($people['requester'])->post(route('requests.cancel', $request), [
            'optimistic_version' => $request->fresh()->optimistic_version,
            'password' => 'password', 'confirmation' => '1',
            'reason' => 'The activity has been cancelled.',
        ])->assertRedirect();
        $cancelRecipients = Notification::where('request_id', $request->id)
            ->where('type', 'request_cancelled')->pluck('notifiable_id')->map(fn ($id) => (int) $id);
        $this->assertCount($cancelRecipients->unique()->count(), $cancelRecipients);
        $this->assertContains($people['isso']->id, $cancelRecipients);
        $this->assertContains($additionalManager->id, $cancelRecipients);
    }

    public function test_notification_poll_is_authenticated_and_recipient_scoped(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $noticeCount = Notification::where('request_id', $request->id)->count();

        $this->actingAs($people['requester'])->getJson(route('notifications.poll'))
            ->assertOk()->assertJsonPath('unread_count', 1);
        $this->actingAs($people['requester'])->getJson(route('notifications.poll', ['list' => 1]))
            ->assertOk()->assertSee($request->public_reference);
        $this->actingAs($people['dean'])->getJson(route('notifications.poll'))
            ->assertOk()->assertJsonPath('unread_count', 1);

        $outsider = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id]);
        $this->actingAs($outsider)->getJson(route('notifications.poll'))
            ->assertOk()->assertJsonPath('unread_count', 0);
        $this->actingAs($outsider)->getJson(route('notifications.poll', ['list' => 1]))
            ->assertOk()->assertDontSee($request->public_reference);
        $this->assertSame($noticeCount, Notification::where('request_id', $request->id)->count());
        $requesterNotice = Notification::where('request_id', $request->id)
            ->where('notifiable_id', $people['requester']->id)->sole();
        $this->actingAs($people['requester'])->post(route('notifications.read', $requesterNotice))->assertRedirect();
        $this->actingAs($people['requester'])->getJson(route('notifications.poll'))
            ->assertOk()->assertJsonPath('unread_count', 0);
        auth()->logout();
        $this->getJson(route('notifications.poll'))->assertUnauthorized();
    }

    public function test_parallel_linked_owners_are_required_before_facility_office(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic', true);
        $service = app(RequestApprovalService::class);
        $this->assertSame(['dean', 'other_equipment_owners', 'isso', 'vpa'], array_column($service->route($request), 'key'));
        $unauthorizedPayload = $this->decision($request, $people['dean']);
        $this->approve($request, $people['dean']);
        $this->assertSame('other_equipment_owners', $service->currentStage($request->fresh())['key']);
        $this->actingAs($people['isso'])->post(route('approvals.approve', $request), $unauthorizedPayload)->assertForbidden();
        $this->approve($request->fresh(), $people['properties_personnel']);
        $this->approve($request->fresh(), $people['isso']);
        $this->approve($request->fresh(), $people['vpa']);
        $this->assertSame('Approved', $request->fresh()->status);
        $this->assertSame('Approved', $request->fresh()->linkedChild->status);
        $this->assertSame(1, $request->documents()->where('kind', 'loi')->count());
        $this->assertSame(1, $request->fresh()->linkedChild->documents()->where('kind', 'linked_equipment')->count());
    }

    public function test_password_consent_stale_version_and_duplicate_decisions_fail_without_evidence(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $dean = $people['dean'];
        $payload = $this->decision($request, $dean);
        $this->actingAs($dean)->post(route('approvals.approve', $request), array_replace($payload, ['password' => 'wrong']))->assertSessionHasErrors('password');
        $this->actingAs($dean)->post(route('approvals.approve', $request), array_diff_key($payload, ['consent' => true]))->assertSessionHasErrors('consent');
        $this->actingAs($dean)->post(route('approvals.approve', $request), array_replace($payload, ['optimistic_version' => 999]))->assertSessionHasErrors('request');
        $this->actingAs($dean)->post(route('approvals.approve', $request), array_replace($payload,
            ['document_version_ids' => [999999]]))->assertSessionHasErrors('document_version_ids');
        $this->assertSame(0, $request->approvalActions()->count());
        $this->approve($request, $dean);
        $this->actingAs($dean)->post(route('approvals.approve', $request), $payload)->assertForbidden();
        $this->assertSame(1, $request->approvalActions()->count());
    }

    public function test_return_for_revision_releases_hold_and_resubmission_keeps_history(): void
    {
        [$request, $people, $payload] = $this->facility('ISSO', 'NonAcademic');
        $dean = $people['dean'];
        $this->actingAs($dean)->post(route('approvals.revise', $request), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'reason' => 'Please correct the activity details.',
        ])->assertRedirect();
        $this->assertSame('Returned for Revision', $request->fresh()->status);
        $revisionNotice = Notification::where('request_id', $request->id)->where('type', 'request_revision')->sole();
        $this->assertSame($people['requester']->id, $revisionNotice->notifiable_id);
        $this->assertSame(1, $request->approvalActions()->count());
        $this->assertSame(1, $request->approvals()->where('decision', 'Returned for Revision')->count());
        $this->actingAs($people['requester'])->get(route('requests.show', $request))
            ->assertOk()->assertSee('Please correct the activity details.')
            ->assertSee('Returned for Revision')->assertSee($dean->name)
            ->assertSee('Request history')->assertSee('Approval history')
            ->assertSee('Revise request');
        $this->actingAs($people['requester'])->post(route('requests.update', $request), $payload + [
            '_method' => 'PATCH', 'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'optimistic_version' => $request->fresh()->optimistic_version, 'title' => 'Corrected activity',
            'loi' => UploadedFile::fake()->createWithContent('corrected-intent.pdf', "%PDF-1.4\n%%EOF\n"),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertSame(2, $request->fresh()->workflow_round);
        $resubmissionNotice = Notification::where('request_id', $request->id)
            ->where('type', 'revised_request_submitted')->sole();
        $this->assertSame($dean->id, $resubmissionNotice->notifiable_id);
        $this->actingAs($dean)->get(route('notifications.index'))->assertOk();
        $this->actingAs($people['requester'])->get(route('requests.show', $request))->assertOk()
            ->assertSee('Revised and resubmitted.')->assertSee('Workflow round 2');
        $this->actingAs($dean)->get(route('approvals.show', $request))->assertOk()
            ->assertSee('Revised and resubmitted.')->assertSee('Revision 2')
            ->assertSee('Workflow round 2')->assertSee('Previous approval round 1');
        $this->assertSame(1, $request->approvalActions()->count());
        $this->assertSame(2, $request->documents()->where('kind', 'main')->firstOrFail()->versions()->count());
        $this->actingAs($people['requester'])->get(route('requests.show', $request))
            ->assertOk()->assertSee('Please correct the activity details.')
            ->assertSee('Returned for Revision')->assertSee('Approval history');
        $this->approve($request->fresh(), $dean);
        $this->assertSame(2, $request->approvalActions()->count());
        $this->assertSame(1, $request->approvals()->where('decision', 'Approved')->count());
    }

    public function test_adviser_submission_requires_real_endorsement_consent(): void
    {
        [$request, $people] = $this->facility('COMLAB', 'NonAcademic', false, 'adviser');
        $this->assertSame(1, $request->approvalActions()->where('action_type', 'self_endorse')->count());
        $this->assertSame('dean', app(RequestApprovalService::class)->currentStage($request)['key']);
        $this->assertSame($people['requester']->id, $request->approvals()->firstOrFail()->actor_id);
        $this->actingAs($people['requester'])->get(route('approvals.history', ['decision' => 'Self-endorsed']))
            ->assertOk()->assertSee($request->public_reference)->assertSee('Self-endorsed');
    }

    public function test_standalone_office_owners_complete_a_parallel_stage_independently(): void
    {
        Storage::fake('local');
        $department = Department::firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $owners = [];
        $items = [];
        foreach (['PROPERTIES', 'GS'] as $officeCode) {
            $office = Office::where('code', $officeCode)->firstOrFail();
            $owners[] = User::factory()->create(['role_id' => $office->manager_role_id,
                'office_id' => $office->id, 'department_id' => null]);
            $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
                'name' => 'Office item', 'code' => 'P7-S-'.Str::random(8),
                'total_quantity' => 4, 'unavailable_quantity' => 0, 'active' => true]);
            $items[$resource->id] = 1;
        }
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $this->actingAs($student)->post(route('requests.equipment.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'title' => 'Parallel equipment', 'purpose' => 'Owner stage verification',
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'), 'items' => $items,
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('requester_id', $student->id)->firstOrFail();
        $service = app(RequestApprovalService::class);
        $this->assertSame('parallel', $service->currentStage($request)['mode']);
        $this->approve($request, $owners[0]);
        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertSame('equipment_owners', $service->currentStage($request->fresh())['key']);
        $this->approve($request->fresh(), $owners[1]);
        $this->assertSame('Approved', $request->fresh()->status);
        $this->assertNull($service->currentStage($request->fresh()));
        $this->assertSame(2, $request->approvals()->count());
    }

    public function test_rejection_records_actor_reason_and_releases_hold(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $this->actingAs($people['dean'])->post(route('approvals.reject', $request), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'reason' => 'short',
        ])->assertSessionHasErrors('reason');
        $this->assertSame(0, $request->approvalActions()->count());
        $this->actingAs($people['dean'])->post(route('approvals.reject', $request), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'reason' => 'The activity conflicts with department policy.',
        ])->assertRedirect();
        $this->assertSame('Rejected', $request->fresh()->status);
        $this->assertSame($people['dean']->id, $request->approvalActions()->firstOrFail()->actor_id);
        $this->assertSame(1, $request->approvals()->where('decision', 'Rejected')->count());
        $this->assertSame('The activity conflicts with department policy.', $request->fresh()->rejection_reason);
        $rejectionNotice = Notification::where('request_id', $request->id)->where('type', 'request_rejected')->sole();
        $this->assertSame($people['requester']->id, $rejectionNotice->notifiable_id);
        $this->assertSame('Facility', $rejectionNotice->data['request_type']);
        $this->assertSame($people['dean']->role->name, $rejectionNotice->data['rejecting_role']);
        $this->assertSame('The activity conflicts with department policy.', $rejectionNotice->data['reason']);
        $this->actingAs($people['requester'])->get(route('notifications.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee($rejectionNotice->data['resource'])
            ->assertSee('View Request')->assertSee('Unread');
        $this->actingAs($people['dean'])->get(route('notifications.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee('Request awaiting review');
        $this->actingAs($people['dean'])->post(route('notifications.read', $rejectionNotice))->assertForbidden();
        $this->actingAs($people['dean'])->get(route('approvals.show', $request))->assertOk()
            ->assertSee('Approval history')->assertSee('Rejected')->assertSee('Recorded reason')
            ->assertSee('The activity conflicts with department policy.');
        $this->actingAs($people['requester'])->get(route('requests.show', $request))
            ->assertOk()->assertSee('Approval history')->assertSee('Rejected')
            ->assertSee('The activity conflicts with department policy.')
            ->assertSee($people['dean']->name)->assertSee($people['dean']->role->name)
            ->assertSee('Status Changed to Rejected')->assertSee('Remarks:')
            ->assertDontSee('Edit and Resubmit Request');
        $this->assertFalse($people['requester']->can('update', $request->fresh()));
        $this->assertTrue(app(AvailabilityService::class)->facility(
            $request->facilityResource, $request->starts_at, $request->ends_at)->available);
    }

    public function test_appealed_rejection_is_historical_after_revision_and_resubmission(): void
    {
        [$request, $people, $payload] = $this->facility('ISSO', 'NonAcademic');
        $dean = $people['dean'];
        $reason = 'Prior rejection remains historical evidence.';
        $this->actingAs($dean)->post(route('approvals.reject', $request), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password', 'reason' => $reason,
        ])->assertRedirect();
        $this->actingAs($people['requester'])->post(route('appeals.store', $request), [
            'optimistic_version' => $request->fresh()->optimistic_version, 'password' => 'password',
            'confirmation' => '1', 'reason' => 'Please allow a correction of the request.',
        ])->assertRedirect();
        $this->actingAs($dean)->post(route('appeals.endorse', $request), [
            'optimistic_version' => $request->fresh()->optimistic_version, 'password' => 'password',
            'confirmation' => '1', 'reason' => 'The department supports review of the correction.',
        ])->assertRedirect();
        $this->actingAs($dean)->post(route('appeals.authorize', $request), [
            'optimistic_version' => $request->fresh()->optimistic_version, 'password' => 'password',
            'confirmation' => '1', 'reason' => 'The requester can provide the correction.',
        ])->assertRedirect();
        $this->actingAs($people['requester'])->post(route('requests.update', $request), $payload + [
            '_method' => 'PATCH', 'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'optimistic_version' => $request->fresh()->optimistic_version, 'title' => 'Corrected after appeal',
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
            'loi' => UploadedFile::fake()->createWithContent('appeal-intent.pdf', "%PDF-1.4\n%%EOF\n"),
        ])->assertRedirect();
        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertSame($reason, $request->fresh()->rejection_reason);
        $this->assertSame(2, $request->fresh()->workflow_round);
        $this->assertSame('Rejected', $request->approvals()->firstOrFail()->decision);
        $this->assertSame('Revision Authorized', $request->appeals()->firstOrFail()->status);
        $this->actingAs($dean)->get(route('approvals.show', $request))->assertOk()
            ->assertSee('Revised and resubmitted.')
            ->assertDontSee('<strong>Rejected:</strong>', false)
            ->assertSee($reason)->assertSee('Round 1');
        $this->actingAs($people['requester'])->get(route('requests.show', $request))->assertOk()
            ->assertSee('Revised and resubmitted.')
            ->assertDontSee('sp-decision-feedback is-rejected', false)
            ->assertSee($reason);
        $this->assertSame(1, Notification::where('request_id', $request->id)
            ->where('type', 'request_rejected')->count());
    }

    public function test_standalone_equipment_rejection_notifies_only_owner(): void
    {
        Storage::fake('local');
        $office = Office::where('code', 'PROPERTIES')->firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id'),
            'department_id' => Department::firstOrFail()->id]);
        $owner = User::factory()->create(['role_id' => $office->manager_role_id,
            'office_id' => $office->id, 'department_id' => null, 'email_verified_at' => now()]);
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'Equipment notification test', 'code' => 'P7-E-'.Str::random(8),
            'total_quantity' => 4, 'unavailable_quantity' => 0, 'active' => true]);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $this->actingAs($student)->post(route('requests.equipment.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'title' => 'Equipment rejection', 'purpose' => 'Notification regression',
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'),
            'items' => [$resource->id => 1],
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('requester_id', $student->id)->firstOrFail();
        $this->actingAs($owner)->post(route('approvals.reject', $request), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'reason' => 'Equipment cannot be provided for this activity.',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $notice = Notification::where('request_id', $request->id)->where('type', 'request_rejected')->sole();
        $this->assertSame($student->id, $notice->notifiable_id);
        $this->assertSame('Equipment', $notice->data['request_type']);
        $this->assertSame($resource->name, $notice->data['resource']);
        $this->actingAs($student)->get(route('notifications.index'))->assertOk()
            ->assertSee($request->public_reference)->assertSee($resource->name)->assertSee('View Request');
    }

    public function test_missing_and_tampered_loi_block_decision_without_partial_history(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $dean = $people['dean'];
        $payload = $this->decision($request, $dean);
        $attachment = $request->documents()->where('kind', 'loi')->firstOrFail()
            ->currentVersion->attachments()->firstOrFail();
        Storage::disk('local')->put($attachment->path, 'tampered');
        $this->actingAs($dean)->post(route('approvals.approve', $request), $payload)
            ->assertSessionHasErrors('request');
        $this->assertSame(0, $request->approvalActions()->count());
        Storage::disk('local')->delete($attachment->path);
        $this->actingAs($dean)->post(route('approvals.approve', $request), $payload)
            ->assertSessionHasErrors('request');
        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertSame(0, $request->approvals()->count());
    }

    public function test_direct_future_stage_and_inactive_reviewer_are_denied(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $deanPayload = $this->decision($request, $people['dean']);
        $this->actingAs($people['vpa'])->post(route('approvals.approve', $request), $deanPayload)
            ->assertForbidden();
        $people['dean']->update(['active' => false]);
        $this->actingAs($people['dean'])->post(route('approvals.approve', $request), $deanPayload)
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertSame(0, $request->approvalActions()->count());
    }

    public function test_only_current_and_previously_involved_reviewers_can_view_review_records(): void
    {
        [$request, $people] = $this->facility('ISSO', 'Academic');
        $document = $request->documents()->where('kind', 'loi')->firstOrFail();

        foreach (['isso', 'vpa'] as $future) {
            $this->actingAs($people[$future])->get(route('approvals.index'))
                ->assertOk()->assertDontSee($request->public_reference);
            $this->actingAs($people[$future])->get(route('approvals.show', $request))->assertForbidden();
            $this->actingAs($people[$future])->get(route('requests.documents.view', [$request, $document]))
                ->assertForbidden();
        }
        $this->actingAs($people['vpa'])->get(route('dashboard'))
            ->assertOk()->assertDontSee($request->public_reference);

        $this->actingAs($people['adviser'])->get(route('approvals.index'))
            ->assertOk()->assertSee($request->public_reference);
        $this->actingAs($people['adviser'])->get(route('approvals.show', $request))->assertOk();
        $this->approve($request, $people['adviser']);
        $this->actingAs($people['adviser'])->get(route('approvals.index'))
            ->assertOk()->assertDontSee($request->public_reference);
        $this->assertSame('isso', app(RequestApprovalService::class)->currentStage($request->fresh())['key']);
        $this->actingAs($people['dean'])->get(route('approvals.show', $request))->assertForbidden();
        $this->actingAs($people['adviser'])->get(route('approvals.show', $request))->assertOk();
        $this->actingAs($people['requester'])->get(route('requests.show', $request))->assertOk();
        $administrator = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
            'department_id' => null,
        ]);
        $this->actingAs($administrator)->get(route('approvals.show', $request))
            ->assertOk()->assertDontSee('Your decision');
    }

    public function test_comlab_adviser_and_dean_remain_sequential_review_stages(): void
    {
        [$request, $people] = $this->facility('COMLAB', 'Academic');
        $this->assertSame('adviser', app(RequestApprovalService::class)->currentStage($request->fresh())['key']);
        $this->actingAs($people['adviser'])->get(route('requests.index'))->assertOk()
            ->assertDontSee($request->public_reference);
        $this->actingAs($people['adviser'])->get(route('approvals.index'))->assertOk()
            ->assertSee($request->public_reference);
        $this->actingAs($people['adviser'])->get(route('requests.show', $request))->assertOk()
            ->assertSee($request->public_reference)->assertSee('Letter of Intent');
        $loi = $request->documents()->where('kind', 'loi')->firstOrFail();
        $this->actingAs($people['adviser'])->get(route('requests.documents.view', [$request, $loi]))->assertOk();
        $this->actingAs($people['dean'])->get(route('approvals.show', $request))->assertForbidden();
        $this->approve($request->fresh(), $people['adviser']);
        $this->assertSame($people['requester']->id, $request->fresh()->requester_id);
        $this->actingAs($people['adviser'])->get(route('requests.index'))->assertOk()
            ->assertDontSee($request->public_reference);
        $this->actingAs($people['adviser'])->get(route('approvals.history'))->assertOk()
            ->assertSee($request->public_reference);
        $this->assertSame('dean', app(RequestApprovalService::class)->currentStage($request->fresh())['key']);
        $this->actingAs($people['dean'])->get(route('approvals.show', $request))->assertOk();
    }

    public function test_approval_rechecks_current_resource_availability(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $payload = $this->decision($request, $people['dean']);
        $request->facilityResource->update(['active' => false]);
        $this->actingAs($people['dean'])->post(route('approvals.approve', $request), $payload)
            ->assertSessionHasErrors('request');
        $this->assertSame(0, $request->approvalActions()->count());
        $this->assertSame('Pending Approval', $request->fresh()->status);
    }

    public function test_approval_binds_registered_image_to_exact_document_versions_and_replacement_preserves_evidence(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $dean = $people['dean'];
        $this->actingAs($dean)->post(route('account.signature.store'), [
            'signature' => UploadedFile::fake()->image('sign.png', 320, 80),
            'current_password' => 'password', 'consent' => '1',
        ])->assertRedirect(route('account.signature'));
        $first = SignatureVersion::query()->where('user_id', $dean->id)->firstOrFail();

        $this->approve($request, $dean);
        $action = $request->approvalActions()->where('actor_id', $dean->id)->firstOrFail();
        $bindings = $action->documents()->get();
        $this->assertNotEmpty($bindings);
        foreach ($bindings as $binding) {
            $this->assertSame($first->id, $binding->signature_version_id);
            $this->assertSame($binding->documentVersion->content_sha256, $binding->document_sha256);
        }
        $mainVersion = $request->documents()->where('kind', 'main')->firstOrFail()->currentVersion;
        $this->actingAs($dean)->get(route('requests.forms.show', [$request, $mainVersion->document, $mainVersion]))
            ->assertOk()->assertSee(route('account.signature.image', $first), false);

        $this->actingAs($dean)->post(route('account.signature.store'), [
            'signature' => UploadedFile::fake()->image('replacement.png', 320, 80),
            'current_password' => 'password', 'consent' => '1',
        ])->assertRedirect(route('account.signature'));
        $this->assertFalse($first->fresh()->active);
        foreach ($bindings as $binding) $this->assertSame($first->id, $binding->fresh()->signature_version_id);
        $this->actingAs($dean)->get(route('account.signature.image', $first))->assertOk();
        $this->get(route('requests.forms.show', [$request, $mainVersion->document, $mainVersion]))
            ->assertOk()->assertSee(route('account.signature.image', $first), false);
        $this->get(route('requests.show', $request))
            ->assertOk()->assertSee('Signature image attached at the time of approval.');
    }

    public function test_approval_history_uses_recorded_readable_evidence_without_changing_stored_evidence(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic', true);
        $this->approve($request, $people['dean']);
        $this->approve($request->fresh(), $people['properties_personnel']);

        $action = $request->approvalActions()->where('actor_id', $people['properties_personnel']->id)
            ->with('documents.documentVersion')->sole();
        $this->assertStringContainsString('Linked equipment scope:', $action->consent_snapshot);
        $evidence = $action->documents->firstOrFail();
        $consent = $action->consent_snapshot;
        $hash = $evidence->document_sha256;
        $versionHash = $evidence->documentVersion->content_sha256;
        $auditCount = $request->events()->count();

        $response = $this->actingAs($people['requester'])->get(route('requests.show', $request))
            ->assertOk()->assertSee('Approval history')->assertSee('View approval details')
            ->assertSee('Phase 7 projector')->assertSee('Quantity: 1')
            ->assertSee('Documents Reviewed')->assertSee('Linked Equipment Request Form')
            ->assertSee('Reference #'.$evidence->document_version_id)
            ->assertSee('Document version recorded')->assertSee('Identity confirmed')
            ->assertSee('Password verified')->assertSee('No signature image attached at the time of approval.')
            ->assertSee('I approve the displayed request and document versions.')
            ->assertDontSee('Linked equipment scope:')->assertDontSee('resource_id')
            ->assertDontSee('SHA-256')->assertDontSee($hash)
            ->assertDontSee('Reauthenticated:')->assertDontSee('Technical Audit Details');
        $this->assertSame(1, substr_count($response->getContent(),
            'Phase 7 projector</strong><span class="sp-approval-history-meta">Quantity: 1'));
        $this->assertSame($consent, $action->fresh()->consent_snapshot);
        $this->assertSame($hash, $evidence->fresh()->document_sha256);
        $this->assertSame($versionHash, $evidence->documentVersion->fresh()->content_sha256);
        $this->assertSame($auditCount, $request->events()->count());

        $this->get(route('requests.forms.show', [$request, $evidence->documentVersion->document, $evidence->documentVersion]))
            ->assertOk()->assertSee('Approval Record for This Document Version')
            ->assertSee('I approve the displayed request and document versions.')
            ->assertDontSee('Linked equipment scope:')->assertDontSee('SHA-256')
            ->assertDontSee($hash);

        $outsider = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id')]);
        $this->actingAs($outsider)->get(route('requests.show', $request))->assertForbidden();
    }

    public function test_queue_and_personal_history_are_distinct_with_legacy_history_redirect(): void
    {
        [$request, $people] = $this->facility('ISSO', 'Academic');
        $this->actingAs($people['adviser'])->get(route('approvals.index'))->assertOk()
            ->assertSee($request->public_reference)->assertDontSee('History and read-only requests');
        $this->actingAs($people['adviser'])->get(route('approvals.history'))->assertOk()
            ->assertDontSee($request->public_reference);
        $this->approve($request, $people['adviser']);
        $this->actingAs($people['adviser'])->get(route('approvals.index'))->assertOk()
            ->assertDontSee($request->public_reference);
        $this->actingAs($people['adviser'])->get(route('approvals.history'))->assertOk()
            ->assertSee($request->public_reference)->assertSee('Approved')->assertSee('Pending Approval');
        $this->actingAs($people['adviser'])->get(route('approvals.index', ['view' => 'history', 'search' => $request->public_reference]))
            ->assertRedirect(route('approvals.history', ['search' => $request->public_reference]));
        $this->actingAs($people['dean'])->get(route('approvals.history'))->assertOk()
            ->assertDontSee($request->public_reference);
        $this->actingAs($people['adviser'])->get(route('requests.show', ['request' => $request, 'from' => 'history']))
            ->assertOk()->assertSee('Back to history')->assertSee('Approval history');
    }

    public function test_history_search_filters_and_scope_do_not_expose_other_reviews(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic', true);
        $this->approve($request, $people['dean']);
        $this->actingAs($people['dean'])->get(route('approvals.history', ['search' => $request->facilityResource->code,
            'decision' => 'Approved', 'classification' => 'NonAcademic',
            'reviewed_from' => now()->toDateString(), 'reviewed_to' => now()->toDateString()]))
            ->assertOk()->assertSee($request->public_reference);
        $this->actingAs($people['dean'])->get(route('approvals.history', ['search' => 'unmatched-resource']))
            ->assertOk()->assertDontSee($request->public_reference);
        $this->actingAs($people['dean'])->get(route('approvals.history', ['reviewed_from' => '2026-12-05',
            'reviewed_to' => '2026-12-01']))->assertSessionHasErrors('reviewed_to');
        $this->actingAs($people['adviser'])->get(route('approvals.history', ['office_id' => $request->facilityResource->office_id,
            'search' => $request->public_reference]))->assertOk()->assertDontSee('<strong>'.$request->public_reference.'</strong>', false);
        $this->actingAs($people['properties_personnel'])->get(route('approvals.index'))->assertOk()
            ->assertSee($request->public_reference);
        $this->approve($request->fresh(), $people['properties_personnel']);
        $this->actingAs($people['properties_personnel'])->get(route('approvals.history', ['search' => $request->linkedChild->items->first()->resource->code]))
            ->assertOk()->assertSee($request->public_reference);
    }

    public function test_rejection_and_revision_are_personal_history_not_current_queue(): void
    {
        [$rejected, $people] = $this->facility('ISSO', 'NonAcademic');
        $this->actingAs($people['dean'])->post(route('approvals.reject', $rejected), [
            'optimistic_version' => $rejected->optimistic_version, 'idempotency_key' => (string) Str::uuid(),
            'password' => 'password', 'reason' => 'Not acceptable for this date.',
        ])->assertRedirect();
        $this->actingAs($people['dean'])->get(route('approvals.history', ['decision' => 'Rejected']))
            ->assertOk()->assertSee($rejected->public_reference);
        $this->actingAs($people['dean'])->get(route('approvals.index'))->assertOk()
            ->assertDontSee($rejected->public_reference);
        $this->actingAs($people['dean'])->get(route('approvals.show', $rejected))->assertOk();
    }

    public function test_personal_history_paginates_authorized_parent_requests_without_duplicate_rows(): void
    {
        [$request, $people] = $this->facility('ISSO', 'NonAcademic');
        $this->approve($request, $people['dean']);
        $originalAction = $request->approvalActions()->firstOrFail();
        $originalApproval = $request->approvals()->firstOrFail();
        for ($i = 1; $i <= 15; $i++) {
            $copy = $request->replicate();
            $copy->public_reference = 'PAG-'.Str::random(16);
            $copy->save();
            $action = $originalAction->replicate();
            $action->request_id = $copy->id;
            $action->idempotency_key = null;
            $action->save();
            $approval = $originalApproval->replicate();
            $approval->request_id = $copy->id;
            $approval->approval_action_id = $action->id;
            $approval->save();
        }
        $first = $this->actingAs($people['dean'])->get(route('approvals.history', ['decision' => 'Approved']))
            ->assertOk()->assertSee('page=2');
        $this->assertSame(15, substr_count($first->getContent(), 'View Details'));
        $second = $this->actingAs($people['dean'])->get(route('approvals.history', ['decision' => 'Approved', 'page' => 2]))
            ->assertOk()->assertSee('decision=Approved');
        $this->assertSame(1, substr_count($second->getContent(), 'View Details'));
    }

    private function facility(string $officeCode, string $classification, bool $linked = false,
        string $requesterRole = 'student', int $departmentOffset = 0,
        bool $sameOfficeEquipment = false): array
    {
        Storage::fake('local');
        $department = Department::create(['name' => 'Phase 7 Test Department '.Str::random(8),
            'code' => 'P7-'.Str::random(8), 'active' => true]);
        $people = [];
        foreach (['requester' => $requesterRole, 'adviser' => 'adviser', 'dean' => 'dean',
            'vpa' => 'vpa'] as $key => $roleCode) {
            if ($key === 'adviser' && $requesterRole === 'adviser') {
                $people[$key] = $people['requester'];
                continue;
            }
            $people[$key] = User::factory()->create(['role_id' => Role::where('code', $roleCode)->firstOrFail()->id,
                'department_id' => in_array($roleCode, ['student', 'adviser', 'dean'], true) ? $department->id : null]);
        }
        foreach (['adviser', 'dean'] as $key) {
            PersonnelAssignment::create(['department_id' => $department->id, 'role_id' => $people[$key]->role_id,
                'user_id' => $people[$key]->id, 'assigned_by' => $people[$key]->id,
                'active' => true, 'starts_at' => now()]);
        }
        foreach (['ISSO' => 'isso', 'COMLAB' => 'comlab', 'PROPERTIES' => 'properties_personnel'] as $code => $key) {
            $office = Office::where('code', $code)->firstOrFail();
            $people[$key] = User::factory()->create(['role_id' => $office->manager_role_id,
                'office_id' => $office->id, 'department_id' => null]);
        }
        $office = Office::where('code', $officeCode)->firstOrFail();
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
            'name' => 'Phase 7 room', 'code' => 'P7-F-'.Str::random(8), 'total_quantity' => 1,
            'unavailable_quantity' => 0, 'active' => true]);
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $payload = ['title' => 'Phase 7 activity', 'purpose' => 'Approval route test',
            'classification' => $classification, 'facility_resource_id' => $facility->id,
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i')];
        if ($linked) {
            $properties = Office::where('code', 'PROPERTIES')->firstOrFail();
            $item = Resource::forceCreate(['office_id' => $properties->id, 'kind' => 'Equipment',
                'name' => 'Phase 7 projector', 'code' => 'P7-E-'.Str::random(8),
                'total_quantity' => 3, 'unavailable_quantity' => 0, 'active' => true]);
            $payload['items'] = [$item->id => 1];
            if ($sameOfficeEquipment) {
                $sameOfficeItem = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
                    'name' => 'Phase 7 office-owned equipment', 'code' => 'P7-E-'.Str::random(8),
                    'total_quantity' => 3, 'unavailable_quantity' => 0, 'active' => true]);
                $payload['items'][$sameOfficeItem->id] = 1;
            }
        }
        $submission = $payload + ['intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
            'loi' => UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n%%EOF\n")];
        if ($requesterRole === 'adviser') $submission += ['endorsement_consent' => '1', 'password' => 'password'];
        $this->actingAs($people['requester'])->post(route('requests.facilities.store'), $submission)->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('type', 'Facility')->latest('id')->firstOrFail();
        $this->assertSame('Pending Approval', $request->status);
        return [$request, $people, $payload];
    }

    private function decision(SpaceRequest $request, User $actor): array
    {
        $versions = app(RequestApprovalService::class)->signingDocuments($actor, $request->fresh());
        return ['optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'consent' => '1', 'document_version_ids' => array_map(fn ($version) => $version->id, $versions)];
    }

    private function approve(SpaceRequest $request, User $actor): void
    {
        $this->actingAs($actor)->post(route('approvals.approve', $request), $this->decision($request, $actor))->assertRedirect();
    }
}
