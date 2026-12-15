<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\RequestApprovalService;
use App\Services\ReservationAutomationService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class Batch3StandaloneEquipmentDecisionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_multiple_office_equipment_approvals_run_in_parallel_without_vpa(): void
    {
        [$request, $people, $items] = $this->standaloneFixture();
        $service = app(RequestApprovalService::class);

        $this->assertSame(['equipment_owners'], array_column($service->route($request), 'key'));
        $this->assertCount(2, $service->route($request)[0]['reviewers']);
        $this->approve($request, $people['PROPERTIES'], $items['PROPERTIES'], 'Approved');
        $this->assertSame('Pending Approval', $request->fresh()->status);
        $this->assertSame('equipment_owners', $service->currentStage($request->fresh())['key']);
        $this->assertTrue($service->canAct($people['GS'], $request->fresh()));
        $this->assertFalse($service->canAct($people['PROPERTIES'], $request->fresh()));
    }

    public function test_rejected_office_opens_requester_decision_and_preserves_unchanged_approval(): void
    {
        [$request, $people, $items] = $this->standaloneFixture(['PROPERTIES', 'GS', 'ISSO']);
        $this->approve($request, $people['PROPERTIES'], $items['PROPERTIES'], 'Approved');
        $this->approve($request->fresh(), $people['GS'], $items['GS'], 'Rejected');
        $request = $request->fresh(['items.resource.office']);

        $this->assertSame('Awaiting Requester Decision', $request->status);
        $this->assertSame('Excluded', $request->items()->where('resource_id', $items['GS']->id)->firstOrFail()->fulfillment_status);
        $this->assertSame(1, $request->requesterDecisionCycles()->where('status', 'Awaiting')->count());
        $this->actingAs($people['requester'])->get(route('requester-decisions.show', $request))
            ->assertOk()->assertSee('Continue Reservation')->assertSee('GS');

        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'continue']), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password', 'confirmation' => '1',
            'remove_item_ids' => [$request->items()->where('resource_id', $items['ISSO']->id)->value('id')],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $request = $request->fresh();
        $this->assertSame('Approved', $request->status);
        $this->assertSame('Excluded', $request->items()->where('resource_id', $items['ISSO']->id)->firstOrFail()->fulfillment_status);
        $this->assertSame(1, $request->requesterDecisions()->where('decision', 'Continue')->count());
        $this->assertGreaterThanOrEqual(2, $request->approvals()->where('actor_id', $people['PROPERTIES']->id)->count());
        $this->assertSame(1, $request->requesterDecisionCycles()->where('status', 'Resolved')->count());
    }

    public function test_parallel_office_reminders_are_once_only_and_pending_offices_remain_pending(): void
    {
        [$request] = $this->standaloneFixture();
        $request->approvalRouteSteps()->update(['activated_at' => now()->subDays(4), 'reminded_at' => null]);
        $first = app(ReservationAutomationService::class)->run();
        $notificationCount = \App\Models\Notification::where('request_id', $request->id)->where('type', 'reviewer_reminder')->count();
        $second = app(ReservationAutomationService::class)->run();

        $this->assertSame(2, $first['reviewer_reminders']);
        $this->assertSame(0, $second['reviewer_reminders']);
        $this->assertGreaterThanOrEqual(2, $notificationCount);
        $this->assertSame($notificationCount, \App\Models\Notification::where('request_id', $request->id)->where('type', 'reviewer_reminder')->count());
        $this->assertSame('Pending Approval', $request->fresh()->status);
    }

    public function test_requester_can_remove_a_pending_office_without_reapproving_unchanged_office(): void
    {
        [$request, $people, $items] = $this->standaloneFixture(['PROPERTIES', 'GS', 'ISSO']);
        $this->approve($request, $people['PROPERTIES'], $items['PROPERTIES'], 'Approved');
        $request = $request->fresh();
        $this->actingAs($people['requester'])->get(route('requester-decisions.show', $request))
            ->assertOk()->assertSee('Pending office equipment');
        $this->actingAs($people['requester'])->post(route('requester-decisions.resolve', [$request, 'continue']), [
            'optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password', 'confirmation' => '1',
            'remove_item_ids' => [$request->items()->where('resource_id', $items['GS']->id)->value('id')],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = $request->fresh();
        $this->assertSame('Pending Approval', $request->status);
        $this->assertSame('Excluded', $request->items()->where('resource_id', $items['GS']->id)->firstOrFail()->fulfillment_status);
        $this->assertSame($items['ISSO']->office_id, app(RequestApprovalService::class)->currentStage($request)['reviewers'][0]['office_id']);
        $this->approve($request, $people['ISSO'], $items['ISSO'], 'Approved');
        $this->assertSame('Approved', $request->fresh()->status);
    }

    private function standaloneFixture(array $officeCodes = ['PROPERTIES', 'GS']): array
    {
        $department = Department::firstOrFail();
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id, 'email_verified_at' => now()]);
        $people = ['requester' => $requester];
        $items = [];
        foreach ($officeCodes as $code) {
            $office = Office::where('code', $code)->firstOrFail();
            $people[$code] = User::factory()->create(['role_id' => $office->manager_role_id,
                'office_id' => $office->id, 'department_id' => null, 'email_verified_at' => now()]);
            $items[$code] = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
                'name' => $code.' standalone item', 'code' => 'B3-'.$code.'-'.Str::random(8),
                'total_quantity' => 3, 'unavailable_quantity' => 0, 'active' => true]);
        }
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $this->actingAs($requester)->post(route('requests.equipment.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(), 'title' => 'Multi-office equipment',
            'purpose' => 'Standalone approval verification', 'starts_at' => $start->format('Y-m-d\\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\\TH:i'),
            'items' => collect($items)->mapWithKeys(fn ($item) => [$item->id => 1])->all(),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('requester_id', $requester->id)->latest('id')->firstOrFail();
        $this->assertSame('Pending Approval', $request->status);
        return [$request, $people, $items];
    }

    private function approve(SpaceRequest $request, User $actor, Resource $resource, string $decision): void
    {
        $service = app(RequestApprovalService::class);
        $versions = $service->signingDocuments($actor, $request->fresh());
        $payload = ['optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password', 'consent' => '1',
            'document_version_ids' => array_map(fn ($version) => $version->id, $versions),
            'item_decisions' => [$request->items()->where('resource_id', $resource->id)->value('id') => [
                'decision' => $decision, 'reason' => $decision === 'Rejected' ? 'This office cannot provide the requested equipment.' : null,
            ]]];
        $this->actingAs($actor)->post(route('approvals.approve', $request), $payload)
            ->assertRedirect()->assertSessionHasNoErrors();
    }
}
