<?php

namespace Tests\Unit;

use App\Services\DemoMailSafety;
use App\Services\SharedBaselineConnection;
use App\Services\SharedBaselineIdentity;
use Illuminate\Database\Connection;
use Illuminate\Database\MySqlConnection;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Transport\LogTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use PDO;
use PDOStatement;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Email;

class SharedBaselineCredentialSafetyTest extends TestCase
{
    public function test_both_baseline_domains_map_the_same_31_identities_and_assignments(): void
    {
        $legacy = SharedBaselineIdentity::roster(SharedBaselineIdentity::SYNTHETIC_DOMAIN);
        $institutional = SharedBaselineIdentity::roster(SharedBaselineIdentity::INSTITUTIONAL_DOMAIN);
        $this->assertCount(31, $legacy);
        $this->assertCount(31, $institutional);
        foreach ($legacy as $email => $identity) {
            [$prefix, $domain] = explode('@', $email, 2);
            $this->assertSame('spacepass.test', $domain);
            $this->assertSame($identity, $institutional[$prefix.'@dwcc.edu.ph'] ?? null);
        }
        $this->assertSame(
            ['role' => 'properties_personnel', 'school' => null, 'office' => 'PROPERTIES'],
            $institutional['personnel.properties@dwcc.edu.ph'],
        );
        $this->assertSame(
            ['role' => 'system_administrator', 'school' => null, 'office' => null],
            $institutional['admin@dwcc.edu.ph'],
        );
    }

