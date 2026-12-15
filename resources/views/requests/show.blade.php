@php
    $historicalChild = $request->type === 'Facility' ? $request->linkedChild : null;
    $linkedChild = $historicalChild?->items->isNotEmpty() ? $historicalChild : null;
    $displayClassification = \App\Support\RequestDisplayClassification::label($request);
    $items = $linkedChild?->items ?? $request->items;
    $selectedFacilities = $request->type === 'Facility' ? $request->selectedFacilities() : collect();
    $route = $workflowRoute ?? [];
    $roundApprovals = $request->approvals->where('workflow_round', $request->workflow_round)->filter(fn ($approval) => strtolower((string) $approval->decision) === 'approved');
    $reviewerApproved = fn ($reviewer, $stageKey) => $roundApprovals->where('stage_key', $stageKey)->contains(fn ($approval) => $approval->role?->code === ($reviewer['role'] ?? null) && (!isset($reviewer['user_id']) || (int) $approval->actor_id === (int) $reviewer['user_id']) && (!isset($reviewer['office_id']) || (int) $approval->actor?->office_id === (int) $reviewer['office_id']));
    $completedStages = collect($route)->filter(fn ($stage) => ($stage['mode'] ?? '') === 'alternative'
        ? collect($stage['reviewers'] ?? [])->contains(fn ($reviewer) => $reviewerApproved($reviewer, $stage['key']))
        : collect($stage['reviewers'] ?? [])->isNotEmpty() && collect($stage['reviewers'])->every(fn ($reviewer) => $reviewerApproved($reviewer, $stage['key'])))->count();
    $historyLabel = function ($event) {
        $role = $event->actor?->role?->name ?? $event->actor?->role?->code;
        return match ($event->event_type) {
            'request.submitted' => 'Request Submitted',
            'request.revision_started' => 'Revision Started',
            'workflow.initialized' => 'Approval Workflow Started',
            'workflow.stage_advanced' => 'Advanced to Next Approval Stage',
            'approval.approve' => $role ? 'Approved by '.$role : 'Request Approved',
            'approval.self_endorsed' => 'Adviser Self-Endorsement Recorded',
            'approval.revise' => 'Returned for Revision',
            'approval.reject' => 'Request Rejected',
            'request.status_changed' => $event->to_status ? 'Status Changed to '.$event->to_status : 'Request Status Updated',
            'equipment.released' => 'Released',
            'equipment.returned' => 'Equipment Returned',
            'equipment.damaged' => 'Equipment Returned Damaged',
            'equipment.lost' => 'Equipment Reported Lost',
            'request.completed' => 'Equipment Request Completed',
            'requester_decision.opened' => 'Awaiting Requester Decision',
            'requester_decision.continued' => 'Continued Without Rejected Equipment',
            'requester_decision.cancelled' => 'Cancelled After Equipment Rejection',
            'appeal.submitted' => 'Appeal Submitted',
            'appeal.authorized' => 'Appeal Authorized for Revision',
            'appeal.denied' => 'Appeal Denied',
            'request.revoked' => 'Reservation Revoked',
            'request.cancelled' => 'Reservation Cancelled',
            default => str($event->event_type)->replace('.', ' ')->headline()->toString(),
        };
    };
    $historyTone = fn ($event) => match ($event->event_type) {
        'approval.reject' => 'is-rejected',
        'approval.revise', 'request.revision_started', 'requester_decision.opened', 'appeal.submitted' => 'is-returned',
        'approval.approve', 'approval.self_endorsed' => 'is-approved',
        default => 'is-neutral',
    };
    $approvalRecords = $request->approvals->keyBy('approval_action_id');
    $itemDecisionsByAction = $request->approvalActions->isEmpty() ? collect() : \App\Models\RequestItemDecision::query()
        ->whereIn('approval_action_id', $request->approvalActions->pluck('id'))
        ->with('item')->orderBy('id')->get()->groupBy('approval_action_id');
    $approvalActionsByRound = $request->approvalActions->sortByDesc('confirmed_at')->groupBy('workflow_round');
    $documentHistory = fn ($document) => $document->versions()->where('id', '!=', $document->current_version_id)->orderByDesc('version_number')->get();
    $lifecycleEvents = $request->events->reject(fn ($event) => in_array($event->event_type,
        ['approval.approve', 'approval.reject', 'approval.revise', 'approval.self_endorsed', 'workflow.stage_advanced'], true));
    $feedbackReason = null;
    $feedbackRole = null;
    $feedbackOffice = null;
