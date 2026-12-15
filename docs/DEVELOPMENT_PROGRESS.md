# Development Progress

## Batch 4 — current status

The project owner reports Batch 4 Tasks 1–4 completed and accepted. **Task 5 — Batch-wide Testing and Regression remains pending and is not accepted.** The isolated test environment is not ready: `.env.testing` is absent and a verified restricted testing database account is unavailable. The application database must not be used for automated regression tests.

The earlier broad regression run is historical: **285 tests executed, 263 passed, 21 failed, 1 skipped, and 2,829 assertions**. It predates subsequent corrections and is not a final result. Earlier focused runs remain separate in their phase reports; their counts must not be added together or to the broad result. During the latest Task 5 continuation, `.env.testing` was still absent, so no database safety verifier or database-backed test was run. Scoped source/test changes received PHP syntax, Pint, route/command-registration, and diff checks only; these are not substitutes for the blocked regression suite.

Task 6 was documentation-only. Current implementation descriptions, role access, reports, testing boundaries, and retained issues are updated in the [system overview](./defense/00_SYSTEM_OVERVIEW.md), [authorization matrix](./implementation/AUTHORIZATION_MATRIX.md), [workflow reference](./defense/01_USERS_AND_WORKFLOWS.md), and [known-issues register](./defense/09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md). The documentation changes do not complete Task 5 or the Batch 4 regression gate.

### Integrated manual acceptance checklist — pending

- **System Administrator:** Verify login/email verification, Audit Logs, Role Management, Department Management, read-only Request Monitoring and System Reports, and denial of approval, endorsement, return, or inspection actions. No operational release action is exposed under the approved return-only workflow.
- **Student:** Verify login/recovery/email verification, dashboard, My Requests, request submission, status tracking, and notifications.
- **Properties Personnel:** Verify account recovery, Approval Queue, equipment catalogue/management, office-scoped access, and return/inspection controls. No operational release action is exposed under the approved return-only workflow.
- **Two-projector workflow:** Request Development Projector and Development Projector 2, quantity one each; approve both as Properties Personnel; return and inspect only the first as Good; leave the second outstanding. Verify the first is completed, the second remains pending return, administrator operational actions are denied, and cross-office actions are forbidden.
- **Reports:** Verify permissions, filters/date ranges, totals, CSV exports, and print output.
- **Responsive review:** Repeat the relevant role-specific screens/workflows at desktop, tablet, and mobile widths.

These are pending integrated owner/authorized-tester checks; prior phase acceptance does not establish that the integrated workflows were manually reaccepted.

Static review of the ten historical failures found local corrections for the standalone Equipment `Awaiting Requester Decision` deactivation expectation and the Administrator's read-only Request Monitoring navigation. The three-business-day reminder test remains subject to unresolved ISS-018. These changes have not been verified by database-backed tests; the remaining historical failures require reproduction and must not be reported as fixed.

| Historical failing method | Static disposition only; integrated test not run |
| --- | --- |
| `Batch2EquipmentManagementTest::test_deactivation_blocks_active_obligations_and_unresolved_incidents_but_not_completed_history` | The standalone Equipment `Awaiting Requester Decision` case conflicts with the approved non-reserving rule. The test now expects that standalone request to permit deactivation; linked Awaiting holds are separately covered. Rerun pending. |
| `Phase10AUiTest::test_reviewer_navigation_keeps_requester_links_and_administrator_monitoring_read_only` | The Admin controller/view already provides read-only monitoring, but the role navigation omitted its entry. The entry was added without granting approval actions. Rerun pending. |
| `Phase6CSubmissionTest::test_incomplete_submission_does_not_create_a_hold` | Purpose and schedule validation match the approved contract; no integrated reproduction or root cause established. |
| `Phase6CSubmissionTest::test_second_equipment_submission_keeps_its_draft_when_stock_is_consumed` | Expected draft-preservation behavior remains approved; no integrated reproduction or root cause established. |
| `Phase9LifecycleTest::test_custodian_rejection_allows_involved_office_view_and_routes_appeal_through_endorsers` | Appeal routing and assigned-scope behavior remain unverified in the integrated environment. |
| `Phase9LifecycleTest::test_appeal_notifications_follow_persisted_decisions_and_do_not_offer_stale_actions` | Dean remains in the requester role list; notification authorization has not been reproduced or reclassified. |
| `Phase9LifecycleTest::test_appealed_request_remains_visible_to_owner_and_only_the_assigned_office_reviewer` | Owner and assigned-office visibility assertions remain unverified in the integrated environment. |
| `RequestFormDocumentTest::test_equipment_form_keeps_snapshot_quantities_and_labels_current_catalog_names` | The view uses snapshot quantities and current catalog labels as required; historical failure remains unreproduced. |
| `VpaaRemovalTest::test_vpa_remains_assignable_and_can_access_approval_queue` | VPA remains a separate assignable role and approval reviewer; historical failure remains unreproduced. |
| `Batch3StandaloneEquipmentDecisionTest::test_parallel_office_reminders_are_once_only_and_pending_offices_remain_pending` | Date-dependent historical failure; three-business-day threshold remains unapproved under ISS-018. Neither production logic nor the test was changed. |

