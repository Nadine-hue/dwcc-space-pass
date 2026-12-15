<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Connection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use LogicException;

final class BaselineCredentialUpgrade
{
    public const MARKER = 'baseline.credentials_upgraded';

    public function inspect(Connection $db): bool
    {
        return $this->state($db)['upgraded'];
    }

    public function upgrade(Connection $db, #[\SensitiveParameter] string $password): bool
    {
        SharedBaselineIdentity::password($password, $password);
        $this->verifyAuthenticationStorage($db);

        return $db->transaction(function () use ($db, $password): bool {
            $state = $this->state($db, lock: true);
            if ($state['upgraded']) {
                return false;
            }

            $targetEmails = [];
            foreach ($state['users'] as $user) {
                $prefix = strstr($user->email, '@', true);
                $email = SharedBaselineIdentity::email($prefix, SharedBaselineIdentity::INSTITUTIONAL_DOMAIN);
                $targetEmails[] = $email;
                $db->table('users')->where('id', $user->id)->update([
                    'email' => $email,
                    'email_verified_at' => null,
                    'remember_token' => null,
                    'password' => Hash::make($password),
                    'updated_at' => now(),
                ]);
            }

            $ids = $state['users']->pluck('id');
            $updated = $db->table('users')->whereIn('id', $ids)->get(['email', 'password']);
            if ($updated->count() !== count($targetEmails)
                || array_diff($targetEmails, $updated->pluck('email')->all()) !== []
                || $updated->contains(fn ($user) => ! Hash::check($password, $user->password))) {
                throw new LogicException('Updated demonstration credentials did not pass integrity verification.');
            }

            $db->table('password_reset_tokens')->whereIn('email', [...$state['users']->pluck('email')->all(), ...$targetEmails])->delete();
            $db->table('sessions')->whereIn('user_id', $ids)->delete();
            $db->table('audit_events')->insert([
                'actor_id' => null,
                'actor_role_snapshot' => null,
                'auditable_type' => User::class,
                'auditable_id' => $state['adminId'],
                'action' => self::MARKER,
                'outcome' => 'success',
                'details' => json_encode(['version' => 1, 'accounts' => $ids->count()], JSON_THROW_ON_ERROR),
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);

            return true;
        });
    }

    private function state(Connection $db, bool $lock = false): array
    {
        $base = $db->table('audit_events')->useWritePdo()->where('action', 'baseline.initialized')->get();
        $upgrades = $db->table('audit_events')->useWritePdo()->where('action', self::MARKER)->get();
        $baseline = $base->count() === 1 ? $base->first() : null;
        if ($baseline === null || $baseline->outcome !== 'success' || $baseline->auditable_type !== User::class
            || $upgrades->count() > 1) {
            throw new LogicException('A recognized baseline initialization record is required.');
        }

        $version = json_decode($baseline->details, true, flags: JSON_THROW_ON_ERROR)['version'] ?? null;
        $upgraded = $upgrades->isNotEmpty() || $version === 3;
        $domain = $upgraded ? SharedBaselineIdentity::INSTITUTIONAL_DOMAIN : SharedBaselineIdentity::SYNTHETIC_DOMAIN;
        $expected = SharedBaselineIdentity::roster($domain);
        $adminId = (int) $baseline->auditable_id;
        $upgrade = $upgrades->first();

        if (! in_array($version, [2, 3], true)
            || $version === 3 && $upgrade !== null
            || $upgrade !== null && ($upgrade->outcome !== 'success' || $upgrade->auditable_type !== User::class
                || (int) $upgrade->auditable_id !== $adminId)) {
            throw new LogicException('Baseline credential history is incompatible.');
        }

        if (! $upgraded && $db->table('users')->useWritePdo()
            ->whereIn('email', array_keys(SharedBaselineIdentity::roster(SharedBaselineIdentity::INSTITUTIONAL_DOMAIN)))->exists()) {
            throw new LogicException('An institutional-format target address is already in use.');
        }

        $users = $db->table('users as u')->useWritePdo()->join('roles as r', 'r.id', '=', 'u.role_id')
            ->leftJoin('departments as d', 'd.id', '=', 'u.department_id')
            ->leftJoin('offices as o', 'o.id', '=', 'u.office_id')
            ->orderBy('u.id')->when($lock, fn ($query) => $query->lockForUpdate())
            ->get(['u.id', 'u.email', 'r.code as role', 'd.code as school', 'o.code as office']);
        $this->verifyRoster($db, $users, $expected, $adminId, (int) $baseline->id);

        return ['upgraded' => $upgraded, 'users' => $users, 'adminId' => $adminId];
    }

    private function verifyRoster(Connection $db, Collection $users, array $expected, int $adminId, int $markerId): void
    {
        if ($users->count() !== count($expected) || $users->pluck('email')->unique()->count() !== count($expected)) {
            throw new LogicException('The demonstration roster contains missing, duplicate, or unexpected users.');
        }
        $creation = $db->table('audit_events')->useWritePdo()->where('id', '<', $markerId)
            ->where('action', 'account.created')->where('actor_id', $adminId)->where('outcome', 'success')
            ->where('auditable_type', User::class)->pluck('auditable_id')->map(fn ($id) => (int) $id);
        $bootstrap = $db->table('audit_events')->useWritePdo()->where('id', '<', $markerId)
            ->where('action', 'account.bootstrap_created')->whereNull('actor_id')->where('outcome', 'success')
            ->where('auditable_type', User::class)->where('auditable_id', $adminId)->count();

        foreach ($users as $user) {
            $identity = ['role' => $user->role, 'school' => $user->school, 'office' => $user->office];
            $seeded = $user->role === 'system_administrator'
                ? (int) $user->id === $adminId && $bootstrap === 1
                : $creation->containsStrict((int) $user->id);
            if (($expected[$user->email] ?? null) !== $identity || ! $seeded) {
                throw new LogicException('An account does not match the expected seeded identity and assignment.');
            }
        }
    }

    private function verifyAuthenticationStorage(Connection $db): void
    {
        $broker = config('auth.defaults.passwords');
        $reset = config('auth.passwords.'.$broker);
        if (config('session.driver') !== 'database' || config('session.table') !== 'sessions'
            || ! in_array(config('session.connection'), [null, '', $db->getName()], true)
            || ($reset['table'] ?? null) !== 'password_reset_tokens'
            || ! in_array($reset['connection'] ?? null, [null, '', $db->getName()], true)) {
            throw new LogicException('The upgrade requires the approved database session and password reset storage.');
        }

        $tables = ['users', 'audit_events', 'sessions', 'password_reset_tokens'];
        $engines = $db->table('information_schema.tables')->useWritePdo()->where('table_schema', $db->getDatabaseName())
            ->whereIn('table_name', $tables)->pluck('ENGINE');
        if ($engines->count() !== count($tables) || $engines->contains(fn ($engine) => $engine !== 'InnoDB')
            || $db->table('information_schema.triggers')->useWritePdo()->where('trigger_schema', $db->getDatabaseName())
                ->whereIn('event_object_table', $tables)->exists()) {
            throw new LogicException('The upgrade requires four transactional authentication and audit tables without triggers.');
        }
    }
}
