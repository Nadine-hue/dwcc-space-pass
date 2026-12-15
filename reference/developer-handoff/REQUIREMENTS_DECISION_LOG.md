# Requirements decision log — owner Option A

## Latest owner decision — Batch 4 Joana UI and functional integration

For `revision/batch-4-integration`, the owner approved selective adaptation of Joana's shared UI design, including responsive top navigation in place of the prior sidebar, role-aware Calendar/Schedule destinations, consistent components, and accessible responsive behavior. Do not wholesale merge the redesign or adopt account deactivation/office deletion. Preserve existing role access, unified New Request, Service functionality, and exactly three reservation request types. Keep existing form hooks and Batch 4 equipment inventory, individual set, picker, accountability, and approval behavior.

The activity-location input is removed from applicable new request forms and its mandatory validation is removed. The nullable `requests.location` column and all historical values/evidence remain. New requests may omit location; updates to legacy drafts/revisions that omit the field preserve the stored value. No schema migration or column drop is approved.

Calendar authorization is approved as recorded in `CURRENT_SYSTEM_REQUIREMENTS.md`: requester own details; Adviser/Dean own and same-department Facility details; VPA authorized Facility detail only; managing-office own-scope only; administrator title/purpose/status without identities/documents; other authorized viewers get generic occupancy/resource data. Exact internal statuses are redacted to coarse occupancy states for viewers lacking detail rights, and only blocking requests occupy. This decision does not broaden direct-route/resource access.

## Latest owner decision — accelerated Batch 1

The owner authorized direct implementation of clear administrative requirements without a separate ERD approval for straightforward incremental schema changes. New offices start unassigned; Add/Edit Office does not confer manager-role or approval authority. Technical Support belongs under ISSO; COMLAB, ISSO, Properties, and General Services remain independent. New System Admin-created accounts receive unique generated temporary passwords, shown once securely to the administrator, and must change them before entering the application. Existing users are not forced to reset passwords. The partially applied office hierarchy migration was approved for a resume-safe repair without database reset or manual migration registration. Further approval-authority mapping for newly added offices remains a separate decision; no configurable permission engine is approved.

## Latest owner decision — Phase 0 complete VPAA removal

VPAA is no longer an intended system user, requester, reviewer, assignable role, or approval stage. The owner approved deletion of the confirmed development/demo VPAA users (IDs 7 and 13), complete affected request graphs (11→12, 16→17, 18→19, 20, 32), their disposable VPAA approval evidence, and the VPAA role after exact foreign-key review, a verified backup, and targeted cleanup. Request 17 was found as child of 16 during pre-implementation verification and separately approved for inclusion. No active request may remain dependent on VPAA. VPA retains its existing role, accounts, final approval, notifications, reports, audit and lifecycle permissions without inheriting VPAA duties. Required documents receive a manual VPAA signature before upload; full upload validation is deferred to the later Request Management phase. Do not add a retirement feature, synthetic VPAA approval, or new permission engine. This decision supersedes all earlier current-role counts, VPAA workflow descriptions, and VPAA navigation/LOI-review instructions below. Original Make snapshots remain historical evidence.

## Latest owner decision — student electronic-signature enrollment

Student self-enrollment and replacement of a private, versioned electronic-signature image are approved. Students see the Electronic Signature menu/page and may use their own image in existing applicable requester documents/workflows. Enrollment and reviewer approval authority are separate: students cannot approve/reject, sign for reviewers, access/replace another user's image, or bypass request authorization. Authorized reviewer functionality and System Administrator enrollment restrictions remain. The Phase 7A report's statement that students cannot enroll and any older Phase 7A test expecting that restriction are **superseded**, retained only as historical evidence. No new signing workflow, schema, approval sequence, or legal-compliance determination is approved.

## Decision addendum — Approval Queue and Request History refinement

