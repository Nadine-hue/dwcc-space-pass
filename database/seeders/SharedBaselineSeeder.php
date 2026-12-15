<?php

namespace Database\Seeders;

use App\Models\AuditEvent;
use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use App\Services\AccountManagementService;
use App\Services\BaselineCredentialUpgrade;
use App\Services\ResourceManagementService;
use App\Services\SharedBaselineConnection;
use App\Services\SharedBaselineIdentity;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use LogicException;
use PDO;
use SensitiveParameter;

class SharedBaselineSeeder extends Seeder
{
    public const DATABASE = SharedBaselineConnection::DATABASE;

    public const ADMIN_NAME = 'Development Administrator';

    private const MARKER = 'baseline.initialized';

    private const VERSION = 2;

    private const INSTITUTIONAL_VERSION = 3;

    private const CATALOGS = ['departments', 'roles', 'offices'];

    private const INVENTORY_AND_ASSIGNMENTS = [
        'personnel_assignments', 'resources', 'resource_serials', 'equipment_set_instances',
        'equipment_set_components', 'equipment_property_codes', 'equipment_serial_numbers',
    ];

    private const INFRASTRUCTURE = ['migrations', 'cache', 'cache_locks', 'password_reset_tokens', 'sessions'];

    private const USER_FIELDS = ['id', 'name', 'email', 'role_id', 'department_id', 'office_id', 'active'];

    public function run(): void
    {
        $this->initialize();
    }

    public function checkTarget(): void
    {
        $this->verifiedConnection();
    }

    public function initialize(
        bool $referenceOnly = false,
        ?SharedBaselineConnection $guard = null,
        string $domain = SharedBaselineIdentity::SYNTHETIC_DOMAIN,
        #[SensitiveParameter] ?string $commonPassword = null,
    ): void {
        $db = $guard?->verify() ?? $this->verifiedConnection();
        $lock = 'dwcc:shared-baseline:'.$db->getDatabaseName();
        try {
            if ((int) $db->selectOne('SELECT GET_LOCK(?, 0) AS acquired', [$lock], false)->acquired !== 1) {
                throw new LogicException('Another baseline initializer is using this database. Wait for it to finish.');
            }

            try {
                $db->transaction(function () use ($db, $referenceOnly, $domain, $commonPassword): void {
                    $this->verifySchemaAndEmptyOperationalTables($db);

                    $markers = AuditEvent::query()->where('action', self::MARKER)->lockForUpdate()->limit(2)->get();
                    if ($markers->isNotEmpty()) {
                        if (! $this->matchesMarker($db, $markers, $domain)) {
                            throw new LogicException('The initialized baseline has changed or is incomplete. Preserve it and use a separate clean setup.');
                        }

                        return;
                    }

                    foreach (array_merge(self::INVENTORY_AND_ASSIGNMENTS, ['password_reset_tokens', 'sessions']) as $table) {
                        $this->requireEmpty($db, $table);
                    }

                    $catalogsAreEmpty = $this->checkReferenceCatalogs($db);
                    $admin = $this->checkAdministrator($db, $domain, $referenceOnly ? null : $commonPassword !== null);
                    if ($referenceOnly) {
                        if ($catalogsAreEmpty) {
                            $this->call(ReferenceDataSeeder::class);
                        }

                        return;
                    }

                    if ($catalogsAreEmpty || $admin === null) {
                        throw new LogicException('Prepare the catalogs and administrator with the guarded spacepass:baseline:init command.');
                    }

                    if ($commonPassword !== null
                        && ! Hash::check($commonPassword, User::query()->whereKey($admin->id)->value('password'))) {
                        throw new LogicException('The common password must match the password already chosen for the baseline administrator.');
                    }

                    $owners = $this->createAccounts($admin, $domain, $commonPassword);
                    $this->createInventory($owners);
                    $this->audit($admin, $admin, self::MARKER, [
                        'version' => $this->versionFor($domain),
                        'digest' => $this->digest($db),
                    ] + ($domain === SharedBaselineIdentity::INSTITUTIONAL_DOMAIN ? ['domain' => $domain] : []));
                });
            } finally {
                $db->selectOne('SELECT RELEASE_LOCK(?)', [$lock], false);
            }
        } catch (QueryException $e) {
            throw new LogicException('MySQL failed during baseline setup. Check the schema and privileges, then rerun to verify initialization (SQLSTATE '.$e->getCode().').');
        }
    }

