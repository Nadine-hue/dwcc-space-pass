<x-layouts.app :title="$isAdminReservationReport ? 'Reservation Reports' : (auth()->user()->role?->code === 'student' ? 'My Request Summary' : 'Reservation Reports')">
    @php
        $reportUser = auth()->user();
        $roleCode = $reportUser->role?->code;
        $reportHeading = $roleCode === 'student' ? 'My Request Summary' : 'Reservation Reports';
        $reportDescription = match ($roleCode) {
            'student' => 'View and export reports of your submitted requests.',
            'comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds' => 'View and export reservation reports within your assigned office.',
            'adviser', 'dean' => 'View and export reports for requests within your personal and school-related scope.',
            'vpa' => 'View and export reservation reports within your authorized review scope.',
            'system_administrator' => 'View and export authorized reservation reports across the institution.',
            default => 'View and export reports within your assigned reporting scope.',
        };
        $reportStatusDistribution = collect($chartData['statusDistribution'] ?? []);
        $reportMonthlyDistribution = collect($chartData['monthlyDistribution'] ?? []);
        $reportStatusTotal = (int) $reportStatusDistribution->sum('count');
        $reportStatusRadius = 78;
        $reportStatusCircumference = 2 * pi() * $reportStatusRadius;
        $reportStatusAccessibleLabel = $reportStatusDistribution
            ->map(fn (array $entry): string => $entry['status'].': '.(int) $entry['count'])
            ->implode(', ');
        $reportStatusColor = fn (string $status): string => match ($status) {
            'Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Appeal Pending' => '#c7982c',
            'Approved', 'Completed' => '#4c8061',
            'Rejected', 'Revoked' => '#b96b6b',
            'Returned for Revision' => '#c17c48',
            default => '#87958a',
        };
        $reportMonthlyMaximum = max(1, (int) $reportMonthlyDistribution->max('count'));
        $reportMonthlyAxisStep = $reportMonthlyMaximum <= 2 ? 1 : max(1, (int) ceil($reportMonthlyMaximum / 4));
        $reportMonthlyAxisMaximum = $reportMonthlyMaximum <= 2
            ? 2
            : (int) ceil($reportMonthlyMaximum / $reportMonthlyAxisStep) * $reportMonthlyAxisStep;
        $reportMonthlyChartWidth = max(480, $reportMonthlyDistribution->count() * 72 + 88);
        $reportMonthlyPlotLeft = 46;
        $reportMonthlyPlotRight = $reportMonthlyChartWidth - 12;
        $reportMonthlyPlotTop = 18;
        $reportMonthlyPlotBottom = 194;
        $reportMonthlyPlotHeight = $reportMonthlyPlotBottom - $reportMonthlyPlotTop;
        $reportMonthlyAccessibleLabel = $reportMonthlyDistribution
            ->map(fn (array $entry): string => $entry['month_label'].' '.$entry['year'].': '.(int) $entry['count'])
            ->implode(', ');
    @endphp

    <div class="sp-reservation-reports">
        <div class="sp-content-heading">
            <div>
                <p class="sp-eyebrow">{{ $roleCode === 'student' ? 'My requests' : ($isAdminReservationReport ? 'System Administrator' : 'Request reporting') }}</p>
                <h2>{{ $reportHeading }}</h2>
                <p class="sp-lede">{{ $reportDescription }}</p>
            </div>
            @if($isAdminReservationReport)
                <a class="sp-button sp-button-secondary" href="{{ route('admin.reports.system') }}">System Reports</a>
            @endif
        </div>

        <nav class="sp-report-tabs" aria-label="Report category">
            @foreach($types as $key => $label)
                <a class="sp-report-tab {{ $type === $key ? 'is-active' : '' }}"
                    href="{{ route($reportRoutes['index'], array_merge(collect($filters)->except(['type', 'page'])->all(), ['type' => $key])) }}"
                    @if($type === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="sp-kpi-grid sp-reservation-summary-grid" role="group" aria-label="Report summary">
            @foreach($summaryCards as $summaryCard)
                <x-kpi-card :label="$summaryCard['label']" :value="$summaryCard['value']" dashboard data-report-summary-card="{{ $summaryCard['key'] }}" />
            @endforeach
        </div>

        <x-card title="Report filters" class="sp-reservation-filter-card">
            <form method="get" action="{{ route($reportRoutes['index']) }}" class="sp-form sp-form-grid sp-reservation-filter-grid" data-filter-layout="{{ $roleCode === 'student' ? 'student' : 'authorized' }}">
                <input type="hidden" name="type" value="{{ $type }}">
                <label>Search
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                        placeholder="{{ $roleCode === 'student' ? 'Request ID or activity' : 'Request, activity, requester, equipment' }}">
                </label>
                <label>Status
                    <select name="status"><option value="">All statuses</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select>
                </label>
                @if($roleCode !== 'student')
                    <label>School
                        <select name="department"><option value="">All authorized schools</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected((string)($filters['department'] ?? '') === (string)$department->id)>{{ $department->name }}</option>@endforeach</select>
                    </label>
                @endif
                <label class="sp-report-resource-filter">Facility / Resource
                    <select name="resource"><option value="">All applicable resources</option>@foreach($resources as $resource)<option value="{{ $resource->id }}" @selected((string)($filters['resource'] ?? '') === (string)$resource->id)>{{ $resource->name }}</option>@endforeach</select>
                </label>
                <fieldset class="sp-report-date-range">
                    <legend>Reservation date</legend>
                    <label>Date from<input type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
                    <label>Date to<input type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
                </fieldset>
                <fieldset class="sp-report-time-range">
                    <legend>Reservation start time</legend>
                    <label>From<input type="time" name="after" value="{{ $filters['after'] ?? '' }}"></label>
                    <label>To<input type="time" name="before" value="{{ $filters['before'] ?? '' }}"></label>
                </fieldset>
                <div class="sp-form-full sp-inline-actions sp-report-filter-actions">
                    <button class="sp-button sp-button-primary" type="submit">Apply Filters</button>
                    <a class="sp-button sp-button-secondary" href="{{ route($reportRoutes['index'], ['type' => $type]) }}">Clear Filters</a>
                </div>
            </form>
        </x-card>

        <div class="sp-report-toolbar" aria-label="Report actions">
            <div class="sp-report-toolbar-actions">
                <a class="sp-button sp-button-primary" href="{{ route($reportRoutes['export'], $filters + ['type' => $type]) }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/></svg>Export CSV
                </a>
                <a class="sp-button sp-button-secondary" href="{{ route($reportRoutes['print'], $filters + ['type' => $type]) }}" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2M7 14h10v7H7z"/></svg>Print / Save as PDF
                </a>
            </div>
            <button class="sp-button sp-button-secondary sp-report-chart-toggle" type="button" data-report-chart-toggle aria-controls="report-charts" aria-pressed="true">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h16M6 16V9m6 7V5m6 11v-4"/></svg><span data-report-chart-toggle-label>Hide Charts</span>
            </button>
        </div>

        <div class="sp-report-trends sp-report-charts" id="report-charts">
            <x-card title="Request Status Distribution" class="sp-reservation-chart-card">
                @if($reportStatusDistribution->isEmpty() || $reportStatusTotal < 1)
                    <div class="sp-report-chart-empty"><strong>No matching requests</strong><span>No requests match the current report filters.</span></div>
                @else
                    <div class="sp-status-distribution">
                        <svg class="sp-report-status-chart" viewBox="0 0 220 220" role="img" aria-label="{{ $reportStatusAccessibleLabel }}">
                            <title>Request status distribution</title>
                            <desc>{{ $reportStatusTotal }} requests in the filtered dataset. The legend lists every recorded status.</desc>
                            <circle cx="110" cy="110" r="{{ $reportStatusRadius }}" fill="none" stroke="#edf2ec" stroke-width="28"/>
                            @php $reportStatusOffset = 0; @endphp
                            @foreach($reportStatusDistribution as $entry)
                                @php
                                    $statusValue = max(0, (int) $entry['count']);
                                    $statusSegmentLength = $reportStatusTotal > 0 ? ($statusValue / $reportStatusTotal) * $reportStatusCircumference : 0;
                                    $statusSegmentGap = max(.01, $reportStatusCircumference - $statusSegmentLength);
                                    $statusSegmentColor = $reportStatusColor($entry['status']);
                                @endphp
                                @if($statusValue > 0)
                                    <circle cx="110" cy="110" r="{{ $reportStatusRadius }}" fill="none" stroke="{{ $statusSegmentColor }}" stroke-width="28"
                                        stroke-dasharray="{{ number_format($statusSegmentLength, 3, '.', '') }} {{ number_format($statusSegmentGap, 3, '.', '') }}"
                                        stroke-dashoffset="-{{ number_format($reportStatusOffset, 3, '.', '') }}" transform="rotate(-90 110 110)">
                                        <title>{{ $entry['status'] }}: {{ $statusValue }}</title>
                                    </circle>
                                @endif
                                @php $reportStatusOffset += $statusSegmentLength; @endphp
                            @endforeach
                            <text x="110" y="105" text-anchor="middle" font-size="24" font-weight="700" fill="#254633">{{ $reportStatusTotal }}</text>
                            <text x="110" y="128" text-anchor="middle" font-size="11" fill="#657b6c">Total request{{ $reportStatusTotal === 1 ? '' : 's' }}</text>
                        </svg>
                        <ul class="sp-status-legend" aria-label="Request counts by status">
                            @foreach($reportStatusDistribution as $entry)
                                <li><span class="sp-status-legend-label"><i style="--status-color:{{ $reportStatusColor($entry['status']) }}" aria-hidden="true"></i>{{ $entry['status'] }}</span><strong>{{ (int) $entry['count'] }}</strong></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-card>

            <x-card title="Monthly Request Trend" :description="'Requests grouped by reservation start date. Period: '.($trendPeriod ?? 'No matching reservation dates')" class="sp-reservation-chart-card">
                @if($reportMonthlyDistribution->isEmpty())
                    <div class="sp-report-chart-empty"><strong>{{ $counts['matching'] === 0 ? 'No matching requests' : 'No reservation dates available' }}</strong><span>{{ $counts['matching'] === 0 ? 'No requests match the current report filters.' : 'Matching requests do not have reservation start dates to plot.' }}</span></div>
                @else
                    <div class="sp-report-month-chart-wrap">
                        <svg class="sp-reservation-month-chart" viewBox="0 0 {{ $reportMonthlyChartWidth }} 260" width="{{ $reportMonthlyChartWidth }}" height="260" role="img" aria-label="Monthly requests by reservation start date: {{ $reportMonthlyAccessibleLabel }}">
                            <title>Monthly requests by reservation start date</title>
                            <desc>Request counts from {{ $trendPeriod }}. Empty months in this period are shown as zero.</desc>
                            @for($gridValue = 0; $gridValue <= $reportMonthlyAxisMaximum; $gridValue += $reportMonthlyAxisStep)
                                @php $gridY = $reportMonthlyPlotBottom - ($gridValue / $reportMonthlyAxisMaximum * $reportMonthlyPlotHeight); @endphp
                                <line x1="{{ $reportMonthlyPlotLeft }}" y1="{{ $gridY }}" x2="{{ $reportMonthlyPlotRight }}" y2="{{ $gridY }}" stroke="#dce6dc" stroke-width="1"/>
                                <text x="{{ $reportMonthlyPlotLeft - 8 }}" y="{{ $gridY + 4 }}" text-anchor="end" font-size="11" fill="#52695a">{{ $gridValue }}</text>
                            @endfor
                            @foreach($reportMonthlyDistribution as $entry)
                                @php
                                    $monthCount = max(0, (int) $entry['count']);
                                    $monthStep = ($reportMonthlyPlotRight - $reportMonthlyPlotLeft) / max(1, $reportMonthlyDistribution->count());
                                    $monthBarWidth = min(40, $monthStep * .56);
                                    $monthBarHeight = $monthCount > 0 ? ($monthCount / $reportMonthlyAxisMaximum * $reportMonthlyPlotHeight) : 0;
                                    $monthBarX = $reportMonthlyPlotLeft + $loop->index * $monthStep + ($monthStep - $monthBarWidth) / 2;
                                    $monthBarY = $reportMonthlyPlotBottom - $monthBarHeight;
                                    $monthCenterX = $monthBarX + ($monthBarWidth / 2);
                                @endphp
                                @if($monthCount > 0)
                                    <rect x="{{ number_format($monthBarX, 2, '.', '') }}" y="{{ number_format($monthBarY, 2, '.', '') }}" width="{{ number_format($monthBarWidth, 2, '.', '') }}" height="{{ number_format($monthBarHeight, 2, '.', '') }}" rx="5" fill="#4c8061"><title>{{ $entry['month_label'] }} {{ $entry['year'] }}: {{ $monthCount }} requests</title></rect>
                                @endif
                                <text x="{{ number_format($monthCenterX, 2, '.', '') }}" y="{{ $monthCount > 0 ? max($reportMonthlyPlotTop + 12, $monthBarY - 7) : $reportMonthlyPlotBottom - 8 }}" text-anchor="middle" font-size="12" font-weight="700" fill="#254633">{{ $monthCount }}</text>
                                @if($reportMonthlyDistribution->count() <= 6)
                                    <text x="{{ number_format($monthCenterX, 2, '.', '') }}" y="224" text-anchor="middle" font-size="12" fill="#355343">{{ $entry['month_label'] }} {{ $entry['year'] }}</text>
                                @else
                                    <text x="{{ number_format($monthCenterX, 2, '.', '') }}" y="216" text-anchor="middle" font-size="12" fill="#355343">{{ $entry['month_label'] }}</text>
                                    <text x="{{ number_format($monthCenterX, 2, '.', '') }}" y="234" text-anchor="middle" font-size="11" fill="#657b6c">{{ $entry['year'] }}</text>
                                @endif
                            @endforeach
                        </svg>
                    </div>
                @endif
            </x-card>
        </div>

        <x-card title="Request details" :description="$counts['matching'].' matching records'" class="sp-reservation-request-details">
            <div class="sp-table-wrap"><table class="sp-table sp-reservation-request-table"><colgroup><col class="sp-request-col-id"><col class="sp-request-col-type"><col class="sp-request-col-applied"><col class="sp-request-col-activity"><col class="sp-request-col-school"><col class="sp-request-col-resource"><col class="sp-request-col-start"><col class="sp-request-col-end"><col class="sp-request-col-status"><col class="sp-request-col-stage"></colgroup><thead><tr>@foreach(\App\Services\ReservationReportService::COLUMNS as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
                <tbody>@forelse($paginator as $row)<tr>@foreach($row as $column => $cell)<td class="{{ match($column) { 0 => 'sp-report-request-id', 6, 7 => 'sp-report-request-datetime', 8 => 'sp-report-request-status', default => '' } }}">@if($column === 8)<x-status-badge>{{ $cell }}</x-status-badge>@else{{ $cell }}@endif</td>@endforeach</tr>@empty<tr><td colspan="10">No matching requests.</td></tr>@endforelse</tbody></table></div>
            @if($paginator->lastPage() > 1)
                <nav class="sp-inline-actions sp-report-pagination" aria-label="Report pages">
                    @if($paginator->previousPageUrl())<a class="sp-button sp-button-secondary" href="{{ $paginator->previousPageUrl() }}">Previous</a>@endif
                    <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
                    @if($paginator->nextPageUrl())<a class="sp-button sp-button-secondary" href="{{ $paginator->nextPageUrl() }}">Next</a>@endif
                </nav>
            @endif
        </x-card>

        @if($accountability->isNotEmpty())
            <x-card title="Borrowing, returns and incidents" description="Outstanding excludes returned and lost units.">
                <div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>Equipment</th><th>Item status</th><th>Approved</th><th>Returned</th><th>Damaged</th><th>Missing/Lost</th><th>Remaining to return</th><th>Expected return</th></tr></thead><tbody>
                    @foreach($accountability as $item)<tr><td>{{ $item['equipment'] }}</td><td>{{ $item['status'] }}</td><td>{{ $item['requested'] }}</td><td>{{ $item['returned'] }}</td><td>{{ $item['damaged'] }}</td><td>{{ $item['lost'] }}</td><td>{{ $item['outstanding'] }}</td><td>{{ $item['expected'] }}</td></tr>@endforeach
                </tbody></table></div>
            </x-card>
        @endif
    </div>
</x-layouts.app>
