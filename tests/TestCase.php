<?php

namespace Tests;

use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\ReferenceDataSeeder::class);
    }

    /**
     * Run before Laravel boots RefreshDatabase, DatabaseMigrations, or
     * DatabaseTransactions traits.
     */
    protected function setUpTraits(): array
    {
        $this->assertApprovedTestingDatabase();

        return parent::setUpTraits();
    }

    private function assertApprovedTestingDatabase(): void
    {
        if (! app()->environment('testing')) {
            throw new \LogicException('Database tests require APP_ENV=testing.');
        }

        if (config('database.default') !== 'mysql' || config('database.connections.mysql.driver') !== 'mysql') {
            throw new \LogicException('Database tests require the approved MySQL testing driver.');
        }

        $configuredDatabase = (string) config('database.connections.mysql.database');
        if ($configuredDatabase !== 'dwcc_space_pass_testing') {
            throw new \LogicException('Database tests require DB_DATABASE=dwcc_space_pass_testing.');
        }

        $actualDatabase = (string) DB::connection('mysql')->selectOne('SELECT DATABASE() AS database_name')->database_name;
        if ($actualDatabase !== 'dwcc_space_pass_testing') {
            throw new \LogicException('Database tests refused the connected database: '.$actualDatabase);
        }
    }
}