## Phase 7A — digitalized forms and signature images, pending owner manual acceptance

Interrupted work was recovered and integrated without changing the application database or superseding Phase 8A/9/10 work. Private, versioned reviewer image enrollment; approval-version binding; submitted Facility, Equipment and linked Equipment form rendering; pre-submission review; historical evidence; and print/Save as PDF are implemented. See the [Phase 7A report](./implementation/PHASE_07A_IMPLEMENTATION_REPORT.md) and [user guide](./implementation/ELECTRONIC_SIGNATURE_USER_GUIDE.md). Owner browser/print acceptance and institutional form/signature policy remain pending. No stage, commit, push, or Phase 11 finalization was performed.

## Accelerated completion validation — owner-reported final acceptance

Phase 8A requester choices, lifecycle appeals/cancellation/revocation, in-system notification read state, scoped reports/exports, administrator audit/directories, dashboard corrections, and historical evidence presentation were integrated without new schema or application-database writes. The prior isolated MySQL baseline was **166 tests / 1,553 assertions**. The owner subsequently reported **8/8 final manual acceptance scenarios passed** with no issue. Institutional legal signature, provider, repair, and Facility-completion policies remain unresolved. See the [consolidated completion report](./implementation/PHASE_09_10_COMPLETION_REPORT.md). No commit or push is recorded.

## Phase 8 — Equipment accountability completed and accepted

Implemented office-scoped accountability for approved equipment quantities, return/inspection, legacy release movement handling, immutable movement and incident history, transactional inventory updates, standalone completion rules, linked Facility lifecycle preservation, requester tracking, and read-only administrator monitoring using the approved schema. The later Batch 3 owner clarification makes return-only accounting the active workflow; manual release is not an operational prerequisite or route. The older 30-minute release-window behavior is historical and superseded; the approved schedule continues to determine overdue accountability. Other targeted corrections use interval-aware equipment unavailability and competing-reservation protection, centralize six derived accountability display states, expose actual accountability timestamps and quantities, and make the incident view genuinely incident-only. The owner completed the consolidated manual acceptance run with **54/54 checks passed and zero reported failures**. The relevant Phase 5/6/8 regression run passed **41 tests / 247 assertions** and the prior complete sequential suite passed **145 / 1,343**. Details and retained acceptance evidence are in the [Phase 8 implementation report](./implementation/PHASE_08_IMPLEMENTATION_REPORT.md).

The linked-equipment item rejection and requester Continue-or-Cancel workflow is a separate cross-phase requirement designated **Phase 8A**, not a defect in the authorized or accepted Phase 8 scope. It has since been implemented and validated; the owner reports **8/8 final manual acceptance scenarios passed**. Preserve Phase 8 custody, inventory, history, authorization, and issuance safeguards. The dated Phase 8A report records the earlier validation state; the later owner-reported acceptance is summarized above.

## Phase 7 — Electronic approvals and workflow execution, completed and accepted

Implemented approval queues/review pages; all four Facility routes, parallel standalone Equipment owners, exact current-stage decisions, authenticated consent and document-version evidence, reject/return reasons, Adviser Facility self-endorsement, and eligible post-submission revision/resubmission with fresh workflow rounds. Rejected and returned requests show red or amber evidence panels directly below status/details with the recorded reason, reviewer, role, decision time, and an authorized Edit and Resubmit Request action for returned requests only. Request history uses human-readable labels, timestamps, outcome indicators, and separate reason blocks while retaining earlier feedback after resubmission. Owner manual acceptance concluded with **22/28** initial checks, **9/10** targeted retests, and **4/4** final UI verification checks; all identified issues are resolved and Phase 7 is accepted. The final focused run passed **12 tests / 232 assertions** and the complete isolated suite passed **133 / 1,279**. Blade compilation, Vite build, restricted testing connection/cleanup, and Git diff checks passed. Fresh read-only fingerprints confirmed the application database and six private request files remain unchanged. Institutional electronic-signature policy, orphan-file reconciliation, and later-phase requirements remain documented in the [Phase 7 implementation report](./implementation/PHASE_07_IMPLEMENTATION_REPORT.md). No commit or push was performed, and Phase 8 requires separate authorization.

