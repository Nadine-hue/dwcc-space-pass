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
