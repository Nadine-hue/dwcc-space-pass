# Reassessed issues and genuine production gaps

**Phase 0 owner override:** VPAA is completely removed as a system role and approval stage. VPA remains independently active. References below to the old source baseline are historical, not current authorization or routing requirements. The Laravel repository and database now exist; stale statements claiming they are unavailable are historical assessment text.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Reassessment summary

Four original issues fully resolved (ISS-001/002/004/008); seven partially resolved (ISS-003/006/007/009/010/011/014); ten remain unresolved (ISS-005/012/013/015–021). Source scope/routing/algorithms are not awaiting historical permission. The remaining questions concern production schema, institution/security/evidence, omitted policies and actual defects. Severity is feature-specific; not every issue blocks every phase. ISS-005 blocks final schema integration; production electronic signing cannot be certified before its institutional/security requirements.

| ID | Issue | Reassessment | Severity | Current baseline / remaining question |
| --- | --- | --- | --- | --- |
| ISS-001 | Eight-department scope | RESOLVED | None | All eight current departments and department administration are selected by Option A. No remaining scope question. Preserve catalog and record scoping. |
| ISS-002 | Role-based requesting and personnel designation | RESOLVED | None | Student and Adviser may submit Facility/Equipment/Service. User Management assigns departmental Adviser/Dean; no requester exclusivity applies. No missing requester-designation module. |
| ISS-003 | Electronic approval and signature integrity | PARTIALLY RESOLVED | Production signoff blocker | Electronic decisions/signature UI are selected; current password checks and signature evidence are simulated. Which institutional acceptance, signature retention, identity assurance, reauthentication recency, tamper-evidence and document-version policies are required? |
| ISS-004 | Approval routing after VPAA removal | RESOLVED | None | The approved Phase 0 decision removes VPAA from new and active in-system approval routes. VPA remains the independent final reviewer; Adviser/Dean, owner, office, and Admin non-approval distinctions remain. Revision/version implications remain ISS-012/020. |
| ISS-005 | Updated ERD/SQL and Laravel repository absent | UNRESOLVED | Implementation blocker | All entities/relationships/constraints/routes remain provisional. Supply the updated ERD, SQL schema, existing Laravel repository and PHP/Laravel version constraints. |
| ISS-006 | Hybrid allocation accepted; integrity edge cases remain | PARTIALLY RESOLVED | Affected feature blocker | Source global borrowed + date-overlap reserved calculation is selected, including all-status physical loans and parent-only canonical stock. Confirm treatment of overdue/damaged/lost unresolved balances, repair recovery, and counter corrections; no change to baseline formula without decision. |
| ISS-007 | Availability baseline and external reservations | PARTIALLY RESOLVED | Production completeness blocker | Submitted/Pending Approval/Approved strict overlaps block; adjacent endpoints allowed; end-based pending expiry exists. External booking coverage and earlier timeout absent. Who records external bookings, must that be comprehensive, and is any pending hold timeout earlier than activity end intended? |
| ISS-008 | Five-office ownership and technical services | RESOLVED | None | Current resource owner catalog, all five offices and technical service modules selected. No ownership-scope question remains; deployment inventory counts still require real verification. |
| ISS-009 | Adviser self-endorsement evidence | PARTIALLY RESOLVED | Affected feature blocker | Applicable non-Draft Adviser Facility submission pre-records Adviser stage with submission consent; preserve behavior, no alternative reviewer. How should resubmission/version changes invalidate or retain the already recorded submission and self-endorsement evidence? |
| ISS-010 | Time normalization and supported schedules | PARTIALLY RESOLVED | Affected feature blocker | 4–7 calendar days, multi-day/weekend support selected; campus timezone/normalization not specified. Confirm campus timezone and server normalization; do not invent holidays or operating hours. |
| ISS-011 | Attachments and original print layouts | PARTIALLY RESOLVED | Production signoff blocker | LOI required, floor plan optional, linked single LOI, MIME/size limits selected. Original institutional paper layouts/retention unavailable. Provide original form templates and approved retention/access policy; are exact institutional print placements required? |
| ISS-012 | Revision/classification changes and signed evidence | UNRESOLVED | Affected feature blocker | Appeals/revocation/revisions are in scope. Source retains approvals after edits, and classification changes reuse stage keys. Which edits invalidate which signed document versions/stages, and may role-equivalent personnel resolve an appeal when the original actor changes? |
| ISS-013 | Cancellation and edit-based rescheduling edge cases | UNRESOLVED | Non-blocking | Cancellation guard/reason and existing edit permissions are selected. There is no dedicated reschedule action or extra cutoff. When permitted edit changes dates or linked items, which existing holds/documents/consents must be replaced or invalidated? |
| ISS-014 | Equipment accountability incidents and repair recovery | PARTIALLY RESOLVED | Affected feature blocker | The owner-approved return-only workflow accounts approved quantities through return/inspection, loss, and authorized never-collected reconciliation; no operational release route is active. Fully accounted standalone requests may complete while incidents remain visible. Institutional repair/recovery and stock-restoration policy remains unresolved. |
| ISS-015 | Expiry notification and facility completion gaps | UNRESOLVED | Affected feature blocker | Pending expires at request end; no normal Facility→Completed path. Load and timer expiry notification behavior differ. Should both expiry paths notify identically, and who/what completes a facility activity? |
| ISS-016 | Branding and deployment asset acceptance | UNRESOLVED | Non-blocking | Campus image is library interior; favicon AG-like monogram; original source bytes preserved. Confirm accepted production assets/alt text and image licensing, without redesigning the reference. |
| ISS-017 | Active personnel assignment consistency | UNRESOLVED | Affected feature blocker | Numeric count includes inactive accounts as baseline. Save blocks duplicate active Adviser/Dean, Activate bypasses it, directory first match may be inactive. Approve enforcement of the existing active-assignment invariant on all writes and active-assignment directory lookup; define reassignment history visibility. |
| ISS-018 | Notification delivery, reminders and sync configuration | UNRESOLVED | Integration blocker | Reports/in-system notifications and service schedules selected. Firebase/Google settings are disconnected; precise reminder deadlines/provider configuration absent. Confirm actual Firebase/Google integration requirements, consent, reminder deadlines and failure/retry rules. |
| ISS-019 | Screenshots and assistive-technology evidence | UNRESOLVED | Visual signoff blocker | Source-based values extracted; no connected runtime screenshot evidence captured. Provide a connected preview or approved screenshots across source role/page/state/viewports. |
| ISS-020 | Current prototype defects | UNRESOLVED | Production integrity blocker | Shared seed references, incomplete linked synchronization, no final availability recheck, mixed UTC/local comparisons, action guard gaps and counter errors exist. Confirm document-version invalidation and ambiguous domain outcomes; technical security/integrity corrections are required, not business redesign. |
| ISS-021 | Accessibility corrections | UNRESOLVED | Optional improvement | 10px logo text, 30px calendar arrow width, tab/popup keyboard gaps remain. Approve any necessary accessibility-only visual adjustments after a baseline capture. |

