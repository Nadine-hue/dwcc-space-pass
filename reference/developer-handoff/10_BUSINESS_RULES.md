# Current business rules and backend requirements

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| ID | Rule | Current evidence/requirement | Status | Backend requirement | Test |
| --- | --- | --- | --- | --- | --- |
| BR-001 | Eight-department system scope | Support all eight departments, the ten intended roles and five inventory-owning offices represented by the mounted application, including facilities, equipment, technical services, administration and reporting. | VERIFIED | Authorize role/page/record operations using current source permissions; no department-wide reduction of scope. | TC-001 |
| BR-002 | Facility requesting permissions | Student and Adviser are the requesters array. Both may create Facility, Equipment and Service requests; no exclusive requester assignment exists or is required. Adviser/Dean departmental personnel assignments are a separate administration feature. | VERIFIED | Authenticate an active Student or Adviser for every request create/draft/edit/resubmit path, then enforce ownership/editability and resource rules. | TC-002 |
| BR-003 | Browsing versus requesting | Nonmanager roles have Calendar; managers use Schedule. Calendar browsing does not itself grant submission. Ordinary create actions are limited to Student/Adviser, while COMLAB/ISSO have separate office scheduling actions. | VERIFIED | Separate viewAvailability/createRequest/manageSchedule policies matching source; enforce on GET and mutation routes. | TC-003 |
| BR-004 | Equipment and service requesters | Student and Adviser may request equipment and technical services across the current eight-department scope. Active prototype login/registration is simulated, so real authenticated requester identity must replace demo entry. | PARTIAL | Use Laravel auth and active-account policies; derive requester/department from the server, validate owned equipment and service availability. | TC-004 |
| BR-005 | Electronic approval and signature workflow | Preserve submission and stage-approval confirmations, printed name/role, per-action password confirmation, explicit consent, applicable document list, signature preview and approval history. Current passwords are not verified and signatures are demo images/strings, not secure legal electronic signatures. | SIMULATED | Implement authenticated electronic decisions, real password reauthentication, CSRF, server stage/record checks, version-bound immutable signature/consent evidence and atomic approval/history writes; institutional acceptance remains ISS-003. | TC-005 |
| BR-006 | Source approval hierarchy | Academic ISSO: Adviser OR Dean→other item owners if any→ISSO→VPA. Non-Academic ISSO: Dean→other owners→ISSO→VPA. Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Non-Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Standalone equipment: independent unique owner reviews. Service: Lights and Sounds role. Admin is not an approving authority. | VERIFIED | Translate workflow/stageComplete/currentStage/canApprove exactly into tested server logic; preserve parallel/either conditions, combined office review and linked-parent approval authority. | TC-006 |
| BR-007 | Adviser self-endorsement | saveRequest pre-records an applicable Adviser stage on every non-Draft Adviser Facility submission using the submission signature, name, timestamp and explicit consent. It does not add another stage. the Adviser stage may already be complete. Non-Academic ISSO has no Adviser stage. | SIMULATED | Preserve applicable self-endorsement after real submission authentication/consent; record its actual chronological time even if later route stage; bind to the same document version and never invent an alternative reviewer. | TC-007 |
| BR-008 | Facility interval conflict | Same facility, different request ID, existing type Facility, existing status Submitted/Pending Approval/Approved, and existing.start < proposed.end AND existing.end > proposed.start. Adjacent endpoints are allowed. | VERIFIED | Lock the stable facility row inside a MySQL transaction, requery exact blocking statuses/strict overlap excluding self, then create/update atomically; all schedule writers use the same protocol. | TC-008 |
| BR-009 | Facility notice and multi-day schedule | Facility submissions must start 4–7 calendar days ahead using rounded local-noon date difference. Weekends and multi-day intervals are accepted. New requests cannot begin in the past. Campus timezone and DST/date normalization are not specified. | VERIFIED | Enforce the source notice range and strict datetime ordering server-side; obtain campus timezone under ISS-010, without inventing holidays or opening hours. | TC-009 |
| BR-010 | Facility documents | Facility submission requires LOI filename, with optional floor plan; linked equipment shares the one LOI but remains a separate document. Standalone equipment needs no LOI. Upload MIME PDF/PNG/JPEG, maximum 1 MiB. | SIMULATED | Replace filename/dataURL presence with validated authorized private attachment references; preserve limits and UI. Exact original institutional print layouts and retention remain ISS-011/003. | TC-010 |
| BR-011 | Request form basics | Nonblank title/purpose, end > start, new requests cannot begin before localNow. Draft bypasses validate. Existing equipment edits may bypass past-date check. | SIMULATED | Separate draft and submission Form Requests; explicit integer/positive quantities and immutable identity. | TC-011 |
| BR-012 | Five-office resource ownership | COMLAB, ISSO, Properties Personnel, GS Supervisor and ISSO Lights and Sounds Personnel own inventory as catalogued. COMLAB/ISSO own facilities; Lights and Sounds also owns separately scheduled technical services. Multi-office item requests are supported. | VERIFIED | Enforce server resource-owner relationships and owner-scoped item actions exactly; no invented offices, no moving Chairs from GS or Big Projector from ISSO. | TC-012 |
| BR-013 | Canonical hybrid inventory allocation | Exclude parentId children. Borrowed=sum(released-returned-lost) across all statuses and dates. Reserved=sum(max(0,quantity-released)) on Submitted/Pending Approval/Approved, with optional strict date overlap. Available=max(0,total-unavailable-borrowed-reserved). Without dates, reservations aggregate all periods. | VERIFIED | Preserve hybrid semantics using canonical requests and deterministic resource-row locks. Prevent concurrent over-allocation; expose corrupt negative balances instead of relying on max(0) to conceal them. Resolve cross-view defects, not the already-selected baseline. | TC-013 |
| BR-014 | Linked facility/equipment documents | Facility with items creates a separate -EQ child with shared activity/schedule and one LOI. Parent items are canonical for stock; direct child canApprove is false. Parent mutation copies selected child fields; incomplete synchronization is a defect. | SIMULATED | Use one transaction, canonical parent allocation, separate document identities and version/signature records; prevent double count and synchronize all intended mirrored fields. See DEF-003. | TC-014 |
| BR-015 | Editing lock | Own request editable Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals. Appeal Pending alone does not unlock. | SIMULATED | Enforce canEdit ownership and status/approval-count rules on the server; retain source stages by baseline, but obtain document-version invalidation decision before revisions can produce stale signed evidence. | TC-015 |
| BR-016 | Cancellation | Owner, status Draft/Submitted/Pending Approval/Approved/Returned for Revision and no released units outstanding after lost subtraction; reason >=8 UI characters. | SIMULATED | Confirm cancellation policy; lock request/allocations, append audit and free confirmed unissued reservations atomically. | TC-016 |
| BR-017 | Electronic rejection and revision | Only a current canApprove role may reject or request revision; reason required. Rejection records rejectingRole. Existing approvals remain in the source object on revision. | SIMULATED | Enforce stage/scope/status and minimum reason in a locked transaction, append actor/time/history; do not silently change stage-retention rules. Version/invalidation ambiguity is ISS-012/020. | TC-017 |
| BR-018 | Appeals and authorized reopening | Own Rejected request can enter Appeal Pending. A user matching rejectingRole can authorize Returned for Revision or deny back to Rejected. Appeal Pending alone never unlocks editing. | SIMULATED | Implement source role-scoped appeal handling with recorded individual actor and append-only resolution history; delegation/person-specific institutional rules remain open without inventing them. | TC-018 |
| BR-019 | Revocation | Approved requests may be revoked with reason by an actor whose role appears in recorded approvals. Reserved unissued quantities free; physically issued quantities remain borrowed until returned/lost. | SIMULATED | Preserve role-based source authority and actor audit; transact status/allocations/history. Outstanding issued stock cannot disappear on revocation. | TC-019 |
| BR-020 | Pending expiry | Submitted/Pending Approval become Expired when request.end < localNow on load or a 60-second browser timer. Timer adds requester notification, load does not. There is no separate pending-hold timeout or pre-event review deadline rule. | SIMULATED | Implement current end-based expiry with idempotent scheduler and mutation/read guards; confirm notification consistency/timezone. Do not invent an earlier timeout. Facility completion remains ISS-015. | TC-020 |
| BR-021 | Equipment accountability | Historical source describes partial release and return. The later owner-approved Batch 3 clarification supersedes manual release as an active workflow: approved quantities use return/inspection, loss, and authorized never-collected reconciliation; no release endpoint is exposed. | PARTIAL | Preserve legacy release service handling and historical movements. Bound return/loss/reconciliation by approved outstanding quantity; use owned-item authorization, transactions, idempotency, and append-only history. | TC-021 |
| BR-022 | Incidents and unavailable stock | Damaged/Lost incident increases resource.unavailable by quantity. Lost units are excluded from borrowed. No fines, payments or financial penalties. Reports currently disagree on lost subtraction. | SIMULATED | Keep incident workflow, atomic stock/movement/event updates and no financial features; fix inconsistent counters under DEF-004. Recovery/repair-to-stock rules are absent, not invented. | TC-022 |
| BR-023 | Inventory maintenance | Owned manager only. Total equipment >= borrowed+reserved+unavailable. Referenced/history equipment cannot be removed, deactivate instead. | SIMULATED | Enforce assigned owner on all ResourcePolicy mutations, reference protection and total >= borrowed+reserved+unavailable under resource locks. | TC-023 |
| BR-024 | Office priority/unavailable periods | COMLAB/ISSO can record Approved Facility schedule blocks with Institutional priority or Unavailable kind, only conflict-free periods; priorities do not displace existing bookings. External reservation import is absent. | PARTIAL | Validate active available owned facility and interval in a locked transaction, no requester-stage approval or forged school-wide override. External booking completeness remains ISS-007. | TC-024 |
| BR-025 | Source record visibility | Student own; Adviser/Dean own OR same-department Facility/linked Equipment; VPA Facility/linked Equipment; managers owned facility/item/service; System Administrator all. | VERIFIED | Use equivalent server queries and per-record policies for pages, exports, files, notifications and actions. Admin read access never grants electronic approval authority. | TC-025 |
| BR-026 | Authentication and active accounts | Prototype starts demo-0 authenticated-looking. Login only validates email suffix and HTML password length then opens Student demo. Role switcher selects active role. | SIMULATED | Replace demo entry and role selector with Laravel auth, hashed passwords, verification/recovery, active accounts and secure session regeneration; retain all 11 real role dashboards. | TC-026 |
| BR-027 | Department personnel assignments | Admin creates/edits personnel accounts with exactly one role. Duplicate email and duplicate active Adviser/Dean per department rejected in form save. Activate button bypasses duplicate-assignment validation; directory lookup may choose inactive first match. | PARTIAL | Preserve departmental Adviser/Dean assignment via User Management; enforce active-assignment invariant on every mutation and choose the designated active assignment consistently; no new requester designation feature. | TC-027 |
| BR-028 | Department Account count | Department \| Account \| Designated Adviser \| Designated Dean. Account is numeric count of all users matching department, including inactive users. Eight rows per page. Names use first matching role/department with demo fallback in prototype. | VERIFIED | Use all-account department counts, not active-only; preserve column order and numeric-only display. Production uses actual assignment/missing-assignment copy, never fabricated demo people. | TC-028 |
| BR-029 | In-system notifications and integration placeholders | Current role/account/request scoping, unread count, history, dropdown, mark-one/all read and request links are intended. Reminder examples, Firebase delivery and Google Calendar synchronization are not connected. | SIMULATED | Persist scoped notifications and read state; generate transaction events after commit. Real push/sync providers, consent, tokens and precise reminder deadlines need ISS-018 confirmation; no false connected state. | TC-029 |
| BR-030 | Reports and exports | Preserve role-scoped Facility/Equipment reports, Lights and Sounds service reports, filters, counts/charts, CSV and browser Print/Save-as-PDF. Demo counters are not certified utilization statistics. | SIMULATED | Use shared authorized queries for matching UI/export data, escape print output, neutralize CSV formulas, fix known lost/metric defects without inventing new analytics. | TC-030 |
| BR-031 | Calendar privacy and visibility | Calendar includes Submitted/Pending Approval/Approved/Completed after excluded-status filter. Unrelated details anonymized. Five managers have Schedule not Calendar. | PARTIAL | Server-side redacted calendar DTOs; preserve current event visibility, fix Confirmed filter/Completed display mismatch as documented recommendation without making Completed a blocking status. | TC-031 |
| BR-032 | Profile and password | Profile updates name and push preference locally; email/role/department readonly. Password success only compares confirmation; never verifies current password. | SIMULATED | Persist permitted name/push preference, preserve email/role/department readonly in self profile, implement real current-password verification and password broker; no self-promotion. | TC-032 |
| BR-033 | Signature image settings and action consent | Own PNG/JPEG upload/replace up to 250 KiB; no drawing/delegation. Preview stored per account, and every submission/approval asks password+explicit consent. Demo image/string is not cryptographic signature proof. | SIMULATED | Preserve signature UI; private validated storage, current-password check, signer identity, action/document-version hashes, immutable consent/signature event, protected audit and historical image/version retention. Institutional legal/retention standards remain ISS-003. | TC-033 |
| BR-034 | Source catalog and deployment inventory | Use the exact current 6 Facility, 26 Equipment and 3 Service definitions and ownership as the catalog baseline. Names and seed quantities are extracted demonstration data, not a physical stock audit. | VERIFIED | Do not invent Laptops or alternative office owners from superseded examples. Confirm real deployment counts/capacities and asset identity before operational seeding; keep test fixtures isolated. | TC-034 |
| BR-035 | Production persistence | Single localStorage DemoState, shallow load validation, fallback seed, storage failure warning. No API, MySQL, session, queue or backend. | MISSING | Eloquent/MySQL transactions, server validation; do not import personal device data blindly. | TC-035 |
| BR-036 | Duplicate and concurrent actions | Date.now IDs, nontransactional local state and no storage-event listener/idempotency. Final approval does not recheck conflict/stock. | MISSING | Stable IDs, idempotency/optimistic version checks and deterministic locks; revalidate on all allocation transitions. | TC-036 |
| BR-037 | Signature/document governance and current routing gaps | Current document lists are explicit, but no approved retention, legal/institutional signature acceptance, document-version invalidation, delegation or tamper-evident storage policy is supplied. Current non-VPAA routes, including VPA final review, are selected; VPAA is removed by the approved Phase 0 decision. | UNRESOLVED | Implement secure electronic evidence design provisionally; obtain institutional signature/evidence/retention/versioning requirements before production signoff. No invented Admin approval branch. | TC-037 |
| BR-038 | Provisional database mapping | Updated ERD, SQL schema and Laravel repository are not supplied. Current source determines functional requirements; all relational models/columns/constraints/migrations remain PROVISIONAL pending updated schema review. | INACCESSIBLE | Use DATABASE_REQUIREMENTS.md and its JSON as requirements, not approved DDL. Reconcile supplied updated ERD with owner/source and report mismatches; never run destructive migrations. | TC-038 |
| BR-039 | Accessibility and responsive fidelity | Source includes focus trap, dialog escape/restore, tab arrows, semantic controls. Logo has 10px copy and calendar toolbar arrows 30px wide. | PARTIAL | Preserve screenshot baseline; document/accessibility corrections separately with owner approval; test keyboard and contrast. | TC-039 |
| BR-040 | Legacy application | App.tsx default App is not mounted. Only Icon,Logo,Campus,CalendarView reused. Legacy manual guide, Google button, equipment catalog and 2025 samples must not become new approved scope. | VERIFIED | Convert reused exports, archive legacy specs without silently resurrecting screens. | TC-040 |

