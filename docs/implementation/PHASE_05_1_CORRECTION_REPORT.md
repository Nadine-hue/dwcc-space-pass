# Phase 5.1 Resource Management Correction Report

## Confirmed defects corrected

1. Borrowed/reserved inventory queries previously used a parent-canonical compatibility rule. Phase 6A supersedes that rule: standalone Equipment items and linked child Equipment items are authoritative; Facility-parent equipment rows are integrity conflicts and are not silently counted, discarded, or deleted. Borrowed is `released - returned - lost` across all statuses. Reserved is `max(requested - released, 0)` for effective blocking statuses. Conflicting ownership or movement data blocks unsafe mutation.
2. Resource validation now matches MySQL: code max 80, category max 150, unsigned integer max 4,294,967,295, required kind-specific fields, and `unavailable_quantity <= total_quantity`. Updates cannot silently reset omitted quantities; kind and office are immutable.
3. Unavailability mutations now normalize input in the configured campus timezone, lock the resource row, validate positive future periods, reject blocking request conflicts, and validate the proposed state against permanent unavailable, borrowed, reserved, and temporary peak obligations. Existing records are excluded when edited, so their contribution is replaced rather than double-counted. Adjacent periods remain valid. Expired active records are retained for history but excluded from the current/future conservative peak; period-specific availability remains deferred to Phase 6.
4. Resource deactivation is conservatively rejected when borrowed/reserved or Submitted/Pending Approval/Approved request obligations exist. No request is cancelled, revoked, deleted, or silently modified.
5. Authorization is enforced before resource-specific validation for create, edit, and unavailability requests. Invalid kinds, Service, and Technical Services are rejected. Administrator overview remains read-only.
6. Resource and unavailability mutations now use the existing `audit_events` mechanism with actor, role, department, subject, action, outcome, details, correlation ID, and server timestamp. Actions include `resource.created`, `resource.updated`, `resource.activated`, `resource.deactivated`, and matching `resource_unavailability.*` actions.
7. Generic resource UI was replaced with dedicated Facility Management and Equipment Management headings/listings, accurate inventory columns, status/office filters, responsive two-column forms, required-field cues, and facility-specific empty states. No facility-location field was added because SCR-047 specifies name, owner, capacity, and description and the existing schema has no location column.

## Integrity definitions

For an equipment resource, recorded balance is `max(0, total - permanent unavailable - temporary current/future peak - borrowed - reserved)`. Temporary unavailability uses the maximum simultaneous quantity, not the sum of non-overlapping periods. Expired periods remain visible as historical records but do not reduce the current recorded balance. Endpoints are non-overlapping, so adjacent periods are accepted. Any mutation that would exceed total inventory is rejected with a validation message. Existing request status is never changed by resource management.

Superseded historical note: linked allocation ownership no longer follows a parent-canonical duplicate rule. Phase 6A approved exclusive child ownership; no conflicting row is silently discarded.

Dedicated resource filters retain Facility or Equipment context through search, status, office filtering, pagination, and clear actions. Equipment listings separately identify permanent unavailable, temporary unavailable, borrowed, reserved, and recorded balance. Recorded balance is a conservative inventory snapshot, not real-time or date-specific availability.

## Database safety and results

The application baseline was captured on `dwcc_space_pass` before testing and compared afterward: 11 users, 30 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 0 requests, 0 request items, and 1 unavailability row both before and after. The resource and unavailability records are preserved manual browser-verification records. Schema counts remained 25 domain tables, 57 foreign keys, 16 CHECK constraints, and 22 domain unique constraints.

The effective test connection was verified with `APP_ENV=testing`, MySQL, and `SELECT DATABASE()` returning exactly `dwcc_space_pass_testing`. The restricted account had privileges only on that database; access to application, validation, and recovery databases was denied. No application migrations, seeders, account changes, credential changes, or application database mutations were performed.

## Actual verification

- Focused Phase 5.1 suite: 16 tests, 124 assertions passed.
- Complete suite: 55 tests, 398 assertions passed.
- PHP syntax checks: passed.
- Blade compilation: passed with `php artisan view:cache`.
- Vite production build: passed with `npm.cmd run build`.
- `git diff --check`: passed.
- Preliminary manual browser checks: 31 passed, as independently reported.

The final browser correction scope was independently reported as working for facility/equipment creation, temporary unavailability creation, inventory calculations, dynamic dashboard counts, and cross-office restrictions. Automated assertions additionally verify generated resource edit URLs, type-specific detail summaries, facility quantity tamper resistance, and the requested equipment overlap boundaries; these are not substitutes for browser checks.

## Remaining institutional decisions and limitations

The full Phase 6 availability/scheduling engine, external booking coverage, issuance/return workflows, damaged-stock recovery, and formal reservation conflict policy remain outside this correction. Until those policies are approved, conflicting resource/unavailability mutations are rejected conservatively rather than cancelling or revoking requests.

## Manual review checklist

Review Facility Management and Equipment Management as every permitted owner role; verify administrator read-only access; try invalid Service/Technical Services create URLs; test cross-office direct URLs and tampered ownership; create/edit/deactivate/reactivate resources; exercise borrowed/reserved linked fixtures; verify overlapping versus adjacent unavailability; confirm audit events; and verify responsive desktop/mobile forms and empty states. No Phase 6 behavior should be enabled by this review.
