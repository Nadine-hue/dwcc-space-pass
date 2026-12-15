# Navigation and user journeys

## Current Laravel reviewer navigation

Plural FACI/Equipment reviewer shortcuts are consolidated. `/approvals` is the actionable queue for reviewers and read-only Request Monitoring for administrators. `/approvals/history` is personal reviewer decision history, including past rounds. Adviser and Student FACI Request/Equipment Request links still open requester forms; My Requests is personal requester history, not reviewer history. Legacy `/approvals?view=history` redirects to the separate history listing. Detail and private document authorization remain unchanged.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## JRN-001 — Public onboarding

Role Public. Journey Landing→Login/Student Registration→Email Verification; Forgot→Reset→Login. Conditions/alternative/error/persistence: Prototype suffix/match/navigation replaced by real user creation, verified email and sessions; assigned role Dashboard, not fixed Student demo. Related BR-026; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-002 — Facility requesting

Role Student/Adviser. Journey FACI form→dates/facility/classification→LOI/optional linked items→review→signature confirmation→My Requests/History. Conditions/alternative/error/persistence: Validate source4–7days, active resource/conflict, documents; real signed consent and atomic allocation; no exclusive requester gate. Related BR-002; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-003 — Equipment requesting

Role Student/Adviser. Journey Equipment form→office/search→quantities→datetime→purpose→review/sign→requests. Conditions/alternative/error/persistence: No items/shortage/period errors retain safe inputs; independent owner reviews and canonical stock. Related BR-013; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-004 — Electronic stage approval

Role Current role per currentStage. Journey Approval Queue→Detail/LOI→sign confirmation→next stage or Approved. Conditions/alternative/error/persistence: Password/consent/version/role checked server-side; either/parallel semantics; wrong stage denied; no automatic decision from mere availability. Related BR-005; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-005 — Revision and appeal

Role Owner/rejectingRole. Journey Rejected→Appeal Pending→authorize revision/deny→editable revision if permitted. Conditions/alternative/error/persistence: Appeal itself never unlocks; approved signature-version invalidation policy needed for material edits. Related BR-018; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-006 — Cancellation

Role Owner. Journey Eligible Detail→reason→Cancel→updated records/calendar/stock. Conditions/alternative/error/persistence: No outstanding physically released-returned-lost; atomically free unissued holds, preserve actual borrowing and signatures. Related BR-016; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-007 — Scheduling

Role Authorized browser/COMLAB/ISSO office. Journey Calendar/Schedule→mode/status/resource/date/view/event; office priority/unavailable form. Conditions/alternative/error/persistence: Redact foreign activities; strict overlaps; source block cannot displace; external registry completeness unresolved. Related BR-008; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-008 — Resource maintenance

Role Assigned manager. Journey Owner resource list→View/Add/Edit/active/availability/Equipment removal. Conditions/alternative/error/persistence: Reject historical removal and totals below committed balance; service not physical stock. Related BR-023; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-009 — Borrowing and incidents

Role Assigned manager. Journey Approved→partial Release→partial Return/Inspection→loss/damage→completion if predicate true. Conditions/alternative/error/persistence: Validate remainder/owner; atomic movements/incidents/unavailable; lost not returned; no fines. Related BR-021; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-010 — Administration

Role System Administrator. Journey User create/edit/activate→role/department assignment→Department directory. Conditions/alternative/error/persistence: One account role, unique active Adviser/Dean; all-account numeric count; recover password via real email broker. Related BR-027; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-011 — Profile and notifications

Role All source roles. Journey Account dropdown→Profile/Signature/Password; Notifications→read/all/detail. Conditions/alternative/error/persistence: Real password/recovery and private signature history; profile role/email/department readonly; notification scoped account records. Related BR-032; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.

## JRN-012 — Reports

Role Authorized source role. Journey Facility/Equipment/LS Service tab→filters/charts→CSV/print. Conditions/alternative/error/persistence: Same scoped filtered query across counts/chart/table/export; popup failure copy; no invented server PDF SDK. Related BR-030; test matching BR test and each handler TC-I. Current navigation source-verified with simulated domain effects; proposed Laravel uses named routes and redirect-after-post with real records.


```mermaid
flowchart TD
 Public --> Login
 Public --> Registration --> Verification --> Login
 Login -->|real assigned account session| Dashboard
 Dashboard --> FacilityForm
 Dashboard --> EquipmentForm
 EquipmentForm --> ServiceForm
 FacilityForm --> Review
 EquipmentForm --> Review
 ServiceForm --> Review
 Review -->|password and explicit consent| SignedSubmission
 SignedSubmission --> RequestRecords --> Detail
 Detail --> EligibleStage
 EligibleStage -->|electronic approval and signed evidence| NextStage
 NextStage -->|remaining| Detail
 NextStage -->|all stages complete| Approved
 Detail -->|current reviewer| Rejected
 Rejected --> AppealPending
 AppealPending -->|rejecting role authorizes| Revision
 Revision --> Review
 Detail -->|eligible owner and reason| Cancelled
 Approved -->|recorded approving role and reason| Revoked
 Approved --> Release --> ReturnInspection
 ReturnInspection --> Incident
 ReturnInspection -->|all issued and returned standalone| Completed
```

Current prototype has only / and page state, not true frontend URLs/back-button routes. navigate clears current detail/edit/sidebar/notice/dropdown and demo state. Named Laravel paths are provisional24. Native details and selected event panels have source-specific close behavior; keep, then test keyboard/focus. Unknown page currently falls through RequestTable, not actual404; production route handling must be explicit.