## BR-001 — Eight-department system scope

Support all eight departments, the ten intended roles and five inventory-owning offices represented by the mounted application, including facilities, equipment, technical services, administration and reporting.

Source `src/space-pass-model.ts:1–10,39–65`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-001. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Authorize role/page/record operations using current source permissions; no department-wide reduction of scope.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-002 — Facility requesting permissions

Student and Adviser are the requesters array. Both may create Facility, Equipment and Service requests; no exclusive requester assignment exists or is required. Adviser/Dean departmental personnel assignments are a separate administration feature.

Source `src/space-pass-model.ts:14,40; src/SpacePass.tsx:96–118`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-002. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Authenticate an active Student or Adviser for every request create/draft/edit/resubmit path, then enforce ownership/editability and resource rules.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-003 — Browsing versus requesting

Nonmanager roles have Calendar; managers use Schedule. Calendar browsing does not itself grant submission. Ordinary create actions are limited to Student/Adviser, while COMLAB/ISSO have separate office scheduling actions.

Source `src/SpacePass.tsx:193,226–228,278`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-003. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Separate viewAvailability/createRequest/manageSchedule policies matching source; enforce on GET and mutation routes.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-004 — Equipment and service requesters

Student and Adviser may request equipment and technical services across the current eight-department scope. Active prototype login/registration is simulated, so real authenticated requester identity must replace demo entry.

