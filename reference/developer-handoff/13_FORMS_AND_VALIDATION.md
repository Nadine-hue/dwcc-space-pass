# Forms, dependencies and validation

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

15 JSX form definitions render multiple type/page variants;125 input/select/textarea opening definitions indexed in source-reference/field-manifest.json. Exact fields, labels, types, defaults, names, placeholders, options, required/readonly/min/max/pattern/file attributes and onSubmit bodies below are original source. This is evidence, not production demo-code advice.

Proposed Form Requests: Login, RegisterStudent, ProfileUpdate, PasswordChange, SignatureUpload, StoreFacility, StoreEquipment, StoreService, SaveDraft, UpdateRequest, ApproveRequest, RejectRequest, RequestRevision, ClassificationCorrection, CancelRequest, Appeal, ResolveAppeal, RevokeRequest, ResourceUpdate, PersonnelUpdate, ScheduleBlock, ReleaseEquipment, ReturnInspection. Every domain operation has real policy/validation/CSRF/audit; sign actions verify current password and explicit consent plus versioned document evidence. No generic status dropdown or unimplemented form is claimed existing.

Date changes recompute availability but do not remove selected items. Resource/facility change does not reset classification/LOI/equipment automatically. Office/search hides rows but retains selection. Linked modal edits parent draft immediately; close does not roll back. Draft skips submission validation; review confirms before SignDialog, but source final confirm does not revalidate availability (DEF-001). Resource owner/name/type read-only or editable exactly in source. Source document/signature limits remain1MiB/250KiB until institution changes them; server must inspect content, not trust MIME/extension alone. No real passwords in demo evidence. Service conflict exceptions differ from Facility; DEF-009 open. Exact unsafe source handlers are retained read-only; do not copy their missing server checks.

## FRM-001 — RequestDetails

Source `src/App.tsx:533–548`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form onSubmit={save} className="grid gap-5 md:grid-cols-2">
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
    </form>
```

## FRM-002 — EquipmentRequestForm

Source `src/App.tsx:578–623`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form onSubmit={submit} className="grid items-start gap-6 xl:grid-cols-[1.2fr_1fr]">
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
  </form>
```

## FRM-003 — App

Source `src/App.tsx:700–706`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="mt-8 space-y-4" onSubmit={e => { e.preventDefault(); navigate('Dashboard'); setNotice('Welcome! You are exploring a local preview. No account was created or authenticated.'); }}>
          {screen === 'Create Account' && <div className="grid grid-cols-2 gap-3"><Field label="First name"><input required autoComplete="given-name" className={input} /></Field><Field label="Last name"><input required autoComplete="family-name" className={input} /></Field></div>}
          <Field label={screen === 'Login' ? 'School Email' : 'Email'}><input required type="email" autoComplete="email" placeholder="name@school.edu" value={email} onChange={e => setEmail(e.target.value)} className={input} /></Field>
          <Field label="Password"><div className="relative"><input required minLength={8} name="password" type={showPassword ? 'text' : 'password'} autoComplete={screen === 'Login' ? 'current-password' : 'new-password'} placeholder="Enter your password" className={`${input} pr-16`} /><button type="button" aria-pressed={showPassword} onClick={() => setShowPassword(!showPassword)} className="absolute right-2 top-0 min-h-11 px-2 text-xs">{showPassword ? 'Hide' : 'Show'}</button></div></Field>
          {screen === 'Create Account' ? <><p className="text-xs text-slate-600">Use at least 8 characters.</p><Field label="Confirm Password"><input required minLength={8} type="password" autoComplete="new-password" placeholder="Confirm your password" className={input} onInput={e => { const target = e.currentTarget; const password = target.form?.elements.namedItem('password') as HTMLInputElement; target.setCustomValidity(password.value === target.value ? '' : 'Passwords must match.'); }} /></Field></> : <div className="flex items-center justify-between gap-3 text-xs"><label className="flex min-h-11 items-center gap-2"><input type="checkbox" />Remember Me</label><button type="button" className="min-h-11" onClick={() => setNotice('Password recovery is not connected in this preview. Please contact your campus administrator.')}>Forgot Password?</button></div>}
          <button className={`${button} w-full`}>{screen === 'Login' ? 'LOGIN' : 'Create Account'}</button>
        </form>
