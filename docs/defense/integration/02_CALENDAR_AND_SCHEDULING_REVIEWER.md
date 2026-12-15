# Calendar and scheduling reviewer

## Two related interfaces

1. The **campus calendar** (`GET /calendar`) and owner **schedule** (`GET /schedule`) are server-rendered [calendar.index](../../../resources/views/calendar/index.blade.php#L1) pages. [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) chooses monthly, weekly, or daily range from `view` and `date`/`month`, queries events, anonymizes titles where required, and returns Blade. The Previous/Today/Next links and view links in [calendar.index](../../../resources/views/calendar/index.blade.php#L25) cause **full page GET navigation**, not JSON fetches. The facility filter is a GET form ([calendar.index](../../../resources/views/calendar/index.blade.php#L20)).
2. The **request and block date pickers** use [app.js](../../../resources/js/app.js#L371) to fetch month and exact-time JSON from the four internal availability routes. They render selectable dates and half-hour suggestions in native JavaScript. The request form binds URLs in [requests/form.blade.php](../../../resources/views/requests/form.blade.php#L37); the schedule block form binds its URLs in [calendar.index](../../../resources/views/calendar/index.blade.php#L89).

This checkout uses Blade, native JavaScript `fetch()`/`AbortController`, and PHP Carbon. It does **not** show FullCalendar, Axios, Google Calendar API, Outlook Calendar API, or an `.ics` export in application dependencies/source. `fetch()` is a browser API; the four Laravel endpoints are internal JSON routes; iCalendar is a data exchange format and is not implemented. A calendar UI library would draw the calendar, while an external calendar API would exchange data with another provider.

## Data flow to explain at the panel

```mermaid
flowchart LR
 U[User opens picker] --> J[app.js fetch, session cookie]
 J --> R[web.php GET availability route]
 R --> M[auth, active, verified, role, throttle]
 M --> C[Month or Preview controller]
 C --> P[Gate and query validation]
 P --> S[AvailabilityMonthService / AvailabilityService]
 S --> D[(MySQL: resources, requests, items, restrictions, blocks, movements)]
 D --> S --> C --> X[JSON days, slots, or conflicts]
 X --> J --> V[Enabled dates, time slots, feedback]
```

For the campus calendar page, replace the JavaScript/JSON steps with [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) → MySQL queries → [calendar.index](../../../resources/views/calendar/index.blade.php#L36) HTML → navigation links. Its request events include `Submitted`, `Pending Approval`, `Approved`, and `Completed` for **display** ([CalendarController](../../../app/Http/Controllers/CalendarController.php#L57)). Display inclusion is different from availability blocking.

## Navigation, selection, and refresh

| Action | Actual behavior and evidence |
| --- | --- |
| Campus calendar previous/next/day/view/resource | Links or GET form reload HTML, preserving `view`, `date`, and `resource_id` ([view](../../../resources/views/calendar/index.blade.php#L20)); controller recalculates period and queries overlapping rows ([controller](../../../app/Http/Controllers/CalendarController.php#L28)). |
| Picker previous/next month or month/year change | [app.js](../../../resources/js/app.js#L661) changes month and calls `refresh`; `refresh` sends GET month JSON with `month`, `mode`, `kind`, selected resource/items/times ([app.js](../../../resources/js/app.js#L434)). |
| Select a day or time | Clicking a day selects the date; clicking a suggested time then checks that exact interval via preview GET before setting the field ([app.js](../../../resources/js/app.js#L460), [app.js](../../../resources/js/app.js#L504)). Unavailable month days/slots are disabled. |
| Change resource, quantity, kind, or time | Picker refresh and/or debounced exact preview; stale requests are aborted or ignored by version counter ([app.js](../../../resources/js/app.js#L289), [app.js](../../../resources/js/app.js#L445)). A visible available result is advisory. |
| Save block | POST `/schedule/blocks`; server validates again inside a DB transaction while locking the resource ([CalendarController::store](../../../app/Http/Controllers/CalendarController.php#L93)). |
| Submit request | [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31) locks request and actor, rechecks time and exact facility/equipment availability, then moves Draft to Pending Approval. Browser preview is not the final conflict guard. |

## Exact conflict rule

[ReservationInterval::overlaps](../../../app/Support/ReservationInterval.php#L45) uses `candidate.start < existing.end && candidate.end > existing.start`. These are **half-open intervals** `[start, end)`: 09:00–10:00 and 10:00–11:00 do not overlap; 09:00–10:01 and 10:00–11:00 do. End must be strictly later than start ([ReservationInterval](../../../app/Support/ReservationInterval.php#L12)). [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L23) checks same facility against requests in `Submitted`, `Pending Approval`, `Awaiting Requester Decision`, or `Approved` ([RequestStatus::BLOCKING](../../../app/Support/RequestStatus.php#L10)), active resource unavailability, and active institutional schedule blocks. It rejects inactive/wrong-kind resources. The facility request query filters status in MySQL, then checks exact interval overlap in PHP after rows are loaded ([AvailabilityService](../../../app/Services/AvailabilityService.php#L33)). Thus Draft, Cancelled, Revoked, Rejected, Expired, and Completed do not block **new reservations** under this policy; a completed past event can still be visible on the calendar.

Equipment is **quantity** based. [AvailabilityService::equipment](../../../app/Services/AvailabilityService.php#L54) computes outstanding borrowed units, overlapping reserved requests, and temporary restrictions. It finds the maximum simultaneous combined obligation (`combinedPeak`) rather than summing all bookings over the entire interval; available = `max(0, total - permanentUnavailable - outstandingBorrowed - combinedPeak)` ([AvailabilityService](../../../app/Services/AvailabilityService.php#L88)). Linked equipment follows the effective parent facility interval/status. Released units stop counting as future reserved units, while unreturned released units count as borrowed. Lost units are excluded from the outstanding borrowed calculation shown in source; inventory reconciliation also checks movement/incident integrity. The code rejects an inconsistent record rather than promising availability.

The month service checks school operating hours and actual resource boundaries, returning each day as available when **some** interval works; 30-minute `slots` are suggestions ([AvailabilityMonthService::evaluate](../../../app/Services/AvailabilityMonthService.php#L15), [dayCanContainChoice](../../../app/Services/AvailabilityMonthService.php#L54)). Arbitrary-minute input remains allowed. [ReservationTimePolicy::errors](../../../app/Support/ReservationTimePolicy.php#L9) rejects past times, out-of-hours times, reversed/equal endpoints, and ordinary Facility starts less than four calendar days ahead. Authorized COMLAB/ISSO Institutional Priority blocks get the short-notice exception. The configured timezone defaults to `Asia/Manila` ([reservations.php](../../../config/reservations.php#L5)); [ReservationInterval](../../../app/Support/ReservationInterval.php#L19) parses using app timezone. Institutional operating hours are documented as provisional in configuration.

**Concurrency:** preview GETs have no lock promise. The final block write uses `DB::transaction`, `lockForUpdate` on the facility, and rechecks availability ([CalendarController](../../../app/Http/Controllers/CalendarController.php#L115)). Request submission similarly transacts, locks, and rechecks ([RequestSubmissionService](../../../app/Services/RequestSubmissionService.php#L33)). Tests exist for adjacency, blocked days, quantity-dependent choices, office scope, and competing submissions in [Phase6AvailabilityTest](../../../tests/Feature/Phase6AvailabilityTest.php#L27), [Phase6BReservationTest](../../../tests/Feature/Phase6BReservationTest.php#L429), and [Phase6CSubmissionConcurrencyTest](../../../tests/Feature/Phase6CSubmissionConcurrencyTest.php#L62). These tests were **not executed** during this audit.

## Important limitations to say aloud

- The campus calendar is a visual view of server-selected events, not a sync to personal calendars. No `.ics` export or Google/Outlook calendar integration was found.
- `Complete` in preview means both timestamps were supplied; `valid` means time policy passed; `facility.available` and equipment counts answer the actual resource question. A 200 response is not a confirmed reservation.
- Calendar event titles are hidden as “Reserved activity” when [canRevealRequest](../../../app/Http/Controllers/CalendarController.php#L148) denies detail; the calendar still reveals occupied intervals.
- Runtime behavior with a real signed-in browser and current data was not verified in this documentation pass.
