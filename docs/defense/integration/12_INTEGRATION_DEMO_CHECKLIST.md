# Integration presentation and demo checklist

This checklist separates **source proof** from **live proof**. On 2 December 2026, the shared `127.0.0.1:8000` page was unreachable and port 8000 was not listening. A presenter must first use the team's normal local startup procedure and approved demo accounts; this audit did not start the app or mutate its data.

## Before the panel

- [ ] Confirm PHP/Laravel and routes with `php -v`, `php artisan --version`, and `php artisan route:list --json`. The application routes are declared in [web.php](../../../routes/web.php#L28); do not show `.env` or secrets.
- [ ] Confirm the approved demo server, MySQL connection, and browser login using a non-sensitive demo account. No commands that reset or seed the database.
- [ ] Select records and accounts with permission to view them. Prepare a student/adviser, a COMLAB/ISSO scheduler, an approver, and a report viewer. Do not use actual student personal information on a projected screen.
- [ ] Preselect an existing request, resource and calendar date. If an action would create/change data, obtain owner approval and use a disposable demo record. The read-only walkthrough below can use existing records.
- [ ] Open browser DevTools Network and enable Preserve log. Have [07_POSTMAN_TESTING_GUIDE.md](./07_POSTMAN_TESTING_GUIDE.md) and [08_BROWSER_DEVTOOLS_DEMONSTRATION.md](./08_BROWSER_DEVTOOLS_DEMONSTRATION.md) ready.

## Eight-minute read-only flow

| Time | Presenter action | What to say and source proof |
|---|---|---|
| 0:00–1:00 | Show login and role-appropriate dashboard. | Session authentication, active/verified checks; [web.php](../../../routes/web.php#L40), [AuthController::login](../../../app/Http/Controllers/AuthController.php#L21). Avoid showing credentials. |
| 1:00–2:30 | Open `/calendar`, switch month and daily/weekly/monthly view. | Document GET returns Blade HTML. [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) builds event data; [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php) renders it. The view should redact unauthorized titles. |
| 2:30–4:00 | Open a request form; change facility and time. Inspect Network Fetch/XHR. | Browser sends same-origin GET JSON to preview/month endpoints, with session cookie. [form.blade.php](../../../resources/views/requests/form.blade.php#L37), [app.js](../../../resources/js/app.js#L313), [app.js](../../../resources/js/app.js#L445). No reservation is created by these GETs. |
| 4:00–5:00 | Open an existing request or approval queue appropriate for the role. | Explain server-side policy, stage checks, and document versions. [RequestPolicy::view](../../../app/Policies/RequestPolicy.php#L21), [RequestApprovalService::currentStage](../../../app/Services/RequestApprovalService.php#L52). Do not submit an approval during a read-only demonstration. |
| 5:00–6:00 | Open reports and download a permitted CSV from an approved demo account if file download is allowed. | [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27) streams scoped CSV. This is the only confirmed structured application export. Inspect the file header/column names, not personal data. |
| 6:00–7:00 | Show print view and an existing authorized attachment. | Print route renders HTML and browser can save it as PDF; uploaded PDF is separate. [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php#L21), [RequestController::serveDocument](../../../app/Http/Controllers/RequestController.php#L139). |
| 7:00–8:00 | Show route source and network contrast. | Four internal JSON endpoints, web forms, no public API/ICS/GIFT/bulk importer. [web.php](../../../routes/web.php#L59), [web.php](../../../routes/web.php#L94). Finish with status and limitations. |

## Optional controlled write demonstration

Only if the project owner already authorizes altering an approved demo dataset: submit one draft, reload it to prove persistence, and show a role-specific scheduler block or approval with approved test accounts. Explain the recheck in [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31) and [CalendarController::store](../../../app/Http/Controllers/CalendarController.php#L93). Record the changed demo IDs and restore them only by normal application workflow if appropriate; never use SQL to reset production-like data.

## Detailed station cards

| Station; role and precondition | Exact action and expected evidence | Source to show; safe fallback |
|---|---|---|
| Browser Network; student/adviser with verified account and request form | Choose a facility and interval, filter Network to Fetch/XHR, inspect `/requests/availability/preview` query and JSON; then open date picker to see `/requests/availability/month`. Both are read-only GETs. | [app.js](../../../resources/js/app.js#L313), [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19); if no server, explain source and mark unverified. |
| Postman; student/adviser with an approved disposable session | Follow the cookie and GET-only steps in [07_POSTMAN_TESTING_GUIDE.md](./07_POSTMAN_TESTING_GUIDE.md). Expect JSON when authorized, redirect or 401 when unauthenticated depending on headers, and 422 for invalid query. Never paste a session cookie/token into slides. | [web.php](../../../routes/web.php#L59), [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19); use route list as fallback. |
| Schedule conflict; COMLAB/ISSO with an owned facility and approved demo data | In a **write-authorized** demo only, attempt an overlapping block; expect the server to reject it and leave the original block intact. For read-only defense, compare two existing intervals and explain strict overlap. | [CalendarController::store](../../../app/Http/Controllers/CalendarController.php#L93), [ReservationInterval::overlaps](../../../app/Support/ReservationInterval.php#L45); source walkthrough if mutation not approved. |
| Database interaction; Lance with read-only SQL access | Use the exact SELECT statements in the existing [database reviewer](../02_DATABASE_REVIEWER_LANCE.md) to inspect a synthetic/approved record and its request/resource relation. Expect persisted rows matching the UI; do not expose names or hashes. | [Request](../../../app/Models/Request.php), [Resource](../../../app/Models/Resource.php); schema explanation if DB access is unavailable. |
| CSV and Excel; signed-in role with permitted report rows | Open `/reports`, apply filters, choose Export CSV, and open the downloaded **CSV** in Excel. Expect a filtered CSV with headings; file remains `.csv`, not `.xlsx`. | [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27); show controller and synthetic CSV example if downloads are unavailable. |
| Print/PDF; signed-in role with permitted report rows | Choose Print, then browser Print → Save as PDF. Expect browser-produced PDF from an HTML page; no server PDF endpoint. | [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php#L21); show print view source if browser print is unavailable. |
| Upload validation; student/adviser owner with an approved disposable Facility Draft | In a **write-authorized** demo only, upload a synthetic invalid extension or oversized attachment and expect validation rejection. A valid supporting file requires PDF/PNG/JPEG ≤1 MiB. | [RequestDocumentService::store](../../../app/Services/RequestDocumentService.php#L22); inspect validation code and existing test source if mutation is not approved. |
| Unauthorized access; two approved test accounts with different rights | Using a second account, request another user's record or an administrator URL and expect a denial/redirect appropriate to the route. Never attempt this using real account data. | [RequestPolicy::view](../../../app/Policies/RequestPolicy.php#L21), [web.php](../../../routes/web.php#L104); compare middleware and policy source if no live accounts are available. |

## Failure fallback

If the browser or MySQL is unavailable, show read-only `route:list`, source excerpts, and previously documented historical test results with their dates. Do **not** claim a live test passed. The presenter can still explain query parameters and expected JSON from [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) and [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19). Log the failure cause, time and environment for follow-up.

## Ownership of speaking parts

Faith/Nadine: routes, services, transactions, authorization, JSON response. Joana: Blade/Vite/native Fetch and DevTools. Lance: MySQL persistence and read-only queries from the database reviewer. GDA: requirements traceability and implemented versus proposed language. These are presentation assignments, not additional application roles.
