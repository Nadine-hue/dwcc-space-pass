<?php

namespace Tests\Unit;

use App\Models\Request;
use App\Models\Role;
use App\Models\User;
use App\Support\RequestDisplayClassification;
use App\Support\RoleNavigation;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

final class RoleNavigationTest extends TestCase
{
    private const ROLE_CODES = [
        'student', 'adviser', 'dean', 'vpa', 'system_administrator',
        'comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds',
    ];

    public function createApplication(): Application
    {
        $application = require dirname(__DIR__, 2).'/bootstrap/app.php';
        $application->make(Kernel::class)->bootstrap();

        return $application;
    }

    public function test_all_supported_roles_have_complete_labels_routes_and_active_states(): void
    {
        foreach (self::ROLE_CODES as $roleCode) {
            $user = $this->userFor($roleCode);
            $primaryItems = RoleNavigation::primaryFor($user);
            $roleItems = RoleNavigation::for($user);
            $items = collect([...$primaryItems, ...$roleItems])->unique('key');

            $this->assertNotEmpty($primaryItems, "{$roleCode} must have primary navigation.");

            foreach ($items as $item) {
                $key = $item['key'];
                $this->assertNotSame('', trim($item['label']), "{$roleCode}:{$key} has no label.");

                $destination = RoleNavigation::destinationFor($user, $key);
                $this->assertNotNull($destination, "{$roleCode}:{$key} has no destination mapping.");
                $this->assertTrue(Route::has($destination), "{$roleCode}:{$key} points to missing route {$destination}.");
                $this->assertNotSame('', route($destination, RoleNavigation::parametersFor($user, $key)));

                $route = Route::getRoutes()->getByName($destination);
                $this->assertInstanceOf(RoutingRoute::class, $route);
                foreach ($route->middleware() as $middleware) {
                    if (! str_starts_with($middleware, 'role:')) {
                        continue;
                    }

                    $allowedRoles = explode(',', substr($middleware, strlen('role:')));
                    $this->assertContains($roleCode, $allowedRoles, "{$roleCode}:{$key} points to a role-restricted route they cannot access.");
                }
            }

            foreach ($primaryItems as $item) {
                $key = $item['key'];
                $this->assertTrue(
                    RoleNavigation::isActiveFor($user, $key, RoleNavigation::destinationFor($user, $key)),
                    "{$roleCode}:{$key} does not activate on its own destination.",
                );
            }
        }
    }

    public function test_navigation_exposes_only_role_assigned_primary_destinations(): void
    {
        $studentKeys = array_column(RoleNavigation::primaryFor($this->userFor('student')), 'key');
        $administratorKeys = array_column(RoleNavigation::primaryFor($this->userFor('system_administrator')), 'key');

        $this->assertContains('management', $studentKeys);
        $this->assertSame('Requests', collect(RoleNavigation::primaryFor($this->userFor('student')))->firstWhere('key', 'management')['label']);
        foreach (['adviser', 'dean'] as $roleCode) {
            $this->assertSame('My Requests', collect(RoleNavigation::primaryFor($this->userFor($roleCode)))->firstWhere('key', 'management')['label']);
        }
        $this->assertSame('Management', collect(RoleNavigation::primaryFor($this->userFor('system_administrator')))->firstWhere('key', 'management')['label']);
        foreach (['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'] as $roleCode) {
            $this->assertSame('Management', collect(RoleNavigation::primaryFor($this->userFor($roleCode)))->firstWhere('key', 'management')['label']);
        }
        $this->assertNotContains('approval-queue', $studentKeys);
        $this->assertNotContains('approval-queue', $administratorKeys);
        $this->assertNotContains('audit-logs', $studentKeys);
        $this->assertNotContains('audit-logs', array_column(RoleNavigation::for($this->userFor('student')), 'key'));
    }

    public function test_request_display_classification_uses_linked_equipment_composition(): void
    {
        $facilityOnly = new Request(['type' => 'Facility']);
        $facilityOnly->setRelation('linkedChild', null);
        $this->assertSame('Facility Only', RequestDisplayClassification::label($facilityOnly));

        $facilityWithEquipment = new Request(['type' => 'Facility']);
        $equipmentChild = new Request;
        $equipmentChild->setRelation('items', collect([(object) ['id' => 1]]));
        $facilityWithEquipment->setRelation('linkedChild', $equipmentChild);
        $this->assertSame('Facility with Equipment', RequestDisplayClassification::label($facilityWithEquipment));

        $emptyEquipmentChild = new Request;
        $emptyEquipmentChild->setRelation('items', collect());
        $facilityWithEmptyChild = new Request(['type' => 'Facility']);
        $facilityWithEmptyChild->setRelation('linkedChild', $emptyEquipmentChild);
        $this->assertSame('Facility Only', RequestDisplayClassification::label($facilityWithEmptyChild));

        $this->assertSame('Equipment Only', RequestDisplayClassification::label(new Request(['type' => 'Equipment'])));
        $parent = new Request(['type' => 'Facility']);
        $parent->setRelation('linkedChild', $equipmentChild);
        $linkedEquipment = new Request(['type' => 'Equipment']);
        $linkedEquipment->parent_id = 1;
        $linkedEquipment->setRelation('parent', $parent);
        $this->assertSame('Facility with Equipment', RequestDisplayClassification::label($linkedEquipment));
        $this->assertSame('Service', RequestDisplayClassification::label(new Request(['type' => 'Service'])));
    }

    private function userFor(string $roleCode): User
    {
        $user = new User;
        $user->setRelation('role', new Role(['name' => str($roleCode)->headline(), 'code' => $roleCode]));

        return $user;
    }
}