## ISS-001 — Eight-department scope

**RESOLVED**, severity **None**; related BR-001. Existing/selected behavior: All eight current departments and department administration are selected by Option A.

Remaining owner/institution question: No remaining scope question. Preserve catalog and record scoping.

Implementation guidance: Do not re-open historical scope reduction.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-002 — Role-based requesting and personnel designation

**RESOLVED**, severity **None**; related BR-002. Existing/selected behavior: Student and Adviser may submit Facility/Equipment/Service. User Management assigns departmental Adviser/Dean; no requester exclusivity applies.

Remaining owner/institution question: No missing requester-designation module.

Implementation guidance: Keep personnel assignment integrity under ISS-017 separate.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-003 — Electronic approval and signature integrity

**PARTIALLY RESOLVED**, severity **Production signoff blocker**; related BR-005. Existing/selected behavior: Electronic decisions/signature UI are selected; current password checks and signature evidence are simulated.

Remaining owner/institution question: Which institutional acceptance, signature retention, identity assurance, reauthentication recency, tamper-evidence and document-version policies are required?

Implementation guidance: Propose private signature versions, document hashes, authenticated consent and immutable actor/time events; do not claim legal validity.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-004 — Approved routing after VPAA removal

**RESOLVED**, severity **None**; related BR-006. The approved Phase 0 decision removes the former VPAA stage. Remaining Adviser/Dean, parallel owner, managing-office and independent VPA final stages retain their existing distinctions; Admin does not approve.

Remaining owner/institution question: No alternative final-role branch is required. Revision/version implications remain ISS-012/020.

Implementation guidance: Implement the approved non-VPAA workflow with server policies, not a generic approval hierarchy. Do not transfer the removed VPAA stage to VPA.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-005 — Updated ERD/SQL and Laravel repository absent

**UNRESOLVED**, severity **Implementation blocker**; related BR-038. Existing/selected behavior: All entities/relationships/constraints/routes remain provisional.

Remaining owner/institution question: Supply the updated ERD, SQL schema, existing Laravel repository and PHP/Laravel version constraints.

