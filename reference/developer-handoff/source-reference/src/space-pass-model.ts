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