    protected function verifiedConnection(): Connection
    {
        if (! app()->runningInConsole() || ! app()->environment('local') || config('app.env') !== 'local') {
            throw new LogicException('Baseline initialization requires the local Artisan environment.');
        }

        if (app()->configurationIsCached()) {
            throw new LogicException('Cached configuration is present. Clear it before selecting the baseline target.');
        }

        if (getenv('DWCC_SHARED_BASELINE_TARGET', true) !== self::DATABASE) {
            throw new LogicException('Explicitly authorize the baseline by setting DWCC_SHARED_BASELINE_TARGET to '.self::DATABASE.' in this terminal.');
        }

        if (DB::getDefaultConnection() !== 'mysql') {
            throw new LogicException('The default connection must be the mysql connection.');
        }

        $configured = config('database.connections.mysql', []);
        $this->checkConnectionConfig($configured);
        $db = DB::connection('mysql');
        $this->checkConnectionConfig($db->getConfig());
        foreach (['host', 'port', 'database', 'username'] as $key) {
            if ((string) $configured[$key] !== (string) $db->getConfig($key)) {
                throw new LogicException('The resolved MySQL connection differs from current configuration. Restart the command.');
            }
        }

        try {
            $target = $db->selectOne('SELECT DATABASE() AS name, @@port AS port', [], false);
            if ($db->getPdo()->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql'
                || $target->name !== self::DATABASE || (int) $target->port !== (int) $configured['port']) {
                throw new LogicException('The MySQL write session did not select the authorized baseline database.');
            }
        } catch (\PDOException) {
            throw new LogicException('Could not verify the MySQL write session. Check that the dedicated local schema exists and its account can connect.');
        }

        return app(SharedBaselineConnection::class)->verify();
    }

    public function hasInitializationMarker(SharedBaselineConnection $guard): bool
    {
        return $guard->verify()->table('audit_events')->where('action', self::MARKER)->exists();
    }

    public function needsAdministrator(
        SharedBaselineConnection $guard,
        string $domain = SharedBaselineIdentity::SYNTHETIC_DOMAIN,
        ?bool $commonPasswordMode = null,
    ): bool {
        $db = $guard->verify();

        return ! $this->hasInitializationMarker($guard)
            && $db->transaction(fn () => $this->checkAdministrator($db, $domain, $commonPasswordMode) === null);
    }

    public function verifyInitialized(
        SharedBaselineConnection $guard,
        string $domain = SharedBaselineIdentity::SYNTHETIC_DOMAIN,
    ): void {
        $db = $guard->verify();
        $db->transaction(function () use ($db, $domain): void {
            $this->verifySchemaAndEmptyOperationalTables($db);
            $markers = AuditEvent::query()->where('action', self::MARKER)->lockForUpdate()->limit(2)->get();
            if (! $this->matchesMarker($db, $markers, $domain)) {
                throw new LogicException('The baseline integrity marker does not match the installed data.');
            }
        });
    }