Source `src/space-pass-model.ts:40; src/SpacePass.tsx:96–98; src/space-pass-account.tsx:6–48`; authority Owner Option A + current source; production recommendations separately identified; classification PARTIAL; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-004. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Use Laravel auth and active-account policies; derive requester/department from the server, validate owned equipment and service availability.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-005 — Electronic approval and signature workflow

Preserve submission and stage-approval confirmations, printed name/role, per-action password confirmation, explicit consent, applicable document list, signature preview and approval history. Current passwords are not verified and signatures are demo images/strings, not secure legal electronic signatures.

Source `src/SpacePass.tsx:128–165; src/space-pass-ui.tsx:63–94`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-023, SCR-074; test TC-005. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Implement authenticated electronic decisions, real password reauthentication, CSRF, server stage/record checks, version-bound immutable signature/consent evidence and atomic approval/history writes; institutional acceptance remains ISS-003.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-006 — Source approval hierarchy

Academic ISSO: Adviser OR Dean→other item owners if any→ISSO→VPA. Non-Academic ISSO: Dean→other owners→ISSO→VPA. Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Non-Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Standalone equipment: independent unique owner reviews. Service: Lights and Sounds role. Admin is not an approving authority.

Source `src/space-pass-model.ts:113–128,194–198`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-006. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Translate workflow/stageComplete/currentStage/canApprove exactly into tested server logic; preserve parallel/either conditions, combined office review and linked-parent approval authority.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-007 — Adviser self-endorsement

