<?php

namespace App\Services;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use LogicException;
use PDO;
use PDOException;

final class SharedBaselineConnection
{
    public const DATABASE = 'dwcc_space_pass_fresh';

    private const USERNAME = 'dwcc_baseline';

    private const ACCOUNT = 'dwcc_baseline@localhost';

    private const PRIVILEGES = [
        'ALTER', 'CREATE', 'DELETE', 'DROP', 'INDEX', 'INSERT', 'REFERENCES', 'SELECT', 'TRIGGER', 'UPDATE',
    ];

    private ?Connection $connection = null;

    private ?PDO $pdo = null;

    private ?int $connectionId = null;

    public function verify(): Connection
    {
        if (! app()->runningInConsole() || ! app()->environment('local') || config('app.env') !== 'local'
            || app()->configurationIsCached()) {
            throw new LogicException('Shared baseline initialization requires local Artisan with uncached configuration.');
        }

        $uuid = getenv('DWCC_SHARED_BASELINE_SERVER_UUID', true);
        if (getenv('DWCC_SHARED_BASELINE_TARGET', true) !== self::DATABASE
            || $uuid === false || ! preg_match('/\A[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/', $uuid)) {
            throw new LogicException('Authorize this local target by setting DWCC_SHARED_BASELINE_TARGET=dwcc_space_pass_fresh and DWCC_SHARED_BASELINE_SERVER_UUID to the UUID reported by your local MySQL administrator.');
        }

        if (DB::getDefaultConnection() !== 'mysql') {
            throw new LogicException('The baseline initializer requires mysql as the default Laravel connection.');
        }

        $configured = config('database.connections.mysql', []);
        $this->verifyConfiguration($configured);
        $connection = DB::connection('mysql');
        $this->verifyConfiguration($connection->getConfig());
        if ($connection->getName() !== 'mysql' || $connection->getDatabaseName() !== self::DATABASE
            || $connection->getRawReadPdo() !== null || $connection->getRawDirectPdo() !== null || $connection->hasDirectConnection()
            || (string) $connection->getConfig('port') !== (string) $configured['port']) {
            throw new LogicException('The resolved connection differs from the authorized single MySQL connection.');
        }

        if ($this->connection !== null
            && ($connection !== $this->connection || $connection->getRawPdo() !== $this->pdo)) {
            throw new LogicException('The verified MySQL connection changed. Stop and inspect baseline initialization.');
        }

        try {
            $pdo = $connection->getPdo();
            if (! $pdo instanceof PDO || $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
                throw new LogicException('The resolved write PDO must use the MySQL driver.');
            }

            $version = (string) $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
            if (! preg_match('/\A(\d+)\.(\d+)\.(\d+)/', $version, $versionParts)
                || version_compare("{$versionParts[1]}.{$versionParts[2]}.{$versionParts[3]}", '8.0.16', '<')) {
                throw new LogicException('The shared baseline requires MySQL 8.0.16 or later for equipment-set check constraints.');
            }

            $target = $pdo->query('SELECT DATABASE() AS database_name, @@port AS server_port, '
                .'@@server_uuid AS server_uuid, CURRENT_USER() AS account_name, CONNECTION_ID() AS connection_id, '
                .'CURRENT_ROLE() AS active_roles, @@GLOBAL.partial_revokes AS partial_revokes')->fetch(PDO::FETCH_ASSOC);

            if ($target === false || $target['database_name'] !== self::DATABASE
                || (int) $target['server_port'] !== (int) $configured['port'] || $target['server_uuid'] !== $uuid
                || $target['account_name'] !== self::ACCOUNT || $target['active_roles'] !== 'NONE') {
                throw new LogicException('The write session did not match the authorized schema, MySQL instance, and dedicated account without roles.');
            }

            $connectionId = (int) $target['connection_id'];
            if ($connectionId < 1 || ($this->connectionId !== null && $connectionId !== $this->connectionId)) {
                throw new LogicException('The verified MySQL session changed. Stop and inspect baseline initialization.');
            }

            $this->verifyGrants($pdo->query('SHOW GRANTS')->fetchAll(PDO::FETCH_COLUMN), (bool) $target['partial_revokes']);
        } catch (PDOException) {
            throw new LogicException('Could not connect and verify the baseline MySQL session. Confirm MySQL is running, the local .env has the provisioned dwcc_baseline credential, and the schema and server UUID match this instance.');
        }

        if ($this->connection === null) {
            $this->connection = $connection;
            $this->pdo = $pdo;
            $this->connectionId = $connectionId;

            $connection->setReconnector(static function (): never {
                throw new LogicException('The verified MySQL connection was lost. Inspect the baseline state before resuming.');
            });
            $connection->beforeExecuting(static function ($query, $bindings, Connection $verifiedConnection) use ($pdo): void {
                if ($verifiedConnection->getRawPdo() !== $pdo) {
                    throw new LogicException('The verified MySQL write session was replaced. Stop and inspect baseline initialization.');
                }
            });
        }

        return $connection;
    }

    private function verifyConfiguration(array $config): void
    {
        $port = $config['port'] ?? null;
        if (($config['driver'] ?? null) !== 'mysql' || ($config['database'] ?? null) !== self::DATABASE
            || ($config['host'] ?? null) !== '127.0.0.1' || ($config['username'] ?? null) !== self::USERNAME
            || (! is_int($port) && ! is_string($port)) || ! preg_match('/\A[0-9]{1,5}\z/', (string) $port)
            || (int) $port < 1 || (int) $port > 65535
            || array_key_exists('read', $config) || array_key_exists('write', $config) || array_key_exists('direct', $config)
            || ! empty($config['url']) || ! empty($config['unix_socket']) || ! empty($config['prefix'])
            || ! empty($config['options']) || ($config['strict'] ?? null) !== true) {
            throw new LogicException('Use the dedicated baseline account over one strict MySQL connection on 127.0.0.1 without connection overrides.');
        }
    }

    private function verifyGrants(array $grants, bool $partialRevokes): void
    {
        $account = '`dwcc_baseline`@`localhost`';
        $schema = $partialRevokes ? self::DATABASE : str_replace('_', '\_', self::DATABASE);
        $usage = 'GRANT USAGE ON *.* TO '.$account;
        $literalScope = ' ON `'.$schema.'`.* TO '.$account;

        if (count($grants) === 2 && in_array($usage, $grants, true)) {
            $schemaGrant = $grants[0] === $usage ? $grants[1] : $grants[0];
            if (str_starts_with($schemaGrant, 'GRANT ') && str_ends_with($schemaGrant, $literalScope)) {
                $privileges = explode(', ', substr($schemaGrant, 6, -strlen($literalScope)));
                sort($privileges, SORT_STRING);
                if ($privileges === self::PRIVILEGES) {
                    return;
                }
            }
        }

        throw new LogicException('The dedicated baseline account must have exactly the documented privileges on the literal baseline schema and no roles or additional grants.');
    }
}
