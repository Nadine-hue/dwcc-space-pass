<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Support\RoleNavigation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Phase41DashboardRegressionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_service_navigation_is_removed_and_direct_service_modules_are_denied(): void
    {
        foreach (Role::query()->get() as $role) {
            $user = User::factory()->create([
                'email' => 'phase41-service-'.$role->code.'@dwcc.edu.ph',
                'role_id' => $role->id,
            ]);

            $keys = array_column(RoleNavigation::for($user), 'key');
            $this->assertNotContains('technical-services', $keys);
            $this->assertNotContains('service-requests', $keys);
        }

        $user = User::factory()->create(['email' => 'phase41-service-denied@dwcc.edu.ph']);
        $this->actingAs($user)->get('/dashboard?module=technical-services')->assertForbidden();
        $this->actingAs($user)->get('/dashboard?module=service-requests')->assertForbidden();
    }

    public function test_student_visibility_is_scoped_and_upcoming_department_reviewers_need_an_active_stage(): void
    {
        $it = Department::where('code', 'IT')->firstOrFail();
        $accountancy = Department::where('code', 'ACCT')->firstOrFail();
        $student = User::factory()->create(['email' => 'phase41-visibility-student@dwcc.edu.ph', 'department_id' => $it->id]);
        $otherStudent = User::factory()->create(['email' => 'phase41-visibility-other@dwcc.edu.ph', 'department_id' => $accountancy->id]);
        $adviser = User::factory()->create([
            'email' => 'phase41-visibility-adviser@dwcc.edu.ph',
            'role_id' => Role::where('code', 'adviser')->value('id'),
            'department_id' => $it->id,
        ]);
        $facility = $this->request($student, $it, 'Facility', 'IT facility');
        $equipment = $this->request($student, $it, 'Equipment', 'IT equipment');
        $otherFacility = $this->request($otherStudent, $accountancy, 'Facility', 'Other facility');

        $this->actingAs($student)->get('/dashboard')->assertSee('IT facility')->assertSee('IT equipment')->assertDontSee('Other facility');
        $response = $this->actingAs($adviser)->get('/dashboard');
        $response->assertDontSee('IT facility')->assertDontSee('IT equipment')->assertDontSee('Other facility');
        $this->assertNotNull($facility->id);
        $this->assertNotNull($equipment->id);
        $this->assertNotNull($otherFacility->id);
    }

    public function test_adviser_without_department_only_sees_own_requests(): void
    {
        $it = Department::where('code', 'IT')->firstOrFail();
        $adviser = User::factory()->create([
            'email' => 'phase41-unassigned-adviser@dwcc.edu.ph',
            'role_id' => Role::where('code', 'adviser')->value('id'),
            'department_id' => null,
        ]);
        $otherStudent = User::factory()->create(['email' => 'phase41-unassigned-requester@dwcc.edu.ph']);
        $own = $this->request($adviser, $it, 'Facility', 'Own request without assignment');
        $otherDepartment = $this->request($otherStudent, $it, 'Facility', 'Other department request');

        $response = $this->actingAs($adviser)->get('/dashboard');

        $response->assertSee('Own request without assignment')->assertDontSee('Other department request');
        $this->assertNotNull($own->id);
        $this->assertNotNull($otherDepartment->id);
    }

    public function test_equipment_manager_dashboard_hides_requests_without_an_active_review_stage(): void
    {
        $comlabRole = Role::where('code', 'comlab')->firstOrFail();
        $comlab = Office::where('manager_role_id', $comlabRole->id)->firstOrFail();
        $isso = Office::where('code', 'ISSO')->firstOrFail();
        $manager = User::factory()->create([
            'email' => 'phase41-equipment-manager@dwcc.edu.ph',
            'role_id' => $comlabRole->id,
            'office_id' => $comlab->id,
        ]);
        $requester = User::factory()->create(['email' => 'phase41-equipment-requester@dwcc.edu.ph']);
        $owned = Resource::forceCreate(['office_id' => $comlab->id, 'kind' => 'Equipment', 'name' => 'Owned projector', 'code' => 'P41-OWNED', 'total_quantity' => 5]);
        $foreign = Resource::forceCreate(['office_id' => $isso->id, 'kind' => 'Equipment', 'name' => 'Foreign projector', 'code' => 'P41-FOREIGN', 'total_quantity' => 5]);
        $standalone = $this->request($requester, $requester->department, 'Equipment', 'Owned standalone');
        RequestItem::create(['request_id' => $standalone->id, 'resource_id' => $owned->id, 'requested_quantity' => 1]);
        $foreignRequest = $this->request($requester, $requester->department, 'Equipment', 'Foreign standalone');
        RequestItem::create(['request_id' => $foreignRequest->id, 'resource_id' => $foreign->id, 'requested_quantity' => 1]);
        $facility = $this->request($requester, $requester->department, 'Facility', 'Owned facility');
        $facility->update(['facility_resource_id' => Resource::forceCreate(['office_id' => $comlab->id, 'kind' => 'Facility', 'name' => 'Owned hall', 'code' => 'P41-FACILITY'])->id]);
        $linked = $this->request($requester, $requester->department, 'Equipment', 'Linked child', $facility);
        RequestItem::create(['request_id' => $linked->id, 'resource_id' => $owned->id, 'requested_quantity' => 1]);

        $response = $this->actingAs($manager)->get('/dashboard');
        $response->assertDontSee('Owned standalone')->assertDontSee('Linked child')->assertDontSee('Foreign standalone');
    }

    public function test_office_dashboard_metrics_are_calculated_from_owned_records(): void
    {
        $role = Role::where('code', 'comlab')->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->firstOrFail();
        $manager = User::factory()->create(['email' => 'phase41-metrics-manager@dwcc.edu.ph', 'role_id' => $role->id, 'office_id' => $office->id]);
        $requester = User::factory()->create(['email' => 'phase41-metrics-requester@dwcc.edu.ph']);
        $owned = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment', 'name' => 'Metrics projector', 'code' => 'P41-METRICS', 'total_quantity' => 5]);
        $foreignOffice = Office::where('id', '<>', $office->id)->firstOrFail();
        Resource::forceCreate(['office_id' => $foreignOffice->id, 'kind' => 'Equipment', 'name' => 'Foreign metrics item', 'code' => 'P41-METRICS-FOREIGN', 'total_quantity' => 5]);
        $pending = $this->request($requester, $requester->department, 'Equipment', 'Pending metrics');
        RequestItem::create(['request_id' => $pending->id, 'resource_id' => $owned->id, 'requested_quantity' => 2]);
        $borrowed = $this->request($requester, $requester->department, 'Equipment', 'Borrowed metrics', null, 'Approved');
        RequestItem::create(['request_id' => $borrowed->id, 'resource_id' => $owned->id, 'requested_quantity' => 3, 'released_quantity' => 3, 'returned_quantity' => 1, 'lost_quantity' => 1]);
        $overdue = $this->request($requester, $requester->department, 'Equipment', 'Overdue metrics', null, 'Approved');
        $overdue->update(['starts_at' => Carbon::now()->subDays(2), 'ends_at' => Carbon::now()->subDay()]);
        RequestItem::create(['request_id' => $overdue->id, 'resource_id' => $owned->id, 'requested_quantity' => 1, 'released_quantity' => 1]);

        $cards = $this->actingAs($manager)->get('/dashboard')->viewData('dashboard')['cards'];
        $metrics = collect($cards)->pluck('value', 'label');
        $this->assertSame(0, $metrics['Pending Requests']);
        $this->assertSame(1, $metrics['Active Resources']);
        $this->assertSame(2, $metrics['Borrowed Units']);
        $this->assertSame(1, $metrics['Overdue Items']);
    }

    private function request(User $user, ?Department $department, string $type, string $title, ?SpaceRequest $parent = null, string $status = 'Pending Approval'): SpaceRequest
    {
        return SpaceRequest::create([
            'public_reference' => 'P41-'.str()->upper(str()->random(12)),
            'type' => $type,
            'requester_id' => $user->id,
            'department_id' => $department?->id,
            'parent_request_id' => $parent?->id,
            'title' => $title,
            'classification' => 'Academic',
            'purpose' => 'Phase 4.1 regression test',
            'applied_on' => today(),
            'status' => $status,
            'starts_at' => Carbon::now()->addDays(2),
            'ends_at' => Carbon::now()->addDays(2)->addHour(),
            'requester_name_snapshot' => $user->name,
            'requester_role_snapshot' => $user->role->code,
            'department_snapshot' => $department?->code ?? 'UNASSIGNED',
        ]);
    }
}
