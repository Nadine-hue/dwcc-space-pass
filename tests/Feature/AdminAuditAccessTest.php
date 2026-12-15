<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminAuditAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_only_vpa_can_view_real_audit_events(): void
    {
        $admin = User::factory()->create(['role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id]);
        $vpa = User::factory()->create(['role_id' => Role::where('code', 'vpa')->firstOrFail()->id]);
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id]);
        AuditEvent::create(['actor_id' => $student->id, 'actor_role_snapshot' => 'student',
            'action' => 'test.recorded_action', 'outcome' => 'success', 'occurred_at' => now()]);

        $this->actingAs($student)->get(route('admin.audit.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.audit.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('dashboard'))->assertOk()
            ->assertDontSee('test.recorded_action')
            ->assertDontSee('Facility Requests')
            ->assertDontSee('Audit Events');
        $this->actingAs($vpa)->get(route('admin.audit.index'))->assertOk()
            ->assertSee('test.recorded_action')->assertSee($student->name);
        $this->actingAs($student)->get(route('admin.departments.index'))->assertForbidden();
        $this->actingAs($admin)->get('/admin/roles')->assertNotFound();
        $this->actingAs($admin)->get(route('admin.departments.index'))->assertOk()->assertSee('School Management');
    }
}
