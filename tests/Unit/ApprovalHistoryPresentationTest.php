<?php

namespace Tests\Unit;

use App\Models\ApprovalAction;
use App\Models\ApprovalActionDocument;
use App\Models\DocumentVersion;
use App\Models\Request as SpaceRequest;
use App\Models\RequestDocument;
use App\Models\SignatureVersion;
use App\Support\ApprovalHistoryPresentation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ApprovalHistoryPresentationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_recorded_scope_is_readable_without_exposing_json_or_changing_consent(): void
    {
        $recorded = 'I approve the displayed request and document versions. Linked equipment scope: '
            .'[{"resource_id":9,"resource_name":"MonoBlock Chair","quantity":100,"office_code":"ISSO","office_name":"ISSO"}].';
        $action = new ApprovalAction(['consent_snapshot' => $recorded]);

        $result = ApprovalHistoryPresentation::consent($action);

        $this->assertSame('I approve the displayed request and document versions.', $result['statement']);
        $this->assertSame([['resource_id' => 9, 'name' => 'MonoBlock Chair', 'quantity' => 100,
            'office' => 'ISSO']], $result['scope']);
        $this->assertSame($recorded, $action->consent_snapshot);
    }

    public function test_malformed_and_missing_scope_never_become_visible_raw_json(): void
    {
        $malformed = new ApprovalAction(['consent_snapshot' => 'I approve. Linked equipment scope: [{"resource_id":9, invalid].']);
        $this->assertSame(['statement' => 'I approve.', 'scope' => []],
            ApprovalHistoryPresentation::consent($malformed));
        $legacy = new ApprovalAction(['consent_snapshot' => '[{"resource_id":9}]']);
        $this->assertSame(['statement' => null, 'scope' => []],
            ApprovalHistoryPresentation::consent($legacy));
    }

    public function test_document_names_follow_the_recorded_document_kind_and_version_relationship(): void
    {
        $main = new RequestDocument(['kind' => 'main', 'title' => 'Submitted request']);
        $main->setRelation('request', new SpaceRequest(['type' => 'Facility']));
        $linked = new RequestDocument(['kind' => 'linked_equipment', 'title' => 'Linked equipment request']);
        $loi = new RequestDocument(['kind' => 'loi', 'title' => 'Letter of Intent']);

        $this->assertSame('Facility Request Form', ApprovalHistoryPresentation::documentName(
            (new DocumentVersion(['version_number' => 2]))->setRelation('document', $main)));
        $this->assertSame('Linked Equipment Request Form', ApprovalHistoryPresentation::documentName(
            (new DocumentVersion(['version_number' => 2]))->setRelation('document', $linked)));
        $this->assertSame('Letter of Intent', ApprovalHistoryPresentation::documentName(
            (new DocumentVersion(['version_number' => 2]))->setRelation('document', $loi)));
        $this->assertSame('Document type not recorded', ApprovalHistoryPresentation::documentName(null));
    }

    public function test_identity_and_signature_labels_require_supported_evidence(): void
    {
        $action = new ApprovalAction(['action_type' => 'approve', 'outcome' => 'success',
            'consent_text_version' => 'phase7-consent-v1', 'reauthenticated_at' => \Carbon\CarbonImmutable::now()]);
        $this->assertTrue(ApprovalHistoryPresentation::identityConfirmed($action));
        $evidence = new ApprovalActionDocument(['signer_user_id' => 7]);
        $this->assertSame('No signature image attached at the time of approval.',
            ApprovalHistoryPresentation::signatureStatus($evidence, $action));

        $evidence->signature_version_id = 12;
        $evidence->setRelation('signatureVersion', new SignatureVersion(['user_id' => 7]));
        $this->assertSame('Signature image attached at the time of approval.',
            ApprovalHistoryPresentation::signatureStatus($evidence, $action));
        $evidence->setRelation('signatureVersion', null);
        $this->assertSame('Signature attachment status not recorded.',
            ApprovalHistoryPresentation::signatureStatus($evidence, $action));
        $legacy = new ApprovalAction(['action_type' => 'approve', 'outcome' => 'success']);
        $this->assertFalse(ApprovalHistoryPresentation::identityConfirmed($legacy));
        $evidence->signature_version_id = null;
        $this->assertSame('Signature attachment status not recorded.',
            ApprovalHistoryPresentation::signatureStatus($evidence, $legacy));
    }
}