saveRequest pre-records an applicable Adviser stage on every non-Draft Adviser Facility submission using the submission signature, name, timestamp and explicit consent. It does not add another stage. the Adviser stage may already be complete. Non-Academic ISSO has no Adviser stage.

Source `src/SpacePass.tsx:101–105`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-007. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Preserve applicable self-endorsement after real submission authentication/consent; record its actual chronological time even if later route stage; bind to the same document version and never invent an alternative reviewer.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-008 — Facility interval conflict

Same facility, different request ID, existing type Facility, existing status Submitted/Pending Approval/Approved, and existing.start < proposed.end AND existing.end > proposed.start. Adjacent endpoints are allowed.

Source `src/space-pass-model.ts:213–216`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-008. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Lock the stable facility row inside a MySQL transaction, requery exact blocking statuses/strict overlap excluding self, then create/update atomically; all schedule writers use the same protocol.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-009 — Facility notice and multi-day schedule

Facility submissions must start 4–7 calendar days ahead using rounded local-noon date difference. Weekends and multi-day intervals are accepted. New requests cannot begin in the past. Campus timezone and DST/date normalization are not specified.

Source `src/space-pass-forms.tsx:52–58`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-009. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Enforce the source notice range and strict datetime ordering server-side; obtain campus timezone under ISS-010, without inventing holidays or opening hours.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-010 — Facility documents