```

## FRM-004 — App

Source `src/App.tsx:787–787`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form onSubmit={submitRequest} className="grid gap-5 md:grid-cols-2"><div className="md:col-span-2"><Field label="Activity / event name"><input name="activity" required placeholder="e.g. Student Leadership Forum" className={input} /></Field></div><Field label="Venue"><select name="venue" className={input}>{venues.map(v => <option key={v}>{v}</option>)}</select></Field><RequestDates /><Field label="Start time"><input type="time" name="start" required className={input} /></Field><Field label="End time"><input type="time" name="end" required className={input} /></Field><Field label="Person-in-charge"><input name="contact" required placeholder="Full name" className={input} /></Field><Field label="Participants"><input name="participants" type="number" min="1" max="500" required placeholder="Number of participants" className={input} /></Field><div className="md:col-span-2"><Field label="Activity description"><textarea name="purpose" required rows={3} className={`${input} py-3`} placeholder="Tell us about your activity" /></Field></div>{facilityError && <p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{facilityError}</p>}<button className={`${button} md:col-span-2`}>Save Facility Request <Icon name="arrow" /></button></form>
```

## FRM-005 — SpacePass

Source `src/SpacePass.tsx:291–304`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="space-y-5" onSubmit={event => {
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
    </form>
```

## FRM-006 — PublicPages

Source `src/space-pass-account.tsx:35–43`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form onSubmit={submit} className="mt-6 space-y-4">
              {page === 'Student Registration' && <><div className="grid gap-3 md:grid-cols-2"><Field label="First name"><input required name="first" autoComplete="given-name" className={fieldClass} /></Field><Field label="Last name"><input required name="last" autoComplete="family-name" className={fieldClass} /></Field></div><Field label="Department"><select className={fieldClass}>{departments.map(department => <option key={department}>{department}</option>)}</select></Field></>}
              <Field label="School email"><input type="email" required value={email} onChange={event => setEmail(event.target.value)} placeholder="name@dwcc.edu.ph" autoComplete="email" className={fieldClass} /></Field>
              {page !== 'Forgot Password' && <Field label={page === 'Reset Password' ? 'New password (demo)' : 'Password (demo)'}><div className="flex gap-2"><input type={show ? 'text' : 'password'} name="password" required minLength={8} autoComplete="off" className={fieldClass} placeholder="At least 8 characters" /><button type="button" className={secondary} aria-pressed={show} onClick={() => setShow(!show)}>{show ? 'Hide' : 'Show'}</button></div></Field>}
              {['Student Registration', 'Reset Password'].includes(page) && <Field label="Confirm password"><input name="confirm" type={show ? 'text' : 'password'} minLength={8} required autoComplete="off" className={fieldClass} /></Field>}
              {message && <Notice error>{message}</Notice>}
              <button className={`${primary} w-full`}>{page === 'Login' ? 'Login to Student demo' : page === 'Forgot Password' ? 'Send recovery link (demo)' : page === 'Reset Password' ? 'Reset password (demo)' : 'Create Student account (demo)'}</button>
              {page === 'Login' && <div className="flex flex-wrap justify-between gap-2"><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Forgot Password')}>Forgot Password?</button><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Student Registration')}>Create Student Account</button></div>}
            </form>
```

## FRM-007 — AccountSettings

Source `src/space-pass-account.tsx:69–77`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="max-w-xl space-y-5" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget);
    if (data.get('next') !== data.get('confirm')) { setError('New passwords do not match.'); return; }
    setError(''); setMessage('Password-change success state demonstrated. No real password was stored or changed.'); event.currentTarget.reset();
  }}>
    {['Current password', 'New password', 'Confirm new password'].map((label, index) => <Field key={label} label={`${label} (demo)`}><input type={show ? 'text' : 'password'} name={['current', 'next', 'confirm'][index]} required minLength={index ? 8 : 4} autoComplete="off" className={fieldClass} /></Field>)}
    <button type="button" aria-pressed={show} onClick={() => setShow(!show)} className={secondary}>{show ? 'Hide passwords' : 'Show passwords'}</button>
    {error && <Notice error>{error}</Notice>}{message && <Notice>{message}</Notice>}<button className={primary}>Update password (demo)</button>
  </form>
