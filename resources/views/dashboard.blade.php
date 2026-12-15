<x-layouts.app :title="$module['label'] ?? 'Dashboard'">
    <div class="sp-dashboard {{ !$module && $user->role?->code === 'system_administrator' ? 'sp-dashboard-system-admin' : '' }}">
        @if($module)
            <div class="sp-content-heading">
                <div>
                    <p class="sp-eyebrow">{{ $user->role?->name }} workspace</p>
                    <h2>{{ $module['label'] }}</h2>
                    <p class="sp-lede">This module is planned in the approved Space Pass workflow and is not yet implemented.</p>
                </div>
                <x-status-badge>Coming soon</x-status-badge>
            </div>
            <x-card title="Module unavailable" description="No simulated records or actions are shown. The module will be enabled after its approved workflow is implemented.">
                <a class="sp-button sp-button-secondary" href="{{ route('dashboard') }}">Return to dashboard</a>
            </x-card>
        @else
            @if($user->role?->code === 'system_administrator')
                <div class="sp-content-heading sp-dashboard-admin-heading">
                    <div>
                        <p class="sp-eyebrow">System Administrator</p>
                        <h2>Dashboard</h2>
                        <p class="sp-lede">Manage accounts and monitor system activity.</p>
                    </div>
                    @if(\App\Support\RoleNavigation::allows($user, 'request-monitoring'))
                        <div class="sp-dashboard-admin-actions">
                            <a class="sp-button sp-button-primary sp-dashboard-admin-primary" href="{{ route('approvals.index') }}">Open Request Monitoring</a>
                            <a class="sp-button sp-button-secondary sp-dashboard-admin-secondary" href="{{ route('resources.index') }}">View Resources</a>
                        </div>
                    @endif
                </div>
            @else
                <div class="sp-content-heading">
                    <div>
                        <div class="sp-dashboard-heading-meta">
                            <p class="sp-eyebrow">Dashboard</p>
                            <span class="sp-dashboard-role-badge">{{ $user->role?->name }}</span>
                        </div>
                        <h2>Good afternoon, {{ strtok($user->name, ' ') }}!</h2>
                        <p class="sp-lede">{{ $dashboard['roleDescription'] }}</p>
                    </div>
                </div>
            @endif

            @if(in_array($user->role?->code, ['student', 'adviser'], true))
                <div class="sp-dashboard-actions">
                    <a class="sp-button sp-button-primary" href="{{ route('requests.reservations.create') }}">+ New Reservation Request</a>
                </div>
            @endif

            @if(\App\Support\RoleNavigation::allows($user, 'approval-queue'))
                <div class="sp-dashboard-actions">
                    <a class="sp-button sp-button-primary sp-dashboard-approval-button" href="{{ route('approvals.index') }}">Open Approval Queue</a>
                </div>
            @endif

            @if($user->role?->code === 'system_administrator')
                <div class="sp-dashboard-admin-overview">
            @endif

            @php($studentRoleId = $user->role?->code === 'system_administrator' ? \App\Models\Role::where('code', 'student')->value('id') : null)
            <div class="sp-kpi-grid">
                @foreach($dashboard['cards'] as $card)
                    @if($user->role?->code === 'system_administrator')
                        @php($cardHref = match ($card['label']) {
                            'Active Users' => route('admin.users.index', ['status' => 'active']),
                            'Students' => route('admin.users.index', ['role_id' => $studentRoleId]),
                            'Inactive Users' => route('admin.users.index', ['status' => 'inactive']),
                            'Pending Deactivation Requests' => route('admin.deactivation-requests.index'),
                            default => route('admin.users.index'),
                        })
                        @if($card['label'] === 'Total Users')
                            <x-kpi-card :label="$card['label']" :value="$card['value']" :dashboard="true" :href="$cardHref" title="Includes System Administrators alongside Students and Personnel." />
                        @else
                            <x-kpi-card :label="$card['label']" :value="$card['value']" :dashboard="true" :href="$cardHref" />
                        @endif
                    @else
                        <x-kpi-card :label="$card['label']" :value="$card['value']" :dashboard="true" />
                    @endif
                @endforeach
            </div>

            @php($dashboardCalendarRoute = in_array($user->role?->code, ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'], true) ? 'schedule' : 'calendar')
            <section class="sp-card sp-dashboard-calendar" aria-label="Calendar schedule">
                <iframe
                    src="{{ route($dashboardCalendarRoute, ['embed' => 1]) }}"
                    title="Interactive calendar schedule"
                    loading="eager"
                ></iframe>
            </section>

            @if($user->role?->code === 'system_administrator')
                </div>
            @endif

            @if($dashboard['upcoming']->isNotEmpty())
                @php($upcoming = $dashboard['upcoming']->first())
                <section class="sp-upcoming-card">
                    <div>
                        <p class="sp-eyebrow">Upcoming {{ $upcoming->status === 'Approved' ? 'approved activity' : 'activity · pending approval' }}</p>
                        <h2>{{ $upcoming->title ?: 'Untitled request' }}</h2>
                        <p>{{ $upcoming->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }} · {{ $upcoming->facilityResource?->name ?? 'Equipment request' }}</p>
                    </div>
                    <x-status-badge tone="success">{{ $upcoming->status }}</x-status-badge>
                </section>
            @endif

            @if($user->role?->code !== 'system_administrator')
                <div class="sp-content-grid">
                    <x-card
                        :title="$user->role?->code === 'student' ? 'Recent requests' : 'Recent approval activity'"
                        :description="$dashboard['hasWorkflowData'] ? 'Records visible to this account.' : 'Real request workflows are not yet populated.'"
                    >
                        @if($dashboard['requests']->isEmpty())
                            <div class="sp-dashboard-empty" role="status">
                                <span class="sp-dashboard-empty-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l4 4v14H6V3h1Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                                </span>
                                <span class="sp-dashboard-empty-copy">
                                    <strong>No requests yet</strong>
                                    <p>No authorized request records are available.</p>
                                </span>
                            </div>
                        @else
                            <div class="sp-module-list">
                                @foreach($dashboard['requests'] as $request)
                                    <div>
                                        <span>
                                            <a href="{{ route('requests.show', $request) }}"><strong>{{ $request->title ?: 'Untitled request' }}</strong></a>
                                            <small>{{ $request->public_reference }} · {{ $request->type }}</small>
                                        </span>
                                        <x-status-badge>{{ $request->status }}</x-status-badge>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </x-card>

                    <x-card title="Recent notifications">
                        <div class="sp-module-list">
                            @forelse($dashboard['notifications'] as $notification)
                                @php($notificationDestination = \App\Support\NotificationDestination::for($notification, auth()->user()))
                                <div>
                                    <span>
                                        <strong>{{ data_get($notification->data, 'title', $notification->type) }}</strong>
                                        <small>{{ data_get($notification->data, 'text', 'Notification available in the application.') }}</small>
                                    </span>
                                    @if($notificationDestination)
                                        <a href="{{ $notificationDestination }}">Open</a>
                                    @endif
                                </div>
                            @empty
                                <div class="sp-dashboard-empty" role="status">
                                    <span class="sp-dashboard-empty-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>
                                    </span>
                                    <span class="sp-dashboard-empty-copy">
                                        <strong>No notifications</strong>
                                        <p>You are all caught up.</p>
                                    </span>
                                </div>
                            @endforelse
                        </div>
                        <a class="sp-button sp-button-secondary" href="{{ route('notifications.index') }}">View all notifications</a>
                    </x-card>
                </div>

                <x-card title="Upcoming activities" description="Only visible records with submitted, pending approval, or approved status are shown.">
                    <div class="sp-table-wrap">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dashboard['upcoming'] as $request)
                                    <tr>
                                        <td>{{ $request->title ?: 'Untitled request' }}</td>
                                        <td>{{ $request->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
                                        <td>{{ $request->ends_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
                                        <td><x-status-badge>{{ $request->status }}</x-status-badge></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="sp-dashboard-empty" role="status">
                                                <span class="sp-dashboard-empty-icon" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18M8 13h3M8 17h6"/></svg>
                                                </span>
                                                <span class="sp-dashboard-empty-copy">
                                                    <strong>No upcoming activities</strong>
                                                    <p>No authorized upcoming activity records are available.</p>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-card>
            @endif
        @endif
    </div>
</x-layouts.app>
