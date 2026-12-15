# Panel questions and short, evidence-based answers

Use these as speaking prompts, not memorized claims. Source map: [routes](../../routes/web.php), [roles and offices](../../database/seeders/ReferenceDataSeeder.php), [status](../../app/Support/RequestStatus.php), [workflow](../../app/Services/RequestWorkflowService.php), [request policy](../../app/Policies/RequestPolicy.php), [availability](../../app/Services/AvailabilityService.php), [approval](../../app/Services/RequestApprovalService.php), [custody](../../app/Services/EquipmentAccountabilityService.php), [live schema reviewer](02_DATABASE_REVIEWER_LANCE.md), [frontend reviewer](04_FRONTEND_REVIEWER_JOANA.md), [documentation reviewer](05_DOCUMENTATION_REVIEWER_GDA.md). The answers below distinguish code facts from live verification and prior reports.

## General system — 30

1. **What is DWCC Space Pass?** A Laravel/MySQL system for college Facility and Equipment requesting, review, scheduling and custody ([routes](../../routes/web.php#L52)).
2. **What problem does it solve?** It connects requests, reviewer decisions, schedule conflicts, and equipment handovers in one recorded workflow ([workflow](../../app/Services/RequestWorkflowService.php#L16)).
3. **Who can create requests?** Students and Advisers, enforced by route and policy ([routes](../../routes/web.php#L52), [policy](../../app/Policies/RequestPolicy.php#L15)).
4. **How many role codes?** Eleven in the current reference seeder ([seeder](../../database/seeders/ReferenceDataSeeder.php#L30)).
5. **How many departments?** Eight seeded departments ([seeder](../../database/seeders/ReferenceDataSeeder.php#L15)).
6. **How many owner offices?** Five seeded offices ([seeder](../../database/seeders/ReferenceDataSeeder.php#L48)).
7. **Can the Administrator approve?** No; admin has monitoring/admin destinations, while approval decisions require eligible reviewer authorization ([navigation](../../app/Support/RoleNavigation.php#L15), [approval service](../../app/Services/RequestApprovalService.php)).
8. **Is the older React Make source running?** No. Current [routes](../../routes/web.php#L28) render [Blade](../../resources/views/); the [Make source](../../reference/developer-handoff/source-reference/) is reference material.
9. **Is Service request intake live?** No current creation route; [policy](../../app/Policies/RequestPolicy.php#L15) permits two types and [migration](../../database/migrations/2026_11_29_000008_remove_service_request_support.php) removed Service support.
10. **What is a draft?** A requester-owned saved request before signed submission; the [delete policy](../../app/Policies/RequestPolicy.php#L37) only allows own Draft deletion.
11. **What is a linked Equipment child?** An Equipment request associated with a Facility parent to represent selected equipment; [workflow](../../app/Services/RequestWorkflowService.php#L20) reads its items.
12. **What prevents schedule double booking?** The [availability service](../../app/Services/AvailabilityService.php) checks overlapping blocking requests and restrictions; submission rechecks under locks.
13. **Why is an approval queue role-specific?** Only the current eligible stage is actionable; the [approval service](../../app/Services/RequestApprovalService.php) applies reviewer scope.
14. **Where is decision history?** In approval and event records, surfaced on request details and reviewer history ([approval routes](../../routes/web.php#L76)).
15. **How does a rejected item affect a Facility?** It can pause for requester Continue/Cancel; Continue starts a new round without rejected items ([decision service](../../app/Services/RequesterDecisionService.php)).
16. **What is a workflow round?** A fresh review cycle after a material revision/continuation; old decisions remain evidence ([approval service](../../app/Services/RequestApprovalService.php)).
17. **What does a document hash prove?** It identifies the bound content bytes/version; it does not alone prove legal signature validity ([document service](../../app/Services/RequestDocumentService.php)).
18. **Does login count as signing?** No; decisions require an action-specific current-password and consent check ([approval service](../../app/Services/RequestApprovalService.php)).
19. **How is equipment custody tracked?** Release, return and incident quantities are recorded by [equipment service](../../app/Services/EquipmentAccountabilityService.php).
20. **What is “overdue”?** A derived display condition after a return deadline while custody remains outstanding ([accountability status](../../app/Support/EquipmentAccountabilityStatus.php)).
21. **What reports exist?** Scoped report page, CSV and browser print ([routes](../../routes/web.php#L47)); do not claim server PDF.
22. **What is a notification here?** A database-backed in-system record with recipient-scoped read actions ([routes](../../routes/web.php#L46)).
23. **Are emails and push guaranteed?** No provider/delivery verification is recorded in the current completion report ([report](../implementation/PHASE_09_10_COMPLETION_REPORT.md#L20)).
24. **What is responsive design?** CSS adapts layout to width; [Joana's reviewer](04_FRONTEND_REVIEWER_JOANA.md) identifies the actual breakpoint and unverified views.
25. **What is a policy?** Laravel code that decides whether a user may act on a specific record, such as [RequestPolicy](../../app/Policies/RequestPolicy.php#L21).
26. **What is middleware?** Code run around a route to enforce broad gates such as authenticated, active, verified and role ([routes](../../routes/web.php#L40)).
27. **What is an Eloquent model?** PHP representation of a table and its relationships, such as [Request](../../app/Models/Request.php).
28. **What is a database transaction?** A set of changes that commits together or rolls back together; [lifecycle service](../../app/Services/RequestLifecycleService.php#L79) uses one.
29. **What was verified in this audit?** Current source/configuration and a read-only live MySQL schema; prior tests remain historical ([database reviewer](02_DATABASE_REVIEWER_LANCE.md)).
30. **What should not be claimed?** Certified legal signature, external sync, Service intake, pixel-perfect authenticated UI, or current rerun of historical tests ([limitations](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md)).

## Backend — 30

1. **Where are web endpoints declared?** [web.php](../../routes/web.php#L28).
2. **Where does login happen?** [AuthController](../../app/Http/Controllers/AuthController.php#L21) calls `Auth::attempt`, limits failures and regenerates the session.
3. **How is an inactive account blocked at login?** `active => true` is part of the credential check ([AuthController](../../app/Http/Controllers/AuthController.php#L25)).
4. **How are logged-in inactive users handled?** The `active` middleware wraps operational routes ([routes](../../routes/web.php#L40), [middleware](../../app/Http/Middleware/EnsureActiveUser.php)).
5. **How does verification gate the application?** The nested `verified` route group protects dashboard/workflows ([routes](../../routes/web.php#L44)).
6. **Who registers publicly?** A Student only, with chosen department ([AuthController](../../app/Http/Controllers/AuthController.php#L34)).
7. **What protects against CSRF?** Laravel web middleware and form tokens; see [bootstrap](../../bootstrap/app.php) and [Blade forms](../../resources/views/).
8. **Why use Form Requests?** They validate and normalize input before service logic; see [request classes](../../app/Http/Requests/).
9. **Why also use policies?** A valid input can still target another user's record; [RequestPolicy](../../app/Policies/RequestPolicy.php#L21) checks authorization.
10. **Can a student edit an approved request?** No; [RequestPolicy](../../app/Policies/RequestPolicy.php#L29) only allows selected earlier states or Returned for Revision.
11. **Can a user delete another person's draft?** No; ownership and Draft are checked ([RequestPolicy](../../app/Policies/RequestPolicy.php#L37)).
12. **Who builds review stages?** [RequestWorkflowService](../../app/Services/RequestWorkflowService.php#L16).
13. **What is the Academic Facility first stage?** VPAA ([workflow](../../app/Services/RequestWorkflowService.php#L41)).
14. **What is Academic ISSO department review?** Adviser or Dean alternative ([workflow](../../app/Services/RequestWorkflowService.php#L42)).
15. **What is NonAcademic ISSO department review?** Dean ([workflow](../../app/Services/RequestWorkflowService.php#L45)).
16. **What is COMLAB department order?** Adviser then Dean ([workflow](../../app/Services/RequestWorkflowService.php#L48)).
17. **How do other equipment offices review?** Parallel owner stage ([workflow](../../app/Services/RequestWorkflowService.php#L51)).
18. **Who finishes Facility routing?** The Facility office followed by VPA ([workflow](../../app/Services/RequestWorkflowService.php#L55)).
19. **What if a required reviewer is missing?** Submission route building raises a validation error ([workflow](../../app/Services/RequestWorkflowService.php#L84)).
20. **How are office reviewers checked?** Active office plus active verified matching manager role/account ([workflow](../../app/Services/RequestWorkflowService.php#L98)).
21. **What is an alternative stage?** One eligible reviewer satisfies the stage; compare [workflow](../../app/Services/RequestWorkflowService.php#L43) and [approval service](../../app/Services/RequestApprovalService.php).
22. **What is a parallel stage?** Each distinct owner reviewer is expected; [workflow](../../app/Services/RequestWorkflowService.php#L29) constructs it.
23. **Which statuses block scheduling?** Submitted, Pending Approval, Awaiting Requester Decision, Approved ([RequestStatus](../../app/Support/RequestStatus.php#L10)).
24. **When does automatic expiration apply?** Submitted/Pending at or after end, not Approved or Awaiting ([RequestStatus](../../app/Support/RequestStatus.php#L17)).
25. **How does cancel protect custody?** It rejects outstanding released minus returned/lost quantity ([lifecycle](../../app/Services/RequestLifecycleService.php#L138)).
26. **Who may revoke?** A current-round recorded approver in matching scope ([lifecycle](../../app/Services/RequestLifecycleService.php#L64)).
27. **How are linked status changes kept together?** [Lifecycle service](../../app/Services/RequestLifecycleService.php#L236) updates parent/child inside a transaction.
28. **How is a private form accessed?** A guarded [document controller](../../app/Http/Controllers/RequestFormDocumentController.php) resolves an authorized version.
29. **Why rate-limit actions?** To reduce repeated login, approval and decision attempts ([routes](../../routes/web.php#L31)).
30. **What is the safe first debug step?** Reproduce with a dedicated account and inspect route, policy, validation and log without mutating production ([debug guide](07_LIVE_DEBUGGING_GUIDE.md)).

## Database — 30

The exact current schema, constraints and read-only SQL are in [Lance's reviewer](02_DATABASE_REVIEWER_LANCE.md). These answers cite source mechanisms; use the reviewer's live inventory for counts.

1. **What DBMS is used?** MySQL, configured in [database config](../../config/database.php) and confirmed in the live [schema reviewer](02_DATABASE_REVIEWER_LANCE.md).
2. **What is the application database name?** `dwcc_space_pass`, observed with `SELECT DATABASE()` ([schema reviewer](02_DATABASE_REVIEWER_LANCE.md)).
3. **How many base tables?** 38 in the read-only live schema inventory ([schema reviewer](02_DATABASE_REVIEWER_LANCE.md)).
4. **Why count base tables separately?** Views are not storage tables; `information_schema.TABLES` can distinguish them ([schema reviewer](02_DATABASE_REVIEWER_LANCE.md)).
5. **What is a primary key?** A unique row identifier; the live catalog lists each table's actual key ([schema reviewer](02_DATABASE_REVIEWER_LANCE.md)).
6. **What is a foreign key?** A DB constraint linking a child value to a parent row; inspect actual FK inventory in [schema reviewer](02_DATABASE_REVIEWER_LANCE.md).
7. **Why have a `roles` table?** It stores stable role codes used by users and workflow checks ([seeder](../../database/seeders/ReferenceDataSeeder.php#L30)).
8. **Why have `departments`?** They scope Student/Adviser/Dean assignment and requests ([workflow](../../app/Services/RequestWorkflowService.php#L65)).
9. **Why have `offices`?** They identify resource owners and office manager roles ([seeder](../../database/seeders/ReferenceDataSeeder.php#L48)).
10. **What relates a Facility and equipment?** Request parent/child and item relations; see actual FK diagram in [schema reviewer](02_DATABASE_REVIEWER_LANCE.md).
11. **Why is there a `request_items` table?** One request can contain multiple equipment resources with quantities ([workflow](../../app/Services/RequestWorkflowService.php#L20)).
12. **Why keep approval rows?** They preserve who acted, stage, round and outcome ([approval service](../../app/Services/RequestApprovalService.php)).
13. **What are document versions?** Historical snapshots/hashes of submitted material ([document service](../../app/Services/RequestDocumentService.php)).
14. **Why keep movement rows?** They preserve each physical release or return instead of only the current balance ([equipment service](../../app/Services/EquipmentAccountabilityService.php)).
15. **Why keep incident rows?** Damage/loss evidence is distinct from an ordinary good return ([equipment service](../../app/Services/EquipmentAccountabilityService.php)).
16. **What is a unique constraint?** The DB rejects duplicate values for a declared key; use the actual catalog in [schema reviewer](02_DATABASE_REVIEWER_LANCE.md).
17. **What is an index?** A lookup structure; the live inventory lists columns and order ([schema reviewer](02_DATABASE_REVIEWER_LANCE.md)).
18. **What is a CHECK constraint?** A DB rule on allowed row values; see actual expressions in [schema reviewer](02_DATABASE_REVIEWER_LANCE.md).
19. **What does normalization mean here?** Catalogs, requests, items and evidence are separated to reduce repeated facts; see [schema analysis](02_DATABASE_REVIEWER_LANCE.md).
20. **Why retain snapshots in evidence?** A role/name or document could change later; review history needs the value at decision time ([models](../../app/Models/)).
21. **What is `lockForUpdate`?** A row lock taken in a transaction to serialize competing changes ([workflow](../../app/Services/RequestWorkflowService.php#L73)).
22. **Why lock stable rows first?** It reduces races and inconsistent order; [reservation coordinator](../../app/Services/ReservationLockCoordinator.php) centralizes lock ordering.
23. **What is an idempotency key?** A persisted marker used to avoid repeating an action after retry ([model](../../app/Models/IdempotencyKey.php)).
24. **Why a separate testing DB?** Destructive reset tests must never touch application data ([test guard](../../tests/TestCase.php#L17)).
25. **What does the guard verify?** Testing environment, MySQL configuration and actual `SELECT DATABASE()` ([TestCase](../../tests/TestCase.php#L26)).
26. **Can you run `migrate:fresh` in this demo?** No; this review is read-only and project instructions prohibit destructive application DB operations ([AGENTS](../../AGENTS.md)).
27. **What is a migration?** Versioned PHP schema change; current files are in [migrations](../../database/migrations/).
28. **What is a seeder?** Code for reference or demo data; [ReferenceDataSeeder](../../database/seeders/ReferenceDataSeeder.php) defines catalog codes but was not run in this audit.
29. **What proves current schema?** Live `information_schema` and `SHOW CREATE TABLE` read-only output, not an older provisional ERD ([schema reviewer](02_DATABASE_REVIEWER_LANCE.md)).
30. **What SQL is safe in the presentation?** The exact SELECT-only examples in [schema reviewer](02_DATABASE_REVIEWER_LANCE.md); check connected database first.

## Frontend — 20

1. **What renders screens?** Laravel Blade views in [resources/views](../../resources/views/).
2. **What builds CSS/JS?** Vite scripts declared in [package.json](../../package.json#L5).
3. **What is the shared layout?** A reusable authenticated shell described with exact files in [Joana's reviewer](04_FRONTEND_REVIEWER_JOANA.md).
4. **What is a Blade component?** A reusable view fragment such as shared cards or navigation; see [components](../../resources/views/components/).
5. **How is dynamic data shown?** Controllers pass queried values to Blade, which escapes `{{ }}` output; example [report controller](../../app/Http/Controllers/ReservationReportController.php#L15).
6. **Why does navigation differ?** [RoleNavigation](../../app/Support/RoleNavigation.php#L9) returns a role-specific list.
7. **Does hiding a button secure an action?** No; [role middleware](../../app/Http/Middleware/EnsureRole.php) and [policies](../../app/Policies/) enforce it server-side.
8. **How are form errors shown?** Form Requests return validation errors to Blade; inspect [request form](../../resources/views/requests/form.blade.php) and [Form Requests](../../app/Http/Requests/).
9. **How does availability preview work?** Browser code requests the preview endpoint; authoritative submission rechecks server-side ([routes](../../routes/web.php#L58)).
10. **Why is preview advisory?** Another transaction may reserve the slot after preview; [submission](../../app/Services/RequestSubmissionService.php) performs the final check.
11. **What is the responsive breakpoint?** CSS uses 50rem (800px), detailed in [Joana's reviewer](04_FRONTEND_REVIEWER_JOANA.md).
12. **What happens when Vite assets are missing?** Layout can render unstyled; prior stale hot-file cause is documented in [Phase 10A](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L23).
13. **Is this a SPA?** No; [routes](../../routes/web.php#L28) return Blade pages, with small JS enhancements.
14. **How does a reviewer consent dialog protect evidence?** The UI gathers action and password, but [approval service](../../app/Services/RequestApprovalService.php) rechecks them.
15. **What is print support?** Browser Print/Save as PDF on generated form and report pages; see [Phase 10A](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L17).
16. **What is the settings screen?** A navigation placeholder/coming-soon state, not configured external providers ([Joana's reviewer](04_FRONTEND_REVIEWER_JOANA.md)).
17. **What is a frontend accessibility check?** Test focus, labels, keyboard menus/dialogs and narrow widths; current manual signoff remains pending ([Phase 10A](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L23)).
18. **Can the Service conditional form be demoed?** No; it is residual markup without an active creation route ([form](../../resources/views/requests/form.blade.php#L7), [routes](../../routes/web.php#L52)).
19. **Where does CSS live?** [app.css](../../resources/css/app.css), with findings in [Joana's reviewer](04_FRONTEND_REVIEWER_JOANA.md).
20. **Where does browser JS live?** [app.js](../../resources/js/app.js), with behavior mapped in [Joana's reviewer](04_FRONTEND_REVIEWER_JOANA.md).

## Documentation and requirements — 20

1. **Which source has highest authority?** Latest owner decisions, then current implementation/evidence, followed by confirmed requirements ([decision log](../../reference/developer-handoff/REQUIREMENTS_DECISION_LOG.md#L30)).
2. **Why are old handoff claims sometimes stale?** The handoff predates current migrations and features ([handoff](../../reference/developer-handoff/README.md), [migrations](../../database/migrations/)).
3. **What is Option A?** Owner selected the latest Make source as intended scope at that time ([decision log](../../reference/developer-handoff/REQUIREMENTS_DECISION_LOG.md#L11)).
4. **Does Option A mean prototype auth is acceptable?** No; current [AuthController](../../app/Http/Controllers/AuthController.php#L21) uses Laravel credentials and sessions.
5. **What is implemented scope today?** Facility and Equipment; Service was removed by [migration](../../database/migrations/2026_11_29_000008_remove_service_request_support.php).
6. **How do you state a limitation?** Name the missing policy or verification, cite current code/report, avoid claiming the whole module failed ([limitations](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md)).
7. **What is a historical test result?** A prior run stated in a dated report, such as [Phase 10A](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L29); this audit did not rerun it.
8. **What is owner manual acceptance?** Owner-reported scenario results, e.g. [Phase 8](../implementation/PHASE_08_IMPLEMENTATION_REPORT.md#L3), not an automated proof of every screen.
9. **Why show current ERD instead of original provisional ERD?** Live schema and migrations exist now ([Lance's reviewer](02_DATABASE_REVIEWER_LANCE.md)).
10. **What is a business rule?** A condition such as current-stage reviewer eligibility enforced in [approval service](../../app/Services/RequestApprovalService.php).
11. **What is a functional requirement?** A behavior the system must perform, such as saving a draft via [request routes](../../routes/web.php#L52).
12. **What is a nonfunctional requirement?** A quality constraint such as authorization or responsiveness, evidenced by [middleware](../../app/Http/Middleware/EnsureRole.php) and [CSS](../../resources/css/app.css).
13. **What is traceability?** Connecting requirement → code → test → acceptance; [handoff matrix](../../reference/developer-handoff/31_REQUIREMENTS_TRACEABILITY_MATRIX.md) is historical and must be reconciled.
14. **What is a known discrepancy?** Service references in [report service](../../app/Services/ReservationReportService.php#L24) despite removed Service schema and no intake route.
15. **What is genuinely unresolved?** Institutional signature/retention, provider integration, incident resolution and Facility completion ([limitations](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md)).
16. **Why avoid “pixel perfect”?** Authenticated browser/assistive-tech evidence is incomplete ([Phase 10A](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L23)).
17. **Why avoid “legally valid signature”?** Code evidence is not an institutional/legal decision ([Phase 7A](../implementation/PHASE_07A_IMPLEMENTATION_REPORT.md#L18)).
18. **What is the difference between a source snapshot and runtime?** Snapshot is historical React reference; runtime is [Laravel/Blade](../../routes/web.php#L28).
19. **What should the conclusion cover?** Implemented scope, tested evidence, remaining decisions and demo limitations ([overview](00_SYSTEM_OVERVIEW.md)).
20. **How do you correct a panelist's outdated assumption?** Show the newer [migration](../../database/migrations/2026_11_29_000008_remove_service_request_support.php), [route](../../routes/web.php#L52), and live schema rather than speculating.

## Practical exercises

For safe role denial, stale asset, form validation, interval preview, signature version and report scoping exercises with solutions, see [live debugging guide](07_LIVE_DEBUGGING_GUIDE.md). For exact read-only SQL, see [Lance's database reviewer](02_DATABASE_REVIEWER_LANCE.md). For speaking order and full demonstration, see [demo flow](08_PRESENTATION_AND_DEMO_FLOW.md).
