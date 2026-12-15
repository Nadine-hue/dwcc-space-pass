# Current functional acceptance and source-parity tests

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Specifications, not executed Laravel tests

All existing TC-001…064 and TC-I001…262 identifiers remain, with obsolete scope/approval assertions replaced. New TC-065…076 cover real electronic evidence, self-endorsement, version immutability, current route races, role assignment and defects. Actual source model checks are separate from production acceptance; no Laravel/MySQL/browser/concurrency/signature-validity test is claimed run here. Use approved updated schema once supplied and independent MySQL connections for locking tests. Demo/legacy binding tests have explicit production exclusion disposition, not a requirement to expose test controls.

## TC-001 — Eight-department system scope

Rule BR-001; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Support all eight departments, the ten intended roles and five inventory-owning offices represented by the mounted application, including facilities, equipment, technical services, administration and reporting.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Authorize role/page/record operations using current source permissions; no department-wide reduction of scope.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-002 — Facility requesting permissions

Rule BR-002; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Student and Adviser are the requesters array. Both may create Facility, Equipment and Service requests; no exclusive requester assignment exists or is required. Adviser/Dean departmental personnel assignments are a separate administration feature.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Authenticate an active Student or Adviser for every request create/draft/edit/resubmit path, then enforce ownership/editability and resource rules.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-003 — Browsing versus requesting

Rule BR-003; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Nonmanager roles have Calendar; managers use Schedule. Calendar browsing does not itself grant submission. Ordinary create actions are limited to Student/Adviser, while COMLAB/ISSO have separate office scheduling actions.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Separate viewAvailability/createRequest/manageSchedule policies matching source; enforce on GET and mutation routes.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-004 — Equipment and service requesters

Rule BR-004; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Student and Adviser may request equipment and technical services across the current eight-department scope. Active prototype login/registration is simulated, so real authenticated requester identity must replace demo entry.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Use Laravel auth and active-account policies; derive requester/department from the server, validate owned equipment and service availability.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-005 — Electronic approval and signature workflow

Rule BR-005; screens SCR-023, SCR-074; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Preserve submission and stage-approval confirmations, printed name/role, per-action password confirmation, explicit consent, applicable document list, signature preview and approval history. Current passwords are not verified and signatures are demo images/strings, not secure legal electronic signatures.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Implement authenticated electronic decisions, real password reauthentication, CSRF, server stage/record checks, version-bound immutable signature/consent evidence and atomic approval/history writes; institutional acceptance remains ISS-003.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-006 — Source approval hierarchy

Rule BR-006; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Academic ISSO: Adviser OR Dean→other item owners if any→ISSO→VPA. Non-Academic ISSO: Dean→other owners→ISSO→VPA. Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Non-Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Standalone equipment: independent unique owner reviews. Service: Lights and Sounds role. Admin is not an approving authority.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Translate workflow/stageComplete/currentStage/canApprove exactly into tested server logic; preserve parallel/either conditions, combined office review and linked-parent approval authority.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-007 — Adviser self-endorsement

Rule BR-007; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN saveRequest pre-records an applicable Adviser stage on every non-Draft Adviser Facility submission using the submission signature, name, timestamp and explicit consent. It does not add another stage. the Adviser stage may already be complete. Non-Academic ISSO has no Adviser stage.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Preserve applicable self-endorsement after real submission authentication/consent; record its actual chronological time even if later route stage; bind to the same document version and never invent an alternative reviewer.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-008 — Facility interval conflict

Rule BR-008; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Same facility, different request ID, existing type Facility, existing status Submitted/Pending Approval/Approved, and existing.start < proposed.end AND existing.end > proposed.start. Adjacent endpoints are allowed.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Lock the stable facility row inside a MySQL transaction, requery exact blocking statuses/strict overlap excluding self, then create/update atomically; all schedule writers use the same protocol.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-009 — Facility notice and multi-day schedule

Rule BR-009; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Facility submissions must start 4–7 calendar days ahead using rounded local-noon date difference. Weekends and multi-day intervals are accepted. New requests cannot begin in the past. Campus timezone and DST/date normalization are not specified.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Enforce the source notice range and strict datetime ordering server-side; obtain campus timezone under ISS-010, without inventing holidays or opening hours.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-010 — Facility documents

Rule BR-010; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Facility submission requires LOI filename, with optional floor plan; linked equipment shares the one LOI but remains a separate document. Standalone equipment needs no LOI. Upload MIME PDF/PNG/JPEG, maximum 1 MiB.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Replace filename/dataURL presence with validated authorized private attachment references; preserve limits and UI. Exact original institutional print layouts and retention remain ISS-011/003.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-011 — Request form basics

Rule BR-011; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Nonblank title/purpose, end > start, new requests cannot begin before localNow. Draft bypasses validate. Existing equipment edits may bypass past-date check.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Separate draft and submission Form Requests; explicit integer/positive quantities and immutable identity.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-012 — Five-office resource ownership

Rule BR-012; screens SCR-069; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN COMLAB, ISSO, Properties Personnel, GS Supervisor and ISSO Lights and Sounds Personnel own inventory as catalogued. COMLAB/ISSO own facilities; Lights and Sounds also owns separately scheduled technical services. Multi-office item requests are supported.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Enforce server resource-owner relationships and owner-scoped item actions exactly; no invented offices, no moving Chairs from GS or Big Projector from ISSO.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-013 — Canonical hybrid inventory allocation

Rule BR-013; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Exclude parentId children. Borrowed=sum(released-returned-lost) across all statuses and dates. Reserved=sum(max(0,quantity-released)) on Submitted/Pending Approval/Approved, with optional strict date overlap. Available=max(0,total-unavailable-borrowed-reserved). Without dates, reservations aggregate all periods.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Preserve hybrid semantics using canonical requests and deterministic resource-row locks. Prevent concurrent over-allocation; expose corrupt negative balances instead of relying on max(0) to conceal them. Resolve cross-view defects, not the already-selected baseline.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-014 — Linked facility/equipment documents

