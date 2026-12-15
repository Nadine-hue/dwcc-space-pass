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