    private function matchesMarker(Connection $db, Collection $markers, string $domain): bool
    {
        if ($markers->count() !== 1) {
            return false;
        }

        $marker = $markers[0];
        $version = $marker->details['version'] ?? null;
        $markerDomain = $marker->details['domain'] ?? SharedBaselineIdentity::SYNTHETIC_DOMAIN;
        $upgradedLegacyBaseline = $version === self::VERSION
            && $markerDomain === SharedBaselineIdentity::SYNTHETIC_DOMAIN
            && $db->table('audit_events')->where('action', BaselineCredentialUpgrade::MARKER)->exists();

        if ($upgradedLegacyBaseline) {
            $expectedEmails = array_keys(SharedBaselineIdentity::roster(SharedBaselineIdentity::INSTITUTIONAL_DOMAIN));
            $actualEmails = $db->table('users')->pluck('email')->all();
            sort($expectedEmails, SORT_STRING);
            sort($actualEmails, SORT_STRING);
            if ($actualEmails !== $expectedEmails
                || ! in_array($domain, [SharedBaselineIdentity::SYNTHETIC_DOMAIN, SharedBaselineIdentity::INSTITUTIONAL_DOMAIN], true)) {
                return false;
            }
        } elseif ($markerDomain !== $domain) {
            return false;
        }

        return $version === $this->versionFor($markerDomain)
            && ($marker->details['digest'] ?? null) === $this->digest($db, $upgradedLegacyBaseline);
    }

    private function versionFor(string $domain): int
    {
        return $domain === SharedBaselineIdentity::INSTITUTIONAL_DOMAIN ? self::INSTITUTIONAL_VERSION : self::VERSION;
    }

    private function checkConnectionConfig(array $config): void
    {
        if (($config['driver'] ?? null) !== 'mysql'
            || ($config['database'] ?? null) !== self::DATABASE
            || ($config['host'] ?? null) !== '127.0.0.1'
            || ! is_scalar($config['port'] ?? null)
            || ! preg_match('/\A[0-9]{1,5}\z/', (string) $config['port'])
            || (int) $config['port'] < 1 || (int) $config['port'] > 65535
            || ! is_string($config['username'] ?? null) || $config['username'] === ''
            || array_key_exists('read', $config) || array_key_exists('write', $config)
            || ! empty($config['url']) || ! empty($config['unix_socket'])
            || ! empty($config['prefix']) || ! empty($config['options'])
            || ($config['strict'] ?? null) !== true) {
            throw new LogicException('Select the dedicated '.self::DATABASE.' schema over a single strict MySQL connection on 127.0.0.1. Remove URL, socket, prefix, PDO overrides, and split connections.');
        }
    }

    private function verifySchemaAndEmptyOperationalTables(Connection $db): void
    {
        $schema = $db->getDatabaseName();
        $checks = $db->selectOne(
            'SELECT @@foreign_key_checks AS fk, @@unique_checks AS uq, @@transaction_isolation AS isolation_mode',
            [],
            false,
        );
        if ((int) $checks->fk !== 1 || (int) $checks->uq !== 1) {
            throw new LogicException('MySQL foreign-key and unique checks must be enabled.');
        }
        if (! in_array($checks->isolation_mode, ['REPEATABLE-READ', 'SERIALIZABLE'], true)) {
            throw new LogicException('Use MySQL repeatable-read or serializable isolation so baseline conflict checks can lock empty ranges.');
        }

        $tables = $db->table('information_schema.tables')->selectRaw('ENGINE AS engine, TABLE_NAME AS table_name')
            ->where('table_schema', $schema)
            ->where('table_type', 'BASE TABLE')->pluck('engine', 'table_name');
        $baselineTables = array_merge(self::CATALOGS, self::INVENTORY_AND_ASSIGNMENTS, ['users', 'audit_events']);
        $allowedTables = array_merge(self::INFRASTRUCTURE, $baselineTables);
        if (array_diff($allowedTables, $tables->keys()->all()) !== []) {
            throw new LogicException('The baseline schema is incomplete. Apply the checked-in migrations to the verified target first.');
        }

        $expected = array_map(fn (string $path): string => basename($path, '.php'), glob(database_path('migrations/*.php')));
        if (array_diff($expected, $db->table('migrations')->pluck('migration')->all()) !== []) {
            throw new LogicException('The baseline target has pending migrations. Apply them to the verified target first.');
        }

        foreach ($tables as $table => $engine) {
            if ($engine !== 'InnoDB') {
                throw new LogicException('The baseline requires transactional InnoDB tables.');
            }
            if (! in_array($table, $allowedTables, true)) {
                $this->requireEmpty($db, $table);
            }
        }

        if ($db->table('information_schema.triggers')->where('trigger_schema', $schema)->exists()) {
            throw new LogicException('The baseline database contains unexpected triggers. Use an unmodified migration schema.');
        }
    }