Rule BR-014; screens SCR-024; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Facility with items creates a separate -EQ child with shared activity/schedule and one LOI. Parent items are canonical for stock; direct child canApprove is false. Parent mutation copies selected child fields; incomplete synchronization is a defect.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Use one transaction, canonical parent allocation, separate document identities and version/signature records; prevent double count and synchronize all intended mirrored fields. See DEF-003.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-015 — Editing lock

Rule BR-015; screens SCR-031, SCR-032, SCR-033; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Own request editable Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals. Appeal Pending alone does not unlock.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Enforce canEdit ownership and status/approval-count rules on the server; retain source stages by baseline, but obtain document-version invalidation decision before revisions can produce stale signed evidence.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-016 — Cancellation

Rule BR-016; screens SCR-075; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Owner, status Draft/Submitted/Pending Approval/Approved/Returned for Revision and no released units outstanding after lost subtraction; reason >=8 UI characters.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Confirm cancellation policy; lock request/allocations, append audit and free confirmed unissued reservations atomically.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-017 — Electronic rejection and revision

Rule BR-017; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Only a current canApprove role may reject or request revision; reason required. Rejection records rejectingRole. Existing approvals remain in the source object on revision.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Enforce stage/scope/status and minimum reason in a locked transaction, append actor/time/history; do not silently change stage-retention rules. Version/invalidation ambiguity is ISS-012/020.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-018 — Appeals and authorized reopening

Rule BR-018; screens SCR-068; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Own Rejected request can enter Appeal Pending. A user matching rejectingRole can authorize Returned for Revision or deny back to Rejected. Appeal Pending alone never unlocks editing.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Implement source role-scoped appeal handling with recorded individual actor and append-only resolution history; delegation/person-specific institutional rules remain open without inventing them.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-019 — Revocation

Rule BR-019; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Approved requests may be revoked with reason by an actor whose role appears in recorded approvals. Reserved unissued quantities free; physically issued quantities remain borrowed until returned/lost.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Preserve role-based source authority and actor audit; transact status/allocations/history. Outstanding issued stock cannot disappear on revocation.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-020 — Pending expiry

Rule BR-020; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Submitted/Pending Approval become Expired when request.end < localNow on load or a 60-second browser timer. Timer adds requester notification, load does not. There is no separate pending-hold timeout or pre-event review deadline rule.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Implement current end-based expiry with idempotent scheduler and mutation/read guards; confirm notification consistency/timezone. Do not invent an earlier timeout. Facility completion remains ISS-015.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-021 — Return-only equipment accountability

Rule BR-021; screens SCR-053, SCR-054; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A and owner-approved Batch 3 return-only clarification; isolated fixtures. Status PROPOSED / not executed; DB-dependent tests await the verified test database.

GIVEN Assigned managing-office personnel account approved Equipment quantities through return/inspection, loss, or authorized never-collected reconciliation. Manual release is not an active route; legacy release movements remain historical evidence.

WHEN Record a valid partial return as the owning office, attempt the same action as an unauthorized role or foreign-office actor, and verify that no release route is registered.

THEN Good or usable-damaged returns reduce outstanding approved quantities without increasing unavailable stock; lost or unusable-damaged outcomes increase unavailable stock; only fully accounted standalone requests may complete. Preserve atomically recorded movement, incident, request, and audit history.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-022 — Incidents and unavailable stock

Rule BR-022; screens SCR-055, SCR-056; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Damaged/Lost incident increases resource.unavailable by quantity. Lost units are excluded from borrowed. No fines, payments or financial penalties. Reports currently disagree on lost subtraction.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Keep incident workflow, atomic stock/movement/event updates and no financial features; fix inconsistent counters under DEF-004. Recovery/repair-to-stock rules are absent, not invented.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-023 — Inventory maintenance

Rule BR-023; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Owned manager only. Total equipment >= borrowed+reserved+unavailable. Referenced/history equipment cannot be removed, deactivate instead.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Enforce assigned owner on all ResourcePolicy mutations, reference protection and total >= borrowed+reserved+unavailable under resource locks.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-024 — Office priority/unavailable periods

Rule BR-024; screens SCR-042; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN COMLAB/ISSO can record Approved Facility schedule blocks with Institutional priority or Unavailable kind, only conflict-free periods; priorities do not displace existing bookings. External reservation import is absent.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Validate active available owned facility and interval in a locked transaction, no requester-stage approval or forged school-wide override. External booking completeness remains ISS-007.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-025 — Source record visibility

Rule BR-025; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030, SCR-059; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Student own; Adviser/Dean own OR same-department Facility/linked Equipment; VPA Facility/linked Equipment; managers owned facility/item/service; System Administrator all.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Use equivalent server queries and per-record policies for pages, exports, files, notifications and actions. Admin read access never grants electronic approval authority.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-026 — Authentication and active accounts

Rule BR-026; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006, SCR-073; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Prototype starts demo-0 authenticated-looking. Login only validates email suffix and HTML password length then opens Student demo. Role switcher selects active role.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Replace demo entry and role selector with Laravel auth, hashed passwords, verification/recovery, active accounts and secure session regeneration; retain all 11 real role dashboards.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-027 — Department personnel assignments

Rule BR-027; screens SCR-057, SCR-058; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Admin creates/edits personnel accounts with exactly one role. Duplicate email and duplicate active Adviser/Dean per department rejected in form save. Activate button bypasses duplicate-assignment validation; directory lookup may choose inactive first match.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Preserve departmental Adviser/Dean assignment via User Management; enforce active-assignment invariant on every mutation and choose the designated active assignment consistently; no new requester designation feature.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-028 — Department Account count

Rule BR-028; screens SCR-060; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Department | Account | Designated Adviser | Designated Dean. Account is numeric count of all users matching department, including inactive users. Eight rows per page. Names use first matching role/department with demo fallback in prototype.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Use all-account department counts, not active-only; preserve column order and numeric-only display. Production uses actual assignment/missing-assignment copy, never fabricated demo people.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-029 — In-system notifications and integration placeholders