```

## FRM-008 — AccountSettings

Source `src/space-pass-account.tsx:78–86`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="grid max-w-3xl gap-5 md:grid-cols-2" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget); onUser({ ...user, name: String(data.get('name')) }); onSettings({ [`push-${user.id}`]: data.get('push') === 'on' ? 'enabled' : 'disabled' }); setMessage('Profile and notification preferences saved on this device.');
  }}>
    <Field label="Full name"><input required name="name" defaultValue={user.name} className={fieldClass} /></Field><Field label="Institutional email"><input readOnly value={user.email} className={fieldClass} /></Field>
    <Field label="Assigned role"><input readOnly value={user.role} className={fieldClass} /></Field><Field label="Department / office"><input readOnly value={user.department} className={fieldClass} /></Field>
    <label className="flex min-h-11 items-center gap-3 text-sm md:col-span-2"><input name="push" type="checkbox" defaultChecked={state.settings[`push-${user.id}`] !== 'disabled'} />Enable Firebase push notifications (integration not connected)</label>
    <p className="text-sm leading-6 text-slate-600 md:col-span-2">In-system notification history remains available. School email is reserved for verification and password recovery.</p>
    {message && <div className="md:col-span-2"><Notice>{message}</Notice></div>}<button className={primary}>Save profile</button>
  </form>
```

## FRM-009 — RequestForm

Source `src/space-pass-forms.tsx:84–111`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="space-y-6" onSubmit={submit}>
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
      </form>
```

## FRM-010 — ResourceManagement

Source `src/space-pass-management.tsx:36–42`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form onSubmit={save} className="space-y-5">
      <div className="grid gap-4 md:grid-cols-2"><Field label="Name"><input required value={editing.name} onChange={event => setEditing({ ...editing, name: event.target.value })} className={fieldClass} /></Field><Field label="Managing office"><input readOnly value={editing.owner} className={fieldClass} /></Field>
        {editing.kind === 'Facility' ? <Field label="Capacity"><input type="number" min={1} required value={editing.capacity || ''} onChange={event => setEditing({ ...editing, capacity: Number(event.target.value) })} className={fieldClass} /></Field> : editing.kind === 'Equipment' ? <><Field label="Total quantity"><input type="number" min={0} required value={editing.total} onChange={event => setEditing({ ...editing, total: Number(event.target.value) })} className={fieldClass} /></Field><Field label="Unavailable quantity"><input type="number" min={0} max={editing.total} required value={editing.unavailable} onChange={event => setEditing({ ...editing, unavailable: Number(event.target.value) })} className={fieldClass} /></Field></> : <Field label="Assigned personnel (demo)"><input value={editing.category} onChange={event => setEditing({ ...editing, category: event.target.value })} className={fieldClass} /></Field>}
      </div>
      <Field label="Description"><textarea required rows={3} value={editing.description} onChange={event => setEditing({ ...editing, description: event.target.value })} className={fieldClass} /></Field>
      {error && <Notice error>{error}</Notice>}<button className={primary}>Save resource</button>
    </form>
```

## FRM-011 — ReleaseReturn

Source `src/space-pass-management.tsx:81–87`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="space-y-5" onSubmit={submit}>
      <Notice>{selection.request.id} · {selection.request.requester} · Responsible personnel: {user.name} · {new Date().toLocaleString()}</Notice>
      <Field label="Quantity"><input type="number" name="quantity" min={1} required className={fieldClass} /></Field>
      <Field label="Equipment condition / inspection results"><select name="condition" className={fieldClass}><option>Good</option>{tab !== 'Release Equipment' && <><option>Damaged</option><option>Lost</option></>}</select></Field>
      <Field label="Remarks"><textarea name="remarks" required rows={3} className={fieldClass} /></Field>
      {error && <Notice error>{error}</Notice>}<button className={primary}>Confirm {tab === 'Release Equipment' ? 'Release' : 'Return / Inspection'}</button>
    </form>
