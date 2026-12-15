# Phase 8 implementation report — equipment accountability

**Status: completed and accepted by the project owner.** The consolidated manual acceptance run passed **54/54 checks with zero reported failures**. The prior complete automated regression passed **145 tests / 1,343 assertions**. Phase 7 remains completed and accepted. Phase 8 uses the approved schema without a migration or new dependency. The later linked-equipment rejection and requester-decision workflow is a separately approved cross-phase extension designated **Phase 8A**; it is not a defect or missing acceptance item in the authorized Phase 8 scope.

**Historical-scope note:** This report records the accepted Phase 8 behavior at that checkpoint. The later owner-approved Batch 3 return-only clarification supersedes its manual release route, release-window, and release-required completion descriptions. Use the current requirements and decision log for active behavior; preserve historical release movements without exposing an operational release action.

## Implemented functionality

- Authorized, active, verified personnel from each equipment-owning office can record partial or full releases for their office's approved standalone and linked equipment. Linked actions require the canonical Facility parent to remain Approved. System Administrators receive read-only monitoring access and cannot record custody actions.
- Every action locks the canonical request, actor, linked child, resource, and item in deterministic order. The service rechecks office ownership, active resource state, approved status, optimistic request version, idempotency key, requested/released/returned/lost balances, and inventory integrity inside one transaction.
- A release records the actual quantity, responsible actor, named recipient, timestamp, and notes in an immutable movement. It converts reserved-unissued quantity to borrowed quantity without adding both obligations.
- Good, Damaged, and Lost outcomes support partial quantities. Good and Damaged increase returned quantity; Lost increases lost quantity. Damage and loss increase unavailable inventory and create immutable incident rows with the reason. None automatically creates a fine, penalty, repair, recovery, or usable-stock restoration.
- Standalone Equipment becomes Completed only after every requested unit was issued and physically returned in good or damaged condition, with no loss. Partial actions and lost units cannot complete it. Linked equipment never completes its Facility parent.
- Overdue is derived from a passed scheduled return time plus outstanding borrowed quantity. It is displayed as an indicator and is not stored as a new request status.
- The real accountability page provides search and state filters, awaiting issuance/currently borrowed/overdue views, release and return forms, damage/loss reporting, confirmations, quantity summaries, movement history, and incident history. Request details expose the same immutable accountability data to authorized requesters and reviewers. Navigation now reaches these database-backed pages.
- The project-level release window opens exactly 30 minutes before approved pickup and closes at the approved return deadline. It applies to standalone and linked equipment without rewriting the approved schedule. Early return remains available after issuance, and uncollected quantities remain for office review rather than automatic cancellation.
- Release eligibility evaluates permanent unavailable stock, global outstanding custody, and the peak of equipment restrictions plus other approved reservations that overlap actual issuance through the approved return deadline. An unrelated future restriction no longer blocks issuance. Returns do not use this release-only gate.
- One shared helper derives Awaiting Release, Released, Partially Returned, Returned, Overdue, and Closed with Incident for both office and requester interfaces. Overdue has first precedence while custody remains outstanding; partially issued quantities cannot be displayed as returned or closed. Closed with Incident is physical-accounting information, not incident resolution.
- The incident navigation now filters through the existing incident relationship. It retains search/state filters, office ownership, requester visibility, immutable history, and read-only administrator monitoring.

## Files changed

| Area | Files |
| --- | --- |
| Transaction and validation | `app/Services/EquipmentAccountabilityService.php`, `app/Services/AvailabilityService.php`, `app/Http/Requests/RecordEquipmentMovementRequest.php` |
| HTTP, routing, and access | `app/Http/Controllers/EquipmentAccountabilityController.php`, `app/Http/Controllers/RequestController.php`, `routes/web.php`, `app/Support/RoleNavigation.php` |
| Shared accountability state | `app/Support/EquipmentAccountabilityStatus.php` |
| Interface | `resources/views/equipment-accountability/index.blade.php`, `resources/views/requests/show.blade.php`, `resources/views/components/sidebar.blade.php`, `resources/css/app.css` |
| Automated verification | `tests/Feature/Phase8EquipmentAccountabilityTest.php`, `tests/Feature/Phase8EquipmentConcurrencyTest.php`, `tests/Support/phase8_equipment_worker.php` |
| Documentation | This report, `docs/DEVELOPMENT_PROGRESS.md`, `reference/developer-handoff/REQUIREMENTS_DECISION_LOG.md` |