Rule BR-029; screens SCR-062, SCR-066, SCR-067; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Current role/account/request scoping, unread count, history, dropdown, mark-one/all read and request links are intended. Reminder examples, Firebase delivery and Google Calendar synchronization are not connected.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Persist scoped notifications and read state; generate transaction events after commit. Real push/sync providers, consent, tokens and precise reminder deadlines need ISS-018 confirmation; no false connected state.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-030 — Reports and exports

Rule BR-030; screens SCR-063, SCR-064, SCR-065; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Preserve role-scoped Facility/Equipment reports, Lights and Sounds service reports, filters, counts/charts, CSV and browser Print/Save-as-PDF. Demo counters are not certified utilization statistics.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Use shared authorized queries for matching UI/export data, escape print output, neutralize CSV formulas, fix known lost/metric defects without inventing new analytics.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-031 — Calendar privacy and visibility

Rule BR-031; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Calendar includes Submitted/Pending Approval/Approved/Completed after excluded-status filter. Unrelated details anonymized. Five managers have Schedule not Calendar.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Server-side redacted calendar DTOs; preserve current event visibility, fix Confirmed filter/Completed display mismatch as documented recommendation without making Completed a blocking status.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-032 — Profile and password

Rule BR-032; screens SCR-070, SCR-072; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Profile updates name and push preference locally; email/role/department readonly. Password success only compares confirmation; never verifies current password.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Persist permitted name/push preference, preserve email/role/department readonly in self profile, implement real current-password verification and password broker; no self-promotion.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-033 — Signature image settings and action consent

Rule BR-033; screens SCR-071; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Own PNG/JPEG upload/replace up to 250 KiB; no drawing/delegation. Preview stored per account, and every submission/approval asks password+explicit consent. Demo image/string is not cryptographic signature proof.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Preserve signature UI; private validated storage, current-password check, signer identity, action/document-version hashes, immutable consent/signature event, protected audit and historical image/version retention. Institutional legal/retention standards remain ISS-003.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-034 — Source catalog and deployment inventory

Rule BR-034; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Use the exact current 6 Facility, 26 Equipment and 3 Service definitions and ownership as the catalog baseline. Names and seed quantities are extracted demonstration data, not a physical stock audit.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Do not invent Laptops or alternative office owners from superseded examples. Confirm real deployment counts/capacities and asset identity before operational seeding; keep test fixtures isolated.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-035 — Production persistence

Rule BR-035; screens SCR-061, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Single localStorage DemoState, shallow load validation, fallback seed, storage failure warning. No API, MySQL, session, queue or backend.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Eloquent/MySQL transactions, server validation; do not import personal device data blindly.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-036 — Duplicate and concurrent actions

Rule BR-036; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Date.now IDs, nontransactional local state and no storage-event listener/idempotency. Final approval does not recheck conflict/stock.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Stable IDs, idempotency/optimistic version checks and deterministic locks; revalidate on all allocation transitions.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-037 — Signature/document governance and current routing gaps

Rule BR-037; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Current document lists are explicit, but no approved retention, legal/institutional signature acceptance, document-version invalidation, delegation or tamper-evident storage policy is supplied. Current non-VPAA routes, including VPA final review, are selected; VPAA is removed by the approved Phase 0 decision.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Implement secure electronic evidence design provisionally; obtain institutional signature/evidence/retention/versioning requirements before production signoff. No invented Admin approval branch.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-038 — Provisional database mapping

Rule BR-038; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Updated ERD, SQL schema and Laravel repository are not supplied. Current source determines functional requirements; all relational models/columns/constraints/migrations remain PROVISIONAL pending updated schema review.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Use DATABASE_REQUIREMENTS.md and its JSON as requirements, not approved DDL. Reconcile supplied updated ERD with owner/source and report mismatches; never run destructive migrations.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-039 — Accessibility and responsive fidelity

Rule BR-039; screens See BR/INT owner mapping; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Source includes focus trap, dialog escape/restore, tab arrows, semantic controls. Logo has 10px copy and calendar toolbar arrows 30px wide.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Preserve screenshot baseline; document/accessibility corrections separately with owner approval; test keyboard and contrast.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-040 — Legacy application

Rule BR-040; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-087, SCR-088, SCR-089, SCR-090, SCR-091, SCR-092; role Source-eligible actor and explicit ineligible role/ownership control actor; type Feature / policy / persistence. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN App.tsx default App is not mounted. Only Icon,Logo,Campus,CalendarView reused. Legacy manual guide, Google button, equipment catalog and 2025 samples must not become new approved scope.

WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests.

THEN Convert reused exports, archive legacy specs without silently resurrecting screens.

AND Authorized persisted state survives new request/session; unauthorized attempt returns 403/404 without row/event/stock mutation.

## TC-041 — Facility adjacency

Rule BR-008; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Two confirmed intervals 09:00–10:00 and proposed10:00–11:00 for same facility.

WHEN Submit second request under confirmed interval policy.

THEN No interval conflict under prototype strict inequalities.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-042 — Facility containment

Rule BR-008; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Existing09:00–12:00 and proposed10:00–11:00, same facility.

WHEN POST request bypassing frontend check.

THEN Server rejects overlap with validation response; no request/hold committed.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-043 — Facility concurrent requests

Rule BR-036; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Two independent DB connections target same free facility/time.

WHEN Submit simultaneously behind a barrier.

THEN Exactly one allocation wins under confirmed first-come policy; other conflict; transaction rollback complete.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-044 — Equipment concurrency

Rule BR-013; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Stock2; two actors each request2 for same interval.

WHEN Simultaneous submission on separate DB connections.

THEN Total active allocation <=2; one loser gets useful error, no negative stock.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-045 — Equipment integer constraint

Rule BR-011; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Authenticated Student from any current department; active item.

WHEN POST quantity -1,0,1.5,string,NaN,huge or unknown ID.

THEN Reject invalid or unavailable quantity with no partial rows.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-046 — Request identity tampering

Rule BR-025; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Requester owns A not B.

WHEN POST requester_id of other user, role=Admin, approvals payload, arbitrary status=Approved.

THEN Ignore forbidden fields/403; identity server-derived; mass assignment cannot bypass workflow.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-047 — CSRF

Rule BR-035; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Authenticated session and valid form record.

