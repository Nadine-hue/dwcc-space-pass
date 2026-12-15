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