## Existing database tables used

No schema change was needed. The implementation uses `requests`, `request_items`, `resources`, `resource_unavailability`, `equipment_movements`, `equipment_incidents`, `request_events`, and `audit_events`. Movement idempotency uses the approved unique actor/key constraint in `equipment_movements`; request optimistic versions provide stale-form rejection.

## Automated verification

- Focused equipment accountability: **11 tests / 50 assertions passed**. The combined accountability, concurrency, availability, and resource regression run passed **41 tests / 247 assertions**. Coverage includes the 30-minute boundary, eight-day and 31-minute early rejection, pickup/late-pickup/deadline behavior, standalone/linked parity, direct POST enforcement, interval-specific unavailability, competing reservations, early returns, mixed good/lost custody, status precedence, incident filtering, and prior Phase 5/6/8 behavior.
- Real MySQL equipment race: **1 test / 14 assertions passed**. Two workers competed to release two units from an approved quantity of three. One transaction recorded two units; the stale competitor failed; exactly one movement remained; unavailable inventory stayed unchanged. Worker fixtures and barrier files were removed.
- Complete sequential suite: **145 tests / 1,343 assertions passed**. This includes existing availability, submission, Institutional Priority, approval, signature evidence, authorization, revision, and concurrency regressions.
- PHP syntax and editor diagnostics passed for the targeted PHP files. `php artisan view:cache` compiled all Blade templates. Vite 8.4.0 production build passed with only the existing optional `fontaine` warning. `git diff --check` passed.

## Database and private storage preservation

Before testing, the effective restricted MySQL connection and `SELECT DATABASE()` were verified as `dwcc_space_pass_testing`; testing credentials were denied access to the application database, and fixture cleanup was verified. Only the main agent ran database tests, sequentially.

Fresh read-only pre/post application fingerprints matched across all 26 tracked tables. The preserved baseline includes 11 users, 10 requests, 5 request items, 15 request documents, 20 document versions, 6 attachments, 8 request approvals, 8 approval actions, 0 equipment movements, 0 equipment incidents, 69 audit events, and 58 request events. Private request storage remained 6 files with aggregate SHA-256 `bfee0ed51c349d6a839141341ae705729c633c8069c67ed830ba23e6cd48d435`.

## Remaining institutional limitations

- The 30-minute early-release allowance, late pickup only before the return deadline, and no automatic cancellation are approved project-level implementation rules, not yet confirmed institutional policy.
- Repair completion, damaged-item restoration, recovered-loss handling, incident closure, fines, and penalties require institutional policy. Damaged and lost units remain unavailable until a future authorized resolution is defined.
- Facility completion authority remains unresolved. Returning linked equipment does not complete the Facility parent.
- Approved requests do not automatically expire after the scheduled end. Outstanding equipment remains returnable and overdue is derived.
- Authenticated owner browser verification was unavailable in this session.

## Owner browser acceptance results

The owner completed all **54 consolidated manual acceptance checks** and reported **54 passed / 0 failed**. Accepted coverage includes historical movement and incident preservation; early-release, late-pickup, overdue, and uncollected handling; partial and full good-condition returns; full issuance quantity accuracy; damaged and lost accountability; linked issuance and return; preservation of the Facility parent lifecycle; interval-aware equipment restrictions; incident-only filtering; requester history; read-only System Administrator access; and cross-office authorization enforcement.

The checklist below is retained as acceptance evidence. All items were incorporated into the consolidated run and are resolved.

## Retained manual acceptance checklist

