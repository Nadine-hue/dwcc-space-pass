<?php

namespace Tests\Feature;

use App\Models\SignatureVersion;
use App\Models\Request as SpaceRequest;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Services\RequestApprovalService;
use App\Services\SignatureImageService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SignatureImageTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_upload_and_replacement_preserve_historical_image_and_version(): void
    {
        $user = $this->signer();
        $this->actingAs($user)->post(route('account.signature.store'), $this->payload())
            ->assertRedirect(route('account.signature'));
        $first = SignatureVersion::query()->where('user_id', $user->id)->firstOrFail();
        $firstPath = $first->attachment->path;
        $this->assertSame(1, $first->version_number);
        $this->assertTrue($first->active);
        $this->get(route('account.signature.image', $first))->assertOk()->assertHeader('Content-Type', 'image/png');

        $this->post(route('account.signature.store'), $this->payload())->assertRedirect(route('account.signature'));
        $versions = SignatureVersion::query()->where('user_id', $user->id)->orderBy('version_number')->get();
        $this->assertCount(2, $versions);
        $this->assertFalse($versions[0]->active);
        $this->assertNotNull($versions[0]->superseded_at);
        $this->assertTrue($versions[1]->active);
        $this->assertSame(2, $versions[1]->version_number);
        Storage::disk('local')->assertExists($firstPath);
        $this->get(route('account.signature.image', $first))->assertOk();
        $this->assertSame($versions[1]->id, app(SignatureImageService::class)->current($user)->id);
    }

    public function test_upload_requires_current_password_and_explicit_consent(): void
    {
        $user = $this->signer();
        $this->actingAs($user)->post(route('account.signature.store'), $this->payload(['current_password' => 'wrong']))
            ->assertSessionHasErrors('current_password');
        $this->post(route('account.signature.store'), $this->payload(['consent' => null]))
            ->assertSessionHasErrors('consent');
        $this->assertDatabaseMissing('signature_versions', ['user_id' => $user->id]);
    }

    public function test_upload_rejects_invalid_content_and_oversized_files(): void
    {
        $user = $this->signer();
        $this->actingAs($user)->post(route('account.signature.store'), $this->payload([
            'signature' => UploadedFile::fake()->createWithContent('sign.png', 'not an image'),
        ]))->assertSessionHasErrors('signature');
        $this->post(route('account.signature.store'), $this->payload([
            'signature' => UploadedFile::fake()->create('sign.png', 2049, 'image/png'),
        ]))->assertSessionHasErrors('signature');
        $this->assertDatabaseMissing('signature_versions', ['user_id' => $user->id]);
    }

    public function test_private_image_requires_authorization_and_integrity(): void
    {
        $owner = $this->signer();
        $other = User::factory()->create();
        $this->actingAs($owner)->post(route('account.signature.store'), $this->payload())->assertRedirect();
        $version = SignatureVersion::query()->where('user_id', $owner->id)->firstOrFail();
        $this->actingAs($other)->get(route('account.signature.image', $version))->assertForbidden();
        Storage::disk('local')->put($version->attachment->path, 'changed');
        $this->actingAs($owner)->get(route('account.signature.image', $version))->assertNotFound();
        $this->expectException(ValidationException::class);
        app(SignatureImageService::class)->current($owner);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'signature' => UploadedFile::fake()->image('sign.png', 320, 80),
            'current_password' => 'password',
            'consent' => '1',
        ], $overrides);
    }

    public function test_student_can_register_and_replace_only_their_own_signature_without_review_authority(): void
    {
        $student = User::factory()->create();
        $reviewer = $this->signer();
        $this->actingAs($reviewer)->post(route('account.signature.store'), $this->payload())
            ->assertRedirect(route('account.signature'));
        $reviewerVersion = SignatureVersion::query()->where('user_id', $reviewer->id)->sole();
        $reviewerPath = $reviewerVersion->attachment->path;

        $this->actingAs($student)->get(route('account.signature'))->assertOk()
            ->assertSee('No signature registered');
        $this->post(route('account.signature.store'), $this->payload())
            ->assertRedirect(route('account.signature'));
        $first = SignatureVersion::query()->where('user_id', $student->id)->sole();
        $this->assertSame(1, $first->version_number);
        $this->assertTrue($first->active);
        $this->assertSame($student->id, $first->attachment->uploaded_by);
        $this->assertSame('local', $first->attachment->disk);
        $this->assertStringStartsWith('signature-images/'.$student->id.'/', $first->attachment->path);
        Storage::disk('local')->assertExists($first->attachment->path);
        $this->assertSame($first->sha256, hash_file('sha256', Storage::disk('local')->path($first->attachment->path)));
        $this->get(route('account.signature.image', $first))->assertOk();
        $this->get(route('account.signature.image', $reviewerVersion))->assertForbidden();

        $this->post(route('account.signature.store'), $this->payload())
            ->assertRedirect(route('account.signature'));
        $versions = SignatureVersion::query()->where('user_id', $student->id)
            ->orderBy('version_number')->get();
        $this->assertCount(2, $versions);
        $this->assertFalse($versions[0]->active);
        $this->assertNotNull($versions[0]->superseded_at);
        $this->assertSame(2, $versions[1]->version_number);
        $this->assertTrue($versions[1]->active);
        Storage::disk('local')->assertExists($versions[0]->attachment->path);
        $this->assertSame(1, SignatureVersion::query()->where('user_id', $reviewer->id)->count());
        $this->assertSame($reviewerPath, $reviewerVersion->fresh()->attachment->path);
        $this->assertTrue($reviewerVersion->fresh()->active);

        $request = SpaceRequest::create([
            'public_reference' => 'SIGNATURE-AUTH-'.$student->id, 'type' => 'Equipment',
            'requester_id' => $student->id, 'department_id' => Department::firstOrFail()->id,
            'title' => 'Signature permission check', 'purpose' => 'Approval authority remains separate',
            'applied_on' => now()->toDateString(), 'status' => 'Pending Approval',
            'requester_name_snapshot' => $student->name, 'requester_role_snapshot' => 'Student',
            'department_snapshot' => Department::firstOrFail()->name,
            'starts_at' => now()->addDays(6), 'ends_at' => now()->addDays(6)->addHours(1),
            'optimistic_version' => 0, 'revision_number' => 1, 'workflow_round' => 1,
        ]);
        $this->assertFalse(app(RequestApprovalService::class)->canAct($student, $request));
        $this->post(route('approvals.approve', $request), [
            'optimistic_version' => 0, 'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
            'password' => 'password', 'consent' => '1', 'document_version_ids' => [1],
        ])->assertForbidden();
        $this->post(route('approvals.reject', $request), [
            'optimistic_version' => 0, 'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
            'password' => 'password', 'reason' => 'Student cannot review this request.',
        ])->assertForbidden();
        $this->assertSame(0, $request->approvalActions()->count());
    }

    public function test_student_invalid_upload_is_rejected_and_administrator_cannot_enroll(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->post(route('account.signature.store'), $this->payload([
            'signature' => UploadedFile::fake()->createWithContent('sign.png', 'not an image'),
        ]))->assertSessionHasErrors('signature');
        $this->assertDatabaseMissing('signature_versions', ['user_id' => $student->id]);

        $administrator = User::factory()->create([
            'role_id' => Role::query()->where('code', 'system_administrator')->value('id'),
        ]);
        $this->actingAs($administrator)->get(route('account.signature'))->assertForbidden();
        $this->post(route('account.signature.store'), $this->payload())->assertForbidden();
        $this->assertDatabaseMissing('signature_versions', ['user_id' => $administrator->id]);
    }

    public function test_profile_and_signature_are_separate_pages_with_registration_state(): void
    {
        $signer = $this->signer();
        $this->actingAs($signer)->get(route('account.profile'))->assertOk()
            ->assertSee('Email verification')->assertSee('Account security')
            ->assertDontSee('data-signature-dialog');
        $this->get(route('account.signature'))->assertOk()
            ->assertSee('No signature registered')->assertSee('Upload Signature')
            ->assertSee('data-signature-dialog');
        $this->post(route('account.signature.store'), $this->payload())->assertRedirect(route('account.signature'));
        $this->get(route('account.signature'))->assertOk()
            ->assertSee('Registered')->assertSee('Version 1')->assertSee('Replace Signature')
            ->assertSee('Signature version history');
    }

    public function test_signature_validation_errors_are_displayed_on_dedicated_page(): void
    {
        $this->actingAs($this->signer())->from(route('account.signature'))->followingRedirects()
            ->post(route('account.signature.store'), $this->payload(['current_password' => 'wrong']))
            ->assertOk()
            ->assertSee('Signature could not be saved.')
            ->assertSee('data-reopen-on-error');
    }

    private function signer(): User
    {
        return User::factory()->create(['role_id' => Role::query()->where('code', 'dean')->value('id')]);
    }
}
