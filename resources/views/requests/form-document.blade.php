<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $document->kind === 'linked_equipment' ? 'Linked Equipment Request Form' : ($snapshot['type'] ?? $request->type).' Request Form' }} · {{ $request->public_reference }} · Version {{ $version->version_number }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/dwcc-seal.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="sp-form-document-page">
    <div class="sp-form-document-actions">
        <span class="sp-form-document-print-help">Choose Save as PDF in the browser print dialog to keep a copy.</span>
        <a class="sp-button sp-button-secondary" href="{{ route('requests.show', ['request' => $request] + ($navigationContext ? ['from' => $navigationContext] : [])) }}">Back to Request</a>
        <button class="sp-button sp-button-primary" type="button" onclick="window.print()">Print Request Form</button>
    </div>
    <main class="sp-form-document">
        @php
            $linked = $document->kind === 'linked_equipment';
            $formType = $linked ? 'Equipment' : ($snapshot['type'] ?? $request->type);
            $historical = (int) $document->current_version_id !== (int) $version->id;
            $recordedActions = $evidence->pluck('action')->filter();
            $documentState = $historical ? 'Superseded version' : 'Current version';
            $decisionState = $recordedActions->contains(fn ($action) => $action->action_type === 'reject') ? 'A rejection is recorded for this version'
                : ($recordedActions->contains(fn ($action) => $action->action_type === 'revise') ? 'A revision decision is recorded for this version'
                : ($recordedActions->isNotEmpty() ? 'Approval actions are recorded for this version' : 'No approval action is recorded for this version'));
            $startsAt = filled($snapshot['starts_at'] ?? null) ? \Illuminate\Support\Carbon::parse($snapshot['starts_at'])->timezone(config('app.timezone'))->format('M j, Y g:i A') : 'Not recorded';
            $endsAt = filled($snapshot['ends_at'] ?? null) ? \Illuminate\Support\Carbon::parse($snapshot['ends_at'])->timezone(config('app.timezone'))->format('M j, Y g:i A') : 'Not recorded';
            $facilityIds = collect($snapshot['facility_resource_ids'] ?? [])
                ->push($snapshot['facility_resource_id'] ?? null)->filter()->unique()->values();
        @endphp
        <header class="sp-form-document-header">
            <img class="sp-form-document-logo" src="{{ asset('assets/dwcc-seal.png') }}" alt="Divine Word College of Calapan seal">
            <div class="sp-form-document-brand"><strong>Divine Word College of Calapan</strong><span>DWCC Space Pass</span></div>
            <h1>{{ $linked ? 'Linked Equipment Request Form' : $formType.' Request Form' }}</h1>
            <p>Request {{ $snapshot['reference'] ?? $snapshot['parent_reference'] ?? $request->public_reference }} · Document version {{ $version->version_number }}</p>
            @if($historical)
                <strong class="sp-form-document-history">Historical version — superseded {{ $version->superseded_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'at an unrecorded time' }}</strong>
            @endif
        </header>
        <dl class="sp-form-document-status">
            <div><dt>Current request status</dt><dd><x-status-badge>{{ $request->status }}</x-status-badge></dd></div>
            <div><dt>Displayed document status</dt><dd>{{ $documentState }} · {{ $decisionState }}</dd></div>
        </dl>
        <section aria-labelledby="form-requester-title">
            <h2 id="form-requester-title">I. Requester Information</h2>
            <dl class="sp-form-document-details">
                <div><dt>Requester</dt><dd>{{ $request->requester_name_snapshot ?: 'Not recorded' }}</dd></div>
                <div><dt>School</dt><dd>{{ $request->department_snapshot ?: 'Not recorded' }}</dd></div>
            </dl>
        </section>
        <section aria-labelledby="form-details-title">
            <h2 id="form-details-title">II. Request Information</h2>
            <dl class="sp-form-document-details">
                <div><dt>Activity / request title</dt><dd>{{ $snapshot['title'] ?? ($linked ? 'Linked to '.$request->public_reference : 'Not recorded') }}</dd></div>
                @unless($linked)<div><dt>Classification</dt><dd>{{ ($snapshot['classification'] ?? null) === 'NonAcademic' ? 'Non-Academic' : ($snapshot['classification'] ?? 'Not applicable') }}</dd></div>@endunless
                <div><dt>Purpose</dt><dd>{{ $snapshot['purpose'] ?? ($linked ? 'See parent facility request' : 'Not recorded') }}</dd></div>
                <div><dt>Reservation Start Date and Time</dt><dd>{{ $startsAt }}</dd></div>
                <div><dt>{{ $formType === 'Facility' ? 'End Date and Time' : 'Return Date and Time' }}</dt><dd>{{ $endsAt }}</dd></div>
                @if($formType === 'Facility')
                    <div><dt>Requested Facilities</dt><dd>
                        @forelse($facilityIds as $facilityId)
                            <span>{{ $resources->get((int) $facilityId)?->name ?? 'Name unavailable in current catalog' }}</span>
                        @empty
                            <span>Not recorded</span>
                        @endforelse
                    </dd></div>
                    <div><dt>Current Responsible Offices</dt><dd>
                        @forelse($facilityIds as $facilityId)
                            <span>{{ $resources->get((int) $facilityId)?->office?->name ?? 'Unavailable in current catalog' }}</span>
                        @empty
                            <span>Not recorded</span>
                        @endforelse
                    </dd></div>
                @else
                    <div><dt>Location</dt><dd>{{ $snapshot['location'] ?? ($linked ? 'See parent facility request' : 'Not specified') }}</dd></div>
                @endif
                @if($linked)
                    <div><dt>Parent facility request</dt><dd>{{ $snapshot['parent_reference'] ?? $request->public_reference }}</dd></div>
                @endif
            </dl>
            @if($formType === 'Facility')
                <p class="sp-form-document-note">Facility name and responsible office reflect the current catalog.</p>
            @endif
        </section>
        @if($formType === 'Equipment')
            <section aria-labelledby="form-items-title">
                <h2 id="form-items-title">III. Equipment Information</h2>
                <p class="sp-form-document-note">Items and quantities shown are from this document version. Names and offices reflect the current catalog; later item decisions are shown in request history.</p>
                <table class="sp-form-document-table"><thead><tr><th scope="col">Equipment</th><th scope="col">Requested Quantity</th><th scope="col">Current Responsible Office</th></tr></thead><tbody>
                    @if(count($snapshot['items'] ?? []))
                        @foreach(($snapshot['items'] ?? []) as $item)
                            @php
                                $resourceId = (int) ($item['resource_id'] ?? 0);
                            @endphp
                            <tr><td>{{ $resources->get($resourceId)?->name ?? 'Name unavailable in current catalog' }}</td><td>{{ $item['quantity'] ?? 'Not recorded' }}</td><td>{{ $resources->get($resourceId)?->office?->name ?? 'Unavailable in current catalog' }}</td></tr>
                        @endforeach
                    @else
                        <tr><td colspan="3">No equipment was included in this document version.</td></tr>
                    @endif
                </tbody></table>
            </section>
        @endif
        <section aria-labelledby="form-supporting-title">
            <h2 id="form-supporting-title">{{ $formType === 'Equipment' ? 'IV.' : 'III.' }} Supporting Documents</h2>
            @if($linked)
                <p>The Letter of Intent is shared with the parent Facility request.</p>
            @endif
            @forelse($supportingDocuments as $supporting)
                <p><strong>{{ $supporting->title }}</strong> · Current uploaded version {{ $supporting->currentVersion?->version_number ?? 'unavailable' }}
                    @if($supporting->currentVersion)
                        <a class="sp-form-document-file-link" href="{{ route('requests.documents.view', ['request' => $request, 'document' => $supporting]) }}" target="_blank" rel="noopener">View current file</a>
                    @endif
                </p>
            @empty
                <p>No supporting document is recorded for this request.</p>
            @endforelse
            @if($supportingDocuments->isNotEmpty())
                <p class="sp-form-document-note">These are the current uploaded files, not necessarily the versions reviewed for this displayed form version.</p>
            @endif
        </section>
        <section aria-labelledby="form-route-title">
            <h2 id="form-route-title">{{ $formType === 'Equipment' ? 'V.' : 'IV.' }} Current Approval Process</h2>
            <p class="sp-form-document-note">This is the current request workflow, not the approval history of the displayed document version.</p>
            <ol class="sp-form-document-route">
                @if(count($route))
                    @foreach($route as $stage)
                        @php
                            $reviewerNames = collect($stage['reviewers'] ?? [])->pluck('role')->map(fn ($role) => match ($role) {
                                'vpa' => 'VPA', 'comlab' => 'COMLAB', 'isso' => 'ISSO',
                                'gs_supervisor' => 'GS Supervisor', 'isso_lights_sounds' => 'Technical Support',
                                default => str($role)->replace('_', ' ')->title()->toString(),
                            })->unique()->values();
                        @endphp
                        <li>{{ $reviewerNames->join(($stage['mode'] ?? '') === 'alternative' ? ' or ' : ' and ') }}
                            @if(($stage['mode'] ?? '') === 'parallel')
                                <span class="sp-form-document-note">(independent reviews)</span>
                            @endif
                        </li>
                    @endforeach
                @else
                    <li>No active approval route is recorded.</li>
                @endif
            </ol>
        </section>
        <section aria-labelledby="form-evidence-title">
            <h2 id="form-evidence-title">{{ $formType === 'Equipment' ? 'VI.' : 'V.' }} Approval Record for This Document Version</h2>
            <p>Entries show the approval evidence recorded for this document version. Historical records may have incomplete evidence. This is not a handwritten signature or a certificate-based digital signature.</p>
            @if($evidence->isNotEmpty())
                @foreach($evidence as $record)
                @php
                    $signerRole = match ($record->signer_role_snapshot) {
                        'vpa' => 'VPA',
                        'comlab' => 'COMLAB',
                        'isso' => 'ISSO',
                        'gs_supervisor' => 'GS Supervisor',
                        'isso_lights_sounds' => 'Technical Support',
                        default => str($record->signer_role_snapshot ?: 'Role unavailable')->replace('_', ' ')->title()->toString(),
                    };
                @endphp
                <div class="sp-form-document-signature">
                    <strong>{{ $record->signer_name_snapshot ?: 'Name unavailable' }} · {{ $signerRole }}</strong>
                    <span>{{ match ($record->action?->action_type) { 'approve' => 'Approved', 'reject' => 'Rejected', 'revise' => 'Returned for Revision', 'self_endorse' => 'Self-endorsed', 'item_review' => 'Items Reviewed', default => 'Decision unavailable' } }} · Approval Round {{ $record->action?->workflow_round ?? 'unavailable' }}</span>
                    <time datetime="{{ $record->signed_at?->toIso8601String() }}">{{ $record->signed_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Time unavailable' }}</time>
                    @if($record->action && \App\Support\ApprovalHistoryPresentation::identityConfirmed($record->action))
                        <p>Identity confirmed · Password verified · {{ $record->action->reauthenticated_at->timezone(config('app.timezone'))->format('F j, Y · g:i A') }}</p>
                    @else
                        <p>Identity confirmation not recorded.</p>
                    @endif
                    @if($record->action)
                        <p><strong>{{ in_array($record->action->action_type, ['reject', 'revise'], true) ? 'Recorded reason' : 'Recorded consent' }}:</strong> {{ \App\Support\ApprovalHistoryPresentation::consent($record->action)['statement'] ?? 'Statement not recorded.' }}</p>
                    @endif
                    @if($record->signatureVersion)
                        <img class="sp-form-document-signature-image" src="{{ route('account.signature.image', $record->signatureVersion) }}" alt="Stored signature image for {{ $record->signer_name_snapshot }}">
                    @elseif(in_array($record->action?->action_type, ['approve', 'endorse', 'self_endorse'], true))
                        <p class="sp-form-document-digital-stamp">DIGITALLY APPROVED BY {{ $record->signer_name_snapshot ?: 'Name unavailable' }} — {{ $signerRole }} — {{ $record->signed_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Time unavailable' }}</p>
                    @endif
                    <p>{{ $record->action ? \App\Support\ApprovalHistoryPresentation::signatureStatus($record, $record->action) : 'Signature attachment status not recorded.' }}</p>
                </div>
                @endforeach
            @else
                <p>No electronic approval evidence is attached to this document version.</p>
            @endif
        </section>
        <footer class="sp-form-document-footer">
            <h2>Copy Distribution Guide</h2>
            <ol>
                <li>Copy 1: VPAA Office</li>
                <li>Copy 2: Security / Guard on Duty</li>
                <li>Copy 3 (Original): Requestor's Copy</li>
                <li>Copy 4: In-Charge Facility / Equipment Handler (Lab Coordinator for ComLab / 3rd Floor Hallway, GS / Property, or ISSO)</li>
            </ol>
            <p>Document Reference: #{{ $document->id }} · Version: {{ $version->version_number }} · Created: {{ $version->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Time unavailable' }}</p>
            <p>This copy reflects the stored document version and its associated approval evidence available at print time. Institutional signature acceptance remains subject to policy confirmation.</p>
        </footer>
    </main>
</body>
</html>
