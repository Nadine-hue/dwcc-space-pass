# Phase 0 â€” complete VPAA system-role removal

**Date:** 2026-12-10 (Asia/Manila)
**Branch:** `main`
**Status:** Implemented without commit or push. Phase 1 has not started.

## Authority and scope

The owner approved deletion of VPAA users 7 and 13, request graphs 11â†’12, 18â†’19, 16, 20, and 32, and disposable dependent records. Preflight found request 17 (`SP-3YVHAUN57WTL`, â€œAI Webinarâ€) as a child of 16. The owner separately approved including request 17 and its dependent demo records. The final deleted request set was **11, 12, 16, 17, 18, 19, 20, 32**. The fifth VPAA `request_approvals` row omitted from the earlier four-ID list was ID **32**; the five were 1, 2, 4, 5, and 32.

No Office Management, User Management, Equipment Management, collection/release, or document-upload redesign was implemented. VPA role ID 5 and its one existing account were preserved; no VPAA duties were transferred.

## Preflight and backups

- Confirmed PHP 8.5, Composer, Git `main`, and the effective MySQL application database via Laravel and `SELECT DATABASE()`: `dwcc_space_pass`.
- Confirmed the isolated testing connection via `tests/Support/verify_testing_database.php`: MySQL `dwcc_space_pass_testing` with `APP_ENV=testing`.
- Full application SQL backup: `storage/app/private/backups/vpaa-phase0-20261210-133801.sql` (283,092 bytes; SHA-256 `31bf898da3e58a6018e69ea17881656abd37e18bb12e7db82f039323eace5066`).
- Exact affected-row export, including request 17: `storage/app/private/backups/vpaa-phase0-affected-20261210-133906.json` (106,866 bytes; SHA-256 `09691a33f97519a8e5870fc3aa5e19817d019c80f43b4a907b10d0c344d63c74`).
- Six private uploaded PDFs were hash-verified and backed up under `storage/app/private/backups/vpaa-phase0-uploaded-files/` before their original paths were deleted. Backup count is 6; original count is 0.
- The stale testing database was separately backed up before applying its four pending *existing* migrations: `storage/app/private/backups/vpaa-phase0-testing-20261210-134738.sql` (69,076 bytes; SHA-256 `9fd2d9df81b2a5d43a2ae11ea2e1023de16d39e06b6b310dd23501b69bb3fc0a`). No application-database migration ran.
- Confirmed the eight-request parent/child closure, exact role code and account relationships, complete exported rows, and every foreign-key dependency before the transactional deletion. The preflight refused any changed row or unapproved dependency. Foreign-key checks remained enabled.

## Records deleted

| Table | Deleted |
|---|---:|
| `roles` | 1 |
| `users` | 2 |
| `requests` | 8 |
| `request_items` | 3 |
| `request_documents` | 13 |
| `document_versions` | 18 |
| `attachments` | 6 |
| `approval_actions` | 8 |
| `approval_action_documents` | 8 |
| `request_approvals` | 8 |
| `request_events` | 52 |
| `audit_events` | 23 |
| `idempotency_keys` | 7 |

Verified zero affected records in `request_facilities`, `approval_route_steps`, `notifications`, `appeals`, `appeal_endorsements`, requester decision tables, `equipment_movements`, `equipment_incidents`, `condition_logs`, `account_strikes`, `signature_versions`, and `sessions`. Non-VPAA approval rows within the eight disposable requests were deleted only as part of their approved complete graphs. No shared resource, facility, equipment, unrelated request, or VPA row was deleted.

## Before and after

| Table | Before | After |
|---|---:|---:|
| `roles` | 11 | 10 |
| `users` | 12 | 10 |
| `requests` | 26 | 18 |
| `request_items` | 18 | 15 |
| `request_documents` | 39 | 26 |
| `document_versions` | 51 | 33 |
| `attachments` | 19 | 13 |
| `approval_actions` | 40 | 32 |
| `approval_action_documents` | 54 | 46 |
| `request_approvals` | 40 | 32 |
| `request_events` | 224 | 172 |
| `audit_events` | 149 | 126 |
| `idempotency_keys` | 21 | 14 |
| `resources` | 7 | 7 |
| `equipment_movements` | 3 | 3 |
| `notifications` | 10 | 10 |

All seven resource rows retained their exact preflight `total_quantity` and `unavailable_quantity` values. The approved graph contained no equipment movements, incidents, or condition logs; availability quantities were unchanged.

## Application and workflow

Removed VPAA from account creation/reassignment allowlists, requester routes and policies, submission checks, reviewer routes and scoping, dashboard/navigation, calendar, reports, appeal and lifecycle permissions, notifications, signature enrollment, printed electronic-review labels, seeding, and obsolete route-snapshot filtering. The current immutable approval route now begins with the existing department stage as applicable; Academic COMLAB uses Adviser â†’ Dean, Academic ISSO uses Adviser **or** Dean, Non-Academic ISSO uses Dean, other owners remain parallel, owning-office review remains, and VPA remains the final Facility reviewer. Standalone Equipment keeps independent owner reviews. No new request creates a VPAA stage; no remaining active workflow event contains VPAA. The pre-signed-upload policy is documented but the upload redesign is deferred.

