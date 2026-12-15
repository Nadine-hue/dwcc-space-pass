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
