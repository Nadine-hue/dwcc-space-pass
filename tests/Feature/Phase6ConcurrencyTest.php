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
use Tests\TestCase;

class Phase6ConcurrencyTest extends TestCase
{
    private string $prefix;
    private array $resourceIds = [];
    private array $userIds = [];
    private array $requestIds = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->prefix = 'P6C-'.strtoupper(bin2hex(random_bytes(5)));
    }

    protected function tearDown(): void
    {
        $this->requestIds = DB::table('requests')->where('public_reference', 'like', $this->prefix.'%')->pluck('id')->all();
        DB::table('audit_events')->whereIn('actor_id', $this->userIds)->delete();
        if ($this->requestIds !== []) {
            DB::table('request_items')->whereIn('request_id', $this->requestIds)->delete();
            DB::table('requests')->whereIn('parent_request_id', $this->requestIds)->delete();
            DB::table('requests')->whereIn('id', $this->requestIds)->delete();
        }
        if ($this->resourceIds !== []) {
            DB::table('resource_unavailability')->whereIn('resource_id', $this->resourceIds)->delete();
            DB::table('equipment_property_codes')->whereIn('resource_id', $this->resourceIds)->delete();
            DB::table('resources')->whereIn('id', $this->resourceIds)->delete();
        }
        if ($this->userIds !== []) User::whereIn('id', $this->userIds)->delete();
        parent::tearDown();
    }

    public function test_real_mysql_workers_cover_facility_equipment_restriction_reduction_rollback_lock_order_and_stale_reads(): void
    {
        $manager = $this->user('comlab');
        $student = $this->user('student');

        $facility = $this->resource($manager, 'Facility', 'FACILITY');
        $facilityPair = $this->runPair($this->worker('facility', $facility, $student, ['starts_at' => '2038-01-01 08:00:00', 'ends_at' => '2038-01-01 10:00:00']), $this->worker('facility', $facility, $student, ['starts_at' => '2038-01-01 08:00:00', 'ends_at' => '2038-01-01 10:00:00']));
        $this->assertBothCommitted($facilityPair);
        $this->assertSame(2, SpaceRequest::where('public_reference', 'like', $this->prefix.'%')->where('facility_resource_id', $facility->id)->count());

        $equipment = $this->resource($manager, 'Equipment', 'EQUIPMENT', 10, 0);
        $equipmentPair = $this->runPair($this->worker('equipment', $equipment, $student, ['quantity' => 7]), $this->worker('equipment', $equipment, $student, ['quantity' => 6]));
        $this->assertBothCommitted($equipmentPair);
        $this->assertSame(13, (int) DB::table('request_items')->where('resource_id', $equipment->id)->sum('requested_quantity'));

        $restrictionResource = $this->resource($manager, 'Equipment', 'RESTRICTION', 10, 0);
        $restrictionPair = $this->runPair($this->worker('equipment', $restrictionResource, $student, ['quantity' => 6]), $this->worker('unavailability', $restrictionResource, $manager, ['quantity' => 5]));
        $this->assertBothCommitted($restrictionPair);
        $this->assertSame(11, (int) DB::table('request_items')->where('resource_id', $restrictionResource->id)->sum('requested_quantity') + (int) DB::table('resource_unavailability')->where('resource_id', $restrictionResource->id)->where('active', true)->sum('quantity'));

        $reductionResource = $this->resource($manager, 'Equipment', 'REDUCTION', 10, 0);
        $reductionPair = $this->runPair($this->worker('equipment', $reductionResource, $student, ['quantity' => 6]), $this->worker('reduce', $reductionResource, $manager, ['quantity' => 5]));
        $this->assertBothCommitted($reductionPair);
        $this->assertSame(5, (int) $reductionResource->fresh()->total_quantity);

        $rollbackFacility = $this->resource($manager, 'Facility', 'ROLLBACK-F');
        $rollbackEquipment = $this->resource($manager, 'Equipment', 'ROLLBACK-E', 10, 0);
        $rollbackEquipment->update(['active' => false]);
        $beforeRollback = SpaceRequest::where('public_reference', 'like', $this->prefix.'%')->count();
        $rollback = $this->runSingle($this->worker('rollback', $rollbackFacility, $student, ['facility_id' => $rollbackFacility->id, 'equipment_id' => $rollbackEquipment->id, 'resource_ids' => [$rollbackFacility->id, $rollbackEquipment->id]]));
        $this->assertFalse($rollback['ok']);
        $this->assertSame('CONTROLLED_ROLLBACK', $rollback['code']);
        $this->assertSame($beforeRollback, SpaceRequest::where('public_reference', 'like', $this->prefix.'%')->count());

        $lockA = $this->resource($manager, 'Equipment', 'LOCK-A', 10, 0);
        $lockB = $this->resource($manager, 'Equipment', 'LOCK-B', 10, 0);
        $lockPair = $this->runPair($this->worker('lock-only', $lockA, $manager, ['resource_ids' => [$lockB->id, $lockA->id]]), $this->worker('lock-only', $lockB, $manager, ['resource_ids' => [$lockA->id, $lockB->id]]));
        $this->assertTrue($lockPair[0]['ok']);
        $this->assertTrue($lockPair[1]['ok']);

        $staleFacility = $this->resource($manager, 'Facility', 'STALE-F');
        $stalePair = $this->runPair($this->worker('facility', $staleFacility, $student, ['starts_at' => '2038-02-01 08:00:00', 'ends_at' => '2038-02-01 10:00:00']), $this->worker('facility', $staleFacility, $student, ['starts_at' => '2038-02-01 08:00:00', 'ends_at' => '2038-02-01 10:00:00', 'snapshot' => true]));
        $this->assertBothCommitted($stalePair);
        $this->assertSame(2, SpaceRequest::where('public_reference', 'like', $this->prefix.'%')->where('facility_resource_id', $staleFacility->id)->count());

        $linkedResource = $this->resource($manager, 'Equipment', 'STALE-LINKED', 10, 0);
        $parent = SpaceRequest::create(['public_reference' => $this->prefix.'-PARENT', 'type' => 'Facility', 'requester_id' => $student->id, 'department_id' => $student->department_id, 'title' => 'Linked parent', 'classification' => 'Academic', 'purpose' => 'Test', 'starts_at' => '2038-03-01 08:00:00', 'ends_at' => '2038-03-01 10:00:00', 'applied_on' => '2038-02-01', 'status' => 'Draft', 'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => $student->role->code, 'department_snapshot' => $student->department?->code]);
        $child = SpaceRequest::create(['public_reference' => $this->prefix.'-CHILD', 'type' => 'Equipment', 'requester_id' => $student->id, 'department_id' => $student->department_id, 'parent_request_id' => $parent->id, 'title' => 'Linked child', 'classification' => 'Academic', 'purpose' => 'Test', 'starts_at' => '2038-03-01 08:00:00', 'ends_at' => '2038-03-01 10:00:00', 'applied_on' => '2038-02-01', 'status' => 'Draft', 'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => $student->role->code, 'department_snapshot' => $student->department?->code]);
        RequestItem::create(['request_id' => $child->id, 'resource_id' => $linkedResource->id, 'requested_quantity' => 6, 'released_quantity' => 0, 'returned_quantity' => 0, 'lost_quantity' => 0]);
        $linkedPair = $this->runPair($this->worker('activate-parent', $linkedResource, $manager, ['parent_id' => $parent->id]), $this->worker('linked-equipment', $linkedResource, $student, ['quantity' => 5, 'snapshot' => true, 'starts_at' => '2038-03-01 08:00:00', 'ends_at' => '2038-03-01 10:00:00']));
        $this->assertExactlyOneCommitted($linkedPair, ['INSUFFICIENT_QUANTITY']);
        $this->assertSame('Approved', $parent->fresh()->status);
    }

    private function runPair(array $first, array $second): array
    {
        $dir = storage_path('framework/testing/'.$this->prefix.'-'.bin2hex(random_bytes(3)));
        mkdir($dir, 0777, true);
        $first['attempt'] = $dir.'/first.attempt'; $first['locked'] = $dir.'/first.locked'; $first['release'] = $dir.'/release';
        $second['attempt'] = $dir.'/second.attempt';
        if (! empty($second['snapshot'])) $second['snapshot_marker'] = $dir.'/second.snapshot';
        $a = $this->startWorker($first); $this->waitFor($first['locked']);
        $b = $this->startWorker($second); $this->waitFor(! empty($second['snapshot']) ? $second['snapshot_marker'] : $second['attempt']);
        file_put_contents($first['release'], 'release');
        $results = [$this->finishWorker($a), $this->finishWorker($b)];
        foreach (glob($dir.'/*') ?: [] as $file) @unlink($file);
        @rmdir($dir);
        return $results;
    }

    private function runSingle(array $input): array
    {
        $process = $this->startWorker($input);
        return $this->finishWorker($process);
    }

    private function startWorker(array $input): array
    {
        $script = base_path('tests/Support/phase6_concurrency_worker.php');
        $payload = base64_encode(json_encode($input, JSON_THROW_ON_ERROR));
        $command = '"'.PHP_BINARY.'" "'.$script.'" "'.$payload.'"';
        $pipes = [];
        $process = proc_open($command, [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes, base_path());
        $this->assertIsResource($process);
        return [$process, $pipes];
    }

    private function finishWorker(array $worker): array
    {
        [$process, $pipes] = $worker;
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        foreach ($pipes as $pipe) fclose($pipe);
        $exit = proc_close($process);
        $this->assertSame('', trim($stderr), 'Worker stderr: '.$stderr);
        $result = json_decode(trim($stdout), true);
        $this->assertIsArray($result, 'Worker output: '.$stdout.' exit='.$exit);
        $this->assertSame(0, $exit, 'Worker exited unexpectedly: '.$stdout);
        return $result;
    }

    private function waitFor(string $path): void
    {
        $deadline = microtime(true) + 15;
        while (! file_exists($path) && microtime(true) < $deadline) usleep(20000);
        $this->assertFileExists($path, 'Concurrency worker barrier timed out: '.$path);
    }

    private function assertExactlyOneCommitted(array $results, array $expectedRejections): void
    {
        $this->assertCount(1, array_filter($results, fn ($result) => ($result['ok'] ?? false) === true));
        $this->assertCount(1, array_filter($results, fn ($result) => ($result['ok'] ?? false) === false));
        $rejected = array_values(array_filter($results, fn ($result) => ($result['ok'] ?? false) === false));
        $this->assertContains($rejected[0]['code'] ?? null, $expectedRejections);
    }

    private function assertBothCommitted(array $results): void
    {
        $this->assertCount(2, array_filter($results, fn ($result) => ($result['ok'] ?? false) === true));
    }

    private function worker(string $operation, Resource $resource, User $actor, array $extra = []): array
    {
        return array_merge(['operation' => $operation, 'resource_id' => $resource->id, 'resource_ids' => [$resource->id], 'actor_id' => $actor->id, 'code' => $resource->code, 'reference' => $this->prefix.'-'.strtoupper($operation).'-'.bin2hex(random_bytes(2)), 'starts_at' => '2038-01-01 08:00:00', 'ends_at' => '2038-01-01 10:00:00'], $extra);
    }

    private function user(string $roleCode): User
    {
        $role = Role::where('code', $roleCode)->firstOrFail();
        $office = Office::where('manager_role_id', $role->id)->first();
        $user = User::factory()->create(['role_id' => $role->id, 'office_id' => $office?->id, 'department_id' => $roleCode === 'student' ? Department::first()->id : null]);
        $this->userIds[] = $user->id;
        return $user;
    }

    private function resource(User $owner, string $suffix, string $code, int $total = 10, int $unavailable = 0): Resource
    {
        $kind = $suffix === 'Facility' ? 'Facility' : 'Equipment';
        $resource = Resource::forceCreate(['office_id' => $owner->office_id, 'kind' => $kind, 'name' => $this->prefix.' '.$code, 'code' => $this->prefix.'-'.$code, 'capacity' => $kind === 'Facility' ? 20 : null, 'total_quantity' => $kind === 'Facility' ? 1 : $total, 'unavailable_quantity' => $kind === 'Facility' ? 0 : $unavailable, 'active' => true]);
        $this->resourceIds[] = $resource->id;
        return $resource;
    }
}
