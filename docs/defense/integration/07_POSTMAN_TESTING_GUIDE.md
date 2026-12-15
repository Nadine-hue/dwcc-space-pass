# Postman guide for the four internal JSON routes

**Scope:** safe GET demonstrations only. The application uses a Laravel **web session cookie**, not a Bearer token/API key. The four JSON routes are identified in [web.php](../../../routes/web.php#L51); their exact contracts are in [01_COMPLETE_API_INVENTORY.md](./01_COMPLETE_API_INVENTORY.md). This guide was prepared from source; it was **not executed against a signed-in live account**.

## Preparation

1. In Laragon, start the web and MySQL services using the project's normal setup. If the existing server at `http://127.0.0.1:8000` is already serving the app, do not start another copy. Otherwise use the project's approved run procedure, for example `php artisan serve` from the application root. Confirm the actual base URL in the browser. Do not run migrations, seeders, or tests on the application database.
2. Sign in through the normal `/login` page with an approved **demo** Student or Adviser account for request endpoints, or a COMLAB/ISSO office account for schedule endpoints. The form posts with `@csrf` ([login.blade.php](../../../resources/views/auth/login.blade.php#L10)); login is handled by [AuthController::login](../../../app/Http/Controllers/AuthController.php#L21). Account must be active and email verified.
3. Easiest session transfer: in browser DevTools → Network, trigger a picker request, right-click that request → **Copy as cURL**, then Postman → Import → Raw text. This imports its URL, `Accept` header and session cookies. Treat the pasted command as a secret; never put it in presentation slides or shared repositories. Expired cookies require a fresh copy. Remove unnecessary browser headers before saving a Postman collection.
4. Alternatively, use Postman's cookie manager for the exact base host and enter **placeholder** values `laravel_session=<SESSION_COOKIE>` and, if your setup has it, `XSRF-TOKEN=<TOKEN>`. A browser session copied to another host (`localhost` vs `127.0.0.1`) will not match. Do not use `Authorization: Bearer ...`.
5. For every GET, set `Accept: application/json`. The first-party JavaScript uses this and `credentials: 'same-origin'` ([app.js](../../../resources/js/app.js#L313), [app.js](../../../resources/js/app.js#L445)). No CSRF header is needed for these **read-only GETs**. If demonstrating a write on an isolated test instance, include its real session and CSRF token; do not use live data.

## Requests to create in Postman

Use Postman's Params tab so it URL-encodes colons, brackets, and spaces. Replace `YYYY-MM`, dates, and numeric IDs with future dates and **existing authorized demo resources**. Facility requests need at least four calendar days of notice unless using the authorized Institutional Priority schedule mode. Normal hours default to 07:00–17:00 Asia/Manila ([reservations.php](../../../config/reservations.php#L5)).

| Request | Params | Expected response |
| --- | --- | --- |
| `GET {{baseUrl}}/requests/availability/month` | `month=YYYY-MM`, `mode=start`, `kind=Facility`, `facility_resource_id=<FACILITY_ID>`, optionally `date=YYYY-MM-DD` | `month`, `days[]` with date/available, `slots[]` if date provided, `suggestion_minutes:30` |
| `GET {{baseUrl}}/requests/availability/preview` | `kind=Facility`, `starts_at=YYYY-MM-DDTHH:mm`, `ends_at=YYYY-MM-DDTHH:mm`, `facility_resource_id=<FACILITY_ID>` | `complete`, `valid`, `errors`, `facility.available`, `facility.conflicts`, `equipment` |
| `GET {{baseUrl}}/requests/availability/month` for equipment | `month`, `mode`, `kind=Equipment`, `date`, `items[<EQUIPMENT_ID>]=2` | Days/slots change with stock and existing obligations; `2` is a **demo quantity**, not a guaranteed valid quantity |
| `GET {{baseUrl}}/requests/availability/preview` for equipment | `kind=Equipment`, times, `equipment_ids[]=<EQUIPMENT_ID>` | `equipment.<ID>.available`, `reservable`, stock components and conflicts. Compare with form quantity yourself. |
| `GET {{baseUrl}}/schedule/availability/month` | `month`, `mode=start`, `kind=Unavailable`, `resource_id=<OWNED_FACILITY_ID>`, optional `date` | Month shape as above; COMLAB/ISSO office scope required. |
| `GET {{baseUrl}}/schedule/availability/preview` | `kind=Unavailable`, times, `resource_id=<OWNED_FACILITY_ID>` | Facility result for block creation. Institutional Priority is another permitted `kind` for these roles. |

The controllers validate `month` format, modes, kinds, time string format `Y-m-dTH:i`, positive IDs, array limits and edit ownership ([AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19), [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19)). When time fields are absent, preview can return **200** with `complete:false` and no resource calculation. An unavailable facility can also return **200** with `facility.available:false`. This is a computed result, not a successful booking.

## Safe negative tests

1. **Validation:** request `month=not-a-month` while keeping the other required month params. Expect 422 JSON `errors.month` with `Accept: application/json`; do not assume an exact error sentence.
2. **No session:** use a new Postman request without cookies. Expect 401 JSON with `Accept: application/json` or web redirect if JSON negotiation is absent.
3. **Wrong role:** use a Student session on `/schedule/availability/month`. Expect 403. A COMLAB/ISSO account requesting another office's resource should also be denied by [ScheduleBlockPolicy::create](../../../app/Policies/ScheduleBlockPolicy.php#L16).
4. **Wrong method/path:** POSTing to a GET-only availability URL produces 405; a misspelled path produces 404. Do not send POST to actual write routes during this read-only demonstration.
5. **Rate limit:** 30/min on request preview; 60/min on other month/schedule previews. Do not intentionally flood the service just to produce 429.

For a read-only CSV demonstration, `GET {{baseUrl}}/reports/export` under an authorized active verified session downloads CSV, **not JSON**. [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27) sets `text/csv; charset=UTF-8` and attachment disposition, writes with `fputcsv`, and protects spreadsheet cells with `safeCsvCell`. Report rows are scoped in [ReservationReportService](../../../app/Services/ReservationReportService.php#L77). Use only a synthetic or approved demo dataset; exported data may be sensitive.

Finally, sign out in the browser via the application's normal logout form or clear Postman cookies. Laravel invalidates the session on [AuthController::logout](../../../app/Http/Controllers/AuthController.php#L32). Never share the copied cookie, CSRF token, password, or a saved Postman collection containing them.
