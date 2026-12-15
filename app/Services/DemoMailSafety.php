<?php

namespace App\Services;

use Illuminate\Database\Connection;
use Illuminate\Log\Context\ContextLogProcessor;
use Illuminate\Log\Logger as LaravelLogger;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Transport\LogTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use LogicException;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;
use Throwable;

final class DemoMailSafety
{
    private const HOST = '127.0.0.1';

    private const SMTP_PORT = 1025;

    private const LOG_CHANNEL = 'demo_mail_capture';

    private const LOG_FILENAME = 'demo-mail.log';

    public static function verify(?string $mailerName = null): void
    {
        self::verifyAuthorizedContext();
        $mailerName ??= config('mail.default');

        if (! is_string($mailerName) || ! in_array($mailerName, ['log', 'smtp'], true)
            || $mailerName !== config('mail.default')) {
            throw new LogicException('Demo mail must use the selected log capture or verified Mailpit mailer.');
        }

        $mailer = app('mail.manager')->mailer($mailerName);
        $transport = $mailer->getSymfonyTransport();

        if ($mailerName === 'log') {
            self::verifyLogTransport($transport);

            return;
        }

        self::verifyMailpitTransport($transport);
    }

    public static function guardMessage(MessageSending $event): void
    {
        $database = config('database.connections.mysql.database');
        $authorized = getenv('DWCC_INSTITUTIONAL_DEMO', true) === '1';
        $institutionalRecipient = false;

        foreach (array_merge($event->message->getTo(), $event->message->getCc(), $event->message->getBcc()) as $recipient) {
            if (SharedBaselineIdentity::isInstitutionalEmail(strtolower($recipient->getAddress()))) {
                $institutionalRecipient = true;
                break;
            }
        }

        if (! $authorized && $database !== SharedBaselineConnection::DATABASE) {
            if ($institutionalRecipient && app()->environment('local')) {
                throw new LogicException('Institutional demonstration mail requires the authorized local demo context.');
            }

            return;
        }

        $mailerName = $event->data['mailer'] ?? null;
        if (! is_string($mailerName)) {
            throw new LogicException('The selected demo mailer could not be verified.');
        }

        self::verify($mailerName);
    }

    private static function verifyAuthorizedContext(): void
    {
        if (! app()->environment('local') || config('app.env') !== 'local'
            || app()->configurationIsCached() || getenv('DWCC_INSTITUTIONAL_DEMO', true) !== '1'
            || ! self::isAllowedLocalApplicationUrl(config('app.url'))) {
            throw new LogicException('Demo mail requires local mode, an HTTP 127.0.0.1 application URL with a valid port, and explicit authorization.');
        }

        $configured = config('database.connections.mysql', []);
        if (DB::getDefaultConnection() !== 'mysql' || ($configured['driver'] ?? null) !== 'mysql'
            || ($configured['database'] ?? null) !== SharedBaselineConnection::DATABASE
            || ($configured['host'] ?? null) !== self::HOST
            || array_key_exists('read', $configured) || array_key_exists('write', $configured)
            || ! empty($configured['url']) || ! empty($configured['unix_socket']) || ! empty($configured['prefix'])) {
            throw new LogicException('Demo mail requires the single local MySQL connection to the authorized demonstration schema.');
        }

        try {
            $connection = DB::connection('mysql');
            $selected = $connection->selectOne('SELECT DATABASE() AS name');
            if (! $connection instanceof Connection || $connection->getDriverName() !== 'mysql'
                || $connection->getDatabaseName() !== SharedBaselineConnection::DATABASE
                || ($selected->name ?? null) !== SharedBaselineConnection::DATABASE) {
                throw new LogicException('The effective database session is not the authorized demonstration schema.');
            }
        } catch (Throwable) {
            throw new LogicException('The effective database session could not be verified for demo mail.');
        }
    }

    public static function isAllowedLocalApplicationUrl(mixed $url): bool
    {
        if (! is_string($url)) {
            return false;
        }

        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }

        $port = $parts['port'] ?? null;

