import { useEffect, useRef, useState, type FormEvent, type ReactNode } from 'react';

type EquipmentItem = { name: string; quantity: number };
type Request = {
  name: string; venue: string; date: string; time: string; status: string;
  endDate?: string;
  equipment?: EquipmentItem[];
  contact?: string;
  purpose?: string;
  participants?: number;
};
const equipmentCatalog = [
  { name: 'Projector', category: 'Presentation', limit: 4 },
  { name: 'Microphone', category: 'Audio', limit: 8 },
  { name: 'Portable speaker', category: 'Audio', limit: 4 },
  { name: 'Extension cord', category: 'Accessories', limit: 12 },
  { name: 'Folding table', category: 'Furniture', limit: 10 },
  { name: 'Chair', category: 'Furniture', limit: 100 },
];
const initialRequests: Request[] = [
  { name: 'Student Leadership Forum', venue: 'AVR', date: '2025-10-09', time: '1:00 PM – 2:00 PM', status: 'For Review' },
  { name: 'Basketball Training', venue: 'GYM', date: '2025-10-08', time: '3:00 PM – 5:00 PM', status: 'Submitted' },
  { name: 'Digital Design Workshop', venue: 'COMLAB-1', date: '2025-10-20', time: '1:00 PM – 5:00 PM', status: 'For Review' },
];
const venues = ['AVR', 'GYM', 'COMLAB-1', 'COMLAB-2'];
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
export function Logo({ light = false }: { light?: boolean }) {
  return <div className={`flex items-center gap-2 ${light ? 'text-white' : 'text-[#285e45]'}`}><span className="flex h-11 w-11 items-center justify-center rounded-full border-2 border-current"><Icon name="building" className="h-7 w-7" /></span><div><div className="text-[10px] leading-4">Divine Word College of Calapan</div><div className="text-xl font-extrabold leading-5 tracking-tight">SPACE PASS</div></div></div>;
}
export function Campus({ className = '' }: { className?: string }) {
  const [failed, setFailed] = useState(false);
  return failed ? <div className={`bg-[#78968a] ${className}`}><svg viewBox="0 0 600 500" role="img" aria-label="Campus building illustration" className="h-full w-full"><path fill="#dce5d9" d="M70 130h460v300H70z" /><path fill="#476b58" d="M50 110h500v30H50zM250 50h100v380H250z" />{[100, 170, 380, 450].map(x => <path key={x} fill="#78968a" d={`M${x} 170h35v170h-35z`} />)}</svg></div> : <img src="/assets/campus.jpg" alt="College campus and grounds" onError={() => setFailed(true)} className={`object-cover ${className}`} />;
}
const button = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#285e45] px-5 text-sm font-semibold text-white transition hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#77968a] focus-visible:ring-offset-2';
const input = 'min-h-11 w-full rounded-lg border border-[#a6b8ac] bg-white px-3 text-sm outline-none focus:ring-2 focus:ring-[#59866c]';
function Field({ label, children }: { label: string; children: ReactNode }) {
  return <label className="block text-sm font-medium text-[#294738]"><span className="mb-1.5 block">{label}</span>{children}</label>;
}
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
function invalidPeriod(data: FormData) {
  const startDate = String(data.get('date'));
  const endDate = String(data.get('endDate'));
  return endDate < startDate || (endDate === startDate && String(data.get('end')) <= String(data.get('start')));
}
function RequestSchedule({ request }: { request: Request }) {
  const format = (date: string) => new Date(`${date}T12:00:00`).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
  const multiDay = request.endDate && request.endDate !== request.date;
  const [startTime, endTime] = request.time.split(' – ');
  return <span>{format(request.date)}{multiDay
    ? <> · {startTime}<span className="mt-1 block">to {format(request.endDate!)} · {endTime}</span></>
    : <> · {request.time}</>}</span>;
}
const facilityColors = [
  'border-[#69a581] bg-[#e2f2e7] text-[#245a3c]',
  'border-[#8d79bc] bg-[#eee8fa] text-[#553981]',
  'border-[#46a1b3] bg-[#e0f2f7] text-[#216273]',
  'border-[#c99148] bg-[#fff0da] text-[#79501e]',
];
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
