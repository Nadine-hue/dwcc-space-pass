<?php

namespace Tests\Unit;

use App\Services\DemoMailSafety;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase;

final class DemoMailSafetyTest extends TestCase
{
    public function createApplication(): Application
    {
        $application = require dirname(__DIR__, 2).'/bootstrap/app.php';
        $application->make(Kernel::class)->bootstrap();

        return $application;
    }

    public function test_demo_mail_accepts_the_loopback_port_selected_for_the_local_application(): void
    {
        $this->assertTrue(DemoMailSafety::isAllowedLocalApplicationUrl('http://127.0.0.1:8000'));
        $this->assertTrue(DemoMailSafety::isAllowedLocalApplicationUrl('http://127.0.0.1:8002/'));
    }

    public function test_demo_mail_rejects_non_loopback_or_malformed_application_urls(): void
    {
        foreach ([
            'https://127.0.0.1:8002',
            'http://localhost:8002',
            'http://192.168.1.10:8002',
            'http://127.0.0.1',
            'http://127.0.0.1:0',
            'http://127.0.0.1:65536',
            'http://user:pass@127.0.0.1:8002',
            'http://127.0.0.1:8002/path',
            'https://example.com',
        ] as $url) {
            $this->assertFalse(DemoMailSafety::isAllowedLocalApplicationUrl($url), $url);
        }

        $this->assertFalse(DemoMailSafety::isAllowedLocalApplicationUrl(null));
    }
}
