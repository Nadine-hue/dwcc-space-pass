<?php

namespace App\Services;

use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use LogicException;

final class SharedBaselineIdentity
{
    public const SYNTHETIC_DOMAIN = 'spacepass.test';

    public const INSTITUTIONAL_DOMAIN = 'dwcc.edu.ph';

    public static function email(string $prefix, string $domain): string
    {
        return $prefix.'@'.$domain;
    }

    /** @return array<string, array{role: string, school: ?string, office: ?string}> */
    public static function roster(string $domain): array
    {
        if (! in_array($domain, [self::SYNTHETIC_DOMAIN, self::INSTITUTIONAL_DOMAIN], true)) {
            throw new LogicException('Unknown demonstration identity domain.');
        }

        $roster = [];
        foreach (ReferenceDataSeeder::DEPARTMENTS as $school) {
            foreach (['student', 'adviser', 'dean'] as $role) {
                $roster[self::email($role.'.'.strtolower($school['code']), $domain)] = [
                    'role' => $role, 'school' => $school['code'], 'office' => null,
                ];
            }
        }
        foreach (ReferenceDataSeeder::OFFICES as $code => $office) {
            $roster[self::email(self::personnelPrefix($code), $domain)] = [
                'role' => $office['manager'], 'school' => null, 'office' => $code,
            ];
        }
        $roster[self::email('vpa', $domain)] = ['role' => 'vpa', 'school' => null, 'office' => null];
        $roster[self::email('admin', $domain)] = ['role' => 'system_administrator', 'school' => null, 'office' => null];

        return $roster;
    }

    public static function personnelPrefix(string $officeCode): string
    {
        return 'personnel.'.strtolower(str_replace('_', '-', $officeCode));
    }

    public static function isInstitutionalEmail(string $email): bool
    {
        return isset(self::roster(self::INSTITUTIONAL_DOMAIN)[strtolower($email)]);
    }

    public static function password(#[\SensitiveParameter] string $password, #[\SensitiveParameter] string $confirmation): void
    {
        $valid = Validator::make(['password' => $password, 'password_confirmation' => $confirmation], [
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ])->passes();
        if (! $valid || strlen($password) > 72 || str_contains($password, "\0")) {
            throw new LogicException('Choose matching passwords with at least eight characters, uppercase and lowercase letters, and a number. Use at most 72 bytes and no null characters.');
        }
    }
}