Facility submission requires LOI filename, with optional floor plan; linked equipment shares the one LOI but remains a separate document. Standalone equipment needs no LOI. Upload MIME PDF/PNG/JPEG, maximum 1 MiB.

Source `src/space-pass-forms.tsx:58,74–80,98–103`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-010. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Replace filename/dataURL presence with validated authorized private attachment references; preserve limits and UI. Exact original institutional print layouts and retention remain ISS-011/003.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-011 — Request form basics

Nonblank title/purpose, end > start, new requests cannot begin before localNow. Draft bypasses validate. Existing equipment edits may bypass past-date check.

Source `src/space-pass-forms.tsx:47–80,105–108`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022; test TC-011. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Separate draft and submission Form Requests; explicit integer/positive quantities and immutable identity.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-012 — Five-office resource ownership

COMLAB, ISSO, Properties Personnel, GS Supervisor and ISSO Lights and Sounds Personnel own inventory as catalogued. COMLAB/ISSO own facilities; Lights and Sounds also owns separately scheduled technical services. Multi-office item requests are supported.

Source `src/space-pass-model.ts:79–99,113–127`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-069; test TC-012. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Enforce server resource-owner relationships and owner-scoped item actions exactly; no invented offices, no moving Chairs from GS or Big Projector from ISSO.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-013 — Canonical hybrid inventory allocation

Exclude parentId children. Borrowed=sum(released-returned-lost) across all statuses and dates. Reserved=sum(max(0,quantity-released)) on Submitted/Pending Approval/Approved, with optional strict date overlap. Available=max(0,total-unavailable-borrowed-reserved). Without dates, reservations aggregate all periods.

Source `src/space-pass-model.ts:203–211`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-013. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Preserve hybrid semantics using canonical requests and deterministic resource-row locks. Prevent concurrent over-allocation; expose corrupt negative balances instead of relying on max(0) to conceal them. Resolve cross-view defects, not the already-selected baseline.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-014 — Linked facility/equipment documents