## Phase 6C — Submission and workflow initialization, completed and accepted

Implemented transactional Facility, standalone Equipment, and linked Equipment submission; private versioned LOI/floor-plan handling; final availability checks and blocking holds; route snapshots for the four Facility paths and distinct equipment owners; details/history; actor-scoped idempotency; and audit events. The owner's initial browser review passed 27/30 checks and identified three document presentation/action defects. Final targeted corrections show saved draft filenames and explicit Replace File, View, and Download controls, and verify private file metadata, existence, and hash before submission. The owner passed all 10 targeted document-handling retests and accepted Phase 6C. An isolated MySQL race confirmed an Institutional Priority booking and competing ordinary Facility submission cannot both hold the same interval. Focused Phase 6C passed 21 tests/232 assertions, existing Phase 6A/6B regressions passed 43/379, and the full isolated suite passed 119/1,010. PHP lint, Blade compilation, Vite build, Git diff check, restricted testing connection, and unchanged read-only application database/private storage fingerprints passed. No schema migration, application data mutation, commit, push, or Phase 7 action occurred. Institutional signature/retention policy and post-submission edit invalidation remain assigned to future phases. Details and preserved limitations are in the [Phase 6C implementation report](./implementation/PHASE_06C_IMPLEMENTATION_REPORT.md).

## Phase 6B — Reservation drafts, calendars, and institutional schedule blocks

Implemented the approved draft-only reservation workflow for Facility and Equipment requests, including incomplete draft persistence, requester-owned draft editing, linked parent/child equipment drafts, resource lock and availability validation, a readable calendar, and office-scoped institutional schedule block creation for COMLAB and ISSO. Submission, approvals, signatures, issuance/return, notifications, automatic expiration, external calendar integration, and Phase 6C remain deferred.

Phase 6B correction validation passed 13 tests/60 assertions; combined Phase 6A, concurrency, and Phase 6B validation passed 27 tests/224 assertions; Phase 5 regression passed 16 tests/125 assertions; and the complete isolated suite passed 82 tests/623 assertions. The Institutional Priority advance-notice correction covers regular four-day/no-maximum behavior, authorized same-day through three-day priority blocks, rejection of unauthorized bypasses, operating-hour/past-time protection, conflict handling, and picker guidance. The application baseline remained unchanged at 11 users, 33 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 1 unavailability, 4 requests, 0 request items, and 1 schedule block. PHP lint, Blade caching, Vite production build, and diff checks passed; Vite emitted only the existing optional `fontaine` warning. No application migrations, seeders, or mutations were authorized.

## Phase 0 — Analysis and planning

Completed and approved by the project owner. Repository, Laravel skeleton, environment, Option A handoff, React source snapshot, roles, workflows, UI requirements, defects, and unresolved requirements were inspected.

## Phase 1 — Database design and ERD

Completed as a provisional documentation package. Created 14 initial database-design documents plus a development progress record and decision log.

## Phase 1.1 — Database design review and corrections

Completed as documentation-only corrections. The revised design has exactly 25 business tables and 58 physical foreign keys. Added complete physical Mermaid/PlantUML ERDs, module ERDs, an attribute-level dictionary, a one-constraint-per-FK audit, linked-child uniqueness, separate concurrency/revision/workflow versions, inventory checks, non-null settings ownership, and native Laravel notification compatibility. SQL remains review-only and was not executed.

## Phase 1.2 — MySQL execution validation and final corrections

Completed in the isolated `dwcc_space_pass_validation` database. The first import exposed MySQL error 3818 for the auto-increment self-parent CHECK; that constraint was removed and replaced with Laravel transaction/service validation. The corrected schema imported successfully on MySQL 8.0.46 with 25 tables, 58 foreign keys, 16 CHECK constraints, 22 non-primary unique constraints, and all tables using InnoDB. Synthetic constraint tests passed, including the composite logical-document current-version test. No application database, migrations, models, controllers, frontend, dependencies, source snapshot, or handoff files were modified.

