# Decision Log

## Batch 4 Task 5 — reminder deadline remains unresolved

- ISS-018 remains open; no reminder deadline has been approved.
- Seeded 3/2/1-day reminders are illustrative examples, not an approved scheduler policy. The three-business-day assertion in the historical reminder test is not authoritative.
- Do not change production reminder behavior or treat that historical test as resolved until the owner confirms the deadline. After confirmation, use a deterministic test clock to validate the approved rule.

## Phase 0 — approved complete VPAA removal

The owner approved deleting the verified disposable VPAA users (7, 13), the complete development/demo request graphs (11, 12, 16, 17, 18, 19, 20, 32) and their dependent test evidence, and then the VPAA role after dependency review and a verified backup. Request 17 was found as child of 16 during pre-implementation verification and separately approved for inclusion. VPAA is no longer a system account, requester, reviewer, assignable role, or approval stage. VPA remains active and independent without inheriting VPAA responsibilities. Required documents are signed by VPAA manually before upload; the full signed-document upload redesign is deferred to Request Management. This latest decision supersedes earlier 11-role counts and VPAA workflow directions below, which remain historical records. Future installations must not reseed VPAA. No role-retirement system or synthetic VPAA approval is authorized.

## 2026-12-10 — accelerated Batch 1 administrative foundation

The owner approved direct implementation of clear Batch 1 requirements without a separate ERD gate for straightforward incremental schema changes. New offices remain unassigned at creation; their manager role is not configured in the Add/Edit Office forms. Technical Support is subordinate to ISSO, while COMLAB, ISSO, Properties, and General Services remain independent. Existing office-role mappings and institutional records are preserved. System Admin-created accounts receive unique generated temporary passwords, displayed once to the administrator after creation, and the account holder must change the password before using the application. No shared default password or new configurable permission engine is authorized. The owner separately approved a resume-safe repair of the partially applied office hierarchy migration; the unsupported MySQL self-reference CHECK was removed, with hierarchy validation enforced transactionally in the service layer.

## 2026-11-28 — Phase 1 proposed database design

- The owner authorized Phase 1 database design and ERD documentation.
- The design targets Laravel 13, MySQL 8.0.30, and `dwcc_space_pass`.
- Campus timezone direction is `Asia/Manila`; timestamps are proposed for UTC storage with campus-local scheduling/display.
- Facilities, equipment, and services share a typed `resources` table.
- Historical Phase 1 wording described canonical parent inventory allocation; this is superseded for Phase 6A by exclusive linked Equipment child ownership. The parent retains facility context and shared workflow only.
- Approval/signature evidence is immutable and version-bound; legal validity remains unresolved.
- Reports and dashboard values are derived queries, not persisted report tables.
- No SQL was executed and no application/schema files outside `docs/` were changed.

## 2026-11-29 — Phase 1.2 execution validation

- Validation was performed only in the separately created `dwcc_space_pass_validation` database; the application database `dwcc_space_pass` was not modified.
- The installed MySQL server is 8.0.46 rather than the requested 8.0.30 target. The corrected schema imported successfully on the installed server.
- MySQL error 3818 rejected the self-parent CHECK involving the auto-increment request id. The CHECK was removed; self-parent and cycle prevention are explicitly assigned to Laravel transaction/service validation.
- The final validation inventory is 25 tables, 58 foreign keys, 16 CHECK constraints, 22 non-primary unique constraints, and 25 InnoDB tables.
- Composite document ownership now prevents a request document from pointing at a current version belonging to another document.
- Attachment/signature ownership avoids a circular foreign-key design; signer identity is retained on approval evidence and requires transactional cross-row validation.
- Synthetic database constraint tests passed. No Laravel authorization, routing, scheduling, or signature-validity implementation was claimed.
- Mermaid CLI and PlantUML were unavailable, so ERD rendering was not performed; static schema/relationship reconciliation was completed.

## Historical pending approval

The proposed 25-table design, constraints, relationship delete rules, migration order, and unresolved database decisions require owner review before implementation.

## 2026-11-29 — Phase 2 foundation implementation

- The owner approved the corrected Phase 1.2 database architecture and authorized Phase 2.
- Laravel Boost 2.10.4 was installed as the required development dependency; no unrelated package was added.
- Eight dependency-ordered project migrations were implemented. CHECK constraints use narrow MySQL statements because Laravel 13's installed Blueprint has no `check()` method.
- A final additive migration aligned `users.email_verified_at` to the approved `DATETIME(6)` type without resetting the database.
- Application database verification found 33 tables: 25 domain tables and 8 Laravel infrastructure tables. The retained validation database was not modified.
- Reference seeding is repeatable and creates only the exact 8 departments, 11 roles, and 5 owner offices. No real personnel or credentials were invented.
- The Phase 2 UI is a reusable Blade foundation preview with live catalog counts, not a completed dashboard or business workflow.
- Phase 3 authentication and authorization remains gated on explicit owner approval.