Facility with items creates a separate -EQ child with shared activity/schedule and one LOI. Parent items are canonical for stock; direct child canApprove is false. Parent mutation copies selected child fields; incomplete synchronization is a defect.

Source `src/SpacePass.tsx:77–118; src/space-pass-model.ts:195,204`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-024; test TC-014. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Use one transaction, canonical parent allocation, separate document identities and version/signature records; prevent double count and synchronize all intended mirrored fields. See DEF-003.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-015 — Editing lock

Own request editable Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals. Appeal Pending alone does not unlock.

Source `src/space-pass-model.ts:199–202`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-031, SCR-032, SCR-033; test TC-015. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Enforce canEdit ownership and status/approval-count rules on the server; retain source stages by baseline, but obtain document-version invalidation decision before revisions can produce stale signed evidence.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-016 — Cancellation

Owner, status Draft/Submitted/Pending Approval/Approved/Returned for Revision and no released units outstanding after lost subtraction; reason >=8 UI characters.

Source `src/SpacePass.tsx:159; src/space-pass-records.tsx:92–105`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-075; test TC-016. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Confirm cancellation policy; lock request/allocations, append audit and free confirmed unissued reservations atomically.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-017 — Electronic rejection and revision

Only a current canApprove role may reject or request revision; reason required. Rejection records rejectingRole. Existing approvals remain in the source object on revision.

Source `src/SpacePass.tsx:154–157`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-017. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Enforce stage/scope/status and minimum reason in a locked transaction, append actor/time/history; do not silently change stage-retention rules. Version/invalidation ambiguity is ISS-012/020.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-018 — Appeals and authorized reopening

Own Rejected request can enter Appeal Pending. A user matching rejectingRole can authorize Returned for Revision or deny back to Rejected. Appeal Pending alone never unlocks editing.

Source `src/SpacePass.tsx:161–163`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-068; test TC-018. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Implement source role-scoped appeal handling with recorded individual actor and append-only resolution history; delegation/person-specific institutional rules remain open without inventing them.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-019 — Revocation

Approved requests may be revoked with reason by an actor whose role appears in recorded approvals. Reserved unissued quantities free; physically issued quantities remain borrowed until returned/lost.

Source `src/SpacePass.tsx:160; src/space-pass-model.ts:203–211`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-019. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Preserve role-based source authority and actor audit; transact status/allocations/history. Outstanding issued stock cannot disappear on revocation.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-020 — Pending expiry

Submitted/Pending Approval become Expired when request.end < localNow on load or a 60-second browser timer. Timer adds requester notification, load does not. There is no separate pending-hold timeout or pre-event review deadline rule.

Source `src/SpacePass.tsx:18–22,53–62`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-020. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Implement current end-based expiry with idempotent scheduler and mutation/read guards; confirm notification consistency/timezone. Do not invent an earlier timeout. Facility completion remains ISS-015.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-021 — Equipment accountability

The source screen describes manual release only for Approved requests, but the later owner-approved Batch 3 return-only clarification supersedes that action. No operational release route is active; legacy service handling and movement history remain for compatibility. Managing offices account approved quantities through partial Good/Damaged/Lost inspection and authorized never-collected reconciliation. Fully accounted standalone Equipment may complete even when an incident remains unresolved; loss is not recorded as return.

Source `src/space-pass-management.tsx:54–88`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-052, SCR-053, SCR-054; test TC-021. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Keep current return/inspection and never-collected authorization, quantity, ownership, idempotency, and transaction safeguards. Do not expose a release endpoint without a newer owner decision.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-022 — Incidents and unavailable stock

Damaged/Lost incident increases resource.unavailable by quantity. Lost units are excluded from borrowed. No fines, payments or financial penalties. Reports currently disagree on lost subtraction.

Source `src/space-pass-management.tsx:70–77; src/SpacePass.tsx:239–243`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-055, SCR-056; test TC-022. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Keep incident workflow, atomic stock/movement/event updates and no financial features; fix inconsistent counters under DEF-004. Recovery/repair-to-stock rules are absent, not invented.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-023 — Inventory maintenance

Owned manager only. Total equipment >= borrowed+reserved+unavailable. Referenced/history equipment cannot be removed, deactivate instead.

Source `src/space-pass-management.tsx:15–19,44–49; src/SpacePass.tsx:234–237`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; test TC-023. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Enforce assigned owner on all ResourcePolicy mutations, reference protection and total >= borrowed+reserved+unavailable under resource locks.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-024 — Office priority/unavailable periods

