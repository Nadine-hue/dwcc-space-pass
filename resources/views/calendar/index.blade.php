<x-layouts.app :title="$isSchedule ? 'Institutional schedule' : 'Calendar'">
    @push('styles')
        <style>
            .sp-embedded-calendar-body .sp-calendar-embed-main {
                max-width: none;
                padding: 0.75rem;
            }

            .sp-embedded-calendar-body .dwcc-calendar-scope .sp-calendar-layout {
                width: 100%;
                max-width: none;
                margin: 0;
                grid-template-columns: minmax(0, 7fr) minmax(0, 3fr);
            }

            .dwcc-calendar-scope {
                --dwcc-calendar-forest: #1E3A2F;
                --dwcc-calendar-sage: #e8f3ee;
                --dwcc-calendar-sage-soft: #f4f8f5;
                --dwcc-calendar-white: #ffffff;
                --dwcc-calendar-border: #e2e8f0;
                --dwcc-calendar-muted: #64748b;
                --dwcc-calendar-temporary: #f97316;
                --dwcc-calendar-temporary-bg: #fff7ed;
                --dwcc-calendar-confirmed: #15803d;
                --dwcc-calendar-confirmed-bg: #ecfdf3;
                --dwcc-calendar-priority: #eab308;
                --dwcc-calendar-priority-bg: #fefce8;
                --dwcc-calendar-unavailable: #dc2626;
                --dwcc-calendar-unavailable-bg: #fef2f2;
                color: var(--dwcc-calendar-forest);
            }

            .dwcc-calendar-scope .sp-calendar-layout {
                width: 100%;
                max-width: none;
                margin: 0;
                grid-template-columns: minmax(0, 7fr) minmax(0, 3fr);
                align-items: start;
                gap: 1rem;
            }

            .dwcc-calendar-scope .sp-card.sp-calendar-card,
            .dwcc-calendar-scope .sp-calendar-selected-sidebar {
                width: 100%;
                min-width: 0;
                border: 1px solid var(--dwcc-calendar-border);
                border-radius: 0.75rem;
                box-shadow: none;
            }

            .dwcc-calendar-scope .dwcc-calendar-schedule-column {
                display: grid;
                min-width: 0;
                align-self: start;
            }

            .dwcc-calendar-scope .sp-card.sp-calendar-card {
                overflow: visible;
                padding: 1rem;
            }

            .dwcc-calendar-scope .sp-calendar-heading {
                display: block;
                margin-bottom: 0.9rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-toolbar {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 0.75rem;
                width: 100%;
                min-width: 0;
            }

            .dwcc-calendar-scope .dwcc-calendar-controls {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 0.625rem;
                width: 100%;
                min-width: 0;
            }

            .dwcc-calendar-scope .dwcc-calendar-period-picker {
                display: flex;
                flex: 0 0 auto;
                align-items: center;
                margin: 0;
            }

            .dwcc-calendar-scope .dwcc-calendar-period-picker input[type="month"] {
                box-sizing: border-box;
                width: 11rem;
                min-width: 11rem;
                max-width: 100%;
                min-height: 2.45rem;
                border: 1px solid var(--dwcc-calendar-border);
                border-radius: 0.5rem;
                padding: 0.45rem 0.65rem;
                background: var(--dwcc-calendar-white);
                color: var(--dwcc-calendar-forest);
                font: inherit;
                font-size: 0.8rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-selected-heading p {
                margin: 0.2rem 0 0;
                color: var(--dwcc-calendar-muted);
                font-size: 0.75rem;
                line-height: 1.4;
            }

            .dwcc-calendar-scope .dwcc-calendar-period-picker button {
                min-height: 2.45rem;
                border: 1px solid var(--dwcc-calendar-border);
                border-radius: 0.5rem;
                padding: 0 0.7rem;
                background: var(--dwcc-calendar-white);
                color: var(--dwcc-calendar-forest);
                font: inherit;
                font-size: 0.78rem;
                font-weight: 700;
                cursor: pointer;
            }

            .dwcc-calendar-scope .dwcc-calendar-period-picker button:hover {
                border-color: #fdba74;
                background: #fff7ed;
                color: #c2410c;
            }

            .dwcc-calendar-scope .dwcc-calendar-read-only {
                margin: 0;
                color: var(--dwcc-calendar-muted);
                font-size: 0.75rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-schedule-column > .dwcc-calendar-read-only {
                margin-top: 0.75rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-toolbar-form {
                display: flex;
                flex: 0 1 auto;
                align-items: center;
                min-width: 0;
                margin: 0;
            }

            .dwcc-calendar-scope .dwcc-calendar-toolbar-form label {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                color: var(--dwcc-calendar-muted);
                font-size: 0.75rem;
                font-weight: 700;
                white-space: nowrap;
            }

            .dwcc-calendar-scope .dwcc-calendar-toolbar-form select {
                width: auto;
                max-width: 15rem;
                min-width: 9rem;
                min-height: 2.45rem;
                border: 1px solid var(--dwcc-calendar-border);
                border-radius: 0.5rem;
                padding: 0.45rem 0.65rem;
                background: var(--dwcc-calendar-white);
                color: var(--dwcc-calendar-forest);
                font: inherit;
                font-size: 0.8rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-toolbar-form select:hover {
                border-color: #fdba74;
            }

            .dwcc-calendar-scope #calendar-status-filter {
                min-width: 13rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-toolbar-form select:focus-visible {
                outline: 2px solid var(--dwcc-calendar-forest);
                outline-offset: 2px;
            }

            .dwcc-calendar-scope .sp-calendar-legend {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 0.5rem 1rem;
                margin: 0;
                color: var(--dwcc-calendar-muted);
                font-size: 0.875rem;
                font-weight: 600;
            }

            .dwcc-calendar-scope .sp-calendar-legend span {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
            }

            .dwcc-calendar-scope .sp-calendar-legend i {
                width: 0.75rem;
                height: 0.75rem;
                flex: 0 0 0.75rem;
                border-radius: 50%;
                background: var(--dwcc-calendar-forest);
            }

            .dwcc-calendar-scope .sp-calendar-legend i.is-temporary {
                background: var(--dwcc-calendar-temporary);
            }

            .dwcc-calendar-scope .sp-calendar-legend i.is-confirmed {
                background: var(--dwcc-calendar-confirmed);
            }

            .dwcc-calendar-scope .sp-calendar-legend i.is-priority {
                background: var(--dwcc-calendar-priority);
            }

            .dwcc-calendar-scope .sp-calendar-legend i.is-unavailable {
                background: var(--dwcc-calendar-unavailable);
            }

            .dwcc-calendar-scope .sp-calendar-scroll {
                height: auto;
                max-height: none;
                width: 100%;
                overflow-x: visible;
                overflow-y: visible;
            }

            .dwcc-calendar-scope .sp-calendar-grid-month {
                height: auto;
                min-width: 0;
            }

            .dwcc-calendar-scope .sp-calendar-timeline.is-weekly {
                min-width: 0;
            }

            .dwcc-calendar-scope .sp-calendar-day {
                min-height: 88px;
                height: auto;
            }

            .dwcc-calendar-scope .sp-calendar-day.has-occupied-events {
                background: var(--dwcc-calendar-sage-soft);
                box-shadow: inset 4px 0 0 var(--dwcc-calendar-forest);
            }

            .dwcc-calendar-scope .sp-calendar-day.has-occupied-events.is-outside {
                background: #f7f9f7;
                box-shadow: inset 4px 0 0 #8ba698;
            }

            .dwcc-calendar-scope .sp-calendar-day.is-today {
                background: var(--dwcc-calendar-white);
                box-shadow: none;
            }

            .dwcc-calendar-scope .sp-calendar-day.is-selected {
                background: var(--dwcc-calendar-sage-soft);
                box-shadow: none;
            }

            .dwcc-calendar-scope .sp-calendar-day-number {
                border: 1px solid transparent;
                transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
            }

            .dwcc-calendar-scope .sp-calendar-day-number:hover,
            .dwcc-calendar-scope .sp-calendar-day-number:focus-visible,
            .dwcc-calendar-scope .sp-calendar-timeline-heading:hover,
            .dwcc-calendar-scope .sp-calendar-timeline-heading:focus-visible {
                border-color: #f97316;
                background: #fff7ed;
                color: #ea580c;
            }

            .dwcc-calendar-scope .sp-calendar-selected-sidebar {
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            .dwcc-calendar-scope .sp-calendar-selected-sidebar:hover {
                border-color: #f97316;
                box-shadow: 0 0 0 2px rgb(249 115 22 / 0.3);
            }

            .dwcc-calendar-scope .sp-calendar-day.is-today .sp-calendar-day-number {
                border-radius: 50%;
                background: var(--dwcc-calendar-forest);
                color: var(--dwcc-calendar-white);
            }

            .dwcc-calendar-scope .sp-calendar-day.is-selected .sp-calendar-day-number {
                border-radius: 50%;
                background: var(--dwcc-calendar-forest);
                color: var(--dwcc-calendar-white);
            }

            .dwcc-calendar-scope .sp-calendar-day-events {
                display: grid;
                gap: 0.25rem;
                max-height: none;
                overflow: visible;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip {
                display: grid;
                min-width: 0;
                gap: 0.1rem;
                border-left: 3px solid var(--dwcc-calendar-forest);
                border-radius: 0.35rem;
                padding: 0.3rem 0.4rem;
                background: var(--dwcc-calendar-sage);
                color: var(--dwcc-calendar-forest);
                line-height: 1.25;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-request {
                border-left-color: var(--dwcc-calendar-confirmed);
                background: var(--dwcc-calendar-confirmed-bg);
                color: #14532d;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-temporary-reservation {
                border-left-color: var(--dwcc-calendar-temporary);
                background: var(--dwcc-calendar-temporary-bg);
                color: #9a3412;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-confirmed {
                border-left-color: var(--dwcc-calendar-confirmed);
                background: var(--dwcc-calendar-confirmed-bg);
                color: #14532d;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-schedule {
                border-left-color: var(--dwcc-calendar-priority);
                background: var(--dwcc-calendar-priority-bg);
                color: #713f12;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-institutional-priority {
                border-left-color: var(--dwcc-calendar-priority);
                background: var(--dwcc-calendar-priority-bg);
                color: #713f12;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-unavailability {
                border-left-color: var(--dwcc-calendar-unavailable);
                background: var(--dwcc-calendar-unavailable-bg);
                color: #991b1b;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip.is-unavailable {
                border-left-color: var(--dwcc-calendar-unavailable);
                background: var(--dwcc-calendar-unavailable-bg);
                color: #991b1b;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip strong,
            .dwcc-calendar-scope .sp-calendar-event-chip span,
            .dwcc-calendar-scope .sp-calendar-event-chip small {
                display: block;
                min-width: 0;
                margin: 0;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip strong {
                font-size: 0.68rem;
                font-weight: 700;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip span {
                font-size: 0.62rem;
                opacity: 0.88;
            }

            .dwcc-calendar-scope .sp-calendar-event-chip small {
                color: var(--dwcc-calendar-muted);
                font-size: 0.6rem;
            }

            .dwcc-calendar-scope .sp-calendar-selected-sidebar {
                position: static;
                top: 1.5rem;
                max-height: none;
                overflow: visible;
                align-self: start;
            }

            .dwcc-calendar-scope .dwcc-calendar-selected-heading h2 {
                margin: 0;
                color: var(--dwcc-calendar-forest);
                font-size: 1rem;
            }

            .dwcc-calendar-scope .dwcc-calendar-empty-state {
                display: grid;
                justify-items: start;
                gap: 0.75rem;
                color: var(--dwcc-calendar-muted);
                font-size: 0.82rem;
                line-height: 1.5;
            }

            .dwcc-calendar-scope .dwcc-calendar-empty-state p {
                margin: 0;
            }

            .dwcc-calendar-scope .sp-calendar-selected-event {
                border: 1px solid var(--dwcc-calendar-border);
                border-left: 3px solid var(--dwcc-calendar-forest);
                border-radius: 0.6rem;
                margin-top: 0.65rem;
                padding: 0.7rem;
                background: var(--dwcc-calendar-white);
            }

            .dwcc-calendar-scope .sp-calendar-selected-event.is-schedule {
                border-left-color: var(--dwcc-calendar-priority);
            }

            .dwcc-calendar-scope .sp-calendar-selected-event.is-temporary-reservation {
                border-left-color: var(--dwcc-calendar-temporary);
            }

            .dwcc-calendar-scope .sp-calendar-selected-event.is-confirmed {
                border-left-color: var(--dwcc-calendar-confirmed);
            }

            .dwcc-calendar-scope .sp-calendar-selected-event.is-institutional-priority {
                border-left-color: var(--dwcc-calendar-priority);
            }

            .dwcc-calendar-scope .sp-calendar-selected-event.is-unavailability,
            .dwcc-calendar-scope .sp-calendar-selected-event.is-unavailable {
                border-left-color: var(--dwcc-calendar-unavailable);
            }

            .dwcc-calendar-scope .sp-calendar-selected-event strong,
            .dwcc-calendar-scope .sp-calendar-selected-event div,
            .dwcc-calendar-scope .sp-calendar-selected-event small {
                display: block;
            }

            .dwcc-calendar-scope .sp-calendar-selected-event strong {
                color: var(--dwcc-calendar-forest);
                font-size: 0.85rem;
            }

            .dwcc-calendar-scope .sp-calendar-selected-event div,
            .dwcc-calendar-scope .sp-calendar-selected-event small {
                margin-top: 0.2rem;
                color: var(--dwcc-calendar-muted);
                font-size: 0.75rem;
            }

            .dwcc-calendar-scope .sp-calendar-selected-event small {
                font-size: 0.7rem;
            }

            .dwcc-calendar-scope .sp-calendar-day-number:focus-visible,
            .dwcc-calendar-scope .sp-calendar-timeline-heading:focus-visible {
                outline: 2px solid var(--dwcc-calendar-forest);
                outline-offset: 2px;
            }

            .dwcc-calendar-scope .sp-calendar-timeline-heading.is-selected {
                outline: 2px solid var(--dwcc-calendar-forest);
                outline-offset: -2px;
            }

            @media (min-width: 70.001rem) {
                .dwcc-calendar-scope .sp-calendar-selected-sidebar {
                    position: sticky;
                }
            }

            @media (max-width: 70rem) {
                .dwcc-calendar-scope .sp-calendar-selected-sidebar {
                    position: static;
                }
            }

            @media (max-width: 58rem) {
                .sp-embedded-calendar-body .dwcc-calendar-scope .sp-calendar-layout,
                .dwcc-calendar-scope .sp-calendar-layout {
                    grid-template-columns: minmax(0, 1fr);
                }

                .dwcc-calendar-scope .dwcc-calendar-controls { justify-content: flex-start; }
            }

            @media (max-width: 38rem) {
                .dwcc-calendar-scope .dwcc-calendar-toolbar-form {
                    flex: 1 1 10rem;
                }

                .dwcc-calendar-scope .dwcc-calendar-toolbar-form select {
                    width: 100%;
                    max-width: 100%;
                }

                .dwcc-calendar-scope .dwcc-calendar-period-picker {
                    flex: 1 1 11rem;
                }

                .dwcc-calendar-scope .dwcc-calendar-period-picker input[type="month"] {
                    width: 11rem;
                    min-width: 11rem;
                }
            }
        </style>
    @endpush

    @php
        $calendarRoute = request()->routeIs('schedule') ? 'schedule' : 'calendar';
        $isEmbeddedCalendar = request()->routeIs('calendar', 'schedule') && request()->boolean('embed');
        $calendarYear = now(config('reservations.timezone'))->year;
        $calendarYearOptions = range(min(2000, $month->year), max($calendarYear + 5, $month->year));
        $periodLabel = match ($viewMode) {
            'weekly' => $calendarStart->format('M j, Y').' – '.$calendarStart->addDays(6)->format('M j, Y'),
            'daily' => $date->format('l, F j, Y'),
            default => $month->format('F Y'),
        };

        $weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        $calendarDays = [];
        $calendarDay = $calendarStart->copy();
        while ($calendarDay->lessThan($calendarEnd)) {
            $calendarDays[] = $calendarDay;
            $calendarDay = $calendarDay->addDay();
        }

        $visibleDayCount = $viewMode === 'daily' ? 1 : 7;
        $timelineDays = [];
        for ($dayIndex = 0; $dayIndex < $visibleDayCount; $dayIndex++) {
            $timelineDays[] = $calendarStart->addDays($dayIndex);
        }
        $calendarHours = range(0, 23);

        $selectedDayEvents = $events->filter(fn ($event) =>
            $event['starts_at']->lessThan($date->addDay()) && $event['ends_at']->greaterThan($date)
        )->sortBy('starts_at')->values();
        $selectedDateIsPast = $date->startOfDay()->lessThan(now(config('reservations.timezone'))->startOfDay());
    @endphp

    <div class="dwcc-calendar-scope">
    @if (session('status'))
        <div class="sp-notice sp-notice-success" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="sp-notice sp-notice-error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="sp-calendar-layout">
        <section class="sp-card sp-calendar-card" aria-label="Calendar schedule">
        <div class="sp-card-heading sp-calendar-heading">
            <div class="dwcc-calendar-toolbar">
                <div class="sp-calendar-legend" aria-label="Schedule states">
                    <span><i class="is-confirmed"></i>Confirmed</span>
                    <span><i class="is-temporary"></i>Temporary reservation</span>
                    <span><i class="is-priority"></i>Institutional priority</span>
                    <span><i class="is-unavailable"></i>Unavailable</span>
                </div>
                <div class="dwcc-calendar-controls flex flex-wrap items-center gap-2.5 w-full">
                    <form method="GET" action="{{ route($calendarRoute) }}" class="dwcc-calendar-period-picker" data-calendar-period-form data-auto-submit>
                        @if ($isEmbeddedCalendar)<input type="hidden" name="embed" value="1">@endif
                        <input type="hidden" name="view" value="{{ $viewMode }}">
                        <input class="sp-calendar-control" type="month" name="month" value="{{ $month->format('Y-m') }}" aria-label="Choose calendar month" data-calendar-period-value>
                        <input type="hidden" value="{{ $month->format('m') }}" data-calendar-month>
                        <input type="hidden" value="{{ $month->format('Y') }}" data-calendar-year>
                        <input type="hidden" name="resource_id" value="{{ $selectedResource }}">
                        <input type="hidden" name="mode" value="{{ $mode }}">
                        <input type="hidden" name="status_filter" value="{{ $statusFilter }}">
                    </form>

                @if (count($modes) > 1)
                    <form method="GET" action="{{ route($calendarRoute) }}" class="dwcc-calendar-toolbar-form">
                        @if ($isEmbeddedCalendar)<input type="hidden" name="embed" value="1">@endif
                        <input type="hidden" name="view" value="{{ $viewMode }}">
                        <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                        <input type="hidden" name="status_filter" value="{{ $statusFilter }}">
                        <select class="sp-calendar-control" id="calendar-mode-filter" name="mode" aria-label="Schedule type" onchange="this.form.submit()">
                                @foreach ($modes as $availableMode)
                                    <option value="{{ $availableMode }}" {{ $mode === $availableMode ? 'selected' : '' }}>{{ $availableMode }}</option>
                                @endforeach
                        </select>
                    </form>
                @endif

                <form method="GET" action="{{ route($calendarRoute) }}" class="dwcc-calendar-toolbar-form">
                    @if ($isEmbeddedCalendar)<input type="hidden" name="embed" value="1">@endif
                    <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                    <input type="hidden" name="resource_id" value="{{ $selectedResource }}">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                    <input type="hidden" name="status_filter" value="{{ $statusFilter }}">
                        <select class="sp-calendar-control" id="calendar-view-picker" name="view" aria-label="Calendar view" onchange="this.form.submit()">
                            <option value="monthly" {{ $viewMode === 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="weekly" {{ $viewMode === 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="daily" {{ $viewMode === 'daily' ? 'selected' : '' }}>Daily</option>
                        </select>
                </form>

                <form method="GET" action="{{ route($calendarRoute) }}" class="dwcc-calendar-toolbar-form">
                    @if ($isEmbeddedCalendar)<input type="hidden" name="embed" value="1">@endif
                    <input type="hidden" name="view" value="{{ $viewMode }}">
                    <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                    <input type="hidden" name="status_filter" value="{{ $statusFilter }}">
                        <select class="sp-calendar-control" id="calendar-resource-filter" name="resource_id" aria-label="Resource" onchange="this.form.submit()">
                            <option value="">All resources</option>
                            @foreach ($resources as $resource)
                                <option value="{{ $resource->id }}" {{ (int) $selectedResource === $resource->id ? 'selected' : '' }}>
                                    {{ $resource->name }} ({{ $resource->code }}) — {{ $resource->kind }}{{ $resource->active ? '' : ' — inactive' }}
                                </option>
                            @endforeach
                        </select>
                </form>
                <form method="GET" action="{{ route($calendarRoute) }}" class="dwcc-calendar-toolbar-form">
                    @if ($isEmbeddedCalendar)<input type="hidden" name="embed" value="1">@endif
                    <input type="hidden" name="view" value="{{ $viewMode }}">
                    <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                    <input type="hidden" name="resource_id" value="{{ $selectedResource }}">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                        <select class="sp-calendar-control" id="calendar-status-filter" name="status_filter" aria-label="Status" onchange="this.form.submit()">
                            @foreach ($statusFilterOptions as $filterOption)
                                @php
                                    $statusColor = match ($filterOption) {
                                        'Temporary reservation' => '#f97316',
                                        'Confirmed' => '#15803d',
                                        'Institutional priority' => '#eab308',
                                        'Unavailable' => '#dc2626',
                                        default => '#1E3A2F',
                                    };
                                    $hasStatusDot = in_array($filterOption, ['Temporary reservation', 'Confirmed', 'Institutional priority', 'Unavailable'], true);
                                @endphp
                                <option value="{{ $filterOption }}" style="color: {{ $statusColor }}" {{ $statusFilter === $filterOption ? 'selected' : '' }}>{{ $hasStatusDot ? '● ' : '' }}{{ $filterOption }}</option>
                            @endforeach
                        </select>
                </form>
            </div>
        </div>

        @if ($viewMode === 'monthly')
            <div class="sp-calendar-scroll" tabindex="0" aria-label="Monthly calendar">
                <div class="sp-calendar-grid-month" role="grid" aria-label="{{ $periodLabel }} calendar">
                    @foreach ($weekdays as $weekday)
                        <div class="sp-calendar-weekday" role="columnheader">
                            {{ $weekday }}
                        </div>
                    @endforeach

                    @foreach ($calendarDays as $day)
                        @php
                            $dayEvents = $events->filter(fn ($event) =>
                                $event['starts_at']->lessThan($day->addDay()) && $event['ends_at']->greaterThan($day)
                            );
                            $hasOccupiedEvents = $dayEvents->isNotEmpty();
                        @endphp

                        <div
                            class="sp-calendar-day {{ $day->month !== $month->month ? 'is-outside' : '' }} {{ $day->isToday() ? 'is-today' : '' }} {{ $day->isSameDay($date) ? 'is-selected' : '' }} {{ $hasOccupiedEvents ? 'has-occupied-events' : '' }}"
                            role="gridcell"
                        >
                            <a
                                class="sp-calendar-day-number"
                                href="{{ route($calendarRoute, ['view' => 'daily', 'date' => $day->format('Y-m-d'), 'resource_id' => $selectedResource, 'mode' => $mode, 'status_filter' => $statusFilter, 'embed' => $isEmbeddedCalendar ? 1 : null]) }}"
                                aria-label="{{ $day->format('l, F j, Y') }}, {{ $dayEvents->count() }} events. Open daily view"
                                @if ($day->isToday())
                                    aria-current="date"
                                @endif
                            >
                                {{ $day->day }}
                            </a>

                            <div class="sp-calendar-day-events">
                                @foreach ($dayEvents->take(2) as $event)
                                    @php
                                        $eventStart = $event['starts_at']->timezone(config('app.timezone'));
                                        $eventEnd = $event['ends_at']->timezone(config('app.timezone'));
                                        $eventTimeRange = $eventStart->isSameDay($eventEnd)
                                            ? $eventStart->format('g:i A').' – '.$eventEnd->format('g:i A')
                                            : $eventStart->format('M j, g:i A').' – '.$eventEnd->format('M j, g:i A');
                                        $eventTitle = $event['title'] ?: ($event['type'] === 'unavailability' ? 'Unavailable' : 'Booked');
                                        $eventVisualClass = match (strtolower((string) $event['status'])) {
                                            'submitted', 'pending approval', 'awaiting requester decision', 'temporary reservation' => 'is-temporary-reservation',
                                            'approved', 'booked', 'confirmed', 'completed' => 'is-confirmed',
                                            'institutional priority' => 'is-institutional-priority',
                                            'unavailable' => 'is-unavailable',
                                            default => '',
                                        };
                                    @endphp
                                    <div
                                        class="sp-calendar-event-chip is-{{ $event['type'] }} {{ $eventVisualClass }}"
                                        title="{{ $eventTitle }} — {{ $event['resource'] }} — {{ $eventTimeRange }}"
                                    >
                                        <strong>{{ $eventTitle }}</strong>
                                        <span>{{ $event['resource'] }}</span>
                                        <small class="dwcc-calendar-event-time">{{ $eventTimeRange }}</small>
                                    </div>
                                @endforeach

                                @if ($dayEvents->count() > 2)
                                    <a
                                        class="sp-calendar-more"
                                        href="{{ route($calendarRoute, ['view' => 'daily', 'date' => $day->format('Y-m-d'), 'resource_id' => $selectedResource, 'mode' => $mode, 'status_filter' => $statusFilter, 'embed' => $isEmbeddedCalendar ? 1 : null]) }}"
                                    >
                                        +{{ $dayEvents->count() - 2 }} more · open day
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div
                class="sp-calendar-scroll"
                tabindex="0"
                aria-label="{{ ucfirst($viewMode) }} calendar"
            >
                <div
                    class="sp-calendar-timeline {{ $viewMode === 'daily' ? 'is-daily' : 'is-weekly' }}"
                    style="--calendar-days: {{ $visibleDayCount }}"
                >
                    <div class="sp-calendar-time-heading">Time</div>

                    @foreach ($timelineDays as $day)
                        <a
                            class="sp-calendar-timeline-heading {{ $day->isToday() ? 'is-today' : '' }} {{ $day->isSameDay($date) ? 'is-selected' : '' }}"
                            href="{{ route($calendarRoute, ['view' => 'daily', 'date' => $day->format('Y-m-d'), 'resource_id' => $selectedResource, 'mode' => $mode, 'status_filter' => $statusFilter, 'embed' => $isEmbeddedCalendar ? 1 : null]) }}"
                            @if ($day->isToday())
                                aria-current="date"
                            @endif
                        >
                            {{ $day->format('D j M') }}
                        </a>
                    @endforeach

                    @foreach ($calendarHours as $hour)
                        <div id="calendar-hour-{{ sprintf('%02d', $hour) }}" class="sp-calendar-hour">
                            {{ $calendarStart->startOfDay()->addHours($hour)->format('g A') }}
                        </div>

                        @foreach ($timelineDays as $day)
                            @php
                                $slot = $day->startOfDay()->addHours($hour);
                                $slotEvents = $events->filter(fn ($event) =>
                                    $event['starts_at']->lessThan($slot->addHour())
                                    && $event['ends_at']->greaterThan($slot)
                                    && (
                                        $event['starts_at']->greaterThanOrEqualTo($slot)
                                        || ($hour === 0 && $event['starts_at']->lessThan($slot))
                                    )
                                );
                            @endphp

                            <div class="sp-calendar-slot" aria-label="{{ $slot->format('l, F j, Y g A') }}">
                                @foreach ($slotEvents as $event)
                                    @php
                                        $eventStart = $event['starts_at']->timezone(config('app.timezone'));
                                        $eventEnd = $event['ends_at']->timezone(config('app.timezone'));
                                        $eventTimeRange = $eventStart->isSameDay($eventEnd)
                                            ? $eventStart->format('g:i A').' – '.$eventEnd->format('g:i A')
                                            : $eventStart->format('M j, g:i A').' – '.$eventEnd->format('M j, g:i A');
                                        $eventTitle = $event['title'] ?: ($event['type'] === 'unavailability' ? 'Unavailable' : 'Booked');
                                        $eventStatus = $event['status'];
                                        $eventVisualClass = match (strtolower((string) $event['status'])) {
                                            'submitted', 'pending approval', 'awaiting requester decision', 'temporary reservation' => 'is-temporary-reservation',
                                            'approved', 'booked', 'confirmed', 'completed' => 'is-confirmed',
                                            'institutional priority' => 'is-institutional-priority',
                                            'unavailable' => 'is-unavailable',
                                            default => '',
                                        };
                                    @endphp
                                    <div class="sp-calendar-event-chip is-{{ $event['type'] }} {{ $eventVisualClass }}" title="{{ $eventTitle }} — {{ $event['resource'] }} — {{ $eventTimeRange }}">
                                        <strong>{{ $eventTitle }}</strong>
                                        <span>{{ $event['resource'] }} · {{ $eventStatus }}</span>
                                        <small class="dwcc-calendar-event-time">{{ $eventTimeRange }}</small>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endif

        </section>

        <div class="dwcc-calendar-schedule-column">
            <aside class="sp-card sp-calendar-selected-sidebar" aria-labelledby="selected-date-title">
                <div class="sp-card-heading dwcc-calendar-selected-heading">
                    <div>
                        <h2 id="selected-date-title">Selected-date activity</h2>
                        <p>{{ $date->format('l, F j, Y') }}</p>
                    </div>
                </div>

                @if ($selectedDayEvents->isEmpty())
                    <div class="dwcc-calendar-empty-state">
                        <p>No registered activities or blocked periods for this date.</p>
                    </div>
                @else
                    @foreach ($selectedDayEvents as $event)
                        @php
                            $eventStart = $event['starts_at']->timezone(config('app.timezone'));
                            $eventEnd = $event['ends_at']->timezone(config('app.timezone'));
                            $eventTimeRange = $eventStart->isSameDay($eventEnd)
                                ? $eventStart->format('g:i A').' – '.$eventEnd->format('g:i A')
                                : $eventStart->format('M j, g:i A').' – '.$eventEnd->format('M j, g:i A');
                            $eventTitle = $event['title'] ?: ($event['type'] === 'unavailability' ? 'Unavailable' : 'Booked');
                            $eventStatus = $event['status'];
                            $eventVisualClass = match (strtolower((string) $event['status'])) {
                                'submitted', 'pending approval', 'awaiting requester decision', 'temporary reservation' => 'is-temporary-reservation',
                                'approved', 'booked', 'confirmed', 'completed' => 'is-confirmed',
                                'institutional priority' => 'is-institutional-priority',
                                'unavailable' => 'is-unavailable',
                                default => '',
                            };
                        @endphp
                        <article class="sp-calendar-selected-event is-{{ $event['type'] }} {{ $eventVisualClass }}">
                            <strong>{{ $eventTitle }}</strong>
                            <div>{{ $event['resource'] }} · {{ $eventStatus }}</div>
                            <small>{{ $eventTimeRange }}</small>
                            @if (! empty($event['purpose']))
                                <small>Purpose: {{ $event['purpose'] }}</small>
                            @endif
                            @if (! empty($event['linked_equipment']))
                                <small>Linked equipment: {{ implode(', ', $event['linked_equipment']) }}</small>
                            @endif
                        </article>
                    @endforeach
                @endif
            </aside>

            @if ($canSchedule)
                @if ($selectedDateIsPast)
                    <p class="dwcc-calendar-read-only">Past dates are available for historical viewing only.</p>
                @else
                    <div class="dwcc-calendar-selected-actions mt-3 flex justify-end">
                        <button
                            class="sp-button sp-button-primary"
                            type="button"
                            data-schedule-modal-open
                            aria-haspopup="dialog"
                            aria-controls="schedule-form"
                        >
                            + Add Schedule Block
                        </button>
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if ($canSchedule)
        <dialog
            class="sp-confirm-dialog sp-schedule-form-card sp-schedule-block-dialog"
            id="schedule-form"
            data-schedule-block-dialog
            data-auto-open="{{ $errors->any() ? 'true' : 'false' }}"
            aria-labelledby="schedule-dialog-title"
        >
            <div class="sp-schedule-block-modal">
                <div class="sp-schedule-block-header">
                    <div>
                        <p class="sp-eyebrow">Schedule management</p>
                        <h2 id="schedule-dialog-title">Record institutional schedule block</h2>
                        <p>Only conflict-free periods on active facilities owned by your office may be recorded.</p>
                    </div>
                    <button class="sp-schedule-block-close" type="button" data-schedule-modal-close aria-label="Close dialog">&times;</button>
                </div>
                <p class="sp-help sp-schedule-block-guidance">
                    {{ config('reservations.guidance.institutional_priority') }}
                    School operating hours:
                    {{ config('reservations.operating_hours.opening') }}–{{ config('reservations.operating_hours.closing') }}
                    ({{ config('reservations.timezone') }}).
                </p>

                <form
                    method="POST"
                    action="{{ route('schedule.blocks.store', $isEmbeddedCalendar ? ['embed' => 1] : []) }}"
                    class="sp-form sp-form-grid"
                    data-availability-picker-form
                    data-availability-month-url="{{ route('schedule.availability.month') }}"
                    data-availability-url="{{ route('schedule.availability.preview') }}"
                    data-availability-timezone="{{ config('reservations.timezone') }}"
                >
                    @csrf

                    <label for="schedule-resource">Facility <span aria-hidden="true">*</span>
                        <select id="schedule-resource" name="resource_id" required>
                            <option value="">Select a facility</option>
                            @foreach ($scheduleResources as $resource)
                                <option
                                    value="{{ $resource->id }}"
                                    {{ old('resource_id') == $resource->id ? 'selected' : '' }}
                                >
                                    {{ $resource->name }} ({{ $resource->code }})
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label for="schedule-kind">Schedule kind <span aria-hidden="true">*</span>
                        <select id="schedule-kind" name="kind" required>
                            <option
                                value="Institutional Priority"
                                {{ old('kind', 'Institutional Priority') === 'Institutional Priority' ? 'selected' : '' }}
                            >
                                Institutional Priority
                            </option>
                            <option value="Unavailable" {{ old('kind') === 'Unavailable' ? 'selected' : '' }}>
                                Unavailable
                            </option>
                        </select>
                    </label>

                    <div
                        class="sp-form-full sp-schedule-fields"
                        data-schedule-fields
                        data-start-label="Start"
                        data-end-label="End"
                    >
                        <label for="schedule-starts-at">Start Date &amp; Time <span class="sp-required" aria-hidden="true">*</span>
                            <input
                                id="schedule-starts-at"
                                type="datetime-local"
                                name="starts_at"
                                value="{{ old('starts_at') }}"
                                max="2050-12-31T23:59"
                                step="60"
                                required
                            >
                        </label>
                        <label for="schedule-ends-at">End Date &amp; Time <span class="sp-required" aria-hidden="true">*</span>
                            <input
                                id="schedule-ends-at"
                                type="datetime-local"
                                name="ends_at"
                                value="{{ old('ends_at') }}"
                                max="2050-12-31T23:59"
                                step="60"
                                required
                            >
                        </label>
                    </div>

                    <p
                        class="sp-form-full sp-help sp-availability-feedback"
                        data-availability-feedback
                        role="status"
                        aria-live="polite"
                    >
                        Choose a facility and dates. Availability is checked when recording the block.
                    </p>

                    <label class="sp-form-full" for="schedule-title">Title <span class="sp-required" aria-hidden="true">*</span>
                        <input
                            id="schedule-title"
                            name="title"
                            value="{{ old('title') }}"
                            maxlength="255"
                            required
                            placeholder="e.g. DWCC Foundation Week"
                        >
                    </label>

                    <label class="sp-form-full" for="schedule-reason">Reason <span class="sp-required" aria-hidden="true">*</span>
                        <textarea
                            id="schedule-reason"
                            name="reason"
                            rows="3"
                            maxlength="5000"
                            required
                            placeholder="Explain the institutional need."
                        >{{ old('reason') }}</textarea>
                    </label>

                    <div class="sp-form-full sp-schedule-block-submit">
                        <button class="sp-button sp-button-secondary" type="button" data-schedule-modal-close>Cancel</button>
                        <button class="sp-button sp-button-primary" type="submit">Record schedule block</button>
                    </div>
                </form>
            </div>
        </dialog>
    @endif
    </div>
</x-layouts.app>