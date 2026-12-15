@php
    $stageLabels = ['department_either' => 'Adviser or Dean', 'adviser' => 'School endorsement', 'dean' => 'Dean review', 'other_equipment_owners' => 'Other equipment owners', 'equipment_owners' => 'Equipment owners', 'isso' => 'ISSO facility', 'comlab' => 'COMLAB facility', 'vpa' => 'Final VPA review'];
    $linkedChild = $request->type === 'Facility' && $request->linkedChild?->items->isNotEmpty() ? $request->linkedChild : null;
    $items = $request->type === 'Facility' ? ($linkedChild?->items ?? collect()) : $request->items;
    $currentStage = $currentStage ?? null;
    $reviewDocuments = collect([$request->documents->firstWhere('kind', 'main'), $request->documents->firstWhere('kind', 'loi'), $linkedChild?->documents?->firstWhere('kind', 'linked_equipment')])->filter();
    $stageKey = $currentStage['key'] ?? null;
    $signedVersionIds = collect($signingDocuments ?? [])->pluck('id')->map(fn ($id) => (int) $id);
    $officeReviewer = collect($currentStage['reviewers'] ?? [])->contains(fn ($reviewer) => ($reviewer['role'] ?? null) === auth()->user()?->role?->code && isset($reviewer['office_id']) && (int) $reviewer['office_id'] === (int) auth()->user()?->office_id);
    $assignedLinkedItems = $officeReviewer ? $items->filter(fn ($item) => (int) $item->resource?->office_id === (int) auth()->user()?->office_id) : collect();
    $contextParams = $navigationContext ? ['from' => $navigationContext] : [];
@endphp
@if($canAct)<section class="sp-card sp-request-card" aria-labelledby="approval-actions-heading"><div class="sp-card-heading"><div><h2 id="approval-actions-heading">Your decision</h2><p>Each action asks for your current password. Approval also requires explicit electronic consent.</p></div></div>
    <div class="sp-inline-actions"><button class="sp-button sp-button-primary" type="button" data-approval-dialog-open="approve">Approve and Sign</button><button class="sp-button sp-button-secondary" type="button" data-approval-dialog-open="reject">Reject</button><button class="sp-button sp-button-secondary" type="button" data-approval-dialog-open="revise">Return for Revision</button></div>
    @if($signatureError)<p class="sp-alert sp-alert-error" role="alert">{{ $signatureError }}</p>@endif
    @foreach(['approve' => 'Approve request', 'reject' => 'Reject request', 'revise' => 'Return for Revision'] as $action => $label)
        <dialog class="sp-confirm-dialog sp-approval-dialog" data-approval-dialog="{{ $action }}" aria-labelledby="approval-dialog-{{ $action }}"><h3 id="approval-dialog-{{ $action }}">{{ $label }}</h3><p>{{ $action === 'approve' ? 'Confirm the exact request and document versions in this current review stage.' : 'This decision will stop the current approval route and release unissued reservation holds.' }}</p>
            @if($action === 'approve')<div class="sp-approval-evidence"><strong>Recorded as {{ auth()->user()->name }} · {{ auth()->user()->role?->name }}</strong><span>Request {{ $request->public_reference }} · Revision {{ $request->revision_number }} · Workflow round {{ $request->workflow_round }} · {{ $stageLabels[$stageKey] ?? ucfirst(str_replace('_', ' ', $stageKey ?? 'current stage')) }}</span>
                @if($currentSignature)<p>Current signature image, version {{ $currentSignature->version_number }}:</p><img class="sp-form-document-signature-image" src="{{ route('account.signature.image', $currentSignature) }}" alt="Your stored signature image">@else<p>No signature image is registered. Password-confirmed consent is recorded without an image; institutional acceptance remains unresolved.</p>@endif
                <ul>@foreach($reviewDocuments as $reviewDocument)
                    @php($version = $reviewDocument->currentVersion)
                    <li><strong>{{ $reviewDocument->kind === 'main' ? 'Request form snapshot' : ($reviewDocument->kind === 'loi' ? 'Letter of Intent' : 'Linked equipment snapshot') }} · Version {{ $version?->version_number ?? 'unavailable' }}</strong><small>{{ $version && $signedVersionIds->contains((int) $version->id) ? 'Bound to this approval' : 'Available for review' }}
                    @if($reviewDocument->kind === 'loi' && $version?->attachments?->first())
                         · {{ $version->attachments->first()->original_name }}
                    @endif
                    </small>
                    @if($version && in_array($reviewDocument->kind, ['main', 'linked_equipment'], true))
                        <a href="{{ route('requests.forms.show', ['request' => $request, 'document' => $reviewDocument, 'version' => $version] + $contextParams) }}" target="_blank" rel="noopener">View this version</a>
                    @endif
                    </li>
                @endforeach</ul>
                @if($officeReviewer && collect($signingDocuments ?? [])->contains(fn ($version) => $version->document?->kind === 'linked_equipment'))
                    <p class="sp-help">The shared linked equipment snapshot also contains other offices' items. Your decision covers these assigned items:</p>
                    <ul>@foreach($assignedLinkedItems as $item)<li>{{ $item->resource?->name ?? 'Unavailable resource' }} · Quantity {{ $item->requested_quantity }}</li>@endforeach</ul>
                @endif
            </div>@endif
            <form class="sp-form" method="post" action="{{ route('approvals.'.$action, $request) }}">@csrf
                <input type="hidden" name="optimistic_version" value="{{ $request->optimistic_version }}"><input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                @if($action === 'approve')
                    @foreach(($signingDocuments ?? []) as $signedVersion)
                        <input type="hidden" name="document_version_ids[]" value="{{ $signedVersion->id }}">
                    @endforeach
                    @if($assignedLinkedItems->isNotEmpty())<fieldset><legend>Assigned equipment decisions</legend>
                        @foreach($assignedLinkedItems as $assignedItem)
                            <label>{{ $assignedItem->resource?->name }} ({{ $assignedItem->requested_quantity }})
                                <select name="item_decisions[{{ $assignedItem->id }}][decision]" required><option value="Approved">Approve</option><option value="Rejected">Reject</option></select>
                            </label>
                            <label>Reason if rejected<textarea name="item_decisions[{{ $assignedItem->id }}][reason]" rows="2"></textarea></label>
                        @endforeach
                    </fieldset>@endif
                @endif
                @if($action === 'approve')<label>Remarks (optional)<textarea name="remarks" rows="3">{{ old('remarks') }}</textarea></label><label class="sp-check-field"><input type="checkbox" name="consent" value="1" required> I have reviewed this request and its documents and consent to record my electronic approval.</label>
                @else<label>Reason <span class="sp-required">At least 8 characters</span><textarea name="reason" rows="3" minlength="8" required>{{ old('reason') }}</textarea></label>@endif
                <label>Current password<input type="password" name="password" autocomplete="current-password" required></label>
                <div class="sp-inline-actions"><button class="sp-button {{ $action === 'approve' ? 'sp-button-primary' : 'sp-button-danger' }}" type="submit">Confirm {{ strtolower($label) }}</button><button class="sp-button sp-button-secondary" type="button" data-approval-dialog-close>Cancel</button></div>
            </form>
        </dialog>
    @endforeach
</section>@endif