The owner approved removing redundant plural FACI Requests and Equipment Requests reviewer navigation while retaining Student and Adviser requester creation links. Non-administrator reviewers use separate actionable Approval Queue and personal Request History listings. History summarizes the latest personal decision per parent request while preserving all rounds in details; a revised request may appear in both lists. Role-appropriate filters must not broaden authorization. The administrator's read-only entry is named Request Monitoring; it has neither approval power nor personal reviewer history. `/approvals?view=history` redirects to `/approvals/history`; legacy request-type and LOI-focused links remain compatible. No migration or routing-rule change is approved.

## Decision addendum — LOI Review navigation cleanup

The owner approved removing the redundant LOI Review sidebar item for Dean and, at the time, VPAA. The later Phase 0 decision removes VPAA entirely. All Facility submissions still require a Letter of Intent; authorized active reviewers use the existing Approval Queue, its existing request-type filter, and the shared request/approval details to review the LOI. Do not add an LOI-specific filter, route, page, controller, table, or approval workflow. Existing `/approvals?type=Facility&focus=loi` links continue to reach the Facility-filtered Approval Queue; `focus` has no separate filtering effect. Original Make snapshots and source-derived screen descriptions below remain historical evidence, not current navigation instructions.

## OWN-OPTION-A — confirmed project owner decision

The project owner explicitly selected **OPTION A — FOLLOW THE LATEST FIGMA MAKE PROJECT** in this conversation. No timestamp has been invented. Current source controls the updated application scope, visuals, roles, behavior, workflows and conditions. It does not turn demonstration passwords, localStorage, sample users or defects into acceptable production architecture.

## Superseded historical restrictions — NOT ACTIVE IMPLEMENTATION REQUIREMENTS

The phrases below are retained solely for audit history and must never be used to constrain implementation:

| Superseded historical restriction | Current selected requirement |
|---|---|
| BSIT-only scope | All eight source departments and administration |
| Single designated facility requester | Student and Adviser source requesting permissions; separate Adviser/Dean personnel assignment |
| ISSO and COMLAB only | All five source inventory-owning offices, exact facilities/equipment and technical services |
| Manual approval only / no electronic approval | Electronic submission/stage approvals/rejection/revision/appeal/revocation for active roles; VPAA signs documents manually outside the system and has no in-system stage |
| No electronic signatures | Source signature image settings, password confirmation and explicit action/document consent, replaced with secure production evidence |
| Previous limited approval hierarchy/roles/department administration | Ten intended system roles after Phase 0 VPAA removal, eight departments and the current non-VPAA workflow/navigation/policy baseline |

Historical proposal/ERD assumptions are not restored implicitly. Updated approved ERD once supplied must be reconciled with owner/source requirements; database mapping remains provisional today.

## Current authoritative hierarchy

1. Latest project owner decisions.
2. Current Figma Make source and verified behavior.
3. Updated confirmed business requirements.
4. Updated approved ERD and MySQL schema once supplied.
5. Handoff implementation recommendations.

## Original nine blockers reassessed

| Issue | Disposition | Why / remaining condition |
| --- | --- | --- |
| ISS-001 | RESOLVED | All eight current departments and department administration are selected by Option A. No remaining scope question. Preserve catalog and record scoping. |
| ISS-002 | RESOLVED | Student and Adviser may submit Facility/Equipment/Service. User Management assigns departmental Adviser/Dean; no requester exclusivity applies. No missing requester-designation module. |
| ISS-003 | PARTIALLY RESOLVED | Electronic decisions/signature UI are selected; current password checks and signature evidence are simulated. Which institutional acceptance, signature retention, identity assurance, reauthentication recency, tamper-evidence and document-version policies are required? |
| ISS-004 | RESOLVED | All workflow() routes, independent/either stages and Admin non-approval are selected. No alternative final-role branch is required. Revision/version implications remain ISS-012/020. |
| ISS-005 | UNRESOLVED | All entities/relationships/constraints/routes remain provisional. Supply the updated ERD, SQL schema, existing Laravel repository and PHP/Laravel version constraints. |
| ISS-006 | PARTIALLY RESOLVED | Source global borrowed + date-overlap reserved calculation is selected, including all-status physical loans and parent-only canonical stock. Confirm treatment of overdue/damaged/lost unresolved balances, repair recovery, and counter corrections; no change to baseline formula without decision. |
| ISS-007 | PARTIALLY RESOLVED | Submitted/Pending Approval/Approved strict overlaps block; adjacent endpoints allowed; end-based pending expiry exists. External booking coverage and earlier timeout absent. Who records external bookings, must that be comprehensive, and is any pending hold timeout earlier than activity end intended? |
| ISS-008 | RESOLVED | Current resource owner catalog, all five offices and technical service modules selected. No ownership-scope question remains; deployment inventory counts still require real verification. |
| ISS-009 | PARTIALLY RESOLVED | Applicable non-Draft Adviser Facility submission pre-records Adviser stage with submission consent; preserve behavior, no alternative reviewer. How should resubmission/version changes invalidate or retain the already recorded submission and self-endorsement evidence? |

