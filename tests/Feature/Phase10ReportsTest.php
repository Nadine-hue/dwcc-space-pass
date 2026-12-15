<?php

namespace Tests\Feature;

use App\Http\Controllers\ReservationReportController;
use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\ReservationReportService;
use App\Support\RoleNavigation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase10ReportsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_student_reports_and_csv_are_scoped_and_formula_safe(): void
    {
        $department = Department::firstOrFail();
        $studentRole = Role::where('code', 'student')->firstOrFail();
        $mine = User::factory()->create(['role_id' => $studentRole->id, 'department_id' => $department->id]);
        $other = User::factory()->create(['role_id' => $studentRole->id, 'department_id' => $department->id]);
        $own = $this->equipmentRequest($mine, '=HYPERLINK("unsafe")', 'Approved');
        $foreign = $this->equipmentRequest($other, 'Foreign private activity', 'Approved');

        $this->actingAs($mine)->get(route('reports.index', ['type' => 'Equipment']))
            ->assertOk()->assertSee($own->public_reference)->assertDontSee($foreign->public_reference)
            ->assertSee('=HYPERLINK', false)->assertSee('My Request Summary')
            ->assertSee('Request ID or activity')->assertSee('Facility Requests')->assertSee('Equipment Requests')
            ->assertDontSee('All authorized schools');
        $csv = $this->actingAs($mine)->get(route('reports.export', ['type' => 'Equipment']))->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString($foreign->public_reference, $csv);
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertSame("'\t=1", ReservationReportController::safeCsvCell("\t=1"));
    }

    public function test_manager_rows_and_accountability_use_only_owned_office_and_subtract_lost(): void
    {
        $owned = Office::where('code', 'PROPERTIES')->firstOrFail();
        $foreign = Office::whereKeyNot($owned->id)->whereNotNull('manager_role_id')->firstOrFail();
        $manager = User::factory()->create(['role_id' => $owned->manager_role_id, 'office_id' => $owned->id, 'department_id' => null]);
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => Department::firstOrFail()->id]);
        $request = $this->equipmentRequest($requester, 'Shared equipment activity', 'Approved');
        $ownResource = $this->resource($owned, 'Owned projector');
        $foreignResource = $this->resource($foreign, 'Foreign equipment');
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $ownResource->id, 'requested_quantity' => 5, 'released_quantity' => 5, 'returned_quantity' => 2, 'lost_quantity' => 1]);
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $foreignResource->id, 'requested_quantity' => 3, 'released_quantity' => 3, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $foreignOnly = $this->equipmentRequest($requester, 'Other office only', 'Approved');
        RequestItem::create(['request_id' => $foreignOnly->id, 'resource_id' => $foreignResource->id, 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);

        $report = app(ReservationReportService::class)->results($manager, ['type' => 'Equipment']);
        $this->assertSame(1, $report['counts']['matching']);
        $this->assertStringContainsString('Owned projector', $report['rows'][0][4]);
        $this->assertStringNotContainsString('Foreign equipment', $report['rows'][0][4]);
        $this->assertSame(2, $report['accountability'][0]['outstanding']);
        $this->assertSame(1, $report['accountability'][0]['lost']);
        $this->actingAs($manager)->get(route('reports.index', ['type' => 'Equipment', 'resource' => $foreignResource->id]))->assertForbidden();
    }

    public function test_summary_cards_and_status_distribution_use_filtered_authorized_records(): void
    {
        $department = Department::firstOrFail();
        $studentRole = Role::where('code', 'student')->firstOrFail();
        $student = User::factory()->create(['role_id' => $studentRole->id, 'department_id' => $department->id]);
        $otherStudent = User::factory()->create(['role_id' => $studentRole->id, 'department_id' => $department->id]);

        $this->equipmentRequest($student, 'Submitted summary fixture', 'Submitted');
        $this->equipmentRequest($student, 'Pending summary fixture', 'Pending Approval');
        $this->equipmentRequest($student, 'Awaiting summary fixture', 'Awaiting Requester Decision');
        $this->equipmentRequest($student, 'Approved summary fixture', 'Approved');
        $this->equipmentRequest($student, 'Rejected summary fixture', 'Rejected');
        $this->equipmentRequest($otherStudent, 'Foreign approved summary fixture', 'Approved');

        $report = app(ReservationReportService::class)->results($student, ['type' => 'Equipment']);

        $this->assertSame(5, $report['counts']['matching']);
        $this->assertSame(1, $report['counts']['awaiting_requester']);
        $this->assertSame([
            ['key' => 'matching', 'label' => 'Matching Requests', 'value' => 5],
            ['key' => 'pending', 'label' => 'Pending Approval', 'value' => 2],
            ['key' => 'approved', 'label' => 'Approved', 'value' => 1],
            ['key' => 'rejected', 'label' => 'Rejected', 'value' => 1],
        ], $report['summaryCards']);
        $this->assertSame([
            ['status' => 'Approved', 'count' => 1],
            ['status' => 'Awaiting Requester Decision', 'count' => 1],
            ['status' => 'Pending Approval', 'count' => 1],
            ['status' => 'Rejected', 'count' => 1],
            ['status' => 'Submitted', 'count' => 1],
        ], $report['chartData']['statusDistribution']->all());

        $filtered = app(ReservationReportService::class)->results($student, [
            'type' => 'Equipment', 'status' => 'Approved',
        ]);
        $this->assertSame([
            ['key' => 'matching', 'label' => 'Matching Requests', 'value' => 1],
            ['key' => 'pending', 'label' => 'Pending Approval', 'value' => 0],
            ['key' => 'approved', 'label' => 'Approved', 'value' => 1],
            ['key' => 'rejected', 'label' => 'Rejected', 'value' => 0],
        ], $filtered['summaryCards']);
        $this->assertSame([
            ['status' => 'Approved', 'count' => 1],
        ], $filtered['chartData']['statusDistribution']->all());
    }

    public function test_summary_and_chart_data_are_empty_for_no_matching_records(): void
    {
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
        ]);

        $report = app(ReservationReportService::class)->results($student, ['type' => 'Equipment']);

        $this->assertSame([
            ['key' => 'matching', 'label' => 'Matching Requests', 'value' => 0],
            ['key' => 'pending', 'label' => 'Pending Approval', 'value' => 0],
            ['key' => 'approved', 'label' => 'Approved', 'value' => 0],
            ['key' => 'rejected', 'label' => 'Rejected', 'value' => 0],
        ], $report['summaryCards']);
        $this->assertSame([], $report['chartData']['statusDistribution']->all());
        $this->assertSame([], $report['chartData']['monthlyDistribution']->all());
    }

    public function test_reports_page_renders_filtered_summary_cards_and_charts(): void
    {
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
        ]);
        $approved = $this->equipmentRequest($student, 'Approved chart fixture', 'Approved');
        $this->equipmentRequest($student, 'Rejected chart fixture', 'Rejected');
        $startsAt = Carbon::parse('2024-03-12 10:00:00');
        $approved->forceFill(['starts_at' => $startsAt, 'ends_at' => $startsAt->copy()->addHour()])->save();

        $page = $this->actingAs($student)->get(route('reports.index', [
            'type' => 'Equipment',
            'status' => 'Approved',
        ]))->assertOk();

        $html = $page->getContent();
        foreach ([
            'matching' => 'Matching Requests',
            'pending' => 'Pending Approval',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ] as $key => $label) {
            $this->assertStringContainsString('data-report-summary-card="'.$key.'"', $html);
            $this->assertStringContainsString('>'.$label.'</p>', $html);
        }
        foreach ([
            'matching' => '1',
            'pending' => '0',
            'approved' => '1',
            'rejected' => '0',
        ] as $key => $value) {
            $this->assertMatchesRegularExpression('/data-report-summary-card="'.$key.'".*?<strong>'.$value.'<\/strong>/s', $html);
        }
        $this->assertStringContainsString('<svg class="sp-report-status-chart"', $html);
        $this->assertStringContainsString('aria-label="Approved: 1"', $html);
        $this->assertStringContainsString('March 2024: 1', $html);
        $this->assertStringContainsString('stroke-dasharray=', $html);
        $this->assertStringContainsString('>Mar</text>', $html);
        $this->assertStringContainsString('data-report-chart-toggle-label>Hide Charts</span>', $html);
        $this->assertStringNotContainsString('aria-label="Approved: 1, Rejected: 1"', $html);
        $this->assertStringContainsString('data-kpi-icon="report-clipboard"', $html);
        $this->assertStringContainsString('data-kpi-icon="report-clock"', $html);
        $this->assertStringContainsString('data-kpi-icon="report-approved"', $html);
        $this->assertStringContainsString('data-kpi-icon="report-rejected"', $html);
        $this->assertStringContainsString('class="sp-report-request-datetime">2024-03-12 10:00</td><td class="sp-report-request-datetime">2024-03-12 11:00</td><td class="sp-report-request-status"><span class="sp-badge sp-badge-success">Approved</span>', $html);

        $printed = $this->actingAs($student)->get(route('reports.print', [
            'type' => 'Equipment', 'status' => 'Approved',
        ]))->assertOk()->getContent();
        $this->assertStringContainsString('class="request-datetime">2024-03-12 10:00</td><td class="request-datetime">2024-03-12 11:00</td><td class="request-status"><span class="sp-badge sp-badge-success">Approved</span>', $printed);
        $this->assertStringNotContainsString('<td colspan="9">No matching requests.</td>', $printed);
    }

    public function test_long_status_label_is_on_a_separate_svg_line_from_its_bar(): void
    {
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
        ]);
        $this->equipmentRequest($student, 'Awaiting decision chart fixture', 'Awaiting Requester Decision');

        $html = $this->actingAs($student)->get(route('reports.index', ['type' => 'Equipment']))
            ->assertOk()->getContent();

        $this->assertStringContainsString('aria-label="Awaiting Requester Decision: 1"', $html);
        $this->assertStringContainsString('Awaiting Requester Decision</span>', $html);
        $this->assertStringContainsString('stroke="#c7982c"', $html);
    }

    public function test_reports_page_keeps_zero_cards_and_shows_empty_chart_states(): void
    {
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
        ]);

        $html = $this->actingAs($student)->get(route('reports.index', ['type' => 'Equipment']))
            ->assertOk()->getContent();

        $this->assertSame(4, substr_count($html, 'data-report-summary-card='));
        $this->assertSame(4, substr_count($html, '<strong>0</strong>'));
        $this->assertSame(2, substr_count($html, 'class="sp-report-chart-empty"'));
        $this->assertStringContainsString('No requests match the current report filters.', $html);
        $this->assertStringContainsString('<td colspan="10">No matching requests.</td>', $html);
        $this->assertStringNotContainsString('class="sp-report-status-chart"', $html);
    }

    public function test_monthly_distribution_uses_filtered_start_months_without_parent_duplicates(): void
    {
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
        ]);
        $facility = $this->facilityRequest($student, 'Monthly parent fixture', 'Approved');
        $february = $this->equipmentRequest($student, 'February linked equipment fixture', 'Approved');
        $march = $this->equipmentRequest($student, 'March linked equipment fixture', 'Approved');
        $may = $this->equipmentRequest($student, 'May linked equipment fixture', 'Approved');

        foreach ([
            [$facility, '2024-02-10 09:00:00'],
            [$february, '2024-02-11 09:00:00'],
            [$march, '2024-03-12 10:00:00'],
            [$may, '2024-05-16 11:00:00'],
        ] as [$request, $start]) {
            $startsAt = Carbon::parse($start);
            $request->forceFill(['starts_at' => $startsAt, 'ends_at' => $startsAt->copy()->addHour()])->save();
        }
        $march->update(['parent_request_id' => $facility->id]);

        $report = app(ReservationReportService::class)->results($student, [
            'type' => 'Equipment', 'from' => '2024-03-01', 'to' => '2024-05-31',
        ]);

        $this->assertSame(2, $report['counts']['matching']);
        $this->assertEqualsCanonicalizing([$march->id, $may->id], $report['records']->pluck('id')->all());
        $this->assertSame([
            ['month' => '2024-03', 'count' => 1],
            ['month' => '2024-05', 'count' => 1],
        ], $report['chartData']['monthlyDistribution']->all());
        $this->assertSame(['2024-03' => 1, '2024-05' => 1], $report['monthlyTrend']->all());
    }

    public function test_system_administrator_can_read_reservation_reports_through_read_only_routes(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
        ]);
        $requester = User::factory()->create();
        $record = $this->equipmentRequest($requester, 'System report fixture', 'Approved');
        $otherDepartment = Department::whereKeyNot($requester->department_id)->firstOrFail();
        $otherRequester = User::factory()->create(['department_id' => $otherDepartment->id]);
        $otherRecord = $this->equipmentRequest($otherRequester, 'System-wide second report fixture', 'Rejected');
        $facility = $this->facilityRequest($requester, 'System facility report fixture', 'Approved');
        $lightsSounds = Office::where('code', 'LIGHTS_SOUNDS')->firstOrFail();
        $service = $this->serviceRequest(
            $requester,
            $this->serviceResource($lightsSounds, 'System report service'),
            'System service report fixture',
            'Approved',
        );

        $page = $this->actingAs($admin)->get(route('reports.index', ['type' => 'Equipment']));
        $page->assertOk()->assertSee('Reservation Reports')->assertSee($record->public_reference);
        $this->assertStringContainsString('href="'.route('reports.index').'"', $page->getContent());
        $this->assertTrue(RoleNavigation::allows($admin, 'system-reports'));
        $systemWide = app(ReservationReportService::class)->results($admin, ['type' => 'Equipment']);
        $this->assertSame(2, $systemWide['summaryCards'][0]['value']);
        $this->assertSame(1, $systemWide['summaryCards'][2]['value']);
        $this->assertSame(1, $systemWide['summaryCards'][3]['value']);
        $this->assertSame([
            ['status' => 'Approved', 'count' => 1],
            ['status' => 'Rejected', 'count' => 1],
        ], $systemWide['chartData']['statusDistribution']->all());

        $this->get(route('reports.index', ['type' => 'Facility']))
            ->assertOk()->assertSee($facility->public_reference);

        $csv = $this->get(route('reports.export', ['type' => 'Equipment']))->assertOk()->streamedContent();
        $this->assertStringContainsString($record->public_reference, $csv);
        $this->get(route('reports.print', ['type' => 'Equipment']))
            ->assertOk()->assertSee($record->public_reference);
        $this->get(route('reports.index', ['type' => 'Service']))
            ->assertOk()->assertSee($service->public_reference);

        $this->post('/reports')->assertMethodNotAllowed();
    }

    public function test_system_administrator_reservation_pagination_stays_on_the_authorized_report_route(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
        ]);
        $requester = User::factory()->create();
        foreach (range(1, 7) as $index) {
            $this->facilityRequest($requester, 'Admin route pagination fixture '.$index, 'Approved');
        }

        $response = $this->actingAs($admin)->get(route('admin.reports.reservations', ['type' => 'Facility']))
            ->assertOk();

        $this->assertStringContainsString(
            'href="'.route('admin.reports.reservations', ['type' => 'Facility', 'page' => 2]).'"',
            $response->getContent(),
        );
    }

    public function test_lights_sounds_service_reports_are_scoped_across_page_csv_and_print(): void
    {
        $lightsSounds = Office::where('code', 'LIGHTS_SOUNDS')->firstOrFail();
        $otherOffice = Office::whereKeyNot($lightsSounds->id)->whereNotNull('manager_role_id')->firstOrFail();
        $manager = User::factory()->create([
            'role_id' => Role::where('code', 'isso_lights_sounds')->firstOrFail()->id,
            'office_id' => $lightsSounds->id,
            'department_id' => null,
        ]);
        $requester = User::factory()->create();
        $ownedService = $this->serviceResource($lightsSounds, 'Owned sound service');
        $foreignService = $this->serviceResource($otherOffice, 'Foreign service');
        $owned = $this->serviceRequest($requester, $ownedService, 'Lights and Sounds service', 'Approved');
        $foreign = $this->serviceRequest($requester, $foreignService, 'Foreign office service', 'Approved');
        $filters = ['type' => 'Service', 'resource' => $ownedService->id, 'status' => 'Approved'];

        $this->assertArrayHasKey('Service', app(ReservationReportService::class)->availableTypes($manager));
        $summary = app(ReservationReportService::class)->results($manager, $filters);
        $this->assertSame(1, $summary['summaryCards'][0]['value']);
        $this->assertSame([['status' => 'Approved', 'count' => 1]], $summary['chartData']['statusDistribution']->all());
        $this->assertSame(1, $summary['chartData']['monthlyDistribution'][0]['count']);

        $page = $this->actingAs($manager)->get(route('reports.index', $filters));
        $page->assertOk()->assertSee($owned->public_reference)->assertDontSee($foreign->public_reference);

        $csv = $this->get(route('reports.export', $filters))->assertOk()->streamedContent();
        $this->assertStringContainsString($owned->public_reference, $csv);
        $this->assertStringNotContainsString($foreign->public_reference, $csv);

        $this->get(route('reports.print', $filters))
            ->assertOk()->assertSee($owned->public_reference)->assertDontSee($foreign->public_reference);
    }

    public function test_report_search_filter_is_preserved_by_pagination_export_and_print(): void
    {
        $student = User::factory()->create([
            'role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => Department::firstOrFail()->id,
        ]);
        $matches = collect(range(1, 7))->map(fn (int $index) => $this->equipmentRequest(
            $student,
            'Pagination needle '.$index,
            'Approved',
        ));
        $unmatched = $this->equipmentRequest($student, 'Different report search term', 'Approved');
        $filters = ['type' => 'Equipment', 'search' => 'Pagination needle'];

        $firstPage = $this->actingAs($student)->get(route('reports.index', $filters))
            ->assertOk()->assertSee($matches->last()->public_reference)
            ->assertDontSee($matches->first()->public_reference)->assertDontSee($unmatched->public_reference);
        $this->assertSame(7, $firstPage->viewData('paginator')->total());
        $this->assertSame(6, $firstPage->viewData('paginator')->count());
        $this->assertStringContainsString('search=Pagination', $firstPage->getContent());

        $this->get(route('reports.index', $filters + ['page' => 2]))
            ->assertOk()->assertSee($matches->first()->public_reference)
            ->assertDontSee($matches->last()->public_reference)->assertDontSee($unmatched->public_reference);

        $csv = $this->get(route('reports.export', $filters))->assertOk()->streamedContent();
        foreach ($matches as $match) {
            $this->assertStringContainsString($match->public_reference, $csv);
        }
        $this->assertStringNotContainsString($unmatched->public_reference, $csv);

        $print = $this->get(route('reports.print', $filters))->assertOk();
        $print->assertSee($matches->first()->public_reference)->assertSee($matches->last()->public_reference)
            ->assertDontSee($unmatched->public_reference);
    }

    public function test_vpa_cannot_access_service_reports_through_any_report_endpoint(): void
    {
        $vpa = User::factory()->create([
            'role_id' => Role::where('code', 'vpa')->firstOrFail()->id,
        ]);
        $requester = User::factory()->create();
        $facility = $this->facilityRequest($requester, 'VPA visible facility fixture', 'Approved');
        $linkedEquipment = $this->equipmentRequest($requester, 'VPA visible linked equipment fixture', 'Approved');
        $linkedEquipment->update(['parent_request_id' => $facility->id]);
        $standaloneEquipment = $this->equipmentRequest($requester, 'VPA hidden standalone equipment fixture', 'Approved');

        $this->assertArrayNotHasKey('Service', app(ReservationReportService::class)->availableTypes($vpa));
        $this->actingAs($vpa)->get(route('reports.index', ['type' => 'Facility']))
            ->assertOk()->assertSee($facility->public_reference)->assertDontSee('Technical Service Reports');
        $this->get(route('reports.index', ['type' => 'Equipment']))
            ->assertOk()->assertSee($linkedEquipment->public_reference)
            ->assertDontSee($standaloneEquipment->public_reference);
        $this->get(route('reports.index', ['type' => 'Service']))->assertForbidden();
        $this->get(route('reports.export', ['type' => 'Service']))->assertForbidden();
        $this->get(route('reports.print', ['type' => 'Service']))->assertForbidden();
    }

    public function test_department_reviewers_keep_facility_and_linked_equipment_report_scopes(): void
    {
        $department = Department::firstOrFail();
        $otherDepartment = Department::whereKeyNot($department->id)->firstOrFail();
        $requester = User::factory()->create(['department_id' => $department->id]);
        $otherRequester = User::factory()->create(['department_id' => $otherDepartment->id]);
        $facility = $this->facilityRequest($requester, 'Department facility report fixture', 'Approved');
        $foreignFacility = $this->facilityRequest($otherRequester, 'Foreign department facility fixture', 'Approved');
        $linked = $this->equipmentRequest($requester, 'Department linked equipment fixture', 'Approved');
        $linked->update(['parent_request_id' => $facility->id]);
        $foreignLinked = $this->equipmentRequest($otherRequester, 'Foreign linked equipment fixture', 'Approved');
        $foreignLinked->update(['parent_request_id' => $foreignFacility->id]);

        foreach (['adviser', 'dean'] as $roleCode) {
            $reviewer = User::factory()->create([
                'role_id' => Role::where('code', $roleCode)->firstOrFail()->id,
                'department_id' => $department->id,
            ]);

            $facilityReport = $this->actingAs($reviewer)->get(route('reports.index', ['type' => 'Facility']))
                ->assertOk()->assertSee($facility->public_reference)
                ->assertDontSee($foreignFacility->public_reference);
            $this->assertSame(1, $facilityReport->viewData('summaryCards')[0]['value']);
            $this->assertSame([['status' => 'Approved', 'count' => 1]],
                $facilityReport->viewData('chartData')['statusDistribution']->all());

            $equipmentReport = $this->get(route('reports.index', ['type' => 'Equipment']))
                ->assertOk()->assertSee($linked->public_reference)
                ->assertDontSee($foreignLinked->public_reference);
            $this->assertSame(1, $equipmentReport->viewData('summaryCards')[0]['value']);
            $this->assertSame([['status' => 'Approved', 'count' => 1]],
                $equipmentReport->viewData('chartData')['statusDistribution']->all());
        }
    }

    public function test_dean_can_read_own_standalone_equipment_reports_without_foreign_requests(): void
    {
        $department = Department::firstOrFail();
        $otherDepartment = Department::whereKeyNot($department->id)->firstOrFail();
        $dean = User::factory()->create([
            'role_id' => Role::where('code', 'dean')->firstOrFail()->id,
            'department_id' => $department->id,
        ]);
        $otherRequester = User::factory()->create(['department_id' => $otherDepartment->id]);
        $ownRequest = $this->equipmentRequest($dean, 'Dean own equipment request', 'Approved');
        $foreignRequest = $this->equipmentRequest($otherRequester, 'Foreign equipment request', 'Approved');

        $response = $this->actingAs($dean)->get(route('reports.index', ['type' => 'Equipment']))
            ->assertOk()->assertSee($ownRequest->public_reference)
            ->assertDontSee($foreignRequest->public_reference);

        $this->assertSame(1, $response->viewData('summaryCards')[0]['value']);
    }

    public function test_status_date_filters_and_print_escape_activity_text(): void
    {
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => Department::firstOrFail()->id]);
        $approved = $this->equipmentRequest($student, '<script>alert(1)</script>', 'Approved');
        $this->equipmentRequest($student, 'Rejected activity', 'Rejected');

        $response = $this->actingAs($student)->get(route('reports.print', ['type' => 'Equipment', 'status' => 'Approved', 'from' => today()->toDateString(), 'to' => today()->addDay()->toDateString()]));
        $response->assertOk()->assertSee($approved->public_reference)->assertDontSee('Rejected activity')
            ->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->actingAs($student)->getJson(route('reports.index', ['type' => 'Service']))->assertForbidden();
    }

    private function equipmentRequest(User $requester, string $title, string $status): SpaceRequest
    {
        return SpaceRequest::create([
            'public_reference' => 'RPT-'.Str::upper(Str::random(12)), 'type' => 'Equipment',
            'requester_id' => $requester->id, 'department_id' => $requester->department_id,
            'title' => $title, 'purpose' => $title, 'starts_at' => now()->addHours(2),
            'ends_at' => now()->addDay(), 'applied_on' => today(), 'status' => $status,
            'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => 'student',
            'department_snapshot' => $requester->department?->code ?? '', 'optimistic_version' => 0,
        ]);
    }

    private function facilityRequest(User $requester, string $title, string $status): SpaceRequest
    {
        return SpaceRequest::create([
            'public_reference' => 'RPT-'.Str::upper(Str::random(12)), 'type' => 'Facility',
            'requester_id' => $requester->id, 'department_id' => $requester->department_id,
            'title' => $title, 'purpose' => $title, 'starts_at' => now()->addHours(2),
            'ends_at' => now()->addDay(), 'applied_on' => today(), 'status' => $status,
            'requester_name_snapshot' => $requester->name, 'requester_role_snapshot' => $requester->role?->code,
            'department_snapshot' => $requester->department?->code ?? '', 'optimistic_version' => 0,
        ]);
    }

    private function resource(Office $office, string $name): Resource
    {
        return Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment', 'name' => $name,
            'code' => 'RPT-'.Str::upper(Str::random(10)), 'total_quantity' => 20,
            'unavailable_quantity' => 0, 'active' => true]);
    }

    private function serviceResource(Office $office, string $name): Resource
    {
        return Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Service', 'name' => $name,
            'code' => 'RPT-'.Str::upper(Str::random(10)), 'active' => true]);
    }

    private function serviceRequest(User $requester, Resource $service, string $title, string $status): SpaceRequest
    {
        return SpaceRequest::create([
            'public_reference' => 'RPT-'.Str::upper(Str::random(12)), 'type' => 'Service',
            'requester_id' => $requester->id, 'department_id' => $requester->department_id,
            'service_resource_id' => $service->id, 'title' => $title, 'purpose' => $title,
            'starts_at' => now()->addHours(2), 'ends_at' => now()->addDay(), 'applied_on' => today(),
            'status' => $status, 'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => $requester->role?->code,
            'department_snapshot' => $requester->department?->code ?? '', 'optimistic_version' => 0,
        ]);
    }
}
