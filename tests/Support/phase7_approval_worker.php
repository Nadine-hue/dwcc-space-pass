<?php

declare(strict_types=1);

use App\Models\Request as SpaceRequest;
use App\Models\User;
use App\Services\RequestApprovalService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$input = json_decode(base64_decode($argv[1] ?? '', true) ?: '', true, 512, JSON_THROW_ON_ERROR);
$result = ['ok' => false, 'code' => 'UNSAFE_CONNECTION'];
try {
    $testRoot = realpath($input['test_storage_root'] ?? '');
    if ($testRoot === false || ! str_starts_with(str_replace('\\', '/', $testRoot),
        str_replace('\\', '/', storage_path('framework/testing/')))) {
        throw new LogicException('Unsafe test storage');
    }
    config(['filesystems.disks.local.root' => $testRoot]);
    if (! app()->environment('testing') || config('database.default') !== 'mysql'
        || config('database.connections.mysql.database') !== 'dwcc_space_pass_testing'
        || config('database.connections.mysql.username') !== 'dwcc_space_pass_testing'
        || DB::selectOne('SELECT DATABASE() AS name')->name !== 'dwcc_space_pass_testing'
        || ! str_starts_with(DB::selectOne('SELECT CURRENT_USER() AS name')->name, 'dwcc_space_pass_testing@')) {
        throw new LogicException('Unsafe database connection');
    }
    DB::statement('SET SESSION innodb_lock_wait_timeout = 10');
    DB::beginTransaction();
    file_put_contents($input['attempt'], 'attempt');
    $request = SpaceRequest::query()->whereKey($input['request_id'])->lockForUpdate()->firstOrFail();
    file_put_contents($input['locked'], 'locked');
    if (isset($input['release'])) {
        $deadline = microtime(true) + 15;
        while (! file_exists($input['release']) && microtime(true) < $deadline) usleep(20000);
        if (! file_exists($input['release'])) throw new RuntimeException('Barrier timeout');
    }
    $actor = User::findOrFail($input['actor_id']);
    $currentVersions = app(RequestApprovalService::class)->signingDocuments($actor, $request->fresh());
    $input['decision']['document_version_ids'] = array_map(fn ($version) => $version->id, $currentVersions);
    app(RequestApprovalService::class)->act($actor, $request,
        $input['operation'], $input['decision']);
    DB::commit();
    $result = ['ok' => true, 'code' => strtoupper($input['operation'])];
} catch (ValidationException $exception) {
    if (DB::transactionLevel() > 0) DB::rollBack();
    $result = ['ok' => false, 'code' => array_key_first($exception->errors()) ?? 'VALIDATION',
        'errors' => $exception->errors()];
} catch (Throwable $exception) {
    if (DB::transactionLevel() > 0) DB::rollBack();
    $result = ['ok' => false, 'code' => (new ReflectionClass($exception))->getShortName(),
        'message' => $exception->getMessage()];
}
echo json_encode($result, JSON_THROW_ON_ERROR), PHP_EOL;