1. Sign in as each equipment-owning office account. Open **Equipment Release and Return** and confirm only that office's approved equipment appears. Sign in as System Administrator and confirm the same page is read-only. An unrelated office must receive 403 or see no foreign action.
2. Prepare an Approved standalone Equipment request with stock available. More than 30 minutes before pickup, confirm the page shows the earliest release time and no release form; a direct POST must fail without changing quantities or history.
3. At exactly 30 minutes before pickup, release part of the quantity. Confirm the approved pickup/return values stay unchanged and Actual release, recipient, actor, released, remaining, and movement history appear.
4. Release another part at pickup or later but before the return deadline. At the deadline, confirm new release is rejected. Leave an unissued quantity past the deadline and confirm it says office review is required without cancellation.
5. Repeat steps 2–4 with linked Equipment. Confirm the Facility parent remains unchanged and uses the same timing rules.
6. Create an equipment unavailability period that does not overlap custody through the approved deadline; confirm release remains eligible. Create an overlapping quantity restriction; confirm release is rejected with the restriction interval. Confirm another resource is unaffected.
7. Create a competing Approved reservation and an overdue borrowed item for the same resource. Confirm issuance cannot compromise either obligation. Return the overdue item and confirm eligibility updates without schedule rewriting.
8. After issuance, return part early in Good condition, then return the remainder. Confirm early return is accepted, actual return times appear, outstanding falls correctly, and only Good quantities restore usable stock.
9. Release three units, return two Good, and record one Lost. Confirm Good 2, Lost 1, Remaining 0, Outstanding 0, **Closed with Incident**, one immutable incident, and only two units restored to availability. The underlying request must not be marked complete by the loss.
10. Record a Damaged return with the required explanation. Confirm it counts as physically returned, increases unavailable inventory, creates an incident, and does not become usable stock.
11. Verify the display sequence: Awaiting Release; Released; Partially Returned; Overdue after the deadline with outstanding custody; Returned only after all approved quantities are issued and returned without incident; Closed with Incident only after all are issued/accounted with damage or loss.
12. Open **Equipment Incidents** and confirm movement-only records are excluded while damaged/lost records remain. Apply search and state filters and confirm office scope is preserved.
13. Sign in as the requester and open **My Requests → request reference**. Confirm the same quantities, derived status, movement times, and incidents appear, with no office action controls.
14. Attempt excessive, stale-version, duplicate-idempotency, and repeated return submissions. Confirm each fails without changing prior quantities, inventory, events, or history.

## Phase 8A boundary

Individual rejection of Facility-linked equipment and the requester's Continue-or-Cancel response require new item-decision, workflow-round, notification, fulfillment-exclusion, and lifecycle behavior spanning the Phase 7 approval workflow and Phase 8 issuance safeguards. The owner approved this as Phase 8A design work after Phase 8 acceptance. Phase 8A must preserve the accepted Phase 8 custody behavior and remains separately authorized, validated, and checkpointed.

## Phase 8A manual-acceptance defect correction

Read-only inspection confirmed the application database is `dwcc_space_pass`; no current application record contained an active excluded linked item or Awaiting requester cycle, so no historical record was changed. The manual VPA 403 is intentional while requester resolution is the active stage: VPA is a later reviewer and server-side approval remains forbidden.

Added the authenticated `/notifications` (`notifications.index`) page, linked the header bell and dashboard entries, displayed rejected equipment and reasons, linked to the affected request's Continue/Cancel page, and added explicit **Awaiting Requester Decision** messaging to approval review. Notification creation is idempotent by cycle so one consolidated notification is preserved.

Focused Phase 8A validation: **11 tests / 112 assertions passed**. Full isolated regression: **156 tests / 1,455 assertions passed**. PHP syntax, Blade cache, Vite build, and `git diff --check` passed. No migration was repeated, application data was not changed, and no commit or push was made.

## Phase 8A final validation

Phase 8A final validation passed. The focused isolated MySQL run passed **9 tests / 91 assertions**; the full regression passed **154 tests / 1,434 assertions**. PHP syntax checks passed for 18 Phase 8A files, Blade cache compilation passed, the Vite production build passed, and `git diff --check` passed. `npm.cmd run build` was used because the PowerShell `npm` wrapper was blocked by local execution policy; the build reported only the existing optional `fontaine` warning.

The application migration was not repeated or reset. No credentials or backups were committed, and no commit, push, or Phase 9 work was performed.

Manual acceptance navigation: owning-office reviewer opens **Approvals** → request reference → **Approve** or **Reject**; rejection requires the **Reason** field, then choose **Approve request**. The requester opens **My Requests** → request reference → **Continue without rejected equipment or cancel**; enter the current password, tick the confirmation checkbox, then choose **Continue** or **Cancel reservation**. After Continue, reviewers repeat **Approvals** → request reference → **Approve** for the fresh round.
