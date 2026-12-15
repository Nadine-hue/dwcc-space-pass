<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use App\Services\RequestApprovalService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase7ApprovalConcurrencyTest extends TestCase
{
    private array $userIds = [];
    private ?int $resourceId = null;
    private ?int $requestId = null;
    private ?int $departmentId = null;
    private string $barrier;
    private string $testStorageRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->barrier = storage_path('framework/testing/p7-'.bin2hex(random_bytes(6)));
        mkdir($this->barrier, 0777, true);
        $this->testStorageRoot = storage_path('framework/testing/p7-documents-'.bin2hex(random_bytes(6)));
        mkdir($this->testStorageRoot, 0777, true);
        config(['filesystems.disks.local.root' => $this->testStorageRoot]);
    }

    protected function tearDown(): void
    {
        if ($this->requestId) {
            $documentIds = DB::table('request_documents')->where('request_id', $this->requestId)->pluck('id');
            $versionIds = DB::table('document_versions')->whereIn('document_id', $documentIds)->pluck('id');
            $actionIds = DB::table('approval_actions')->where('request_id', $this->requestId)->pluck('id');
            DB::table('approval_action_documents')->whereIn('approval_action_id', $actionIds)->delete();
            DB::table('approval_route_steps')->whereIn('approval_action_id', $actionIds)->delete();
            DB::table('request_item_decisions')->whereIn('approval_action_id', $actionIds)->delete();
            DB::table('requester_decisions')->where('request_id', $this->requestId)->delete();
            DB::table('requester_decision_cycles')->where('request_id', $this->requestId)->delete();
            DB::table('approval_route_steps')->where('request_id', $this->requestId)->delete();
            DB::table('request_approvals')->where('request_id', $this->requestId)->delete();
            DB::table('approval_actions')->whereIn('id', $actionIds)->delete();
            DB::table('request_documents')->whereIn('id', $documentIds)->update(['current_version_id' => null]);
            DB::table('attachments')->whereIn('document_version_id', $versionIds)->delete();
            DB::table('document_versions')->whereIn('id', $versionIds)->delete();
            DB::table('request_documents')->whereIn('id', $documentIds)->delete();
            DB::table('request_events')->where('request_id', $this->requestId)->delete();
            DB::table('notifications')->where('request_id', $this->requestId)->delete();
            DB::table('idempotency_keys')->where('request_id', $this->requestId)->delete();
            DB::table('audit_events')->where('auditable_type', SpaceRequest::class)->where('auditable_id', $this->requestId)->delete();
            DB::table('request_items')->where('request_id', $this->requestId)->delete();
            DB::table('request_facilities')->where('request_id', $this->requestId)->delete();
            DB::table('requests')->where('id', $this->requestId)->delete();
        }
        if ($this->resourceId) DB::table('resources')->where('id', $this->resourceId)->delete();
        if ($this->userIds !== []) DB::table('personnel_assignments')->whereIn('user_id', $this->userIds)->delete();
        if ($this->userIds !== []) DB::table('users')->whereIn('id', $this->userIds)->delete();
        if ($this->departmentId) DB::table('departments')->where('id', $this->departmentId)->delete();
        Storage::disk('local')->deleteDirectory('request-documents');
        @rmdir($this->testStorageRoot);
        foreach (glob($this->barrier.'/*') ?: [] as $file) @unlink($file);
        @rmdir($this->barrier);
        parent::tearDown();
    }

    public function test_real_mysql_approve_and_reject_race_records_one_decision(): void
    {
        $department = Department::create(['name' => 'Concurrency Department '.Str::random(8), 'code' => 'P7-'.Str::random(8), 'active' => true]);
        $this->departmentId = $department->id;
        $office = Office::where('code', 'PROPERTIES')->firstOrFail();
        $requester = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $adviser = User::factory()->create(['role_id' => Role::where('code', 'adviser')->firstOrFail()->id,
            'department_id' => $department->id, 'email_verified_at' => now()]);
        PersonnelAssignment::create(['department_id' => $department->id,
            'role_id' => $adviser->role_id, 'user_id' => $adviser->id,
            'assigned_by' => $adviser->id, 'active' => true, 'starts_at' => now()]);
        $dean = User::factory()->create(['role_id' => Role::where('code', 'dean')->firstOrFail()->id,
            'department_id' => $department->id, 'email_verified_at' => now()]);
        PersonnelAssignment::create(['department_id' => $department->id,
            'role_id' => $dean->role_id, 'user_id' => $dean->id,
            'assigned_by' => $dean->id, 'active' => true, 'starts_at' => now()]);
        $reviewers = [];
        foreach ([1, 2] as $index) {
            $reviewers[] = User::factory()->create(['role_id' => $office->manager_role_id,
                'office_id' => $office->id, 'department_id' => null, 'email_verified_at' => now()]);
        }
        $this->userIds = [$requester->id, $adviser->id, $dean->id, $reviewers[0]->id, $reviewers[1]->id];
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'Concurrent approval item', 'code' => 'P7-C-'.Str::random(8),
            'total_quantity' => 2, 'unavailable_quantity' => 0, 'active' => true]);
        $this->resourceId = $resource->id;
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $this->actingAs($requester)->post(route('requests.equipment.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'title' => 'Concurrent approval', 'purpose' => 'Race regression',
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'),
            'items' => [$resource->id => 1],
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('requester_id', $requester->id)->firstOrFail();
        $this->requestId = $request->id;
        $this->assertSame(['equipment_owners'], array_column(app(RequestApprovalService::class)->route($request), 'key'));
        $this->assertCount(1, app(RequestApprovalService::class)->route($request)[0]['reviewers']);
        $versions = app(RequestApprovalService::class)->signingDocuments($reviewers[0], $request);
        $decision = ['optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'consent' => '1', 'document_version_ids' => array_map(fn ($v) => $v->id, $versions)];
        $first = ['request_id' => $request->id, 'actor_id' => $reviewers[0]->id,
            'operation' => 'approve', 'decision' => $decision,
            'test_storage_root' => $this->testStorageRoot,
            'attempt' => $this->barrier.'/first.attempt', 'locked' => $this->barrier.'/first.locked',
            'release' => $this->barrier.'/release'];
        $second = ['request_id' => $request->id, 'actor_id' => $reviewers[1]->id,
            'operation' => 'reject', 'decision' => array_replace($decision,
                ['idempotency_key' => (string) Str::uuid(), 'reason' => 'Schedule cannot be approved.']),
            'test_storage_root' => $this->testStorageRoot,
            'attempt' => $this->barrier.'/second.attempt', 'locked' => $this->barrier.'/second.locked'];
        $results = $this->runPair($first, $second);
        $this->assertSame([true, false], array_column($results, 'ok'), json_encode($results));
        $this->assertSame('Approved', $request->fresh()->status, json_encode($results));
        $this->assertSame(1, $request->approvalActions()->count());
        $this->assertSame(1, $request->approvals()->count());
        $this->assertSame(1, $request->events()->where('event_type', 'request.submitted')->count());
    }

    public function test_adviser_and_dean_are_sequential_stages_before_office_custodian(): void
    {
        $department = Department::create(['name' => 'Sequential Department '.Str::random(8), 'code' => 'P7-'.Str::random(8), 'active' => true]);
        $this->departmentId = $department->id;
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $people = ['student' => $student];
        foreach (['adviser', 'dean', 'isso', 'vpa'] as $code) {
            $roleId = $code === 'isso' ? $office->manager_role_id : Role::where('code', $code)->firstOrFail()->id;
            $people[$code] = User::factory()->create(['role_id' => $roleId, 'email_verified_at' => now(),
                'department_id' => in_array($code, ['adviser', 'dean'], true) ? $department->id : null,
                'office_id' => $code === 'isso' ? $office->id : null]);
        }
        $this->userIds = array_map(fn (User $user) => $user->id, $people);
        foreach (['adviser', 'dean'] as $code) {
            PersonnelAssignment::create(['department_id' => $department->id,
                'role_id' => $people[$code]->role_id, 'user_id' => $people[$code]->id,
                'assigned_by' => $people[$code]->id, 'active' => true, 'starts_at' => now()]);
        }
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
            'name' => 'Alternative race facility', 'code' => 'P7-A-'.Str::random(8),
            'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $this->resourceId = $facility->id;
        $start = CarbonImmutable::now(config('app.timezone'))->addDays(6)->setTime(9, 0);
        $this->actingAs($student)->post(route('requests.facilities.store'), [
            'intent' => 'submit', 'submission_key' => (string) Str::uuid(),
            'title' => 'Alternative reviewer race', 'purpose' => 'Race verification',
            'facility_resource_id' => $facility->id, 'classification' => 'Academic',
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->addHours(2)->format('Y-m-d\TH:i'),
            'loi' => UploadedFile::fake()->createWithContent('intent.pdf', "%PDF-1.4\n%%EOF\n"),
            'policy_acknowledgements' => ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $request = SpaceRequest::where('requester_id', $student->id)->firstOrFail();
        $this->requestId = $request->id;
        $service = app(RequestApprovalService::class);
        $this->assertSame(['department_either', 'isso', 'vpa'],
            array_column($service->route($request), 'key'));
        $this->assertSame('department_either', $service->currentStage($request)['key']);
        $this->approveSequentially($request, $people['adviser'], $service, 'isso');
        $this->assertSame('isso', $service->currentStage($request->fresh())['key']);
        $this->assertSame(1, $request->approvals()->where('stage_key', 'department_either')->count());
        $this->assertSame(1, $request->approvalActions()->count());
    }

    private function approveSequentially(SpaceRequest $request, User $actor, RequestApprovalService $service, string $nextStage): void
    {
        $data = ['optimistic_version' => $request->optimistic_version,
            'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
            'consent' => '1', 'document_version_ids' => array_map(fn ($version) => $version->id,
                $service->signingDocuments($actor, $request))];
        $service->act($actor, $request, 'approve', $data);
        $this->assertSame($nextStage, $service->currentStage($request->fresh())['key']);
    }

    private function workerInput(SpaceRequest $request, User $actor, string $operation, string $name): array
    {
        return ['request_id' => $request->id, 'actor_id' => $actor->id,
            'operation' => $operation, 'test_storage_root' => $this->testStorageRoot,
            'decision' => ['optimistic_version' => $request->optimistic_version,
                'idempotency_key' => (string) Str::uuid(), 'password' => 'password',
                'consent' => '1', 'document_version_ids' => array_map(fn ($v) => $v->id,
                    app(RequestApprovalService::class)->signingDocuments($actor, $request))],
            'attempt' => $this->barrier.'/'.$name.'.attempt',
            'locked' => $this->barrier.'/'.$name.'.locked'];
    }

    private function runPair(array $first, array $second): array
    {
        try {
            $workerA = $this->startWorker($first);
            $this->waitFor($first['locked']);
            $workerB = $this->startWorker($second);
            $this->waitFor($second['attempt']);
            file_put_contents($first['release'], 'release');
            return [$this->finishWorker($workerA), $this->finishWorker($workerB)];
        } finally {
            if (! file_exists($first['release'])) file_put_contents($first['release'], 'release');
            foreach ([$workerA ?? null, $workerB ?? null] as $worker) {
                if (! $worker || ! is_resource($worker[0])) continue;
                $deadline = microtime(true) + 15;
                while (proc_get_status($worker[0])['running'] && microtime(true) < $deadline) usleep(20000);
                if (proc_get_status($worker[0])['running']) proc_terminate($worker[0]);
                foreach ($worker[1] as $pipe) if (is_resource($pipe)) fclose($pipe);
                proc_close($worker[0]);
            }
        }
    }

    private function startWorker(array $input): array
    {
        $script = base_path('tests/Support/phase7_approval_worker.php');
        $command = '"'.PHP_BINARY.'" "'.$script.'" "'.base64_encode(json_encode($input, JSON_THROW_ON_ERROR)).'"';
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
        $this->assertSame('', trim($stderr), 'Worker stderr: '.$stderr);
        $result = json_decode(trim($stdout), true);
        $this->assertIsArray($result, 'Worker output: '.$stdout);
        $this->assertSame(0, proc_close($process));
        return $result;
    }

    private function waitFor(string $marker): void
    {
        $deadline = microtime(true) + 15;
        while (! file_exists($marker) && microtime(true) < $deadline) usleep(20000);
        $this->assertFileExists($marker, 'Concurrency worker timed out: '.$marker);
    }
}
