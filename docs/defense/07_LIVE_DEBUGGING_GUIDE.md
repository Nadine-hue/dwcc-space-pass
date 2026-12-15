# Live debugging guide — safe presentation exercises

This guide uses the implemented application, not sample credentials. Use only authorized demo accounts and test records. Do not display passwords, tokens, signature files, hashes, personal information, or `.env` on the projector. Any exercise that submits a form changes data: use an approved isolated demonstration database, not production. The commands below are read-only. Current automated test outcomes are not established by this chapter.

## Fast, safe command kit

Run from the Laravel application root. These inspect the installed project without migrations, seeding or record changes.

```powershell
php -v
composer -V
php artisan --version
php artisan route:list --path=requests
php artisan route:list --path=approvals
php artisan route:list --path=equipment-accountability
php artisan route:list --path=resources
git status --short
```

`route:list` shows the live method, URI, name and action derived from [web.php](../../routes/web.php#L25). If Laravel cannot boot, check whether vendor dependencies and configured services are present; do not install anything during the defense. Avoid `config:clear`, `cache:clear`, `migrate`, `db:seed`, `test`, `tinker` mutation, or queue workers as casual troubleshooting. The project test base class seeds reference data and tests may reset tables ([TestCase.php](../../tests/TestCase.php#L10)); tests belong only on the verified isolated MySQL testing database. Its guard checks `APP_ENV=testing`, MySQL, configured name and actual `SELECT DATABASE()` value equal to `dwcc_space_pass_testing` ([TestCase.php](../../tests/TestCase.php#L27)).

If a read-only database connection is available, use an account with SELECT permission and first run:

```sql
SELECT DATABASE() AS connected_database;
SELECT COUNT(*) AS request_count FROM requests;
SELECT status, COUNT(*) AS count_by_status FROM requests GROUP BY status ORDER BY status;
```

These statements show aggregate state without exposing requester identities. Do not run an `UPDATE`, `DELETE`, `INSERT`, or `TRUNCATE` as a debugging shortcut.

## Exercise 1 — direct URL and role guard

1. Sign in as an authorized Student demo account and visit `/admin/users` and `/approvals` in separate tabs.
2. Expected: HTTP 403 for both role-restricted modules. The route declarations are [web.php](../../routes/web.php#L77) and [web.php](../../routes/web.php#L108); the denial is [EnsureRole.php](../../app/Http/Middleware/EnsureRole.php#L11).
3. If an unexpected page opens, compare `php artisan route:list --path=admin` with the route group and check the current user's role code using a private, authorized admin screen. Do not print all user rows.

Defense point: hiding a menu item is presentation; middleware and policy protect direct requests.

## Exercise 2 — unauthenticated and unverified account

1. Open `/dashboard` without a session: expect redirect to login. The route is inside the `auth` group ([web.php](../../routes/web.php#L39)).
2. An active but unverified demo user should be sent to verification notice instead of the dashboard; authenticated routes are nested under `verified` ([web.php](../../routes/web.php#L41)).
3. If an inactive account can still browse, inspect [EnsureActiveUser.php](../../app/Http/Middleware/EnsureActiveUser.php#L11) and the `active` alias in [bootstrap/app.php](../../bootstrap/app.php#L12). Sign-in also requires `active => true` ([AuthController.php](../../app/Http/Controllers/AuthController.php#L26)).

Do not show or reuse a real verification URL on screen; its signed parameters are sensitive.

## Exercise 3 — form validation and CSRF

1. In a demo Student session, open the Facility form and submit invalid start/end times or a start less than four calendar days away. The Form Request and time policy should return field errors ([SaveFacilityDraftRequest.php](../../app/Http/Requests/SaveFacilityDraftRequest.php#L18), [ReservationTimePolicy.php](../../app/Support/ReservationTimePolicy.php#L9)).
2. Explain that browser validation is convenience; the server still validates. Inspect the POST in DevTools Network and confirm a non-GET method. Never display the request body because it may contain password, CSRF token or private form content.
3. A request missing CSRF token should be rejected by Laravel's web middleware; check only the HTTP status in the network panel.

## Exercise 4 — strict overlap boundary

Explain two intervals: 08:00–10:00 and 10:00–11:00 do not overlap, while 09:59–11:00 overlaps. The exact predicate is [ReservationInterval.php](../../app/Support/ReservationInterval.php#L45). For a demo resource, use the read-only availability preview route `/requests/availability/preview` (authorized Student/Adviser only, [web.php](../../routes/web.php#L56)). Compare the UI response with the facility check over blocking requests, restrictions and institutional blocks ([AvailabilityService.php](../../app/Services/AvailabilityService.php#L35)). If the preview disagrees, verify timezone and exact timestamps; the configured reservation timezone is [reservations.php](../../config/reservations.php#L3).

## Exercise 5 — missing reviewer or wrong stage

On a disposable demo request, show that a reviewer for a later stage cannot approve early. The service checks `canAct`, current stage, role, department/office scope and the saved route ([RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L60), [RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L286)). A missing active verified required reviewer prevents route creation at submission ([RequestWorkflowService.php](../../app/Services/RequestWorkflowService.php#L65)). If the action is absent, inspect the approval queue and stage instead of editing role assignments live. An administrator can see the review module route but cannot approve ([RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L60)).

## Exercise 6 — stale browser tab

With a disposable demo request, open its approval page in two tabs. Complete an authorized action in the first tab, then attempt the now-stale action in the second. Expected: the second submission reports a changed request or denies a completed stage and creates no second approval. The current version check is [RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L734); the decision transaction locks the request and actor ([RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L123)). Do not repeat a decision merely to make the demo pass. If the panel asks why, explain optimistic version as “the number shown on the page must still match the saved record.”

## Exercise 7 — signature/password evidence

Use only a prearranged reviewer demo account. Enter an intentionally wrong current password at an approval action: the service must reject it ([RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L742)). An approval also requires explicit consent and displayed document version IDs ([RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L142), [RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L462)). If a signature image fails validation, the approval page reports an integrity error ([ApprovalController.php](../../app/Http/Controllers/ApprovalController.php#L147)). Do not upload a real person's signature or show the password field value. Explain that the action records the actor, role, document hash, signature version and time ([RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L649)).

## Exercise 8 — equipment quantities

On a preapproved demo Equipment request, explain the return-only balance: approved quantity minus returned, lost, and authorized never-collected quantities ([EquipmentAccountabilityStatus.php](../../app/Support/EquipmentAccountabilityStatus.php#L50)). The current office workflow has no manual release route; legacy release movements remain historical evidence. Good or usable-damaged returns reduce the outstanding balance without increasing unavailable stock; lost or unusable-damaged outcomes increase unavailable stock ([EquipmentAccountabilityService.php](../../app/Services/EquipmentAccountabilityService.php#L321)). Overdue is derived when the approved end time passes with an outstanding balance. If an owner office's action does not appear, check resource ownership and status before changing quantities. An administrator has monitoring access but fails the ownership mutation check ([EquipmentAccountabilityService.php](../../app/Services/EquipmentAccountabilityService.php#L49)).

## Exercise 9 — requester cancellation and appeal

Using a disposable demo record, explain that a requester may cancel only allowed root statuses and cannot cancel with outstanding equipment ([RequestLifecycleService.php](../../app/Services/RequestLifecycleService.php#L73), [RequestLifecycleService.php](../../app/Services/RequestLifecycleService.php#L147)). An appeal starts only from a Rejected request with rejection evidence; its reviewer must match the rejecting role and scope ([RequestLifecycleService.php](../../app/Services/RequestLifecycleService.php#L26), [RequestLifecycleService.php](../../app/Services/RequestLifecycleService.php#L32)). Both actions check current version, password, confirmation and reason ([RequestLifecycleService.php](../../app/Services/RequestLifecycleService.php#L213)). If a button is missing, inspect status and actor scope; do not alter rows to force a demo.

## Exercise 10 — resource stock discrepancy

Show a read-only inventory view and explain why recorded quantity and “available for this time” can differ: units can be unavailable, held in custody or reserved for an overlapping period. The availability formula is [AvailabilityService.php](../../app/Services/AvailabilityService.php#L86). If it returns an integrity conflict, inspect movement and incident ownership checks ([AvailabilityService.php](../../app/Services/AvailabilityService.php#L143)); halt the live operation and use a prepared dataset. Do not repair rows during the presentation.

## Troubleshooting map

| Symptom | First source/diagnostic | Safe response |
|---|---|---|
| 403 on a direct route | [EnsureRole.php](../../app/Http/Middleware/EnsureRole.php#L11), [RequestPolicy.php](../../app/Policies/RequestPolicy.php#L21), relevant service | Confirm role, active/verified state and record ownership through authorized UI. |
| 419 on POST | [web.php](../../routes/web.php#L25) web routes | Refresh the form/session and retry once; avoid exposing CSRF value. |
| 422 validation error | Form Requests in [app/Http/Requests](../../app/Http/Requests) and [ReservationTimePolicy.php](../../app/Support/ReservationTimePolicy.php#L9) | Read the field message and check date, quantity, consent, version. |
| “Request changed” | [RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L734), [RequestDraftService.php](../../app/Services/RequestDraftService.php#L42) | Reload and review the current state before another action. |
| Availability conflict | [AvailabilityService.php](../../app/Services/AvailabilityService.php#L23) | Check exact interval, blocking request, schedule block and active restriction. |
| Approval action missing | [RequestApprovalService.php](../../app/Services/RequestApprovalService.php#L60), [RequestWorkflowService.php](../../app/Services/RequestWorkflowService.php#L36) | Confirm current stage and assigned reviewer; do not bypass with direct POST. |
| Equipment release denied | [EquipmentAccountabilityService.php](../../app/Services/EquipmentAccountabilityService.php#L52) | Check approved status, owner office, release window, remaining quantity and stock. |
| Email not received | [PasswordResetController.php](../../app/Http/Controllers/PasswordResetController.php#L12) | Confirm configured mail transport privately; a “message requested” response is not proof of delivery. |

## Evidence collection during a real defect

Record time, sanitized route/method, actor role (not identity), request public reference only if it is a safe demo value, expected result, actual HTTP status, and the relevant source line. Preserve a screenshot with private fields covered. Check a narrowly scoped application log locally without projecting secrets. Do not assume an old report proves the current build passed; the relevant test source includes approval, custody and lifecycle cases ([Phase7ApprovalTest.php](../../tests/Feature/Phase7ApprovalTest.php#L27), [Phase8EquipmentAccountabilityTest.php](../../tests/Feature/Phase8EquipmentAccountabilityTest.php#L26), [Phase9LifecycleTest.php](../../tests/Feature/Phase9LifecycleTest.php#L27)). Running them requires explicit verification of the isolated database and must be coordinated by the main agent, never casually during a live demonstration.