## Phase 1 gate (completed)

The owner approved the final validated schema and authorized Phase 2 implementation.

## Phase 2 — Laravel foundation and shared UI

Authorized and implemented. Added dependency-ordered Laravel migrations for the approved 25 domain tables, Eloquent models and relationship mappings, repeatable reference-data seeding for 8 departments, 11 roles, and 5 offices, Asia/Manila configuration, and a reusable Blade foundation shell with shared UI components. The foundation preview is data-backed but is not a completed business dashboard.

Application database verification found 33 tables total: 25 domain tables and 8 Laravel infrastructure tables, with 58 foreign keys and 16 CHECK constraints. A final additive migration aligned `users.email_verified_at` to `DATETIME(6)`. Vite build, Blade cache, migration status, repeatable seeding, Laravel tests, and desktop/mobile browser smoke checks passed.

## Phase 3 — Authentication, authorization and account management

Implemented the built-in Laravel authentication boundary, Student registration, verification and password recovery routes, active-account and stable-role middleware, authenticated dashboard/profile, admin account management, transaction-safe Adviser/Dean assignment checks, first-administrator command, audit events, original source asset copies, and an isolated MySQL authentication test suite. The public foundation preview is no longer the entry point. See the Phase 3 implementation reports.

## Phase 3.1 — Authentication and account corrections

Completed corrections for the preserved administrator account, local personal-email provisioning, log-mail verification messaging, administrator email changes, first-admin audit/verification behavior, administrator editing, assignment synchronization, activation/reassignment uniqueness, office-role restrictions, and last-administrator protection. The isolated suite now passes 16 tests and 59 assertions. No application or validation database records were reset or deleted.

The subsequent professor clarification excluding System Administrator accounts from User Management was implemented at query, form, service, endpoint, empty-state, and navigation levels. Additional isolated tests cover exclusion, search totals, direct endpoint rejection, role escalation, empty states, active navigation, and administrator access. The final Phase 3.1 regression suite, including later account-management corrections, passed 26 tests and 131 assertions.

## Phase 4 — Role-specific dashboards and navigation

Implemented a shared database-backed dashboard for all 11 roles, server-checked role navigation, future-module coming-soon states, and User Management role/department/office/status filters. Full isolated test suite: 29 tests and 182 assertions. See the Phase 4 implementation reports.

## Phase 5 — Resource management

Implemented the approved Facility and Equipment management slice using the existing schema. Added owner-scoped policies, transactional resource and unavailability services, Blade management screens, navigation routes, and focused regression coverage. Focused Phase 5 tests passed 4 tests and 10 assertions; the complete isolated suite passed 43 tests and 284 assertions. See the Phase 5 implementation reports. Issuance/return, period-aware availability, reservation conflict policy, and approval workflows remain future phases.

## Phase 5.1 — Resource management corrections

Corrected linked-equipment obligation accounting, schema-sized resource validation, locked unavailability overlap handling, conservative deactivation conflicts, authorization ordering, resource audit events, dedicated Facility/Equipment UI, navigation/detail corrections, and regression coverage. The final focused suite passed 16 tests and 124 assertions; the complete isolated suite passed 55 tests and 398 assertions. The manually created application resources and unavailability record were preserved; no application database records were modified by testing.

## Phase 6A — Availability foundations

Implemented the approved read-only availability foundations without migrations, seeders, request workflow writes, or application-database mutation: timezone-normalized half-open intervals, centralized request status/expiration rules, structured facility/equipment availability results, combined temporary/reserved equipment peaks, exclusive linked-child ownership safeguards, privacy-safe conflicts, and deterministic resource lock coordination. Phase 6B request submission, approval, scheduling, issuance, and expiration execution remain out of scope.

The protected application baseline remains 11 users, 32 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 2 resources, 0 requests, 0 request items, 1 unavailability, and 0 schedule blocks.

## Next gate

Explicit owner approval is required before Phase 6B request workflow implementation.

## Phase 8A — final validation before acceptance