```

## FRM-012 — AdminPage

Source `src/space-pass-management.tsx:104–111`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="space-y-6" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); onSettings(Object.fromEntries(Array.from(data.entries()).map(([key, value]) => [key, String(value)]))); setMessage('Configuration preview saved on this device. Integrations remain disconnected.'); }}>
    <div className="grid gap-5 md:grid-cols-2"><Field label="Institutional name"><input name="institution" defaultValue={state.settings.institution || 'Divine Word College of Calapan'} className={fieldClass} /></Field><Field label="School email domain"><input readOnly value="@dwcc.edu.ph" className={fieldClass} /></Field>
      <Field label="In-system notifications"><select name="inSystem" defaultValue={state.settings.inSystem || 'Enabled'} className={fieldClass}><option>Enabled</option><option>Disabled in preview</option></select></Field>
      <Field label="Firebase push notification preference"><select name="push" defaultValue={state.settings.push || 'Enabled (not connected)'} className={fieldClass}><option>Enabled (not connected)</option><option>Disabled</option></select></Field>
      <Field label="Google Calendar integration"><input readOnly value="Disconnected · only approved facilities may sync" className={fieldClass} /></Field><Field label="Firebase integration"><input readOnly value="Disconnected · server configuration required" className={fieldClass} /></Field>
      <Field label="Account security"><input readOnly value="Password confirmation + explicit signature consent" className={fieldClass} /></Field><Field label="Private credentials"><input readOnly value="Managed outside this UI · never exposed" className={fieldClass} /></Field></div>
    <Notice>School email is used for verification and recovery only. Ordinary request notifications are in-system and Firebase push; no SMS or request-email settings are provided.</Notice>{message && <Notice>{message}</Notice>}<button className={primary}>Save configuration preview</button>
  </form>
```

## FRM-013 — AdminPage

Source `src/space-pass-management.tsx:119–131`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="space-y-5" onSubmit={event => {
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
    </form>
```

## FRM-014 — SignDialog

Source `src/space-pass-ui.tsx:76–84`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form onSubmit={event => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('remarks') || 'Demo consent explicitly confirmed.')); }} className="mt-5 space-y-5">
      <div><h3 className="mb-2 text-sm font-semibold">Documents included</h3><ul className="list-inside list-disc text-sm leading-7">{documents.map(doc => <li key={doc}>{doc}</li>)}</ul></div>
      <div className="grid gap-4 md:grid-cols-2"><Field label="Printed name"><input value={user.name} readOnly className={fieldClass} /></Field><Field label="Assigned role"><input value={user.role} readOnly className={fieldClass} /></Field></div>
      <SignaturePreview src={signature} name={user.name} />
      <Field label="Remarks (optional)"><textarea name="remarks" rows={2} className={fieldClass} placeholder="Add relevant submission or approval remarks." /></Field>
      <Field label="Current password (demo only)"><div className="flex gap-2"><input type={show ? 'text' : 'password'} autoComplete="off" required minLength={4} placeholder="Use a demo password" className={fieldClass} /><button type="button" aria-pressed={show} className={secondary} onClick={() => setShow(!show)}>{show ? 'Hide' : 'Show'}</button></div></Field>
      <label className="flex min-h-11 items-start gap-3 text-sm leading-6"><input type="checkbox" required className="mt-1 h-4 w-4 accent-[#285e45]" />I explicitly consent to applying my signature to each document listed above for this action. I understand this prototype records demo consent only.</label>
      <div className="flex flex-wrap gap-3"><button className={primary}>Confirm and Sign</button><button type="button" className={secondary} onClick={onCancel}>Cancel</button></div>
    </form>
```

## FRM-015 — ReasonDialog

Source `src/space-pass-ui.tsx:88–91`; relevant screens/components by owner in02/06; action tests07/29. Roles and preconditions inherited from current source branch and policies09. Controlled React fields lacking HTML names need explicit Form Request input names in Blade. Submit/cancel/reset/success/error behavior is exactly the callback/state code below; persisted production equivalent uses21/24/26.

```tsx
<form className="space-y-5" onSubmit={(event: FormEvent<HTMLFormElement>) => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('reason'))); }}>
    <Field label={label}><textarea name="reason" required minLength={8} rows={4} className={fieldClass} placeholder="Provide a clear explanation (at least 8 characters)." /></Field>
    <div className="flex gap-3"><button className={primary}>Confirm</button><button type="button" onClick={onCancel} className={secondary}>Cancel</button></div>
  </form>
```
