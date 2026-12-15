<?php

namespace App\Services;

use Database\Seeders\SharedBaselineSeeder;
use Illuminate\Auth\Events\Registered;
use Illuminate\Console\Command;
use Illuminate\Database\Migrations\Migrator;
use LogicException;
use Throwable;

class SharedBaselineInitializer
{
    public function __construct(
        private readonly SharedBaselineConnection $guard,
        private readonly SharedBaselineSeeder $seeder,
        private readonly InitialAdministratorProvisioner $administrator,
        private readonly Migrator $migrator,
    ) {}

    public function run(Command $command, bool $interactive): int
    {
        $stage = 'target verification';
        $institutional = (bool) $command->option('institutional-demo');
        $commonMode = (bool) $command->option('common-password');
        $domain = $institutional ? SharedBaselineIdentity::INSTITUTIONAL_DOMAIN : SharedBaselineIdentity::SYNTHETIC_DOMAIN;

        try {
            $db = $this->guard->verify();
            $lock = 'dwcc:shared-baseline:'.$db->getDatabaseName();
            if ((int) $db->selectOne('SELECT GET_LOCK(?, 0) AS acquired', [$lock], false)->acquired !== 1) {
                throw new LogicException('Another baseline initializer is using this database.');
            }

            try {
                if ($db->getSchemaBuilder()->hasTable('audit_events')
                    && $db->table('audit_events')->where('action', BaselineCredentialUpgrade::MARKER)->exists()) {
                    throw new LogicException('This working demo database already ran the credential upgrade. Continue using it without rerunning initialization.');
                }
                if ($institutional) {
                    DemoMailSafety::verify();
                }

                $stage = 'forward migrations';
                $this->migrate($command);

                $stage = 'reference catalogs';
                $this->seeder->initialize(referenceOnly: true, guard: $this->guard, domain: $domain);

                $stage = 'administrator provisioning';
                $needsAdministrator = $this->seeder->needsAdministrator($this->guard, $domain, $commonMode);
                $commonPassword = null;
                if ($needsAdministrator || ($commonMode && ! $this->seeder->hasInitializationMarker($this->guard))) {
                    if (! $interactive) {
                        throw new LogicException('Run interactively to enter and confirm the baseline password.');
                    }
                    $password = (string) $command->secret($commonMode ? 'Common demo password' : 'Password', false);
                    $confirmation = (string) $command->secret('Confirm password', false);
                    if ($commonMode) {
                        SharedBaselineIdentity::password($password, $confirmation);
                        $commonPassword = $password;
                    }
                }

                if ($needsAdministrator) {
                    $this->administrator->assertAvailable(local: true);
                    $email = SharedBaselineIdentity::email('admin', $domain);
                    $command->info('Provisioning the synthetic administrator '.$email);
                    $user = $this->administrator->create(
                        $this->guard->verify(), true, $email, SharedBaselineSeeder::ADMIN_NAME,
                        $password, $confirmation, baselineCommonPassword: $commonMode,
                    );
                    if ($institutional) {
                        DemoMailSafety::verify();
                    }

                    try {
                        event(new Registered($user));
                    } catch (Throwable) {
                        $command->warn('The administrator was saved. After initialization, fix local mail and use Resend Verification Email.');
                    }
                }

                $stage = 'baseline inventory and accounts';
                $this->seeder->initialize(guard: $this->guard, domain: $domain, commonPassword: $commonPassword);

                $stage = 'final integrity verification';
                $this->seeder->verifyInitialized($this->guard, $domain);
            } finally {
                // Do not issue a release on a replacement connection.
                try {
                    $this->guard->verify()->selectOne('SELECT RELEASE_LOCK(?)', [$lock], false);
                } catch (Throwable) {
                    $command->warn('The initialization lock could not be released explicitly. Close this Artisan process before retrying.');
                }
            }
        } catch (LogicException $exception) {
            $command->error('Baseline stopped during '.$stage.'. '.$exception->getMessage());

            return Command::FAILURE;
        } catch (Throwable) {
            $command->error('Baseline stopped during '.$stage.'. Preserve the schema and inspect the state before resuming.');

            return Command::FAILURE;
        }

        $command->info('Shared baseline initialized and verified.');

        return Command::SUCCESS;
    }

    private function migrate(Command $command): void
    {
        $db = $this->guard->verify();
        $path = database_path('migrations');

        $this->migrator->usingConnection($db->getName(), function () use ($command, $db, $path): void {
            $repository = $this->migrator->getRepository();
            if ($repository->getConnection() !== $db || $this->migrator->resolveConnection(null) !== $db) {
                throw new LogicException('The migrator and ledger must use the verified connection.');
            }

            $tables = $db->table('information_schema.tables')->where('table_schema', $db->getDatabaseName())
                ->get(['TABLE_NAME as name', 'TABLE_TYPE as type', 'ENGINE as engine']);
            if ($tables->contains(fn ($table) => $table->type !== 'BASE TABLE' || $table->engine !== 'InnoDB')
                || $db->table('information_schema.triggers')->where('trigger_schema', $db->getDatabaseName())->exists()) {
                throw new LogicException('The baseline target contains views, triggers, or non-InnoDB tables.');
            }

            $exists = $repository->repositoryExists();
            $ran = $exists ? $repository->getRan() : [];
            $expected = array_keys($this->migrator->getMigrationFiles([$path]));
            if ($ran !== array_slice($expected, 0, count($ran))) {
                throw new LogicException('The migration ledger does not match a contiguous sequence of checked-in migrations.');
            }
            if ($exists && count($ran) === count($expected)) {
                return;
            }
            if (! $exists && $tables->isNotEmpty()) {
                throw new LogicException('A nonempty schema without a migration ledger cannot be initialized.');
            }
            if ($exists && ! $command->option('resume-migration')) {
                throw new LogicException('Migration is incomplete. Inspect the schema and ledger before using --resume-migration.');
            }
            foreach ($tables as $table) {
                if ($table->name !== 'migrations' && $db->table($table->name)->exists()) {
                    throw new LogicException('The partially migrated schema contains records. Preserve it for review.');
                }
            }

            if (! $exists) {
                $this->guard->verify();
                $repository->createRepository();
            }
            $this->guard->verify();
            $this->migrator->setOutput($command->getOutput())->run([$path]);
            if (array_diff($expected, $repository->getRan()) !== []) {
                throw new LogicException('The migration ledger is incomplete. Inspect the schema before resuming.');
            }
        });
    }
}
