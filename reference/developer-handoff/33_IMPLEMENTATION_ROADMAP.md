# Phased Laravel implementation roadmap — Option A

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Phase 1 — Repository and requirements analysis

Inputs: Owner Option A, handoff, current original source and target repo when supplied.

Tasks: Inspect target PHP/Laravel/build/auth/schema/tests; compare current-source requirements and exact routes; list provisional DB and genuine remaining questions; return assessment and wait approval.

Files: No implementation edits before approval.. Dependencies/blockers: Missing target repo/updated ERD; scope/routing choices already settled..

Output/acceptance: Assessment, versions, mapping, expected files/dependencies, blocker list and agreed phases.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 2 — Shared visual foundation

Inputs: 03/04/06/tokens/assets/source screenshots when available.

Tasks: Build shared Blade layouts/components, custom SVGs, Inter/Tailwindmd800 and modal/tab/calendar JS; preserve styling, exclude demo toolbar/role/state controls.

Files: resources/views/layouts,components; resources/css;resources/js;public assets. Dependencies/blockers: Target frontend architecture and actual visual baseline..

Output/acceptance: Matching geometry/role shell and accessible dialog/tab behavior; no redesign.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 3 — Real accounts and authorization

Inputs: Source roles/departments/nav/policies, target auth, provisional user/assignment requirements.

Tasks: Student registration/email/verification/recovery; Admin personnel accounts; real sessions/passwords/active checks; source record/action policies and assignment invariants.

Files: Auth/profile/admin controllers/FormRequests/policies/models/views/routes. Dependencies/blockers: Updated ERD needed before final migrations..

Output/acceptance: Real identity, one role, no demo entry/role switching; direct GET/HTTP bypass tests.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 4 — Role interfaces and catalog

Inputs: All current role screens and source catalog.

Tasks: Implement11dashboards/nav,department/role/user directories,resource ownership/CRUD,technical services,account/profile/signature pages with real queries.

Files: Dashboard/resource/admin/account views/controllers and models. Dependencies/blockers: DB mapping provisional until supplied updated schema; image/legal evidence decisions separate..

Output/acceptance: All intended role/page variants represented; stock/count defects addressed explicitly not hardcoded.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 5 — Reservation and availability

Inputs: Exact notice/conflict/hybrid stock/service predicates, source forms and document requirements.

Tasks: Facility/Equipment/Service/linked forms, validated drafts/submission, safe uploads, canonical allocations and transaction-safe resource locks.

Files: Request controllers/FormRequests,AvailabilityService,document/attachment models/views. Dependencies/blockers: Campus timezone, service status ambiguity, ERD and linkage policy..

Output/acceptance: Correct source permissions,4–7day rule,adjacency/overlap/stock,concurrency/stale/idempotency/rollback tests.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 6 — Electronic approval and signature evidence

Inputs: 16/source workflow/current document lists plus institutional evidence decisions.

Tasks: Real password/consent,signature versions/document hashes,source sequential/either/parallel stages,pre-recorded applicable Adviser self-endorsement,approval/rejection/revision/appeal/revoke.

Files: Approval/Signature/RequestAction/Appeal controllers/services/policies/views and history. Dependencies/blockers: ISS-003/009/011/012/020 for institution/versions/invalidation; no historical final-role blocker..

Output/acceptance: Current route parity,immutable evidence,wrongpassword/foreignsignature/stalerole/version tests; no demo fallback treated legal.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 7 — Accountability and scheduling

Inputs: Source release/return/incidents/priority/expiry baseline.

Tasks: Partial movements/loss/damage/unavailable updates,overdue consistent balances,office scheduleblocks,calendarprivacy/status views,serverexpiry.

Files: Movement/Incident/Schedule controllers,views,jobs/commands. Dependencies/blockers: Repair/loss/facility completion and external booking unresolved; preserve current defined predicates..

Output/acceptance: Atomic physical balances, owned actions, no double counting, exact serial/set allocation when inventory is individually tracked, explicit no-show only, Mark All as Good plus individual inspection outcomes, and notification/audit history; no invented fines/recovery/completion. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 8 — Reports, notifications, settings and integrations

Inputs: Selected report/in-system UI; provider decisions when available.

Tasks: Scoped queries/CSV/print/counts/charts,notification history/read-state/after-commit events,system preferences/audit; actual push/sync only configured and tested.

Files: Report/Notification/Audit/Settings controllers/views; approved provider jobs/config. Dependencies/blockers: ISS-018 provider/deadline/consent; secrets never generated in docs..

Output/acceptance: UI/data consistency and no fake delivery; approved integration failure/retry tests.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

## Phase 9 — Functional and visual signoff

Inputs: Approved updated schema,test fixtures,reference captures and resolved impacted policies.

Tasks: Run source parity,HTTPsecurity,DBpersistence,MySQLconcurrency,signaturetamper/retention and accessibility tests; compare each intended screen/role/state/fiveviewports.

Files: tests/Feature,Unit;captures;documentation/setup/decisionlog. Dependencies/blockers: Visual capture/institution signoff and any remaining production blockers..

Output/acceptance: Report actual commands/results/createdmodifiedfiles,setup/configwithoutsecrets,remaininglimitations; no unsupported completion or pixel-perfect claims.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.
