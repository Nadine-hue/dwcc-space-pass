<?php

declare(strict_types=1);

use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\ReservationLockCoordinator;
use App\Services\ResourceManagementService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$input = json_decode(base64_decode($argv[1] ?? '', true) ?: '', true, 512, JSON_THROW_ON_ERROR);
$fail = static function (string $code): never { echo json_encode(['ok' => false, 'code' => $code], JSON_THROW_ON_ERROR); exit(1); };
$reject = static function (string $code): never { if (DB::transactionLevel() > 0) DB::rollBack(); echo json_encode(['ok' => false, 'code' => $code], JSON_THROW_ON_ERROR); exit(0); };

try {
    if (! app()->environment('testing') || config('database.default') !== 'mysql' || config('database.connections.mysql.driver') !== 'mysql' || config('database.connections.mysql.database') !== 'dwcc_space_pass_testing' || config('database.connections.mysql.username') !== 'dwcc_space_pass_testing') $fail('UNSAFE_CONNECTION');
    $connection = DB::connection('mysql');
    $database = (string) $connection->selectOne('SELECT DATABASE() AS database_name')->database_name;
    $account = (string) $connection->selectOne('SELECT CURRENT_USER() AS account_name')->account_name;
    if ($database !== 'dwcc_space_pass_testing' || ! str_starts_with($account, 'dwcc_space_pass_testing@')) $fail('UNSAFE_DATABASE');
    $connection->statement('SET SESSION innodb_lock_wait_timeout = 10');
    DB::beginTransaction();
    if (! empty($input['snapshot'])) { DB::selectOne('SELECT COUNT(*) AS count FROM requests'); if (! empty($input['snapshot_marker'])) file_put_contents($input['snapshot_marker'], 'snapshot-established'); }
    if (! empty($input['attempt'])) file_put_contents($input['attempt'], 'attempting');
    app(ReservationLockCoordinator::class)->lockResources($input['resource_ids'] ?? [$input['resource_id']]);
    if (! empty($input['locked'])) file_put_contents($input['locked'], 'locked');
    if (! empty($input['release'])) { $deadline = microtime(true) + 20; while (! file_exists($input['release']) && microtime(true) < $deadline) usleep(20000); if (! file_exists($input['release'])) $fail('WORKER_SYNCHRONIZATION_FAILURE'); }

    $operation = $input['operation'];
    if ($operation === 'facility') {
        $result = app(AvailabilityService::class)->facility((int) $input['resource_id'], $input['starts_at'], $input['ends_at']);
        if (! $result->available) $reject($result->conflicts[0]->code ?? 'FACILITY_REQUEST_CONFLICT');
        $actor = User::findOrFail($input['actor_id']); SpaceRequest::create(requestData($actor, 'Facility', $input['status'] ?? 'Submitted', (int) $input['resource_id'], $input['reference'], $input['starts_at'], $input['ends_at']));
    } elseif ($operation === 'equipment' || $operation === 'linked-equipment') {
        $result = app(AvailabilityService::class)->equipment((int) $input['resource_id'], $input['starts_at'], $input['ends_at']);
        if (! $result->reservable || $result->available < (int) ($input['quantity'] ?? 1)) $reject($result->conflicts[0]->code ?? 'INSUFFICIENT_QUANTITY');
        $actor = User::findOrFail($input['actor_id']); $request = SpaceRequest::create(requestData($actor, 'Equipment', $input['status'] ?? 'Submitted', null, $input['reference'], $input['starts_at'], $input['ends_at']));
        RequestItem::create(['request_id' => $request->id, 'resource_id' => $input['resource_id'], 'requested_quantity' => $input['quantity'], 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
    } elseif ($operation === 'activate-parent') {
        SpaceRequest::query()->whereKey($input['parent_id'])->lockForUpdate()->firstOrFail()->update(['status' => 'Approved']);
    } elseif ($operation === 'unavailability') {
        $actor = User::findOrFail($input['actor_id']); app(ResourceManagementService::class)->addUnavailability($actor, Resource::findOrFail($input['resource_id']), ['quantity' => $input['quantity'], 'starts_at' => $input['starts_at'], 'ends_at' => $input['ends_at'], 'reason' => 'Phase 6A concurrency test']);
    } elseif ($operation === 'reduce') {
        $actor = User::findOrFail($input['actor_id']); app(ResourceManagementService::class)->update($actor, Resource::findOrFail($input['resource_id']), ['name' => 'Phase 6A concurrency resource', 'code' => $input['code'], 'total_quantity' => $input['quantity'], 'unavailable_quantity' => 0]);
    } elseif ($operation === 'rollback') {
        $actor = User::findOrFail($input['actor_id']);
        $parent = SpaceRequest::create(requestData($actor, 'Facility', 'Submitted', (int) $input['facility_id'], $input['reference'].'-P', $input['starts_at'], $input['ends_at']));
        $child = SpaceRequest::create(requestData($actor, 'Equipment', 'Submitted', null, $input['reference'].'-C', $input['starts_at'], $input['ends_at']) + ['parent_request_id' => $parent->id]);
        $item = RequestItem::create(['request_id' => $child->id, 'resource_id' => $input['equipment_id'], 'requested_quantity' => 1, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        if (! $parent->exists || ! $child->exists || ! $item->exists) $fail('CONTROLLED_ROLLBACK');
        $equipment = app(AvailabilityService::class)->equipment((int) $input['equipment_id'], $input['starts_at'], $input['ends_at']);
        if (! $equipment->reservable) $reject('CONTROLLED_ROLLBACK');
        $fail('CONTROLLED_ROLLBACK');
    } elseif ($operation === 'lock-only') { /* lock acquisition is the operation under test */ }
    DB::commit(); echo json_encode(['ok' => true, 'code' => 'COMMITTED'], JSON_THROW_ON_ERROR);
} catch (ValidationException) {
    if (DB::transactionLevel() > 0) DB::rollBack(); echo json_encode(['ok' => false, 'code' => 'RESOURCE_VALIDATION_REJECTED'], JSON_THROW_ON_ERROR); exit(0);
} catch (QueryException $exception) {
    if (DB::transactionLevel() > 0) DB::rollBack(); $message = strtolower($exception->getMessage()); $code = str_contains($message, 'lock wait timeout') || str_contains($message, 'deadlock') ? 'LOCK_TIMEOUT_OR_DEADLOCK' : 'DATABASE_CONNECTION_FAILURE'; echo json_encode(['ok' => false, 'code' => $code], JSON_THROW_ON_ERROR); exit(1);
} catch (Throwable) {
    if (DB::transactionLevel() > 0) DB::rollBack(); echo json_encode(['ok' => false, 'code' => 'UNEXPECTED_RUNTIME_EXCEPTION'], JSON_THROW_ON_ERROR); exit(1);
}

function requestData(User $actor, string $type, string $status, ?int $facilityId, string $reference, string $startsAt, string $endsAt): array
{
    return ['public_reference' => $reference, 'type' => $type, 'requester_id' => $actor->id, 'department_id' => $actor->department_id, 'facility_resource_id' => $facilityId, 'title' => 'Phase 6A concurrency fixture', 'classification' => 'Academic', 'purpose' => 'Test-only isolated fixture', 'starts_at' => $startsAt, 'ends_at' => $endsAt, 'applied_on' => '2037-12-01', 'status' => $status, 'requester_name_snapshot' => $actor->name, 'requester_role_snapshot' => $actor->role?->code, 'department_snapshot' => $actor->department?->code];
}