WHEN Submit state-changing HTTP without valid token.

THEN Reject without any state mutation.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-048 — Session and password

Rule BR-026; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Real user registered in test DB.

WHEN Login then logout; use old session; change password with wrong current password.

THEN Session regenerated on login, invalidated logout, old session unusable, wrong current password rejected.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-049 — External bookings limitation

Rule BR-024; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN School office has an external confirmed reservation not entered.

WHEN View calendar.

THEN Do not claim guaranteed complete school availability; after approved external-entry integration booking must block.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-050 — Linked no doublecount

Rule BR-014; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Parent equipment quantity4 and child mirroring4.

WHEN Calculate stock and cancel under confirmed linked policy.

THEN Reserve4 not8, atomic release once, parent/child states coherent.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-051 — Return/loss integrity

Rule BR-022; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Released3,returned1,lost1;total10,unavailable1.

WHEN Compute stock, attempt return2, record permitted loss.

THEN Outstanding1; over-return rejected; loss not counted returned; incident/stock update atomic.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-052 — Stored XSS and CSV formulas

Rule BR-030; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Activity contains HTML script-like text and spreadsheet = formula prefix.

WHEN Render and export.

THEN Blade escapes HTML; no scripts execute; CSV neutralizes formulas while preserving readable values.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-053 — File security

Rule BR-010; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Valid actor; uploaded PHP disguised as .jpg or over limit or foreign attachment URL.

WHEN Upload/read attachment directly.

THEN Server MIME/content and size validation; private storage, no executable files, foreign read forbidden.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-054 — Stale form conflict

Rule BR-036; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Form opened while free, another user obtains allocation.

WHEN Submit stale form.

THEN Transaction recheck rejects stale allocation; entered values retained.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-055 — Repeated submission

Rule BR-036; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Valid create form with same idempotency key.

WHEN Double click and retry request after network uncertainty.

THEN One request/allocation/event only.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-056 — Assignment reactivation

Rule BR-027; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Existing active Adviser; inactive second Adviser in same department.

WHEN Activate second account using direct endpoint.

THEN Confirmed assignment uniqueness enforced, unlike prototype activate-button bypass.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-057 — Department counts

Rule BR-028; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Three department accounts, one inactive.

WHEN Open Department Management.

THEN Account shows numeric 3, including inactive account; designated active Adviser/Dean is consistent with the personnel assignment relationship; no accounts created suffix.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-058 — Cross-role privacy

Rule BR-031; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Unrelated private activity in calendar.

WHEN Request calendar JSON and request-detail URL as other Student.

THEN JSON redacts activity title/purpose; detail denies; no client-only secrecy.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-059 — Expiry idempotency

Rule BR-020; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Pending request past approved expiry moment.

WHEN Run scheduler twice and read requests/calendar.

THEN One status transition and intended notification; no duplicate event; all views agree.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-060 — Revision policy blocker

Rule BR-015; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Rejected request with appeal, or recorded stages with date edit.

WHEN Attempt edit or authorize revision.

THEN No unlock from Appeal Pending alone; do not implement stage invalidation rules until approved.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-061 — Database failure rollback

Rule BR-035; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Transaction creates request/items/hold/event.

WHEN Inject exception before commit.

THEN No partial data; safe retry; user sees useful error without SQL/secrets.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-062 — Missing or inactive resource

Rule BR-023; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Resource deactivated while request form open.

WHEN Submit or record release directly.

THEN Server rechecks active/owner constraints and rejects invalid allocation.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-063 — All-role navigation

Rule BR-025; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Each of11 source roles selected; source role policy selected by Option A.

WHEN Visit each source nav page.

THEN Every current source role has its exact navigation/record scope; unrelated role/record mutation URLs denied server-side, without reducing department or office scope.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-064 — Visual keyboard/accessibility

Rule BR-039; screens See BR/INT owner mapping; role As scenario; type Feature/concurrency/security/electronic approval as specified. Preconditions: Current Option A baseline and isolated test fixtures; use updated approved ERD/MySQL when supplied. Block only affected unresolved policy, not resolved historical scope.. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Matching1440x900,1366x768,1024x768,768x1024,390x844 viewports.

WHEN Tab/ShiftTab through page and dialog; Escape; Arrow/Home/End tabs; resize.

THEN Preserved layout, focus visible, modal trapped/restored, tables scroll; approved fixes logged separately.

AND No unauthorized mutation; confirm DB persisted rows and scoped UI values.

## TC-I001 — INT-001

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Campus in its enclosing branch at src/App.tsx:47–47 with satisfying native/enclosing conditions.

WHEN Trigger onError on img by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I002 — INT-002

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDates in its enclosing branch at src/App.tsx:61–61 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I003 — INT-003

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDates in its enclosing branch at src/App.tsx:66–66 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I004 — INT-004

Rule Per interaction owner and linked screens; screens SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ScheduleTimeline in its enclosing branch at src/App.tsx:150–150 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I005 — INT-005

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:217–217 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I006 — INT-006

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:223–223 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I007 — INT-007

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:223–223 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I008 — INT-008

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:226–226 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I009 — INT-009

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:231–231 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I010 — INT-010

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:235–235 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I011 — INT-011

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:243–243 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I012 — INT-012

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:244–250 with satisfying native/enclosing conditions.

WHEN Trigger onKeyDown on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I013 — INT-013

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:255–255 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I014 — INT-014

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:256–256 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I015 — INT-015

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:257–257 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I016 — INT-016

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:269–269 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I017 — INT-017

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:277–277 with satisfying native/enclosing conditions.

WHEN Trigger onSelect on ScheduleTimeline by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I018 — INT-018

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open CalendarView in its enclosing branch at src/App.tsx:284–284 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I019 — INT-019

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PersonalRequestTabs in its enclosing branch at src/App.tsx:302–302 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I020 — INT-020

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PersonalRequestTabs in its enclosing branch at src/App.tsx:303–310 with satisfying native/enclosing conditions.

WHEN Trigger onKeyDown on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I021 — INT-021

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:414–414 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I022 — INT-022

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:415–415 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I023 — INT-023

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:424–424 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I024 — INT-024

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:425–432 with satisfying native/enclosing conditions.

