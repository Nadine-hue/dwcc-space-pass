# Electronic approval and signature workflows

## Phase 0 override — VPAA removed

The owner approved complete removal of VPAA as a system role and approval stage. New requests must not generate VPAA reviewers or signature actions; VPA retains its existing final review without inheriting VPAA responsibilities. Required documents receive VPAA's manual signature outside the application before upload. The full signed-upload redesign is deferred to Request Management. Historical source snippets and stage descriptions below are retained only to explain the original Make behavior and must not be used as current routing rules.

### Standalone Equipment route clarification

Standalone Equipment requests use only the active managing office reviewer(s) for the selected equipment. Same-office items are deduplicated to one reviewer; a single-office request finishes after that office approves. Multi-office standalone requests use one parallel reviewer per distinct managing office. Adviser, Dean, VPA, VPAA, and unrelated-office stages are not added to standalone Equipment. Facility-only and combined routes retain their existing departmental, facility-office, other-owner, and VPA stages.

The confirmed multi-office rule is now implemented: each active managing office has one parallel route step and office-scoped item decisions. Pending steps remain pending and use the existing once-only reviewer reminder mechanism. An office rejection opens the existing requester-decision cycle; standalone continuation creates a new route/document round, excludes selected pending or rejected equipment with immutable item-decision evidence, revalidates availability, and carries forward only unchanged office approvals. Changed office scopes are renewed. No usage or accountability action is available before final approval.

## Current enrollment authorization — latest owner decision

Students and authorized reviewers can access their own Electronic Signature page and enroll/replace their own private signature image for existing applicable requester/reviewer documents and workflows. Student self-enrollment is approved and supersedes the older Phase 7A exclusion. Enrollment is not approval authority: students cannot act as reviewers, sign reviewer documents on another actor's behalf, use or replace another user's signature, or bypass request policies. Reviewer authorization and signature behavior remain as before; System Administrators cannot enroll. Existing password, consent, private-image, versioning, and document/action checks remain mandatory. This decision creates no new signing workflow.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| Request configuration | Current ordered stages |
| --- | --- |
| ISSO Academic | Adviser OR Dean → other equipment owners (parallel if any) → ISSO → VPA |
| ISSO Non-Academic | Dean → other owners (parallel if any) → ISSO → VPA |
| COMLAB Academic | Adviser → Dean → other owners (parallel if any) → COMLAB → VPA |
| COMLAB Non-Academic | Adviser → Dean → other owners (parallel if any) → COMLAB → VPA |
| Standalone Equipment | One reviewer per unique managing office in one parallel stage; single-office approval is final |
| Linked Equipment | Parent facility route; no direct child stage approval |
| Service | ISSO Lights and Sounds Personnel |

For linked requests, owners equal to facility office are excluded from the early owner group and reviewed with that office stage. Either stage needs one Adviser/Dean outcome, parallel stage all unique owners, sequential stages first incomplete. Save of non-Draft Adviser Facility automatically records applicable Adviser endorsement with submission consent/signature before stage advancement. Non-Academic ISSO has no Adviser stage. Do not add another endorsement or alternative reviewer. Record actual chronology, not fictitious chronological approval order.

`confirmApproval` stores role,name,time,remarks,documents,signature and per-document signature records, then Approved if all stages complete else Pending Approval. UI signature confirm lists included documents, printed name/role, preview, optional remarks, password and explicit consent. Applicable Dean review includes LOI; VPA/managers include linked documents, manager assigned items only. VPAA has no in-system approval/signature action; its manual signature is obtained before the required document upload. Owner submission includes main form, Facility LOI, linked equipment and applicable self-endorsement. Source demo-consent fallback is not acceptable production evidence. Real password verification, secure own signature/version storage, immutable document hashes, actor/stage/time/consent, transaction/idempotency and access audit remain required for active in-system reviewers.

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

### Scheduling boundary confirmed for Batch 3

Standalone equipment-only requests may be scheduled for the same day without the facility advance-notice minimum. Backend and date-picker validation still reject past starts, invalid ordering, and times outside 08:00–17:00 Asia/Manila. Facility-only and combined requests retain their existing notice policy, and approval routing remains one parallel decision per involved managing office.

### Return-only accountability boundary

After approval, equipment enters Awaiting Return and is handled by the authorized managing office through Returns & Inspection. No manual allocation, pickup release, or 30-minute allocation window is required. Historical allocation evidence remains immutable. Unaccounted approved quantities remain under accountability after the schedule ends until an authorized return, loss, or no-show/reconciliation action is recorded.

ISS-003/009/011/012/020: institutional/legal acceptance and identity assurance; real password reauthentication frequency; document canonical rendering and version hash; invalidation after material edits/classification changes; historical actor/assignment snapshots; audit integrity, retention/deletion and access; delegation/equivalent-role changes; missing-image evidence. Implement only confirmed policies for affected operations and flag unresolved conditions. No claim of legal electronic signature or delivery verification is made by this documentation.

## Rejection, revision, appeals, revocation and current handler

Current reviewer can reject/return revision with reason; owner Rejected can appeal; rejectingRole can resolve; recorded approvingRole can revoke Approved; LS can complete Approved Service. Server must enforce status guards that source UI alone supplies. Current handler resolves first active role user, department-specific Adviser/Dean only; this is display assignment, not a queue-balancing/delegation engine. Notifications generated to requester and next role after updates; seeded reminders are not scheduled jobs. Tracker displays actual stage evidence and percentage, not an automatic approval system replacing individual electronic decisions.

Current exact callbacks `SpacePass.saveRequest`, `confirmApproval`, `signingDocuments`, `confirmReason`, and shared `SignDialog` are preserved in source-reference/src and function/component manifests. Production corrections in defect register are required without redesigning these workflows. All DB concepts remain provisional.

### Current Batch 3 lifecycle boundary

The production workflow does not infer No Show from elapsed schedule time. An authorized managing custodian must explicitly record it, and the action is rejected after attendance or outstanding equipment custody. Approval decisions remain immutable history; lifecycle actions create separate request events, audit evidence, and in-system notifications.
### Accountability recovery authorization

Equipment recovery is an operational managing-office action, not an approval stage. The actor must be authenticated, verified, active, assigned to the resource's managing office, and confirm the action with the current password. Recovery is transactionally linked to the unresolved loss incident and audit history; it does not reopen the request or create VPA, VPAA, Adviser, or Dean approval stages.
