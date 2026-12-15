<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use LogicException;
use SensitiveParameter;

class InitialAdministratorProvisioner
{
    public function assertAvailable(bool $local): void
    {
        if ($local && config('app.env') === 'production') {
            throw new LogicException('The --local provisioning mode is unavailable in production.');
        }
        if (User::whereHas('role', fn ($query) => $query->where('code', 'system_administrator'))->exists()) {
            throw new LogicException('A System Administrator already exists. No account was created.');
        }
    }

    public function validateEmail(string $email, bool $local): string
    {
        $email = strtolower(trim($email));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->exists()) {
            throw new LogicException('Use a valid, unique email address.');
        }
        if (! $local && ! str_ends_with($email, '@dwcc.edu.ph')) {
            throw new LogicException('Production provisioning requires an @dwcc.edu.ph email.');
        }

        return $email;
    }

    public function create(
        Connection $db,
        bool $local,
        string $email,
        string $name,
        #[SensitiveParameter] string $password,
        #[SensitiveParameter] string $confirmation,
        ?bool $baselineCommonPassword = null,
    ): User {
        if ($password !== $confirmation || strlen($password) < 8) {
            throw new LogicException('Passwords must match and be at least 8 characters.');
        }

        return $db->transaction(function () use ($local, $email, $name, $password, $baselineCommonPassword): User {
            $role = Role::where('code', 'system_administrator')->lockForUpdate()->firstOrFail();
            $this->assertAvailable($local);
            $email = $this->validateEmail($email, $local);
            $user = User::create([
                'name' => $name, 'email' => $email,
                'password' => $baselineCommonPassword === null ? $password : Hash::make($password),
                'role_id' => $role->id, 'active' => true,
            ]);
            AuditEvent::create([
                'actor_id' => null, 'actor_role_snapshot' => 'system_administrator', 'actor_department_snapshot' => null,
                'action' => 'account.bootstrap_created', 'auditable_type' => User::class, 'auditable_id' => $user->id,
                'outcome' => 'success',
                'details' => ['local_provisioning' => $local]
                    + ($baselineCommonPassword === null ? [] : ['baseline_common_password' => $baselineCommonPassword]),
                'correlation_id' => (string) Str::uuid(), 'occurred_at' => now(),
            ]);

            return $user;
        });
    }
}