WHEN Trigger onKeyDown on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I025 — INT-025

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:449–449 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I026 — INT-026

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:451–451 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I027 — INT-027

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:452–452 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I028 — INT-028

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:453–453 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I029 — INT-029

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:454–454 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I030 — INT-030

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:455–455 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I031 — INT-031

Rule Per interaction owner and linked screens; screens SCR-089; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestSummaryList in its enclosing branch at src/App.tsx:456–456 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I032 — INT-032

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:518–518 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I033 — INT-033

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:532–532 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I034 — INT-034

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:533–533 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I035 — INT-035

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:534–534 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I036 — INT-036

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:536–536 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I037 — INT-037

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:537–537 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I038 — INT-038

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:538–538 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I039 — INT-039

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:539–539 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I040 — INT-040

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:540–540 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I041 — INT-041

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:541–541 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I042 — INT-042

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:542–542 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I043 — INT-043

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:543–543 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I044 — INT-044

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:544–544 with satisfying native/enclosing conditions.

WHEN Trigger onChange on textarea by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I045 — INT-045

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:545–545 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I046 — INT-046

Rule Per interaction owner and linked screens; screens SCR-088, SCR-092; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetails in its enclosing branch at src/App.tsx:547–547 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I047 — INT-047

Rule Per interaction owner and linked screens; screens SCR-087; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open EquipmentRequestForm in its enclosing branch at src/App.tsx:578–578 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I048 — INT-048

Rule Per interaction owner and linked screens; screens SCR-087; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open EquipmentRequestForm in its enclosing branch at src/App.tsx:594–594 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I049 — INT-049

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:700–700 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I050 — INT-050

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:702–702 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I051 — INT-051

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:703–703 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I052 — INT-052

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:704–704 with satisfying native/enclosing conditions.

WHEN Trigger onInput on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I053 — INT-053

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:704–704 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I054 — INT-054

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:707–707 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I055 — INT-055

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:709–709 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I056 — INT-056

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:719–719 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I057 — INT-057

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:721–721 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I058 — INT-058

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:722–722 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I059 — INT-059

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:723–723 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I060 — INT-060

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:727–727 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I061 — INT-061

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:728–728 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I062 — INT-062

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:728–728 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I063 — INT-063

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:728–728 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I064 — INT-064

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:736–736 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I065 — INT-065

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:737–737 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I066 — INT-066

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:740–740 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I067 — INT-067

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:741–741 with satisfying native/enclosing conditions.

WHEN Trigger onSave on EquipmentRequestForm by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I068 — INT-068

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:745–745 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I069 — INT-069

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:779–779 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I070 — INT-070

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:779–779 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I071 — INT-071

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:779–779 with satisfying native/enclosing conditions.

WHEN Trigger onChange on PersonalRequestTabs by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I072 — INT-072

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:779–779 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I073 — INT-073

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:779–779 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I074 — INT-074

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:780–780 with satisfying native/enclosing conditions.

WHEN Trigger onEdit on RequestDetails by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I075 — INT-075

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:780–780 with satisfying native/enclosing conditions.

WHEN Trigger onClose on RequestDetails by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I076 — INT-076

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:780–780 with satisfying native/enclosing conditions.

WHEN Trigger onSave on RequestDetails by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I077 — INT-077

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:781–781 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I078 — INT-078

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:781–781 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I079 — INT-079

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:785–785 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I080 — INT-080

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:787–787 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I081 — INT-081

Rule Per interaction owner and linked screens; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open App in its enclosing branch at src/App.tsx:788–788 with satisfying native/enclosing conditions.

WHEN Trigger onCreate on CalendarView by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I082 — INT-082

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open calendar in its enclosing branch at src/SpacePass.tsx:188–188 with satisfying native/enclosing conditions.

WHEN Trigger onChange on Tabs by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I083 — INT-083

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open calendar in its enclosing branch at src/SpacePass.tsx:189–189 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I084 — INT-084

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open calendar in its enclosing branch at src/SpacePass.tsx:190–190 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I085 — INT-085

Rule Per interaction owner and linked screens; screens SCR-034, SCR-035, SCR-036, SCR-037; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open calendar in its enclosing branch at src/SpacePass.tsx:193–193 with satisfying native/enclosing conditions.

WHEN Trigger onCreate on CalendarView by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I086 — INT-086

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open dashboard in its enclosing branch at src/SpacePass.tsx:206–206 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I087 — INT-087

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open dashboard in its enclosing branch at src/SpacePass.tsx:210–210 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I088 — INT-088

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open dashboard in its enclosing branch at src/SpacePass.tsx:211–211 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I089 — INT-089

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open dashboard in its enclosing branch at src/SpacePass.tsx:214–214 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I090 — INT-090

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open dashboard in its enclosing branch at src/SpacePass.tsx:218–218 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I091 — INT-091

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:223–223 with satisfying native/enclosing conditions.

WHEN Trigger onAction on RequestDetail by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I092 — INT-092

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:223–223 with satisfying native/enclosing conditions.

WHEN Trigger onBack on RequestDetail by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I093 — INT-093

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:228–228 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I094 — INT-094

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:228–228 with satisfying native/enclosing conditions.

WHEN Trigger onSave on RequestForm by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I095 — INT-095

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:228–228 with satisfying native/enclosing conditions.

WHEN Trigger onCancel on RequestForm by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I096 — INT-096

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:232–232 with satisfying native/enclosing conditions.

WHEN Trigger onUser on AccountSettings by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I097 — INT-097

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:232–232 with satisfying native/enclosing conditions.

WHEN Trigger onSignature on AccountSettings by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I098 — INT-098

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:232–232 with satisfying native/enclosing conditions.

WHEN Trigger onSettings on AccountSettings by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I099 — INT-099

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:233–233 with satisfying native/enclosing conditions.

WHEN Trigger onUsers on AdminPage by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I100 — INT-100

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:233–233 with satisfying native/enclosing conditions.

WHEN Trigger onSettings on AdminPage by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I101 — INT-101

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:237–237 with satisfying native/enclosing conditions.