    private function requireEmpty(Connection $db, string $table): void
    {
        if ($db->table($table)->selectRaw('1')->lockForUpdate()->first() !== null) {
            throw new LogicException('Unexpected existing records in '.$table.'. Preserve this database and inspect the baseline target.');
        }
    }

    private function checkReferenceCatalogs(Connection $db): bool
    {
        $departments = $db->table('departments')->lockForUpdate()->get()->keyBy('code');
        $roles = $db->table('roles')->lockForUpdate()->get()->keyBy('code');
        $offices = $db->table('offices')->lockForUpdate()->get()->keyBy('code');
        if ($departments->isEmpty() && $roles->isEmpty() && $offices->isEmpty()) {
            return true;
        }

        if ($departments->count() !== count(ReferenceDataSeeder::DEPARTMENTS)
            || $roles->count() !== count(ReferenceDataSeeder::ROLES)
            || $offices->count() !== count(ReferenceDataSeeder::OFFICES)) {
            throw new LogicException('The target has incomplete or extra school, role, or office records.');
        }
        foreach (ReferenceDataSeeder::DEPARTMENTS as $department) {
            $existing = $departments->get($department['code']);
            if ($existing?->name !== $department['name'] || ! $existing->active) {
                throw new LogicException('Conflicting school record: '.$department['code'].'.');
            }
        }
        foreach (ReferenceDataSeeder::ROLES as $role) {
            if ($roles->get($role['code'])?->name !== $role['name']) {
                throw new LogicException('Conflicting role record: '.$role['code'].'.');
            }
        }
        foreach (ReferenceDataSeeder::OFFICES as $code => $office) {
            $existing = $offices->get($code);
            $parentId = $office['parent'] === null ? null : $offices->get($office['parent'])?->id;
            if ($existing?->name !== $office['name'] || ! $existing->active
                || $existing->parent_office_id !== $parentId
                || $existing->manager_role_id !== $roles->get($office['manager'])->id) {
                throw new LogicException('Conflicting office record: '.$code.'.');
            }
        }

        return false;
    }

    private function checkAdministrator(Connection $db, string $domain, ?bool $commonPasswordMode = null): ?User
    {
        $users = User::query()->select(self::USER_FIELDS)->lockForUpdate()->limit(2)->get();
        if ($users->isEmpty()) {
            $this->requireEmpty($db, 'audit_events');

            return null;
        }

        $admin = $users->first();
        $events = AuditEvent::query()->lockForUpdate()->limit(2)->get();
        $event = $events->first();
        if ($users->count() !== 1 || $admin->email !== SharedBaselineIdentity::email('admin', $domain) || $admin->name !== self::ADMIN_NAME
            || ! $admin->active || $admin->role?->code !== 'system_administrator'
            || $admin->department_id !== null || $admin->office_id !== null
            || $events->count() !== 1 || $event->action !== 'account.bootstrap_created'
            || $event->actor_id !== null || $event->actor_role_snapshot !== 'system_administrator'
            || $event->outcome !== 'success' || $event->auditable_type !== User::class
            || (int) $event->auditable_id !== (int) $admin->id
            || ($event->details['local_provisioning'] ?? null) !== true) {
            throw new LogicException('Unexpected account or audit data. The setup requires only the documented locally provisioned synthetic administrator.');
        }

        $provisionedMode = $event->details['baseline_common_password'] ?? null;
        if ($commonPasswordMode !== null && $provisionedMode !== null && $provisionedMode !== $commonPasswordMode) {
            throw new LogicException('Repeat the original common-password mode to resume this baseline.');
        }

        return $admin;
    }