    public function test_password_policy_requires_length_mixed_case_and_numbers(): void
    {
        $password = 'Aa1!'.Str::random(24);
        SharedBaselineIdentity::password($password, $password);

        foreach ([
            [strtolower($password), strtolower($password)],
            ['Aa1!', 'Aa1!'],
            [str_replace(range(0, 9), 'z', $password), str_replace(range(0, 9), 'z', $password)],
            [$password, $password.'!'],
            [$password.str_repeat('x', 73), $password.str_repeat('x', 73)],
            [$password."\0", $password."\0"],
        ] as [$value, $confirmation]) {
            try {
                SharedBaselineIdentity::password($value, $confirmation);
                $this->fail('A password or confirmation outside policy was accepted.');
            } catch (LogicException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_authorized_local_log_mail_uses_only_the_dedicated_file_capture(): void
    {
        $this->authorizeLocalDemoMail('log');
        $this->mockEffectiveDemoDatabase();

        DemoMailSafety::verify();

        $transport = app('mail.manager')->mailer('log')->getSymfonyTransport();
        $this->assertInstanceOf(LogTransport::class, $transport);
        $this->assertSame(config('logging.channels.demo_mail_capture.path'), storage_path('logs/demo-mail.log'));
    }

    public function test_log_mail_is_refused_outside_the_authorized_local_demo_environment(): void
    {
        $this->authorizeLocalDemoMail('log');
        $this->setProcessEnvironment(['DWCC_INSTITUTIONAL_DEMO' => '0']);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('explicit authorization');
        DemoMailSafety::verify();
    }

    public function test_log_mail_rejects_a_forwarding_or_non_file_logging_channel(): void
    {
        $this->authorizeLocalDemoMail('log');
        $this->mockEffectiveDemoDatabase();
        config(['logging.channels.demo_mail_capture' => [
            'driver' => 'stack', 'channels' => ['single', 'slack'], 'ignore_exceptions' => false,
        ]]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('dedicated local single-file capture');
        DemoMailSafety::verify();
    }

    public function test_loopback_mailpit_transport_remains_available_as_an_optional_mailer(): void
    {
        $this->authorizeLocalDemoMail('smtp');

        $transport = app('mail.manager')->mailer('smtp')->getSymfonyTransport();

        $this->assertInstanceOf(EsmtpTransport::class, $transport);
        $this->assertSame('127.0.0.1', $transport->getStream()->getHost());
        $this->assertSame(1025, $transport->getStream()->getPort());
    }

    public static function unsafeMailConfigurations(): array
    {
        return [
            'external SMTP host' => [['mail.mailers.smtp.host' => 'smtp.example.test']],
            'mail URL override' => [['mail.mailers.smtp.url' => 'smtp://example.test']],
            'SMTP credentials' => [['mail.mailers.smtp.username' => 'unexpected-local-user']],
            'wrong verification origin' => [['app.url' => 'http://localhost:8001']],
        ];
    }

    #[DataProvider('unsafeMailConfigurations')]
    public function test_mail_guard_refuses_external_routes_before_it_uses_a_network_transport(array $override): void
    {
        $this->authorizeLocalDemoMail('smtp');
        $this->mockEffectiveDemoDatabase();
        config($override);

        $this->expectException(LogicException::class);
        DemoMailSafety::verify('smtp');
    }

    public static function unsafeNamedMailers(): array
    {
        return [
            'API mailer' => ['ses'],
            'failover mailer' => ['failover'],
            'round robin mailer' => ['roundrobin'],
        ];
    }

    #[DataProvider('unsafeNamedMailers')]
    public function test_named_external_and_composite_mailers_cannot_bypass_demo_capture(string $mailer): void
    {
        $this->authorizeLocalDemoMail('log');
        $this->mockEffectiveDemoDatabase();
        $event = new MessageSending((new Email)->to('student.it@dwcc.edu.ph'), ['mailer' => $mailer]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('selected log capture or verified Mailpit');
        DemoMailSafety::guardMessage($event);
    }

    public function test_messages_for_noninstitutional_recipients_are_also_guarded_in_demo_mode(): void
    {
        $this->authorizeLocalDemoMail('log');
        $this->mockEffectiveDemoDatabase();
        $event = new MessageSending((new Email)->to('demo-capture-check@check.invalid'), ['mailer' => 'ses']);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('selected log capture or verified Mailpit');
        DemoMailSafety::guardMessage($event);
    }

    public static function unsafeWriteSessions(): array
    {
        return [
            'wrong effective schema' => ['dwcc_space_pass_testing', false, 'did not match'],
            'wrong server UUID' => ['dwcc_space_pass_fresh', false, 'did not match'],
            'unsafe grants' => ['dwcc_space_pass_fresh', true, 'literal baseline schema'],
        ];
    }

    #[DataProvider('unsafeWriteSessions')]
    public function test_guard_fails_closed_using_only_mocked_mysql_session_metadata(string $schema, bool $verifyGrants, string $message): void
    {
        $configuration = [
            'name' => 'mysql', 'driver' => 'mysql', 'host' => '127.0.0.1', 'port' => 3306,
            'database' => SharedBaselineConnection::DATABASE, 'username' => 'dwcc_baseline', 'strict' => true,
        ];
        $this->app['env'] = 'local';
        config(['app.env' => 'local', 'database.connections.mysql' => $configuration]);
        $authorizedUuid = (string) Str::uuid();
        $this->setProcessEnvironment([
            'DWCC_SHARED_BASELINE_TARGET' => SharedBaselineConnection::DATABASE,
            'DWCC_SHARED_BASELINE_SERVER_UUID' => $authorizedUuid,
        ]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('getAttribute')->willReturnMap([
            [PDO::ATTR_DRIVER_NAME, 'mysql'],
            [PDO::ATTR_SERVER_VERSION, '8.0.36'],
        ]);
        $identity = $this->createMock(PDOStatement::class);
        $identity->method('fetch')->with(PDO::FETCH_ASSOC)->willReturn([
            'database_name' => $schema, 'server_port' => 3306,
            'server_uuid' => $schema !== SharedBaselineConnection::DATABASE || $verifyGrants ? $authorizedUuid : (string) Str::uuid(),
            'account_name' => 'dwcc_baseline@localhost', 'connection_id' => 1, 'active_roles' => 'NONE', 'partial_revokes' => false,
        ]);
        $grants = $this->createMock(PDOStatement::class);
        $grants->method('fetchAll')->with(PDO::FETCH_COLUMN)->willReturn(['GRANT ALL PRIVILEGES ON *.* TO another_account']);
        $pdo->expects($this->exactly($verifyGrants ? 2 : 1))->method('query')
            ->willReturnCallback(fn (string $sql) => $sql === 'SHOW GRANTS' ? $grants : $identity);
        DB::shouldReceive('getDefaultConnection')->once()->andReturn('mysql');
        DB::shouldReceive('connection')->once()->with('mysql')->andReturn(
            new MySqlConnection($pdo, SharedBaselineConnection::DATABASE, '', $configuration),
        );

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage($message);
        (new SharedBaselineConnection)->verify();
    }

    private function authorizeLocalDemoMail(string $mailer): void
    {
        $this->app['env'] = 'local';
        config([
            'app.env' => 'local', 'app.url' => 'http://127.0.0.1:8001', 'mail.default' => $mailer,
            'database.default' => 'mysql',
            'database.connections.mysql' => [
                'name' => 'mysql', 'driver' => 'mysql', 'host' => '127.0.0.1', 'port' => 3306,
                'database' => SharedBaselineConnection::DATABASE, 'username' => 'dwcc_baseline', 'strict' => true,
            ],
            'mail.mailers.log' => ['transport' => 'log', 'channel' => 'demo_mail_capture'],
            'mail.mailers.smtp' => [
                'transport' => 'smtp', 'host' => '127.0.0.1', 'port' => 1025, 'scheme' => 'smtp',
            ],
        ]);
        $this->setProcessEnvironment([
            'DWCC_INSTITUTIONAL_DEMO' => '1',
            'DWCC_DEMO_MAILPIT_LABEL' => 'dwcc-demo-'.bin2hex(random_bytes(16)),
        ]);
    }

    private function mockEffectiveDemoDatabase(): void
    {
        $connection = \Mockery::mock(Connection::class);
        $connection->shouldReceive('getDriverName')->andReturn('mysql');
        $connection->shouldReceive('getDatabaseName')->andReturn(SharedBaselineConnection::DATABASE);
        $connection->shouldReceive('selectOne')->with('SELECT DATABASE() AS name')->andReturn(
            (object) ['name' => SharedBaselineConnection::DATABASE],
        );
        DB::shouldReceive('getDefaultConnection')->andReturn('mysql');
        DB::shouldReceive('connection')->with('mysql')->andReturn($connection);
    }

    private function setProcessEnvironment(array $values): void
    {
        foreach ($values as $key => $value) {
            $previous = getenv($key, true);
            putenv($key.'='.$value);
            $this->beforeApplicationDestroyed(fn () => putenv($previous === false ? $key : $key.'='.$previous));
        }
    }
}