WHEN Trigger onSave on ResourceManagement by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I102 — INT-102

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:237–237 with satisfying native/enclosing conditions.

WHEN Trigger onRemove on ResourceManagement by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I103 — INT-103

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:239–239 with satisfying native/enclosing conditions.

WHEN Trigger onUpdate on ReleaseReturn by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I104 — INT-104

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:239–239 with satisfying native/enclosing conditions.

WHEN Trigger onIncident on ReleaseReturn by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I105 — INT-105

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:245–245 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I106 — INT-106

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:246–246 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I107 — INT-107

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:246–246 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I108 — INT-108

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:249–249 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I109 — INT-109

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:249–249 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I110 — INT-110

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:250–250 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I111 — INT-111

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:254–254 with satisfying native/enclosing conditions.

WHEN Trigger onOpen on RequestTable by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I112 — INT-112

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:254–254 with satisfying native/enclosing conditions.

WHEN Trigger onEdit on RequestTable by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I113 — INT-113

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open content in its enclosing branch at src/SpacePass.tsx:255–255 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I114 — INT-114

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:258–258 with satisfying native/enclosing conditions.

WHEN Trigger onPage on PublicPages by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I115 — INT-115

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:258–258 with satisfying native/enclosing conditions.

WHEN Trigger onEnter on PublicPages by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I116 — INT-116

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:262–262 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I117 — INT-117

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:265–265 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I118 — INT-118

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:268–268 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I119 — INT-119

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:269–269 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I120 — INT-120

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:270–270 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I121 — INT-121

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:270–270 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I122 — INT-122

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:271–271 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I123 — INT-123

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:274–274 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I124 — INT-124

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:274–274 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I125 — INT-125

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:278–278 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I126 — INT-126

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:278–278 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I127 — INT-127

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:279–279 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I128 — INT-128

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:281–281 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I129 — INT-129

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:289–289 with satisfying native/enclosing conditions.

WHEN Trigger onCancel on SignDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I130 — INT-130

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:289–289 with satisfying native/enclosing conditions.

WHEN Trigger onConfirm on SignDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I131 — INT-131

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:290–290 with satisfying native/enclosing conditions.

WHEN Trigger onCancel on ReasonDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I132 — INT-132

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:290–290 with satisfying native/enclosing conditions.

WHEN Trigger onConfirm on ReasonDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I133 — INT-133

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:291–291 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I134 — INT-134

Rule Per interaction owner and linked screens; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SpacePass in its enclosing branch at src/SpacePass.tsx:291–297 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I135 — INT-135

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:22–22 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I136 — INT-136

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:22–22 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I137 — INT-137

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:24–24 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I138 — INT-138

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:24–24 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I139 — INT-139

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:30–30 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I140 — INT-140

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:33–33 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I141 — INT-141

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:33–33 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I142 — INT-142

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:33–33 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I143 — INT-143

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:34–34 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I144 — INT-144

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:34–34 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I145 — INT-145

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:35–35 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I146 — INT-146

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:37–37 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I147 — INT-147

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I148 — INT-148

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:42–42 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I149 — INT-149

Rule Per interaction owner and linked screens; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open PublicPages in its enclosing branch at src/space-pass-account.tsx:42–42 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I150 — INT-150

Rule Per interaction owner and linked screens; screens SCR-070, SCR-071, SCR-072; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AccountSettings in its enclosing branch at src/space-pass-account.tsx:60–64 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I151 — INT-151

Rule Per interaction owner and linked screens; screens SCR-070, SCR-071, SCR-072; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AccountSettings in its enclosing branch at src/space-pass-account.tsx:69–73 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I152 — INT-152

Rule Per interaction owner and linked screens; screens SCR-070, SCR-071, SCR-072; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AccountSettings in its enclosing branch at src/space-pass-account.tsx:75–75 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I153 — INT-153

Rule Per interaction owner and linked screens; screens SCR-070, SCR-071, SCR-072; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AccountSettings in its enclosing branch at src/space-pass-account.tsx:78–80 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I154 — INT-154

Rule Per interaction owner and linked screens; screens SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open EquipmentPicker in its enclosing branch at src/space-pass-forms.tsx:13–13 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I155 — INT-155

Rule Per interaction owner and linked screens; screens SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open EquipmentPicker in its enclosing branch at src/space-pass-forms.tsx:14–14 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I156 — INT-156

Rule Per interaction owner and linked screens; screens SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open EquipmentPicker in its enclosing branch at src/space-pass-forms.tsx:20–20 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I157 — INT-157

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:84–84 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I158 — INT-158

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:88–88 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I159 — INT-159

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:89–89 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I160 — INT-160

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:90–90 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I161 — INT-161

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:91–91 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I162 — INT-162

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:93–93 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I163 — INT-163

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:97–97 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I164 — INT-164

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:98–98 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I165 — INT-165

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:98–98 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I166 — INT-166

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:99–99 with satisfying native/enclosing conditions.

WHEN Trigger onChange on textarea by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I167 — INT-167

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:104–104 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I168 — INT-168

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:105–105 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I169 — INT-169

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:106–106 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I170 — INT-170

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:108–108 with satisfying native/enclosing conditions.

WHEN Trigger onChange on EquipmentPicker by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I171 — INT-171

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:110–110 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I172 — INT-172

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:110–110 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I173 — INT-173

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:115–115 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I174 — INT-174

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:115–115 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I175 — INT-175

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:118–118 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I176 — INT-176

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:120–120 with satisfying native/enclosing conditions.

WHEN Trigger onChange on EquipmentPicker by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I177 — INT-177

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:121–121 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I178 — INT-178

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:123–123 with satisfying native/enclosing conditions.

WHEN Trigger onCancel on SignDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I179 — INT-179

Rule Per interaction owner and linked screens; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestForm in its enclosing branch at src/space-pass-forms.tsx:123–123 with satisfying native/enclosing conditions.