        return ($parts['scheme'] ?? null) === 'http'
            && ($parts['host'] ?? null) === self::HOST
            && is_int($port) && $port >= 1 && $port <= 65535
            && in_array($parts['path'] ?? '', ['', '/'], true)
            && ! array_key_exists('user', $parts)
            && ! array_key_exists('pass', $parts)
            && ! array_key_exists('query', $parts)
            && ! array_key_exists('fragment', $parts);
    }

    private static function verifyLogTransport(mixed $transport): void
    {
        $mailer = config('mail.mailers.log');
        $channel = config('logging.channels.'.self::LOG_CHANNEL);
        $expectedPath = storage_path('logs/'.self::LOG_FILENAME);

        if (! is_array($mailer) || ($mailer['transport'] ?? null) !== 'log'
            || ($mailer['channel'] ?? null) !== self::LOG_CHANNEL
            || array_diff(array_keys($mailer), ['transport', 'channel']) !== []
            || ! is_array($channel) || ($channel['driver'] ?? null) !== 'single'
            || ($channel['path'] ?? null) !== $expectedPath
            || ($channel['level'] ?? null) !== 'debug' || ($channel['replace_placeholders'] ?? null) !== false
            || array_diff(array_keys($channel), ['driver', 'path', 'level', 'replace_placeholders']) !== []
            || ! $transport instanceof LogTransport) {
            throw new LogicException('Demo log mail must use the dedicated local single-file capture channel.');
        }

        $logger = $transport->logger();
        $configuredLogger = Log::channel(self::LOG_CHANNEL);
        if (! $logger instanceof LaravelLogger || $logger !== $configuredLogger) {
            throw new LogicException('The resolved demo logger is not an isolated local file logger.');
        }

        $monolog = $logger->getLogger();
        if (! $monolog instanceof Logger || count($monolog->getHandlers()) !== 1) {
            throw new LogicException('The resolved demo logger is not an isolated local file logger.');
        }
        $processors = $monolog->getProcessors();
        if (count($processors) !== 1 || get_class($processors[0]) !== ContextLogProcessor::class) {
            throw new LogicException('The resolved demo logger has an unexpected processor.');
        }

        $handler = $monolog->getHandlers()[0];
        $logDirectory = realpath(storage_path('logs'));
        $handlerPath = $handler instanceof StreamHandler ? $handler->getUrl() : null;
        $handlerDirectory = is_string($handlerPath) ? realpath(dirname($handlerPath)) : false;

        if (get_class($handler) !== StreamHandler::class || $logDirectory === false
            || $handlerDirectory === false || $handlerDirectory !== $logDirectory
            || basename((string) $handlerPath) !== self::LOG_FILENAME
            || is_link($expectedPath) || ! is_writable($logDirectory)) {
            throw new LogicException('Demo email contents must be written only to the private local demo mail log.');
        }
    }

    private static function verifyMailpitTransport(mixed $transport): void
    {
        $label = getenv('DWCC_DEMO_MAILPIT_LABEL', true);
        if (! is_string($label) || ! preg_match('/\Adwcc-demo-[a-f0-9]{32}\z/', $label)) {
            throw new LogicException('Start an isolated, uniquely labeled Mailpit instance using the demo setup guide.');
        }

        $smtp = config('mail.mailers.smtp');
        if (! is_array($smtp) || ($smtp['transport'] ?? null) !== 'smtp'
            || ($smtp['host'] ?? null) !== self::HOST || (string) ($smtp['port'] ?? '') !== (string) self::SMTP_PORT
            || ! in_array($smtp['scheme'] ?? null, [null, 'smtp'], true)
            || ! in_array($smtp['local_domain'] ?? null, [null, self::HOST, 'localhost'], true)
            || filled($smtp['url'] ?? null) || filled($smtp['username'] ?? null) || filled($smtp['password'] ?? null)
            || array_diff(array_keys($smtp), ['transport', 'host', 'port', 'scheme', 'url', 'username', 'password', 'timeout', 'local_domain']) !== []
            || ! $transport instanceof EsmtpTransport) {
            throw new LogicException('The resolved Mailpit mailer must use only the documented loopback SMTP configuration.');
        }

        $stream = $transport->getStream();
        if (! $stream instanceof SocketStream || $stream->getHost() !== self::HOST || $stream->getPort() !== self::SMTP_PORT
            || filled($transport->getUsername()) || filled($transport->getPassword())) {
            throw new LogicException('The resolved demo SMTP transport is not the approved loopback Mailpit transport.');
        }

        try {
            $capture = Http::acceptJson()->withOptions(['proxy' => '', 'allow_redirects' => false])
                ->connectTimeout(2)->timeout(2)->get('http://127.0.0.1:8025/api/v1/webui');
            if ($capture->status() !== 200 || $capture->json('Label') !== $label
                || $capture->json('MessageRelay.Enabled') !== false || ! self::smtpMatches($label)) {
                throw new LogicException('The approved isolated Mailpit endpoints could not be verified.');
            }
        } catch (Throwable) {
            // Client exceptions can contain transport configuration or response data.
            throw new LogicException('The approved isolated Mailpit endpoints could not be verified.');
        }
    }

    private static function smtpMatches(string $label): bool
    {
        $stream = @stream_socket_client('tcp://'.self::HOST.':'.self::SMTP_PORT, timeout: 2);
        if ($stream === false) {
            return false;
        }

        try {
            stream_set_timeout($stream, 2);
            $banner = fgets($stream, 512);
            if (! is_string($banner) || ! preg_match('/\A220 [^\r\n]*Mailpit ESMTP/', $banner)) {
                return false;
            }

            // Probe recipients only. Never send DATA or a message.
            return self::smtpCode($stream, 'EHLO localhost') === 250
                && self::smtpCode($stream, 'MAIL FROM:<mailpit-check@spacepass.test>') === 250
                && self::smtpCode($stream, 'RCPT TO:<blocked@check.invalid>') === 550
                && self::smtpCode($stream, "RCPT TO:<{$label}@check.invalid>") === 250;
        } finally {
            fclose($stream);
        }
    }

    /** @param resource $stream */
    private static function smtpCode($stream, string $command): ?int
    {
        if (fwrite($stream, $command."\r\n") === false) {
            return null;
        }

        for ($line = 0; $line < 32; $line++) {
            $response = fgets($stream, 512);
            if (! is_string($response) || ! preg_match('/\A([0-9]{3})([ -])/', $response, $parts)) {
                return null;
            }
            if ($parts[2] === ' ') {
                return (int) $parts[1];
            }
        }

        return null;
    }
}
