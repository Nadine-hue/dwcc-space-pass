# Current roles, permissions and server enforcement

## Phase 0 role override

VPAA is completely removed from the current system: it has no account, requester, reviewer, navigation, report, or signature-registration permission. The intended directory has ten roles. VPA remains an active, independent final reviewer and is not a replacement for VPAA. Any VPAA row or source-derived rule below is historical prototype evidence only and must not be implemented.

## Current Laravel reviewer navigation update

Adviser retains requester creation links, My Requests, Approval Queue, and Request History. Dean, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, and ISSO Lights and Sounds have Approval Queue and Request History; redundant plural FACI/Equipment reviewer shortcuts are absent. Student navigation is unchanged. System Administrator has read-only Request Monitoring and no personal reviewer history. Queue rows require current `canAct`; history rows require the actor's own successful decision and existing detail visibility. These current Laravel decisions supersede the historical Make navigation table below.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| Role | Ordered page navigation | Create requests | Review | Resource management | Production authorization |
| --- | --- | --- | --- | --- | --- |
| Student | Dashboard, Calendar, FACI Request, Equipment Request, My Requests, Notifications, Appeal, Reports | Facility, Equipment, Service | None | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| Adviser | Dashboard, Calendar, FACI Request, Equipment Request, Approval Queue, Request History, Notifications, Reports | Facility, Equipment, Service | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| Dean | Dashboard, Calendar, FACI Requests, Approval Queue, Request History, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| VPA | Dashboard, Calendar, FACI Requests, Approval Queue, Request History, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | None | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| COMLAB | Dashboard, Facility Management, Equipment Management, FACI Requests, Equipment Requests, Schedule, Equipment Release and Return, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| ISSO | Dashboard, Facility Management, Equipment Management, FACI Requests, Equipment Requests, Schedule, Equipment Release and Return, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| Properties Personnel | Dashboard, Equipment Management, Equipment Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| GS Supervisor | Dashboard, Equipment Management, Equipment Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| ISSO Lights and Sounds Personnel | Dashboard, Equipment Management, Technical Services, Equipment Requests, Service Requests, Schedule, Equipment Release and Return, Equipment Incidents, Notifications, Reports | None | currentStage roles + canSee + Submitted/Pending Approval + !parentId | Owned resources only | MISSING in prototype; implement real auth, active-account checks, source canSee/canEdit/canApprove, owner/stage/status policies on every relevant route and mutation. |
| System Administrator | Dashboard, Calendar, User Management, Department Management, Office Management, Resource Overview, System Reports, Audit Logs | None | None | Read-only all resources | Role assignments are handled through User Management; there is no standalone role-management interface or dynamic permission editor. |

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

Source `src/space-pass-model.ts:42–53` (historical Make navigation; the owner-approved Laravel navigation omits the separate Dean/VPAA LOI Review item):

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