COMLAB/ISSO can record Approved Facility schedule blocks with Institutional priority or Unavailable kind, only conflict-free periods; priorities do not displace existing bookings. External reservation import is absent.

Source `src/SpacePass.tsx:291–304`; authority Owner Option A + current source; production recommendations separately identified; classification PARTIAL; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-042; test TC-024. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Validate active available owned facility and interval in a locked transaction, no requester-stage approval or forged school-wide override. External booking completeness remains ISS-007.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-025 — Source record visibility

Student own; Adviser/Dean own OR same-department Facility/linked Equipment; VPA Facility/linked Equipment; managers owned facility/item/service; System Administrator all.

Source `src/space-pass-model.ts:183–193`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030, SCR-059; test TC-025. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Use equivalent server queries and per-record policies for pages, exports, files, notifications and actions. Admin read access never grants electronic approval authority.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-026 — Authentication and active accounts

Prototype starts demo-0 authenticated-looking. Login only validates email suffix and HTML password length then opens Student demo. Role switcher selects active role.

Source `src/SpacePass.tsx:25–27,72–76,258,274; src/space-pass-account.tsx:11–18`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006, SCR-073; test TC-026. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Replace demo entry and role selector with Laravel auth, hashed passwords, verification/recovery, active accounts and secure session regeneration; retain all 11 real role dashboards.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-027 — Department personnel assignments

Admin creates/edits personnel accounts with exactly one role. Duplicate email and duplicate active Adviser/Dean per department rejected in form save. Activate button bypasses duplicate-assignment validation; directory lookup may choose inactive first match.

Source `src/space-pass-management.tsx:111–132`; authority Owner Option A + current source; production recommendations separately identified; classification PARTIAL; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-057, SCR-058; test TC-027. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Preserve departmental Adviser/Dean assignment via User Management; enforce active-assignment invariant on every mutation and choose the designated active assignment consistently; no new requester designation feature.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-028 — Department Account count

Department | Account | Designated Adviser | Designated Dean. Account is numeric count of all users matching department, including inactive users. Eight rows per page. Names use first matching role/department with demo fallback in prototype.

Source `src/space-pass-management.tsx:97–103`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-060; test TC-028. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Use all-account department counts, not active-only; preserve column order and numeric-only display. Production uses actual assignment/missing-assignment copy, never fabricated demo people.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-029 — In-system notifications and integration placeholders

Current role/account/request scoping, unread count, history, dropdown, mark-one/all read and request links are intended. Reminder examples, Firebase delivery and Google Calendar synchronization are not connected.

Source `src/SpacePass.tsx:47–48,89–92,112–114,167–168,245–248`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-062, SCR-066, SCR-067; test TC-029. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Persist scoped notifications and read state; generate transaction events after commit. Real push/sync providers, consent, tokens and precise reminder deadlines need ISS-018 confirmation; no false connected state.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-030 — Reports and exports

Preserve role-scoped Facility/Equipment reports, Lights and Sounds service reports, filters, counts/charts, CSV and browser Print/Save-as-PDF. Demo counters are not certified utilization statistics.

Source `src/space-pass-records.tsx:110–164`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-063, SCR-064, SCR-065; test TC-030. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Use shared authorized queries for matching UI/export data, escape print output, neutralize CSV formulas, fix known lost/metric defects without inventing new analytics.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-031 — Calendar privacy and visibility

Calendar includes Submitted/Pending Approval/Approved/Completed after excluded-status filter. Unrelated details anonymized. Five managers have Schedule not Calendar.

Source `src/SpacePass.tsx:170–193; src/space-pass-model.ts:42–53`; authority Owner Option A + current source; production recommendations separately identified; classification PARTIAL; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; test TC-031. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Server-side redacted calendar DTOs; preserve current event visibility, fix Confirmed filter/Completed display mismatch as documented recommendation without making Completed a blocking status.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-032 — Profile and password

Profile updates name and push preference locally; email/role/department readonly. Password success only compares confirmation; never verifies current password.

Source `src/space-pass-account.tsx:50–87`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-070, SCR-072; test TC-032. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Persist permitted name/push preference, preserve email/role/department readonly in self profile, implement real current-password verification and password broker; no self-promotion.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-033 — Signature image settings and action consent

