<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    public const DEPARTMENTS = [
        ['name' => 'Information Technology', 'code' => 'IT'],
        ['name' => 'Accountancy', 'code' => 'ACCT'],
        ['name' => 'Business, Hospitality and Tourism Management', 'code' => 'BHTM'],
        ['name' => 'Criminal Justice', 'code' => 'CJ'],
        ['name' => 'Education', 'code' => 'EDU'],
        ['name' => 'Engineering', 'code' => 'ENG'],
        ['name' => 'Architecture and Fine Arts', 'code' => 'AFA'],
        ['name' => 'Arts and Sciences', 'code' => 'AS'],
    ];

    public const ROLES = [
        ['name' => 'Student', 'code' => 'student'],
        ['name' => 'Adviser', 'code' => 'adviser'],
        ['name' => 'Dean', 'code' => 'dean'],
        ['name' => 'VPA', 'code' => 'vpa'],
        ['name' => 'COMLAB', 'code' => 'comlab'],
        ['name' => 'ISSO', 'code' => 'isso'],
        ['name' => 'Properties Personnel', 'code' => 'properties_personnel'],
        ['name' => 'GS Supervisor', 'code' => 'gs_supervisor'],
        ['name' => 'Technical Support', 'code' => 'isso_lights_sounds'],
        ['name' => 'System Administrator', 'code' => 'system_administrator'],
    ];

    public const OFFICES = [
        'COMLAB' => ['name' => 'COMLAB', 'manager' => 'comlab', 'parent' => null],
        'ISSO' => ['name' => 'ISSO', 'manager' => 'isso', 'parent' => null],
        'PROPERTIES' => ['name' => 'Properties', 'manager' => 'properties_personnel', 'parent' => null],
        'GS' => ['name' => 'GS', 'manager' => 'gs_supervisor', 'parent' => null],
        'LIGHTS_SOUNDS' => ['name' => 'Technical Support', 'manager' => 'isso_lights_sounds', 'parent' => 'ISSO'],
    ];

    public function run(): void
    {
        foreach (self::DEPARTMENTS as $department) {
            Department::updateOrCreate(['code' => $department['code']], $department);
        }

        foreach (self::ROLES as $role) {
            Role::updateOrCreate(['code' => $role['code']], $role);
        }

        $managerRoles = Role::query()->whereIn('code', array_column(self::OFFICES, 'manager'))->pluck('id', 'code');

        foreach (self::OFFICES as $code => $office) {
            Office::updateOrCreate(['code' => $code], [
                'code' => $code, 'name' => $office['name'], 'manager_role_id' => $managerRoles[$office['manager']],
            ]);
        }

        foreach (self::OFFICES as $code => $office) {
            if ($office['parent'] !== null) {
                $parentId = Office::query()->where('code', $office['parent'])->value('id');
                if ($parentId !== null) {
                    Office::query()->where('code', $code)->update(['parent_office_id' => $parentId]);
                }
            }
        }
    }
}
