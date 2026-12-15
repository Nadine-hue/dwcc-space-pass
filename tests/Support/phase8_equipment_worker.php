<?php

use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\User;
use App\Services\EquipmentAccountabilityService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$input = json_decode(base64_decode($argv[1]), true, 512, JSON_THROW_ON_ERROR);

try {
    if (! app()->environment('testing') || config('database.default') !== 'mysql' || DB::selectOne('SELECT DATABASE() database_name')->database_name !== 'dwcc_space_pass_testing') {
        throw new LogicException('Unsafe database.');
    }
    file_put_contents($input['attempt'], 'attempt');
    $run = function () use ($input) {
        $request = SpaceRequest::query()->whereKey($input['request_id'])->lockForUpdate()->firstOrFail();
        if (isset($input['locked'])) {
            file_put_contents($input['locked'], 'locked');
            $deadline = microtime(true) + 15;
            while (! file_exists($input['release']) && microtime(true) < $deadline) {
                usleep(20000);
            }
        }

        return app(EquipmentAccountabilityService::class)->release(User::findOrFail($input['actor_id']), RequestItem::findOrFail($input['item_id']), ['quantity' => $input['quantity'], 'optimistic_version' => $input['optimistic_version'], 'idempotency_key' => $input['idempotency_key'], 'recipient' => 'Concurrency borrower', 'notes' => null, 'condition' => null, 'password' => $input['password'] ?? '']);
    };
    $movement = isset($input['locked']) ? DB::transaction($run) : $run();
    echo json_encode(['ok' => true, 'movement_id' => $movement->id]);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'class' => $e::class, 'message' => $e->getMessage()]);
}