## Resolved choices versus unresolved production policy

No further scope permission is needed for the current eight departments,11roles,fiveoffices,services,department/account management,electronic workflows,release/returns,incidents,appeals,revocations. Source interval/stock/self-endorsement/notice and stage rules are baseline. Do not propose alternate reviewers/hierarchies from history.

Still unresolved: updated ERD/repo, institution acceptance/identity/legal/retention and document evidence/invalidation, current source omissions/inconsistencies, external bookings/earlier timeout, timezone,repair/facility completion, assignment display/history details,provider/reminder configuration,capture/accessibility/asset signoff. Existing algorithm accepted does not imply an absent edge-case policy was decided. See32/defect register and DATABASE_REQUIREMENTS.

## Preservation and implementation authorization

Only handoff documentation changes in this task. Application styles/workflows/source/snapshots unchanged. Production implementation remains analysis/planning first, then owner approval, phased work and tests. No packages installed, no backend/replacement application created, no real secrets copied. The source snapshots,including any original prose,are immutable historical executable evidence,not competing handoff instructions.

## Decision addendum — Institutional Priority advance-notice exemption

The project owner clarified that the previous universal 4–7-day Facility notice rule is superseded. Ordinary Facility reservations require a minimum of four calendar days' advance notice, have no maximum booking horizon, and should explain that 4–7 days is recommended guidance rather than a mandatory window. The required validation message is: “Facility reservations must be made at least four calendar days in advance.”

Authorized COMLAB and ISSO personnel may record Institutional Priority schedule blocks on the current date, one to three days ahead, or any later date without the regular minimum. The exemption is derived server-side from the authenticated authorized operation and validated schedule kind; client flags or ordinary requester parameters cannot grant it. Priority blocks still require active owned facilities, operating hours, non-past intervals, valid ordering, conflict and unavailability checks, and existing transaction/concurrency protections. They never displace or cancel existing reservations. Date/time pickers must use the centralized reservation policy: regular requests show the four-day minimum and no maximum, while Institutional Priority permits eligible short-notice dates and both modes disable past/out-of-hours/unavailable intervals.

## Decision addendum — Phase 6B browser corrections and draft deletion

The owner requires the linked-equipment picker to persist its actual browser-submitted quantity through the Facility parent and exclusive Equipment child allocation; UI-only restoration or test-only payloads do not satisfy this decision. Draft updates must distinguish omitted equipment fields from explicit removal, and drafts must not hold stock.

The calendar requires functional Monthly, Weekly, and Daily views and availability-aware date/time controls, with actual disabled choices for known full conflicts, accessible partial-date selection, context-specific policy, read-only period previews, stale-response protection, and authoritative server rechecks. This supersedes any interpretation that guidance text or native minimum attributes alone are enough. The owner also authorizes permanent deletion of a Student's or Adviser's own Draft requests only, including draft-only linked child data, subject to protected-history checks, transactional authorization, an explicit DELETE confirmation, and audit retention. Non-Draft request history remains protected. No schema change or Phase 6C behavior is implied.

