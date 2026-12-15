@forelse($notifications as $notification)
    @php
        $data = $notification->data ?? [];
        $appealAccess = $notification->request && ((int) $notification->request->requester_id === (int) auth()->id()
            || app(\App\Services\RequestLifecycleService::class)->canEndorseAppeal(auth()->user(), $notification->request)
            || app(\App\Services\RequestLifecycleService::class)->canResolveAppeal(auth()->user(), $notification->request)
            || app(\App\Services\RequestLifecycleService::class)->canViewResolvedAppeal(auth()->user(), $notification->request));
        $appealActionRequired = in_array($notification->type, ['appeal_submitted', 'appeal_endorsement_required'], true)
            && $notification->request
            && (app(\App\Services\RequestLifecycleService::class)->canEndorseAppeal(auth()->user(), $notification->request)
                || app(\App\Services\RequestLifecycleService::class)->canResolveAppeal(auth()->user(), $notification->request));
        $reviewActionRequired = in_array($notification->type, ['request_submitted', 'request_approval_progress', 'revised_request_submitted'], true)
            && $notification->request && app(\App\Services\RequestApprovalService::class)->canAct(auth()->user(), $notification->request);
        $managedResource = data_get($data, 'action') === 'resource'
            ? \App\Models\Resource::find(data_get($data, 'resource_id')) : null;
        $notificationDestination = \App\Support\NotificationDestination::for($notification, auth()->user(), $managedResource);
        $status = (string) data_get($data, 'status', $notification->request?->status ?? 'Update');
        $normalizedStatus = strtolower($status);
        $filterStatus = in_array($normalizedStatus, ['approved', 'completed'], true)
            ? 'approved'
            : (str_contains($normalizedStatus, 'pending') || str_contains($normalizedStatus, 'submitted') || str_contains($normalizedStatus, 'endorsed') ? 'pending' : 'other');
        $statusTone = $filterStatus === 'approved'
            ? 'approved'
            : (in_array($normalizedStatus, ['rejected', 'cancelled', 'revoked', 'expired'], true) ? 'danger' : ($filterStatus === 'pending' ? 'pending' : 'neutral'));
        $notificationTitle = $notification->type === 'requester_decision'
            ? 'Equipment Decision Required'
            : data_get($data, 'title', 'Notification');
        $notificationMessage = $notification->type === 'requester_decision'
            ? ($notification->requesterDecisionCycle?->status === 'Awaiting'
                ? 'An owning office rejected linked equipment. Choose whether to continue without those items or cancel the reservation.'
                : 'The linked-equipment decision has been resolved. This notice remains available as history.')
            : data_get($data, 'text', 'A request update is available for review.');
    @endphp
    <article
        class="dwcc-notif-card @if($notification->read_at) is-read @else is-unread @endif"
        data-notification-card
        data-notification-id="{{ $notification->id }}"
        data-read-state="{{ $notification->read_at ? 'read' : 'unread' }}"
        data-filter-status="{{ $filterStatus }}"
    >
        <div class="dwcc-notif-main">
            <div class="dwcc-notif-title-row">
                <h2>{{ $notificationTitle }}</h2>
                @if(!$notification->read_at)
                    <span class="dwcc-notif-unread-dot" role="img" aria-label="Unread" title="Unread"></span>
                @endif
            </div>
            <p class="dwcc-notif-message">{{ $notificationMessage }}</p>
            <div class="dwcc-notif-meta" aria-label="Notification details">
                <span>{{ data_get($data, 'reference', $notification->request?->public_reference ?? 'Unavailable') }}</span>
                <span>{{ data_get($data, 'request_type', $notification->request?->type ?? 'Request') }}</span>
                <time datetime="{{ $notification->created_at?->toIso8601String() }}">{{ $notification->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</time>
            </div>
        </div>

        <div class="dwcc-notif-side">
            <div class="dwcc-notif-statuses">
                <span class="dwcc-notif-status dwcc-notif-status--{{ $statusTone }}">{{ $status }}</span>
                @if($appealActionRequired || $reviewActionRequired)
                    <span class="dwcc-notif-status dwcc-notif-status--action">Action required</span>
                @endif
            </div>
            <div class="dwcc-notif-actions">
                @if($notification->request_id && $notification->request)
                    @if($notification->type === 'requester_decision' && $notification->requesterDecisionCycle?->status === 'Awaiting')
                        <a class="dwcc-notif-button dwcc-notif-button--primary" href="{{ route('requester-decisions.show', $notification->request) }}">Review Request Decision</a>
                    @endif
                    @if($appealAccess && data_get($data, 'action') === 'appeal')
                        <a class="dwcc-notif-button {{ $appealActionRequired ? 'dwcc-notif-button--primary' : 'dwcc-notif-button--secondary' }}" href="{{ route('appeals.show', $notification->request) }}">{{ $appealActionRequired ? 'Review Appeal' : 'View Appeal' }}</a>
                    @endif
                    @if($managedResource)
                        @can('view', $managedResource)
                            <a class="dwcc-notif-button dwcc-notif-button--secondary" href="{{ route('resources.show', $managedResource) }}">View Managed Resource</a>
                        @endcan
                    @else
                        @can('view', $notification->request)
                            @if($notificationDestination)<a class="dwcc-notif-button dwcc-notif-button--secondary" href="{{ $notificationDestination }}">View Request</a>@endif
                        @endcan
                    @endif
                @endif
                @if(!$notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button class="dwcc-notif-button dwcc-notif-button--ghost" type="submit">Mark as read</button>
                    </form>
                @endif
            </div>
        </div>

        @if(data_get($data, 'reason'))
            <dl class="dwcc-notif-extra dwcc-notif-reason">
                <div>
                    <dt>Reason / instructions</dt>
                    <dd>{{ data_get($data, 'reason') }}</dd>
                </div>
            </dl>
        @endif

        @if($notification->type === 'request_rejected')
            <dl class="dwcc-notif-extra dwcc-notif-rejection-meta">
                <div><dt>Request type</dt><dd>{{ data_get($data, 'request_type') }}</dd></div>
                <div><dt>Resource</dt><dd>{{ data_get($data, 'resource') }}</dd></div>
                <div><dt>Rejecting role</dt><dd>{{ data_get($data, 'rejecting_role') }}</dd></div>
            </dl>
        @endif

        @if($notification->type === 'requester_decision' && data_get($data, 'rejected_items', []))
            <section class="dwcc-notif-extra dwcc-notif-rejections">
                <h3>Rejected equipment</h3>
                <div class="dwcc-notif-rejection-list">
                    @foreach(data_get($data, 'rejected_items', []) as $item)
                        <div class="dwcc-notif-rejection-item">
                            <div class="dwcc-notif-rejection-heading">
                                <span><strong>{{ $item['name'] ?? 'Equipment' }}</strong><small>{{ $item['office'] ?? 'Owning office unavailable' }}</small></span>
                                <strong>Quantity {{ $item['quantity'] ?? 0 }}</strong>
                            </div>
                            <p><strong>Rejection reason</strong>{{ $item['reason'] ?? 'Reason unavailable' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@empty
    <div class="dwcc-notif-empty">
        <span class="dwcc-notif-empty-icon" aria-hidden="true">i</span>
        <h2>No notifications</h2>
        <p>You are all caught up.</p>
    </div>
@endforelse
