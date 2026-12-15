# OpenAI Codex — DWCC Space Pass Laravel implementation, owner Option A

**Later owner navigation decision:** Remove the separate Dean/VPAA LOI Review sidebar item. Their authorized Facility and LOI reviews remain in the existing Approval Queue and shared request/approval details. Historical source excerpts and earlier navigation tables below describe the original Make baseline, not the current approved sidebar. See `REQUIREMENTS_DECISION_LOG.md`.

**Phase 0 owner override:** The owner subsequently approved complete VPAA removal and the specified implementation/cleanup. VPAA is no longer a system role or approval stage; VPA remains independent. VPAA entries in this original master prompt are historical, not active requirements. The initial analysis-only instruction below is superseded for the approved Phase 0 scope; future phases still require their own approval.

**Later Batch 3 owner override:** This master prompt predates the approved return-only equipment-accountability workflow and current ten-role baseline. Its release-route, release-window, and related workflow statements are historical source context wherever they conflict with `CURRENT_SYSTEM_REQUIREMENTS.md` and the later Batch 3 clarification in `REQUIREMENTS_DECISION_LOG.md`. Do not reintroduce an operational release route or the superseded 30-minute release rule; retain legacy release movements as evidence.

**INITIAL EXECUTION MODE (historical, superseded for approved Phase 0): ANALYSIS AND PLANNING ONLY. Do not modify files, install dependencies, or run migrations. Wait for project owner approval before implementation.**

Inspect the entire existing Laravel repository before changing it: actual PHP/Laravel/composer/npm/frontend/auth/routes/models/policies/migrations/tests/config,without exposing secrets. Read original Make source,entire handoff,updated requirements/owner decisions and updated approved ERD/SQL once supplied. Assess repository/versions,verify every screen,source-to-backend/data mapping,exact business rules and genuine source defects. Report missing inputs,unresolved institution/schema/policy conditions,expected files/dependencies,phases and blocking questions. Wait for approval; do not re-open resolved historical scope choices.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Owner-selected baseline

Option A is confirmed: implement the current application across all eight departments, all 11 roles and all five inventory-owning offices, including electronic approvals/signatures, technical services, release/return, incidents, appeals, revocations, reports and administration. Current source rules take precedence over historical proposal restrictions. No new modules, roles, resources or generic approval hierarchy may be substituted.

Student and Adviser may submit Facility/Equipment/Service requests. Adviser/Dean departmental personnel designation is preserved through User Management. It does not limit facility requesting to a special person. System Administrator manages accounts/configuration/audit and read-only resource overview, not institutional approvals. Current VPAA/VPA routes and self-endorsement are authoritative; exact conditions below and 16.

## Actual architecture and production boundary

`index.html` → `src/main.tsx` → `src/SpacePass.tsx`. React19/TypeScript ES2020/Vite8/Tailwind4, Inter via Google Fonts, custom SVG Icon/Logo/Campus/CalendarView exports from `src/App.tsx`. Legacy default App is unmounted. Only React/ReactDOM are runtime npm dependencies; no server, API, Laravel, MySQL, React Router, icon/calendar/chart SDK exists here.

Current full DemoState persists in `dwcc-space-pass-role-prototype-v1` localStorage. Prototype starts demo-0, Login always enters Student demo and checks no credential; signature confirmation checks no password; account registration/email/recovery, notifications/push/calendar sync are simulated or disconnected. Replace these mechanisms with secure Laravel/PHP/MySQL/Blade MVC, real authentication, role/record policies, transactions, signature/document evidence and audit. Keep intended UI; exclude banners/role previews/testing controls/demo entry. Option A does not certify seeded identities/quantities, source defects or legal signature validity.

## Readiness

Ready for partial implementation: analysis, shared Blade UI, source-equivalent rules/tests and repository planning can proceed after owner implementation approval. Updated ERD/SQL/target repository are absent; database structures remain provisional. Institutional signature acceptance/version/retention, material-edit invalidation, timezone, external scheduling completeness, repair/facility completion, provider/reminder configuration and integrity defects require targeted decisions. They no longer block because of superseded scope disagreements. See32 and HANDOFF_UPDATE_REPORT.

## Package entry points

CURRENT_SYSTEM_REQUIREMENTS.md consolidates confirmed source features; DATABASE_REQUIREMENTS.md specifies provisional database requirements; REQUIREMENTS_DECISION_LOG.md records this decision; HANDOFF_UPDATE_REPORT.md lists exact changes and reassessments.35 numbered chapters are retained (16 renamed for electronic workflow); IDs SCR/CMP/INT/COND/BR/TC/RTE/TRN remain stable, new route/test IDs append only. AGENTS and master prompt require analysis first, waiting for implementation approval.

# Complete current system requirements

## Scope and architecture

DWCC Space Pass is the current multi-department facility/equipment/technical-service request, electronic approval/signature, scheduling, inventory/accountability, tracking, notification, reporting and administration application. Preserve every production-intended mounted page and role-specific variation. `src/main.tsx` mounts `SpacePass.tsx`; `App.tsx` supplies Icon, Logo, Campus and CalendarView but its old default root is unmounted.

Current React 19/Vite 8/TypeScript ES2020/Tailwind 4 implementation is a frontend prototype. Target remains maintainable Laravel/PHP/MySQL/Blade/Eloquent MVC with Vite and small JavaScript modules; inspect actual target versions first. No existing real API, authentication, database, legal signing, email, push or Calendar synchronization has been implemented. Option A confirms feature intent, not fake production mechanisms or seed values.

## Departments

- Information Technology
- Accountancy
- Business, Hospitality and Tourism Management
- Criminal Justice
- Education
- Engineering
- Architecture and Fine Arts
- Arts and Sciences

## Roles and office ownership

| Role | Production-intended responsibility | Current ordered navigation |
| --- | --- | --- |
| Student | Own facility requests, equipment borrowing, appeals and personal reports. | Dashboard, Calendar, FACI Request, Equipment Request, My Requests, Notifications, Appeal, Reports |
| Adviser | Assigned department endorsements and own requests; applicable self-endorsement. | Dashboard, Calendar, FACI Request, Equipment Request, Approval Queue, Request History, Notifications, Reports |
| Dean | Assigned department facility and LOI reviews; no unrelated departmental access. | Dashboard, Calendar, FACI Requests, Approval Queue, LOI Review, Request History, Notifications, Reports |
| VPAA | Initial approval of Academic facility requests and Academic LOIs only. | Dashboard, Calendar, FACI Requests, Approval Queue, LOI Review, Request History, Notifications, Reports |
| VPA | Final facility and linked-equipment approval after every preceding stage. | Dashboard, Calendar, FACI Requests, Approval Queue, Request History, Notifications, Reports |
| COMLAB | COMLAB facilities and equipment, schedules, releases and returns. | Dashboard, Facility Management, Equipment Management, FACI Requests, Equipment Requests, Schedule, Equipment Release and Return, Notifications, Reports |
| ISSO | AVR, Gymnasium and ISSO equipment; not COMLAB or Properties inventory. | Dashboard, Facility Management, Equipment Management, FACI Requests, Equipment Requests, Schedule, Equipment Release and Return, Notifications, Reports |
| Properties Personnel | Small Projector inventory, approvals, release, return and incidents. | Dashboard, Equipment Management, Equipment Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports |
| GS Supervisor | Chairs, tables and fans; quantity-based equipment accountability. | Dashboard, Equipment Management, Equipment Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports |
| ISSO Lights and Sounds Personnel | Sound, Light and LED Wall equipment and technical services. | Dashboard, Equipment Management, Technical Services, Equipment Requests, Service Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports |
| System Administrator | Accounts, configuration and audit records; no institutional approval authority. | Dashboard, Calendar, User Management, Role Management, Department Management, Resource Overview, System Reports, Audit Logs, System Settings |

## Account and personnel administration

Public registration is Student only; form has first/last name, one of eight departments, institutional email @dwcc.edu.ph, password and confirmation. Prototype validates suffix/HTML minimum8/match then navigates to simulated verification without creating a user. Production creates a real Student account, hashes password, verifies/recoveries through real email, and logs into that user's role Dashboard. Personnel accounts are created by System Administrator. Every account has one role. Profile can change name/push preference, not email/role/department. Change Password must verify actual current password. No public personnel role selection.

Admin User Management creates/edits names/emails/role/department-office and activates/deactivates, initiates real password recovery instead of reset-preview text. Save prevents duplicate email and duplicate active Adviser/Dean per department; enforce this intended invariant also on activation (source bypass defect). Role Management is a read-only 11-role directory, not arbitrary permissions CRUD. Department Management lists Department | Account | Designated Adviser | Designated Dean, numeric count of all department users including inactive, eight rows. Assignment is through User Management; no extra requester restriction. Source first-match inactive lookup/fake fallback people are defects/demo mechanisms. Preserve active assignment identity/history without inventing a new designation form.

## Request permissions and visibility

Student and Adviser may create Facility, Equipment and Service requests. Admin does not approve. COMLAB/ISSO office scheduling is separate from ordinary requesting. Viewing is `canSee`: Student own ID; Adviser/Dean own or same-department Facility/linked; VPAA only Academic Facility; VPA Facility/linked; managers own facility or any owned item, Lights/Sounds service; Admin all. `canApprove` requires visibility, Submitted/Pending Approval, no parentId, current stage includes role and no stage:role record. `canEdit` requires owner and (Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals). Real server authorization must enforce these exact semantics on pages/actions/downloads/exports, not only buttons. Parent-linked detail uses parent tracker/authority.

## Facility intake and scheduling

Form defaults Draft, Academic, first active facility, local +5days09:00–12:00. Required title/purpose; end>start; new request start not past; Facility start4–7 calendar days using rounded local-noon difference; weekends/multiple dates allowed. Active/nonunavailable facility, no conflict and LOI required; floor plan optional. One facility per request; no recurrence or multi-facility request. No extra holiday/opening-hour/setup buffer policy. Facility-specific titles COMLAB Request for Use of School Facilities / Adapted AVR Requisition Form / Gymnasium Requisition Form. Upload PDF/PNG/JPEG<=1MiB. Facility linked equipment has separate document ID but one shared LOI. Draft save skips validate in source; production needs safe draft identity/types but must not require full submission fields just to save draft.

Availability conflict = another Facility record with same facility, status Submitted/Pending Approval/Approved and existing.start < proposed.end AND existing.end > proposed.start. Equal endpoints are not overlap. Draft/Returned for Revision/Rejected/Appeal Pending/Cancelled/Revoked/Expired/Completed do not block. Calendar may still show Completed. Unavailable/inactive resources excluded by callers, not conflict() itself. Priority/unavailable office blocks are Approved Facility records with no ordinary approvals; COMLAB/ISSO only, valid owned active resource, no conflict, never silent displacement. External reservation import/complete registry absent; do not promise complete campus availability. Pending expires only at request end in current code; no earlier hold timeout is defined. Local timer every60seconds and load check are replaced by idempotent server scheduling; notification discrepancy and Facility completion path remain open.

## Equipment and technical service intake

EquipmentPicker lists active Equipment, searchable name/category and filterable by managing office; hidden selected office items remain selected. Quantity min0/maxavailable/step1 UI; positive quantities retained. Validate at least one Equipment item, active resource and period stock upper bound; add explicit positive integer validation server-side. Equipment location optional, dates are pickup/expected-return, no standalone LOI. Multiple owners allowed; independent reviews. Service select lists active Services; no physical stock. Source Service overlap blocks any same-service overlapping request except Rejected/Cancelled/Completed; this includes hidden Draft/Expired/Revoked states and differs from Facility. Preserve as evidence, resolve DEF-009 before altering statuses. No generic resource-owner substitution.

## Electronic approval routes

| Request configuration | Current ordered stages |
| --- | --- |
| ISSO Academic | VPAA → Adviser OR Dean → other equipment owners (parallel if any) → ISSO → VPA |
| ISSO Non-Academic | Dean → other owners (parallel if any) → ISSO → VPA |
| COMLAB Academic | VPAA → Adviser → Dean → other owners (parallel if any) → COMLAB → VPA |
| COMLAB Non-Academic | Adviser → Dean → other owners (parallel if any) → COMLAB → VPA |
| Standalone Equipment | Unique item owners, independent in one stage; all required |
| Linked Equipment | Parent facility route; no direct child stage approval |
| Service | ISSO Lights and Sounds Personnel |

For linked requests, owners equal to facility office are excluded from the early owner group and reviewed with that office stage. Either stage needs one Adviser/Dean outcome, parallel stage all unique owners, sequential stages first incomplete. Save of non-Draft Adviser Facility automatically records applicable Adviser endorsement with submission consent/signature before stage advancement; Academic VPAA can still be first incomplete. Non-Academic ISSO has no Adviser stage. Do not add another endorsement or alternative reviewer. Record actual chronology, not fictitious chronological approval order.

`confirmApproval` stores role,name,time,remarks,documents,signature and per-document signature records, then Approved if all stages complete else Pending Approval. UI signature confirm lists included documents, printed name/role, preview, optional remarks, password and explicit consent. VPAA Facility and Non-Academic Dean include LOI; VPA/managers linked documents included, manager assigned items only. Owner submission includes main form, Facility LOI, linked equipment and applicable self-endorsement. Source allows no uploaded signature using a demo-consent fallback; institution must decide acceptable production evidence rather than treating that fallback as valid legal signature. Real password verification, secure own signature/version storage, immutable document hashes, actor/stage/time/consent, transaction/idempotency and access audit required. Do not import demo strings as actual signatures or use login as consent. No drawing/delegation feature.

## Lifecycle, editing, cancellation, appeals, revocation

Canonical statuses: Draft, Submitted, Pending Approval, Approved, Returned for Revision, Rejected, Appeal Pending, Cancelled, Revoked, Expired, Completed. Normal submit writes Pending Approval (Submitted has no ordinary current-form write path). Source transitions retained in status-transitions.json. Reject/revision current reviewer only, reason>=8characters UI; Rejected stores rejectingRole. Owner eligible cancellation from Draft/Submitted/Pending/Approved/Returned only with no outstanding released-returned-lost item. Reason required. Rejected owner may appeal; same rejectingRole authorizes revision or denies, role-based not person-specific. Appeal does not unlock editing. Approved recorded approving-role may revoke. LS Approved Service can complete; source handler missing Approved guard is corrected on server. Source revisions and classification changes retain approvals; secure document-version invalidation is genuinely unresolved, not permission to reuse a signature on changed content.

## Inventory and physical accountability

Canonical requests exclude parentId children. borrowed=sum(released-returned-lost) for item across all statuses/dates. reserved=sum(max(0,quantity-released)) for Submitted/Pending Approval/Approved with strict interval overlap if start/end supplied. available=max(0,total-unavailable-borrowed-reserved). Unscoped resource inventory totals reservations across all dates. Preserve this hybrid baseline. Release converts unissued reserved to physically borrowed; Good return removes borrowed; Damaged return removes borrowed and increases unavailable; Lost increases lost/not returned, subtracts borrowed and increases unavailable. Cancel/revoke/expiry free unissued holds, never erase issued physical balances. No parent/child double count.

Resource manager owns every mutable item; total cannot drop below borrowed+reserved+unavailable; referenced/history Equipment cannot be removed, deactivate instead. Facility activate/availability toggle and capacity exist. Services are scheduled, not stock. Partial release only fully Approved; partial return/inspection and overdue views supported. Return/loss quantity<=outstanding. All standalone Equipment items must be fully issued and physically returned to become Completed, so lost items do not satisfy source completion. Facility does not auto-complete from linked returns. Record incidents responsible person/time/quantity/details and no fines/payments. Repair/recovery to stock not defined. Fix counter discrepancies and use atomic movements/incidents/resource updates; do not hide corrupted negatives with a clamp alone.

## Tracking, dashboards, calendars, reports, notifications

Preserve 11 dashboards and source scoped KPI formulas/layouts, current personnel progress/stage counts/percent, expandable stage history and actor/document evidence. Draft shows planned route and0%; scheduled office blocks show100%. Some metric labels/formulas are defects, not approved statistics (19/defect register). Preserve current UI geometry while documenting corrected intended calculation.

Calendar/Schedule has Monthly/Weekly(default)/Daily, mini month/date navigation, resource/status filters, Today (reset/detail-close/scroll), hourly overlap lanes and multi-day events, selected inline detail, anonymized unrelated title/purpose. Managers have Schedule, not Calendar. COMLAB/ISSO Facility+Equipment modes; Lights/Sounds Equipment+Service; other managers Equipment; nonmanagers Facility. Blocking statuses and calendar visibility are not identical. No drag/drop, recurrence, live external import or actual Google sync exists.

Reports: role-scoped Facility/Equipment tabs, LS Service tab, search/status/department/resource/date-overlap/start-time filters, matching counts, status SVG and monthly bars, chart toggle, filtered CSV and browser print-to-PDF. No server-generated PDF or chart SDK required for parity. Preserve exact column order/pagination, numeric Department Account. CSV and print must not leak foreign records; neutralize formula injection.

Notifications: role/user/request scoping, unread badge/history/dropdown, mark-one/all, request links and status-action generation. Persist server-side and notify after commit; seeded3/2/1-day reminders are examples, not an approved scheduler deadline. Profile preference alone does not activate Firebase. Google Calendar disconnected and eligible only Approved Facility by current copy; integration/consent/retry details are open. Email intended for verification/recovery; ordinary request notifications in-system/push, no SMS/payment feature.

## Demonstration-to-production boundary

Remove demonstration banners, Preview role selector, Explore Student demo shortcuts, prototype state controls and test-only simulation screens as production controls. Preserve real loading/empty/validation/error/success states, not their testing toggles. Replace hardcoded identities/sample reservations/localStorage with real authenticated server records. Replace any-password login/consent, registration navigation-only, email/reset success-only, push/sync disconnected claims and local approvals with real secure services where confirmed. Keep illustrative seed quantities only isolated fixtures until deployment inventory verified. Do not copy unmounted legacy screens/catalog/statuses into new scope.

## Cross-module and non-functional requirements

One canonical backend query model drives stock, calendars, requests, reports, dashboards and notifications after writes. Transactions lock stable facility/resource rows, recheck intervals/quantities/status/version, commit request/items/documents/approval/movements/audit atomically; use deterministic lock order and idempotency for concurrent/repeated actions. Scope files/exports as strictly as detail views; private validated attachments; secure cookies, CSRF, hashed passwords, session regeneration, rate limits, escaped output and fillable whitelists. Audit actual account identity, role/department at action, document/version/hash, stage/action/reason/time and outcome; no raw passwords/tokens in logs.

Preserve extracted Inter, custom md800px, green palette, sidebar256px, sticky80px-min header, card geometry, original SVGs and assets. Use shared Blade components, not redesign. Verify five viewports, keyboard/focus/accessible dialogs; exact visual capture and institutional accessibility changes remain open. Do not claim pixel-perfect, secure legal signing, real integrations or backend completion without tests. All data schema proposals remain provisional.

# Exact role/action matrix

| Role | Ordered page navigation | Create requests | Review | Resource management | Production authorization |
| --- | --- | --- | --- | --- | --- |
| Student | Dashboard, Calendar, FACI Request, Equipment Request, My Requests, Notifications, Appeal, Reports | Facility, Equipment, Service | None | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| Adviser | Dashboard, Calendar, FACI Request, Equipment Request, Approval Queue, Request History, Notifications, Reports | Facility, Equipment, Service | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| Dean | Dashboard, Calendar, FACI Requests, Approval Queue, LOI Review, Request History, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| VPAA | Dashboard, Calendar, FACI Requests, Approval Queue, LOI Review, Request History, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| VPA | Dashboard, Calendar, FACI Requests, Approval Queue, Request History, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| COMLAB | Dashboard, Facility Management, Equipment Management, FACI Requests, Equipment Requests, Schedule, Equipment Release and Return, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| ISSO | Dashboard, Facility Management, Equipment Management, FACI Requests, Equipment Requests, Schedule, Equipment Release and Return, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| Properties Personnel | Dashboard, Equipment Management, Equipment Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| GS Supervisor | Dashboard, Equipment Management, Equipment Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| ISSO Lights and Sounds Personnel | Dashboard, Equipment Management, Technical Services, Equipment Requests, Service Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| System Administrator | Dashboard, Calendar, User Management, Role Management, Department Management, Resource Overview, System Reports, Audit Logs, System Settings | None | None | Read-only all resources | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |

## Three enforcement levels

Page access: navFor menus and content branches define source intention, not authenticated routes. Component/action: canSee/canEdit/canApprove and detail conditions decide visibility and row scope. Server: entirely missing today; Laravel middleware, FormRequest authorize/controller authorize and policies must enforce all three levels on direct URL/HTTP attempts. Query scopes apply equally to files/exports/notification links/calendar data. Current Student/Adviser can create all three request types. Six nonmanager roles have Calendar; all five managers have Schedule.

Personnel designation means one active Adviser and Dean per department assigned by Admin in User Management save; enforce consistently on activation, directory lookup and mutation as DEF-006. It is not an exclusive requester role/flag. System Administrator has all-record read and account/configuration/audit functions but no approval authority. Role Management read-only, one role per account. No dynamic permissions editor, arbitrary role creation or delegation feature is implied. Account self profile cannot promote role or department.


Source `src/space-pass-model.ts:183–193`

```tsx
export function canSee(user: User, request: RecordRequest, resources: Resource[]) {
  if (user.role === 'System Administrator') return true;
  if (user.role === 'Student') return request.requesterId === user.id;
  if (['Adviser', 'Dean'].includes(user.role)) return request.requesterId === user.id
    || request.department === user.department && (request.type === 'Facility' || Boolean(request.parentId));
  if (user.role === 'VPAA') return request.type === 'Facility' && request.classification === 'Academic';
  if (user.role === 'VPA') return request.type === 'Facility' || Boolean(request.parentId);
  return request.type === 'Facility' && facilityOwner(request, resources) === user.role
    || request.items.some(item => resources.find(resource => resource.id === item.resourceId)?.owner === user.role)
    || request.type === 'Service' && user.role === 'ISSO Lights and Sounds Personnel';
}
```

Source `src/space-pass-model.ts:194–198`

```tsx
export function canApprove(user: User, request: RecordRequest, resources: Resource[]) {
  if (!canSee(user, request, resources) || !['Submitted', 'Pending Approval'].includes(request.status) || request.parentId) return false;
  const stage = currentStage(request, resources);
  return Boolean(stage?.roles.includes(user.role) && !request.approvals[approvalKey(stage!, user.role)]);
}
```

Source `src/space-pass-model.ts:199–202`

```tsx
export function canEdit(user: User, request: RecordRequest) {
  return user.id === request.requesterId && (request.status === 'Returned for Revision'
    || ['Draft', 'Submitted', 'Pending Approval'].includes(request.status) && Object.keys(request.approvals).length === 0);
}
```

Source `src/space-pass-model.ts:42–53`

```tsx
export const navFor = (role: Role): string[] => {
  if (role === 'Student') return ['Dashboard', 'Calendar', 'FACI Request', 'Equipment Request', 'My Requests', 'Notifications', 'Appeal', 'Reports'];
  if (role === 'Adviser') return ['Dashboard', 'Calendar', 'FACI Request', 'Equipment Request', 'Approval Queue', 'Request History', 'Notifications', 'Reports'];
  if (['Dean', 'VPAA'].includes(role)) return ['Dashboard', 'Calendar', 'FACI Requests', 'Approval Queue', 'LOI Review', 'Request History', 'Notifications', 'Reports'];
  if (role === 'VPA') return ['Dashboard', 'Calendar', 'FACI Requests', 'Approval Queue', 'Request History', 'Notifications', 'Reports'];
  if (role === 'System Administrator') return ['Dashboard', 'Calendar', 'User Management', 'Role Management', 'Department Management', 'Resource Overview', 'System Reports', 'Audit Logs', 'System Settings'];
  return ['Dashboard', ...(['COMLAB', 'ISSO'].includes(role) ? ['Facility Management'] : []),
    'Equipment Management', ...(role === 'ISSO Lights and Sounds Personnel' ? ['Technical Services'] : []),
    ...(['COMLAB', 'ISSO'].includes(role) ? ['FACI Requests'] : []), 'Equipment Requests',
    ...(role === 'ISSO Lights and Sounds Personnel' ? ['Service Requests'] : []),
    'Schedule', 'Equipment Release and Return', ...(!['COMLAB', 'ISSO'].includes(role) ? ['Equipment Incidents'] : []), 'Notifications', 'Reports'];
};

```

# Complete current screen inventory

| ID | Screen | Source | Roles | Structure/actions/conditions | Production disposition |
| --- | --- | --- | --- | --- | --- |
| SCR-001 | Landing Page | src/space-pass-account.tsx / PublicPages | Public | White Logo header with Login/Student Registration; 75dvh Campus hero with #163e2d/80 overlay; headline A space for every possibility.; three feature Cards. Login, registration, Get started; Explore Student demo calls onEnter. Only when publicPage=Landing Page. | Implement intended UI using real authenticated server data |
| SCR-002 | Login | src/space-pass-account.tsx / PublicPages | Public | Two-column Campus/logo aside (42%) and Welcome back form (58%); institutional email, demo password, show/hide; recovery/register buttons. submit email suffix validation then onEnter, always Student demo; password only HTML length 8. No credential lookup, no active/verified check; md aside hidden below 800px. | Implement intended UI using real authenticated server data |
| SCR-003 | Student Registration | src/space-pass-account.tsx / PublicPages | Public | Same auth layout; first/last name, eight-department select, institutional email, demo password+confirmation. submit confirms passwords then opens Email Verification; does NOT add state.users. Students-only copy; no duplicate-email check and department has no name/submission binding. | Implement intended UI using real authenticated server data |
| SCR-004 | Email Verification | src/space-pass-account.tsx / PublicPages | Public | Same auth layout; explanation, Simulate verified email, Resend verification, confirmation. setSuccess(true); resend message only; Continue to Login. No token, request, persisted verification or sent email. | Implement intended UI using real authenticated server data |
| SCR-005 | Forgot Password | src/space-pass-account.tsx / PublicPages | Public | Same auth layout; School email and recovery submit; conditional success notice. success flag; Preview Reset Password and Return to Login. Valid @dwcc.edu.ph only; no existence check or email delivery. | Implement intended UI using real authenticated server data |
| SCR-006 | Reset Password | src/space-pass-account.tsx / PublicPages | Public | Same auth layout; School email, new demo password, confirm, show/hide. Password match → success notice → Return to Login. No recovery token, account lookup or persisted password change. | Implement intended UI using real authenticated server data |
| SCR-007 | Student Dashboard | src/SpacePass.tsx / SpacePass.dashboard | Student | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-008 | Adviser Dashboard | src/SpacePass.tsx / SpacePass.dashboard | Adviser | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-009 | Dean Dashboard | src/SpacePass.tsx / SpacePass.dashboard | Dean | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Four additional LOI/department/upcoming metrics. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-010 | VPAA Dashboard | src/SpacePass.tsx / SpacePass.dashboard | VPAA | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Four additional LOI/department/upcoming metrics. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-011 | VPA Dashboard | src/SpacePass.tsx / SpacePass.dashboard | VPA | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-012 | COMLAB Dashboard | src/SpacePass.tsx / SpacePass.dashboard | COMLAB | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-013 | ISSO Dashboard | src/SpacePass.tsx / SpacePass.dashboard | ISSO | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-014 | Properties Personnel Dashboard | src/SpacePass.tsx / SpacePass.dashboard | Properties Personnel | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-015 | GS Supervisor Dashboard | src/SpacePass.tsx / SpacePass.dashboard | GS Supervisor | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-016 | ISSO Lights and Sounds Personnel Dashboard | src/SpacePass.tsx / SpacePass.dashboard | ISSO Lights and Sounds Personnel | Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Four additional technical-service metrics. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-017 | System Administrator Dashboard | src/SpacePass.tsx / SpacePass.dashboard | System Administrator | Admin has eight user/request/audit count cards and recent log table; no upcoming activity section. Open request, View all history/notifications, expand preview, Open calendar. Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch. | Implement intended UI using real authenticated server data |
| SCR-018 | COMLAB Facility Request | src/space-pass-forms.tsx / RequestForm | Student, Adviser | Notice; planned ApprovalProgress Card; COMLAB Request for Use of School Facilities; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel. update request fields; uploads; facility selection; quantity selection; review; draft; cancel. Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate. | Implement intended UI using real authenticated server data |
| SCR-019 | AVR Facility Request | src/space-pass-forms.tsx / RequestForm | Student, Adviser | Notice; planned ApprovalProgress Card; Adapted AVR Requisition Form; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel. update request fields; uploads; facility selection; quantity selection; review; draft; cancel. Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate. | Implement intended UI using real authenticated server data |
| SCR-020 | Gymnasium Facility Request | src/space-pass-forms.tsx / RequestForm | Student, Adviser | Notice; planned ApprovalProgress Card; Gymnasium Requisition Form; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel. update request fields; uploads; facility selection; quantity selection; review; draft; cancel. Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate. | Implement intended UI using real authenticated server data |
| SCR-021 | Standalone Equipment Request | src/space-pass-forms.tsx / RequestForm | Student, Adviser | Notice; planned ApprovalProgress Card; EquipmentPicker plus optional activity location; borrowing/expected-return labels; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel. update request fields; uploads; facility selection; quantity selection; review; draft; cancel. Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate. | Implement intended UI using real authenticated server data |
| SCR-022 | Technical Service Request | src/space-pass-forms.tsx / RequestForm | Student, Adviser | Notice; planned ApprovalProgress Card; Active technical-service select; no physical stock picker; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel. update request fields; uploads; facility selection; quantity selection; review; draft; cancel. Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate. | Implement intended UI using real authenticated server data |
| SCR-023 | Request Review | src/space-pass-forms.tsx / RequestForm | Student, Adviser | Notice; requestRows definition list; requested items or linked equipment summary; Submit with Electronic Signature and Back to edit. Back sets review false; submit opens SignDialog. Only review=true after validate() returns empty; sign step itself does not re-run validate. | Implement intended UI using real authenticated server data |
| SCR-024 | Linked Equipment Request Form | src/space-pass-forms.tsx / RequestForm / EquipmentPicker | Student, Adviser | Linked notice, EquipmentPicker, Save Linked Equipment Form. Editing quantities mutates parent request immediately; Save/close only closes modal. Facility only; closing does not discard item edits; no independent local transaction. | Implement intended UI using real authenticated server data |
| SCR-025 | My Requests | src/space-pass-records.tsx / RequestTable | Student | Request records Card; Own records; Facility/Equipment tabs. Search/status/activity date and queue filters; six-column paginated table. Search/filter/tab changes; View/Track or Review; eligible Edit; pagination. queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation. | Implement intended UI using real authenticated server data |
| SCR-026 | Request History | src/space-pass-records.tsx / RequestTable | Adviser, Dean, VPAA, VPA | Request records Card; Own, recorded approval-role or rejectingRole records. Search/status/activity date and queue filters; six-column paginated table. Search/filter/tab changes; View/Track or Review; eligible Edit; pagination. queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation. | Implement intended UI using real authenticated server data |
| SCR-027 | Approval Queue | src/space-pass-records.tsx / RequestTable | Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Request records Card; Only canApprove current requests; queue department/classification/facility filters. Search/status/activity date and queue filters; six-column paginated table. Search/filter/tab changes; View/Track or Review; eligible Edit; pagination. queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation. | Implement intended UI using real authenticated server data |
| SCR-028 | FACI Requests | src/space-pass-records.tsx / RequestTable | Dean, VPAA, VPA, COMLAB, ISSO | Request records Card; Facility-only records; no type tabs. Search/status/activity date and queue filters; six-column paginated table. Search/filter/tab changes; View/Track or Review; eligible Edit; pagination. queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation. | Implement intended UI using real authenticated server data |
| SCR-029 | Equipment Requests | src/space-pass-records.tsx / RequestTable | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Request records Card; Equipment and Service types, assigned ownership scope. Search/status/activity date and queue filters; six-column paginated table. Search/filter/tab changes; View/Track or Review; eligible Edit; pagination. queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation. | Implement intended UI using real authenticated server data |
| SCR-030 | LOI Review | src/space-pass-records.tsx / RequestTable | Dean, VPAA | Request records Card; Facility with LOI: Academic VPAA, Non-Academic same-department Dean. Search/status/activity date and queue filters; six-column paginated table. Search/filter/tab changes; View/Track or Review; eligible Edit; pagination. queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation. | Implement intended UI using real authenticated server data |
| SCR-031 | Facility Request Detail | src/space-pass-records.tsx / RequestDetail | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Back/status; current personnel progress; requestRows; Facility form title, LOI iframe or generated sample, optional floor plan; linked Equipment Card when linkedId. Resource availability; Tracker; optional appeal history/reason; Available actions Card. Print authorized preview; edit/cancel/appeal; reviewer approve/reject/revision/classify; appeal resolution; revoke; complete service. canSee in shell; canDownload Approved/Completed for Student/Adviser, other roles any visible; canApprove tracked parent; each action independent predicate in source. | Implement intended UI using real authenticated server data |
| SCR-032 | Equipment Request Detail | src/space-pass-records.tsx / RequestDetail | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Back/status; current personnel progress; requestRows; Standalone/Linked Equipment title; linked parent reference; items availability; parent tracker if child. Resource availability; Tracker; optional appeal history/reason; Available actions Card. Print authorized preview; edit/cancel/appeal; reviewer approve/reject/revision/classify; appeal resolution; revoke; complete service. canSee in shell; canDownload Approved/Completed for Student/Adviser, other roles any visible; canApprove tracked parent; each action independent predicate in source. | Implement intended UI using real authenticated server data |
| SCR-033 | Service Request Detail | src/space-pass-records.tsx / RequestDetail | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Back/status; current personnel progress; requestRows; Technical Service title; no stock equipment rows; service availability empty copy. Resource availability; Tracker; optional appeal history/reason; Available actions Card. Print authorized preview; edit/cancel/appeal; reviewer approve/reject/revision/classify; appeal resolution; revoke; complete service. canSee in shell; canDownload Approved/Completed for Student/Adviser, other roles any visible; canApprove tracked parent; each action independent predicate in source. | Implement intended UI using real authenticated server data |
| SCR-034 | Facility Calendar | src/SpacePass.tsx; src/App.tsx / SpacePass.calendar / CalendarView | Student, Adviser, Dean, VPAA, VPA, System Administrator | Calendar Card/status filter/legend/unavailable resource list; All facilities; unrelated activity details redacted. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel. Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request. Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell. | Implement intended UI using real authenticated server data |
| SCR-035 | Manager Facility Schedule | src/SpacePass.tsx; src/App.tsx / SpacePass.calendar / CalendarView | COMLAB, ISSO | Calendar Card/status filter/legend/unavailable resource list; Owned facilities; priority/unavailable action. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel. Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request. Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell. | Implement intended UI using real authenticated server data |
| SCR-036 | Manager Equipment Schedule | src/SpacePass.tsx; src/App.tsx / SpacePass.calendar / CalendarView | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Calendar Card/status filter/legend/unavailable resource list; Owned equipment assignments; no stock consumed by service. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel. Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request. Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell. | Implement intended UI using real authenticated server data |
| SCR-037 | Technical Service Schedule | src/SpacePass.tsx; src/App.tsx / SpacePass.calendar / CalendarView | ISSO Lights and Sounds Personnel | Calendar Card/status filter/legend/unavailable resource list; Owned technical-service schedule. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel. Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request. Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell. | Implement intended UI using real authenticated server data |
| SCR-038 | Monthly Calendar View | src/App.tsx / CalendarView / ScheduleTimeline | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | 42 cells, Monday first, 770px minimum canvas, two event snippets/day and +more; day opens Daily. move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles. Monthly tab gated allowMonthly; event detail only activeRequest. | Implement intended UI using real authenticated server data |
| SCR-039 | Weekly Calendar View | src/App.tsx / CalendarView / ScheduleTimeline | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Default; 7 columns, minimum 1050px plus 64px hour labels, 84px/hour; overlap lanes. move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles. Monthly tab gated allowMonthly; event detail only activeRequest. | Implement intended UI using real authenticated server data |
| SCR-040 | Daily Calendar View | src/App.tsx / CalendarView / ScheduleTimeline | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | 1 column minimum420px, hourly timeline; Today scrolls toward local time. move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles. Monthly tab gated allowMonthly; event detail only activeRequest. | Implement intended UI using real authenticated server data |
| SCR-041 | Calendar Event Detail | src/App.tsx / CalendarView / ScheduleTimeline | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Inline selected-request section below grid: title/venue/status/date+time/purpose and × close. move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles. Monthly tab gated allowMonthly; event detail only activeRequest. | Implement intended UI using real authenticated server data |
| SCR-042 | Priority or Unavailable Period | src/SpacePass.tsx / SpacePass | COMLAB, ISSO | Notice; type, institutional activity, assigned facility, start/end, reason/reference; Record Schedule Period. Submit creates Approved Facility scheduleKind record, no actual approvals; closes on success. end>start and conflict must be false; does not override; select only owned active available facilities, but handler does not independently revalidate selection. | Implement intended UI using real authenticated server data |
| SCR-043 | Facility Management | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO | Card/action; resource search; Facility/capacity/owner/status/actions table. View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation. readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels. | Implement intended UI using real authenticated server data |
| SCR-044 | Equipment Management | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Card/action; resource search; Resource/owner,type,total,available,reserved,borrowed,unavailable,status,actions table. View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation. readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels. | Implement intended UI using real authenticated server data |
| SCR-045 | Technical Services | src/space-pass-management.tsx / ResourceManagement | ISSO Lights and Sounds Personnel | Card/action; resource search; Resource/owner,type,total,available,reserved,borrowed,unavailable,status,actions table. View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation. readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels. | Implement intended UI using real authenticated server data |
| SCR-046 | Resource Overview | src/space-pass-management.tsx / ResourceManagement | System Administrator | Card/action; resource search; Resource/owner,type,total,available,reserved,borrowed,unavailable,status,actions table. View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation. readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels. | Implement intended UI using real authenticated server data |
| SCR-047 | Add or Edit Facility | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Name, readonly owner, numeric capacity min1, description. Save/view close/remove confirm. editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message. | Implement intended UI using real authenticated server data |
| SCR-048 | Add or Edit Equipment | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Name, readonly owner, total min0, unavailable min0/max total, description; stock consistency check. Save/view close/remove confirm. editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message. | Implement intended UI using real authenticated server data |
| SCR-049 | Add or Edit Service | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Name, readonly owner, assigned personnel stored in category, description. Save/view close/remove confirm. editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message. | Implement intended UI using real authenticated server data |
| SCR-050 | Resource Detail | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Owner/type/description/availability definition list; scheduled assignments table. Save/view close/remove confirm. editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message. | Implement intended UI using real authenticated server data |
| SCR-051 | Remove Equipment Confirmation | src/space-pass-management.tsx / ResourceManagement | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | ReasonDialog requires explanation; removes only resource with no historical items or borrowed/reserved counts. Reason is not passed through onRemove. Save/view close/remove confirm. editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message. | Implement intended UI using real authenticated server data |
| SCR-052 | Release Equipment | src/space-pass-management.tsx / ReleaseReturn | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Four quantity summary cards; tabs; table request/requester,equipment,approved,released,returned,lost,remaining,expected return,action. Release or Return/Inspect opens quantity/condition/remarks dialog. Canonical parent-only items owned by role; Release Approved and released<quantity; others outstanding; Overdue end<localNow. | Implement intended UI using real authenticated server data |
| SCR-053 | Return & Inspection | src/space-pass-management.tsx / ReleaseReturn | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Four quantity summary cards; tabs; table request/requester,equipment,approved,released,returned,lost,remaining,expected return,action. Release or Return/Inspect opens quantity/condition/remarks dialog. Canonical parent-only items owned by role; Release Approved and released<quantity; others outstanding; Overdue end<localNow. | Implement intended UI using real authenticated server data |
| SCR-054 | Overdue Records | src/space-pass-management.tsx / ReleaseReturn | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Four quantity summary cards; tabs; table request/requester,equipment,approved,released,returned,lost,remaining,expected return,action. Release or Return/Inspect opens quantity/condition/remarks dialog. Canonical parent-only items owned by role; Release Approved and released<quantity; others outstanding; Overdue end<localNow. | Implement intended UI using real authenticated server data |
| SCR-055 | Release or Return Inspection Dialog | src/space-pass-management.tsx / ReleaseReturn | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Personnel/time notice; Quantity min1; Good condition or Good/Damaged/Lost on return; required remarks; Confirm. Re-read latest item, enforce remaining; update items; optional incident and unavailable adjustment. Approved required on release; return max outstanding; complete only fully released AND fully returned standalone equipment. | Implement intended UI using real authenticated server data |
| SCR-056 | Equipment Incidents | src/SpacePass.tsx / SpacePass | Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Accountability Card; request,requester,equipment,incident,quantity,date,details/personnel table; no financial fields. Read/paginate only. Navigation excludes COMLAB/ISSO; overdue calculation here does not subtract lost unlike ReleaseReturn. | Implement intended UI using real authenticated server data |
| SCR-057 | User Management | src/space-pass-management.tsx / AdminPage | System Administrator | Create Personnel Account action; search; User ID/name,email,role,department/status/created/actions table. Create/edit role assignment; Activate/Deactivate; Reset Password message only. Student not creatable from personnel modal unless editing preexisting Student. | Implement intended UI using real authenticated server data |
| SCR-058 | Personnel Account Details | src/space-pass-management.tsx / AdminPage | System Administrator | Required full name, institutional email pattern, one role select, department/office select; no password; errors/notice; save. Exact email duplicate and active Adviser/Dean uniqueness checks; replace-or-append user on save. No designation flag; role changes do not automatically adjust department; duplicates checked only form path. | Implement intended UI using real authenticated server data |
| SCR-059 | Role Management | src/space-pass-management.tsx / AdminPage | System Administrator | Official roles & permissions table: Role, Permission summary;11 rows. Paginate directories/logs; System Settings saves named fields locally. Admin shell gate; Role and Department not CRUD screens. | Implement intended UI using real authenticated server data |
| SCR-060 | Department Management | src/space-pass-management.tsx / AdminPage | System Administrator | Department directory; Department \| Account \| Designated Adviser \| Designated Dean;8 rows; footnote about User Management assignments. Paginate directories/logs; System Settings saves named fields locally. Admin shell gate; Role and Department not CRUD screens. | Implement intended UI using real authenticated server data |
| SCR-061 | Audit Logs | src/space-pass-management.tsx / AdminPage | System Administrator | User \| Role \| Action \| Affected Record \| Date & Time \| Details; latest logs prepended. Paginate directories/logs; System Settings saves named fields locally. Admin shell gate; Role and Department not CRUD screens. | Implement intended UI using real authenticated server data |
| SCR-062 | System Settings | src/space-pass-management.tsx / AdminPage | System Administrator | Institutional name/domain; in-system preference; Firebase preference; disconnected Google/Firebase fields; readonly account security/private credential copy; save preview. Paginate directories/logs; System Settings saves named fields locally. Admin shell gate; Role and Department not CRUD screens. | Implement intended UI using real authenticated server data |
| SCR-063 | Student Reports | src/space-pass-records.tsx / Reports | Student | Report-type tabs; search/status/department/date range/start-time range/resource filters; CSV/PDF/chart toggle/clear; four counts; status SVG+monthly bars; detail table; optional owner accountability/utilization or approval summary. Filters derive same filtered rows for all counts/exports; chart toggle; clear; print popup failure notice. Technical Service Reports only LS; manager extra summary; nonStudent utilization/approval history; no sorting. | Implement intended UI using real authenticated server data |
| SCR-064 | Personnel Reports | src/space-pass-records.tsx / Reports | Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Report-type tabs; search/status/department/date range/start-time range/resource filters; CSV/PDF/chart toggle/clear; four counts; status SVG+monthly bars; detail table; optional owner accountability/utilization or approval summary. Filters derive same filtered rows for all counts/exports; chart toggle; clear; print popup failure notice. Technical Service Reports only LS; manager extra summary; nonStudent utilization/approval history; no sorting. | Implement intended UI using real authenticated server data |
| SCR-065 | System Reports | src/space-pass-records.tsx / Reports | System Administrator | Report-type tabs; search/status/department/date range/start-time range/resource filters; CSV/PDF/chart toggle/clear; four counts; status SVG+monthly bars; detail table; optional owner accountability/utilization or approval summary. Filters derive same filtered rows for all counts/exports; chart toggle; clear; print popup failure notice. Technical Service Reports only LS; manager extra summary; nonStudent utilization/approval history; no sorting. | Implement intended UI using real authenticated server data |
| SCR-066 | Notifications | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Header action Mark All as Read; articles with unread background/title/time/text; individual Mark as Read/View Request. markRead(id/all) local mutation/log; request link opens authorized details. Only matching role,optional userId and scoped request; empty copy. | Implement intended UI using real authenticated server data |
| SCR-067 | Notification Dropdown | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Right-aligned 340px/85vw white popup, three notification buttons, history action or caught-up empty state. Bell toggle; click marks read then navigate history and optional detail. notificationPanel only; no outside click/escape handler in source. | Implement intended UI using real authenticated server data |
| SCR-068 | Appeals | src/SpacePass.tsx / SpacePass | Student | Request,rejection reason,rejecting personnel,appeal status/resolution,actions table. View History; Appeal if Rejected; ReasonDialog. Own Rejected/Appeal Pending/Returned for Revision; does not itself unlock editing. | Implement intended UI using real authenticated server data |
| SCR-069 | Technical Service Requests | src/SpacePass.tsx / SpacePass | ISSO Lights and Sounds Personnel | Request,activity/location,schedule,service,status,View/Review table. View detail, approve simulation, complete approved service. Scoped type===Service; independent from equipment stock. | Implement intended UI using real authenticated server data |
| SCR-070 | Profile Settings | src/space-pass-account.tsx / AccountSettings | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Readonly institutional email/role/department; editable full name; Firebase checkbox; save and notice. onUser name + onSettings push-userid. All roles; key resets by page/user. | Implement intended UI using real authenticated server data |
| SCR-071 | Signature Settings | src/space-pass-account.tsx / AccountSettings | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | SignaturePreview; PNG/JPEG upload/replace <=250KiB; no drawing. FileReader dataURL; onSignature; read/type/size failure. All roles may manage their own signature image. Production must validate upload and retain historical signed-version evidence; no impersonation or delegation control exists. | Implement intended UI using real authenticated server data |
| SCR-072 | Change Password | src/space-pass-account.tsx / AccountSettings | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Current demo password min4, new/confirm min8; show toggle; notice/error; Update password. Compare new/confirm, success reset form only. No password verification or persistence. | Implement intended UI using real authenticated server data |
| SCR-073 | Profile Dropdown | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Native details/summary role pill; username,Profile Settings,Signature Settings,Change Password,Logout. Native toggle; page action closes details then navigate; Logout publicPage Landing Page. Logout does not revoke session or clear localStorage; no real session exists. | Implement intended UI using real authenticated server data |
| SCR-074 | Submit or Approve Signature Confirmation | src/space-pass-ui.tsx / SignDialog | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | Notice; included-document list; printed name/role; SignaturePreview; optional remarks; demo password min4/show; required consent; Confirm and Sign/Cancel. onConfirm remarks only; HTML required validates consent/password; no password verification. Current source signature confirmation is simulated. Production preserves documents, printed name/role, remarks, password confirmation, explicit consent and separate action authorization; institutional evidence policy remains open. | Implement intended UI using real authenticated server data |
| SCR-075 | Action Reason Confirmation | src/space-pass-ui.tsx / ReasonDialog | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Dynamic title, required reason textarea min8, Confirm/Cancel. Reason forwarded to confirmReason; remove path discards reason. Reject/revision/current stage; classification Adviser; cancellation owner; appeals/revocation conditional; exact gates in RequestDetail/confirmReason. | Implement intended UI using real authenticated server data |
| SCR-076 | Empty Data State | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | records=[]; request tables empty, summaries zero; resources/users/notifications are NOT emptied. State selector/dismiss notice; retry by choosing Normal Data. demoState===Empty Data | Testing-only fixture state; no production control |
| SCR-077 | Loading Preview State | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Card Loading preview with 20px motion-safe spinner; manually switch Normal Data; no actual fetch. State selector/dismiss notice; retry by choosing Normal Data. demoState===Loading | Testing-only fixture state; no production control |
| SCR-078 | Validation Error Preview | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Error Notice then normal content; does not itself disable inputs or force validation. State selector/dismiss notice; retry by choosing Normal Data. demoState===Validation Error | Testing-only fixture state; no production control |
| SCR-079 | Failed Submission Preview | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Form remains; saveRequest returns with simulation notice; no persistence; draft also prevented. State selector/dismiss notice; retry by choosing Normal Data. demoState===Failed Submission | Testing-only fixture state; no production control |
| SCR-080 | Unauthorized Action Preview | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Only error Notice instead of page content; real request permission checks separately. State selector/dismiss notice; retry by choosing Normal Data. demoState===Unauthorized Action | Testing-only fixture state; no production control |
| SCR-081 | Storage Failure Notice | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Device storage full/unavailable; session-only warning. State selector/dismiss notice; retry by choosing Normal Data. storageError | Implement intended UI using real authenticated server data |
| SCR-082 | Request Missing or Unauthorized | src/SpacePass.tsx / SpacePass | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | Unauthorized selected request Notice when openId exists but not authorized found. State selector/dismiss notice; retry by choosing Normal Data. openId && !selectedRequest | Implement intended UI using real authenticated server data |
| SCR-083 | Legacy Login | src/App.tsx / App | Legacy requester | Welcome back; Remember Me; demo login; Google sign-in placeholder. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-084 | Legacy Create Account | src/App.tsx / App | Legacy requester | Names/email/password/confirm; no real account creation. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-085 | Legacy Dashboard | src/App.tsx / App | Legacy requester | Hardcoded next activity/date and Approved=01; Active requests=requests.length+1; manual preparation links. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-086 | Legacy Facility Request | src/App.tsx / App | Legacy requester | activity,venue,date/endDate,time,contact,participants1–500,purpose; old four venues. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-087 | Legacy Equipment Request | src/App.tsx / EquipmentRequestForm | Legacy requester | Six-item sample limits; location/contact; dates/times; return-condition checkbox. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-088 | Legacy Personal Requests | src/App.tsx / App / RequestDetails | Legacy requester | Facility/Equipment tabs, old status filter, View/Edit inline detail; no stage editing lock. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-089 | Legacy Reports | src/App.tsx / RequestSummaryList | Legacy requester | 11 columns, date/time/search/status filters, CSV and browser-print exports; no pagination. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-090 | Legacy Resources | src/App.tsx / App | Legacy requester | Native disclosure sections with repeated office/document guidance. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-091 | Legacy Reservation Guide | src/App.tsx / App | Legacy requester | Four-step manual document submission guide. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |
| SCR-092 | Legacy Request Detail and Edit | src/App.tsx / RequestDetails | Legacy requester | Inline detail/edit with heading focus restoration, old field set and sample quantities. Handlers retained in App.tsx, see exhaustive interaction evidence. Do not port as additional scope or substitute for active screens. | Reference only; unmounted legacy |

# Reusable components and exact visual tokens

| ID | Component | Source | Typed props/defaults | Blade candidate |
| --- | --- | --- | --- | --- |
| CMP-001 | Icon | src/App.tsx:26–41 | { name, className = '' }: { name: string; className?: string } | resources/views/components/icon.blade.php |
| CMP-002 | Logo | src/App.tsx:42–44 | { light = false }: { light?: boolean } | resources/views/components/logo.blade.php |
| CMP-003 | Campus | src/App.tsx:45–48 | { className = '' }: { className?: string } | resources/views/components/campus.blade.php |
| CMP-004 | Field | src/App.tsx:51–53 | { label, children }: { label: string; children: ReactNode } | resources/views/components/field.blade.php |
| CMP-005 | RequestDates | src/App.tsx:54–69 | { equipment = false }: { equipment?: boolean } | resources/views/components/requestdates.blade.php |
| CMP-006 | RequestSchedule | src/App.tsx:75–82 | { request }: { request: Request } | resources/views/components/requestschedule.blade.php |
| CMP-007 | ScheduleTimeline | src/App.tsx:89–169 | { days, requests, onSelect, todayNavigation, resourceNames = venues }: {<br>  days: Date[]; requests: Request[]; onSelect: (request: Request) => void;<br>  todayNavigation: number; resourceNames?: string[];<br>} | resources/views/components/scheduletimeline.blade.php |
| CMP-008 | CalendarView | src/App.tsx:170–292 | { requests, onCreate, facilityNames, allowMonthly = false, resourceLabel = 'Facilities', showCreate = true }: {<br>  requests: Request[]; onCreate: () => void; facilityNames?: string[]; allowMonthly?: boolean; resourceLabel?: string; showCreate?: boolean;<br>} | resources/views/components/calendarview.blade.php |
| CMP-009 | PersonalRequestTabs | src/App.tsx:293–316 | { requests, selected, onChange }: {<br>  requests: Request[];<br>  selected: 'Facility' \| 'Equipment';<br>  onChange: (type: 'Facility' \| 'Equipment') => void;<br>} | resources/views/components/personalrequesttabs.blade.php |
| CMP-010 | RequestSummaryList | src/App.tsx:317–476 | { requests }: { requests: Request[] } | resources/views/components/requestsummarylist.blade.php |
| CMP-011 | RequestDetails | src/App.tsx:477–550 | { request, editing, onEdit, onClose, onSave }: {<br>  request: Request; editing: boolean; onEdit: () => void;<br>  onClose: () => void; onSave: (request: Request) => void;<br>} | resources/views/components/requestdetails.blade.php |
| CMP-012 | EquipmentRequestForm | src/App.tsx:551–624 | { onSave }: { onSave: (request: Request) => void } | resources/views/components/equipmentrequestform.blade.php |
| CMP-013 | App | src/App.tsx:625–797 |  | resources/views/components/app.blade.php |
| CMP-014 | SpacePass | src/SpacePass.tsx:24–306 |  | resources/views/components/spacepass.blade.php |
| CMP-015 | PublicPages | src/space-pass-account.tsx:6–49 | { page, onPage, onEnter }: { page: string; onPage: (page: string) => void; onEnter: () => void } | resources/views/components/publicpages.blade.php |
| CMP-016 | AccountSettings | src/space-pass-account.tsx:50–87 | { page, user, state, onUser, onSignature, onSettings }: {<br>  page: string; user: User; state: DemoState; onUser: (user: User) => void;<br>  onSignature: (signature: string) => void; onSettings: (values: Record<string, string>) => void;<br>} | resources/views/components/accountsettings.blade.php |
| CMP-017 | EquipmentPicker | src/space-pass-forms.tsx:5–27 | { state, start, end, items, onChange }: {<br>  state: DemoState; start: string; end: string; items: Item[]; onChange: (items: Item[]) => void;<br>} | resources/views/components/equipmentpicker.blade.php |
| CMP-018 | RequestForm | src/space-pass-forms.tsx:28–125 | { type, state, user, existing, onSave, onCancel }: {<br>  type: 'Facility' \| 'Equipment' \| 'Service'; state: DemoState; user: User; existing?: RecordRequest;<br>  onSave: (request: RecordRequest) => void; onCancel: () => void;<br>} | resources/views/components/requestform.blade.php |
| CMP-019 | ResourceManagement | src/space-pass-management.tsx:5–51 | { state, user, kind, onSave, onRemove, readonly = false }: {<br>  state: DemoState; user: User; kind: Resource['kind'] \| 'All';<br>  onSave: (resource: Resource) => void; onRemove: (id: string) => void; readonly?: boolean;<br>} | resources/views/components/resourcemanagement.blade.php |
| CMP-020 | ReleaseReturn | src/space-pass-management.tsx:52–89 | { state, user, records, onUpdate, onIncident }: {<br>  state: DemoState; user: User; records: RecordRequest[]; onUpdate: (request: RecordRequest, detail: string) => void; onIncident: (incident: Incident) => void;<br>} | resources/views/components/releasereturn.blade.php |
| CMP-021 | AdminPage | src/space-pass-management.tsx:90–133 | { page, state, onUsers, onSettings }: {<br>  page: string; state: DemoState; onUsers: (users: User[], action: string) => void; onSettings: (values: Record<string, string>) => void;<br>} | resources/views/components/adminpage.blade.php |
| CMP-022 | RequestTable | src/space-pass-records.tsx:5–41 | { records, state, user, onOpen, onEdit, queue = false, equipmentOnly = false, facilityOnly = false }: {<br>  records: RecordRequest[]; state: DemoState; user: User; onOpen: (id: string) => void; onEdit: (request: RecordRequest) => void;<br>  queue?: boolean; equipmentOnly?: boolean; facilityOnly?: boolean;<br>} | resources/views/components/requesttable.blade.php |
| CMP-023 | RequestDetail | src/space-pass-records.tsx:42–104 | { request, state, user, onAction, onBack }: {<br>  request: RecordRequest; state: DemoState; user: User;<br>  onAction: (action: string, request: RecordRequest) => void; onBack: () => void;<br>} | resources/views/components/requestdetail.blade.php |
| CMP-024 | Reports | src/space-pass-records.tsx:105–164 | { records, state, user }: { records: RecordRequest[]; state: DemoState; user: User } | resources/views/components/reports.blade.php |
| CMP-025 | Card | src/space-pass-ui.tsx:8–12 | { title, description, children, action }: { title?: string; description?: string; children: ReactNode; action?: ReactNode } | resources/views/components/card.blade.php |
| CMP-026 | Field | src/space-pass-ui.tsx:13–15 | { label, children, hint }: { label: string; children: ReactNode; hint?: string } | resources/views/components/field.blade.php |
| CMP-027 | Badge | src/space-pass-ui.tsx:16–21 | { value }: { value: string } | resources/views/components/badge.blade.php |
| CMP-028 | Notice | src/space-pass-ui.tsx:22–24 | { children, error = false }: { children: ReactNode; error?: boolean } | resources/views/components/notice.blade.php |
| CMP-029 | Tabs | src/space-pass-ui.tsx:25–36 | { values, value, onChange, label }: { values: string[]; value: string; onChange: (value: string) => void; label: string } | resources/views/components/tabs.blade.php |
| CMP-030 | Modal | src/space-pass-ui.tsx:37–62 | { title, children, onClose }: { title: string; children: ReactNode; onClose: () => void } | resources/views/components/modal.blade.php |
| CMP-031 | SignaturePreview | src/space-pass-ui.tsx:63–69 | { src, name }: { src?: string; name: string } | resources/views/components/signaturepreview.blade.php |
| CMP-032 | SignDialog | src/space-pass-ui.tsx:70–86 | { user, signature, documents, action, onCancel, onConfirm }: {<br>  user: User; signature?: string; documents: string[]; action: string; onCancel: () => void; onConfirm: (remarks: string) => void;<br>} | resources/views/components/signdialog.blade.php |
| CMP-033 | ReasonDialog | src/space-pass-ui.tsx:87–92 | { title, label = 'Reason / remarks', onCancel, onConfirm }: { title: string; label?: string; onCancel: () => void; onConfirm: (reason: string) => void } | resources/views/components/reasondialog.blade.php |
| CMP-034 | ApprovalProgress | src/space-pass-ui.tsx:93–118 | { request, resources, users = [], compact = false }: {<br>  request: RecordRequest; resources: Resource[]; users?: User[]; compact?: boolean;<br>} | resources/views/components/approvalprogress.blade.php |
| CMP-035 | Tracker | src/space-pass-ui.tsx:119–135 | { request, resources, users = [], showSummary = true }: { request: RecordRequest; resources: Resource[]; users?: User[]; showSummary?: boolean } | resources/views/components/tracker.blade.php |
| CMP-036 | DataTable | src/space-pass-ui.tsx:136–148 | { columns, rows, empty = 'No matching records.', pageSize = 6 }: { columns: string[]; rows: ReactNode[][]; empty?: string; pageSize?: number } | resources/views/components/datatable.blade.php |
| CMP-037 | SummaryCards | src/space-pass-ui.tsx:149–151 | { items }: { items: [string, number][] } | resources/views/components/summarycards.blade.php |

```json
{
  "classification": "VERIFIED source literals and installed Tailwind theme; not browser-computed pixel verification",
  "sources": [
    "src/index.css",
    "src/space-pass-ui.tsx",
    "src/SpacePass.tsx",
    "src/App.tsx",
    "node_modules/tailwindcss/theme.css"
  ],
  "semanticColors": {
    "primary": "#285e45",
    "primary-hover": "#1b4933",
    "focus": "#59866c",
    "text-primary": "#254633",
    "page": "#f7f9f3",
    "sidebar": "#dce6d7",
    "surface": "#ffffff",
    "card-border": "#e0e7db",
    "field-border": "#acbfae",
    "secondary-border": "#afc3b0",
    "table-head": "#edf3e7",
    "table-head-text": "#3e5b47",
    "table-border": "#dde5d7",
    "table-row-border": "#e3e9dd",
    "table-alternate": "#fbfcf8",
    "upcoming": "#fcfdf9",
    "upcoming-border": "#d4ded0",
    "upcoming-accent": "#8da591",
    "chart": "#6b9474",
    "success-bg": "#dcebd7",
    "progress-track": "#e0e9d9",
    "notice-bg": "#eef4e8",
    "notice-text": "#355343"
  },
  "tailwindUsedColors": {
    "--color-amber-100": "oklch(96.2% 0.059 95.617)",
    "--color-amber-50": "oklch(98.7% 0.022 95.277)",
    "--color-amber-700": "oklch(55.5% 0.163 48.998)",
    "--color-amber-800": "oklch(47.3% 0.137 46.201)",
    "--color-amber-900": "oklch(41.4% 0.112 45.904)",
    "--color-blue-600": "oklch(54.6% 0.245 262.881)",
    "--color-purple-100": "oklch(94.6% 0.033 307.174)",
    "--color-purple-800": "oklch(43.8% 0.218 303.724)",
    "--color-red-100": "oklch(93.6% 0.032 17.717)",
    "--color-red-200": "oklch(88.5% 0.062 18.334)",
    "--color-red-50": "oklch(97.1% 0.013 17.38)",
    "--color-red-700": "oklch(50.5% 0.213 27.518)",
    "--color-red-800": "oklch(44.4% 0.177 26.899)",
    "--color-slate-100": "oklch(96.8% 0.007 247.896)",
    "--color-slate-200": "oklch(92.9% 0.013 255.508)",
    "--color-slate-600": "oklch(44.6% 0.043 257.281)",
    "--color-slate-700": "oklch(37.2% 0.044 257.287)"
  },
  "typography": {
    "fontFamily": "'Inter', sans-serif",
    "fontImport": "https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap",
    "rootPixelAssumption": "16px default UA root; rem is authoritative",
    "sizes": {
      "--text-xs": "0.75rem",
      "--text-xs--line-height": "calc(1 / 0.75)",
      "--text-sm": "0.875rem",
      "--text-sm--line-height": "calc(1.25 / 0.875)",
      "--text-base": "1rem",
      "--text-base--line-height": "calc(1.5 / 1)",
      "--text-lg": "1.125rem",
      "--text-lg--line-height": "calc(1.75 / 1.125)",
      "--text-xl": "1.25rem",
      "--text-xl--line-height": "calc(1.75 / 1.25)",
      "--text-2xl": "1.5rem",
      "--text-2xl--line-height": "calc(2 / 1.5)",
      "--text-3xl": "1.875rem",
      "--text-3xl--line-height": "calc(2.25 / 1.875)",
      "--text-4xl": "2.25rem",
      "--text-4xl--line-height": "calc(2.5 / 2.25)",
      "--text-5xl": "3rem",
      "--text-5xl--line-height": "1",
      "--text-6xl": "3.75rem",
      "--text-6xl--line-height": "1",
      "--text-7xl": "4.5rem",
      "--text-7xl--line-height": "1",
      "--text-8xl": "6rem",
      "--text-8xl--line-height": "1",
      "--text-9xl": "8rem",
      "--text-9xl--line-height": "1",
      "--font-weight-thin": "100",
      "--font-weight-extralight": "200",
      "--font-weight-light": "300",
      "--font-weight-normal": "400",
      "--font-weight-medium": "500",
      "--font-weight-semibold": "600",
      "--font-weight-bold": "700",
      "--font-weight-extrabold": "800",
      "--font-weight-black": "900",
      "--tracking-tighter": "-0.05em",
      "--tracking-tight": "-0.025em",
      "--tracking-normal": "0em",
      "--tracking-wide": "0.025em",
      "--tracking-wider": "0.05em",
      "--tracking-widest": "0.1em",
      "--leading-tight": "1.25",
      "--leading-snug": "1.375",
      "--leading-normal": "1.5",
      "--leading-relaxed": "1.625",
      "--leading-loose": "2",
      "--text-shadow-2xs": "0px 1px 0px rgb(0 0 0 / 0.15)",
      "--text-shadow-xs": "0px 1px 1px rgb(0 0 0 / 0.2)",
      "--text-shadow-sm": "0px 1px 0px rgb(0 0 0 / 0.075), 0px 1px 1px rgb(0 0 0 / 0.075), 0px 2px 2px rgb(0 0 0 / 0.075)",
      "--text-shadow-md": "0px 1px 1px rgb(0 0 0 / 0.1), 0px 1px 2px rgb(0 0 0 / 0.1), 0px 2px 4px rgb(0 0 0 / 0.1)",
      "--text-shadow-lg": "0px 1px 2px rgb(0 0 0 / 0.1), 0px 3px 2px rgb(0 0 0 / 0.1), 0px 4px 8px rgb(0 0 0 / 0.1)"
    }
  },
  "dimensions": {
    "spacing": "0.25rem",
    "sidebar": "16rem",
    "headerMinHeight": "5rem",
    "mainMaxWidth": "1450px",
    "modalMaxWidth": "48rem",
    "modalMaxHeight": "90dvh",
    "modalPadding": "1.5rem",
    "cardRadius": "22px",
    "upcomingRadius": "26px",
    "fieldRadius": "0.5rem",
    "tableMinWidth": "700px",
    "targetMinHeight": "2.75rem"
  },
  "breakpoints": {
    "sm": "40rem",
    "md": "50rem",
    "lg": "64rem",
    "xl": "80rem",
    "2xl": "96rem"
  },
  "themeGeometry": {
    "--container-3xs": "16rem",
    "--container-2xs": "18rem",
    "--container-xs": "20rem",
    "--container-sm": "24rem",
    "--container-md": "28rem",
    "--container-lg": "32rem",
    "--container-xl": "36rem",
    "--container-2xl": "42rem",
    "--container-3xl": "48rem",
    "--container-4xl": "56rem",
    "--container-5xl": "64rem",
    "--container-6xl": "72rem",
    "--container-7xl": "80rem",
    "--radius-xs": "0.125rem",
    "--radius-sm": "0.25rem",
    "--radius-md": "0.375rem",
    "--radius-lg": "0.5rem",
    "--radius-xl": "0.75rem",
    "--radius-2xl": "1rem",
    "--radius-3xl": "1.5rem",
    "--radius-4xl": "2rem",
    "--shadow-2xs": "0 1px rgb(0 0 0 / 0.05)",
    "--shadow-xs": "0 1px 2px 0 rgb(0 0 0 / 0.05)",
    "--shadow-sm": "0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)",
    "--shadow-md": "0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)",
    "--shadow-lg": "0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)",
    "--shadow-xl": "0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)",
    "--shadow-2xl": "0 25px 50px -12px rgb(0 0 0 / 0.25)",
    "--ease-in": "cubic-bezier(0.4, 0, 1, 1)",
    "--ease-out": "cubic-bezier(0, 0, 0.2, 1)",
    "--ease-in-out": "cubic-bezier(0.4, 0, 0.2, 1)",
    "--animate-spin": "spin 1s linear infinite",
    "--default-transition-duration": "150ms",
    "--default-transition-timing-function": "cubic-bezier(0.4, 0, 0.2, 1)",
    "--shadow-inner": "inset 0 2px 4px 0 rgb(0 0 0 / 0.05)"
  },
  "unresolved": [
    "Actual computed font load/UA placeholder color",
    "Native control platform appearance",
    "Unspecified table row height is content-dependent",
    "No collapsed desktop narrow-sidebar state",
    "Screenshots and pixel-diff verification unavailable"
  ]
}
```

# Business rules and tests

| ID | Requirement | Source | Backend enforcement | Test |
| --- | --- | --- | --- | --- |
| BR-001 | Support all eight departments, all 11 roles and five inventory-owning offices represented by the mounted application, including facilities, equipment, technical services, administration and reporting. | src/space-pass-model.ts:1–10,39–65 | Authorize role/page/record operations using current source permissions; no department-wide reduction of scope. | TC-001 |
| BR-002 | Student and Adviser are the requesters array. Both may create Facility, Equipment and Service requests; no exclusive requester assignment exists or is required. Adviser/Dean departmental personnel assignments are a separate administration feature. | src/space-pass-model.ts:14,40; src/SpacePass.tsx:96–118 | Authenticate an active Student or Adviser for every request create/draft/edit/resubmit path, then enforce ownership/editability and resource rules. | TC-002 |
| BR-003 | Nonmanager roles have Calendar; managers use Schedule. Calendar browsing does not itself grant submission. Ordinary create actions are limited to Student/Adviser, while COMLAB/ISSO have separate office scheduling actions. | src/SpacePass.tsx:193,226–228,278 | Separate viewAvailability/createRequest/manageSchedule policies matching source; enforce on GET and mutation routes. | TC-003 |
| BR-004 | Student and Adviser may request equipment and technical services across the current eight-department scope. Active prototype login/registration is simulated, so real authenticated requester identity must replace demo entry. | src/space-pass-model.ts:40; src/SpacePass.tsx:96–98; src/space-pass-account.tsx:6–48 | Use Laravel auth and active-account policies; derive requester/department from the server, validate owned equipment and service availability. | TC-004 |
| BR-005 | Preserve submission and stage-approval confirmations, printed name/role, per-action password confirmation, explicit consent, applicable document list, signature preview and approval history. Current passwords are not verified and signatures are demo images/strings, not secure legal electronic signatures. | src/SpacePass.tsx:128–165; src/space-pass-ui.tsx:63–94 | Implement authenticated electronic decisions, real password reauthentication, CSRF, server stage/record checks, version-bound immutable signature/consent evidence and atomic approval/history writes; institutional acceptance remains ISS-003. | TC-005 |
| BR-006 | Academic ISSO: VPAA→Adviser OR Dean→other item owners if any→ISSO→VPA. Non-Academic ISSO: Dean→other owners→ISSO→VPA. Academic COMLAB: VPAA→Adviser→Dean→other owners→COMLAB→VPA. Non-Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Standalone equipment: independent unique owner reviews. Service: Lights and Sounds role. Admin is not an approving authority. | src/space-pass-model.ts:113–128,194–198 | Translate workflow/stageComplete/currentStage/canApprove exactly into tested server logic; preserve parallel/either conditions, combined office review and linked-parent approval authority. | TC-006 |
| BR-007 | saveRequest pre-records an applicable Adviser stage on every non-Draft Adviser Facility submission using the submission signature, name, timestamp and explicit consent. It does not add another stage. Academic requests still wait for VPAA; the Adviser stage may already be complete. Non-Academic ISSO has no Adviser stage. | src/SpacePass.tsx:101–105 | Preserve applicable self-endorsement after real submission authentication/consent; record its actual chronological time even if later route stage; bind to the same document version and never invent an alternative reviewer. | TC-007 |
| BR-008 | Same facility, different request ID, existing type Facility, existing status Submitted/Pending Approval/Approved, and existing.start < proposed.end AND existing.end > proposed.start. Adjacent endpoints are allowed. | src/space-pass-model.ts:213–216 | Lock the stable facility row inside a MySQL transaction, requery exact blocking statuses/strict overlap excluding self, then create/update atomically; all schedule writers use the same protocol. | TC-008 |
| BR-009 | Facility submissions must start 4–7 calendar days ahead using rounded local-noon date difference. Weekends and multi-day intervals are accepted. New requests cannot begin in the past. Campus timezone and DST/date normalization are not specified. | src/space-pass-forms.tsx:52–58 | Enforce the source notice range and strict datetime ordering server-side; obtain campus timezone under ISS-010, without inventing holidays or opening hours. | TC-009 |
| BR-010 | Facility submission requires LOI filename, with optional floor plan; linked equipment shares the one LOI but remains a separate document. Standalone equipment needs no LOI. Upload MIME PDF/PNG/JPEG, maximum 1 MiB. | src/space-pass-forms.tsx:58,74–80,98–103 | Replace filename/dataURL presence with validated authorized private attachment references; preserve limits and UI. Exact original institutional print layouts and retention remain ISS-011/003. | TC-010 |
| BR-011 | Nonblank title/purpose, end > start, new requests cannot begin before localNow. Draft bypasses validate. Existing equipment edits may bypass past-date check. | src/space-pass-forms.tsx:47–80,105–108 | Separate draft and submission Form Requests; explicit integer/positive quantities and immutable identity. | TC-011 |
| BR-012 | COMLAB, ISSO, Properties Personnel, GS Supervisor and ISSO Lights and Sounds Personnel own inventory as catalogued. COMLAB/ISSO own facilities; Lights and Sounds also owns separately scheduled technical services. Multi-office item requests are supported. | src/space-pass-model.ts:79–99,113–127 | Enforce server resource-owner relationships and owner-scoped item actions exactly; no invented offices, no moving Chairs from GS or Big Projector from ISSO. | TC-012 |
| BR-013 | Exclude parentId children. Borrowed=sum(released-returned-lost) across all statuses and dates. Reserved=sum(max(0,quantity-released)) on Submitted/Pending Approval/Approved, with optional strict date overlap. Available=max(0,total-unavailable-borrowed-reserved). Without dates, reservations aggregate all periods. | src/space-pass-model.ts:203–211 | Preserve hybrid semantics using canonical requests and deterministic resource-row locks. Prevent concurrent over-allocation; expose corrupt negative balances instead of relying on max(0) to conceal them. Resolve cross-view defects, not the already-selected baseline. | TC-013 |
| BR-014 | Facility with items creates a separate -EQ child with shared activity/schedule and one LOI. Parent items are canonical for stock; direct child canApprove is false. Parent mutation copies selected child fields; incomplete synchronization is a defect. | src/SpacePass.tsx:77–118; src/space-pass-model.ts:195,204 | Use one transaction, canonical parent allocation, separate document identities and version/signature records; prevent double count and synchronize all intended mirrored fields. See DEF-003. | TC-014 |
| BR-015 | Own request editable Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals. Appeal Pending alone does not unlock. | src/space-pass-model.ts:199–202 | Enforce canEdit ownership and status/approval-count rules on the server; retain source stages by baseline, but obtain document-version invalidation decision before revisions can produce stale signed evidence. | TC-015 |
| BR-016 | Owner, status Draft/Submitted/Pending Approval/Approved/Returned for Revision and no released units outstanding after lost subtraction; reason >=8 UI characters. | src/SpacePass.tsx:159; src/space-pass-records.tsx:92–105 | Confirm cancellation policy; lock request/allocations, append audit and free confirmed unissued reservations atomically. | TC-016 |
| BR-017 | Only a current canApprove role may reject or request revision; reason required. Rejection records rejectingRole. Existing approvals remain in the source object on revision. | src/SpacePass.tsx:154–157 | Enforce stage/scope/status and minimum reason in a locked transaction, append actor/time/history; do not silently change stage-retention rules. Version/invalidation ambiguity is ISS-012/020. | TC-017 |
| BR-018 | Own Rejected request can enter Appeal Pending. A user matching rejectingRole can authorize Returned for Revision or deny back to Rejected. Appeal Pending alone never unlocks editing. | src/SpacePass.tsx:161–163 | Implement source role-scoped appeal handling with recorded individual actor and append-only resolution history; delegation/person-specific institutional rules remain open without inventing them. | TC-018 |
| BR-019 | Approved requests may be revoked with reason by an actor whose role appears in recorded approvals. Reserved unissued quantities free; physically issued quantities remain borrowed until returned/lost. | src/SpacePass.tsx:160; src/space-pass-model.ts:203–211 | Preserve role-based source authority and actor audit; transact status/allocations/history. Outstanding issued stock cannot disappear on revocation. | TC-019 |
| BR-020 | Submitted/Pending Approval become Expired when request.end < localNow on load or a 60-second browser timer. Timer adds requester notification, load does not. There is no separate pending-hold timeout or pre-event review deadline rule. | src/SpacePass.tsx:18–22,53–62 | Implement current end-based expiry with idempotent scheduler and mutation/read guards; confirm notification consistency/timezone. Do not invent an earlier timeout. Facility completion remains ISS-015. | TC-020 |
| BR-021 | Assigned managers release only Approved requests. Partial release/return supported. Good/Damaged return increases returned; Lost increases lost, not returned. All item quantities fully issued and physically returned completes standalone Equipment. | src/space-pass-management.tsx:54–88 | Require owned items, real actor, current status and positive integer <= remainder; atomically update movement/item/request and optional incident. Loss prevents the source completion predicate. | TC-021 |
| BR-022 | Damaged/Lost incident increases resource.unavailable by quantity. Lost units are excluded from borrowed. No fines, payments or financial penalties. Reports currently disagree on lost subtraction. | src/space-pass-management.tsx:70–77; src/SpacePass.tsx:239–243 | Keep incident workflow, atomic stock/movement/event updates and no financial features; fix inconsistent counters under DEF-004. Recovery/repair-to-stock rules are absent, not invented. | TC-022 |
| BR-023 | Owned manager only. Total equipment >= borrowed+reserved+unavailable. Referenced/history equipment cannot be removed, deactivate instead. | src/space-pass-management.tsx:15–19,44–49; src/SpacePass.tsx:234–237 | Enforce assigned owner on all ResourcePolicy mutations, reference protection and total >= borrowed+reserved+unavailable under resource locks. | TC-023 |
| BR-024 | COMLAB/ISSO can record Approved Facility schedule blocks with Institutional priority or Unavailable kind, only conflict-free periods; priorities do not displace existing bookings. External reservation import is absent. | src/SpacePass.tsx:291–304 | Validate active available owned facility and interval in a locked transaction, no requester-stage approval or forged school-wide override. External booking completeness remains ISS-007. | TC-024 |
| BR-025 | Student own; Adviser/Dean own OR same-department Facility/linked Equipment; VPAA Academic Facility only; VPA Facility/linked Equipment; managers owned facility/item/service; System Administrator all. | src/space-pass-model.ts:183–193 | Use equivalent server queries and per-record policies for pages, exports, files, notifications and actions. Admin read access never grants electronic approval authority. | TC-025 |
| BR-026 | Prototype starts demo-0 authenticated-looking. Login only validates email suffix and HTML password length then opens Student demo. Role switcher selects active role. | src/SpacePass.tsx:25–27,72–76,258,274; src/space-pass-account.tsx:11–18 | Replace demo entry and role selector with Laravel auth, hashed passwords, verification/recovery, active accounts and secure session regeneration; retain all 11 real role dashboards. | TC-026 |
| BR-027 | Admin creates/edits personnel accounts with exactly one role. Duplicate email and duplicate active Adviser/Dean per department rejected in form save. Activate button bypasses duplicate-assignment validation; directory lookup may choose inactive first match. | src/space-pass-management.tsx:111–132 | Preserve departmental Adviser/Dean assignment via User Management; enforce active-assignment invariant on every mutation and choose the designated active assignment consistently; no new requester designation feature. | TC-027 |
| BR-028 | Department \| Account \| Designated Adviser \| Designated Dean. Account is numeric count of all users matching department, including inactive users. Eight rows per page. Names use first matching role/department with demo fallback in prototype. | src/space-pass-management.tsx:97–103 | Use all-account department counts, not active-only; preserve column order and numeric-only display. Production uses actual assignment/missing-assignment copy, never fabricated demo people. | TC-028 |
| BR-029 | Current role/account/request scoping, unread count, history, dropdown, mark-one/all read and request links are intended. Reminder examples, Firebase delivery and Google Calendar synchronization are not connected. | src/SpacePass.tsx:47–48,89–92,112–114,167–168,245–248 | Persist scoped notifications and read state; generate transaction events after commit. Real push/sync providers, consent, tokens and precise reminder deadlines need ISS-018 confirmation; no false connected state. | TC-029 |
| BR-030 | Preserve role-scoped Facility/Equipment reports, Lights and Sounds service reports, filters, counts/charts, CSV and browser Print/Save-as-PDF. Demo counters are not certified utilization statistics. | src/space-pass-records.tsx:110–164 | Use shared authorized queries for matching UI/export data, escape print output, neutralize CSV formulas, fix known lost/metric defects without inventing new analytics. | TC-030 |
| BR-031 | Calendar includes Submitted/Pending Approval/Approved/Completed after excluded-status filter. Unrelated details anonymized. Five managers have Schedule not Calendar. | src/SpacePass.tsx:170–193; src/space-pass-model.ts:42–53 | Server-side redacted calendar DTOs; preserve current event visibility, fix Confirmed filter/Completed display mismatch as documented recommendation without making Completed a blocking status. | TC-031 |
| BR-032 | Profile updates name and push preference locally; email/role/department readonly. Password success only compares confirmation; never verifies current password. | src/space-pass-account.tsx:50–87 | Persist permitted name/push preference, preserve email/role/department readonly in self profile, implement real current-password verification and password broker; no self-promotion. | TC-032 |
| BR-033 | Own PNG/JPEG upload/replace up to 250 KiB; no drawing/delegation. Preview stored per account, and every submission/approval asks password+explicit consent. Demo image/string is not cryptographic signature proof. | src/space-pass-account.tsx:58–67; src/space-pass-ui.tsx:63–94 | Preserve signature UI; private validated storage, current-password check, signer identity, action/document-version hashes, immutable consent/signature event, protected audit and historical image/version retention. Institutional legal/retention standards remain ISS-003. | TC-033 |
| BR-034 | Use the exact current 6 Facility, 26 Equipment and 3 Service definitions and ownership as the catalog baseline. Names and seed quantities are extracted demonstration data, not a physical stock audit. | src/space-pass-model.ts:75–99 | Do not invent Laptops or alternative office owners from superseded examples. Confirm real deployment counts/capacities and asset identity before operational seeding; keep test fixtures isolated. | TC-034 |
| BR-035 | Single localStorage DemoState, shallow load validation, fallback seed, storage failure warning. No API, MySQL, session, queue or backend. | src/SpacePass.tsx:17–22,50–52; package.json | Eloquent/MySQL transactions, server validation; do not import personal device data blindly. | TC-035 |
| BR-036 | Date.now IDs, nontransactional local state and no storage-event listener/idempotency. Final approval does not recheck conflict/stock. | src/SpacePass.tsx:96–140; src/space-pass-management.tsx:63–77 | Stable IDs, idempotency/optimistic version checks and deterministic locks; revalidate on all allocation transitions. | TC-036 |
| BR-037 | Current document lists are explicit, but no approved retention, legal/institutional signature acceptance, document-version invalidation, delegation or tamper-evident storage policy is supplied. Current VPAA/VPA routes themselves are selected and not blocked by an alternative final-role hierarchy. | src/space-pass-model.ts:20–32 | Implement secure electronic evidence design provisionally; obtain institutional signature/evidence/retention/versioning requirements before production signoff. No invented Admin approval branch. | TC-037 |
| BR-038 | Updated ERD, SQL schema and Laravel repository are not supplied. Current source determines functional requirements; all relational models/columns/constraints/migrations remain PROVISIONAL pending updated schema review. | Accessible repository source inventory | Use DATABASE_REQUIREMENTS.md and its JSON as requirements, not approved DDL. Reconcile supplied updated ERD with owner/source and report mismatches; never run destructive migrations. | TC-038 |
| BR-039 | Source includes focus trap, dialog escape/restore, tab arrows, semantic controls. Logo has 10px copy and calendar toolbar arrows 30px wide. | src/space-pass-ui.tsx:26–62; src/App.tsx:43,247–251 | Preserve screenshot baseline; document/accessibility corrections separately with owner approval; test keyboard and contrast. | TC-039 |
| BR-040 | App.tsx default App is not mounted. Only Icon,Logo,Campus,CalendarView reused. Legacy manual guide, Google button, equipment catalog and 2025 samples must not become new approved scope. | src/main.tsx:3; src/SpacePass.tsx:2; src/App.tsx | Convert reused exports, archive legacy specs without silently resurrecting screens. | TC-040 |

# Electronic stage and evidence specification

| Request configuration | Current ordered stages |
| --- | --- |
| ISSO Academic | VPAA → Adviser OR Dean → other equipment owners (parallel if any) → ISSO → VPA |
| ISSO Non-Academic | Dean → other owners (parallel if any) → ISSO → VPA |
| COMLAB Academic | VPAA → Adviser → Dean → other owners (parallel if any) → COMLAB → VPA |
| COMLAB Non-Academic | Adviser → Dean → other owners (parallel if any) → COMLAB → VPA |
| Standalone Equipment | Unique item owners, independent in one stage; all required |
| Linked Equipment | Parent facility route; no direct child stage approval |
| Service | ISSO Lights and Sounds Personnel |

For linked requests, owners equal to facility office are excluded from the early owner group and reviewed with that office stage. Either stage needs one Adviser/Dean outcome, parallel stage all unique owners, sequential stages first incomplete. Save of non-Draft Adviser Facility automatically records applicable Adviser endorsement with submission consent/signature before stage advancement; Academic VPAA can still be first incomplete. Non-Academic ISSO has no Adviser stage. Do not add another endorsement or alternative reviewer. Record actual chronology, not fictitious chronological approval order.

`confirmApproval` stores role,name,time,remarks,documents,signature and per-document signature records, then Approved if all stages complete else Pending Approval. UI signature confirm lists included documents, printed name/role, preview, optional remarks, password and explicit consent. VPAA Facility and Non-Academic Dean include LOI; VPA/managers linked documents included, manager assigned items only. Owner submission includes main form, Facility LOI, linked equipment and applicable self-endorsement. Source allows no uploaded signature using a demo-consent fallback; institution must decide acceptable production evidence rather than treating that fallback as valid legal signature. Real password verification, secure own signature/version storage, immutable document hashes, actor/stage/time/consent, transaction/idempotency and access audit required. Do not import demo strings as actual signatures or use login as consent. No drawing/delegation feature.

## Source decision stages and conditions


Source `src/space-pass-model.ts:113–129`

```tsx
export function workflow(request: RecordRequest, resources: Resource[]): Stage[] {
  const office = facilityOwner(request, resources);
  const owners = Array.from(new Set(request.items.map(item => resources.find(resource => resource.id === item.resourceId)?.owner).filter(Boolean))) as Role[];
  if (request.type === 'Service') return [{ key: 'service', label: 'Technical service approval', roles: ['ISSO Lights and Sounds Personnel'] }];
  if (request.type === 'Equipment' && !request.parentId) return [{ key: 'owners', label: 'Equipment owners · independent reviews', roles: owners, parallel: true }];
  const stages: Stage[] = [];
  if (request.classification === 'Academic') stages.push({ key: 'vpaa', label: 'Academic request & LOI', roles: ['VPAA'] });
  if (office === 'COMLAB') {
    stages.push({ key: 'adviser', label: 'Department endorsement', roles: ['Adviser'] }, { key: 'dean', label: 'Dean review / LOI', roles: ['Dean'] });
  } else if (request.classification === 'Academic') stages.push({ key: 'department', label: 'Adviser OR Dean', roles: ['Adviser', 'Dean'], either: true });
  else stages.push({ key: 'dean', label: 'Non-Academic request & LOI', roles: ['Dean'] });
  const otherOwners = owners.filter(owner => owner !== office);
  if (otherOwners.length) stages.push({ key: 'owners', label: 'Equipment owners · independent reviews', roles: otherOwners, parallel: true });
  stages.push({ key: 'office', label: `${office} facility${owners.includes(office) ? ' & assigned equipment' : ''}`, roles: [office] });
  stages.push({ key: 'vpa', label: request.items.length ? 'Final facility & linked-equipment approval' : 'Final facility approval', roles: ['VPA'] });
  return stages;
}
```

Source `src/space-pass-model.ts:131–134`

```tsx
export function stageComplete(request: RecordRequest, stage: Stage) {
  if (!stage.roles.length) return false;
  return stage.either ? stage.roles.some(role => request.approvals[approvalKey(stage, role)]) : stage.roles.every(role => request.approvals[approvalKey(stage, role)]);
}
```

Source `src/space-pass-model.ts:135–137`

```tsx
export function currentStage(request: RecordRequest, resources: Resource[]) {
  return workflow(request, resources).find(stage => !stageComplete(request, stage));
}
```

Source `src/space-pass-model.ts:194–198`

```tsx
export function canApprove(user: User, request: RecordRequest, resources: Resource[]) {
  if (!canSee(user, request, resources) || !['Submitted', 'Pending Approval'].includes(request.status) || request.parentId) return false;
  const stage = currentStage(request, resources);
  return Boolean(stage?.roles.includes(user.role) && !request.approvals[approvalKey(stage!, user.role)]);
}
```

## Action/document mapping and secure production evidence

The original SignDialog is a form-based confirmation, not verified identity. It uses a native required password min4 and required checkbox, but its callback forwards remarks only and accepts any password. SignaturePreview shows uploaded own image or demo fallback. Preserve intended controls and document-specific consent; replace this mechanism with Laravel current-password check, authenticated actor, CSRF, current request/stage/version policy and transaction-safe decision records. Do not store real passwords or make a drawn/uploaded image alone stand for cryptographic proof.

Submission documents: primary Request, Facility LOI, optional separate linked Equipment and applicable Adviser self-endorsement. Review signingDocuments: request title, plus LOI for VPAA Facility or Non-Academic Dean; linked document for VPA/managers, with manager assigned item names only. VPA final signs Facility and linked Equipment separately within one authorized action. Keep per-document identity/version/hash and own signature version. Account signature replacement must not rewrite historical evidence. Source no-image fallback is demonstration only; institution must decide accepted production evidence and whether image is mandatory. Consent-only versus uploaded signature is not silently decided.

Current Approval stores role/name/time/remarks/documents/signature plus documentSignatures. Current stage key `stage:role`; either completes on one, parallel all owners. Requester self-endorsement occurs at submission actual time, including a later route stage pre-recorded before VPAA; preserve without fictitious time ordering or an alternate approver. Signing never happens merely by login. Signature image upload PNG/JPEG<=250KiB, no drawing/delegation/impersonation UI.

## Institutional/security gaps that remain open

ISS-003/009/011/012/020: institutional/legal acceptance and identity assurance; real password reauthentication frequency; document canonical rendering and version hash; invalidation after material edits/classification changes; historical actor/assignment snapshots; audit integrity, retention/deletion and access; delegation/equivalent-role changes; missing-image evidence. Implement only confirmed policies for affected operations and flag unresolved conditions. No claim of legal electronic signature or delivery verification is made by this documentation.

## Rejection, revision, appeals, revocation and current handler

Current reviewer can reject/return revision with reason; owner Rejected can appeal; rejectingRole can resolve; recorded approvingRole can revoke Approved; LS can complete Approved Service. Server must enforce status guards that source UI alone supplies. Current handler resolves first active role user, department-specific Adviser/Dean only; this is display assignment, not a queue-balancing/delegation engine. Notifications generated to requester and next role after updates; seeded reminders are not scheduled jobs. Tracker displays actual stage evidence and percentage, not an automatic approval system replacing individual electronic decisions.

Current exact callbacks `SpacePass.saveRequest`, `confirmApproval`, `signingDocuments`, `confirmReason`, and shared `SignDialog` are preserved in source-reference/src and function/component manifests. Production corrections in defect register are required without redesigning these workflows. All DB concepts remain provisional.

# Status transitions

| ID | Current | Trigger | Actor | Preconditions | Next | Effects |
| --- | --- | --- | --- | --- | --- | --- |
| TRN-001 | new or editable | Save Draft | Student/Adviser | Role permitted; existing canEdit; bypass validate | Draft | No stock/time hold; linked child may exist |
| TRN-002 | Draft / Submitted / Pending Approval / Returned for Revision | Review → Sign confirm | Student/Adviser | validate then HTML consent; no confirm-time revalidate; existing canEdit | Pending Approval | Time/quantity reservation starts; existing source approvals retained; applicable Adviser Facility self-endorsement is automatically pre-recorded after explicit submission consent, not an optional separate reviewer. |
| TRN-003 | Submitted / Pending Approval | Confirm approval, more stages remain | Current stage role | canApprove; demo sign; no stock/conflict recheck | Pending Approval | Approval map updated, next role notified; still holds |
| TRN-004 | Submitted / Pending Approval | Confirm approval, all stages complete | Current stage role | workflow.every(stageComplete) | Approved | Same held allocation; calendar confirmed |
| TRN-005 | Submitted / Pending Approval | Reject | Current stage role | canApprove and reason | Rejected | rejection and rejectingRole stored; held unissued allocation released by derived status |
| TRN-006 | Submitted / Pending Approval | Request revision | Current stage role | canApprove and reason | Returned for Revision | revision reason; approvals retained; no pending holds |
| TRN-007 | Draft / Submitted / Pending Approval / Approved / Returned for Revision | Cancel | Owner | No released-returned-lost outstanding; reason | Cancelled | cancellation reason; parent/child status sync; derived holds free |
| TRN-008 | Approved | Revoke | Any recorded approving role | Role exists in approvals; reason | Revoked | Unissued holds free, actual borrowed stays counted |
| TRN-009 | Rejected | Appeal | Owner | reason | Appeal Pending | Appeal appended; edits remain locked; no holds |
| TRN-010 | Appeal Pending | Authorize revision | rejectingRole | reason; same role not necessarily original individual | Returned for Revision | Latest appeal resolution stored; edit unlock |
| TRN-011 | Appeal Pending | Deny appeal | rejectingRole | reason | Rejected | Latest appeal Denied; edit locked |
| TRN-012 | Submitted / Pending Approval | Local expiry | Browser load/timer | request.end < localNow | Expired | Held time/quantity frees; timer creates notification, load does not |
| TRN-013 | Approved | All equipment fully issued and physically returned | Assigned manager | Every released===quantity and returned===quantity; type Equipment | Completed | No further unissued/reserved or borrowed counts; lost units prevent completion |
| TRN-014 | Approved | Mark Service Completed | ISSO Lights and Sounds Personnel | UI requires Approved; handler lacks status guard | Completed | Service marked done, remarks stored; no physical stock |
| TRN-015 | new | Record priority/unavailable | COMLAB/ISSO | End>start and conflict false; owned facility from select | Approved | Schedule block immediately blocks as Facility; approvals empty intentionally |
| TRN-016 | any parent status | Parent update | Authorized parent mutation path | linkedId child exists | parent status copied | Copies items/status/approval documents/reasons, but not all schedule/title/purpose fields |

## Canonical status presentation and effects

| Status | Badge | Facility blocking / unissued equipment reservation | Physical borrowing |
| --- | --- | --- | --- |
| Draft | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Submitted | amber50/amber800 | Yes | Always calculated released-returned-lost regardless of status |
| Pending Approval | amber50/amber800 | Yes | Always calculated released-returned-lost regardless of status |
| Approved | #dcebd7/#285e45 | Yes | Always calculated released-returned-lost regardless of status |
| Returned for Revision | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Rejected | red50/red800 | No | Always calculated released-returned-lost regardless of status |
| Appeal Pending | amber50/amber800 | No | Always calculated released-returned-lost regardless of status |
| Cancelled | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Revoked | red50/red800 | No | Always calculated released-returned-lost regardless of status |
| Expired | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Completed | #dcebd7/#285e45 | No | Always calculated released-returned-lost regardless of status |

Submitted is a defined status but ordinary submit writes Pending Approval. Draft may be saved from editable Pending/Returned and skips full validation. Sequential/either/parallel stage recording updates Pending until all route complete→Approved. Rejected reversible via appeal resolution only; Appeal Pending locked; Returned for Revision owner-editable. Cancelled/Revoked/Expired/Completed have no normal undo route. Facility has no normal Completed action, while standalone full physical return and LS Service have completion paths. Scheduled office blocks enter Approved without ordinary approvals intentionally.

Source complete service handler lacks Approved check beyond UI; invalid reason action may log unchanged record. These are server defects to correct. Role-based revocation/appeal authority must be enforced with actual actor audit, no generic Admin override. Revision/classification retains source approvals; document version invalidation unresolved. Current ordinary status actions must be preserved but may not silently bind old signatures to changed documents. Expiry at end, not earlier invented hold timeout. All existing statuses retained; no extra statuses implied by actor audit or notification delivery.

## Mermaid lifecycle

```mermaid
stateDiagram-v2
 [*] --> Draft: Save draft
 Draft --> Pending_Approval: submit simulation
 Pending_Approval --> Pending_Approval: stage recorded
 Submitted --> Pending_Approval: stage recorded
 Pending_Approval --> Approved: all current route stages complete
 Pending_Approval --> Rejected: current reviewer rejects
 Pending_Approval --> Returned_for_Revision: authorized revision
 Rejected --> Appeal_Pending: owner appeal
 Appeal_Pending --> Returned_for_Revision: rejecting role authorizes
 Appeal_Pending --> Rejected: denying appeal
 Returned_for_Revision --> Pending_Approval: owner resubmits
 Pending_Approval --> Expired: local end-time timer
 Submitted --> Expired: local end-time timer
 Draft --> Cancelled: eligible owner
 Pending_Approval --> Cancelled: eligible owner
 Approved --> Cancelled: owner no outstanding borrowing
 Approved --> Revoked: recorded approving role
 Approved --> Completed: standalone fully returned or service marked completed
```

Open points: Submitted has no ordinary active form entry; submit writes Pending Approval; Facility Completed has no normal transition; No restored/undo cancellation route; No automatic appeal escalation/delegation; Revision/classification changes retain source approvals; secure document-version invalidation policy unresolved; Service conflict status predicate differs from Facility and calendar visibility; resolve DEF-009; Legacy For Review, Pending, Declined and Received labels are not canonical statuses
# Provisional database requirements

## Status: every structure below is PROVISIONAL

This is a consolidated relational requirements specification, not approved ERD, DDL, or migrations. No updated schema or target Laravel repository is supplied. Current source is functional authority under Option A; review the updated ERD against these requirements and report discrepancies to the owner. Reuse approved existing tables/relationships if equivalent. Do not run destructive migration/reset/drop/truncate commands or seed over production inventory/users.

Source string IDs, arrays, stage:role maps, overloaded department/location strings and dataURLs are frontend shapes, not mandatory MySQL structures. Table/model names, BIGINT-versus-UUID keys, nullable relationships, enum-versus-string storage, JSON snapshots, retention and indexes are proposals. The following requirements must be reconciled, not blindly generated as migrations.

| Concept | Source | Suggested attributes/types (all provisional) | Relationships/cardinality | Integrity and scope |
| --- | --- | --- | --- | --- |
| Department | src/space-pass-model.ts:7–10 | id PK BIGINT/UUID per target convention; name VARCHAR(255) unique; active BOOLEAN if existing schema supports it | 1:N users, 1:N personnel assignments, 1:N request snapshots; retain eight exact names. | Unique name; never hardcode unrelated extra departments. |
| Role | src/space-pass-model.ts:1–5 | id PK; name VARCHAR(100) unique; optional code VARCHAR(100) unique | 1:N User; exactly one assigned role per User. | Exactly 11 existing names; role page is read-only directory, not arbitrary permission editor. |
| Office | src/space-pass-model.ts:39,75–99 | id PK; name VARCHAR(150) unique; manager_role_id FK Role | 1:N Resources; owner role maps to one of five existing offices. | Do not confuse office with department. No new offices implied. |
| User | User type; space-pass-account.tsx; AdminPage | id PK; name VARCHAR(255); institutional_email VARCHAR(255) unique normalized; password VARCHAR(255) hash; role_id FK; department_id FK nullable for office users; office_id FK nullable; active BOOLEAN; email_verified_at DATETIME nullable; created_at/updated_at; remember_token if framework uses it | N:1 role, department or office;1:N requests/signature versions/approval events/notifications. | Source department overloads office string; normalize provisionally. Public Student only. No role/department self-assignment. |
| PersonnelAssignment | AdminPage; approvalProgress | id PK; department_id FK; role_id FK (Adviser/Dean); user_id FK; active BOOLEAN; assigned_by FK User; starts_at/ends_at DATETIME nullable | N:1 Department and User; one active assignment per department+Adviser or Dean. | Proposed dedicated relation; existing schema may encode directly in User. Enforce every activate/edit/create path, not only UI. MySQL partial unique index must not be assumed available; lock parent department row and use suitable approved constraint design. |
| Resource | Resource type; initialResources | id PK; name VARCHAR(255); office_id FK; kind VARCHAR(20) Facility/Equipment/Service; category VARCHAR(255); total_quantity INT UNSIGNED; unavailable_quantity INT UNSIGNED; active BOOLEAN; capacity INT UNSIGNED nullable; description TEXT; created_at/updated_at | N:1 owner Office; 1:N request items, facility requests, service requests, incidents. | Equipment total>=borrowed+reserved+unavailable; Facility total1; Service no physical stock. IDs in source strings are fixtures, not mandatory SQL IDs. |
| ReservationRequest | RecordRequest type | id PK; public_reference VARCHAR(100) unique; type VARCHAR(20); requester_id FK User; requester_name/role/department snapshot strings or approved snapshot structure; department_id FK; facility_id FK Resource nullable; location_text VARCHAR(255) nullable; service_id FK Resource nullable; title VARCHAR(255); classification VARCHAR(20); purpose TEXT; organization/remarks TEXT nullable; starts_at/ends_at DATETIME; applied_on DATE; status VARCHAR(40); parent_request_id FK self nullable; linked_request_id FK self nullable if approved; cancellation/rejection/revision TEXT nullable; rejecting_role_id FK nullable; priority BOOLEAN; schedule_kind VARCHAR(40) nullable; lock_version INT; timestamps | 1:N items/documents/approvals/appeals/events; Facility parent has0..1 linked Equipment child; N:1 requester/facility/service. | Exactly11 canonical statuses; no dangling/cyclic links; one canonical inventory owner per linked pair. Source remarks stores organization/action text ambiguously; separate only with schema review. |
| RequestItem | Item type; stock; ReleaseReturn | id PK; request_id FK; resource_id FK; requested_quantity INT UNSIGNED; released_quantity INT UNSIGNED; returned_quantity INT UNSIGNED; lost_quantity INT UNSIGNED default0; latest_condition VARCHAR(40) nullable | N:1 canonical request/resource; optionally source child document mirrors via read model, not duplicate allocation. | Unique canonical(request_id,resource_id); integer>0 requested;0<=released<=requested;0<=returned+lost<=released; derive or consistently maintain cumulative fields. |
| RequestDocument | requestRows/formTitle/signingDocuments; attachments | id PK; request_id FK; kind VARCHAR(50) main/LOI/floorPlan/linkedEquipment; current_version_id FK DocumentVersion nullable; title VARCHAR(255) | 1:N immutable DocumentVersion; linked LOI shared by relation, not double upload. | Document identity separate from request status; no fabricated official paper layout. |
| DocumentVersion | Production integrity requirement; no source version field | id PK; document_id FK; version_number INT UNSIGNED; content_snapshot JSON or private object reference; content_sha256 CHAR(64); created_by FK User; created_at DATETIME; superseded_at nullable | N:1 document;1:N consent/signature/approval document bindings. | Unique(document_id,version_number); immutable original content/hash; invalidation policy remains ISS-012/020; hash canonical payload/PDF, not mutable UI rendering alone. |
| Attachment | loiData/floorPlanData; upload() | id PK; owner_id FK User; document_version_id FK nullable; storage_disk/path VARCHAR; original_name VARCHAR(255); detected_mime VARCHAR(100); byte_size BIGINT UNSIGNED; sha256 CHAR(64); uploaded_at DATETIME | N:1 owner/document version; referenced by LOI/floor plan/signature versions as approved. | Private nonexecutable storage; random names, MIME/content/size checks; authorized read. No base64 payload dumped into public HTML or localStorage as production data. |
| SignatureVersion | signatures map; AccountSettings | id PK; user_id FK; attachment_id FK or private asset reference; image_sha256 CHAR(64); version_number INT; uploaded_at DATETIME; superseded_at nullable | N:1 user;1:N signature actions/doc bindings. | Image replacement never mutates old signed evidence. PNG/JPEG<=250KiB baseline. Acceptability of consent without image unresolved; never store demo fallback as proof. |
| ElectronicApproval | Approval type; approvalKey/currentStage | id PK; request_id FK; stage_key VARCHAR(80); signer_user_id FK; role_id FK; role/name/department snapshots; decision VARCHAR(40) or separate event type; remarks TEXT nullable; signed_action_id FK; document/version bindings; occurred_at DATETIME; request_lock_version INT | N:1 request and actor;1:N signed document bindings; unique accepted stage/role/version event according to route. | Either stage accepts one qualifying role, parallel all owners. Do not destructively overwrite previous approvals; adviser self-endorsement separately audited even when pre-recorded. |
| SignatureAction | SignDialog and per-document records | id PK; actor_user_id FK; action_type VARCHAR(50); consent_text_version VARCHAR(100); consent_snapshot TEXT; confirmed_at DATETIME; reauthenticated_at DATETIME; idempotency_key VARCHAR(128); request_version INT; outcome VARCHAR(40); optional context JSON under approved privacy policy | 1:N SignedDocument; N:1 actor; linked request/approval/event. | Store password verification result/time, not plaintext/current password/hash copy. No login-implied consent. Institutional legal/retention/metadata policy provisional. |
| SignedDocument | Approval.documentSignatures/signingDocuments | id PK; signature_action_id FK; document_version_id FK; signature_version_id FK nullable pending accepted evidence policy; document_sha256 CHAR(64); signer identity snapshot; signed_at DATETIME | N:1 action/document version/signature version. | Separate Facility/LOI/linked Equipment bindings, including owner item scope; immutable hash/name/time; stable evidence after profile changes. |
| Appeal | Appeal type; confirmReason | id PK; request_id FK; submitted_by FK User; reason TEXT; submitted_at DATETIME; status VARCHAR(40) Pending/Revision Authorized/Denied; resolution TEXT nullable; reviewed_by FK User nullable; reviewing_role_id FK; resolved_at nullable | N:1 request; requesting owner and rejecting-role reviewer. | Preserve all attempts/resolutions rather than replacing last item; editing stays locked until revision authorized. |
| EquipmentMovement | ReleaseReturn cumulative updates; production ledger recommendation | id PK; request_item_id FK; actor_id FK; type VARCHAR(30) release/return/loss; quantity INT UNSIGNED; condition VARCHAR(30); remarks TEXT; occurred_at DATETIME; idempotency_key VARCHAR(128) | N:1 request item;1:0..1 related incident. | Append-only movement with positive quantity and locked remainder; reconcile cumulative Item values. No fines/payment entities. |
| EquipmentIncident | Incident type; onIncident | id PK; request_id FK; request_item_id FK if approved; resource_id FK; movement_id FK nullable; quantity INT UNSIGNED; type VARCHAR(30) Damaged/Lost; details TEXT; personnel_id FK User; occurred_at DATETIME | N:1 resource/request/actor/movement. | Incident plus unavailable balance update in one transaction, never count Lost as returned. Repair/recovery workflow undefined, not invented. |
| ScheduleBlock | RecordRequest.scheduleKind; priority form | Represent in ReservationRequest as source does OR approved separate linked entity, not both counted: kind Institutional priority/Unavailable; facility FK; start/end; title; reason/authority; actor FK; created_at | N:1 facility and actor. | Same facility lock/conflict rule; active owned resource; no priority displacement. External booking origin/coverage not implemented and remains open. |
| Notification | Notification type; markRead | id PK; recipient_user_id FK or approved role-target expansion; source_request_id FK nullable; title VARCHAR(255); body TEXT; event_type VARCHAR; created_at; read_at nullable; delivery_channel/status/error as provider approved | N:1 recipient/request/event; role-only source messages expanded without cross-record leakage. | Do not mark push/email delivered from mere local record; in-system read state per real account; duplicate generation idempotent. |
| AuditEvent | Log type; mutate; security requirement | id PK; actor_id FK User nullable only system job; actor_role/department snapshot; action VARCHAR(100); request/resource/user reference under approved polymorphic/concrete relation; outcome; reason/details TEXT or JSON; occurred_at DATETIME; correlation/idempotency ID; before/after version/hash references | N:1 actor and referenced domain operation; append-only. | Server timestamps/identity, least-privilege read/write, retention/tamper-evidence policy; no secrets/passwords/raw tokens. |
| Setting/Preference | DemoState.settings; SystemSettings/Profile | id PK or key VARCHAR unique; owner_user_id FK nullable for system values; key/value typed JSON/string; updated_by FK; timestamps | User notification preference vs institutional/system config distinctly scoped. | Do not store API secrets in public settings values. Only current editable keys plus approved provider configuration; readonly disconnected fields not editable credentials. |
| IdempotencyRecord | Missing prototype concurrency safeguard | key PK or unique(actor,operation,key); request_fingerprint CHAR(64); response/result reference; status; created_at/expires_at | N:1 actor; references committed domain operation. | PROPOSED technical safeguard; exact retention/implementation target-dependent; repeated signing/submission/movement cannot duplicate effects. |

## Canonical statuses, stages and history

Request status values: Draft, Submitted, Pending Approval, Approved, Returned for Revision, Rejected, Appeal Pending, Cancelled, Revoked, Expired, Completed. Appeal values: Pending, Revision Authorized, Denied. Resource kinds Facility, Equipment, Service; classification Academic/Non-Academic; schedule kinds Institutional priority/Unavailable; incidents Damaged/Lost; inspection Good/Damaged/Lost. These are source literals, not approval of a destructive SQL ENUM migration. Stages and stage:role keys must match workflow(); stage configuration snapshots/versioning may be needed when source routing evolves, but no arbitrary workflow designer exists.

Persist complete transition history with before/after status, actor, actual role, reason, signed action/version and server time. Preserve approval decisions and self-endorsement chronology even when the current request map changes. Separate rejection/revision/appeal/revocation events from current-state summary. Changing profile signature/name/role must not rewrite historical evidence. Revision/classification invalidation policy remains unresolved; block affected behavior rather than binding old signature to new content silently.

## Personnel and authorization integrity

Eight Department names and 11 Role names exact; five Office ownership mappings exact. One current User role, department for Student/Adviser/Dean, office role mapping for resource managers; server derives requester and reviewer identity. Adviser/Dean active assignment uniqueness per department enforced on creation, edits, reassignment and activation with a locked Department or equivalent stable row and approved constraint approach. Directory counts all matching department accounts, not just active; use active designated relationship for identity where correction approved. User/role/office changes cannot retroactively reattribute past approvals. No requester-exclusivity entity/constraint is needed.

## Reservation and inventory integrity

Facility blockers exactly Submitted/Pending Approval/Approved, strict interval overlap and different request ID; stable facility row must be locked even when there are no prior bookings. All request create/update/cancel/expiry/block/allocating-stage paths use one protocol. Existing pending holds count, equal endpoints allowed, current pending expiry at end. External booking coverage cannot be assumed. Do not introduce booking recurrence or multiple facilities without source support.

Canonical parent-only equipment allocation; borrowed all statuses/periods, reserved on the three active statuses with optional date overlap. Positive integer quantities, release<=requested, returned+lost<=released and total>=unavailable+borrowed+reserved where consistent with intended period calculation. Unscoped management sums all periods; do not silently change to peak concurrency. Every writer locks Resource rows in deterministic ID order, recalculates current available quantities and commits parent/child/documents/allocations/history atomically. Preserve physical stock after cancellation/revocation. Movement/incident/unavailable/status updates one transaction; lost not returned. Damaged recovery absent, not invented.

## Transactions and concurrency

1. Authenticate, authorize and validate structural fields; derive actor/role/department server-side.
2. Begin DB::transaction. Lock canonical request/version if editing/acting, then all stable facility/equipment/service rows in a documented deterministic global order followed consistently by every writer. Do not rely on locking an empty overlap result alone. Recheck eligibility/status/stage/resource activity/current document version under lock.
3. Recalculate exact overlap and hybrid stock. On conflict/shortage/stale version, rollback all records and preserve safe input for user correction. DB constraints and unique references protect against duplicate requests/effects.
4. Electronic action verifies current password securely, consent and signing documents; binds hashes, signature versions, actual actor/time; append approval/action/document/audit and update status once. Parallel-owner order unrestricted; either stage completion requires race-safe acceptance, exact duplicate/equivalent reviewer policy logged.
5. Commit before email/push/event dispatch. Use idempotent after-commit handlers/scheduled jobs; no delivered claim without provider result. Rollback leaves no orphaned rows/partial stock. Bounded deadlock retry must not repeat signature/physical movement effects.

Suggested indexes: resource(kind,owner,active); requests(facility,status,start,end), requests(requester,status), requests(department,type,classification), requests(parent); request_items(resource,canonical_request); approvals(request,stage,role,version), notifications(recipient,read_at), events(record,occurred_at). Index design and exclusion/uniqueness mechanism require ERD/MySQL-version review. MySQL does not supply a generic interval exclusion constraint; stable resource locks provide the allocation serialization protocol. SQL CHECK/version support must be checked in target environment.

## Remaining database decisions

Updated ERD/schema/repository; primary key convention; source overloaded department/office and location resolution; document canonical format/hash/version/invalidation; institution-required signature identity/legal/evidence/retention; audit tamper resistance/retention; role reassignment/delegation; service blockers; facility completion/loss recovery; pending/external-booking policies; campus timezone/precision; notification/provider schedules. See ISS-003/005/006/007/009–020. No recommendation is claimed approved merely because documented here.

# Laravel structure/controller/conversion guidance

## Laravel target, source conversion and controller responsibilities

Inspect actual Laravel/PHP/composer/npm/build/auth architecture before editing. Prefer Blade/Eloquent/MVC with Vite, existing authentication and small JS; no unnecessary SPA/API layer, role package, calendar/chart package, microservices or generic workflow engine. Preserve existing configuration, approved database, working routes/features and secrets. No target versions or replacement schema assumed.

```text
app/Http/Controllers/
  AuthController, RegistrationController, VerificationController, PasswordController
  DashboardController, RequestController, FacilityRequestController, EquipmentRequestController
  ServiceRequestController, ApprovalController, RequestActionController, AppealController
  ResourceController, AvailabilityController, CalendarController, ScheduleBlockController
  SignatureController, RequestDocumentController, AttachmentController, ProfileController
  EquipmentMovementController, EquipmentIncidentController, ReportController
  NotificationController, AdminUserController, AdminDirectoryController, AuditController, SettingsController
app/Http/Requests/                  # one validation/authorization contract per actual write
app/Http/Middleware/EnsureAccountIsActive.php
app/Models/                        # existing/updated approved ERD models, names provisional
app/Policies/                      # request, resource, user, signature, attachment/notification scope
app/Services/AvailabilityService.php
app/Services/ApprovalService.php    # only shared concrete source route/signature transaction logic
resources/views/layouts/{app,guest}.blade.php
resources/views/components/        # card,field,badge,tabs,modal,table,progress,tracker,logo,icon
resources/views/{auth,dashboard,requests,calendar,resources,account,reports,admin,notifications}/
resources/css/app.css
resources/js/{app,calendar,modal}.js
public/images/campus.jpg public/favicon.png
routes/web.php                     # authenticated Blade and same-origin JSON if needed
# routes/api.php only if an actual external API consumer is approved
# database/migrations and seeders only after updated ERD review, additive and safe
# tests/Feature and tests/Unit; real MySQL concurrency integration tests
```

These are conceptual controller groups, not a mandate to duplicate existing target classes. Auth uses real session/password broker/verification; registered Student and administrator-created personnel, role-specific Dashboard. Request create/update controllers derive actor identity, enforce source requester/editability, validate type/doc/period and lock allocation. ApprovalController verifies password, consent, current stage/version, documents/signature and atomic outcome/status/event. RequestAction preserves rejection/revision/classification/cancel/revoke gates, fixes missing guards, and does not infer a new invalidation policy. AppealController source owner/rejectingRole checks. Resource/Movement/Incident restrict owned resources/items and commit physical balances/audit atomically. Calendar redacts foreign title/purpose and separates visible from blocking statuses; Availability advisory GET rechecked inside write transaction. ReportController uses one scoped query for charts/table/exports. SignatureController manages own private versioned image, not signing by login or delegated upload. Admin accounts/assignments enforce invariants on every activation/edit, not only form save. Attachments/print/notifications as strict as source record scope.

## React→Blade conversion

Props become Blade @props; JSX maps→@foreach, source conditions→@if/@can but also policies; controlled inputs→old(name,recordValue), errors→@error and accessible feedback. React transient state/effects→small JS DOM state/focus trap/tab/calendar modules; source expiry effect→idempotent scheduled server work/read/write guard. page/setPage→named route navigation, filters→querystring, localStorage writes→explicit controller/transaction persistence. No arbitrary client userId/role is trusted. Private files replace dataURLs. Signature/action records bind stable document hashes and versions, not mutable DOM or demo string. Exact UI classes/tokens/custommd800 preserved; Tailwind4 can be retained via Laravel Vite if compatible. React runtime unnecessary in plain Blade target but remove only after parity, not from this reference source. Do not copy Make platform Vite plugins/deploy scripts to Laravel blindly.

## Models and data integrity

DATABASE_REQUIREMENTS.md lists provisional keys/attributes/cardinalities/constraints/transactions. Reconcile current source concepts with updated ERD; no destructive operations or replacement DDL. Real data replaces demos while exact current office/catalog names preserved. Stable resource-row locks serialize overlap and hybrid stock; deterministic lock order, current-state/version recheck, idempotency and audit across all writes. Immutable historical actor/signature/document binding; stage invalidation/legal/retention open issues must be decided before affected production behavior. No generic permission CRUD or unrelated school module introduced.

# Proposed routes (not present in prototype; schema/repo reconciliation required)

| ID | HTTP | URI | Name | Controller | Role | Rule |
| --- | --- | --- | --- | --- | --- | --- |
| RTE-001 | GET | / | home | PublicController@landing | Public/account as appropriate | BR-026 |
| RTE-002 | GET | /login | login | AuthController@create | Public/account as appropriate | BR-026 |
| RTE-003 | POST | /login | login.store | AuthController@store | Public/account as appropriate | BR-026 |
| RTE-004 | POST | /logout | logout | AuthController@destroy | Public/account as appropriate | BR-026 |
| RTE-005 | GET | /register | register | RegistrationController@create | Public/account as appropriate | BR-026 |
| RTE-006 | POST | /register | register.store | RegistrationController@store | Public/account as appropriate | BR-026 |
| RTE-007 | GET | /email/verify | verification.notice | VerificationController@notice | Public/account as appropriate | BR-026 |
| RTE-008 | GET | /email/verify/{id}/{hash} | verification.verify | VerificationController@verify | Public/account as appropriate | BR-026 |
| RTE-009 | POST | /email/verification-notification | verification.send | VerificationController@send | Public/account as appropriate | BR-026 |
| RTE-010 | GET | /forgot-password | password.request | PasswordController@request | Public/account as appropriate | BR-026 |
| RTE-011 | POST | /forgot-password | password.email | PasswordController@email | Public/account as appropriate | BR-026 |
| RTE-012 | GET | /reset-password/{token} | password.reset | PasswordController@reset | Public/account as appropriate | BR-026 |
| RTE-013 | POST | /reset-password | password.update | PasswordController@update | Public/account as appropriate | BR-026 |
| RTE-014 | GET | /dashboard | dashboard | DashboardController@index | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-025 |
| RTE-015 | GET | /facilities | facilities.index | ResourceController@facilities | Authenticated account per source browser permission | BR-003 |
| RTE-016 | GET | /equipment | equipment.index | ResourceController@equipment | Student, Adviser | BR-004 |
| RTE-017 | GET | /calendar | calendar.index | CalendarController@index | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-031 |
| RTE-018 | GET | /availability | availability.index | AvailabilityController@index | Eligible browsers | BR-008 |
| RTE-019 | GET | /requests | requests.index | RequestController@index | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-025 |
| RTE-020 | GET | /requests/facilities/create | requests.facilities.create | FacilityRequestController@create | Student or Adviser | BR-002 |
| RTE-021 | POST | /requests/facilities | requests.facilities.store | FacilityRequestController@store | Student or Adviser | BR-002 |
| RTE-022 | GET | /requests/equipment/create | requests.equipment.create | EquipmentRequestController@create | Student, Adviser | BR-004 |
| RTE-023 | POST | /requests/equipment | requests.equipment.store | EquipmentRequestController@store | Student, Adviser | BR-004 |
| RTE-024 | GET | /requests/{request} | requests.show | RequestController@show | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-025 |
| RTE-025 | GET | /requests/{request}/edit | requests.edit | RequestController@edit | Owner if editable | BR-015 |
| RTE-026 | PATCH | /requests/{request} | requests.update | RequestController@update | Owner if editable | BR-015 |
| RTE-027 | POST | /requests/{request}/cancel | requests.cancel | RequestActionController@cancel | Owner if eligible | BR-016 |
| RTE-028 | POST | /requests/{request}/approvals | requests.approvals.store | ApprovalController@store | Current canApprove role only | BR-005 |
| RTE-029 | GET | /requests/{request}/attachments/{attachment} | requests.attachments.show | AttachmentController@show | Authorized record readers | BR-010 |
| RTE-030 | GET | /account/profile | account.edit | ProfileController@edit | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-032 |
| RTE-031 | PATCH | /account/profile | account.update | ProfileController@update | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-032 |
| RTE-032 | GET | /account/password | account.password.edit | ProfileController@password | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-032 |
| RTE-033 | PUT | /account/password | account.password.update | ProfileController@updatePassword | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-032 |
| RTE-034 | GET | /admin/users | admin.users.index | AdminUserController@index | System Administrator | BR-027 |
| RTE-035 | POST | /admin/users | admin.users.store | AdminUserController@store | System Administrator | BR-027 |
| RTE-036 | PATCH | /admin/users/{user} | admin.users.update | AdminUserController@update | System Administrator | BR-027 |
| RTE-037 | PATCH | /admin/users/{user}/active | admin.users.active | AdminUserController@active | System Administrator | BR-027 |
| RTE-038 | GET | /admin/departments | admin.departments.index | AdminDirectoryController@departments | System Administrator | BR-028 |
| RTE-039 | GET | /admin/roles | admin.roles.index | AdminDirectoryController@roles | System Administrator | BR-025 |
| RTE-040 | GET | /reports | reports.index | ReportController@index | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-030 |
| RTE-041 | GET | /reports/export | reports.export | ReportController@export | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-030 |
| RTE-042 | GET | /notifications | notifications.index | NotificationController@index | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-029 |
| RTE-043 | PATCH | /notifications/{notification}/read | notifications.read | NotificationController@read | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-029 |
| RTE-044 | PATCH | /notifications/read-all | notifications.read-all | NotificationController@readAll | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-029 |
| RTE-045 | GET | /resources | resources.index | ResourceController@index | COMLAB, ISSO, System Administrator read-only | BR-023 |
| RTE-046 | POST | /resources | resources.store | ResourceController@store | Assigned source owner office | BR-023 |
| RTE-047 | PATCH | /resources/{resource} | resources.update | ResourceController@update | Assigned source owner office | BR-023 |
| RTE-048 | DELETE | /resources/{resource} | resources.destroy | ResourceController@destroy | Assigned source owner office | BR-023 |
| RTE-049 | POST | /schedule/blocks | schedule.blocks.store | ScheduleBlockController@store | COMLAB, ISSO | BR-024 |
| RTE-050 | POST | /requests/{request}/appeals | appeals.store | AppealController@store | Owner | BR-018 |
| RTE-051 | POST | /requests/{request}/appeal-resolution | appeals.resolve | AppealController@resolve | Source rejectingRole | BR-018 |
| RTE-052 | POST | /requests/{request}/revoke | requests.revoke | RequestActionController@revoke | Recorded approving role | BR-019 |
| RTE-053 | POST | /requests/{request}/items/{item}/release | items.release | EquipmentMovementController@release | Assigned manager | BR-021 |
| RTE-054 | POST | /requests/{request}/items/{item}/return | items.return | EquipmentMovementController@returnItem | Assigned manager | BR-021 |
| RTE-055 | GET | /admin/audit | admin.audit.index | AuditController@index | System Administrator | BR-035 |
| RTE-056 | GET | /admin/settings | admin.settings.edit | SettingsController@edit | System Administrator | BR-029 |
| RTE-057 | PATCH | /admin/settings | admin.settings.update | SettingsController@update | System Administrator | BR-029 |
| RTE-058 | GET | /requests/services/create | requests.services.create | ServiceRequestController@create | Student, Adviser | BR-004 |
| RTE-059 | POST | /requests/services | requests.services.store | ServiceRequestController@store | Student, Adviser | BR-004 |
| RTE-060 | GET | /account/signature | account.signature.edit | SignatureController@edit | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-033 |
| RTE-061 | PUT | /account/signature | account.signature.update | SignatureController@update | Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator | BR-033 |
| RTE-062 | POST | /requests/{request}/revision | requests.revision | RequestActionController@revision | Current canApprove role | BR-017 |
| RTE-063 | PATCH | /requests/{request}/classification | requests.classification.update | RequestActionController@classification | Adviser of same department pending Facility | BR-006 |
| RTE-064 | POST | /requests/{request}/complete-service | requests.services.complete | ServiceRequestController@complete | ISSO Lights and Sounds Personnel | BR-021 |
| RTE-065 | POST | /admin/users/{user}/password-recovery | admin.users.password-recovery | AdminUserController@sendRecovery | System Administrator | BR-027 |
| RTE-066 | GET | /requests/{request}/print | requests.print | RequestDocumentController@show | canDownload source predicate plus record visibility | BR-030 |
| RTE-067 | GET | /schedule | schedule.index | CalendarController@schedule | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | BR-031 |
| RTE-068 | GET | /equipment-accountability | equipment-accountability.index | EquipmentMovementController@index | COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | BR-021 |
| RTE-069 | GET | /equipment-incidents | equipment-incidents.index | EquipmentIncidentController@index | Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel | BR-022 |
| RTE-070 | GET | /appeals | appeals.index | AppealController@index | Student | BR-018 |

# Security requirements

## Real identity and account authorization

Replace demo-0 startup, any-password Login, Preview role selector, localStorage authority and fake reset/verification. Real Laravel sessions, password hashing/checking, email verification/recovery, active accounts, HTTPS/secure cookies, session regeneration on login and invalidation/CSRF regeneration on logout; rate-limit sensitive authentication routes. Registered Students from any of eight departments and administrator-created personnel with exactly one of11 roles; no public personnel role picker. Profile cannot self-promote. Unique normalized institutional email, assignment invariants on all writes. No raw password/token values in logs/documents/HTML.

Every protected GET/write/file/export/notification/calendar response must enforce source record scope and operation policy. Student/Adviser creation, manager owned resources, department Adviser/Dean scope, current stage and source status locks server-side. Admin all-read is not approve. Reject direct URL/HTTP bypass, identity/role/status mass-assignment, foreign signature/image attachment use, invalid transition and stale request version. Form Requests+Policies, CSRF all mutations, escaped Blade output, safe Eloquent bindings and fillable whitelists.

## Electronic approval/signature integrity

Preserve current UI password confirmation, documents, printed identity/role, signature preview, optional remarks and explicit per-action consent. Verify real current password on server; do not simply check length/nonempty or reuse login as consent. Recheck stage/role/ownership/status/version and availability under lock. Bind every included document/version/hash, signature image version, actual actor/account/role/department snapshot, action type, consent text/version, server time and result. Treat submission self-endorsement as an actual signed action with traceable chronology. Maintain immutable historical evidence; replacing profile image/name/role never rewrites it. Keep separate per-document bindings Facility/LOI/linked Equipment and manager item scope.

Source uploaded image is not cryptographic/legally accepted proof. Institution must confirm acceptable identity assurance, missing-image handling, reauthentication recency, document canonicalization/invalidation, audit tamper evidence and retention/privacy. No delegation/drawing/e-sign provider or legal certification is invented. Block affected signoff until ISS-003/009/011/012/020 resolved; electronic workflow itself is selected scope.

## Private files and safe output

Validate MIME/content/extension consistency, current source limits (documents1MiB PDF/PNG/JPEG; signature250KiB PNG/JPEG), random private nonexecutable storage, owner/record-authorized reads and safe content disposition/CSP. Source iframe dataURL not secure production storage. Bind hashes after canonical upload/document rendering; reject forged foreign image/version IDs. Escape all request/profile/report text, print HTML and spreadsheet formula prefixes in CSV. Never expose uploaded private signatures/LOI publicly or dump credentials in generated package.

## Atomicity, events and audit

Stable facility/resource/request locks, deterministic order shared by every writer, exact conflict/hybrid stock recheck, integer/remainder constraints, current stage/version and idempotency. Commit request/items/linked docs/approval/signature/physical movement/incident/stock/history atomically. Concurrent either-stage or parallel owner approval must not double-complete/repeat events. Invalid action fails explicitly, not unchanged success log. Notifications after commit; scheduler idempotent; database/network error rolls back and preserves safe inputs without SQL/secrets. Real MySQL concurrency tests, not sequential or SQLite substitutes.

Append server-identified actor/time/role/department/action/version/hash/reason/outcome and correlation data according to privacy policy. Restrict audit mutation/read permissions; retention/tamper design institutional decision. Real Firebase/Google integration configuration only after confirmation, private secrets environment-managed; no delivered/connected claim from preference field. Preserve existing target config/DB, no destructive migration commands or unnecessary secret changes.

# Functional acceptance scenarios

- TC-001 [BR-001]: GIVEN Support all eight departments, all 11 roles and five inventory-owning offices represented by the mounted application, including facilities, equipment, technical services, administration and reporting. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Authorize role/page/record operations using current source permissions; no department-wide reduction of scope.
- TC-002 [BR-002]: GIVEN Student and Adviser are the requesters array. Both may create Facility, Equipment and Service requests; no exclusive requester assignment exists or is required. Adviser/Dean departmental personnel assignments are a separate administration feature. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Authenticate an active Student or Adviser for every request create/draft/edit/resubmit path, then enforce ownership/editability and resource rules.
- TC-003 [BR-003]: GIVEN Nonmanager roles have Calendar; managers use Schedule. Calendar browsing does not itself grant submission. Ordinary create actions are limited to Student/Adviser, while COMLAB/ISSO have separate office scheduling actions. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Separate viewAvailability/createRequest/manageSchedule policies matching source; enforce on GET and mutation routes.
- TC-004 [BR-004]: GIVEN Student and Adviser may request equipment and technical services across the current eight-department scope. Active prototype login/registration is simulated, so real authenticated requester identity must replace demo entry. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Use Laravel auth and active-account policies; derive requester/department from the server, validate owned equipment and service availability.
- TC-005 [BR-005]: GIVEN Preserve submission and stage-approval confirmations, printed name/role, per-action password confirmation, explicit consent, applicable document list, signature preview and approval history. Current passwords are not verified and signatures are demo images/strings, not secure legal electronic signatures. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Implement authenticated electronic decisions, real password reauthentication, CSRF, server stage/record checks, version-bound immutable signature/consent evidence and atomic approval/history writes; institutional acceptance remains ISS-003.
- TC-006 [BR-006]: GIVEN Academic ISSO: VPAA→Adviser OR Dean→other item owners if any→ISSO→VPA. Non-Academic ISSO: Dean→other owners→ISSO→VPA. Academic COMLAB: VPAA→Adviser→Dean→other owners→COMLAB→VPA. Non-Academic COMLAB: Adviser→Dean→other owners→COMLAB→VPA. Standalone equipment: independent unique owner reviews. Service: Lights and Sounds role. Admin is not an approving authority. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Translate workflow/stageComplete/currentStage/canApprove exactly into tested server logic; preserve parallel/either conditions, combined office review and linked-parent approval authority.
- TC-007 [BR-007]: GIVEN saveRequest pre-records an applicable Adviser stage on every non-Draft Adviser Facility submission using the submission signature, name, timestamp and explicit consent. It does not add another stage. Academic requests still wait for VPAA; the Adviser stage may already be complete. Non-Academic ISSO has no Adviser stage. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Preserve applicable self-endorsement after real submission authentication/consent; record its actual chronological time even if later route stage; bind to the same document version and never invent an alternative reviewer.
- TC-008 [BR-008]: GIVEN Same facility, different request ID, existing type Facility, existing status Submitted/Pending Approval/Approved, and existing.start < proposed.end AND existing.end > proposed.start. Adjacent endpoints are allowed. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Lock the stable facility row inside a MySQL transaction, requery exact blocking statuses/strict overlap excluding self, then create/update atomically; all schedule writers use the same protocol.
- TC-009 [BR-009]: GIVEN Facility submissions must start 4–7 calendar days ahead using rounded local-noon date difference. Weekends and multi-day intervals are accepted. New requests cannot begin in the past. Campus timezone and DST/date normalization are not specified. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Enforce the source notice range and strict datetime ordering server-side; obtain campus timezone under ISS-010, without inventing holidays or opening hours.
- TC-010 [BR-010]: GIVEN Facility submission requires LOI filename, with optional floor plan; linked equipment shares the one LOI but remains a separate document. Standalone equipment needs no LOI. Upload MIME PDF/PNG/JPEG, maximum 1 MiB. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Replace filename/dataURL presence with validated authorized private attachment references; preserve limits and UI. Exact original institutional print layouts and retention remain ISS-011/003.
- TC-011 [BR-011]: GIVEN Nonblank title/purpose, end > start, new requests cannot begin before localNow. Draft bypasses validate. Existing equipment edits may bypass past-date check. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Separate draft and submission Form Requests; explicit integer/positive quantities and immutable identity.
- TC-012 [BR-012]: GIVEN COMLAB, ISSO, Properties Personnel, GS Supervisor and ISSO Lights and Sounds Personnel own inventory as catalogued. COMLAB/ISSO own facilities; Lights and Sounds also owns separately scheduled technical services. Multi-office item requests are supported. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Enforce server resource-owner relationships and owner-scoped item actions exactly; no invented offices, no moving Chairs from GS or Big Projector from ISSO.
- TC-013 [BR-013]: GIVEN Exclude parentId children. Borrowed=sum(released-returned-lost) across all statuses and dates. Reserved=sum(max(0,quantity-released)) on Submitted/Pending Approval/Approved, with optional strict date overlap. Available=max(0,total-unavailable-borrowed-reserved). Without dates, reservations aggregate all periods. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Preserve hybrid semantics using canonical requests and deterministic resource-row locks. Prevent concurrent over-allocation; expose corrupt negative balances instead of relying on max(0) to conceal them. Resolve cross-view defects, not the already-selected baseline.
- TC-014 [BR-014]: GIVEN Facility with items creates a separate -EQ child with shared activity/schedule and one LOI. Parent items are canonical for stock; direct child canApprove is false. Parent mutation copies selected child fields; incomplete synchronization is a defect. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Use one transaction, canonical parent allocation, separate document identities and version/signature records; prevent double count and synchronize all intended mirrored fields. See DEF-003.
- TC-015 [BR-015]: GIVEN Own request editable Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals. Appeal Pending alone does not unlock. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Enforce canEdit ownership and status/approval-count rules on the server; retain source stages by baseline, but obtain document-version invalidation decision before revisions can produce stale signed evidence.
- TC-016 [BR-016]: GIVEN Owner, status Draft/Submitted/Pending Approval/Approved/Returned for Revision and no released units outstanding after lost subtraction; reason >=8 UI characters. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Confirm cancellation policy; lock request/allocations, append audit and free confirmed unissued reservations atomically.
- TC-017 [BR-017]: GIVEN Only a current canApprove role may reject or request revision; reason required. Rejection records rejectingRole. Existing approvals remain in the source object on revision. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Enforce stage/scope/status and minimum reason in a locked transaction, append actor/time/history; do not silently change stage-retention rules. Version/invalidation ambiguity is ISS-012/020.
- TC-018 [BR-018]: GIVEN Own Rejected request can enter Appeal Pending. A user matching rejectingRole can authorize Returned for Revision or deny back to Rejected. Appeal Pending alone never unlocks editing. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Implement source role-scoped appeal handling with recorded individual actor and append-only resolution history; delegation/person-specific institutional rules remain open without inventing them.
- TC-019 [BR-019]: GIVEN Approved requests may be revoked with reason by an actor whose role appears in recorded approvals. Reserved unissued quantities free; physically issued quantities remain borrowed until returned/lost. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Preserve role-based source authority and actor audit; transact status/allocations/history. Outstanding issued stock cannot disappear on revocation.
- TC-020 [BR-020]: GIVEN Submitted/Pending Approval become Expired when request.end < localNow on load or a 60-second browser timer. Timer adds requester notification, load does not. There is no separate pending-hold timeout or pre-event review deadline rule. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Implement current end-based expiry with idempotent scheduler and mutation/read guards; confirm notification consistency/timezone. Do not invent an earlier timeout. Facility completion remains ISS-015.
- TC-021 [BR-021]: GIVEN Assigned managers release only Approved requests. Partial release/return supported. Good/Damaged return increases returned; Lost increases lost, not returned. All item quantities fully issued and physically returned completes standalone Equipment. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Require owned items, real actor, current status and positive integer <= remainder; atomically update movement/item/request and optional incident. Loss prevents the source completion predicate.
- TC-022 [BR-022]: GIVEN Damaged/Lost incident increases resource.unavailable by quantity. Lost units are excluded from borrowed. No fines, payments or financial penalties. Reports currently disagree on lost subtraction. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Keep incident workflow, atomic stock/movement/event updates and no financial features; fix inconsistent counters under DEF-004. Recovery/repair-to-stock rules are absent, not invented.
- TC-023 [BR-023]: GIVEN Owned manager only. Total equipment >= borrowed+reserved+unavailable. Referenced/history equipment cannot be removed, deactivate instead. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Enforce assigned owner on all ResourcePolicy mutations, reference protection and total >= borrowed+reserved+unavailable under resource locks.
- TC-024 [BR-024]: GIVEN COMLAB/ISSO can record Approved Facility schedule blocks with Institutional priority or Unavailable kind, only conflict-free periods; priorities do not displace existing bookings. External reservation import is absent. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Validate active available owned facility and interval in a locked transaction, no requester-stage approval or forged school-wide override. External booking completeness remains ISS-007.
- TC-025 [BR-025]: GIVEN Student own; Adviser/Dean own OR same-department Facility/linked Equipment; VPAA Academic Facility only; VPA Facility/linked Equipment; managers owned facility/item/service; System Administrator all. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Use equivalent server queries and per-record policies for pages, exports, files, notifications and actions. Admin read access never grants electronic approval authority.
- TC-026 [BR-026]: GIVEN Prototype starts demo-0 authenticated-looking. Login only validates email suffix and HTML password length then opens Student demo. Role switcher selects active role. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Replace demo entry and role selector with Laravel auth, hashed passwords, verification/recovery, active accounts and secure session regeneration; retain all 11 real role dashboards.
- TC-027 [BR-027]: GIVEN Admin creates/edits personnel accounts with exactly one role. Duplicate email and duplicate active Adviser/Dean per department rejected in form save. Activate button bypasses duplicate-assignment validation; directory lookup may choose inactive first match. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Preserve departmental Adviser/Dean assignment via User Management; enforce active-assignment invariant on every mutation and choose the designated active assignment consistently; no new requester designation feature.
- TC-028 [BR-028]: GIVEN Department | Account | Designated Adviser | Designated Dean. Account is numeric count of all users matching department, including inactive users. Eight rows per page. Names use first matching role/department with demo fallback in prototype. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Use all-account department counts, not active-only; preserve column order and numeric-only display. Production uses actual assignment/missing-assignment copy, never fabricated demo people.
- TC-029 [BR-029]: GIVEN Current role/account/request scoping, unread count, history, dropdown, mark-one/all read and request links are intended. Reminder examples, Firebase delivery and Google Calendar synchronization are not connected. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Persist scoped notifications and read state; generate transaction events after commit. Real push/sync providers, consent, tokens and precise reminder deadlines need ISS-018 confirmation; no false connected state.
- TC-030 [BR-030]: GIVEN Preserve role-scoped Facility/Equipment reports, Lights and Sounds service reports, filters, counts/charts, CSV and browser Print/Save-as-PDF. Demo counters are not certified utilization statistics. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Use shared authorized queries for matching UI/export data, escape print output, neutralize CSV formulas, fix known lost/metric defects without inventing new analytics.
- TC-031 [BR-031]: GIVEN Calendar includes Submitted/Pending Approval/Approved/Completed after excluded-status filter. Unrelated details anonymized. Five managers have Schedule not Calendar. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Server-side redacted calendar DTOs; preserve current event visibility, fix Confirmed filter/Completed display mismatch as documented recommendation without making Completed a blocking status.
- TC-032 [BR-032]: GIVEN Profile updates name and push preference locally; email/role/department readonly. Password success only compares confirmation; never verifies current password. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Persist permitted name/push preference, preserve email/role/department readonly in self profile, implement real current-password verification and password broker; no self-promotion.
- TC-033 [BR-033]: GIVEN Own PNG/JPEG upload/replace up to 250 KiB; no drawing/delegation. Preview stored per account, and every submission/approval asks password+explicit consent. Demo image/string is not cryptographic signature proof. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Preserve signature UI; private validated storage, current-password check, signer identity, action/document-version hashes, immutable consent/signature event, protected audit and historical image/version retention. Institutional legal/retention standards remain ISS-003.
- TC-034 [BR-034]: GIVEN Use the exact current 6 Facility, 26 Equipment and 3 Service definitions and ownership as the catalog baseline. Names and seed quantities are extracted demonstration data, not a physical stock audit. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Do not invent Laptops or alternative office owners from superseded examples. Confirm real deployment counts/capacities and asset identity before operational seeding; keep test fixtures isolated.
- TC-035 [BR-035]: GIVEN Single localStorage DemoState, shallow load validation, fallback seed, storage failure warning. No API, MySQL, session, queue or backend. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Eloquent/MySQL transactions, server validation; do not import personal device data blindly.
- TC-036 [BR-036]: GIVEN Date.now IDs, nontransactional local state and no storage-event listener/idempotency. Final approval does not recheck conflict/stock. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Stable IDs, idempotency/optimistic version checks and deterministic locks; revalidate on all allocation transitions.
- TC-037 [BR-037]: GIVEN Current document lists are explicit, but no approved retention, legal/institutional signature acceptance, document-version invalidation, delegation or tamper-evident storage policy is supplied. Current VPAA/VPA routes themselves are selected and not blocked by an alternative final-role hierarchy. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Implement secure electronic evidence design provisionally; obtain institutional signature/evidence/retention/versioning requirements before production signoff. No invented Admin approval branch.
- TC-038 [BR-038]: GIVEN Updated ERD, SQL schema and Laravel repository are not supplied. Current source determines functional requirements; all relational models/columns/constraints/migrations remain PROVISIONAL pending updated schema review. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Use DATABASE_REQUIREMENTS.md and its JSON as requirements, not approved DDL. Reconcile supplied updated ERD with owner/source and report mismatches; never run destructive migrations.
- TC-039 [BR-039]: GIVEN Source includes focus trap, dialog escape/restore, tab arrows, semantic controls. Logo has 10px copy and calendar toolbar arrows 30px wide. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Preserve screenshot baseline; document/accessibility corrections separately with owner approval; test keyboard and contrast.
- TC-040 [BR-040]: GIVEN App.tsx default App is not mounted. Only Icon,Logo,Campus,CalendarView reused. Legacy manual guide, Google button, equipment catalog and 2025 samples must not become new approved scope. WHEN Perform the stated source operation as an eligible actor, then attempt it as a disallowed role or foreign-record actor through direct GET/POST/PATCH requests. THEN Convert reused exports, archive legacy specs without silently resurrecting screens.
- TC-041 [BR-008]: GIVEN Two confirmed intervals 09:00–10:00 and proposed10:00–11:00 for same facility. WHEN Submit second request under confirmed interval policy. THEN No interval conflict under prototype strict inequalities.
- TC-042 [BR-008]: GIVEN Existing09:00–12:00 and proposed10:00–11:00, same facility. WHEN POST request bypassing frontend check. THEN Server rejects overlap with validation response; no request/hold committed.
- TC-043 [BR-036]: GIVEN Two independent DB connections target same free facility/time. WHEN Submit simultaneously behind a barrier. THEN Exactly one allocation wins under confirmed first-come policy; other conflict; transaction rollback complete.
- TC-044 [BR-013]: GIVEN Stock2; two actors each request2 for same interval. WHEN Simultaneous submission on separate DB connections. THEN Total active allocation <=2; one loser gets useful error, no negative stock.
- TC-045 [BR-011]: GIVEN Authenticated Student from any current department; active item. WHEN POST quantity -1,0,1.5,string,NaN,huge or unknown ID. THEN Reject invalid or unavailable quantity with no partial rows.
- TC-046 [BR-025]: GIVEN Requester owns A not B. WHEN POST requester_id of other user, role=Admin, approvals payload, arbitrary status=Approved. THEN Ignore forbidden fields/403; identity server-derived; mass assignment cannot bypass workflow.
- TC-047 [BR-035]: GIVEN Authenticated session and valid form record. WHEN Submit state-changing HTTP without valid token. THEN Reject without any state mutation.
- TC-048 [BR-026]: GIVEN Real user registered in test DB. WHEN Login then logout; use old session; change password with wrong current password. THEN Session regenerated on login, invalidated logout, old session unusable, wrong current password rejected.
- TC-049 [BR-024]: GIVEN School office has an external confirmed reservation not entered. WHEN View calendar. THEN Do not claim guaranteed complete school availability; after approved external-entry integration booking must block.
- TC-050 [BR-014]: GIVEN Parent equipment quantity4 and child mirroring4. WHEN Calculate stock and cancel under confirmed linked policy. THEN Reserve4 not8, atomic release once, parent/child states coherent.
- TC-051 [BR-022]: GIVEN Released3,returned1,lost1;total10,unavailable1. WHEN Compute stock, attempt return2, record permitted loss. THEN Outstanding1; over-return rejected; loss not counted returned; incident/stock update atomic.
- TC-052 [BR-030]: GIVEN Activity contains HTML script-like text and spreadsheet = formula prefix. WHEN Render and export. THEN Blade escapes HTML; no scripts execute; CSV neutralizes formulas while preserving readable values.
- TC-053 [BR-010]: GIVEN Valid actor; uploaded PHP disguised as .jpg or over limit or foreign attachment URL. WHEN Upload/read attachment directly. THEN Server MIME/content and size validation; private storage, no executable files, foreign read forbidden.
- TC-054 [BR-036]: GIVEN Form opened while free, another user obtains allocation. WHEN Submit stale form. THEN Transaction recheck rejects stale allocation; entered values retained.
- TC-055 [BR-036]: GIVEN Valid create form with same idempotency key. WHEN Double click and retry request after network uncertainty. THEN One request/allocation/event only.
- TC-056 [BR-027]: GIVEN Existing active Adviser; inactive second Adviser in same department. WHEN Activate second account using direct endpoint. THEN Confirmed assignment uniqueness enforced, unlike prototype activate-button bypass.
- TC-057 [BR-028]: GIVEN Three department accounts, one inactive. WHEN Open Department Management. THEN Account shows numeric 3, including inactive account; designated active Adviser/Dean is consistent with the personnel assignment relationship; no accounts created suffix.
- TC-058 [BR-031]: GIVEN Unrelated private activity in calendar. WHEN Request calendar JSON and request-detail URL as other Student. THEN JSON redacts activity title/purpose; detail denies; no client-only secrecy.
- TC-059 [BR-020]: GIVEN Pending request past approved expiry moment. WHEN Run scheduler twice and read requests/calendar. THEN One status transition and intended notification; no duplicate event; all views agree.
- TC-060 [BR-015]: GIVEN Rejected request with appeal, or recorded stages with date edit. WHEN Attempt edit or authorize revision. THEN No unlock from Appeal Pending alone; do not implement stage invalidation rules until approved.
- TC-061 [BR-035]: GIVEN Transaction creates request/items/hold/event. WHEN Inject exception before commit. THEN No partial data; safe retry; user sees useful error without SQL/secrets.
- TC-062 [BR-023]: GIVEN Resource deactivated while request form open. WHEN Submit or record release directly. THEN Server rechecks active/owner constraints and rejects invalid allocation.
- TC-063 [BR-025]: GIVEN Each of11 source roles selected; source role policy selected by Option A. WHEN Visit each source nav page. THEN Every current source role has its exact navigation/record scope; unrelated role/record mutation URLs denied server-side, without reducing department or office scope.
- TC-064 [BR-039]: GIVEN Matching1440x900,1366x768,1024x768,768x1024,390x844 viewports. WHEN Tab/ShiftTab through page and dialog; Escape; Arrow/Home/End tabs; resize. THEN Preserved layout, focus visible, modal trapped/restored, tables scroll; approved fixes logged separately.
- TC-065 [BR-005]: GIVEN Authenticated current reviewer; private own signature version; correct current document version. WHEN Submit Approve with wrong password, missing consent, another user signature ID, or stale version. THEN Reject without approval/status/signature/stock mutation; correct password+consent creates atomic evidence and advances only the source stage.
- TC-066 [BR-007]: GIVEN Adviser submits Academic/Non-Academic Facility requests for ISSO and COMLAB, plus Equipment and Service controls. WHEN Confirm real signed submission or Save Draft. THEN Pre-record applicable Adviser stage only for non-Draft Facility route containing Adviser; keep Academic VPAA as first incomplete stage; never introduce alternate reviewer or standalone-equipment self-approval.
- TC-067 [BR-017]: GIVEN Approved service and invalid Pending/Cancelled variants; wrong-stage reviewer. WHEN Call service completion/reject/revision/cancel endpoints directly, including stale repeats. THEN Only valid source status/role transitions succeed; invalid calls reject explicitly, no unchanged-success audit or duplicate event.
- TC-068 [BR-009]: GIVEN Owner-confirmed campus timezone, local midnight boundary and 3/4/7/8-day future starts. WHEN Create/update Facility interval and open dashboard/calendar from a different browser timezone. THEN Preserve 4–7 campus-calendar-day notice and consistent instant ordering/display; no UTC-slice discrepancy or invented holiday restriction.
- TC-069 [BR-011]: GIVEN Same service overlapping Draft/Submitted/Pending/Approved/Returned/Rejected/Appeal/Cancelled/Revoked/Expired/Completed fixtures. WHEN Run service validation and compare calendar representation. THEN Record exact source exclusion only Rejected/Cancelled/Completed; mark any intended correction pending ISS-006/DEF-009 decision, not automatically reuse Facility status set.
- TC-070 [BR-030]: GIVEN Partial issued/returned/lost quantities, active resource with zero stock, mixed Approved/nonapproved records. WHEN Open dashboards, accountability, reports and utilization. THEN Physical outstanding uses released-returned-lost, source label/calculation defects explicitly resolved; counts and exports agree on declared query subset, no certified-utilization claim.
- TC-071 [BR-031]: GIVEN Full resource names and Completed event with Confirmed display, resource added/deactivated while page open. WHEN Toggle view/resource/Confirmed filter. THEN Use consistent resource palette and refreshed filter choices; preserve Completed nonblocking conflict semantics; approved display correction documented.
- TC-072 [BR-026]: GIVEN Production environment with real users across all11 roles. WHEN Visit public and authenticated pages, attempt spoofed role/session/localStorage inputs. THEN No preview role selector, state testing controls, demo credentials or Explore demo access; actual session role determines dashboard; local data cannot authorize.
- TC-073 [BR-033]: GIVEN Action signed with signature version1 and document version1. WHEN Replace profile signature, edit document under policy, then inspect old approval/audit. THEN Old evidence retains actor/time/consent and original signature/document hash; cannot silently adopt new image or changed content; invalidation follows resolved policy.
- TC-074 [BR-006]: GIVEN Academic ISSO after VPAA at Adviser OR Dean; separate standalone multi-owner stage. WHEN Two eligible actors concurrently approve either stage, then independent owners approve in reverse order. THEN Either stage completes once with auditable accepted/duplicate policy; owners independent not hierarchical, one owner never approves another items, no duplicate status event.
- TC-075 [BR-027]: GIVEN Two simultaneous requests attempt active Adviser assignment in same department. WHEN Create/edit/reactivate via separate HTTP clients. THEN At most one active assignment survives with useful validation; account counts remain all-users count and history references preserved.
- TC-076 [BR-019]: GIVEN Approved request with released3,returned1,lost1 and recorded approval role. WHEN Authorized role revokes, then query all dashboards and availability. THEN Unissued reservations free; physical outstanding1 remains counted, loss remains unavailable, histories and signature evidence retained.
# Open issues, resolved scope and defect register

## Reassessment summary

Four original issues fully resolved (ISS-001/002/004/008); six partially resolved (ISS-003/006/007/009/010/011); eleven remain unresolved (ISS-005/012…021). Source scope/routing/algorithms are not awaiting historical permission. The remaining questions concern production schema, institution/security/evidence, omitted policies and actual defects. Severity is feature-specific; not every issue blocks every phase. ISS-005 blocks final schema integration; production electronic signing cannot be certified before its institutional/security requirements.

| ID | Issue | Reassessment | Severity | Current baseline / remaining question |
| --- | --- | --- | --- | --- |
| ISS-001 | Eight-department scope | RESOLVED | None | All eight current departments and department administration are selected by Option A. No remaining scope question. Preserve catalog and record scoping. |
| ISS-002 | Role-based requesting and personnel designation | RESOLVED | None | Student and Adviser may submit Facility/Equipment/Service. User Management assigns departmental Adviser/Dean; no requester exclusivity applies. No missing requester-designation module. |
| ISS-003 | Electronic approval and signature integrity | PARTIALLY RESOLVED | Production signoff blocker | Electronic decisions/signature UI are selected; current password checks and signature evidence are simulated. Which institutional acceptance, signature retention, identity assurance, reauthentication recency, tamper-evidence and document-version policies are required? |
| ISS-004 | VPAA/VPA source routing | RESOLVED | None | All workflow() routes, independent/either stages and Admin non-approval are selected. No alternative final-role branch is required. Revision/version implications remain ISS-012/020. |
| ISS-005 | Updated ERD/SQL and Laravel repository absent | UNRESOLVED | Implementation blocker | All entities/relationships/constraints/routes remain provisional. Supply the updated ERD, SQL schema, existing Laravel repository and PHP/Laravel version constraints. |
| ISS-006 | Hybrid allocation accepted; integrity edge cases remain | PARTIALLY RESOLVED | Affected feature blocker | Source global borrowed + date-overlap reserved calculation is selected, including all-status physical loans and parent-only canonical stock. Confirm treatment of overdue/damaged/lost unresolved balances, repair recovery, and counter corrections; no change to baseline formula without decision. |
| ISS-007 | Availability baseline and external reservations | PARTIALLY RESOLVED | Production completeness blocker | Submitted/Pending Approval/Approved strict overlaps block; adjacent endpoints allowed; end-based pending expiry exists. External booking coverage and earlier timeout absent. Who records external bookings, must that be comprehensive, and is any pending hold timeout earlier than activity end intended? |
| ISS-008 | Five-office ownership and technical services | RESOLVED | None | Current resource owner catalog, all five offices and technical service modules selected. No ownership-scope question remains; deployment inventory counts still require real verification. |
| ISS-009 | Adviser self-endorsement evidence | PARTIALLY RESOLVED | Affected feature blocker | Applicable non-Draft Adviser Facility submission pre-records Adviser stage with submission consent; preserve behavior, no alternative reviewer. How should resubmission/version changes invalidate or retain the already recorded submission and self-endorsement evidence? |
| ISS-010 | Time normalization and supported schedules | PARTIALLY RESOLVED | Affected feature blocker | 4–7 calendar days, multi-day/weekend support selected; campus timezone/normalization not specified. Confirm campus timezone and server normalization; do not invent holidays or operating hours. |
| ISS-011 | Attachments and original print layouts | PARTIALLY RESOLVED | Production signoff blocker | LOI required, floor plan optional, linked single LOI, MIME/size limits selected. Original institutional paper layouts/retention unavailable. Provide original form templates and approved retention/access policy; are exact institutional print placements required? |
| ISS-012 | Revision/classification changes and signed evidence | UNRESOLVED | Affected feature blocker | Appeals/revocation/revisions are in scope. Source retains approvals after edits, and classification changes reuse stage keys. Which edits invalidate which signed document versions/stages, and may role-equivalent personnel resolve an appeal when the original actor changes? |
| ISS-013 | Cancellation and edit-based rescheduling edge cases | UNRESOLVED | Non-blocking | Cancellation guard/reason and existing edit permissions are selected. There is no dedicated reschedule action or extra cutoff. When permitted edit changes dates or linked items, which existing holds/documents/consents must be replaced or invalidated? |
| ISS-014 | Release, incidents and repair recovery | UNRESOLVED | Affected feature blocker | Partial release/return/loss/damage workflow selected. Repair/recovery to available stock and facility completion remain absent. How is damaged stock repaired or recovered, and how do partial/lost units affect final completion? |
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

## ISS-004 — VPAA/VPA source routing

**RESOLVED**, severity **None**; related BR-006. Existing/selected behavior: All workflow() routes, independent/either stages and Admin non-approval are selected.

Remaining owner/institution question: No alternative final-role branch is required. Revision/version implications remain ISS-012/020.

Implementation guidance: Implement exact workflow() with server policies, not a generic approval hierarchy.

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

## ISS-014 — Release, incidents and repair recovery

**UNRESOLVED**, severity **Affected feature blocker**; related BR-021. Existing/selected behavior: Partial release/return/loss/damage workflow selected. Repair/recovery to available stock and facility completion remain absent.

Remaining owner/institution question: How is damaged stock repaired or recovered, and how do partial/lost units affect final completion?

Implementation guidance: Keep source loss/return predicate; transaction-safe movement history, no fines; do not invent recovery or replacement workflow.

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

# Phases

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

Output/acceptance: Atomic physical balances,owned actions,no doublecount,expiry idempotency; no invented fines/recovery/completion.. Test this phase before proceeding; follow approved repository workflow and never reset approved DB data.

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


# State, interaction and cross-module conversion contract

Preserve exact source events,forms and predicates in the appendix below plus interaction/condition/field/state manifests.81useState declarations,15form definitions,125input/select/textarea definitions,262JSXeventbinding sites and913if/ternary/ANDpredicates are extraction counts,not executed UI coverage. Transient sidebar/modal/tab/view/password-visibility/review state remains JavaScript; filters/page/calendar anchor can be URL query; real identity/session server-side; domain records MySQL; permissions/stages/availability/counts server-derived. No arbitrary preview role/client userId/localStorage controls authorization.

Source navigate resets open/edit/sidebar/notice/dropdown/demo state; real target uses named routes/PRG. Request form defaults+5days09–12 AcademicDraft; validation4–7calendar days and strict interval/stock rules; Signconfirm currently stale-availability unsafe and must recheck under transaction. Linkedparentcanonical stock,separate childdocument. currentStage firstincomplete;eitherone,parallelall;self-endorsement pre-recorded applicable stage. Revision/classification currently retain approvals; secure invalidation decision remains open,not permission for stale signing. Rejectedownerappeals,rejectingRoleresolution,Approvedrecordedrolerevocation,owner eligiblecancel and LSservicecompletion preserved with missingstatusguard corrected.

Every related committed change refreshes canonical scoped dashboard/queues/detail/calendar/stock/report/notification readmodels. Private uploads replace dataURLs; signatures need immutable oldversions after profile change. Report filters drive same counts/charts/table/export; native browserprintPDF acceptable. No sorting/recurrence/drag-drop/autonomous approval/delegation/fines/newmodules invented. Source public/role/demo controls and old defaultApp are not production interfaces to resurrect.

# Visual acceptance and evidence

Use03/04/05/06/design-tokens plus exact source. Match1440×900,1366×768,1024×768,768×1024,390×844 with same data,role,time,zoom,font and scroll/dialog state. Custommd800px(not768),lg1024,xl1280. Sidebar256px,headerstickymin80,mainmax1450px/20→32padding,cards22pxradius,p20→24,controls44minheight8radius,modalmax768/90dvh,p24,radius24. Calendarweeklymin1050,daily420,monthly770,84pxhour,308pxsideatxl. InterGoogle400/500/600/700/800,body14/20,caption12/16,h130/36semibold;green#285e45,#254633,#dce6d7,#f7f9f3. OriginalcustomSVGstroke1.6,notLucide;currentcampus.jpg libraryinterior andfaviconAG-like monogram preserved pendingassetdecision. No screenshotcapturemadebythishandoff;capturechecklistprovided. Compare all intended screen states,keyboardfocus,tablescroll,modals,calendarandroleconditions;logdeviations,neverclaimpixelperfectwithoutcomparison.

# Mandatory implementation/protection instructions

- Preserve current eight departments,11roles,fiveowner offices,production-intended pages,all source workflows/permissions/resources and design. Scope not reduced by historical proposal. Do not expand into additional modules or substitute generic reservation behavior.
- Preserve electronic approvals/signatures,VPAA/VPA and applicableAdviserself-endorsement; implement real identity,password/consent,versionedsecureevidenceand audit,not any-passworddemo decisions. Do not invent alternate reviewer,Adminapproval or delegation.
- RealLaravel authentication/authorization,MySQLpersistence,servervalidationanddirectGET/HTTPprotection. Transactions/currentrechecks/idempotency/recordlocks prevent simultaneous interval/quantity failures. No frontend-onlysecurity or fakebackend completion.
- Replace demonstration banners,Previewroles,testingstatecontrols,sampleaccounts/reservations/hardcodedstatistics,localpersistedmocks/email/reset/signing/notification simulations. Do not mistake intended UI screenshots forproductionarchitecture. Preserve genuine empty/loading/error/success UX without testselector.
- Database structures remain PROVISIONAL. Reconcile existingtarget/updatedERD before migrations. No destructivecommands,deletedmigrations/records,unjustifiedworkingfunctionalityoverwrites,unnecessarysecretchangesorcredentialexposure. Read and preserve existingLaravelconfiguration.
- Identifygenuinepolicy/schema/institutionambiguities beforeaffectedimplementation. Do not silentlycopydefects or silentlychoosenewbusinessrules; recordedtechnicalsecurityfixespreserveintendedbehavior anddecisionlog.
- Use understandableLaravelMVC/Blade/Eloquent/FormRequests/Policies/reusablecomponents andsmallJS,notunnecessarypackages/SPA/APIlayers. Explainretained/replaceddependenciesbasedonactualtargetarchitecture.
- Afterownerapproval,implementphasebyphaseandtesteach. VerifyDBpersistence,roleandrecordscope,valid/invalidstatusactions,actualMySQLconcurrency,signeddocumenttamper/versionhistory and visual/accessibilityparity. EveryapprovedINTbindingneedsverification,withdemo/legacyexclusionsexplicit.
- Reportallcreated/modifiedfiles,assumptions/blockers,actualcommands/results,setup/run/config/testinginstructionswithoutcredentials,remaininglimitationsanduntestedfeatures. No unsupportedcompletion/security/legal/fidelityclaims.

# Self-contained original source evidence appendix

This exact source preserves all original controls,conditions,fields,state,handlers and design values for independent review. It is read-only evidence. Do not paste demo security/storage mechanisms into Laravel. The current owner decision and production safeguards above govern conversion.

## Original `src/App.tsx`

```tsx
import { useEffect, useRef, useState, type FormEvent, type ReactNode } from 'react';

type EquipmentItem = { name: string; quantity: number };
type Request = {
  name: string; venue: string; date: string; time: string; status: string;
  endDate?: string;
  equipment?: EquipmentItem[];
  contact?: string;
  purpose?: string;
  participants?: number;
};
const equipmentCatalog = [
  { name: 'Projector', category: 'Presentation', limit: 4 },
  { name: 'Microphone', category: 'Audio', limit: 8 },
  { name: 'Portable speaker', category: 'Audio', limit: 4 },
  { name: 'Extension cord', category: 'Accessories', limit: 12 },
  { name: 'Folding table', category: 'Furniture', limit: 10 },
  { name: 'Chair', category: 'Furniture', limit: 100 },
];
const initialRequests: Request[] = [
  { name: 'Student Leadership Forum', venue: 'AVR', date: '2025-10-09', time: '1:00 PM – 2:00 PM', status: 'For Review' },
  { name: 'Basketball Training', venue: 'GYM', date: '2025-10-08', time: '3:00 PM – 5:00 PM', status: 'Submitted' },
  { name: 'Digital Design Workshop', venue: 'COMLAB-1', date: '2025-10-20', time: '1:00 PM – 5:00 PM', status: 'For Review' },
];
const venues = ['AVR', 'GYM', 'COMLAB-1', 'COMLAB-2'];
export function Icon({ name, className = '' }: { name: string; className?: string }) {
  const paths: Record<string, ReactNode> = {
    grid: <><rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /></>,
    calendar: <><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M7 3v4m10-4v4M3 11h18m-13 4h3m3 0h3m-9 3h3" /></>,
    check: <><circle cx="12" cy="12" r="9" /><path d="m8 12 3 3 5-6" /></>,
    file: <><path d="M14 3H5v18h14V8zM14 3v6h5M8 13h8m-8 4h5" /></>,
    building: <><path d="M4 21V6l8-3 8 3v15M2 21h20M8 8v2m4-2v2m4-2v2M8 13v2m4-2v2m4-2v2m-6 6v-3h4v3" /></>,
    search: <><circle cx="10" cy="10" r="6" /><path d="m15 15 5 5" /></>,
    bell: <><path d="M5 17h14l-2-4V9a5 5 0 0 0-10 0v4zM10 21h4" /></>,
    arrow: <path d="M5 12h14m-6-6 6 6-6 6" />,
    logout: <><path d="M10 4H4v16h6m4-13 5 5-5 5M8 12h11" /></>,
    menu: <path d="M4 6h16M4 12h16M4 18h16" />,
    shield: <><path d="m12 3 9 4v6c0 5-9 8-9 8s-9-3-9-8V7z" /><path d="m8 12 3 3 5-6" /></>,
  };
  return <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" className={`h-5 w-5 shrink-0 ${className}`}>{paths[name] || paths.file}</svg>;
}
export function Logo({ light = false }: { light?: boolean }) {
  return <div className={`flex items-center gap-2 ${light ? 'text-white' : 'text-[#285e45]'}`}><span className="flex h-11 w-11 items-center justify-center rounded-full border-2 border-current"><Icon name="building" className="h-7 w-7" /></span><div><div className="text-[10px] leading-4">Divine Word College of Calapan</div><div className="text-xl font-extrabold leading-5 tracking-tight">SPACE PASS</div></div></div>;
}
export function Campus({ className = '' }: { className?: string }) {
  const [failed, setFailed] = useState(false);
  return failed ? <div className={`bg-[#78968a] ${className}`}><svg viewBox="0 0 600 500" role="img" aria-label="Campus building illustration" className="h-full w-full"><path fill="#dce5d9" d="M70 130h460v300H70z" /><path fill="#476b58" d="M50 110h500v30H50zM250 50h100v380H250z" />{[100, 170, 380, 450].map(x => <path key={x} fill="#78968a" d={`M${x} 170h35v170h-35z`} />)}</svg></div> : <img src="/assets/campus.jpg" alt="College campus and grounds" onError={() => setFailed(true)} className={`object-cover ${className}`} />;
}
const button = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#285e45] px-5 text-sm font-semibold text-white transition hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#77968a] focus-visible:ring-offset-2';
const input = 'min-h-11 w-full rounded-lg border border-[#a6b8ac] bg-white px-3 text-sm outline-none focus:ring-2 focus:ring-[#59866c]';
function Field({ label, children }: { label: string; children: ReactNode }) {
  return <label className="block text-sm font-medium text-[#294738]"><span className="mb-1.5 block">{label}</span>{children}</label>;
}
function RequestDates({ equipment = false }: { equipment?: boolean }) {
  const [startDate, setStartDate] = useState('');
  const [endDate, setEndDate] = useState('');
  const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  return <div className="grid gap-4 md:col-span-2 md:grid-cols-2">
    <Field label={equipment ? 'Borrowing start date' : 'Activity start date'}>
      <input name="date" type="date" required min={today} value={startDate}
        onChange={e => { setStartDate(e.target.value); if (endDate && endDate < e.target.value) setEndDate(''); }}
        className={input} />
    </Field>
    <Field label={equipment ? 'Borrowing end date' : 'Activity end date'}>
      <input name="endDate" type="date" required min={startDate || today} value={endDate}
        onChange={e => setEndDate(e.target.value)} className={input} />
    </Field>
  </div>;
}
function invalidPeriod(data: FormData) {
  const startDate = String(data.get('date'));
  const endDate = String(data.get('endDate'));
  return endDate < startDate || (endDate === startDate && String(data.get('end')) <= String(data.get('start')));
}
function RequestSchedule({ request }: { request: Request }) {
  const format = (date: string) => new Date(`${date}T12:00:00`).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
  const multiDay = request.endDate && request.endDate !== request.date;
  const [startTime, endTime] = request.time.split(' – ');
  return <span>{format(request.date)}{multiDay
    ? <> · {startTime}<span className="mt-1 block">to {format(request.endDate!)} · {endTime}</span></>
    : <> · {request.time}</>}</span>;
}
const facilityColors = [
  'border-[#69a581] bg-[#e2f2e7] text-[#245a3c]',
  'border-[#8d79bc] bg-[#eee8fa] text-[#553981]',
  'border-[#46a1b3] bg-[#e0f2f7] text-[#216273]',
  'border-[#c99148] bg-[#fff0da] text-[#79501e]',
];
function ScheduleTimeline({ days, requests, onSelect, todayNavigation, resourceNames = venues }: {
  days: Date[]; requests: Request[]; onSelect: (request: Request) => void;
  todayNavigation: number; resourceNames?: string[];
}) {
  const viewport = useRef<HTMLDivElement>(null);
  const key = (date: Date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
  function minutes(value: string) {
    const match = value.trim().match(/^(\d{1,2}):(\d{2})(?:\s*(AM|PM))?$/i);
    if (!match) return 8 * 60;
    return (match[3] ? Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0) : Number(match[1])) * 60 + Number(match[2]);
  }
  const dailyEvents = days.map(day => requests.filter(request => request.date <= key(day) && (request.endDate || request.date) >= key(day)).map(request => {
    const [start, end] = request.time.split(' – ');
    return { request, start: request.date === key(day) ? minutes(start) : 0, end: (request.endDate || request.date) === key(day) ? minutes(end || '17:00') : 1440 };
  }));
  const allEvents = dailyEvents.flat();
  const firstHour = Math.max(0, Math.floor(Math.min(8 * 60, ...allEvents.map(event => event.start)) / 60));
  const lastHour = Math.min(24, Math.ceil(Math.max(18 * 60, ...allEvents.map(event => event.end)) / 60));
  const height = (lastHour - firstHour) * 84;
  const hours = Array.from({ length: lastHour - firstHour }, (_, index) => firstHour + index);
  const today = key(new Date());
  const firstDate = key(days[0]);
  useEffect(() => {
    const container = viewport.current;
    if (!container) return;
    const now = new Date();
    const todayIndex = days.findIndex(day => key(day) === key(now));
    const columnWidth = (Math.max(days.length === 1 ? 420 : 1050, container.clientWidth) - 64) / days.length;
    container.scrollLeft = todayIndex >= 0
      ? Math.max(0, 64 + (todayIndex + 0.5) * columnWidth - container.clientWidth / 2)
      : 0;
    container.scrollTop = todayNavigation > 0 && todayIndex >= 0
      ? Math.max(0, (now.getHours() * 60 + now.getMinutes() - firstHour * 60) * 1.4 - 120)
      : 0;
  }, [firstDate, days.length, firstHour, todayNavigation]);
  return <div ref={viewport} className="max-h-[740px] overflow-auto rounded-2xl bg-white" tabIndex={0} aria-label="Hourly schedule. Scroll to see all days and times.">
    <div style={{ minWidth: days.length === 1 ? 420 : 1050 }}>
      <div className="sticky top-0 z-20 flex border-b border-[#e8ece9] bg-[#f9fbf9]">
        <div className="w-16 shrink-0" />
        {days.map(day => <div key={key(day)} className={`flex-1 border-l border-[#e8ece9] px-2 py-5 text-center ${key(day) === today ? 'bg-[#edf4e9] text-[#285e45]' : 'text-[#566b60]'}`}>
          <p className="text-xs font-medium uppercase tracking-wide">{day.toLocaleDateString('en-US', { weekday: 'short' })}</p>
          <p className="mt-1 text-2xl font-semibold">{day.getDate()}</p>
        </div>)}
      </div>
      <div className="flex">
        <div className="relative w-16 shrink-0 bg-white" style={{ height }}>
          {hours.map((hour, index) => <span key={hour} style={{ top: index * 84 + 8 }} className="absolute right-3 text-xs text-slate-600">{String(hour).padStart(2, '0')}:00</span>)}
        </div>
        {days.map((day, dayIndex) => {
          const events = [...dailyEvents[dayIndex]].sort((a, b) => a.start - b.start);
          const lanes: number[] = [];
          const positioned = events.map(event => {
            const displayEnd = Math.max(event.end, event.start + 65);
            let lane = lanes.findIndex(end => end <= event.start);
            if (lane < 0) lane = lanes.length;
            lanes[lane] = displayEnd;
            return { ...event, lane };
          });
          return <div key={key(day)} className="relative min-w-0 flex-1 border-l border-[#e8ece9]" style={{ height }}>
            {hours.map((hour, index) => <div key={hour} style={{ top: index * 84, height: 84 }} className="pointer-events-none absolute inset-x-0 border-t border-[#edf0ed]" />)}
            {positioned.map(({ request, start, end, lane }, index) => <button key={index}
              onClick={() => onSelect(request)}
              aria-label={`${request.name}, ${request.venue}, ${request.time}, ${request.status}`}
              style={{
                top: (start - firstHour * 60) * 1.4,
                height: Math.min(Math.max((end - start) * 1.4, 90), height - (start - firstHour * 60) * 1.4),
                left: `calc(${lane * 100 / lanes.length}% + 3px)`,
                width: `calc(${100 / lanes.length}% - 6px)`,
              }}
              className={`absolute min-h-11 overflow-auto rounded-r-xl border-l-[5px] p-2 text-left focus-visible:z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#285e45] ${facilityColors[Math.max(0, resourceNames.indexOf(request.venue)) % facilityColors.length]}`}>
              <span className="block break-words text-sm font-semibold leading-5">{request.name}</span>
              <span className="mt-2 block text-xs font-medium">{request.venue}</span>
              <span className="mt-2 block text-xs leading-5">{request.time}</span>
              <span className={`mt-2 inline-block rounded px-1.5 py-1 text-xs ${request.status === 'Confirmed' ? 'bg-[#cce5c1] text-[#285e45]' : request.status === 'Unavailable' ? 'bg-red-100 text-red-800' : request.status === 'Institutional priority' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-900'}`}>{request.status}</span>
            </button>)}
          </div>;
        })}
      </div>
    </div>
  </div>;
}
export function CalendarView({ requests, onCreate, facilityNames, allowMonthly = false, resourceLabel = 'Facilities', showCreate = true }: {
  requests: Request[]; onCreate: () => void; facilityNames?: string[]; allowMonthly?: boolean; resourceLabel?: string; showCreate?: boolean;
}) {
  const calendarVenues = facilityNames || venues;
  const [view, setView] = useState<'Monthly' | 'Weekly' | 'Daily'>('Weekly');
  const [anchor, setAnchor] = useState(() => new Date());
  const [enabledVenues, setEnabledVenues] = useState(calendarVenues);
  const [activeRequest, setActiveRequest] = useState<Request | null>(null);
  const [todayNavigation, setTodayNavigation] = useState(0);
  const todayInMonth = useRef<HTMLButtonElement>(null);
  const dateKey = (date: Date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
  const fromKey = (key: string) => new Date(`${key}T12:00:00`);
  const addDays = (date: Date, count: number) => new Date(date.getFullYear(), date.getMonth(), date.getDate() + count, 12);
  const today = dateKey(new Date());
  const facilities = requests.filter(request => !request.equipment);
  const selected = facilities.filter(request => enabledVenues.includes(request.venue));
  const forDay = (day: Date) => selected.filter(request => request.date <= dateKey(day) && (request.endDate || request.date) >= dateKey(day));
  const monthStart = new Date(anchor.getFullYear(), anchor.getMonth(), 1, 12);
  const miniDays = Array.from({ length: 42 }, (_, index) => addDays(monthStart, index - ((monthStart.getDay() + 6) % 7)));
  const weekStart = addDays(anchor, -((anchor.getDay() + 6) % 7));
  const start = view === 'Monthly' ? addDays(monthStart, -((monthStart.getDay() + 6) % 7)) : view === 'Weekly' ? weekStart : anchor;
  const days = Array.from({ length: view === 'Monthly' ? 42 : view === 'Weekly' ? 7 : 1 }, (_, index) => addDays(start, index));
  const label = view === 'Monthly'
    ? anchor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
    : view === 'Weekly'
      ? `${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })} – ${addDays(weekStart, 6).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`
      : anchor.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
  function move(direction: number) {
    setAnchor(view === 'Monthly'
      ? new Date(anchor.getFullYear(), anchor.getMonth() + direction, 1, 12)
      : addDays(anchor, direction * (view === 'Weekly' ? 7 : 1)));
  }
  function goToToday() {
    const now = new Date();
    setAnchor(new Date(now.getFullYear(), now.getMonth(), now.getDate(), 12));
    setActiveRequest(null);
    setTodayNavigation(previous => previous + 1);
  }
  useEffect(() => {
    if (todayNavigation > 0 && view === 'Monthly') {
      todayInMonth.current?.scrollIntoView({ block: 'nearest', inline: 'center' });
    }
  }, [todayNavigation, view]);
  return <section className="min-w-0 rounded-[26px] bg-[#f3f6f4] p-4 shadow-sm md:p-6">
    <div className="flex flex-wrap items-start justify-between gap-4">
      <div><h2 className="text-xl font-semibold">Calendar</h2>
        <p className="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Explore facility requests by month, week or day. This calendar uses local preview data, not live campus availability. A request does not confirm a booking.</p></div>
      {showCreate && <button className={button} onClick={onCreate}>+ {resourceLabel === 'Facilities' ? 'Facility' : 'Equipment'} Request</button>}
    </div>
    <div className="mt-7 grid items-start gap-5 xl:grid-cols-[308px_minmax(0,1fr)]">
    <aside className="grid min-w-0 gap-4 md:grid-cols-2 xl:grid-cols-1">
      <section className="rounded-2xl bg-white p-0.5">
        <div className="flex items-center justify-between px-4 pt-3"><h3 className="text-sm font-semibold">{anchor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</h3>
          <div className="flex"><button aria-label="Previous mini-calendar month" className="min-h-11 min-w-11 text-xl text-[#457b58]" onClick={() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() - 1, 1, 12))}>‹</button><button aria-label="Next mini-calendar month" className="min-h-11 min-w-11 text-xl text-[#457b58]" onClick={() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() + 1, 1, 12))}>›</button></div>
        </div>
        <div className="grid grid-cols-7">{['M', 'T', 'W', 'T', 'F', 'S', 'S'].map((day, index) => <span key={index} className="py-2 text-center text-xs text-slate-600">{day}</span>)}
          {miniDays.map(day => <button key={dateKey(day)} onClick={() => { setAnchor(day); setActiveRequest(null); }} aria-label={day.toLocaleDateString('en-US', { dateStyle: 'full' })} aria-pressed={dateKey(day) === dateKey(anchor)} aria-current={dateKey(day) === today ? 'date' : undefined}
            className={`relative flex min-h-11 items-center justify-center rounded-xl text-sm focus-visible:ring-2 focus-visible:ring-[#59866c] ${dateKey(day) === dateKey(anchor) ? 'bg-[#285e45] font-semibold text-white' : day.getMonth() === anchor.getMonth() ? 'text-[#355343] hover:bg-[#edf4e7]' : 'bg-[#f7f9f6] text-slate-600'}`}>{day.getDate()}{forDay(day).length > 0 && <span className={`absolute bottom-1 h-1 w-1 rounded-full ${dateKey(day) === dateKey(anchor) ? 'bg-white' : 'bg-[#457b58]'}`} />}</button>)}
        </div>
      </section>
      <section className="rounded-2xl bg-white p-5"><h3 className="mb-3 text-base font-semibold">{resourceLabel}</h3>
        {calendarVenues.map((item, index) => <label key={item} className="flex min-h-11 cursor-pointer items-center justify-between gap-3 text-sm"><span className="flex items-center gap-3"><input type="checkbox" checked={enabledVenues.includes(item)} onChange={event => setEnabledVenues(previous => event.target.checked ? [...previous, item] : previous.filter(venue => venue !== item))} className="h-4 w-4 accent-[#285e45]" /><span className={`h-3 w-3 rounded-sm border-l-4 ${facilityColors[index % facilityColors.length]}`} />{item}</span><span className="text-xs text-slate-600">{facilities.filter(request => request.venue === item).length} requests</span></label>)}
        <p className="mt-3 border-t border-[#edf0ed] pt-3 text-xs leading-5 text-slate-600">Colors identify facilities. Toggle facilities to show or hide their schedules.</p>
      </section>
      <section className="rounded-2xl bg-white p-5 md:col-span-2 xl:col-span-1"><h3 className="text-base font-semibold">Plan your activity</h3><p className="mt-2 text-sm leading-6 text-slate-600">Select a date or use Today to return to the current schedule.</p>
        {selected.length > 0 && <button onClick={() => setAnchor(fromKey(selected.reduce((first, request) => request.date < first ? request.date : first, selected[0].date)))} className="flex min-h-11 w-full items-center justify-between text-left text-sm">Go to first request <Icon name="arrow" /></button>}
      </section>
    </aside>
    <div className="min-w-0">
    <div role="tablist" aria-label="Calendar view" className="mb-4 flex flex-wrap gap-2">
      {((allowMonthly ? ['Monthly', 'Weekly', 'Daily'] : ['Weekly', 'Daily']) as ('Monthly' | 'Weekly' | 'Daily')[]).map((item, index, items) => <button
        key={item} id={`calendar-tab-${item}`} role="tab" type="button"
        aria-selected={view === item} aria-controls="calendar-panel" tabIndex={view === item ? 0 : -1}
        onClick={() => setView(item)}
        onKeyDown={event => {
          if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            event.preventDefault();
            const next = event.key === 'Home' ? items[0] : event.key === 'End' ? items[items.length - 1] : items[(index + (event.key === 'ArrowRight' ? 1 : items.length - 1)) % items.length];
            setView(next); document.getElementById(`calendar-tab-${next}`)?.focus();
          }
        }}
        className={`min-h-11 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${view === item ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>{item}</button>)}
    </div>
    <div className="mb-5 flex flex-wrap items-end justify-between gap-4">
      <div className="flex flex-wrap items-center gap-2">
        <button onClick={() => move(-1)} aria-label={`Previous ${view === 'Monthly' ? 'month' : view === 'Weekly' ? 'week' : 'day'}`} className="flex min-h-11 w-[30px] shrink-0 items-center justify-center rounded-lg border border-[#a6b8ac] bg-white px-0 text-xl outline-none focus:ring-2 focus:ring-[#59866c]">‹</button>
        <button type="button" onClick={goToToday} aria-label={`Go to today in ${view.toLowerCase()} view`} title="Return to the current date" className="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-[#e6efdf] px-5 text-sm font-semibold text-[#285e45] shadow-sm transition-colors hover:border-[#285e45] hover:bg-[#d7e7ce] active:bg-[#c9ddbe] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2"><Icon name="calendar" className="h-4 w-4" />Today</button>
        <button onClick={() => move(1)} aria-label={`Next ${view === 'Monthly' ? 'month' : view === 'Weekly' ? 'week' : 'day'}`} className="flex min-h-11 w-[30px] shrink-0 items-center justify-center rounded-lg border border-[#a6b8ac] bg-white px-0 text-xl outline-none focus:ring-2 focus:ring-[#59866c]">›</button>
        <h3 aria-live="polite" className="ml-2 text-base font-semibold">{label}</h3>
      </div>
    </div>
    <div role="tabpanel" id="calendar-panel" aria-labelledby={`calendar-tab-${view}`}>
      {view === 'Monthly' ? <div className="overflow-x-auto rounded-2xl border border-[#e0e7dc]" tabIndex={0} aria-label="Monthly calendar, scroll horizontally on small screens">
        <div className="min-w-[770px]">
          <div className="grid grid-cols-7 border-b border-[#d5e0d0] bg-[#edf3e7]">{['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map(day => <p key={day} className="px-3 py-3 text-center text-sm font-semibold">{day}</p>)}</div>
          <div className="grid grid-cols-7">{days.map(day => {
            const events = forDay(day);
            const isToday = dateKey(day) === today;
            return <div key={dateKey(day)} className={`min-h-36 min-w-0 border-b border-r border-[#e0e7dc] p-2 ${day.getMonth() !== anchor.getMonth() ? 'bg-[#f3f5ef]' : 'bg-white'}`}>
              <button ref={isToday ? todayInMonth : undefined} onClick={() => { setAnchor(day); setView('Daily'); }}
                aria-label={`${day.toLocaleDateString('en-US', { dateStyle: 'full' })}, ${events.length} requests. Open daily view`}
                aria-current={isToday ? 'date' : undefined}
                className={`mb-2 min-h-11 min-w-11 rounded-full text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c] ${isToday ? 'bg-[#285e45] text-white' : 'text-[#355343] hover:bg-[#eaf1e3]'}`}>{day.getDate()}</button>
              <div className="space-y-1">{events.slice(0, 2).map((request, index) => <p key={index} className={`truncate rounded-md border-l-4 px-2 py-1.5 text-xs font-medium ${facilityColors[Math.max(0, venues.indexOf(request.venue)) % facilityColors.length]}`} title={`${request.name} · ${request.venue} · ${request.time}`}>{request.venue} · {request.name}</p>)}{events.length > 2 && <p className="px-2 text-xs text-slate-600">+{events.length - 2} more · open day</p>}</div>
            </div>;
          })}</div>
        </div>
      </div> : <ScheduleTimeline days={days} requests={selected} onSelect={setActiveRequest} todayNavigation={todayNavigation} resourceNames={calendarVenues} />}
    </div>
    <div className="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
      <p><span className="mr-2 inline-block h-3 w-3 rounded-sm bg-[#b6cfa9]" />Facility requests · Multi-day requests appear on every included day.</p>
      <p role="status">{days.reduce((count, day) => count + forDay(day).length, 0) === 0 ? 'No requests in this view.' : 'Select a request block for details.'}</p>
    </div>
    {activeRequest && <section aria-label="Selected calendar request" className="mt-5 rounded-2xl border border-[#d5e0d0] bg-white p-5">
      <div className="flex items-start justify-between gap-3"><h3 className="text-lg font-semibold">{activeRequest.name}</h3><button onClick={() => setActiveRequest(null)} aria-label="Close request details" className="min-h-11 min-w-11 rounded-lg text-xl focus-visible:ring-2 focus-visible:ring-[#59866c]">×</button></div>
      <p className="text-sm text-slate-600">{activeRequest.venue} · {activeRequest.status}</p>
      <div className="mt-3 text-sm"><RequestSchedule request={activeRequest} /></div>
      <p className="mt-3 text-sm leading-6 text-slate-600">{activeRequest.purpose || 'No activity description recorded.'}</p>
    </section>}
    </div>
    </div>
  </section>;
}
function PersonalRequestTabs({ requests, selected, onChange }: {
  requests: Request[];
  selected: 'Facility' | 'Equipment';
  onChange: (type: 'Facility' | 'Equipment') => void;
}) {
  return <div role="tablist" aria-label="Personal request type" className="mb-5 flex flex-wrap gap-2 border-b border-[#d5e0d0] pb-3">
    {(['Facility', 'Equipment'] as const).map(type => <button
      key={type} type="button" role="tab" id={`personal-tab-${type}`}
      aria-selected={selected === type} aria-controls="personal-request-panel"
      tabIndex={selected === type ? 0 : -1} onClick={() => onChange(type)}
      onKeyDown={event => {
        if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
          event.preventDefault();
          const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
          onChange(next);
          document.getElementById(`personal-tab-${next}`)?.focus();
        }
      }}
      className={`flex min-h-11 items-center gap-2 rounded-xl px-4 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${selected === type ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>
      <Icon name={type === 'Facility' ? 'building' : 'file'} />{type} requests
      <span className="rounded-full bg-white px-2 py-0.5 text-xs text-[#285e45]">{requests.filter(request => Boolean(request.equipment) === (type === 'Equipment')).length}</span>
    </button>)}
  </div>;
}
function RequestSummaryList({ requests }: { requests: Request[] }) {
  const emptyFilters = { search: '', from: '', to: '', after: '', before: '', status: '' };
  const [filters, setFilters] = useState(emptyFilters);
  const [requestType, setRequestType] = useState<'Facility' | 'Equipment'>('Facility');
  const [exportNotice, setExportNotice] = useState('');
  const typeRequests = requests.filter(request => Boolean(request.equipment) === (requestType === 'Equipment'));
  function selectTab(type: 'Facility' | 'Equipment') {
    setRequestType(type);
    setFilters(previous => ({ ...previous, status: '' }));
  }
  const setFilter = (key: keyof typeof filters, value: string) =>
    setFilters(previous => ({ ...previous, [key]: value }));
  const columns = ['Activity', 'Request Type', 'Venue', 'Start Date', 'End Date', 'Time', 'Status', 'Contact', 'Participants', 'Purpose', 'Equipment'];
  const rowValues = (request: Request): string[] => [
    request.name.split(' · Equipment:')[0], request.equipment ? 'Equipment' : 'Facility',
    request.venue, request.date, request.endDate || request.date, request.time, request.status,
    request.contact || '', request.participants ? String(request.participants) : '',
    request.purpose || '', (request.equipment || []).map(item => `${item.name} x ${item.quantity}`).join('; '),
  ];
  function normalizedStartTime(time: string) {
    const match = time.split(' – ')[0].trim().match(/^(\d{1,2}):(\d{2})(?:\s*(AM|PM))?$/i);
    if (!match) return '';
    const hour = match[3] ? Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0) : Number(match[1]);
    return `${String(hour).padStart(2, '0')}:${match[2]}`;
  }
  const invalidDates = Boolean(filters.from && filters.to && filters.to < filters.from);
  const invalidTimes = Boolean(filters.after && filters.before && filters.before < filters.after);
  const visible = typeRequests.filter(request => {
    const time = normalizedStartTime(request.time);
    return !invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
      && (!filters.status || request.status === filters.status)
      && (!filters.from || (request.endDate || request.date) >= filters.from)
      && (!filters.to || request.date <= filters.to)
      && (!filters.after || Boolean(time && time >= filters.after))
      && (!filters.before || Boolean(time && time <= filters.before));
  });
  const statuses = Array.from(new Set(typeRequests.map(request => request.status)));
  const activeFilters = Object.values(filters).some(Boolean);
  function exportReport() {
    const csv = [columns, ...visible.map(rowValues)]
      .map(row => row.map(value => `"${value.replace(/"/g, '""')}"`).join(',')).join('\r\n');
    const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' }));
    const anchor = document.createElement('a');
    anchor.href = url; anchor.download = `space-pass-${requestType.toLowerCase()}-requests.csv`; anchor.click();
    URL.revokeObjectURL(url);
  }
  function exportPdf() {
    const preview = window.open('', '_blank');
    if (!preview) {
      setExportNotice('Your browser blocked the PDF preview. Allow pop-ups for this app and try again.');
      return;
    }
    preview.opener = null;
    const escapeHtml = (value: string) => value.replace(/&/g, '&amp;')
      .replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    const filterLabels = [
      filters.search && `Search: ${filters.search}`,
      filters.status && `Status: ${filters.status}`,
      filters.from && `Date from: ${filters.from}`,
      filters.to && `Date to: ${filters.to}`,
      filters.after && `Start time from: ${filters.after}`,
      filters.before && `Start time to: ${filters.before}`,
    ].filter(Boolean).join(' · ') || 'All requests in this tab';
    const title = `Space Pass — ${requestType} Request Report`;
    preview.document.write(`<!doctype html><html lang="en"><head><meta charset="utf-8">
      <title>${escapeHtml(title)}</title><style>
      @page { size: A3 landscape; margin: 12mm; }
      body { font-family: Arial, sans-serif; color: #254633; margin: 24px; font-size: 14px; }
      h1 { font-size: 24px; margin-bottom: 8px; }
      p { line-height: 1.6; }
      table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 14px; }
      th, td { padding: 8px; border: 1px solid #b9cbb7; text-align: left; vertical-align: top; overflow-wrap: anywhere; white-space: pre-wrap; }
      th { background: #eaf1e3; }
      thead { display: table-header-group; }
      tr { break-inside: avoid; }
      button { min-height: 44px; padding: 8px 20px; background: #285e45; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; }
      @media print { body { margin: 0; } .print-controls { display: none; } }
      </style></head><body>
      <div class="print-controls"><p>Choose “Save as PDF” in the print dialog. Landscape A3 is recommended for all columns.</p><button type="button" id="save-pdf">Print / Save as PDF</button></div>
      <h1>${escapeHtml(title)}</h1>
      <p>Generated ${escapeHtml(new Date().toLocaleString())} · ${visible.length} of ${typeRequests.length} ${requestType.toLowerCase()} requests<br>${escapeHtml(filterLabels)}</p>
      <table><thead><tr>${columns.map(column => `<th scope="col">${escapeHtml(column)}</th>`).join('')}</tr></thead>
      <tbody>${visible.map(request => `<tr>${rowValues(request).map(value => `<td>${escapeHtml(value || 'Not recorded')}</td>`).join('')}</tr>`).join('')}</tbody></table>
      <p>Local-device preview data only. This report is not an official campus approval or submission.</p>
      </body></html>`);
    preview.document.close();
    const print = () => { if (!preview.closed) { preview.focus(); preview.print(); } };
    preview.document.getElementById('save-pdf')?.addEventListener('click', print);
    preview.setTimeout(print, 300);
    setExportNotice('Print-ready report opened. Choose “Save as PDF” in the print dialog; only the selected tab and matching rows are included.');
  }
  return <section className="min-w-0 rounded-[26px] bg-white p-5 md:p-7" aria-labelledby="summary-details-heading">
    <div className="flex flex-wrap items-start justify-between gap-4">
      <div><h2 id="summary-details-heading" className="text-xl font-semibold">My request summary</h2>
        <p className="mt-2 text-sm text-slate-600">Facility and equipment requests saved on this device.</p></div>
      <div className="flex flex-wrap gap-2">
        <button onClick={exportReport} disabled={!visible.length} className={`${button} disabled:cursor-not-allowed disabled:bg-[#64776b]`}>Export {activeFilters ? 'filtered ' : ''}CSV <Icon name="arrow" /></button>
        <button onClick={exportPdf} disabled={!visible.length} aria-label="Export PDF using the browser print dialog" className={`${button} disabled:cursor-not-allowed disabled:bg-[#64776b]`}>Export PDF <Icon name="file" /></button>
      </div>
    </div>
    {exportNotice && <p role="status" className="mt-4 rounded-xl bg-[#edf3e7] p-4 text-sm leading-6">{exportNotice}</p>}
    <div role="tablist" aria-label="Report request type" className="mt-6 flex flex-wrap gap-2 border-b border-[#d5e0d0] pb-3">
      {(['Facility', 'Equipment'] as const).map(type => <button
        key={type} id={`report-tab-${type}`} type="button" role="tab"
        aria-selected={requestType === type} aria-controls={`report-panel-${type}`}
        tabIndex={requestType === type ? 0 : -1}
        onClick={() => selectTab(type)}
        onKeyDown={event => {
          if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            event.preventDefault();
            const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
            selectTab(next);
            document.getElementById(`report-tab-${next}`)?.focus();
          }
        }}
        className={`flex min-h-11 items-center gap-3 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${requestType === type ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>
        <Icon name={type === 'Facility' ? 'building' : 'file'} />{type}
        <span className={`rounded-full px-2 py-0.5 text-xs ${requestType === type ? 'bg-white text-[#285e45]' : 'bg-[#dce9d8] text-[#355343]'}`}>
          {requests.filter(request => Boolean(request.equipment) === (type === 'Equipment')).length}
        </span>
      </button>)}
    </div>
    <div role="tabpanel" id={`report-panel-${requestType}`} aria-labelledby={`report-tab-${requestType}`}>
    <div className="my-6 grid gap-4 md:grid-cols-3">
      {['All requests', 'For Review', 'Submitted'].map(status => <div key={status} className="rounded-xl bg-[#eef3e8] p-5">
        <p className="text-sm">{status === 'All requests' ? 'Matching requests' : status}</p>
        <p className="mt-2 text-3xl font-semibold">{status === 'All requests' ? visible.length : visible.filter(request => request.status === status).length}</p>
      </div>)}
    </div>
    <div className="rounded-2xl border border-[#d5e0d0] bg-[#f8faf5] p-4 md:p-5">
      <div className="mb-4 flex items-center justify-between gap-3"><h3 className="text-base font-semibold">Filter requests</h3>
        <button type="button" onClick={() => setFilters(emptyFilters)} className="min-h-11 rounded-lg px-3 text-sm font-semibold underline underline-offset-4 focus-visible:ring-2 focus-visible:ring-[#59866c]">Clear filters</button></div>
      <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <Field label="Search requests"><input type="search" value={filters.search} onChange={e => setFilter('search', e.target.value)} placeholder="Activity, venue, contact, equipment…" className={input} /></Field>
        <Field label="Status"><select value={filters.status} onChange={e => setFilter('status', e.target.value)} className={input}><option value="">All statuses</option>{statuses.map(status => <option key={status}>{status}</option>)}</select></Field>
        <Field label="Date from"><input type="date" value={filters.from} onChange={e => setFilter('from', e.target.value)} className={input} /></Field>
        <Field label="Date to"><input type="date" min={filters.from || undefined} value={filters.to} onChange={e => setFilter('to', e.target.value)} className={input} /></Field>
        <Field label="Start time from"><input type="time" value={filters.after} onChange={e => setFilter('after', e.target.value)} className={input} /></Field>
        <Field label="Start time to"><input type="time" min={filters.after || undefined} value={filters.before} onChange={e => setFilter('before', e.target.value)} className={input} /></Field>
      </div>
      <p className="mt-4 text-sm leading-6 text-slate-600">Dates match any request overlapping the selected range. Time filters match the activity start or equipment pickup time, inclusive.</p>
      {(invalidDates || invalidTimes) && <p role="alert" className="mt-3 text-sm font-medium text-red-800">{invalidDates ? 'Date to must be on or after Date from.' : 'Start time to must be on or after Start time from.'}</p>}
    </div>
    <p role="status" className="mb-4 mt-6 text-sm text-slate-600">Showing <b className="text-[#254633]">{visible.length}</b> of {typeRequests.length} {requestType.toLowerCase()} requests · CSV exports these same rows and columns.</p>
    <div className="max-w-full overflow-x-auto rounded-xl border border-[#d5e0d0]" tabIndex={0} aria-label="Request summary table, scroll horizontally to see all columns">
      <table className="w-full min-w-[1550px] text-left text-sm">
        <caption className="sr-only">{requestType} request details matching the selected filters</caption>
        <thead className="bg-[#eaf1e3] text-[#355343]"><tr>{columns.map(column => <th scope="col" key={column} className="whitespace-nowrap px-4 py-4 font-semibold">{column}</th>)}</tr></thead>
        <tbody>{visible.map((request, index) => <tr key={index} className="border-t border-[#dce5d7] align-top even:bg-[#f8faf5]">
          {rowValues(request).map((value, column) => <td key={column} className={`px-4 py-4 leading-6 ${column === 0 ? 'min-w-52 font-semibold' : 'text-slate-600'} ${column === 9 || column === 10 ? 'min-w-56 max-w-80 whitespace-pre-wrap break-words' : ''}`}>
            {column === 6 ? <span className="inline-block whitespace-nowrap rounded-full bg-[#dce9d8] px-3 py-1 text-xs font-semibold text-[#285e45]">{value}</span> : value || 'Not recorded'}
          </td>)}
        </tr>)}</tbody>
      </table>
      {!visible.length && <div className="p-8 text-sm text-slate-600"><p className="font-semibold text-[#254633]">{typeRequests.length ? 'No requests match your filters.' : `No ${requestType.toLowerCase()} requests saved yet.`}</p><p className="mt-2">{typeRequests.length ? 'Try a wider range, a different search, or clear filters.' : `Create a ${requestType.toLowerCase()} request to see it here.`}</p></div>}
    </div>
    </div>
  </section>;
}
function RequestDetails({ request, editing, onEdit, onClose, onSave }: {
  request: Request; editing: boolean; onEdit: () => void;
  onClose: () => void; onSave: (request: Request) => void;
}) {
  const [draft, setDraft] = useState<Request>(() => ({
    ...request, endDate: request.endDate || request.date,
    equipment: request.equipment?.map(item => ({ ...item })),
  }));
  const [error, setError] = useState('');
  const heading = useRef<HTMLHeadingElement>(null);
  useEffect(() => { heading.current?.focus(); }, [editing]);
  const update = (patch: Partial<Request>) => setDraft(previous => ({ ...previous, ...patch }));
  const equipment = Boolean(request.equipment);
  const activityName = draft.name.split(' · Equipment:')[0];
  function timeValue(value: string) {
    const match = value.trim().match(/^(\d{1,2}):(\d{2})(?:\s*(AM|PM))?$/i);
    if (!match) return '';
    let hours = Number(match[1]);
    if (match[3]) hours = hours % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0);
    return `${String(hours).padStart(2, '0')}:${match[2]}`;
  }
  const [start, end] = draft.time.split(' – ').map(timeValue);
  function save(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    if (`${draft.endDate}T${end}` <= `${draft.date}T${start}`) {
      setError('End date and time must be later than the start date and time.'); return;
    }
    if (equipment && !draft.equipment?.some(item => item.quantity > 0)) {
      setError('Choose at least one piece of equipment.'); return;
    }
    const items = draft.equipment?.filter(item => item.quantity > 0);
    onSave({ ...draft, equipment: items, name: equipment
      ? `${activityName} · Equipment: ${items!.map(item => `${item.name} × ${item.quantity}`).join(', ')}`
      : draft.name });
  }
  return <section aria-labelledby="request-details-heading" className="mt-6 rounded-[26px] border border-[#bdceba] bg-white p-6 shadow-sm md:p-7">
    <div className="mb-6 flex flex-wrap items-start justify-between gap-4">
      <div><p className="mb-2 text-xs font-semibold uppercase tracking-wider text-[#457b58]">{equipment ? 'Equipment request' : 'Facility request'}</p>
        <h2 id="request-details-heading" ref={heading} tabIndex={-1} className="text-xl font-semibold outline-none focus-visible:ring-2 focus-visible:ring-[#59866c]">{editing ? 'Edit request' : 'Request details'}</h2>
        <p className="mt-2 text-sm text-slate-600">Changes apply only on this device. Request status: {request.status}.</p>
      </div>
      <button type="button" onClick={onClose} className={`${input} w-auto px-4 focus-visible:ring-2`}>{editing ? 'Cancel' : 'Close'}</button>
    </div>
    {!editing ? <>
      <dl className="grid gap-6 text-sm md:grid-cols-2">
        {[
          ['Activity', request.name.split(' · Equipment:')[0]],
          [equipment ? 'Usage location' : 'Venue', request.venue],
          ['Schedule', <RequestSchedule request={request} />],
          ['Person-in-charge / contact', request.contact || 'Not recorded'],
          ...(!equipment ? [['Participants', request.participants || 'Not recorded']] : []),
          ['Purpose / description', request.purpose || 'Not recorded'],
        ].map(([label, value]) => <div key={String(label)} className="min-w-0"><dt className="mb-2 font-semibold">{label}</dt><dd className="break-words leading-6 text-slate-600">{value}</dd></div>)}
      </dl>
      {request.equipment && <div className="mt-6 rounded-xl bg-[#edf3e7] p-4"><h3 className="mb-3 text-sm font-semibold">Requested equipment</h3>{request.equipment.map(item => <p key={item.name} className="flex justify-between gap-4 py-2 text-sm"><span>{item.name}</span><b>× {item.quantity}</b></p>)}</div>}
      <button onClick={onEdit} className={`${button} mt-6`}>Edit request</button>
    </> : <form onSubmit={save} className="grid gap-5 md:grid-cols-2">
      <Field label="Activity / event name"><input required value={activityName} onChange={e => update({ name: e.target.value })} className={input} /></Field>
      <Field label={equipment ? 'Usage location' : 'Venue'}>{equipment
        ? <input required value={draft.venue} onChange={e => update({ venue: e.target.value })} className={input} />
        : <select value={draft.venue} onChange={e => update({ venue: e.target.value })} className={input}>{venues.map(venue => <option key={venue}>{venue}</option>)}</select>}</Field>
      <Field label={equipment ? 'Borrowing start date' : 'Activity start date'}><input type="date" required value={draft.date} onChange={e => update({ date: e.target.value })} className={input} /></Field>
      <Field label={equipment ? 'Borrowing end date' : 'Activity end date'}><input type="date" required min={draft.date} value={draft.endDate} onChange={e => update({ endDate: e.target.value })} className={input} /></Field>
      <Field label={equipment ? 'Pickup time' : 'Start time'}><input type="time" required value={start} onChange={e => update({ time: `${e.target.value} – ${end}` })} className={input} /></Field>
      <Field label={equipment ? 'Return time' : 'End time'}><input type="time" required value={end} onChange={e => update({ time: `${start} – ${e.target.value}` })} className={input} /></Field>
      <Field label="Person-in-charge / contact"><input value={draft.contact || ''} onChange={e => update({ contact: e.target.value })} className={input} placeholder="Not previously recorded" /></Field>
      {!equipment && <Field label="Participants"><input type="number" min="1" max="500" value={draft.participants || ''} onChange={e => update({ participants: Number(e.target.value) || undefined })} className={input} /></Field>}
      <div className="md:col-span-2"><Field label="Purpose / description"><textarea rows={3} value={draft.purpose || ''} onChange={e => update({ purpose: e.target.value })} className={`${input} py-3`} /></Field></div>
      {equipment && <fieldset className="grid gap-4 rounded-xl bg-[#edf3e7] p-4 md:col-span-2 md:grid-cols-2"><legend className="px-2 text-sm font-semibold">Equipment quantities · sample limits</legend>{equipmentCatalog.map(item => <Field key={item.name} label={`${item.name} (max ${item.limit})`}><input type="number" min="0" max={item.limit} step="1" required value={draft.equipment?.find(entry => entry.name === item.name)?.quantity || 0} onChange={e => update({ equipment: [...(draft.equipment || []).filter(entry => entry.name !== item.name), { name: item.name, quantity: Number(e.target.value) }] })} className={input} /></Field>)}</fieldset>}
      {error && <p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{error}</p>}
      <div className="flex flex-wrap gap-3 md:col-span-2"><button className={button}>Save changes</button><button type="button" onClick={onClose} className={`${input} w-auto px-5`}>Cancel</button></div>
    </form>}
  </section>;
}
function EquipmentRequestForm({ onSave }: { onSave: (request: Request) => void }) {
  const [quantities, setQuantities] = useState<Record<string, number>>({});
  const [error, setError] = useState('');
  const selected = equipmentCatalog
    .filter(item => quantities[item.name] > 0)
    .map(item => ({ name: item.name, quantity: quantities[item.name] }));
  const units = selected.reduce((sum, item) => sum + item.quantity, 0);
  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    if (!selected.length) { setError('Choose at least one piece of equipment.'); return; }
    const data = new FormData(event.currentTarget);
    if (invalidPeriod(data)) {
      setError('Return date and time must be later than pickup date and time.'); return;
    }
    setError('');
    onSave({
      name: `${data.get('activity')} · Equipment: ${selected.map(item => `${item.name} × ${item.quantity}`).join(', ')}`,
      venue: String(data.get('location')),
      date: String(data.get('date')),
      endDate: String(data.get('endDate')),
      time: `${data.get('start')} – ${data.get('end')}`,
      status: 'Submitted',
      equipment: selected,
      contact: String(data.get('contact')),
      purpose: String(data.get('purpose')),
    });
  }
  return <form onSubmit={submit} className="grid items-start gap-6 xl:grid-cols-[1.2fr_1fr]">
    <section className="min-w-0 rounded-[26px] bg-white p-6 shadow-sm md:p-7">
      <p className="mb-2 text-xs font-semibold uppercase tracking-wider text-[#457b58]">01 · Choose equipment</p>
      <h2 className="text-xl font-semibold">What will you need?</h2>
      <p className="mb-6 mt-2 text-sm leading-6 text-slate-600">Select items and set quantities for your activity. Limits below are examples, not live inventory.</p>
      <div className="space-y-3">
        {equipmentCatalog.map(item => {
          const quantity = quantities[item.name] || 0;
          return <div key={item.name} className={`flex flex-wrap items-center justify-between gap-3 rounded-2xl border p-4 ${quantity ? 'border-[#769d80] bg-[#edf4e8]' : 'border-[#dce5d7] bg-[#f8faf5]'}`}>
            <div className="flex items-center gap-3">
              <span className="rounded-xl bg-[#e1eadb] p-3 text-[#285e45]"><Icon name="file" /></span>
              <div><h3 className="text-sm font-semibold">{item.name}</h3><p className="mt-1 text-xs text-slate-600">{item.category} · Sample limit: {item.limit}</p></div>
            </div>
            <label className="text-sm text-[#294738]">
              <span className="sr-only">{item.name} quantity</span>
              <input type="number" min="0" max={item.limit} step="1" value={quantity}
                onChange={e => { setQuantities(previous => ({ ...previous, [item.name]: Number(e.target.value) })); setError(''); }}
                className={`${input} max-w-20 text-center`} />
            </label>
          </div>;
        })}
      </div>
      <div aria-live="polite" className="mt-5 flex flex-wrap justify-between gap-2 rounded-xl bg-[#e6efdf] p-4 text-sm">
        <span>{selected.length} equipment type{selected.length === 1 ? '' : 's'} selected</span><b>{units} total unit{units === 1 ? '' : 's'}</b>
      </div>
    </section>
    <section className="min-w-0 rounded-[26px] bg-white p-6 shadow-sm md:p-7">
      <p className="mb-2 text-xs font-semibold uppercase tracking-wider text-[#457b58]">02 · Borrowing details</p>
      <h2 className="mb-6 text-xl font-semibold">Plan your pickup & return</h2>
      <div className="space-y-5">
        <Field label="Activity / event name"><input name="activity" required placeholder="e.g. Student Assembly" className={input} /></Field>
        <Field label="Usage location"><input name="location" required placeholder="e.g. AVR or Room 204" className={input} /></Field>
        <RequestDates equipment />
        <div className="grid grid-cols-2 gap-4">
          <Field label="Pickup time"><input name="start" type="time" required className={input} /></Field>
          <Field label="Return time"><input name="end" type="time" required className={input} /></Field>
        </div>
        <Field label="Person-in-charge / contact"><input name="contact" required placeholder="Full name and phone or school email" className={input} /></Field>
        <Field label="Purpose / special instructions"><textarea name="purpose" required rows={3} placeholder="How will the equipment be used?" className={`${input} py-3`} /></Field>
        <label className="flex min-h-11 items-start gap-3 text-sm leading-6 text-slate-600"><input type="checkbox" required className="mt-1 h-4 w-4 shrink-0 accent-[#285e45]" />I will collect and return the equipment in good condition and confirm arrangements with the managing office.</label>
        {error && <p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">{error}</p>}
        <button className={`${button} w-full`}>Save Equipment Request <Icon name="arrow" /></button>
        <p className="text-sm leading-6 text-slate-600">Saved only on this device. This preview does not reserve stock or send a request to the campus office.</p>
      </div>
    </section>
  </form>;
}
export default function App() {
  const [screen, setScreen] = useState('Dashboard');
  const [menuOpen, setMenuOpen] = useState(false);
  const [requests, setRequests] = useState<Request[]>(() => {
    try { return JSON.parse(localStorage.getItem('space-pass-requests') || 'null') || initialRequests; } catch { return initialRequests; }
  });
  const [search, setSearch] = useState('');
  const [notice, setNotice] = useState('');
  const [status, setStatus] = useState('All requests');
  const [personalType, setPersonalType] = useState<'Facility' | 'Equipment'>('Facility');
  const [showPassword, setShowPassword] = useState(false);
  const [email, setEmail] = useState('');
  const [facilityError, setFacilityError] = useState('');
  const [selectedRequest, setSelectedRequest] = useState<{ index: number; editing: boolean } | null>(null);
  const requestTrigger = useRef<HTMLButtonElement | null>(null);
  function openRequest(request: Request, editing: boolean, trigger: HTMLButtonElement) {
    requestTrigger.current = trigger;
    setSelectedRequest({ index: requests.indexOf(request), editing });
  }
  function closeRequest() {
    setSelectedRequest(null);
    requestTrigger.current?.focus();
  }
  function updateRequest(request: Request) {
    if (!selectedRequest) return;
    const next = requests.map((item, index) => index === selectedRequest.index ? request : item);
    setRequests(next);
    let stored = true;
    try { localStorage.setItem('space-pass-requests', JSON.stringify(next)); } catch { stored = false; }
    setSelectedRequest({ ...selectedRequest, editing: false });
    setNotice(stored ? 'Request updated on this device. No changes were sent to campus.' : 'Request updated for this session only. Device storage is unavailable.');
  }
  const isAuth = screen === 'Login' || screen === 'Create Account';
  const filtered = requests.filter(r =>
    (screen !== 'Personal requests' || Boolean(r.equipment) === (personalType === 'Equipment'))
    && `${r.name} ${r.venue}`.toLowerCase().includes(search.toLowerCase())
    && (status === 'All requests' || r.status === status));
  function changePersonalTab(type: 'Facility' | 'Equipment') {
    setPersonalType(type);
    setSelectedRequest(null);
  }
  const navigate = (value: string) => { setScreen(value); setMenuOpen(false); setNotice(''); setStatus('All requests'); setSearch(''); setSelectedRequest(null); };
  function saveEquipmentRequest(request: Request) {
    const next = [...requests, request];
    setRequests(next);
    let stored = true;
    try { localStorage.setItem('space-pass-requests', JSON.stringify(next)); } catch { stored = false; }
    navigate('Personal requests');
    setPersonalType('Equipment');
    setNotice(stored
      ? 'Equipment request saved on this device. Confirm availability and pickup arrangements with the managing office; nothing has been sent to campus.'
      : 'Equipment request added for this session only. Device storage is unavailable; nothing has been sent to campus.');
  }
  function submitRequest(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const data = new FormData(event.currentTarget);
    if (invalidPeriod(data)) {
      setFacilityError('Activity end date and time must be later than the start date and time.'); return;
    }
    setFacilityError('');
    const next = [...requests, { name: String(data.get('activity')), venue: String(data.get('venue')), date: String(data.get('date')), endDate: String(data.get('endDate')), contact: String(data.get('contact')), participants: Number(data.get('participants')), purpose: String(data.get('purpose')), time: `${data.get('start')} – ${data.get('end')}`, status: 'Submitted' }];
    setRequests(next);
    try { localStorage.setItem('space-pass-requests', JSON.stringify(next)); } catch { /* Preview still works without storage. */ }
    navigate('Personal requests'); setPersonalType('Facility'); setNotice('Request saved on this device. This is a local preview, not a campus submission.');
  }
  if (isAuth) return <main className="flex min-h-dvh items-center justify-center overflow-x-hidden bg-[#dce4d6] p-5 font-sans text-[#254633] md:p-12">
    <div className="relative grid min-h-[690px] w-full max-w-5xl overflow-hidden rounded-[28px] bg-[#75957e] shadow-xl md:grid-cols-[43%_57%]">
      <div className="relative hidden min-h-full flex-col items-center p-12 md:flex">
        <Campus className="absolute inset-0 h-full w-full" /><div className="absolute inset-0 bg-[#285e45]/65" />
        <div className="relative mt-3"><Logo light /></div>
        <div className="relative mt-auto text-center text-white"><h2 className="text-3xl font-bold">A space for every possibility.</h2><p className="mt-4 text-sm leading-6 text-white">Your campus. Your activities.<br />All in one place.</p></div>
      </div>
      <section className="relative flex flex-col justify-center rounded-[28px] bg-white px-7 py-12 shadow-[-3px_3px_0_#c0c8bc] md:px-14">
        <div className="mb-8 md:hidden"><Logo /></div><h1 className="text-3xl font-bold text-[#285e45]">{screen === 'Login' ? 'Welcome back!' : 'Create Account'}</h1>
        <p className="mt-2 text-sm text-slate-600">{screen === 'Login' ? 'Log in to manage your campus reservations.' : 'Enter your details to get started.'}</p>
        <form className="mt-8 space-y-4" onSubmit={e => { e.preventDefault(); navigate('Dashboard'); setNotice('Welcome! You are exploring a local preview. No account was created or authenticated.'); }}>
          {screen === 'Create Account' && <div className="grid grid-cols-2 gap-3"><Field label="First name"><input required autoComplete="given-name" className={input} /></Field><Field label="Last name"><input required autoComplete="family-name" className={input} /></Field></div>}
          <Field label={screen === 'Login' ? 'School Email' : 'Email'}><input required type="email" autoComplete="email" placeholder="name@school.edu" value={email} onChange={e => setEmail(e.target.value)} className={input} /></Field>
          <Field label="Password"><div className="relative"><input required minLength={8} name="password" type={showPassword ? 'text' : 'password'} autoComplete={screen === 'Login' ? 'current-password' : 'new-password'} placeholder="Enter your password" className={`${input} pr-16`} /><button type="button" aria-pressed={showPassword} onClick={() => setShowPassword(!showPassword)} className="absolute right-2 top-0 min-h-11 px-2 text-xs">{showPassword ? 'Hide' : 'Show'}</button></div></Field>
          {screen === 'Create Account' ? <><p className="text-xs text-slate-600">Use at least 8 characters.</p><Field label="Confirm Password"><input required minLength={8} type="password" autoComplete="new-password" placeholder="Confirm your password" className={input} onInput={e => { const target = e.currentTarget; const password = target.form?.elements.namedItem('password') as HTMLInputElement; target.setCustomValidity(password.value === target.value ? '' : 'Passwords must match.'); }} /></Field></> : <div className="flex items-center justify-between gap-3 text-xs"><label className="flex min-h-11 items-center gap-2"><input type="checkbox" />Remember Me</label><button type="button" className="min-h-11" onClick={() => setNotice('Password recovery is not connected in this preview. Please contact your campus administrator.')}>Forgot Password?</button></div>}
          <button className={`${button} w-full`}>{screen === 'Login' ? 'LOGIN' : 'Create Account'}</button>
        </form>
        <p className="mt-3 text-center text-sm text-slate-600">{screen === 'Login' ? 'New to Space Pass?' : 'Already have an account?'} <button className="min-h-11 font-semibold text-[#285e45]" onClick={() => navigate(screen === 'Login' ? 'Create Account' : 'Login')}>{screen === 'Login' ? 'Create Account.' : 'Login.'}</button></p>
        <div className="my-5 flex items-center gap-3 text-xs text-slate-600"><span className="h-px flex-1 bg-slate-200" />Or<span className="h-px flex-1 bg-slate-200" /></div>
        <button className={`${input} font-semibold text-[#285e45]`} onClick={() => setNotice('Google sign-in is not connected in this preview. Use the form to explore the dashboard.')}><span className="mr-2 font-bold text-blue-600">G</span>Continue with Google</button>
        {notice && <p role="status" className="mt-4 rounded-lg bg-[#edf3e9] p-3 text-sm">{notice}</p>}
        <p className="mt-10 flex items-center justify-center gap-1 text-xs text-slate-600"><Icon name="shield" className="h-3 w-3" /> Secured by DWCC · UI preview</p>
      </section>
    </div>
  </main>;
  return <div className="min-h-dvh overflow-x-hidden bg-[#f7f9f3] font-sans text-[#254633]">
    <aside className={`${menuOpen ? 'flex' : 'hidden'} fixed inset-y-0 left-0 z-30 w-60 flex-col border-r border-[#d3dece] bg-[#dce6d7] px-5 py-6 lg:flex`}>
      <Logo />
      <p className="mb-3 mt-7 text-xs font-semibold">My Workspace</p>
      <nav className="space-y-1">{[['Dashboard', 'grid'], ['Calendar', 'calendar'], ['Facility Request', 'check'], ['Equipment Request', 'file'], ['Personal requests', 'file']].map(([label, icon]) => <button key={label} onClick={() => navigate(label)} className={`flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm focus-visible:ring-2 focus-visible:ring-[#59866c] ${screen === label ? 'bg-[#285e45] font-semibold text-white' : 'hover:bg-white/60'}`}><Icon name={icon} />{label}</button>)}</nav>
      <p className="mb-3 mt-7 text-xs font-semibold">Administration</p>
      {['Resources', 'Reports'].map((label, i) => <button key={label} onClick={() => navigate(label)} className={`flex min-h-11 items-center gap-3 rounded-lg px-3 text-left text-sm ${screen === label ? 'bg-[#285e45] text-white' : 'hover:bg-white/60'}`}><Icon name={i ? 'grid' : 'building'} />{label}</button>)}
      <div className="mt-auto pt-12"><div className="rounded-2xl border border-[#b9cdbf] bg-[#cad8cb] p-4"><Icon name="bell" /><h3 className="mt-3 text-sm font-semibold">Need a hand?</h3><p className="mt-2 text-xs leading-5 text-[#466452]">ISSO for AVR & GYM<br />COMLAB for labs & R-STD</p><button onClick={() => navigate('Reservation Guide')} className="mt-2 min-h-11 text-left text-xs font-semibold underline underline-offset-4">View Submission Guide</button></div>
      <button onClick={() => navigate('Login')} className="mt-4 flex min-h-14 w-full items-center gap-2 rounded-lg bg-white p-3 text-left"><span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#849e91] text-xs text-white">FD</span><span className="flex-1 text-xs"><b className="block">Froydor Dolomay</b><span className="text-slate-600">Requester</span></span><Icon name="logout" /></button></div>
    </aside>
    <div className="lg:ml-60">
      <header className="flex min-h-20 items-center justify-between gap-4 border-b border-[#edf0e9] bg-white px-5 md:px-8">
        <div className="flex min-w-0 items-center gap-4"><button aria-label="Toggle navigation" onClick={() => setMenuOpen(!menuOpen)} className="flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-[#dbe2d8]"><Icon name="menu" /></button><p className="truncate text-sm"><span className="text-slate-600">Workspace &gt; </span>{screen}</p></div>
        <div className="flex items-center gap-3"><label className="hidden items-center gap-2 rounded-full bg-[#e5eae2] px-3 md:flex"><Icon name="search" className="h-4 w-4" /><input aria-label="Search requests" placeholder="Search" value={search} onChange={e => setSearch(e.target.value)} className="min-h-11 w-36 bg-transparent text-sm outline-none" /></label><button aria-label="Notifications" className="flex min-h-11 min-w-11 items-center justify-center" onClick={() => setNotice('You’re all caught up. New updates will appear here.')}><Icon name="bell" /></button><button onClick={() => navigate('Login')} className="min-h-11 rounded-full bg-[#e5eae2] px-4 text-sm">Student</button></div>
      </header>
      <main className="relative isolate min-h-[calc(100dvh-80px)] px-5 py-8 md:px-9">
        <div className="pointer-events-none absolute inset-x-0 bottom-0 top-72 -z-20"><Campus className="h-full w-full" /><div className="absolute inset-0 bg-gradient-to-b from-[#dae4de]/75 to-[#698b7d]/90" /></div>
        <div className="mx-auto max-w-6xl">
          <div className="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div><p className="mb-1 text-xs font-semibold text-[#457b58]">DWCC SPACE PASS</p><h1 className="text-3xl font-semibold tracking-tight">{screen === 'Dashboard' ? 'Good afternoon, Froydor!' : screen}</h1><p className="mt-1 text-sm text-slate-600">{screen === 'Dashboard' ? 'Here’s what’s happening with your spaces, equipment and requests.' : 'Your campus spaces, made simple.'}</p></div>
            {screen !== 'Calendar' && <div className="flex flex-wrap items-center gap-3">
              <button className={button} onClick={() => navigate(screen === 'Facility Request' ? 'Dashboard' : 'Facility Request')}>{screen === 'Facility Request' ? 'Back to Dashboard' : '+ Facility Request'}</button>
              {(screen === 'Dashboard' || screen === 'Facility Request') && <button onClick={() => navigate('Equipment Request')} className={button}>+ Equipment Request</button>}
            </div>}
          </div>
          {notice && <div role="status" className="mb-5 flex items-center justify-between gap-3 rounded-xl border border-[#b1c7b6] bg-[#edf4e9] p-4 text-sm">{notice}<button aria-label="Dismiss notification" onClick={() => setNotice('')} className="min-h-11 min-w-11 text-xl">×</button></div>}
          {screen === 'Equipment Request' && <EquipmentRequestForm onSave={saveEquipmentRequest} />}
          {screen === 'Dashboard' && <>
            <section className="flex flex-wrap items-center justify-between gap-6 rounded-[28px] bg-gradient-to-r from-[#93a99f] to-[#e0e7db] p-7 md:p-9">
              <div><span className="rounded-full bg-[#d7e5d9] px-3 py-2 text-sm font-semibold">Your next approved reservation</span><h2 className="mt-5 text-2xl font-semibold text-[#376c4e]">Student Leadership Forum</h2><p className="mt-2 text-sm text-[#355344]">AVR · Friday, 09 October · 1:00–4:00 PM · 80 participants</p><p className="mt-3 text-sm">Status: Pending</p></div>
              <button className="group ml-auto inline-flex min-h-12 shrink-0 items-center justify-center gap-3 self-center rounded-full border border-[#285e45] bg-[#285e45] py-3 pl-5 pr-3 text-sm font-semibold text-white shadow-sm transition-colors hover:border-[#1b4933] hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#285e45] focus-visible:ring-offset-4 focus-visible:ring-offset-[#dce5d9]" onClick={() => { navigate('Personal requests'); setSearch('Student Leadership'); }}>
                View Request
                <span className="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#285e45]"><Icon name="arrow" className="h-4 w-4 -rotate-45 transition-transform motion-safe:group-hover:translate-x-0.5 motion-safe:group-hover:-translate-y-0.5" /></span>
              </button>
              <div className="rounded-[25px] bg-white px-7 py-5 text-center"><p className="text-xs font-bold">NOVEMBER</p><p className="text-4xl font-semibold">27</p><p className="mt-1 text-xs text-slate-600">Friday</p></div>
              {(() => {
                const request = requests.find(item => item.name === 'Student Leadership Forum' && !item.equipment);
                const steps = ['Submitted', 'Under review', 'Decision recorded'];
                const stage = request?.status === 'For Review' ? 1
                  : request && ['Approved', 'Rejected', 'Declined'].includes(request.status) ? 2 : 0;
                const progress = stage / (steps.length - 1) * 100;
                return <div className="w-full min-w-0 border-t border-[#6b8d78]/40 pt-5">
                  <div className="mb-3 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <h3 className="font-semibold">Request progress</h3>
                    <p className="text-[#294d38]">{steps[stage]} · Step {stage + 1} of {steps.length}</p>
                  </div>
                  <div role="progressbar" aria-label="Student Leadership Forum request progress"
                    aria-valuemin={0} aria-valuemax={100} aria-valuenow={progress}
                    aria-valuetext={`${steps[stage]}, step ${stage + 1} of ${steps.length}`}
                    className="h-2.5 overflow-hidden rounded-full bg-white/70">
                    <div className="h-full rounded-full bg-[#285e45]" style={{ width: `${progress}%` }} />
                  </div>
                  <ol className="mt-3 grid grid-cols-3 gap-2 text-xs text-[#294d38]">
                    {steps.map((step, index) => <li key={step} aria-current={index === stage ? 'step' : undefined}
                      className={`flex items-center gap-1.5 ${index === 1 ? 'justify-center text-center' : index === 2 ? 'justify-end text-right' : ''} ${index <= stage ? 'font-semibold' : ''}`}>
                      <span className={`inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full ${index <= stage ? 'bg-[#285e45] text-white' : 'border border-[#5c7c66] bg-white/70 text-[#294d38]'}`}>{index < stage ? '✓' : index + 1}</span>
                      {step}
                    </li>)}
                  </ol>
                </div>;
              })()}
            </section>
            <div className="my-7 grid grid-cols-2 gap-4 xl:grid-cols-4">{[['Active requests', String(requests.length + 1), 'Across ISSO & COMLAB', 'calendar'], ['Approved', '01', 'Authority decisions recorded', 'check'], ['For review', String(requests.filter(r => r.status === 'For Review').length).padStart(2, '0'), 'Requirements received', 'file'], ['Awaiting submission', String(requests.filter(r => r.status === 'Submitted').length).padStart(2, '0'), 'Manual documents needed', 'file']].map(([label, value, detail, icon]) => <div key={label} className="rounded-sm border border-[#e2e9df] bg-white/95 p-5 shadow-sm"><p className="text-xs font-medium">{label}</p><div className="my-3 flex items-center justify-between"><p className="text-3xl font-semibold">{value}</p><span className="rounded-lg bg-[#edf3e9] p-2 text-[#285e45]"><Icon name={icon} /></span></div><p className="text-xs text-slate-600">{detail}</p></div>)}</div>
          </>}
          {(screen === 'Dashboard' || screen === 'Personal requests') && <section className="rounded-[26px] bg-white p-5 shadow-sm md:p-7"><div className="mb-4 flex flex-wrap items-center justify-between gap-3"><div><h2 className="text-xl font-semibold">My reservation requests</h2><p className="mt-1 text-sm text-slate-600">Track your requests from submission to recorded decision.</p></div>{screen === 'Dashboard' ? <button onClick={() => navigate('Personal requests')} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm">View All</button> : <select aria-label="Filter by status" value={status} onChange={e => setStatus(e.target.value)} className="min-h-11 rounded-lg border border-[#bdcbbf] px-3 text-sm">{['All requests', 'For Review', 'Submitted'].map(x => <option key={x}>{x}</option>)}</select>}</div>{screen === 'Personal requests' && <PersonalRequestTabs requests={requests} selected={personalType} onChange={changePersonalTab} />}<div className="overflow-x-auto" role={screen === 'Personal requests' ? 'tabpanel' : undefined} id={screen === 'Personal requests' ? 'personal-request-panel' : undefined} aria-labelledby={screen === 'Personal requests' ? `personal-tab-${personalType}` : undefined}><table className="w-full min-w-[620px] text-left text-sm"><thead className="bg-[#edf3e8] text-xs text-[#536956]"><tr>{['REQUEST / ACTIVITY', 'VENUE', 'SCHEDULE', 'STATUS', ...(screen === 'Personal requests' ? ['ACTIONS'] : [])].map(x => <th key={x} className="px-4 py-3 font-medium">{x}</th>)}</tr></thead><tbody>{filtered.map((r, i) => <tr key={`${r.name}-${i}`} className="border-b border-[#dce4db] last:border-0"><td className="px-4 py-4 font-medium">{r.name}<span className="mt-1 block text-xs font-normal text-slate-600">SP-{String(requests.indexOf(r) + 238).padStart(4, '0')} · {r.equipment ? 'Equipment' : 'Facility'}</span></td><td className="px-4 py-4">{r.venue}</td><td className="px-4 py-4"><RequestSchedule request={r} /></td><td className="px-4 py-4"><span className={`whitespace-nowrap rounded-full px-3 py-1 text-xs font-medium ${r.status === 'Submitted' ? 'bg-[#285e45] text-white' : 'bg-[#dce9d8] text-[#285e45]'}`}>{r.status}</span></td>{screen === 'Personal requests' && <td className="px-4 py-4"><div className="flex gap-2"><button type="button" aria-label={`View ${r.name}`} onClick={e => openRequest(r, false, e.currentTarget)} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c]">View</button><button type="button" aria-label={`Edit ${r.name}`} onClick={e => openRequest(r, true, e.currentTarget)} className={button}>Edit</button></div></td>}</tr>)}</tbody></table>{!filtered.length && <p className="p-8 text-center text-sm text-slate-600">No requests match your search.</p>}</div></section>}
          {screen === 'Personal requests' && selectedRequest && <RequestDetails key={selectedRequest.index} request={requests[selectedRequest.index]} editing={selectedRequest.editing} onEdit={() => setSelectedRequest({ ...selectedRequest, editing: true })} onClose={closeRequest} onSave={updateRequest} />}
          {screen === 'Dashboard' && <div className="mt-5 grid gap-5 xl:grid-cols-[1.1fr_1fr]"><section className="rounded-[26px] bg-white p-6"><h2 className="mb-5 text-xl font-semibold">Recent Updates</h2><div className="space-y-3">{[['Requirements', 'Digital Design Workshop · COMLAB-1', 'Proposal and facility form logged on 05 Oct.', 'Received'], ['Decision Recorded', 'Student Leadership Forum · ISSO', 'Official approval recorded by the office.', 'Approved'], ['Request', 'Basketball Training · Gym', 'Please submit your documents to ISSO.', 'Submitted']].map(([title, sub, text, tag]) => <div key={title} className="flex items-center gap-3 rounded-2xl border border-[#dce5d7] bg-[#f0f5eb] p-4"><Icon name={tag === 'Approved' ? 'check' : 'file'} className="h-7 w-7 text-[#618671]" /><div className="min-w-0 flex-1"><p className="text-sm font-semibold">{title}</p><p className="mt-1 text-xs text-slate-600">{sub}</p><p className="mt-1 text-xs leading-5 text-slate-600">{text}</p></div><span className="rounded-md bg-[#d7e5d8] px-2 py-1 text-xs font-medium">{tag}</span></div>)}</div></section><section className="rounded-[26px] bg-[#f0f5e9] p-6"><h2 className="text-xl font-semibold">Before Activity</h2><p className="mt-1 text-sm text-slate-600">A little preparation keeps your reservation on track.</p><div className="mt-5 space-y-4">{[['Check Availability', 'Browse the campus schedule and available equipment quantities.', 'Calendar'], ['Create Request', 'Add your activity, venue, person-in-charge and equipment.', 'Facility Request'], ['Submit manually', 'Bring your proposal and facility form to the appropriate office.', 'Reservation Guide']].map(([title, text, target], i) => <button key={title} onClick={() => navigate(target)} className="flex min-h-20 w-full items-center gap-4 rounded-full border-[6px] border-white bg-[#dce5d6] pr-5 text-left shadow-md"><span className={`flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-4xl font-semibold ${i === 0 ? 'bg-[#285e45] text-white' : 'bg-[#849c90] text-white'}`}>{i + 1}</span><span><b className="block text-sm">{title}</b><span className="mt-1 block text-xs leading-4 text-slate-600">{text}</span></span></button>)}</div><button onClick={() => navigate('Reservation Guide')} className="mt-3 min-h-11 w-full text-sm font-semibold">Read the Reservation Guide</button></section></div>}
          {screen === 'Facility Request' && <section className="mx-auto max-w-3xl rounded-[26px] bg-white p-7 shadow-sm"><h2 className="text-xl font-semibold">Activity details</h2><p className="mb-6 mt-2 text-sm text-slate-600">Plan your next campus activity. Requests are saved only on this device.</p>
            <div className="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#c5d6bf] bg-[#edf3e7] p-4">
              <div className="min-w-0 flex-1"><h3 className="text-sm font-semibold">Complete your activity setup</h3><p className="mt-1 text-sm leading-6 text-slate-600">Save your facility request before opening a separate equipment request.</p></div>
              <button type="button" onClick={() => navigate('Equipment Request')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-white px-5 text-sm font-semibold text-[#285e45] transition-colors hover:bg-[#dce9d8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2"><Icon name="file" />Need equipment?<Icon name="arrow" className="h-4 w-4" /></button>
            </div>
            <form onSubmit={submitRequest} className="grid gap-5 md:grid-cols-2"><div className="md:col-span-2"><Field label="Activity / event name"><input name="activity" required placeholder="e.g. Student Leadership Forum" className={input} /></Field></div><Field label="Venue"><select name="venue" className={input}>{venues.map(v => <option key={v}>{v}</option>)}</select></Field><RequestDates /><Field label="Start time"><input type="time" name="start" required className={input} /></Field><Field label="End time"><input type="time" name="end" required className={input} /></Field><Field label="Person-in-charge"><input name="contact" required placeholder="Full name" className={input} /></Field><Field label="Participants"><input name="participants" type="number" min="1" max="500" required placeholder="Number of participants" className={input} /></Field><div className="md:col-span-2"><Field label="Activity description"><textarea name="purpose" required rows={3} className={`${input} py-3`} placeholder="Tell us about your activity" /></Field></div>{facilityError && <p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{facilityError}</p>}<button className={`${button} md:col-span-2`}>Save Facility Request <Icon name="arrow" /></button></form></section>}
          {screen === 'Calendar' && <CalendarView requests={requests} onCreate={() => navigate('Facility Request')} />}
          {screen === 'Resources' && <section className="rounded-[26px] bg-white p-7"><h2 className="mb-5 text-xl font-semibold">Reservation resources</h2>{['Facility Request Form', 'Activity Proposal Checklist', 'Equipment Guidelines', 'Office Directory'].map(x => <details key={x} className="border-b border-[#dbe4d6] py-4"><summary className="min-h-11 cursor-pointer text-base font-semibold">{x}</summary><p className="pb-4 text-sm leading-7 text-slate-600">Contact ISSO for AVR and gym reservations, or the COMLAB office for computer laboratory requests. Prepare your activity proposal, participant count and faculty adviser’s endorsement before visiting the office.</p></details>)}</section>}
          {screen === 'Reports' && <RequestSummaryList requests={requests} />}
          {screen === 'Reservation Guide' && <section className="rounded-[26px] bg-white p-7"><h2 className="text-xl font-semibold">Your reservation, step by step</h2>{[['Check availability', 'Review facilities and schedules before choosing a date.'], ['Create your request', 'Provide your activity, venue, time, participants and person-in-charge.'], ['Submit your documents', 'Bring your activity proposal and facility request form to ISSO or COMLAB.'], ['Wait for the recorded decision', 'The appropriate office reviews and approves your request. A saved request does not guarantee a reservation.']].map(([title, text], i) => <div key={title} className="mt-6 flex gap-4"><span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#dce7d5] font-semibold">{i + 1}</span><div><h3 className="font-semibold">{title}</h3><p className="mt-1 text-sm leading-6 text-slate-600">{text}</p></div></div>)}</section>}
          <footer className="mt-6 flex items-center gap-3 rounded-xl bg-[#c5d6c7]/75 px-5 py-4 text-sm text-[#355343]"><Icon name="shield" className="h-6 w-6" /><span>DWCC Space Pass <span className="mx-2">·</span> Campus reservations, thoughtfully organized.</span></footer>
        </div>
      </main>
    </div>
  </div>;
}

```

## Original `src/SpacePass.tsx`

```tsx
import { useEffect, useState } from 'react';
import { CalendarView, Campus, Icon, Logo } from './App';
import { AccountSettings, PublicPages } from './space-pass-account';
import { RequestForm } from './space-pass-forms';
import { AdminPage, ReleaseReturn, ResourceManagement } from './space-pass-management';
import { Reports, RequestDetail, RequestTable } from './space-pass-records';
import {
  approvalKey, canApprove, canEdit, canSee, conflict, currentStage, facilityOwner,
  localDate, localNow, managers, navFor, requesters, roles, seedState, stageComplete, stock, workflow,
  type Approval, type DemoState, type RecordRequest, type Resource, type Role, type User,
} from './space-pass-model';
import {
  ApprovalProgress, Badge, Card, DataTable, Field, Modal, Notice, ReasonDialog, SignDialog, SummaryCards,
  Tabs, Tracker, fieldClass, formTitle, primary, secondary,
} from './space-pass-ui';

const storageKey = 'dwcc-space-pass-role-prototype-v1';
function loadDemo(): DemoState {
  let state = seedState();
  try { const saved = localStorage.getItem(storageKey); if (saved) { const parsed = JSON.parse(saved) as DemoState; if (Array.isArray(parsed.requests) && Array.isArray(parsed.resources) && Array.isArray(parsed.users)) state = parsed; } } catch { /* Use clearly labeled demo data when storage is unavailable. */ }
  const now = localNow();
  return { ...state, requests: state.requests.map(request => ['Submitted', 'Pending Approval'].includes(request.status) && request.end < now ? { ...request, status: 'Expired' } : request) };
}
export default function SpacePass() {
  const [state, setState] = useState<DemoState>(loadDemo);
  const [userId, setUserId] = useState('demo-0');
  const [page, setPage] = useState('Dashboard');
  const [publicPage, setPublicPage] = useState('');
  const [sidebar, setSidebar] = useState(false);
  const [notice, setNotice] = useState('');
  const [storageError, setStorageError] = useState(false);
  const [openId, setOpenId] = useState('');
  const [editing, setEditing] = useState<RecordRequest | undefined>();
  const [action, setAction] = useState<{ name: string; request: RecordRequest } | null>(null);
  const [notificationPanel, setNotificationPanel] = useState(false);
  const [calendarStatus, setCalendarStatus] = useState('All schedule states');
  const [scheduleMode, setScheduleMode] = useState('Facility');
  const [priority, setPriority] = useState(false);
  const [priorityError, setPriorityError] = useState('');
  const [demoState, setDemoState] = useState('Normal Data');
  const user = state.users.find(item => item.id === userId) || state.users[0];
  const role = user.role;
  const navigation = navFor(role);
  const scoped = state.requests.filter(request => canSee(user, request, state.resources));
  const records = demoState === 'Empty Data' ? [] : scoped;
  const selectedRequest = state.requests.find(request => request.id === openId && canSee(user, request, state.resources));
  const notifications = state.notifications.filter(item => item.role === role && (!item.userId || item.userId === user.id) && (!item.requestId || scoped.some(request => request.id === item.requestId)));
  const unread = notifications.filter(item => !item.read).length;
  const pending = records.filter(request => canApprove(user, request, state.resources));
  useEffect(() => {
    try { localStorage.setItem(storageKey, JSON.stringify(state)); setStorageError(false); } catch { setStorageError(true); }
  }, [state]);
  useEffect(() => {
    const timer = window.setInterval(() => setState(previous => {
      const now = localNow();
      const expired = previous.requests.filter(request => ['Submitted', 'Pending Approval'].includes(request.status) && request.end < now);
      if (!expired.length) return previous;
      return { ...previous, requests: previous.requests.map(request => expired.some(item => item.id === request.id) ? { ...request, status: 'Expired' } : request),
        notifications: [...previous.notifications, ...expired.map(request => ({ id: `expired-${request.id}`, role: request.requesterRole, userId: request.requesterId, title: 'Request expired', text: `${request.title} passed its activity schedule while pending.`, requestId: request.id, time: new Date().toISOString(), read: false }))] };
    }), 60000);
    return () => window.clearInterval(timer);
  }, []);
  function mutate(label: string, record: string, transform: (previous: DemoState) => DemoState, details = '') {
    setState(previous => {
      const next = transform(previous);
      return { ...next, logs: [{ id: `log-${Date.now()}-${Math.random()}`, user: user.name, role, action: label, record, time: new Date().toISOString(), details }, ...next.logs] };
    });
  }
  function navigate(next: string) {
    setPage(next); setSidebar(false); setOpenId(''); setEditing(undefined); setNotice(''); setNotificationPanel(false); setDemoState('Normal Data');
  }
  function enterRole(next: Role) {
    const account = state.users.find(item => item.role === next && item.active);
    if (!account) { setNotice(`No active demo account for ${next}. Use User Management to activate one.`); return; }
    setUserId(account.id); setScheduleMode(['COMLAB', 'ISSO'].includes(next) || !managers.includes(next) ? 'Facility' : 'Equipment'); navigate('Dashboard');
  }
  function updateRecord(request: RecordRequest, label: string) {
    mutate(label, request.id, previous => {
      const updates = [request];
      if (request.linkedId) {
        const child = previous.requests.find(item => item.id === request.linkedId);
        if (child) updates.push({ ...child, items: request.items.map(item => ({ ...item })), status: request.status, rejection: request.rejection, rejectingRole: request.rejectingRole, revision: request.revision, cancellation: request.cancellation,
          approvals: Object.fromEntries(Object.entries(request.approvals).map(([key, record]) => [key, { ...record, documents: [child.id] }])) });
      }
      if (request.parentId) {
        const parent = previous.requests.find(item => item.id === request.parentId);
        if (parent) updates.push({ ...parent, items: request.status === 'Cancelled' ? [] : request.items.map(item => ({ ...item })) });
      }
      return { ...previous, requests: previous.requests.map(item => updates.find(update => update.id === item.id) || item),
        notifications: [{ id: `n-${Date.now()}`, role: request.requesterRole, userId: request.requesterId, title: label, text: `${request.title} · ${request.status}`, requestId: request.id, time: new Date().toISOString(), read: false },
          ...(['Pending Approval', 'Submitted'].includes(request.status) ? (currentStage(request, previous.resources)?.roles || []).map(nextRole => ({ id: `next-${nextRole}-${Date.now()}`, role: nextRole, title: 'Request ready for your review', text: `${request.id} · ${request.title}`, requestId: request.id, time: new Date().toISOString(), read: false })) : []),
          ...previous.notifications] };
    }, request.rejection || request.revision || request.cancellation || '');
    setNotice(`${label}. Updated on this device only; nothing was sent to campus.`);
  }
  function saveRequest(request: RecordRequest) {
    if (!requesters.includes(role)) { setNotice('Unauthorized action: only Students and Advisers submit ordinary requests.'); return; }
    if (editing && !canEdit(user, editing)) { setNotice('Unauthorized action: this request is locked.'); return; }
    if (demoState === 'Failed Submission') { setNotice('Simulated submission failure. Nothing was saved; your form remains available to retry.'); return; }
    let next = { ...request };
    if (role === 'Adviser' && request.type === 'Facility' && request.status !== 'Draft') {
      const endorsement = workflow(request, state.resources).find(stage => stage.roles.includes('Adviser'));
      if (endorsement) next.approvals = { ...request.approvals, [approvalKey(endorsement, 'Adviser')]: {
        role, name: user.name, time: new Date().toISOString(), remarks: 'Applicable self-endorsement recorded with submission consent.', documents: [request.id], signature: request.signature || 'Demo consent',
      } };
    }
    const linkedId = next.type === 'Facility' && next.items.length ? next.linkedId || `${next.id}-EQ` : undefined;
    next = { ...next, linkedId };
    mutate(editing ? 'Request revised' : 'Request saved', next.id, previous => {
      const child: RecordRequest | undefined = linkedId ? { ...next, id: linkedId, type: 'Equipment', parentId: next.id, linkedId: undefined, loi: undefined, loiData: undefined } : undefined;
      return { ...previous, requests: [...previous.requests.filter(item => item.id !== next.id && item.parentId !== next.id).map(item => next.parentId && item.id === next.parentId ? { ...item, items: next.items, start: next.start, end: next.end } : item), next, ...(child ? [child] : [])],
        notifications: [{ id: `n-${Date.now()}`, role, userId: user.id, title: next.status === 'Draft' ? 'Draft saved' : 'Request submitted · demo', text: `${next.title} · ${next.id}`, requestId: next.id, time: new Date().toISOString(), read: false },
          ...(next.status !== 'Draft' ? (currentStage(next, previous.resources)?.roles || []).map(nextRole => ({ id: `submitted-${nextRole}-${Date.now()}`, role: nextRole, title: 'New request for review', text: `${next.title} · ${next.id}`, requestId: next.id, time: new Date().toISOString(), read: false })) : []),
          ...previous.notifications] };
    });
    navigate(role === 'Student' ? 'My Requests' : 'Request History');
    setNotice(`${next.status === 'Draft' ? 'Draft' : 'Request and consent preview'} saved locally${linkedId ? ` with separate linked document ${linkedId}` : ''}. No real transaction or electronic signing occurred.`);
  }
  function editRequest(request: RecordRequest) {
    if (!canEdit(user, request)) { setNotice('Editing is locked. An authorized revision or appeal resolution is required.'); return; }
    setEditing(request); setOpenId(''); setPage(request.type === 'Facility' ? 'FACI Request' : request.type === 'Service' ? 'New Service Request' : 'Equipment Request');
  }
  function requestAction(name: string, request: RecordRequest) {
    if (name === 'edit') { editRequest(request); return; }
    if (name === 'popup') { setNotice('Allow pop-ups for this app to open the PDF preview.'); return; }
    setAction({ name, request });
  }
  function confirmApproval(remarks = 'Approved with explicit demo password confirmation and signature consent.') {
    if (!action) return;
    const request = state.requests.find(item => item.id === action.request.id);
    if (!request || !canApprove(user, request, state.resources)) { setNotice('Unauthorized action: this is not your current approval stage.'); setAction(null); return; }
    const stage = currentStage(request, state.resources)!;
    const documents = signingDocuments(request);
    const signedAt = new Date().toISOString();
    const signature = state.signatures[user.id] || 'Demo consent preview only';
    const record: Approval = { role, name: user.name, time: signedAt, remarks, documents, signature,
      documentSignatures: documents.map(document => ({ document, signature, name: user.name, time: signedAt })) };
    const next = { ...request, approvals: { ...request.approvals, [approvalKey(stage, role)]: record } };
    next.status = workflow(next, state.resources).every(item => stageComplete(next, item)) ? 'Approved' : 'Pending Approval';
    updateRecord(next, next.status === 'Approved' ? 'Fully approved · demo' : 'Approval recorded · demo'); setAction(null);
  }
  function signingDocuments(request: RecordRequest) {
    return [`${request.id} · ${formTitle(request, state.resources)}`,
      ...((role === 'VPAA' || role === 'Dean' && request.classification === 'Non-Academic') && request.type === 'Facility' ? [`${request.id} · Letter of Intent`] : []),
      ...(request.linkedId && (role === 'VPA' || managers.includes(role)) ? [`${request.linkedId} · Linked Equipment Request Form${role !== 'VPA' ? ` · Assigned items only: ${request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role).map(item => state.resources.find(resource => resource.id === item.resourceId)?.name).join(', ')}` : ''}`] : [])];
  }
  function confirmReason(reason: string) {
    if (!action) return;
    const { name } = action;
    const request = state.requests.find(item => item.id === action.request.id);
    if (!request || !canSee(user, request, state.resources)) { setAction(null); return; }
    const own = request.requesterId === user.id;
    let next = { ...request };
    if (['reject', 'revision'].includes(name) && !canApprove(user, request, state.resources)) { setNotice('Unauthorized approval action.'); setAction(null); return; }
    if (name === 'classify' && !(role === 'Adviser' && request.type === 'Facility' && request.department === user.department && ['Submitted', 'Pending Approval'].includes(request.status))) { setNotice('Unauthorized classification correction.'); setAction(null); return; }
    if (name === 'reject') next = { ...next, status: 'Rejected', rejection: reason, rejectingRole: role };
    if (name === 'revision') next = { ...next, status: 'Returned for Revision', revision: reason };
    if (name === 'classify' && role === 'Adviser') next = { ...next, classification: request.classification === 'Academic' ? 'Non-Academic' : 'Academic', remarks: reason };
    if (name === 'cancel' && own && !request.items.some(item => item.released > item.returned + (item.lost || 0)) && ['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision'].includes(request.status)) next = { ...next, status: 'Cancelled', cancellation: reason };
    if (name === 'revoke' && request.status === 'Approved' && Object.values(request.approvals).some(approval => approval.role === role)) next = { ...next, status: 'Revoked', cancellation: reason };
    if (name === 'appeal' && own && request.status === 'Rejected') next = { ...next, status: 'Appeal Pending', appeals: [...request.appeals, { reason, time: new Date().toISOString(), status: 'Pending' }] };
    if (['appeal-authorize', 'appeal-deny'].includes(name) && request.status === 'Appeal Pending' && role === request.rejectingRole) next = { ...next, status: name === 'appeal-authorize' ? 'Returned for Revision' : 'Rejected', revision: name === 'appeal-authorize' ? reason : next.revision,
      appeals: request.appeals.map((appeal, index) => index === request.appeals.length - 1 ? { ...appeal, status: name === 'appeal-authorize' ? 'Revision Authorized' : 'Denied', resolution: reason, reviewer: user.name } : appeal) };
    if (name === 'complete' && role === 'ISSO Lights and Sounds Personnel' && request.type === 'Service') next = { ...next, status: 'Completed', remarks: reason };
    updateRecord(next, name === 'classify' ? `Classification corrected to ${next.classification}${next.classification === 'Academic' ? ' · redirected to VPAA' : ''}` : name.replace(/-/g, ' ')); setAction(null);
  }
  function markRead(id?: string) {
    mutate('Notification read', id || 'all-authorized', previous => ({ ...previous, notifications: previous.notifications.map(item => notifications.some(notification => notification.id === item.id) && (!id || item.id === id) ? { ...item, read: true } : item) }));
  }
  function calendar() {
    const modes = managers.includes(role) ? [...(['COMLAB', 'ISSO'].includes(role) ? ['Facility'] : []), 'Equipment', ...(role === 'ISSO Lights and Sounds Personnel' ? ['Service'] : [])] : ['Facility'];
    const mode = modes.includes(scheduleMode) ? scheduleMode : modes[0];
    const allowedResources = state.resources.filter(resource => resource.kind === mode && (!managers.includes(role) || resource.owner === role));
    const scheduled = state.requests.filter(request => !request.parentId && !['Draft', 'Rejected', 'Cancelled', 'Revoked', 'Expired', 'Returned for Revision', 'Appeal Pending'].includes(request.status)
      && (mode === 'Facility' ? request.type === 'Facility' : mode === 'Service' ? request.type === 'Service' : request.items.some(item => allowedResources.some(resource => resource.id === item.resourceId))));
    const filtered = scheduled.filter(request => calendarStatus === 'All schedule states' || calendarStatus === 'Institutional priority' && request.priority || calendarStatus === 'Unavailable' && request.scheduleKind === 'Unavailable' || calendarStatus === 'Confirmed' && request.status === 'Approved' || calendarStatus === 'Temporary reservation' && ['Submitted', 'Pending Approval'].includes(request.status));
    const calendarRows = filtered.flatMap(request => {
      const assigned = mode === 'Facility' ? allowedResources.filter(resource => resource.id === request.facilityId)
        : mode === 'Service' ? allowedResources.filter(resource => resource.id === request.serviceId)
          : allowedResources.filter(resource => request.items.some(item => item.resourceId === resource.id));
      return assigned.map(resource => ({
        name: canSee(user, request, state.resources) ? `${request.scheduleKind ? request.scheduleKind.toUpperCase() + ' · ' : ''}${request.title} · ${request.status}` : `Reserved campus activity · ${request.status}`,
        venue: resource.name, date: request.start.slice(0, 10), endDate: request.end.slice(0, 10), time: `${request.start.slice(11)} – ${request.end.slice(11)}`, status: request.scheduleKind || (request.status === 'Approved' || request.status === 'Completed' ? 'Confirmed' : 'Temporarily reserved'),
        purpose: canSee(user, request, state.resources) ? request.purpose : 'Activity details are private.',
      }));
    });
    return <div className="space-y-5"><Card title={`${mode} calendar`} description="First-come, first-served · Pending submissions temporarily reserve their time slots. Google Calendar is disconnected; only approved facility reservations are eligible for synchronization.">
      {modes.length > 1 && <Tabs values={modes} value={mode} onChange={setScheduleMode} label="Schedule resource type" />}
      <div className="flex flex-wrap items-end justify-between gap-4"><Field label="Reservation status"><select value={calendarStatus} onChange={event => setCalendarStatus(event.target.value)} className={fieldClass}>{['All schedule states', 'Temporary reservation', 'Confirmed', 'Institutional priority', 'Unavailable'].map(status => <option key={status}>{status}</option>)}</select></Field>
        {['COMLAB', 'ISSO'].includes(role) && <button className={primary} onClick={() => setPriority(true)}>Priority / Unavailable Period</button>}</div>
      <div className="mt-4 flex flex-wrap gap-3">{['Available', 'Temporarily reserved', 'Confirmed', 'Institutional priority', 'Unavailable'].map(value => <Badge key={value} value={value} />)}</div>
      <p className="mt-3 text-sm text-slate-600">Unavailable resources: {allowedResources.filter(resource => resource.unavailable || !resource.active).map(resource => resource.name).join(', ') || 'None'}. Private activity details from other accounts are anonymized. Service availability never consumes physical stock.</p>
    </Card><CalendarView key={`${mode}-${role}`} allowMonthly showCreate={requesters.includes(role)} facilityNames={allowedResources.map(resource => resource.name)} resourceLabel={mode === 'Facility' ? 'Facilities' : mode === 'Service' ? 'Services' : 'Equipment'} requests={calendarRows} onCreate={() => requesters.includes(role) ? navigate(mode === 'Facility' ? 'FACI Request' : 'Equipment Request') : setNotice('Ordinary requests are submitted by Students and Advisers. Use the authorized scheduling tools for institutional priorities.')} /></div>;
  }
  function dashboard() {
    const ownRecords = records.filter(request => !request.parentId);
    const ownPending = ownRecords.filter(request => ['Submitted', 'Pending Approval', 'Appeal Pending'].includes(request.status));
    const upcoming = ownRecords.filter(request => request.end >= new Date().toISOString().slice(0, 16) && ['Approved', 'Pending Approval', 'Submitted'].includes(request.status)).sort((a, b) => a.start.localeCompare(b.start));
    const available = state.resources.filter(resource => resource.owner === role && resource.active);
    const cards: [string, number][] = role === 'System Administrator'
      ? [['Total Users', state.users.length], ['Active Users', state.users.filter(item => item.active).length], ['Students', state.users.filter(item => item.role === 'Student').length], ['Personnel', state.users.filter(item => item.role !== 'Student').length],
        ['Inactive Users', state.users.filter(item => !item.active).length], ['Facility Requests', records.filter(item => item.type === 'Facility').length], ['Equipment Requests', records.filter(item => item.type === 'Equipment').length], ['Audit Events', state.logs.length]]
      : managers.includes(role) ? [['Pending Reviews', pending.length], ['Available Resources', available.length], ['Borrowed Units', available.reduce((sum, resource) => sum + stock(resource, state.requests).borrowed, 0)], ['Overdue Items', records.flatMap(request => request.end < new Date().toISOString().slice(0, 16) ? request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role && item.released > item.returned) : []).length]]
        : [['Total Requests', ownRecords.length], [role === 'Student' ? 'Pending Requests' : role === 'VPA' ? 'Pending Final Approvals' : role === 'Adviser' ? 'Pending Endorsements' : 'Pending Approvals', role === 'Student' ? ownPending.length : pending.length], ['Approved Requests', ownRecords.filter(item => item.status === 'Approved').length], ['Rejected Requests', ownRecords.filter(item => item.status === 'Rejected').length]];
    return <div className="space-y-5">
      {upcoming[0] && role !== 'System Administrator' && <section className="flex flex-wrap items-center justify-between gap-5 rounded-[26px] border border-l-[3px] border-[#d4ded0] border-l-[#8da591] bg-[#fcfdf9] p-6 shadow-sm shadow-[#285e45]/5 md:p-8"><div><p className="text-xs font-semibold uppercase tracking-wider">Upcoming {upcoming[0].status === 'Approved' ? 'approved activity' : 'activity · pending approval'}</p><h2 className="mt-3 text-2xl font-semibold">{upcoming[0].title}</h2><p className="mt-2 text-sm">{upcoming[0].start.replace('T', ' ')} · {state.resources.find(resource => resource.id === upcoming[0].facilityId)?.name || 'Equipment request'}</p><div className="mt-3"></div></div><button className={`${primary} ml-auto rounded-full`} onClick={() => setOpenId(upcoming[0].id)}>View Request <Icon name="arrow" /></button><div className="rounded-2xl bg-white px-6 py-4 text-center"><p className="text-xs font-semibold">{new Date(upcoming[0].start).toLocaleDateString('en-US', { month: 'long' }).toUpperCase()}</p><p className="text-3xl font-semibold">{new Date(upcoming[0].start).getDate()}</p></div><div className="w-full min-w-0 border-t border-[#91aa94] pt-5"><ApprovalProgress request={upcoming[0]} resources={state.resources} users={state.users} compact /></div></section>}
      <SummaryCards items={cards} />
      {role === 'System Administrator' ? <Card title="Recent account & system activity"><DataTable columns={['User', 'Action', 'Record', 'Time']} rows={state.logs.slice(0, 6).map(log => [log.user, log.action, log.record, new Date(log.time).toLocaleString()])} /></Card>
        : <>
          <div className="grid gap-5 xl:grid-cols-2"><Card title={role === 'Student' ? 'Recent requests' : 'Recent approval activity'} action={<button className={secondary} onClick={() => navigate(role === 'Student' ? 'My Requests' : 'Request History')}>View all</button>}><div className="space-y-3">{ownRecords.slice(0, 4).map(request => <article key={request.id} className="rounded-xl border border-[#dce5d7] bg-[#f6f8f2] p-4">
              <button onClick={() => setOpenId(request.id)} className="mb-3 flex min-h-11 w-full items-center justify-between gap-3 rounded-lg text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c]"><span className="min-w-0 text-sm font-semibold">{request.title}<span className="mt-1 block text-xs font-normal text-slate-600">{request.id}</span></span><Icon name="arrow" /></button>
              <ApprovalProgress request={request} resources={state.resources} users={state.users} compact />
            </article>)}</div></Card>
            <Card title="Recent notifications" action={<button className={secondary} onClick={() => navigate('Notifications')}>View all</button>}>{notifications.slice(0, 3).map(item => <div key={item.id} className="mb-3 rounded-xl bg-[#f0f5e9] p-4"><p className="text-sm font-semibold">{item.title}</p><p className="mt-1 text-sm leading-6 text-slate-600">{item.text}</p></div>)}{!notifications.length && <p className="text-sm text-slate-600">No notifications for this account.</p>}</Card></div>
          {['Dean', 'VPAA'].includes(role) && <SummaryCards items={[[`Pending ${role === 'VPAA' ? 'Academic ' : ''}LOI Reviews`, pending.filter(request => request.type === 'Facility' && Boolean(request.loi)).length], ['Department Activities', upcoming.length], ['Approved LOI Records', ownRecords.filter(request => Object.values(request.approvals).some(approval => approval.role === role && approval.documents.some(document => document.includes('Intent')))).length], ['Upcoming Activities', upcoming.length]]} />}
          {role === 'ISSO Lights and Sounds Personnel' && <SummaryCards items={[[ 'Pending Technical Services', records.filter(request => request.type === 'Service' && request.status === 'Pending Approval').length], ['Scheduled Services', records.filter(request => request.type === 'Service' && request.status === 'Approved').length], ['Completed Services', records.filter(request => request.type === 'Service' && request.status === 'Completed').length], ['Available Service Types', state.resources.filter(resource => resource.kind === 'Service' && resource.active).length]]} />}
          <Card title="Upcoming activities"><DataTable columns={['Activity', 'Start', 'End', 'Status']} rows={upcoming.slice(0, 6).map(request => [request.title, request.start.replace('T', ' '), request.end.replace('T', ' '), <Badge value={request.status} />])} /></Card>
          <Card title={managers.includes(role) && !['COMLAB', 'ISSO'].includes(role) ? 'Equipment reservation schedule' : 'Facility availability calendar'} description="See temporary and confirmed reservations; the calendar does not imply live availability." action={<button className={secondary} onClick={() => navigate(managers.includes(role) ? 'Schedule' : 'Calendar')}>Open calendar</button>}><p className="text-sm leading-7 text-slate-600">Plan activities 4–7 days ahead. Submitted requests reserve their time slots temporarily; only fully approved facilities are eligible for Google Calendar synchronization.</p><details className="mt-4"><summary className="min-h-11 cursor-pointer py-3 text-sm font-semibold">Show calendar preview</summary><div className="mt-4">{calendar()}</div></details></Card>
        </>}
    </div>;
  }
  function content() {
    if (selectedRequest) return <RequestDetail request={selectedRequest} state={state} user={user} onAction={requestAction} onBack={() => setOpenId('')} />;
    if (openId) return <Notice error>Unauthorized action: this account cannot access the selected request.</Notice>;
    if (page === 'Dashboard') return dashboard();
    if (['FACI Request', 'Equipment Request', 'New Service Request'].includes(page)) {
      if (!requesters.includes(role)) return <Notice error>Only Students and Advisers may submit ordinary requests.</Notice>;
      return <div className="space-y-5">{page === 'Equipment Request' && !editing && <Card title="Equipment or technical support?" description="Sound and Light can be requested as physical resources or separate technical services. Service assignments do not consume physical stock." action={<button className={secondary} onClick={() => navigate('New Service Request')}>Request Technical Service</button>}><p className="text-sm text-slate-600">Use the equipment form below for physical borrowing, or open a service request for setup and operation support.</p></Card>}<RequestForm key={editing?.id || page} type={page === 'FACI Request' ? 'Facility' : page === 'New Service Request' ? 'Service' : 'Equipment'} state={state} user={user} existing={editing} onSave={saveRequest} onCancel={() => navigate('Dashboard')} /></div>;
    }
    if (page === 'Reports' || page === 'System Reports') return <Reports records={records} state={state} user={user} />;
    if (page === 'Calendar' || page === 'Schedule') return calendar();
    if (['Profile Settings', 'Signature Settings', 'Change Password'].includes(page)) return <AccountSettings key={`${page}-${user.id}`} page={page} user={user} state={state} onUser={next => mutate('Profile updated', next.id, previous => ({ ...previous, users: previous.users.map(item => item.id === next.id ? next : item) }))} onSignature={signature => mutate('Signature preview uploaded', user.id, previous => ({ ...previous, signatures: { ...previous.signatures, [user.id]: signature } }))} onSettings={values => mutate('Preferences updated', user.id, previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />;
    if (['User Management', 'Role Management', 'Department Management', 'Audit Logs', 'System Settings'].includes(page)) return role === 'System Administrator' ? <AdminPage key={page} page={page} state={state} onUsers={(users, label) => mutate(label, 'users', previous => ({ ...previous, users }))} onSettings={values => mutate('System settings saved', 'settings', previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} /> : <Notice error>Administrator permission required.</Notice>;
    if (['Facility Management', 'Equipment Management', 'Technical Services', 'Resource Overview'].includes(page)) {
      const readonly = page === 'Resource Overview';
      if (!managers.includes(role) && !(readonly && role === 'System Administrator')) return <Notice error>Resource-manager permission required.</Notice>;
      return <ResourceManagement key={`${page}-${role}`} kind={page === 'Facility Management' ? 'Facility' : page === 'Technical Services' ? 'Service' : readonly ? 'All' : 'Equipment'} user={user} state={state} readonly={readonly} onSave={resource => { if (resource.owner === role && managers.includes(role)) mutate('Resource updated', resource.id, previous => ({ ...previous, resources: [...previous.resources.filter(item => item.id !== resource.id), resource] })); }} onRemove={id => { if (state.resources.find(resource => resource.id === id)?.owner === role) mutate('Resource removed', id, previous => ({ ...previous, resources: previous.resources.filter(item => item.id !== id) })); }} />;
    }
    if (page === 'Equipment Release and Return') return <ReleaseReturn state={state} records={records} user={user} onUpdate={updateRecord} onIncident={incident => mutate('Equipment incident', incident.requestId, previous => ({ ...previous, incidents: [incident, ...previous.incidents], resources: previous.resources.map(resource => resource.id === incident.resourceId ? { ...resource, unavailable: resource.unavailable + incident.quantity } : resource) }), incident.details)} />;
    if (page === 'Equipment Incidents') {
      const incidents = state.incidents.filter(incident => state.resources.find(resource => resource.id === incident.resourceId)?.owner === role);
      const overdue = records.filter(request => !request.parentId && request.end < new Date().toISOString().slice(0, 16)).flatMap(request => request.items.filter(item => item.released > item.returned && state.resources.find(resource => resource.id === item.resourceId)?.owner === role).map(item => [request.id, request.requester, state.resources.find(resource => resource.id === item.resourceId)?.name, 'Overdue', String(item.released - item.returned), request.end, 'Follow up with borrower; no fines or payments.']));
      return <Card title="Equipment incidents & accountability" description="Overdue, damaged and lost equipment only. No fines, payment collection or financial penalties."><DataTable columns={['Request', 'Requester', 'Equipment', 'Incident', 'Quantity', 'Date', 'Details / Personnel']} rows={[...overdue, ...incidents.map(incident => [incident.requestId, state.requests.find(request => request.id === incident.requestId)?.requester, state.resources.find(resource => resource.id === incident.resourceId)?.name, incident.type, String(incident.quantity), new Date(incident.time).toLocaleString(), `${incident.details} · ${incident.personnel}`])]} /></Card>;
    }
    if (page === 'Notifications') return <Card title="Notification history" description="In-system notifications and Firebase push preview. Push delivery is not connected." action={<button className={secondary} onClick={() => markRead()}>Mark All as Read</button>}>
      {notifications.map(item => <article key={item.id} className={`mb-3 rounded-xl border p-4 ${item.read ? 'border-[#e0e7db] bg-white' : 'border-[#bdd2b4] bg-[#eff5e8]'}`}><div className="flex flex-wrap items-center justify-between gap-3"><h3 className="text-sm font-semibold">{item.title} {!item.read && '· Unread'}</h3><p className="text-xs text-slate-600">{new Date(item.time).toLocaleString()}</p></div><p className="mt-2 text-sm leading-6 text-slate-600">{item.text}</p><div className="mt-3 flex flex-wrap gap-2">{!item.read && <button className={secondary} onClick={() => markRead(item.id)}>Mark as Read</button>}{item.requestId && <button className={secondary} onClick={() => { markRead(item.id); setOpenId(item.requestId!); }}>View Request</button>}</div></article>)}
      {!notifications.length && <p className="text-sm text-slate-600">No notifications for this account.</p>}
    </Card>;
    if (page === 'Appeal') return <Card title="Appeals" description="Submitting an appeal does not unlock editing. Only the rejecting authority may authorize a revision after reviewing it."><DataTable columns={['Request', 'Rejection Reason', 'Rejecting Personnel', 'Appeal Status / Resolution', 'Actions']} rows={records.filter(request => request.requesterId === user.id && ['Rejected', 'Appeal Pending', 'Returned for Revision'].includes(request.status)).map(request => [request.title, request.rejection || 'No rejection recorded', request.rejectingRole || '—', request.appeals[request.appeals.length - 1]?.resolution || request.appeals[request.appeals.length - 1]?.status || 'Not appealed', <div className="flex gap-2"><button className={secondary} onClick={() => setOpenId(request.id)}>View History</button>{request.status === 'Rejected' && <button className={primary} onClick={() => requestAction('appeal', request)}>Appeal</button>}</div>])} /></Card>;
    if (page === 'Service Requests') return <Card title="Technical service requests" description="Service scheduling is independent of physical equipment quantities. Only Students and Advisers submit ordinary requests."><DataTable columns={['Request', 'Activity / Location', 'Schedule', 'Service', 'Status', 'Actions']} rows={records.filter(request => request.type === 'Service').map(request => [request.id, `${request.title} · ${request.facilityId}`, `${request.start} – ${request.end}`, state.resources.find(resource => resource.id === request.serviceId)?.name, <Badge value={request.status} />, <button className={secondary} onClick={() => setOpenId(request.id)}>View / Review</button>])} /></Card>;
    const listRecords = page === 'LOI Review' ? records.filter(request => request.type === 'Facility' && request.loi && (role === 'VPAA' ? request.classification === 'Academic' : request.classification === 'Non-Academic' && request.department === user.department))
      : page === 'Request History' ? records.filter(request => request.requesterId === user.id || Object.values(request.approvals).some(approval => approval.role === role) || request.rejectingRole === role)
        : records;
    return <div className="space-y-5"><RequestTable key={`${page}-${role}`} records={listRecords} state={state} user={user} onOpen={setOpenId} onEdit={editRequest} queue={page === 'Approval Queue'} equipmentOnly={page === 'Equipment Requests'} facilityOnly={page === 'FACI Requests' || page === 'LOI Review'} />
      {role !== 'Student' && records.some(request => request.status === 'Appeal Pending' && request.rejectingRole === role) && <Card title="Appeals awaiting your resolution"><DataTable columns={['Request', 'Reason', 'Action']} rows={records.filter(request => request.status === 'Appeal Pending' && request.rejectingRole === role).map(request => [request.id, request.appeals[request.appeals.length - 1]?.reason, <button className={secondary} onClick={() => setOpenId(request.id)}>Review Appeal</button>])} /></Card>}
    </div>;
  }
  if (publicPage) return <PublicPages key={publicPage} page={publicPage} onPage={setPublicPage} onEnter={() => { setPublicPage(''); enterRole('Student'); setNotice('You are exploring the Student demo. No authentication occurred.'); }} />;
  return <div className="min-h-dvh overflow-x-clip bg-[#f7f9f3] font-sans text-[#254633]">
    <aside className={`${sidebar ? 'flex' : 'hidden'} fixed inset-y-0 left-0 z-40 w-64 flex-col overflow-y-auto border-r border-[#d3dece] bg-[#dce6d7] p-5 lg:flex`}>
      <Logo /><p className="mb-4 mt-7 text-xs font-semibold uppercase tracking-wider">My Workspace</p>
      <nav className="space-y-1" aria-label={`${role} navigation`}>{navigation.map(label => <button key={label} aria-current={page === label ? 'page' : undefined} onClick={() => navigate(label)} className={`flex min-h-11 w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] ${page === label ? 'bg-[#285e45] font-semibold text-white' : 'hover:bg-white/70'}`}><Icon name={label.includes('Dashboard') ? 'grid' : (label === 'Calendar' || label.includes('Schedule')) ? 'calendar' : label.includes('Notification') ? 'bell' : label.includes('Management') ? 'building' : 'file'} />{label}{label === 'Notifications' && unread > 0 && <span className="ml-auto rounded-full bg-white px-2 text-xs text-[#285e45]">{unread}</span>}</button>)}</nav>
      <div className="mt-auto pt-8"><div className="rounded-2xl border border-[#bbceba] bg-[#cedccb] p-4"><p className="text-sm font-semibold">Need a hand?</p><p className="mt-2 text-xs leading-6 text-[#3f5e47]">ISSO for AVR & Gymnasium<br />COMLAB for laboratories & M-310<br />Equipment: contact its assigned office.</p></div><p className="mt-4 text-xs text-slate-600">DWCC Space Pass · UI/UX prototype</p></div>
    </aside>
    {sidebar && <button aria-label="Close navigation" className="fixed inset-0 z-30 bg-[#183527]/50 lg:hidden" onClick={() => setSidebar(false)} />}
    <div className="min-w-0 lg:ml-64">
      <header className="sticky top-0 z-20 flex min-h-20 flex-wrap items-center justify-between gap-3 border-b border-[#e6ecdf] bg-white px-5 py-3 shadow-sm md:px-8">
        <div className="flex min-w-0 items-center gap-3"><button aria-label="Toggle navigation" className={secondary} onClick={() => setSidebar(!sidebar)}><Icon name="menu" /></button><p className="truncate text-sm"><span className="text-slate-600">Workspace &gt; </span>{selectedRequest ? selectedRequest.id : page}</p></div>
        <div className="flex items-center gap-3"><div className="relative"><button aria-label={`Notifications, ${unread} unread`} aria-expanded={notificationPanel} className="relative flex min-h-11 min-w-11 items-center justify-center rounded-full hover:bg-[#edf3e7] focus-visible:ring-2" onClick={() => setNotificationPanel(!notificationPanel)}><Icon name="bell" />{unread > 0 && <span className="absolute right-0 top-0 rounded-full bg-[#285e45] px-1.5 text-xs text-white">{unread}</span>}</button>
          {notificationPanel && <div className="absolute right-0 top-14 z-30 w-[min(340px,85vw)] rounded-2xl border border-[#cdddc4] bg-white p-4 shadow-xl"><h2 className="mb-3 font-semibold">Notifications</h2>{notifications.slice(0, 3).map(item => <button key={item.id} onClick={() => { markRead(item.id); navigate('Notifications'); if (item.requestId) setOpenId(item.requestId); }} className="mb-2 min-h-11 w-full rounded-lg bg-[#f1f6e9] p-3 text-left text-sm"><b className="block">{item.title}</b><span className="mt-1 block text-slate-600">{item.text}</span></button>)}{!notifications.length && <p className="text-sm text-slate-600">You’re all caught up.</p>}<button className={`${secondary} mt-2 w-full`} onClick={() => navigate('Notifications')}>View notification history</button></div>}</div>
          <details className="relative"><summary className="flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-full bg-[#e5eae2] px-4 text-sm font-semibold">{role}<span aria-hidden="true">⌄</span></summary><div className="absolute right-0 top-14 w-64 rounded-2xl border border-[#ccd9c4] bg-white p-3 shadow-xl"><p className="px-3 py-2 text-sm font-semibold">{user.name}</p>{['Profile Settings', 'Signature Settings', 'Change Password', 'Logout'].map(label => <button className="min-h-11 w-full rounded-lg px-3 text-left text-sm hover:bg-[#edf3e7] focus-visible:ring-2" key={label} onClick={event => { event.currentTarget.closest('details')?.removeAttribute('open'); if (label === 'Logout') { setPublicPage('Landing Page'); setNotice(''); } else navigate(label); }}>{label}</button>)}</div></details>
        </div>
      </header>
      <div className="flex flex-wrap items-center justify-between gap-3 border-b border-[#d5e0cd] bg-[#edf3e5] px-5 py-3 text-sm md:px-8"><p><b>Demonstration workspace</b> · Sample + local-device data. Not a live Laravel system.</p><div className="flex flex-wrap items-center gap-3"><label className="flex items-center gap-2 text-xs font-semibold">Preview role<select aria-label="Preview one assigned demo role" value={role} onChange={event => enterRole(event.target.value as Role)} className={`${fieldClass} max-w-60`}>{roles.map(value => <option key={value}>{value}</option>)}</select></label><button onClick={() => setPublicPage('Landing Page')} className={secondary}>Public pages</button></div></div>
      <main className="relative isolate min-h-[calc(100dvh-160px)] px-5 py-7 md:px-8">
        <div className="pointer-events-none absolute inset-x-0 bottom-0 top-80 -z-20"><Campus className="h-full w-full" /><div className="absolute inset-0 bg-gradient-to-b from-[#e2e9df]/90 to-[#8ba395]/95" /></div>
        <div className="mx-auto max-w-[1450px] space-y-5">
          <div className="flex flex-wrap items-start justify-between gap-4"><div><p className="mb-1 text-xs font-semibold text-[#457b58]">DWCC SPACE PASS</p><h1 className="text-3xl font-semibold tracking-tight">{page === 'Dashboard' ? `Good afternoon, ${user.name.split(' ')[0]}!` : selectedRequest ? 'Request details' : page}</h1><p className="mt-2 text-sm text-slate-600">{role} workspace · {user.department}</p></div>{requesters.includes(role) && <div className="flex flex-wrap gap-2"><button className={primary} onClick={() => navigate('FACI Request')}>+ Facility Request</button><button className={primary} onClick={() => navigate('Equipment Request')}>+ Equipment Request</button></div>}</div>
          <details className="rounded-xl border border-[#cfddc5] bg-[#f8faf4] px-4"><summary className="min-h-11 cursor-pointer py-3 text-xs font-semibold text-[#3d6047]">Prototype state controls · testing only</summary><div className="flex flex-wrap items-end gap-3 pb-4"><Field label="Preview state"><select value={demoState} onChange={event => setDemoState(event.target.value)} className={fieldClass}>{['Normal Data', 'Empty Data', 'Loading', 'Validation Error', 'Failed Submission', 'Unauthorized Action'].map(value => <option key={value}>{value}</option>)}</select></Field><p className="max-w-xl text-xs leading-6 text-slate-600">Other states—approval, rejection, revision, appeal, conflict, stock shortage and cancellation—are reached through the corresponding demo actions. Failed Submission prevents the next save without discarding the form.</p></div></details>
          {storageError && <Notice error>Device storage is full or unavailable. Changes are kept in this browser session only.</Notice>}
          {notice && <div className="flex items-center justify-between gap-3 rounded-xl border border-[#bfceb5] bg-[#f0f5e8] p-4 text-sm leading-6" role="status"><span>{notice}</span><button aria-label="Dismiss message" className="min-h-11 min-w-11" onClick={() => setNotice('')}>×</button></div>}
          {demoState === 'Loading' ? <Card title="Loading preview"><div role="status" className="flex items-center gap-3 p-8 text-sm"><span className="h-5 w-5 rounded-full border-2 border-[#b7cdb0] border-t-[#285e45] motion-safe:animate-spin" />Loading your authorized records… Select Normal Data to continue.</div></Card>
            : demoState === 'Unauthorized Action' ? <Notice error>Unauthorized action. This account does not have permission to access that record or perform that action.</Notice>
              : <>{demoState === 'Validation Error' && <Notice error>Validation preview: end date must follow the start date, required documents must be attached, and requested quantities must be available.</Notice>}{content()}</>}
          <footer className="flex flex-wrap items-center gap-2 rounded-xl bg-[#dae5d5]/90 px-5 py-4 text-xs text-[#355343]"><Icon name="shield" className="h-4 w-4" />DWCC Space Pass · Demonstration only · Local browser data · No authentication, signing, push or calendar integration is active.</footer>
        </div>
      </main>
    </div>
    {action?.name === 'approve' && <SignDialog user={user} signature={state.signatures[user.id]} action={role === 'VPA' ? 'Final approval' : 'Approve / Endorse'} documents={signingDocuments(action.request)} onCancel={() => setAction(null)} onConfirm={confirmApproval} />}
    {action && action.name !== 'approve' && <ReasonDialog title={action.name === 'classify' ? `Change classification to ${action.request.classification === 'Academic' ? 'Non-Academic' : 'Academic'}${action.request.classification === 'Non-Academic' ? ' and redirect to VPAA' : ''}?` : `${action.name.replace(/-/g, ' ')} · ${action.request.id}`} onCancel={() => setAction(null)} onConfirm={confirmReason} />}
    {priority && <Modal title="Priority reservation / unavailable period" onClose={() => setPriority(false)}><form className="space-y-5" onSubmit={event => {
      event.preventDefault(); if (!['COMLAB', 'ISSO'].includes(role)) return;
      const data = new FormData(event.currentTarget);
      const request: RecordRequest = { id: `SCHEDULE-DEMO-${Date.now()}`, type: 'Facility', title: String(data.get('title')), requesterId: user.id, requester: user.name, requesterRole: role, department: role, facilityId: String(data.get('facility')), start: String(data.get('start')), end: String(data.get('end')), classification: 'Non-Academic', purpose: String(data.get('purpose')), applied: localDate(), status: 'Approved', priority: data.get('kind') === 'Institutional priority', scheduleKind: data.get('kind') as RecordRequest['scheduleKind'], approvals: {}, items: [], appeals: [] };
      if (request.end <= request.start || conflict(request, state.requests)) { setPriorityError('Invalid period or schedule conflict. Choose a free period; existing reservations are not silently overridden.'); return; }
      mutate(request.scheduleKind || 'Schedule period recorded', request.id, previous => ({ ...previous, requests: [...previous.requests, request] }), request.purpose); setPriority(false); setPriorityError('');
    }}>
      <Notice>Authorized scheduling action, not an ordinary requester approval. Existing conflicts must be resolved before recording a priority period.</Notice>
      <Field label="Schedule period type"><select name="kind" className={fieldClass}><option>Institutional priority</option><option>Unavailable</option></select></Field>
      <Field label="Institutional activity"><input name="title" required className={fieldClass} /></Field>
      <Field label="Assigned facility"><select name="facility" className={fieldClass}>{state.resources.filter(resource => resource.kind === 'Facility' && resource.owner === role && resource.active && !resource.unavailable).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field>
      <div className="grid gap-3 md:grid-cols-2"><Field label="Start"><input type="datetime-local" name="start" required className={fieldClass} /></Field><Field label="End"><input type="datetime-local" name="end" required className={fieldClass} /></Field></div>
      <Field label="Reason / authority reference"><textarea name="purpose" required className={fieldClass} rows={3} /></Field>{priorityError && <Notice error>{priorityError}</Notice>}<button className={primary}>Record Schedule Period</button>
    </form></Modal>}
  </div>;
}

```

## Original `src/index.css`

```css
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
@import 'tailwindcss';

@theme {
  --font-sans: 'Inter', sans-serif;
  --breakpoint-md: 50rem;
}

```

## Original `src/main.tsx`

```tsx
import React from 'react'
import ReactDOM from 'react-dom/client'
import App from './SpacePass'
import './index.css'

ReactDOM.createRoot(document.getElementById('root')!).render(
  <React.StrictMode>
    <App />
  </React.StrictMode>,
)

```

## Original `src/space-pass-account.tsx`

```tsx
import { useState, type FormEvent } from 'react';
import { Campus, Logo } from './App';
import { departments, type DemoState, type User } from './space-pass-model';
import { Card, Field, Notice, SignaturePreview, fieldClass, primary, secondary } from './space-pass-ui';

export function PublicPages({ page, onPage, onEnter }: { page: string; onPage: (page: string) => void; onEnter: () => void }) {
  const [email, setEmail] = useState('');
  const [show, setShow] = useState(false);
  const [message, setMessage] = useState('');
  const [success, setSuccess] = useState(false);
  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault(); setMessage('');
    const form = new FormData(event.currentTarget);
    if (!email.toLowerCase().endsWith('@dwcc.edu.ph')) { setMessage('Use your institutional email ending in @dwcc.edu.ph.'); return; }
    if (['Student Registration', 'Reset Password'].includes(page) && form.get('password') !== form.get('confirm')) { setMessage('Passwords do not match.'); return; }
    if (page === 'Login') { onEnter(); return; }
    if (page === 'Student Registration') { onPage('Email Verification'); return; }
    setSuccess(true);
  }
  function navigate(next: string) { setMessage(''); setSuccess(false); onPage(next); }
  if (page === 'Landing Page') return <main className="min-h-dvh bg-[#f5f8f0] text-[#254633]">
    <header className="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 md:px-12"><Logo /><nav className="flex gap-3" aria-label="Public navigation"><button onClick={() => navigate('Login')} className={secondary}>Login</button><button onClick={() => navigate('Student Registration')} className={primary}>Student Registration</button></nav></header>
    <div className="relative isolate flex min-h-[75dvh] items-center px-6 py-16 md:px-16"><Campus className="absolute inset-0 -z-20 h-full w-full" /><div className="absolute inset-0 -z-10 bg-[#163e2d]/80" />
      <div className="max-w-2xl text-white"><p className="mb-5 text-sm font-semibold uppercase tracking-widest">Divine Word College of Calapan</p><h1 className="text-4xl font-semibold leading-tight md:text-6xl">A space for every<br />possibility.</h1><p className="mt-6 max-w-xl text-base leading-8 text-white">Request campus facilities, borrow equipment, and follow each approval in one place. Built around the way our campus works.</p><div className="mt-8 flex flex-wrap gap-3"><button className={`${primary} border border-white`} onClick={() => navigate('Login')}>Get started</button><button className="min-h-11 rounded-lg border border-white px-5 text-sm font-semibold text-white focus-visible:ring-2" onClick={onEnter}>Explore Student demo</button></div><p className="mt-6 text-sm text-white">UI/UX prototype only · No real authentication, submissions or integrations.</p></div>
    </div><div className="mx-auto grid max-w-6xl gap-5 px-6 py-10 md:grid-cols-3">{[['Find your facility', 'Browse facility calendars and choose an appropriate schedule.'], ['Request with confidence', 'Separate facility and equipment forms with clear approval routes.'], ['Track every step', 'See decisions, authorized revisions and borrowing accountability.']].map(([title, text]) => <Card key={title} title={title}><p className="text-sm leading-7 text-slate-600">{text}</p></Card>)}</div>
  </main>;
  return <main className="flex min-h-dvh items-center justify-center bg-[#dce4d6] p-4 font-sans text-[#254633] md:p-10">
    <div className="grid w-full max-w-5xl overflow-hidden rounded-[28px] bg-white shadow-lg md:grid-cols-[42%_58%]">
      <aside className="relative isolate hidden min-h-[720px] flex-col justify-between p-10 md:flex"><Campus className="absolute inset-0 -z-20 h-full w-full" /><div className="absolute inset-0 -z-10 bg-[#285e45]/75" /><Logo light /><p className="text-3xl font-semibold leading-tight text-white">Your campus.<br />Your activities.<br />All in one place.</p></aside>
      <section className="p-7 md:p-12"><button className="mb-8 min-h-11 text-sm font-semibold" onClick={() => navigate('Landing Page')}>← Back to Space Pass</button>
        <h1 className="text-3xl font-semibold">{page === 'Login' ? 'Welcome back!' : page}</h1><p className="mb-6 mt-2 text-sm leading-6 text-slate-600">{page === 'Student Registration' ? 'Students only. Personnel accounts are created by the System Administrator.' : 'Institutional account access · demonstration interface'}</p>
        <Notice>Prototype only. No real password is verified or stored, and no email is sent. Do not enter a real password.</Notice>
        {page === 'Email Verification' ? <div className="mt-6 space-y-5"><p className="text-sm leading-7">A real application would send a verification link to your school email. In this preview, use the confirmation below to explore the verified state.</p><button className={primary} onClick={() => setSuccess(true)}>Simulate verified email</button><button className={secondary} onClick={() => setMessage('Verification resend simulated. No email was sent.')}>Resend verification</button>{success && <Notice>Email verification state demonstrated. <button onClick={() => navigate('Login')} className="min-h-11 underline">Continue to Login</button></Notice>}</div>
          : success ? <div className="mt-6 space-y-4"><Notice>{page === 'Forgot Password' ? 'Recovery confirmation preview: if an account exists, the real system would send a recovery link. No email was sent.' : 'Password reset success state demonstrated. No real password was changed.'}</Notice>{page === 'Forgot Password' && <button onClick={() => navigate('Reset Password')} className={primary}>Preview Reset Password</button>}<button onClick={() => navigate('Login')} className={secondary}>Return to Login</button></div>
            : <form onSubmit={submit} className="mt-6 space-y-4">
              {page === 'Student Registration' && <><div className="grid gap-3 md:grid-cols-2"><Field label="First name"><input required name="first" autoComplete="given-name" className={fieldClass} /></Field><Field label="Last name"><input required name="last" autoComplete="family-name" className={fieldClass} /></Field></div><Field label="Department"><select className={fieldClass}>{departments.map(department => <option key={department}>{department}</option>)}</select></Field></>}
              <Field label="School email"><input type="email" required value={email} onChange={event => setEmail(event.target.value)} placeholder="name@dwcc.edu.ph" autoComplete="email" className={fieldClass} /></Field>
              {page !== 'Forgot Password' && <Field label={page === 'Reset Password' ? 'New password (demo)' : 'Password (demo)'}><div className="flex gap-2"><input type={show ? 'text' : 'password'} name="password" required minLength={8} autoComplete="off" className={fieldClass} placeholder="At least 8 characters" /><button type="button" className={secondary} aria-pressed={show} onClick={() => setShow(!show)}>{show ? 'Hide' : 'Show'}</button></div></Field>}
              {['Student Registration', 'Reset Password'].includes(page) && <Field label="Confirm password"><input name="confirm" type={show ? 'text' : 'password'} minLength={8} required autoComplete="off" className={fieldClass} /></Field>}
              {message && <Notice error>{message}</Notice>}
              <button className={`${primary} w-full`}>{page === 'Login' ? 'Login to Student demo' : page === 'Forgot Password' ? 'Send recovery link (demo)' : page === 'Reset Password' ? 'Reset password (demo)' : 'Create Student account (demo)'}</button>
              {page === 'Login' && <div className="flex flex-wrap justify-between gap-2"><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Forgot Password')}>Forgot Password?</button><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Student Registration')}>Create Student Account</button></div>}
            </form>}
        {message && page === 'Email Verification' && <div className="mt-4"><Notice>{message}</Notice></div>}
        <p className="mt-8 text-center text-xs text-slate-600">DWCC Space Pass · Student-friendly campus management</p>
      </section>
    </div>
  </main>;
}
export function AccountSettings({ page, user, state, onUser, onSignature, onSettings }: {
  page: string; user: User; state: DemoState; onUser: (user: User) => void;
  onSignature: (signature: string) => void; onSettings: (values: Record<string, string>) => void;
}) {
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');
  const [show, setShow] = useState(false);
  if (page === 'Signature Settings') return <Card title="Electronic signature settings" description="Upload an image of your own signature. No drawing canvas, delegation or impersonation.">
    <div className="max-w-xl space-y-5"><SignaturePreview src={state.signatures[user.id]} name={user.name} />
      <Field label={state.signatures[user.id] ? 'Replace signature' : 'Upload signature'} hint="PNG or JPG, clear transparent / white background, tightly cropped, up to 250 KB for local demo storage.">
        <input type="file" accept="image/png,image/jpeg" className={fieldClass} onChange={event => {
          const file = event.target.files?.[0]; if (!file) return;
          if (!['image/png', 'image/jpeg'].includes(file.type) || file.size > 250 * 1024) { setError('Choose a PNG or JPG no larger than 250 KB.'); return; }
          const reader = new FileReader(); reader.onload = () => { onSignature(String(reader.result)); setMessage('Signature preview saved locally. It will only be applied after explicit consent.'); setError(''); }; reader.onerror = () => setError('Unable to read that image. Try again.'); reader.readAsDataURL(file);
        }} />
      </Field><Notice>Logging in never signs a document. Every submission and approval requires a separate password-confirmation and consent dialog.</Notice>
      {error && <Notice error>{error}</Notice>}{message && <Notice>{message}</Notice>}
    </div>
  </Card>;
  if (page === 'Change Password') return <Card title="Change password" description="Prototype only — this form demonstrates validation and confirmation; it does not update an authentication system."><form className="max-w-xl space-y-5" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget);
    if (data.get('next') !== data.get('confirm')) { setError('New passwords do not match.'); return; }
    setError(''); setMessage('Password-change success state demonstrated. No real password was stored or changed.'); event.currentTarget.reset();
  }}>
    {['Current password', 'New password', 'Confirm new password'].map((label, index) => <Field key={label} label={`${label} (demo)`}><input type={show ? 'text' : 'password'} name={['current', 'next', 'confirm'][index]} required minLength={index ? 8 : 4} autoComplete="off" className={fieldClass} /></Field>)}
    <button type="button" aria-pressed={show} onClick={() => setShow(!show)} className={secondary}>{show ? 'Hide passwords' : 'Show passwords'}</button>
    {error && <Notice error>{error}</Notice>}{message && <Notice>{message}</Notice>}<button className={primary}>Update password (demo)</button>
  </form></Card>;
  return <Card title="Profile settings" description="One assigned role per account. Role and department changes are administrator-controlled."><form className="grid max-w-3xl gap-5 md:grid-cols-2" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget); onUser({ ...user, name: String(data.get('name')) }); onSettings({ [`push-${user.id}`]: data.get('push') === 'on' ? 'enabled' : 'disabled' }); setMessage('Profile and notification preferences saved on this device.');
  }}>
    <Field label="Full name"><input required name="name" defaultValue={user.name} className={fieldClass} /></Field><Field label="Institutional email"><input readOnly value={user.email} className={fieldClass} /></Field>
    <Field label="Assigned role"><input readOnly value={user.role} className={fieldClass} /></Field><Field label="Department / office"><input readOnly value={user.department} className={fieldClass} /></Field>
    <label className="flex min-h-11 items-center gap-3 text-sm md:col-span-2"><input name="push" type="checkbox" defaultChecked={state.settings[`push-${user.id}`] !== 'disabled'} />Enable Firebase push notifications (integration not connected)</label>
    <p className="text-sm leading-6 text-slate-600 md:col-span-2">In-system notification history remains available. School email is reserved for verification and password recovery.</p>
    {message && <div className="md:col-span-2"><Notice>{message}</Notice></div>}<button className={primary}>Save profile</button>
  </form></Card>;
}

```

## Original `src/space-pass-forms.tsx`

```tsx
import { useState, type FormEvent } from 'react';
import { conflict, localDate, localNow, stock, type DemoState, type Item, type RecordRequest, type User } from './space-pass-model';
import { ApprovalProgress, Badge, Card, Field, Modal, Notice, SignDialog, fieldClass, formTitle, primary, requestRows, secondary } from './space-pass-ui';

export function EquipmentPicker({ state, start, end, items, onChange }: {
  state: DemoState; start: string; end: string; items: Item[]; onChange: (items: Item[]) => void;
}) {
  const [office, setOffice] = useState('All offices');
  const [search, setSearch] = useState('');
  const equipment = state.resources.filter(resource => resource.kind === 'Equipment' && resource.active);
  const offices = Array.from(new Set(equipment.map(resource => resource.owner)));
  return <div className="space-y-4">
    <div className="grid gap-3 md:grid-cols-2"><Field label="Search equipment"><input value={search} onChange={event => setSearch(event.target.value)} className={fieldClass} placeholder="Equipment name or category" /></Field>
      <Field label="Managing office"><select value={office} onChange={event => setOffice(event.target.value)} className={fieldClass}><option>All offices</option>{offices.map(owner => <option key={owner}>{owner}</option>)}</select></Field></div>
    <div className="max-h-96 space-y-3 overflow-y-auto rounded-xl border border-[#dce5d7] p-3">
      {equipment.filter(resource => (office === 'All offices' || resource.owner === office) && `${resource.name} ${resource.category}`.toLowerCase().includes(search.toLowerCase())).map(resource => {
        const available = stock(resource, state.requests, start, end).available;
        return <div key={resource.id} className="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#f3f6ee] p-4">
          <div className="min-w-0 flex-1"><h3 className="text-sm font-semibold">{resource.name}</h3><p className="mt-1 text-xs text-slate-600">{resource.category} · {resource.owner}</p><p className="mt-1 text-sm">{available} available for selected period</p></div>
          <Field label="Quantity"><input aria-label={`Requested quantity for ${resource.name}`} type="number" min={0} max={available} step={1} value={items.find(item => item.resourceId === resource.id)?.quantity || 0} onChange={event => onChange([...items.filter(item => item.resourceId !== resource.id), { resourceId: resource.id, quantity: Number(event.target.value), released: 0, returned: 0 }].filter(item => item.quantity > 0))} className={`${fieldClass} max-w-24`} /></Field>
        </div>;
      })}
      {!equipment.some(resource => (office === 'All offices' || resource.owner === office) && `${resource.name} ${resource.category}`.toLowerCase().includes(search.toLowerCase())) && <p className="p-5 text-sm text-slate-600">No matching equipment.</p>}
    </div>
    <p className="text-sm font-medium">{items.length} selected item types · {items.reduce((total, item) => total + item.quantity, 0)} units</p>
  </div>;
}
export function RequestForm({ type, state, user, existing, onSave, onCancel }: {
  type: 'Facility' | 'Equipment' | 'Service'; state: DemoState; user: User; existing?: RecordRequest;
  onSave: (request: RecordRequest) => void; onCancel: () => void;
}) {
  const [request, setRequest] = useState<RecordRequest>(() => existing ? { ...existing, items: existing.items.map(item => ({ ...item })) } : ({
    id: `${type === 'Facility' ? 'FACI' : type === 'Service' ? 'SRV' : 'EQ'}-DEMO-${Date.now().toString().slice(-7)}`,
    type, title: '', requesterId: user.id, requester: user.name, requesterRole: user.role, department: user.department,
    facilityId: type === 'Facility' ? state.resources.find(resource => resource.kind === 'Facility' && resource.active)?.id || '' : '',
    classification: 'Academic', purpose: '', start: `${localDate(5)}T09:00`, end: `${localDate(5)}T12:00`,
    applied: localDate(), status: 'Draft', items: [], approvals: {}, appeals: [],
  }));
  const [review, setReview] = useState(false);
  const [sign, setSign] = useState(false);
  const [linkedForm, setLinkedForm] = useState(false);
  const [error, setError] = useState('');
  const update = (patch: Partial<RecordRequest>) => setRequest(previous => ({ ...previous, ...patch }));
  const facility = state.resources.find(resource => resource.id === request.facilityId);
  const alternativeFacilities = state.resources.filter(resource => resource.kind === 'Facility' && resource.active && !resource.unavailable
    && !conflict({ ...request, facilityId: resource.id }, state.requests));
  const ownState = { ...state, requests: state.requests.filter(item => item.id !== request.id && item.id !== request.linkedId) };
  const clash = type === 'Facility' ? conflict(request, ownState.requests) : undefined;
  function validate() {
    if (!request.title.trim() || !request.purpose.trim()) return 'Enter an activity name and purpose.';
    if (!request.start || !request.end || request.end <= request.start) return 'End date and time must be after the start.';
    if (request.start < localNow() && !existing) return 'Choose an upcoming date and time.';
    if (type === 'Facility') {
      const days = Math.round((new Date(request.start.slice(0, 10) + 'T12:00:00').getTime() - new Date(localDate() + 'T12:00:00').getTime()) / 86400000);
      if (days < 4 || days > 7) return 'Submit a facility request 4–7 days before the activity. Update the activity start date.';
      if (!facility?.active || facility.unavailable) return 'This facility is unavailable. Select an alternative.';
      if (clash) return 'Scheduling conflict: this period is temporarily reserved or confirmed. Select another facility or schedule.';
      if (!request.loi) return 'Upload a Letter of Intent before submitting a facility request.';
    }
    if (type === 'Equipment' && !request.items.length) return 'Select at least one equipment item.';
    if (type === 'Service' && !request.serviceId) return 'Select a technical service.';
    if (type === 'Service' && state.requests.some(item => item.type === 'Service' && item.serviceId === request.serviceId && !['Rejected', 'Cancelled', 'Completed'].includes(item.status) && item.start < request.end && item.end > request.start && item.id !== request.id)) return 'This technical service already has an assignment in the selected period. Choose another time.';
    const insufficient = request.items.find(item => {
      const resource = state.resources.find(resource => resource.id === item.resourceId);
      return !resource || !resource.active || item.quantity > stock(resource, ownState.requests, request.start, request.end).available;
    });
    return insufficient ? 'Insufficient equipment quantity for the selected period. Reduce your quantities or change the dates.' : '';
  }
  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault(); const message = validate(); setError(message); if (!message) setReview(true);
  }
  function upload(file: File | undefined, kind: 'loi' | 'floorPlan') {
    if (!file) return;
    if (!['application/pdf', 'image/png', 'image/jpeg'].includes(file.type) || file.size > 1024 * 1024) { setError('Upload a PDF, PNG or JPG no larger than 1 MB for this local prototype.'); return; }
    const reader = new FileReader(); reader.onload = () => { update({ [kind]: file.name, [kind === 'loi' ? 'loiData' : 'floorPlanData']: String(reader.result) }); setError(''); };
    reader.onerror = () => setError('File could not be read. Try uploading it again.'); reader.readAsDataURL(file);
  }
  return <div className="space-y-5">
    <Notice>Demonstration form · No campus submission or legal signing occurs. {type === 'Facility' ? 'Facility requests must be submitted 4–7 days before the activity. Weekends and multi-day activities are supported.' : type === 'Equipment' ? 'Standalone equipment requests do not require an LOI. Owners review only their assigned items.' : 'Technical service availability is scheduled separately from physical equipment stock.'}{user.role === 'Adviser' && type === 'Facility' && ' Signing your own applicable facility request also explicitly consents to Adviser self-endorsement; no redundant endorsement stage is added.'}</Notice>
    <Card title={existing ? 'Current request status & approval stage' : 'Request status & planned approval route'}>
      <ApprovalProgress request={request.parentId ? { ...(state.requests.find(item => item.id === request.parentId) || request), items: request.items } : request} resources={state.resources} users={state.users} />
    </Card>
    <Card title={formTitle(request, state.resources)} description={`${request.id} · Applied ${request.applied} · ${user.name} · ${user.role}`}>
      {!review ? <form className="space-y-6" onSubmit={submit}>
        <div className="grid gap-5 md:grid-cols-2">
          <Field label="Requester"><input readOnly value={`${user.name} · ${user.email}`} className={fieldClass} /></Field>
          <Field label="Department"><input readOnly value={user.department} className={fieldClass} /></Field>
          <Field label="Activity name / purpose title"><input required value={request.title} onChange={event => update({ title: event.target.value })} className={fieldClass} /></Field>
          <Field label="Organization (optional)"><input value={request.remarks || ''} onChange={event => update({ remarks: event.target.value })} className={fieldClass} /></Field>
          <Field label={type === 'Equipment' ? 'Date and time needed' : 'Activity start date and time'}><input type="datetime-local" required value={request.start} onChange={event => update({ start: event.target.value })} className={fieldClass} /></Field>
          <Field label={type === 'Equipment' ? 'Expected return date and time' : 'Activity end date and time'}><input type="datetime-local" required min={request.start} value={request.end} onChange={event => update({ end: event.target.value })} className={fieldClass} /></Field>
          {type === 'Facility' ? <>
            <Field label="Facility selection"><select value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} className={fieldClass}>{state.resources.filter(resource => resource.kind === 'Facility').map(resource => {
              const unavailable = !resource.active || Boolean(resource.unavailable) || Boolean(conflict({ ...request, facilityId: resource.id }, ownState.requests));
              return <option key={resource.id} value={resource.id} disabled={unavailable && request.facilityId !== resource.id}>{resource.name} · {unavailable ? 'Unavailable for this period' : 'Available'} · {resource.capacity} capacity</option>;
            })}</select></Field>
            <Field label="Activity classification"><select value={request.classification} onChange={event => update({ classification: event.target.value as RecordRequest['classification'] })} className={fieldClass}><option>Academic</option><option>Non-Academic</option></select></Field>
          </> : type === 'Service' ? <Field label="Technical service"><select required value={request.serviceId || ''} onChange={event => update({ serviceId: event.target.value })} className={fieldClass}><option value="">Select a service</option>{state.resources.filter(resource => resource.kind === 'Service' && resource.active).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field> : <Field label="Activity location (optional)"><input value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} placeholder="Room / facility name" className={fieldClass} /></Field>}
          <div className="md:col-span-2"><Field label="Objective / purpose"><textarea required rows={4} value={request.purpose} onChange={event => update({ purpose: event.target.value })} className={fieldClass} /></Field></div>
        </div>
        {type === 'Facility' && <>
          <div className="rounded-xl bg-[#f0f5e9] p-4 text-sm leading-6"><b>{facility?.owner === 'COMLAB' ? 'COMLAB digital form' : facility?.name.includes('GYM') ? 'Gymnasium digital requisition' : 'Adapted AVR digital requisition'}</b><p className="mt-1">{facility?.description} · Capacity {facility?.capacity}. This form excludes all payment fields.</p></div>
          {clash && <Notice error>Schedule conflict. Alternatives for the same dates: {alternativeFacilities.map(resource => resource.name).join(', ') || 'None; try another date or time.'}</Notice>}
          <div className="grid gap-5 md:grid-cols-2"><Field label="Letter of Intent *" hint={request.loi || 'One LOI for the entire linked activity. PDF / PNG / JPG, up to 1 MB in preview.'}><input required={!request.loi} type="file" accept=".pdf,.png,.jpg,.jpeg" onChange={event => upload(event.target.files?.[0], 'loi')} className={fieldClass} /></Field>
            <Field label="Floor plan (optional)" hint={request.floorPlan || 'Attach a layout where applicable.'}><input type="file" accept=".pdf,.png,.jpg,.jpeg" onChange={event => upload(event.target.files?.[0], 'floorPlan')} className={fieldClass} /></Field></div>
          <div className="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#c9d9c2] bg-[#f4f7ee] p-5"><div><h3 className="text-sm font-semibold">Equipment required?</h3><p className="mt-1 text-sm text-slate-600">{request.items.length ? `${request.items.length} item types in a separate linked document.` : 'Open a separate linked equipment form without losing this request.'}</p></div><button type="button" className={secondary} onClick={() => setLinkedForm(true)}>Need equipment?</button></div>
        </>}
        {type === 'Equipment' && <EquipmentPicker state={ownState} start={request.start} end={request.end} items={request.items} onChange={items => update({ items })} />}
        {error && <Notice error>{error}</Notice>}
        <div className="flex flex-wrap gap-3"><button className={primary}>Review and Submit</button><button type="button" className={secondary} onClick={() => onSave({ ...request, status: 'Draft' })}>Save Draft</button><button type="button" className={secondary} onClick={onCancel}>Cancel</button></div>
      </form> : <div className="space-y-5">
        <Notice>Review every document before signing. Facility and linked equipment remain separate forms with one shared LOI.</Notice>
        <dl className="grid gap-4 text-sm md:grid-cols-2">{requestRows(request, state.resources).map(([label, value]) => <div key={label}><dt className="font-semibold">{label}</dt><dd className="mt-1 break-words leading-6 text-slate-600">{value}</dd></div>)}</dl>
        {request.items.length > 0 && <div className="rounded-xl border border-[#cfddc7] p-4"><h3 className="font-semibold">{type === 'Facility' ? 'Linked Equipment Request Form · separate document' : 'Requested equipment'}</h3><p className="mt-2 text-sm text-slate-600">{request.items.map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join(' · ')}</p></div>}
        <div className="flex flex-wrap gap-3"><button className={primary} onClick={() => setSign(true)}>Submit with Electronic Signature</button><button className={secondary} onClick={() => setReview(false)}>Back to edit</button></div>
      </div>}
    </Card>
    {linkedForm && <Modal title="Linked Equipment Request Form" onClose={() => setLinkedForm(false)}><div className="space-y-5">
      <Notice>Linked to {request.id}. Uses the same activity dates, purpose and LOI, but remains a separate equipment document. Standalone equipment requests are also available from the sidebar.</Notice>
      <EquipmentPicker state={ownState} start={request.start} end={request.end} items={request.items} onChange={items => update({ items })} />
      <button className={primary} onClick={() => setLinkedForm(false)}>Save Linked Equipment Form</button>
    </div></Modal>}
    {sign && <SignDialog user={user} signature={state.signatures[user.id]} action="Submit request" documents={[`${request.id} · ${formTitle(request, state.resources)}`, ...(type === 'Facility' ? [`${request.id} · LOI`, ...(request.items.length ? [`${request.id}-EQ · Linked Equipment Request Form`] : []), ...(user.role === 'Adviser' ? [`${request.id} · Applicable Adviser self-endorsement`] : [])] : [])]} onCancel={() => setSign(false)} onConfirm={() => { setSign(false); onSave({ ...request, signature: state.signatures[user.id] || 'Demo consent only', status: 'Pending Approval' }); }} />}
  </div>;
}

```

## Original `src/space-pass-management.tsx`

```tsx
import { useState, type FormEvent } from 'react';
import { departments, localDate, localNow, managers, roleDescription, roles, stock, type DemoState, type Incident, type RecordRequest, type Resource, type User } from './space-pass-model';
import { Badge, Card, DataTable, Field, Modal, Notice, ReasonDialog, SummaryCards, Tabs, fieldClass, primary, secondary } from './space-pass-ui';

export function ResourceManagement({ state, user, kind, onSave, onRemove, readonly = false }: {
  state: DemoState; user: User; kind: Resource['kind'] | 'All';
  onSave: (resource: Resource) => void; onRemove: (id: string) => void; readonly?: boolean;
}) {
  const [search, setSearch] = useState('');
  const [editing, setEditing] = useState<Resource | null>(null);
  const [remove, setRemove] = useState<Resource | null>(null);
  const [view, setView] = useState<Resource | null>(null);
  const [error, setError] = useState('');
  const resources = state.resources.filter(resource => (readonly || resource.owner === user.role) && (kind === 'All' || resource.kind === kind) && `${resource.name} ${resource.owner} ${resource.category}`.toLowerCase().includes(search.toLowerCase()));
  const fresh = (): Resource => ({ id: `res-demo-${Date.now()}`, name: '', owner: user.role, kind: kind === 'All' ? 'Equipment' : kind, category: '', total: kind === 'Facility' ? 1 : 0, unavailable: 0, active: true, capacity: 0, description: '' });
  function save(event: FormEvent<HTMLFormElement>) {
    event.preventDefault(); if (!editing || readonly || editing.owner !== user.role) return;
    const counts = stock(editing, state.requests);
    if (editing.kind === 'Equipment' && editing.total < counts.borrowed + counts.reserved + editing.unavailable) { setError('Total quantity cannot be lower than reserved, borrowed and unavailable quantities combined.'); return; }
    onSave(editing); setEditing(null); setError('');
  }
  return <Card title={readonly ? 'System-wide resource overview' : kind === 'Service' ? 'Technical services' : `${kind} management`} description={readonly ? 'Read-only overview. Only the assigned resource manager can edit inventory.' : `Only ${user.role}-owned resources are editable. Physical stock and technical services are managed separately.`}
    action={!readonly && <button className={primary} onClick={() => setEditing(fresh())}>+ Add {kind.toLowerCase()}</button>}>
    <div className="mb-5"><Field label="Search resources"><input type="search" value={search} onChange={event => setSearch(event.target.value)} className={fieldClass} placeholder="Name, owner or category" /></Field></div>
    <DataTable columns={kind === 'Facility' ? ['Facility', 'Capacity', 'Owner', 'Status', 'Actions'] : ['Resource / Owner', 'Type', 'Total', 'Available', 'Reserved', 'Borrowed', 'Unavailable', 'Status', 'Actions']} rows={resources.map(resource => {
      const counts = stock(resource, state.requests);
      const actions = <div className="flex flex-wrap gap-2"><button className={secondary} onClick={() => setView(resource)}>View</button>{!readonly && <><button className={secondary} onClick={() => setEditing({ ...resource })}>Edit</button><button className={secondary} onClick={() => onSave({ ...resource, active: !resource.active })}>{resource.active ? 'Deactivate' : 'Activate'}</button>{resource.kind === 'Facility' && <button className={secondary} onClick={() => onSave({ ...resource, unavailable: resource.unavailable ? 0 : 1 })}>{resource.unavailable ? 'Mark Available' : 'Mark Unavailable'}</button>}{resource.kind === 'Equipment' && <button className={secondary} onClick={() => setRemove(resource)}>Remove</button>}</>}</div>;
      return kind === 'Facility' ? [resource.name, String(resource.capacity), resource.owner, <Badge value={!resource.active ? 'Inactive' : resource.unavailable ? 'Unavailable' : 'Active'} />, actions] : [
        <><b>{resource.name}</b><p className="text-xs text-slate-600">{resource.owner}</p></>, resource.kind,
        resource.kind === 'Service' ? 'Not stock' : String(resource.total),
        resource.kind === 'Service' ? resource.active ? 'Scheduled availability' : 'Unavailable' : String(counts.available),
        resource.kind === 'Service' ? '—' : String(counts.reserved), resource.kind === 'Service' ? '—' : String(counts.borrowed),
        resource.kind === 'Service' ? '—' : String(resource.unavailable), <Badge value={resource.active ? 'Active' : 'Inactive'} />, actions,
      ];
    })} />
    {editing && <Modal title={`${state.resources.some(resource => resource.id === editing.id) ? 'Edit' : 'Add'} ${editing.kind.toLowerCase()}`} onClose={() => { setEditing(null); setError(''); }}><form onSubmit={save} className="space-y-5">
      <div className="grid gap-4 md:grid-cols-2"><Field label="Name"><input required value={editing.name} onChange={event => setEditing({ ...editing, name: event.target.value })} className={fieldClass} /></Field><Field label="Managing office"><input readOnly value={editing.owner} className={fieldClass} /></Field>
        {editing.kind === 'Facility' ? <Field label="Capacity"><input type="number" min={1} required value={editing.capacity || ''} onChange={event => setEditing({ ...editing, capacity: Number(event.target.value) })} className={fieldClass} /></Field> : editing.kind === 'Equipment' ? <><Field label="Total quantity"><input type="number" min={0} required value={editing.total} onChange={event => setEditing({ ...editing, total: Number(event.target.value) })} className={fieldClass} /></Field><Field label="Unavailable quantity"><input type="number" min={0} max={editing.total} required value={editing.unavailable} onChange={event => setEditing({ ...editing, unavailable: Number(event.target.value) })} className={fieldClass} /></Field></> : <Field label="Assigned personnel (demo)"><input value={editing.category} onChange={event => setEditing({ ...editing, category: event.target.value })} className={fieldClass} /></Field>}
      </div>
      <Field label="Description"><textarea required rows={3} value={editing.description} onChange={event => setEditing({ ...editing, description: event.target.value })} className={fieldClass} /></Field>
      {error && <Notice error>{error}</Notice>}<button className={primary}>Save resource</button>
    </form></Modal>}
    {view && <Modal title={view.name} onClose={() => setView(null)}><dl className="space-y-4 text-sm">{[['Managing office', view.owner], ['Type', view.kind], ['Description', view.description], ['Availability', view.active && !view.unavailable ? 'Active — consult the schedule for availability' : 'Unavailable']].map(([label, value]) => <div key={label}><dt className="font-semibold">{label}</dt><dd className="mt-1 leading-6 text-slate-600">{value}</dd></div>)}</dl><h3 className="mb-3 mt-6 font-semibold">Scheduled assignments</h3><DataTable columns={['Request', 'Start', 'End', 'Status']} rows={state.requests.filter(request => request.facilityId === view.id || request.items.some(item => item.resourceId === view.id)).map(request => [request.title, request.start, request.end, request.status])} /></Modal>}
    {remove && <ReasonDialog title={`Remove ${remove.name}?`} onCancel={() => setRemove(null)} onConfirm={() => {
      const counts = stock(remove, state.requests);
      if (counts.borrowed || counts.reserved || state.requests.some(request => request.items.some(item => item.resourceId === remove.id))) { setError('This resource is referenced by request history or active borrowing. Deactivate it instead.'); setRemove(null); return; }
      onRemove(remove.id); setRemove(null);
    }} />}
    {error && !editing && <div className="mt-4"><Notice error>{error}</Notice></div>}
  </Card>;
}
export function ReleaseReturn({ state, user, records, onUpdate, onIncident }: {
  state: DemoState; user: User; records: RecordRequest[]; onUpdate: (request: RecordRequest, detail: string) => void; onIncident: (incident: Incident) => void;
}) {
  const [tab, setTab] = useState('Release Equipment');
  const [selection, setSelection] = useState<{ request: RecordRequest; resourceId: string } | null>(null);
  const [error, setError] = useState('');
  const entries = records.filter(request => !request.parentId).flatMap(request => request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === user.role).map(item => ({ request, item })));
  const visible = entries.filter(({ request, item }) => tab === 'Release Equipment' ? request.status === 'Approved' && item.released < item.quantity : tab === 'Overdue Records' ? item.released > item.returned + (item.lost || 0) && request.end < localNow() : item.released > item.returned + (item.lost || 0));
  const counts = entries.reduce((result, { item }) => [result[0] + item.quantity, result[1] + item.released, result[2] + item.returned, result[3] + item.released - item.returned - (item.lost || 0)], [0, 0, 0, 0]);
  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault(); if (!selection) return;
    const data = new FormData(event.currentTarget); const quantity = Number(data.get('quantity'));
    const fresh = state.requests.find(request => request.id === selection.request.id);
    const item = fresh?.items.find(item => item.resourceId === selection.resourceId);
    if (!fresh || !item || quantity < 1) return;
    const releasing = tab === 'Release Equipment';
    if (quantity > (releasing ? item.quantity - item.released : item.released - item.returned - (item.lost || 0))) { setError('Quantity exceeds the remaining eligible quantity.'); return; }
    if (releasing && fresh.status !== 'Approved') { setError('Only fully approved requests may be released.'); return; }
    const condition = String(data.get('condition')); const remarks = String(data.get('remarks'));
    const items = fresh.items.map(entry => entry.resourceId === item.resourceId ? { ...entry, condition, released: entry.released + (releasing ? quantity : 0), returned: entry.returned + (!releasing && condition !== 'Lost' ? quantity : 0), lost: (entry.lost || 0) + (!releasing && condition === 'Lost' ? quantity : 0) } : entry);
    const completed = !releasing && items.every(entry => entry.released === entry.quantity && entry.returned === entry.quantity);
    onUpdate({ ...fresh, items, ...(completed && fresh.type === 'Equipment' ? { status: 'Completed' as const } : {}) }, `${releasing ? 'Released' : condition === 'Lost' ? 'Loss recorded, not returned' : 'Returned'} ${quantity} · ${selection.resourceId} · Condition: ${condition} · ${remarks} · ${new Date().toLocaleString()}`);
    if (['Damaged', 'Lost'].includes(condition)) onIncident({ id: `incident-${Date.now()}`, requestId: fresh.id, resourceId: item.resourceId, quantity, type: condition, details: remarks, personnel: user.name, time: new Date().toISOString() });
    setSelection(null); setError('');
  }
  return <div className="space-y-5"><SummaryCards items={[['Approved quantities', counts[0]], ['Released', counts[1]], ['Returned', counts[2]], ['Remaining with borrowers', counts[3]]]} />
    <Card title="Equipment release & return" description="Only assigned equipment is shown. Partial release and partial return are supported."><Tabs values={['Release Equipment', 'Return & Inspection', 'Overdue Records']} value={tab} onChange={setTab} label="Equipment accountability" />
      <DataTable columns={['Request / Requester', 'Equipment', 'Approved', 'Released', 'Returned', 'Lost', 'Remaining', 'Expected Return', 'Action']} rows={visible.map(({ request, item }) => [<><b>{request.id}</b><p>{request.requester}</p></>, state.resources.find(resource => resource.id === item.resourceId)?.name, String(item.quantity), String(item.released), String(item.returned), String(item.lost || 0), String(item.released - item.returned - (item.lost || 0)), request.end.replace('T', ' '), <button className={secondary} onClick={() => { setSelection({ request, resourceId: item.resourceId }); setError(''); }}>{tab === 'Release Equipment' ? 'Release' : 'Return / Inspect'}</button>])} />
    </Card>
    {selection && <Modal title={tab === 'Release Equipment' ? 'Release equipment' : 'Return & inspect equipment'} onClose={() => setSelection(null)}><form className="space-y-5" onSubmit={submit}>
      <Notice>{selection.request.id} · {selection.request.requester} · Responsible personnel: {user.name} · {new Date().toLocaleString()}</Notice>
      <Field label="Quantity"><input type="number" name="quantity" min={1} required className={fieldClass} /></Field>
      <Field label="Equipment condition / inspection results"><select name="condition" className={fieldClass}><option>Good</option>{tab !== 'Release Equipment' && <><option>Damaged</option><option>Lost</option></>}</select></Field>
      <Field label="Remarks"><textarea name="remarks" required rows={3} className={fieldClass} /></Field>
      {error && <Notice error>{error}</Notice>}<button className={primary}>Confirm {tab === 'Release Equipment' ? 'Release' : 'Return / Inspection'}</button>
    </form></Modal>}
  </div>;
}
export function AdminPage({ page, state, onUsers, onSettings }: {
  page: string; state: DemoState; onUsers: (users: User[], action: string) => void; onSettings: (values: Record<string, string>) => void;
}) {
  const [editing, setEditing] = useState<User | null>(null);
  const [search, setSearch] = useState('');
  const [message, setMessage] = useState('');
  if (page === 'Role Management') return <Card title="Official roles & permissions" description="Exactly 11 roles. Each account has one assigned role. The administrator is not an approving authority."><DataTable columns={['Role', 'Permission summary']} rows={roles.map(role => [role, roleDescription(role)])} pageSize={11} /></Card>;
  if (page === 'Department Management') return <Card title="Department directory" description="Eight official departments. The combined Business, Hospitality and Tourism Management department remains one unit."><DataTable columns={['Department', 'Account', 'Designated Adviser', 'Designated Dean']} rows={departments.map((department, index) => [
    department,
    state.users.filter(user => user.department === department).length,
    state.users.find(user => user.role === 'Adviser' && user.department === department)?.name || `Designated Adviser ${index + 1} · demo directory`,
    state.users.find(user => user.role === 'Dean' && user.department === department)?.name || `Designated Dean ${index + 1} · demo directory`,
  ])} pageSize={8} /><p className="mt-4 text-sm text-slate-600">Assign actual personnel through User Management. Directory placeholders are explicitly demonstration assignments.</p></Card>;
  if (page === 'Audit Logs') return <Card title="Audit logs" description="Prototype activity is timestamped locally; this is not a tamper-proof server audit trail."><DataTable columns={['User', 'Role', 'Action', 'Affected Record', 'Date & Time', 'Details']} rows={state.logs.map(log => [log.user, log.role, log.action, log.record, new Date(log.time).toLocaleString(), log.details])} /></Card>;
  if (page === 'System Settings') return <Card title="System settings" description="Configuration preview for the Laravel implementation. No integration is active and no private credentials are displayed."><form className="space-y-6" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); onSettings(Object.fromEntries(Array.from(data.entries()).map(([key, value]) => [key, String(value)]))); setMessage('Configuration preview saved on this device. Integrations remain disconnected.'); }}>
    <div className="grid gap-5 md:grid-cols-2"><Field label="Institutional name"><input name="institution" defaultValue={state.settings.institution || 'Divine Word College of Calapan'} className={fieldClass} /></Field><Field label="School email domain"><input readOnly value="@dwcc.edu.ph" className={fieldClass} /></Field>
      <Field label="In-system notifications"><select name="inSystem" defaultValue={state.settings.inSystem || 'Enabled'} className={fieldClass}><option>Enabled</option><option>Disabled in preview</option></select></Field>
      <Field label="Firebase push notification preference"><select name="push" defaultValue={state.settings.push || 'Enabled (not connected)'} className={fieldClass}><option>Enabled (not connected)</option><option>Disabled</option></select></Field>
      <Field label="Google Calendar integration"><input readOnly value="Disconnected · only approved facilities may sync" className={fieldClass} /></Field><Field label="Firebase integration"><input readOnly value="Disconnected · server configuration required" className={fieldClass} /></Field>
      <Field label="Account security"><input readOnly value="Password confirmation + explicit signature consent" className={fieldClass} /></Field><Field label="Private credentials"><input readOnly value="Managed outside this UI · never exposed" className={fieldClass} /></Field></div>
    <Notice>School email is used for verification and recovery only. Ordinary request notifications are in-system and Firebase push; no SMS or request-email settings are provided.</Notice>{message && <Notice>{message}</Notice>}<button className={primary}>Save configuration preview</button>
  </form></Card>;
  return <Card title="User management" description="Personnel accounts are created here. Public registration is for Students only; each account has exactly one role." action={<button className={primary} onClick={() => setEditing({ id: `user-demo-${Date.now()}`, name: '', email: '', role: 'Adviser', department: departments[0], active: true, created: localDate() })}>Create Personnel Account</button>}>
    <Field label="Search users"><input type="search" value={search} onChange={event => setSearch(event.target.value)} className={fieldClass} /></Field>
    <div className="mt-5"><DataTable columns={['User ID / Full Name', 'School Email', 'Role', 'Department / Office', 'Status', 'Date Created', 'Actions']} rows={state.users.filter(user => `${user.name} ${user.email} ${user.role}`.toLowerCase().includes(search.toLowerCase())).map(user => [
      <><b>{user.name}</b><p className="text-xs text-slate-600">{user.id}</p></>, user.email, user.role, user.department, <Badge value={user.active ? 'Active' : 'Inactive'} />, user.created,
      <div className="flex flex-wrap gap-2"><button className={secondary} onClick={() => setEditing({ ...user })}>Edit / Assign role</button><button className={secondary} onClick={() => onUsers(state.users.map(item => item.id === user.id ? { ...item, active: !item.active } : item), `${user.active ? 'Deactivated' : 'Activated'} ${user.name}`)}>{user.active ? 'Deactivate' : 'Activate'}</button><button className={secondary} onClick={() => setMessage(`Password reset preview prepared for ${user.email}. No email was sent and no password was changed.`)}>Reset Password</button></div>,
    ])} /></div>
    {message && <div className="mt-4"><Notice>{message}</Notice></div>}
    {editing && <Modal title="Personnel account details" onClose={() => setEditing(null)}><form className="space-y-5" onSubmit={event => {
      event.preventDefault();
      if (state.users.some(user => user.id !== editing.id && user.email === editing.email)) { setMessage('An account already uses that email address.'); return; }
      if (['Student', 'Adviser', 'Dean'].includes(editing.role) && !departments.includes(editing.department)) { setMessage('Assign one of the eight official departments to this account.'); return; }
      if (['Adviser', 'Dean'].includes(editing.role) && state.users.some(user => user.id !== editing.id && user.role === editing.role && user.department === editing.department && user.active && editing.active)) { setMessage(`An active ${editing.role} is already assigned to this department. Update the existing assignment first.`); return; }
      onUsers([...state.users.filter(user => user.id !== editing.id), editing], `Saved ${editing.name} · ${editing.role}`); setEditing(null); setMessage('');
    }}>
      <Field label="Full name"><input required value={editing.name} onChange={event => setEditing({ ...editing, name: event.target.value })} className={fieldClass} /></Field>
      <Field label="Institutional email"><input type="email" required pattern={'[^@]+@dwcc\\.edu\\.ph'} value={editing.email} onChange={event => setEditing({ ...editing, email: event.target.value })} className={fieldClass} /></Field>
      <Field label="One assigned role"><select value={editing.role} onChange={event => setEditing({ ...editing, role: event.target.value as User['role'] })} className={fieldClass}>{roles.filter(role => role !== 'Student' || state.users.some(user => user.id === editing.id && user.role === 'Student')).map(role => <option key={role}>{role}</option>)}</select></Field>
      <Field label="Department or office"><select value={editing.department} onChange={event => setEditing({ ...editing, department: event.target.value })} className={fieldClass}>{Array.from(new Set([...departments, ...roles.filter(role => !['Student', 'Adviser', 'Dean'].includes(role))])).map(department => <option key={department}>{department}</option>)}</select></Field>
      {message && <Notice error>{message}</Notice>}<Notice>No password is exposed. Account creation here is a local demonstration, not authentication provisioning.</Notice><button className={primary}>Save account</button>
    </form></Modal>}
  </Card>;
}

```

## Original `src/space-pass-model.ts`

```tsx
export const roles = [
  'Student', 'Adviser', 'Dean', 'VPAA', 'VPA', 'COMLAB', 'ISSO',
  'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel',
  'System Administrator',
] as const;
export type Role = typeof roles[number];
export const departments = [
  'Information Technology', 'Accountancy', 'Business, Hospitality and Tourism Management',
  'Criminal Justice', 'Education', 'Engineering', 'Architecture and Fine Arts', 'Arts and Sciences',
];
export const statuses = ['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision',
  'Rejected', 'Appeal Pending', 'Cancelled', 'Revoked', 'Expired', 'Completed'] as const;
export type Status = typeof statuses[number];
export type User = { id: string; name: string; email: string; role: Role; department: string; active: boolean; created: string };
export type Resource = {
  id: string; name: string; owner: Role; kind: 'Facility' | 'Equipment' | 'Service';
  category: string; total: number; unavailable: number; active: boolean; capacity?: number; description: string;
};
export type Item = { resourceId: string; quantity: number; released: number; returned: number; lost?: number; condition?: string };
export type Approval = { role: Role; name: string; time: string; remarks: string; documents: string[]; signature: string;
  documentSignatures?: { document: string; signature: string; name: string; time: string }[] };
export type Appeal = { reason: string; time: string; status: 'Pending' | 'Revision Authorized' | 'Denied'; resolution?: string; reviewer?: string };
export type RecordRequest = {
  id: string; type: 'Facility' | 'Equipment' | 'Service'; title: string; requesterId: string;
  requester: string; requesterRole: Role; department: string; facilityId: string;
  classification: 'Academic' | 'Non-Academic'; purpose: string; start: string; end: string;
  applied: string; status: Status; items: Item[]; approvals: Record<string, Approval>;
  loi?: string; floorPlan?: string; parentId?: string; linkedId?: string; signature?: string;
  loiData?: string; floorPlanData?: string;
  rejection?: string; rejectingRole?: Role; revision?: string; appeals: Appeal[];
  cancellation?: string; priority?: boolean; remarks?: string; serviceId?: string;
  scheduleKind?: 'Institutional priority' | 'Unavailable';
};
export type Log = { id: string; user: string; role: Role; action: string; record: string; time: string; details: string };
export type Notification = { id: string; role: Role; userId?: string; title: string; text: string; requestId?: string; time: string; read: boolean };
export type Incident = { id: string; requestId: string; resourceId: string; quantity: number; type: string; details: string; personnel: string; time: string };
export type DemoState = { requests: RecordRequest[]; resources: Resource[]; users: User[]; logs: Log[]; notifications: Notification[]; incidents: Incident[]; signatures: Record<string, string>; settings: Record<string, string> };
export type Stage = { key: string; label: string; roles: Role[]; parallel?: boolean; either?: boolean };
export const managers: Role[] = ['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'];
export const requesters: Role[] = ['Student', 'Adviser'];
export const reviewers: Role[] = ['Adviser', 'Dean', 'VPAA', 'VPA', ...managers];
export const navFor = (role: Role): string[] => {
  if (role === 'Student') return ['Dashboard', 'Calendar', 'FACI Request', 'Equipment Request', 'My Requests', 'Notifications', 'Appeal', 'Reports'];
  if (role === 'Adviser') return ['Dashboard', 'Calendar', 'FACI Request', 'Equipment Request', 'Approval Queue', 'Request History', 'Notifications', 'Reports'];
  if (['Dean', 'VPAA'].includes(role)) return ['Dashboard', 'Calendar', 'FACI Requests', 'Approval Queue', 'LOI Review', 'Request History', 'Notifications', 'Reports'];
  if (role === 'VPA') return ['Dashboard', 'Calendar', 'FACI Requests', 'Approval Queue', 'Request History', 'Notifications', 'Reports'];
  if (role === 'System Administrator') return ['Dashboard', 'Calendar', 'User Management', 'Role Management', 'Department Management', 'Resource Overview', 'System Reports', 'Audit Logs', 'System Settings'];
  return ['Dashboard', ...(['COMLAB', 'ISSO'].includes(role) ? ['Facility Management'] : []),
    'Equipment Management', ...(role === 'ISSO Lights and Sounds Personnel' ? ['Technical Services'] : []),
    ...(['COMLAB', 'ISSO'].includes(role) ? ['FACI Requests'] : []), 'Equipment Requests',
    ...(role === 'ISSO Lights and Sounds Personnel' ? ['Service Requests'] : []),
    'Schedule', 'Equipment Release and Return', ...(!['COMLAB', 'ISSO'].includes(role) ? ['Equipment Incidents'] : []), 'Notifications', 'Reports'];
};
export const roleDescription = (role: Role) => ({
  Student: 'Own facility requests, equipment borrowing, appeals and personal reports.',
  Adviser: 'Assigned department endorsements and own requests; applicable self-endorsement.',
  Dean: 'Assigned department facility and LOI reviews; no unrelated departmental access.',
  VPAA: 'Initial approval of Academic facility requests and Academic LOIs only.',
  VPA: 'Final facility and linked-equipment approval after every preceding stage.',
  COMLAB: 'COMLAB facilities and equipment, schedules, releases and returns.',
  ISSO: 'AVR, Gymnasium and ISSO equipment; not COMLAB or Properties inventory.',
  'Properties Personnel': 'Small Projector inventory, approvals, release, return and incidents.',
  'GS Supervisor': 'Chairs, tables and fans; quantity-based equipment accountability.',
  'ISSO Lights and Sounds Personnel': 'Sound, Light and LED Wall equipment and technical services.',
  'System Administrator': 'Accounts, configuration and audit records; no institutional approval authority.',
}[role]);
export function localDate(offset = 0) {
  const date = new Date(); date.setDate(date.getDate() + offset);
  return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}
export function localNow() {
  const now = new Date();
  return `${localDate()}T${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
}
const facilityNames: [Role, string[], number[]][] = [
  ['COMLAB', ['COMLAB 1', 'COMLAB 2', 'COMLAB 3', 'M-310'], [40, 40, 35, 50]],
  ['ISSO', ['Audio-Visual Room (AVR)', 'Gymnasium (GYM)'], [100, 500]],
];
const equipmentNames: [Role, string[], number[]][] = [
  ['COMLAB', ['Arduino Kits', 'Keyboard', 'Mouse', 'Mousepad', 'Webcam', 'Extension Cord'], [20, 40, 40, 40, 12, 10]],
  ['ISSO', ['Speaker', 'Subwoofer', 'Microphone', 'Speaker Stand', 'Mixer', 'XLR Cable', 'Audio Cable', 'PL Cable', 'Mic Stand', 'Extension Cable', 'Big Projector'], [8, 4, 12, 8, 3, 20, 15, 15, 10, 15, 2]],
  ['Properties Personnel', ['Small Projector'], [5]],
  ['GS Supervisor', ['Chairs', 'Long Table', 'Round Table', 'Industrial Fan', 'Big Fan (Ceiling Fan)'], [300, 30, 20, 12, 8]],
  ['ISSO Lights and Sounds Personnel', ['Sound', 'Light', 'LED Wall'], [4, 12, 2]],
];
export const initialResources: Resource[] = [
  ...facilityNames.flatMap(([owner, names, capacities]) => names.map((name, index) => ({
    id: `facility-${owner}-${index}`, name, owner, kind: 'Facility' as const, category: owner === 'COMLAB' ? 'Laboratory' : 'Activity Space',
    total: 1, unavailable: 0, active: true, capacity: capacities[index], description: `${name} · managed by ${owner}`,
  }))),
  ...equipmentNames.flatMap(([owner, names, quantities]) => names.map((name, index) => ({
    id: `equipment-${owner}-${index}`, name, owner, kind: 'Equipment' as const, category: owner === 'GS Supervisor' ? 'Furniture & ventilation' : owner === 'COMLAB' ? 'Computer accessories' : 'Audio / visual',
    total: quantities[index], unavailable: 0, active: true, description: `${name} · assigned to ${owner}`,
  }))),
  ...['Sound', 'Light', 'LED Wall'].map((name, index) => ({
    id: `service-${index}`, name: `${name} technical support`, owner: 'ISSO Lights and Sounds Personnel' as Role,
    kind: 'Service' as const, category: 'Technical service', total: 0, unavailable: 0, active: true,
    description: `Setup, operation and technical support for ${name.toLowerCase()}. Availability is scheduled, not physical stock.`,
  })),
];
export const demoUsers: User[] = [...roles.map((role, index) => ({
  id: `demo-${index}`, role, name: index === 0 ? 'Froydor Dolomay' : index === 1 ? 'Alex Rivera' : `${role} Demo`,
  email: `${['froydor.dolomay', 'alex.rivera'][index] || role.toLowerCase().replace(/ /g, '.')}@dwcc.edu.ph`,
  department: ['Student', 'Adviser', 'Dean'].includes(role) ? departments[0] : role,
  active: true, created: localDate(-30),
})), ...departments.slice(1).flatMap((department, index) => (['Adviser', 'Dean'] as Role[]).map(role => ({
  id: `directory-${role}-${index}`, name: `${role} ${index + 2} (demo)`,
  email: `${role.toLowerCase()}.${index + 2}@dwcc.edu.ph`, role, department, active: true, created: localDate(-30),
})))];
export function facilityOwner(request: RecordRequest, resources: Resource[]): Role {
  return resources.find(resource => resource.id === request.facilityId)?.owner || 'ISSO';
}
export function workflow(request: RecordRequest, resources: Resource[]): Stage[] {
  const office = facilityOwner(request, resources);
  const owners = Array.from(new Set(request.items.map(item => resources.find(resource => resource.id === item.resourceId)?.owner).filter(Boolean))) as Role[];
  if (request.type === 'Service') return [{ key: 'service', label: 'Technical service approval', roles: ['ISSO Lights and Sounds Personnel'] }];
  if (request.type === 'Equipment' && !request.parentId) return [{ key: 'owners', label: 'Equipment owners · independent reviews', roles: owners, parallel: true }];
  const stages: Stage[] = [];
  if (request.classification === 'Academic') stages.push({ key: 'vpaa', label: 'Academic request & LOI', roles: ['VPAA'] });
  if (office === 'COMLAB') {
    stages.push({ key: 'adviser', label: 'Department endorsement', roles: ['Adviser'] }, { key: 'dean', label: 'Dean review / LOI', roles: ['Dean'] });
  } else if (request.classification === 'Academic') stages.push({ key: 'department', label: 'Adviser OR Dean', roles: ['Adviser', 'Dean'], either: true });
  else stages.push({ key: 'dean', label: 'Non-Academic request & LOI', roles: ['Dean'] });
  const otherOwners = owners.filter(owner => owner !== office);
  if (otherOwners.length) stages.push({ key: 'owners', label: 'Equipment owners · independent reviews', roles: otherOwners, parallel: true });
  stages.push({ key: 'office', label: `${office} facility${owners.includes(office) ? ' & assigned equipment' : ''}`, roles: [office] });
  stages.push({ key: 'vpa', label: request.items.length ? 'Final facility & linked-equipment approval' : 'Final facility approval', roles: ['VPA'] });
  return stages;
}
export const approvalKey = (stage: Stage, role: Role) => `${stage.key}:${role}`;
export function stageComplete(request: RecordRequest, stage: Stage) {
  if (!stage.roles.length) return false;
  return stage.either ? stage.roles.some(role => request.approvals[approvalKey(stage, role)]) : stage.roles.every(role => request.approvals[approvalKey(stage, role)]);
}
export function currentStage(request: RecordRequest, resources: Resource[]) {
  return workflow(request, resources).find(stage => !stageComplete(request, stage));
}
export function approvalProgress(request: RecordRequest, resources: Resource[], users: User[] = []) {
  const stages = workflow(request, resources);
  const completed = stages.filter(stage => stageComplete(request, stage)).length;
  const active = currentStage(request, resources);
  const scheduled = Boolean(request.scheduleKind);
  const awaiting = ['Submitted', 'Pending Approval'].includes(request.status);
  const pendingRoles = active?.roles.filter(role => !request.approvals[approvalKey(active, role)]) || [];
  let stageLabel = active?.label || 'Approval route completed';
  let assignedRoles = pendingRoles;
  let personnel = '';
  if (request.status === 'Draft') {
    stageLabel = 'Draft preparation · not yet submitted';
    assignedRoles = [];
    personnel = `${request.requester} · Requester`;
  } else if (request.status === 'Returned for Revision') {
    stageLabel = 'Authorized revision · waiting for requester';
    assignedRoles = [];
    personnel = `${request.requester} · Requester`;
  } else if (request.status === 'Rejected' || request.status === 'Appeal Pending') {
    stageLabel = request.status === 'Rejected' ? 'Rejected · approval stopped' : 'Appeal review · editing remains locked';
    assignedRoles = request.rejectingRole ? [request.rejectingRole] : [];
  } else if (['Cancelled', 'Revoked', 'Expired'].includes(request.status)) {
    stageLabel = `${request.status} · no active approval stage`;
    assignedRoles = [];
    personnel = 'No personnel action pending';
  } else if (['Approved', 'Completed'].includes(request.status)) {
    stageLabel = scheduled ? 'Authorized resource-office schedule recorded'
      : request.status === 'Completed' ? 'Request completed' : 'Fully approved · all required stages completed';
    assignedRoles = [];
    personnel = scheduled ? `${facilityOwner(request, resources)} · Resource office` : 'No approval action pending';
  }
  if (!personnel) personnel = assignedRoles.map(role => {
    const account = users.find(user => user.active && user.role === role
      && (!['Adviser', 'Dean'].includes(role) || user.department === request.department));
    return account ? `${account.name} · ${role}` : `Assigned ${role}`;
  }).join(active?.either && awaiting ? ' OR ' : ' · Parallel review: ') || 'Select equipment to determine its approving office';
  return {
    completed: request.status === 'Draft' ? 0 : completed,
    total: stages.length,
    percent: request.status === 'Draft' ? 0 : scheduled ? 100 : stages.length ? Math.round(completed / stages.length * 100) : 0,
    stageLabel, personnel,
    activeKey: awaiting ? active?.key : undefined,
    independent: awaiting && Boolean(active?.parallel) && pendingRoles.length > 1,
  };
}
export function canSee(user: User, request: RecordRequest, resources: Resource[]) {
  if (user.role === 'System Administrator') return true;
  if (user.role === 'Student') return request.requesterId === user.id;
  if (['Adviser', 'Dean'].includes(user.role)) return request.requesterId === user.id
    || request.department === user.department && (request.type === 'Facility' || Boolean(request.parentId));
  if (user.role === 'VPAA') return request.type === 'Facility' && request.classification === 'Academic';
  if (user.role === 'VPA') return request.type === 'Facility' || Boolean(request.parentId);
  return request.type === 'Facility' && facilityOwner(request, resources) === user.role
    || request.items.some(item => resources.find(resource => resource.id === item.resourceId)?.owner === user.role)
    || request.type === 'Service' && user.role === 'ISSO Lights and Sounds Personnel';
}
export function canApprove(user: User, request: RecordRequest, resources: Resource[]) {
  if (!canSee(user, request, resources) || !['Submitted', 'Pending Approval'].includes(request.status) || request.parentId) return false;
  const stage = currentStage(request, resources);
  return Boolean(stage?.roles.includes(user.role) && !request.approvals[approvalKey(stage!, user.role)]);
}
export function canEdit(user: User, request: RecordRequest) {
  return user.id === request.requesterId && (request.status === 'Returned for Revision'
    || ['Draft', 'Submitted', 'Pending Approval'].includes(request.status) && Object.keys(request.approvals).length === 0);
}
export function stock(resource: Resource, requests: RecordRequest[], start?: string, end?: string) {
  const canonical = requests.filter(request => !request.parentId);
  const borrowed = canonical.flatMap(request => request.items.filter(item => item.resourceId === resource.id))
    .reduce((total, item) => total + item.released - item.returned - (item.lost || 0), 0);
  const relevant = canonical.filter(request => ['Submitted', 'Pending Approval', 'Approved'].includes(request.status)
    && (!start || !end || request.start < end && request.end > start));
  const reserved = relevant.flatMap(request => request.items.filter(item => item.resourceId === resource.id))
    .reduce((total, item) => total + Math.max(0, item.quantity - item.released), 0);
  return { borrowed, reserved, available: Math.max(0, resource.total - resource.unavailable - borrowed - reserved) };
}
export function conflict(request: Pick<RecordRequest, 'id' | 'facilityId' | 'start' | 'end'>, records: RecordRequest[]) {
  return records.find(record => record.id !== request.id && record.type === 'Facility' && record.facilityId === request.facilityId
    && ['Submitted', 'Pending Approval', 'Approved'].includes(record.status)
    && record.start < request.end && record.end > request.start);
}
export function seedState(): DemoState {
  const titles = ['Student Leadership Forum', 'Programming Workshop', 'Department Assembly', 'Research Colloquium', 'Campus Sports Clinic', 'Equipment for Outreach', 'Campus Arts Showcase', 'Laboratory Orientation'];
  const requests: RecordRequest[] = titles.map((title, index) => ({
    id: `FACI-DEMO-${String(index + 1).padStart(3, '0')}`, type: 'Facility', title, requesterId: index === 3 ? 'other-student' : index === 2 ? 'demo-1' : 'demo-0',
    requester: index === 3 ? 'Jamie Santos (demo)' : index === 2 ? 'Alex Rivera' : 'Froydor Dolomay',
    requesterRole: index === 2 ? 'Adviser' : 'Student', department: index === 3 ? departments[4] : departments[0],
    facilityId: index % 2 ? 'facility-COMLAB-0' : 'facility-ISSO-0',
    classification: index % 2 ? 'Non-Academic' : 'Academic', purpose: 'Demonstration activity for campus learning and collaboration.',
    start: `${localDate(index % 4 + 4)}T${index >= 4 ? '14:00' : '09:00'}`, end: `${localDate(index % 4 + 4)}T${index >= 4 ? '17:00' : '12:00'}`, applied: localDate(),
    status: index === 4 ? 'Rejected' : index === 5 ? 'Approved' : index === 3 ? 'Returned for Revision' : 'Pending Approval',
    items: [], approvals: {}, loi: 'Letter-of-intent-DEMO.pdf', signature: 'Demo signature consent recorded', appeals: [],
    ...(index === 4 ? { rejection: 'Requested schedule was unavailable. Please propose an alternative date.', rejectingRole: 'VPAA' as Role } : {}),
    ...(index === 3 ? { revision: 'Please clarify the activity objectives and attach an updated floor plan.' } : {}),
  }));
  const equipment: RecordRequest = {
    ...requests[0], id: 'EQ-DEMO-001', type: 'Equipment', title: 'Outreach equipment', facilityId: '',
    start: `${localDate(5)}T08:00`, end: `${localDate(6)}T17:00`, loi: undefined, status: 'Pending Approval',
    items: [{ resourceId: 'equipment-GS Supervisor-0', quantity: 30, released: 0, returned: 0 }, { resourceId: 'equipment-Properties Personnel-0', quantity: 1, released: 0, returned: 0 }],
  };
  const borrowing: RecordRequest = { ...equipment, id: 'EQ-DEMO-002', title: 'AVR presentation equipment', status: 'Approved',
    start: `${localDate(-2)}T08:00`, end: `${localDate(-1)}T17:00`, items: [{ resourceId: 'equipment-ISSO-2', quantity: 2, released: 2, returned: 1 }] };
  requests[1].items = [{ resourceId: 'equipment-COMLAB-1', quantity: 5, released: 0, returned: 0 }, { resourceId: 'equipment-ISSO-2', quantity: 1, released: 0, returned: 0 }];
  requests[1].linkedId = `${requests[1].id}-EQ`;
  const computerEquipment: RecordRequest = { ...equipment, id: 'EQ-DEMO-003', title: 'Arduino learning kits', items: [{ resourceId: 'equipment-COMLAB-0', quantity: 4, released: 0, returned: 0 }] };
  const technicalEquipment: RecordRequest = { ...equipment, id: 'EQ-DEMO-004', title: 'Stage light borrowing', items: [{ resourceId: 'equipment-ISSO Lights and Sounds Personnel-1', quantity: 3, released: 0, returned: 0 }] };
  const technicalService: RecordRequest = { ...equipment, id: 'SRV-DEMO-001', type: 'Service', title: 'Sound operation for leadership forum', serviceId: 'service-0', facilityId: 'Audio-Visual Room (AVR)', items: [] };
  requests.push(equipment, borrowing, computerEquipment, technicalEquipment, technicalService);
  requests.forEach((request, index) => {
    const stages = workflow(request, initialResources);
    const completed = request.status === 'Approved' ? stages.length : index === 7 ? stages.length - 1 : index === 6 ? 2 : index === 1 ? 2 : index === 2 ? 1 : 0;
    stages.slice(0, completed).forEach(stage => (stage.either ? stage.roles.slice(0, 1) : stage.roles).forEach(role => {
      request.approvals[approvalKey(stage, role)] = { role, name: `${role} Demo`, time: new Date().toISOString(), remarks: 'Sample approval record.', documents: [request.id, ...(role === 'VPAA' || role === 'Dean' ? ['LOI'] : [])], signature: 'Demo signature' };
    }));
  });
  requests.push({ ...requests[1], id: requests[1].linkedId!, type: 'Equipment', parentId: requests[1].id, linkedId: undefined, loi: undefined });
  return { requests, resources: initialResources, users: demoUsers, logs: [], incidents: [], signatures: {}, settings: {},
    notifications: [
      { id: 'n1', role: 'Student', userId: 'demo-0', title: 'Request awaiting approval', text: 'Student Leadership Forum is awaiting VPAA review.', requestId: requests[0].id, time: new Date().toISOString(), read: false },
      { id: 'n2', role: 'Student', userId: 'demo-0', title: 'Request rejected', text: 'Campus Sports Clinic: review the rejection reason and appeal if appropriate.', requestId: requests[4].id, time: new Date().toISOString(), read: false },
      ...(['VPAA', 'Adviser', 'Dean', 'VPA', 'COMLAB', 'ISSO'] as Role[]).map((role, index) => ({ id: `reminder-${index}`, role, title: 'Approval reminder · demonstration', text: `${3 - index % 3} day(s) before the sample request’s review deadline. Real reminders require the Laravel scheduler.`, requestId: requests[index % 3].id, time: new Date().toISOString(), read: false })),
    ] };
}

```

## Original `src/space-pass-records.tsx`

```tsx
import { useState } from 'react';
import { canApprove, canEdit, conflict, currentStage, departments, statuses, stock, type DemoState, type RecordRequest, type User } from './space-pass-model';
import { ApprovalProgress, Badge, Card, DataTable, Field, Notice, SummaryCards, Tabs, Tracker, downloadCsv, fieldClass, formTitle, primary, printDocument, requestRows, secondary } from './space-pass-ui';

export function RequestTable({ records, state, user, onOpen, onEdit, queue = false, equipmentOnly = false, facilityOnly = false }: {
  records: RecordRequest[]; state: DemoState; user: User; onOpen: (id: string) => void; onEdit: (request: RecordRequest) => void;
  queue?: boolean; equipmentOnly?: boolean; facilityOnly?: boolean;
}) {
  const [type, setType] = useState(equipmentOnly ? 'Equipment Requests' : 'Facility Requests');
  const [search, setSearch] = useState('');
  const [status, setStatus] = useState('');
  const [classification, setClassification] = useState('');
  const [date, setDate] = useState('');
  const [department, setDepartment] = useState('');
  const [facility, setFacility] = useState('');
  const filtered = records.filter(request => (queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
    && (!status || request.status === status) && (!classification || request.classification === classification)
    && (!department || request.department === department) && (!facility || request.facilityId === facility)
    && (!date || request.start.slice(0, 10) <= date && request.end.slice(0, 10) >= date)
    && `${request.id} ${request.title} ${request.requester} ${request.department}`.toLowerCase().includes(search.toLowerCase()));
  return <Card title={queue ? 'Requests awaiting your review' : 'Request records'} description="Demonstration records · Actions respect the assigned role, approval stage and editing lock.">
    {!queue && !equipmentOnly && !facilityOnly && <Tabs values={['Facility Requests', 'Equipment Requests']} value={type} onChange={setType} label="My request type" />}
    <div className="mb-5 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
      <Field label="Search requests"><input type="search" value={search} onChange={event => setSearch(event.target.value)} placeholder="Request ID, activity, requester…" className={fieldClass} /></Field>
      <Field label="Status"><select value={status} onChange={event => setStatus(event.target.value)} className={fieldClass}><option value="">All statuses</option>{statuses.map(value => <option key={value}>{value}</option>)}</select></Field>
      <Field label="Activity date"><input type="date" value={date} onChange={event => setDate(event.target.value)} className={fieldClass} /></Field>
      {queue && <><Field label="Department"><select value={department} onChange={event => setDepartment(event.target.value)} className={fieldClass}><option value="">All authorized departments</option>{Array.from(new Set(records.map(request => request.department))).map(value => <option key={value}>{value}</option>)}</select></Field>
        <Field label="Classification"><select value={classification} onChange={event => setClassification(event.target.value)} className={fieldClass}><option value="">All classifications</option><option>Academic</option><option>Non-Academic</option></select></Field>
        <Field label="Facility"><select value={facility} onChange={event => setFacility(event.target.value)} className={fieldClass}><option value="">All applicable facilities</option>{state.resources.filter(resource => resource.kind === 'Facility' && records.some(request => request.facilityId === resource.id)).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field></>}
    </div>
    <DataTable columns={['Request / Activity', 'Requester / Department', 'Facility / Equipment', 'Schedule', 'Status / Stage', 'Actions']} rows={filtered.map(request => [
      <><b>{request.id}</b><p>{request.title}</p>{request.parentId && <p className="text-xs text-slate-600">Linked to {request.parentId}</p>}</>,
      <>{request.requester}<p className="text-xs text-slate-600">{request.department}</p></>,
      request.type === 'Facility' ? state.resources.find(resource => resource.id === request.facilityId)?.name : request.type === 'Service' ? state.resources.find(resource => resource.id === request.serviceId)?.name : request.items.filter(item => !['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role) || state.resources.find(resource => resource.id === item.resourceId)?.owner === user.role).map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join(', '),
      <><p>{request.start.replace('T', ' ')}</p><p className="text-xs text-slate-600">to {request.end.replace('T', ' ')}</p></>,
      <><Badge value={request.status} /><p className="mt-2 text-xs text-slate-600">{request.parentId ? 'Track via linked facility' : currentStage(request, state.resources)?.label || 'All stages completed'}</p></>,
      <div className="space-y-2"><div className="flex flex-wrap gap-2"><button className={secondary} onClick={() => onOpen(request.id)}>{queue ? 'Review' : 'View / Track'}</button>{canEdit(user, request) && <button className={secondary} onClick={() => onEdit(request)}>Edit</button>}</div>{user.id === request.requesterId && !canEdit(user, request) && <p className="max-w-48 text-xs text-slate-600">Editing locked: approvals recorded or status does not permit revision.</p>}</div>,
    ])} empty={queue ? 'No requests are currently at your approval stage.' : 'No requests match the selected tab and filters.'} />
  </Card>;
}
export function RequestDetail({ request, state, user, onAction, onBack }: {
  request: RecordRequest; state: DemoState; user: User;
  onAction: (action: string, request: RecordRequest) => void; onBack: () => void;
}) {
  const parent = request.parentId ? state.requests.find(item => item.id === request.parentId) : undefined;
  const tracked = parent || request;
  const linked = request.linkedId ? state.requests.find(item => item.id === request.linkedId) : undefined;
  const approval = canApprove(user, tracked, state.resources);
  const classificationCorrection = user.role === 'Adviser' && tracked.department === user.department && tracked.type === 'Facility' && ['Pending Approval', 'Submitted'].includes(tracked.status);
  const isOwn = request.requesterId === user.id;
  const outstanding = request.items.some(item => item.released > item.returned + (item.lost || 0));
  const documents = [request, ...(linked ? [linked] : [])];
  const canDownload = ['Approved', 'Completed'].includes(request.status) || user.role !== 'Student' && user.role !== 'Adviser';
  return <div className="space-y-5">
    <div className="flex flex-wrap items-center justify-between gap-3"><button onClick={onBack} className={secondary}>← Back to records</button><Badge value={request.status} /></div>
    <Card title="Request status & current approval personnel"><ApprovalProgress request={tracked} resources={state.resources} users={state.users} /></Card>
    <Card title={formTitle(request, state.resources)} description={`${request.id} · Demonstration document; not an official approval`}
      action={canDownload && <button className={secondary} onClick={() => { if (!printDocument(formTitle(request, state.resources), ['Field', 'Details'], requestRows(request, state.resources))) onAction('popup', request); }}>Download authorized preview</button>}>
      <dl className="grid gap-5 text-sm md:grid-cols-2">{requestRows(request, state.resources).map(([label, value]) => <div className="min-w-0" key={label}><dt className="font-semibold">{label}</dt><dd className="mt-1 break-words leading-6 text-slate-600">{value}</dd></div>)}</dl>
      {request.parentId && <p className="mt-5 text-sm">Linked facility document: <b>{request.parentId}</b>. Its approvals govern final linked approval.</p>}
    </Card>
    {documents.filter(document => document.type === 'Facility').map(document => <Card key={document.id} title="Letter of Intent & attachments" description="One LOI serves the facility and its linked equipment; each digital form remains a separate document.">
      {document.loiData ? <iframe title={`Letter of Intent for ${document.id}`} src={document.loiData} className="h-96 w-full rounded-xl border border-[#dce5d7]" /> : <div className="rounded-xl bg-[#f2f6ec] p-6"><h3 className="text-base font-semibold">Sample Letter of Intent</h3><p className="mt-3 text-sm leading-7">Dear approving authority,<br />We respectfully request permission to conduct {document.title} on {document.start.replace('T', ' ')}. {document.purpose}<br /><br />Respectfully,<br />{document.requester}<br />{document.department}</p><p className="mt-4 text-xs text-slate-600">{document.loi || 'No uploaded LOI'} · This is a generated demonstration preview, not the original institutional document.</p></div>}
      {document.floorPlan && <p className="mt-4 text-sm">Floor plan: {document.floorPlan}</p>}
      {document.floorPlanData && <iframe title="Optional floor plan" src={document.floorPlanData} className="mt-3 h-64 w-full rounded-xl border" />}
    </Card>)}
    {linked && <Card title="Linked Equipment Request Form" description={`${linked.id} · Separate approval and signature records`}>
      <DataTable columns={['Item', 'Managing office', 'Requested', 'Status']} rows={linked.items.map(item => {
        const resource = state.resources.find(resource => resource.id === item.resourceId);
        return [resource?.name, resource?.owner, String(item.quantity), <Badge value={linked.status} />];
      })} />
    </Card>}
    <Card title="Resource availability" description="Local schedule and inventory check for this period. The current request’s reservation is excluded from its own quantity check.">
      {tracked.type === 'Facility' && <p className="mb-4 text-sm">{state.resources.find(resource => resource.id === tracked.facilityId)?.name} · {conflict(tracked, state.requests) || state.resources.find(resource => resource.id === tracked.facilityId)?.unavailable ? 'Conflict / unavailable — resolve before final approval' : 'No conflicting local reservation'}</p>}
      <DataTable columns={['Equipment', 'Managing Office', 'Requested', 'Available for this request']} rows={tracked.items.map(item => {
        const resource = state.resources.find(resource => resource.id === item.resourceId);
        return [resource?.name, resource?.owner, String(item.quantity), resource ? String(stock(resource, state.requests.filter(record => record.id !== tracked.id && record.parentId !== tracked.id), tracked.start, tracked.end).available) : 'Unavailable'];
      })} empty={tracked.type === 'Service' ? 'Technical service availability is checked against scheduled assignments, not stock quantities.' : 'No equipment requested.'} />
    </Card>
    <Tracker request={tracked} resources={state.resources} users={state.users} showSummary={false} />
    {request.appeals.length > 0 && <Card title="Appeal history">{request.appeals.map((appeal, index) => <div className="mb-3 rounded-xl bg-[#f3f6ed] p-4 text-sm" key={index}><Badge value={appeal.status} /><p className="mt-2">{appeal.reason}</p><p className="mt-2 text-slate-600">{new Date(appeal.time).toLocaleString()} · {appeal.resolution || 'Awaiting authorized review. Editing remains locked.'}</p></div>)}</Card>}
    {request.cancellation && <Notice>Cancellation / revocation reason: {request.cancellation}</Notice>}
    <Card title="Available actions">
      <div className="flex flex-wrap gap-3">
        {approval && <>
          <button className={primary} onClick={() => onAction('approve', tracked)}>{user.role === 'VPA' && tracked.linkedId ? 'Final approval · Facility + Linked Equipment' : ['COMLAB', 'ISSO'].includes(user.role) && tracked.linkedId ? 'Approve facility & assigned equipment' : ['VPAA', 'Dean'].includes(user.role) ? 'Approve Request & applicable LOI' : 'Approve / Endorse'}</button>
          <button className={secondary} onClick={() => onAction('reject', tracked)}>Reject</button>
          <button className={secondary} onClick={() => onAction('revision', tracked)}>Request Authorized Revision</button>
        </>}
        {classificationCorrection && <button className={secondary} onClick={() => onAction('classify', tracked)}>Correct Activity Classification</button>}
        {isOwn && canEdit(user, request) && <button className={secondary} onClick={() => onAction('edit', request)}>Edit request</button>}
        {isOwn && !outstanding && ['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision'].includes(request.status) && <button className={secondary} onClick={() => onAction('cancel', request)}>Cancel request · reason required</button>}
        {isOwn && request.status === 'Rejected' && <button className={primary} onClick={() => onAction('appeal', request)}>Submit Appeal</button>}
        {request.status === 'Appeal Pending' && request.rejectingRole === user.role && <><button className={primary} onClick={() => onAction('appeal-authorize', request)}>Authorize revision after appeal</button><button className={secondary} onClick={() => onAction('appeal-deny', request)}>Deny appeal</button></>}
        {request.status === 'Approved' && Object.values(request.approvals).some(record => record.role === user.role) && <button className={secondary} onClick={() => onAction('revoke', request)}>Revoke approval · reason required</button>}
        {request.type === 'Service' && request.status === 'Approved' && user.role === 'ISSO Lights and Sounds Personnel' && <button className={primary} onClick={() => onAction('complete', request)}>Mark Service Completed</button>}
      </div>
      {!approval && !isOwn && <p className="mt-3 text-sm text-slate-600">You can review authorized details. No institutional approval action is available to your role at this stage.</p>}
      {isOwn && !canEdit(user, request) && <p className="mt-3 text-sm text-slate-600">Editing is locked after an approval or rejection. An appeal submission does not unlock editing; an authorized resolution is required.</p>}
      {isOwn && outstanding && <p className="mt-3 text-sm text-slate-600">Equipment is still released to you. Resolve the outstanding return or incident with its managing office before cancellation.</p>}
    </Card>
  </div>;
}
export function Reports({ records, state, user }: { records: RecordRequest[]; state: DemoState; user: User }) {
  const [type, setType] = useState(['Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role) ? 'Equipment Request Reports' : 'Facility Request Reports');
  const [filters, setFilters] = useState({ search: '', status: '', from: '', to: '', after: '', before: '', department: '', resource: '' });
  const [showCharts, setShowCharts] = useState(true);
  const [message, setMessage] = useState('');
  const reportTypes = ['Facility Request Reports', 'Equipment Request Reports', ...(user.role === 'ISSO Lights and Sounds Personnel' ? ['Technical Service Reports'] : [])];
  const relevant = records.filter(request => type === 'Equipment Request Reports' && user.role !== 'ISSO Lights and Sounds Personnel' ? ['Equipment', 'Service'].includes(request.type) : request.type === (type === 'Facility Request Reports' ? 'Facility' : type === 'Technical Service Reports' ? 'Service' : 'Equipment'));
  const filtered = relevant.filter(request => (!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from) && (!filters.to || request.start.slice(0, 10) <= filters.to)
    && (!filters.after || request.start.slice(11) >= filters.after) && (!filters.before || request.start.slice(11) <= filters.before)
    && (!filters.department || request.department === filters.department)
    && (!filters.resource || request.facilityId === filters.resource || request.items.some(item => item.resourceId === filters.resource))
    && `${request.id} ${request.title} ${request.requester} ${request.department} ${request.items.map(item => state.resources.find(resource => resource.id === item.resourceId)?.name).join(' ')}`.toLowerCase().includes(filters.search.toLowerCase()));
  const columns = ['Request ID', 'Date Applied', 'Activity / Purpose', 'Department', 'Facility / Equipment', 'Start', 'End', 'Status', 'Current Stage'];
  const values = (request: RecordRequest) => [request.id, request.applied, request.title, request.department,
    request.type === 'Facility' ? state.resources.find(resource => resource.id === request.facilityId)?.name || '' : request.type === 'Service' ? state.resources.find(resource => resource.id === request.serviceId)?.name || '' : request.items.map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join('; '),
    request.start.replace('T', ' '), request.end.replace('T', ' '), request.status, currentStage(request, state.resources)?.label || 'Completed'];
  const distribution = Array.from(new Set(filtered.map(request => request.status))).map(status => ({ status, count: filtered.filter(request => request.status === status).length }));
  const months = Array.from(new Set(filtered.map(request => request.start.slice(0, 7)))).sort().map(month => ({ month, count: filtered.filter(request => request.start.startsWith(month)).length }));
  const update = (key: keyof typeof filters, value: string) => setFilters(previous => ({ ...previous, [key]: value }));
  return <div className="space-y-5">
    <Card title={user.role === 'Student' ? 'My request summary' : `${user.role} reports`} description="Only records authorized for the selected demo account are included. Exports reflect the current filters.">
      <Tabs values={reportTypes} value={type} onChange={value => { setType(value); setFilters(previous => ({ ...previous, resource: '' })); }} label="Report type" />
      <div className="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        <Field label="Search"><input type="search" value={filters.search} onChange={event => update('search', event.target.value)} className={fieldClass} placeholder="Request, activity, requester, equipment…" /></Field>
        <Field label="Status"><select value={filters.status} onChange={event => update('status', event.target.value)} className={fieldClass}><option value="">All statuses</option>{statuses.map(value => <option key={value}>{value}</option>)}</select></Field>
        <Field label="Department"><select value={filters.department} onChange={event => update('department', event.target.value)} className={fieldClass}><option value="">All authorized departments</option>{departments.filter(department => relevant.some(request => request.department === department)).map(value => <option key={value}>{value}</option>)}</select></Field>
        <Field label="Date from"><input type="date" value={filters.from} onChange={event => update('from', event.target.value)} className={fieldClass} /></Field>
        <Field label="Date to"><input type="date" min={filters.from} value={filters.to} onChange={event => update('to', event.target.value)} className={fieldClass} /></Field>
        <Field label="Start / pickup time from"><input type="time" value={filters.after} onChange={event => update('after', event.target.value)} className={fieldClass} /></Field>
        <Field label="Start / pickup time to"><input type="time" min={filters.after} value={filters.before} onChange={event => update('before', event.target.value)} className={fieldClass} /></Field>
        <Field label="Facility / Resource"><select value={filters.resource} onChange={event => update('resource', event.target.value)} className={fieldClass}><option value="">All applicable resources</option>{state.resources.filter(resource => relevant.some(request => request.facilityId === resource.id || request.items.some(item => item.resourceId === resource.id))).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field>
      </div>
      <div className="mt-5 flex flex-wrap gap-2"><button className={primary} onClick={() => downloadCsv('space-pass-demo-report', columns, filtered.map(values))}>Export CSV</button><button className={secondary} onClick={() => { if (!printDocument(`${user.role} · ${type}`, columns, filtered.map(values))) setMessage('Allow pop-ups to open the PDF print preview.'); }}>Export PDF</button><button className={secondary} aria-pressed={showCharts} onClick={() => setShowCharts(!showCharts)}>{showCharts ? 'Hide Charts' : 'Show Charts'}</button><button className={secondary} onClick={() => setFilters({ search: '', status: '', from: '', to: '', after: '', before: '', department: '', resource: '' })}>Clear filters</button></div>
    </Card>
    {message && <Notice error>{message}</Notice>}
    <SummaryCards items={[['Matching Requests', filtered.length], ['Pending Approval', filtered.filter(request => ['Pending Approval', 'Submitted'].includes(request.status)).length], ['Approved', filtered.filter(request => request.status === 'Approved').length], ['Rejected', filtered.filter(request => request.status === 'Rejected').length]]} />
    {showCharts && <div className="grid gap-5 md:grid-cols-2"><Card title="Request status distribution">
      <svg viewBox={`0 0 440 ${Math.max(100, distribution.length * 45)}`} className="w-full" role="img" aria-label={distribution.length ? distribution.map(item => `${item.status}: ${item.count}`).join(', ') : 'No requests to chart'}>
        {distribution.map((item, index) => <g key={item.status}><text x="0" y={index * 45 + 20} fontSize="14" fill="#355343">{item.status}</text><rect x="170" y={index * 45 + 5} width={item.count / Math.max(1, ...distribution.map(value => value.count)) * 220} height="24" rx="5" fill="#6b9474" /><text x="405" y={index * 45 + 22} fontSize="14" fill="#254633">{item.count}</text></g>)}
      </svg>
      {!distribution.length && <p className="text-sm text-slate-600">No matching requests.</p>}
    </Card><Card title="Monthly request trend">{months.map(month => <div key={month.month} className="mb-5"><div className="mb-2 flex justify-between text-sm"><span>{month.month}</span><b>{month.count}</b></div><div className="h-3 rounded-full bg-[#e5eddf]"><div className="h-3 rounded-full bg-[#6b9474]" style={{ width: `${month.count / Math.max(1, ...months.map(item => item.count)) * 100}%` }} /></div></div>)}{!months.length && <p className="text-sm text-slate-600">No matching requests.</p>}
      <div className="mt-4 border-t border-[#dce5d7] pt-4 text-sm text-slate-600">Academic: {filtered.filter(request => request.classification === 'Academic').length} · Non-Academic: {filtered.filter(request => request.classification === 'Non-Academic').length}</div>
    </Card></div>}
    <Card title="Request details" description={`${filtered.length} of ${relevant.length} records · Filtered demo data`}><DataTable columns={columns} rows={filtered.map(values)} /></Card>
    {['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role) && <Card title="Borrowing, returns and incidents"><DataTable columns={['Equipment', 'Requested', 'Released', 'Returned', 'Remaining', 'Expected return']} rows={filtered.flatMap(request => request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === user.role).map(item => [state.resources.find(resource => resource.id === item.resourceId)?.name, String(item.quantity), String(item.released), String(item.returned), String(item.released - item.returned), request.end.replace('T', ' ')]))} /></Card>}
    {showCharts && user.role !== 'Student' && <Card title={['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel', 'VPA'].includes(user.role) ? 'Resource utilization · matching records' : 'Approval history · matching records'}>
      <DataTable columns={['Resource / Approver', 'Requests / Decisions', 'Approved', 'Pending']} rows={['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel', 'VPA'].includes(user.role)
        ? state.resources.filter(resource => (user.role === 'VPA' || resource.owner === user.role) && filtered.some(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id))).map(resource => {
          const usage = filtered.filter(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id));
          return [resource.name, String(usage.length), String(usage.filter(request => request.status === 'Approved').length), String(usage.filter(request => request.status === 'Pending Approval').length)];
        })
        : Array.from(new Set(filtered.flatMap(request => Object.values(request.approvals).map(approval => approval.role)))).map(role => {
          const decisions = filtered.filter(request => Object.values(request.approvals).some(approval => approval.role === role));
          return [role, String(decisions.length), String(decisions.length), '0'];
        })} />
    </Card>}
  </div>;
}

```

## Original `src/space-pass-ui.tsx`

```tsx
import { useEffect, useRef, useState, type ReactNode, type FormEvent } from 'react';
import { Icon } from './App';
import { approvalKey, approvalProgress, stageComplete, workflow, type RecordRequest, type Resource, type Role, type User } from './space-pass-model';

export const primary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#285e45] px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:bg-slate-600';
export const secondary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-[#afc3b0] bg-white px-4 py-2 text-sm font-medium text-[#285e45] hover:bg-[#edf3e7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 disabled:cursor-not-allowed';
export const fieldClass = 'min-h-11 w-full min-w-0 rounded-lg border border-[#acbfae] bg-white px-3 py-2 text-sm text-[#254633] outline-none focus:ring-2 focus:ring-[#59866c] disabled:bg-[#eff2eb]';
export function Card({ title, description, children, action }: { title?: string; description?: string; children: ReactNode; action?: ReactNode }) {
  return <section className="min-w-0 rounded-[22px] border border-[#e0e7db] bg-white p-5 shadow-sm md:p-6">
    {(title || action) && <div className="mb-5 flex flex-wrap items-start justify-between gap-3"><div>{title && <h2 className="text-lg font-semibold">{title}</h2>}{description && <p className="mt-1 max-w-3xl text-sm leading-6 text-slate-600">{description}</p>}</div>{action}</div>}{children}
  </section>;
}
export function Field({ label, children, hint }: { label: string; children: ReactNode; hint?: string }) {
  return <label className="block min-w-0 text-sm font-medium"><span className="mb-2 block">{label}</span>{children}{hint && <span className="mt-1 block text-xs font-normal leading-5 text-slate-600">{hint}</span>}</label>;
}
export function Badge({ value }: { value: string }) {
  const color = ['Approved', 'Completed', 'Active', 'Confirmed'].includes(value) ? 'bg-[#dcebd7] text-[#285e45]'
    : ['Rejected', 'Revoked', 'Lost', 'Damaged', 'Overdue', 'Inactive'].includes(value) ? 'bg-red-50 text-red-800'
      : ['Pending Approval', 'Submitted', 'Appeal Pending', 'Temporarily reserved'].includes(value) ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-700';
  return <span className={`inline-flex rounded-full px-3 py-1 text-xs font-semibold ${color}`}>{value}</span>;
}
export function Notice({ children, error = false }: { children: ReactNode; error?: boolean }) {
  return <div role={error ? 'alert' : 'status'} className={`rounded-xl border p-4 text-sm leading-6 ${error ? 'border-red-200 bg-red-50 text-red-800' : 'border-[#c9d9c2] bg-[#eef4e8] text-[#355343]'}`}>{children}</div>;
}
export function Tabs({ values, value, onChange, label }: { values: string[]; value: string; onChange: (value: string) => void; label: string }) {
  const base = label.toLowerCase().replace(/\W/g, '-');
  return <div role="tablist" aria-label={label} className="mb-5 flex flex-wrap gap-2 border-b border-[#dce5d7] pb-3">
    {values.map((tab, index) => <button key={tab} role="tab" id={`${base}-${index}`} aria-selected={tab === value} tabIndex={tab === value ? 0 : -1}
      onClick={() => onChange(tab)} onKeyDown={event => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? values.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : values.length - 1)) % values.length;
        onChange(values[next]); document.getElementById(`${base}-${next}`)?.focus();
      }} className={tab === value ? primary : secondary}>{tab}</button>)}
  </div>;
}
export function Modal({ title, children, onClose }: { title: string; children: ReactNode; onClose: () => void }) {
  const ref = useRef<HTMLDivElement>(null);
  const close = useRef(onClose); close.current = onClose;
  useEffect(() => {
    const previous = document.activeElement as HTMLElement | null;
    const oldOverflow = document.body.style.overflow; document.body.style.overflow = 'hidden';
    const dialog = ref.current;
    const focusables = () => Array.from(dialog?.querySelectorAll<HTMLElement>('button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), a[href], [tabindex="0"]') || []);
    focusables()[0]?.focus();
    function keydown(event: KeyboardEvent) {
      if (event.key === 'Escape') { event.preventDefault(); close.current(); }
      if (event.key !== 'Tab') return;
      const list = focusables(); const first = list[0]; const last = list[list.length - 1];
      if (!list.length) { event.preventDefault(); dialog?.focus(); }
      else if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
    document.addEventListener('keydown', keydown);
    return () => { document.body.style.overflow = oldOverflow; document.removeEventListener('keydown', keydown); previous?.focus(); };
  }, []);
  return <div className="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#183527]/60 p-4" onMouseDown={event => { if (event.target === event.currentTarget) onClose(); }}>
    <div ref={ref} role="dialog" aria-modal="true" aria-labelledby="modal-title" tabIndex={-1} className="max-h-[90dvh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white p-6 shadow-xl">
      <div className="mb-5 flex items-start justify-between gap-4"><h2 id="modal-title" className="pt-2 text-xl font-semibold">{title}</h2><button aria-label="Close dialog" className={secondary} onClick={onClose}>×</button></div>{children}
    </div>
  </div>;
}
export function SignaturePreview({ src, name }: { src?: string; name: string }) {
  const [failed, setFailed] = useState(false);
  return <div className="rounded-xl border border-dashed border-[#acc4ac] bg-[#fafcf7] p-4 text-center">
    {src && !failed ? <img alt={`Uploaded electronic signature of ${name}`} src={src} onError={() => setFailed(true)} className="mx-auto h-20 max-w-full object-contain" /> : <><Icon name="file" className="mx-auto h-7 w-7 text-[#59866c]" /><p className="mt-2 text-sm text-slate-600">No uploaded signature. Demo consent preview only.</p></>}
    <p className="mt-2 text-sm font-semibold">{name}</p>
  </div>;
}
export function SignDialog({ user, signature, documents, action, onCancel, onConfirm }: {
  user: User; signature?: string; documents: string[]; action: string; onCancel: () => void; onConfirm: (remarks: string) => void;
}) {
  const [show, setShow] = useState(false);
  return <Modal title={`${action} — confirmation`} onClose={onCancel}>
    <Notice>Prototype only: no password is verified and no legal electronic signature is created. Use any demo password; do not enter your real password.</Notice>
    <form onSubmit={event => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('remarks') || 'Demo consent explicitly confirmed.')); }} className="mt-5 space-y-5">
      <div><h3 className="mb-2 text-sm font-semibold">Documents included</h3><ul className="list-inside list-disc text-sm leading-7">{documents.map(doc => <li key={doc}>{doc}</li>)}</ul></div>
      <div className="grid gap-4 md:grid-cols-2"><Field label="Printed name"><input value={user.name} readOnly className={fieldClass} /></Field><Field label="Assigned role"><input value={user.role} readOnly className={fieldClass} /></Field></div>
      <SignaturePreview src={signature} name={user.name} />
      <Field label="Remarks (optional)"><textarea name="remarks" rows={2} className={fieldClass} placeholder="Add relevant submission or approval remarks." /></Field>
      <Field label="Current password (demo only)"><div className="flex gap-2"><input type={show ? 'text' : 'password'} autoComplete="off" required minLength={4} placeholder="Use a demo password" className={fieldClass} /><button type="button" aria-pressed={show} className={secondary} onClick={() => setShow(!show)}>{show ? 'Hide' : 'Show'}</button></div></Field>
      <label className="flex min-h-11 items-start gap-3 text-sm leading-6"><input type="checkbox" required className="mt-1 h-4 w-4 accent-[#285e45]" />I explicitly consent to applying my signature to each document listed above for this action. I understand this prototype records demo consent only.</label>
      <div className="flex flex-wrap gap-3"><button className={primary}>Confirm and Sign</button><button type="button" className={secondary} onClick={onCancel}>Cancel</button></div>
    </form>
  </Modal>;
}
export function ReasonDialog({ title, label = 'Reason / remarks', onCancel, onConfirm }: { title: string; label?: string; onCancel: () => void; onConfirm: (reason: string) => void }) {
  return <Modal title={title} onClose={onCancel}><form className="space-y-5" onSubmit={(event: FormEvent<HTMLFormElement>) => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('reason'))); }}>
    <Field label={label}><textarea name="reason" required minLength={8} rows={4} className={fieldClass} placeholder="Provide a clear explanation (at least 8 characters)." /></Field>
    <div className="flex gap-3"><button className={primary}>Confirm</button><button type="button" onClick={onCancel} className={secondary}>Cancel</button></div>
  </form></Modal>;
}
export function ApprovalProgress({ request, resources, users = [], compact = false }: {
  request: RecordRequest; resources: Resource[]; users?: User[]; compact?: boolean;
}) {
  const progress = approvalProgress(request, resources, users);
  const stopped = ['Rejected', 'Cancelled', 'Revoked', 'Expired'].includes(request.status);
  const paused = ['Appeal Pending', 'Returned for Revision'].includes(request.status);
  return <div className={`min-w-0 ${compact ? 'space-y-2.5' : 'space-y-4'}`}>
    <div className="flex flex-wrap items-center justify-between gap-2">
      <div className="flex flex-wrap items-center gap-2"><span className="text-sm font-semibold">Request progress</span><Badge value={request.status} /></div>
      <span className="text-xs font-medium text-slate-600">{request.scheduleKind ? 'Authorized resource-office scheduling' : `${progress.completed} of ${progress.total} approval stages complete`}</span>
    </div>
    <div role="progressbar" aria-label={`Approval progress for ${request.id}`}
      aria-valuemin={0} aria-valuemax={100} aria-valuenow={progress.percent}
      aria-valuetext={`${request.status}. ${progress.stageLabel}. ${progress.personnel}. ${progress.completed} of ${progress.total} approval stages complete.`}
      className="h-2.5 overflow-hidden rounded-full bg-[#e0e9d9]">
      <div className={`h-full rounded-full motion-safe:transition-[width] ${stopped ? 'bg-red-700' : paused ? 'bg-amber-700' : 'bg-[#285e45]'}`} style={{ width: `${progress.percent}%` }} />
    </div>
    <div className={compact ? 'text-sm' : 'rounded-xl border border-[#cfddc6] bg-[#f4f8ee] p-4 text-sm'}>
      <p className="font-semibold text-[#285e45]">{progress.stageLabel}</p>
      <p className="mt-1 break-words leading-6 text-slate-600">{progress.personnel}</p>
      {progress.independent && <p className="mt-2 text-xs leading-5 text-slate-600">These equipment owners review independently; neither waits for the other.</p>}
      {request.status === 'Draft' && !compact && <p className="mt-2 text-xs leading-5 text-slate-600">This is the planned approval route. No personnel review or temporary reservation starts until submission.</p>}
      {request.status === 'Draft' && !compact && <p className="mt-2 text-xs leading-6 text-slate-600">After submission: {workflow(request, resources).map(stage => stage.roles.length ? `${stage.roles.join(stage.either ? ' OR ' : ' + ')}${stage.parallel ? ' (independent reviews)' : ''}` : 'Select equipment owners').join(' → ')}</p>}
    </div>
  </div>;
}
export function Tracker({ request, resources, users = [], showSummary = true }: { request: RecordRequest; resources: Resource[]; users?: User[]; showSummary?: boolean }) {
  const stages = workflow(request, resources);
  const progress = approvalProgress(request, resources, users);
  return <Card title={showSummary ? 'Approval progress' : 'Approval history & stage details'} description="Only applicable stages are shown. Equipment-owner reviews are independent, not a hierarchy.">
    {showSummary && <ApprovalProgress request={request} resources={resources} users={users} />}
    <ol className="mt-5 space-y-3">{stages.map((stage, index) => <li key={stage.key} className={`rounded-xl border p-4 ${stageComplete(request, stage) ? 'border-[#bcd2b4] bg-[#eff5e9]' : 'border-[#dfe6da]'}`}>
      <details open={progress.activeKey === stage.key}><summary className="min-h-11 cursor-pointer text-sm font-semibold">{index + 1}. {stage.label} <span className="ml-2 text-xs">{stageComplete(request, stage) ? '✓ Complete' : progress.activeKey === stage.key ? 'Current stage' : 'Remaining'}</span></summary>
        <div className="mt-2 space-y-3">{stage.roles.map(role => {
          const approval = request.approvals[approvalKey(stage, role)];
          return <div key={role} className="rounded-lg bg-white p-3 text-sm"><p className="font-semibold">{role} {stage.either && '· either approver accepted'}</p><p className="mt-1 text-slate-600">{approval ? `${approval.name} · ${new Date(approval.time).toLocaleString()}` : stage.either && stageComplete(request, stage) ? 'Alternative endorsement fulfilled' : 'Awaiting applicable review'}</p>{approval && <><p className="mt-2 text-slate-600">{approval.remarks}</p><p className="my-3 text-xs text-slate-600">Separate demo signature records: {approval.documents.join(', ')}</p><SignaturePreview src={approval.signature.startsWith('data:image/') ? approval.signature : undefined} name={approval.name} />{approval.documentSignatures?.map(record => <p key={record.document} className="mt-2 text-xs text-slate-600">{record.document} · {record.name} · {new Date(record.time).toLocaleString()}</p>)}</>}</div>;
        })}</div>
      </details>
    </li>)}</ol>
    {request.rejection && <div className="mt-4"><Notice error>{request.rejectingRole}: {request.rejection}</Notice></div>}
    {request.revision && <div className="mt-4"><Notice>Authorized revision: {request.revision}</Notice></div>}
  </Card>;
}
export function DataTable({ columns, rows, empty = 'No matching records.', pageSize = 6 }: { columns: string[]; rows: ReactNode[][]; empty?: string; pageSize?: number }) {
  const [page, setPage] = useState(1);
  const pages = Math.max(1, Math.ceil(rows.length / pageSize));
  const current = Math.min(page, pages);
  useEffect(() => { setPage(1); }, [rows.length]);
  return <div className="min-w-0">
    <div className="overflow-x-auto rounded-xl border border-[#dde5d7]"><table className="w-full min-w-[700px] text-left text-sm"><thead className="bg-[#edf3e7] text-[#3e5b47]"><tr>{columns.map(column => <th scope="col" key={column} className="whitespace-nowrap px-4 py-3 font-semibold">{column}</th>)}</tr></thead>
      <tbody>{rows.slice((current - 1) * pageSize, current * pageSize).map((row, index) => <tr key={index} className="border-t border-[#e3e9dd] align-top even:bg-[#fbfcf8]">{row.map((cell, cellIndex) => <td key={cellIndex} className="max-w-sm px-4 py-4 leading-6">{cell}</td>)}</tr>)}</tbody></table>
      {!rows.length && <p className="p-8 text-sm text-slate-600">{empty}</p>}
    </div>
    <div className="mt-3 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600"><p>{rows.length} record{rows.length === 1 ? '' : 's'} · Page {current} of {pages}</p><div className="flex gap-2"><button className={secondary} disabled={current <= 1} onClick={() => setPage(current - 1)}>Previous</button><button className={secondary} disabled={current >= pages} onClick={() => setPage(current + 1)}>Next</button></div></div>
  </div>;
}
export function SummaryCards({ items }: { items: [string, number][] }) {
  return <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">{items.map(([label, value]) => <div key={label} className="rounded-2xl border border-[#dce5d7] bg-white p-5 shadow-sm"><p className="text-sm text-slate-600">{label}</p><p className="mt-3 text-3xl font-semibold">{value.toString().padStart(2, '0')}</p></div>)}</div>;
}
export function printDocument(title: string, columns: string[], rows: string[][]) {
  const preview = window.open('', '_blank');
  if (!preview) return false;
  preview.opener = null;
  const escape = (value: string) => value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  preview.document.write(`<!doctype html><html lang="en"><head><meta charset="utf-8"><title>${escape(title)}</title>
    <style>@page{size:A3 landscape;margin:14mm}body{font:14px Arial;color:#254633}h1{font-size:24px}table{width:100%;border-collapse:collapse;table-layout:fixed}td,th{border:1px solid #bccdb6;padding:10px;text-align:left;overflow-wrap:anywhere;vertical-align:top}th{background:#edf3e7}thead{display:table-header-group}tr{break-inside:avoid}button{padding:12px;background:#285e45;color:white;border:0;border-radius:8px} @media print{button,.instructions{display:none}}</style></head><body>
    <button id="print">Print / Save as PDF</button><p class="instructions">Choose Save as PDF. This is a demonstration document, not an official approval.</p>
    <p>DIVINE WORD COLLEGE OF CALAPAN · DWCC SPACE PASS</p><h1>${escape(title)}</h1><p>DEMONSTRATION ONLY · Generated ${escape(new Date().toLocaleString())}</p>
    <table><thead><tr>${columns.map(column => `<th>${escape(column)}</th>`).join('')}</tr></thead><tbody>${rows.map(row => `<tr>${row.map(value => `<td>${escape(value)}</td>`).join('')}</tr>`).join('')}</tbody></table></body></html>`);
  preview.document.close(); preview.document.getElementById('print')?.addEventListener('click', () => preview.print());
  preview.setTimeout(() => preview.print(), 200); return true;
}
export function downloadCsv(title: string, columns: string[], rows: string[][]) {
  const csv = [columns, ...rows].map(row => row.map(value => `"${value.replace(/"/g, '""')}"`).join(',')).join('\r\n');
  const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8' }));
  const link = document.createElement('a'); link.href = url; link.download = `${title}.csv`; link.click(); URL.revokeObjectURL(url);
}
export const formTitle = (request: RecordRequest, resources: Resource[]) => request.type === 'Equipment'
  ? `${request.parentId ? 'Linked' : 'Standalone'} Equipment Request Form`
  : request.type === 'Service' ? 'Technical Service Request'
    : resources.find(resource => resource.id === request.facilityId)?.owner === 'COMLAB' ? 'COMLAB Request for Use of School Facilities'
      : resources.find(resource => resource.id === request.facilityId)?.name.includes('GYM') ? 'Gymnasium Requisition Form' : 'Adapted AVR Requisition Form';
export function requestRows(request: RecordRequest, resources: Resource[]) {
  return [
    ['Request ID', request.id], ['Date Applied', request.applied], ['Requester', `${request.requester} · ${request.requesterRole}`],
    ['Department / organization', request.department], ['Activity', request.title],
    ['Facility / location', resources.find(resource => resource.id === request.facilityId)?.name || request.facilityId || 'Not applicable'],
    ['Classification', request.classification], ['Purpose', request.purpose],
    ['Start date and time', request.start.replace('T', ' ')], ['End date and time', request.end.replace('T', ' ')],
    ['Equipment', request.items.map(item => `${resources.find(resource => resource.id === item.resourceId)?.name}: ${item.quantity}`).join('; ') || 'None'],
    ['Status', request.status], ['Electronic signature', request.signature ? 'Demo consent recorded (not a legal signature)' : 'Not signed'],
  ];
}

```

## Original `src/vite-env.d.ts`

```tsx
/// <reference types="vite/client" />

```

**Begin with the required assessment and plan only. Stop and wait for owner implementation approval.**