## Phase 7 provisional implementation record — institutional decisions still open

For development verification, a reviewer confirms the current password and explicit action/document consent. Immutable approval-action and document-version/hash rows record that authenticated consent; no signature image, certified signature, or legal equivalence is asserted. The optional `signature_versions` link remains null until the institution decides image enrollment, retention, assurance, and acceptance policy under ISS-003/009/012/020.

An eligible requester edit starts a new revision and workflow round. Previous actions and document versions remain historical, while every material resubmission requires the current route to be approved afresh. This conservative rule prevents old evidence from approving changed content; it does not resolve the institution's final approval-invalidation and retention policy. A historical linked Equipment child with all items removed remains stored for evidence but is excluded from the active allocation and route. These are implementation boundaries for Phase 7 owner acceptance, not new permanent institutional policy.

## Decision addendum — active-stage reviewer visibility

The owner requires approval personnel to see a request only while they are eligible in its active workflow stage or after they personally recorded a review decision. This applies server-side to approval queues and search, dashboard approval counts/activity, reviewer and request detail URLs, and private reviewer document retrieval. Alternative and parallel stages expose the request simultaneously to every eligible reviewer in that active stage; completion removes access from an eligible reviewer who did not participate. Requesters retain access to their own requests and complete tracking, prior reviewers retain read-only history, and System Administrators retain read-only monitoring without approval authority. Calendar visibility, reservation conflict enforcement, and independent office resource-management access remain unchanged. A reviewer requesting their own record retains requester access.

## Phase 8 implementation boundary — unresolved custody policy

Phase 8 implements the confirmed inventory equations and completion behavior: outstanding borrowed is released minus returned minus lost; reserved unissued is requested minus released while the canonical request blocks stock; damage and loss increase unavailable inventory; and only complete physical return can complete a standalone Equipment request. Linked equipment remains subordinate to its Facility parent and cannot complete that parent. Overdue is a derived indicator rather than a stored status.

The institution has not defined separate early-pickup or late-pickup authorization, repair completion, recovered-loss handling, incident closure, fines, penalties, or Facility completion authority. The implementation records custody against an Approved request and its displayed schedule without inventing automatic clock-based expiry or those unresolved outcomes. Damaged and lost units remain unavailable until a future authorized resolution policy is approved.

## Phase 8 project implementation decisions — equipment custody timing and display

For the current academic project implementation, equipment release opens 30 minutes before the approved pickup and closes at the approved return deadline. The rule applies equally to standalone and Facility-linked Equipment for every authorized owning office. Early return remains permitted after issuance, late pickup is permitted only before the approved return deadline, and an uncollected allocation is not automatically cancelled or expired. These are project-level implementation decisions pending institutional confirmation; the approved schedule remains unchanged and actual custody times are separate movement evidence.

Institutional Priority remains a Facility scheduling mechanism. Equipment issuance instead observes resource-, quantity-, and interval-specific unavailability from actual release through the approved return deadline, permanent unavailable stock, overdue physical custody, and overlapping approved reservations. Non-overlapping future equipment restrictions do not by themselves block current issuance.

Accountability display state remains separate from request approval state and is derived from existing schedules, movements, and incidents: Overdue takes precedence while issued custody remains outstanding after the deadline; Partially Returned applies after some issued quantity is accounted for while some remains outstanding; Released applies to issued custody with no accounted return/loss; Awaiting Release applies when approved quantity remains unissued and nothing remains outstanding; Returned requires all approved quantity issued and physically returned without an incident; Closed with Incident requires all approved quantity issued/accounted, no outstanding custody, and damage or loss evidence. Closed with Incident does not resolve liability. Existing request-completion behavior is unchanged.

## Phase 8 final acceptance and Phase 8A separation

The owner completed the consolidated Phase 8 manual acceptance run with **54/54 checks passed and zero reported failures**. The accepted scope includes standalone and linked issuance/return, partial/full and incident outcomes, movement/incident history, derived overdue and accountability states, interval-aware inventory enforcement, requester visibility, read-only System Administrator monitoring, and cross-office authorization restrictions. Phase 8 is complete and accepted.