Implementation guidance: Reconcile DATABASE_REQUIREMENTS.md before migrations; no schema approval inferred.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-006 — Hybrid allocation accepted; integrity edge cases remain

**PARTIALLY RESOLVED**, severity **Affected feature blocker**; related BR-013. Existing/selected behavior: Source global borrowed + date-overlap reserved calculation is selected, including all-status physical loans and parent-only canonical stock.

Remaining owner/institution question: Confirm treatment of overdue/damaged/lost unresolved balances, repair recovery, and counter corrections; no change to baseline formula without decision.

Implementation guidance: Implement exact calculation and locks; resolve DEF-004/005; physical stock seed counts require verification.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-007 — Availability baseline and external reservations

**PARTIALLY RESOLVED**, severity **Production completeness blocker**; related BR-008. Existing/selected behavior: Submitted/Pending Approval/Approved strict overlaps block; adjacent endpoints allowed; end-based pending expiry exists. External booking coverage and earlier timeout absent.

Remaining owner/institution question: Who records external bookings, must that be comprehensive, and is any pending hold timeout earlier than activity end intended?

Implementation guidance: Preserve current end-based expiry and conflict rule; no guarantee of complete campus availability without external entries.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-008 — Five-office ownership and technical services

**RESOLVED**, severity **None**; related BR-012. Existing/selected behavior: Current resource owner catalog, all five offices and technical service modules selected.

Remaining owner/institution question: No ownership-scope question remains; deployment inventory counts still require real verification.

Implementation guidance: Keep exact catalog/owner assignments; no historical example-based additions.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-009 — Adviser self-endorsement evidence

**PARTIALLY RESOLVED**, severity **Affected feature blocker**; related BR-007. Existing/selected behavior: Applicable non-Draft Adviser Facility submission pre-records Adviser stage with submission consent; preserve behavior, no alternative reviewer.

Remaining owner/institution question: How should resubmission/version changes invalidate or retain the already recorded submission and self-endorsement evidence?

Implementation guidance: Require real password/consent, identical version binding, actual actor and timestamp; preserve Academic VPAA-first incomplete-stage behavior.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-010 — Time normalization and supported schedules

**PARTIALLY RESOLVED**, severity **Affected feature blocker**; related BR-009. Existing/selected behavior: 4–7 calendar days, multi-day/weekend support selected; campus timezone/normalization not specified.

Remaining owner/institution question: Confirm campus timezone and server normalization; do not invent holidays or operating hours.

Implementation guidance: Store consistent UTC instants with defined campus display/date arithmetic, after timezone decision.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-011 — Attachments and original print layouts

**PARTIALLY RESOLVED**, severity **Production signoff blocker**; related BR-010. Existing/selected behavior: LOI required, floor plan optional, linked single LOI, MIME/size limits selected. Original institutional paper layouts/retention unavailable.

Remaining owner/institution question: Provide original form templates and approved retention/access policy; are exact institutional print placements required?

Implementation guidance: Keep current digital layout; private validated storage, immutable signed document versions; no fabricated paper fidelity.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-012 — Revision/classification changes and signed evidence

**UNRESOLVED**, severity **Affected feature blocker**; related BR-018. Existing/selected behavior: Appeals/revocation/revisions are in scope. Source retains approvals after edits, and classification changes reuse stage keys.

Remaining owner/institution question: Which edits invalidate which signed document versions/stages, and may role-equivalent personnel resolve an appeal when the original actor changes?

Implementation guidance: Do not carry stale approval to a materially changed document silently; versioning/invalidation policy must be approved.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-013 — Cancellation and edit-based rescheduling edge cases

**UNRESOLVED**, severity **Non-blocking**; related BR-016. Existing/selected behavior: Cancellation guard/reason and existing edit permissions are selected. There is no dedicated reschedule action or extra cutoff.

Remaining owner/institution question: When permitted edit changes dates or linked items, which existing holds/documents/consents must be replaced or invalidated?

Implementation guidance: Preserve eligibility; atomic reallocation and explicit signed-version policy; no new reschedule module.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-014 — Equipment accountability incidents and repair recovery

**PARTIALLY RESOLVED**, severity **Affected feature blocker**; related BR-021. Existing/selected behavior: The owner-approved active workflow is return/inspection, loss, and authorized never-collected reconciliation; manual release is not an operational route. Fully accounted standalone Equipment may complete while incidents remain visible. Facility completion is tracked separately under ISS-015.

Remaining owner/institution question: What institutional inspection, repair, recovery, and stock-restoration policy governs damaged or recovered equipment before it becomes available again?

