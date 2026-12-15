<?php

use App\Models\AuditEvent;
use App\Models\User;
use App\Services\BaselineCredentialUpgrade;
use App\Services\DemoMailSafety;
use App\Services\InitialAdministratorProvisioner;
use App\Services\ReservationAutomationService;
use App\Services\SharedBaselineConnection;
use App\Services\SharedBaselineIdentity;
use App\Services\SharedBaselineInitializer;
use Database\Seeders\SharedBaselineSeeder;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('spacepass:reservations:automate', function (ReservationAutomationService $automation) {
    $result = $automation->run();
    $this->info('Reservation automation completed: '.json_encode($result, JSON_THROW_ON_ERROR));
})->purpose('Run reservation reminders, inactivity cancellations, and no-show checks');

Schedule::command('spacepass:reservations:automate')->everyMinute()->withoutOverlapping();

Artisan::command('spacepass:baseline {--check : Verify the database target without writing} {--reference-only : Prepare the catalogs for administrator provisioning}', function (SharedBaselineSeeder $baseline) {
    if ($this->option('check') && $this->option('reference-only')) {
        $this->error('Choose either --check or --reference-only.');

        return 1;
    }

    try {
        if ($this->option('check')) {
            $baseline->checkTarget();
            $this->info('Verified local MySQL write target: '.SharedBaselineSeeder::DATABASE);
        } else {
            $baseline->initialize($this->option('reference-only'));
            $this->info($this->option('reference-only') ? 'Baseline catalogs verified.' : 'Shared baseline verified.');
        }
    } catch (LogicException $e) {
        $this->error($e->getMessage());

        return 1;
    } catch (ValidationException $e) {
        $this->error('Baseline validation failed. '.implode(' ', $e->validator->errors()->all()));

        return 1;
    }

    return 0;
})->purpose('Verify or initialize the explicitly authorized local shared baseline');

Artisan::command('spacepass:baseline:init {--confirm-target= : Explicitly authorize this schema for initialization} {--institutional-demo : Use the institutional-format demo roster} {--common-password : Prompt for a shared local demo password} {--resume-migration : Resume only after inspecting a partial schema and its migration ledger}', function (SharedBaselineInitializer $initializer) {
    if ($this->option('confirm-target') !== SharedBaselineSeeder::DATABASE) {
        $this->error('Explicitly authorize the baseline with --confirm-target='.SharedBaselineSeeder::DATABASE);

        return 1;
    }

    return $initializer->run($this, $this->input->isInteractive());
})->purpose('Initialize and verify the authorized local shared baseline');

Artisan::command('spacepass:baseline:upgrade-credentials
    {--confirm-target= : Explicitly authorize the local baseline schema}
    {--dry-run : Verify the target and preview credential changes}
    {--apply : Apply the institutional demonstration credential upgrade}', function (
    SharedBaselineConnection $guard, BaselineCredentialUpgrade $upgrade,
) {
    if ($this->option('confirm-target') !== SharedBaselineConnection::DATABASE
        || $this->option('dry-run') === $this->option('apply')) {
        $this->error('Pass --confirm-target='.SharedBaselineConnection::DATABASE.' and choose exactly one of --dry-run or --apply.');

        return 1;
    }

    try {
        $db = $guard->verify();
        if ($upgrade->inspect($db)) {
            $this->info('The institutional demonstration roster is already installed. No credentials changed.');

            return 0;
        }
        if ($this->option('dry-run')) {
            $this->info('Preview verified 31 seeded accounts. Applying will change their email addresses and passwords, reset email verification, and invalidate their obsolete authentication credentials.');

            return 0;
        }
        DemoMailSafety::verify();
        if (! $this->input->isInteractive()
            || ! $this->confirm('Apply this change to the 31 synthetic accounts in the verified local demonstration database?')) {
            $this->error('Interactive confirmation is required. No credentials changed.');

            return 1;
        }

        $password = (string) $this->secret('Common demonstration password', false);
        SharedBaselineIdentity::password($password, (string) $this->secret('Confirm demonstration password', false));

        $db = $guard->verify();
        $lock = 'dwcc:shared-baseline:'.$db->getDatabaseName();
        if ((int) $db->selectOne('SELECT GET_LOCK(?, 0) AS acquired', [$lock], false)->acquired !== 1) {
            throw new LogicException('Another baseline operation is using this database.');
        }

        try {
            DemoMailSafety::verify();
            $changed = $upgrade->upgrade($guard->verify(), $password);
        } finally {
            try {
                $guard->verify()->selectOne('SELECT RELEASE_LOCK(?)', [$lock], false);
            } catch (Throwable) {
                $this->warn('Close this Artisan process before retrying the baseline lock.');
            }
        }

        $this->info($changed
            ? 'Updated and verified 31 demonstration accounts. Request signed email verification through local Mailpit.'
            : 'The institutional demonstration roster is already installed. No credentials changed.');

        return 0;
    } catch (LogicException $exception) {
        $this->error($exception->getMessage());
    } catch (Throwable) {
        $this->error('Credential upgrade stopped. Run the read-only preview before retrying.');
    }

    return 1;
})->purpose('Preview or apply the approved local demonstration credential upgrade');