Individual rejection of linked equipment and a requester decision to continue without rejected items or cancel the reservation is a new cross-phase requirement, designated **Phase 8A**, rather than a defect in the accepted Phase 8 authorization. Phase 8A requires separate database/workflow design and implementation approval. Its approved policies must preserve immutable rejection and approval history, permanently exclude rejected rows from fulfillment, pause issuance while awaiting the requester, start a fresh document version and approval round after Continue, and prohibit cancellation while physical custody remains outstanding.

## Phase 8A manual-acceptance correction record

Focused validation now passes **11 tests / 112 assertions** and the complete isolated regression passes **156 tests / 1,455 assertions**. The authenticated `/notifications` page exposes consolidated requester decision notifications, rejected equipment and reasons, and affected-request navigation. Approval review explicitly explains the paused requester stage. The VPA remains forbidden from approval while requester resolution is active. No migration was repeated or application record modified.

## Phase 8A final validation record

Phase 8A focused validation passed **9 tests / 91 assertions** and the complete isolated regression passed **154 tests / 1,434 assertions**. The implementation preserves the approved policy boundaries: office-scoped item decisions with mandatory rejection reasons, one consolidated requester notification after parallel completion, permanent exclusion of rejected rows, fresh document/version and approval-round evidence after Continue, custody protection for cancellation, and direct database constraint enforcement. PHP syntax, Blade compilation, Vite build, and diff checks passed. This records implementation validation only and does not resolve the institution's outstanding legal signature, retention, repair, or liability policies.

## Accelerated completion implementation record — no new business policy

The latest owner request authorized implementation of remaining approved lifecycle, notification, reporting, monitoring, and verification work without schema changes. Existing rejection evidence controls appeal review by the same role in its assignment scope; existing recorded approval evidence controls revocation authority. Existing cancellation eligibility and outstanding-custody protection remain unchanged. During integration, `Awaiting Requester Decision` was added to the centralized blocking/visible status sets so the original Facility and active linked equipment hold persists until the approved end boundary; an unanswered request retains its status and evidence after the end, while its unissued hold expires. Rejected rows remain excluded. This implements the approved Phase 8A design rather than a new deadline or auto-cancellation policy.

The complete isolated suite passed **166 tests / 1,553 assertions**. The owner has not yet reported results for Phase 8A Continue, exclusion, Cancel, and Facility-only continuation. Institutional legal signature, retention, provider, repair/liability, and Facility completion decisions remain open. See [the consolidated report](../../docs/implementation/PHASE_09_10_COMPLETION_REPORT.md). No application migration was repeated, and no final owner acceptance is recorded.

## Phase 7A implementation authorization and unresolved decisions

The owner authorized focused Phase 7A completion using the existing signature, attachment, document-version and approval-evidence schema. PNG/JPEG images up to 2 MiB, current-password confirmation, explicit ownership/usage consent, private storage, immutable replacement versions, and binding an available image to the actor's own approval were explicitly authorized. Existing authenticated approval evidence without an image remains intact. The owner did not authorize making image enrollment mandatory, declaring legal or institutional signature compliance, or inventing an official paper layout. ISS-003 and ISS-011 remain open; original institutional templates and retention/acceptance policy are still required. Phase 7A is pending owner manual acceptance. See [the implementation report](../../docs/implementation/PHASE_07A_IMPLEMENTATION_REPORT.md).

## Batch 3 accountability closure rules

Batch 3 confirms that a reservation is never classified as No Show solely by its scheduled start or end time. No Show requires an explicit authorized action, records actor, remarks, notifications, and history, and releases the approved reservation after the action. Equipment with serial or set-instance registries requires exact identity allocation and identity-matched return; pooled quantity equipment may continue to use quantity accounting. Component identities are not independently borrowable. Inspection outcomes are mutually exclusive Good, Damaged, or Lost/Missing; damaged or missing outcomes require remarks and remain unavailable until an approved future resolution. Mark All as Good is an explicit managing-office action, not a preselected outcome. Repair, recovery, replacement policy, liability, fines, and legal retention remain unresolved where not implemented.

