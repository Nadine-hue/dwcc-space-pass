<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';

$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (! $app->environment('testing')
    || config('database.default') !== 'mysql'
    || config('database.connections.mysql.driver') !== 'mysql'
    || config('database.connections.mysql.database') !== 'dwcc_space_pass_testing'
    || Illuminate\Support\Facades\DB::connection('mysql')->selectOne('SELECT DATABASE() AS name')->name !== 'dwcc_space_pass_testing') {
    fwrite(STDERR, "Refusing non-isolated database.\n");
    exit(1);
}

echo "Verified isolated MySQL database: dwcc_space_pass_testing\n";
if (in_array('--inspect-sequences', $argv ?? [], true)) {
    echo json_encode(Illuminate\Support\Facades\DB::table('offices')->leftJoin('resource_code_sequences', 'offices.id', '=', 'resource_code_sequences.office_id')->select('offices.id', 'offices.code', 'resource_code_sequences.kind', 'resource_code_sequences.last_number')->orderBy('offices.id')->orderBy('resource_code_sequences.kind')->get(), JSON_THROW_ON_ERROR)."\n";
}
