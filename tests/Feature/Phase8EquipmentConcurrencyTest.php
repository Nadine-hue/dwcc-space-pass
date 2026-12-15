<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase8EquipmentConcurrencyTest extends TestCase
{
    private array $ids = [];

    private string $barrier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->barrier = storage_path('framework/testing/p8-'.bin2hex(random_bytes(6)));
        mkdir($this->barrier, 0777, true);
    }

    protected function tearDown(): void
    {
        if ($this->ids) {
            DB::table('notifications')->whereIn('request_id', $this->ids['requests'])->delete();
            DB::table('audit_events')->where('auditable_type', 'App\\Models\\EquipmentMovement')->whereIn('auditable_id', fn ($q) => $q->select('id')->from('equipment_movements')->whereIn('request_item_id', $this->ids['items']))->delete();
            DB::table('audit_events')->where('auditable_type', 'App\\Models\\ConditionLog')->whereIn('auditable_id', fn ($q) => $q->select('id')->from('condition_logs')->whereIn('request_id', $this->ids['requests']))->delete();
            DB::table('equipment_incidents')->whereIn('request_item_id', $this->ids['items'])->delete();
            DB::table('equipment_movements')->whereIn('request_item_id', $this->ids['items'])->delete();
            DB::table('condition_logs')->whereIn('request_id', $this->ids['requests'])->delete();
            DB::table('request_events')->whereIn('request_id', $this->ids['requests'])->delete();
            DB::table('request_items')->whereIn('id', $this->ids['items'])->delete();
            DB::table('requests')->whereIn('id', $this->ids['requests'])->delete();
            DB::table('resources')->whereIn('id', $this->ids['resources'])->delete();
            DB::table('users')->whereIn('id', $this->ids['users'])->delete();
        }
        foreach (glob($this->barrier.'/*') ?: [] as $file) {
            @unlink($file);
        } @rmdir($this->barrier);
        parent::tearDown();
    }

    public function test_concurrent_release_uses_shared_locks_and_records_only_one_valid_quantity(): void
    {
        $office = Office::where('code', 'PROPERTIES')->firstOrFail();
        $department = Department::firstOrFail();
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id, 'department_id' => $department->id]);
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment', 'name' => 'P8 concurrency equipment', 'code' => 'P8C-'.Str::random(8), 'total_quantity' => 3, 'unavailable_quantity' => 0, 'active' => true]);
        $request = SpaceRequest::create(['public_reference' => 'P8C-'.Str::random(12), 'type' => 'Equipment', 'requester_id' => $student->id, 'department_id' => $department->id, 'title' => 'Concurrent release', 'purpose' => 'Phase 8 test', 'starts_at' => now(), 'ends_at' => now()->addDay(), 'applied_on' => today(), 'status' => 'Approved', 'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student', 'department_snapshot' => $department->code, 'optimistic_version' => 0]);
        $item = RequestItem::create(['request_id' => $request->id, 'resource_id' => $resource->id, 'requested_quantity' => 3]);
        $this->ids = ['users' => [$manager->id, $student->id], 'resources' => [$resource->id], 'requests' => [$request->id], 'items' => [$item->id]];
        $base = ['request_id' => $request->id, 'item_id' => $item->id, 'actor_id' => $manager->id, 'quantity' => 2, 'optimistic_version' => 0, 'password' => 'password', 'attempt' => $this->barrier.'/a.attempt', 'locked' => $this->barrier.'/a.locked', 'release' => $this->barrier.'/release', 'idempotency_key' => (string) Str::uuid()];
        $second = array_replace($base, ['attempt' => $this->barrier.'/b.attempt', 'idempotency_key' => (string) Str::uuid()]);
        unset($second['locked'], $second['release']);
        $a = $this->start($base);
        $this->wait($base['locked']);
        $b = $this->start($second);
        $this->wait($second['attempt']);
        file_put_contents($base['release'], 'release');
        $results = [$this->finish($a), $this->finish($b)];
        $this->assertSame([true, false], array_column($results, 'ok'), json_encode($results));
        $this->assertSame(2, $item->fresh()->released_quantity);
        $this->assertSame(1, $item->movements()->count());
        $this->assertSame(0, $resource->fresh()->unavailable_quantity);
    }

    private function start(array $input): array
    {
        $command = '"'.PHP_BINARY.'" "'.base_path('tests/Support/phase8_equipment_worker.php').'" "'.base64_encode(json_encode($input, JSON_THROW_ON_ERROR)).'"';
        $process = proc_open($command, [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes, base_path());
        $this->assertIsResource($process);

        return [$process, $pipes];
    }

    private function finish(array $worker): array
    {
        [$process,$pipes] = $worker;
        $out = stream_get_contents($pipes[1]);
        $err = stream_get_contents($pipes[2]);
        foreach ($pipes as $pipe) {
            fclose($pipe);
        } $this->assertSame('', trim($err), $err);
        $result = json_decode(trim($out), true);
        $this->assertIsArray($result, $out);
        $this->assertSame(0, proc_close($process));

        return $result;
    }

    private function wait(string $path): void
    {
        $deadline = microtime(true) + 15;
        while (! file_exists($path) && microtime(true) < $deadline) {
            usleep(20000);
        } $this->assertFileExists($path);
    }
}