## Modified files

**Application and seeder:** `app/Http/Controllers/{AdminUserController,AppealController,ApprovalController,CalendarController}.php`; `app/Http/Requests/SignatureUploadRequest.php`; `app/Policies/RequestPolicy.php`; `app/Services/{AccountManagementService,DashboardDataService,RequestApprovalService,RequestDraftService,RequestLifecycleNotificationService,RequestLifecycleService,RequestSubmissionService,RequestWorkflowService,ReservationReportService}.php`; `app/Support/RoleNavigation.php`; `database/seeders/ReferenceDataSeeder.php`; `routes/web.php`; `resources/views/dashboard.blade.php`; `resources/views/requests/form-document.blade.php`; `resources/views/requests/partials/decision-actions.blade.php`.

**Tests:** `tests/Feature/{Phase10AUiTest,Phase41AccountRegressionTest,Phase6CSubmissionTest,Phase7ApprovalTest,Phase9LifecycleTest}.php`; new `tests/Feature/VpaaRemovalTest.php`.

**Current documentation:** `AGENTS.md`; `README.md`; `docs/DECISION_LOG.md`; `docs/implementation/AUTHORIZATION_MATRIX.md`; `reference/developer-handoff/{00_PROJECT_OVERVIEW,02_SCREEN_INVENTORY,05_PAGE_SPECIFICATIONS,06_COMPONENT_LIBRARY,07_UI_INTERACTION_LOGIC,08_CONDITIONAL_RENDERING,09_USER_ROLES_AND_PERMISSIONS,10_BUSINESS_RULES,11_STATE_MANAGEMENT,14_FACILITY_RESERVATION_LOGIC,16_ELECTRONIC_APPROVAL_AND_SIGNATURE_WORKFLOWS,24_LARAVEL_ROUTE_MAPPING,26_SECURITY_REQUIREMENTS,27_DEPENDENCIES_AND_RISKS,28_EDGE_CASES_AND_EXCEPTIONS,29_FUNCTIONAL_TEST_CASES,31_REQUIREMENTS_TRACEABILITY_MATRIX,32_UNRESOLVED_REQUIREMENTS,34_MASTER_CODEX_PROMPT,AGENTS,CURRENT_SYSTEM_REQUIREMENTS,DATABASE_REQUIREMENTS,README,REQUIREMENTS_DECISION_LOG}.md`; `reference/developer-handoff/screenshots/README.md`; this report.

Original Make source snapshots, historical implementation reports, and the pre-existing untracked `docs/defense/` directory were not changed. Historical source-derived VPAA references in handoff excerpts are explicitly labeled historical and do not describe current behavior. The print copy-distribution guide still says â€œVPAA Officeâ€; it is a physical-paper instruction, not an in-system role or approval stage, and its institutional policy was not changed by this phase.

Final Git status: 55 tracked files modified, plus this new report and `tests/Feature/VpaaRemovalTest.php`; the pre-existing untracked `docs/defense/` remains untouched. `git diff --shortstat` reports 153 insertions and 131 deletions across the 55 tracked files. No commit or push was made.

## Verification and tests

- Production database: zero VPAA role, accounts, role-linked approval rows/actions, route steps, and workflow-event text; all eight approved request IDs absent. VPA role ID 5 and one existing account remain.
- Database integrity: checked all **105** foreign-key constraints (including composite keys); **zero orphan rows**. Foreign-key checks were never disabled.
- Seeder and authorization targeted tests: `VpaaRemovalTest`, **4/4 passed, 26 assertions**. Covers no VPAA reseeding, direct HTTP create/reassignment denial even with a stale role row, deleted legacy-session denial, VPA account creation and queue access.
- Updated VPAA-specific assertions in existing tests; the four-Facility-route test reached and completed its approval route after its obsolete acknowledgement fixture was corrected.
- Full isolated-database regression: **223 tests, 133 passed, 69 failures, 21 errors, 1,550 assertions**. Therefore full regression is **not green**. Failures span older authentication, UI, reservation, submission, approval, linked-equipment, lifecycle, and document-form test classes. Examples include outdated UI labels and reservation form names, missing policy acknowledgements in older submission fixtures, and obsolete route/stage expectations. These are not resolved in this VPAA-only phase; they require a separate test-baseline review before claiming complete regression clearance. The full suite did not run against the application database.
- PHP syntax checks passed for changed PHP files; `git diff --check` passed. No dependencies were installed and no commit/push was made.

## Rollback and limitations

Keep the private SQL and exact-row backups together with the six uploaded-file backups. **Do not import the full SQL dump over a live database** after new data may have been written. For rollback, first restore the SQL dump into an isolated recovery database, verify its checksum and FK integrity, compare any post-backup activity, then plan a transactionally ordered, targeted reinsert of the exported rows and restore the six PDFs to their original private paths. Recheck referential integrity and availability before reopening writes. A full in-place database restore is appropriate only under a separately approved maintenance/point-in-time recovery plan.

Remaining work is limited to regression-baseline modernization and confirmation of the physical copy-distribution policy; neither authorizes Phase 1 or the deferred signed-document upload redesign. Phase 0 code and database cleanup are complete, but broad regression clearance is not established.