## Batch 3 standalone equipment approval clarification

The owner confirmed that a standalone Equipment request is approved only by the active managing office reviewer(s) for the requested equipment. No Adviser, Dean, VPA, VPAA, or unrelated-office stage is generated. Multiple items owned by one office are represented by one deduplicated office reviewer; approval of the final outstanding office reviewer completes the request subject to the existing availability and document checks. A standalone request containing equipment from multiple managing offices retains the existing parallel office-owner route pending explicit owner confirmation of whether that multi-office case should have a different policy. Facility-only and combined Facility + Equipment routes remain unchanged, and historical route snapshots and decisions are not rewritten. Facility resources remain ineligible for standalone Equipment borrowing.

The owner subsequently confirmed the multi-office behavior: one parallel approval is required per unique managing office, each office may decide only its assigned items, and the request remains pending until all remaining offices approve. Existing reviewer reminders are once-only per pending route step. A rejection opens the existing requester-decision flow; the requester may wait, remove pending equipment, or continue without rejected/removed equipment. A revised standalone round carries forward an unaffected office approval only when that office's active resource quantities and relevant request details are unchanged; changed offices require renewed approval. Availability is revalidated before the revised round can proceed, and all prior actions, item decisions, requester confirmations, actors, and timestamps remain historical evidence.

## Batch 3 same-day standalone equipment scheduling clarification

Standalone Equipment requests do not require the Facility four-business-day advance notice. Same-day and future reservations are valid when the start is not past, the end follows the start, and both times are within 08:00–17:00 Asia/Manila. Facility-only and combined routes retain the approved facility notice rule; this exception is not global. The date picker and server-side `ReservationTimePolicy` use the same distinction. Active accountability screens use Allocation terminology while legacy movement/status values remain unchanged; the 30-minute allocation-window rule is unchanged.

## Batch 3 return-only accountability clarification

The active workflow is Approved → Awaiting Return → Return & Inspection → Closed. Manual allocation is no longer an operational prerequisite or active route. Return-only accounting derives outstanding quantity from approved quantity and recorded return/loss movements without fabricating allocation or custody timestamps; historical allocation movements remain readable. Managing-office personnel use the table inspection action with mutually exclusive Good, Damaged, and Missing/Lost outcomes, required incident remarks, explicit damaged-usability selection, and Mark All as Good/Clear controls. Unchecked rows remain pending, and overdue unaccounted quantities remain unavailable pending reconciliation. Repair, recovery, liability, and financial policies remain unresolved.

The return form contract is row-based: the server derives quantities from valid selected inspection rows, blank conditional usability values are ignored unless Damaged is selected, and incident remarks are required only for Damaged or Missing/Lost outcomes. A distinct `never_collected` movement records authorized partial reconciliation without representing return, loss, allocation, or custody. Its additive movement-type constraint migration was applied only after an application database backup was created and verified.

This return-only decision supersedes the earlier release-window and release-screen descriptions in this log. The 30-minute release rule is not an active workflow requirement; the approved schedule still determines overdue accountability. Preserve historical release movements and legacy service handling without exposing an operational release action.
## Batch 3 accountability detail and recovery decision

- Returns & Inspection is a compact authorized listing; each record opens a dedicated detail page with Overview, Inspection, and History sections.
- A return recorded before the approved start requires explicit confirmation of actual borrowing and explanatory remarks. The 30-minute allocation policy is not reintroduced.
- Missing/lost equipment is recoverable without reopening the original request. Recovery creates a distinct auditable movement, preserves the original loss incident, supports partial identity/quantity recovery, and separately records recovery damage.
- Recovery authorization remains scoped to the dynamic managing office. Good and damaged-usable recovery may restore availability; damaged-unusable recovery remains unavailable. Replacement identities are not overwritten; unresolved disposition remains an institutional policy question.

