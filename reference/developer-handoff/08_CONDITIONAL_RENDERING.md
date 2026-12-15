# Conditional rendering and UI rules

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Reading exact rules

Each item below has a unique ID and exact source condition. IF true evaluates/renders True Result, ELSE evaluates False Result or continues. Conditions include style variants as well as security-sensitive business gates; they must not all become permissions. Optional chaining/fallback defaults are visible in source and type/data maps. The registry intentionally includes nested logical predicates, not a fabricated count of unique business policies. Role-based requesting is BR-002/003. All authorization is still frontend-only until Laravel policies are implemented; personnel designation is departmental Adviser/Dean assignment, not a request submission gate.

### COND-0001 — Logo (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:43–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
light
```
TRUE:
```tsx
'text-white'
```
ELSE:
```tsx
'text-[#285e45]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0002 — Campus (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:47–47`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
failed
```
TRUE:
```tsx
<div className={`bg-[#78968a] ${className}`}><svg viewBox="0 0 600 500" role="img" aria-label="Campus building illustration" className="h-full w-full"><path fill="#dce5d9" d="M70 130h460v300H70z" /><path fill="#476b58" d="M50 110h500v30H50zM250 50h100v380H250z" />{[100, 170, 380, 450].map(x => <path key={x} fill="#78968a" d={`M${x} 170h35v170h-35z`} />)}</svg></div>
```
ELSE:
```tsx
<img src="/assets/campus.jpg" alt="College campus and grounds" onError={() => setFailed(true)} className={`object-cover ${className}`} />
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0003 — RequestDates (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Borrowing start date'
```
ELSE:
```tsx
'Activity start date'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0004 — RequestDates (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:61–61`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
endDate && endDate < e.target.value
```
TRUE:
```tsx
setEndDate('');
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0005 — RequestDates (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:61–61`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
endDate
```
TRUE:
```tsx
endDate < e.target.value
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0006 — RequestDates (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:64–64`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Borrowing end date'
```
ELSE:
```tsx
'Activity end date'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0007 — invalidPeriod (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
endDate === startDate
```
TRUE:
```tsx
String(data.get('end')) <= String(data.get('start'))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0008 — RequestSchedule (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:77–77`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.endDate
```
TRUE:
```tsx
request.endDate !== request.date
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0009 — RequestSchedule (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:79–81`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
multiDay
```
TRUE:
```tsx
<> · {startTime}<span className="mt-1 block">to {format(request.endDate!)} · {endTime}</span></>
```
ELSE:
```tsx
<> · {request.time}</>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0010 — minutes (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:97–97`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!match
```
TRUE:
```tsx
return 8 * 60;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0011 — minutes (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:98–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
match[3]
```
TRUE:
```tsx
Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0)
```
ELSE:
```tsx
Number(match[1])
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0012 — minutes (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:98–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
match[3].toUpperCase() === 'PM'
```
TRUE:
```tsx
12
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0013 — ScheduleTimeline (logical-and)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:100–100`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.date <= key(day)
```
TRUE:
```tsx
(request.endDate || request.date) >= key(day)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0014 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.date === key(day)
```
TRUE:
```tsx
minutes(start)
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0015 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(request.endDate || request.date) === key(day)
```
TRUE:
```tsx
minutes(end || '17:00')
```
ELSE:
```tsx
1440
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0016 — ScheduleTimeline (if)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:113–113`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!container
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0017 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:116–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
days.length === 1
```
TRUE:
```tsx
420
```
ELSE:
```tsx
1050
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0018 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:117–119`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
todayIndex >= 0
```
TRUE:
```tsx
Math.max(0, 64 + (todayIndex + 0.5) * columnWidth - container.clientWidth / 2)
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0019 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:120–122`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
todayNavigation > 0 && todayIndex >= 0
```
TRUE:
```tsx
Math.max(0, (now.getHours() * 60 + now.getMinutes() - firstHour * 60) * 1.4 - 120)
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0020 — ScheduleTimeline (logical-and)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:120–120`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
todayNavigation > 0
```
TRUE:
```tsx
todayIndex >= 0
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0021 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:125–125`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
days.length === 1
```
TRUE:
```tsx
420
```
ELSE:
```tsx
1050
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0022 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
key(day) === today
```
TRUE:
```tsx
'bg-[#edf4e9] text-[#285e45]'
```
ELSE:
```tsx
'text-[#566b60]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0023 — ScheduleTimeline (if)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:143–143`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
lane < 0
```
TRUE:
```tsx
lane = lanes.length;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0024 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Confirmed'
```
TRUE:
```tsx
'bg-[#cce5c1] text-[#285e45]'
```
ELSE:
```tsx
request.status === 'Unavailable' ? 'bg-red-100 text-red-800' : request.status === 'Institutional priority' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-900'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0025 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Unavailable'
```
TRUE:
```tsx
'bg-red-100 text-red-800'
```
ELSE:
```tsx
request.status === 'Institutional priority' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-900'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0026 — ScheduleTimeline (ternary)
Affected screens SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Institutional priority'
```
TRUE:
```tsx
'bg-purple-100 text-purple-800'
```
ELSE:
```tsx
'bg-amber-100 text-amber-900'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0027 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:186–186`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.date <= dateKey(day)
```
TRUE:
```tsx
(request.endDate || request.date) >= dateKey(day)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0028 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:190–190`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
addDays(monthStart, -((monthStart.getDay() + 6) % 7))
```
ELSE:
```tsx
view === 'Weekly' ? weekStart : anchor
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0029 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:190–190`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Weekly'
```
TRUE:
```tsx
weekStart
```
ELSE:
```tsx
anchor
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0030 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:191–191`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
42
```
ELSE:
```tsx
view === 'Weekly' ? 7 : 1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0031 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:191–191`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Weekly'
```
TRUE:
```tsx
7
```
ELSE:
```tsx
1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0032 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:192–196`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
anchor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
```
ELSE:
```tsx
view === 'Weekly'
      ? `${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })} – ${addDays(weekStart, 6).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`
      : anchor.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0033 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:194–196`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Weekly'
```
TRUE:
```tsx
`${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })} – ${addDays(weekStart, 6).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`
```
ELSE:
```tsx
anchor.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0034 — move (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:198–200`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
new Date(anchor.getFullYear(), anchor.getMonth() + direction, 1, 12)
```
ELSE:
```tsx
addDays(anchor, direction * (view === 'Weekly' ? 7 : 1))
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0035 — move (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:200–200`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Weekly'
```
TRUE:
```tsx
7
```
ELSE:
```tsx
1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0036 — CalendarView (if)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:209–211`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
todayNavigation > 0 && view === 'Monthly'
```
TRUE:
```tsx
{
      todayInMonth.current?.scrollIntoView({ block: 'nearest', inline: 'center' });
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0037 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:209–209`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
todayNavigation > 0
```
TRUE:
```tsx
view === 'Monthly'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0038 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:217–217`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showCreate
```
TRUE:
```tsx
<button className={button} onClick={onCreate}>+ {resourceLabel === 'Facilities' ? 'Facility' : 'Equipment'} Request</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0039 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:217–217`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resourceLabel === 'Facilities'
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0040 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:226–226`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
dateKey(day) === today
```
TRUE:
```tsx
'date'
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0041 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
dateKey(day) === dateKey(anchor)
```
TRUE:
```tsx
'bg-[#285e45] font-semibold text-white'
```
ELSE:
```tsx
day.getMonth() === anchor.getMonth() ? 'text-[#355343] hover:bg-[#edf4e7]' : 'bg-[#f7f9f6] text-slate-600'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0042 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
day.getMonth() === anchor.getMonth()
```
TRUE:
```tsx
'text-[#355343] hover:bg-[#edf4e7]'
```
ELSE:
```tsx
'bg-[#f7f9f6] text-slate-600'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0043 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
forDay(day).length > 0
```
TRUE:
```tsx
<span className={`absolute bottom-1 h-1 w-1 rounded-full ${dateKey(day) === dateKey(anchor) ? 'bg-white' : 'bg-[#457b58]'}`} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0044 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
dateKey(day) === dateKey(anchor)
```
TRUE:
```tsx
'bg-white'
```
ELSE:
```tsx
'bg-[#457b58]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0045 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:231–231`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.target.checked
```
TRUE:
```tsx
[...previous, item]
```
ELSE:
```tsx
previous.filter(venue => venue !== item)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0046 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:235–235`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selected.length > 0
```
TRUE:
```tsx
<button onClick={() => setAnchor(fromKey(selected.reduce((first, request) => request.date < first ? request.date : first, selected[0].date)))} className="flex min-h-11 w-full items-center justify-between text-left text-sm">Go to first request <Icon name="arrow" /></button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0047 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:235–235`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.date < first
```
TRUE:
```tsx
request.date
```
ELSE:
```tsx
first
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0048 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:240–240`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
allowMonthly
```
TRUE:
```tsx
['Monthly', 'Weekly', 'Daily']
```
ELSE:
```tsx
['Weekly', 'Daily']
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0049 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:242–242`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === item
```
TRUE:
```tsx
0
```
ELSE:
```tsx
-1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0050 — CalendarView (if)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:245–249`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)
```
TRUE:
```tsx
{
            event.preventDefault();
            const next = event.key === 'Home' ? items[0] : event.key === 'End' ? items[items.length - 1] : items[(index + (event.key === 'ArrowRight' ? 1 : items.length - 1)) % items.length];
            setView(next); document.getElementById(`calendar-tab-${next}`)?.focus();
          }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0051 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'Home'
```
TRUE:
```tsx
items[0]
```
ELSE:
```tsx
event.key === 'End' ? items[items.length - 1] : items[(index + (event.key === 'ArrowRight' ? 1 : items.length - 1)) % items.length]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0052 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'End'
```
TRUE:
```tsx
items[items.length - 1]
```
ELSE:
```tsx
items[(index + (event.key === 'ArrowRight' ? 1 : items.length - 1)) % items.length]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0053 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'ArrowRight'
```
TRUE:
```tsx
1
```
ELSE:
```tsx
items.length - 1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0054 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:251–251`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === item
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0055 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:255–255`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
'month'
```
ELSE:
```tsx
view === 'Weekly' ? 'week' : 'day'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0056 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:255–255`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Weekly'
```
TRUE:
```tsx
'week'
```
ELSE:
```tsx
'day'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0057 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:257–257`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
'month'
```
ELSE:
```tsx
view === 'Weekly' ? 'week' : 'day'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0058 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:257–257`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Weekly'
```
TRUE:
```tsx
'week'
```
ELSE:
```tsx
'day'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0059 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:262–277`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view === 'Monthly'
```
TRUE:
```tsx
<div className="overflow-x-auto rounded-2xl border border-[#e0e7dc]" tabIndex={0} aria-label="Monthly calendar, scroll horizontally on small screens">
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
      </div>
```
ELSE:
```tsx
<ScheduleTimeline days={days} requests={selected} onSelect={setActiveRequest} todayNavigation={todayNavigation} resourceNames={calendarVenues} />
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0060 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:268–268`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
day.getMonth() !== anchor.getMonth()
```
TRUE:
```tsx
'bg-[#f3f5ef]'
```
ELSE:
```tsx
'bg-white'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0061 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:269–269`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isToday
```
TRUE:
```tsx
todayInMonth
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0062 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:271–271`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isToday
```
TRUE:
```tsx
'date'
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0063 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:272–272`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isToday
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'text-[#355343] hover:bg-[#eaf1e3]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0064 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:273–273`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
events.length > 2
```
TRUE:
```tsx
<p className="px-2 text-xs text-slate-600">+{events.length - 2} more · open day</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0065 — CalendarView (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:281–281`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
days.reduce((count, day) => count + forDay(day).length, 0) === 0
```
TRUE:
```tsx
'No requests in this view.'
```
ELSE:
```tsx
'Select a request block for details.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0066 — CalendarView (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041. Source `src/App.tsx:283–288`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
activeRequest
```
TRUE:
```tsx
<section aria-label="Selected calendar request" className="mt-5 rounded-2xl border border-[#d5e0d0] bg-white p-5">
      <div className="flex items-start justify-between gap-3"><h3 className="text-lg font-semibold">{activeRequest.name}</h3><button onClick={() => setActiveRequest(null)} aria-label="Close request details" className="min-h-11 min-w-11 rounded-lg text-xl focus-visible:ring-2 focus-visible:ring-[#59866c]">×</button></div>
      <p className="text-sm text-slate-600">{activeRequest.venue} · {activeRequest.status}</p>
      <div className="mt-3 text-sm"><RequestSchedule request={activeRequest} /></div>
      <p className="mt-3 text-sm leading-6 text-slate-600">{activeRequest.purpose || 'No activity description recorded.'}</p>
    </section>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0067 — PersonalRequestTabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:302–302`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selected === type
```
TRUE:
```tsx
0
```
ELSE:
```tsx
-1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0068 — PersonalRequestTabs (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:304–309`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)
```
TRUE:
```tsx
{
          event.preventDefault();
          const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
          onChange(next);
          document.getElementById(`personal-tab-${next}`)?.focus();
        }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0069 — PersonalRequestTabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:306–306`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'Home'
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0070 — PersonalRequestTabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:306–306`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'End'
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
type === 'Facility' ? 'Equipment' : 'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0071 — PersonalRequestTabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:306–306`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0072 — PersonalRequestTabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:311–311`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selected === type
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0073 — PersonalRequestTabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:312–312`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'building'
```
ELSE:
```tsx
'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0074 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:331–331`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.equipment
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0075 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:333–333`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.participants
```
TRUE:
```tsx
String(request.participants)
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0076 — normalizedStartTime (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:338–338`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!match
```
TRUE:
```tsx
return '';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0077 — normalizedStartTime (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:339–339`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
match[3]
```
TRUE:
```tsx
Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0)
```
ELSE:
```tsx
Number(match[1])
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0078 — normalizedStartTime (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:339–339`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
match[3].toUpperCase() === 'PM'
```
TRUE:
```tsx
12
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0079 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:342–342`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.from && filters.to
```
TRUE:
```tsx
filters.to < filters.from
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0080 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:342–342`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.from
```
TRUE:
```tsx
filters.to
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0081 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:343–343`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.after && filters.before
```
TRUE:
```tsx
filters.before < filters.after
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0082 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:343–343`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.after
```
TRUE:
```tsx
filters.before
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0083 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–352`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
      && (!filters.status || request.status === filters.status)
      && (!filters.from || (request.endDate || request.date) >= filters.from)
      && (!filters.to || request.date <= filters.to)
      && (!filters.after || Boolean(time && time >= filters.after))
```
TRUE:
```tsx
(!filters.before || Boolean(time && time <= filters.before))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0084 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–351`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
      && (!filters.status || request.status === filters.status)
      && (!filters.from || (request.endDate || request.date) >= filters.from)
      && (!filters.to || request.date <= filters.to)
```
TRUE:
```tsx
(!filters.after || Boolean(time && time >= filters.after))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0085 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–350`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
      && (!filters.status || request.status === filters.status)
      && (!filters.from || (request.endDate || request.date) >= filters.from)
```
TRUE:
```tsx
(!filters.to || request.date <= filters.to)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0086 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–349`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
      && (!filters.status || request.status === filters.status)
```
TRUE:
```tsx
(!filters.from || (request.endDate || request.date) >= filters.from)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0087 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–348`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates && !invalidTimes
      && (!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
```
TRUE:
```tsx
(!filters.status || request.status === filters.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0088 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–347`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates && !invalidTimes
```
TRUE:
```tsx
(!filters.search.trim() || rowValues(request).join(' ').toLowerCase().includes(filters.search.trim().toLowerCase()))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0089 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:346–346`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!invalidDates
```
TRUE:
```tsx
!invalidTimes
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0090 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:351–351`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
time
```
TRUE:
```tsx
time >= filters.after
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0091 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:352–352`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
time
```
TRUE:
```tsx
time <= filters.before
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0092 — exportPdf (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:366–369`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!preview
```
TRUE:
```tsx
{
      setExportNotice('Your browser blocked the PDF preview. Allow pop-ups for this app and try again.');
      return;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0093 — exportPdf (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:374–374`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.search
```
TRUE:
```tsx
`Search: ${filters.search}`
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0094 — exportPdf (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:375–375`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.status
```
TRUE:
```tsx
`Status: ${filters.status}`
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0095 — exportPdf (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:376–376`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.from
```
TRUE:
```tsx
`Date from: ${filters.from}`
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0096 — exportPdf (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:377–377`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.to
```
TRUE:
```tsx
`Date to: ${filters.to}`
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0097 — exportPdf (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:378–378`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.after
```
TRUE:
```tsx
`Start time from: ${filters.after}`
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0098 — exportPdf (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:379–379`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
filters.before
```
TRUE:
```tsx
`Start time to: ${filters.before}`
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0099 — exportPdf (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:404–404`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!preview.closed
```
TRUE:
```tsx
{ preview.focus(); preview.print(); }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0100 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:414–414`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
activeFilters
```
TRUE:
```tsx
'filtered '
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0101 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:418–418`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
exportNotice
```
TRUE:
```tsx
<p role="status" className="mt-4 rounded-xl bg-[#edf3e7] p-4 text-sm leading-6">{exportNotice}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0102 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:423–423`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
requestType === type
```
TRUE:
```tsx
0
```
ELSE:
```tsx
-1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0103 — RequestSummaryList (if)
Affected screens SCR-089. Source `src/App.tsx:426–431`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)
```
TRUE:
```tsx
{
            event.preventDefault();
            const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
            selectTab(next);
            document.getElementById(`report-tab-${next}`)?.focus();
          }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0104 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:428–428`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'Home'
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0105 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:428–428`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'End'
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
type === 'Facility' ? 'Equipment' : 'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0106 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:428–428`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0107 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:433–433`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
requestType === type
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0108 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:434–434`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'building'
```
ELSE:
```tsx
'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0109 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:435–435`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
requestType === type
```
TRUE:
```tsx
'bg-white text-[#285e45]'
```
ELSE:
```tsx
'bg-[#dce9d8] text-[#355343]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0110 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:443–443`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
status === 'All requests'
```
TRUE:
```tsx
'Matching requests'
```
ELSE:
```tsx
status
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0111 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:444–444`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
status === 'All requests'
```
TRUE:
```tsx
visible.length
```
ELSE:
```tsx
visible.filter(request => request.status === status).length
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0112 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:459–459`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(invalidDates || invalidTimes)
```
TRUE:
```tsx
<p role="alert" className="mt-3 text-sm font-medium text-red-800">{invalidDates ? 'Date to must be on or after Date from.' : 'Start time to must be on or after Start time from.'}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0113 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:459–459`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
invalidDates
```
TRUE:
```tsx
'Date to must be on or after Date from.'
```
ELSE:
```tsx
'Start time to must be on or after Start time from.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0114 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:467–467`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
column === 0
```
TRUE:
```tsx
'min-w-52 font-semibold'
```
ELSE:
```tsx
'text-slate-600'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0115 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:467–467`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
column === 9 || column === 10
```
TRUE:
```tsx
'min-w-56 max-w-80 whitespace-pre-wrap break-words'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0116 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:468–468`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
column === 6
```
TRUE:
```tsx
<span className="inline-block whitespace-nowrap rounded-full bg-[#dce9d8] px-3 py-1 text-xs font-semibold text-[#285e45]">{value}</span>
```
ELSE:
```tsx
value || 'Not recorded'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0117 — RequestSummaryList (logical-and)
Affected screens SCR-089. Source `src/App.tsx:472–472`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!visible.length
```
TRUE:
```tsx
<div className="p-8 text-sm text-slate-600"><p className="font-semibold text-[#254633]">{typeRequests.length ? 'No requests match your filters.' : `No ${requestType.toLowerCase()} requests saved yet.`}</p><p className="mt-2">{typeRequests.length ? 'Try a wider range, a different search, or clear filters.' : `Create a ${requestType.toLowerCase()} request to see it here.`}</p></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0118 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:472–472`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
typeRequests.length
```
TRUE:
```tsx
'No requests match your filters.'
```
ELSE:
```tsx
`No ${requestType.toLowerCase()} requests saved yet.`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0119 — RequestSummaryList (ternary)
Affected screens SCR-089. Source `src/App.tsx:472–472`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
typeRequests.length
```
TRUE:
```tsx
'Try a wider range, a different search, or clear filters.'
```
ELSE:
```tsx
`Create a ${requestType.toLowerCase()} request to see it here.`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0120 — timeValue (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:493–493`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!match
```
TRUE:
```tsx
return '';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0121 — timeValue (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:495–495`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
match[3]
```
TRUE:
```tsx
hours = hours % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0);
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0122 — timeValue (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:495–495`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
match[3].toUpperCase() === 'PM'
```
TRUE:
```tsx
12
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0123 — save (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:501–503`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
`${draft.endDate}T${end}` <= `${draft.date}T${start}`
```
TRUE:
```tsx
{
      setError('End date and time must be later than the start date and time.'); return;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0124 — save (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:504–506`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment && !draft.equipment?.some(item => item.quantity > 0)
```
TRUE:
```tsx
{
      setError('Choose at least one piece of equipment.'); return;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0125 — save (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:504–504`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
!draft.equipment?.some(item => item.quantity > 0)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0126 — save (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:508–510`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
`${activityName} · Equipment: ${items!.map(item => `${item.name} × ${item.quantity}`).join(', ')}`
```
ELSE:
```tsx
draft.name
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0127 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:514–514`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Equipment request'
```
ELSE:
```tsx
'Facility request'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0128 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:515–515`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing
```
TRUE:
```tsx
'Edit request'
```
ELSE:
```tsx
'Request details'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0129 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:518–518`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing
```
TRUE:
```tsx
'Cancel'
```
ELSE:
```tsx
'Close'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0130 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:520–548`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!editing
```
TRUE:
```tsx
<>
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
    </>
```
ELSE:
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
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0131 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:524–524`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Usage location'
```
ELSE:
```tsx
'Venue'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0132 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:527–527`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!equipment
```
TRUE:
```tsx
[['Participants', request.participants || 'Not recorded']]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0133 — RequestDetails (logical-and)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:531–531`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.equipment
```
TRUE:
```tsx
<div className="mt-6 rounded-xl bg-[#edf3e7] p-4"><h3 className="mb-3 text-sm font-semibold">Requested equipment</h3>{request.equipment.map(item => <p key={item.name} className="flex justify-between gap-4 py-2 text-sm"><span>{item.name}</span><b>× {item.quantity}</b></p>)}</div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0134 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:535–535`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Usage location'
```
ELSE:
```tsx
'Venue'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0135 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:535–537`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
<input required value={draft.venue} onChange={e => update({ venue: e.target.value })} className={input} />
```
ELSE:
```tsx
<select value={draft.venue} onChange={e => update({ venue: e.target.value })} className={input}>{venues.map(venue => <option key={venue}>{venue}</option>)}</select>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0136 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:538–538`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Borrowing start date'
```
ELSE:
```tsx
'Activity start date'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0137 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:539–539`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Borrowing end date'
```
ELSE:
```tsx
'Activity end date'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0138 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:540–540`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Pickup time'
```
ELSE:
```tsx
'Start time'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0139 — RequestDetails (ternary)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:541–541`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
'Return time'
```
ELSE:
```tsx
'End time'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0140 — RequestDetails (logical-and)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:543–543`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!equipment
```
TRUE:
```tsx
<Field label="Participants"><input type="number" min="1" max="500" value={draft.participants || ''} onChange={e => update({ participants: Number(e.target.value) || undefined })} className={input} /></Field>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0141 — RequestDetails (logical-and)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:545–545`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipment
```
TRUE:
```tsx
<fieldset className="grid gap-4 rounded-xl bg-[#edf3e7] p-4 md:col-span-2 md:grid-cols-2"><legend className="px-2 text-sm font-semibold">Equipment quantities · sample limits</legend>{equipmentCatalog.map(item => <Field key={item.name} label={`${item.name} (max ${item.limit})`}><input type="number" min="0" max={item.limit} step="1" required value={draft.equipment?.find(entry => entry.name === item.name)?.quantity || 0} onChange={e => update({ equipment: [...(draft.equipment || []).filter(entry => entry.name !== item.name), { name: item.name, quantity: Number(e.target.value) }] })} className={input} /></Field>)}</fieldset>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0142 — RequestDetails (logical-and)
Affected screens SCR-088, SCR-092. Source `src/App.tsx:546–546`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{error}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0143 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:560–560`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!selected.length
```
TRUE:
```tsx
{ setError('Choose at least one piece of equipment.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0144 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:562–564`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
invalidPeriod(data)
```
TRUE:
```tsx
{
      setError('Return date and time must be later than pickup date and time.'); return;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0145 — EquipmentRequestForm (ternary)
Affected screens SCR-087. Source `src/App.tsx:586–586`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
quantity
```
TRUE:
```tsx
'border-[#769d80] bg-[#edf4e8]'
```
ELSE:
```tsx
'border-[#dce5d7] bg-[#f8faf5]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0146 — EquipmentRequestForm (ternary)
Affected screens SCR-087. Source `src/App.tsx:601–601`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selected.length === 1
```
TRUE:
```tsx
''
```
ELSE:
```tsx
's'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0147 — EquipmentRequestForm (ternary)
Affected screens SCR-087. Source `src/App.tsx:601–601`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
units === 1
```
TRUE:
```tsx
''
```
ELSE:
```tsx
's'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0148 — EquipmentRequestForm (logical-and)
Affected screens SCR-087. Source `src/App.tsx:618–618`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">{error}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0149 — updateRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:649–649`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!selectedRequest
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0150 — updateRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:650–650`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === selectedRequest.index
```
TRUE:
```tsx
request
```
ELSE:
```tsx
item
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0151 — updateRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:655–655`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stored
```
TRUE:
```tsx
'Request updated on this device. No changes were sent to campus.'
```
ELSE:
```tsx
'Request updated for this session only. Device storage is unavailable.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0152 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:659–661`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(screen !== 'Personal requests' || Boolean(r.equipment) === (personalType === 'Equipment'))
    && `${r.name} ${r.venue}`.toLowerCase().includes(search.toLowerCase())
```
TRUE:
```tsx
(status === 'All requests' || r.status === status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0153 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:659–660`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(screen !== 'Personal requests' || Boolean(r.equipment) === (personalType === 'Equipment'))
```
TRUE:
```tsx
`${r.name} ${r.venue}`.toLowerCase().includes(search.toLowerCase())
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0154 — saveEquipmentRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:674–676`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stored
```
TRUE:
```tsx
'Equipment request saved on this device. Confirm availability and pickup arrangements with the managing office; nothing has been sent to campus.'
```
ELSE:
```tsx
'Equipment request added for this session only. Device storage is unavailable; nothing has been sent to campus.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0155 — submitRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/App.tsx:681–683`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
invalidPeriod(data)
```
TRUE:
```tsx
{
      setFacilityError('Activity end date and time must be later than the start date and time.'); return;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0156 — App (if)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:690–714`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isAuth
```
TRUE:
```tsx
return <main className="flex min-h-dvh items-center justify-center overflow-x-hidden bg-[#dce4d6] p-5 font-sans text-[#254633] md:p-12">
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
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0157 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:698–698`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'Welcome back!'
```
ELSE:
```tsx
'Create Account'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0158 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:699–699`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'Log in to manage your campus reservations.'
```
ELSE:
```tsx
'Enter your details to get started.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0159 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:701–701`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Create Account'
```
TRUE:
```tsx
<div className="grid grid-cols-2 gap-3"><Field label="First name"><input required autoComplete="given-name" className={input} /></Field><Field label="Last name"><input required autoComplete="family-name" className={input} /></Field></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0160 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:702–702`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'School Email'
```
ELSE:
```tsx
'Email'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0161 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:703–703`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showPassword
```
TRUE:
```tsx
'text'
```
ELSE:
```tsx
'password'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0162 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:703–703`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'current-password'
```
ELSE:
```tsx
'new-password'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0163 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:703–703`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showPassword
```
TRUE:
```tsx
'Hide'
```
ELSE:
```tsx
'Show'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0164 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:704–704`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Create Account'
```
TRUE:
```tsx
<><p className="text-xs text-slate-600">Use at least 8 characters.</p><Field label="Confirm Password"><input required minLength={8} type="password" autoComplete="new-password" placeholder="Confirm your password" className={input} onInput={e => { const target = e.currentTarget; const password = target.form?.elements.namedItem('password') as HTMLInputElement; target.setCustomValidity(password.value === target.value ? '' : 'Passwords must match.'); }} /></Field></>
```
ELSE:
```tsx
<div className="flex items-center justify-between gap-3 text-xs"><label className="flex min-h-11 items-center gap-2"><input type="checkbox" />Remember Me</label><button type="button" className="min-h-11" onClick={() => setNotice('Password recovery is not connected in this preview. Please contact your campus administrator.')}>Forgot Password?</button></div>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0165 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:704–704`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
password.value === target.value
```
TRUE:
```tsx
''
```
ELSE:
```tsx
'Passwords must match.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0166 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:705–705`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'LOGIN'
```
ELSE:
```tsx
'Create Account'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0167 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:707–707`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'New to Space Pass?'
```
ELSE:
```tsx
'Already have an account?'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0168 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:707–707`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'Create Account'
```
ELSE:
```tsx
'Login'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0169 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:707–707`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Login'
```
TRUE:
```tsx
'Create Account.'
```
ELSE:
```tsx
'Login.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0170 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:710–710`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
notice
```
TRUE:
```tsx
<p role="status" className="mt-4 rounded-lg bg-[#edf3e9] p-3 text-sm">{notice}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0171 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:716–716`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
menuOpen
```
TRUE:
```tsx
'flex'
```
ELSE:
```tsx
'hidden'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0172 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:719–719`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === label
```
TRUE:
```tsx
'bg-[#285e45] font-semibold text-white'
```
ELSE:
```tsx
'hover:bg-white/60'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0173 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:721–721`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === label
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'hover:bg-white/60'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0174 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:721–721`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
i
```
TRUE:
```tsx
'grid'
```
ELSE:
```tsx
'building'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0175 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:734–734`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Dashboard'
```
TRUE:
```tsx
'Good afternoon, Froydor!'
```
ELSE:
```tsx
screen
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0176 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:734–734`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Dashboard'
```
TRUE:
```tsx
'Here’s what’s happening with your spaces, equipment and requests.'
```
ELSE:
```tsx
'Your campus spaces, made simple.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0177 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:735–738`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen !== 'Calendar'
```
TRUE:
```tsx
<div className="flex flex-wrap items-center gap-3">
              <button className={button} onClick={() => navigate(screen === 'Facility Request' ? 'Dashboard' : 'Facility Request')}>{screen === 'Facility Request' ? 'Back to Dashboard' : '+ Facility Request'}</button>
              {(screen === 'Dashboard' || screen === 'Facility Request') && <button onClick={() => navigate('Equipment Request')} className={button}>+ Equipment Request</button>}
            </div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0178 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:736–736`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Facility Request'
```
TRUE:
```tsx
'Dashboard'
```
ELSE:
```tsx
'Facility Request'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0179 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:736–736`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Facility Request'
```
TRUE:
```tsx
'Back to Dashboard'
```
ELSE:
```tsx
'+ Facility Request'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0180 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:737–737`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(screen === 'Dashboard' || screen === 'Facility Request')
```
TRUE:
```tsx
<button onClick={() => navigate('Equipment Request')} className={button}>+ Equipment Request</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0181 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:740–740`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
notice
```
TRUE:
```tsx
<div role="status" className="mb-5 flex items-center justify-between gap-3 rounded-xl border border-[#b1c7b6] bg-[#edf4e9] p-4 text-sm">{notice}<button aria-label="Dismiss notification" onClick={() => setNotice('')} className="min-h-11 min-w-11 text-xl">×</button></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0182 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:741–741`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Equipment Request'
```
TRUE:
```tsx
<EquipmentRequestForm onSave={saveEquipmentRequest} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0183 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:742–778`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Dashboard'
```
TRUE:
```tsx
<>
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
          </>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0184 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:751–751`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.name === 'Student Leadership Forum'
```
TRUE:
```tsx
!item.equipment
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0185 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:753–754`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request?.status === 'For Review'
```
TRUE:
```tsx
1
```
ELSE:
```tsx
request && ['Approved', 'Rejected', 'Declined'].includes(request.status) ? 2 : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0186 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:754–754`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request && ['Approved', 'Rejected', 'Declined'].includes(request.status)
```
TRUE:
```tsx
2
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0187 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:754–754`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request
```
TRUE:
```tsx
['Approved', 'Rejected', 'Declined'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0188 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:768–768`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === stage
```
TRUE:
```tsx
'step'
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0189 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:769–769`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 1
```
TRUE:
```tsx
'justify-center text-center'
```
ELSE:
```tsx
index === 2 ? 'justify-end text-right' : ''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0190 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:769–769`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 2
```
TRUE:
```tsx
'justify-end text-right'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0191 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:769–769`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index <= stage
```
TRUE:
```tsx
'font-semibold'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0192 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:770–770`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index <= stage
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'border border-[#5c7c66] bg-white/70 text-[#294d38]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0193 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:770–770`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index < stage
```
TRUE:
```tsx
'✓'
```
ELSE:
```tsx
index + 1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0194 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(screen === 'Dashboard' || screen === 'Personal requests')
```
TRUE:
```tsx
<section className="rounded-[26px] bg-white p-5 shadow-sm md:p-7"><div className="mb-4 flex flex-wrap items-center justify-between gap-3"><div><h2 className="text-xl font-semibold">My reservation requests</h2><p className="mt-1 text-sm text-slate-600">Track your requests from submission to recorded decision.</p></div>{screen === 'Dashboard' ? <button onClick={() => navigate('Personal requests')} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm">View All</button> : <select aria-label="Filter by status" value={status} onChange={e => setStatus(e.target.value)} className="min-h-11 rounded-lg border border-[#bdcbbf] px-3 text-sm">{['All requests', 'For Review', 'Submitted'].map(x => <option key={x}>{x}</option>)}</select>}</div>{screen === 'Personal requests' && <PersonalRequestTabs requests={requests} selected={personalType} onChange={changePersonalTab} />}<div className="overflow-x-auto" role={screen === 'Personal requests' ? 'tabpanel' : undefined} id={screen === 'Personal requests' ? 'personal-request-panel' : undefined} aria-labelledby={screen === 'Personal requests' ? `personal-tab-${personalType}` : undefined}><table className="w-full min-w-[620px] text-left text-sm"><thead className="bg-[#edf3e8] text-xs text-[#536956]"><tr>{['REQUEST / ACTIVITY', 'VENUE', 'SCHEDULE', 'STATUS', ...(screen === 'Personal requests' ? ['ACTIONS'] : [])].map(x => <th key={x} className="px-4 py-3 font-medium">{x}</th>)}</tr></thead><tbody>{filtered.map((r, i) => <tr key={`${r.name}-${i}`} className="border-b border-[#dce4db] last:border-0"><td className="px-4 py-4 font-medium">{r.name}<span className="mt-1 block text-xs font-normal text-slate-600">SP-{String(requests.indexOf(r) + 238).padStart(4, '0')} · {r.equipment ? 'Equipment' : 'Facility'}</span></td><td className="px-4 py-4">{r.venue}</td><td className="px-4 py-4"><RequestSchedule request={r} /></td><td className="px-4 py-4"><span className={`whitespace-nowrap rounded-full px-3 py-1 text-xs font-medium ${r.status === 'Submitted' ? 'bg-[#285e45] text-white' : 'bg-[#dce9d8] text-[#285e45]'}`}>{r.status}</span></td>{screen === 'Personal requests' && <td className="px-4 py-4"><div className="flex gap-2"><button type="button" aria-label={`View ${r.name}`} onClick={e => openRequest(r, false, e.currentTarget)} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c]">View</button><button type="button" aria-label={`Edit ${r.name}`} onClick={e => openRequest(r, true, e.currentTarget)} className={button}>Edit</button></div></td>}</tr>)}</tbody></table>{!filtered.length && <p className="p-8 text-center text-sm text-slate-600">No requests match your search.</p>}</div></section>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0195 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Dashboard'
```
TRUE:
```tsx
<button onClick={() => navigate('Personal requests')} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm">View All</button>
```
ELSE:
```tsx
<select aria-label="Filter by status" value={status} onChange={e => setStatus(e.target.value)} className="min-h-11 rounded-lg border border-[#bdcbbf] px-3 text-sm">{['All requests', 'For Review', 'Submitted'].map(x => <option key={x}>{x}</option>)}</select>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0196 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
<PersonalRequestTabs requests={requests} selected={personalType} onChange={changePersonalTab} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0197 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
'tabpanel'
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0198 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
'personal-request-panel'
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0199 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
`personal-tab-${personalType}`
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0200 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
['ACTIONS']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0201 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
r.equipment
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0202 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
r.status === 'Submitted'
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'bg-[#dce9d8] text-[#285e45]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0203 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
<td className="px-4 py-4"><div className="flex gap-2"><button type="button" aria-label={`View ${r.name}`} onClick={e => openRequest(r, false, e.currentTarget)} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c]">View</button><button type="button" aria-label={`Edit ${r.name}`} onClick={e => openRequest(r, true, e.currentTarget)} className={button}>Edit</button></div></td>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0204 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:779–779`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!filtered.length
```
TRUE:
```tsx
<p className="p-8 text-center text-sm text-slate-600">No requests match your search.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0205 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:780–780`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests' && selectedRequest
```
TRUE:
```tsx
<RequestDetails key={selectedRequest.index} request={requests[selectedRequest.index]} editing={selectedRequest.editing} onEdit={() => setSelectedRequest({ ...selectedRequest, editing: true })} onClose={closeRequest} onSave={updateRequest} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0206 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:780–780`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Personal requests'
```
TRUE:
```tsx
selectedRequest
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0207 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:781–781`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Dashboard'
```
TRUE:
```tsx
<div className="mt-5 grid gap-5 xl:grid-cols-[1.1fr_1fr]"><section className="rounded-[26px] bg-white p-6"><h2 className="mb-5 text-xl font-semibold">Recent Updates</h2><div className="space-y-3">{[['Requirements', 'Digital Design Workshop · COMLAB-1', 'Proposal and facility form logged on 05 Oct.', 'Received'], ['Decision Recorded', 'Student Leadership Forum · ISSO', 'Official approval recorded by the office.', 'Approved'], ['Request', 'Basketball Training · Gym', 'Please submit your documents to ISSO.', 'Submitted']].map(([title, sub, text, tag]) => <div key={title} className="flex items-center gap-3 rounded-2xl border border-[#dce5d7] bg-[#f0f5eb] p-4"><Icon name={tag === 'Approved' ? 'check' : 'file'} className="h-7 w-7 text-[#618671]" /><div className="min-w-0 flex-1"><p className="text-sm font-semibold">{title}</p><p className="mt-1 text-xs text-slate-600">{sub}</p><p className="mt-1 text-xs leading-5 text-slate-600">{text}</p></div><span className="rounded-md bg-[#d7e5d8] px-2 py-1 text-xs font-medium">{tag}</span></div>)}</div></section><section className="rounded-[26px] bg-[#f0f5e9] p-6"><h2 className="text-xl font-semibold">Before Activity</h2><p className="mt-1 text-sm text-slate-600">A little preparation keeps your reservation on track.</p><div className="mt-5 space-y-4">{[['Check Availability', 'Browse the campus schedule and available equipment quantities.', 'Calendar'], ['Create Request', 'Add your activity, venue, person-in-charge and equipment.', 'Facility Request'], ['Submit manually', 'Bring your proposal and facility form to the appropriate office.', 'Reservation Guide']].map(([title, text, target], i) => <button key={title} onClick={() => navigate(target)} className="flex min-h-20 w-full items-center gap-4 rounded-full border-[6px] border-white bg-[#dce5d6] pr-5 text-left shadow-md"><span className={`flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-4xl font-semibold ${i === 0 ? 'bg-[#285e45] text-white' : 'bg-[#849c90] text-white'}`}>{i + 1}</span><span><b className="block text-sm">{title}</b><span className="mt-1 block text-xs leading-4 text-slate-600">{text}</span></span></button>)}</div><button onClick={() => navigate('Reservation Guide')} className="mt-3 min-h-11 w-full text-sm font-semibold">Read the Reservation Guide</button></section></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0208 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:781–781`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tag === 'Approved'
```
TRUE:
```tsx
'check'
```
ELSE:
```tsx
'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0209 — App (ternary)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:781–781`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
i === 0
```
TRUE:
```tsx
'bg-[#285e45] text-white'
```
ELSE:
```tsx
'bg-[#849c90] text-white'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0210 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:782–787`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Facility Request'
```
TRUE:
```tsx
<section className="mx-auto max-w-3xl rounded-[26px] bg-white p-7 shadow-sm"><h2 className="text-xl font-semibold">Activity details</h2><p className="mb-6 mt-2 text-sm text-slate-600">Plan your next campus activity. Requests are saved only on this device.</p>
            <div className="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#c5d6bf] bg-[#edf3e7] p-4">
              <div className="min-w-0 flex-1"><h3 className="text-sm font-semibold">Complete your activity setup</h3><p className="mt-1 text-sm leading-6 text-slate-600">Save your facility request before opening a separate equipment request.</p></div>
              <button type="button" onClick={() => navigate('Equipment Request')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-white px-5 text-sm font-semibold text-[#285e45] transition-colors hover:bg-[#dce9d8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2"><Icon name="file" />Need equipment?<Icon name="arrow" className="h-4 w-4" /></button>
            </div>
            <form onSubmit={submitRequest} className="grid gap-5 md:grid-cols-2"><div className="md:col-span-2"><Field label="Activity / event name"><input name="activity" required placeholder="e.g. Student Leadership Forum" className={input} /></Field></div><Field label="Venue"><select name="venue" className={input}>{venues.map(v => <option key={v}>{v}</option>)}</select></Field><RequestDates /><Field label="Start time"><input type="time" name="start" required className={input} /></Field><Field label="End time"><input type="time" name="end" required className={input} /></Field><Field label="Person-in-charge"><input name="contact" required placeholder="Full name" className={input} /></Field><Field label="Participants"><input name="participants" type="number" min="1" max="500" required placeholder="Number of participants" className={input} /></Field><div className="md:col-span-2"><Field label="Activity description"><textarea name="purpose" required rows={3} className={`${input} py-3`} placeholder="Tell us about your activity" /></Field></div>{facilityError && <p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{facilityError}</p>}<button className={`${button} md:col-span-2`}>Save Facility Request <Icon name="arrow" /></button></form></section>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0211 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:787–787`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
facilityError
```
TRUE:
```tsx
<p role="alert" className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 md:col-span-2">{facilityError}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0212 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:788–788`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Calendar'
```
TRUE:
```tsx
<CalendarView requests={requests} onCreate={() => navigate('Facility Request')} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0213 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:789–789`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Resources'
```
TRUE:
```tsx
<section className="rounded-[26px] bg-white p-7"><h2 className="mb-5 text-xl font-semibold">Reservation resources</h2>{['Facility Request Form', 'Activity Proposal Checklist', 'Equipment Guidelines', 'Office Directory'].map(x => <details key={x} className="border-b border-[#dbe4d6] py-4"><summary className="min-h-11 cursor-pointer text-base font-semibold">{x}</summary><p className="pb-4 text-sm leading-7 text-slate-600">Contact ISSO for AVR and gym reservations, or the COMLAB office for computer laboratory requests. Prepare your activity proposal, participant count and faculty adviser’s endorsement before visiting the office.</p></details>)}</section>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0214 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:790–790`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Reports'
```
TRUE:
```tsx
<RequestSummaryList requests={requests} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0215 — App (logical-and)
Affected screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091. Source `src/App.tsx:791–791`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
screen === 'Reservation Guide'
```
TRUE:
```tsx
<section className="rounded-[26px] bg-white p-7"><h2 className="text-xl font-semibold">Your reservation, step by step</h2>{[['Check availability', 'Review facilities and schedules before choosing a date.'], ['Create your request', 'Provide your activity, venue, time, participants and person-in-charge.'], ['Submit your documents', 'Bring your activity proposal and facility request form to ISSO or COMLAB.'], ['Wait for the recorded decision', 'The appropriate office reviews and approves your request. A saved request does not guarantee a reservation.']].map(([title, text], i) => <div key={title} className="mt-6 flex gap-4"><span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#dce7d5] font-semibold">{i + 1}</span><div><h3 className="font-semibold">{title}</h3><p className="mt-1 text-sm leading-6 text-slate-600">{text}</p></div></div>)}</section>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0216 — loadDemo (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:20–20`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
saved
```
TRUE:
```tsx
{ const parsed = JSON.parse(saved) as DemoState; if (Array.isArray(parsed.requests) && Array.isArray(parsed.resources) && Array.isArray(parsed.users)) state = parsed; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0217 — loadDemo (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:20–20`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
Array.isArray(parsed.requests) && Array.isArray(parsed.resources) && Array.isArray(parsed.users)
```
TRUE:
```tsx
state = parsed;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0218 — loadDemo (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:20–20`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
Array.isArray(parsed.requests) && Array.isArray(parsed.resources)
```
TRUE:
```tsx
Array.isArray(parsed.users)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0219 — loadDemo (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:20–20`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
Array.isArray(parsed.requests)
```
TRUE:
```tsx
Array.isArray(parsed.resources)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0220 — loadDemo (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:22–22`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Submitted', 'Pending Approval'].includes(request.status) && request.end < now
```
TRUE:
```tsx
{ ...request, status: 'Expired' }
```
ELSE:
```tsx
request
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0221 — loadDemo (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:22–22`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Submitted', 'Pending Approval'].includes(request.status)
```
TRUE:
```tsx
request.end < now
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0222 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:45–45`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
demoState === 'Empty Data'
```
TRUE:
```tsx
[]
```
ELSE:
```tsx
scoped
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0223 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:46–46`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.id === openId
```
TRUE:
```tsx
canSee(user, request, state.resources)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0224 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:47–47`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.role === role && (!item.userId || item.userId === user.id)
```
TRUE:
```tsx
(!item.requestId || scoped.some(request => request.id === item.requestId))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0225 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:47–47`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.role === role
```
TRUE:
```tsx
(!item.userId || item.userId === user.id)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0226 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:56–56`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Submitted', 'Pending Approval'].includes(request.status)
```
TRUE:
```tsx
request.end < now
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0227 — SpacePass (if)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:57–57`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!expired.length
```
TRUE:
```tsx
return previous;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0228 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:58–58`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
expired.some(item => item.id === request.id)
```
TRUE:
```tsx
{ ...request, status: 'Expired' }
```
ELSE:
```tsx
request
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0229 — enterRole (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.role === next
```
TRUE:
```tsx
item.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0230 — enterRole (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:74–74`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!account
```
TRUE:
```tsx
{ setNotice(`No active demo account for ${next}. Use User Management to activate one.`); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0231 — enterRole (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:75–75`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(next) || !managers.includes(next)
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0232 — updateRecord (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:80–84`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.linkedId
```
TRUE:
```tsx
{
        const child = previous.requests.find(item => item.id === request.linkedId);
        if (child) updates.push({ ...child, items: request.items.map(item => ({ ...item })), status: request.status, rejection: request.rejection, rejectingRole: request.rejectingRole, revision: request.revision, cancellation: request.cancellation,
          approvals: Object.fromEntries(Object.entries(request.approvals).map(([key, record]) => [key, { ...record, documents: [child.id] }])) });
      }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0233 — updateRecord (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:82–83`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
child
```
TRUE:
```tsx
updates.push({ ...child, items: request.items.map(item => ({ ...item })), status: request.status, rejection: request.rejection, rejectingRole: request.rejectingRole, revision: request.revision, cancellation: request.cancellation,
          approvals: Object.fromEntries(Object.entries(request.approvals).map(([key, record]) => [key, { ...record, documents: [child.id] }])) });
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0234 — updateRecord (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:85–88`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
{
        const parent = previous.requests.find(item => item.id === request.parentId);
        if (parent) updates.push({ ...parent, items: request.status === 'Cancelled' ? [] : request.items.map(item => ({ ...item })) });
      }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0235 — updateRecord (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
parent
```
TRUE:
```tsx
updates.push({ ...parent, items: request.status === 'Cancelled' ? [] : request.items.map(item => ({ ...item })) });
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0236 — updateRecord (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Cancelled'
```
TRUE:
```tsx
[]
```
ELSE:
```tsx
request.items.map(item => ({ ...item }))
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0237 — updateRecord (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:91–91`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Pending Approval', 'Submitted'].includes(request.status)
```
TRUE:
```tsx
(currentStage(request, previous.resources)?.roles || []).map(nextRole => ({ id: `next-${nextRole}-${Date.now()}`, role: nextRole, title: 'Request ready for your review', text: `${request.id} · ${request.title}`, requestId: request.id, time: new Date().toISOString(), read: false }))
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0238 — saveRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:97–97`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!requesters.includes(role)
```
TRUE:
```tsx
{ setNotice('Unauthorized action: only Students and Advisers submit ordinary requests.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0239 — saveRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:98–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing && !canEdit(user, editing)
```
TRUE:
```tsx
{ setNotice('Unauthorized action: this request is locked.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0240 — saveRequest (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:98–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing
```
TRUE:
```tsx
!canEdit(user, editing)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0241 — saveRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:99–99`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
demoState === 'Failed Submission'
```
TRUE:
```tsx
{ setNotice('Simulated submission failure. Nothing was saved; your form remains available to retry.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0242 — saveRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:101–106`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser' && request.type === 'Facility' && request.status !== 'Draft'
```
TRUE:
```tsx
{
      const endorsement = workflow(request, state.resources).find(stage => stage.roles.includes('Adviser'));
      if (endorsement) next.approvals = { ...request.approvals, [approvalKey(endorsement, 'Adviser')]: {
        role, name: user.name, time: new Date().toISOString(), remarks: 'Applicable self-endorsement recorded with submission consent.', documents: [request.id], signature: request.signature || 'Demo consent',
      } };
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0243 — saveRequest (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:101–101`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser' && request.type === 'Facility'
```
TRUE:
```tsx
request.status !== 'Draft'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0244 — saveRequest (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:101–101`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser'
```
TRUE:
```tsx
request.type === 'Facility'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0245 — saveRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:103–105`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
endorsement
```
TRUE:
```tsx
next.approvals = { ...request.approvals, [approvalKey(endorsement, 'Adviser')]: {
        role, name: user.name, time: new Date().toISOString(), remarks: 'Applicable self-endorsement recorded with submission consent.', documents: [request.id], signature: request.signature || 'Demo consent',
      } };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0246 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:107–107`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.type === 'Facility' && next.items.length
```
TRUE:
```tsx
next.linkedId || `${next.id}-EQ`
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0247 — saveRequest (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:107–107`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.type === 'Facility'
```
TRUE:
```tsx
next.items.length
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0248 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:109–109`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing
```
TRUE:
```tsx
'Request revised'
```
ELSE:
```tsx
'Request saved'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0249 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:110–110`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
linkedId
```
TRUE:
```tsx
{ ...next, id: linkedId, type: 'Equipment', parentId: next.id, linkedId: undefined, loi: undefined, loiData: undefined }
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0250 — saveRequest (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.id !== next.id
```
TRUE:
```tsx
item.parentId !== next.id
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0251 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.parentId && item.id === next.parentId
```
TRUE:
```tsx
{ ...item, items: next.items, start: next.start, end: next.end }
```
ELSE:
```tsx
item
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0252 — saveRequest (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.parentId
```
TRUE:
```tsx
item.id === next.parentId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0253 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
child
```
TRUE:
```tsx
[child]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0254 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:112–112`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.status === 'Draft'
```
TRUE:
```tsx
'Draft saved'
```
ELSE:
```tsx
'Request submitted · demo'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0255 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:113–113`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.status !== 'Draft'
```
TRUE:
```tsx
(currentStage(next, previous.resources)?.roles || []).map(nextRole => ({ id: `submitted-${nextRole}-${Date.now()}`, role: nextRole, title: 'New request for review', text: `${next.title} · ${next.id}`, requestId: next.id, time: new Date().toISOString(), read: false }))
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0256 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:116–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Student'
```
TRUE:
```tsx
'My Requests'
```
ELSE:
```tsx
'Request History'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0257 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:117–117`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.status === 'Draft'
```
TRUE:
```tsx
'Draft'
```
ELSE:
```tsx
'Request and consent preview'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0258 — saveRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:117–117`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
linkedId
```
TRUE:
```tsx
` with separate linked document ${linkedId}`
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0259 — editRequest (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:120–120`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!canEdit(user, request)
```
TRUE:
```tsx
{ setNotice('Editing is locked. An authorized revision or appeal resolution is required.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0260 — editRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:121–121`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
'FACI Request'
```
ELSE:
```tsx
request.type === 'Service' ? 'New Service Request' : 'Equipment Request'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0261 — editRequest (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:121–121`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
'New Service Request'
```
ELSE:
```tsx
'Equipment Request'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0262 — requestAction (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:124–124`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'edit'
```
TRUE:
```tsx
{ editRequest(request); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0263 — requestAction (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:125–125`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'popup'
```
TRUE:
```tsx
{ setNotice('Allow pop-ups for this app to open the PDF preview.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0264 — confirmApproval (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:129–129`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!action
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0265 — confirmApproval (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:131–131`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request || !canApprove(user, request, state.resources)
```
TRUE:
```tsx
{ setNotice('Unauthorized action: this is not your current approval stage.'); setAction(null); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0266 — confirmApproval (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:139–139`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
workflow(next, state.resources).every(item => stageComplete(next, item))
```
TRUE:
```tsx
'Approved'
```
ELSE:
```tsx
'Pending Approval'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0267 — confirmApproval (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:140–140`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.status === 'Approved'
```
TRUE:
```tsx
'Fully approved · demo'
```
ELSE:
```tsx
'Approval recorded · demo'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0268 — signingDocuments (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:144–144`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(role === 'VPAA' || role === 'Dean' && request.classification === 'Non-Academic') && request.type === 'Facility'
```
TRUE:
```tsx
[`${request.id} · Letter of Intent`]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0269 — signingDocuments (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:144–144`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(role === 'VPAA' || role === 'Dean' && request.classification === 'Non-Academic')
```
TRUE:
```tsx
request.type === 'Facility'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0270 — signingDocuments (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:144–144`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Dean'
```
TRUE:
```tsx
request.classification === 'Non-Academic'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0271 — signingDocuments (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:145–145`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.linkedId && (role === 'VPA' || managers.includes(role))
```
TRUE:
```tsx
[`${request.linkedId} · Linked Equipment Request Form${role !== 'VPA' ? ` · Assigned items only: ${request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role).map(item => state.resources.find(resource => resource.id === item.resourceId)?.name).join(', ')}` : ''}`]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0272 — signingDocuments (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:145–145`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.linkedId
```
TRUE:
```tsx
(role === 'VPA' || managers.includes(role))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0273 — signingDocuments (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:145–145`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role !== 'VPA'
```
TRUE:
```tsx
` · Assigned items only: ${request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role).map(item => state.resources.find(resource => resource.id === item.resourceId)?.name).join(', ')}`
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0274 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:148–148`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!action
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0275 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:151–151`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request || !canSee(user, request, state.resources)
```
TRUE:
```tsx
{ setAction(null); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0276 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:154–154`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['reject', 'revision'].includes(name) && !canApprove(user, request, state.resources)
```
TRUE:
```tsx
{ setNotice('Unauthorized approval action.'); setAction(null); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0277 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:154–154`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['reject', 'revision'].includes(name)
```
TRUE:
```tsx
!canApprove(user, request, state.resources)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0278 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:155–155`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'classify' && !(role === 'Adviser' && request.type === 'Facility' && request.department === user.department && ['Submitted', 'Pending Approval'].includes(request.status))
```
TRUE:
```tsx
{ setNotice('Unauthorized classification correction.'); setAction(null); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0279 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:155–155`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'classify'
```
TRUE:
```tsx
!(role === 'Adviser' && request.type === 'Facility' && request.department === user.department && ['Submitted', 'Pending Approval'].includes(request.status))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0280 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:155–155`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser' && request.type === 'Facility' && request.department === user.department
```
TRUE:
```tsx
['Submitted', 'Pending Approval'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0281 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:155–155`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser' && request.type === 'Facility'
```
TRUE:
```tsx
request.department === user.department
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0282 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:155–155`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser'
```
TRUE:
```tsx
request.type === 'Facility'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0283 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:156–156`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'reject'
```
TRUE:
```tsx
next = { ...next, status: 'Rejected', rejection: reason, rejectingRole: role };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0284 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:157–157`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'revision'
```
TRUE:
```tsx
next = { ...next, status: 'Returned for Revision', revision: reason };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0285 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:158–158`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'classify' && role === 'Adviser'
```
TRUE:
```tsx
next = { ...next, classification: request.classification === 'Academic' ? 'Non-Academic' : 'Academic', remarks: reason };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0286 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:158–158`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'classify'
```
TRUE:
```tsx
role === 'Adviser'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0287 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:158–158`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.classification === 'Academic'
```
TRUE:
```tsx
'Non-Academic'
```
ELSE:
```tsx
'Academic'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0288 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:159–159`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'cancel' && own && !request.items.some(item => item.released > item.returned + (item.lost || 0)) && ['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision'].includes(request.status)
```
TRUE:
```tsx
next = { ...next, status: 'Cancelled', cancellation: reason };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0289 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:159–159`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'cancel' && own && !request.items.some(item => item.released > item.returned + (item.lost || 0))
```
TRUE:
```tsx
['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0290 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:159–159`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'cancel' && own
```
TRUE:
```tsx
!request.items.some(item => item.released > item.returned + (item.lost || 0))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0291 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:159–159`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'cancel'
```
TRUE:
```tsx
own
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0292 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:160–160`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'revoke' && request.status === 'Approved' && Object.values(request.approvals).some(approval => approval.role === role)
```
TRUE:
```tsx
next = { ...next, status: 'Revoked', cancellation: reason };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0293 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:160–160`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'revoke' && request.status === 'Approved'
```
TRUE:
```tsx
Object.values(request.approvals).some(approval => approval.role === role)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0294 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:160–160`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'revoke'
```
TRUE:
```tsx
request.status === 'Approved'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0295 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:161–161`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'appeal' && own && request.status === 'Rejected'
```
TRUE:
```tsx
next = { ...next, status: 'Appeal Pending', appeals: [...request.appeals, { reason, time: new Date().toISOString(), status: 'Pending' }] };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0296 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:161–161`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'appeal' && own
```
TRUE:
```tsx
request.status === 'Rejected'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0297 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:161–161`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'appeal'
```
TRUE:
```tsx
own
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0298 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:162–163`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['appeal-authorize', 'appeal-deny'].includes(name) && request.status === 'Appeal Pending' && role === request.rejectingRole
```
TRUE:
```tsx
next = { ...next, status: name === 'appeal-authorize' ? 'Returned for Revision' : 'Rejected', revision: name === 'appeal-authorize' ? reason : next.revision,
      appeals: request.appeals.map((appeal, index) => index === request.appeals.length - 1 ? { ...appeal, status: name === 'appeal-authorize' ? 'Revision Authorized' : 'Denied', resolution: reason, reviewer: user.name } : appeal) };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0299 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['appeal-authorize', 'appeal-deny'].includes(name) && request.status === 'Appeal Pending'
```
TRUE:
```tsx
role === request.rejectingRole
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0300 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['appeal-authorize', 'appeal-deny'].includes(name)
```
TRUE:
```tsx
request.status === 'Appeal Pending'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0301 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'appeal-authorize'
```
TRUE:
```tsx
'Returned for Revision'
```
ELSE:
```tsx
'Rejected'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0302 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:162–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'appeal-authorize'
```
TRUE:
```tsx
reason
```
ELSE:
```tsx
next.revision
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0303 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:163–163`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === request.appeals.length - 1
```
TRUE:
```tsx
{ ...appeal, status: name === 'appeal-authorize' ? 'Revision Authorized' : 'Denied', resolution: reason, reviewer: user.name }
```
ELSE:
```tsx
appeal
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0304 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:163–163`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'appeal-authorize'
```
TRUE:
```tsx
'Revision Authorized'
```
ELSE:
```tsx
'Denied'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0305 — confirmReason (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:164–164`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'complete' && role === 'ISSO Lights and Sounds Personnel' && request.type === 'Service'
```
TRUE:
```tsx
next = { ...next, status: 'Completed', remarks: reason };
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0306 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:164–164`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'complete' && role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
request.type === 'Service'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0307 — confirmReason (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:164–164`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'complete'
```
TRUE:
```tsx
role === 'ISSO Lights and Sounds Personnel'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0308 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:165–165`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
name === 'classify'
```
TRUE:
```tsx
`Classification corrected to ${next.classification}${next.classification === 'Academic' ? ' · redirected to VPAA' : ''}`
```
ELSE:
```tsx
name.replace(/-/g, ' ')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0309 — confirmReason (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:165–165`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
next.classification === 'Academic'
```
TRUE:
```tsx
' · redirected to VPAA'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0310 — markRead (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:168–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
notifications.some(notification => notification.id === item.id) && (!id || item.id === id)
```
TRUE:
```tsx
{ ...item, read: true }
```
ELSE:
```tsx
item
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0311 — markRead (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:168–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
notifications.some(notification => notification.id === item.id)
```
TRUE:
```tsx
(!id || item.id === id)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0312 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:171–171`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
managers.includes(role)
```
TRUE:
```tsx
[...(['COMLAB', 'ISSO'].includes(role) ? ['Facility'] : []), 'Equipment', ...(role === 'ISSO Lights and Sounds Personnel' ? ['Service'] : [])]
```
ELSE:
```tsx
['Facility']
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0313 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:171–171`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
['Facility']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0314 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:171–171`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
['Service']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0315 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:172–172`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
modes.includes(scheduleMode)
```
TRUE:
```tsx
scheduleMode
```
ELSE:
```tsx
modes[0]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0316 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:173–173`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === mode
```
TRUE:
```tsx
(!managers.includes(role) || resource.owner === role)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0317 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:174–175`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request.parentId && !['Draft', 'Rejected', 'Cancelled', 'Revoked', 'Expired', 'Returned for Revision', 'Appeal Pending'].includes(request.status)
```
TRUE:
```tsx
(mode === 'Facility' ? request.type === 'Facility' : mode === 'Service' ? request.type === 'Service' : request.items.some(item => allowedResources.some(resource => resource.id === item.resourceId)))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0318 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:174–174`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request.parentId
```
TRUE:
```tsx
!['Draft', 'Rejected', 'Cancelled', 'Revoked', 'Expired', 'Returned for Revision', 'Appeal Pending'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0319 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:175–175`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Facility'
```
TRUE:
```tsx
request.type === 'Facility'
```
ELSE:
```tsx
mode === 'Service' ? request.type === 'Service' : request.items.some(item => allowedResources.some(resource => resource.id === item.resourceId))
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0320 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:175–175`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Service'
```
TRUE:
```tsx
request.type === 'Service'
```
ELSE:
```tsx
request.items.some(item => allowedResources.some(resource => resource.id === item.resourceId))
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0321 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:176–176`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
calendarStatus === 'Institutional priority'
```
TRUE:
```tsx
request.priority
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0322 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:176–176`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
calendarStatus === 'Unavailable'
```
TRUE:
```tsx
request.scheduleKind === 'Unavailable'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0323 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:176–176`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
calendarStatus === 'Confirmed'
```
TRUE:
```tsx
request.status === 'Approved'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0324 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:176–176`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
calendarStatus === 'Temporary reservation'
```
TRUE:
```tsx
['Submitted', 'Pending Approval'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0325 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:178–180`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Facility'
```
TRUE:
```tsx
allowedResources.filter(resource => resource.id === request.facilityId)
```
ELSE:
```tsx
mode === 'Service' ? allowedResources.filter(resource => resource.id === request.serviceId)
          : allowedResources.filter(resource => request.items.some(item => item.resourceId === resource.id))
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0326 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:179–180`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Service'
```
TRUE:
```tsx
allowedResources.filter(resource => resource.id === request.serviceId)
```
ELSE:
```tsx
allowedResources.filter(resource => request.items.some(item => item.resourceId === resource.id))
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0327 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:182–182`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
canSee(user, request, state.resources)
```
TRUE:
```tsx
`${request.scheduleKind ? request.scheduleKind.toUpperCase() + ' · ' : ''}${request.title} · ${request.status}`
```
ELSE:
```tsx
`Reserved campus activity · ${request.status}`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0328 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:182–182`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.scheduleKind
```
TRUE:
```tsx
request.scheduleKind.toUpperCase() + ' · '
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0329 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:183–183`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Approved' || request.status === 'Completed'
```
TRUE:
```tsx
'Confirmed'
```
ELSE:
```tsx
'Temporarily reserved'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0330 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:184–184`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
canSee(user, request, state.resources)
```
TRUE:
```tsx
request.purpose
```
ELSE:
```tsx
'Activity details are private.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0331 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:188–188`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
modes.length > 1
```
TRUE:
```tsx
<Tabs values={modes} value={mode} onChange={setScheduleMode} label="Schedule resource type" />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0332 — calendar (logical-and)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:190–190`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
<button className={primary} onClick={() => setPriority(true)}>Priority / Unavailable Period</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0333 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:193–193`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Facility'
```
TRUE:
```tsx
'Facilities'
```
ELSE:
```tsx
mode === 'Service' ? 'Services' : 'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0334 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:193–193`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Service'
```
TRUE:
```tsx
'Services'
```
ELSE:
```tsx
'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0335 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:193–193`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
requesters.includes(role)
```
TRUE:
```tsx
navigate(mode === 'Facility' ? 'FACI Request' : 'Equipment Request')
```
ELSE:
```tsx
setNotice('Ordinary requests are submitted by Students and Advisers. Use the authorized scheduling tools for institutional priorities.')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0336 — calendar (ternary)
Affected screens SCR-034, SCR-035, SCR-036, SCR-037. Source `src/SpacePass.tsx:193–193`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
mode === 'Facility'
```
TRUE:
```tsx
'FACI Request'
```
ELSE:
```tsx
'Equipment Request'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0337 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:198–198`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.end >= new Date().toISOString().slice(0, 16)
```
TRUE:
```tsx
['Approved', 'Pending Approval', 'Submitted'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0338 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:199–199`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.owner === role
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0339 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:200–204`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'System Administrator'
```
TRUE:
```tsx
[['Total Users', state.users.length], ['Active Users', state.users.filter(item => item.active).length], ['Students', state.users.filter(item => item.role === 'Student').length], ['Personnel', state.users.filter(item => item.role !== 'Student').length],
        ['Inactive Users', state.users.filter(item => !item.active).length], ['Facility Requests', records.filter(item => item.type === 'Facility').length], ['Equipment Requests', records.filter(item => item.type === 'Equipment').length], ['Audit Events', state.logs.length]]
```
ELSE:
```tsx
managers.includes(role) ? [['Pending Reviews', pending.length], ['Available Resources', available.length], ['Borrowed Units', available.reduce((sum, resource) => sum + stock(resource, state.requests).borrowed, 0)], ['Overdue Items', records.flatMap(request => request.end < new Date().toISOString().slice(0, 16) ? request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role && item.released > item.returned) : []).length]]
        : [['Total Requests', ownRecords.length], [role === 'Student' ? 'Pending Requests' : role === 'VPA' ? 'Pending Final Approvals' : role === 'Adviser' ? 'Pending Endorsements' : 'Pending Approvals', role === 'Student' ? ownPending.length : pending.length], ['Approved Requests', ownRecords.filter(item => item.status === 'Approved').length], ['Rejected Requests', ownRecords.filter(item => item.status === 'Rejected').length]]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0340 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:203–204`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
managers.includes(role)
```
TRUE:
```tsx
[['Pending Reviews', pending.length], ['Available Resources', available.length], ['Borrowed Units', available.reduce((sum, resource) => sum + stock(resource, state.requests).borrowed, 0)], ['Overdue Items', records.flatMap(request => request.end < new Date().toISOString().slice(0, 16) ? request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role && item.released > item.returned) : []).length]]
```
ELSE:
```tsx
[['Total Requests', ownRecords.length], [role === 'Student' ? 'Pending Requests' : role === 'VPA' ? 'Pending Final Approvals' : role === 'Adviser' ? 'Pending Endorsements' : 'Pending Approvals', role === 'Student' ? ownPending.length : pending.length], ['Approved Requests', ownRecords.filter(item => item.status === 'Approved').length], ['Rejected Requests', ownRecords.filter(item => item.status === 'Rejected').length]]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0341 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:203–203`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.end < new Date().toISOString().slice(0, 16)
```
TRUE:
```tsx
request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === role && item.released > item.returned)
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0342 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:203–203`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
state.resources.find(resource => resource.id === item.resourceId)?.owner === role
```
TRUE:
```tsx
item.released > item.returned
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0343 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:204–204`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Student'
```
TRUE:
```tsx
'Pending Requests'
```
ELSE:
```tsx
role === 'VPA' ? 'Pending Final Approvals' : role === 'Adviser' ? 'Pending Endorsements' : 'Pending Approvals'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0344 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:204–204`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'VPA'
```
TRUE:
```tsx
'Pending Final Approvals'
```
ELSE:
```tsx
role === 'Adviser' ? 'Pending Endorsements' : 'Pending Approvals'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0345 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:204–204`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser'
```
TRUE:
```tsx
'Pending Endorsements'
```
ELSE:
```tsx
'Pending Approvals'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0346 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:204–204`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Student'
```
TRUE:
```tsx
ownPending.length
```
ELSE:
```tsx
pending.length
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0347 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:206–206`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
upcoming[0] && role !== 'System Administrator'
```
TRUE:
```tsx
<section className="flex flex-wrap items-center justify-between gap-5 rounded-[26px] border border-l-[3px] border-[#d4ded0] border-l-[#8da591] bg-[#fcfdf9] p-6 shadow-sm shadow-[#285e45]/5 md:p-8"><div><p className="text-xs font-semibold uppercase tracking-wider">Upcoming {upcoming[0].status === 'Approved' ? 'approved activity' : 'activity · pending approval'}</p><h2 className="mt-3 text-2xl font-semibold">{upcoming[0].title}</h2><p className="mt-2 text-sm">{upcoming[0].start.replace('T', ' ')} · {state.resources.find(resource => resource.id === upcoming[0].facilityId)?.name || 'Equipment request'}</p><div className="mt-3"></div></div><button className={`${primary} ml-auto rounded-full`} onClick={() => setOpenId(upcoming[0].id)}>View Request <Icon name="arrow" /></button><div className="rounded-2xl bg-white px-6 py-4 text-center"><p className="text-xs font-semibold">{new Date(upcoming[0].start).toLocaleDateString('en-US', { month: 'long' }).toUpperCase()}</p><p className="text-3xl font-semibold">{new Date(upcoming[0].start).getDate()}</p></div><div className="w-full min-w-0 border-t border-[#91aa94] pt-5"><ApprovalProgress request={upcoming[0]} resources={state.resources} users={state.users} compact /></div></section>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0348 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:206–206`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
upcoming[0]
```
TRUE:
```tsx
role !== 'System Administrator'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0349 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:206–206`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
upcoming[0].status === 'Approved'
```
TRUE:
```tsx
'approved activity'
```
ELSE:
```tsx
'activity · pending approval'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0350 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:208–219`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'System Administrator'
```
TRUE:
```tsx
<Card title="Recent account & system activity"><DataTable columns={['User', 'Action', 'Record', 'Time']} rows={state.logs.slice(0, 6).map(log => [log.user, log.action, log.record, new Date(log.time).toLocaleString()])} /></Card>
```
ELSE:
```tsx
<>
          <div className="grid gap-5 xl:grid-cols-2"><Card title={role === 'Student' ? 'Recent requests' : 'Recent approval activity'} action={<button className={secondary} onClick={() => navigate(role === 'Student' ? 'My Requests' : 'Request History')}>View all</button>}><div className="space-y-3">{ownRecords.slice(0, 4).map(request => <article key={request.id} className="rounded-xl border border-[#dce5d7] bg-[#f6f8f2] p-4">
              <button onClick={() => setOpenId(request.id)} className="mb-3 flex min-h-11 w-full items-center justify-between gap-3 rounded-lg text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c]"><span className="min-w-0 text-sm font-semibold">{request.title}<span className="mt-1 block text-xs font-normal text-slate-600">{request.id}</span></span><Icon name="arrow" /></button>
              <ApprovalProgress request={request} resources={state.resources} users={state.users} compact />
            </article>)}</div></Card>
            <Card title="Recent notifications" action={<button className={secondary} onClick={() => navigate('Notifications')}>View all</button>}>{notifications.slice(0, 3).map(item => <div key={item.id} className="mb-3 rounded-xl bg-[#f0f5e9] p-4"><p className="text-sm font-semibold">{item.title}</p><p className="mt-1 text-sm leading-6 text-slate-600">{item.text}</p></div>)}{!notifications.length && <p className="text-sm text-slate-600">No notifications for this account.</p>}</Card></div>
          {['Dean', 'VPAA'].includes(role) && <SummaryCards items={[[`Pending ${role === 'VPAA' ? 'Academic ' : ''}LOI Reviews`, pending.filter(request => request.type === 'Facility' && Boolean(request.loi)).length], ['Department Activities', upcoming.length], ['Approved LOI Records', ownRecords.filter(request => Object.values(request.approvals).some(approval => approval.role === role && approval.documents.some(document => document.includes('Intent')))).length], ['Upcoming Activities', upcoming.length]]} />}
          {role === 'ISSO Lights and Sounds Personnel' && <SummaryCards items={[[ 'Pending Technical Services', records.filter(request => request.type === 'Service' && request.status === 'Pending Approval').length], ['Scheduled Services', records.filter(request => request.type === 'Service' && request.status === 'Approved').length], ['Completed Services', records.filter(request => request.type === 'Service' && request.status === 'Completed').length], ['Available Service Types', state.resources.filter(resource => resource.kind === 'Service' && resource.active).length]]} />}
          <Card title="Upcoming activities"><DataTable columns={['Activity', 'Start', 'End', 'Status']} rows={upcoming.slice(0, 6).map(request => [request.title, request.start.replace('T', ' '), request.end.replace('T', ' '), <Badge value={request.status} />])} /></Card>
          <Card title={managers.includes(role) && !['COMLAB', 'ISSO'].includes(role) ? 'Equipment reservation schedule' : 'Facility availability calendar'} description="See temporary and confirmed reservations; the calendar does not imply live availability." action={<button className={secondary} onClick={() => navigate(managers.includes(role) ? 'Schedule' : 'Calendar')}>Open calendar</button>}><p className="text-sm leading-7 text-slate-600">Plan activities 4–7 days ahead. Submitted requests reserve their time slots temporarily; only fully approved facilities are eligible for Google Calendar synchronization.</p><details className="mt-4"><summary className="min-h-11 cursor-pointer py-3 text-sm font-semibold">Show calendar preview</summary><div className="mt-4">{calendar()}</div></details></Card>
        </>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0351 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:210–210`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Student'
```
TRUE:
```tsx
'Recent requests'
```
ELSE:
```tsx
'Recent approval activity'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0352 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:210–210`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Student'
```
TRUE:
```tsx
'My Requests'
```
ELSE:
```tsx
'Request History'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0353 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:214–214`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!notifications.length
```
TRUE:
```tsx
<p className="text-sm text-slate-600">No notifications for this account.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0354 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:215–215`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Dean', 'VPAA'].includes(role)
```
TRUE:
```tsx
<SummaryCards items={[[`Pending ${role === 'VPAA' ? 'Academic ' : ''}LOI Reviews`, pending.filter(request => request.type === 'Facility' && Boolean(request.loi)).length], ['Department Activities', upcoming.length], ['Approved LOI Records', ownRecords.filter(request => Object.values(request.approvals).some(approval => approval.role === role && approval.documents.some(document => document.includes('Intent')))).length], ['Upcoming Activities', upcoming.length]]} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0355 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:215–215`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'VPAA'
```
TRUE:
```tsx
'Academic '
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0356 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:215–215`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
Boolean(request.loi)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0357 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:215–215`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
approval.role === role
```
TRUE:
```tsx
approval.documents.some(document => document.includes('Intent'))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0358 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:216–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
<SummaryCards items={[[ 'Pending Technical Services', records.filter(request => request.type === 'Service' && request.status === 'Pending Approval').length], ['Scheduled Services', records.filter(request => request.type === 'Service' && request.status === 'Approved').length], ['Completed Services', records.filter(request => request.type === 'Service' && request.status === 'Completed').length], ['Available Service Types', state.resources.filter(resource => resource.kind === 'Service' && resource.active).length]]} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0359 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:216–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
request.status === 'Pending Approval'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0360 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:216–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
request.status === 'Approved'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0361 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:216–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
request.status === 'Completed'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0362 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:216–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0363 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:218–218`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
managers.includes(role) && !['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
'Equipment reservation schedule'
```
ELSE:
```tsx
'Facility availability calendar'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0364 — dashboard (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:218–218`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
managers.includes(role)
```
TRUE:
```tsx
!['COMLAB', 'ISSO'].includes(role)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0365 — dashboard (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017. Source `src/SpacePass.tsx:218–218`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
managers.includes(role)
```
TRUE:
```tsx
'Schedule'
```
ELSE:
```tsx
'Calendar'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0366 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:223–223`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selectedRequest
```
TRUE:
```tsx
return <RequestDetail request={selectedRequest} state={state} user={user} onAction={requestAction} onBack={() => setOpenId('')} />;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0367 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:224–224`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
openId
```
TRUE:
```tsx
return <Notice error>Unauthorized action: this account cannot access the selected request.</Notice>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0368 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:225–225`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Dashboard'
```
TRUE:
```tsx
return dashboard();
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0369 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:226–229`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['FACI Request', 'Equipment Request', 'New Service Request'].includes(page)
```
TRUE:
```tsx
{
      if (!requesters.includes(role)) return <Notice error>Only Students and Advisers may submit ordinary requests.</Notice>;
      return <div className="space-y-5">{page === 'Equipment Request' && !editing && <Card title="Equipment or technical support?" description="Sound and Light can be requested as physical resources or separate technical services. Service assignments do not consume physical stock." action={<button className={secondary} onClick={() => navigate('New Service Request')}>Request Technical Service</button>}><p className="text-sm text-slate-600">Use the equipment form below for physical borrowing, or open a service request for setup and operation support.</p></Card>}<RequestForm key={editing?.id || page} type={page === 'FACI Request' ? 'Facility' : page === 'New Service Request' ? 'Service' : 'Equipment'} state={state} user={user} existing={editing} onSave={saveRequest} onCancel={() => navigate('Dashboard')} /></div>;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0370 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!requesters.includes(role)
```
TRUE:
```tsx
return <Notice error>Only Students and Advisers may submit ordinary requests.</Notice>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0371 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:228–228`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Equipment Request' && !editing
```
TRUE:
```tsx
<Card title="Equipment or technical support?" description="Sound and Light can be requested as physical resources or separate technical services. Service assignments do not consume physical stock." action={<button className={secondary} onClick={() => navigate('New Service Request')}>Request Technical Service</button>}><p className="text-sm text-slate-600">Use the equipment form below for physical borrowing, or open a service request for setup and operation support.</p></Card>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0372 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:228–228`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Equipment Request'
```
TRUE:
```tsx
!editing
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0373 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:228–228`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'FACI Request'
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
page === 'New Service Request' ? 'Service' : 'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0374 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:228–228`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'New Service Request'
```
TRUE:
```tsx
'Service'
```
ELSE:
```tsx
'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0375 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:230–230`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Reports' || page === 'System Reports'
```
TRUE:
```tsx
return <Reports records={records} state={state} user={user} />;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0376 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:231–231`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Calendar' || page === 'Schedule'
```
TRUE:
```tsx
return calendar();
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0377 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:232–232`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Profile Settings', 'Signature Settings', 'Change Password'].includes(page)
```
TRUE:
```tsx
return <AccountSettings key={`${page}-${user.id}`} page={page} user={user} state={state} onUser={next => mutate('Profile updated', next.id, previous => ({ ...previous, users: previous.users.map(item => item.id === next.id ? next : item) }))} onSignature={signature => mutate('Signature preview uploaded', user.id, previous => ({ ...previous, signatures: { ...previous.signatures, [user.id]: signature } }))} onSettings={values => mutate('Preferences updated', user.id, previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0378 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:232–232`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.id === next.id
```
TRUE:
```tsx
next
```
ELSE:
```tsx
item
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0379 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:233–233`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['User Management', 'Role Management', 'Department Management', 'Audit Logs', 'System Settings'].includes(page)
```
TRUE:
```tsx
return role === 'System Administrator' ? <AdminPage key={page} page={page} state={state} onUsers={(users, label) => mutate(label, 'users', previous => ({ ...previous, users }))} onSettings={values => mutate('System settings saved', 'settings', previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} /> : <Notice error>Administrator permission required.</Notice>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0380 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:233–233`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'System Administrator'
```
TRUE:
```tsx
<AdminPage key={page} page={page} state={state} onUsers={(users, label) => mutate(label, 'users', previous => ({ ...previous, users }))} onSettings={values => mutate('System settings saved', 'settings', previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />
```
ELSE:
```tsx
<Notice error>Administrator permission required.</Notice>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0381 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:234–238`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Facility Management', 'Equipment Management', 'Technical Services', 'Resource Overview'].includes(page)
```
TRUE:
```tsx
{
      const readonly = page === 'Resource Overview';
      if (!managers.includes(role) && !(readonly && role === 'System Administrator')) return <Notice error>Resource-manager permission required.</Notice>;
      return <ResourceManagement key={`${page}-${role}`} kind={page === 'Facility Management' ? 'Facility' : page === 'Technical Services' ? 'Service' : readonly ? 'All' : 'Equipment'} user={user} state={state} readonly={readonly} onSave={resource => { if (resource.owner === role && managers.includes(role)) mutate('Resource updated', resource.id, previous => ({ ...previous, resources: [...previous.resources.filter(item => item.id !== resource.id), resource] })); }} onRemove={id => { if (state.resources.find(resource => resource.id === id)?.owner === role) mutate('Resource removed', id, previous => ({ ...previous, resources: previous.resources.filter(item => item.id !== id) })); }} />;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0382 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:236–236`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!managers.includes(role) && !(readonly && role === 'System Administrator')
```
TRUE:
```tsx
return <Notice error>Resource-manager permission required.</Notice>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0383 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:236–236`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!managers.includes(role)
```
TRUE:
```tsx
!(readonly && role === 'System Administrator')
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0384 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:236–236`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
readonly
```
TRUE:
```tsx
role === 'System Administrator'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0385 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:237–237`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Facility Management'
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
page === 'Technical Services' ? 'Service' : readonly ? 'All' : 'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0386 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:237–237`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Technical Services'
```
TRUE:
```tsx
'Service'
```
ELSE:
```tsx
readonly ? 'All' : 'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0387 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:237–237`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
readonly
```
TRUE:
```tsx
'All'
```
ELSE:
```tsx
'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0388 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:237–237`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.owner === role && managers.includes(role)
```
TRUE:
```tsx
mutate('Resource updated', resource.id, previous => ({ ...previous, resources: [...previous.resources.filter(item => item.id !== resource.id), resource] }));
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0389 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:237–237`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.owner === role
```
TRUE:
```tsx
managers.includes(role)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0390 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:237–237`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
state.resources.find(resource => resource.id === id)?.owner === role
```
TRUE:
```tsx
mutate('Resource removed', id, previous => ({ ...previous, resources: previous.resources.filter(item => item.id !== id) }));
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0391 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:239–239`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Equipment Release and Return'
```
TRUE:
```tsx
return <ReleaseReturn state={state} records={records} user={user} onUpdate={updateRecord} onIncident={incident => mutate('Equipment incident', incident.requestId, previous => ({ ...previous, incidents: [incident, ...previous.incidents], resources: previous.resources.map(resource => resource.id === incident.resourceId ? { ...resource, unavailable: resource.unavailable + incident.quantity } : resource) }), incident.details)} />;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0392 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:239–239`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.id === incident.resourceId
```
TRUE:
```tsx
{ ...resource, unavailable: resource.unavailable + incident.quantity }
```
ELSE:
```tsx
resource
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0393 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:240–244`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Equipment Incidents'
```
TRUE:
```tsx
{
      const incidents = state.incidents.filter(incident => state.resources.find(resource => resource.id === incident.resourceId)?.owner === role);
      const overdue = records.filter(request => !request.parentId && request.end < new Date().toISOString().slice(0, 16)).flatMap(request => request.items.filter(item => item.released > item.returned && state.resources.find(resource => resource.id === item.resourceId)?.owner === role).map(item => [request.id, request.requester, state.resources.find(resource => resource.id === item.resourceId)?.name, 'Overdue', String(item.released - item.returned), request.end, 'Follow up with borrower; no fines or payments.']));
      return <Card title="Equipment incidents & accountability" description="Overdue, damaged and lost equipment only. No fines, payment collection or financial penalties."><DataTable columns={['Request', 'Requester', 'Equipment', 'Incident', 'Quantity', 'Date', 'Details / Personnel']} rows={[...overdue, ...incidents.map(incident => [incident.requestId, state.requests.find(request => request.id === incident.requestId)?.requester, state.resources.find(resource => resource.id === incident.resourceId)?.name, incident.type, String(incident.quantity), new Date(incident.time).toLocaleString(), `${incident.details} · ${incident.personnel}`])]} /></Card>;
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0394 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:242–242`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request.parentId
```
TRUE:
```tsx
request.end < new Date().toISOString().slice(0, 16)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0395 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:242–242`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.released > item.returned
```
TRUE:
```tsx
state.resources.find(resource => resource.id === item.resourceId)?.owner === role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0396 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:245–248`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Notifications'
```
TRUE:
```tsx
return <Card title="Notification history" description="In-system notifications and Firebase push preview. Push delivery is not connected." action={<button className={secondary} onClick={() => markRead()}>Mark All as Read</button>}>
      {notifications.map(item => <article key={item.id} className={`mb-3 rounded-xl border p-4 ${item.read ? 'border-[#e0e7db] bg-white' : 'border-[#bdd2b4] bg-[#eff5e8]'}`}><div className="flex flex-wrap items-center justify-between gap-3"><h3 className="text-sm font-semibold">{item.title} {!item.read && '· Unread'}</h3><p className="text-xs text-slate-600">{new Date(item.time).toLocaleString()}</p></div><p className="mt-2 text-sm leading-6 text-slate-600">{item.text}</p><div className="mt-3 flex flex-wrap gap-2">{!item.read && <button className={secondary} onClick={() => markRead(item.id)}>Mark as Read</button>}{item.requestId && <button className={secondary} onClick={() => { markRead(item.id); setOpenId(item.requestId!); }}>View Request</button>}</div></article>)}
      {!notifications.length && <p className="text-sm text-slate-600">No notifications for this account.</p>}
    </Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0397 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:246–246`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.read
```
TRUE:
```tsx
'border-[#e0e7db] bg-white'
```
ELSE:
```tsx
'border-[#bdd2b4] bg-[#eff5e8]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0398 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:246–246`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!item.read
```
TRUE:
```tsx
'· Unread'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0399 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:246–246`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!item.read
```
TRUE:
```tsx
<button className={secondary} onClick={() => markRead(item.id)}>Mark as Read</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0400 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:246–246`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.requestId
```
TRUE:
```tsx
<button className={secondary} onClick={() => { markRead(item.id); setOpenId(item.requestId!); }}>View Request</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0401 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!notifications.length
```
TRUE:
```tsx
<p className="text-sm text-slate-600">No notifications for this account.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0402 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:249–249`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Appeal'
```
TRUE:
```tsx
return <Card title="Appeals" description="Submitting an appeal does not unlock editing. Only the rejecting authority may authorize a revision after reviewing it."><DataTable columns={['Request', 'Rejection Reason', 'Rejecting Personnel', 'Appeal Status / Resolution', 'Actions']} rows={records.filter(request => request.requesterId === user.id && ['Rejected', 'Appeal Pending', 'Returned for Revision'].includes(request.status)).map(request => [request.title, request.rejection || 'No rejection recorded', request.rejectingRole || '—', request.appeals[request.appeals.length - 1]?.resolution || request.appeals[request.appeals.length - 1]?.status || 'Not appealed', <div className="flex gap-2"><button className={secondary} onClick={() => setOpenId(request.id)}>View History</button>{request.status === 'Rejected' && <button className={primary} onClick={() => requestAction('appeal', request)}>Appeal</button>}</div>])} /></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0403 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:249–249`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.requesterId === user.id
```
TRUE:
```tsx
['Rejected', 'Appeal Pending', 'Returned for Revision'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0404 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:249–249`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Rejected'
```
TRUE:
```tsx
<button className={primary} onClick={() => requestAction('appeal', request)}>Appeal</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0405 — content (if)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:250–250`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Service Requests'
```
TRUE:
```tsx
return <Card title="Technical service requests" description="Service scheduling is independent of physical equipment quantities. Only Students and Advisers submit ordinary requests."><DataTable columns={['Request', 'Activity / Location', 'Schedule', 'Service', 'Status', 'Actions']} rows={records.filter(request => request.type === 'Service').map(request => [request.id, `${request.title} · ${request.facilityId}`, `${request.start} – ${request.end}`, state.resources.find(resource => resource.id === request.serviceId)?.name, <Badge value={request.status} />, <button className={secondary} onClick={() => setOpenId(request.id)}>View / Review</button>])} /></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0406 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:251–253`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'LOI Review'
```
TRUE:
```tsx
records.filter(request => request.type === 'Facility' && request.loi && (role === 'VPAA' ? request.classification === 'Academic' : request.classification === 'Non-Academic' && request.department === user.department))
```
ELSE:
```tsx
page === 'Request History' ? records.filter(request => request.requesterId === user.id || Object.values(request.approvals).some(approval => approval.role === role) || request.rejectingRole === role)
        : records
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0407 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:251–251`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility' && request.loi
```
TRUE:
```tsx
(role === 'VPAA' ? request.classification === 'Academic' : request.classification === 'Non-Academic' && request.department === user.department)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0408 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:251–251`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
request.loi
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0409 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:251–251`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'VPAA'
```
TRUE:
```tsx
request.classification === 'Academic'
```
ELSE:
```tsx
request.classification === 'Non-Academic' && request.department === user.department
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0410 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:251–251`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.classification === 'Non-Academic'
```
TRUE:
```tsx
request.department === user.department
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0411 — content (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:252–253`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Request History'
```
TRUE:
```tsx
records.filter(request => request.requesterId === user.id || Object.values(request.approvals).some(approval => approval.role === role) || request.rejectingRole === role)
```
ELSE:
```tsx
records
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0412 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:255–255`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role !== 'Student' && records.some(request => request.status === 'Appeal Pending' && request.rejectingRole === role)
```
TRUE:
```tsx
<Card title="Appeals awaiting your resolution"><DataTable columns={['Request', 'Reason', 'Action']} rows={records.filter(request => request.status === 'Appeal Pending' && request.rejectingRole === role).map(request => [request.id, request.appeals[request.appeals.length - 1]?.reason, <button className={secondary} onClick={() => setOpenId(request.id)}>Review Appeal</button>])} /></Card>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0413 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:255–255`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role !== 'Student'
```
TRUE:
```tsx
records.some(request => request.status === 'Appeal Pending' && request.rejectingRole === role)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0414 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:255–255`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Appeal Pending'
```
TRUE:
```tsx
request.rejectingRole === role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0415 — content (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/SpacePass.tsx:255–255`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Appeal Pending'
```
TRUE:
```tsx
request.rejectingRole === role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0416 — SpacePass (if)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:258–258`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
publicPage
```
TRUE:
```tsx
return <PublicPages key={publicPage} page={publicPage} onPage={setPublicPage} onEnter={() => { setPublicPage(''); enterRole('Student'); setNotice('You are exploring the Student demo. No authentication occurred.'); }} />;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0417 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:260–260`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
sidebar
```
TRUE:
```tsx
'flex'
```
ELSE:
```tsx
'hidden'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0418 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === label
```
TRUE:
```tsx
'page'
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0419 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === label
```
TRUE:
```tsx
'bg-[#285e45] font-semibold text-white'
```
ELSE:
```tsx
'hover:bg-white/70'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0420 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
label.includes('Dashboard')
```
TRUE:
```tsx
'grid'
```
ELSE:
```tsx
(label === 'Calendar' || label.includes('Schedule')) ? 'calendar' : label.includes('Notification') ? 'bell' : label.includes('Management') ? 'building' : 'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0421 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(label === 'Calendar' || label.includes('Schedule'))
```
TRUE:
```tsx
'calendar'
```
ELSE:
```tsx
label.includes('Notification') ? 'bell' : label.includes('Management') ? 'building' : 'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0422 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
label.includes('Notification')
```
TRUE:
```tsx
'bell'
```
ELSE:
```tsx
label.includes('Management') ? 'building' : 'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0423 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
label.includes('Management')
```
TRUE:
```tsx
'building'
```
ELSE:
```tsx
'file'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0424 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
label === 'Notifications' && unread > 0
```
TRUE:
```tsx
<span className="ml-auto rounded-full bg-white px-2 text-xs text-[#285e45]">{unread}</span>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0425 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:262–262`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
label === 'Notifications'
```
TRUE:
```tsx
unread > 0
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0426 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:265–265`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
sidebar
```
TRUE:
```tsx
<button aria-label="Close navigation" className="fixed inset-0 z-30 bg-[#183527]/50 lg:hidden" onClick={() => setSidebar(false)} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0427 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:268–268`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selectedRequest
```
TRUE:
```tsx
selectedRequest.id
```
ELSE:
```tsx
page
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0428 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:269–269`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
unread > 0
```
TRUE:
```tsx
<span className="absolute right-0 top-0 rounded-full bg-[#285e45] px-1.5 text-xs text-white">{unread}</span>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0429 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:270–270`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
notificationPanel
```
TRUE:
```tsx
<div className="absolute right-0 top-14 z-30 w-[min(340px,85vw)] rounded-2xl border border-[#cdddc4] bg-white p-4 shadow-xl"><h2 className="mb-3 font-semibold">Notifications</h2>{notifications.slice(0, 3).map(item => <button key={item.id} onClick={() => { markRead(item.id); navigate('Notifications'); if (item.requestId) setOpenId(item.requestId); }} className="mb-2 min-h-11 w-full rounded-lg bg-[#f1f6e9] p-3 text-left text-sm"><b className="block">{item.title}</b><span className="mt-1 block text-slate-600">{item.text}</span></button>)}{!notifications.length && <p className="text-sm text-slate-600">You’re all caught up.</p>}<button className={`${secondary} mt-2 w-full`} onClick={() => navigate('Notifications')}>View notification history</button></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0430 — SpacePass (if)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:270–270`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.requestId
```
TRUE:
```tsx
setOpenId(item.requestId);
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0431 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:270–270`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!notifications.length
```
TRUE:
```tsx
<p className="text-sm text-slate-600">You’re all caught up.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0432 — SpacePass (if)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:271–271`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
label === 'Logout'
```
TRUE:
```tsx
{ setPublicPage('Landing Page'); setNotice(''); }
```
ELSE:
```tsx
navigate(label);
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0433 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:278–278`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Dashboard'
```
TRUE:
```tsx
`Good afternoon, ${user.name.split(' ')[0]}!`
```
ELSE:
```tsx
selectedRequest ? 'Request details' : page
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0434 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:278–278`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selectedRequest
```
TRUE:
```tsx
'Request details'
```
ELSE:
```tsx
page
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0435 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:278–278`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
requesters.includes(role)
```
TRUE:
```tsx
<div className="flex flex-wrap gap-2"><button className={primary} onClick={() => navigate('FACI Request')}>+ Facility Request</button><button className={primary} onClick={() => navigate('Equipment Request')}>+ Equipment Request</button></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0436 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:280–280`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
storageError
```
TRUE:
```tsx
<Notice error>Device storage is full or unavailable. Changes are kept in this browser session only.</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0437 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:281–281`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
notice
```
TRUE:
```tsx
<div className="flex items-center justify-between gap-3 rounded-xl border border-[#bfceb5] bg-[#f0f5e8] p-4 text-sm leading-6" role="status"><span>{notice}</span><button aria-label="Dismiss message" className="min-h-11 min-w-11" onClick={() => setNotice('')}>×</button></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0438 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:282–284`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
demoState === 'Loading'
```
TRUE:
```tsx
<Card title="Loading preview"><div role="status" className="flex items-center gap-3 p-8 text-sm"><span className="h-5 w-5 rounded-full border-2 border-[#b7cdb0] border-t-[#285e45] motion-safe:animate-spin" />Loading your authorized records… Select Normal Data to continue.</div></Card>
```
ELSE:
```tsx
demoState === 'Unauthorized Action' ? <Notice error>Unauthorized action. This account does not have permission to access that record or perform that action.</Notice>
              : <>{demoState === 'Validation Error' && <Notice error>Validation preview: end date must follow the start date, required documents must be attached, and requested quantities must be available.</Notice>}{content()}</>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0439 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:283–284`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
demoState === 'Unauthorized Action'
```
TRUE:
```tsx
<Notice error>Unauthorized action. This account does not have permission to access that record or perform that action.</Notice>
```
ELSE:
```tsx
<>{demoState === 'Validation Error' && <Notice error>Validation preview: end date must follow the start date, required documents must be attached, and requested quantities must be available.</Notice>}{content()}</>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0440 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:284–284`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
demoState === 'Validation Error'
```
TRUE:
```tsx
<Notice error>Validation preview: end date must follow the start date, required documents must be attached, and requested quantities must be available.</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0441 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:289–289`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
action?.name === 'approve'
```
TRUE:
```tsx
<SignDialog user={user} signature={state.signatures[user.id]} action={role === 'VPA' ? 'Final approval' : 'Approve / Endorse'} documents={signingDocuments(action.request)} onCancel={() => setAction(null)} onConfirm={confirmApproval} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0442 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:289–289`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'VPA'
```
TRUE:
```tsx
'Final approval'
```
ELSE:
```tsx
'Approve / Endorse'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0443 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:290–290`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
action && action.name !== 'approve'
```
TRUE:
```tsx
<ReasonDialog title={action.name === 'classify' ? `Change classification to ${action.request.classification === 'Academic' ? 'Non-Academic' : 'Academic'}${action.request.classification === 'Non-Academic' ? ' and redirect to VPAA' : ''}?` : `${action.name.replace(/-/g, ' ')} · ${action.request.id}`} onCancel={() => setAction(null)} onConfirm={confirmReason} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0444 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:290–290`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
action
```
TRUE:
```tsx
action.name !== 'approve'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0445 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:290–290`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
action.name === 'classify'
```
TRUE:
```tsx
`Change classification to ${action.request.classification === 'Academic' ? 'Non-Academic' : 'Academic'}${action.request.classification === 'Non-Academic' ? ' and redirect to VPAA' : ''}?`
```
ELSE:
```tsx
`${action.name.replace(/-/g, ' ')} · ${action.request.id}`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0446 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:290–290`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
action.request.classification === 'Academic'
```
TRUE:
```tsx
'Non-Academic'
```
ELSE:
```tsx
'Academic'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0447 — SpacePass (ternary)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:290–290`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
action.request.classification === 'Non-Academic'
```
TRUE:
```tsx
' and redirect to VPAA'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0448 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:291–304`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
priority
```
TRUE:
```tsx
<Modal title="Priority reservation / unavailable period" onClose={() => setPriority(false)}><form className="space-y-5" onSubmit={event => {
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
    </form></Modal>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0449 — SpacePass (if)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:292–292`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0450 — SpacePass (if)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:295–295`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.end <= request.start || conflict(request, state.requests)
```
TRUE:
```tsx
{ setPriorityError('Invalid period or schedule conflict. Choose a free period; existing reservations are not silently overridden.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0451 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:301–301`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility' && resource.owner === role && resource.active
```
TRUE:
```tsx
!resource.unavailable
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0452 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:301–301`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility' && resource.owner === role
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0453 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:301–301`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility'
```
TRUE:
```tsx
resource.owner === role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0454 — SpacePass (logical-and)
Affected screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082. Source `src/SpacePass.tsx:303–303`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
priorityError
```
TRUE:
```tsx
<Notice error>{priorityError}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0455 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-account.tsx:14–14`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!email.toLowerCase().endsWith('@dwcc.edu.ph')
```
TRUE:
```tsx
{ setMessage('Use your institutional email ending in @dwcc.edu.ph.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0456 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-account.tsx:15–15`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Student Registration', 'Reset Password'].includes(page) && form.get('password') !== form.get('confirm')
```
TRUE:
```tsx
{ setMessage('Passwords do not match.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0457 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-account.tsx:15–15`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Student Registration', 'Reset Password'].includes(page)
```
TRUE:
```tsx
form.get('password') !== form.get('confirm')
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0458 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-account.tsx:16–16`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Login'
```
TRUE:
```tsx
{ onEnter(); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0459 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-account.tsx:17–17`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Student Registration'
```
TRUE:
```tsx
{ onPage('Email Verification'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0460 — PublicPages (if)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:21–26`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Landing Page'
```
TRUE:
```tsx
return <main className="min-h-dvh bg-[#f5f8f0] text-[#254633]">
    <header className="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-5 md:px-12"><Logo /><nav className="flex gap-3" aria-label="Public navigation"><button onClick={() => navigate('Login')} className={secondary}>Login</button><button onClick={() => navigate('Student Registration')} className={primary}>Student Registration</button></nav></header>
    <div className="relative isolate flex min-h-[75dvh] items-center px-6 py-16 md:px-16"><Campus className="absolute inset-0 -z-20 h-full w-full" /><div className="absolute inset-0 -z-10 bg-[#163e2d]/80" />
      <div className="max-w-2xl text-white"><p className="mb-5 text-sm font-semibold uppercase tracking-widest">Divine Word College of Calapan</p><h1 className="text-4xl font-semibold leading-tight md:text-6xl">A space for every<br />possibility.</h1><p className="mt-6 max-w-xl text-base leading-8 text-white">Request campus facilities, borrow equipment, and follow each approval in one place. Built around the way our campus works.</p><div className="mt-8 flex flex-wrap gap-3"><button className={`${primary} border border-white`} onClick={() => navigate('Login')}>Get started</button><button className="min-h-11 rounded-lg border border-white px-5 text-sm font-semibold text-white focus-visible:ring-2" onClick={onEnter}>Explore Student demo</button></div><p className="mt-6 text-sm text-white">UI/UX prototype only · No real authentication, submissions or integrations.</p></div>
    </div><div className="mx-auto grid max-w-6xl gap-5 px-6 py-10 md:grid-cols-3">{[['Find your facility', 'Browse facility calendars and choose an appropriate schedule.'], ['Request with confidence', 'Separate facility and equipment forms with clear approval routes.'], ['Track every step', 'See decisions, authorized revisions and borrowing accountability.']].map(([title, text]) => <Card key={title} title={title}><p className="text-sm leading-7 text-slate-600">{text}</p></Card>)}</div>
  </main>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0461 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:31–31`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Login'
```
TRUE:
```tsx
'Welcome back!'
```
ELSE:
```tsx
page
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0462 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:31–31`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Student Registration'
```
TRUE:
```tsx
'Students only. Personnel accounts are created by the System Administrator.'
```
ELSE:
```tsx
'Institutional account access · demonstration interface'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0463 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:33–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Email Verification'
```
TRUE:
```tsx
<div className="mt-6 space-y-5"><p className="text-sm leading-7">A real application would send a verification link to your school email. In this preview, use the confirmation below to explore the verified state.</p><button className={primary} onClick={() => setSuccess(true)}>Simulate verified email</button><button className={secondary} onClick={() => setMessage('Verification resend simulated. No email was sent.')}>Resend verification</button>{success && <Notice>Email verification state demonstrated. <button onClick={() => navigate('Login')} className="min-h-11 underline">Continue to Login</button></Notice>}</div>
```
ELSE:
```tsx
success ? <div className="mt-6 space-y-4"><Notice>{page === 'Forgot Password' ? 'Recovery confirmation preview: if an account exists, the real system would send a recovery link. No email was sent.' : 'Password reset success state demonstrated. No real password was changed.'}</Notice>{page === 'Forgot Password' && <button onClick={() => navigate('Reset Password')} className={primary}>Preview Reset Password</button>}<button onClick={() => navigate('Login')} className={secondary}>Return to Login</button></div>
            : <form onSubmit={submit} className="mt-6 space-y-4">
              {page === 'Student Registration' && <><div className="grid gap-3 md:grid-cols-2"><Field label="First name"><input required name="first" autoComplete="given-name" className={fieldClass} /></Field><Field label="Last name"><input required name="last" autoComplete="family-name" className={fieldClass} /></Field></div><Field label="Department"><select className={fieldClass}>{departments.map(department => <option key={department}>{department}</option>)}</select></Field></>}
              <Field label="School email"><input type="email" required value={email} onChange={event => setEmail(event.target.value)} placeholder="name@dwcc.edu.ph" autoComplete="email" className={fieldClass} /></Field>
              {page !== 'Forgot Password' && <Field label={page === 'Reset Password' ? 'New password (demo)' : 'Password (demo)'}><div className="flex gap-2"><input type={show ? 'text' : 'password'} name="password" required minLength={8} autoComplete="off" className={fieldClass} placeholder="At least 8 characters" /><button type="button" className={secondary} aria-pressed={show} onClick={() => setShow(!show)}>{show ? 'Hide' : 'Show'}</button></div></Field>}
              {['Student Registration', 'Reset Password'].includes(page) && <Field label="Confirm password"><input name="confirm" type={show ? 'text' : 'password'} minLength={8} required autoComplete="off" className={fieldClass} /></Field>}
              {message && <Notice error>{message}</Notice>}
              <button className={`${primary} w-full`}>{page === 'Login' ? 'Login to Student demo' : page === 'Forgot Password' ? 'Send recovery link (demo)' : page === 'Reset Password' ? 'Reset password (demo)' : 'Create Student account (demo)'}</button>
              {page === 'Login' && <div className="flex flex-wrap justify-between gap-2"><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Forgot Password')}>Forgot Password?</button><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Student Registration')}>Create Student Account</button></div>}
            </form>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0464 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:33–33`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
success
```
TRUE:
```tsx
<Notice>Email verification state demonstrated. <button onClick={() => navigate('Login')} className="min-h-11 underline">Continue to Login</button></Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0465 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:34–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
success
```
TRUE:
```tsx
<div className="mt-6 space-y-4"><Notice>{page === 'Forgot Password' ? 'Recovery confirmation preview: if an account exists, the real system would send a recovery link. No email was sent.' : 'Password reset success state demonstrated. No real password was changed.'}</Notice>{page === 'Forgot Password' && <button onClick={() => navigate('Reset Password')} className={primary}>Preview Reset Password</button>}<button onClick={() => navigate('Login')} className={secondary}>Return to Login</button></div>
```
ELSE:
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
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0466 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:34–34`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Forgot Password'
```
TRUE:
```tsx
'Recovery confirmation preview: if an account exists, the real system would send a recovery link. No email was sent.'
```
ELSE:
```tsx
'Password reset success state demonstrated. No real password was changed.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0467 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:34–34`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Forgot Password'
```
TRUE:
```tsx
<button onClick={() => navigate('Reset Password')} className={primary}>Preview Reset Password</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0468 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:36–36`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Student Registration'
```
TRUE:
```tsx
<><div className="grid gap-3 md:grid-cols-2"><Field label="First name"><input required name="first" autoComplete="given-name" className={fieldClass} /></Field><Field label="Last name"><input required name="last" autoComplete="family-name" className={fieldClass} /></Field></div><Field label="Department"><select className={fieldClass}>{departments.map(department => <option key={department}>{department}</option>)}</select></Field></>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0469 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page !== 'Forgot Password'
```
TRUE:
```tsx
<Field label={page === 'Reset Password' ? 'New password (demo)' : 'Password (demo)'}><div className="flex gap-2"><input type={show ? 'text' : 'password'} name="password" required minLength={8} autoComplete="off" className={fieldClass} placeholder="At least 8 characters" /><button type="button" className={secondary} aria-pressed={show} onClick={() => setShow(!show)}>{show ? 'Hide' : 'Show'}</button></div></Field>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0470 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Reset Password'
```
TRUE:
```tsx
'New password (demo)'
```
ELSE:
```tsx
'Password (demo)'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0471 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'text'
```
ELSE:
```tsx
'password'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0472 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'Hide'
```
ELSE:
```tsx
'Show'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0473 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:39–39`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Student Registration', 'Reset Password'].includes(page)
```
TRUE:
```tsx
<Field label="Confirm password"><input name="confirm" type={show ? 'text' : 'password'} minLength={8} required autoComplete="off" className={fieldClass} /></Field>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0474 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:39–39`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'text'
```
ELSE:
```tsx
'password'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0475 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:40–40`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<Notice error>{message}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0476 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:41–41`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Login'
```
TRUE:
```tsx
'Login to Student demo'
```
ELSE:
```tsx
page === 'Forgot Password' ? 'Send recovery link (demo)' : page === 'Reset Password' ? 'Reset password (demo)' : 'Create Student account (demo)'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0477 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:41–41`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Forgot Password'
```
TRUE:
```tsx
'Send recovery link (demo)'
```
ELSE:
```tsx
page === 'Reset Password' ? 'Reset password (demo)' : 'Create Student account (demo)'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0478 — PublicPages (ternary)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:41–41`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Reset Password'
```
TRUE:
```tsx
'Reset password (demo)'
```
ELSE:
```tsx
'Create Student account (demo)'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0479 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:42–42`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Login'
```
TRUE:
```tsx
<div className="flex flex-wrap justify-between gap-2"><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Forgot Password')}>Forgot Password?</button><button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Student Registration')}>Create Student Account</button></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0480 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:44–44`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message && page === 'Email Verification'
```
TRUE:
```tsx
<div className="mt-4"><Notice>{message}</Notice></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0481 — PublicPages (logical-and)
Affected screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006. Source `src/space-pass-account.tsx:44–44`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
page === 'Email Verification'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0482 — AccountSettings (if)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:57–68`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Signature Settings'
```
TRUE:
```tsx
return <Card title="Electronic signature settings" description="Upload an image of your own signature. No drawing canvas, delegation or impersonation.">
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
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0483 — AccountSettings (ternary)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
state.signatures[user.id]
```
TRUE:
```tsx
'Replace signature'
```
ELSE:
```tsx
'Upload signature'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0484 — AccountSettings (if)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:61–61`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!file
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0485 — AccountSettings (if)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!['image/png', 'image/jpeg'].includes(file.type) || file.size > 250 * 1024
```
TRUE:
```tsx
{ setError('Choose a PNG or JPG no larger than 250 KB.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0486 — AccountSettings (logical-and)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:66–66`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<Notice error>{error}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0487 — AccountSettings (logical-and)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:66–66`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<Notice>{message}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0488 — AccountSettings (if)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:69–77`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Change Password'
```
TRUE:
```tsx
return <Card title="Change password" description="Prototype only — this form demonstrates validation and confirmation; it does not update an authentication system."><form className="max-w-xl space-y-5" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget);
    if (data.get('next') !== data.get('confirm')) { setError('New passwords do not match.'); return; }
    setError(''); setMessage('Password-change success state demonstrated. No real password was stored or changed.'); event.currentTarget.reset();
  }}>
    {['Current password', 'New password', 'Confirm new password'].map((label, index) => <Field key={label} label={`${label} (demo)`}><input type={show ? 'text' : 'password'} name={['current', 'next', 'confirm'][index]} required minLength={index ? 8 : 4} autoComplete="off" className={fieldClass} /></Field>)}
    <button type="button" aria-pressed={show} onClick={() => setShow(!show)} className={secondary}>{show ? 'Hide passwords' : 'Show passwords'}</button>
    {error && <Notice error>{error}</Notice>}{message && <Notice>{message}</Notice>}<button className={primary}>Update password (demo)</button>
  </form></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0489 — AccountSettings (if)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
data.get('next') !== data.get('confirm')
```
TRUE:
```tsx
{ setError('New passwords do not match.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0490 — AccountSettings (ternary)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:74–74`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'text'
```
ELSE:
```tsx
'password'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0491 — AccountSettings (ternary)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:74–74`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index
```
TRUE:
```tsx
8
```
ELSE:
```tsx
4
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0492 — AccountSettings (ternary)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:75–75`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'Hide passwords'
```
ELSE:
```tsx
'Show passwords'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0493 — AccountSettings (logical-and)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:76–76`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<Notice error>{error}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0494 — AccountSettings (logical-and)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:76–76`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<Notice>{message}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0495 — AccountSettings (ternary)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
data.get('push') === 'on'
```
TRUE:
```tsx
'enabled'
```
ELSE:
```tsx
'disabled'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0496 — AccountSettings (logical-and)
Affected screens SCR-070, SCR-071, SCR-072. Source `src/space-pass-account.tsx:85–85`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<div className="md:col-span-2"><Notice>{message}</Notice></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0497 — EquipmentPicker (logical-and)
Affected screens SCR-024. Source `src/space-pass-forms.tsx:10–10`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Equipment'
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0498 — EquipmentPicker (logical-and)
Affected screens SCR-024. Source `src/space-pass-forms.tsx:16–16`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(office === 'All offices' || resource.owner === office)
```
TRUE:
```tsx
`${resource.name} ${resource.category}`.toLowerCase().includes(search.toLowerCase())
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0499 — EquipmentPicker (logical-and)
Affected screens SCR-024. Source `src/space-pass-forms.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!equipment.some(resource => (office === 'All offices' || resource.owner === office) && `${resource.name} ${resource.category}`.toLowerCase().includes(search.toLowerCase()))
```
TRUE:
```tsx
<p className="p-5 text-sm text-slate-600">No matching equipment.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0500 — EquipmentPicker (logical-and)
Affected screens SCR-024. Source `src/space-pass-forms.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(office === 'All offices' || resource.owner === office)
```
TRUE:
```tsx
`${resource.name} ${resource.category}`.toLowerCase().includes(search.toLowerCase())
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0501 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:32–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
existing
```
TRUE:
```tsx
{ ...existing, items: existing.items.map(item => ({ ...item })) }
```
ELSE:
```tsx
({
    id: `${type === 'Facility' ? 'FACI' : type === 'Service' ? 'SRV' : 'EQ'}-DEMO-${Date.now().toString().slice(-7)}`,
    type, title: '', requesterId: user.id, requester: user.name, requesterRole: user.role, department: user.department,
    facilityId: type === 'Facility' ? state.resources.find(resource => resource.kind === 'Facility' && resource.active)?.id || '' : '',
    classification: 'Academic', purpose: '', start: `${localDate(5)}T09:00`, end: `${localDate(5)}T12:00`,
    applied: localDate(), status: 'Draft', items: [], approvals: {}, appeals: [],
  })
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0502 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:33–33`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'FACI'
```
ELSE:
```tsx
type === 'Service' ? 'SRV' : 'EQ'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0503 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:33–33`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Service'
```
TRUE:
```tsx
'SRV'
```
ELSE:
```tsx
'EQ'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0504 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:35–35`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
state.resources.find(resource => resource.kind === 'Facility' && resource.active)?.id || ''
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0505 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:35–35`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility'
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0506 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:45–46`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility' && resource.active && !resource.unavailable
```
TRUE:
```tsx
!conflict({ ...request, facilityId: resource.id }, state.requests)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0507 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:45–45`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility' && resource.active
```
TRUE:
```tsx
!resource.unavailable
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0508 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:45–45`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility'
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0509 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:47–47`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.id !== request.id
```
TRUE:
```tsx
item.id !== request.linkedId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0510 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:48–48`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
conflict(request, ownState.requests)
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0511 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:50–50`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request.title.trim() || !request.purpose.trim()
```
TRUE:
```tsx
return 'Enter an activity name and purpose.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0512 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:51–51`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request.start || !request.end || request.end <= request.start
```
TRUE:
```tsx
return 'End date and time must be after the start.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0513 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:52–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.start < localNow() && !existing
```
TRUE:
```tsx
return 'Choose an upcoming date and time.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0514 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:52–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.start < localNow()
```
TRUE:
```tsx
!existing
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0515 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:53–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
{
      const days = Math.round((new Date(request.start.slice(0, 10) + 'T12:00:00').getTime() - new Date(localDate() + 'T12:00:00').getTime()) / 86400000);
      if (days < 4 || days > 7) return 'Submit a facility request 4–7 days before the activity. Update the activity start date.';
      if (!facility?.active || facility.unavailable) return 'This facility is unavailable. Select an alternative.';
      if (clash) return 'Scheduling conflict: this period is temporarily reserved or confirmed. Select another facility or schedule.';
      if (!request.loi) return 'Upload a Letter of Intent before submitting a facility request.';
    }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0516 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:55–55`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
days < 4 || days > 7
```
TRUE:
```tsx
return 'Submit a facility request 4–7 days before the activity. Update the activity start date.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0517 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:56–56`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!facility?.active || facility.unavailable
```
TRUE:
```tsx
return 'This facility is unavailable. Select an alternative.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0518 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:57–57`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
clash
```
TRUE:
```tsx
return 'Scheduling conflict: this period is temporarily reserved or confirmed. Select another facility or schedule.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0519 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:58–58`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!request.loi
```
TRUE:
```tsx
return 'Upload a Letter of Intent before submitting a facility request.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0520 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:60–60`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment' && !request.items.length
```
TRUE:
```tsx
return 'Select at least one equipment item.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0521 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:60–60`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment'
```
TRUE:
```tsx
!request.items.length
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0522 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:61–61`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Service' && !request.serviceId
```
TRUE:
```tsx
return 'Select a technical service.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0523 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:61–61`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Service'
```
TRUE:
```tsx
!request.serviceId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0524 — validate (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Service' && state.requests.some(item => item.type === 'Service' && item.serviceId === request.serviceId && !['Rejected', 'Cancelled', 'Completed'].includes(item.status) && item.start < request.end && item.end > request.start && item.id !== request.id)
```
TRUE:
```tsx
return 'This technical service already has an assignment in the selected period. Choose another time.';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0525 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Service'
```
TRUE:
```tsx
state.requests.some(item => item.type === 'Service' && item.serviceId === request.serviceId && !['Rejected', 'Cancelled', 'Completed'].includes(item.status) && item.start < request.end && item.end > request.start && item.id !== request.id)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0526 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.type === 'Service' && item.serviceId === request.serviceId && !['Rejected', 'Cancelled', 'Completed'].includes(item.status) && item.start < request.end && item.end > request.start
```
TRUE:
```tsx
item.id !== request.id
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0527 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.type === 'Service' && item.serviceId === request.serviceId && !['Rejected', 'Cancelled', 'Completed'].includes(item.status) && item.start < request.end
```
TRUE:
```tsx
item.end > request.start
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0528 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.type === 'Service' && item.serviceId === request.serviceId && !['Rejected', 'Cancelled', 'Completed'].includes(item.status)
```
TRUE:
```tsx
item.start < request.end
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0529 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.type === 'Service' && item.serviceId === request.serviceId
```
TRUE:
```tsx
!['Rejected', 'Cancelled', 'Completed'].includes(item.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0530 — validate (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.type === 'Service'
```
TRUE:
```tsx
item.serviceId === request.serviceId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0531 — validate (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:67–67`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
insufficient
```
TRUE:
```tsx
'Insufficient equipment quantity for the selected period. Reduce your quantities or change the dates.'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0532 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:70–70`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!message
```
TRUE:
```tsx
setReview(true);
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0533 — upload (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!file
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0534 — upload (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:74–74`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!['application/pdf', 'image/png', 'image/jpeg'].includes(file.type) || file.size > 1024 * 1024
```
TRUE:
```tsx
{ setError('Upload a PDF, PNG or JPG no larger than 1 MB for this local prototype.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0535 — upload (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-forms.tsx:75–75`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
kind === 'loi'
```
TRUE:
```tsx
'loiData'
```
ELSE:
```tsx
'floorPlanData'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0536 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'Facility requests must be submitted 4–7 days before the activity. Weekends and multi-day activities are supported.'
```
ELSE:
```tsx
type === 'Equipment' ? 'Standalone equipment requests do not require an LOI. Owners review only their assigned items.' : 'Technical service availability is scheduled separately from physical equipment stock.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0537 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment'
```
TRUE:
```tsx
'Standalone equipment requests do not require an LOI. Owners review only their assigned items.'
```
ELSE:
```tsx
'Technical service availability is scheduled separately from physical equipment stock.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0538 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser' && type === 'Facility'
```
TRUE:
```tsx
' Signing your own applicable facility request also explicitly consents to Adviser self-endorsement; no redundant endorsement stage is added.'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0539 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser'
```
TRUE:
```tsx
type === 'Facility'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0540 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:80–80`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
existing
```
TRUE:
```tsx
'Current request status & approval stage'
```
ELSE:
```tsx
'Request status & planned approval route'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0541 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:81–81`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
{ ...(state.requests.find(item => item.id === request.parentId) || request), items: request.items }
```
ELSE:
```tsx
request
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0542 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:84–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!review
```
TRUE:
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
ELSE:
```tsx
<div className="space-y-5">
        <Notice>Review every document before signing. Facility and linked equipment remain separate forms with one shared LOI.</Notice>
        <dl className="grid gap-4 text-sm md:grid-cols-2">{requestRows(request, state.resources).map(([label, value]) => <div key={label}><dt className="font-semibold">{label}</dt><dd className="mt-1 break-words leading-6 text-slate-600">{value}</dd></div>)}</dl>
        {request.items.length > 0 && <div className="rounded-xl border border-[#cfddc7] p-4"><h3 className="font-semibold">{type === 'Facility' ? 'Linked Equipment Request Form · separate document' : 'Requested equipment'}</h3><p className="mt-2 text-sm text-slate-600">{request.items.map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join(' · ')}</p></div>}
        <div className="flex flex-wrap gap-3"><button className={primary} onClick={() => setSign(true)}>Submit with Electronic Signature</button><button className={secondary} onClick={() => setReview(false)}>Back to edit</button></div>
      </div>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0543 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:90–90`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment'
```
TRUE:
```tsx
'Date and time needed'
```
ELSE:
```tsx
'Activity start date and time'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0544 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:91–91`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment'
```
TRUE:
```tsx
'Expected return date and time'
```
ELSE:
```tsx
'Activity end date and time'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0545 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:92–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
<>
            <Field label="Facility selection"><select value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} className={fieldClass}>{state.resources.filter(resource => resource.kind === 'Facility').map(resource => {
              const unavailable = !resource.active || Boolean(resource.unavailable) || Boolean(conflict({ ...request, facilityId: resource.id }, ownState.requests));
              return <option key={resource.id} value={resource.id} disabled={unavailable && request.facilityId !== resource.id}>{resource.name} · {unavailable ? 'Unavailable for this period' : 'Available'} · {resource.capacity} capacity</option>;
            })}</select></Field>
            <Field label="Activity classification"><select value={request.classification} onChange={event => update({ classification: event.target.value as RecordRequest['classification'] })} className={fieldClass}><option>Academic</option><option>Non-Academic</option></select></Field>
          </>
```
ELSE:
```tsx
type === 'Service' ? <Field label="Technical service"><select required value={request.serviceId || ''} onChange={event => update({ serviceId: event.target.value })} className={fieldClass}><option value="">Select a service</option>{state.resources.filter(resource => resource.kind === 'Service' && resource.active).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field> : <Field label="Activity location (optional)"><input value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} placeholder="Room / facility name" className={fieldClass} /></Field>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0546 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:95–95`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
unavailable
```
TRUE:
```tsx
request.facilityId !== resource.id
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0547 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:95–95`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
unavailable
```
TRUE:
```tsx
'Unavailable for this period'
```
ELSE:
```tsx
'Available'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0548 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:98–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Service'
```
TRUE:
```tsx
<Field label="Technical service"><select required value={request.serviceId || ''} onChange={event => update({ serviceId: event.target.value })} className={fieldClass}><option value="">Select a service</option>{state.resources.filter(resource => resource.kind === 'Service' && resource.active).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field>
```
ELSE:
```tsx
<Field label="Activity location (optional)"><input value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} placeholder="Room / facility name" className={fieldClass} /></Field>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0549 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:98–98`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
resource.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0550 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:101–107`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
<>
          <div className="rounded-xl bg-[#f0f5e9] p-4 text-sm leading-6"><b>{facility?.owner === 'COMLAB' ? 'COMLAB digital form' : facility?.name.includes('GYM') ? 'Gymnasium digital requisition' : 'Adapted AVR digital requisition'}</b><p className="mt-1">{facility?.description} · Capacity {facility?.capacity}. This form excludes all payment fields.</p></div>
          {clash && <Notice error>Schedule conflict. Alternatives for the same dates: {alternativeFacilities.map(resource => resource.name).join(', ') || 'None; try another date or time.'}</Notice>}
          <div className="grid gap-5 md:grid-cols-2"><Field label="Letter of Intent *" hint={request.loi || 'One LOI for the entire linked activity. PDF / PNG / JPG, up to 1 MB in preview.'}><input required={!request.loi} type="file" accept=".pdf,.png,.jpg,.jpeg" onChange={event => upload(event.target.files?.[0], 'loi')} className={fieldClass} /></Field>
            <Field label="Floor plan (optional)" hint={request.floorPlan || 'Attach a layout where applicable.'}><input type="file" accept=".pdf,.png,.jpg,.jpeg" onChange={event => upload(event.target.files?.[0], 'floorPlan')} className={fieldClass} /></Field></div>
          <div className="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#c9d9c2] bg-[#f4f7ee] p-5"><div><h3 className="text-sm font-semibold">Equipment required?</h3><p className="mt-1 text-sm text-slate-600">{request.items.length ? `${request.items.length} item types in a separate linked document.` : 'Open a separate linked equipment form without losing this request.'}</p></div><button type="button" className={secondary} onClick={() => setLinkedForm(true)}>Need equipment?</button></div>
        </>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0551 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
facility?.owner === 'COMLAB'
```
TRUE:
```tsx
'COMLAB digital form'
```
ELSE:
```tsx
facility?.name.includes('GYM') ? 'Gymnasium digital requisition' : 'Adapted AVR digital requisition'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0552 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
facility?.name.includes('GYM')
```
TRUE:
```tsx
'Gymnasium digital requisition'
```
ELSE:
```tsx
'Adapted AVR digital requisition'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0553 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:103–103`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
clash
```
TRUE:
```tsx
<Notice error>Schedule conflict. Alternatives for the same dates: {alternativeFacilities.map(resource => resource.name).join(', ') || 'None; try another date or time.'}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0554 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:106–106`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.items.length
```
TRUE:
```tsx
`${request.items.length} item types in a separate linked document.`
```
ELSE:
```tsx
'Open a separate linked equipment form without losing this request.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0555 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:108–108`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment'
```
TRUE:
```tsx
<EquipmentPicker state={ownState} start={request.start} end={request.end} items={request.items} onChange={items => update({ items })} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0556 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:109–109`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<Notice error>{error}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0557 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:114–114`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.items.length > 0
```
TRUE:
```tsx
<div className="rounded-xl border border-[#cfddc7] p-4"><h3 className="font-semibold">{type === 'Facility' ? 'Linked Equipment Request Form · separate document' : 'Requested equipment'}</h3><p className="mt-2 text-sm text-slate-600">{request.items.map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join(' · ')}</p></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0558 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:114–114`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
'Linked Equipment Request Form · separate document'
```
ELSE:
```tsx
'Requested equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0559 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:118–122`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
linkedForm
```
TRUE:
```tsx
<Modal title="Linked Equipment Request Form" onClose={() => setLinkedForm(false)}><div className="space-y-5">
      <Notice>Linked to {request.id}. Uses the same activity dates, purpose and LOI, but remains a separate equipment document. Standalone equipment requests are also available from the sidebar.</Notice>
      <EquipmentPicker state={ownState} start={request.start} end={request.end} items={request.items} onChange={items => update({ items })} />
      <button className={primary} onClick={() => setLinkedForm(false)}>Save Linked Equipment Form</button>
    </div></Modal>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0560 — RequestForm (logical-and)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
sign
```
TRUE:
```tsx
<SignDialog user={user} signature={state.signatures[user.id]} action="Submit request" documents={[`${request.id} · ${formTitle(request, state.resources)}`, ...(type === 'Facility' ? [`${request.id} · LOI`, ...(request.items.length ? [`${request.id}-EQ · Linked Equipment Request Form`] : []), ...(user.role === 'Adviser' ? [`${request.id} · Applicable Adviser self-endorsement`] : [])] : [])]} onCancel={() => setSign(false)} onConfirm={() => { setSign(false); onSave({ ...request, signature: state.signatures[user.id] || 'Demo consent only', status: 'Pending Approval' }); }} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0561 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility'
```
TRUE:
```tsx
[`${request.id} · LOI`, ...(request.items.length ? [`${request.id}-EQ · Linked Equipment Request Form`] : []), ...(user.role === 'Adviser' ? [`${request.id} · Applicable Adviser self-endorsement`] : [])]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0562 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.items.length
```
TRUE:
```tsx
[`${request.id}-EQ · Linked Equipment Request Form`]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0563 — RequestForm (ternary)
Affected screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024. Source `src/space-pass-forms.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser'
```
TRUE:
```tsx
[`${request.id} · Applicable Adviser self-endorsement`]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0564 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:14–14`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(readonly || resource.owner === user.role) && (kind === 'All' || resource.kind === kind)
```
TRUE:
```tsx
`${resource.name} ${resource.owner} ${resource.category}`.toLowerCase().includes(search.toLowerCase())
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0565 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:14–14`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(readonly || resource.owner === user.role)
```
TRUE:
```tsx
(kind === 'All' || resource.kind === kind)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0566 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:15–15`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
kind === 'All'
```
TRUE:
```tsx
'Equipment'
```
ELSE:
```tsx
kind
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0567 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:15–15`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
kind === 'Facility'
```
TRUE:
```tsx
1
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0568 — save (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:17–17`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!editing || readonly || editing.owner !== user.role
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0569 — save (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:19–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing.kind === 'Equipment' && editing.total < counts.borrowed + counts.reserved + editing.unavailable
```
TRUE:
```tsx
{ setError('Total quantity cannot be lower than reserved, borrowed and unavailable quantities combined.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0570 — save (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:19–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing.kind === 'Equipment'
```
TRUE:
```tsx
editing.total < counts.borrowed + counts.reserved + editing.unavailable
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0571 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:22–22`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
readonly
```
TRUE:
```tsx
'System-wide resource overview'
```
ELSE:
```tsx
kind === 'Service' ? 'Technical services' : `${kind} management`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0572 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:22–22`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
kind === 'Service'
```
TRUE:
```tsx
'Technical services'
```
ELSE:
```tsx
`${kind} management`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0573 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:22–22`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
readonly
```
TRUE:
```tsx
'Read-only overview. Only the assigned resource manager can edit inventory.'
```
ELSE:
```tsx
`Only ${user.role}-owned resources are editable. Physical stock and technical services are managed separately.`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0574 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!readonly
```
TRUE:
```tsx
<button className={primary} onClick={() => setEditing(fresh())}>+ Add {kind.toLowerCase()}</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0575 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:25–25`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
kind === 'Facility'
```
TRUE:
```tsx
['Facility', 'Capacity', 'Owner', 'Status', 'Actions']
```
ELSE:
```tsx
['Resource / Owner', 'Type', 'Total', 'Available', 'Reserved', 'Borrowed', 'Unavailable', 'Status', 'Actions']
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0576 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:27–27`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!readonly
```
TRUE:
```tsx
<><button className={secondary} onClick={() => setEditing({ ...resource })}>Edit</button><button className={secondary} onClick={() => onSave({ ...resource, active: !resource.active })}>{resource.active ? 'Deactivate' : 'Activate'}</button>{resource.kind === 'Facility' && <button className={secondary} onClick={() => onSave({ ...resource, unavailable: resource.unavailable ? 0 : 1 })}>{resource.unavailable ? 'Mark Available' : 'Mark Unavailable'}</button>}{resource.kind === 'Equipment' && <button className={secondary} onClick={() => setRemove(resource)}>Remove</button>}</>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0577 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:27–27`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.active
```
TRUE:
```tsx
'Deactivate'
```
ELSE:
```tsx
'Activate'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0578 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:27–27`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility'
```
TRUE:
```tsx
<button className={secondary} onClick={() => onSave({ ...resource, unavailable: resource.unavailable ? 0 : 1 })}>{resource.unavailable ? 'Mark Available' : 'Mark Unavailable'}</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0579 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:27–27`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.unavailable
```
TRUE:
```tsx
0
```
ELSE:
```tsx
1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0580 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:27–27`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.unavailable
```
TRUE:
```tsx
'Mark Available'
```
ELSE:
```tsx
'Mark Unavailable'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0581 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:27–27`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Equipment'
```
TRUE:
```tsx
<button className={secondary} onClick={() => setRemove(resource)}>Remove</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0582 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:28–34`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
kind === 'Facility'
```
TRUE:
```tsx
[resource.name, String(resource.capacity), resource.owner, <Badge value={!resource.active ? 'Inactive' : resource.unavailable ? 'Unavailable' : 'Active'} />, actions]
```
ELSE:
```tsx
[
        <><b>{resource.name}</b><p className="text-xs text-slate-600">{resource.owner}</p></>, resource.kind,
        resource.kind === 'Service' ? 'Not stock' : String(resource.total),
        resource.kind === 'Service' ? resource.active ? 'Scheduled availability' : 'Unavailable' : String(counts.available),
        resource.kind === 'Service' ? '—' : String(counts.reserved), resource.kind === 'Service' ? '—' : String(counts.borrowed),
        resource.kind === 'Service' ? '—' : String(resource.unavailable), <Badge value={resource.active ? 'Active' : 'Inactive'} />, actions,
      ]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0583 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:28–28`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!resource.active
```
TRUE:
```tsx
'Inactive'
```
ELSE:
```tsx
resource.unavailable ? 'Unavailable' : 'Active'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0584 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:28–28`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.unavailable
```
TRUE:
```tsx
'Unavailable'
```
ELSE:
```tsx
'Active'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0585 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:30–30`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
'Not stock'
```
ELSE:
```tsx
String(resource.total)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0586 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:31–31`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
resource.active ? 'Scheduled availability' : 'Unavailable'
```
ELSE:
```tsx
String(counts.available)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0587 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:31–31`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.active
```
TRUE:
```tsx
'Scheduled availability'
```
ELSE:
```tsx
'Unavailable'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0588 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:32–32`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
'—'
```
ELSE:
```tsx
String(counts.reserved)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0589 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:32–32`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
'—'
```
ELSE:
```tsx
String(counts.borrowed)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0590 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:33–33`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Service'
```
TRUE:
```tsx
'—'
```
ELSE:
```tsx
String(resource.unavailable)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0591 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:33–33`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.active
```
TRUE:
```tsx
'Active'
```
ELSE:
```tsx
'Inactive'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0592 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:36–42`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing
```
TRUE:
```tsx
<Modal title={`${state.resources.some(resource => resource.id === editing.id) ? 'Edit' : 'Add'} ${editing.kind.toLowerCase()}`} onClose={() => { setEditing(null); setError(''); }}><form onSubmit={save} className="space-y-5">
      <div className="grid gap-4 md:grid-cols-2"><Field label="Name"><input required value={editing.name} onChange={event => setEditing({ ...editing, name: event.target.value })} className={fieldClass} /></Field><Field label="Managing office"><input readOnly value={editing.owner} className={fieldClass} /></Field>
        {editing.kind === 'Facility' ? <Field label="Capacity"><input type="number" min={1} required value={editing.capacity || ''} onChange={event => setEditing({ ...editing, capacity: Number(event.target.value) })} className={fieldClass} /></Field> : editing.kind === 'Equipment' ? <><Field label="Total quantity"><input type="number" min={0} required value={editing.total} onChange={event => setEditing({ ...editing, total: Number(event.target.value) })} className={fieldClass} /></Field><Field label="Unavailable quantity"><input type="number" min={0} max={editing.total} required value={editing.unavailable} onChange={event => setEditing({ ...editing, unavailable: Number(event.target.value) })} className={fieldClass} /></Field></> : <Field label="Assigned personnel (demo)"><input value={editing.category} onChange={event => setEditing({ ...editing, category: event.target.value })} className={fieldClass} /></Field>}
      </div>
      <Field label="Description"><textarea required rows={3} value={editing.description} onChange={event => setEditing({ ...editing, description: event.target.value })} className={fieldClass} /></Field>
      {error && <Notice error>{error}</Notice>}<button className={primary}>Save resource</button>
    </form></Modal>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0593 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:36–36`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
state.resources.some(resource => resource.id === editing.id)
```
TRUE:
```tsx
'Edit'
```
ELSE:
```tsx
'Add'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0594 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing.kind === 'Facility'
```
TRUE:
```tsx
<Field label="Capacity"><input type="number" min={1} required value={editing.capacity || ''} onChange={event => setEditing({ ...editing, capacity: Number(event.target.value) })} className={fieldClass} /></Field>
```
ELSE:
```tsx
editing.kind === 'Equipment' ? <><Field label="Total quantity"><input type="number" min={0} required value={editing.total} onChange={event => setEditing({ ...editing, total: Number(event.target.value) })} className={fieldClass} /></Field><Field label="Unavailable quantity"><input type="number" min={0} max={editing.total} required value={editing.unavailable} onChange={event => setEditing({ ...editing, unavailable: Number(event.target.value) })} className={fieldClass} /></Field></> : <Field label="Assigned personnel (demo)"><input value={editing.category} onChange={event => setEditing({ ...editing, category: event.target.value })} className={fieldClass} /></Field>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0595 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing.kind === 'Equipment'
```
TRUE:
```tsx
<><Field label="Total quantity"><input type="number" min={0} required value={editing.total} onChange={event => setEditing({ ...editing, total: Number(event.target.value) })} className={fieldClass} /></Field><Field label="Unavailable quantity"><input type="number" min={0} max={editing.total} required value={editing.unavailable} onChange={event => setEditing({ ...editing, unavailable: Number(event.target.value) })} className={fieldClass} /></Field></>
```
ELSE:
```tsx
<Field label="Assigned personnel (demo)"><input value={editing.category} onChange={event => setEditing({ ...editing, category: event.target.value })} className={fieldClass} /></Field>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0596 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:41–41`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<Notice error>{error}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0597 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:43–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view
```
TRUE:
```tsx
<Modal title={view.name} onClose={() => setView(null)}><dl className="space-y-4 text-sm">{[['Managing office', view.owner], ['Type', view.kind], ['Description', view.description], ['Availability', view.active && !view.unavailable ? 'Active — consult the schedule for availability' : 'Unavailable']].map(([label, value]) => <div key={label}><dt className="font-semibold">{label}</dt><dd className="mt-1 leading-6 text-slate-600">{value}</dd></div>)}</dl><h3 className="mb-3 mt-6 font-semibold">Scheduled assignments</h3><DataTable columns={['Request', 'Start', 'End', 'Status']} rows={state.requests.filter(request => request.facilityId === view.id || request.items.some(item => item.resourceId === view.id)).map(request => [request.title, request.start, request.end, request.status])} /></Modal>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0598 — ResourceManagement (ternary)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:43–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view.active && !view.unavailable
```
TRUE:
```tsx
'Active — consult the schedule for availability'
```
ELSE:
```tsx
'Unavailable'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0599 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:43–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
view.active
```
TRUE:
```tsx
!view.unavailable
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0600 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:44–48`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
remove
```
TRUE:
```tsx
<ReasonDialog title={`Remove ${remove.name}?`} onCancel={() => setRemove(null)} onConfirm={() => {
      const counts = stock(remove, state.requests);
      if (counts.borrowed || counts.reserved || state.requests.some(request => request.items.some(item => item.resourceId === remove.id))) { setError('This resource is referenced by request history or active borrowing. Deactivate it instead.'); setRemove(null); return; }
      onRemove(remove.id); setRemove(null);
    }} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0601 — ResourceManagement (if)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:46–46`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
counts.borrowed || counts.reserved || state.requests.some(request => request.items.some(item => item.resourceId === remove.id))
```
TRUE:
```tsx
{ setError('This resource is referenced by request history or active borrowing. Deactivate it instead.'); setRemove(null); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0602 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:49–49`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error && !editing
```
TRUE:
```tsx
<div className="mt-4"><Notice error>{error}</Notice></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0603 — ResourceManagement (logical-and)
Affected screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051. Source `src/space-pass-management.tsx:49–49`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
!editing
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0604 — ReleaseReturn (ternary)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === 'Release Equipment'
```
TRUE:
```tsx
request.status === 'Approved' && item.released < item.quantity
```
ELSE:
```tsx
tab === 'Overdue Records' ? item.released > item.returned + (item.lost || 0) && request.end < localNow() : item.released > item.returned + (item.lost || 0)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0605 — ReleaseReturn (logical-and)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Approved'
```
TRUE:
```tsx
item.released < item.quantity
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0606 — ReleaseReturn (ternary)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === 'Overdue Records'
```
TRUE:
```tsx
item.released > item.returned + (item.lost || 0) && request.end < localNow()
```
ELSE:
```tsx
item.released > item.returned + (item.lost || 0)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0607 — ReleaseReturn (logical-and)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.released > item.returned + (item.lost || 0)
```
TRUE:
```tsx
request.end < localNow()
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0608 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:62–62`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!selection
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0609 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:66–66`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!fresh || !item || quantity < 1
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0610 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:68–68`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
quantity > (releasing ? item.quantity - item.released : item.released - item.returned - (item.lost || 0))
```
TRUE:
```tsx
{ setError('Quantity exceeds the remaining eligible quantity.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0611 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:68–68`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
releasing
```
TRUE:
```tsx
item.quantity - item.released
```
ELSE:
```tsx
item.released - item.returned - (item.lost || 0)
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0612 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:69–69`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
releasing && fresh.status !== 'Approved'
```
TRUE:
```tsx
{ setError('Only fully approved requests may be released.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0613 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:69–69`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
releasing
```
TRUE:
```tsx
fresh.status !== 'Approved'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0614 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
entry.resourceId === item.resourceId
```
TRUE:
```tsx
{ ...entry, condition, released: entry.released + (releasing ? quantity : 0), returned: entry.returned + (!releasing && condition !== 'Lost' ? quantity : 0), lost: (entry.lost || 0) + (!releasing && condition === 'Lost' ? quantity : 0) }
```
ELSE:
```tsx
entry
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0615 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
releasing
```
TRUE:
```tsx
quantity
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0616 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!releasing && condition !== 'Lost'
```
TRUE:
```tsx
quantity
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0617 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!releasing
```
TRUE:
```tsx
condition !== 'Lost'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0618 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!releasing && condition === 'Lost'
```
TRUE:
```tsx
quantity
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0619 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:71–71`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!releasing
```
TRUE:
```tsx
condition === 'Lost'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0620 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:72–72`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!releasing
```
TRUE:
```tsx
items.every(entry => entry.released === entry.quantity && entry.returned === entry.quantity)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0621 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:72–72`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
entry.released === entry.quantity
```
TRUE:
```tsx
entry.returned === entry.quantity
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0622 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
completed && fresh.type === 'Equipment'
```
TRUE:
```tsx
{ status: 'Completed' as const }
```
ELSE:
```tsx
{}
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0623 — submit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
completed
```
TRUE:
```tsx
fresh.type === 'Equipment'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0624 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
releasing
```
TRUE:
```tsx
'Released'
```
ELSE:
```tsx
condition === 'Lost' ? 'Loss recorded, not returned' : 'Returned'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0625 — submit (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:73–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
condition === 'Lost'
```
TRUE:
```tsx
'Loss recorded, not returned'
```
ELSE:
```tsx
'Returned'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0626 — submit (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-management.tsx:74–74`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Damaged', 'Lost'].includes(condition)
```
TRUE:
```tsx
onIncident({ id: `incident-${Date.now()}`, requestId: fresh.id, resourceId: item.resourceId, quantity, type: condition, details: remarks, personnel: user.name, time: new Date().toISOString() });
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0627 — ReleaseReturn (ternary)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === 'Release Equipment'
```
TRUE:
```tsx
'Release'
```
ELSE:
```tsx
'Return / Inspect'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0628 — ReleaseReturn (logical-and)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:81–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
selection
```
TRUE:
```tsx
<Modal title={tab === 'Release Equipment' ? 'Release equipment' : 'Return & inspect equipment'} onClose={() => setSelection(null)}><form className="space-y-5" onSubmit={submit}>
      <Notice>{selection.request.id} · {selection.request.requester} · Responsible personnel: {user.name} · {new Date().toLocaleString()}</Notice>
      <Field label="Quantity"><input type="number" name="quantity" min={1} required className={fieldClass} /></Field>
      <Field label="Equipment condition / inspection results"><select name="condition" className={fieldClass}><option>Good</option>{tab !== 'Release Equipment' && <><option>Damaged</option><option>Lost</option></>}</select></Field>
      <Field label="Remarks"><textarea name="remarks" required rows={3} className={fieldClass} /></Field>
      {error && <Notice error>{error}</Notice>}<button className={primary}>Confirm {tab === 'Release Equipment' ? 'Release' : 'Return / Inspection'}</button>
    </form></Modal>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0629 — ReleaseReturn (ternary)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:81–81`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === 'Release Equipment'
```
TRUE:
```tsx
'Release equipment'
```
ELSE:
```tsx
'Return & inspect equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0630 — ReleaseReturn (logical-and)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:84–84`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab !== 'Release Equipment'
```
TRUE:
```tsx
<><option>Damaged</option><option>Lost</option></>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0631 — ReleaseReturn (logical-and)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:86–86`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
<Notice error>{error}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0632 — ReleaseReturn (ternary)
Affected screens SCR-052, SCR-053, SCR-054, SCR-055. Source `src/space-pass-management.tsx:86–86`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === 'Release Equipment'
```
TRUE:
```tsx
'Release'
```
ELSE:
```tsx
'Return / Inspection'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0633 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:96–96`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Role Management'
```
TRUE:
```tsx
return <Card title="Official roles & permissions" description="Exactly 11 roles. Each account has one assigned role. The administrator is not an approving authority."><DataTable columns={['Role', 'Permission summary']} rows={roles.map(role => [role, roleDescription(role)])} pageSize={11} /></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0634 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:97–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Department Management'
```
TRUE:
```tsx
return <Card title="Department directory" description="Eight official departments. The combined Business, Hospitality and Tourism Management department remains one unit."><DataTable columns={['Department', 'Account', 'Designated Adviser', 'Designated Dean']} rows={departments.map((department, index) => [
    department,
    state.users.filter(user => user.department === department).length,
    state.users.find(user => user.role === 'Adviser' && user.department === department)?.name || `Designated Adviser ${index + 1} · demo directory`,
    state.users.find(user => user.role === 'Dean' && user.department === department)?.name || `Designated Dean ${index + 1} · demo directory`,
  ])} pageSize={8} /><p className="mt-4 text-sm text-slate-600">Assign actual personnel through User Management. Directory placeholders are explicitly demonstration assignments.</p></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0635 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:100–100`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser'
```
TRUE:
```tsx
user.department === department
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0636 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:101–101`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Dean'
```
TRUE:
```tsx
user.department === department
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0637 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:103–103`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'Audit Logs'
```
TRUE:
```tsx
return <Card title="Audit logs" description="Prototype activity is timestamped locally; this is not a tamper-proof server audit trail."><DataTable columns={['User', 'Role', 'Action', 'Affected Record', 'Date & Time', 'Details']} rows={state.logs.map(log => [log.user, log.role, log.action, log.record, new Date(log.time).toLocaleString(), log.details])} /></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0638 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:104–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
page === 'System Settings'
```
TRUE:
```tsx
return <Card title="System settings" description="Configuration preview for the Laravel implementation. No integration is active and no private credentials are displayed."><form className="space-y-6" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); onSettings(Object.fromEntries(Array.from(data.entries()).map(([key, value]) => [key, String(value)]))); setMessage('Configuration preview saved on this device. Integrations remain disconnected.'); }}>
    <div className="grid gap-5 md:grid-cols-2"><Field label="Institutional name"><input name="institution" defaultValue={state.settings.institution || 'Divine Word College of Calapan'} className={fieldClass} /></Field><Field label="School email domain"><input readOnly value="@dwcc.edu.ph" className={fieldClass} /></Field>
      <Field label="In-system notifications"><select name="inSystem" defaultValue={state.settings.inSystem || 'Enabled'} className={fieldClass}><option>Enabled</option><option>Disabled in preview</option></select></Field>
      <Field label="Firebase push notification preference"><select name="push" defaultValue={state.settings.push || 'Enabled (not connected)'} className={fieldClass}><option>Enabled (not connected)</option><option>Disabled</option></select></Field>
      <Field label="Google Calendar integration"><input readOnly value="Disconnected · only approved facilities may sync" className={fieldClass} /></Field><Field label="Firebase integration"><input readOnly value="Disconnected · server configuration required" className={fieldClass} /></Field>
      <Field label="Account security"><input readOnly value="Password confirmation + explicit signature consent" className={fieldClass} /></Field><Field label="Private credentials"><input readOnly value="Managed outside this UI · never exposed" className={fieldClass} /></Field></div>
    <Notice>School email is used for verification and recovery only. Ordinary request notifications are in-system and Firebase push; no SMS or request-email settings are provided.</Notice>{message && <Notice>{message}</Notice>}<button className={primary}>Save configuration preview</button>
  </form></Card>;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0639 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:110–110`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<Notice>{message}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0640 — AdminPage (ternary)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:115–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.active
```
TRUE:
```tsx
'Active'
```
ELSE:
```tsx
'Inactive'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0641 — AdminPage (ternary)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:116–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
item.id === user.id
```
TRUE:
```tsx
{ ...item, active: !item.active }
```
ELSE:
```tsx
item
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0642 — AdminPage (ternary)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:116–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.active
```
TRUE:
```tsx
'Deactivated'
```
ELSE:
```tsx
'Activated'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0643 — AdminPage (ternary)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:116–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.active
```
TRUE:
```tsx
'Deactivate'
```
ELSE:
```tsx
'Activate'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0644 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:118–118`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<div className="mt-4"><Notice>{message}</Notice></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0645 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:119–131`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
editing
```
TRUE:
```tsx
<Modal title="Personnel account details" onClose={() => setEditing(null)}><form className="space-y-5" onSubmit={event => {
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
    </form></Modal>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0646 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:121–121`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
state.users.some(user => user.id !== editing.id && user.email === editing.email)
```
TRUE:
```tsx
{ setMessage('An account already uses that email address.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0647 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:121–121`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id !== editing.id
```
TRUE:
```tsx
user.email === editing.email
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0648 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:122–122`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Student', 'Adviser', 'Dean'].includes(editing.role) && !departments.includes(editing.department)
```
TRUE:
```tsx
{ setMessage('Assign one of the eight official departments to this account.'); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0649 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:122–122`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Student', 'Adviser', 'Dean'].includes(editing.role)
```
TRUE:
```tsx
!departments.includes(editing.department)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0650 — AdminPage (if)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Adviser', 'Dean'].includes(editing.role) && state.users.some(user => user.id !== editing.id && user.role === editing.role && user.department === editing.department && user.active && editing.active)
```
TRUE:
```tsx
{ setMessage(`An active ${editing.role} is already assigned to this department. Update the existing assignment first.`); return; }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0651 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Adviser', 'Dean'].includes(editing.role)
```
TRUE:
```tsx
state.users.some(user => user.id !== editing.id && user.role === editing.role && user.department === editing.department && user.active && editing.active)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0652 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id !== editing.id && user.role === editing.role && user.department === editing.department && user.active
```
TRUE:
```tsx
editing.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0653 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id !== editing.id && user.role === editing.role && user.department === editing.department
```
TRUE:
```tsx
user.active
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0654 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id !== editing.id && user.role === editing.role
```
TRUE:
```tsx
user.department === editing.department
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0655 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id !== editing.id
```
TRUE:
```tsx
user.role === editing.role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0656 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id === editing.id
```
TRUE:
```tsx
user.role === 'Student'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0657 — AdminPage (logical-and)
Affected screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062. Source `src/space-pass-management.tsx:130–130`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<Notice error>{message}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0658 — module (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:43–43`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Student'
```
TRUE:
```tsx
return ['Dashboard', 'Calendar', 'FACI Request', 'Equipment Request', 'My Requests', 'Notifications', 'Appeal', 'Reports'];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0659 — module (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:44–44`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'Adviser'
```
TRUE:
```tsx
return ['Dashboard', 'Calendar', 'FACI Request', 'Equipment Request', 'Approval Queue', 'Request History', 'Notifications', 'Reports'];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0660 — module (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:45–45`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Dean', 'VPAA'].includes(role)
```
TRUE:
```tsx
return ['Dashboard', 'Calendar', 'FACI Requests', 'Approval Queue', 'LOI Review', 'Request History', 'Notifications', 'Reports'];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0661 — module (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:46–46`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'VPA'
```
TRUE:
```tsx
return ['Dashboard', 'Calendar', 'FACI Requests', 'Approval Queue', 'Request History', 'Notifications', 'Reports'];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0662 — module (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:47–47`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'System Administrator'
```
TRUE:
```tsx
return ['Dashboard', 'Calendar', 'User Management', 'Role Management', 'Department Management', 'Resource Overview', 'System Reports', 'Audit Logs', 'System Settings'];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0663 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:48–48`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
['Facility Management']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0664 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:49–49`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
['Technical Services']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0665 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:50–50`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
['FACI Requests']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0666 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:51–51`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
['Service Requests']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0667 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:52–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!['COMLAB', 'ISSO'].includes(role)
```
TRUE:
```tsx
['Equipment Incidents']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0668 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:88–88`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
owner === 'COMLAB'
```
TRUE:
```tsx
'Laboratory'
```
ELSE:
```tsx
'Activity Space'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0669 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:92–92`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
owner === 'GS Supervisor'
```
TRUE:
```tsx
'Furniture & ventilation'
```
ELSE:
```tsx
owner === 'COMLAB' ? 'Computer accessories' : 'Audio / visual'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0670 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:92–92`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
owner === 'COMLAB'
```
TRUE:
```tsx
'Computer accessories'
```
ELSE:
```tsx
'Audio / visual'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0671 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 0
```
TRUE:
```tsx
'Froydor Dolomay'
```
ELSE:
```tsx
index === 1 ? 'Alex Rivera' : `${role} Demo`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0672 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 1
```
TRUE:
```tsx
'Alex Rivera'
```
ELSE:
```tsx
`${role} Demo`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0673 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:104–104`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Student', 'Adviser', 'Dean'].includes(role)
```
TRUE:
```tsx
departments[0]
```
ELSE:
```tsx
role
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0674 — workflow (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:116–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
return [{ key: 'service', label: 'Technical service approval', roles: ['ISSO Lights and Sounds Personnel'] }];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0675 — workflow (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:117–117`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Equipment' && !request.parentId
```
TRUE:
```tsx
return [{ key: 'owners', label: 'Equipment owners · independent reviews', roles: owners, parallel: true }];
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0676 — workflow (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:117–117`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Equipment'
```
TRUE:
```tsx
!request.parentId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0677 — workflow (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:119–119`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.classification === 'Academic'
```
TRUE:
```tsx
stages.push({ key: 'vpaa', label: 'Academic request & LOI', roles: ['VPAA'] });
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0678 — workflow (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:120–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
office === 'COMLAB'
```
TRUE:
```tsx
{
    stages.push({ key: 'adviser', label: 'Department endorsement', roles: ['Adviser'] }, { key: 'dean', label: 'Dean review / LOI', roles: ['Dean'] });
  }
```
ELSE:
```tsx
if (request.classification === 'Academic') stages.push({ key: 'department', label: 'Adviser OR Dean', roles: ['Adviser', 'Dean'], either: true });
  else stages.push({ key: 'dean', label: 'Non-Academic request & LOI', roles: ['Dean'] });
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0679 — workflow (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:122–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.classification === 'Academic'
```
TRUE:
```tsx
stages.push({ key: 'department', label: 'Adviser OR Dean', roles: ['Adviser', 'Dean'], either: true });
```
ELSE:
```tsx
stages.push({ key: 'dean', label: 'Non-Academic request & LOI', roles: ['Dean'] });
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0680 — workflow (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:125–125`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
otherOwners.length
```
TRUE:
```tsx
stages.push({ key: 'owners', label: 'Equipment owners · independent reviews', roles: otherOwners, parallel: true });
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0681 — workflow (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:126–126`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
owners.includes(office)
```
TRUE:
```tsx
' & assigned equipment'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0682 — workflow (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:127–127`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.items.length
```
TRUE:
```tsx
'Final facility & linked-equipment approval'
```
ELSE:
```tsx
'Final facility approval'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0683 — stageComplete (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:132–132`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!stage.roles.length
```
TRUE:
```tsx
return false;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0684 — stageComplete (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:133–133`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.either
```
TRUE:
```tsx
stage.roles.some(role => request.approvals[approvalKey(stage, role)])
```
ELSE:
```tsx
stage.roles.every(role => request.approvals[approvalKey(stage, role)])
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0685 — approvalProgress (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:148–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft'
```
TRUE:
```tsx
{
    stageLabel = 'Draft preparation · not yet submitted';
    assignedRoles = [];
    personnel = `${request.requester} · Requester`;
  }
```
ELSE:
```tsx
if (request.status === 'Returned for Revision') {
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
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0686 — approvalProgress (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:152–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Returned for Revision'
```
TRUE:
```tsx
{
    stageLabel = 'Authorized revision · waiting for requester';
    assignedRoles = [];
    personnel = `${request.requester} · Requester`;
  }
```
ELSE:
```tsx
if (request.status === 'Rejected' || request.status === 'Appeal Pending') {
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
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0687 — approvalProgress (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:156–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Rejected' || request.status === 'Appeal Pending'
```
TRUE:
```tsx
{
    stageLabel = request.status === 'Rejected' ? 'Rejected · approval stopped' : 'Appeal review · editing remains locked';
    assignedRoles = request.rejectingRole ? [request.rejectingRole] : [];
  }
```
ELSE:
```tsx
if (['Cancelled', 'Revoked', 'Expired'].includes(request.status)) {
    stageLabel = `${request.status} · no active approval stage`;
    assignedRoles = [];
    personnel = 'No personnel action pending';
  } else if (['Approved', 'Completed'].includes(request.status)) {
    stageLabel = scheduled ? 'Authorized resource-office schedule recorded'
      : request.status === 'Completed' ? 'Request completed' : 'Fully approved · all required stages completed';
    assignedRoles = [];
    personnel = scheduled ? `${facilityOwner(request, resources)} · Resource office` : 'No approval action pending';
  }
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0688 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:157–157`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Rejected'
```
TRUE:
```tsx
'Rejected · approval stopped'
```
ELSE:
```tsx
'Appeal review · editing remains locked'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0689 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:158–158`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.rejectingRole
```
TRUE:
```tsx
[request.rejectingRole]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0690 — approvalProgress (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:159–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Cancelled', 'Revoked', 'Expired'].includes(request.status)
```
TRUE:
```tsx
{
    stageLabel = `${request.status} · no active approval stage`;
    assignedRoles = [];
    personnel = 'No personnel action pending';
  }
```
ELSE:
```tsx
if (['Approved', 'Completed'].includes(request.status)) {
    stageLabel = scheduled ? 'Authorized resource-office schedule recorded'
      : request.status === 'Completed' ? 'Request completed' : 'Fully approved · all required stages completed';
    assignedRoles = [];
    personnel = scheduled ? `${facilityOwner(request, resources)} · Resource office` : 'No approval action pending';
  }
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0691 — approvalProgress (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:163–168`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Approved', 'Completed'].includes(request.status)
```
TRUE:
```tsx
{
    stageLabel = scheduled ? 'Authorized resource-office schedule recorded'
      : request.status === 'Completed' ? 'Request completed' : 'Fully approved · all required stages completed';
    assignedRoles = [];
    personnel = scheduled ? `${facilityOwner(request, resources)} · Resource office` : 'No approval action pending';
  }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0692 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:164–165`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
scheduled
```
TRUE:
```tsx
'Authorized resource-office schedule recorded'
```
ELSE:
```tsx
request.status === 'Completed' ? 'Request completed' : 'Fully approved · all required stages completed'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0693 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:165–165`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Completed'
```
TRUE:
```tsx
'Request completed'
```
ELSE:
```tsx
'Fully approved · all required stages completed'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0694 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:167–167`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
scheduled
```
TRUE:
```tsx
`${facilityOwner(request, resources)} · Resource office`
```
ELSE:
```tsx
'No approval action pending'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0695 — approvalProgress (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:169–173`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!personnel
```
TRUE:
```tsx
personnel = assignedRoles.map(role => {
    const account = users.find(user => user.active && user.role === role
      && (!['Adviser', 'Dean'].includes(role) || user.department === request.department));
    return account ? `${account.name} · ${role}` : `Assigned ${role}`;
  }).join(active?.either && awaiting ? ' OR ' : ' · Parallel review: ') || 'Select equipment to determine its approving office';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0696 — approvalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:170–171`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.active && user.role === role
```
TRUE:
```tsx
(!['Adviser', 'Dean'].includes(role) || user.department === request.department)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0697 — approvalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:170–170`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.active
```
TRUE:
```tsx
user.role === role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0698 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:172–172`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
account
```
TRUE:
```tsx
`${account.name} · ${role}`
```
ELSE:
```tsx
`Assigned ${role}`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0699 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:173–173`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
active?.either && awaiting
```
TRUE:
```tsx
' OR '
```
ELSE:
```tsx
' · Parallel review: '
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0700 — approvalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:173–173`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
active?.either
```
TRUE:
```tsx
awaiting
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0701 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:175–175`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft'
```
TRUE:
```tsx
0
```
ELSE:
```tsx
completed
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0702 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:177–177`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft'
```
TRUE:
```tsx
0
```
ELSE:
```tsx
scheduled ? 100 : stages.length ? Math.round(completed / stages.length * 100) : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0703 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:177–177`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
scheduled
```
TRUE:
```tsx
100
```
ELSE:
```tsx
stages.length ? Math.round(completed / stages.length * 100) : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0704 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:177–177`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stages.length
```
TRUE:
```tsx
Math.round(completed / stages.length * 100)
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0705 — approvalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:179–179`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
awaiting
```
TRUE:
```tsx
active?.key
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0706 — approvalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:180–180`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
awaiting && Boolean(active?.parallel)
```
TRUE:
```tsx
pendingRoles.length > 1
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0707 — approvalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:180–180`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
awaiting
```
TRUE:
```tsx
Boolean(active?.parallel)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0708 — canSee (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:184–184`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'System Administrator'
```
TRUE:
```tsx
return true;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0709 — canSee (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:185–185`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Student'
```
TRUE:
```tsx
return request.requesterId === user.id;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0710 — canSee (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:186–187`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Adviser', 'Dean'].includes(user.role)
```
TRUE:
```tsx
return request.requesterId === user.id
    || request.department === user.department && (request.type === 'Facility' || Boolean(request.parentId));
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0711 — canSee (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:187–187`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.department === user.department
```
TRUE:
```tsx
(request.type === 'Facility' || Boolean(request.parentId))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0712 — canSee (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:188–188`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'VPAA'
```
TRUE:
```tsx
return request.type === 'Facility' && request.classification === 'Academic';
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0713 — canSee (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:188–188`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
request.classification === 'Academic'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0714 — canSee (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:189–189`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'VPA'
```
TRUE:
```tsx
return request.type === 'Facility' || Boolean(request.parentId);
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0715 — canSee (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:190–190`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
facilityOwner(request, resources) === user.role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0716 — canSee (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:192–192`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
user.role === 'ISSO Lights and Sounds Personnel'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0717 — canApprove (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:195–195`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!canSee(user, request, resources) || !['Submitted', 'Pending Approval'].includes(request.status) || request.parentId
```
TRUE:
```tsx
return false;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0718 — canApprove (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:197–197`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage?.roles.includes(user.role)
```
TRUE:
```tsx
!request.approvals[approvalKey(stage!, user.role)]
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0719 — canEdit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:200–201`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id === request.requesterId
```
TRUE:
```tsx
(request.status === 'Returned for Revision'
    || ['Draft', 'Submitted', 'Pending Approval'].includes(request.status) && Object.keys(request.approvals).length === 0)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0720 — canEdit (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:201–201`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Draft', 'Submitted', 'Pending Approval'].includes(request.status)
```
TRUE:
```tsx
Object.keys(request.approvals).length === 0
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0721 — stock (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:207–208`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Submitted', 'Pending Approval', 'Approved'].includes(request.status)
```
TRUE:
```tsx
(!start || !end || request.start < end && request.end > start)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0722 — stock (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:208–208`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.start < end
```
TRUE:
```tsx
request.end > start
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0723 — conflict (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:214–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
record.id !== request.id && record.type === 'Facility' && record.facilityId === request.facilityId
    && ['Submitted', 'Pending Approval', 'Approved'].includes(record.status)
    && record.start < request.end
```
TRUE:
```tsx
record.end > request.start
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0724 — conflict (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:214–216`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
record.id !== request.id && record.type === 'Facility' && record.facilityId === request.facilityId
    && ['Submitted', 'Pending Approval', 'Approved'].includes(record.status)
```
TRUE:
```tsx
record.start < request.end
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0725 — conflict (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:214–215`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
record.id !== request.id && record.type === 'Facility' && record.facilityId === request.facilityId
```
TRUE:
```tsx
['Submitted', 'Pending Approval', 'Approved'].includes(record.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0726 — conflict (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:214–214`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
record.id !== request.id && record.type === 'Facility'
```
TRUE:
```tsx
record.facilityId === request.facilityId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0727 — conflict (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:214–214`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
record.id !== request.id
```
TRUE:
```tsx
record.type === 'Facility'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0728 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:221–221`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 3
```
TRUE:
```tsx
'other-student'
```
ELSE:
```tsx
index === 2 ? 'demo-1' : 'demo-0'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0729 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:221–221`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 2
```
TRUE:
```tsx
'demo-1'
```
ELSE:
```tsx
'demo-0'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0730 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:222–222`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 3
```
TRUE:
```tsx
'Jamie Santos (demo)'
```
ELSE:
```tsx
index === 2 ? 'Alex Rivera' : 'Froydor Dolomay'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0731 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:222–222`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 2
```
TRUE:
```tsx
'Alex Rivera'
```
ELSE:
```tsx
'Froydor Dolomay'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0732 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:223–223`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 2
```
TRUE:
```tsx
'Adviser'
```
ELSE:
```tsx
'Student'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0733 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:223–223`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 3
```
TRUE:
```tsx
departments[4]
```
ELSE:
```tsx
departments[0]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0734 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:224–224`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index % 2
```
TRUE:
```tsx
'facility-COMLAB-0'
```
ELSE:
```tsx
'facility-ISSO-0'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0735 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:225–225`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index % 2
```
TRUE:
```tsx
'Non-Academic'
```
ELSE:
```tsx
'Academic'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0736 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:226–226`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index >= 4
```
TRUE:
```tsx
'14:00'
```
ELSE:
```tsx
'09:00'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0737 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:226–226`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index >= 4
```
TRUE:
```tsx
'17:00'
```
ELSE:
```tsx
'12:00'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0738 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 4
```
TRUE:
```tsx
'Rejected'
```
ELSE:
```tsx
index === 5 ? 'Approved' : index === 3 ? 'Returned for Revision' : 'Pending Approval'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0739 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 5
```
TRUE:
```tsx
'Approved'
```
ELSE:
```tsx
index === 3 ? 'Returned for Revision' : 'Pending Approval'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0740 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:227–227`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 3
```
TRUE:
```tsx
'Returned for Revision'
```
ELSE:
```tsx
'Pending Approval'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0741 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:229–229`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 4
```
TRUE:
```tsx
{ rejection: 'Requested schedule was unavailable. Please propose an alternative date.', rejectingRole: 'VPAA' as Role }
```
ELSE:
```tsx
{}
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0742 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:230–230`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 3
```
TRUE:
```tsx
{ revision: 'Please clarify the activity objectives and attach an updated floor plan.' }
```
ELSE:
```tsx
{}
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0743 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Approved'
```
TRUE:
```tsx
stages.length
```
ELSE:
```tsx
index === 7 ? stages.length - 1 : index === 6 ? 2 : index === 1 ? 2 : index === 2 ? 1 : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0744 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 7
```
TRUE:
```tsx
stages.length - 1
```
ELSE:
```tsx
index === 6 ? 2 : index === 1 ? 2 : index === 2 ? 1 : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0745 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 6
```
TRUE:
```tsx
2
```
ELSE:
```tsx
index === 1 ? 2 : index === 2 ? 1 : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0746 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 1
```
TRUE:
```tsx
2
```
ELSE:
```tsx
index === 2 ? 1 : 0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0747 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:247–247`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
index === 2
```
TRUE:
```tsx
1
```
ELSE:
```tsx
0
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0748 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:248–248`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.either
```
TRUE:
```tsx
stage.roles.slice(0, 1)
```
ELSE:
```tsx
stage.roles
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0749 — seedState (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-model.ts:249–249`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
role === 'VPAA' || role === 'Dean'
```
TRUE:
```tsx
['LOI']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0750 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:9–9`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipmentOnly
```
TRUE:
```tsx
'Equipment Requests'
```
ELSE:
```tsx
'Facility Requests'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0751 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–21`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
    && (!status || request.status === status) && (!classification || request.classification === classification)
    && (!department || request.department === department) && (!facility || request.facilityId === facility)
    && (!date || request.start.slice(0, 10) <= date && request.end.slice(0, 10) >= date)
```
TRUE:
```tsx
`${request.id} ${request.title} ${request.requester} ${request.department}`.toLowerCase().includes(search.toLowerCase())
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0752 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–20`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
    && (!status || request.status === status) && (!classification || request.classification === classification)
    && (!department || request.department === department) && (!facility || request.facilityId === facility)
```
TRUE:
```tsx
(!date || request.start.slice(0, 10) <= date && request.end.slice(0, 10) >= date)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0753 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
    && (!status || request.status === status) && (!classification || request.classification === classification)
    && (!department || request.department === department)
```
TRUE:
```tsx
(!facility || request.facilityId === facility)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0754 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
    && (!status || request.status === status) && (!classification || request.classification === classification)
```
TRUE:
```tsx
(!department || request.department === department)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0755 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–18`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
    && (!status || request.status === status)
```
TRUE:
```tsx
(!classification || request.classification === classification)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0756 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–18`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
    && (!queue || canApprove(user, request, state.resources))
```
TRUE:
```tsx
(!status || request.status === status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0757 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–17`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(queue || (equipmentOnly || type === 'Equipment Requests' ? ['Equipment', 'Service'].includes(request.type) : request.type === 'Facility'))
```
TRUE:
```tsx
(!queue || canApprove(user, request, state.resources))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0758 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:16–16`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
equipmentOnly || type === 'Equipment Requests'
```
TRUE:
```tsx
['Equipment', 'Service'].includes(request.type)
```
ELSE:
```tsx
request.type === 'Facility'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0759 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:20–20`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.start.slice(0, 10) <= date
```
TRUE:
```tsx
request.end.slice(0, 10) >= date
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0760 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:22–22`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
queue
```
TRUE:
```tsx
'Requests awaiting your review'
```
ELSE:
```tsx
'Request records'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0761 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!queue && !equipmentOnly && !facilityOnly
```
TRUE:
```tsx
<Tabs values={['Facility Requests', 'Equipment Requests']} value={type} onChange={setType} label="My request type" />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0762 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!queue && !equipmentOnly
```
TRUE:
```tsx
!facilityOnly
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0763 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!queue
```
TRUE:
```tsx
!equipmentOnly
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0764 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:28–30`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
queue
```
TRUE:
```tsx
<><Field label="Department"><select value={department} onChange={event => setDepartment(event.target.value)} className={fieldClass}><option value="">All authorized departments</option>{Array.from(new Set(records.map(request => request.department))).map(value => <option key={value}>{value}</option>)}</select></Field>
        <Field label="Classification"><select value={classification} onChange={event => setClassification(event.target.value)} className={fieldClass}><option value="">All classifications</option><option>Academic</option><option>Non-Academic</option></select></Field>
        <Field label="Facility"><select value={facility} onChange={event => setFacility(event.target.value)} className={fieldClass}><option value="">All applicable facilities</option>{state.resources.filter(resource => resource.kind === 'Facility' && records.some(request => request.facilityId === resource.id)).map(resource => <option key={resource.id} value={resource.id}>{resource.name}</option>)}</select></Field></>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0765 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:30–30`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource.kind === 'Facility'
```
TRUE:
```tsx
records.some(request => request.facilityId === resource.id)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0766 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:33–33`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
<p className="text-xs text-slate-600">Linked to {request.parentId}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0767 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:35–35`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
state.resources.find(resource => resource.id === request.facilityId)?.name
```
ELSE:
```tsx
request.type === 'Service' ? state.resources.find(resource => resource.id === request.serviceId)?.name : request.items.filter(item => !['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role) || state.resources.find(resource => resource.id === item.resourceId)?.owner === user.role).map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join(', ')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0768 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:35–35`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
state.resources.find(resource => resource.id === request.serviceId)?.name
```
ELSE:
```tsx
request.items.filter(item => !['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role) || state.resources.find(resource => resource.id === item.resourceId)?.owner === user.role).map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join(', ')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0769 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:37–37`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
'Track via linked facility'
```
ELSE:
```tsx
currentStage(request, state.resources)?.label || 'All stages completed'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0770 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
queue
```
TRUE:
```tsx
'Review'
```
ELSE:
```tsx
'View / Track'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0771 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
canEdit(user, request)
```
TRUE:
```tsx
<button className={secondary} onClick={() => onEdit(request)}>Edit</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0772 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id === request.requesterId && !canEdit(user, request)
```
TRUE:
```tsx
<p className="max-w-48 text-xs text-slate-600">Editing locked: approvals recorded or status does not permit revision.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0773 — RequestTable (logical-and)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:38–38`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.id === request.requesterId
```
TRUE:
```tsx
!canEdit(user, request)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0774 — RequestTable (ternary)
Affected screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030. Source `src/space-pass-records.tsx:39–39`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
queue
```
TRUE:
```tsx
'No requests are currently at your approval stage.'
```
ELSE:
```tsx
'No requests match the selected tab and filters.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0775 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:46–46`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
state.requests.find(item => item.id === request.parentId)
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0776 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:48–48`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.linkedId
```
TRUE:
```tsx
state.requests.find(item => item.id === request.linkedId)
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0777 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:50–50`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser' && tracked.department === user.department && tracked.type === 'Facility'
```
TRUE:
```tsx
['Pending Approval', 'Submitted'].includes(tracked.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0778 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:50–50`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser' && tracked.department === user.department
```
TRUE:
```tsx
tracked.type === 'Facility'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0779 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:50–50`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Adviser'
```
TRUE:
```tsx
tracked.department === user.department
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0780 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:53–53`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
linked
```
TRUE:
```tsx
[linked]
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0781 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:54–54`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role !== 'Student'
```
TRUE:
```tsx
user.role !== 'Adviser'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0782 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
canDownload
```
TRUE:
```tsx
<button className={secondary} onClick={() => { if (!printDocument(formTitle(request, state.resources), ['Field', 'Details'], requestRows(request, state.resources))) onAction('popup', request); }}>Download authorized preview</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0783 — RequestDetail (if)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:59–59`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!printDocument(formTitle(request, state.resources), ['Field', 'Details'], requestRows(request, state.resources))
```
TRUE:
```tsx
onAction('popup', request);
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0784 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:61–61`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
<p className="mt-5 text-sm">Linked facility document: <b>{request.parentId}</b>. Its approvals govern final linked approval.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0785 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:64–64`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
document.loiData
```
TRUE:
```tsx
<iframe title={`Letter of Intent for ${document.id}`} src={document.loiData} className="h-96 w-full rounded-xl border border-[#dce5d7]" />
```
ELSE:
```tsx
<div className="rounded-xl bg-[#f2f6ec] p-6"><h3 className="text-base font-semibold">Sample Letter of Intent</h3><p className="mt-3 text-sm leading-7">Dear approving authority,<br />We respectfully request permission to conduct {document.title} on {document.start.replace('T', ' ')}. {document.purpose}<br /><br />Respectfully,<br />{document.requester}<br />{document.department}</p><p className="mt-4 text-xs text-slate-600">{document.loi || 'No uploaded LOI'} · This is a generated demonstration preview, not the original institutional document.</p></div>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0786 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:65–65`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
document.floorPlan
```
TRUE:
```tsx
<p className="mt-4 text-sm">Floor plan: {document.floorPlan}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0787 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:66–66`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
document.floorPlanData
```
TRUE:
```tsx
<iframe title="Optional floor plan" src={document.floorPlanData} className="mt-3 h-64 w-full rounded-xl border" />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0788 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:68–73`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
linked
```
TRUE:
```tsx
<Card title="Linked Equipment Request Form" description={`${linked.id} · Separate approval and signature records`}>
      <DataTable columns={['Item', 'Managing office', 'Requested', 'Status']} rows={linked.items.map(item => {
        const resource = state.resources.find(resource => resource.id === item.resourceId);
        return [resource?.name, resource?.owner, String(item.quantity), <Badge value={linked.status} />];
      })} />
    </Card>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0789 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:75–75`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tracked.type === 'Facility'
```
TRUE:
```tsx
<p className="mb-4 text-sm">{state.resources.find(resource => resource.id === tracked.facilityId)?.name} · {conflict(tracked, state.requests) || state.resources.find(resource => resource.id === tracked.facilityId)?.unavailable ? 'Conflict / unavailable — resolve before final approval' : 'No conflicting local reservation'}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0790 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:75–75`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
conflict(tracked, state.requests) || state.resources.find(resource => resource.id === tracked.facilityId)?.unavailable
```
TRUE:
```tsx
'Conflict / unavailable — resolve before final approval'
```
ELSE:
```tsx
'No conflicting local reservation'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0791 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:78–78`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resource
```
TRUE:
```tsx
String(stock(resource, state.requests.filter(record => record.id !== tracked.id && record.parentId !== tracked.id), tracked.start, tracked.end).available)
```
ELSE:
```tsx
'Unavailable'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0792 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:78–78`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
record.id !== tracked.id
```
TRUE:
```tsx
record.parentId !== tracked.id
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0793 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:79–79`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tracked.type === 'Service'
```
TRUE:
```tsx
'Technical service availability is checked against scheduled assignments, not stock quantities.'
```
ELSE:
```tsx
'No equipment requested.'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0794 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:82–82`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.appeals.length > 0
```
TRUE:
```tsx
<Card title="Appeal history">{request.appeals.map((appeal, index) => <div className="mb-3 rounded-xl bg-[#f3f6ed] p-4 text-sm" key={index}><Badge value={appeal.status} /><p className="mt-2">{appeal.reason}</p><p className="mt-2 text-slate-600">{new Date(appeal.time).toLocaleString()} · {appeal.resolution || 'Awaiting authorized review. Editing remains locked.'}</p></div>)}</Card>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0795 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:83–83`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.cancellation
```
TRUE:
```tsx
<Notice>Cancellation / revocation reason: {request.cancellation}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0796 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:86–90`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
approval
```
TRUE:
```tsx
<>
          <button className={primary} onClick={() => onAction('approve', tracked)}>{user.role === 'VPA' && tracked.linkedId ? 'Final approval · Facility + Linked Equipment' : ['COMLAB', 'ISSO'].includes(user.role) && tracked.linkedId ? 'Approve facility & assigned equipment' : ['VPAA', 'Dean'].includes(user.role) ? 'Approve Request & applicable LOI' : 'Approve / Endorse'}</button>
          <button className={secondary} onClick={() => onAction('reject', tracked)}>Reject</button>
          <button className={secondary} onClick={() => onAction('revision', tracked)}>Request Authorized Revision</button>
        </>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0797 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'VPA' && tracked.linkedId
```
TRUE:
```tsx
'Final approval · Facility + Linked Equipment'
```
ELSE:
```tsx
['COMLAB', 'ISSO'].includes(user.role) && tracked.linkedId ? 'Approve facility & assigned equipment' : ['VPAA', 'Dean'].includes(user.role) ? 'Approve Request & applicable LOI' : 'Approve / Endorse'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0798 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'VPA'
```
TRUE:
```tsx
tracked.linkedId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0799 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(user.role) && tracked.linkedId
```
TRUE:
```tsx
'Approve facility & assigned equipment'
```
ELSE:
```tsx
['VPAA', 'Dean'].includes(user.role) ? 'Approve Request & applicable LOI' : 'Approve / Endorse'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0800 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO'].includes(user.role)
```
TRUE:
```tsx
tracked.linkedId
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0801 — RequestDetail (ternary)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:87–87`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['VPAA', 'Dean'].includes(user.role)
```
TRUE:
```tsx
'Approve Request & applicable LOI'
```
ELSE:
```tsx
'Approve / Endorse'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0802 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:91–91`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
classificationCorrection
```
TRUE:
```tsx
<button className={secondary} onClick={() => onAction('classify', tracked)}>Correct Activity Classification</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0803 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:92–92`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn && canEdit(user, request)
```
TRUE:
```tsx
<button className={secondary} onClick={() => onAction('edit', request)}>Edit request</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0804 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:92–92`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn
```
TRUE:
```tsx
canEdit(user, request)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0805 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:93–93`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn && !outstanding && ['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision'].includes(request.status)
```
TRUE:
```tsx
<button className={secondary} onClick={() => onAction('cancel', request)}>Cancel request · reason required</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0806 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:93–93`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn && !outstanding
```
TRUE:
```tsx
['Draft', 'Submitted', 'Pending Approval', 'Approved', 'Returned for Revision'].includes(request.status)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0807 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:93–93`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn
```
TRUE:
```tsx
!outstanding
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0808 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:94–94`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn && request.status === 'Rejected'
```
TRUE:
```tsx
<button className={primary} onClick={() => onAction('appeal', request)}>Submit Appeal</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0809 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:94–94`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn
```
TRUE:
```tsx
request.status === 'Rejected'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0810 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:95–95`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Appeal Pending' && request.rejectingRole === user.role
```
TRUE:
```tsx
<><button className={primary} onClick={() => onAction('appeal-authorize', request)}>Authorize revision after appeal</button><button className={secondary} onClick={() => onAction('appeal-deny', request)}>Deny appeal</button></>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0811 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:95–95`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Appeal Pending'
```
TRUE:
```tsx
request.rejectingRole === user.role
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0812 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:96–96`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Approved' && Object.values(request.approvals).some(record => record.role === user.role)
```
TRUE:
```tsx
<button className={secondary} onClick={() => onAction('revoke', request)}>Revoke approval · reason required</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0813 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:96–96`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Approved'
```
TRUE:
```tsx
Object.values(request.approvals).some(record => record.role === user.role)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0814 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:97–97`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service' && request.status === 'Approved' && user.role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
<button className={primary} onClick={() => onAction('complete', request)}>Mark Service Completed</button>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0815 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:97–97`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service' && request.status === 'Approved'
```
TRUE:
```tsx
user.role === 'ISSO Lights and Sounds Personnel'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0816 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:97–97`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
request.status === 'Approved'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0817 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:99–99`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!approval && !isOwn
```
TRUE:
```tsx
<p className="mt-3 text-sm text-slate-600">You can review authorized details. No institutional approval action is available to your role at this stage.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0818 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:99–99`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!approval
```
TRUE:
```tsx
!isOwn
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0819 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:100–100`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn && !canEdit(user, request)
```
TRUE:
```tsx
<p className="mt-3 text-sm text-slate-600">Editing is locked after an approval or rejection. An appeal submission does not unlock editing; an authorized resolution is required.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0820 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:100–100`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn
```
TRUE:
```tsx
!canEdit(user, request)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0821 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:101–101`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn && outstanding
```
TRUE:
```tsx
<p className="mt-3 text-sm text-slate-600">Equipment is still released to you. Resolve the outstanding return or incident with its managing office before cancellation.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0822 — RequestDetail (logical-and)
Affected screens SCR-031, SCR-032, SCR-033. Source `src/space-pass-records.tsx:101–101`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
isOwn
```
TRUE:
```tsx
outstanding
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0823 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:106–106`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role)
```
TRUE:
```tsx
'Equipment Request Reports'
```
ELSE:
```tsx
'Facility Request Reports'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0824 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:110–110`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
['Technical Service Reports']
```
ELSE:
```tsx
[]
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0825 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment Request Reports' && user.role !== 'ISSO Lights and Sounds Personnel'
```
TRUE:
```tsx
['Equipment', 'Service'].includes(request.type)
```
ELSE:
```tsx
request.type === (type === 'Facility Request Reports' ? 'Facility' : type === 'Technical Service Reports' ? 'Service' : 'Equipment')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0826 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Equipment Request Reports'
```
TRUE:
```tsx
user.role !== 'ISSO Lights and Sounds Personnel'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0827 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Facility Request Reports'
```
TRUE:
```tsx
'Facility'
```
ELSE:
```tsx
type === 'Technical Service Reports' ? 'Service' : 'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0828 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:111–111`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
type === 'Technical Service Reports'
```
TRUE:
```tsx
'Service'
```
ELSE:
```tsx
'Equipment'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0829 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–117`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from) && (!filters.to || request.start.slice(0, 10) <= filters.to)
    && (!filters.after || request.start.slice(11) >= filters.after) && (!filters.before || request.start.slice(11) <= filters.before)
    && (!filters.department || request.department === filters.department)
    && (!filters.resource || request.facilityId === filters.resource || request.items.some(item => item.resourceId === filters.resource))
```
TRUE:
```tsx
`${request.id} ${request.title} ${request.requester} ${request.department} ${request.items.map(item => state.resources.find(resource => resource.id === item.resourceId)?.name).join(' ')}`.toLowerCase().includes(filters.search.toLowerCase())
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0830 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–116`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from) && (!filters.to || request.start.slice(0, 10) <= filters.to)
    && (!filters.after || request.start.slice(11) >= filters.after) && (!filters.before || request.start.slice(11) <= filters.before)
    && (!filters.department || request.department === filters.department)
```
TRUE:
```tsx
(!filters.resource || request.facilityId === filters.resource || request.items.some(item => item.resourceId === filters.resource))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0831 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from) && (!filters.to || request.start.slice(0, 10) <= filters.to)
    && (!filters.after || request.start.slice(11) >= filters.after) && (!filters.before || request.start.slice(11) <= filters.before)
```
TRUE:
```tsx
(!filters.department || request.department === filters.department)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0832 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–114`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from) && (!filters.to || request.start.slice(0, 10) <= filters.to)
    && (!filters.after || request.start.slice(11) >= filters.after)
```
TRUE:
```tsx
(!filters.before || request.start.slice(11) <= filters.before)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0833 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–114`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from) && (!filters.to || request.start.slice(0, 10) <= filters.to)
```
TRUE:
```tsx
(!filters.after || request.start.slice(11) >= filters.after)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0834 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–113`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
    && (!filters.from || request.end.slice(0, 10) >= filters.from)
```
TRUE:
```tsx
(!filters.to || request.start.slice(0, 10) <= filters.to)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0835 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:112–113`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(!filters.status || request.status === filters.status)
```
TRUE:
```tsx
(!filters.from || request.end.slice(0, 10) >= filters.from)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0836 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:120–120`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Facility'
```
TRUE:
```tsx
state.resources.find(resource => resource.id === request.facilityId)?.name || ''
```
ELSE:
```tsx
request.type === 'Service' ? state.resources.find(resource => resource.id === request.serviceId)?.name || '' : request.items.map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join('; ')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0837 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:120–120`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
state.resources.find(resource => resource.id === request.serviceId)?.name || ''
```
ELSE:
```tsx
request.items.map(item => `${state.resources.find(resource => resource.id === item.resourceId)?.name} × ${item.quantity}`).join('; ')
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0838 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:126–126`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
user.role === 'Student'
```
TRUE:
```tsx
'My request summary'
```
ELSE:
```tsx
`${user.role} reports`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0839 — Reports (if)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:138–138`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!printDocument(`${user.role} · ${type}`, columns, filtered.map(values))
```
TRUE:
```tsx
setMessage('Allow pop-ups to open the PDF print preview.');
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0840 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:138–138`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showCharts
```
TRUE:
```tsx
'Hide Charts'
```
ELSE:
```tsx
'Show Charts'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0841 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:140–140`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
message
```
TRUE:
```tsx
<Notice error>{message}</Notice>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0842 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:142–149`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showCharts
```
TRUE:
```tsx
<div className="grid gap-5 md:grid-cols-2"><Card title="Request status distribution">
      <svg viewBox={`0 0 440 ${Math.max(100, distribution.length * 45)}`} className="w-full" role="img" aria-label={distribution.length ? distribution.map(item => `${item.status}: ${item.count}`).join(', ') : 'No requests to chart'}>
        {distribution.map((item, index) => <g key={item.status}><text x="0" y={index * 45 + 20} fontSize="14" fill="#355343">{item.status}</text><rect x="170" y={index * 45 + 5} width={item.count / Math.max(1, ...distribution.map(value => value.count)) * 220} height="24" rx="5" fill="#6b9474" /><text x="405" y={index * 45 + 22} fontSize="14" fill="#254633">{item.count}</text></g>)}
      </svg>
      {!distribution.length && <p className="text-sm text-slate-600">No matching requests.</p>}
    </Card><Card title="Monthly request trend">{months.map(month => <div key={month.month} className="mb-5"><div className="mb-2 flex justify-between text-sm"><span>{month.month}</span><b>{month.count}</b></div><div className="h-3 rounded-full bg-[#e5eddf]"><div className="h-3 rounded-full bg-[#6b9474]" style={{ width: `${month.count / Math.max(1, ...months.map(item => item.count)) * 100}%` }} /></div></div>)}{!months.length && <p className="text-sm text-slate-600">No matching requests.</p>}
      <div className="mt-4 border-t border-[#dce5d7] pt-4 text-sm text-slate-600">Academic: {filtered.filter(request => request.classification === 'Academic').length} · Non-Academic: {filtered.filter(request => request.classification === 'Non-Academic').length}</div>
    </Card></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0843 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:143–143`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
distribution.length
```
TRUE:
```tsx
distribution.map(item => `${item.status}: ${item.count}`).join(', ')
```
ELSE:
```tsx
'No requests to chart'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0844 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:146–146`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!distribution.length
```
TRUE:
```tsx
<p className="text-sm text-slate-600">No matching requests.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0845 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:147–147`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!months.length
```
TRUE:
```tsx
<p className="text-sm text-slate-600">No matching requests.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0846 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:151–151`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role)
```
TRUE:
```tsx
<Card title="Borrowing, returns and incidents"><DataTable columns={['Equipment', 'Requested', 'Released', 'Returned', 'Remaining', 'Expected return']} rows={filtered.flatMap(request => request.items.filter(item => state.resources.find(resource => resource.id === item.resourceId)?.owner === user.role).map(item => [state.resources.find(resource => resource.id === item.resourceId)?.name, String(item.quantity), String(item.released), String(item.returned), String(item.released - item.returned), request.end.replace('T', ' ')]))} /></Card>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0847 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:152–162`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showCharts && user.role !== 'Student'
```
TRUE:
```tsx
<Card title={['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel', 'VPA'].includes(user.role) ? 'Resource utilization · matching records' : 'Approval history · matching records'}>
      <DataTable columns={['Resource / Approver', 'Requests / Decisions', 'Approved', 'Pending']} rows={['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel', 'VPA'].includes(user.role)
        ? state.resources.filter(resource => (user.role === 'VPA' || resource.owner === user.role) && filtered.some(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id))).map(resource => {
          const usage = filtered.filter(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id));
          return [resource.name, String(usage.length), String(usage.filter(request => request.status === 'Approved').length), String(usage.filter(request => request.status === 'Pending Approval').length)];
        })
        : Array.from(new Set(filtered.flatMap(request => Object.values(request.approvals).map(approval => approval.role)))).map(role => {
          const decisions = filtered.filter(request => Object.values(request.approvals).some(approval => approval.role === role));
          return [role, String(decisions.length), String(decisions.length), '0'];
        })} />
    </Card>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0848 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:152–152`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showCharts
```
TRUE:
```tsx
user.role !== 'Student'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0849 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:152–152`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel', 'VPA'].includes(user.role)
```
TRUE:
```tsx
'Resource utilization · matching records'
```
ELSE:
```tsx
'Approval history · matching records'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0850 — Reports (ternary)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:153–161`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['COMLAB', 'ISSO', 'Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel', 'VPA'].includes(user.role)
```
TRUE:
```tsx
state.resources.filter(resource => (user.role === 'VPA' || resource.owner === user.role) && filtered.some(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id))).map(resource => {
          const usage = filtered.filter(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id));
          return [resource.name, String(usage.length), String(usage.filter(request => request.status === 'Approved').length), String(usage.filter(request => request.status === 'Pending Approval').length)];
        })
```
ELSE:
```tsx
Array.from(new Set(filtered.flatMap(request => Object.values(request.approvals).map(approval => approval.role)))).map(role => {
          const decisions = filtered.filter(request => Object.values(request.approvals).some(approval => approval.role === role));
          return [role, String(decisions.length), String(decisions.length), '0'];
        })
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0851 — Reports (logical-and)
Affected screens SCR-063, SCR-064, SCR-065. Source `src/space-pass-records.tsx:154–154`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(user.role === 'VPA' || resource.owner === user.role)
```
TRUE:
```tsx
filtered.some(request => request.facilityId === resource.id || request.serviceId === resource.id || request.items.some(item => item.resourceId === resource.id))
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0852 — Card (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:10–10`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
(title || action)
```
TRUE:
```tsx
<div className="mb-5 flex flex-wrap items-start justify-between gap-3"><div>{title && <h2 className="text-lg font-semibold">{title}</h2>}{description && <p className="mt-1 max-w-3xl text-sm leading-6 text-slate-600">{description}</p>}</div>{action}</div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0853 — Card (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:10–10`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
title
```
TRUE:
```tsx
<h2 className="text-lg font-semibold">{title}</h2>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0854 — Card (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:10–10`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
description
```
TRUE:
```tsx
<p className="mt-1 max-w-3xl text-sm leading-6 text-slate-600">{description}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0855 — Field (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:14–14`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
hint
```
TRUE:
```tsx
<span className="mt-1 block text-xs font-normal leading-5 text-slate-600">{hint}</span>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0856 — Badge (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:17–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Approved', 'Completed', 'Active', 'Confirmed'].includes(value)
```
TRUE:
```tsx
'bg-[#dcebd7] text-[#285e45]'
```
ELSE:
```tsx
['Rejected', 'Revoked', 'Lost', 'Damaged', 'Overdue', 'Inactive'].includes(value) ? 'bg-red-50 text-red-800'
      : ['Pending Approval', 'Submitted', 'Appeal Pending', 'Temporarily reserved'].includes(value) ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-700'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0857 — Badge (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:18–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Rejected', 'Revoked', 'Lost', 'Damaged', 'Overdue', 'Inactive'].includes(value)
```
TRUE:
```tsx
'bg-red-50 text-red-800'
```
ELSE:
```tsx
['Pending Approval', 'Submitted', 'Appeal Pending', 'Temporarily reserved'].includes(value) ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-700'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0858 — Badge (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:19–19`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
['Pending Approval', 'Submitted', 'Appeal Pending', 'Temporarily reserved'].includes(value)
```
TRUE:
```tsx
'bg-amber-50 text-amber-800'
```
ELSE:
```tsx
'bg-slate-100 text-slate-700'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0859 — Notice (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
'alert'
```
ELSE:
```tsx
'status'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0860 — Notice (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:23–23`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
error
```
TRUE:
```tsx
'border-red-200 bg-red-50 text-red-800'
```
ELSE:
```tsx
'border-[#c9d9c2] bg-[#eef4e8] text-[#355343]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0861 — Tabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:28–28`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === value
```
TRUE:
```tsx
0
```
ELSE:
```tsx
-1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0862 — Tabs (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:30–30`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0863 — Tabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:32–32`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'Home'
```
TRUE:
```tsx
0
```
ELSE:
```tsx
event.key === 'End' ? values.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : values.length - 1)) % values.length
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0864 — Tabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:32–32`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'End'
```
TRUE:
```tsx
values.length - 1
```
ELSE:
```tsx
(index + (event.key === 'ArrowRight' ? 1 : values.length - 1)) % values.length
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0865 — Tabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:32–32`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'ArrowRight'
```
TRUE:
```tsx
1
```
ELSE:
```tsx
values.length - 1
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0866 — Tabs (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:34–34`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
tab === value
```
TRUE:
```tsx
primary
```
ELSE:
```tsx
secondary
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0867 — keydown (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:47–47`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key === 'Escape'
```
TRUE:
```tsx
{ event.preventDefault(); close.current(); }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0868 — keydown (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:48–48`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.key !== 'Tab'
```
TRUE:
```tsx
return;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0869 — keydown (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:50–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!list.length
```
TRUE:
```tsx
{ event.preventDefault(); dialog?.focus(); }
```
ELSE:
```tsx
if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0870 — keydown (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:51–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.shiftKey && document.activeElement === first
```
TRUE:
```tsx
{ event.preventDefault(); last.focus(); }
```
ELSE:
```tsx
if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0871 — keydown (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:51–51`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.shiftKey
```
TRUE:
```tsx
document.activeElement === first
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0872 — keydown (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:52–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!event.shiftKey && document.activeElement === last
```
TRUE:
```tsx
{ event.preventDefault(); first.focus(); }
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0873 — keydown (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:52–52`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!event.shiftKey
```
TRUE:
```tsx
document.activeElement === last
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0874 — Modal (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:57–57`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
event.target === event.currentTarget
```
TRUE:
```tsx
onClose();
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0875 — SignaturePreview (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:66–66`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
src && !failed
```
TRUE:
```tsx
<img alt={`Uploaded electronic signature of ${name}`} src={src} onError={() => setFailed(true)} className="mx-auto h-20 max-w-full object-contain" />
```
ELSE:
```tsx
<><Icon name="file" className="mx-auto h-7 w-7 text-[#59866c]" /><p className="mt-2 text-sm text-slate-600">No uploaded signature. Demo consent preview only.</p></>
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0876 — SignaturePreview (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:66–66`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
src
```
TRUE:
```tsx
!failed
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0877 — SignDialog (ternary)
Affected screens SCR-074. Source `src/space-pass-ui.tsx:81–81`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'text'
```
ELSE:
```tsx
'password'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0878 — SignDialog (ternary)
Affected screens SCR-074. Source `src/space-pass-ui.tsx:81–81`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
show
```
TRUE:
```tsx
'Hide'
```
ELSE:
```tsx
'Show'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0879 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:99–99`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
compact
```
TRUE:
```tsx
'space-y-2.5'
```
ELSE:
```tsx
'space-y-4'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0880 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:102–102`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.scheduleKind
```
TRUE:
```tsx
'Authorized resource-office scheduling'
```
ELSE:
```tsx
`${progress.completed} of ${progress.total} approval stages complete`
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0881 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:108–108`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stopped
```
TRUE:
```tsx
'bg-red-700'
```
ELSE:
```tsx
paused ? 'bg-amber-700' : 'bg-[#285e45]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0882 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:108–108`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
paused
```
TRUE:
```tsx
'bg-amber-700'
```
ELSE:
```tsx
'bg-[#285e45]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0883 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:110–110`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
compact
```
TRUE:
```tsx
'text-sm'
```
ELSE:
```tsx
'rounded-xl border border-[#cfddc6] bg-[#f4f8ee] p-4 text-sm'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0884 — ApprovalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:113–113`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
progress.independent
```
TRUE:
```tsx
<p className="mt-2 text-xs leading-5 text-slate-600">These equipment owners review independently; neither waits for the other.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0885 — ApprovalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:114–114`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft' && !compact
```
TRUE:
```tsx
<p className="mt-2 text-xs leading-5 text-slate-600">This is the planned approval route. No personnel review or temporary reservation starts until submission.</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0886 — ApprovalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:114–114`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft'
```
TRUE:
```tsx
!compact
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0887 — ApprovalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:115–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft' && !compact
```
TRUE:
```tsx
<p className="mt-2 text-xs leading-6 text-slate-600">After submission: {workflow(request, resources).map(stage => stage.roles.length ? `${stage.roles.join(stage.either ? ' OR ' : ' + ')}${stage.parallel ? ' (independent reviews)' : ''}` : 'Select equipment owners').join(' → ')}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0888 — ApprovalProgress (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:115–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.status === 'Draft'
```
TRUE:
```tsx
!compact
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0889 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:115–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.roles.length
```
TRUE:
```tsx
`${stage.roles.join(stage.either ? ' OR ' : ' + ')}${stage.parallel ? ' (independent reviews)' : ''}`
```
ELSE:
```tsx
'Select equipment owners'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0890 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:115–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.either
```
TRUE:
```tsx
' OR '
```
ELSE:
```tsx
' + '
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0891 — ApprovalProgress (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:115–115`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.parallel
```
TRUE:
```tsx
' (independent reviews)'
```
ELSE:
```tsx
''
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0892 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:122–122`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showSummary
```
TRUE:
```tsx
'Approval progress'
```
ELSE:
```tsx
'Approval history & stage details'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0893 — Tracker (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:123–123`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
showSummary
```
TRUE:
```tsx
<ApprovalProgress request={request} resources={resources} users={users} />
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0894 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:124–124`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stageComplete(request, stage)
```
TRUE:
```tsx
'border-[#bcd2b4] bg-[#eff5e9]'
```
ELSE:
```tsx
'border-[#dfe6da]'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0895 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:125–125`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stageComplete(request, stage)
```
TRUE:
```tsx
'✓ Complete'
```
ELSE:
```tsx
progress.activeKey === stage.key ? 'Current stage' : 'Remaining'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0896 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:125–125`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
progress.activeKey === stage.key
```
TRUE:
```tsx
'Current stage'
```
ELSE:
```tsx
'Remaining'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0897 — Tracker (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.either
```
TRUE:
```tsx
'· either approver accepted'
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0898 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
approval
```
TRUE:
```tsx
`${approval.name} · ${new Date(approval.time).toLocaleString()}`
```
ELSE:
```tsx
stage.either && stageComplete(request, stage) ? 'Alternative endorsement fulfilled' : 'Awaiting applicable review'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0899 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.either && stageComplete(request, stage)
```
TRUE:
```tsx
'Alternative endorsement fulfilled'
```
ELSE:
```tsx
'Awaiting applicable review'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0900 — Tracker (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
stage.either
```
TRUE:
```tsx
stageComplete(request, stage)
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0901 — Tracker (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
approval
```
TRUE:
```tsx
<><p className="mt-2 text-slate-600">{approval.remarks}</p><p className="my-3 text-xs text-slate-600">Separate demo signature records: {approval.documents.join(', ')}</p><SignaturePreview src={approval.signature.startsWith('data:image/') ? approval.signature : undefined} name={approval.name} />{approval.documentSignatures?.map(record => <p key={record.document} className="mt-2 text-xs text-slate-600">{record.document} · {record.name} · {new Date(record.time).toLocaleString()}</p>)}</>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0902 — Tracker (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:128–128`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
approval.signature.startsWith('data:image/')
```
TRUE:
```tsx
approval.signature
```
ELSE:
```tsx
undefined
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0903 — Tracker (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:132–132`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.rejection
```
TRUE:
```tsx
<div className="mt-4"><Notice error>{request.rejectingRole}: {request.rejection}</Notice></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0904 — Tracker (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:133–133`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.revision
```
TRUE:
```tsx
<div className="mt-4"><Notice>Authorized revision: {request.revision}</Notice></div>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0905 — DataTable (logical-and)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:144–144`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!rows.length
```
TRUE:
```tsx
<p className="p-8 text-sm text-slate-600">{empty}</p>
```
ELSE:
```tsx
Short-circuit: right side is not evaluated/rendered.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0906 — DataTable (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:146–146`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
rows.length === 1
```
TRUE:
```tsx
''
```
ELSE:
```tsx
's'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0907 — printDocument (if)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:154–154`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
!preview
```
TRUE:
```tsx
return false;
```
ELSE:
```tsx
Continue execution; no explicit else.
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0908 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:170–174`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Equipment'
```
TRUE:
```tsx
`${request.parentId ? 'Linked' : 'Standalone'} Equipment Request Form`
```
ELSE:
```tsx
request.type === 'Service' ? 'Technical Service Request'
    : resources.find(resource => resource.id === request.facilityId)?.owner === 'COMLAB' ? 'COMLAB Request for Use of School Facilities'
      : resources.find(resource => resource.id === request.facilityId)?.name.includes('GYM') ? 'Gymnasium Requisition Form' : 'Adapted AVR Requisition Form'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0909 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:171–171`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.parentId
```
TRUE:
```tsx
'Linked'
```
ELSE:
```tsx
'Standalone'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0910 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:172–174`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.type === 'Service'
```
TRUE:
```tsx
'Technical Service Request'
```
ELSE:
```tsx
resources.find(resource => resource.id === request.facilityId)?.owner === 'COMLAB' ? 'COMLAB Request for Use of School Facilities'
      : resources.find(resource => resource.id === request.facilityId)?.name.includes('GYM') ? 'Gymnasium Requisition Form' : 'Adapted AVR Requisition Form'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0911 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:173–174`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resources.find(resource => resource.id === request.facilityId)?.owner === 'COMLAB'
```
TRUE:
```tsx
'COMLAB Request for Use of School Facilities'
```
ELSE:
```tsx
resources.find(resource => resource.id === request.facilityId)?.name.includes('GYM') ? 'Gymnasium Requisition Form' : 'Adapted AVR Requisition Form'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0912 — module (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:174–174`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
resources.find(resource => resource.id === request.facilityId)?.name.includes('GYM')
```
TRUE:
```tsx
'Gymnasium Requisition Form'
```
ELSE:
```tsx
'Adapted AVR Requisition Form'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

### COND-0913 — requestRows (ternary)
Affected screens Shared helper/model/caller; source below. Source `src/space-pass-ui.tsx:183–183`. Trigger: render/recompute or handler execution at this branch. Related state: identifiers in exact predicate. Related business rule: module-specific BR in screen manifest; use current source role and department semantics.
IF:
```tsx
request.signature
```
TRUE:
```tsx
'Demo consent recorded (not a legal signature)'
```
ELSE:
```tsx
'Not signed'
```
Laravel enforcement: Presentation-only conditions stay JS/Blade. Role, ownership, eligibility, workflow, availability and mutation conditions must be rechecked server-side after policy clarification. Status VERIFIED source predicate; domain predicates SIMULATED.

## Production interpretation under Option A

Preserve current intended electronic approval/signature, eight departments, 11 roles, five owner offices, technical services, inventory accountability, appeals and administration. Exact code evidence may contain demo banners/passwords/localStorage/test toggles; those mechanisms are not production features. Use real server identity, policies, transactions, document/signature version audit and persistence. Documented defects require explicit corrections or policy decisions; see CURRENT_SYSTEM_REQUIREMENTS.md and source-reference/defect-register.json.
