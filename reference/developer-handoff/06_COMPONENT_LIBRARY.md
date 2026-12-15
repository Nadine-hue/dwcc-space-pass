# Reusable component library

## Current Batch 4 integration override

Use a shared responsive top-navigation component instead of the historical sidebar shell on the Batch 4 integration branch. Shared cards, data tables, form controls, status badges, buttons, tabs, document controls, dialogs, and navigation must keep existing Blade form associations, validation state, query state, accessibility, and JavaScript hooks. Tabs that navigate between pages are links, not ARIA tab controls; use tab semantics only for actual tab panels. Historical component descriptions below document source evidence and do not require the old sidebar shell.

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

No Lucide/shadcn/button library. Primary/secondary/field variants are exported utility-string constants, not separate React component functions; exact values below. Modal is the common focus-trapped implementation; ReasonDialog/SignDialog compose it. DataTable is reused unchanged across modules. There is no bespoke tooltip/toast/radio/date-picker component; native inputs/labels/details and conditional Notice are used. No sorting header component. Do not invent absent components.

```ts
export const primary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#285e45] px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:bg-slate-600';
```
```ts
export const secondary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-[#afc3b0] bg-white px-4 py-2 text-sm font-medium text-[#285e45] hover:bg-[#edf3e7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 disabled:cursor-not-allowed';
```
```ts
export const fieldClass = 'min-h-11 w-full min-w-0 rounded-lg border border-[#acbfae] bg-white px-3 py-2 text-sm text-[#254633] outline-none focus:ring-2 focus:ring-[#59866c] disabled:bg-[#eff2eb]';
```## CMP-001 — Icon

Source `src/App.tsx:26–41`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ name, className = '' }: { name: string; className?: string }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/icon.blade.php`. Example conversion: `<x-icon :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Icon({ name, className = '' }: { name: string; className?: string }) {
  const paths: Record<string, ReactNode> = {
    grid: <><rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /></>,
    calendar: <><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M7 3v4m10-4v4M3 11h18m-13 4h3m3 0h3m-9 3h3" /></>,
    check: <><circle cx="12" cy="12" r="9" /><path d="m8 12 3 3 5-6" /></>,
    file: <><path d="M14 3H5v18h14V8zM14 3v6h5M8 13h8m-8 4h5" /></>,
    building: <><path d="M4 21V6l8-3 8 3v15M2 21h20M8 8v2m4-2v2m4-2v2M8 13v2m4-2v2m4-2v2m-6 6v-3h4v3" /></>,
    search: <><circle cx="10" cy="10" r="6" /><path d="m15 15 5 5" /></>,
    bell: <><path d="M5 17h14l-2-4V9a5 5 0 0 0-10 0v4zM10 21h4" /></>,
    arrow: <path d="M5 12h14m-6-6 6 6-6 6" />,
    logout: <><path d="M10 4H4v16h6m4-13 5 5-5 5M8 12h11" /></>,
    menu: <path d="M4 6h16M4 12h16M4 18h16" />,
    shield: <><path d="m12 3 9 4v6c0 5-9 8-9 8s-9-3-9-8V7z" /><path d="m8 12 3 3 5-6" /></>,
  };
  return <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" className={`h-5 w-5 shrink-0 ${className}`}>{paths[name] || paths.file}</svg>;
}
```

## CMP-002 — Logo

Source `src/App.tsx:42–44`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ light = false }: { light?: boolean }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/logo.blade.php`. Example conversion: `<x-logo :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Logo({ light = false }: { light?: boolean }) {
  return <div className={`flex items-center gap-2 ${light ? 'text-white' : 'text-[#285e45]'}`}><span className="flex h-11 w-11 items-center justify-center rounded-full border-2 border-current"><Icon name="building" className="h-7 w-7" /></span><div><div className="text-[10px] leading-4">Divine Word College of Calapan</div><div className="text-xl font-extrabold leading-5 tracking-tight">SPACE PASS</div></div></div>;
}
```

## CMP-003 — Campus

Source `src/App.tsx:45–48`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ className = '' }: { className?: string }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/campus.blade.php`. Example conversion: `<x-campus :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Campus({ className = '' }: { className?: string }) {
  const [failed, setFailed] = useState(false);
  return failed ? <div className={`bg-[#78968a] ${className}`}><svg viewBox="0 0 600 500" role="img" aria-label="Campus building illustration" className="h-full w-full"><path fill="#dce5d9" d="M70 130h460v300H70z" /><path fill="#476b58" d="M50 110h500v30H50zM250 50h100v380H250z" />{[100, 170, 380, 450].map(x => <path key={x} fill="#78968a" d={`M${x} 170h35v170h-35z`} />)}</svg></div> : <img src="/assets/campus.jpg" alt="College campus and grounds" onError={() => setFailed(true)} className={`object-cover ${className}`} />;
}
```

## CMP-004 — Field

Source `src/App.tsx:51–53`. Status VERIFIED / legacy unmounted. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ label, children }: { label: string; children: ReactNode }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/field.blade.php`. Example conversion: `<x-field :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function Field({ label, children }: { label: string; children: ReactNode }) {
  return <label className="block text-sm font-medium text-[#294738]"><span className="mb-1.5 block">{label}</span>{children}</label>;
}
```

## CMP-005 — RequestDates

Source `src/App.tsx:54–69`. Status VERIFIED / legacy unmounted. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ equipment = false }: { equipment?: boolean }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requestdates.blade.php`. Example conversion: `<x-requestdates :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function RequestDates({ equipment = false }: { equipment?: boolean }) {
  const [startDate, setStartDate] = useState('');
  const [endDate, setEndDate] = useState('');
  const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  return <div className="grid gap-4 md:col-span-2 md:grid-cols-2">
    <Field label={equipment ? 'Borrowing start date' : 'Activity start date'}>
      <input name="date" type="date" required min={today} value={startDate}
        onChange={e => { setStartDate(e.target.value); if (endDate && endDate < e.target.value) setEndDate(''); }}
        className={input} />
    </Field>
    <Field label={equipment ? 'Borrowing end date' : 'Activity end date'}>
      <input name="endDate" type="date" required min={startDate || today} value={endDate}
        onChange={e => setEndDate(e.target.value)} className={input} />
    </Field>
  </div>;
}
```

## CMP-006 — RequestSchedule

Source `src/App.tsx:75–82`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ request }: { request: Request }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requestschedule.blade.php`. Example conversion: `<x-requestschedule :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function RequestSchedule({ request }: { request: Request }) {
  const format = (date: string) => new Date(`${date}T12:00:00`).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
  const multiDay = request.endDate && request.endDate !== request.date;
  const [startTime, endTime] = request.time.split(' – ');
  return <span>{format(request.date)}{multiDay
    ? <> · {startTime}<span className="mt-1 block">to {format(request.endDate!)} · {endTime}</span></>
    : <> · {request.time}</>}</span>;
}
```

## CMP-007 — ScheduleTimeline

Source `src/App.tsx:89–169`. Status VERIFIED / data SIMULATED. Screens SCR-038, SCR-039, SCR-040, SCR-041.