Added focused linked-equipment decision coverage and completed isolated validation. Focused Phase 8A: **11 tests / 112 assertions passed**. Full regression: **156 tests / 1,455 assertions passed**. Added authenticated `/notifications` visibility with rejected-item reasons and affected-request navigation, plus explicit paused-stage messaging for later reviewers. The VPA 403 remains intentional while requester resolution is active; server-side authorization was not weakened. PHP syntax, Blade cache compilation, Vite production build (`npm.cmd run build`), and Git diff checks passed. The application database migration remained applied and was not repeated or reset. Owner manual acceptance should use **Notifications** → **Open affected request** → **Review Continue or Cancel options**, then **Continue without rejected equipment** or **Cancel reservation**. No commit, push, or Phase 9 work was performed.

Phase 6A.2 final correction results: authorization and availability focus passed 13 tests/58 assertions; the combined Phase 6A, concurrency, and Phase 5 run passed 30 tests/289 assertions; the complete isolated suite passed 69 tests/563 assertions. The application baseline, including the credential-inclusive aggregate fingerprint, matched before and after testing.

## Phase 6A.1 — Availability corrections and concurrency verification

Corrected fail-closed equipment results, authorized self-exclusion, malformed interval handling, effective linked-parent status, transaction-required locking, and fresh committed reads. Added committed-fixture MySQL worker verification for allocation, restriction, reduction, rollback, lock ordering, and stale snapshots. Focused Phase 6A.1 validation passed 9 tests and 105 assertions; Phase 5 regression passed 16 tests and 125 assertions; full isolated validation passed 64 tests and 504 assertions. The application baseline and credential-free integrity fingerprints matched before and after testing.

## Phase 6B — consolidated implementation awaiting owner browser acceptance

Implemented draft-only Facility/Equipment requests with exclusive linked-child equipment allocations and browser-form association, save/reopen/update/add/remove, functional Monthly/Weekly/Daily calendar, availability-aware date and time selection with exact server preview, the four-calendar-day ordinary Facility minimum and authorized short-notice Institutional Priority exemption, and transactional own-Draft deletion with protected-history checks and audit. No submission or downstream workflow was implemented. Final isolated runs: Phase 6B 25 tests/172 assertions; Phase 6A availability 13/58; concurrency 1/106; Phase 5 resource regression 16/125; complete suite 94/735. PHP lint (93 files), Blade compilation, Vite build and diff checks passed. Restricted testing database and unchanged application record/fingerprint baseline verified: 11 users, 33 audit events, 2 assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 1 unavailability, 5 requests, 0 request items and 1 schedule block. No authenticated browser verification was performed in this session; see the [Phase 6B implementation report](./implementation/PHASE_06B_IMPLEMENTATION_REPORT.md) for the manual acceptance checklist and remaining limits. Owner approval is required before any next phase.

## Phase 6B — final browser-acceptance corrections

The owner's review of the preceding build passed 34/42 checks and requested compact scheduling controls plus deletion access on the actual My Requests page. These targeted UI/navigation corrections are complete; accepted linked-equipment, calendar, notice-policy, and secure deletion service behavior was preserved. Four new focused regression cases cover deletion display/authorization context, SVG sidebar icons, and arbitrary-minute draft restoration. The new focused run passed 29 tests/215 assertions; the separate complete isolated run passed 98 tests/778 assertions. PHP lint (93 files), Blade compilation, Vite build, and diff checks passed. The effective restricted testing connection and pre-reset guard were verified. Read-only application counts and credential-inclusive aggregate fingerprints matched before/after testing: 11 users, 33 audit events, 2 assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 1 unavailability, 7 requests, 1 request item, 1 schedule block. The new compact controls and My Requests deletion UI still require owner browser retesting; no authenticated browser result is claimed for this build. See the [Phase 6B implementation report](./implementation/PHASE_06B_IMPLEMENTATION_REPORT.md). No application database mutation, migration, seed, credential change, commit, push, or Phase 6C work was performed.

## Phase 10A — UI refinement awaiting owner acceptance

Refined authenticated spacing, the header account dropdown, request document and approval history presentation, requester Continue/Cancel dialogs, printed form guidance, signature image states, and the public landing page. A later owner visual review revealed a stale Vite hot marker; the build script now clears it. The earlier owner-provided official DWCC seal was recovered and reused across landing, sidebar, authentication, and request forms. The full verification result and manual checklist are in [the Phase 10A report](./implementation/PHASE_10A_UI_REFINEMENT_REPORT.md). Phase 11 and GitHub synchronization remain pending owner acceptance.

## Final Batch 3 integration and demo database setup — database ready; acceptance pending

