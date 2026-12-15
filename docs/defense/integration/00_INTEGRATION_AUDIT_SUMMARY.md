# DWCC Space Pass — integration audit summary

**Evidence date:** 2 December 2026. **Scope:** current checked-out application and read-only local configuration/schema checks. This reviewer distinguishes a browser page, a same-origin JSON endpoint, and an external API. A JSON response does not by itself make an endpoint a public API.

## What is implemented

The application uses Laravel 13.44.1 on PHP 8.5.11, MySQL 8.0.46, server-rendered Blade views, Vite, CSS, and small native JavaScript. The route source is [web.php](../../../routes/web.php); the shared layout includes Vite assets in [app.blade.php](../../../resources/views/layouts/app.blade.php#L8). `php artisan route:list --json` exposed **88 routes** at audit time. Four application routes return JSON for availability previews and month choices; [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) and [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19) implement these. The main calendar is [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) rendering [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php), not a feed endpoint.

Forms submit to Laravel web routes using a session cookie, CSRF token, validation, controllers, services, policies, and Eloquent. Native `fetch()` supplies same-origin availability feedback in [app.js](../../../resources/js/app.js#L313) and [app.js](../../../resources/js/app.js#L445). The backend checks availability again on the actual write; the preview is advisory. The report module has application-level CSV download in [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27) and HTML print view in [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php). Signed-in users may read authorized pages subject to route and record checks; external API clients, bearer tokens, webhooks, and ICS feeds are not evidenced in the application routes.

## Integration map

```mermaid
flowchart LR
  B[Browser: Blade and native JS] -->|Session and CSRF, form POST/PATCH| W[Laravel web routes]
  B -->|Same-origin GET + Accept JSON| J[Four availability JSON routes]
  W --> C[Controllers and Form Requests]
  J --> C
  C --> P[Policies and role middleware]
  C --> S[Business services]
  S --> D[(MySQL)]
  S --> F[Private local files]
  S --> N[Laravel mail/notification infrastructure]
  W --> X[CSV download or HTML print]
```

The application database connection was read-only verified as `mysql`, database `dwcc_space_pass`, server version `8.0.46`. Visibility of `dwcc_space_pass_testing` in `information_schema` does not verify safe test credentials or effective test connection. No database writes, migrations, seeders, dependency installs, or automated tests were run in this audit. The shared `http://127.0.0.1:8000/` tab returned a browser error, and local port 8000 was closed; live UI and HTTP response claims remain **unverified**.

## Status language used here

| Label | Meaning |
|---|---|
| Implemented | Route and application logic exist in current source; live behavior may still require a demonstration. |
| Partially implemented | A related capability exists, but a requested format or end-to-end behavior is missing or unverified. |
| Not implemented | No application route, handler, view, or dependency supporting it was found in the inspected code. |
| Unverified | Source suggests a behavior, but no current runtime demonstration or safe test was performed. |

Use [01_COMPLETE_API_INVENTORY.md](./01_COMPLETE_API_INVENTORY.md) for route detail, [02_CALENDAR_AND_SCHEDULING_REVIEWER.md](./02_CALENDAR_AND_SCHEDULING_REVIEWER.md) for schedule logic, [05_IMPORT_EXPORT_AND_INTEROPERABILITY.md](./05_IMPORT_EXPORT_AND_INTEROPERABILITY.md) for formats, and [13_LIMITATIONS_AND_VERIFICATION_STATUS.md](./13_LIMITATIONS_AND_VERIFICATION_STATUS.md) for defense-safe caveats.