## 2026-11-28 — Phase 1.1 review corrections

- Exact proposal count is 25 business tables and 58 physical foreign keys.
- Linked child requests now use a unique nullable parent key; parent/type, self-parent, circularity, nesting, and lifecycle consistency remain service validations.
- Optimistic concurrency, material revision, and approval workflow round are separate fields.
- Inventory checks now include release not exceeding requested quantity.
- Settings use non-null `owner_key` so global settings cannot duplicate through MySQL NULL semantics.
- Notifications use Laravel's native polymorphic database notification structure with optional request/delivery metadata.
- Mermaid and PlantUML contain 25 entities and 58 relationship declarations; the SQL FK inventory is documented separately.
- The SQL was not executed and no application files, migrations, models, controllers, frontend, dependencies, or database records were changed.
## Phase 3 decisions

- Use built-in Laravel authentication and password broker; do not add Breeze, Jetstream, Fortify, or another auth package.
- Public registration creates only active-department Students using normalized `@dwcc.edu.ph` addresses; role, office, and privilege escalation are excluded.
- Account deactivation is the historical-preserving replacement for physical deletion; the last active System Administrator is protected.
- The root route redirects to login/dashboard; the Phase 2 foundation preview is not a public production entry point.
- Divine Word College of Calapan is the approved current branding. The original source favicon is an AG-like monogram, not an approved institutional seal; it remains temporary until the project owner supplies or approves a replacement.
- `dwcc_space_pass_testing` is a separate disposable test schema and is the only schema used by the Phase 3 `RefreshDatabase` tests. The application and Phase 1.2 validation schemas were not reset or modified.

## Phase 3.1 decisions

- Preserve the existing System Administrator and password; no automatic replacement account is allowed.
- Personal administrator email is a local-development exception only, selected explicitly with `--local`; production provisioning and email changes require an official institutional address.
- The first administrator is created unverified. Verification must use Laravel's signed notification flow; `email_verified_at` remains protected from mass assignment.
- Laravel's `log` mailer is the immediate local fallback because Mailpit was not detected. No software was installed.
- Professor clarification: System Administrator accounts are excluded from User Management listings, counts, filters, searches, role options, and ordinary account endpoints. Secure Artisan commands remain the administrator provisioning/email-management path. The original handoff remains unchanged.

## Phase 4 decisions

- Use one reusable dashboard data service and one role-navigation map for all 11 roles; do not duplicate dashboards by role.
- Dashboard metrics are derived from current database records and are scoped by role, department, and office ownership. No demonstration records are inserted.
- Modules without implemented workflows use a server-authorized coming-soon state rather than fake links or actions.
- User Management filters are backend query filters and preserve the existing System Administrator exclusion before counts and pagination.
- The current browser verification is limited to the unauthenticated login screen because no running application credentials were supplied. Authenticated role coverage is verified through isolated HTTP tests.

## Phase 5 decisions

- Implement only Facility and Equipment management; do not reintroduce Technical Services or Service resources.
- Derive resource ownership from the authenticated role and active office mapping. Client-supplied office ownership is never authoritative.
- Retain resource unavailability history and allow owner-controlled status changes without inventing a future reservation-conflict policy.
- Reuse the approved schema; no Phase 5 migration or application-database mutation is required.
- Run database tests sequentially only against the verified `dwcc_space_pass_testing` database through the fail-closed guard.

## Phase 5.1 decisions

- Count one authoritative allocation per linked parent/child request pair and resource; prefer the parent representation when both rows exist and retain a child-only fallback so linked equipment is not silently excluded.
- Treat active temporary unavailability as a peak simultaneous obligation; adjacent periods are allowed, overlapping impossible commitments and request-overlapping periods are rejected.
- Reject conflicting resource deactivation or inventory reduction without changing request status. This is a provisional safeguard pending institutional reservation-conflict policy.
- Record resource and unavailability mutations through the existing append-only audit event mechanism; do not add an audit table.

## Phase 6A decisions

- Use Asia/Manila normalized half-open reservation intervals; equal end/start boundaries are adjacent.
- Blocking statuses are Submitted, Pending Approval, and Approved. Submitted/Pending Approval are expiration-eligible at or after end; Approved is not automatically expired.
- Linked Equipment child requests exclusively own equipment items, movements, incidents, and quantities. Facility parents own facility scheduling and shared workflow context. Parent-owned equipment rows are integrity conflicts.
- Equipment date-specific availability deducts permanent unavailable, movement-derived borrowed, and one combined simultaneous temporary/reserved peak.
- Availability conflicts are privacy-safe; future mutation workflows lock resources in ascending order before rechecking current state.
- Phase 6A.1 requires actor-authorized self-exclusion contexts, fail-closed `reservable` results, transaction-owned resource locks, and fresh locking reads under the installed MySQL `REPEATABLE-READ` isolation.
