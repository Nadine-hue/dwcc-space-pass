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