Props/defaults (exact):
```tsx
{ days, requests, onSelect, todayNavigation, resourceNames = venues }: {
  days: Date[]; requests: Request[]; onSelect: (request: Request) => void;
  todayNavigation: number; resourceNames?: string[];
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/scheduletimeline.blade.php`. Example conversion: `<x-scheduletimeline :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function ScheduleTimeline({ days, requests, onSelect, todayNavigation, resourceNames = venues }: {
  days: Date[]; requests: Request[]; onSelect: (request: Request) => void;
  todayNavigation: number; resourceNames?: string[];
}) {
  const viewport = useRef<HTMLDivElement>(null);
  const key = (date: Date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
  function minutes(value: string) {
    const match = value.trim().match(/^(\d{1,2}):(\d{2})(?:\s*(AM|PM))?$/i);
    if (!match) return 8 * 60;
    return (match[3] ? Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0) : Number(match[1])) * 60 + Number(match[2]);
  }
  const dailyEvents = days.map(day => requests.filter(request => request.date <= key(day) && (request.endDate || request.date) >= key(day)).map(request => {
    const [start, end] = request.time.split(' – ');
    return { request, start: request.date === key(day) ? minutes(start) : 0, end: (request.endDate || request.date) === key(day) ? minutes(end || '17:00') : 1440 };
  }));
  const allEvents = dailyEvents.flat();
  const firstHour = Math.max(0, Math.floor(Math.min(8 * 60, ...allEvents.map(event => event.start)) / 60));
  const lastHour = Math.min(24, Math.ceil(Math.max(18 * 60, ...allEvents.map(event => event.end)) / 60));
  const height = (lastHour - firstHour) * 84;
  const hours = Array.from({ length: lastHour - firstHour }, (_, index) => firstHour + index);
  const today = key(new Date());
  const firstDate = key(days[0]);
  useEffect(() => {
    const container = viewport.current;
    if (!container) return;
    const now = new Date();
    const todayIndex = days.findIndex(day => key(day) === key(now));
    const columnWidth = (Math.max(days.length === 1 ? 420 : 1050, container.clientWidth) - 64) / days.length;
    container.scrollLeft = todayIndex >= 0
      ? Math.max(0, 64 + (todayIndex + 0.5) * columnWidth - container.clientWidth / 2)
      : 0;
    container.scrollTop = todayNavigation > 0 && todayIndex >= 0
      ? Math.max(0, (now.getHours() * 60 + now.getMinutes() - firstHour * 60) * 1.4 - 120)
      : 0;
  }, [firstDate, days.length, firstHour, todayNavigation]);
  return <div ref={viewport} className="max-h-[740px] overflow-auto rounded-2xl bg-white" tabIndex={0} aria-label="Hourly schedule. Scroll to see all days and times.">
    <div style={{ minWidth: days.length === 1 ? 420 : 1050 }}>
      <div className="sticky top-0 z-20 flex border-b border-[#e8ece9] bg-[#f9fbf9]">
        <div className="w-16 shrink-0" />
        {days.map(day => <div key={key(day)} className={`flex-1 border-l border-[#e8ece9] px-2 py-5 text-center ${key(day) === today ? 'bg-[#edf4e9] text-[#285e45]' : 'text-[#566b60]'}`}>
          <p className="text-xs font-medium uppercase tracking-wide">{day.toLocaleDateString('en-US', { weekday: 'short' })}</p>
          <p className="mt-1 text-2xl font-semibold">{day.getDate()}</p>
        </div>)}
      </div>
      <div className="flex">
        <div className="relative w-16 shrink-0 bg-white" style={{ height }}>
          {hours.map((hour, index) => <span key={hour} style={{ top: index * 84 + 8 }} className="absolute right-3 text-xs text-slate-600">{String(hour).padStart(2, '0')}:00</span>)}
        </div>
        {days.map((day, dayIndex) => {
          const events = [...dailyEvents[dayIndex]].sort((a, b) => a.start - b.start);
          const lanes: number[] = [];
          const positioned = events.map(event => {
            const displayEnd = Math.max(event.end, event.start + 65);
            let lane = lanes.findIndex(end => end <= event.start);
            if (lane < 0) lane = lanes.length;
            lanes[lane] = displayEnd;
            return { ...event, lane };
          });
          return <div key={key(day)} className="relative min-w-0 flex-1 border-l border-[#e8ece9]" style={{ height }}>
            {hours.map((hour, index) => <div key={hour} style={{ top: index * 84, height: 84 }} className="pointer-events-none absolute inset-x-0 border-t border-[#edf0ed]" />)}
            {positioned.map(({ request, start, end, lane }, index) => <button key={index}
              onClick={() => onSelect(request)}
              aria-label={`${request.name}, ${request.venue}, ${request.time}, ${request.status}`}
              style={{
                top: (start - firstHour * 60) * 1.4,
                height: Math.min(Math.max((end - start) * 1.4, 90), height - (start - firstHour * 60) * 1.4),
                left: `calc(${lane * 100 / lanes.length}% + 3px)`,
                width: `calc(${100 / lanes.length}% - 6px)`,
              }}
              className={`absolute min-h-11 overflow-auto rounded-r-xl border-l-[5px] p-2 text-left focus-visible:z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#285e45] ${facilityColors[Math.max(0, resourceNames.indexOf(request.venue)) % facilityColors.length]}`}>
              <span className="block break-words text-sm font-semibold leading-5">{request.name}</span>
              <span className="mt-2 block text-xs font-medium">{request.venue}</span>
              <span className="mt-2 block text-xs leading-5">{request.time}</span>
              <span className={`mt-2 inline-block rounded px-1.5 py-1 text-xs ${request.status === 'Confirmed' ? 'bg-[#cce5c1] text-[#285e45]' : request.status === 'Unavailable' ? 'bg-red-100 text-red-800' : request.status === 'Institutional priority' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-900'}`}>{request.status}</span>
            </button>)}
          </div>;
        })}
      </div>
    </div>
  </div>;
}
```

## CMP-008 — CalendarView

Source `src/App.tsx:170–292`. Status VERIFIED / data SIMULATED. Screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041.

Props/defaults (exact):
```tsx
{ requests, onCreate, facilityNames, allowMonthly = false, resourceLabel = 'Facilities', showCreate = true }: {
  requests: Request[]; onCreate: () => void; facilityNames?: string[]; allowMonthly?: boolean; resourceLabel?: string; showCreate?: boolean;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/calendarview.blade.php`. Example conversion: `<x-calendarview :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function CalendarView({ requests, onCreate, facilityNames, allowMonthly = false, resourceLabel = 'Facilities', showCreate = true }: {
  requests: Request[]; onCreate: () => void; facilityNames?: string[]; allowMonthly?: boolean; resourceLabel?: string; showCreate?: boolean;
}) {
  const calendarVenues = facilityNames || venues;
  const [view, setView] = useState<'Monthly' | 'Weekly' | 'Daily'>('Weekly');
  const [anchor, setAnchor] = useState(() => new Date());
  const [enabledVenues, setEnabledVenues] = useState(calendarVenues);
  const [activeRequest, setActiveRequest] = useState<Request | null>(null);
  const [todayNavigation, setTodayNavigation] = useState(0);
  const todayInMonth = useRef<HTMLButtonElement>(null);
  const dateKey = (date: Date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
  const fromKey = (key: string) => new Date(`${key}T12:00:00`);
  const addDays = (date: Date, count: number) => new Date(date.getFullYear(), date.getMonth(), date.getDate() + count, 12);
  const today = dateKey(new Date());
  const facilities = requests.filter(request => !request.equipment);
  const selected = facilities.filter(request => enabledVenues.includes(request.venue));
  const forDay = (day: Date) => selected.filter(request => request.date <= dateKey(day) && (request.endDate || request.date) >= dateKey(day));
  const monthStart = new Date(anchor.getFullYear(), anchor.getMonth(), 1, 12);
  const miniDays = Array.from({ length: 42 }, (_, index) => addDays(monthStart, index - ((monthStart.getDay() + 6) % 7)));
  const weekStart = addDays(anchor, -((anchor.getDay() + 6) % 7));
  const start = view === 'Monthly' ? addDays(monthStart, -((monthStart.getDay() + 6) % 7)) : view === 'Weekly' ? weekStart : anchor;
  const days = Array.from({ length: view === 'Monthly' ? 42 : view === 'Weekly' ? 7 : 1 }, (_, index) => addDays(start, index));
  const label = view === 'Monthly'
    ? anchor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
    : view === 'Weekly'
      ? `${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })} – ${addDays(weekStart, 6).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`
      : anchor.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
  function move(direction: number) {
    setAnchor(view === 'Monthly'
      ? new Date(anchor.getFullYear(), anchor.getMonth() + direction, 1, 12)
      : addDays(anchor, direction * (view === 'Weekly' ? 7 : 1)));
  }
  function goToToday() {
    const now = new Date();
    setAnchor(new Date(now.getFullYear(), now.getMonth(), now.getDate(), 12));
    setActiveRequest(null);
    setTodayNavigation(previous => previous + 1);
  }
  useEffect(() => {
    if (todayNavigation > 0 && view === 'Monthly') {
      todayInMonth.current?.scrollIntoView({ block: 'nearest', inline: 'center' });
    }
  }, [todayNavigation, view]);
  return <section className="min-w-0 rounded-[26px] bg-[#f3f6f4] p-4 shadow-sm md:p-6">
    <div className="flex flex-wrap items-start justify-between gap-4">
      <div><h2 className="text-xl font-semibold">Calendar</h2>
        <p className="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Explore facility requests by month, week or day. This calendar uses local preview data, not live campus availability. A request does not confirm a booking.</p></div>
      {showCreate && <button className={button} onClick={onCreate}>+ {resourceLabel === 'Facilities' ? 'Facility' : 'Equipment'} Request</button>}
    </div>
    <div className="mt-7 grid items-start gap-5 xl:grid-cols-[308px_minmax(0,1fr)]">
    <aside className="grid min-w-0 gap-4 md:grid-cols-2 xl:grid-cols-1">
      <section className="rounded-2xl bg-white p-0.5">
        <div className="flex items-center justify-between px-4 pt-3"><h3 className="text-sm font-semibold">{anchor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</h3>
          <div className="flex"><button aria-label="Previous mini-calendar month" className="min-h-11 min-w-11 text-xl text-[#457b58]" onClick={() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() - 1, 1, 12))}>‹</button><button aria-label="Next mini-calendar month" className="min-h-11 min-w-11 text-xl text-[#457b58]" onClick={() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() + 1, 1, 12))}>›</button></div>
        </div>
        <div className="grid grid-cols-7">{['M', 'T', 'W', 'T', 'F', 'S', 'S'].map((day, index) => <span key={index} className="py-2 text-center text-xs text-slate-600">{day}</span>)}
          {miniDays.map(day => <button key={dateKey(day)} onClick={() => { setAnchor(day); setActiveRequest(null); }} aria-label={day.toLocaleDateString('en-US', { dateStyle: 'full' })} aria-pressed={dateKey(day) === dateKey(anchor)} aria-current={dateKey(day) === today ? 'date' : undefined}
            className={`relative flex min-h-11 items-center justify-center rounded-xl text-sm focus-visible:ring-2 focus-visible:ring-[#59866c] ${dateKey(day) === dateKey(anchor) ? 'bg-[#285e45] font-semibold text-white' : day.getMonth() === anchor.getMonth() ? 'text-[#355343] hover:bg-[#edf4e7]' : 'bg-[#f7f9f6] text-slate-600'}`}>{day.getDate()}{forDay(day).length > 0 && <span className={`absolute bottom-1 h-1 w-1 rounded-full ${dateKey(day) === dateKey(anchor) ? 'bg-white' : 'bg-[#457b58]'}`} />}</button>)}
        </div>
      </section>
      <section className="rounded-2xl bg-white p-5"><h3 className="mb-3 text-base font-semibold">{resourceLabel}</h3>
        {calendarVenues.map((item, index) => <label key={item} className="flex min-h-11 cursor-pointer items-center justify-between gap-3 text-sm"><span className="flex items-center gap-3"><input type="checkbox" checked={enabledVenues.includes(item)} onChange={event => setEnabledVenues(previous => event.target.checked ? [...previous, item] : previous.filter(venue => venue !== item))} className="h-4 w-4 accent-[#285e45]" /><span className={`h-3 w-3 rounded-sm border-l-4 ${facilityColors[index % facilityColors.length]}`} />{item}</span><span className="text-xs text-slate-600">{facilities.filter(request => request.venue === item).length} requests</span></label>)}
        <p className="mt-3 border-t border-[#edf0ed] pt-3 text-xs leading-5 text-slate-600">Colors identify facilities. Toggle facilities to show or hide their schedules.</p>
      </section>
      <section className="rounded-2xl bg-white p-5 md:col-span-2 xl:col-span-1"><h3 className="text-base font-semibold">Plan your activity</h3><p className="mt-2 text-sm leading-6 text-slate-600">Select a date or use Today to return to the current schedule.</p>
        {selected.length > 0 && <button onClick={() => setAnchor(fromKey(selected.reduce((first, request) => request.date < first ? request.date : first, selected[0].date)))} className="flex min-h-11 w-full items-center justify-between text-left text-sm">Go to first request <Icon name="arrow" /></button>}
      </section>
    </aside>
    <div className="min-w-0">
    <div role="tablist" aria-label="Calendar view" className="mb-4 flex flex-wrap gap-2">
      {((allowMonthly ? ['Monthly', 'Weekly', 'Daily'] : ['Weekly', 'Daily']) as ('Monthly' | 'Weekly' | 'Daily')[]).map((item, index, items) => <button
        key={item} id={`calendar-tab-${item}`} role="tab" type="button"
        aria-selected={view === item} aria-controls="calendar-panel" tabIndex={view === item ? 0 : -1}
        onClick={() => setView(item)}
        onKeyDown={event => {
          if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            event.preventDefault();
            const next = event.key === 'Home' ? items[0] : event.key === 'End' ? items[items.length - 1] : items[(index + (event.key === 'ArrowRight' ? 1 : items.length - 1)) % items.length];
            setView(next); document.getElementById(`calendar-tab-${next}`)?.focus();
          }
        }}
        className={`min-h-11 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${view === item ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>{item}</button>)}
    </div>
    <div className="mb-5 flex flex-wrap items-end justify-between gap-4">
      <div className="flex flex-wrap items-center gap-2">
        <button onClick={() => move(-1)} aria-label={`Previous ${view === 'Monthly' ? 'month' : view === 'Weekly' ? 'week' : 'day'}`} className="flex min-h-11 w-[30px] shrink-0 items-center justify-center rounded-lg border border-[#a6b8ac] bg-white px-0 text-xl outline-none focus:ring-2 focus:ring-[#59866c]">‹</button>
        <button type="button" onClick={goToToday} aria-label={`Go to today in ${view.toLowerCase()} view`} title="Return to the current date" className="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-[#e6efdf] px-5 text-sm font-semibold text-[#285e45] shadow-sm transition-colors hover:border-[#285e45] hover:bg-[#d7e7ce] active:bg-[#c9ddbe] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2"><Icon name="calendar" className="h-4 w-4" />Today</button>
        <button onClick={() => move(1)} aria-label={`Next ${view === 'Monthly' ? 'month' : view === 'Weekly' ? 'week' : 'day'}`} className="flex min-h-11 w-[30px] shrink-0 items-center justify-center rounded-lg border border-[#a6b8ac] bg-white px-0 text-xl outline-none focus:ring-2 focus:ring-[#59866c]">›</button>
        <h3 aria-live="polite" className="ml-2 text-base font-semibold">{label}</h3>
      </div>
    </div>
    <div role="tabpanel" id="calendar-panel" aria-labelledby={`calendar-tab-${view}`}>
      {view === 'Monthly' ? <div className="overflow-x-auto rounded-2xl border border-[#e0e7dc]" tabIndex={0} aria-label="Monthly calendar, scroll horizontally on small screens">
        <div className="min-w-[770px]">
          <div className="grid grid-cols-7 border-b border-[#d5e0d0] bg-[#edf3e7]">{['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map(day => <p key={day} className="px-3 py-3 text-center text-sm font-semibold">{day}</p>)}</div>
          <div className="grid grid-cols-7">{days.map(day => {
            const events = forDay(day);
            const isToday = dateKey(day) === today;
            return <div key={dateKey(day)} className={`min-h-36 min-w-0 border-b border-r border-[#e0e7dc] p-2 ${day.getMonth() !== anchor.getMonth() ? 'bg-[#f3f5ef]' : 'bg-white'}`}>
              <button ref={isToday ? todayInMonth : undefined} onClick={() => { setAnchor(day); setView('Daily'); }}
                aria-label={`${day.toLocaleDateString('en-US', { dateStyle: 'full' })}, ${events.length} requests. Open daily view`}
                aria-current={isToday ? 'date' : undefined}
                className={`mb-2 min-h-11 min-w-11 rounded-full text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c] ${isToday ? 'bg-[#285e45] text-white' : 'text-[#355343] hover:bg-[#eaf1e3]'}`}>{day.getDate()}</button>
              <div className="space-y-1">{events.slice(0, 2).map((request, index) => <p key={index} className={`truncate rounded-md border-l-4 px-2 py-1.5 text-xs font-medium ${facilityColors[Math.max(0, venues.indexOf(request.venue)) % facilityColors.length]}`} title={`${request.name} · ${request.venue} · ${request.time}`}>{request.venue} · {request.name}</p>)}{events.length > 2 && <p className="px-2 text-xs text-slate-600">+{events.length - 2} more · open day</p>}</div>
            </div>;
          })}</div>
        </div>
      </div> : <ScheduleTimeline days={days} requests={selected} onSelect={setActiveRequest} todayNavigation={todayNavigation} resourceNames={calendarVenues} />}
    </div>
    <div className="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
      <p><span className="mr-2 inline-block h-3 w-3 rounded-sm bg-[#b6cfa9]" />Facility requests · Multi-day requests appear on every included day.</p>
      <p role="status">{days.reduce((count, day) => count + forDay(day).length, 0) === 0 ? 'No requests in this view.' : 'Select a request block for details.'}</p>
    </div>
    {activeRequest && <section aria-label="Selected calendar request" className="mt-5 rounded-2xl border border-[#d5e0d0] bg-white p-5">
      <div className="flex items-start justify-between gap-3"><h3 className="text-lg font-semibold">{activeRequest.name}</h3><button onClick={() => setActiveRequest(null)} aria-label="Close request details" className="min-h-11 min-w-11 rounded-lg text-xl focus-visible:ring-2 focus-visible:ring-[#59866c]">×</button></div>
      <p className="text-sm text-slate-600">{activeRequest.venue} · {activeRequest.status}</p>
      <div className="mt-3 text-sm"><RequestSchedule request={activeRequest} /></div>
      <p className="mt-3 text-sm leading-6 text-slate-600">{activeRequest.purpose || 'No activity description recorded.'}</p>
    </section>}
    </div>
    </div>
  </section>;
}
```

## CMP-009 — PersonalRequestTabs

Source `src/App.tsx:293–316`. Status VERIFIED / legacy unmounted. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ requests, selected, onChange }: {
  requests: Request[];
  selected: 'Facility' | 'Equipment';
  onChange: (type: 'Facility' | 'Equipment') => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/personalrequesttabs.blade.php`. Example conversion: `<x-personalrequesttabs :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function PersonalRequestTabs({ requests, selected, onChange }: {
  requests: Request[];
  selected: 'Facility' | 'Equipment';
  onChange: (type: 'Facility' | 'Equipment') => void;
}) {
  return <div role="tablist" aria-label="Personal request type" className="mb-5 flex flex-wrap gap-2 border-b border-[#d5e0d0] pb-3">
    {(['Facility', 'Equipment'] as const).map(type => <button
      key={type} type="button" role="tab" id={`personal-tab-${type}`}
      aria-selected={selected === type} aria-controls="personal-request-panel"
      tabIndex={selected === type ? 0 : -1} onClick={() => onChange(type)}
      onKeyDown={event => {
        if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
          event.preventDefault();
          const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
          onChange(next);
          document.getElementById(`personal-tab-${next}`)?.focus();
        }
      }}
      className={`flex min-h-11 items-center gap-2 rounded-xl px-4 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${selected === type ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>
      <Icon name={type === 'Facility' ? 'building' : 'file'} />{type} requests
      <span className="rounded-full bg-white px-2 py-0.5 text-xs text-[#285e45]">{requests.filter(request => Boolean(request.equipment) === (type === 'Equipment')).length}</span>
    </button>)}
  </div>;
}
```

## CMP-010 — RequestSummaryList

Source `src/App.tsx:317–476`. Status VERIFIED / legacy unmounted. Screens SCR-089.

Props/defaults (exact):
```tsx
{ requests }: { requests: Request[] }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requestsummarylist.blade.php`. Example conversion: `<x-requestsummarylist :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function RequestSummaryList({ requests }: { requests: Request[] }) {
  const emptyFilters = { search: '', from: '', to: '', after: '', before: '', status: '' };
  const [filters, setFilters] = useState(emptyFilters);
  const [requestType, setRequestType] = useState<'Facility' | 'Equipment'>('Facility');
  const [exportNotice, setExportNotice] = useState('');
  const typeRequests = requests.filter(request => Boolean(request.equipment) === (requestType === 'Equipment'));
  function selectTab(type: 'Facility' | 'Equipment') {
    setRequestType(type);
    setFilters(previous => ({ ...previous, status: '' }));
  }
  const setFilter = (key: keyof typeof filters, value: string) =>
    setFilters(previous => ({ ...previous, [key]: value }));
  const columns = ['Activity', 'Request Type', 'Venue', 'Start Date', 'End Date', 'Time', 'Status', 'Contact', 'Participants', 'Purpose', 'Equipment'];
  const rowValues = (request: Request): string[] => [
    request.name.split(' · Equipment:')[0], request.equipment ? 'Equipment' : 'Facility',
    request.venue, request.date, request.endDate || request.date, request.time, request.status,
    request.contact || '', request.participants ? String(request.participants) : '',
    request.purpose || '', (request.equipment || []).map(item => `${item.name} x ${item.quantity}`).join('; '),
  ];
  function normalizedStartTime(time: string) {
    const match = time.split(' – ')[0].trim().match(/^(\d{1,2}):(\d{2})(?:\s*(AM|PM))?$/i);
    if (!match) return '';
    const hour = match[3] ? Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0) : Number(match[1]);
    return `${String(hour).padStart(2, '0')}:${match[2]}`;
  }
  const invalidDates = Boolean(filters.from && filters.to && filters.to < filters.from);
  const invalidTimes = Boolean(filters.after && filters.before && filters.before < filters.after);
  const visible = typeRequests.filter(request => {
    const time = normalizedStartTime(request.time);
    return !invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
      && (!filters.status || request.status === filters.status)
      && (!filters.from || (request.endDate || request.date) >= filters.from)
      && (!filters.to || request.date <= filters.to)
      && (!filters.after || Boolean(time && time >= filters.after))
      && (!filters.before || Boolean(time && time <= filters.before));
  });
  const statuses = Array.from(new Set(typeRequests.map(request => request.status)));
  const activeFilters = Object.values(filters).some(Boolean);
  function exportReport() {
    const csv = [columns, ...visible.map(rowValues)]
      .map(row => row.map(value => `"${value.replace(/"/g, '""')}"`).join(',')).join('\r\n');
    const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' }));
    const anchor = document.createElement('a');
    anchor.href = url; anchor.download = `space-pass-${requestType.toLowerCase()}-requests.csv`; anchor.click();
    URL.revokeObjectURL(url);
  }
  function exportPdf() {
    const preview = window.open('', '_blank');
    if (!preview) {
      setExportNotice('Your browser blocked the PDF preview. Allow pop-ups for this app and try again.');
      return;
    }
    preview.opener = null;
    const escapeHtml = (value: string) => value.replace(/&/g, '&amp;')
      .replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    const filterLabels = [
      filters.search && `Search: ${filters.search}`,
      filters.status && `Status: ${filters.status}`,
      filters.from && `Date from: ${filters.from}`,
      filters.to && `Date to: ${filters.to}`,
      filters.after && `Start time from: ${filters.after}`,
      filters.before && `Start time to: ${filters.before}`,
    ].filter(Boolean).join(' · ') || 'All requests in this tab';
    const title = `Space Pass — ${requestType} Request Report`;
    preview.document.write(`<!doctype html><html lang="en"><head><meta charset="utf-8">
      <title>${escapeHtml(title)}</title><style>
      @page { size: A3 landscape; margin: 12mm; }
      body { font-family: Arial, sans-serif; color: #254633; margin: 24px; font-size: 14px; }
      h1 { font-size: 24px; margin-bottom: 8px; }
      p { line-height: 1.6; }
      table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 14px; }
      th, td { padding: 8px; border: 1px solid #b9cbb7; text-align: left; vertical-align: top; overflow-wrap: anywhere; white-space: pre-wrap; }
      th { background: #eaf1e3; }
      thead { display: table-header-group; }
      tr { break-inside: avoid; }
      button { min-height: 44px; padding: 8px 20px; background: #285e45; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; }
      @media print { body { margin: 0; } .print-controls { display: none; } }
      </style></head><body>
      <div class="print-controls"><p>Choose “Save as PDF” in the print dialog. Landscape A3 is recommended for all columns.</p><button type="button" id="save-pdf">Print / Save as PDF</button></div>
      <h1>${escapeHtml(title)}</h1>
      <p>Generated ${escapeHtml(new Date().toLocaleString())} · ${visible.length} of ${typeRequests.length} ${requestType.toLowerCase()} requests<br>${escapeHtml(filterLabels)}</p>
      <table><thead><tr>${columns.map(column => `<th scope="col">${escapeHtml(column)}</th>`).join('')}</tr></thead>
      <tbody>${visible.map(request => `<tr>${rowValues(request).map(value => `<td>${escapeHtml(value || 'Not recorded')}</td>`).join('')}</tr>`).join('')}</tbody></table>
      <p>Local-device preview data only. This report is not an official campus approval or submission.</p>
      </body></html>`);
    preview.document.close();
    const print = () => { if (!preview.closed) { preview.focus(); preview.print(); } };
    preview.document.getElementById('save-pdf')?.addEventListener('click', print);
    preview.setTimeout(print, 300);
    setExportNotice('Print-ready report opened. Choose “Save as PDF” in the print dialog; only the selected tab and matching rows are included.');
  }
  return <section className="min-w-0 rounded-[26px] bg-white p-5 md:p-7" aria-labelledby="summary-details-heading">
    <div className="flex flex-wrap items-start justify-between gap-4">
      <div><h2 id="summary-details-heading" className="text-xl font-semibold">My request summary</h2>
        <p className="mt-2 text-sm text-slate-600">Facility and equipment requests saved on this device.</p></div>
      <div className="flex flex-wrap gap-2">
        <button onClick={exportReport} disabled={!visible.length} className={`${button} disabled:cursor-not-allowed disabled:bg-[#64776b]`}>Export {activeFilters ? 'filtered ' : ''}CSV <Icon name="arrow" /></button>
        <button onClick={exportPdf} disabled={!visible.length} aria-label="Export PDF using the browser print dialog" className={`${button} disabled:cursor-not-allowed disabled:bg-[#64776b]`}>Export PDF <Icon name="file" /></button>
      </div>
    </div>
    {exportNotice && <p role="status" className="mt-4 rounded-xl bg-[#edf3e7] p-4 text-sm leading-6">{exportNotice}</p>}
    <div role="tablist" aria-label="Report request type" className="mt-6 flex flex-wrap gap-2 border-b border-[#d5e0d0] pb-3">
      {(['Facility', 'Equipment'] as const).map(type => <button
        key={type} id={`report-tab-${type}`} type="button" role="tab"
        aria-selected={requestType === type} aria-controls={`report-panel-${type}`}
        tabIndex={requestType === type ? 0 : -1}
        onClick={() => selectTab(type)}
        onKeyDown={event => {
          if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            event.preventDefault();
            const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
            selectTab(next);
            document.getElementById(`report-tab-${next}`)?.focus();
          }
        }}
        className={`flex min-h-11 items-center gap-3 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${requestType === type ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>
        <Icon name={type === 'Facility' ? 'building' : 'file'} />{type}
        <span className={`rounded-full px-2 py-0.5 text-xs ${requestType === type ? 'bg-white text-[#285e45]' : 'bg-[#dce9d8] text-[#355343]'}`}>
          {requests.filter(request => Boolean(request.equipment) === (type === 'Equipment')).length}
        </span>
      </button>)}
    </div>
    <div role="tabpanel" id={`report-panel-${requestType}`} aria-labelledby={`report-tab-${requestType}`}>
    <div className="my-6 grid gap-4 md:grid-cols-3">
      {['All requests', 'For Review', 'Submitted'].map(status => <div key={status} className="rounded-xl bg-[#eef3e8] p-5">
        <p className="text-sm">{status === 'All requests' ? 'Matching requests' : status}</p>
        <p className="mt-2 text-3xl font-semibold">{status === 'All requests' ? visible.length : visible.filter(request => request.status === status).length}</p>
      </div>)}
    </div>
    <div className="rounded-2xl border border-[#d5e0d0] bg-[#f8faf5] p-4 md:p-5">
      <div className="mb-4 flex items-center justify-between gap-3"><h3 className="text-base font-semibold">Filter requests</h3>
        <button type="button" onClick={() => setFilters(emptyFilters)} className="min-h-11 rounded-lg px-3 text-sm font-semibold underline underline-offset-4 focus-visible:ring-2 focus-visible:ring-[#59866c]">Clear filters</button></div>
      <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <Field label="Search requests"><input type="search" value={filters.search} onChange={e => setFilter('search', e.target.value)} placeholder="Activity, venue, contact, equipment…" className={input} /></Field>
        <Field label="Status"><select value={filters.status} onChange={e => setFilter('status', e.target.value)} className={input}><option value="">All statuses</option>{statuses.map(status => <option key={status}>{status}</option>)}</select></Field>
        <Field label="Date from"><input type="date" value={filters.from} onChange={e => setFilter('from', e.target.value)} className={input} /></Field>
        <Field label="Date to"><input type="date" min={filters.from || undefined} value={filters.to} onChange={e => setFilter('to', e.target.value)} className={input} /></Field>
        <Field label="Start time from"><input type="time" value={filters.after} onChange={e => setFilter('after', e.target.value)} className={input} /></Field>
        <Field label="Start time to"><input type="time" min={filters.after || undefined} value={filters.before} onChange={e => setFilter('before', e.target.value)} className={input} /></Field>
      </div>
      <p className="mt-4 text-sm leading-6 text-slate-600">Dates match any request overlapping the selected range. Time filters match the activity start or equipment pickup time, inclusive.</p>
      {(invalidDates || invalidTimes) && <p role="alert" className="mt-3 text-sm font-medium text-red-800">{invalidDates ? 'Date to must be on or after Date from.' : 'Start time to must be on or after Start time from.'}</p>}
    </div>
    <p role="status" className="mb-4 mt-6 text-sm text-slate-600">Showing <b className="text-[#254633]">{visible.length}</b> of {typeRequests.length} {requestType.toLowerCase()} requests · CSV exports these same rows and columns.</p>
    <div className="max-w-full overflow-x-auto rounded-xl border border-[#d5e0d0]" tabIndex={0} aria-label="Request summary table, scroll horizontally to see all columns">
      <table className="w-full min-w-[1550px] text-left text-sm">
        <caption className="sr-only">{requestType} request details matching the selected filters</caption>
        <thead className="bg-[#eaf1e3] text-[#355343]"><tr>{columns.map(column => <th scope="col" key={column} className="whitespace-nowrap px-4 py-4 font-semibold">{column}</th>)}</tr></thead>
        <tbody>{visible.map((request, index) => <tr key={index} className="border-t border-[#dce5d7] align-top even:bg-[#f8faf5]">
          {rowValues(request).map((value, column) => <td key={column} className={`px-4 py-4 leading-6 ${column === 0 ? 'min-w-52 font-semibold' : 'text-slate-600'} ${column === 9 || column === 10 ? 'min-w-56 max-w-80 whitespace-pre-wrap break-words' : ''}`}>
            {column === 6 ? <span className="inline-block whitespace-nowrap rounded-full bg-[#dce9d8] px-3 py-1 text-xs font-semibold text-[#285e45]">{value}</span> : value || 'Not recorded'}
          </td>)}
        </tr>)}</tbody>
      </table>
      {!visible.length && <div className="p-8 text-sm text-slate-600"><p className="font-semibold text-[#254633]">{typeRequests.length ? 'No requests match your filters.' : `No ${requestType.toLowerCase()} requests saved yet.`}</p><p className="mt-2">{typeRequests.length ? 'Try a wider range, a different search, or clear filters.' : `Create a ${requestType.toLowerCase()} request to see it here.`}</p></div>}
    </div>
    </div>
  </section>;
}
```

## CMP-011 — RequestDetails

Source `src/App.tsx:477–550`. Status VERIFIED / legacy unmounted. Screens SCR-088, SCR-092.

Props/defaults (exact):
```tsx
{ request, editing, onEdit, onClose, onSave }: {
  request: Request; editing: boolean; onEdit: () => void;
  onClose: () => void; onSave: (request: Request) => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requestdetails.blade.php`. Example conversion: `<x-requestdetails :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function RequestDetails({ request, editing, onEdit, onClose, onSave }: {
  request: Request; editing: boolean; onEdit: () => void;
  onClose: () => void; onSave: (request: Request) => void;
}) {
  const [draft, setDraft] = useState<Request>(() => ({
    ...request, endDate: request.endDate || request.date,
    equipment: request.equipment?.map(item => ({ ...item })),
  }));
  const [error, setError] = useState('');
  const heading = useRef<HTMLHeadingElement>(null);
  useEffect(() => { heading.current?.focus(); }, [editing]);
  const update = (patch: Partial<Request>) => setDraft(previous => ({ ...previous, ...patch }));
  const equipment = Boolean(request.equipment);
  const activityName = draft.name.split(' · Equipment:')[0];
  function timeValue(value: string) {
    const match = value.trim().match(/^(\d{1,2}):(\d{2})(?:\s*(AM|PM))?$/i);
    if (!match) return '';
    let hours = Number(match[1]);
    if (match[3]) hours = hours % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0);
    return `${String(hours).padStart(2, '0')}:${match[2]}`;
  }
  const [start, end] = draft.time.split(' – ').map(timeValue);
  function save(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    if (`${draft.endDate}T${end}` <= `${draft.date}T${start}`) {
      setError('End date and time must be later than the start date and time.'); return;
    }
    if (equipment && !draft.equipment?.some(item => item.quantity > 0)) {
      setError('Choose at least one piece of equipment.'); return;
    }
    const items = draft.equipment?.filter(item => item.quantity > 0);
    onSave({ ...draft, equipment: items, name: equipment
      ? `${activityName} · Equipment: ${items!.map(item => `${item.name} × ${item.quantity}`).join(', ')}`
      : draft.name });
  }
  return <section aria-labelledby="request-details-heading" className="mt-6 rounded-[26px] border border-[#bdceba] bg-white p-6 shadow-sm md:p-7">
    <div className="mb-6 flex flex-wrap items-start justify-between gap-4">
      <div><p className="mb-2 text-xs font-semibold uppercase tracking-wider text-[#457b58]">{equipment ? 'Equipment request' : 'Facility request'}</p>
        <h2 id="request-details-heading" ref={heading} tabIndex={-1} className="text-xl font-semibold outline-none focus-visible:ring-2 focus-visible:ring-[#59866c]">{editing ? 'Edit request' : 'Request details'}</h2>
        <p className="mt-2 text-sm text-slate-600">Changes apply only on this device. Request status: {request.status}.</p>
      </div>
      <button type="button" onClick={onClose} className={`${input} w-auto px-4 focus-visible:ring-2`}>{editing ? 'Cancel' : 'Close'}</button>
    </div>
    {!editing ? <>
      <dl className="grid gap-6 text-sm md:grid-cols-2">
        {[
          ['Activity', request.name.split(' · Equipment:')[0]],
          [equipment ? 'Usage location' : 'Venue', request.venue],
          ['Schedule', <RequestSchedule request={request} />],
          ['Person-in-charge / contact', request.contact || 'Not recorded'],
          ...(!equipment ? [['Participants', request.participants || 'Not recorded']] : []),
          ['Purpose / description', request.purpose || 'Not recorded'],
        ].map(([label, value]) => <div key={String(label)} className="min-w-0"><dt className="mb-2 font-semibold">{label}</dt><dd className="break-words leading-6 text-slate-600">{value}</dd></div>)}
      </dl>
      {request.equipment && <div className="mt-6 rounded-xl bg-[#edf3e7] p-4"><h3 className="mb-3 text-sm font-semibold">Requested equipment</h3>{request.equipment.map(item => <p key={item.name} className="flex justify-between gap-4 py-2 text-sm"><span>{item.name}</span><b>× {item.quantity}</b></p>)}</div>}
      <button onClick={onEdit} className={`${button} mt-6`}>Edit request</button>
    </> : <form onSubmit={save} className="grid gap-5 md:grid-cols-2">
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
    </form>}
  </section>;
}
```

## CMP-012 — EquipmentRequestForm

Source `src/App.tsx:551–624`. Status VERIFIED / legacy unmounted. Screens SCR-087.

Props/defaults (exact):
```tsx
{ onSave }: { onSave: (request: Request) => void }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/equipmentrequestform.blade.php`. Example conversion: `<x-equipmentrequestform :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
function EquipmentRequestForm({ onSave }: { onSave: (request: Request) => void }) {
  const [quantities, setQuantities] = useState<Record<string, number>>({});
  const [error, setError] = useState('');
  const selected = equipmentCatalog
    .filter(item => quantities[item.name] > 0)
    .map(item => ({ name: item.name, quantity: quantities[item.name] }));
  const units = selected.reduce((sum, item) => sum + item.quantity, 0);
  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    if (!selected.length) { setError('Choose at least one piece of equipment.'); return; }
    const data = new FormData(event.currentTarget);
    if (invalidPeriod(data)) {
      setError('Return date and time must be later than pickup date and time.'); return;
    }
    setError('');
    onSave({
      name: `${data.get('activity')} · Equipment: ${selected.map(item => `${item.name} × ${item.quantity}`).join(', ')}`,
      venue: String(data.get('location')),
      date: String(data.get('date')),
      endDate: String(data.get('endDate')),
      time: `${data.get('start')} – ${data.get('end')}`,
      status: 'Submitted',
      equipment: selected,
      contact: String(data.get('contact')),
      purpose: String(data.get('purpose')),
    });
  }
  return <form onSubmit={submit} className="grid items-start gap-6 xl:grid-cols-[1.2fr_1fr]">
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
  </form>;
}
```

## CMP-013 — App

Source `src/App.tsx:625–797`. Status VERIFIED / legacy unmounted. Screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091.

Props/defaults (exact):
```tsx

```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/app.blade.php`. Example conversion: `<x-app :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export default function App() {
  const [screen, setScreen] = useState('Dashboard');
  const [menuOpen, setMenuOpen] = useState(false);
  const [requests, setRequests] = useState<Request[]>(() => {
    try { return JSON.parse(localStorage.getItem('space-pass-requests') || 'null') || initialRequests; } catch { return initialRequests; }
  });
  const [search, setSearch] = useState('');
  const [notice, setNotice] = useState('');
  const [status, setStatus] = useState('All requests');
  const [personalType, setPersonalType] = useState<'Facility' | 'Equipment'>('Facility');
  const [showPassword, setShowPassword] = useState(false);
  const [email, setEmail] = useState('');
  const [facilityError, setFacilityError] = useState('');
  const [selectedRequest, setSelectedRequest] = useState<{ index: number; editing: boolean } | null>(null);
  const requestTrigger = useRef<HTMLButtonElement | null>(null);
  function openRequest(request: Request, editing: boolean, trigger: HTMLButtonElement) {
    requestTrigger.current = trigger;
    setSelectedRequest({ index: requests.indexOf(request), editing });
  }
  function closeRequest() {
    setSelectedRequest(null);
    requestTrigger.current?.focus();
  }
  function updateRequest(request: Request) {
    if (!selectedRequest) return;
    const next = requests.map((item, index) => index === selectedRequest.index ? request : item);
    setRequests(next);
    let stored = true;
    try { localStorage.setItem('space-pass-requests', JSON.stringify(next)); } catch { stored = false; }
    setSelectedRequest({ ...selectedRequest, editing: false });
    setNotice(stored ? 'Request updated on this device. No changes were sent to campus.' : 'Request updated for this session only. Device storage is unavailable.');
  }
  const isAuth = screen === 'Login' || screen === 'Create Account';
  const filtered = requests.filter(r =>
    (screen !== 'Personal requests' || Boolean(r.equipment) === (personalType === 'Equipment'))
    && `${r.name} ${r.venue}`.toLowerCase().includes(search.toLowerCase())
    && (status === 'All requests' || r.status === status));
  function changePersonalTab(type: 'Facility' | 'Equipment') {
    setPersonalType(type);
    setSelectedRequest(null);
  }
  const navigate = (value: string) => { setScreen(value); setMenuOpen(false); setNotice(''); setStatus('All requests'); setSearch(''); setSelectedRequest(null); };
  function saveEquipmentRequest(request: Request) {
    const next = [...requests, request];
    setRequests(next);
    let stored = true;
    try { localStorage.setItem('space-pass-requests', JSON.stringify(next)); } catch { stored = false; }
    navigate('Personal requests');
    setPersonalType('Equipment');
    setNotice(stored
      ? 'Equipment request saved on this device. Confirm availability and pickup arrangements with the managing office; nothing has been sent to campus.'
      : 'Equipment request added for this session only. Device storage is unavailable; nothing has been sent to campus.');
  }
  function submitRequest(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const data = new FormData(event.currentTarget);
    if (invalidPeriod(data)) {
      setFacilityError('Activity end date and time must be later than the start date and time.'); return;
    }
    setFacilityError('');
    const next = [...requests, { name: String(data.get('activity')), venue: String(data.get('venue')), date: String(data.get('date')), endDate: String(data.get('endDate')), contact: String(data.get('contact')), participants: Number(data.get('participants')), purpose: String(data.get('purpose')), time: `${data.get('start')} – ${data.get('end')}`, status: 'Submitted' }];
    setRequests(next);
    try { localStorage.setItem('space-pass-requests', JSON.stringify(next)); } catch { /* Preview still works without storage. */ }
    navigate('Personal requests'); setPersonalType('Facility'); setNotice('Request saved on this device. This is a local preview, not a campus submission.');
  }
  if (isAuth) return <main className="flex min-h-dvh items-center justify-center overflow-x-hidden bg-[#dce4d6] p-5 font-sans text-[#254633] md:p-12">
    <div className="relative grid min-h-[690px] w-full max-w-5xl overflow-hidden rounded-[28px] bg-[#75957e] shadow-xl md:grid-cols-[43%_57%]">
      <div className="relative hidden min-h-full flex-col items-center p-12 md:flex">
        <Campus className="absolute inset-0 h-full w-full" /><div className="absolute inset-0 bg-[#285e45]/65" />
        <div className="relative mt-3"><Logo light /></div>
        <div className="relative mt-auto text-center text-white"><h2 className="text-3xl font-bold">A space for every possibility.</h2><p className="mt-4 text-sm leading-6 text-white">Your campus. Your activities.<br />All in one place.</p></div>
      </div>
      <section className="relative flex flex-col justify-center rounded-[28px] bg-white px-7 py-12 shadow-[-3px_3px_0_#c0c8bc] md:px-14">
        <div className="mb-8 md:hidden"><Logo /></div><h1 className="text-3xl font-bold text-[#285e45]">{screen === 'Login' ? 'Welcome back!' : 'Create Account'}</h1>
        <p className="mt-2 text-sm text-slate-600">{screen === 'Login' ? 'Log in to manage your campus reservations.' : 'Enter your details to get started.'}</p>
        <form className="mt-8 space-y-4" onSubmit={e => { e.preventDefault(); navigate('Dashboard'); setNotice('Welcome! You are exploring a local preview. No account was created or authenticated.'); }}>
          {screen === 'Create Account' && <div className="grid grid-cols-2 gap-3"><Field label="First name"><input required autoComplete="given-name" className={input} /></Field><Field label="Last name"><input required autoComplete="family-name" className={input} /></Field></div>}
          <Field label={screen === 'Login' ? 'School Email' : 'Email'}><input required type="email" autoComplete="email" placeholder="name@school.edu" value={email} onChange={e => setEmail(e.target.value)} className={input} /></Field>
          <Field label="Password"><div className="relative"><input required minLength={8} name="password" type={showPassword ? 'text' : 'password'} autoComplete={screen === 'Login' ? 'current-password' : 'new-password'} placeholder="Enter your password" className={`${input} pr-16`} /><button type="button" aria-pressed={showPassword} onClick={() => setShowPassword(!showPassword)} className="absolute right-2 top-0 min-h-11 px-2 text-xs">{showPassword ? 'Hide' : 'Show'}</button></div></Field>
          {screen === 'Create Account' ? <><p className="text-xs text-slate-600">Use at least 8 characters.</p><Field label="Confirm Password"><input required minLength={8} type="password" autoComplete="new-password" placeholder="Confirm your password" className={input} onInput={e => { const target = e.currentTarget; const password = target.form?.elements.namedItem('password') as HTMLInputElement; target.setCustomValidity(password.value === target.value ? '' : 'Passwords must match.'); }} /></Field></> : <div className="flex items-center justify-between gap-3 text-xs"><label className="flex min-h-11 items-center gap-2"><input type="checkbox" />Remember Me</label><button type="button" className="min-h-11" onClick={() => setNotice('Password recovery is not connected in this preview. Please contact your campus administrator.')}>Forgot Password?</button></div>}
          <button className={`${button} w-full`}>{screen === 'Login' ? 'LOGIN' : 'Create Account'}</button>
        </form>
        <p className="mt-3 text-center text-sm text-slate-600">{screen === 'Login' ? 'New to Space Pass?' : 'Already have an account?'} <button className="min-h-11 font-semibold text-[#285e45]" onClick={() => navigate(screen === 'Login' ? 'Create Account' : 'Login')}>{screen === 'Login' ? 'Create Account.' : 'Login.'}</button></p>
        <div className="my-5 flex items-center gap-3 text-xs text-slate-600"><span className="h-px flex-1 bg-slate-200" />Or<span className="h-px flex-1 bg-slate-200" /></div>
        <button className={`${input} font-semibold text-[#285e45]`} onClick={() => setNotice('Google sign-in is not connected in this preview. Use the form to explore the dashboard.')}><span className="mr-2 font-bold text-blue-600">G</span>Continue with Google</button>
        {notice && <p role="status" className="mt-4 rounded-lg bg-[#edf3e9] p-3 text-sm">{notice}</p>}
        <p className="mt-10 flex items-center justify-center gap-1 text-xs text-slate-600"><Icon name="shield" className="h-3 w-3" /> Secured by DWCC · UI preview</p>
      </section>
    </div>
  </main>;
  return <div className="min-h-dvh overflow-x-hidden bg-[#f7f9f3] font-sans text-[#254633]">
    <aside className={`${menuOpen ? 'flex' : 'hidden'} fixed inset-y-0 left-0 z-30 w-60 flex-col border-r border-[#d3dece] bg-[#dce6d7] px-5 py-6 lg:flex`}>
      <Logo />
      <p className="mb-3 mt-7 text-xs font-semibold">My Workspace</p>
      <nav className="space-y-1">{[['Dashboard', 'grid'], ['Calendar', 'calendar'], ['Facility Request', 'check'], ['Equipment Request', 'file'], ['Personal requests', 'file']].map(([label, icon]) => <button key={label} onClick={() => navigate(label)} className={`flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm focus-visible:ring-2 focus-visible:ring-[#59866c] ${screen === label ? 'bg-[#285e45] font-semibold text-white' : 'hover:bg-white/60'}`}><Icon name={icon} />{label}</button>)}</nav>
      <p className="mb-3 mt-7 text-xs font-semibold">Administration</p>
      {['Resources', 'Reports'].map((label, i) => <button key={label} onClick={() => navigate(label)} className={`flex min-h-11 items-center gap-3 rounded-lg px-3 text-left text-sm ${screen === label ? 'bg-[#285e45] text-white' : 'hover:bg-white/60'}`}><Icon name={i ? 'grid' : 'building'} />{label}</button>)}
      <div className="mt-auto pt-12"><div className="rounded-2xl border border-[#b9cdbf] bg-[#cad8cb] p-4"><Icon name="bell" /><h3 className="mt-3 text-sm font-semibold">Need a hand?</h3><p className="mt-2 text-xs leading-5 text-[#466452]">ISSO for AVR & GYM<br />COMLAB for labs & R-STD</p><button onClick={() => navigate('Reservation Guide')} className="mt-2 min-h-11 text-left text-xs font-semibold underline underline-offset-4">View Submission Guide</button></div>
      <button onClick={() => navigate('Login')} className="mt-4 flex min-h-14 w-full items-center gap-2 rounded-lg bg-white p-3 text-left"><span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#849e91] text-xs text-white">FD</span><span className="flex-1 text-xs"><b className="block">Froydor Dolomay</b><span className="text-slate-600">Requester</span></span><Icon name="logout" /></button></div>
    </aside>
    <div className="lg:ml-60">
      <header className="flex min-h-20 items-center justify-between gap-4 border-b border-[#edf0e9] bg-white px-5 md:px-8">
        <div className="flex min-w-0 items-center gap-4"><button aria-label="Toggle navigation" onClick={() => setMenuOpen(!menuOpen)} className="flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-[#dbe2d8]"><Icon name="menu" /></button><p className="truncate text-sm"><span className="text-slate-600">Workspace &gt; </span>{screen}</p></div>
        <div className="flex items-center gap-3"><label className="hidden items-center gap-2 rounded-full bg-[#e5eae2] px-3 md:flex"><Icon name="search" className="h-4 w-4" /><input aria-label="Search requests" placeholder="Search" value={search} onChange={e => setSearch(e.target.value)} className="min-h-11 w-36 bg-transparent text-sm outline-none" /></label><button aria-label="Notifications" className="flex min-h-11 min-w-11 items-center justify-center" onClick={() => setNotice('You’re all caught up. New updates will appear here.')}><Icon name="bell" /></button><button onClick={() => navigate('Login')} className="min-h-11 rounded-full bg-[#e5eae2] px-4 text-sm">Student</button></div>
      </header>
      <main className="relative isolate min-h-[calc(100dvh-80px)] px-5 py-8 md:px-9">
        <div className="pointer-events-none absolute inset-x-0 bottom-0 top-72 -z-20"><Campus className="h-full w-full" /><div className="absolute inset-0 bg-gradient-to-b from-[#dae4de]/75 to-[#698b7d]/90" /></div>
        <div className="mx-auto max-w-6xl">
          <div className="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div><p className="mb-1 text-xs font-semibold text-[#457b58]">DWCC SPACE PASS</p><h1 className="text-3xl font-semibold tracking-tight">{screen === 'Dashboard' ? 'Good afternoon, Froydor!' : screen}</h1><p className="mt-1 text-sm text-slate-600">{screen === 'Dashboard' ? 'Here’s what’s happening with your spaces, equipment and requests.' : 'Your campus spaces, made simple.'}</p></div>
            {screen !== 'Calendar' && <div className="flex flex-wrap items-center gap-3">
              <button className={button} onClick={() => navigate(screen === 'Facility Request' ? 'Dashboard' : 'Facility Request')}>{screen === 'Facility Request' ? 'Back to Dashboard' : '+ Facility Request'}</button>
              {(screen === 'Dashboard' || screen === 'Facility Request') && <button onClick={() => navigate('Equipment Request')} className={button}>+ Equipment Request</button>}
            </div>}
          </div>
          {notice && <div role="status" className="mb-5 flex items-center justify-between gap-3 rounded-xl border border-[#b1c7b6] bg-[#edf4e9] p-4 text-sm">{notice}<button aria-label="Dismiss notification" onClick={() => setNotice('')} className="min-h-11 min-w-11 text-xl">×</button></div>}
          {screen === 'Equipment Request' && <EquipmentRequestForm onSave={saveEquipmentRequest} />}
          {screen === 'Dashboard' && <>
            <section className="flex flex-wrap items-center justify-between gap-6 rounded-[28px] bg-gradient-to-r from-[#93a99f] to-[#e0e7db] p-7 md:p-9">
              <div><span className="rounded-full bg-[#d7e5d9] px-3 py-2 text-sm font-semibold">Your next approved reservation</span><h2 className="mt-5 text-2xl font-semibold text-[#376c4e]">Student Leadership Forum</h2><p className="mt-2 text-sm text-[#355344]">AVR · Friday, 09 October · 1:00–4:00 PM · 80 participants</p><p className="mt-3 text-sm">Status: Pending</p></div>
              <button className="group ml-auto inline-flex min-h-12 shrink-0 items-center justify-center gap-3 self-center rounded-full border border-[#285e45] bg-[#285e45] py-3 pl-5 pr-3 text-sm font-semibold text-white shadow-sm transition-colors hover:border-[#1b4933] hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#285e45] focus-visible:ring-offset-4 focus-visible:ring-offset-[#dce5d9]" onClick={() => { navigate('Personal requests'); setSearch('Student Leadership'); }}>
                View Request
                <span className="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#285e45]"><Icon name="arrow" className="h-4 w-4 -rotate-45 transition-transform motion-safe:group-hover:translate-x-0.5 motion-safe:group-hover:-translate-y-0.5" /></span>
              </button>
              <div className="rounded-[25px] bg-white px-7 py-5 text-center"><p className="text-xs font-bold">NOVEMBER</p><p className="text-4xl font-semibold">27</p><p className="mt-1 text-xs text-slate-600">Friday</p></div>
              {(() => {
                const request = requests.find(item => item.name === 'Student Leadership Forum' && !item.equipment);
                const steps = ['Submitted', 'Under review', 'Decision recorded'];
                const stage = request?.status === 'For Review' ? 1
                  : request && ['Approved', 'Rejected', 'Declined'].includes(request.status) ? 2 : 0;
                const progress = stage / (steps.length - 1) * 100;
                return <div className="w-full min-w-0 border-t border-[#6b8d78]/40 pt-5">
                  <div className="mb-3 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <h3 className="font-semibold">Request progress</h3>
                    <p className="text-[#294d38]">{steps[stage]} · Step {stage + 1} of {steps.length}</p>
                  </div>
                  <div role="progressbar" aria-label="Student Leadership Forum request progress"
                    aria-valuemin={0} aria-valuemax={100} aria-valuenow={progress}
                    aria-valuetext={`${steps[stage]}, step ${stage + 1} of ${steps.length}`}
                    className="h-2.5 overflow-hidden rounded-full bg-white/70">
                    <div className="h-full rounded-full bg-[#285e45]" style={{ width: `${progress}%` }} />
                  </div>
                  <ol className="mt-3 grid grid-cols-3 gap-2 text-xs text-[#294d38]">
                    {steps.map((step, index) => <li key={step} aria-current={index === stage ? 'step' : undefined}
                      className={`flex items-center gap-1.5 ${index === 1 ? 'justify-center text-center' : index === 2 ? 'justify-end text-right' : ''} ${index <= stage ? 'font-semibold' : ''}`}>
                      <span className={`inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full ${index <= stage ? 'bg-[#285e45] text-white' : 'border border-[#5c7c66] bg-white/70 text-[#294d38]'}`}>{index < stage ? '✓' : index + 1}</span>
                      {step}
                    </li>)}
                  </ol>
                </div>;
              })()}
            </section>
            <div className="my-7 grid grid-cols-2 gap-4 xl:grid-cols-4">{[['Active requests', String(requests.length + 1), 'Across ISSO & COMLAB', 'calendar'], ['Approved', '01', 'Authority decisions recorded', 'check'], ['For review', String(requests.filter(r => r.status === 'For Review').length).padStart(2, '0'), 'Requirements received', 'file'], ['Awaiting submission', String(requests.filter(r => r.status === 'Submitted').length).padStart(2, '0'), 'Manual documents needed', 'file']].map(([label, value, detail, icon]) => <div key={label} className="rounded-sm border border-[#e2e9df] bg-white/95 p-5 shadow-sm"><p className="text-xs font-medium">{label}</p><div className="my-3 flex items-center justify-between"><p className="text-3xl font-semibold">{value}</p><span className="rounded-lg bg-[#edf3e9] p-2 text-[#285e45]"><Icon name={icon} /></span></div><p className="text-xs text-slate-600">{detail}</p></div>)}</div>
          </>}
          {(screen === 'Dashboard' || screen === 'Personal requests') && <section className="rounded-[26px] bg-white p-5 shadow-sm md:p-7"><div className="mb-4 flex flex-wrap items-center justify-between gap-3"><div><h2 className="text-xl font-semibold">My reservation requests</h2><p className="mt-1 text-sm text-slate-600">Track your requests from submission to recorded decision.</p></div>{screen === 'Dashboard' ? <button onClick={() => navigate('Personal requests')} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm">View All</button> : <select aria-label="Filter by status" value={status} onChange={e => setStatus(e.target.value)} className="min-h-11 rounded-lg border border-[#bdcbbf] px-3 text-sm">{['All requests', 'For Review', 'Submitted'].map(x => <option key={x}>{x}</option>)}</select>}</div>{screen === 'Personal requests' && <PersonalRequestTabs requests={requests} selected={personalType} onChange={changePersonalTab} />}<div className="overflow-x-auto" role={screen === 'Personal requests' ? 'tabpanel' : undefined} id={screen === 'Personal requests' ? 'personal-request-panel' : undefined} aria-labelledby={screen === 'Personal requests' ? `personal-tab-${personalType}` : undefined}><table className="w-full min-w-[620px] text-left text-sm"><thead className="bg-[#edf3e8] text-xs text-[#536956]"><tr>{['REQUEST / ACTIVITY', 'VENUE', 'SCHEDULE', 'STATUS', ...(screen === 'Personal requests' ? ['ACTIONS'] : [])].map(x => <th key={x} className="px-4 py-3 font-medium">{x}</th>)}</tr></thead><tbody>{filtered.map((r, i) => <tr key={`${r.name}-${i}`} className="border-b border-[#dce4db] last:border-0"><td className="px-4 py-4 font-medium">{r.name}<span className="mt-1 block text-xs font-normal text-slate-600">SP-{String(requests.indexOf(r) + 238).padStart(4, '0')} · {r.equipment ? 'Equipment' : 'Facility'}</span></td><td className="px-4 py-4">{r.venue}</td><td className="px-4 py-4"><RequestSchedule request={r} /></td><td className="px-4 py-4"><span className={`whitespace-nowrap rounded-full px-3 py-1 text-xs font-medium ${r.status === 'Submitted' ? 'bg-[#285e45] text-white' : 'bg-[#dce9d8] text-[#285e45]'}`}>{r.status}</span></td>{screen === 'Personal requests' && <td className="px-4 py-4"><div className="flex gap-2"><button type="button" aria-label={`View ${r.name}`} onClick={e => openRequest(r, false, e.currentTarget)} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c]">View</button><button type="button" aria-label={`Edit ${r.name}`} onClick={e => openRequest(r, true, e.currentTarget)} className={button}>Edit</button></div></td>}</tr>)}</tbody></table>{!filtered.length && <p className="p-8 text-center text-sm text-slate-600">No requests match your search.</p>}</div></section>}
          {screen === 'Personal requests' && selectedRequest && <RequestDetails key={selectedRequest.index} request={requests[selectedRequest.index]} editing={selectedRequest.editing} onEdit={() => setSelectedRequest({ ...selectedRequest, editing: true })} onClose={closeRequest} onSave={updateRequest} />}
          {screen === 'Dashboard' && <div className="mt-5 grid gap-5 xl:grid-cols-[1.1fr_1fr]"><section className="rounded-[26px] bg-white p-6"><h2 className="mb-5 text-xl font-semibold">Recent Updates</h2><div className="space-y-3">{[['Requirements', 'Digital Design Workshop · COMLAB-1', 'Proposal and facility form logged on 05 Oct.', 'Received'], ['Decision Recorded', 'Student Leadership Forum · ISSO', 'Official approval recorded by the office.', 'Approved'], ['Request', 'Basketball Training · Gym', 'Please submit your documents to ISSO.', 'Submitted']].map(([title, sub, text, tag]) => <div key={title} className="flex items-center gap-3 rounded-2xl border border-[#dce5d7] bg-[#f0f5eb] p-4"><Icon name={tag === 'Approved' ? 'check' : 'file'} className="h-7 w-7 text-[#618671]" /><div className="min-w-0 flex-1"><p className="text-sm font-semibold">{title}</p><p className="mt-1 text-xs text-slate-600">{sub}</p><p className="mt-1 text-xs leading-5 text-slate-600">{text}</p></div><span className="rounded-md bg-[#d7e5d8] px-2 py-1 text-xs font-medium">{tag}</span></div>)}</div></section><section className="rounded-[26px] bg-[#f0f5e9] p-6"><h2 className="text-xl font-semibold">Before Activity</h2><p className="mt-1 text-sm text-slate-600">A little preparation keeps your reservation on track.</p><div className="mt-5 space-y-4">{[['Check Availability', 'Browse the campus schedule and available equipment quantities.', 'Calendar'], ['Create Request', 'Add your activity, venue, person-in-charge and equipment.', 'Facility Request'], ['Submit manually', 'Bring your proposal and facility form to the appropriate office.', 'Reservation Guide']].map(([title, text, target], i) => <button key={title} onClick={() => navigate(target)} className="flex min-h-20 w-full items-center gap-4 rounded-full border-[6px] border-white bg-[#dce5d6] pr-5 text-left shadow-md"><span className={`flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-4xl font-semibold ${i === 0 ? 'bg-[#285e45] text-white' : 'bg-[#849c90] text-white'}`}>{i + 1}</span><span><b className="block text-sm">{title}</b><span className="mt-1 block text-xs leading-4 text-slate-600">{text}</span></span></button>)}</div><button onClick={() => navigate('Reservation Guide')} className="mt-3 min-h-11 w-full text-sm font-semibold">Read the Reservation Guide</button></section></div>}
          {screen === 'Facility Request' && <section className="mx-auto max-w-3xl rounded-[26px] bg-white p-7 shadow-sm"><h2 className="text-xl font-semibold">Activity details</h2><p className="mb-6 mt-2 text-sm text-slate-600">Plan your next campus activity. Requests are saved only on this device.</p>
            <div className="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#c5d6bf] bg-[#edf3e7] p-4">
              <div className="min-w-0 flex-1"><h3 className="text-sm font-semibold">Complete your activity setup</h3><p className="mt-1 text-sm leading-6 text-slate-600">Save your facility request before opening a separate equipment request.</p></div>
              <button type="button" onClick={() => navigate('Equipment Request')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-white px-5 text-sm font-semibold text-[#285e45] transition-colors hover:bg-[#dce9d8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2"><Icon name="file" />Need equipment?<Icon name="arrow" className="h-4 w-4" /></button>
            </div>
            <form onSubmit={submitRequest} className="grid gap-5 md:grid-cols-2"><div className="md:col-span-2"><Field label="Activity / event name"><input name="activity" required placeholder="e.g. Student Leadership Forum" className={input} /></Field></div><Field label="Venue"><select name="venue" className={input}>{venues.map(v => <option key={v}>{v}</option>)}</select></Field><RequestDates /><Field label="Start time"><input type="time" name="start" required className={input} /></Field><Field label="End time"><input type="time" name="end" required className={input} /></Field><Field label="Person-in-charge"><input name="contact" required placeholder="Full name" className={input} /></Field><Field label="Participants"><input name="participants" type="number" min="1" max="500" required placeholder="Number of participants" className={input} /></Field><div className="md:col-span-2"><Field label="Activity description"><textarea name="purpose" required rows={3} className={`${input} py-3`} placeholder="Tell us about your activity" /></Field></div>{facilityError && <p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{facilityError}</p>}<button className={`${button} md:col-span-2`}>Save Facility Request <Icon name="arrow" /></button></form></section>}
          {screen === 'Calendar' && <CalendarView requests={requests} onCreate={() => navigate('Facility Request')} />}
          {screen === 'Resources' && <section className="rounded-[26px] bg-white p-7"><h2 className="mb-5 text-xl font-semibold">Reservation resources</h2>{['Facility Request Form', 'Activity Proposal Checklist', 'Equipment Guidelines', 'Office Directory'].map(x => <details key={x} className="border-b border-[#dbe4d6] py-4"><summary className="min-h-11 cursor-pointer text-base font-semibold">{x}</summary><p className="pb-4 text-sm leading-7 text-slate-600">Contact ISSO for AVR and gym reservations, or the COMLAB office for computer laboratory requests. Prepare your activity proposal, participant count and faculty adviser’s endorsement before visiting the office.</p></details>)}</section>}
          {screen === 'Reports' && <RequestSummaryList requests={requests} />}
          {screen === 'Reservation Guide' && <section className="rounded-[26px] bg-white p-7"><h2 className="text-xl font-semibold">Your reservation, step by step</h2>{[['Check availability', 'Review facilities and schedules before choosing a date.'], ['Create your request', 'Provide your activity, venue, time, participants and person-in-charge.'], ['Submit your documents', 'Bring your activity proposal and facility request form to ISSO or COMLAB.'], ['Wait for the recorded decision', 'The appropriate office reviews and approves your request. A saved request does not guarantee a reservation.']].map(([title, text], i) => <div key={title} className="mt-6 flex gap-4"><span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#dce7d5] font-semibold">{i + 1}</span><div><h3 className="font-semibold">{title}</h3><p className="mt-1 text-sm leading-6 text-slate-600">{text}</p></div></div>)}</section>}
          <footer className="mt-6 flex items-center gap-3 rounded-xl bg-[#c5d6c7]/75 px-5 py-4 text-sm text-[#355343]"><Icon name="shield" className="h-6 w-6" /><span>DWCC Space Pass <span className="mx-2">·</span> Campus reservations, thoughtfully organized.</span></footer>
        </div>
      </main>
    </div>
  </div>;
}
```

## CMP-014 — SpacePass

Source `src/SpacePass.tsx:24–306`. Status VERIFIED / data SIMULATED. Screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082.

Props/defaults (exact):
```tsx

```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/spacepass.blade.php`. Example conversion: `<x-spacepass :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-015 — PublicPages

Source `src/space-pass-account.tsx:6–49`. Status VERIFIED / data SIMULATED. Screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006.

Props/defaults (exact):
```tsx
{ page, onPage, onEnter }: { page: string; onPage: (page: string) => void; onEnter: () => void }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/publicpages.blade.php`. Example conversion: `<x-publicpages :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-016 — AccountSettings

Source `src/space-pass-account.tsx:50–87`. Status VERIFIED / data SIMULATED. Screens SCR-070, SCR-071, SCR-072.

Props/defaults (exact):
```tsx
{ page, user, state, onUser, onSignature, onSettings }: {
  page: string; user: User; state: DemoState; onUser: (user: User) => void;
  onSignature: (signature: string) => void; onSettings: (values: Record<string, string>) => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/accountsettings.blade.php`. Example conversion: `<x-accountsettings :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-017 — EquipmentPicker

Source `src/space-pass-forms.tsx:5–27`. Status VERIFIED / data SIMULATED. Screens SCR-024.

Props/defaults (exact):
```tsx
{ state, start, end, items, onChange }: {
  state: DemoState; start: string; end: string; items: Item[]; onChange: (items: Item[]) => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/equipmentpicker.blade.php`. Example conversion: `<x-equipmentpicker :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-018 — RequestForm

Source `src/space-pass-forms.tsx:28–125`. Status VERIFIED / data SIMULATED. Screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024, SCR-087.

Props/defaults (exact):
```tsx
{ type, state, user, existing, onSave, onCancel }: {
  type: 'Facility' | 'Equipment' | 'Service'; state: DemoState; user: User; existing?: RecordRequest;
  onSave: (request: RecordRequest) => void; onCancel: () => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requestform.blade.php`. Example conversion: `<x-requestform :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-019 — ResourceManagement

Source `src/space-pass-management.tsx:5–51`. Status VERIFIED / data SIMULATED. Screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051.

Props/defaults (exact):
```tsx
{ state, user, kind, onSave, onRemove, readonly = false }: {
  state: DemoState; user: User; kind: Resource['kind'] | 'All';
  onSave: (resource: Resource) => void; onRemove: (id: string) => void; readonly?: boolean;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/resourcemanagement.blade.php`. Example conversion: `<x-resourcemanagement :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-020 — ReleaseReturn

Source `src/space-pass-management.tsx:52–89`. Status VERIFIED / data SIMULATED. Screens SCR-052, SCR-053, SCR-054, SCR-055.

Props/defaults (exact):
```tsx
{ state, user, records, onUpdate, onIncident }: {
  state: DemoState; user: User; records: RecordRequest[]; onUpdate: (request: RecordRequest, detail: string) => void; onIncident: (incident: Incident) => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/releasereturn.blade.php`. Example conversion: `<x-releasereturn :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-021 — AdminPage

Source `src/space-pass-management.tsx:90–133`. Status VERIFIED / data SIMULATED. Screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062.

Props/defaults (exact):
```tsx
{ page, state, onUsers, onSettings }: {
  page: string; state: DemoState; onUsers: (users: User[], action: string) => void; onSettings: (values: Record<string, string>) => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/adminpage.blade.php`. Example conversion: `<x-adminpage :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-022 — RequestTable

Source `src/space-pass-records.tsx:5–41`. Status VERIFIED / data SIMULATED. Screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030.

Props/defaults (exact):
```tsx
{ records, state, user, onOpen, onEdit, queue = false, equipmentOnly = false, facilityOnly = false }: {
  records: RecordRequest[]; state: DemoState; user: User; onOpen: (id: string) => void; onEdit: (request: RecordRequest) => void;
  queue?: boolean; equipmentOnly?: boolean; facilityOnly?: boolean;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requesttable.blade.php`. Example conversion: `<x-requesttable :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-023 — RequestDetail

Source `src/space-pass-records.tsx:42–104`. Status VERIFIED / data SIMULATED. Screens SCR-031, SCR-032, SCR-033, SCR-088, SCR-092.

Props/defaults (exact):
```tsx
{ request, state, user, onAction, onBack }: {
  request: RecordRequest; state: DemoState; user: User;
  onAction: (action: string, request: RecordRequest) => void; onBack: () => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/requestdetail.blade.php`. Example conversion: `<x-requestdetail :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-024 — Reports

Source `src/space-pass-records.tsx:105–164`. Status VERIFIED / data SIMULATED. Screens SCR-063, SCR-064, SCR-065.

Props/defaults (exact):
```tsx
{ records, state, user }: { records: RecordRequest[]; state: DemoState; user: User }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/reports.blade.php`. Example conversion: `<x-reports :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-025 — Card

Source `src/space-pass-ui.tsx:8–12`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ title, description, children, action }: { title?: string; description?: string; children: ReactNode; action?: ReactNode }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/card.blade.php`. Example conversion: `<x-card :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Card({ title, description, children, action }: { title?: string; description?: string; children: ReactNode; action?: ReactNode }) {
  return <section className="min-w-0 rounded-[22px] border border-[#e0e7db] bg-white p-5 shadow-sm md:p-6">
    {(title || action) && <div className="mb-5 flex flex-wrap items-start justify-between gap-3"><div>{title && <h2 className="text-lg font-semibold">{title}</h2>}{description && <p className="mt-1 max-w-3xl text-sm leading-6 text-slate-600">{description}</p>}</div>{action}</div>}{children}
  </section>;
}
```

## CMP-026 — Field

Source `src/space-pass-ui.tsx:13–15`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ label, children, hint }: { label: string; children: ReactNode; hint?: string }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/field.blade.php`. Example conversion: `<x-field :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Field({ label, children, hint }: { label: string; children: ReactNode; hint?: string }) {
  return <label className="block min-w-0 text-sm font-medium"><span className="mb-2 block">{label}</span>{children}{hint && <span className="mt-1 block text-xs font-normal leading-5 text-slate-600">{hint}</span>}</label>;
}
```

## CMP-027 — Badge

Source `src/space-pass-ui.tsx:16–21`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ value }: { value: string }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/badge.blade.php`. Example conversion: `<x-badge :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Badge({ value }: { value: string }) {
  const color = ['Approved', 'Completed', 'Active', 'Confirmed'].includes(value) ? 'bg-[#dcebd7] text-[#285e45]'
    : ['Rejected', 'Revoked', 'Lost', 'Damaged', 'Overdue', 'Inactive'].includes(value) ? 'bg-red-50 text-red-800'
      : ['Pending Approval', 'Submitted', 'Appeal Pending', 'Temporarily reserved'].includes(value) ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-700';
  return <span className={`inline-flex rounded-full px-3 py-1 text-xs font-semibold ${color}`}>{value}</span>;
}
```

## CMP-028 — Notice

Source `src/space-pass-ui.tsx:22–24`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ children, error = false }: { children: ReactNode; error?: boolean }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/notice.blade.php`. Example conversion: `<x-notice :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function Notice({ children, error = false }: { children: ReactNode; error?: boolean }) {
  return <div role={error ? 'alert' : 'status'} className={`rounded-xl border p-4 text-sm leading-6 ${error ? 'border-red-200 bg-red-50 text-red-800' : 'border-[#c9d9c2] bg-[#eef4e8] text-[#355343]'}`}>{children}</div>;
}
```

## CMP-029 — Tabs

Source `src/space-pass-ui.tsx:25–36`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ values, value, onChange, label }: { values: string[]; value: string; onChange: (value: string) => void; label: string }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/tabs.blade.php`. Example conversion: `<x-tabs :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-030 — Modal

Source `src/space-pass-ui.tsx:37–62`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ title, children, onClose }: { title: string; children: ReactNode; onClose: () => void }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/modal.blade.php`. Example conversion: `<x-modal :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-031 — SignaturePreview

Source `src/space-pass-ui.tsx:63–69`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ src, name }: { src?: string; name: string }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/signaturepreview.blade.php`. Example conversion: `<x-signaturepreview :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function SignaturePreview({ src, name }: { src?: string; name: string }) {
  const [failed, setFailed] = useState(false);
  return <div className="rounded-xl border border-dashed border-[#acc4ac] bg-[#fafcf7] p-4 text-center">
    {src && !failed ? <img alt={`Uploaded electronic signature of ${name}`} src={src} onError={() => setFailed(true)} className="mx-auto h-20 max-w-full object-contain" /> : <><Icon name="file" className="mx-auto h-7 w-7 text-[#59866c]" /><p className="mt-2 text-sm text-slate-600">No uploaded signature. Demo consent preview only.</p></>}
    <p className="mt-2 text-sm font-semibold">{name}</p>
  </div>;
}
```

## CMP-032 — SignDialog

Source `src/space-pass-ui.tsx:70–86`. Status VERIFIED / data SIMULATED. Screens SCR-074.

Props/defaults (exact):
```tsx
{ user, signature, documents, action, onCancel, onConfirm }: {
  user: User; signature?: string; documents: string[]; action: string; onCancel: () => void; onConfirm: (remarks: string) => void;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/signdialog.blade.php`. Example conversion: `<x-signdialog :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-033 — ReasonDialog

Source `src/space-pass-ui.tsx:87–92`. Status VERIFIED / data SIMULATED. Screens SCR-075.

Props/defaults (exact):
```tsx
{ title, label = 'Reason / remarks', onCancel, onConfirm }: { title: string; label?: string; onCancel: () => void; onConfirm: (reason: string) => void }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/reasondialog.blade.php`. Example conversion: `<x-reasondialog :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function ReasonDialog({ title, label = 'Reason / remarks', onCancel, onConfirm }: { title: string; label?: string; onCancel: () => void; onConfirm: (reason: string) => void }) {
  return <Modal title={title} onClose={onCancel}><form className="space-y-5" onSubmit={(event: FormEvent<HTMLFormElement>) => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('reason'))); }}>
    <Field label={label}><textarea name="reason" required minLength={8} rows={4} className={fieldClass} placeholder="Provide a clear explanation (at least 8 characters)." /></Field>
    <div className="flex gap-3"><button className={primary}>Confirm</button><button type="button" onClick={onCancel} className={secondary}>Cancel</button></div>
  </form></Modal>;
}
```

## CMP-034 — ApprovalProgress

Source `src/space-pass-ui.tsx:93–118`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ request, resources, users = [], compact = false }: {
  request: RecordRequest; resources: Resource[]; users?: User[]; compact?: boolean;
}
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/approvalprogress.blade.php`. Example conversion: `<x-approvalprogress :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-035 — Tracker

Source `src/space-pass-ui.tsx:119–135`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ request, resources, users = [], showSummary = true }: { request: RecordRequest; resources: Resource[]; users?: User[]; showSummary?: boolean }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/tracker.blade.php`. Example conversion: `<x-tracker :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-036 — DataTable

Source `src/space-pass-ui.tsx:136–148`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ columns, rows, empty = 'No matching records.', pageSize = 6 }: { columns: string[]; rows: ReactNode[][]; empty?: string; pageSize?: number }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/datatable.blade.php`. Example conversion: `<x-datatable :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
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
```

## CMP-037 — SummaryCards

Source `src/space-pass-ui.tsx:149–151`. Status VERIFIED / data SIMULATED. Screens Internal/legacy reusable helper; see caller source.

Props/defaults (exact):
```tsx
{ items }: { items: [string, number][] }
```

Purpose/variants/children/visual values/event state and conditions are captured verbatim below. This is intentional executable evidence; do not treat a duplicated legacy primitive as interchangeable with active counterpart. Suggested Blade `resources/views/components/summarycards.blade.php`. Example conversion: `<x-summarycards :data="$authorizedViewModel" />` is illustrative, **not** an assertion that a data prop exists; actual @props must follow typed signature. Reuse source-level primitive where present; do not duplicate per role.

JS: Port event handling and transient state only; domain permission/data calculations server-side. Accessibility must retain existing semantic/aria/focus attributes below; enhancements separately approved. Responsive behavior follows literal md/lg/xl classes with md800px, not assumed768px.

```tsx
export function SummaryCards({ items }: { items: [string, number][] }) {
  return <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">{items.map(([label, value]) => <div key={label} className="rounded-2xl border border-[#dce5d7] bg-white p-5 shadow-sm"><p className="text-sm text-slate-600">{label}</p><p className="mt-3 text-3xl font-semibold">{value.toString().padStart(2, '0')}</p></div>)}</div>;
}
```

## Production interpretation under Option A

Preserve current intended electronic approval/signature, eight departments, 11 roles, five owner offices, technical services, inventory accountability, appeals and administration. Exact code evidence may contain demo banners/passwords/localStorage/test toggles; those mechanisms are not production features. Use real server identity, policies, transactions, document/signature version audit and persistence. Documented defects require explicit corrections or policy decisions; see CURRENT_SYSTEM_REQUIREMENTS.md and source-reference/defect-register.json.