Implementation guidance: Preserve the approved return-only accounting and current condition-specific unavailable-stock behavior; retain legacy release movements as evidence, not proof of an active release route. Keep transaction-safe movement history and no fines; do not invent repair or replacement policy.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-015 — Expiry notification and facility completion gaps

**UNRESOLVED**, severity **Affected feature blocker**; related BR-020. Existing/selected behavior: Pending expires at request end; no normal Facility→Completed path. Load and timer expiry notification behavior differ.

Remaining owner/institution question: Should both expiry paths notify identically, and who/what completes a facility activity?

Implementation guidance: Use idempotent expiry scheduling at current end boundary; do not invent completion actor/cutoff.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-016 — Branding and deployment asset acceptance

**UNRESOLVED**, severity **Non-blocking**; related BR-040. Existing/selected behavior: Campus image is library interior; favicon AG-like monogram; original source bytes preserved.

Remaining owner/institution question: Confirm accepted production assets/alt text and image licensing, without redesigning the reference.

Implementation guidance: Preserve visuals pending approved asset/accessibility corrections.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-017 — Active personnel assignment consistency

**UNRESOLVED**, severity **Affected feature blocker**; related BR-028. Existing/selected behavior: Numeric count includes inactive accounts as baseline. Save blocks duplicate active Adviser/Dean, Activate bypasses it, directory first match may be inactive.

Remaining owner/institution question: Approve enforcement of the existing active-assignment invariant on all writes and active-assignment directory lookup; define reassignment history visibility.

Implementation guidance: Keep Account all-users count; lock assignment writes; record role/department changes and avoid fabricated fallback names.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-018 — Notification delivery, reminders and sync configuration

**UNRESOLVED**, severity **Integration blocker**; related BR-030. Existing/selected behavior: Reports/in-system notifications and service schedules selected. Firebase/Google settings are disconnected; precise reminder deadlines/provider configuration absent.

Remaining owner/institution question: Confirm actual Firebase/Google integration requirements, consent, reminder deadlines and failure/retry rules.

Implementation guidance: Implement persisted in-system notifications now; never simulate push/sync as delivered; no credentials embedded in source.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-019 — Screenshots and assistive-technology evidence

**UNRESOLVED**, severity **Visual signoff blocker**; related BR-039. Existing/selected behavior: Source-based values extracted; no connected runtime screenshot evidence captured.

Remaining owner/institution question: Provide a connected preview or approved screenshots across source role/page/state/viewports.

Implementation guidance: Use capture checklist; do not claim pixel-perfect or WCAG certification without verification.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-020 — Current prototype defects

**UNRESOLVED**, severity **Production integrity blocker**; related BR-036. Existing/selected behavior: Shared seed references, incomplete linked synchronization, no final availability recheck, mixed UTC/local comparisons, action guard gaps and counter errors exist.

Remaining owner/institution question: Confirm document-version invalidation and ambiguous domain outcomes; technical security/integrity corrections are required, not business redesign.

Implementation guidance: See defect register for exact current behavior, proposed corrections, policies and test IDs; no silent bug-for-bug port.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## ISS-021 — Accessibility corrections

**UNRESOLVED**, severity **Optional improvement**; related BR-039. Existing/selected behavior: 10px logo text, 30px calendar arrow width, tab/popup keyboard gaps remain.

Remaining owner/institution question: Approve any necessary accessibility-only visual adjustments after a baseline capture.

Implementation guidance: Preserve styling baseline; implement keyboard/semantics improvements and record visible differences separately.

Decision authority: Option A owner update; historical conflict resolved only to extent expressly stated. Prior historical conflict, if any, is superseded in REQUIREMENTS_DECISION_LOG.md; it imposes no active restriction.

## Defect register — not fixed in the application

