# DWCC Space Pass — current system overview

DWCC Space Pass is a Laravel application for facility, equipment, and technical-service requests at Divine Word College of Calapan. It coordinates department and office review, facility schedules, equipment availability, accountability records, and role-scoped reporting. This summary describes the current implementation and owner-approved decisions; phase reports and tests below remain dated evidence rather than proof of a fresh regression run.

## Modules and batch relationship

- **Batch 1 — Authentication and accounts:** Laravel session authentication, Student registration, email verification and recovery, active-account checks, account administration, role navigation, and department/office assignments.
- **Batch 2 — Resources:** Facility, Equipment, and Service catalogues; owner-scoped resource management; equipment identifiers, collections/sets, quantities, and unavailability.
- **Batch 3 — Requests and operations:** drafts and submission, availability checks, review routing, documents and approval evidence, appeals and lifecycle decisions, notifications, calendars, and equipment accountability.
- **Batch 4 — Reporting and regression corrections:** role-scoped reports and exports, report UI, navigation/account regression fixes, and request/inventory corrections. Tasks 1–4 are accepted; **Batch 4 Task 5 — Batch-wide Testing and Regression remains pending** because isolated testing credentials/configuration are unavailable. Task 6 updates documentation only.

The original [Make handoff](../../reference/developer-handoff/README.md) describes design intent and historical source behavior; current Laravel source and the latest owner decisions control the implementation description.

## Users, permissions, and workflows

The active roles are Student, Adviser, Dean, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, Technical Support (Lights/Sounds), and System Administrator. **VPAA is not an active, assignable, requester, or reviewer role and has no in-system workflow stage.** Required VPAA signature is obtained manually outside the application. VPA remains a separate final reviewer; VPAA permissions were not transferred to VPA. System Administrators manage accounts/directories and have read-only report access; current Audit Logs navigation/route behavior is a documented mismatch. See the [authorization matrix](../implementation/AUTHORIZATION_MATRIX.md) and [users and workflows](01_USERS_AND_WORKFLOWS.md).

Student, Adviser, and Dean accounts can create their own Facility, Equipment, and Service requests under the current policy. Dean's requester/appeal scope remains subject to requirement confirmation. The current review routing in [RequestWorkflowService](../../app/Services/RequestWorkflowService.php) uses COMLAB Adviser then Dean; Academic ISSO Adviser or Dean; NonAcademic ISSO Dean; other equipment owners in parallel; the managing office review; and VPA final review for Facility routes. Standalone Equipment is reviewed by its assigned owner offices; Lights/Sounds Service uses its assigned Technical Support office. Linked Equipment follows its Facility parent. System Administrators manage accounts/directories and can read reports but do not approve requests.

## Resource, availability, and equipment accountability

Resources are managed by personnel whose role matches an active assigned office. Facility management is limited to COMLAB and ISSO; Equipment management covers COMLAB, ISSO, Properties, GS, and Lights/Sounds; Service management is assigned to Lights/Sounds. System Administrators have read-only resource overview access.

The availability engine keeps **reservation holds** separate from **physical outstanding equipment**. Submitted, Pending Approval, and Approved requests reserve unissued quantities; released/borrowed quantities remain an independent physical obligation until returned, lost, or otherwise reconciled. Facility and linked equipment share canonical parent/child request handling. Equipment records support pooled quantities and registered serials or set/component identities where present. Return inspection can record partial returns, damage, and loss; never-collected reconciliation and lost-item recovery are separately recorded. A recorded loss reduces available inventory as unavailable stock. Recovery/repair policy remains unresolved; see [known issues](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md). The implementation is documented in [AvailabilityService](../../app/Services/AvailabilityService.php), [EquipmentAccountabilityService](../../app/Services/EquipmentAccountabilityService.php), and the [Phase 8 report](../implementation/PHASE_08_IMPLEMENTATION_REPORT.md). This behavior has **not** received the pending batch-wide regression verification.

## Reports

The Reports page supports Facility and Equipment reports; Technical Support (Lights/Sounds) and System Administrator also have a Technical Service report. Access is enforced by `ReservationReportService`, including requester, department, VPA, and active assigned-office scopes. Lights/Sounds Service rows are limited to its active assigned office. VPA cannot read Service reports and retains Facility and linked Equipment report access. System Administrator reports are read-only.

