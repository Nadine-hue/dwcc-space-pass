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
