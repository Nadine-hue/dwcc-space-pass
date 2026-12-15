<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Phase10AUiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_landing_offers_actual_guest_routes_and_authenticated_dashboard(): void
    {
        $this->get('/')->assertOk()->assertSee('Login')->assertSee('Student Registration')
            ->assertSee('Get started')->assertSee('Learn More')->assertSee('assets/dwcc-seal.png')
            ->assertDontSee('assets/favicon.png');

        $this->actingAs(User::factory()->create())->get('/')->assertOk()
            ->assertSee('Go to Dashboard')->assertDontSee('Student Registration');
    }

    public function test_account_menu_shows_signature_link_for_students_and_reviewers_but_not_administrators(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee('My Profile')->assertSee('Log out')
            ->assertSee('Electronic Signature')->assertSee(route('account.signature'), false);

        $reviewer = User::factory()->create(['role_id' => Role::where('code', 'dean')->value('id')]);
        $this->actingAs($reviewer)->get(route('dashboard'))->assertOk()
            ->assertSee('Electronic Signature')
            ->assertSee(route('account.profile'), false)
            ->assertSee(route('account.signature'), false);
        $administrator = User::factory()->create(['role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $this->actingAs($administrator)->get(route('dashboard'))->assertOk()
            ->assertDontSee('Electronic Signature');
        $this->get(route('account.signature'))->assertForbidden();
        $this->post(route('logout'))->assertRedirect();
        $this->assertGuest();
    }

    public function test_dean_uses_approval_queue_without_separate_loi_navigation(): void
    {
        $reviewer = User::factory()->create(['role_id' => Role::where('code', 'dean')->value('id')]);

        $this->actingAs($reviewer)->get(route('dashboard'))->assertOk()
            ->assertSee('Approval Queue')
            ->assertSee(route('approvals.index'), false)
            ->assertDontSee('FACI Requests')
            ->assertSee('Request History')
            ->assertDontSee('LOI Review');

        $this->actingAs($reviewer)->get(route('approvals.index', ['type' => 'Facility', 'focus' => 'loi']))
            ->assertOk()
            ->assertSee('Approval Queue')
            ->assertDontSee('<select name="type"', false)
            ->assertDontSee('LOI Review');
    }

    public function test_reviewer_navigation_keeps_requester_links_and_administrator_monitoring_read_only(): void
    {
        foreach (['adviser', 'dean', 'vpa', 'comlab', 'isso', 'gs_supervisor',
            'properties_personnel', 'isso_lights_sounds'] as $roleCode) {
            $user = User::factory()->create(['role_id' => Role::where('code', $roleCode)->value('id')]);
            $response = $this->actingAs($user)->get(route('dashboard'))->assertOk()
                ->assertSee('Approval Queue')->assertSee('Request History');
            if ($roleCode === 'adviser') $response->assertSee('New Request')->assertSee('My Requests')
                ->assertDontSee('FACI Request')->assertDontSee('Equipment Request')->assertDontSee('Technical Service Request');
            else $response->assertDontSee('FACI Requests')->assertDontSee('Equipment Requests');
        }
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->value('id')]);
        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee('New Request')->assertSee('My Requests')
            ->assertDontSee('FACI Request')->assertDontSee('Equipment Request')->assertDontSee('Technical Service Request')
            ->assertDontSee('Approval Queue')->assertDontSee('Request History');
        $admin = User::factory()->create(['role_id' => Role::where('code', 'system_administrator')->value('id')]);
        $this->actingAs($admin)->get(route('dashboard'))->assertOk()
            ->assertSee('Request Monitoring')->assertDontSee('Approval Queue')->assertDontSee('Request History');
        $this->actingAs($admin)->get(route('approvals.index'))->assertOk()->assertSee('Request Monitoring');
        $this->actingAs($admin)->get(route('approvals.history'))->assertForbidden();
    }

    public function test_role_specific_queue_filter_controls(): void
    {
        foreach (['adviser', 'dean', 'vpa'] as $roleCode) {
            $user = User::factory()->create(['role_id' => Role::where('code', $roleCode)->value('id')]);
            $this->actingAs($user)->get(route('approvals.index'))->assertOk()
                ->assertDontSee('<select name="type"', false)->assertSee('Facility Type');
        }
        foreach (['comlab', 'isso', 'gs_supervisor', 'properties_personnel', 'isso_lights_sounds'] as $roleCode) {
            $user = User::factory()->create(['role_id' => Role::where('code', $roleCode)->value('id')]);
            $this->actingAs($user)->get(route('approvals.index'))->assertOk()
                ->assertSee('<select name="type"', false)->assertSee('Facility Type');
            $this->actingAs($user)->get(route('approvals.index', ['type' => 'Equipment']))->assertOk()
                ->assertSee('name="classification" disabled', false);
        }
    }
}