WHEN Trigger onConfirm on SignDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I180 — INT-180

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:23–23 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I181 — INT-181

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:24–24 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I182 — INT-182

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:27–27 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I183 — INT-183

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:27–27 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I184 — INT-184

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:27–27 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I185 — INT-185

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:27–27 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I186 — INT-186

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:27–27 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I187 — INT-187

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:36–36 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I188 — INT-188

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:36–36 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I189 — INT-189

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:37–37 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I190 — INT-190

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I191 — INT-191

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I192 — INT-192

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I193 — INT-193

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I194 — INT-194

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:40–40 with satisfying native/enclosing conditions.

WHEN Trigger onChange on textarea by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I195 — INT-195

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:43–43 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I196 — INT-196

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:44–44 with satisfying native/enclosing conditions.

WHEN Trigger onCancel on ReasonDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I197 — INT-197

Rule Per interaction owner and linked screens; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ResourceManagement in its enclosing branch at src/space-pass-management.tsx:44–48 with satisfying native/enclosing conditions.

WHEN Trigger onConfirm on ReasonDialog by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I198 — INT-198

Rule Per interaction owner and linked screens; screens SCR-052, SCR-053, SCR-054, SCR-055; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReleaseReturn in its enclosing branch at src/space-pass-management.tsx:78–78 with satisfying native/enclosing conditions.

WHEN Trigger onChange on Tabs by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I199 — INT-199

Rule Per interaction owner and linked screens; screens SCR-052, SCR-053, SCR-054, SCR-055; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReleaseReturn in its enclosing branch at src/space-pass-management.tsx:79–79 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I200 — INT-200

Rule Per interaction owner and linked screens; screens SCR-052, SCR-053, SCR-054, SCR-055; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReleaseReturn in its enclosing branch at src/space-pass-management.tsx:81–81 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I201 — INT-201

Rule Per interaction owner and linked screens; screens SCR-052, SCR-053, SCR-054, SCR-055; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReleaseReturn in its enclosing branch at src/space-pass-management.tsx:81–81 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I202 — INT-202

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:104–104 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I203 — INT-203

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:112–112 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I204 — INT-204

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:113–113 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I205 — INT-205

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:116–116 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I206 — INT-206

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:116–116 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I207 — INT-207

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:116–116 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I208 — INT-208

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:119–119 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I209 — INT-209

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:119–125 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I210 — INT-210

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:126–126 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I211 — INT-211

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:127–127 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I212 — INT-212

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:128–128 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I213 — INT-213

Rule Per interaction owner and linked screens; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open AdminPage in its enclosing branch at src/space-pass-management.tsx:129–129 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I214 — INT-214

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:23–23 with satisfying native/enclosing conditions.

WHEN Trigger onChange on Tabs by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I215 — INT-215

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:25–25 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I216 — INT-216

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:26–26 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I217 — INT-217

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:27–27 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I218 — INT-218

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:28–28 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I219 — INT-219

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:29–29 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I220 — INT-220

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:30–30 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I221 — INT-221

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I222 — INT-222

Rule Per interaction owner and linked screens; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestTable in its enclosing branch at src/space-pass-records.tsx:38–38 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I223 — INT-223

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:56–56 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I224 — INT-224

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:59–59 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I225 — INT-225

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:87–87 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I226 — INT-226

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:88–88 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I227 — INT-227

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:89–89 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I228 — INT-228

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:91–91 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I229 — INT-229

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:92–92 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I230 — INT-230

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:93–93 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I231 — INT-231

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:94–94 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I232 — INT-232

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:95–95 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I233 — INT-233

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:95–95 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I234 — INT-234

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:96–96 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I235 — INT-235

Rule Per interaction owner and linked screens; screens SCR-031, SCR-032, SCR-033; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open RequestDetail in its enclosing branch at src/space-pass-records.tsx:97–97 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I236 — INT-236

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:127–127 with satisfying native/enclosing conditions.

WHEN Trigger onChange on Tabs by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I237 — INT-237

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:129–129 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I238 — INT-238

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:130–130 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I239 — INT-239

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:131–131 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I240 — INT-240

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:132–132 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I241 — INT-241

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:133–133 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I242 — INT-242

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:134–134 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I243 — INT-243

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:135–135 with satisfying native/enclosing conditions.

WHEN Trigger onChange on input by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I244 — INT-244

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:136–136 with satisfying native/enclosing conditions.

WHEN Trigger onChange on select by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I245 — INT-245

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:138–138 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I246 — INT-246

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:138–138 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I247 — INT-247

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:138–138 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I248 — INT-248

Rule Per interaction owner and linked screens; screens SCR-063, SCR-064, SCR-065; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Reports in its enclosing branch at src/space-pass-records.tsx:138–138 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I249 — INT-249

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Tabs in its enclosing branch at src/space-pass-ui.tsx:29–29 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I250 — INT-250

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Tabs in its enclosing branch at src/space-pass-ui.tsx:29–34 with satisfying native/enclosing conditions.

WHEN Trigger onKeyDown on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I251 — INT-251

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Modal in its enclosing branch at src/space-pass-ui.tsx:57–57 with satisfying native/enclosing conditions.

WHEN Trigger onMouseDown on div by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I252 — INT-252

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open Modal in its enclosing branch at src/space-pass-ui.tsx:59–59 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I253 — INT-253

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SignaturePreview in its enclosing branch at src/space-pass-ui.tsx:66–66 with satisfying native/enclosing conditions.

WHEN Trigger onError on img by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I254 — INT-254

Rule Per interaction owner and linked screens; screens SCR-074; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SignDialog in its enclosing branch at src/space-pass-ui.tsx:74–74 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I255 — INT-255

Rule Per interaction owner and linked screens; screens SCR-074; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SignDialog in its enclosing branch at src/space-pass-ui.tsx:76–76 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I256 — INT-256

Rule Per interaction owner and linked screens; screens SCR-074; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SignDialog in its enclosing branch at src/space-pass-ui.tsx:81–81 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I257 — INT-257

Rule Per interaction owner and linked screens; screens SCR-074; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open SignDialog in its enclosing branch at src/space-pass-ui.tsx:83–83 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I258 — INT-258