| ID | Defect/source | Current behavior | Proposed correction | BR / test | Decision needed |
| --- | --- | --- | --- | --- | --- |
| DEF-001 | Approval final-state validation / src/SpacePass.tsx:128–140 | confirmApproval checks canApprove but no current conflict/stock/active-resource recheck. | Server lock resources/request, revalidate current allocation before stage action/commit; never approve invalid booking silently. | BR-036 / TC-054 | Technical correction; preserve route and UI. |
| DEF-002 | Signed document revision/classification / src/SpacePass.tsx:101–111,155–163; src/space-pass-model.ts:199–202 | Resubmission retains approval map, self-endorsement can be overwritten; classification changes reuse keys; versions not tracked. | Version documents and approval evidence; obtain explicit invalidation/retention policy before affected writes. | BR-015 / TC-060 | Owner/institution decision required; no invented stage reset. |
| DEF-003 | Linked canonical synchronization / src/SpacePass.tsx:77–118; src/space-pass-forms.tsx:44–46 | updateRecord omits schedule/title/purpose, child editing can count parent against itself, child cancel leaves linkedId. | One canonical allocation and atomic document synchronization; resolve cancellation/link semantics before implementation. | BR-014 / TC-050 | Technical synchronization correction; cancellation ambiguity remains. |
| DEF-004 | Lost and overdue counters / src/SpacePass.tsx:203,242; src/space-pass-records.tsx:151 | Several counters use released-returned without lost, while stock and ReleaseReturn subtract lost. | Use canonical outstanding=released-returned-lost for physical borrower balance across counters; keep loss unavailable. | BR-022 / TC-051 | Required consistency correction, not new stock policy. |
| DEF-005 | Atomic movements/negative balances / src/space-pass-management.tsx:63–77; src/space-pass-model.ts:203–211 | Incident and request updates separate; max(0) masks corrupted balances; no concurrent locks/integer checks. | One locked transaction for movement/incident/stock/status; invariants and positive integer validation; surface corruption. | BR-013 / TC-044 | Required integrity correction. |
| DEF-006 | Active personnel invariants / src/space-pass-management.tsx:97–103,114–126 | Activation bypasses active Adviser/Dean uniqueness; first directory match may inactive. | Apply invariant to all writes, lock department-role assignment, show active designated relationship consistently. | BR-027 / TC-056 | Intended invariant clear; historical display decision under ISS-017. |
| DEF-007 | Guard/no-op audit / src/SpacePass.tsx:147–165 | Some invalid reason actions log unchanged updates; service complete relies on UI Approved guard. | Reject invalid operation/stale state explicitly, log only actual action outcome; enforce service Approved state. | BR-017 / TC-067 | Required server security correction. |
| DEF-008 | Timezone consistency / src/SpacePass.tsx:198,203,242; src/space-pass-model.ts:67–74 | Local datetime strings compared with UTC ISO slices in some dashboards/reports. | Use confirmed campus timezone and normalized instants consistently; retain calendar-day 4–7-day rule. | BR-009 / TC-068 | Timezone decision required. |
| DEF-009 | Service conflict status set / src/space-pass-forms.tsx:63–64; src/SpacePass.tsx:174–176 | Service validation excludes only Rejected/Cancelled/Completed, so Draft/Revoked/Expired/Appeal Pending may block; calendar may hide them. | Preserve and flag exact current predicate; obtain intended service-blocking statuses before changing it. | BR-011 / TC-069 | Owner decision required; do not reuse Facility statuses automatically. |
| DEF-010 | Expiry/completion / src/SpacePass.tsx:18–22,53–62; src/space-pass-management.tsx:72–75 | Load expiry lacks notification, timer adds one; no Facility completion; lost items cannot complete standalone. | Idempotent backend expiry at current end; request notification/completion/loss closure decisions. | BR-020 / TC-059 | Mixed technical and unresolved business behavior. |
| DEF-011 | Dashboard/report semantics / src/SpacePass.tsx:195–218; src/space-pass-management.tsx:62; src/space-pass-records.tsx:151–163 | Available Resources counts active only; Approved quantities counts all entry quantities; approval history excludes negatives; seed LOI identifiers differ. | Document exact measures; correct labels/calculations transparently, preserve layout and obtain ambiguous metric definitions. | BR-030 / TC-070 | No fabricated certified utilization. |
| DEF-012 | Calendar palette/filter/UI / src/App.tsx:267–271; src/SpacePass.tsx:174–183 | Monthly colors use legacy venue list; Confirmed filter omits Completed even though event labels Confirmed; checkbox list initialized once. | Use same resource-ID palette; recompute filters; preserve Completed non-blocking until explicit policy change. | BR-031 / TC-071 | Display consistency recommendation. |
| DEF-013 | Seed/shared storage/demo authentication / src/space-pass-model.ts:218–258; src/SpacePass.tsx:17–52; src/space-pass-account.tsx:11–18 | Nested approvals can share objects; shallow storage validation; demo always Student login; no durable auth. | Isolated test fixtures; real auth/persistence; no demo controls or sample account shortcuts in production. | BR-026 / TC-072 | Replacement required, not production feature. |
| DEF-014 | Exports/private uploads / src/space-pass-ui.tsx:156–174; src/space-pass-forms.tsx:74–80 | CSV quoting does not neutralize formulas; browser dataURLs not secure file storage or validation. | Escape/neutralize CSV; validate file content/MIME/size, private storage and per-request read policies. | BR-010 / TC-053 | Required security correction. |