    /** @return array<string, User> */
    private function createAccounts(User $admin, string $domain, #[SensitiveParameter] ?string $commonPassword): array
    {
        $roles = Role::query()->pluck('id', 'code');
        $accounts = app(AccountManagementService::class);
        foreach (Department::query()->orderBy('code')->get() as $school) {
            $student = User::create([
                'name' => 'Development Student '.$school->code,
                'email' => SharedBaselineIdentity::email('student.'.strtolower($school->code), $domain),
                'role_id' => $roles['student'],
                'department_id' => $school->id,
                'password' => Hash::make($commonPassword ?? Str::random(32)),
                'active' => true,
            ]);
            $this->audit($admin, $student, 'account.created', ['subject_user_id' => $student->id]);

            foreach (['adviser' => 'Adviser', 'dean' => 'Dean'] as $role => $label) {
                $personnel = $accounts->create([
                    'name' => 'Development '.$label.' '.$school->code,
                    'email' => SharedBaselineIdentity::email($role.'.'.strtolower($school->code), $domain),
                    'role_id' => $roles[$role],
                    'department_id' => $school->id,
                ], $admin);
                $this->setCommonPassword($personnel, $commonPassword);
            }
        }

        $vpa = $accounts->create([
            'name' => 'Development VPA',
            'email' => SharedBaselineIdentity::email('vpa', $domain),
            'role_id' => $roles['vpa'],
        ], $admin);
        $this->setCommonPassword($vpa, $commonPassword);

        $owners = [];
        foreach (Office::query()->orderBy('code')->get() as $office) {
            $owners[$office->code] = $accounts->create([
                'name' => 'Development '.$office->name.' Personnel',
                'email' => SharedBaselineIdentity::email(SharedBaselineIdentity::personnelPrefix($office->code), $domain),
                'role_id' => $office->manager_role_id,
                'office_id' => $office->id,
            ], $admin);
            $this->setCommonPassword($owners[$office->code], $commonPassword);
        }

        return $owners;
    }

    private function setCommonPassword(User $user, #[SensitiveParameter] ?string $commonPassword): void
    {
        if ($commonPassword !== null) {
            // These accounts were just created in the enclosing initialization transaction.
            $user->update(['password' => Hash::make($commonPassword)]);
        }
    }

    /** @param array<string, User> $owners */
    private function createInventory(array $owners): void
    {
        $resources = app(ResourceManagementService::class);
        $lab = $resources->create($owners['COMLAB'], [
            'kind' => 'Facility', 'name' => 'Development Computer Lab', 'code' => 'DEV-FAC-LAB', 'capacity' => 30,
        ]);
        $resources->create($owners['ISSO'], [
            'kind' => 'Facility', 'name' => 'Development Activity Room', 'code' => 'DEV-FAC-ACTIVITY', 'capacity' => 50,
        ]);
        $resources->create($owners['LIGHTS_SOUNDS'], [
            'kind' => 'Service', 'name' => 'Development Lights and Sound Support', 'code' => 'DEV-SVC-LIGHTS-SOUND',
        ]);

        $equipment = ['kind' => 'Equipment', 'equipment_condition' => 'Good', 'borrow_mode' => 'separate', 'is_set' => false];
        $pooled = ['recording_method' => 'quantity', 'unavailable_quantity' => 0];
        foreach ([
            ['COMLAB', 'Development USB Keyboards', 'DEV-EQP-KEYBOARDS', 8],
            ['ISSO', 'Development Stacking Chairs', 'DEV-EQP-CHAIRS', 12],
            ['GS', 'Development Folding Tables', 'DEV-EQP-TABLES', 6],
            ['LIGHTS_SOUNDS', 'Development Lighting Stands', 'DEV-EQP-STANDS', 4],
        ] as [$office, $name, $code, $quantity]) {
            $resources->create($owners[$office], [
                'name' => $name, 'code' => $code, 'total_quantity' => $quantity,
            ] + $pooled + $equipment);
        }
        $resources->create($owners['COMLAB'], [
            'name' => 'Development Lab Headsets', 'code' => 'DEV-EQP-LAB-HEADSETS', 'total_quantity' => 12,
            'borrow_mode' => 'facility_only', 'facility_resource_id' => $lab->id,
        ] + $pooled + $equipment);

        $individual = ['recording_method' => 'per_item'] + $equipment;
        $resources->create($owners['PROPERTIES'], [
            'name' => 'Development Projector', 'code' => 'DEV-EQP-PROJECTOR',
        ] + $individual);
        $resources->create($owners['PROPERTIES'], [
            'name' => 'Development Projector 2', 'code' => 'DEV-EQP-PROJECTOR-02',
        ] + $individual);
        foreach ([
            ['LIGHTS_SOUNDS', 'Development Wireless Microphone', 'Development Audio A'],
            ['ISSO', 'Development Audio Recorder', 'Development Audio B'],
        ] as [$office, $name, $manufacturer]) {
            $resources->create($owners[$office], [
                'name' => $name, 'serial_number' => 'DEV-SERIAL-001', 'manufacturer_name' => $manufacturer,
            ] + $individual);
        }

        $sets = [];
        foreach ([1, 2] as $number) {
            $prefix = 'DEV-SET-'.$number;
            $components = [];
            foreach (['UNIT' => 'System unit', 'MONITOR' => 'Monitor', 'KEYBOARD' => 'Keyboard', 'MOUSE' => 'Mouse'] as $suffix => $type) {
                $components[] = ['component_type' => $type, 'property_code' => $prefix.'-'.$suffix, 'condition' => 'Good'];
            }
            $sets[] = [
                'set_name' => 'Development Workstation '.$number, 'property_code' => $prefix,
                'condition' => 'Good', 'components' => $components,
            ];
        }
        $resources->create($owners['COMLAB'], [
            'name' => 'Development Workstation Sets', 'code' => 'DEV-EQP-WORKSTATIONS',
            'is_set' => true, 'set_instances' => $sets,
        ] + $individual);
    }

    private function digest(Connection $db, bool $institutionalUpgrade = false): string
    {
        // Include inventory and initialization history. Keep credential changes and login state independent.
        $snapshot = [];
        foreach (array_merge(self::CATALOGS, self::INVENTORY_AND_ASSIGNMENTS) as $table) {
            $snapshot[$table] = $db->table($table)->orderBy('id')->lockForUpdate()->get();
        }
        $snapshot['users'] = $db->table('users')->select(self::USER_FIELDS)->orderBy('id')->lockForUpdate()->get();
        if ($institutionalUpgrade) {
            $snapshot['users']->transform(static function ($user): object {
                $prefix = strstr((string) $user->email, '@', true);
                if ($prefix === false) {
                    throw new LogicException('A seeded account has an invalid email identity.');
                }
                $user->email = SharedBaselineIdentity::email($prefix, SharedBaselineIdentity::SYNTHETIC_DOMAIN);

                return $user;
            });
        }
        $snapshot['audit_events'] = $db->table('audit_events')->whereNotIn('action', [self::MARKER, BaselineCredentialUpgrade::MARKER])
            ->orderBy('id')->lockForUpdate()->get();

        return hash('sha256', json_encode($snapshot, JSON_THROW_ON_ERROR));
    }

    private function audit(User $admin, User $subject, string $action, array $details): void
    {
        AuditEvent::query()->create([
            'actor_id' => $admin->id,
            'actor_role_snapshot' => 'system_administrator',
            'auditable_type' => User::class,
            'auditable_id' => $subject->id,
            'action' => $action,
            'outcome' => 'success',
            'details' => $details,
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
    }
}