## Batch 3 equipment status-change decision

- Equipment deactivation and reactivation require a selected reason and explanatory remarks. These document the status change and do not authorize disposal, transfer, write-off, or financial recovery.
- Deactivation is blocked by approved reservations, outstanding borrowed quantities, blocking requests, or unresolved accountability incidents. Completed historical requests alone do not block it.
- Reactivation preserves damage, loss, maintenance, and other restrictions; it changes only the resource active flag.
- Status changes are recorded in the existing audit event stream with the equipment reference, previous/new status, reason, remarks, actor, and timestamp. Facility status changes retain their existing generic workflow and feedback.

## Batch 3 return-only completion and resource-specific deactivation

- Standalone equipment accountability is based on approved quantity and recorded return, loss, or authorized never-collected reconciliation. Manual allocation and digital before-use condition logs are not completion prerequisites.
- Partial accountability remains outstanding. Fully accounted quantities may complete the standalone request without automatically resolving damage or loss incidents.
- Unresolved incidents remain visible and continue to restrict equipment availability. Request presentation distinguishes completed accountability with unresolved incidents from an entirely incident-free completion.
- Equipment deactivation evaluates resource-specific obligations. Fully reconciled equipment is not blocked solely because another managing office's item in the same multi-office request remains outstanding. Approved reservations, outstanding quantities, and unresolved incidents remain blockers.

## Batch 3 earlier standalone equipment accountability display (overdue terminology superseded below)

- Approved quantity is accounted for by returned units (Good and Damaged), recorded Lost units, and authorized Never Collected reconciliation. Recovery and replacement records do not count as another return. Component incidents may remain unresolved but do not increase the borrowing quantity of their set.
- Full accountability takes precedence: **Completed** (green) with no unresolved damage or loss, or **With Incident** (amber) otherwise. With outstanding quantity before or exactly at the scheduled end, show **Partial Return** (amber) if any unit was returned, or **Pending Return** (gray).
- Strictly after the scheduled end, show **Overdue** (red) only if recorded custody remains outstanding. Otherwise show **For Verification** (amber). If both kinds of balance exist, Overdue wins and the confirmed/unconfirmed quantities are shown separately. A partial return does not establish custody of other units.
- Neither the schedule nor approval writes a custody, no-show, loss, or Never Collected record. For Verification does not complete the request or release an inventory obligation. Manual return, reconciliation, and historical identity checks remain authorized office actions. Facility and combined workflows keep their existing rules.
- Request Details shows a scoped summary, compact item table, unresolved-incident notice, and collapsed accountability history. Authorized history displays a historical release event as **Released**. Request, approval, and incident resolution states remain separate.

## Batch 3 revised standalone overdue and inspection rules

- Supersedes the previous **For Verification** distinction. Any approved, unaccounted quantity strictly after the scheduled end is **Overdue**. This describes a balance, not a finding of physical custody. **Pending Return**, **Partial Return**, **Completed**, and **With Incident** retain their previous conditions and colors. The clock cannot write movement, incident, penalty, or completion records.
- Pooled equipment uses numeric Good, Damaged, and Missing/Lost quantities. The damage split must account for every damaged unit; separate groups can retain different usability and remarks. Individually recorded equipment uses mutually exclusive outcomes on registered identities. An inventory-wide code is not a pooled unit identity; a one-unit record's serial and property code may be aliases for the same item.
- A returned set counts once. An authorized custodian inspects each component of a selected set and explicitly records a missing component; unchecked sets stay outstanding. Set and component restrictions are evaluated independently of the borrowing quantity. Recovery records the original identifiable unit, set, or component; component-only recovery cannot increase the recovered borrowing quantity. Retired or unidentifiable originals require record review.
- Inspection controls are local until confirmed. Early confirmation and justification are required only for physical returns before the reservation starts. Every submission reauthenticates the actor. The inspection checks the submitted version under a MySQL row lock and commits all outcome groups together. Never Collected and recovery remain separate authorized actions.
