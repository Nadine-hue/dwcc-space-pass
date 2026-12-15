<?php

namespace Tests\Unit;

use App\Models\Request as SpaceRequest;
use PHPUnit\Framework\TestCase;

final class ServiceRequestSupportTest extends TestCase
{
    public function test_request_mass_assignment_supports_service_resource_data(): void
    {
        $request = new SpaceRequest;

        $this->assertContains('service_resource_id', $request->getFillable());
    }
}