The current `revision/batch-4-wip` HEAD (`a120e7718c9b2c719143e1523793b266954325ba`) already contains approved Batch 3 commit `fa9a37ce3b149e91c196668efd1555967d5e7144`. After fetching `origin`, the approved commit was confirmed on `origin/revision/batch-3`; the branch already contains it, all 25 migration files match, and the approved baseline initializer, seeder files, and Artisan registration match. No merge, commit, or push was needed or performed. The existing ahead-by-two branch history and all dirty/untracked Batch 4 work were preserved.

Provisioned an empty `dwcc_space_pass_fresh` schema and dedicated `dwcc_baseline@localhost` initializer account on the verified local MySQL 8.4.11 instance. The previous `.env` was saved outside Git under LocalAppData; the ignored `.env` now selects the fresh target and dedicated account. The guarded baseline target check passed, and inspection confirmed the expected UUID/port, exact literal-schema grant, no active roles, enabled foreign-key and unique checks, and repeatable-read isolation. At this checkpoint the target has **0 tables, 0/25 migrations, no seeded accounts/resources, and no integrity marker**. The guarded initializer has not run because its required initial administrator password must be chosen through hidden interactive prompts. The original `dwcc_space_pass` database was not modified.

Checks during initial setup: `php -v` reported PHP 8.5.11; `composer -V` reported Composer 2.11.1; PHP lint passed for 191 files; `npm run build` passed with Node 24.21.0 and Vite 8.4.0 (the optional `fontaine` package was unavailable, so optimized font fallbacks were skipped); and `git diff --check` passed. The read-only baseline guard passed. No test suite or destructive test ran. The following stage-3 update records application startup, Mailpit status, and the remaining acceptance work.

Follow-up: the owner confirmed the guarded initializer completed successfully. Read-only verification showed 25 applied migrations, the baseline marker, 10 roles, 8 departments, 5 offices, and 31 users. Created separate `dwcc_runtime@localhost` with only `SELECT`, `INSERT`, `UPDATE`, and `DELETE` on the literal `dwcc_space_pass_fresh` schema; `dwcc_baseline` remains separate for guarded initialization and migrations. The ignored `.env` was backed up outside the repository before switching it to `dwcc_runtime`; `php artisan config:clear` completed, and Laravel connected as `dwcc_runtime@localhost` to the correct server/schema. `SHOW GRANTS` confirmed only `USAGE` plus the fresh-schema CRUD grant, with no active roles. A connection attempt to `dwcc_space_pass` was denied with SQLSTATE 1044. Browser testing was not started. Mailpit and manual workflow acceptance remain unavailable/pending, and automated testing stays deferred. No migrations, seeders, tests, commit, or push ran during this runtime-account task.

## Stage 3 — local startup and safe application checks

Laravel 13.44.1 booted under `APP_ENV=local` using `dwcc_runtime@localhost` and `dwcc_space_pass_fresh`. The database-backed `sessions`, `cache`, `cache_locks`, `jobs`, and `failed_jobs` tables were present. The checked storage logs, framework cache/session/view directories, and `bootstrap/cache` were writable. The administrator account is active but has no `email_verified_at` value.

The Vite production build passed on Node 24.21.0 / Vite 8.4.0 (with the optional `fontaine` font-fallback warning). `php artisan serve --host=127.0.0.1 --port=8001` is running on loopback. `GET /login` returned HTTP 200 with a form and CSRF meta tag; the two referenced production JS/CSS assets also returned HTTP 200. Two database session rows were present after the guest-page requests; no request workflow was performed and `requests` remained empty. No credential was submitted, no browser workflow was tested, and no migration, seeder, automated test, commit, or push ran.

Mailpit is not running. The official v1.35.1 Windows x64 archive was downloaded to the current user's LocalAppData and matched its GitHub release SHA-256, but Windows Application Control blocked execution of `mailpit.exe`; it was not bypassed. SMTP 1025 and web inbox 8025 remain closed. Email verification/recovery and authentication beyond the guest login page are blocked until IT/admin allows this binary or supplies an approved Mailpit installation. Existing Laravel logs contain eight older `QueryException` entries (four on Dec 12 and four on Dec 13); the latest entries report a missing `sessions` table from earlier setup activity. That table now exists, and no error was added by the current login-page requests. Stages 1–2 remain complete; stage 3 is **IN PROGRESS**, stage 4 is **PENDING**, and stage 5 is **PENDING**.
