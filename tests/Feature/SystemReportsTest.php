<?php

namespace Tests\Feature;

use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\User;
use App\Support\RoleNavigation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SystemReportsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_system_administrator_gets_the_four_system_report_sections(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
        ]);

        $this->actingAs($admin)->get(route('admin.reports.system'))
            ->assertOk()->assertSee('System Reports')->assertSee('Overview')
            ->assertSee('Accounts & Access')->assertSee('Audit Logs')->assertSee('System Health')
            ->assertSee('System Activity Report')->assertSee('Monthly System Activity Chart')
            ->assertSee('Hide Charts')->assertDontSee('Data Integrity')->assertDontSee('Affected Module');

        $nav = collect(RoleNavigation::for($admin))->pluck('key');
        $this->assertContains('system-reports', $nav);
        $this->assertNotContains('audit-logs', $nav);
    }

    public function test_audit_report_uses_only_approved_columns_and_filtered_real_events(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
        ]);
        $actor = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id]);
        AuditEvent::create([
            'actor_id' => $actor->id, 'actor_role_snapshot' => 'student', 'action' => 'request.submit',
            'outcome' => 'success', 'details' => ['private' => 'sensitive-payload-fixture'], 'occurred_at' => now(),
        ]);
        AuditEvent::create([
            'actor_id' => $actor->id, 'actor_role_snapshot' => 'student', 'action' => 'account.profile_updated',
            'outcome' => 'success', 'details' => ['private' => 'another-sensitive-fixture'], 'occurred_at' => now()->subDays(20),
        ]);

        $this->actingAs($admin)->get(route('admin.reports.system', [
            'tab' => 'audit', 'search' => 'request.submit', 'from' => now()->toDateString(),
        ]))->assertOk()->assertSee('Date & Time')->assertSee('Actor Role')->assertSee('Action')
            ->assertSee('Result')->assertSee('request.submit')->assertDontSee('account.profile_updated')
            ->assertDontSee('Affected Module')->assertDontSee('sensitive-payload-fixture');

        $csv = $this->actingAs($admin)->get(route('admin.reports.system.export', [
            'tab' => 'audit', 'search' => 'request.submit', 'from' => now()->toDateString(),
        ]))->assertOk()->streamedContent();
        $this->assertStringContainsString('Date & Time,Actor Role,Action,Result', $csv);
        $this->assertStringContainsString('request.submit', $csv);
        $this->assertStringNotContainsString('Affected Module', $csv);
        $this->assertStringNotContainsString('sensitive-payload-fixture', $csv);
    }

    public function test_accounts_report_has_read_only_details_role_distribution_and_filtered_export(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
        ]);
        $other = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id]);

        $this->actingAs($admin)->get(route('admin.reports.system', ['tab' => 'accounts']))
            ->assertOk()->assertSee('Account Status Report')->assertSee('Role Distribution Report')
            ->assertSee('Access Assignment Report')->assertSee('Account ID')->assertSee('Hide Charts')
            ->assertSee('sp-report-month-chart', false)->assertSee('sp-report-month-track', false)
            ->assertSee('System Administrator accounts are excluded from this individual listing.')
            ->assertDontSee('Create Account')->assertDontSee('Data Integrity');

        $csv = $this->actingAs($admin)->get(route('admin.reports.system.export', [
            'tab' => 'accounts', 'search' => (string) $other->id,
        ]))->assertOk()->streamedContent();
        $this->assertStringContainsString("\r\n{$other->id},", $csv);
        $this->assertStringNotContainsString("\r\n{$admin->id},", $csv);
        $this->assertStringContainsString('Assignment Type,Accounts', $csv);
        $this->assertStringContainsString('System Administrator accounts are excluded', $csv);
    }

    public function test_system_administrator_is_excluded_from_individual_listing_but_retained_in_aggregates(): void
    {
        $adminRole = Role::where('code', 'system_administrator')->firstOrFail();
        $studentRole = Role::where('code', 'student')->firstOrFail();
        $adminCountBefore = User::where('role_id', $adminRole->id)->count();
        $totalBefore = User::count();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        User::factory()->create(['role_id' => $studentRole->id]);

        $response = $this->actingAs($admin)->get(route('admin.reports.system', ['tab' => 'accounts']))
            ->assertOk()->assertViewHas('accounts', function ($accounts) use ($admin, $adminCountBefore, $totalBefore): bool {
                return $accounts->total() === $totalBefore + 1 - $adminCountBefore
                    && ! $accounts->getCollection()->contains('id', $admin->id);
            })
            ->assertViewHas('accountSummary', fn (array $summary): bool => $summary['Total Accounts'] === $totalBefore + 2)
            ->assertViewHas('roleDistribution', function ($distribution) use ($adminRole, $adminCountBefore): bool {
                $row = $distribution->firstWhere('role', $adminRole->name);

                return $row !== null && $row['count'] === $adminCountBefore + 1;
            })
            ->assertViewHas('accountFilterRoles', fn ($roles): bool => ! $roles->contains('code', 'system_administrator'));

        $this->assertStringContainsString('System Administrator accounts are excluded', $response->getContent());
    }

    public function test_system_administrator_exclusion_applies_to_filters_pagination_csv_and_print(): void
    {
        $adminRole = Role::where('code', 'system_administrator')->firstOrFail();
        $studentRole = Role::where('code', 'student')->firstOrFail();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        User::factory()->count(27)->create(['role_id' => $studentRole->id]);

        $this->actingAs($admin)->get(route('admin.reports.system', [
            'tab' => 'accounts', 'search' => $admin->email,
        ]))->assertOk()->assertViewHas('accounts', fn ($accounts): bool => $accounts->total() === 0);

        $this->actingAs($admin)->get(route('admin.reports.system', [
            'tab' => 'accounts', 'role' => $adminRole->id,
        ]))->assertOk()->assertViewHas('accounts', fn ($accounts): bool => $accounts->total() === 0);

        $pageTwo = $this->actingAs($admin)->get(route('admin.reports.system', ['tab' => 'accounts', 'page' => 2]))
            ->assertOk()->assertViewHas('accounts', function ($accounts) use ($admin): bool {
                return $accounts->currentPage() === 2 && $accounts->perPage() === 25
                    && ! $accounts->getCollection()->contains('id', $admin->id);
            });
        $this->assertNotSame('', $pageTwo->getContent());

        $csv = $this->actingAs($admin)->get(route('admin.reports.system.export', [
            'tab' => 'accounts', 'search' => $admin->email,
        ]))->assertOk()->streamedContent();
        $this->assertStringNotContainsString("\r\n{$admin->id},", $csv);
        $this->assertStringContainsString('System Administrator accounts are excluded', $csv);

        $this->actingAs($admin)->get(route('admin.reports.system.print', [
            'tab' => 'accounts', 'search' => $admin->email,
        ]))->assertOk()->assertSee('System Administrator accounts are excluded')
            ->assertViewHas('accountRows', fn (array $rows): bool => collect($rows)->doesntContain(fn (array $row): bool => (string) $row[0] === (string) $admin->id));
    }

    public function test_system_health_is_a_current_snapshot_without_charts(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::where('code', 'system_administrator')->firstOrFail()->id,
        ]);

        $this->actingAs($admin)->get(route('admin.reports.system', ['tab' => 'health']))
            ->assertOk()->assertSee('Overall system status')->assertSee('Application Information')
            ->assertSee('Component Diagnostics')->assertSee('Monitoring Information')
            ->assertDontSee('Hide Charts')->assertSee('CPU and memory')->assertSee('Not Monitored');
    }

    public function test_only_system_administrators_can_open_system_and_reservation_report_routes(): void
    {
        foreach (['student', 'vpa'] as $roleCode) {
            $user = User::factory()->create([
                'role_id' => Role::where('code', $roleCode)->firstOrFail()->id,
            ]);

            $this->actingAs($user)->get(route('admin.reports.system'))->assertForbidden();
            $this->get(route('admin.reports.system.export', ['tab' => 'audit']))->assertForbidden();
            $this->get(route('admin.reports.system.print', ['tab' => 'health']))->assertForbidden();
            $this->get(route('admin.reports.reservations'))->assertForbidden();
        }
    }
}