@endphp
<x-layouts.app :title="'Request '.$request->public_reference">
    <style>
        .sp-request-layout > main { display:grid; align-content:start; gap:1.5rem; min-width:0; }
        .sp-request-layout > main > .sp-card, .sp-request-layout > main > .sp-decision-feedback { margin:0; }
        .sp-document-list, .sp-approval-history-list { display:grid; gap:1rem; margin:0; padding:0; list-style:none; }
        .sp-document-row, .sp-approval-history-entry { border:1px solid var(--sp-border); border-radius:.85rem; background:#fbfcf8; padding:1rem; }
        .sp-document-row { display:flex; align-items:flex-start; gap:1rem; }
        .sp-document-icon { display:grid; width:2.75rem; height:2.75rem; flex:none; place-items:center; border-radius:.7rem; background:#e2f2e7; color:var(--sp-primary); }
        .sp-document-body { display:grid; gap:.55rem; min-width:0; flex:1; }
        .sp-document-body h3, .sp-approval-history-entry h3 { margin:0; font-size:.95rem; }
        .sp-document-meta, .sp-approval-history-meta { color:#5d7565; font-size:.8rem; line-height:1.5; overflow-wrap:anywhere; }
        .sp-document-actions { display:flex; flex-wrap:wrap; gap:.5rem; }
        .sp-document-history, .sp-approval-history-details, .sp-previous-approval-rounds { border-top:1px solid var(--sp-border); padding-top:.75rem; }
        .sp-document-history summary, .sp-approval-history-details summary, .sp-previous-approval-rounds summary { width:max-content; max-width:100%; color:var(--sp-primary); font-size:.82rem; font-weight:700; cursor:pointer; }
        .sp-document-history ul, .sp-approval-scope { display:grid; gap:.45rem; margin:.6rem 0 0; padding-left:1.25rem; font-size:.82rem; }
        .sp-document-history li, .sp-approval-history-details li { overflow-wrap:anywhere; }
        .sp-approval-history-entry { display:grid; gap:.55rem; }
        .sp-approval-history-heading { display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:.5rem 1rem; }
        .sp-approval-history-entry p { margin:0; font-size:.83rem; line-height:1.5; }
        .sp-approval-history-details { display:grid; gap:1rem; }
        .sp-approval-history-details summary { margin-bottom:.85rem; }
        .sp-approval-detail-section + .sp-approval-detail-section { border-top:1px solid var(--sp-border); padding-top:.8rem; }
        .sp-approval-detail-section h4 { margin:0 0 .4rem; font-size:.84rem; color:var(--sp-ink); }
        .sp-approval-detail-section p { margin:.2rem 0; }
        .sp-approval-identity { display:flex; align-items:flex-start; gap:.65rem; color:var(--sp-primary); }
        .sp-approval-identity svg { flex:none; width:1.25rem; height:1.25rem; }
        .sp-approval-document-list { display:grid; gap:.65rem; margin:.55rem 0 0; padding:0; list-style:none; }
        .sp-approval-document-card { padding:.75rem; border:1px solid var(--sp-border); border-radius:.7rem; background:#fff; }
        .sp-approval-document-card strong { display:block; margin-bottom:.25rem; }
        .sp-approval-document-card p { color:#5d7565; }
        .sp-approval-history-round { display:grid; gap:1rem; }
        .sp-approval-history-round + .sp-approval-history-round { margin-top:1.25rem; }
        .sp-approval-history-round h3 { margin:0; font-size:.95rem; }
        .sp-previous-approval-rounds { margin-top:1.25rem; }
        @media (max-width:38rem) { .sp-document-row { gap:.7rem; padding:.8rem; } .sp-document-icon { width:2.25rem; height:2.25rem; } .sp-document-actions .sp-button { width:100%; } }
    </style>
    <div class="sp-content-heading">
        <div><p class="sp-eyebrow">{{ $navigationContext === 'approvals' ? 'Approval review' : 'Request details' }}</p><h2>{{ $request->public_reference }}</h2><p class="sp-lede">{{ $request->title ?: 'Untitled request' }}</p></div>
        <div class="sp-inline-actions">@can('update', $request)<a class="sp-button sp-button-primary" href="{{ route('requests.edit', $request) }}">{{ $request->status === 'Draft' ? 'Continue Draft' : ($request->status === 'Returned for Revision' ? 'Revise request' : 'Edit and resubmit') }}</a>@endcan
            @if($navigationContext === 'approvals')<a class="sp-button sp-button-secondary" href="{{ route('approvals.index') }}">Back to queue</a>
            @elseif($navigationContext === 'history')<a class="sp-button sp-button-secondary" href="{{ route('approvals.history') }}">Back to history</a>
            @else<a class="sp-button sp-button-secondary" href="{{ route('requests.index') }}">Back to requests</a>@endif
        </div>
    </div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($request->type !== 'Equipment' && $request->status === 'Completed' && ($hasUnresolvedIncidents ?? false))
        <div class="sp-alert sp-alert-warning" role="status"><strong>Completed with unresolved incidents.</strong> Accountability quantities are complete, but one or more damage or loss incidents still require authorized resolution.</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><strong>Action could not be completed.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @if(($request->status === 'Awaiting Requester Decision' || ($pendingStandaloneDecision ?? false)) && (int) $request->requester_id === (int) auth()->id())
        <section class="sp-request-decision-banner" role="alert"><div class="sp-request-decision-banner-copy"><span class="sp-badge sp-badge-warning">Action Required</span><div><h2>{{ $request->status === 'Pending Approval' ? 'Manage Pending Equipment' : 'Awaiting Requester Decision' }}</h2><p>{{ $request->status === 'Pending Approval' ? 'Some managing offices have not responded. You may wait or remove pending-office equipment without using the reservation before final approval.' : 'An owning office rejected equipment. Review the item reasons, then choose whether to continue without those items or cancel the reservation.' }}</p></div></div><a class="sp-button sp-button-primary" href="{{ route('requester-decisions.show', $request) }}">{{ $request->status === 'Pending Approval' ? 'Review Pending Equipment' : 'Review Continue or Cancel Options' }}</a></section>
    @endif
    <div class="sp-request-layout">
        <main>
            <section class="sp-card sp-request-card">
                <div class="sp-card-heading"><div><h2>{{ $displayClassification }} request</h2><p><x-status-badge>{{ $request->status }}</x-status-badge></p></div></div>
                <dl class="sp-details-list">
                    <div><dt>Requester</dt><dd>{{ $request->requester_name_snapshot }}</dd></div>
                    <div><dt>School</dt><dd>{{ $request->department_snapshot }}</dd></div>
                    @if($request->type === 'Facility')
                        <div><dt>Facilities</dt><dd>
                            @forelse($selectedFacilities as $facility)
                                <span>{{ $facility->name }} @if($facility->code)<small>{{ $facility->code }}</small>@endif</span>
                            @empty
                                <span>Not specified</span>
                            @endforelse
                        </dd></div>
                        <div><dt>Classification</dt><dd>{{ $request->classification }}</dd></div>
                    @elseif($request->type === 'Service')
                        <div><dt>Technical service</dt><dd>{{ $request->serviceResource?->name ?? 'Unavailable' }}</dd></div>
                    @else
                        <div><dt>Location</dt><dd>{{ $request->location ?: 'Not specified' }}</dd></div>
                    @endif
                    <div><dt>Start Date / Start Time</dt><dd>{{ $request->starts_at?->timezone(config('app.timezone'))->format('M j, Y · g:i A') ?? 'Not set' }}</dd></div>
                    <div><dt>End Date / End Time</dt><dd>{{ $request->ends_at?->timezone(config('app.timezone'))->format('M j, Y · g:i A') ?? 'Not set' }}</dd></div>
                    <div><dt>Submitted</dt><dd>{{ $request->submitted_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Not submitted' }}</dd></div>
                    <div><dt>Purpose</dt><dd>{{ $request->purpose ?: 'Not provided' }}</dd></div>
                </dl>
            </section>
            @if($canNotifyAbsence)
                <section class="sp-card sp-request-card" aria-labelledby="attendance-notice-heading">
                    <div class="sp-card-heading"><div><h2 id="attendance-notice-heading">Attendance notice</h2><p>If you cannot attend, notify the managing custodians before the reservation starts to avoid a no-show strike.</p></div></div>
                    <form method="POST" action="{{ route('requests.attendance-notice', $request) }}" class="sp-accountability-form">@csrf
                        <label>Reason for absence<textarea name="notes" minlength="8" maxlength="1000" required></textarea></label>
                        <button class="sp-button sp-button-secondary" type="submit">Notify custodians</button>
                    </form>
                </section>
            @endif
            @if($canRecordAttendance || $canRecordNoShow)
                <section class="sp-card sp-request-card" aria-labelledby="attendance-record-heading">
                    <div class="sp-card-heading"><div><h2 id="attendance-record-heading">{{ $canRecordAttendance ? 'Record attendance' : 'Reservation no-show' }}</h2></div></div>
                    @if($canRecordAttendance)
                        <form method="POST" action="{{ route('requests.attendance', $request) }}" class="sp-accountability-form">@csrf
                            <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                            <button class="sp-button sp-button-primary" type="submit">Record attended</button>
                        </form>
                    @endif
                    @if($canRecordNoShow)
                        <form method="POST" action="{{ route('requests.attendance-no-show', $request) }}" class="sp-accountability-form" onsubmit="return confirm('Record this reservation as a no-show and make its availability available again?')">@csrf
                            <label>No-show remarks<textarea name="notes" minlength="8" maxlength="1000" required></textarea></label>
                            <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                            <button class="sp-button sp-button-secondary" type="submit">Record no-show</button>
                        </form>
                    @endif
                </section>
            @endif
            @if($request->type === 'Facility')
                <section class="sp-card sp-request-card" aria-labelledby="facility-condition-heading">
                    <div class="sp-card-heading"><div><h2 id="facility-condition-heading">Facility condition reports</h2><p>Custodians record the facility condition before and after use. Damage or loss remains private to the requestor and endorsers while it is under due process.</p></div></div>
                    @if($visibleConditionLogs->isNotEmpty())
                        <ul>
                            @foreach($visibleConditionLogs->sortByDesc('logged_at') as $log)
                                <li>
                                    {{ $log->resource?->name }} · {{ ucfirst($log->phase) }} · {{ $log->condition }} · {{ $log->logged_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} · {{ $log->logger?->name }}
                                    @if($log->notes) · {{ $log->notes }}@endif
                                    @if($log->resolved_at)
                                        · Resolved {{ $log->resolved_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}: {{ $log->resolution_notes }}
                                    @elseif($log->phase === 'after' && in_array($log->condition, ['Damaged', 'Lost'], true) && $log->resource && auth()->user()->can('manageUnavailability', $log->resource))
                                        <form method="POST" action="{{ route('condition-logs.resolve', $log) }}" class="sp-accountability-form" onsubmit="return confirm('Resolve this condition issue?')">
                                            @csrf
                                            <label>Resolution notes<textarea name="resolution_notes" minlength="8" maxlength="5000" required></textarea></label>
                                            <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                                            <button class="sp-button sp-button-secondary" type="submit">Resolve issue</button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    @if($request->status === 'Approved' && $request->workflow_status === 'Booked' && $request->lifecycle_status !== 'Completed/Successful')
                        @foreach($selectedFacilities as $facility)
                            @if(auth()->user()->can('manageUnavailability', $facility))
                                <form method="POST" action="{{ route('requests.condition-logs.store', $request) }}" class="sp-accountability-form" onsubmit="return confirm('Record this facility condition?')">
                                    @csrf
                                    <input type="hidden" name="resource_id" value="{{ $facility->id }}">
                                    <strong>{{ $facility->name }}</strong>
                                    <label>Report phase<select name="phase" required><option value="before">Before use</option><option value="after">After use</option></select></label>
                                    <label>Condition<select name="condition" required><option value="" selected disabled>Select condition</option><option value="Good">Good</option><option value="Damaged">Damaged</option><option value="Lost">Lost</option></select></label>
                                    <label>Notes<textarea name="notes" maxlength="5000"></textarea></label>
                                    <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                                    <button class="sp-button sp-button-primary" type="submit">Record condition report</button>
                                </form>
                            @endif
                        @endforeach
                    @endif
                </section>
            @endif
            @if($request->requesterDecisions->isNotEmpty())
                <section class="sp-card sp-request-card"><div class="sp-card-heading"><div><h2>Requester decision history</h2><p>Earlier linked-equipment decisions remain recorded after a new approval round begins.</p></div></div><ul>
                    @foreach($request->requesterDecisions->sortByDesc('decided_at') as $decision)<li><strong>{{ $decision->decision }}</strong> by {{ $decision->requester?->name ?? 'Requester' }} · {{ $decision->decided_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} · From round {{ $decision->from_workflow_round }}@if($decision->to_workflow_round) to round {{ $decision->to_workflow_round }}@endif</li>@endforeach
                </ul></section>
            @endif
            @if(in_array($request->status, ['Returned for Revision', 'Rejected'], true))
                @php
                    $feedbackReason = $decisionFeedback?->remarks ?: ($request->status === 'Rejected' ? $request->rejection_reason : $request->revision_reason);
                    $feedbackRole = $decisionFeedback?->actor?->role?->name ?? $decisionFeedback?->role?->name;
                    $feedbackOffice = $decisionFeedback?->actor?->office?->name;
                @endphp
                <section @class(['sp-decision-feedback', 'is-rejected' => $request->status === 'Rejected', 'is-returned' => $request->status === 'Returned for Revision']) role="alert" aria-labelledby="decision-feedback-heading">
                    <div class="sp-decision-feedback-heading">
                        <span class="sp-decision-feedback-icon" aria-hidden="true">!</span>
                        <div><p class="sp-eyebrow">Reviewer feedback</p><h2 id="decision-feedback-heading">{{ $request->status }}</h2></div>
                    </div>
                    <div class="sp-decision-feedback-reason"><strong>Reason</strong><p>{{ $feedbackReason ?: 'No reason was recorded.' }}</p></div>
                    @if($decisionFeedback)
                        <dl class="sp-decision-feedback-meta">
                            <div><dt>Reviewed by</dt><dd>{{ $decisionFeedback->actor?->name ?? 'Account unavailable' }}</dd></div>
                            <div><dt>Role</dt><dd>{{ $feedbackRole ?? 'Role unavailable' }}</dd></div>
                            @if($request->status === 'Rejected' && $feedbackOffice)<div><dt>Rejecting office</dt><dd>{{ $feedbackOffice }}</dd></div>@endif
                            <div><dt>Decision time</dt><dd>{{ $decisionFeedback->occurred_at?->timezone(config('app.timezone'))->format('M j, Y · g:i A') ?? 'Time unavailable' }}</dd></div>
                        </dl>
                    @endif
                    @if($request->status === 'Returned for Revision')
                        @can('update', $request)<div class="sp-decision-feedback-action"><a class="sp-button sp-button-primary" href="{{ route('requests.edit', $request) }}">Edit and Resubmit Request</a></div>@endcan
                    @endif
                </section>
            @endif
            @if($request->status === 'Rejected')
                @can('appeal', $request)
                    <section class="sp-card sp-request-card" aria-labelledby="submit-appeal-heading">
                        <div class="sp-card-heading"><div><h2 id="submit-appeal-heading">Submit Appeal</h2><p>You may submit an appeal within five business days of the rejection. Your request will be sent to your Adviser and Dean for supporting endorsement notes before it returns to the rejecting custodian.</p></div></div>
                        <a class="sp-button sp-button-primary" href="{{ route('appeals.show', $request) }}">Submit Appeal</a>
                    </section>
                @endcan
            @endif
            @if($request->workflow_round > 1 && in_array($request->status, ['Submitted', 'Pending Approval'], true))
                <div class="sp-alert sp-alert-warning" role="status"><strong>Revised and resubmitted.</strong> Revision {{ $request->revision_number }} · Workflow round {{ $request->workflow_round }}. Earlier feedback and appeal decisions remain in the history below.</div>
            @endif
            @if($request->type === 'Equipment' && $items->isNotEmpty())
                @include('requests.partials.standalone-equipment-accountability')
            @elseif($items->isNotEmpty())
                <section class="sp-card sp-request-card">
                    <div class="sp-card-heading"><div><h2>Equipment accountability</h2><p>Official custody allocation, return, inspection, damage, and loss records remain visible throughout the request lifecycle.</p></div></div>
                    @if($items->contains(fn ($item) => $item->fulfillment_status === 'Excluded'))
                        <div class="sp-notification-rejections sp-request-rejected-equipment"><h3>Rejected linked equipment</h3><div class="sp-notification-rejection-list">@foreach($items->filter(fn ($item) => $item->fulfillment_status === 'Excluded') as $rejectedItem)<div><div><strong>{{ $rejectedItem->resource?->name }}</strong><span>{{ $rejectedItem->resource?->office?->name ?? 'Owning office unavailable' }}</span></div><strong>Quantity {{ $rejectedItem->requested_quantity }}</strong><p><span>Rejection reason</span>{{ $rejectedItem->exclusionDecision?->reason ?? 'Reason unavailable' }}</p></div>@endforeach</div></div>
                    @endif
                    <div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>Equipment</th><th>Status</th><th>Requested</th><th>Allocated</th><th>Good / damaged / lost</th><th>Remaining / outstanding</th></tr></thead><tbody>
                    @foreach($items as $item)
                        @php $accountability = \App\Support\EquipmentAccountabilityStatus::linked($item, $request); @endphp
                        <tr><td><strong>{{ $item->resource?->name }}</strong><small>{{ $item->resource?->code }}</small><small>{{ $item->resource?->office?->name }}</small></td><td>@if($item->fulfillment_status === 'Excluded')<span class="sp-badge sp-badge-danger">Excluded — not issuable</span>@else<span @class(['sp-badge', 'sp-badge-danger' => $accountability['label'] === 'Overdue', 'sp-badge-success' => in_array($accountability['label'], ['Returned', 'Closed with Incident'], true)])>{{ $accountability['label'] }}</span>@endif @if($accountability['label'] === 'Closed with Incident')<small>Custody accounted for; incident resolution remains separate.</small>@endif</td><td>{{ $accountability['requested'] }}</td><td>{{ $accountability['released'] }}</td><td>{{ $accountability['good'] }} / {{ $accountability['damaged'] }} / {{ $accountability['lost'] }}</td><td>{{ $accountability['remaining'] }} / {{ $accountability['outstanding'] }}
                        @if($accountability['remaining'] > 0 && $request->ends_at?->isPast() && $item->fulfillment_status !== 'Excluded')
                            <small>Unissued quantity requires office review.</small>
                        @endif
                        </td></tr>
                        @if(in_array($item->id, $visibleAccountabilityItemIds, true) && ($item->movements->isNotEmpty() || $item->incidents->isNotEmpty()))
                            <tr><td colspan="6"><details><summary>Accountability history</summary>
                                @include('requests.partials.equipment-accountability-history')
                            </details></td></tr>
                        @endif
                    @endforeach
                    </tbody></table></div>
                </section>
            @endif
            @if($request->documents->isNotEmpty() || $historicalChild?->documents->isNotEmpty())
                <section class="sp-card sp-request-card" aria-labelledby="request-documents-heading">
                    <div class="sp-card-heading"><div><h2 id="request-documents-heading">Documents</h2><p>Current forms and supporting files. Earlier versions remain in each document's history.</p></div></div>
                    <ul class="sp-document-list">
                        @foreach($request->documents->concat($historicalChild?->documents ?? collect()) as $document)
                            @php
                                $isForm = in_array($document->kind, ['main', 'linked_equipment'], true);
                                $isLinkedHistorical = $document->kind === 'linked_equipment' && $historicalChild?->items->where('fulfillment_status', 'Active')->isEmpty();
                                $attachment = $document->currentVersion?->attachments?->first();
                                $oldVersions = $documentHistory($document);
                                $documentTitle = match ($document->kind) {
                                    'main' => $request->type.' Request Form',
                                    'linked_equipment' => 'Linked Equipment Request Form',
                                    'loi' => 'Letter of Intent',
                                    'floor_plan' => 'Floor Plan',
                                    default => $document->title ?: 'Request document',
                                };
                            @endphp
                            <li class="sp-document-row">
                                <span class="sp-document-icon" aria-hidden="true"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2.75h8l4 4V21H6z"/><path d="M14 2.75v4h4M9 12h6M9 16h6"/></svg></span>
                                <div class="sp-document-body">
                                    <h3>{{ $documentTitle }}</h3>
                                    <div class="sp-document-meta">
                                        @if($attachment && ! $isForm)
                                            {{ $attachment->original_name }} · {{ strtoupper(pathinfo($attachment->original_name, PATHINFO_EXTENSION)) ?: 'File' }} · {{ number_format($attachment->byte_size / 1024, 1) }} KiB ·
                                        @endif
                                        @if($document->currentVersion)
                                            Version {{ $document->currentVersion->version_number }} · {{ $isLinkedHistorical ? 'Historical linked form' : ($document->currentVersion->superseded_at ? 'Superseded version' : 'Current version') }}
                                        @else
                                            No current version
                                        @endif
                                        @if($document->kind === 'linked_equipment') · Shares the facility Letter of Intent @endif
                                    </div>
                                    @if($document->currentVersion)
                                        <div class="sp-document-actions">
                                            @if($isForm)
                                                <a class="sp-button sp-button-secondary" href="{{ route('requests.forms.show', ['request' => $request, 'document' => $document, 'version' => $document->currentVersion] + ($navigationContext ? ['from' => $navigationContext] : [])) }}" target="_blank" rel="noopener">{{ $document->kind === 'linked_equipment' ? 'View Linked Equipment Form' : 'View Request Form' }}</a>
                                            @elseif($attachment && (int) $document->request_id === (int) $request->id)
                                                <a class="sp-button sp-button-secondary" href="{{ route('requests.documents.view', ['request' => $request, 'document' => $document] + ($navigationContext ? ['from' => $navigationContext] : [])) }}" target="_blank" rel="noopener">View</a>
                                                <a class="sp-button sp-button-secondary" href="{{ route('requests.documents.download', ['request' => $request, 'document' => $document] + ($navigationContext ? ['from' => $navigationContext] : [])) }}">Download</a>
                                            @endif
                                        </div>
                                    @endif
                                    <details class="sp-document-history"><summary>View Document History{{ $oldVersions->isNotEmpty() ? ' ('.$oldVersions->count().')' : '' }}</summary>
                                        @if($oldVersions->isNotEmpty())<ul>@foreach($oldVersions as $oldVersion)
                                                <li>Version {{ $oldVersion->version_number }} · Superseded · {{ $oldVersion->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Time unavailable' }}
                                                    @if($isForm) · <a href="{{ route('requests.forms.show', ['request' => $request, 'document' => $document, 'version' => $oldVersion] + ($navigationContext ? ['from' => $navigationContext] : [])) }}" target="_blank" rel="noopener">View Historical Version {{ $oldVersion->version_number }}</a>@endif
                                                </li>
                                            @endforeach</ul>
                                            @unless($isForm)<p class="sp-help">Previous supporting-file versions are recorded, but historical file viewing is not available here.</p>@endunless
                                        @else<p class="sp-help">No previous versions.</p>@endif
                                    </details>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
            <section class="sp-card sp-request-card" aria-labelledby="request-history-heading">
                <div class="sp-card-heading"><div><h2 id="request-history-heading">Request history</h2><p>Submission and lifecycle updates. Reviewer decisions appear in Approval history.</p></div></div>
                <ol class="sp-request-timeline">
                    @forelse($lifecycleEvents->sortBy('occurred_at') as $event)
                        <li class="{{ $historyTone($event) }}">
                            <span class="sp-request-timeline-marker" aria-hidden="true"></span>
                            <div class="sp-request-timeline-content">
                                <time datetime="{{ $event->occurred_at?->toIso8601String() }}">{{ $event->occurred_at?->timezone(config('app.timezone'))->format('M j, Y · g:i A') ?? 'Time unavailable' }}</time>
                                <strong>{{ $historyLabel($event) }}</strong>
                                @if($event->actor)<span>{{ $event->actor->name }}@if($event->actor->role) · {{ $event->actor->role->name }}@endif</span>@endif
                                @if(in_array($event->event_type, ['approval.reject', 'approval.revise'], true) && filled($event->details['reason'] ?? null))
                                    <blockquote><span>Reviewer reason</span>{{ $event->details['reason'] }}</blockquote>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="is-neutral"><span class="sp-request-timeline-marker" aria-hidden="true"></span><div class="sp-request-timeline-content"><strong>No recorded events yet.</strong></div></li>
                    @endforelse
                </ol>
            </section>
            @if($request->approvalActions->isNotEmpty())
                <section class="sp-card sp-request-card" aria-labelledby="approval-history-heading">
                    <div class="sp-card-heading"><div><h2 id="approval-history-heading">Approval history</h2><p>Reviewer decisions by workflow round. Open an entry for its recorded document and signature evidence.</p></div></div>
                    @foreach(collect([$request->workflow_round])->concat($approvalActionsByRound->keys()->reject(fn ($round) => (int) $round === (int) $request->workflow_round)) as $roundNumber)
                        @php
                            $actionsInRound = $approvalActionsByRound->get($roundNumber, collect());
                            $isPreviousRound = (int) $roundNumber !== (int) $request->workflow_round;
                        @endphp
                        @if($isPreviousRound)<details class="sp-previous-approval-rounds"><summary>Previous approval round {{ $roundNumber }} ({{ $actionsInRound->count() }} {{ \Illuminate\Support\Str::plural('decision', $actionsInRound->count()) }})</summary>@endif
                        <div class="sp-approval-history-round">
                            <h3>{{ $isPreviousRound ? 'Round '.$roundNumber : 'Current round '.$roundNumber }}</h3>
                            @if($actionsInRound->isEmpty())
                                <p class="sp-help">No reviewer decisions have been recorded in this round.</p>
                            @else
                                <ol class="sp-approval-history-list">
                                    @foreach($actionsInRound as $action)
                                        @php
                                            $recordedApproval = $approvalRecords->get($action->id);
                                            $itemDecisions = $itemDecisionsByAction->get($action->id, collect());
                                            $presentation = \App\Support\ApprovalHistoryPresentation::consent($action);
                                            $scopeSnapshot = collect($presentation['scope']);
                                            $reviewerName = $action->documents->first()?->signer_name_snapshot ?: ($recordedApproval?->actor?->name ?? $action->actor?->name ?? 'Account unavailable');
                                            $reviewerRole = $action->documents->first()?->signer_role_snapshot ?: ($recordedApproval?->role?->name ?? $recordedApproval?->actor?->role?->name);
                                            $roleLabel = $reviewerRole ? ucwords(str_replace('_', ' ', $reviewerRole)) : 'Role unavailable';
                                            $recordedOffices = $scopeSnapshot->pluck('office')->filter(fn ($office) => $office !== 'Office not recorded')->unique();
                                            $recordedOffice = $recordedOffices->count() === 1 ? $recordedOffices->first() : null;
                                            $officeLabel = $recordedOffice ?: $action->actor?->office?->name;
                                            $officeIsCurrent = ! $recordedOffice && $officeLabel;
                                            $showOffice = $officeLabel && strcasecmp(trim($roleLabel), trim($officeLabel)) !== 0;
                                            $decisionLabel = $action->action_type === 'self_endorse' ? 'Self-endorsed' : ($recordedApproval?->decision ?? match ($action->action_type) {
                                                'approve' => 'Approved', 'item_review' => 'Items Reviewed',
                                                'reject' => 'Rejected', 'revise' => 'Returned for Revision',
                                                default => str($action->action_type)->replace('_', ' ')->title()->toString(),
                                            });
                                        @endphp
                                        <li class="sp-approval-history-entry">
                                            <div class="sp-approval-history-heading"><div><h3>{{ $reviewerName }}</h3><div class="sp-approval-history-meta">{{ $roleLabel }}@if($showOffice) · {{ $officeIsCurrent ? 'Current office: ' : '' }}{{ $officeLabel }}@endif</div></div><x-status-badge>{{ $decisionLabel }}</x-status-badge></div>
                                            <div class="sp-approval-history-meta"><time datetime="{{ $action->confirmed_at?->toIso8601String() }}">{{ $action->confirmed_at?->timezone(config('app.timezone'))->format('F j, Y · g:i A') ?? 'Time unavailable' }}</time> · Approval round {{ $action->workflow_round }} · Revision {{ $action->revision_number }}</div>
                                            @if(filled($recordedApproval?->remarks))
                                                <p><strong>Remarks:</strong> {{ $recordedApproval->remarks }}</p>
                                            @endif
                                            @if($itemDecisions->isNotEmpty())
                                                <div><strong>Equipment decisions</strong><ul class="sp-approval-scope">@foreach($itemDecisions as $itemDecision)
                                                    @php
                                                        $scopeItem = $scopeSnapshot->firstWhere('resource_id', (int) $itemDecision->item?->resource_id);
                                                    @endphp
                                                    <li><strong>{{ $scopeItem['name'] ?? 'Equipment name not recorded' }}</strong><span class="sp-approval-history-meta">Quantity: {{ $scopeItem['quantity'] ?? 'Not recorded' }} · {{ $scopeItem['office'] ?? 'Office not recorded' }}</span><x-status-badge>{{ $itemDecision->decision }}</x-status-badge>@if($itemDecision->reason)<p><strong>Rejection reason:</strong> {{ $itemDecision->reason }}</p>@endif</li>
                                                @endforeach</ul></div>
                                            @endif
                                            <details class="sp-approval-history-details"><summary>View approval details</summary>
                                                <div class="sp-approval-detail-section"><h4>Approval action</h4><p>{{ str($action->action_type)->replace('_', ' ')->title() }} · {{ str($action->stage_key)->replace('_', ' ')->title() }} stage</p></div>
                                                <div class="sp-approval-detail-section">
                                                    @if(\App\Support\ApprovalHistoryPresentation::identityConfirmed($action))
                                                        <div class="sp-approval-identity"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2 4 5v6c0 5.1 3.2 8.7 8 11 4.8-2.3 8-5.9 8-11V5l-8-3Z"/><path d="m8.5 12 2.3 2.3 4.7-4.7"/></svg><div><h4>Identity confirmed</h4><p>Password verified</p><time datetime="{{ $action->reauthenticated_at->toIso8601String() }}">{{ $action->reauthenticated_at->timezone(config('app.timezone'))->format('F j, Y · g:i A') }}</time></div></div>
                                                    @else<p>Identity confirmation not recorded.</p>@endif
                                                </div>
                                                <div class="sp-approval-detail-section"><h4>{{ in_array($action->action_type, ['reject', 'revise'], true) ? 'Recorded reason' : 'Recorded consent' }}</h4><p>{{ $presentation['statement'] ?? 'Statement not recorded.' }}</p></div>
                                                @if($itemDecisions->isEmpty() && $scopeSnapshot->isNotEmpty())
                                                    <div class="sp-approval-detail-section"><h4>Equipment reviewed</h4><ul class="sp-approval-scope">@foreach($scopeSnapshot as $scopeItem)<li><strong>{{ $scopeItem['name'] }}</strong> · Quantity: {{ $scopeItem['quantity'] ?? 'Not recorded' }} · {{ $scopeItem['office'] }}</li>@endforeach</ul></div>
                                                @endif
                                                <div class="sp-approval-detail-section"><h4>Documents Reviewed</h4>
                                                    <ul class="sp-approval-document-list">@forelse($action->documents as $evidence)
                                                        <li class="sp-approval-document-card"><strong>{{ \App\Support\ApprovalHistoryPresentation::documentName($evidence->documentVersion) }}</strong><p>Version {{ $evidence->documentVersion?->version_number ?? 'not recorded' }} · Reference #{{ $evidence->document_version_id }}</p><p>{{ $evidence->documentVersion ? 'Document version recorded' : 'Document version evidence not available.' }}</p><p>{{ \App\Support\ApprovalHistoryPresentation::signatureStatus($evidence, $action) }}</p></li>
                                                    @empty<li>No document-specific evidence is recorded for this action.</li>@endforelse</ul>
                                                </div>
                                            </details>
                                        </li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                        @if($isPreviousRound)</details>@endif
                    @endforeach
                </section>
            @endif
            @include('requests.partials.decision-actions')
            @include('appeals.lifecycle-actions')
        </main>
        <aside class="sp-request-aside"><section class="sp-card"><div class="sp-card-heading"><div><h2>Approval route</h2><p>Revision {{ $request->revision_number }} · Workflow round {{ $request->workflow_round }}.
        @if(in_array($request->status, ['Submitted', 'Pending Approval'], true))
            The highlighted stage is awaiting review.@elseif($request->status === 'Approved')All stages are complete.@elseif($request->status === 'Awaiting Requester Decision')Approval is paused for the requester.@else Current review is not active.
        @endif
        </p><p role="status">{{ $completedStages }} of {{ count($route) }} stages complete in this round.</p></div></div>
            <ol class="sp-progress-list">@forelse($route as $stage)
                @php
                    $stageApprovals = $roundApprovals->where('stage_key', $stage['key']);
                    $stageComplete = ($stage['mode'] ?? '') === 'alternative'
                        ? collect($stage['reviewers'] ?? [])->contains(fn ($reviewer) => $reviewerApproved($reviewer, $stage['key']))
                        : collect($stage['reviewers'] ?? [])->isNotEmpty() && collect($stage['reviewers'])->every(fn ($reviewer) => $reviewerApproved($reviewer, $stage['key']));
                    $isCurrent = in_array($request->status, ['Submitted', 'Pending Approval'], true) && ($currentStage['key'] ?? null) === $stage['key'];
                    $endorsement = $stageApprovals->first(fn ($approval) => $approval->action?->action_type === 'self_endorse');
                @endphp
                <li @class(['is-current' => $isCurrent, 'is-complete' => $stageComplete])><span>{{ $loop->iteration }}</span><div><strong>{{ collect($stage['reviewers'] ?? [])->pluck('role')->map(fn ($role) => ucwords(str_replace('_', ' ', $role)))->join(($stage['mode'] ?? '') === 'alternative' ? ' or ' : ' + ') }}</strong><small>{{ $stageComplete ? 'Complete' : ($isCurrent ? 'Current review' : 'Not completed') }}
                @if(($stage['mode'] ?? '') === 'parallel')
                     · Independent owner reviews
                    <ul class="sp-approval-office-status">@foreach($stage['reviewers'] ?? [] as $reviewer)<li>{{ $reviewer['office_name'] ?? ('Office #'.($reviewer['office_id'] ?? '')) }} — {{ $reviewerApproved($reviewer, $stage['key']) ? 'Approved' : 'Pending' }}</li>@endforeach</ul>
                @endif
                </small>
                    @foreach($stageApprovals as $approval)<small>{{ $approval->actor?->name ?? 'Reviewer' }} · {{ $approval->occurred_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Recorded' }}{{ $endorsement?->id === $approval->id ? ' · Adviser self-endorsement recorded at submission' : '' }}</small>@endforeach
                </div></li>
            @empty<li>Workflow not initialized.</li>@endforelse</ol>
        </section></aside>
    </div>
</x-layouts.app>
