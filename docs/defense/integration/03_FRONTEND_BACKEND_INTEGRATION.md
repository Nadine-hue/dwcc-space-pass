# Frontend to backend integration

## The normal request cycle

1. A browser requests a web route from [web.php](../../../routes/web.php#L28). Laravel checks middleware; the authenticated part starts at [web.php](../../../routes/web.php#L40), and verified-only pages begin at [web.php](../../../routes/web.php#L44).
2. A controller renders a Blade view. For example, [RequestController::createFacility](../../../app/Http/Controllers/RequestController.php#L70) supplies the request form; [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) supplies the calendar.
3. The shared [app.blade.php](../../../resources/views/layouts/app.blade.php#L8) includes Vite-built CSS/JavaScript. The request [form.blade.php](../../../resources/views/requests/form.blade.php#L37) posts to a named route, includes `@csrf` at line 38, and spoofs PATCH on edit at line 39. This is a normal HTML form submission, followed by a Laravel redirect and fresh page.
4. Laravel validates input with Form Request classes under [app/Http/Requests/](../../../app/Http/Requests/), checks policy/role constraints, and calls a service. For request saving see [RequestController::save](../../../app/Http/Controllers/RequestController.php#L153), [RequestDraftService::createFacility](../../../app/Services/RequestDraftService.php#L25), and [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31).
5. Services use Eloquent models and MySQL. An approval action is transactional and locks its request/actor in [RequestApprovalService::act](../../../app/Services/RequestApprovalService.php#L119). The final HTML page reflects database state; there is no client-owned reservation state.

## Same-origin JSON enhancement

The form embeds named availability URLs in `data-*` attributes in [form.blade.php](../../../resources/views/requests/form.blade.php#L37); the schedule form does likewise in [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php#L89). [app.js](../../../resources/js/app.js#L303) builds a `URLSearchParams` query; [app.js](../../../resources/js/app.js#L313) calls the preview URL with `Accept: application/json`, `credentials: same-origin`, and an `AbortController`. At [app.js](../../../resources/js/app.js#L445) the date/time picker calls the monthly endpoint and creates DOM buttons from `days` and `slots`. Another exact-time preview occurs at [app.js](../../../resources/js/app.js#L531). These GET requests use the existing session cookie and return JSON without creating a reservation.

The preview controller validates the query at [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19), authorizes either request creation or schedule block creation at lines 38–43, and returns `complete`, `valid`, `errors`, `facility`, and `equipment` at lines 77–83. The monthly endpoint validates `month`, `mode`, kind, dates, resource and item parameters in [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19). These are **internal web JSON endpoints**, not documented third-party APIs. Do not call them without a logged-in, active, verified account of the correct role.

Preview results are time-sensitive. The UI itself says availability is checked again when saving at [app.js](../../../resources/js/app.js#L359) and [app.js](../../../resources/js/app.js#L550). The actual submission rechecks under a database transaction in [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31). This is the reason a green preview may later be rejected: another user can reserve the same interval first.

## Calendar rendering and navigation

The active calendar template is [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php). Its view, period, date, and resource controls are GET links/forms that trigger server rendering through [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24). An older JavaScript branch checks for `[data-calendar-grid]` in [app.js](../../../resources/js/app.js#L749); that selector belongs to the unmounted [requests/calendar.blade.php](../../../resources/views/requests/calendar.blade.php), not the active calendar template. No FullCalendar, Google Calendar, or ICS feed should be claimed from this code.

## Forms, errors, and safe display

The user submits a normal form, so a server validation error redirects back and Laravel's error bag is displayed by Blade. Browser checks and native JavaScript improve usability; server validation remains authoritative. Blade's `{{ }}` escapes rendered dynamic text; the current calendar anonymizes unrelated request details in [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L65). Frontend visibility is not permission: route middleware and policies decide whether a direct HTTP request succeeds.

## Walkthrough for Joana

1. Open a logged-in student/adviser request form. In DevTools Network, filter `Fetch/XHR`; change time or facility and identify a GET to `/requests/availability/preview` and to `/requests/availability/month`.
2. Inspect Query String Parameters and JSON response. Explain that these are read-only estimates.
3. Submit a draft. The Network entry is a form POST/PATCH, usually followed by a redirect, not the preview GET. Show the persisted draft on reload.
4. Visit `/calendar`; change month or view. Confirm a document navigation and server-rendered HTML. If the app server is unavailable, present code and mark steps as pending live verification.
