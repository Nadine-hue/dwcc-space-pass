# Limitations and verification status

**Snapshot:** 2 December 2026. Source evidence refers to the current checkout. The notes below are deliberately narrower than a claim that a live deployment has passed an acceptance test.

## Confirmed in source

| Finding | Evidence and correct defense wording |
|---|---|
| Four internal JSON availability GETs | [web.php](../../../routes/web.php#L59), [web.php](../../../routes/web.php#L60), [web.php](../../../routes/web.php#L94), [web.php](../../../routes/web.php#L95). Say “same-origin web JSON endpoints,” not “public REST API.” |
| Calendar page rendering | [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) returns [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php). Browser calendar navigation is a page GET. |
| CSV report export | [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27) streams CSV. This is an application-level export. |
| HTML print view | [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php#L21) returns a print view. “Browser can save as PDF” is not “server generates PDF.” |
| Authentication, authorization and validation | [web.php](../../../routes/web.php#L40), [RequestPolicy](../../../app/Policies/RequestPolicy.php), [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19). Exact rights still depend on user role and record state. |
| Email workflow code | [AuthController::register](../../../app/Http/Controllers/AuthController.php#L34), [web.php](../../../routes/web.php#L41). Outbound delivery depends on mail transport configuration and was not tested here. |

## Absent or only related behavior

- No application `routes/api.php`, API-token authentication, public JSON reservation API, OpenAPI contract, external webhook, OAuth, Google Calendar synchronization, or ICS subscription is evidenced in current route/app source. Laravel may expose framework/package routes; these are not a DWCC Space Pass integration contract. See [01_COMPLETE_API_INVENTORY.md](./01_COMPLETE_API_INVENTORY.md) and [04_EXTERNAL_APIS_AND_EMAIL_INTEGRATION.md](./04_EXTERNAL_APIS_AND_EMAIL_INTEGRATION.md).
- No application CSV import, Excel `.xlsx` import/export, JSON/XML/SQL/GIFT import/export, or bulk user/facility/equipment registration was found. CSV report export is implemented. MySQL dump tools, Laravel migrations and seeders are deployment/maintenance tools, not browser import/export functions. See [05_IMPORT_EXPORT_AND_INTEROPERABILITY.md](./05_IMPORT_EXPORT_AND_INTEROPERABILITY.md).
- PDF request attachments are implemented, but no server-side report PDF generation is evidenced. Existing generated request form versions are browser-viewable HTML. See [05_IMPORT_EXPORT_AND_INTEROPERABILITY.md](./05_IMPORT_EXPORT_AND_INTEROPERABILITY.md).
- GIFT is a Moodle quiz question interchange format and does not fit this reservation/inventory system. CSV with a published schema, JSON with a documented schema, and iCalendar for event exchange would be relevant future formats; they are **proposals**, not current features.

## Source-level discrepancy to discuss openly

[RequestStatus::BLOCKING](../../../app/Support/RequestStatus.php#L10) includes `Awaiting Requester Decision`, while [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L57) queries request events in `Submitted`, `Pending Approval`, `Approved`, and `Completed`. Thus a reservation in `Awaiting Requester Decision` may block new bookings but not appear as a request event on the calendar; `Completed` may appear while no longer blocking new intervals. Schedule blocks/unavailability have separate calendar queries. This is a **source-level mismatch requiring an authorized live scenario and product decision**, not evidence that a particular user saw a wrong date. If intentional, document why display and availability semantics differ.

[resources/views/requests/calendar.blade.php](../../../resources/views/requests/calendar.blade.php) contains legacy `data-calendar-grid` markup used by the conditional branch in [app.js](../../../resources/js/app.js#L749), but the active [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L78) renders [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php). Do not describe the legacy branch as current calendar behavior. Confirm whether the legacy view is retained intentionally before removal; this audit made no code edits.

## What was and was not verified now

- Read-only checks: current route list (88 registered routes), source/controller/view/service tests inspection; PHP 8.5.11, Composer 2.10.3, Laravel 13.44.1; effective local Laravel database driver `mysql`, database `dwcc_space_pass`, MySQL 8.0.46. These observations are environment-specific and may change.
- The local test schema name was visible through `information_schema`, but a safe isolated effective test connection was **not** proven. No database-mutating automated tests were run. Existing test files are evidence of written tests, not current passing results.
- Shared browser page `http://127.0.0.1:8000/` returned a browser error; local port 8000 was closed. No live authenticated UI/API, SMTP delivery, downloads, or responsiveness were verified during this audit.
- No migrations, seeders, installations, app-code changes, database writes, Git stage, commit or push were performed.

## Remaining manual confirmation

1. Bring up the approved local app and verify each role's route access and actual HTTP statuses using safe existing accounts.
2. Exercise availability around boundary times and `Awaiting Requester Decision`; decide whether the calendar display should include that status. Use approved demo records only.
3. Verify email transport and inbox delivery in a non-production test environment. Never project verification tokens or credentials.
4. Check CSV encoding and formula-safety in the target spreadsheet applications with synthetic records.
5. Verify responsive calendar/DevTools screenshots and accessibility with the actual running browser. Do not claim these passed from code alone.
