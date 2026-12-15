<?php

namespace Tests\Feature;

use App\Models\ApprovalAction;
use App\Models\ApprovalActionDocument;
use App\Models\DocumentVersion;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class RequestFormDocumentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_requester_can_print_current_and_historical_versions_with_only_bound_evidence(): void
    {
        $requester = User::factory()->create();
        $request = $this->requestFor($requester);
        $document = RequestDocument::create(['request_id' => $request->id, 'kind' => 'main', 'title' => 'Submitted request']);
        $first = $this->version($document, $requester, 1, ['reference' => $request->public_reference,
            'type' => 'Equipment', 'title' => 'Original title', 'purpose' => 'Original purpose', 'items' => []]);
        $second = $this->version($document, $requester, 2, ['reference' => $request->public_reference,
            'type' => 'Equipment', 'title' => 'Revised title', 'purpose' => 'Revised purpose', 'items' => []]);
        $document->update(['current_version_id' => $second->id]);
        $action = ApprovalAction::create(['request_id' => $request->id, 'actor_id' => $requester->id,
            'action_type' => 'approve', 'stage_key' => 'dean', 'workflow_round' => 1, 'revision_number' => 1,
            'consent_text_version' => 'test', 'consent_snapshot' => 'I consent to approve this version.',
            'reauthenticated_at' => now(), 'confirmed_at' => now(), 'request_lock_version' => 1,
            'outcome' => 'success']);
        ApprovalActionDocument::create(['approval_action_id' => $action->id, 'document_version_id' => $first->id,
            'signer_user_id' => $requester->id, 'document_sha256' => $first->content_sha256,
            'signer_name_snapshot' => 'Recorded reviewer', 'signer_role_snapshot' => 'Dean', 'signed_at' => now()]);

        $this->actingAs($requester)->get(route('requests.forms.show', [$request, $document, $first]))
            ->assertOk()->assertSee('Original title')->assertSee('Historical version')
            ->assertSee('Recorded reviewer')->assertSee('Print Request Form')
            ->assertSee('Superseded version')->assertSee('Approval actions are recorded for this version')
            ->assertDontSee('Request fully approved')
            ->assertSee('Signature attachment status not recorded.')
            ->assertDontSee('SHA-256')->assertDontSee($first->content_sha256);
        $this->actingAs($requester)->get(route('requests.forms.show', [$request, $document, $second]))
            ->assertOk()->assertSee('Revised title')->assertDontSee('Original title')
            ->assertDontSee('Recorded reviewer')->assertSee('No electronic approval evidence is attached')
            ->assertSee('Version: 2')->assertDontSee('Version #'.$second->id);
    }

    public function test_document_version_access_requires_request_visibility_and_matching_parent_document(): void
    {
        $requester = User::factory()->create();
        $other = User::factory()->create();
        $request = $this->requestFor($requester);
        $otherRequest = $this->requestFor($other);
        $document = RequestDocument::create(['request_id' => $request->id, 'kind' => 'main', 'title' => 'Submitted request']);
        $version = $this->version($document, $requester, 1, ['type' => 'Equipment', 'items' => []]);
        $document->update(['current_version_id' => $version->id]);
        $otherDocument = RequestDocument::create(['request_id' => $otherRequest->id, 'kind' => 'main', 'title' => 'Other request']);

        $this->get(route('requests.forms.show', [$request, $document, $version]))->assertRedirect(route('login'));
        $this->actingAs($other)->get(route('requests.forms.show', [$request, $document, $version]))->assertForbidden();
        $this->actingAs($requester)->get(route('requests.forms.show', [$request, $otherDocument, $version]))->assertNotFound();
    }

    public function test_tampered_document_snapshot_is_not_rendered(): void
    {
        $requester = User::factory()->create();
        $request = $this->requestFor($requester);
        $document = RequestDocument::create(['request_id' => $request->id, 'kind' => 'main', 'title' => 'Request']);
        $version = $this->version($document, $requester, 1, ['title' => 'Original']);
        $document->update(['current_version_id' => $version->id]);
        $version->update(['content_snapshot' => array_replace($version->content_snapshot, ['title' => 'Changed'])]);
        $this->actingAs($requester)->get(route('requests.forms.show', [$request, $document, $version]))->assertNotFound();
    }

    public function test_cancelled_and_revoked_requests_retain_historical_approval_evidence(): void
    {
        $requester = User::factory()->create();
        $request = $this->requestFor($requester);
        $document = RequestDocument::create(['request_id' => $request->id, 'kind' => 'main', 'title' => 'Request']);
        $version = $this->version($document, $requester, 1, ['title' => 'Historical request']);
        $document->update(['current_version_id' => $version->id]);
        $action = ApprovalAction::create(['request_id' => $request->id, 'actor_id' => $requester->id,
            'action_type' => 'approve', 'stage_key' => 'dean', 'workflow_round' => 1, 'revision_number' => 1,
            'consent_text_version' => 'test', 'consent_snapshot' => 'I consent to approve this version.',
            'reauthenticated_at' => now(), 'confirmed_at' => now(), 'request_lock_version' => 1,
            'outcome' => 'success']);
        ApprovalActionDocument::create(['approval_action_id' => $action->id, 'document_version_id' => $version->id,
            'signer_user_id' => $requester->id, 'document_sha256' => $version->content_sha256,
            'signer_name_snapshot' => 'Historical reviewer', 'signer_role_snapshot' => 'Dean', 'signed_at' => now()]);

        foreach (['Cancelled', 'Revoked'] as $status) {
            $request->update(['status' => $status]);
            $this->actingAs($requester)->get(route('requests.forms.show', [$request, $document, $version]))
                ->assertOk()->assertSee('Current request status')->assertSee($status)
                ->assertSee('Historical reviewer');
        }
    }

    public function test_facility_form_uses_current_catalog_labels_without_exposing_resource_ids(): void
    {
        $requester = User::factory()->create();
        $request = $this->requestFor($requester);
        $request->update(['type' => 'Facility', 'classification' => 'Academic']);
        $office = Office::query()->where('code', 'COMLAB')->firstOrFail();
        $resourceId = DB::table('resources')->insertGetId([
            'office_id' => $office->id, 'kind' => 'Facility', 'name' => 'Test Computer Laboratory',
            'code' => 'TEST-FORM-FAC-'.Str::upper(Str::random(8)), 'active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $document = RequestDocument::create(['request_id' => $request->id, 'kind' => 'main', 'title' => 'Submitted request']);
        $version = $this->version($document, $requester, 1, [
            'reference' => $request->public_reference, 'type' => 'Facility', 'title' => 'Campus meeting',
            'classification' => 'Academic', 'facility_resource_id' => $resourceId,
        ]);
        $document->update(['current_version_id' => $version->id]);

        $this->actingAs($requester)->get(route('requests.forms.show', [$request, $document, $version]))
            ->assertOk()->assertSee('Divine Word College of Calapan')
            ->assertSee('I. Requester Information')->assertSee('II. Request Information')
            ->assertSee('Start Date and Time')->assertSee('End Date and Time')
            ->assertSee('Test Computer Laboratory')->assertSee('Current Responsible Office')
            ->assertSee('COMLAB')->assertSee('Version: 1')
            ->assertDontSee('Resource #')->assertDontSee('SHA-256');
    }

    public function test_equipment_form_keeps_snapshot_quantities_and_labels_current_catalog_names(): void
    {
        $requester = User::factory()->create();
        $request = $this->requestFor($requester);
        $office = Office::query()->where('code', 'ISSO')->firstOrFail();
        $resourceId = DB::table('resources')->insertGetId([
            'office_id' => $office->id, 'kind' => 'Equipment', 'name' => 'Test Projector',
            'code' => 'TEST-FORM-EQ-'.Str::upper(Str::random(8)), 'active' => true,
            'total_quantity' => 4, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $document = RequestDocument::create(['request_id' => $request->id, 'kind' => 'main', 'title' => 'Submitted request']);
        $version = $this->version($document, $requester, 1, [
            'reference' => $request->public_reference, 'type' => 'Equipment',
            'items' => [['resource_id' => $resourceId, 'quantity' => 2]],
        ]);
        $document->update(['current_version_id' => $version->id]);

        $this->actingAs($requester)->get(route('requests.forms.show', [$request, $document, $version]))
            ->assertOk()->assertSee('Pickup Date and Time')->assertSee('Return Date and Time')
            ->assertSee('III. Equipment Information')->assertSee('Test Projector')
            ->assertSee('Requested Quantity')->assertSee('Current Responsible Office')
            ->assertDontSee('Resource #')->assertDontSee('Current catalog name');
    }

    private function requestFor(User $requester): SpaceRequest
    {
        return SpaceRequest::create(['public_reference' => 'DOC-'.Str::upper(Str::random(12)),
            'type' => 'Equipment', 'requester_id' => $requester->id,
            'department_id' => $requester->department_id, 'title' => 'Request', 'purpose' => 'Purpose',
            'applied_on' => today(), 'status' => 'Approved', 'requester_name_snapshot' => $requester->name,
            'requester_role_snapshot' => 'student', 'department_snapshot' => 'Test department']);
    }

    private function version(RequestDocument $document, User $creator, int $number, array $snapshot): DocumentVersion
    {
        $snapshot = array_replace(['reference' => 'DOC-TEST', 'type' => 'Equipment',
            'requester_id' => $creator->id, 'department_id' => $creator->department_id,
            'title' => null, 'classification' => null, 'purpose' => null,
            'location' => null, 'facility_resource_id' => null, 'starts_at' => null,
            'ends_at' => null, 'items' => []], $snapshot);
        return DocumentVersion::create(['document_id' => $document->id, 'version_number' => $number,
            'content_snapshot' => $snapshot,
            'content_sha256' => hash('sha256', json_encode($snapshot, JSON_THROW_ON_ERROR)),
            'created_by' => $creator->id, 'created_at' => now()]);
    }
}