Filters are search, status, department/school, resource, reservation date range, and reservation start-time range. Results include matching requests, filtered status distribution, and monthly counts grouped by reservation start month. Summary cards mean:

- **Matching Requests:** number of authorized records matching the selected filters.
- **Pending Approval:** matching records with status Submitted or Pending Approval.
- **Approved:** matching records with status Approved.
- **Rejected:** matching records with status Rejected.

The page has status and monthly charts, a chart visibility toggle, paginated results, CSV export, and a print view that uses the browser's Print/Save as PDF. This is not server-generated PDF or utilization reporting. `Phase10ReportsTest.php` contains focused coverage, but its presence is not a current passing result; authenticated browser verification of the actual Reports page is still pending.

## Laravel architecture

The application is a server-rendered Laravel MVC application using Blade, Eloquent, MySQL, and Vite rather than a separate SPA/API.

| Layer | Current implementation examples |
|---|---|
| Routes and middleware | [routes/web.php](../../routes/web.php), authentication/verification/active-account and role middleware |
| Controllers | `RequestController`, `ApprovalController`, `CalendarController`, `EquipmentAccountabilityController`, `ReservationReportController`, and admin controllers under [app/Http/Controllers](../../app/Http/Controllers/) |
| Form Requests | Request/resource/accountability validation under [app/Http/Requests](../../app/Http/Requests/) |
| Policies | [RequestPolicy](../../app/Policies/RequestPolicy.php), [ResourcePolicy](../../app/Policies/ResourcePolicy.php), and schedule-block authorization |
| Services | [RequestWorkflowService](../../app/Services/RequestWorkflowService.php), [AvailabilityService](../../app/Services/AvailabilityService.php), `RequestSubmissionService`, `RequestApprovalService`, `RequestLifecycleService`, `EquipmentAccountabilityService`, and [ReservationReportService](../../app/Services/ReservationReportService.php) |
| Models and records | [app/Models](../../app/Models/) includes `User`, `Role`, `Department`, `Office`, `Resource`, `Request`, `RequestItem`, approval/action, document, movement, incident, notification, and audit models |
| Views and assets | Server-rendered [Blade views](../../resources/views/), [CSS](../../resources/css/app.css), and small [JavaScript](../../resources/js/app.js), bundled by Vite |
| Tests | PHPUnit unit and feature tests in [tests/Unit](../../tests/Unit/) and [tests/Feature](../../tests/Feature/), including test support scripts under [tests/Support](../../tests/Support/) |

Database tables and relationships are defined by Laravel migrations under [database/migrations](../../database/migrations/). Requests link to request items and resources; approval actions, documents/versions, events, movements, incidents, and audit records preserve workflow and accountability evidence. This documentation task did not inspect or query a database.

## Testing status and evidence

`phpunit.xml` forces `APP_ENV=testing`, MySQL, and `DB_DATABASE=dwcc_space_pass_testing`; it does not supply restricted-account credentials. `tests/TestCase.php` checks the effective driver and connected database before database-reset traits run. Before any database-backed tests, both read-only verifiers must pass: [verify_testing_database.php](../../tests/Support/verify_testing_database.php) checks testing environment/driver/database identity; [phase6c_verify_testing_connection.php](../../scripts/phase6c_verify_testing_connection.php) also checks the test-only account boundary and denial of access to the application database. Never bypass these guards or run tests against the application database.

At this documentation update, `.env.testing` is absent and a verified restricted testing account is unavailable. Batch 4 Task 5 is pending; no regression tests or database verification scripts were run for Task 6. The earlier broad run and prior focused runs are historical, predate later corrections, and are not final regression evidence; their counts are kept separate in [development progress](../DEVELOPMENT_PROGRESS.md) and the applicable phase reports. Do not combine overlapping counts. The current changed feature tests have not been re-run because the isolated database prerequisite is unavailable. Follow the [README testing instructions](../../README.md#isolated-testing-database) and retain the [known-issues record](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md).
