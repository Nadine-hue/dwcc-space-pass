# Complete HTTP and internal JSON inventory

**Evidence:** `php artisan route:list --json` completed successfully during this audit and returned **88 routes**. The four routes below are the confirmed application JSON endpoints. This is route-registration verification, **not an authenticated runtime test**. [web.php](../../../routes/web.php) defines the application routes; there is no separate application `routes/api.php` in this checkout. A Laravel web route that serves a page or accepts a form is not automatically a REST API.

## What the system actually exposes

| Class | Routes and example purpose | Response |
| --- | --- | --- |
| Internal JSON (4) | `GET /requests/availability/month`, `/requests/availability/preview`, `/schedule/availability/month`, `/schedule/availability/preview` | JSON for the application's own date picker and availability feedback |
| Server-rendered calendar | `GET /calendar`, `GET /schedule` | Blade HTML; [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) and `schedule` |
| Calendar write form | `POST /schedule/blocks` | Validated write and redirect; COMLAB/ISSO only; [CalendarController::store](../../../app/Http/Controllers/CalendarController.php#L93) |
| Request forms | `POST /requests/facilities`, `/requests/equipment`; `PATCH /requests/{request}` | Form processing and redirect, not JSON APIs; see [web.php](../../../routes/web.php#L51) |
| Authentication | `/login`, `/register`, `/logout`, verification and reset routes | HTML/forms/redirects, not a token API |
| File and reports | `GET /reports/export`, `/reports/print`, request document routes | CSV download, printable HTML, authorized file responses |
| Resource administration | `/resources` and resource unavailability routes | Blade and form endpoints, not bulk or external API |
| Framework tooling | `POST /_boost/browser-logs` in installed vendor package | Laravel Boost development tooling; not a DWCC integration API |

The current source has no evidenced public/versioned REST API, webhook receiver, Sanctum/Passport/JWT/Bearer-token route, or Google/Outlook calendar endpoint. These four GET responses serve the same-origin Blade frontend using session authentication.

## Four JSON endpoint contracts

All four require the `web`, `auth`, `active`, and `verified` middleware. All use `Accept: application/json` in the first-party [JavaScript](../../../resources/js/app.js#L313); the browser sends its same-origin session cookie. `GET` has no CSRF write token requirement. Both controller classes validate query parameters and then call [AvailabilityService](../../../app/Services/AvailabilityService.php#L23). The month endpoints also call [AvailabilityMonthService::evaluate](../../../app/Services/AvailabilityMonthService.php#L15). Read only: these requests do not reserve stock or create blocks.

| URL and name | Roles and throttle | Required query | Optional query | Controller |
| --- | --- | --- | --- | --- |
| `GET /requests/availability/month`, `requests.availability.month` | Student, Adviser; 60/min | `month=YYYY-MM`, `mode=start|end`, `kind=Facility|Equipment` | `date=YYYY-MM-DD`, `starts_at`, `ends_at` (`YYYY-MM-DDTHH:mm`), `facility_resource_id`, `items[RESOURCE_ID]=QUANTITY` (max 50), `request_id` | [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19) |
| `GET /requests/availability/preview`, `requests.availability.preview` | Student, Adviser; 30/min | `kind=Facility|Equipment` | `starts_at`, `ends_at`, `facility_resource_id`, `equipment_ids[]=ID` (max 200 distinct), `request_id` | [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) |
| `GET /schedule/availability/month`, `schedule.availability.month` | COMLAB, ISSO; 60/min | `month=YYYY-MM`, `mode=start|end`, `kind=Institutional Priority|Institutional priority|Unavailable`, `resource_id` | `date`, `starts_at`, `ends_at` | [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19) |
| `GET /schedule/availability/preview`, `schedule.availability.preview` | COMLAB, ISSO; 60/min | `kind=Institutional Priority|Institutional priority|Unavailable`, `resource_id` | `starts_at`, `ends_at` | [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) |

For either schedule endpoint, `resource_id` must identify an active **Facility** owned by the signed-in office, with matching manager role. [ScheduleBlockPolicy::create](../../../app/Policies/ScheduleBlockPolicy.php#L16) enforces this after the controller loads the resource. For request endpoints, [RequestPolicy::create](../../../app/Policies/RequestPolicy.php#L15) limits type to Facility or Equipment and role to Student or Adviser. An edit `request_id` also triggers ownership/update authorization and type matching ([month controller](../../../app/Http/Controllers/AvailabilityMonthController.php#L49), [preview controller](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L46)). IDs must be positive integers; see validator rules in both controllers. `items` is an associative object keyed by equipment resource IDs, not a list of item records. In preview, `equipment_ids` asks for available counts; the frontend compares counts with entered quantities.

### Response shapes

The month response is `{ "month": "YYYY-MM", "days": [{"date":"YYYY-MM-DD","available":true}], "slots": [{"time":"HH:mm","available":true}], "suggestion_minutes":30 }`. `slots` is empty unless `date` belongs to the requested month. It offers half-hour **suggestions**, but the user may enter another minute. See [AvailabilityMonthService::evaluate](../../../app/Services/AvailabilityMonthService.php#L15).

The preview response has this shape: `{ "complete": true, "valid": true, "errors": [], "facility": {"available":true,"conflicts":[]}, "equipment": {"ID":{"total":5,"permanent_unavailable":0,"outstanding_borrowed":0,"temporary_peak":0,"reserved_peak":0,"combined_peak":0,"recorded_balance":5,"available":5,"reservable":true,"conflicts":[]}} }`. Counts above are a **synthetic illustration** of field names, not live stock; `facility` is `null` when no facility is being checked and `equipment` is `[]` when no equipment IDs are supplied. An empty PHP errors array serializes as JSON `[]`; when time-policy errors are keyed by `starts_at` or `ends_at`, JSON encodes an object. If times are missing or fail time policy, the controller returns `complete`, `valid`, `errors`, `facility:null`, and `equipment:[]` in a **200** JSON response; see [preview controller](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L53), [AvailabilityResult::toArray](../../../app/Support/AvailabilityResult.php#L9), and [EquipmentAvailabilityResult::toArray](../../../app/Support/EquipmentAvailabilityResult.php#L20). Each conflict has `code` and `message` ([AvailabilityConflict::toArray](../../../app/Support/AvailabilityConflict.php#L9)).

### Status and error guide

| Status | Meaning in this code |
| --- | --- |
| 200 | JSON computed successfully, including a validly shaped but unavailable preview. It does **not** mean a booking was saved. |
| 302 or 401 | Without an authenticated web session, Laravel may redirect to login for ordinary HTML requests or return JSON 401 when `Accept: application/json` is set. |
| 403 | Role middleware or Gate policy denies the user/resource. |
| 404 | Path or referenced request/resource is absent, or the route does not match. |
| 422 | Invalid query format/value, missing required schedule resource, or edit type mismatch. Set `Accept: application/json` to inspect `message` and `errors`; otherwise web validation may redirect. |
| 429 | Route throttle reached. |
| 500 | Unexpected server failure; inspect server log without exposing secrets. |

The services read `resources`, `requests`, `request_items`, `resource_unavailabilities`, `schedule_blocks`, and equipment movement/incident records as applicable ([AvailabilityService](../../../app/Services/AvailabilityService.php#L23)). Existing tests inspect availability and calendar behavior in [Phase6AvailabilityTest](../../../tests/Feature/Phase6AvailabilityTest.php#L27) and [Phase6BReservationTest](../../../tests/Feature/Phase6BReservationTest.php#L429). They were **inspected, not run** for this audit.

**Defense answer:** “We have four internal JSON availability endpoints used by our Blade forms. We do not claim a public integration API. Our calendar page itself is server-rendered HTML.”
