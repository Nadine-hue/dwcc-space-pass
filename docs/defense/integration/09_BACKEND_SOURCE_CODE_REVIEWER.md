# Backend source code reviewer — Faith and Nadine

This is a source walkthrough for a live defense. Explain the path **HTTP request → middleware → controller → policy/Form Request → service → database → response**. Keep the distinction between code inspection and a live demonstration.

## Directory map

| Directory | Responsibility and evidence |
|---|---|
| [routes/](../../../routes/) | [web.php](../../../routes/web.php#L28) declares application HTTP routes. No application `routes/api.php` was found. |
| [app/Http/Controllers/](../../../app/Http/Controllers/) | Accept requests, call services, choose Blade, JSON, redirects, or download responses. |
| [app/Http/Requests/](../../../app/Http/Requests/) | Reusable authorization and validation rules, e.g. [SaveFacilityDraftRequest::rules](../../../app/Http/Requests/SaveFacilityDraftRequest.php#L18). |
| [app/Http/Middleware/](../../../app/Http/Middleware/) | [EnsureActiveUser::handle](../../../app/Http/Middleware/EnsureActiveUser.php#L11), [EnsureRole::handle](../../../app/Http/Middleware/EnsureRole.php#L11). |
| [app/Policies/](../../../app/Policies/) | Per-record authorization, e.g. [RequestPolicy::view](../../../app/Policies/RequestPolicy.php#L21), [ResourcePolicy::owns](../../../app/Policies/ResourcePolicy.php#L43), [ScheduleBlockPolicy::create](../../../app/Policies/ScheduleBlockPolicy.php#L16). |
| [app/Services/](../../../app/Services/) | Business rules, transactions, report scoping and availability. |
| [app/Models/](../../../app/Models/) | Eloquent models map application objects to MySQL tables. |
| [app/Support/](../../../app/Support/) | Shared statuses, interval logic, time policy, edit context. |
| [resources/views/](../../../resources/views/) | Blade pages and components. |
| [resources/js/](../../../resources/js/) | Small browser enhancements, including same-origin availability calls. |
| [tests/](../../../tests/) | Existing automated test source; no tests were executed for this audit. |

## Authentication and authorization trace

Login is handled by [AuthController::login](../../../app/Http/Controllers/AuthController.php#L21); validation is in [LoginRequest::rules](../../../app/Http/Requests/LoginRequest.php#L8). Routes use `auth`, `active`, and then `verified` middleware at [web.php](../../../routes/web.php#L40). Role middleware narrows route groups, for example student/adviser request creation at [web.php](../../../routes/web.php#L52), COMLAB/ISSO schedule management at [web.php](../../../routes/web.php#L92), and administrator account management at [web.php](../../../routes/web.php#L104). A route role is only the outer gate; [RequestPolicy::view](../../../app/Policies/RequestPolicy.php#L21) and [RequestPolicy::update](../../../app/Policies/RequestPolicy.php#L29) check the specific record. [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) explicitly authorizes preview creation and, for edits, the original request. An approval action further checks the live stage and reviewer in [RequestApprovalService::act](../../../app/Services/RequestApprovalService.php#L119).

## Reservation write trace

The request form submits to [RequestController::storeFacility](../../../app/Http/Controllers/RequestController.php#L80), [RequestController::storeEquipment](../../../app/Http/Controllers/RequestController.php#L85), or [RequestController::update](../../../app/Http/Controllers/RequestController.php#L96). The common private [RequestController::save](../../../app/Http/Controllers/RequestController.php#L153) decides draft versus signed submission. [RequestDraftService::createFacility](../../../app/Services/RequestDraftService.php#L25) and [RequestDraftService::createEquipment](../../../app/Services/RequestDraftService.php#L30) persist drafts transactionally. [RequestSubmissionService::submit](../../../app/Services/RequestSubmissionService.php#L31) locks request and actor rows and checks [IdempotencyKey](../../../app/Models/IdempotencyKey.php) to resist duplicate submission. A draft can be incomplete; submission requires the applicable time, ownership, resource, document, and signing conditions in the service. The server does not trust the prior browser preview.

For a facility, [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L23) checks active resource state, blocking requests, resource unavailability and schedule blocks. For equipment, [AvailabilityService::equipment](../../../app/Services/AvailabilityService.php#L54) calculates commitments and available stock with current movements and incidents. [ReservationInterval::overlaps](../../../app/Support/ReservationInterval.php#L45) uses strict overlap: `start A < end B && end A > start B`, so adjoining bookings do not overlap. [AvailabilityMonthService::evaluate](../../../app/Services/AvailabilityMonthService.php#L16) proposes dates/slots for the UI; final writes still recheck. Inside transactions the availability service uses `lockForUpdate()` on relevant rows at [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L25) and [AvailabilityService::equipment](../../../app/Services/AvailabilityService.php#L56). Explain row locking as making concurrent writes wait so both users cannot simply trust the same earlier preview.

## Approval and equipment trace

[ApprovalController::approve](../../../app/Http/Controllers/ApprovalController.php#L162), [ApprovalController::reject](../../../app/Http/Controllers/ApprovalController.php#L178), and [ApprovalController::revise](../../../app/Http/Controllers/ApprovalController.php#L183) call [RequestApprovalService::act](../../../app/Services/RequestApprovalService.php#L119). Its route and current-stage helpers are [RequestApprovalService::route](../../../app/Services/RequestApprovalService.php#L37) and [RequestApprovalService::currentStage](../../../app/Services/RequestApprovalService.php#L52). It verifies document versions at [RequestApprovalService::verifiedDocumentVersions](../../../app/Services/RequestApprovalService.php#L372), reviewed versions at [RequestApprovalService::assertReviewedVersions](../../../app/Services/RequestApprovalService.php#L462), current request version at [RequestApprovalService::assertVersion](../../../app/Services/RequestApprovalService.php#L734), and the actor's current password at [RequestApprovalService::confirmPassword](../../../app/Services/RequestApprovalService.php#L742). An approval is an action on a specific stage and document version, not an effect of merely logging in. [RequestApprovalService::recordAction](../../../app/Services/RequestApprovalService.php#L649) records action/signature evidence. The route source and the service, not a generic hierarchy, determine which office acts.

[EquipmentAccountabilityService::release](../../../app/Services/EquipmentAccountabilityService.php#L28) and [EquipmentAccountabilityService::receive](../../../app/Services/EquipmentAccountabilityService.php#L33) both enter the transactional [EquipmentAccountabilityService::record](../../../app/Services/EquipmentAccountabilityService.php#L38). This service locks root request, actor, linked request and item rows before movement checks. A movement is a record of issued/returned/lost/damaged quantities; it does not overwrite the original request quantity. The complete-condition helper is [EquipmentAccountabilityService::isComplete](../../../app/Services/EquipmentAccountabilityService.php#L134). Show a real record only with authorized test/demo accounts; do not create movements merely for this audit.

## Reports, documents, and outputs

[ReservationReportService::scopedQuery](../../../app/Services/ReservationReportService.php#L77) limits which requests enter a report. [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27) streams CSV with a UTF-8 BOM and `fputcsv`; its cell neutralization protects spreadsheet users from formula injection. [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php#L21) renders HTML for browser printing; no server PDF file is produced here. [RequestDocumentService::store](../../../app/Services/RequestDocumentService.php#L22) validates allowed upload type/size and stores in private local storage; [RequestController::serveDocument](../../../app/Http/Controllers/RequestController.php#L139) checks access before serving. A PDF attachment is an uploaded document, not a PDF exporter.

## Read-only defense commands

```powershell
php -v
composer -V
php artisan --version
php artisan route:list --json
rg -n 'availability|reports/export|schedule' routes/web.php
rg -n 'DB::transaction|lockForUpdate|afterCommit' app/Services
rg -n 'fetch\(' resources/js
git status --short
```

`route:list`, text search and `git status` inspect only. Do **not** run `php artisan migrate`, `db:seed`, tests, queue workers, or service mutators as part of this read-only audit. A successful source trace is not proof that a currently stopped HTTP server works.
