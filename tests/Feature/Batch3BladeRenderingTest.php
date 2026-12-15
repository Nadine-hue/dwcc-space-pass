<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\EquipmentAccountabilityService;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

final class Batch3BladeRenderingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_multi_office_return_only_details_render_without_attendance_or_no_show_and_scope_incidents(): void
    {
        $owner = $this->user('student');
        $isso = $this->manager('ISSO');
        $comlab = $this->manager('COMLAB');
        $request = $this->reservation($owner);
        $chair = $this->equipment($request, $isso, 'Chair', 2);
        $keyboard = $this->equipment($request, $comlab, 'Keyboard', 2);
        $this->recordApproval($request, $isso);
        $this->recordApproval($request, $comlab);
        $request->events()->create([
            'event_type' => 'workflow.initialized', 'occurred_at' => now(),
            'details' => ['workflow_round' => 1, 'route' => [[
                'key' => 'equipment_owners', 'mode' => 'parallel',
                'reviewers' => collect([$isso, $comlab])->map(fn (User $manager) => [
                    'role' => $manager->role->code, 'office_id' => $manager->office_id,
                    'office_name' => $manager->office->name,
                ])->all(),
            ]]],
        ]);
        $this->returnEquipment($chair, $isso, 'Damaged', 'Chair leg bent during use.');
        $this->returnEquipment($keyboard, $comlab, 'Lost', 'COMLAB private incident detail.');

        $historyUrl = route('requests.show', ['request' => $request, 'from' => 'history']);
        $details = $this->actingAs($isso)->get($historyUrl)->assertOk()
            ->assertSee('Back to history')->assertSee('Equipment accountability')
            ->assertSee('Never Collected')->assertSee('Outstanding')->assertSee('Chair leg bent during use.')
            ->assertDontSee('Keyboard')->assertSee('COMLAB')->assertSee('ISSO')
            ->assertSee('Independent owner reviews')->assertSee('1 of 1 stages complete')
            ->assertDontSee('COMLAB private incident detail.')
            ->assertDontSee('Record attendance')->assertDontSee('Record attended')
            ->assertDontSee('Facility condition reports')->assertDontSee('Record no-show');
        $this->assertClean($details);
        $this->assertClean($this->get(route('approvals.show', ['request' => $request, 'from' => 'history']))
            ->assertOk()->assertSee('Back to history')->assertDontSee('COMLAB private incident detail.'));
        $document = new DOMDocument;
        $document->loadHTML($details->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $totals = $xpath->query('//table[contains(@class, "sp-accountability-table")]/tfoot//td');
        $this->assertSame(['2', '0', '1', '0', '0', '1'], array_map(fn ($cell) => trim($cell->textContent), iterator_to_array($totals)));
        $summary = $xpath->query('//dl[@class="sp-accountability-summary"]/div/dd');
        $this->assertSame(['2', '1', '1', '1'], array_map(fn ($cell) => trim($cell->textContent), iterator_to_array($summary)));
        $headers = $xpath->query('//table[contains(@class, "sp-accountability-table")]/thead//th');
        $this->assertSame(['Equipment', 'Status', 'Qty.', 'Good', 'Damaged', 'Lost', 'Never Collected', 'Outstanding'],
            array_map(fn ($cell) => trim($cell->textContent), iterator_to_array($headers)));
        $this->assertSame(1, $xpath->query('//details[summary="Accountability history" and not(@open)]')->length);
        $this->assertSame(0, $xpath->query('//table[contains(@class, "sp-accountability-table")]//th[text()="Allocated"]')->length);
        $this->assertSame('Approved', $request->fresh()->status);
        $this->post(route('requests.attendance-no-show', $request), [
            'password' => 'password', 'notes' => 'Reported as not present.',
        ])->assertSessionHasErrors(['request' => 'No-show cannot be recorded after actual usage, a return, or a loss is recorded.']);
        $this->post(route('requests.attendance', $request), ['password' => 'password'])->assertForbidden();
        $this->assertSame('Pending', $request->fresh()->attendance_status);

        $ownerPage = $this->actingAs($owner)->get($historyUrl)->assertOk()
            ->assertSee('Keyboard')->assertSee('COMLAB private incident detail.')->assertDontSee('Record no-show');
        $this->assertClean($ownerPage);
        $document->loadHTML($ownerPage->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $summary = (new DOMXPath($document))->query('//dl[@class="sp-accountability-summary"]/div/dd');
        $this->assertSame(['4', '2', '2', '2'], array_map(fn ($cell) => trim($cell->textContent), iterator_to_array($summary)));
        $this->assertClean($this->actingAs($this->user('system_administrator'))->get($historyUrl)->assertOk()
            ->assertSee('COMLAB private incident detail.')->assertDontSee('Record no-show'));
        $this->actingAs($this->manager('PROPERTIES'))->get($historyUrl)->assertForbidden();
    }

    public function test_completed_standalone_pages_distinguish_incidents_and_never_collected_quantities(): void
    {
        $owner = $this->user('student');
        $manager = $this->manager('PROPERTIES');
        foreach (['Good', 'Damaged'] as $condition) {
            $request = $this->reservation($owner);
            $item = $this->equipment($request, $manager, 'Inspection test item', 2);
            $this->returnEquipment($item, $manager, $condition, 'Inspection found a damaged housing.');
            app(EquipmentAccountabilityService::class)->reconcileNeverCollected($manager, $item, [
                'quantity' => 1, 'optimistic_version' => $request->fresh()->optimistic_version,
                'password' => 'password', 'idempotency_key' => (string) Str::uuid(),
                'notes' => 'Confirmed one unit was never collected.',
            ]);
            $this->assertSame('Completed', $request->fresh()->status);
            $details = $this->actingAs($owner)->get(route('requests.show', $request))->assertOk()
                ->assertSee('Accounted')
                ->assertSee('Never Collected')->assertDontSee('Record attendance')
                ->assertDontSee('Facility condition reports')->assertDontSee('Record no-show');
            if ($condition === 'Damaged') {
                $details->assertSee('With Incident')->assertSee('Unresolved incident')->assertSee('Inspection found a damaged housing.');
            } else {
                $details->assertSee('Completed')->assertDontSee('Unresolved incident')->assertDontSee('Incident history');
            }
            $this->assertClean($details);
        }
    }

    public function test_eligible_no_show_has_protected_form_and_rechecks_authority_password_and_usage(): void
    {
        $owner = $this->user('student');
        $isso = $this->manager('ISSO');
        $request = $this->reservation($owner);
        $item = $this->equipment($request, $isso, 'Unused speaker');
        $this->recordApproval($request, $isso);
        $url = route('requests.attendance-no-show', $request);
        $data = ['password' => 'password', 'notes' => 'The requester did not collect the equipment.'];

        $page = $this->actingAs($isso)->get(route('requests.show', $request))->assertOk()
            ->assertSee('Record no-show')->assertDontSee('Record attended');
        $this->assertClean($page);
        $this->assertPasswordForm($page, $url);
        $inspect = $this->get(route('equipment-accountability.show', $item))->assertOk();
        $this->assertClean($inspect);
        $this->assertPasswordForm($inspect, route('equipment-accountability.return', $item));
        $this->actingAs($this->manager('COMLAB'))->post($url, $data)->assertForbidden();
        $this->actingAs($owner)->post($url, $data)->assertForbidden();
        $this->actingAs($isso)->post($url, [...$data, 'password' => 'incorrect'])->assertSessionHasErrors('password');

        $request->update(['attendance_status' => 'Attended']);
        $this->get(route('requests.show', $request))->assertOk()->assertDontSee('Record no-show');
        $this->post($url, $data)->assertForbidden();
        $request->update(['attendance_status' => 'Pending']);
        $item->update(['released_quantity' => 1]);
        $this->get(route('requests.show', $request))->assertOk()->assertDontSee('Record no-show');
        $this->post($url, $data)->assertSessionHasErrors([
            'request' => 'No-show cannot be recorded while equipment custody remains outstanding.',
        ]);
        $item->update(['released_quantity' => 0]);

        // Laravel bypasses CSRF during ordinary feature tests. Enable normal middleware behavior.
        $this->app->instance('env', 'local');
        $this->post($url, $data)->assertStatus(419);
        $this->assertSame('Approved', $request->fresh()->status);
        $token = Str::random(40);
        $this->withSession(['_token' => $token])->post($url, [...$data, '_token' => $token])
            ->assertRedirect(route('requests.show', $request))->assertSessionHasNoErrors();
        $this->assertSame('No Show', $request->fresh()->attendance_status);
    }

    public function test_facility_and_combined_reservations_keep_scoped_attendance_and_inspections(): void
    {
        $owner = $this->user('student');
        $isso = $this->manager('ISSO');
        $properties = $this->manager('PROPERTIES');
        foreach ([false, true] as $combined) {
            $facility = $this->resource($isso, 'Facility', 'Auditorium', 1);
            $request = $this->reservation($owner, $facility);
            $this->recordApproval($request, $isso);
            if ($combined) {
                $child = $this->reservation($owner);
                $child->update(['parent_request_id' => $request->id]);
                $this->equipment($child, $properties, 'Combined reservation speakers');
            }
            $details = route('requests.show', $request);
            $conditionUrl = route('requests.condition-logs.store', $request);
            $page = $this->actingAs($isso)->get($details)->assertOk()
                ->assertSee('Record attendance')->assertSee('Record no-show')
                ->assertSee('Facility condition reports')->assertSee('Before use')->assertSee('After use');
            if ($combined) $page->assertSee('Combined reservation speakers');
            $this->assertClean($page);
            $this->assertPasswordForm($page, $conditionUrl);
            $this->assertPasswordForm($page, route('requests.attendance', $request));

            $this->actingAs($owner)->get($details)->assertOk()
                ->assertSee('Facility condition reports')->assertDontSee('Record condition report')->assertDontSee('Record attendance');
            $this->actingAs($isso)->post($conditionUrl, [
                'resource_id' => $facility->id, 'phase' => 'before', 'condition' => 'Good', 'password' => 'password',
                'notes' => 'Before-use inspection recorded.',
            ])->assertRedirect($details)->assertSessionHasNoErrors();
            $this->get($details)->assertOk()->assertSee('Before-use inspection recorded.')->assertSee('Record no-show');
            $this->actingAs($isso)->post($conditionUrl, [
                'resource_id' => $facility->id, 'phase' => 'after', 'condition' => 'Good', 'password' => 'password',
                'notes' => 'Post-use inspection recorded.',
            ])->assertRedirect($details)->assertSessionHasNoErrors();
            $this->assertClean($this->get($details)->assertOk()
                ->assertSee('Post-use inspection recorded.')->assertDontSee('Record no-show'));
            $this->post(route('requests.attendance-no-show', $request), [
                'password' => 'password', 'notes' => 'No usage was recorded.',
            ])->assertSessionHasErrors('request');
            $this->assertSame('Approved', $request->fresh()->status);
            if ($combined) {
                $this->post(route('requests.attendance', $request), ['password' => 'password'])
                    ->assertRedirect($details)->assertSessionHasNoErrors();
                $this->assertSame('Attended', $request->fresh()->attendance_status);
            }
        }
    }

    public function test_rejected_and_revision_feedback_and_user_written_template_like_text_render_safely(): void
    {
        $owner = $this->user('student');
        foreach (['Rejected' => 'rejection_reason', 'Returned for Revision' => 'revision_reason'] as $status => $field) {
            $request = $this->reservation($owner);
            $request->update(['status' => $status, $field => 'Please correct the stated purpose.']);
            $page = $this->actingAs($owner)->get(route('requests.show', $request))->assertOk()
                ->assertSee('Reviewer feedback')->assertSee($status)->assertSee('Please correct the stated purpose.');
            $this->assertClean($page);
            if ($status === 'Returned for Revision') $page->assertSee('Edit and Resubmit Request');
        }

        $request->update(['purpose' => '<script>Example</script> {{ $example }}']);
        $this->get(route('requests.show', $request))->assertOk()
            ->assertSee('<script>Example</script> {{ $example }}')
            ->assertDontSee('<script>Example</script>', false);
    }

    public function test_incident_recovery_and_resource_modals_render_for_authorized_personnel_and_not_read_only_admin(): void
    {
        $manager = $this->manager('PROPERTIES');
        $request = $this->reservation($this->user('student'));
        $item = $this->equipment($request, $manager, 'Recovery fixture');
        $this->returnEquipment($item, $manager, 'Lost', 'Unit not present during inspection.');
        $incident = $item->incidents()->firstOrFail();
        $details = route('equipment-accountability.show', $item);
        $recover = route('equipment-accountability.recover', $incident);

        $page = $this->actingAs($manager)->get($details)->assertOk()->assertSee('Confirm Recovery');
        $this->assertClean($page);
        $this->assertPasswordForm($page, $recover);
        $this->assertClean($this->get(route('equipment-accountability.index', ['view' => 'incidents', 'q' => 'Recovery fixture']))
            ->assertOk()->assertSee('Recovery fixture'));
        $this->assertClean($this->actingAs($this->user('system_administrator'))->get($details)
            ->assertOk()->assertDontSee('Confirm Recovery'));
        $this->actingAs($this->manager('ISSO'))->get($details)->assertForbidden();

        $this->actingAs($manager);
        $resource = $this->resource($manager, 'Equipment', 'Status modal fixture', 1);
        foreach ([true => 'Deactivate Equipment', false => 'Reactivate Equipment'] as $active => $label) {
            $resource->update(['active' => (bool) $active]);
            $this->assertClean($this->get(route('resources.show', $resource))->assertOk()->assertSee($label));
        }
    }

    public function test_role_scoped_module_pages_render_without_template_code(): void
    {
        $this->assertClean($this->get(route('login'))->assertOk()->assertSee('Sign in'));
        $this->assertClean($this->get(route('register'))->assertOk()->assertSee('Create'));
        $this->assertClean($this->get(route('password.request'))->assertOk());

        foreach ([
            [$this->user('student'), ['dashboard', 'requests.index', 'requests.drafts', 'requests.reservations.create',
                'requests.facilities.create', 'requests.equipment.create', 'calendar', 'notifications.index', 'appeals.index',
                'account.profile', 'account.signature']],
            [$this->manager('ISSO'), ['dashboard', 'approvals.index', 'approvals.history', 'schedule', 'reports.index',
                'reports.print', 'resources.index', 'resources.collections.index']],
            [$this->user('system_administrator'), ['dashboard', 'admin.users.index', 'admin.users.create', 'admin.departments.index',
                'admin.departments.create', 'admin.offices.index', 'admin.offices.create', 'admin.deactivation-requests.index']],
            [$this->user('vpa'), ['admin.audit.index']],
        ] as [$actor, $routes]) {
            $this->actingAs($actor);
            foreach ($routes as $name) {
                $this->assertClean($this->get(route($name))->assertOk(), $name);
            }
        }
    }

    public function test_production_debug_disabled_errors_do_not_expose_exception_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/__test/render-error', fn () => throw new \RuntimeException('Private diagnostic marker'));
        $this->get('/__test/render-error')->assertStatus(500)->assertSee('Server Error')
            ->assertDontSee('Private diagnostic marker')->assertDontSee(base_path())->assertDontSee('Stack trace');
        $this->get('/__test/nonexistent')->assertNotFound()->assertSee('Not Found')->assertDontSee(base_path());
    }

    private function assertClean(TestResponse $response, string $page = 'details'): void
    {
        $html = $response->getContent();
        $this->assertSame(0, preg_match('/@(?:php|endphp|if|elseif|else|endif|foreach|endforeach|forelse|endforelse|csrf|endcan|can)[A-Za-z_]*\b|\{\{\s*\$|\{!!|->merge\(collect\(/', $html),
            'Unprocessed template code in the rendered response.');
        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        foreach ((new DOMXPath($document))->query('//form[translate(@method, "POST", "post")="post"]') as $form) {
            $this->assertTrue($this->hasCsrfToken($form), $page.' POST form missing a hidden CSRF token: '
                .$form->getAttribute('id').' '.parse_url($form->getAttribute('action'), PHP_URL_PATH));
        }
    }

    private function hasCsrfToken(\DOMElement $form): bool
    {
        foreach ($form->getElementsByTagName('input') as $input) {
            if ($input->getAttribute('name') === '_token' && $input->getAttribute('type') === 'hidden' && $input->getAttribute('value') !== '') return true;
        }
        return false;
    }

    private function assertPasswordForm(TestResponse $response, string $url): void
    {
        $document = new DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $forms = $xpath->query('//form[@action="'.$url.'" and @method="POST"]');
        $this->assertSame(1, $forms->length);
        $this->assertTrue($this->hasCsrfToken($forms->item(0)));
        $this->assertSame(1, $xpath->query('.//input[@type="password" and @name="password" and @required]', $forms->item(0))->length);
    }

    private function user(string $role): User
    {
        return User::factory()->create([
            'role_id' => Role::where('code', $role)->firstOrFail()->id,
            'department_id' => $role === 'student' ? Department::where('active', true)->firstOrFail()->id : null,
        ]);
    }

    private function manager(string $code): User
    {
        $office = Office::where('code', $code)->firstOrFail();
        return User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id]);
    }

    private function reservation(User $owner, ?Resource $facility = null): SpaceRequest
    {
        return SpaceRequest::create([
            'public_reference' => 'B3-VIEW-'.Str::random(10), 'type' => $facility ? 'Facility' : 'Equipment',
            'requester_id' => $owner->id, 'department_id' => $owner->department_id,
            'facility_resource_id' => $facility?->id, 'title' => 'Rendering regression reservation',
            'purpose' => 'Verify complete request rendering.', 'starts_at' => now()->subHour(), 'ends_at' => now()->addHour(),
            'applied_on' => today(), 'status' => 'Approved', 'workflow_status' => 'Booked',
            'lifecycle_status' => 'Ongoing Due Process', 'attendance_status' => 'Pending',
            'requester_name_snapshot' => $owner->name, 'requester_role_snapshot' => 'student',
            'department_snapshot' => $owner->department->code,
        ]);
    }

    private function equipment(SpaceRequest $request, User $manager, string $name, int $quantity = 1): RequestItem
    {
        return $request->items()->create([
            'resource_id' => $this->resource($manager, 'Equipment', $name, $quantity)->id, 'requested_quantity' => $quantity,
        ]);
    }

    private function resource(User $manager, string $kind, string $name, int $quantity): Resource
    {
        return Resource::forceCreate([
            'office_id' => $manager->office_id, 'kind' => $kind, 'name' => $name, 'code' => 'VIEW-'.Str::random(8),
            'total_quantity' => $quantity, 'unavailable_quantity' => 0, 'active' => true,
        ]);
    }

    private function returnEquipment(RequestItem $item, User $manager, string $condition, string $notes): void
    {
        app(EquipmentAccountabilityService::class)->receive($manager, $item, [
            'quantity' => 1, 'optimistic_version' => $item->request()->firstOrFail()->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'condition' => $condition,
            'damage_usable' => false, 'notes' => $notes, 'password' => 'password',
        ]);
    }

    private function recordApproval(SpaceRequest $request, User $manager): void
    {
        $action = $request->approvalActions()->create([
            'actor_id' => $manager->id, 'action_type' => 'approve', 'stage_key' => 'equipment_owners',
            'workflow_round' => 1, 'revision_number' => 1, 'consent_text_version' => 'test-v1',
            'consent_snapshot' => 'Recorded fixture approval', 'reauthenticated_at' => now(),
            'confirmed_at' => now(), 'request_lock_version' => 0, 'outcome' => 'success',
        ]);
        $request->approvals()->create([
            'actor_id' => $manager->id, 'role_id' => $manager->role_id, 'decision' => 'Approved',
            'approval_action_id' => $action->id, 'stage_key' => 'equipment_owners',
            'workflow_round' => 1, 'revision_number' => 1, 'occurred_at' => now(),
        ]);
    }
}
