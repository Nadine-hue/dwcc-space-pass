<?php

namespace Tests\Integration;

use App\Models\Department;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\BaselineCredentialUpgrade;
use App\Services\RequestApprovalService;
use App\Services\ResourceManagementService;
use App\Services\SharedBaselineIdentity;
use App\Support\EquipmentAccountabilityStatus;
use Carbon\CarbonImmutable;
use Database\Seeders\SharedBaselineSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Connection;
use Illuminate\Database\Connectors\ConnectionFactory;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\MySqlConnection;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;

class SharedBaselineSeederTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUpTraits(): array
    {
        // These tests start with a newly migrated disposable instance, before reference seeding.
        if (! $this->app->environment('testing') || config('database.default') !== 'mysql'
            || config('database.connections.mysql.driver') !== 'mysql'
            || config('database.connections.mysql.database') !== 'dwcc_space_pass_testing'
            || DB::connection()->selectOne('SELECT DATABASE() AS name', [], false)->name !== 'dwcc_space_pass_testing') {
            throw new LogicException('Shared baseline integration tests require the verified MySQL testing database.');
        }

        return parent::setUpTraits();
    }

    public static function unsafeTargets(): array
    {
        return [
            'production' => ['production', [], 'requires the local Artisan environment'],
            'unauthorized environment' => ['staging', [], 'requires the local Artisan environment'],
            'missing explicit approval' => ['local', ['target' => false], 'Explicitly authorize the baseline'],
            'operations' => ['local', ['database' => 'dwcc_space_pass'], 'Select the dedicated'],
            'ordinary testing schema' => ['local', ['database' => 'dwcc_space_pass_testing'], 'Select the dedicated'],
            'unexpected database' => ['local', ['database' => 'school'], 'Select the dedicated'],
            'URL override' => ['local', ['url' => 'mysql://127.0.0.1/dwcc_space_pass'], 'Select the dedicated'],
            'read write split' => ['local', ['read' => ['host' => '127.0.0.1']], 'Select the dedicated'],
            'multi-host' => ['local', ['host' => ['127.0.0.1']], 'Select the dedicated'],
            'remote host' => ['local', ['host' => 'example.test'], 'Select the dedicated'],
            'socket' => ['local', ['unix_socket' => '/tmp/mysql.sock'], 'Select the dedicated'],
        ];
    }

    #[DataProvider('unsafeTargets')]
    public function test_command_refuses_unsafe_targets_before_writing(string $environment, array $override, string $message): void
    {
        $before = DB::table('departments')->count();
        $this->targetEnvironment($environment, $override);

        $this->artisan('spacepass:baseline')->expectsOutputToContain($message)->assertExitCode(1)->run();

        $this->assertSame($before, DB::table('departments')->count());
        $this->assertDatabaseCount('users', 0);
    }

    public function test_cached_configuration_is_rejected(): void
    {
        $this->app->instance('config_loaded_from_cache', true);
        $this->targetEnvironment('local');
        $this->artisan('spacepass:baseline', ['--check' => true])
            ->expectsOutputToContain('Cached configuration is present')->assertExitCode(1)->run();
    }

    public function test_initializer_requires_explicit_invocation_consent_before_mutation(): void
    {
        $this->artisan('spacepass:baseline:init')
            ->expectsOutputToContain('Explicitly authorize the baseline')->assertExitCode(1)->run();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('resources', 0);
    }

    public function test_initializer_rejects_the_testing_environment_even_with_cli_consent(): void
    {
        $this->artisan('spacepass:baseline:init', ['--confirm-target' => SharedBaselineSeeder::DATABASE])
            ->expectsOutputToContain('requires local Artisan')->assertExitCode(1)->run();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('resources', 0);
    }

    public function test_credential_upgrade_rejects_a_testing_environment_before_it_can_change_any_accounts(): void
    {
        $this->artisan('spacepass:baseline:upgrade-credentials', [
            '--confirm-target' => SharedBaselineSeeder::DATABASE,
            '--apply' => true,
        ])->assertExitCode(1)->run();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('audit_events', 0);
    }

    public function test_institutional_baseline_resumes_and_seeds_the_complete_roster_with_a_common_password(): void
    {
        $domain = SharedBaselineIdentity::INSTITUTIONAL_DOMAIN;
        $password = $this->compliantDemoPassword();
        $this->prepareAdministrator($domain, $password);
        $administrator = User::query()->sole();

        $this->assertRefused(fn () => $this->baseline()->initialize(
            domain: $domain, commonPassword: $this->compliantDemoPassword(),
        ), 'password');
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('resources', 0);

        $this->baseline()->initialize(domain: $domain, commonPassword: $password);
        $this->assertSame($this->institutionalAddresses(), User::query()->orderBy('email')->pluck('email')->all());
        $this->assertTrue(User::query()->get()->every(fn (User $user) => Hash::check($password, $user->password)));
        $this->assertSame(31, User::query()->distinct()->count('password'));
        $this->assertSame($administrator->id, User::query()->where('email', $administrator->email)->sole()->id);
        $this->assertDatabaseCount('resources', 13);
        $this->assertDatabaseCount('equipment_property_codes', 17);
        $this->assertDatabaseCount('requests', 0);

        $individualPassword = $this->compliantDemoPassword();
        $administrator->forceFill(['password' => $individualPassword])->save();
        $this->baseline()->initialize(domain: $domain, commonPassword: $password);
        $this->assertTrue(Hash::check($individualPassword, $administrator->fresh()->password));
        $this->assertDatabaseCount('users', 31);
    }

    public function test_credential_upgrade_preserves_operational_data_and_is_repeatable(): void
    {
        $this->prepareAndSeed();
        $student = $this->user('student.it');
        $student->forceFill(['email_verified_at' => now(), 'remember_token' => Str::random(60)])->save();
        $request = SpaceRequest::query()->create([
            'public_reference' => 'DEV-UPGRADE-PRESERVE', 'requester_id' => $student->id,
            'department_id' => $student->department_id, 'type' => 'Facility', 'title' => 'Existing draft',
            'status' => 'Draft', 'applied_on' => today(), 'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'student', 'department_snapshot' => 'IT',
        ]);
        DB::table('signature_versions')->insert([
            'user_id' => $student->id, 'version_number' => 1, 'sha256' => hash('sha256', Str::random(32)),
            'uploaded_at' => now(),
        ]);
        DB::table('sessions')->insert([
            ['id' => 'obsolete-baseline-session', 'user_id' => $student->id, 'payload' => '', 'last_activity' => time()],
            ['id' => 'unrelated-guest-session', 'user_id' => null, 'payload' => '', 'last_activity' => time()],
        ]);
        DB::table('password_reset_tokens')->insert([
            ['email' => $student->email, 'token' => Str::random(64), 'created_at' => now()],
            ['email' => 'unrelated-guest@example.test', 'token' => Str::random(64), 'created_at' => now()],
        ]);

        $identityFields = ['id', 'name', 'active', 'role_id', 'department_id', 'office_id', 'must_change_password'];
        $identities = User::query()->orderBy('id')->get($identityFields)->toArray();
        $tables = ['resources', 'equipment_property_codes', 'personnel_assignments', 'requests', 'signature_versions'];
        $protected = collect($tables)->mapWithKeys(fn ($table) => [$table => DB::table($table)->orderBy('id')->get()->toJson()]);
        $audit = DB::table('audit_events')->orderBy('id')->get();
        $upgrade = $this->credentialUpgrade();
        $password = $this->compliantDemoPassword();

        $this->assertFalse($upgrade->inspect(DB::connection()));
        $this->assertSame(31, User::query()->where('email', 'like', '%@spacepass.test')->count());
        $this->assertTrue($upgrade->upgrade(DB::connection(), $password));

        $this->assertSame($this->institutionalAddresses(), User::query()->orderBy('email')->pluck('email')->all());
        $this->assertSame($identities, User::query()->orderBy('id')->get($identityFields)->toArray());
        $this->assertTrue(User::query()->get()->every(fn (User $user) => Hash::check($password, $user->password)));
        $this->assertSame(31, User::query()->distinct()->count('password'));
        $this->assertSame(0, User::query()->whereNotNull('email_verified_at')->count());
        $this->assertNull($student->fresh()->getRememberToken());
        $this->assertDatabaseMissing('sessions', ['id' => 'obsolete-baseline-session']);
        $this->assertDatabaseHas('sessions', ['id' => 'unrelated-guest-session']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $student->email]);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'unrelated-guest@example.test']);
        foreach ($protected as $table => $snapshot) {
            $this->assertTrue($snapshot === DB::table($table)->orderBy('id')->get()->toJson(), "Unexpected changes in {$table}.");
        }
        $this->assertTrue($audit->toJson() === DB::table('audit_events')->whereIn('id', $audit->pluck('id'))->orderBy('id')->get()->toJson());
        $this->assertSame($student->id, $request->fresh()->requester_id);

        $individualPassword = $this->compliantDemoPassword();
        $student->refresh()->forceFill(['password' => $individualPassword, 'email_verified_at' => now()])->save();
        $this->assertTrue($upgrade->inspect(DB::connection()));
        $this->assertFalse($upgrade->upgrade(DB::connection(), $this->compliantDemoPassword()));
        $this->assertTrue(Hash::check($individualPassword, $student->fresh()->password));
        $this->assertTrue($student->fresh()->hasVerifiedEmail());
    }

    public function test_credential_upgrade_keeps_the_original_baseline_integrity_marker_valid(): void
    {
        $this->prepareAndSeed();
        $password = $this->compliantDemoPassword();

        $this->assertTrue($this->credentialUpgrade()->upgrade(DB::connection(), $password));

        // The legacy marker fingerprints the original synthetic-domain seed. The
        // upgrade audit and expected institutional domain must not invalidate it.
        $this->baseline()->initialize(domain: SharedBaselineIdentity::INSTITUTIONAL_DOMAIN);
        $this->assertDatabaseHas('audit_events', ['action' => BaselineCredentialUpgrade::MARKER]);
        $this->assertSame(31, User::query()->where('email', 'like', '%@dwcc.edu.ph')->count());
    }

    public function test_credential_upgrade_refuses_a_collision_without_changing_the_roster(): void
    {
        $this->prepareAndSeed();
        $student = $this->user('student.it');
        $collision = User::factory()->create(['email' => 'student.it@dwcc.edu.ph', 'role_id' => $student->role_id]);
        $upgrade = $this->credentialUpgrade();

        try {
            $upgrade->upgrade(DB::connection(), $this->compliantDemoPassword());
            $this->fail('A colliding target address must be refused.');
        } catch (LogicException) {
            $this->assertSame(31, User::query()->where('email', 'like', '%@spacepass.test')->count());
            $this->assertSame($collision->id, User::query()->where('email', 'student.it@dwcc.edu.ph')->sole()->id);
        }
    }

    public function test_credential_upgrade_rolls_back_after_a_user_update_fails(): void
    {
        $this->prepareAndSeed();
        $auditCount = DB::table('audit_events')->count();
        $password = $this->compliantDemoPassword();
        DB::listen(static function (QueryExecuted $query): void {
            if (preg_match('/^update .users./i', $query->sql)) {
                throw new LogicException('Simulated credential upgrade failure.');
            }
        });

        $this->assertRefused(
            fn () => $this->credentialUpgrade()->upgrade(DB::connection(), $password),
            'Simulated credential upgrade failure.',
        );
        $this->assertSame(31, User::query()->where('email', 'like', '%@spacepass.test')->count());
        $this->assertTrue(User::query()->get()->every(fn (User $user) => ! Hash::check($password, $user->password)));
        $this->assertDatabaseCount('audit_events', $auditCount);
    }

    public function test_upgraded_account_can_recover_its_password_and_verify_the_new_address(): void
    {
        $this->prepareAndSeed();
        Notification::fake();
        $student = $this->user('student.it');
        $oldLink = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
            'id' => $student->id, 'hash' => sha1($student->email),
        ]);
        $this->credentialUpgrade()->upgrade(DB::connection(), $this->compliantDemoPassword());
        config(['session.driver' => 'array']);
        $student->refresh();

        $this->post(route('password.email'), ['email' => $student->email])->assertSessionHasNoErrors();
        $reset = Notification::sent($student, ResetPassword::class)->sole();
        $newPassword = $this->compliantDemoPassword();
        $this->post(route('password.update'), [
            'token' => $reset->token, 'email' => $student->email,
            'password' => $newPassword, 'password_confirmation' => $newPassword,
        ])->assertRedirect(route('login'));
        $this->post(route('login'), ['email' => $student->email, 'password' => $newPassword])->assertRedirect(route('dashboard'));
        $this->get($oldLink)->assertForbidden();
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
        $this->post(route('verification.send'))->assertRedirect();
        Notification::assertSentTo($student, VerifyEmail::class);
        $newLink = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
            'id' => $student->id, 'hash' => sha1($student->email),
        ]);
        $this->get($newLink)->assertRedirect(route('dashboard'));
        $this->assertTrue($student->fresh()->hasVerifiedEmail());
    }

    public function test_connected_write_database_must_match_even_when_configuration_looks_correct(): void
    {
        $pdo = DB::connection()->getPdo();
        $this->targetEnvironment('local');
        $parameters = config('database.connections.mysql');
        $connection = new MySqlConnection($pdo, SharedBaselineSeeder::DATABASE, '', $parameters);
        $original = DB::getFacadeRoot();
        $resolver = new DatabaseManager($this->app, $this->app->make(ConnectionFactory::class));
        $resolver->extend('mysql', fn () => $connection);
        DB::swap($resolver);
        try {
            $this->artisan('spacepass:baseline', ['--check' => true])
                ->expectsOutputToContain('did not select the authorized baseline database')->assertExitCode(1)->run();
        } finally {
            DB::swap($original);
        }
    }

    public function test_clean_initialization_and_repeat_preserve_inventory_and_changed_passwords(): void
    {
        $this->assertRefused(fn () => $this->baseline()->run(), 'Prepare the catalogs');
        $this->assertDatabaseCount('roles', 0);
        $this->prepareAndSeed();

        $this->assertDatabaseCount('roles', 10);
        $this->assertDatabaseMissing('roles', ['code' => 'vpaa']);
        $this->assertDatabaseCount('departments', 8);
        $this->assertDatabaseCount('offices', 5);
        $this->assertDatabaseCount('users', 31);
        $this->assertDatabaseCount('personnel_assignments', 16);
        $this->assertDatabaseCount('resources', 13);
        $this->assertDatabaseCount('resource_serials', 2);
        $this->assertDatabaseCount('equipment_set_instances', 2);
        $this->assertDatabaseCount('equipment_set_components', 8);
        $this->assertDatabaseCount('equipment_property_codes', 17);
        $this->assertDatabaseCount('equipment_serial_numbers', 2);
        $this->assertDatabaseCount('audit_events', 45);
        foreach (['requests', 'request_approvals', 'equipment_movements', 'equipment_incidents', 'notifications', 'signature_versions'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }

        $this->assertSame('ISSO', DB::table('offices as child')->join('offices as parent', 'parent.id', '=', 'child.parent_office_id')
            ->where('child.code', 'LIGHTS_SOUNDS')->value('parent.code'));
        $this->assertSame(5, User::query()->whereNotNull('office_id')->whereHas('office', fn ($q) => $q->whereColumn('offices.manager_role_id', 'users.role_id'))->count());
        $this->assertSame(8, User::query()->whereHas('role', fn ($q) => $q->where('code', 'student'))->whereNotNull('department_id')->count());
        $this->assertSame(31, User::query()->where('email', 'like', '%@spacepass.test')->count());
        $this->assertSame(31, User::query()->distinct()->count('password'));
        $this->assertSame(0, User::query()->whereNotNull('email_verified_at')->count());
        $this->assertSame(1, Resource::query()->where('kind', 'Service')->count());
        $service = $this->resource('DEV-SVC-LIGHTS-SOUND');
        $this->assertSame('Service', $service->kind);
        $this->assertSame('LIGHTS_SOUNDS', $service->office->code);
        $lab = $this->resource('DEV-FAC-LAB');
        $this->assertSame('COMLAB', $lab->office->code);
        $this->assertSame('DEV-EQP-LAB-HEADSETS', $lab->assignedEquipment()->sole()->code);
        $this->assertSame('ISSO', $this->resource('DEV-FAC-ACTIVITY')->office->code);
        $this->assertSame(5, Resource::query()->where('recording_method', 'quantity')->count());
        $this->assertSame(4, Resource::query()->where('recording_method', 'per_item')->where('is_set', false)->count());
        $this->assertSame(2, DB::table('equipment_serial_numbers')->where('normalized_serial', 'dev-serial-001')->distinct()->count('manufacturer_key'));
        $this->assertSame('dev-eqp-projector', $this->resource('DEV-EQP-PROJECTOR')->propertyCode->normalized_code);
        $projector = $this->resource('DEV-EQP-PROJECTOR-02');
        $this->assertSame('dev-eqp-projector-02', $projector->propertyCode->normalized_code);
        $this->assertSame('PROPERTIES', $projector->office->code);
        $this->assertSame('separate', $projector->borrow_mode);
        $this->assertSame(1, $projector->total_quantity);
        $sets = $this->resource('DEV-EQP-WORKSTATIONS');
        $this->assertSame(2, $sets->total_quantity);
        $this->assertSame(0, $sets->unavailable_quantity);
        $this->assertSame([4, 4], $sets->setInstances()->withCount('components')->pluck('components_count')->all());

        $owner = $this->user('personnel.comlab');
        $password = Str::random(32);
        $owner->update(['password' => $password, 'must_change_password' => false]);
        $hash = $owner->fresh()->password;
        $this->baseline()->run();
        $this->baseline()->initialize(referenceOnly: true);

        $this->assertTrue(Hash::check($password, $owner->fresh()->password));
        $this->assertTrue(hash_equals($hash, $owner->fresh()->password));
        $this->assertFalse($owner->fresh()->must_change_password);
        $this->assertDatabaseCount('users', 31);
        $this->assertDatabaseCount('resources', 13);
        $this->assertDatabaseCount('audit_events', 45);
    }

    public function test_concurrent_initializer_is_refused_without_mutation(): void
    {
        $db = DB::build(config('database.connections.mysql'));
        $this->assertSame('dwcc_space_pass_testing', $db->selectOne('SELECT DATABASE() AS name', [], false)->name);
        $lock = 'dwcc:shared-baseline:'.$db->getDatabaseName();
        $this->assertSame(1, (int) $db->selectOne('SELECT GET_LOCK(?, 0) AS acquired', [$lock], false)->acquired);
        try {
            $this->assertRefused(fn () => $this->baseline()->initialize(referenceOnly: true), 'Another baseline initializer');
            $this->assertDatabaseCount('roles', 0);
        } finally {
            $db->selectOne('SELECT RELEASE_LOCK(?)', [$lock], false);
            $db->disconnect();
        }
    }

    public function test_unexpected_reference_records_and_incomplete_initialization_are_protected(): void
    {
        $baseline = $this->baseline();
        $baseline->initialize(referenceOnly: true);
        Department::query()->where('code', 'IT')->update(['name' => 'Conflicting School']);
        $this->assertRefused(fn () => $baseline->initialize(referenceOnly: true), 'Conflicting school record: IT');
        $this->assertDatabaseHas('departments', ['code' => 'IT', 'name' => 'Conflicting School']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_conflicting_inventory_and_operational_records_are_protected_on_repeat(): void
    {
        $this->prepareAndSeed();
        $baseline = $this->baseline();
        DB::table('resources')->where('code', 'DEV-EQP-CHAIRS')->update(['total_quantity' => 31]);
        $this->assertRefused(fn () => $baseline->run(), 'baseline has changed or is incomplete');
        $this->assertDatabaseHas('resources', ['code' => 'DEV-EQP-CHAIRS', 'total_quantity' => 31]);
        $this->assertDatabaseCount('audit_events', 45);

        $student = $this->user('student.it');
        SpaceRequest::query()->create([
            'public_reference' => 'DEV-UNEXPECTED-001', 'requester_id' => $student->id,
            'department_id' => $student->department_id, 'type' => 'Facility', 'title' => 'Protected draft',
            'status' => 'Draft', 'applied_on' => today(), 'requester_name_snapshot' => $student->name,
            'requester_role_snapshot' => 'student', 'department_snapshot' => 'IT',
        ]);
        $this->assertRefused(fn () => $baseline->run(), 'existing records in requests');
        $this->assertDatabaseHas('requests', ['title' => 'Protected draft']);
    }

    public function test_seeded_property_and_serial_identifiers_participate_in_existing_uniqueness_rules(): void
    {
        $this->prepareAndSeed();
        $owner = $this->user('personnel.lights-sounds');
        $inventory = app(ResourceManagementService::class);
        $item = [
            'kind' => 'Equipment', 'name' => 'Development Collision Attempt', 'recording_method' => 'per_item',
            'is_set' => false, 'borrow_mode' => 'separate', 'equipment_condition' => 'Good',
        ];

        foreach ([
            ['code', ['code' => ' dev-set-1-monitor ']],
            ['code', ['code' => ' dev-eqp-projector-02 ']],
            ['serial_number', ['serial_number' => ' dev-serial-001 ', 'manufacturer_name' => ' development AUDIO a ']],
        ] as [$field, $identifiers]) {
            try {
                $inventory->create($owner, $item + $identifiers);
                $this->fail('The normalized duplicate should have been refused.');
            } catch (ValidationException $e) {
                $this->assertArrayHasKey($field, $e->errors());
            }
        }
        $this->assertDatabaseCount('resources', 13);
        $this->assertDatabaseCount('equipment_property_codes', 17);
        $this->assertDatabaseCount('equipment_serial_numbers', 2);
    }

    public function test_failures_roll_back_accounts_assignments_inventory_and_audit(): void
    {
        $this->prepareAdministrator();
        Resource::creating(static function (Resource $resource): void {
            if ($resource->code === 'DEV-EQP-TABLES') {
                throw ValidationException::withMessages(['code' => 'Simulated inventory validation failure.']);
            }
        });
        try {
            $this->baseline()->run();
            $this->fail('Initialization should fail inside the transaction.');
        } catch (ValidationException $e) {
            $this->assertSame('Simulated inventory validation failure.', $e->errors()['code'][0]);
        }

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('personnel_assignments', 0);
        $this->assertDatabaseCount('resources', 0);
        $this->assertDatabaseCount('equipment_property_codes', 0);
        $this->assertDatabaseCount('audit_events', 1);
    }

    public static function recoverableAccounts(): array
    {
        return [
            'student' => ['student.it', 'New Reservation', false],
            'properties personnel' => ['personnel.properties', 'Equipment Management', true],
        ];
    }

    #[DataProvider('recoverableAccounts')]
    public function test_synthetic_account_uses_existing_recovery_verification_and_navigation(string $email, string $navigation, bool $mustChangePassword): void
    {
        $this->prepareAndSeed();
        Notification::fake();
        $account = $this->user($email);
        $password = Str::random(32);
        $this->assertSame($mustChangePassword, $account->must_change_password);

        $this->post(route('password.email'), ['email' => $account->email])->assertSessionHasNoErrors();
        $reset = Notification::sent($account, ResetPassword::class)->sole();
        $this->post(route('password.update'), [
            'token' => $reset->token, 'email' => $account->email,
            'password' => $password, 'password_confirmation' => $password,
        ])->assertRedirect(route('login'));
        $this->assertFalse($account->fresh()->must_change_password);
        $this->post(route('login'), ['email' => $account->email, 'password' => $password])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
        $this->post(route('verification.send'))->assertRedirect();
        Notification::assertSentTo($account, VerifyEmail::class);
        $this->get(URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
            'id' => $account->id, 'hash' => sha1($account->email),
        ]))->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk()->assertSee($navigation);
        $this->get(route('admin.offices.index'))->assertForbidden();
        $this->baseline()->run();
    }

    public function test_seeded_service_is_visible_to_technical_support_and_not_other_owners(): void
    {
        $this->prepareAndSeed();
        $password = Str::random(32);
        $service = $this->resource('DEV-SVC-LIGHTS-SOUND');
        $technicalSupport = $this->activateForWorkflow('personnel.lights-sounds', $password);
        $comlab = $this->activateForWorkflow('personnel.comlab', $password);

        $this->actingAs($technicalSupport)->get(route('resources.index', ['kind' => 'Service']))
            ->assertOk()->assertSee('Technical Services')->assertSee($service->name);
        $this->actingAs($comlab)->get(route('resources.show', $service))->assertForbidden();
    }

    public function test_seeded_inventory_supports_multi_office_approval_and_all_inspection_modes(): void
    {
        $this->prepareAndSeed();
        Storage::fake('local');
        $password = Str::random(32);
        $student = $this->activateForWorkflow('student.it', $password);
        $isso = $this->activateForWorkflow('personnel.isso', $password);
        $comlab = $this->activateForWorkflow('personnel.comlab', $password);
        $properties = $this->activateForWorkflow('personnel.properties', $password);
        $admin = $this->activateForWorkflow('admin', $password);
        $pool = $this->resource('DEV-EQP-CHAIRS');
        $serial = Resource::query()->where('name', 'Development Audio Recorder')->sole();
        $property = $this->resource('DEV-EQP-PROJECTOR');
        $secondProjector = $this->resource('DEV-EQP-PROJECTOR-02');
        $set = $this->resource('DEV-EQP-WORKSTATIONS');
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(7)->setTime(9, 0);
        $end = $start->addHours(2);
        $this->actingAs($student)->post(route('requests.equipment.store'), $this->submission($start, $end) + [
            'items' => [$pool->id => 2, $serial->id => 1, $property->id => 1, $secondProjector->id => 1, $set->id => 1],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::query()->where('requester_id', $student->id)->sole();
        $approval = app(RequestApprovalService::class);
        $route = $approval->route($request);
        $this->assertSame(['equipment_owners'], array_column($route, 'key'));
        $this->assertCount(3, $route[0]['reviewers']);
        $availability = app(AvailabilityService::class);
        $this->assertSame(12, $availability->equipment($pool, $start, $end)->available);

        foreach ([[$isso, [$pool, $serial]], [$properties, [$property, $secondProjector]], [$comlab, [$set]]] as [$actor, $items]) {
            $request->refresh();
            $decisions = [];
            foreach ($items as $item) {
                $decisions[$request->items()->where('resource_id', $item->id)->sole()->id] = ['decision' => 'Approved'];
            }
            $this->actingAs($actor)->post(route('approvals.approve', $request), $this->authorization($request, $password) + [
                'consent' => '1', 'item_decisions' => $decisions,
                'document_version_ids' => array_map(fn ($version) => $version->id, $approval->signingDocuments($actor, $request)),
            ])->assertRedirect()->assertSessionHasNoErrors();
        }
        $this->assertSame('Approved', $request->fresh()->status);
        $this->assertSame(10, $availability->equipment($pool->fresh(), $start, $end)->available);

        $this->travelTo($end->subMinutes(30));
        $this->withSession(['_spacepass_last_activity' => now()->getTimestamp()]);
        $items = $request->items()->get()->keyBy('resource_id');
        foreach ([
            [$isso, $pool, 'quantity', 'counts[good]'],
            [$isso, $serial, 'individual', 'DEV-SERIAL-001'],
            [$properties, $property, 'individual', 'DEV-EQP-PROJECTOR'],
            [$properties, $secondProjector, 'individual', 'DEV-EQP-PROJECTOR-02'],
            [$comlab, $set, 'set', 'DEV-SET-1-MONITOR'],
        ] as [$actor, $resource, $mode, $identifier]) {
            $this->actingAs($actor)->get(route('equipment-accountability.show', $items[$resource->id]))
                ->assertOk()->assertSee('data-mode="'.$mode.'"', false)->assertSee($identifier);
        }
        $quantityItem = $items[$pool->id];
        $this->actingAs($admin)->get(route('equipment-accountability.show', $quantityItem))
            ->assertOk()->assertSee('Return inspection is read-only');
        $this->post(route('equipment-accountability.return', $quantityItem), $this->authorization($request->fresh(), $password) + [
            'counts' => ['good' => 1],
        ])->assertForbidden();

        $this->actingAs($isso)->post(route('equipment-accountability.return', $quantityItem), $this->authorization($request->fresh(), $password) + [
            'counts' => ['good' => 1],
        ])->assertSessionHasNoErrors();
        $this->assertSame('Partial Return', EquipmentAccountabilityStatus::for($quantityItem->fresh(), $request->fresh())['label']);
        $this->post(route('equipment-accountability.return', $quantityItem), $this->authorization($request->fresh(), $password) + [
            'counts' => ['lost' => 1], 'loss_notes' => 'One demonstration unit is missing.',
        ])->assertSessionHasNoErrors();
        $incident = $quantityItem->incidents()->sole();
        $this->assertSame('With Incident', EquipmentAccountabilityStatus::for($quantityItem->fresh(), $request->fresh())['label']);
        $this->post(route('equipment-accountability.recover', $incident), $this->authorization($request->fresh(), $password) + [
            'quantity' => 1, 'condition' => 'Good', 'notes' => 'The demonstration unit was found.',
        ])->assertSessionHasNoErrors();
        $this->assertNotNull($incident->fresh()->resolved_at);
        $this->assertSame(['return', 'loss', 'recovery'], $quantityItem->movements()->orderBy('id')->pluck('type')->all());

        $firstProjectorItem = $items[$property->id];
        $secondProjectorItem = $items[$secondProjector->id];
        $this->assertSame(1, $firstProjectorItem->requested_quantity);
        $this->assertSame(1, $secondProjectorItem->requested_quantity);
        $this->actingAs($properties)->post(route('equipment-accountability.return', $firstProjectorItem), $this->authorization($request->fresh(), $password) + [
            'inspection_rows' => ['code-'.$property->propertyCode->id => ['conditions' => ['Good']]],
        ])->assertSessionHasNoErrors();
        $request->refresh();
        $this->assertSame('Approved', $request->status);
        $this->assertSame('Completed', EquipmentAccountabilityStatus::for($firstProjectorItem->fresh(), $request)['label']);
        $this->assertSame('Pending Return', EquipmentAccountabilityStatus::for($secondProjectorItem->fresh(), $request)['label']);
    }

    public function test_seeded_facility_accepts_pdf_and_uses_the_current_approval_route(): void
    {
        $this->prepareAndSeed();
        Storage::fake('local');
        $password = Str::random(32);
        $student = $this->activateForWorkflow('student.it', $password);
        foreach (['adviser.it', 'dean.it', 'personnel.comlab', 'personnel.gs', 'vpa'] as $reviewer) {
            $this->activateForWorkflow($reviewer, $password);
        }
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(9)->setTime(9, 0);
        $payload = $this->submission($start, $start->addHours(2)) + [
            'classification' => 'Academic', 'facility_resource_id' => $this->resource('DEV-FAC-LAB')->id,
            'items' => [$this->resource('DEV-EQP-TABLES')->id => 2], 'items_present' => '1',
        ];
        $this->actingAs($student)->post(route('requests.facilities.store'), $payload)
            ->assertRedirect()->assertSessionHasErrors('loi');
        $this->post(route('requests.facilities.store'), array_replace($payload, [
            'submission_key' => (string) Str::uuid(),
            'loi' => UploadedFile::fake()->createWithContent('development-loi.pdf', "%PDF-1.4\n%%EOF\n"),
        ]))->assertRedirect()->assertSessionHasNoErrors();

        $request = SpaceRequest::query()->where('requester_id', $student->id)->where('type', 'Facility')->sole();
        $this->assertSame('Pending Approval', $request->status);
        $this->assertSame(['adviser', 'dean', 'other_equipment_owners', 'comlab', 'vpa'],
            array_column(app(RequestApprovalService::class)->route($request), 'key'));
        $this->assertNotNull($request->linkedChild);
        $this->assertTrue($request->documents()->where('kind', 'loi')->exists());
    }

    private function baseline(): SharedBaselineSeeder
    {
        return new class extends SharedBaselineSeeder
        {
            protected function verifiedConnection(): Connection
            {
                $db = DB::connection();
                if (! app()->runningUnitTests() || ! app()->environment('testing') || $db->getDriverName() !== 'mysql'
                    || $db->getDatabaseName() !== 'dwcc_space_pass_testing' || $db->transactionLevel() < 1
                    || $db->selectOne('SELECT DATABASE() AS name', [], false)->name !== 'dwcc_space_pass_testing') {
                    throw new LogicException('The transactional baseline test harness refused the connection.');
                }

                return $db;
            }
        };
    }

    private function prepareAdministrator(string $domain = SharedBaselineIdentity::SYNTHETIC_DOMAIN, ?string $password = null): void
    {
        Notification::fake();
        $this->baseline()->initialize(referenceOnly: true, domain: $domain);
        $password ??= $this->compliantDemoPassword();
        $this->artisan('spacepass:admin:create', ['--local' => true])
            ->expectsQuestion('Administrator email', "admin@{$domain}")
            ->expectsQuestion('Name', 'Development Administrator')
            ->expectsQuestion('Password', $password)->expectsQuestion('Confirm password', $password)
            ->assertExitCode(0)->run();
    }

    private function prepareAndSeed(): void
    {
        $this->prepareAdministrator();
        $this->baseline()->run();
    }

    private function compliantDemoPassword(): string
    {
        return 'Aa1!'.Str::random(24);
    }

    private function credentialUpgrade(): BaselineCredentialUpgrade
    {
        config(['session.driver' => 'database']);

        return app(BaselineCredentialUpgrade::class);
    }

    private function institutionalAddresses(): array
    {
        $prefixes = [
            'admin', 'vpa', 'personnel.comlab', 'personnel.isso', 'personnel.properties',
            'personnel.gs', 'personnel.lights-sounds',
        ];
        foreach (['it', 'acct', 'bhtm', 'cj', 'edu', 'eng', 'afa', 'as'] as $school) {
            foreach (['student', 'adviser', 'dean'] as $role) {
                $prefixes[] = "{$role}.{$school}";
            }
        }
        $addresses = array_map(fn ($prefix) => $prefix.'@dwcc.edu.ph', $prefixes);
        sort($addresses);

        return $addresses;
    }

    private function targetEnvironment(string $environment, array $override = []): void
    {
        $previous = getenv('DWCC_SHARED_BASELINE_TARGET', true);
        $target = $override['target'] ?? SharedBaselineSeeder::DATABASE;
        unset($override['target']);
        putenv($target ? 'DWCC_SHARED_BASELINE_TARGET='.$target : 'DWCC_SHARED_BASELINE_TARGET');
        $this->beforeApplicationDestroyed(fn () => putenv($previous === false
            ? 'DWCC_SHARED_BASELINE_TARGET' : 'DWCC_SHARED_BASELINE_TARGET='.$previous));
        $this->app['env'] = $environment;
        config([
            'app.env' => $environment,
            'database.connections.mysql' => array_replace(config('database.connections.mysql'), [
                'database' => SharedBaselineSeeder::DATABASE,
            ], $override),
        ]);
    }

    private function assertRefused(callable $initialize, string $reason): void
    {
        try {
            $initialize();
            $this->fail('The baseline should have refused this state.');
        } catch (LogicException $e) {
            $this->assertStringContainsString($reason, $e->getMessage());
        }
    }

    private function user(string $name): User
    {
        return User::query()->where('email', $name.'@spacepass.test')->sole();
    }

    private function resource(string $code): Resource
    {
        return Resource::query()->where('code', $code)->sole();
    }

    private function activateForWorkflow(string $name, string $password): User
    {
        $user = $this->user($name);
        $user->forceFill(['email_verified_at' => now(), 'must_change_password' => false, 'password' => $password])->save();

        return $user;
    }

    private function authorization(SpaceRequest $request, string $password): array
    {
        return [
            'optimistic_version' => $request->optimistic_version, 'idempotency_key' => (string) Str::uuid(), 'password' => $password,
        ];
    }

    private function submission(CarbonImmutable $start, CarbonImmutable $end): array
    {
        return [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(), 'title' => 'Development reservation',
            'purpose' => 'An isolated workflow check using the shared baseline.',
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $end->format('Y-m-d\TH:i'),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ];
    }
}
