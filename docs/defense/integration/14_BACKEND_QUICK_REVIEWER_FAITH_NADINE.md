# Faith and Nadine — quick backend defense reviewer

## The 30-second explanation

DWCC Space Pass is a Laravel 13 web application. Its browser pages are Blade views; a small amount of native JavaScript calls four same-origin JSON availability GET endpoints. HTML forms perform writes through authenticated web routes. Form Requests validate, role middleware and policies authorize, services enforce reservation/approval rules, and MySQL transactions persist them. [web.php](../../../routes/web.php#L28), [app.js](../../../resources/js/app.js#L313), [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31).

## Remember these paths

| Panel prompt | Exact answer and code |
|---|---|
| “Where are the APIs?” | Four **internal** JSON GET endpoints in [web.php](../../../routes/web.php#L59) and [web.php](../../../routes/web.php#L94); [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19), [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19). No public API contract. |
| “How does the calendar work?” | [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24) computes monthly/weekly/daily ranges and returns [calendar/index.blade.php](../../../resources/views/calendar/index.blade.php). Date/time picker uses the JSON endpoints. |
| “What prevents double booking?” | Strict interval overlap in [ReservationInterval::overlaps](../../../app/Support/ReservationInterval.php#L45); facility/equipment checks in [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L23) and [AvailabilityService::equipment](../../../app/Services/AvailabilityService.php#L54); transactional recheck in [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31). |
| “Can a student approve?” | Route role gate at [web.php](../../../routes/web.php#L76), then live reviewer/stage checks in [RequestApprovalService::act](../../../app/Services/RequestApprovalService.php#L119). A menu link alone never grants access. |
| “Is approval just a login?” | No. [RequestApprovalService::confirmPassword](../../../app/Services/RequestApprovalService.php#L742), [RequestApprovalService::assertVersion](../../../app/Services/RequestApprovalService.php#L734), and reviewed-document verification at [RequestApprovalService::assertReviewedVersions](../../../app/Services/RequestApprovalService.php#L462) run on the action. |
| “What can we export?” | CSV report via [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27). Print view is HTML via [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php#L21). |
| “What external integrations exist?” | Laravel verification/reset mail workflows are coded, but provider delivery is environment-dependent; no external Calendar/API/OAuth/webhook source found. [04_EXTERNAL_APIS_AND_EMAIL_INTEGRATION.md](./04_EXTERNAL_APIS_AND_EMAIL_INTEGRATION.md). |
| “How do frontend and backend connect?” | [form.blade.php](../../../resources/views/requests/form.blade.php#L37) embeds named route URLs; [app.js](../../../resources/js/app.js#L313) uses same-origin Fetch; the normal form posts with CSRF. |

## State precisely what is unverified

The audit verified source and read-only route/environment state. The local HTTP server was unavailable, and no tests or live authenticated requests ran. Existing tests and historical reports are not current passing results. Full detail and a safe defense walkthrough are in [09_BACKEND_SOURCE_CODE_REVIEWER.md](./09_BACKEND_SOURCE_CODE_REVIEWER.md), [10_LIVE_DEBUGGING_GUIDE.md](./10_LIVE_DEBUGGING_GUIDE.md), and [12_INTEGRATION_DEMO_CHECKLIST.md](./12_INTEGRATION_DEMO_CHECKLIST.md).
