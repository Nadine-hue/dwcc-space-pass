<?php

/** Read-only check for the isolated database account used by database tests. */
putenv('APP_ENV=testing');
$_ENV['APP_ENV'] = $_SERVER['APP_ENV'] = 'testing';
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$connected = (string) DB::selectOne('SELECT DATABASE() AS name')->name;
$account = (string) DB::selectOne('SELECT CURRENT_USER() AS name')->name;
if (! app()->environment('testing') || config('database.default') !== 'mysql'
    || $connected !== 'dwcc_space_pass_testing'
    || ! str_starts_with($account, 'dwcc_space_pass_testing@')) {
    throw new RuntimeException('Isolated testing connection check failed.');
}
$denied = false;
try {
    DB::selectOne('SELECT COUNT(*) AS count FROM dwcc_space_pass.users');
} catch (Illuminate\Database\QueryException) {
    $denied = true;
}
if (! $denied) throw new RuntimeException('Testing account can read the application database.');
if (DB::table('requests')->where('public_reference', 'like', 'P6C-%')->exists()
    || DB::table('resources')->where('code', 'like', 'P6C-%')->exists()) {
    throw new RuntimeException('Phase 6C testing fixtures remain after test execution.');
}
echo "Testing connection, cross-database denial, and fixture cleanup verified.\n";