Artisan::command('spacepass:admin:create {--local : Allow a non-institutional email in local development only}', function (InitialAdministratorProvisioner $provisioner) {
    $local = (bool) $this->option('local');
    try {
        $provisioner->assertAvailable($local);
        $email = $provisioner->validateEmail((string) $this->ask('Administrator email'), $local);
        $name = (string) $this->ask('Name');
        $password = (string) $this->secret('Password', false);
        $confirmation = (string) $this->secret('Confirm password', false);
        $user = $provisioner->create(DB::connection(), $local, $email, $name, $password, $confirmation);
    } catch (LogicException $e) {
        $this->error($e->getMessage());

        return 1;
    }

    event(new Registered($user));
    $this->info('Administrator created as unverified. Request and complete email verification before using protected pages.');

    return 0;
})->purpose('Create the first System Administrator interactively');

Artisan::command('spacepass:admin:email {--local : Allow a non-institutional email in local development only}', function () {
    $admin = User::whereHas('role', fn ($q) => $q->where('code', 'system_administrator'))->lockForUpdate()->first();
    if (! $admin) {
        $this->error('No System Administrator exists.');

        return 1;
    }
    if (! Hash::check((string) $this->secret('Current administrator password'), $admin->password)) {
        $this->error('Password confirmation failed.');

        return 1;
    }
    $email = strtolower(trim($this->ask('New administrator email')));
    $local = $this->option('local');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->where('id', '<>', $admin->id)->exists()) {
        $this->error('Use a valid, unique email address.');

        return 1;
    }
    if ($local && config('app.env') === 'production') {
        $this->error('The --local mode is unavailable in production.');

        return 1;
    }
    if (! $local && ! str_ends_with($email, '@dwcc.edu.ph')) {
        $this->error('Production email changes require an @dwcc.edu.ph email.');

        return 1;
    }
    DB::transaction(function () use ($admin, $email, $local) {
        $locked = User::lockForUpdate()->findOrFail($admin->id);
        $locked->forceFill(['email' => $email, 'email_verified_at' => null, 'remember_token' => null])->save();
        DB::table('sessions')->where('user_id', $locked->id)->delete();
        AuditEvent::create(['actor_id' => $locked->id, 'actor_role_snapshot' => 'system_administrator', 'actor_department_snapshot' => null, 'action' => 'account.email_changed', 'auditable_type' => User::class, 'auditable_id' => $locked->id, 'outcome' => 'success', 'details' => ['local_development' => $local], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
    });
    event(new Registered($admin->fresh()));
    $this->info('Email updated and verification reset. A local verification message was queued through the configured mail transport.');

    return 0;
})->purpose('Change an existing administrator email after password confirmation');
