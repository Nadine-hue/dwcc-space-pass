<?php

namespace App\Support;

use App\Models\ApprovalAction;
use App\Models\ApprovalActionDocument;
use App\Models\DocumentVersion;

/** Formats stored approval evidence without changing or reconstructing it. */
final class ApprovalHistoryPresentation
{
    public static function consent(ApprovalAction $action): array
    {
        $recorded = trim((string) $action->consent_snapshot);
        $scope = [];
        $marker = 'Linked equipment scope:';
        $position = strpos($recorded, $marker);
        if ($position !== false) {
            $encoded = rtrim(trim(substr($recorded, $position + strlen($marker))), '.');
            $recorded = trim(substr($recorded, 0, $position));
            $decoded = json_decode($encoded, true);
            if (is_array($decoded) && array_is_list($decoded)) {
                foreach ($decoded as $item) {
                    if (! is_array($item) || ! is_numeric($item['resource_id'] ?? null)) continue;
                    $scope[] = [
                        'resource_id' => (int) $item['resource_id'],
                        'name' => self::label($item['resource_name'] ?? null, 'Equipment name not recorded'),
                        'quantity' => is_numeric($item['quantity'] ?? null) ? (int) $item['quantity'] : null,
                        'office' => self::label($item['office_name'] ?? null, 'Office not recorded'),
                    ];
                }
            }
        }

        // Do not expose malformed or unrecognized structured evidence as a fallback.
        if (preg_match('/[\[{]\s*[\{"\[]/', $recorded)) $recorded = '';

        return ['statement' => $recorded ?: null, 'scope' => $scope];
    }

    public static function documentName(?DocumentVersion $version): string
    {
        $document = $version?->document;
        if (! $document) return 'Document type not recorded';

        return match ($document->kind) {
            'main' => match ($document->request?->type) {
                'Facility' => 'Facility Request Form',
                'Equipment' => 'Equipment Request Form',
                default => 'Request Form',
            },
            'linked_equipment' => 'Linked Equipment Request Form',
            'loi' => 'Letter of Intent',
            'floor_plan' => 'Floor Plan',
            default => self::label($document->title, 'Document type not recorded'),
        };
    }

    public static function identityConfirmed(ApprovalAction $action): bool
    {
        return $action->reauthenticated_at !== null
            && $action->outcome === 'success'
            && $action->consent_text_version === 'phase7-consent-v1';
    }

    public static function signatureStatus(ApprovalActionDocument $evidence, ApprovalAction $action): string
    {
        if ($evidence->signature_version_id !== null) {
            return $evidence->signatureVersion
                && (int) $evidence->signatureVersion->user_id === (int) $evidence->signer_user_id
                ? 'Signature image attached at the time of approval.'
                : 'Signature attachment status not recorded.';
        }

        return $action->consent_text_version === 'phase7-consent-v1'
            && in_array($action->action_type, ['approve', 'item_review', 'self_endorse'], true)
            ? 'No signature image attached at the time of approval.'
            : 'Signature attachment status not recorded.';
    }

    private static function label(mixed $value, string $fallback): string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : $fallback;
    }
}