Own PNG/JPEG upload/replace up to 250 KiB; no drawing/delegation. Preview stored per account, and every submission/approval asks password+explicit consent. Demo image/string is not cryptographic signature proof.

Source `src/space-pass-account.tsx:58–67; src/space-pass-ui.tsx:63–94`; authority Owner Option A + current source; production recommendations separately identified; classification SIMULATED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-071; test TC-033. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Preserve signature UI; private validated storage, current-password check, signer identity, action/document-version hashes, immutable consent/signature event, protected audit and historical image/version retention. Institutional legal/retention standards remain ISS-003.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-034 — Source catalog and deployment inventory

Use the exact current 6 Facility, 26 Equipment and 3 Service definitions and ownership as the catalog baseline. Names and seed quantities are extracted demonstration data, not a physical stock audit.

Source `src/space-pass-model.ts:75–99`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-034. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Do not invent Laptops or alternative office owners from superseded examples. Confirm real deployment counts/capacities and asset identity before operational seeding; keep test fixtures isolated.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-035 — Production persistence

Single localStorage DemoState, shallow load validation, fallback seed, storage failure warning. No API, MySQL, session, queue or backend.

Source `src/SpacePass.tsx:17–22,50–52; package.json`; authority Owner Option A + current source; production recommendations separately identified; classification MISSING; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-061, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; test TC-035. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Eloquent/MySQL transactions, server validation; do not import personal device data blindly.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-036 — Duplicate and concurrent actions

Date.now IDs, nontransactional local state and no storage-event listener/idempotency. Final approval does not recheck conflict/stock.

Source `src/SpacePass.tsx:96–140; src/space-pass-management.tsx:63–77`; authority Owner Option A + current source; production recommendations separately identified; classification MISSING; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-036. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Stable IDs, idempotency/optimistic version checks and deterministic locks; revalidate on all allocation transitions.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-037 — Signature/document governance and current routing gaps

Current document lists are explicit, but no approved retention, legal/institutional signature acceptance, document-version invalidation, delegation or tamper-evident storage policy is supplied. Current non-VPAA routes, including VPA final review, are selected; VPAA is removed by the approved Phase 0 decision.

Source `src/space-pass-model.ts:20–32`; authority Owner Option A + current source; production recommendations separately identified; classification UNRESOLVED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-037. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Implement secure electronic evidence design provisionally; obtain institutional signature/evidence/retention/versioning requirements before production signoff. No invented Admin approval branch.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-038 — Provisional database mapping

Updated ERD, SQL schema and Laravel repository are not supplied. Current source determines functional requirements; all relational models/columns/constraints/migrations remain PROVISIONAL pending updated schema review.

Source `Accessible repository source inventory`; authority Owner Option A + current source; production recommendations separately identified; classification INACCESSIBLE; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-038. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Use DATABASE_REQUIREMENTS.md and its JSON as requirements, not approved DDL. Reconcile supplied updated ERD with owner/source and report mismatches; never run destructive migrations.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-039 — Accessibility and responsive fidelity

Source includes focus trap, dialog escape/restore, tab arrows, semantic controls. Logo has 10px copy and calendar toolbar arrows 30px wide.

Source `src/space-pass-ui.tsx:26–62; src/App.tsx:43,247–251`; authority Owner Option A + current source; production recommendations separately identified; classification PARTIAL; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens Cross-cutting; source predicate/module evidence; test TC-039. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Preserve screenshot baseline; document/accessibility corrections separately with owner approval; test keyboard and contrast.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.

## BR-040 — Legacy application

App.tsx default App is not mounted. Only Icon,Logo,Campus,CalendarView reused. Legacy manual guide, Google button, equipment catalog and 2025 samples must not become new approved scope.

Source `src/main.tsx:3; src/SpacePass.tsx:2; src/App.tsx`; authority Owner Option A + current source; production recommendations separately identified; classification VERIFIED; source production state: NOT IMPLEMENTED in this repository; source baseline only. Screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-087, SCR-088, SCR-089, SCR-090, SCR-091, SCR-092; test TC-040. Trigger, input and preconditions: exact handler/branch source in07/08 and form13; true branch evaluates source effect, invalid/unauthorized action must be rejected without partial mutation. Relevant state/types/data in11/21. Existing error text retained in exact form/function evidence; missing backend failure text must not expose secrets.

**Server enforcement:** Convert reused exports, archive legacy specs without silently resurrecting screens.

Known exceptions/ambiguities are only the corresponding ISS/DEF entries32, not superseded historical scope conflicts.
