<?php

declare(strict_types=1);

use App\Models\Request as SpaceRequest;
use App\Models\User;
use App\Services\RequestSubmissionService;
use App\Services\RequestDraftService;
use App\Services\ReservationLockCoordinator;
use App\Http\Controllers\CalendarController;
use App\Services\AvailabilityService;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$input = json_decode(base64_decode($argv[1] ?? '', true) ?: '', true, 512, JSON_THROW_ON_ERROR);
$testRoot = realpath($input['test_storage_root'] ?? '');
if ($testRoot === false || ! str_starts_with(str_replace('\\', '/', $testRoot), str_replace('\\', '/', storage_path('framework/testing/')))) {
    throw new LogicException('Unsafe test storage');
}
config(['filesystems.disks.local.root' => $testRoot]);
$result = ['ok' => false, 'code' => 'UNSAFE_CONNECTION'];
try {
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
    $operation = $input['operation'] ?? 'submit';
    $request = $operation === 'booking' ? null : SpaceRequest::query()->whereKey($input['request_id'])->lockForUpdate()->firstOrFail();
    app(ReservationLockCoordinator::class)->lockResources($input['resource_ids']);
    file_put_contents($input['locked'], 'locked');
    if (isset($input['release'])) {
        $deadline = microtime(true) + 15;
        while (! file_exists($input['release']) && microtime(true) < $deadline) usleep(20000);
        if (! file_exists($input['release'])) throw new RuntimeException('Barrier timeout');
    }
    $actor = User::findOrFail($input['actor_id']);
    if ($operation === 'booking') {
        Auth::login($actor);
        $httpRequest = HttpRequest::create('/schedule/blocks', 'POST', $input['booking']);
        $httpRequest->setUserResolver(fn () => $actor);
        app(CalendarController::class)->store($httpRequest, app(AvailabilityService::class));
    } elseif ($operation === 'delete') {
        app(RequestDraftService::class)->deleteDraft($actor, $request);
    } elseif ($operation === 'edit') {
        app(RequestDraftService::class)->update($actor, $request, ['title' => 'Competing edit']);
    } else {
        app(RequestSubmissionService::class)->submit($actor, $request, $input['key'], $input['fingerprint']);
    }
    DB::commit();
    $result = ['ok' => true, 'code' => $operation === 'booking' ? 'BOOKED' : 'SUBMITTED'];
} catch (ValidationException $exception) {
    if (DB::transactionLevel() > 0) DB::rollBack();
    $result = ['ok' => false, 'code' => array_key_first($exception->errors()) ?? 'VALIDATION'];
} catch (Throwable $exception) {
    if (DB::transactionLevel() > 0) DB::rollBack();
    $result = ['ok' => false, 'code' => (new ReflectionClass($exception))->getShortName(),
        'sqlstate' => $exception instanceof \Illuminate\Database\QueryException ? $exception->getCode() : null];
}
echo json_encode($result, JSON_THROW_ON_ERROR), PHP_EOL;