Rule Per interaction owner and linked screens; screens SCR-075; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReasonDialog in its enclosing branch at src/space-pass-ui.tsx:88–88 with satisfying native/enclosing conditions.

WHEN Trigger onClose on Modal by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I259 — INT-259

Rule Per interaction owner and linked screens; screens SCR-075; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReasonDialog in its enclosing branch at src/space-pass-ui.tsx:88–88 with satisfying native/enclosing conditions.

WHEN Trigger onSubmit on form by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I260 — INT-260

Rule Per interaction owner and linked screens; screens SCR-075; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open ReasonDialog in its enclosing branch at src/space-pass-ui.tsx:90–90 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I261 — INT-261

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open DataTable in its enclosing branch at src/space-pass-ui.tsx:146–146 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-I262 — INT-262

Rule Per interaction owner and linked screens; screens See BR/INT owner mapping; role Source eligible actor plus unauthorized control actor; type Interaction parity/manual keyboard or automated UI. Preconditions: Use matching source component state and isolated fixtures; demo controls/legacy bindings not exposed in production. Status PROPOSED / not executed; DB-dependent tests await target schema/repository.

GIVEN Open DataTable in its enclosing branch at src/space-pass-ui.tsx:146–146 with satisfying native/enclosing conditions.

WHEN Trigger onClick on button by pointer and keyboard where applicable.

THEN Observe exact handler callback/setter effect documented in interaction-manifest.json; test both permitted and validation/disabled branch.

AND No unintended sibling-instance changes; verify real server authorization/persistence for intended domain actions. Demo role/state controls are excluded from production; legacy bindings remain reference-only.

## TC-065 — Real signature action authentication

Rule BR-005; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Authenticated current reviewer; private own signature version; correct current document version.

WHEN Submit Approve with wrong password, missing consent, another user signature ID, or stale version.

THEN Reject without approval/status/signature/stock mutation; correct password+consent creates atomic evidence and advances only the source stage.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-066 — Self-endorsement route matrix

Rule BR-007; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Adviser submits Academic/Non-Academic Facility requests for ISSO and COMLAB, plus Equipment and Service controls.

WHEN Confirm real signed submission or Save Draft.

THEN Pre-record applicable Adviser stage only for non-Draft Facility route containing Adviser; never introduce alternate reviewer or standalone-equipment self-approval.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-067 — State/action guard integrity

Rule BR-017; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Approved service and invalid Pending/Cancelled variants; wrong-stage reviewer.

WHEN Call service completion/reject/revision/cancel endpoints directly, including stale repeats.

THEN Only valid source status/role transitions succeed; invalid calls reject explicitly, no unchanged-success audit or duplicate event.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-068 — Campus timezone and notice boundaries

Rule BR-009; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Owner-confirmed campus timezone, local midnight boundary and 3/4/7/8-day future starts.

WHEN Create/update Facility interval and open dashboard/calendar from a different browser timezone.

THEN Preserve 4–7 campus-calendar-day notice and consistent instant ordering/display; no UTC-slice discrepancy or invented holiday restriction.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-069 — Service conflict predicate review

Rule BR-011; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Same service overlapping Draft/Submitted/Pending/Approved/Returned/Rejected/Appeal/Cancelled/Revoked/Expired/Completed fixtures.

WHEN Run service validation and compare calendar representation.

THEN Record exact source exclusion only Rejected/Cancelled/Completed; mark any intended correction pending ISS-006/DEF-009 decision, not automatically reuse Facility status set.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-070 — Counter consistency and meaningful labels

Rule BR-030; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Partial issued/returned/lost quantities, active resource with zero stock, mixed Approved/nonapproved records.

WHEN Open dashboards, accountability, reports and utilization.

THEN Physical outstanding uses released-returned-lost, source label/calculation defects explicitly resolved; counts and exports agree on declared query subset, no certified-utilization claim.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-071 — Calendar resource and status consistency

Rule BR-031; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Full resource names and Completed event with Confirmed display, resource added/deactivated while page open.

WHEN Toggle view/resource/Confirmed filter.

THEN Use consistent resource palette and refreshed filter choices; preserve Completed nonblocking conflict semantics; approved display correction documented.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-072 — Exclude demonstration production controls

Rule BR-026; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Production environment with real users across the ten intended roles.

WHEN Visit public and authenticated pages, attempt spoofed role/session/localStorage inputs.

THEN No preview role selector, state testing controls, demo credentials or Explore demo access; actual session role determines dashboard; local data cannot authorize.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-073 — Immutable historical signature evidence

Rule BR-033; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Action signed with signature version1 and document version1.

WHEN Replace profile signature, edit document under policy, then inspect old approval/audit.

THEN Old evidence retains actor/time/consent and original signature/document hash; cannot silently adopt new image or changed content; invalidation follows resolved policy.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-074 — Either and parallel concurrency

Rule BR-006; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Academic ISSO at Adviser OR Dean; separate standalone multi-owner stage.

WHEN Two eligible actors concurrently approve either stage, then independent owners approve in reverse order.

THEN Either stage completes once with auditable accepted/duplicate policy; owners independent not hierarchical, one owner never approves another items, no duplicate status event.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-075 — Department role reassignment races

Rule BR-027; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Two simultaneous requests attempt active Adviser assignment in same department.

WHEN Create/edit/reactivate via separate HTTP clients.

THEN At most one active assignment survives with useful validation; account counts remain all-users count and history references preserved.

AND Verify durable rows, immutable audit and no unauthorized partial changes.

## TC-076 — Revocation does not erase issued stock

Rule BR-019; screens See BR/INT owner mapping; role Current source eligible actor and unauthorized control actor; type Feature / security / concurrency / source parity as stated. Preconditions: Isolated fixtures; approved updated DB schema when supplied; affected institutional policy resolved where stated.. Status PROPOSED / not executed.

GIVEN Approved request with released3,returned1,lost1 and recorded approval role.

WHEN Authorized role revokes, then query all dashboards and availability.

THEN Unissued reservations free; physical outstanding1 remains counted, loss remains unavailable, histories and signature evidence retained.

AND Verify durable rows, immutable audit and no unauthorized partial changes.
