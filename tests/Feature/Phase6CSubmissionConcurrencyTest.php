<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase6CSubmissionConcurrencyTest extends TestCase
{
    private array $userIds = [];
    private array $requestIds = [];
    private ?int $resourceId = null;
    private array $blockIds = [];
    private string $testStorageRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->testStorageRoot = storage_path('framework/testing/p6c-documents-'.bin2hex(random_bytes(6)));
        mkdir($this->testStorageRoot, 0777, true);
        config(['filesystems.disks.local.root' => $this->testStorageRoot]);
    }

    protected function tearDown(): void
    {
        if ($this->resourceId !== null) {
            $this->blockIds = DB::table('schedule_blocks')->where('resource_id', $this->resourceId)->pluck('id')->all();
        }
        if ($this->blockIds !== []) {
            DB::table('audit_events')->where('auditable_type', \App\Models\ScheduleBlock::class)->whereIn('auditable_id', $this->blockIds)->delete();
            DB::table('schedule_blocks')->whereIn('id', $this->blockIds)->delete();
        }
        if ($this->requestIds !== []) {
            DB::table('notifications')->whereIn('request_id', $this->requestIds)->delete();
            $documentIds = DB::table('request_documents')->whereIn('request_id', $this->requestIds)->pluck('id');
            $versionIds = DB::table('document_versions')->whereIn('document_id', $documentIds)->pluck('id');
            DB::table('request_documents')->whereIn('id', $documentIds)->update(['current_version_id' => null]);
            DB::table('attachments')->whereIn('document_version_id', $versionIds)->delete();
            DB::table('document_versions')->whereIn('id', $versionIds)->delete();
            DB::table('request_documents')->whereIn('id', $documentIds)->delete();
            DB::table('request_events')->whereIn('request_id', $this->requestIds)->delete();
            DB::table('idempotency_keys')->whereIn('request_id', $this->requestIds)->delete();
            DB::table('audit_events')->where('auditable_type', SpaceRequest::class)->whereIn('auditable_id', $this->requestIds)->delete();
            DB::table('request_items')->whereIn('request_id', $this->requestIds)->delete();
            DB::table('requests')->whereIn('id', $this->requestIds)->delete();
        }
        if ($this->resourceId !== null) DB::table('resources')->where('id', $this->resourceId)->delete();
        if ($this->userIds !== []) DB::table('personnel_assignments')->whereIn('user_id', $this->userIds)->delete();
        if ($this->userIds !== []) DB::table('users')->whereIn('id', $this->userIds)->delete();
        Storage::disk('local')->deleteDirectory('request-documents');
        if (is_dir($this->testStorageRoot)) @rmdir($this->testStorageRoot);
        parent::tearDown();
    }

    public function test_two_competing_equipment_submissions_commit_only_one_hold(): void
    {
        $department = Department::firstOrFail();
        $office = Office::where('active', true)->firstOrFail();
        $studentRole = Role::where('code', 'student')->firstOrFail();
        $student = User::factory()->create(['role_id' => $studentRole->id, 'department_id' => $department->id]);
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $this->userIds = [$student->id, $manager->id];
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'P6C concurrency equipment', 'code' => 'P6C-CON-'.bin2hex(random_bytes(5)),
            'total_quantity' => 5, 'unavailable_quantity' => 0, 'active' => true]);
        $this->resourceId = $resource->id;
        $starts = '2038-03-01 09:00:00';
        $ends = '2038-03-01 11:00:00';
        foreach ([3, 4] as $quantity) {
            $draft = SpaceRequest::create(['public_reference' => 'P6C-C-'.bin2hex(random_bytes(6)),
                'type' => 'Equipment', 'requester_id' => $student->id, 'department_id' => $department->id,
                'title' => 'Concurrent equipment request', 'purpose' => 'Isolated concurrency test',
                'starts_at' => $starts, 'ends_at' => $ends, 'applied_on' => now()->toDateString(),
                'status' => 'Draft', 'requester_name_snapshot' => $student->name,
                'requester_role_snapshot' => 'student', 'department_snapshot' => $department->name]);
            $draft->items()->create(['resource_id' => $resource->id, 'requested_quantity' => $quantity]);
            $this->requestIds[] = $draft->id;
        }
        $barrier = storage_path('framework/testing/p6c-'.bin2hex(random_bytes(6)));
        mkdir($barrier, 0777, true);
        $first = $this->input($student->id, $this->requestIds[0], $resource->id, $barrier, 'first');
        $first['release'] = $barrier.'/release';
        $second = $this->input($student->id, $this->requestIds[1], $resource->id, $barrier, 'second');
        try {
            $workerA = $this->startWorker($first);
            $this->waitFor($first['locked']);
            $workerB = $this->startWorker($second);
            $this->waitFor($second['attempt']);
            file_put_contents($first['release'], 'release');
            $results = [$this->finishWorker($workerA), $this->finishWorker($workerB)];
        } finally {
            if (! file_exists($first['release'])) file_put_contents($first['release'], 'release');
            foreach (glob($barrier.'/*') ?: [] as $file) @unlink($file);
            @rmdir($barrier);
        }
        $this->assertSame(1, count(array_filter($results, fn ($result) => $result['ok'])));
        $this->assertContains('items', array_column($results, 'code'), json_encode($results));
        $this->assertSame(1, SpaceRequest::whereIn('id', $this->requestIds)->where('status', 'Pending Approval')->count());
        $this->assertSame(1, DB::table('request_events')->whereIn('request_id', $this->requestIds)->where('event_type', 'request.submitted')->count());
        $this->assertSame(1, DB::table('idempotency_keys')->whereIn('request_id', $this->requestIds)->count());
        $this->assertSame(5, $resource->fresh()->total_quantity);
    }

    public function test_two_competing_facility_submissions_commit_only_one_hold(): void
    {
        $department = Department::firstOrFail();
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $deanRole = Role::where('code', 'dean')->firstOrFail();
        $dean = User::factory()->create(['role_id' => $deanRole->id, 'department_id' => $department->id]);
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id,
            'department_id' => null]);
        $vpa = User::factory()->create(['role_id' => Role::where('code', 'vpa')->firstOrFail()->id,
            'department_id' => null]);
        $this->userIds = [$student->id, $dean->id, $manager->id, $vpa->id];
        PersonnelAssignment::create(['department_id' => $department->id, 'role_id' => $deanRole->id,
            'user_id' => $dean->id, 'assigned_by' => $dean->id, 'active' => true, 'starts_at' => now()]);
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
            'name' => 'P6C concurrency room', 'code' => 'P6C-FCON-'.bin2hex(random_bytes(5)),
            'capacity' => 40, 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $this->resourceId = $facility->id;
        foreach ([1, 2] as $number) {
            $draft = SpaceRequest::create(['public_reference' => 'P6C-FC-'.bin2hex(random_bytes(6)),
                'type' => 'Facility', 'requester_id' => $student->id, 'department_id' => $department->id,
                'facility_resource_id' => $facility->id, 'classification' => 'NonAcademic',
                'title' => 'Concurrent facility request', 'purpose' => 'Isolated concurrency test',
                'starts_at' => '2038-04-01 09:00:00', 'ends_at' => '2038-04-01 11:00:00',
                'applied_on' => now()->toDateString(), 'status' => 'Draft',
                'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student',
                'department_snapshot' => $department->name]);
            $this->requestIds[] = $draft->id;
            $doc = $draft->documents()->create(['kind' => 'loi', 'title' => 'Letter of Intent']);
            $content = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF\n";
            $path = 'request-documents/'.$draft->id.'/'.\Illuminate\Support\Str::uuid().'.pdf';
            Storage::disk('local')->put($path, $content);
            $version = $doc->versions()->create(['version_number' => 1, 'storage_path' => $path, 'content_sha256' => hash('sha256', $content),
                'created_by' => $student->id, 'created_at' => now()]);
            $version->attachments()->create(['uploaded_by' => $student->id, 'disk' => 'local',
                'path' => $path, 'original_name' => 'intent.pdf',
                'detected_mime' => 'application/pdf', 'byte_size' => strlen($content),
                'sha256' => hash('sha256', $content), 'created_at' => now()]);
            $doc->update(['current_version_id' => $version->id]);
        }
        $barrier = storage_path('framework/testing/p6c-'.bin2hex(random_bytes(6)));
        mkdir($barrier, 0777, true);
        $first = $this->input($student->id, $this->requestIds[0], $facility->id, $barrier, 'first');
        $first['release'] = $barrier.'/release';
        $second = $this->input($student->id, $this->requestIds[1], $facility->id, $barrier, 'second');
        try {
            $workerA = $this->startWorker($first);
            $this->waitFor($first['locked']);
            $workerB = $this->startWorker($second);
            $this->waitFor($second['attempt']);
            file_put_contents($first['release'], 'release');
            $results = [$this->finishWorker($workerA), $this->finishWorker($workerB)];
        } finally {
            if (! file_exists($first['release'])) file_put_contents($first['release'], 'release');
            foreach (glob($barrier.'/*') ?: [] as $file) @unlink($file);
            @rmdir($barrier);
        }
        $this->assertSame(1, count(array_filter($results, fn ($result) => $result['ok'])), json_encode($results));
        $this->assertContains('facility_resource_id', array_column($results, 'code'), json_encode($results));
        $this->assertSame(1, SpaceRequest::whereIn('id', $this->requestIds)->where('status', 'Pending Approval')->count());
    }

    public function test_institutional_booking_competing_with_facility_submission_preserves_the_first_hold(): void
    {
        $department = Department::firstOrFail();
        $office = Office::where('code', 'ISSO')->firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $deanRole = Role::where('code', 'dean')->firstOrFail();
        $dean = User::factory()->create(['role_id' => $deanRole->id, 'department_id' => $department->id]);
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id, 'department_id' => null]);
        $vpa = User::factory()->create(['role_id' => Role::where('code', 'vpa')->firstOrFail()->id, 'department_id' => null]);
        $this->userIds = [$student->id, $dean->id, $manager->id, $vpa->id];
        PersonnelAssignment::create(['department_id' => $department->id, 'role_id' => $deanRole->id,
            'user_id' => $dean->id, 'assigned_by' => $dean->id, 'active' => true, 'starts_at' => now()]);
        $facility = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Facility',
            'name' => 'Institutional race room', 'code' => 'P6C-IB-'.bin2hex(random_bytes(5)),
            'capacity' => 40, 'total_quantity' => 1, 'unavailable_quantity' => 0, 'active' => true]);
        $this->resourceId = $facility->id;
        $draft = SpaceRequest::create(['public_reference' => 'P6C-IB-'.bin2hex(random_bytes(6)),
            'type' => 'Facility', 'requester_id' => $student->id, 'department_id' => $department->id,
            'facility_resource_id' => $facility->id, 'classification' => 'NonAcademic',
            'title' => 'Competing facility', 'purpose' => 'Isolated concurrency test',
            'starts_at' => '2038-06-01 09:00:00', 'ends_at' => '2038-06-01 11:00:00',
            'applied_on' => now()->toDateString(), 'status' => 'Draft',
            'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student',
            'department_snapshot' => $department->name]);
        $this->requestIds[] = $draft->id;
        $content = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF\n";
        $path = 'request-documents/'.$draft->id.'/'.\Illuminate\Support\Str::uuid().'.pdf';
        Storage::disk('local')->put($path, $content);
        $doc = $draft->documents()->create(['kind' => 'loi', 'title' => 'Letter of Intent']);
        $version = $doc->versions()->create(['version_number' => 1, 'storage_path' => $path,
            'content_sha256' => hash('sha256', $content), 'created_by' => $student->id, 'created_at' => now()]);
        $version->attachments()->create(['uploaded_by' => $student->id, 'disk' => 'local', 'path' => $path,
            'original_name' => 'intent.pdf', 'detected_mime' => 'application/pdf',
            'byte_size' => strlen($content), 'sha256' => hash('sha256', $content), 'created_at' => now()]);
        $doc->update(['current_version_id' => $version->id]);
        $barrier = storage_path('framework/testing/p6c-'.bin2hex(random_bytes(6)));
        mkdir($barrier, 0777, true);
        $booking = $this->input($manager->id, $draft->id, $facility->id, $barrier, 'booking');
        $booking['operation'] = 'booking';
        $booking['booking'] = ['resource_id' => $facility->id, 'kind' => 'Institutional Priority',
            'starts_at' => '2038-06-01 09:00:00', 'ends_at' => '2038-06-01 11:00:00',
            'title' => 'Institutional booking', 'reason' => 'Isolated concurrency test'];
        $booking['release'] = $barrier.'/release';
        $submission = $this->input($student->id, $draft->id, $facility->id, $barrier, 'submission');
        try {
            $workerA = $this->startWorker($booking);
            $this->waitFor($booking['locked']);
            $workerB = $this->startWorker($submission);
            $this->waitFor($submission['attempt']);
            file_put_contents($booking['release'], 'release');
            $results = [$this->finishWorker($workerA), $this->finishWorker($workerB)];
        } finally {
            if (! file_exists($booking['release'])) file_put_contents($booking['release'], 'release');
            foreach (glob($barrier.'/*') ?: [] as $file) @unlink($file);
            @rmdir($barrier);
        }
        $this->assertSame(['BOOKED', 'facility_resource_id'], array_column($results, 'code'), json_encode($results));
        $this->assertSame('Draft', $draft->fresh()->status);
        $this->assertSame(1, DB::table('schedule_blocks')->where('resource_id', $facility->id)->count());
        $this->assertSame(0, DB::table('request_events')->where('request_id', $draft->id)->where('event_type', 'request.submitted')->count());
        $this->assertSame(0, DB::table('idempotency_keys')->where('request_id', $draft->id)->count());
        $this->actingAs($manager)->post(route('schedule.blocks.store'), [
            'resource_id' => $facility->id, 'kind' => 'Institutional Priority',
            'starts_at' => '2038-06-01 11:00:00', 'ends_at' => '2038-06-01 12:00:00',
            'title' => 'Adjacent booking', 'reason' => 'No overlap',
        ])->assertRedirect();
        $this->assertSame(2, DB::table('schedule_blocks')->where('resource_id', $facility->id)->count());
    }

    public function test_submission_serializes_with_delete_edit_and_identical_retry(): void
    {
        $department = Department::firstOrFail();
        $office = Office::where('active', true)->firstOrFail();
        $student = User::factory()->create(['role_id' => Role::where('code', 'student')->firstOrFail()->id,
            'department_id' => $department->id]);
        $manager = User::factory()->create(['role_id' => $office->manager_role_id, 'office_id' => $office->id,
            'department_id' => null]);
        $this->userIds = [$student->id, $manager->id];
        $resource = Resource::forceCreate(['office_id' => $office->id, 'kind' => 'Equipment',
            'name' => 'P6C same draft test', 'code' => 'P6C-SAME-'.bin2hex(random_bytes(5)),
            'total_quantity' => 5, 'unavailable_quantity' => 0, 'active' => true]);
        $this->resourceId = $resource->id;
        foreach (['delete', 'edit', 'submit'] as $operation) {
            $draft = SpaceRequest::create(['public_reference' => 'P6C-S-'.bin2hex(random_bytes(6)),
                'type' => 'Equipment', 'requester_id' => $student->id, 'department_id' => $department->id,
                'title' => 'Original title', 'purpose' => 'Concurrency test',
                'starts_at' => '2038-05-01 09:00:00', 'ends_at' => '2038-05-01 11:00:00',
                'applied_on' => now()->toDateString(), 'status' => 'Draft',
                'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'student',
                'department_snapshot' => $department->name]);
            $draft->items()->create(['resource_id' => $resource->id, 'requested_quantity' => 1]);
            $this->requestIds[] = $draft->id;
            $barrier = storage_path('framework/testing/p6c-'.bin2hex(random_bytes(6)));
            mkdir($barrier, 0777, true);
            $first = $this->input($student->id, $draft->id, $resource->id, $barrier, 'first');
            $first['release'] = $barrier.'/release';
            $second = $this->input($student->id, $draft->id, $resource->id, $barrier, 'second');
            $second['operation'] = $operation;
            if ($operation === 'submit') {
                $second['key'] = $first['key'];
                $second['fingerprint'] = $first['fingerprint'];
            }
            try {
                $workerA = $this->startWorker($first);
                $this->waitFor($first['locked']);
                $workerB = $this->startWorker($second);
                $this->waitFor($second['attempt']);
                file_put_contents($first['release'], 'release');
                $results = [$this->finishWorker($workerA), $this->finishWorker($workerB)];
            } finally {
                if (! file_exists($first['release'])) file_put_contents($first['release'], 'release');
                foreach (glob($barrier.'/*') ?: [] as $file) @unlink($file);
                @rmdir($barrier);
            }
            $this->assertTrue($results[0]['ok'], json_encode($results));
            $this->assertSame($operation === 'submit', $results[1]['ok'], json_encode($results));
            $this->assertSame('Pending Approval', $draft->fresh()->status);
            $this->assertSame('Original title', $draft->fresh()->title);
            $this->assertSame(1, DB::table('request_events')->where('request_id', $draft->id)->where('event_type', 'request.submitted')->count());
            $this->assertSame(1, DB::table('idempotency_keys')->where('request_id', $draft->id)->count());
        }
    }

    private function input(int $actorId, int $requestId, int $resourceId, string $barrier, string $label): array
    {
        return ['actor_id' => $actorId, 'request_id' => $requestId, 'resource_ids' => [$resourceId],
            'key' => 'p6c-'.$requestId.'-'.bin2hex(random_bytes(6)), 'fingerprint' => hash('sha256', $label.$requestId),
            'attempt' => $barrier.'/'.$label.'.attempt', 'locked' => $barrier.'/'.$label.'.locked',
            'test_storage_root' => $this->testStorageRoot];
    }

    private function startWorker(array $input): array
    {
        $payload = base64_encode(json_encode($input, JSON_THROW_ON_ERROR));
        $command = '"'.PHP_BINARY.'" "'.base_path('tests/Support/phase6c_submission_worker.php').'" "'.$payload.'"';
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
        $this->assertSame('', trim($stderr));
        $this->assertSame(0, $exit);
        $result = json_decode(trim($stdout), true);
        $this->assertIsArray($result, $stdout);
        return $result;
    }

    private function waitFor(string $path): void
    {
        $deadline = microtime(true) + 15;
        while (! file_exists($path) && microtime(true) < $deadline) usleep(20000);
        $this->assertFileExists($path);
    }
}
