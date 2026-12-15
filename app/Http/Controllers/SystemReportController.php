<?php

namespace App\Http\Controllers;

use App\Models\AuditEvent;
use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

final class SystemReportController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->active && $request->user()->hasVerifiedEmail(), 403);
        $tab = $request->validate(['tab' => ['nullable', 'in:overview,accounts,audit,health']])['tab'] ?? 'overview';
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'months' => ['nullable', 'integer', 'in:1,3,6,12'],
            'role' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', 'in:active,inactive'],
            'verification' => ['nullable', 'in:verified,unverified'],
            'department' => ['nullable', 'integer', 'min:1'],
            'office' => ['nullable', 'integer', 'min:1'],
            'actor_role' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:100'],
            'outcome' => ['nullable', 'in:success,failed,denied'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $data = $this->reportData($tab, $filters);

        return view('reports.system', compact('tab', 'filters') + $data);
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->active && $request->user()->hasVerifiedEmail(), 403);
        $tab = $request->validate(['tab' => ['nullable', 'in:overview,accounts,audit,health']])['tab'] ?? 'overview';
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'months' => ['nullable', 'integer', 'in:1,3,6,12'],
            'role' => ['nullable', 'integer', 'min:1'], 'status' => ['nullable', 'in:active,inactive'],
            'verification' => ['nullable', 'in:verified,unverified'], 'department' => ['nullable', 'integer', 'min:1'],
            'office' => ['nullable', 'integer', 'min:1'],
            'actor_role' => ['nullable', 'string', 'max:100'], 'action' => ['nullable', 'string', 'max:100'],
            'outcome' => ['nullable', 'in:success,failed,denied'], 'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        if ($tab === 'audit') {
            return response()->streamDownload(function () use ($filters): void {
                $out = fopen('php://output', 'wb');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, ['Date & Time', 'Actor Role', 'Action', 'Result'], ',', '"', '', "\r\n");
                foreach ($this->auditQuery($filters)->orderByDesc('occurred_at')->orderByDesc('id')->cursor() as $event) {
                    $row = [$event->occurred_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s') ?? '',
                        $event->actor_role_snapshot ?? 'System', $event->action, ucfirst($event->outcome)];
                    fputcsv($out, array_map(ReservationReportController::safeCsvCell(...), $row), ',', '"', '', "\r\n");
                }
                fclose($out);
            }, 'system-audit-report.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
        }

        $data = $this->reportData($tab, $filters, true);
        $rows = match ($tab) {
            'accounts' => $data['accountRows'],
            'overview' => array_merge($data['activity']['rows'], [$data['activity']['total']]),
            'audit' => $data['auditRows'],
            default => $data['healthRows'],
        };
        $headings = match ($tab) {
            'accounts' => ['Account ID', 'Role', 'Assignment', 'Status', 'Verification'],
            'overview' => ['Month', 'Account Events', 'Resource Events', 'Request Events'],
            'audit' => ['Date & Time', 'Actor Role', 'Action', 'Result'],
            default => ['Section', 'Property', 'Status', 'Details'],
        };
        $extraSections = match ($tab) {
            'overview' => [
                [['Metric', 'Value'], collect($data['overviewSummary'])->map(fn ($value, $label): array => [$label, $value ?? 'Restricted'])->values()->all()],
                [['Component', 'Status'], collect($data['health']['checks'])->whereIn('component', ['Application Server', 'Database Connection', 'Database Migrations', 'Document Storage', 'Mail Configuration'])->map(fn (array $check): array => [$check['component'], $check['status']])->values()->all()],
            ],
            'accounts' => [
                [['Note'], [['System Administrator accounts are excluded from the individual account listing.']]],
                [['Metric', 'Value'], collect($data['accountSummary'])->map(fn ($value, $label): array => [$label, $value])->values()->all()],
                [['Role', 'Accounts', 'Percentage'], array_merge($data['roleDistribution']->map(fn (array $row): array => [$row['role'], $row['count'], number_format($row['percentage'], 1).'%'])->all(), [['Total', $data['totalAccounts'], $data['totalAccounts'] ? '100%' : '0%']])],
                [['Assignment Type', 'Accounts'], array_map(fn (array $row): array => [$row['type'], $row['count']], $data['accountsAssignment'])],
            ],
            default => [],
        };

        return response()->streamDownload(function () use ($headings, $rows, $extraSections): void {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headings, ',', '"', '', "\r\n");
            foreach ($rows as $row) {
                fputcsv($out, array_map(ReservationReportController::safeCsvCell(...), $row), ',', '"', '', "\r\n");
            }
            foreach ($extraSections as [$sectionHeadings, $sectionRows]) {
                fputcsv($out, [], ',', '"', '', "\r\n");
                fputcsv($out, $sectionHeadings, ',', '"', '', "\r\n");
                foreach ($sectionRows as $row) {
                    fputcsv($out, array_map(ReservationReportController::safeCsvCell(...), $row), ',', '"', '', "\r\n");
                }
            }
            fclose($out);
        }, 'system-'.$tab.'-report.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function print(Request $request)
    {
        abort_unless($request->user()->active && $request->user()->hasVerifiedEmail(), 403);
        $tab = $request->validate(['tab' => ['nullable', 'in:overview,accounts,audit,health']])['tab'] ?? 'overview';
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'months' => ['nullable', 'integer', 'in:1,3,6,12'],
            'role' => ['nullable', 'integer', 'min:1'], 'status' => ['nullable', 'in:active,inactive'],
            'verification' => ['nullable', 'in:verified,unverified'], 'department' => ['nullable', 'integer', 'min:1'],
            'office' => ['nullable', 'integer', 'min:1'], 'page' => ['nullable', 'integer', 'min:1'],
            'actor_role' => ['nullable', 'string', 'max:100'], 'action' => ['nullable', 'string', 'max:100'],
            'outcome' => ['nullable', 'in:success,failed,denied'], 'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        return view('reports.system-print', ['tab' => $tab] + $this->reportData($tab, $filters, true));
    }

    private function reportData(string $tab, array $filters, bool $includeFullRows = false): array
    {
        if ($tab === 'health') {
            $health = $this->health();

            return ['health' => $health, 'healthRows' => $this->healthExportRows($health), 'tab' => $tab];
        }

        $roles = Role::query()->orderBy('name')->get();
        $systemAdministratorRoleId = $roles->firstWhere('code', 'system_administrator')?->id;
        $accountFilterRoles = $roles->reject(fn (Role $role): bool => $role->code === 'system_administrator')->values();
        $departments = Department::query()->orderBy('name')->get();
        $offices = Office::query()->orderBy('name')->get();
        $accountQuery = User::query()->with(['role', 'department', 'office'])
            ->when($systemAdministratorRoleId !== null, fn (Builder $q) => $q->where(fn (Builder $listing) => $listing
                ->whereNull('role_id')->orWhere('role_id', '!=', $systemAdministratorRoleId)))
            ->when(filled($filters['search'] ?? null), fn (Builder $q) => $q->where(fn (Builder $s) => $s
                ->where('name', 'like', '%'.trim($filters['search']).'%')
                ->orWhere('email', 'like', '%'.trim($filters['search']).'%')
                ->orWhere('id', (int) $filters['search'])))
            ->when(isset($filters['role']), fn (Builder $q) => $q->where('role_id', $filters['role']))
            ->when(isset($filters['status']), fn (Builder $q) => $q->where('active', $filters['status'] === 'active'))
            ->when(($filters['verification'] ?? null) === 'verified', fn (Builder $q) => $q->whereNotNull('email_verified_at'))
            ->when(($filters['verification'] ?? null) === 'unverified', fn (Builder $q) => $q->whereNull('email_verified_at'))
            ->when(isset($filters['department']), fn (Builder $q) => $q->where('department_id', $filters['department']))
            ->when(isset($filters['office']), fn (Builder $q) => $q->where('office_id', $filters['office']));
        $accounts = (clone $accountQuery)->orderBy('id')->paginate(25)->withQueryString();
        $allAccounts = User::query();
        $roleDistribution = $roles->map(function (Role $role) use ($allAccounts): array {
            $count = (clone $allAccounts)->where('role_id', $role->id)->count();
            $total = (clone $allAccounts)->count();

            return ['role' => $role->name, 'count' => $count, 'percentage' => $total ? round($count * 100 / $total, 1) : 0];
        });
        $totalAccounts = (clone $allAccounts)->count();
        $activity = $tab === 'overview' ? $this->activity((int) ($filters['months'] ?? 6)) : ['rows' => [], 'total' => [], 'chart' => [], 'months' => 6];
        $health = $tab === 'overview' ? $this->health() : null;
        $accountRows = ($tab === 'accounts' && $includeFullRows) ? $this->accountExportRows($accountQuery) : [];
        $healthRows = $health ? $this->healthExportRows($health) : [];
        $auditQuery = $tab === 'audit' ? $this->auditQuery($filters) : null;
        $auditEvents = $auditQuery ? (clone $auditQuery)->orderByDesc('occurred_at')->orderByDesc('id')->paginate(30)->withQueryString() : null;
        $auditRows = ($auditQuery && $includeFullRows) ? $this->auditExportRows($auditQuery) : [];

        return compact('roles', 'accountFilterRoles', 'departments', 'offices', 'accounts', 'accountQuery', 'accountRows', 'healthRows', 'roleDistribution', 'totalAccounts', 'activity', 'health') + [
            'accountSummary' => [
                'Total Accounts' => $totalAccounts,
                'Active Accounts' => (clone $allAccounts)->where('active', true)->count(),
                'Inactive Accounts' => (clone $allAccounts)->where('active', false)->count(),
                'Verified Accounts' => (clone $allAccounts)->whereNotNull('email_verified_at')->count(),
                'Unverified Accounts' => (clone $allAccounts)->whereNull('email_verified_at')->count(),
                'Configured Roles' => $roles->count(),
            ],
            'overviewSummary' => [
                'Registered Accounts' => $totalAccounts, 'Configured Roles' => $roles->count(),
                'Active Accounts' => (clone $allAccounts)->where('active', true)->count(),
                'Schools' => $departments->count(), 'Managing Offices' => $offices->count(),
                'Audit Events' => AuditEvent::query()->count(),
            ],
            'accountsAssignment' => [
                ['type' => 'School assignments', 'count' => (clone $allAccounts)->whereNotNull('department_id')->count()],
                ['type' => 'Managing-office assignments', 'count' => (clone $allAccounts)->whereNotNull('office_id')->count()],
                ['type' => 'Institution-wide roles', 'count' => (clone $allAccounts)->whereNull('department_id')->whereNull('office_id')->count()],
            ],
            'tab' => $tab,
            'auditEvents' => $auditEvents,
            'auditRows' => $auditRows,
            'auditSummary' => $auditQuery ? [
                'Total Events' => (clone $auditQuery)->count(),
                'Successful Events' => (clone $auditQuery)->where('outcome', 'success')->count(),
                'Failed Events' => null,
            ] : [],
            'auditRoles' => $tab === 'audit' ? AuditEvent::query()->whereNotNull('actor_role_snapshot')->distinct()->orderBy('actor_role_snapshot')->pluck('actor_role_snapshot') : collect(),
            'auditActions' => $tab === 'audit' ? AuditEvent::query()->distinct()->orderBy('action')->pluck('action') : collect(),
        ];
    }

    private function auditQuery(array $filters): Builder
    {
        return AuditEvent::query()->with('actor')
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters): void {
                $term = trim($filters['search']);
                $query->where(fn (Builder $q) => $q->where('action', 'like', '%'.$term.'%')
                    ->orWhere('actor_role_snapshot', 'like', '%'.$term.'%')
                    ->orWhereHas('actor', fn (Builder $actor) => $actor->where('name', 'like', '%'.$term.'%')));
            })
            ->when(filled($filters['actor_role'] ?? null), fn (Builder $q) => $q->where('actor_role_snapshot', $filters['actor_role']))
            ->when(filled($filters['action'] ?? null), fn (Builder $q) => $q->where('action', $filters['action']))
            ->when(filled($filters['outcome'] ?? null), fn (Builder $q) => $q->where('outcome', $filters['outcome']))
            ->when(filled($filters['from'] ?? null), fn (Builder $q) => $q->where('occurred_at', '>=', $filters['from'].' 00:00:00'))
            ->when(filled($filters['to'] ?? null), fn (Builder $q) => $q->where('occurred_at', '<=', $filters['to'].' 23:59:59.999999'));
    }

    private function auditExportRows(Builder $query): array
    {
        return (clone $query)->orderByDesc('occurred_at')->orderByDesc('id')->get()
            ->map(fn (AuditEvent $event): array => [
                $event->occurred_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s') ?? '',
                $event->actor_role_snapshot ?? 'System', $event->action, ucfirst($event->outcome),
            ])->all();
    }

    private function healthExportRows(array $health): array
    {
        return array_merge(
            array_map(fn (array $row): array => ['Application Information', $row[0], '', (string) $row[1]], $health['appInfo']),
            array_map(fn (array $row): array => ['Component Diagnostics', $row['component'], $row['status'], $row['details']], $health['checks']),
            array_map(fn (array $row): array => ['Monitoring', $row[0], $row[1], ''], $health['monitoring']),
        );
    }

    private function activity(int $months): array
    {
        $end = now()->endOfMonth();
        $start = now()->startOfMonth()->subMonths(max(0, $months - 1));
        $buckets = [];
        for ($date = $start->copy(); $date <= $end; $date->addMonth()) {
            $key = $date->format('Y-m');
            $buckets[$key] = ['month' => $date->translatedFormat('F Y'), 'short' => $date->format('M y'), 'account' => 0, 'resource' => 0, 'request' => 0];
        }
        AuditEvent::query()->whereBetween('occurred_at', [$start, $end])->select(['action', 'occurred_at'])->orderBy('id')
            ->chunk(500, function ($events) use (&$buckets): void {
                foreach ($events as $event) {
                    $key = $event->occurred_at?->format('Y-m');
                    if (! isset($buckets[$key])) {
                        continue;
                    }
                    $action = Str::lower($event->action);
                    $group = Str::startsWith($action, ['account.', 'user.', 'deactivation.']) ? 'account'
                        : (Str::startsWith($action, ['resource.', 'equipment.', 'collection.', 'category.']) ? 'resource'
                            : (Str::startsWith($action, ['request.', 'requester_decision.', 'request_document.', 'approval.', 'reservation.', 'appeal.', 'attendance.']) ? 'request' : null));
                    if ($group !== null) {
                        $buckets[$key][$group]++;
                    }
                }
            });
        $rows = array_values(array_map(fn (array $row): array => [$row['month'], $row['account'], $row['resource'], $row['request']], $buckets));
        $totals = ['Total', array_sum(array_column($buckets, 'account')), array_sum(array_column($buckets, 'resource')), array_sum(array_column($buckets, 'request'))];
        $hasActivity = array_sum(array_slice($totals, 1)) > 0;

        return ['rows' => $rows, 'total' => $totals, 'chart' => array_values($buckets), 'months' => $months];
    }

    private function health(): array
    {
        $checks = [];
        $checks[] = ['component' => 'Application Server', 'status' => app()->bound('request') ? 'Operational' : 'Unavailable', 'details' => 'Application request is being served.'];
        try {
            DB::select('SELECT 1');
            $checks[] = ['component' => 'Database Connection', 'status' => 'Operational', 'details' => 'Read-only connection check succeeded.'];
        } catch (Throwable) {
            $checks[] = ['component' => 'Database Connection', 'status' => 'Unavailable', 'details' => 'Read-only connection check failed.'];
        }
        try {
            if (! DB::getSchemaBuilder()->hasTable('migrations')) {
                throw new \RuntimeException;
            }
            $ran = DB::table('migrations')->pluck('migration')->all();
            $files = collect(File::files(database_path('migrations')))->map(fn ($file) => pathinfo($file->getFilename(), PATHINFO_FILENAME));
            $pending = $files->diff($ran)->count();
            $checks[] = ['component' => 'Database Migrations', 'status' => $pending ? 'Degraded' : 'Operational', 'details' => $pending ? $pending.' migration(s) are pending.' : 'Recorded migrations match available migration files.'];
        } catch (Throwable) {
            $checks[] = ['component' => 'Database Migrations', 'status' => 'Not Checked', 'details' => 'Migration status could not be read.'];
        }
        try {
            $storageDirectory = (string) config('filesystems.disks.local.root', storage_path('app/private'));
            $storageReady = config('filesystems.disks.local.driver') === 'local'
                && is_dir($storageDirectory) && is_readable($storageDirectory) && is_writable($storageDirectory);
            $checks[] = ['component' => 'Document Storage', 'status' => $storageReady ? 'Operational' : 'Degraded', 'details' => $storageReady ? 'Private document storage is available.' : 'Private document storage is not writable or available.'];
        } catch (Throwable) {
            $checks[] = ['component' => 'Document Storage', 'status' => 'Unavailable', 'details' => 'Private document storage check failed.'];
        }
        $mailer = (string) config('mail.default');
        $mailConfigured = $mailer !== '' && config('mail.mailers.'.$mailer) !== null;
        $mailIsLocalCapture = in_array($mailer, ['log', 'array'], true);
        $checks[] = ['component' => 'Mail Configuration', 'status' => $mailConfigured ? 'Operational' : 'Degraded', 'details' => $mailIsLocalCapture
            ? 'Configured for local email capture via the '.$mailer.' mailer; external delivery is not tested.'
            : ($mailConfigured ? 'A delivery transport is configured; delivery is not tested here.' : 'No supported mail transport is configured; no test email was sent.')];
        $checks[] = ['component' => 'Background Jobs', 'status' => 'Not Checked', 'details' => 'Worker availability is not monitored.'];
        $critical = collect($checks)->whereIn('component', ['Application Server', 'Database Connection', 'Database Migrations', 'Document Storage', 'Mail Configuration']);
        $overall = $critical->contains('status', 'Unavailable') ? 'Unavailable' : ($critical->contains(fn ($check) => $check['status'] !== 'Operational') ? 'Degraded' : 'Operational');
        try {
            $databaseEngine = DB::connection()->getDriverName();
        } catch (Throwable) {
            $databaseEngine = 'Unavailable';
        }
        $appInfo = [
            ['Application Name', config('app.name')], ['Release or Version', config('app.version', 'Not configured')],
            ['Framework', app()->version()], ['Database Engine', $databaseEngine],
            ['Environment', config('app.env')], ['Application Time Zone', config('app.timezone')],
        ];

        return ['checkedAt' => now(), 'overall' => $overall, 'checks' => $checks, 'appInfo' => $appInfo,
            'monitoring' => [['Historical uptime', 'Not Monitored'], ['CPU and memory', 'Not Monitored'], ['Email delivery', 'Not Tested']]];
    }

    private function accountExportRows(Builder $query): array
    {
        return (clone $query)->orderBy('id')->get()->map(fn (User $user): array => [
            $user->id, $user->role?->name ?? 'Unassigned', $this->assignment($user),
            $user->active ? 'Active' : 'Inactive', $user->email_verified_at ? 'Verified' : 'Unverified',
        ])->all();
    }

    private function assignment(User $user): string
    {
        return collect([$user->department?->name, $user->office?->name])->filter()->implode(' / ') ?: 'Institution-wide';
    }
}
