# Complete UI interaction logic

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Interpretation and coverage

The registry counts **JSX event binding sites**, not every rendered row button as a different interaction. Every binding retains its exact owning component, source range, element attributes, and handler. Element attributes expose required/disabled/readonly/min/max and action labels. Named callbacks are fully expanded in function-manifest.json and the source snapshots. Native details toggles need no React handler; they are described in layout/calendar/tracker/profile sections. Browser-native date/time/picker behavior is not a custom JS datepicker. Bindings in unmounted legacy App are explicitly reference-only via screen manifest.

For each interaction: before state is the value read by the handler; after state is its exact setter/callback output below. Conditions not repeated inline come from enclosing JSX and 08. No setter proves backend persistence; successful domain callbacks feed SpacePass.mutate/localStorage. Validation failure branches return without mutation when coded. `confirmReason` sometimes logs/no-op-updates when a guard fails instead of emitting failure; do not represent that as robust server rejection. Failure notices and popup behavior are exact handler branches, not invented network states.

### INT-001 — Campus / onError
Source `src/App.tsx:47–47`; screens Delegated/internal; see owner/callers; components CMP-003.
Trigger onError on `img`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I001.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<img src="/assets/campus.jpg" alt="College campus and grounds" onError={() => setFailed(true)} className={`object-cover ${className}`} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setFailed(true)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-002 — RequestDates / onChange
Source `src/App.tsx:61–61`; screens Delegated/internal; see owner/callers; components CMP-005.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I002.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input name="date" type="date" required min={today} value={startDate}
        onChange={e => { setStartDate(e.target.value); if (endDate && endDate < e.target.value) setEndDate(''); }}
        className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => { setStartDate(e.target.value); if (endDate && endDate < e.target.value) setEndDate(''); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-003 — RequestDates / onChange
Source `src/App.tsx:66–66`; screens Delegated/internal; see owner/callers; components CMP-005.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I003.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input name="endDate" type="date" required min={startDate || today} value={endDate}
        onChange={e => setEndDate(e.target.value)} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setEndDate(e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-004 — ScheduleTimeline / onClick
Source `src/App.tsx:150–150`; screens SCR-038, SCR-039, SCR-040, SCR-041; components CMP-007.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I004.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={index}
              onClick={() => onSelect(request)}
              aria-label={`${request.name}, ${request.venue}, ${request.time}, ${request.status}`}
              style={{
                top: (start - firstHour * 60) * 1.4,
                height: Math.min(Math.max((end - start) * 1.4, 90), height - (start - firstHour * 60) * 1.4),
                left: `calc(${lane * 100 / lanes.length}% + 3px)`,
                width: `calc(${100 / lanes.length}% - 6px)`,
              }}
              className={`absolute min-h-11 overflow-auto rounded-r-xl border-l-[5px] p-2 text-left focus-visible:z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#285e45] ${facilityColors[Math.max(0, resourceNames.indexOf(request.venue)) % facilityColors.length]}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onSelect(request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-005 — CalendarView / onClick
Source `src/App.tsx:217–217`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I005.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={button} onClick={onCreate}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onCreate}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-006 — CalendarView / onClick
Source `src/App.tsx:223–223`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I006.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Previous mini-calendar month" className="min-h-11 min-w-11 text-xl text-[#457b58]" onClick={() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() - 1, 1, 12))}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() - 1, 1, 12))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-007 — CalendarView / onClick
Source `src/App.tsx:223–223`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I007.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Next mini-calendar month" className="min-h-11 min-w-11 text-xl text-[#457b58]" onClick={() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() + 1, 1, 12))}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setAnchor(new Date(anchor.getFullYear(), anchor.getMonth() + 1, 1, 12))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-008 — CalendarView / onClick
Source `src/App.tsx:226–226`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I008.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={dateKey(day)} onClick={() => { setAnchor(day); setActiveRequest(null); }} aria-label={day.toLocaleDateString('en-US', { dateStyle: 'full' })} aria-pressed={dateKey(day) === dateKey(anchor)} aria-current={dateKey(day) === today ? 'date' : undefined}
            className={`relative flex min-h-11 items-center justify-center rounded-xl text-sm focus-visible:ring-2 focus-visible:ring-[#59866c] ${dateKey(day) === dateKey(anchor) ? 'bg-[#285e45] font-semibold text-white' : day.getMonth() === anchor.getMonth() ? 'text-[#355343] hover:bg-[#edf4e7]' : 'bg-[#f7f9f6] text-slate-600'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { setAnchor(day); setActiveRequest(null); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-009 — CalendarView / onChange
Source `src/App.tsx:231–231`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I009.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="checkbox" checked={enabledVenues.includes(item)} onChange={event => setEnabledVenues(previous => event.target.checked ? [...previous, item] : previous.filter(venue => venue !== item))} className="h-4 w-4 accent-[#285e45]" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEnabledVenues(previous => event.target.checked ? [...previous, item] : previous.filter(venue => venue !== item))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-010 — CalendarView / onClick
Source `src/App.tsx:235–235`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I010.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => setAnchor(fromKey(selected.reduce((first, request) => request.date < first ? request.date : first, selected[0].date)))} className="flex min-h-11 w-full items-center justify-between text-left text-sm">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setAnchor(fromKey(selected.reduce((first, request) => request.date < first ? request.date : first, selected[0].date)))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-011 — CalendarView / onClick
Source `src/App.tsx:243–243`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I011.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button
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
        className={`min-h-11 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${view === item ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setView(item)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-012 — CalendarView / onKeyDown
Source `src/App.tsx:244–250`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onKeyDown on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I012.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button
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
        className={`min-h-11 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2 ${view === item ? 'bg-[#285e45] text-white' : 'bg-[#eef3e8] text-[#355343] hover:bg-[#dce9d8]'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
          if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            event.preventDefault();
            const next = event.key === 'Home' ? items[0] : event.key === 'End' ? items[items.length - 1] : items[(index + (event.key === 'ArrowRight' ? 1 : items.length - 1)) % items.length];
            setView(next); document.getElementById(`calendar-tab-${next}`)?.focus();
          }
        }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-013 — CalendarView / onClick
Source `src/App.tsx:255–255`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I013.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => move(-1)} aria-label={`Previous ${view === 'Monthly' ? 'month' : view === 'Weekly' ? 'week' : 'day'}`} className="flex min-h-11 w-[30px] shrink-0 items-center justify-center rounded-lg border border-[#a6b8ac] bg-white px-0 text-xl outline-none focus:ring-2 focus:ring-[#59866c]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => move(-1)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-014 — CalendarView / onClick
Source `src/App.tsx:256–256`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I014.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" onClick={goToToday} aria-label={`Go to today in ${view.toLowerCase()} view`} title="Return to the current date" className="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-[#e6efdf] px-5 text-sm font-semibold text-[#285e45] shadow-sm transition-colors hover:border-[#285e45] hover:bg-[#d7e7ce] active:bg-[#c9ddbe] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{goToToday}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-015 — CalendarView / onClick
Source `src/App.tsx:257–257`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I015.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => move(1)} aria-label={`Next ${view === 'Monthly' ? 'month' : view === 'Weekly' ? 'week' : 'day'}`} className="flex min-h-11 w-[30px] shrink-0 items-center justify-center rounded-lg border border-[#a6b8ac] bg-white px-0 text-xl outline-none focus:ring-2 focus:ring-[#59866c]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => move(1)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-016 — CalendarView / onClick
Source `src/App.tsx:269–269`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I016.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button ref={isToday ? todayInMonth : undefined} onClick={() => { setAnchor(day); setView('Daily'); }}
                aria-label={`${day.toLocaleDateString('en-US', { dateStyle: 'full' })}, ${events.length} requests. Open daily view`}
                aria-current={isToday ? 'date' : undefined}
                className={`mb-2 min-h-11 min-w-11 rounded-full text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c] ${isToday ? 'bg-[#285e45] text-white' : 'text-[#355343] hover:bg-[#eaf1e3]'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { setAnchor(day); setView('Daily'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-017 — CalendarView / onSelect
Source `src/App.tsx:277–277`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onSelect on `ScheduleTimeline`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I017.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ScheduleTimeline days={days} requests={selected} onSelect={setActiveRequest} todayNavigation={todayNavigation} resourceNames={calendarVenues} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{setActiveRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-018 — CalendarView / onClick
Source `src/App.tsx:284–284`; screens SCR-034, SCR-035, SCR-036, SCR-037, SCR-038, SCR-039, SCR-040, SCR-041; components CMP-008.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I018.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => setActiveRequest(null)} aria-label="Close request details" className="min-h-11 min-w-11 rounded-lg text-xl focus-visible:ring-2 focus-visible:ring-[#59866c]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setActiveRequest(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-019 — PersonalRequestTabs / onClick
Source `src/App.tsx:302–302`; screens Delegated/internal; see owner/callers; components CMP-009.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I019.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button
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
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onChange(type)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-020 — PersonalRequestTabs / onKeyDown
Source `src/App.tsx:303–310`; screens Delegated/internal; see owner/callers; components CMP-009.
Trigger onKeyDown on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I020.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button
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
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
        if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
          event.preventDefault();
          const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
          onChange(next);
          document.getElementById(`personal-tab-${next}`)?.focus();
        }
      }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-021 — RequestSummaryList / onClick
Source `src/App.tsx:414–414`; screens SCR-089; components CMP-010.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I021.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={exportReport} disabled={!visible.length} className={`${button} disabled:cursor-not-allowed disabled:bg-[#64776b]`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{exportReport}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-022 — RequestSummaryList / onClick
Source `src/App.tsx:415–415`; screens SCR-089; components CMP-010.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I022.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={exportPdf} disabled={!visible.length} aria-label="Export PDF using the browser print dialog" className={`${button} disabled:cursor-not-allowed disabled:bg-[#64776b]`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{exportPdf}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-023 — RequestSummaryList / onClick
Source `src/App.tsx:424–424`; screens SCR-089; components CMP-010.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I023.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button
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
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => selectTab(type)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-024 — RequestSummaryList / onKeyDown
Source `src/App.tsx:425–432`; screens SCR-089; components CMP-010.
Trigger onKeyDown on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I024.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button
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
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
          if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
            event.preventDefault();
            const next = event.key === 'Home' ? 'Facility' : event.key === 'End' ? 'Equipment' : type === 'Facility' ? 'Equipment' : 'Facility';
            selectTab(next);
            document.getElementById(`report-tab-${next}`)?.focus();
          }
        }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-025 — RequestSummaryList / onClick
Source `src/App.tsx:449–449`; screens SCR-089; components CMP-010.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I025.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" onClick={() => setFilters(emptyFilters)} className="min-h-11 rounded-lg px-3 text-sm font-semibold underline underline-offset-4 focus-visible:ring-2 focus-visible:ring-[#59866c]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setFilters(emptyFilters)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-026 — RequestSummaryList / onChange
Source `src/App.tsx:451–451`; screens SCR-089; components CMP-010.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I026.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="search" value={filters.search} onChange={e => setFilter('search', e.target.value)} placeholder="Activity, venue, contact, equipment…" className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setFilter('search', e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-027 — RequestSummaryList / onChange
Source `src/App.tsx:452–452`; screens SCR-089; components CMP-010.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I027.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={filters.status} onChange={e => setFilter('status', e.target.value)} className={input}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setFilter('status', e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-028 — RequestSummaryList / onChange
Source `src/App.tsx:453–453`; screens SCR-089; components CMP-010.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I028.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" value={filters.from} onChange={e => setFilter('from', e.target.value)} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setFilter('from', e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-029 — RequestSummaryList / onChange
Source `src/App.tsx:454–454`; screens SCR-089; components CMP-010.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I029.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" min={filters.from || undefined} value={filters.to} onChange={e => setFilter('to', e.target.value)} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setFilter('to', e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-030 — RequestSummaryList / onChange
Source `src/App.tsx:455–455`; screens SCR-089; components CMP-010.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I030.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="time" value={filters.after} onChange={e => setFilter('after', e.target.value)} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setFilter('after', e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-031 — RequestSummaryList / onChange
Source `src/App.tsx:456–456`; screens SCR-089; components CMP-010.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I031.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="time" min={filters.after || undefined} value={filters.before} onChange={e => setFilter('before', e.target.value)} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setFilter('before', e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-032 — RequestDetails / onClick
Source `src/App.tsx:518–518`; screens SCR-088, SCR-092; components CMP-011.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I032.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" onClick={onClose} className={`${input} w-auto px-4 focus-visible:ring-2`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onClose}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-033 — RequestDetails / onClick
Source `src/App.tsx:532–532`; screens SCR-088, SCR-092; components CMP-011.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I033.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={onEdit} className={`${button} mt-6`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onEdit}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-034 — RequestDetails / onSubmit
Source `src/App.tsx:533–533`; screens SCR-088, SCR-092; components CMP-011.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I034.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form onSubmit={save} className="grid gap-5 md:grid-cols-2">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{save}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-035 — RequestDetails / onChange
Source `src/App.tsx:534–534`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I035.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required value={activityName} onChange={e => update({ name: e.target.value })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ name: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-036 — RequestDetails / onChange
Source `src/App.tsx:536–536`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I036.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required value={draft.venue} onChange={e => update({ venue: e.target.value })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ venue: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-037 — RequestDetails / onChange
Source `src/App.tsx:537–537`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I037.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={draft.venue} onChange={e => update({ venue: e.target.value })} className={input}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ venue: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-038 — RequestDetails / onChange
Source `src/App.tsx:538–538`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I038.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" required value={draft.date} onChange={e => update({ date: e.target.value })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ date: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-039 — RequestDetails / onChange
Source `src/App.tsx:539–539`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I039.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" required min={draft.date} value={draft.endDate} onChange={e => update({ endDate: e.target.value })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ endDate: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-040 — RequestDetails / onChange
Source `src/App.tsx:540–540`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I040.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="time" required value={start} onChange={e => update({ time: `${e.target.value} – ${end}` })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ time: `${e.target.value} – ${end}` })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-041 — RequestDetails / onChange
Source `src/App.tsx:541–541`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I041.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="time" required value={end} onChange={e => update({ time: `${start} – ${e.target.value}` })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ time: `${start} – ${e.target.value}` })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-042 — RequestDetails / onChange
Source `src/App.tsx:542–542`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I042.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input value={draft.contact || ''} onChange={e => update({ contact: e.target.value })} className={input} placeholder="Not previously recorded" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ contact: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-043 — RequestDetails / onChange
Source `src/App.tsx:543–543`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I043.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="number" min="1" max="500" value={draft.participants || ''} onChange={e => update({ participants: Number(e.target.value) || undefined })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ participants: Number(e.target.value) || undefined })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-044 — RequestDetails / onChange
Source `src/App.tsx:544–544`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `textarea`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I044.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<textarea rows={3} value={draft.purpose || ''} onChange={e => update({ purpose: e.target.value })} className={`${input} py-3`} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ purpose: e.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-045 — RequestDetails / onChange
Source `src/App.tsx:545–545`; screens SCR-088, SCR-092; components CMP-011.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I045.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="number" min="0" max={item.limit} step="1" required value={draft.equipment?.find(entry => entry.name === item.name)?.quantity || 0} onChange={e => update({ equipment: [...(draft.equipment || []).filter(entry => entry.name !== item.name), { name: item.name, quantity: Number(e.target.value) }] })} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => update({ equipment: [...(draft.equipment || []).filter(entry => entry.name !== item.name), { name: item.name, quantity: Number(e.target.value) }] })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-046 — RequestDetails / onClick
Source `src/App.tsx:547–547`; screens SCR-088, SCR-092; components CMP-011.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I046.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" onClick={onClose} className={`${input} w-auto px-5`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onClose}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-047 — EquipmentRequestForm / onSubmit
Source `src/App.tsx:578–578`; screens SCR-087; components CMP-012.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I047.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form onSubmit={submit} className="grid items-start gap-6 xl:grid-cols-[1.2fr_1fr]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{submit}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-048 — EquipmentRequestForm / onChange
Source `src/App.tsx:594–594`; screens SCR-087; components CMP-012.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I048.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="number" min="0" max={item.limit} step="1" value={quantity}
                onChange={e => { setQuantities(previous => ({ ...previous, [item.name]: Number(e.target.value) })); setError(''); }}
                className={`${input} max-w-20 text-center`} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => { setQuantities(previous => ({ ...previous, [item.name]: Number(e.target.value) })); setError(''); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-049 — App / onSubmit
Source `src/App.tsx:700–700`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I049.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="mt-8 space-y-4" onSubmit={e => { e.preventDefault(); navigate('Dashboard'); setNotice('Welcome! You are exploring a local preview. No account was created or authenticated.'); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => { e.preventDefault(); navigate('Dashboard'); setNotice('Welcome! You are exploring a local preview. No account was created or authenticated.'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-050 — App / onChange
Source `src/App.tsx:702–702`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I050.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required type="email" autoComplete="email" placeholder="name@school.edu" value={email} onChange={e => setEmail(e.target.value)} className={input} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setEmail(e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-051 — App / onClick
Source `src/App.tsx:703–703`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I051.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" aria-pressed={showPassword} onClick={() => setShowPassword(!showPassword)} className="absolute right-2 top-0 min-h-11 px-2 text-xs">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setShowPassword(!showPassword)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-052 — App / onInput
Source `src/App.tsx:704–704`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onInput on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I052.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required minLength={8} type="password" autoComplete="new-password" placeholder="Confirm your password" className={input} onInput={e => { const target = e.currentTarget; const password = target.form?.elements.namedItem('password') as HTMLInputElement; target.setCustomValidity(password.value === target.value ? '' : 'Passwords must match.'); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => { const target = e.currentTarget; const password = target.form?.elements.namedItem('password') as HTMLInputElement; target.setCustomValidity(password.value === target.value ? '' : 'Passwords must match.'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-053 — App / onClick
Source `src/App.tsx:704–704`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I053.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className="min-h-11" onClick={() => setNotice('Password recovery is not connected in this preview. Please contact your campus administrator.')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setNotice('Password recovery is not connected in this preview. Please contact your campus administrator.')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-054 — App / onClick
Source `src/App.tsx:707–707`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I054.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className="min-h-11 font-semibold text-[#285e45]" onClick={() => navigate(screen === 'Login' ? 'Create Account' : 'Login')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(screen === 'Login' ? 'Create Account' : 'Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-055 — App / onClick
Source `src/App.tsx:709–709`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I055.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={`${input} font-semibold text-[#285e45]`} onClick={() => setNotice('Google sign-in is not connected in this preview. Use the form to explore the dashboard.')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setNotice('Google sign-in is not connected in this preview. Use the form to explore the dashboard.')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-056 — App / onClick
Source `src/App.tsx:719–719`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I056.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={label} onClick={() => navigate(label)} className={`flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm focus-visible:ring-2 focus-visible:ring-[#59866c] ${screen === label ? 'bg-[#285e45] font-semibold text-white' : 'hover:bg-white/60'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(label)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-057 — App / onClick
Source `src/App.tsx:721–721`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I057.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={label} onClick={() => navigate(label)} className={`flex min-h-11 items-center gap-3 rounded-lg px-3 text-left text-sm ${screen === label ? 'bg-[#285e45] text-white' : 'hover:bg-white/60'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(label)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-058 — App / onClick
Source `src/App.tsx:722–722`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I058.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Reservation Guide')} className="mt-2 min-h-11 text-left text-xs font-semibold underline underline-offset-4">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Reservation Guide')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-059 — App / onClick
Source `src/App.tsx:723–723`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I059.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Login')} className="mt-4 flex min-h-14 w-full items-center gap-2 rounded-lg bg-white p-3 text-left">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-060 — App / onClick
Source `src/App.tsx:727–727`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I060.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Toggle navigation" onClick={() => setMenuOpen(!menuOpen)} className="flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-[#dbe2d8]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setMenuOpen(!menuOpen)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-061 — App / onChange
Source `src/App.tsx:728–728`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I061.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input aria-label="Search requests" placeholder="Search" value={search} onChange={e => setSearch(e.target.value)} className="min-h-11 w-36 bg-transparent text-sm outline-none" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setSearch(e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-062 — App / onClick
Source `src/App.tsx:728–728`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I062.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Notifications" className="flex min-h-11 min-w-11 items-center justify-center" onClick={() => setNotice('You’re all caught up. New updates will appear here.')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setNotice('You’re all caught up. New updates will appear here.')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-063 — App / onClick
Source `src/App.tsx:728–728`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I063.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Login')} className="min-h-11 rounded-full bg-[#e5eae2] px-4 text-sm">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-064 — App / onClick
Source `src/App.tsx:736–736`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I064.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={button} onClick={() => navigate(screen === 'Facility Request' ? 'Dashboard' : 'Facility Request')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(screen === 'Facility Request' ? 'Dashboard' : 'Facility Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-065 — App / onClick
Source `src/App.tsx:737–737`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I065.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Equipment Request')} className={button}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Equipment Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-066 — App / onClick
Source `src/App.tsx:740–740`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I066.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Dismiss notification" onClick={() => setNotice('')} className="min-h-11 min-w-11 text-xl">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setNotice('')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-067 — App / onSave
Source `src/App.tsx:741–741`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onSave on `EquipmentRequestForm`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I067.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<EquipmentRequestForm onSave={saveEquipmentRequest} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{saveEquipmentRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-068 — App / onClick
Source `src/App.tsx:745–745`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I068.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className="group ml-auto inline-flex min-h-12 shrink-0 items-center justify-center gap-3 self-center rounded-full border border-[#285e45] bg-[#285e45] py-3 pl-5 pr-3 text-sm font-semibold text-white shadow-sm transition-colors hover:border-[#1b4933] hover:bg-[#1b4933] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#285e45] focus-visible:ring-offset-4 focus-visible:ring-offset-[#dce5d9]" onClick={() => { navigate('Personal requests'); setSearch('Student Leadership'); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { navigate('Personal requests'); setSearch('Student Leadership'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-069 — App / onClick
Source `src/App.tsx:779–779`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I069.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Personal requests')} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Personal requests')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-070 — App / onChange
Source `src/App.tsx:779–779`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I070.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select aria-label="Filter by status" value={status} onChange={e => setStatus(e.target.value)} className="min-h-11 rounded-lg border border-[#bdcbbf] px-3 text-sm">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => setStatus(e.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-071 — App / onChange
Source `src/App.tsx:779–779`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onChange on `PersonalRequestTabs`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I071.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<PersonalRequestTabs requests={requests} selected={personalType} onChange={changePersonalTab} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{changePersonalTab}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-072 — App / onClick
Source `src/App.tsx:779–779`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I072.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" aria-label={`View ${r.name}`} onClick={e => openRequest(r, false, e.currentTarget)} className="min-h-11 rounded-lg border border-[#91a79a] px-4 text-sm font-semibold focus-visible:ring-2 focus-visible:ring-[#59866c]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => openRequest(r, false, e.currentTarget)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-073 — App / onClick
Source `src/App.tsx:779–779`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I073.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" aria-label={`Edit ${r.name}`} onClick={e => openRequest(r, true, e.currentTarget)} className={button}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{e => openRequest(r, true, e.currentTarget)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-074 — App / onEdit
Source `src/App.tsx:780–780`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onEdit on `RequestDetails`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I074.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestDetails key={selectedRequest.index} request={requests[selectedRequest.index]} editing={selectedRequest.editing} onEdit={() => setSelectedRequest({ ...selectedRequest, editing: true })} onClose={closeRequest} onSave={updateRequest} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSelectedRequest({ ...selectedRequest, editing: true })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-075 — App / onClose
Source `src/App.tsx:780–780`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClose on `RequestDetails`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I075.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestDetails key={selectedRequest.index} request={requests[selectedRequest.index]} editing={selectedRequest.editing} onEdit={() => setSelectedRequest({ ...selectedRequest, editing: true })} onClose={closeRequest} onSave={updateRequest} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{closeRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-076 — App / onSave
Source `src/App.tsx:780–780`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onSave on `RequestDetails`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I076.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestDetails key={selectedRequest.index} request={requests[selectedRequest.index]} editing={selectedRequest.editing} onEdit={() => setSelectedRequest({ ...selectedRequest, editing: true })} onClose={closeRequest} onSave={updateRequest} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{updateRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-077 — App / onClick
Source `src/App.tsx:781–781`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I077.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={title} onClick={() => navigate(target)} className="flex min-h-20 w-full items-center gap-4 rounded-full border-[6px] border-white bg-[#dce5d6] pr-5 text-left shadow-md">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(target)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-078 — App / onClick
Source `src/App.tsx:781–781`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I078.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Reservation Guide')} className="mt-3 min-h-11 w-full text-sm font-semibold">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Reservation Guide')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-079 — App / onClick
Source `src/App.tsx:785–785`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I079.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" onClick={() => navigate('Equipment Request')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-[#9cbaa5] bg-white px-5 text-sm font-semibold text-[#285e45] transition-colors hover:bg-[#dce9d8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] focus-visible:ring-offset-2">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Equipment Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-080 — App / onSubmit
Source `src/App.tsx:787–787`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I080.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form onSubmit={submitRequest} className="grid gap-5 md:grid-cols-2">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{submitRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-081 — App / onCreate
Source `src/App.tsx:788–788`; screens SCR-083, SCR-084, SCR-085, SCR-086, SCR-088, SCR-090, SCR-091; components CMP-013.
Trigger onCreate on `CalendarView`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I081.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<CalendarView requests={requests} onCreate={() => navigate('Facility Request')} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Facility Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-082 — calendar / onChange
Source `src/SpacePass.tsx:188–188`; screens SCR-034, SCR-035, SCR-036, SCR-037; components Inline native element.
Trigger onChange on `Tabs`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I082.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Tabs values={modes} value={mode} onChange={setScheduleMode} label="Schedule resource type" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{setScheduleMode}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-083 — calendar / onChange
Source `src/SpacePass.tsx:189–189`; screens SCR-034, SCR-035, SCR-036, SCR-037; components Inline native element.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I083.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={calendarStatus} onChange={event => setCalendarStatus(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setCalendarStatus(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-084 — calendar / onClick
Source `src/SpacePass.tsx:190–190`; screens SCR-034, SCR-035, SCR-036, SCR-037; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I084.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => setPriority(true)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setPriority(true)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-085 — calendar / onCreate
Source `src/SpacePass.tsx:193–193`; screens SCR-034, SCR-035, SCR-036, SCR-037; components Inline native element.
Trigger onCreate on `CalendarView`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I085.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<CalendarView key={`${mode}-${role}`} allowMonthly showCreate={requesters.includes(role)} facilityNames={allowedResources.map(resource => resource.name)} resourceLabel={mode === 'Facility' ? 'Facilities' : mode === 'Service' ? 'Services' : 'Equipment'} requests={calendarRows} onCreate={() => requesters.includes(role) ? navigate(mode === 'Facility' ? 'FACI Request' : 'Equipment Request') : setNotice('Ordinary requests are submitted by Students and Advisers. Use the authorized scheduling tools for institutional priorities.')} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => requesters.includes(role) ? navigate(mode === 'Facility' ? 'FACI Request' : 'Equipment Request') : setNotice('Ordinary requests are submitted by Students and Advisers. Use the authorized scheduling tools for institutional priorities.')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-086 — dashboard / onClick
Source `src/SpacePass.tsx:206–206`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I086.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={`${primary} ml-auto rounded-full`} onClick={() => setOpenId(upcoming[0].id)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setOpenId(upcoming[0].id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-087 — dashboard / onClick
Source `src/SpacePass.tsx:210–210`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I087.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => navigate(role === 'Student' ? 'My Requests' : 'Request History')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(role === 'Student' ? 'My Requests' : 'Request History')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-088 — dashboard / onClick
Source `src/SpacePass.tsx:211–211`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I088.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => setOpenId(request.id)} className="mb-3 flex min-h-11 w-full items-center justify-between gap-3 rounded-lg text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c]">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setOpenId(request.id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-089 — dashboard / onClick
Source `src/SpacePass.tsx:214–214`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I089.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => navigate('Notifications')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Notifications')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-090 — dashboard / onClick
Source `src/SpacePass.tsx:218–218`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I090.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => navigate(managers.includes(role) ? 'Schedule' : 'Calendar')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(managers.includes(role) ? 'Schedule' : 'Calendar')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-091 — content / onAction
Source `src/SpacePass.tsx:223–223`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onAction on `RequestDetail`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I091.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestDetail request={selectedRequest} state={state} user={user} onAction={requestAction} onBack={() => setOpenId('')} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{requestAction}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-092 — content / onBack
Source `src/SpacePass.tsx:223–223`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onBack on `RequestDetail`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I092.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestDetail request={selectedRequest} state={state} user={user} onAction={requestAction} onBack={() => setOpenId('')} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setOpenId('')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-093 — content / onClick
Source `src/SpacePass.tsx:228–228`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I093.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => navigate('New Service Request')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('New Service Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-094 — content / onSave
Source `src/SpacePass.tsx:228–228`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onSave on `RequestForm`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I094.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestForm key={editing?.id || page} type={page === 'FACI Request' ? 'Facility' : page === 'New Service Request' ? 'Service' : 'Equipment'} state={state} user={user} existing={editing} onSave={saveRequest} onCancel={() => navigate('Dashboard')} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{saveRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-095 — content / onCancel
Source `src/SpacePass.tsx:228–228`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onCancel on `RequestForm`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I095.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestForm key={editing?.id || page} type={page === 'FACI Request' ? 'Facility' : page === 'New Service Request' ? 'Service' : 'Equipment'} state={state} user={user} existing={editing} onSave={saveRequest} onCancel={() => navigate('Dashboard')} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Dashboard')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-096 — content / onUser
Source `src/SpacePass.tsx:232–232`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onUser on `AccountSettings`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I096.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<AccountSettings key={`${page}-${user.id}`} page={page} user={user} state={state} onUser={next => mutate('Profile updated', next.id, previous => ({ ...previous, users: previous.users.map(item => item.id === next.id ? next : item) }))} onSignature={signature => mutate('Signature preview uploaded', user.id, previous => ({ ...previous, signatures: { ...previous.signatures, [user.id]: signature } }))} onSettings={values => mutate('Preferences updated', user.id, previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{next => mutate('Profile updated', next.id, previous => ({ ...previous, users: previous.users.map(item => item.id === next.id ? next : item) }))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-097 — content / onSignature
Source `src/SpacePass.tsx:232–232`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onSignature on `AccountSettings`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I097.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<AccountSettings key={`${page}-${user.id}`} page={page} user={user} state={state} onUser={next => mutate('Profile updated', next.id, previous => ({ ...previous, users: previous.users.map(item => item.id === next.id ? next : item) }))} onSignature={signature => mutate('Signature preview uploaded', user.id, previous => ({ ...previous, signatures: { ...previous.signatures, [user.id]: signature } }))} onSettings={values => mutate('Preferences updated', user.id, previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{signature => mutate('Signature preview uploaded', user.id, previous => ({ ...previous, signatures: { ...previous.signatures, [user.id]: signature } }))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-098 — content / onSettings
Source `src/SpacePass.tsx:232–232`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onSettings on `AccountSettings`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I098.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<AccountSettings key={`${page}-${user.id}`} page={page} user={user} state={state} onUser={next => mutate('Profile updated', next.id, previous => ({ ...previous, users: previous.users.map(item => item.id === next.id ? next : item) }))} onSignature={signature => mutate('Signature preview uploaded', user.id, previous => ({ ...previous, signatures: { ...previous.signatures, [user.id]: signature } }))} onSettings={values => mutate('Preferences updated', user.id, previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{values => mutate('Preferences updated', user.id, previous => ({ ...previous, settings: { ...previous.settings, ...values } }))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-099 — content / onUsers
Source `src/SpacePass.tsx:233–233`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onUsers on `AdminPage`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I099.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<AdminPage key={page} page={page} state={state} onUsers={(users, label) => mutate(label, 'users', previous => ({ ...previous, users }))} onSettings={values => mutate('System settings saved', 'settings', previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{(users, label) => mutate(label, 'users', previous => ({ ...previous, users }))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-100 — content / onSettings
Source `src/SpacePass.tsx:233–233`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onSettings on `AdminPage`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I100.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<AdminPage key={page} page={page} state={state} onUsers={(users, label) => mutate(label, 'users', previous => ({ ...previous, users }))} onSettings={values => mutate('System settings saved', 'settings', previous => ({ ...previous, settings: { ...previous.settings, ...values } }))} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{values => mutate('System settings saved', 'settings', previous => ({ ...previous, settings: { ...previous.settings, ...values } }))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-101 — content / onSave
Source `src/SpacePass.tsx:237–237`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onSave on `ResourceManagement`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I101.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ResourceManagement key={`${page}-${role}`} kind={page === 'Facility Management' ? 'Facility' : page === 'Technical Services' ? 'Service' : readonly ? 'All' : 'Equipment'} user={user} state={state} readonly={readonly} onSave={resource => { if (resource.owner === role && managers.includes(role)) mutate('Resource updated', resource.id, previous => ({ ...previous, resources: [...previous.resources.filter(item => item.id !== resource.id), resource] })); }} onRemove={id => { if (state.resources.find(resource => resource.id === id)?.owner === role) mutate('Resource removed', id, previous => ({ ...previous, resources: previous.resources.filter(item => item.id !== id) })); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{resource => { if (resource.owner === role && managers.includes(role)) mutate('Resource updated', resource.id, previous => ({ ...previous, resources: [...previous.resources.filter(item => item.id !== resource.id), resource] })); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-102 — content / onRemove
Source `src/SpacePass.tsx:237–237`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onRemove on `ResourceManagement`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I102.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ResourceManagement key={`${page}-${role}`} kind={page === 'Facility Management' ? 'Facility' : page === 'Technical Services' ? 'Service' : readonly ? 'All' : 'Equipment'} user={user} state={state} readonly={readonly} onSave={resource => { if (resource.owner === role && managers.includes(role)) mutate('Resource updated', resource.id, previous => ({ ...previous, resources: [...previous.resources.filter(item => item.id !== resource.id), resource] })); }} onRemove={id => { if (state.resources.find(resource => resource.id === id)?.owner === role) mutate('Resource removed', id, previous => ({ ...previous, resources: previous.resources.filter(item => item.id !== id) })); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{id => { if (state.resources.find(resource => resource.id === id)?.owner === role) mutate('Resource removed', id, previous => ({ ...previous, resources: previous.resources.filter(item => item.id !== id) })); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-103 — content / onUpdate
Source `src/SpacePass.tsx:239–239`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onUpdate on `ReleaseReturn`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I103.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ReleaseReturn state={state} records={records} user={user} onUpdate={updateRecord} onIncident={incident => mutate('Equipment incident', incident.requestId, previous => ({ ...previous, incidents: [incident, ...previous.incidents], resources: previous.resources.map(resource => resource.id === incident.resourceId ? { ...resource, unavailable: resource.unavailable + incident.quantity } : resource) }), incident.details)} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{updateRecord}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-104 — content / onIncident
Source `src/SpacePass.tsx:239–239`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onIncident on `ReleaseReturn`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I104.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ReleaseReturn state={state} records={records} user={user} onUpdate={updateRecord} onIncident={incident => mutate('Equipment incident', incident.requestId, previous => ({ ...previous, incidents: [incident, ...previous.incidents], resources: previous.resources.map(resource => resource.id === incident.resourceId ? { ...resource, unavailable: resource.unavailable + incident.quantity } : resource) }), incident.details)} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{incident => mutate('Equipment incident', incident.requestId, previous => ({ ...previous, incidents: [incident, ...previous.incidents], resources: previous.resources.map(resource => resource.id === incident.resourceId ? { ...resource, unavailable: resource.unavailable + incident.quantity } : resource) }), incident.details)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-105 — content / onClick
Source `src/SpacePass.tsx:245–245`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I105.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => markRead()}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => markRead()}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-106 — content / onClick
Source `src/SpacePass.tsx:246–246`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I106.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => markRead(item.id)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => markRead(item.id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-107 — content / onClick
Source `src/SpacePass.tsx:246–246`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I107.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => { markRead(item.id); setOpenId(item.requestId!); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { markRead(item.id); setOpenId(item.requestId!); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-108 — content / onClick
Source `src/SpacePass.tsx:249–249`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I108.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setOpenId(request.id)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setOpenId(request.id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-109 — content / onClick
Source `src/SpacePass.tsx:249–249`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I109.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => requestAction('appeal', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => requestAction('appeal', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-110 — content / onClick
Source `src/SpacePass.tsx:250–250`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I110.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setOpenId(request.id)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setOpenId(request.id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-111 — content / onOpen
Source `src/SpacePass.tsx:254–254`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onOpen on `RequestTable`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I111.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestTable key={`${page}-${role}`} records={listRecords} state={state} user={user} onOpen={setOpenId} onEdit={editRequest} queue={page === 'Approval Queue'} equipmentOnly={page === 'Equipment Requests'} facilityOnly={page === 'FACI Requests' || page === 'LOI Review'} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{setOpenId}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-112 — content / onEdit
Source `src/SpacePass.tsx:254–254`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onEdit on `RequestTable`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I112.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<RequestTable key={`${page}-${role}`} records={listRecords} state={state} user={user} onOpen={setOpenId} onEdit={editRequest} queue={page === 'Approval Queue'} equipmentOnly={page === 'Equipment Requests'} facilityOnly={page === 'FACI Requests' || page === 'LOI Review'} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{editRequest}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-113 — content / onClick
Source `src/SpacePass.tsx:255–255`; screens Delegated/internal; see owner/callers; components Inline native element.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I113.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setOpenId(request.id)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setOpenId(request.id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-114 — SpacePass / onPage
Source `src/SpacePass.tsx:258–258`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onPage on `PublicPages`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I114.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<PublicPages key={publicPage} page={publicPage} onPage={setPublicPage} onEnter={() => { setPublicPage(''); enterRole('Student'); setNotice('You are exploring the Student demo. No authentication occurred.'); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{setPublicPage}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-115 — SpacePass / onEnter
Source `src/SpacePass.tsx:258–258`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onEnter on `PublicPages`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I115.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<PublicPages key={publicPage} page={publicPage} onPage={setPublicPage} onEnter={() => { setPublicPage(''); enterRole('Student'); setNotice('You are exploring the Student demo. No authentication occurred.'); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { setPublicPage(''); enterRole('Student'); setNotice('You are exploring the Student demo. No authentication occurred.'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-116 — SpacePass / onClick
Source `src/SpacePass.tsx:262–262`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I116.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={label} aria-current={page === label ? 'page' : undefined} onClick={() => navigate(label)} className={`flex min-h-11 w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#59866c] ${page === label ? 'bg-[#285e45] font-semibold text-white' : 'hover:bg-white/70'}`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate(label)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-117 — SpacePass / onClick
Source `src/SpacePass.tsx:265–265`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I117.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Close navigation" className="fixed inset-0 z-30 bg-[#183527]/50 lg:hidden" onClick={() => setSidebar(false)} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSidebar(false)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-118 — SpacePass / onClick
Source `src/SpacePass.tsx:268–268`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I118.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Toggle navigation" className={secondary} onClick={() => setSidebar(!sidebar)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSidebar(!sidebar)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-119 — SpacePass / onClick
Source `src/SpacePass.tsx:269–269`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I119.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label={`Notifications, ${unread} unread`} aria-expanded={notificationPanel} className="relative flex min-h-11 min-w-11 items-center justify-center rounded-full hover:bg-[#edf3e7] focus-visible:ring-2" onClick={() => setNotificationPanel(!notificationPanel)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setNotificationPanel(!notificationPanel)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-120 — SpacePass / onClick
Source `src/SpacePass.tsx:270–270`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I120.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={item.id} onClick={() => { markRead(item.id); navigate('Notifications'); if (item.requestId) setOpenId(item.requestId); }} className="mb-2 min-h-11 w-full rounded-lg bg-[#f1f6e9] p-3 text-left text-sm">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { markRead(item.id); navigate('Notifications'); if (item.requestId) setOpenId(item.requestId); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-121 — SpacePass / onClick
Source `src/SpacePass.tsx:270–270`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I121.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={`${secondary} mt-2 w-full`} onClick={() => navigate('Notifications')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Notifications')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-122 — SpacePass / onClick
Source `src/SpacePass.tsx:271–271`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I122.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className="min-h-11 w-full rounded-lg px-3 text-left text-sm hover:bg-[#edf3e7] focus-visible:ring-2" key={label} onClick={event => { event.currentTarget.closest('details')?.removeAttribute('open'); if (label === 'Logout') { setPublicPage('Landing Page'); setNotice(''); } else navigate(label); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => { event.currentTarget.closest('details')?.removeAttribute('open'); if (label === 'Logout') { setPublicPage('Landing Page'); setNotice(''); } else navigate(label); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-123 — SpacePass / onChange
Source `src/SpacePass.tsx:274–274`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I123.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select aria-label="Preview one assigned demo role" value={role} onChange={event => enterRole(event.target.value as Role)} className={`${fieldClass} max-w-60`}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => enterRole(event.target.value as Role)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-124 — SpacePass / onClick
Source `src/SpacePass.tsx:274–274`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I124.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => setPublicPage('Landing Page')} className={secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setPublicPage('Landing Page')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-125 — SpacePass / onClick
Source `src/SpacePass.tsx:278–278`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I125.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => navigate('FACI Request')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('FACI Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-126 — SpacePass / onClick
Source `src/SpacePass.tsx:278–278`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I126.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => navigate('Equipment Request')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Equipment Request')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-127 — SpacePass / onChange
Source `src/SpacePass.tsx:279–279`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I127.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={demoState} onChange={event => setDemoState(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setDemoState(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-128 — SpacePass / onClick
Source `src/SpacePass.tsx:281–281`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I128.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Dismiss message" className="min-h-11 min-w-11" onClick={() => setNotice('')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setNotice('')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-129 — SpacePass / onCancel
Source `src/SpacePass.tsx:289–289`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onCancel on `SignDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I129.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<SignDialog user={user} signature={state.signatures[user.id]} action={role === 'VPA' ? 'Final approval' : 'Approve / Endorse'} documents={signingDocuments(action.request)} onCancel={() => setAction(null)} onConfirm={confirmApproval} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setAction(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-130 — SpacePass / onConfirm
Source `src/SpacePass.tsx:289–289`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onConfirm on `SignDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I130.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<SignDialog user={user} signature={state.signatures[user.id]} action={role === 'VPA' ? 'Final approval' : 'Approve / Endorse'} documents={signingDocuments(action.request)} onCancel={() => setAction(null)} onConfirm={confirmApproval} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{confirmApproval}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-131 — SpacePass / onCancel
Source `src/SpacePass.tsx:290–290`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onCancel on `ReasonDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I131.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ReasonDialog title={action.name === 'classify' ? `Change classification to ${action.request.classification === 'Academic' ? 'Non-Academic' : 'Academic'}${action.request.classification === 'Non-Academic' ? ' and redirect to VPAA' : ''}?` : `${action.name.replace(/-/g, ' ')} · ${action.request.id}`} onCancel={() => setAction(null)} onConfirm={confirmReason} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setAction(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-132 — SpacePass / onConfirm
Source `src/SpacePass.tsx:290–290`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onConfirm on `ReasonDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I132.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ReasonDialog title={action.name === 'classify' ? `Change classification to ${action.request.classification === 'Academic' ? 'Non-Academic' : 'Academic'}${action.request.classification === 'Non-Academic' ? ' and redirect to VPAA' : ''}?` : `${action.name.replace(/-/g, ' ')} · ${action.request.id}`} onCancel={() => setAction(null)} onConfirm={confirmReason} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{confirmReason}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-133 — SpacePass / onClose
Source `src/SpacePass.tsx:291–291`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I133.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title="Priority reservation / unavailable period" onClose={() => setPriority(false)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setPriority(false)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-134 — SpacePass / onSubmit
Source `src/SpacePass.tsx:291–297`; screens SCR-007, SCR-008, SCR-009, SCR-010, SCR-011, SCR-012, SCR-013, SCR-014, SCR-015, SCR-016, SCR-017, SCR-034, SCR-035, SCR-036, SCR-037, SCR-042, SCR-056, SCR-066, SCR-067, SCR-068, SCR-069, SCR-073, SCR-076, SCR-077, SCR-078, SCR-079, SCR-080, SCR-081, SCR-082; components CMP-014.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I134.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="space-y-5" onSubmit={event => {
      event.preventDefault(); if (!['COMLAB', 'ISSO'].includes(role)) return;
      const data = new FormData(event.currentTarget);
      const request: RecordRequest = { id: `SCHEDULE-DEMO-${Date.now()}`, type: 'Facility', title: String(data.get('title')), requesterId: user.id, requester: user.name, requesterRole: role, department: role, facilityId: String(data.get('facility')), start: String(data.get('start')), end: String(data.get('end')), classification: 'Non-Academic', purpose: String(data.get('purpose')), applied: localDate(), status: 'Approved', priority: data.get('kind') === 'Institutional priority', scheduleKind: data.get('kind') as RecordRequest['scheduleKind'], approvals: {}, items: [], appeals: [] };
      if (request.end <= request.start || conflict(request, state.requests)) { setPriorityError('Invalid period or schedule conflict. Choose a free period; existing reservations are not silently overridden.'); return; }
      mutate(request.scheduleKind || 'Schedule period recorded', request.id, previous => ({ ...previous, requests: [...previous.requests, request] }), request.purpose); setPriority(false); setPriorityError('');
    }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
      event.preventDefault(); if (!['COMLAB', 'ISSO'].includes(role)) return;
      const data = new FormData(event.currentTarget);
      const request: RecordRequest = { id: `SCHEDULE-DEMO-${Date.now()}`, type: 'Facility', title: String(data.get('title')), requesterId: user.id, requester: user.name, requesterRole: role, department: role, facilityId: String(data.get('facility')), start: String(data.get('start')), end: String(data.get('end')), classification: 'Non-Academic', purpose: String(data.get('purpose')), applied: localDate(), status: 'Approved', priority: data.get('kind') === 'Institutional priority', scheduleKind: data.get('kind') as RecordRequest['scheduleKind'], approvals: {}, items: [], appeals: [] };
      if (request.end <= request.start || conflict(request, state.requests)) { setPriorityError('Invalid period or schedule conflict. Choose a free period; existing reservations are not silently overridden.'); return; }
      mutate(request.scheduleKind || 'Schedule period recorded', request.id, previous => ({ ...previous, requests: [...previous.requests, request] }), request.purpose); setPriority(false); setPriorityError('');
    }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-135 — PublicPages / onClick
Source `src/space-pass-account.tsx:22–22`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I135.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Login')} className={secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-136 — PublicPages / onClick
Source `src/space-pass-account.tsx:22–22`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I136.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Student Registration')} className={primary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Student Registration')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-137 — PublicPages / onClick
Source `src/space-pass-account.tsx:24–24`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I137.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={`${primary} border border-white`} onClick={() => navigate('Login')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-138 — PublicPages / onClick
Source `src/space-pass-account.tsx:24–24`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I138.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className="min-h-11 rounded-lg border border-white px-5 text-sm font-semibold text-white focus-visible:ring-2" onClick={onEnter}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onEnter}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-139 — PublicPages / onClick
Source `src/space-pass-account.tsx:30–30`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I139.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className="mb-8 min-h-11 text-sm font-semibold" onClick={() => navigate('Landing Page')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Landing Page')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-140 — PublicPages / onClick
Source `src/space-pass-account.tsx:33–33`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I140.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => setSuccess(true)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSuccess(true)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-141 — PublicPages / onClick
Source `src/space-pass-account.tsx:33–33`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I141.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setMessage('Verification resend simulated. No email was sent.')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setMessage('Verification resend simulated. No email was sent.')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-142 — PublicPages / onClick
Source `src/space-pass-account.tsx:33–33`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I142.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Login')} className="min-h-11 underline">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-143 — PublicPages / onClick
Source `src/space-pass-account.tsx:34–34`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I143.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Reset Password')} className={primary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Reset Password')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-144 — PublicPages / onClick
Source `src/space-pass-account.tsx:34–34`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I144.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={() => navigate('Login')} className={secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Login')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-145 — PublicPages / onSubmit
Source `src/space-pass-account.tsx:35–35`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I145.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form onSubmit={submit} className="mt-6 space-y-4">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{submit}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-146 — PublicPages / onChange
Source `src/space-pass-account.tsx:37–37`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I146.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="email" required value={email} onChange={event => setEmail(event.target.value)} placeholder="name@dwcc.edu.ph" autoComplete="email" className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEmail(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-147 — PublicPages / onClick
Source `src/space-pass-account.tsx:38–38`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I147.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className={secondary} aria-pressed={show} onClick={() => setShow(!show)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setShow(!show)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-148 — PublicPages / onClick
Source `src/space-pass-account.tsx:42–42`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I148.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Forgot Password')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Forgot Password')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-149 — PublicPages / onClick
Source `src/space-pass-account.tsx:42–42`; screens SCR-001, SCR-002, SCR-003, SCR-004, SCR-005, SCR-006; components CMP-015.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I149.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className="min-h-11 text-sm font-semibold underline" onClick={() => navigate('Student Registration')}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => navigate('Student Registration')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-150 — AccountSettings / onChange
Source `src/space-pass-account.tsx:60–64`; screens SCR-070, SCR-071, SCR-072; components CMP-016.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I150.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="file" accept="image/png,image/jpeg" className={fieldClass} onChange={event => {
          const file = event.target.files?.[0]; if (!file) return;
          if (!['image/png', 'image/jpeg'].includes(file.type) || file.size > 250 * 1024) { setError('Choose a PNG or JPG no larger than 250 KB.'); return; }
          const reader = new FileReader(); reader.onload = () => { onSignature(String(reader.result)); setMessage('Signature preview saved locally. It will only be applied after explicit consent.'); setError(''); }; reader.onerror = () => setError('Unable to read that image. Try again.'); reader.readAsDataURL(file);
        }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
          const file = event.target.files?.[0]; if (!file) return;
          if (!['image/png', 'image/jpeg'].includes(file.type) || file.size > 250 * 1024) { setError('Choose a PNG or JPG no larger than 250 KB.'); return; }
          const reader = new FileReader(); reader.onload = () => { onSignature(String(reader.result)); setMessage('Signature preview saved locally. It will only be applied after explicit consent.'); setError(''); }; reader.onerror = () => setError('Unable to read that image. Try again.'); reader.readAsDataURL(file);
        }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-151 — AccountSettings / onSubmit
Source `src/space-pass-account.tsx:69–73`; screens SCR-070, SCR-071, SCR-072; components CMP-016.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I151.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="max-w-xl space-y-5" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget);
    if (data.get('next') !== data.get('confirm')) { setError('New passwords do not match.'); return; }
    setError(''); setMessage('Password-change success state demonstrated. No real password was stored or changed.'); event.currentTarget.reset();
  }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
    event.preventDefault(); const data = new FormData(event.currentTarget);
    if (data.get('next') !== data.get('confirm')) { setError('New passwords do not match.'); return; }
    setError(''); setMessage('Password-change success state demonstrated. No real password was stored or changed.'); event.currentTarget.reset();
  }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-152 — AccountSettings / onClick
Source `src/space-pass-account.tsx:75–75`; screens SCR-070, SCR-071, SCR-072; components CMP-016.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I152.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" aria-pressed={show} onClick={() => setShow(!show)} className={secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setShow(!show)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-153 — AccountSettings / onSubmit
Source `src/space-pass-account.tsx:78–80`; screens SCR-070, SCR-071, SCR-072; components CMP-016.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I153.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="grid max-w-3xl gap-5 md:grid-cols-2" onSubmit={event => {
    event.preventDefault(); const data = new FormData(event.currentTarget); onUser({ ...user, name: String(data.get('name')) }); onSettings({ [`push-${user.id}`]: data.get('push') === 'on' ? 'enabled' : 'disabled' }); setMessage('Profile and notification preferences saved on this device.');
  }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
    event.preventDefault(); const data = new FormData(event.currentTarget); onUser({ ...user, name: String(data.get('name')) }); onSettings({ [`push-${user.id}`]: data.get('push') === 'on' ? 'enabled' : 'disabled' }); setMessage('Profile and notification preferences saved on this device.');
  }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-154 — EquipmentPicker / onChange
Source `src/space-pass-forms.tsx:13–13`; screens SCR-024; components CMP-017.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I154.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input value={search} onChange={event => setSearch(event.target.value)} className={fieldClass} placeholder="Equipment name or category" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setSearch(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-155 — EquipmentPicker / onChange
Source `src/space-pass-forms.tsx:14–14`; screens SCR-024; components CMP-017.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I155.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={office} onChange={event => setOffice(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setOffice(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-156 — EquipmentPicker / onChange
Source `src/space-pass-forms.tsx:20–20`; screens SCR-024; components CMP-017.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I156.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input aria-label={`Requested quantity for ${resource.name}`} type="number" min={0} max={available} step={1} value={items.find(item => item.resourceId === resource.id)?.quantity || 0} onChange={event => onChange([...items.filter(item => item.resourceId !== resource.id), { resourceId: resource.id, quantity: Number(event.target.value), released: 0, returned: 0 }].filter(item => item.quantity > 0))} className={`${fieldClass} max-w-24`} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => onChange([...items.filter(item => item.resourceId !== resource.id), { resourceId: resource.id, quantity: Number(event.target.value), released: 0, returned: 0 }].filter(item => item.quantity > 0))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-157 — RequestForm / onSubmit
Source `src/space-pass-forms.tsx:84–84`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I157.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="space-y-6" onSubmit={submit}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{submit}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-158 — RequestForm / onChange
Source `src/space-pass-forms.tsx:88–88`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I158.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required value={request.title} onChange={event => update({ title: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ title: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-159 — RequestForm / onChange
Source `src/space-pass-forms.tsx:89–89`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I159.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input value={request.remarks || ''} onChange={event => update({ remarks: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ remarks: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-160 — RequestForm / onChange
Source `src/space-pass-forms.tsx:90–90`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I160.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="datetime-local" required value={request.start} onChange={event => update({ start: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ start: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-161 — RequestForm / onChange
Source `src/space-pass-forms.tsx:91–91`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I161.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="datetime-local" required min={request.start} value={request.end} onChange={event => update({ end: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ end: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-162 — RequestForm / onChange
Source `src/space-pass-forms.tsx:93–93`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I162.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ facilityId: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-163 — RequestForm / onChange
Source `src/space-pass-forms.tsx:97–97`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I163.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={request.classification} onChange={event => update({ classification: event.target.value as RecordRequest['classification'] })} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ classification: event.target.value as RecordRequest['classification'] })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-164 — RequestForm / onChange
Source `src/space-pass-forms.tsx:98–98`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I164.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select required value={request.serviceId || ''} onChange={event => update({ serviceId: event.target.value })} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ serviceId: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-165 — RequestForm / onChange
Source `src/space-pass-forms.tsx:98–98`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I165.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input value={request.facilityId} onChange={event => update({ facilityId: event.target.value })} placeholder="Room / facility name" className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ facilityId: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-166 — RequestForm / onChange
Source `src/space-pass-forms.tsx:99–99`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `textarea`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I166.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<textarea required rows={4} value={request.purpose} onChange={event => update({ purpose: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update({ purpose: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-167 — RequestForm / onChange
Source `src/space-pass-forms.tsx:104–104`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I167.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required={!request.loi} type="file" accept=".pdf,.png,.jpg,.jpeg" onChange={event => upload(event.target.files?.[0], 'loi')} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => upload(event.target.files?.[0], 'loi')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-168 — RequestForm / onChange
Source `src/space-pass-forms.tsx:105–105`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I168.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="file" accept=".pdf,.png,.jpg,.jpeg" onChange={event => upload(event.target.files?.[0], 'floorPlan')} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => upload(event.target.files?.[0], 'floorPlan')}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-169 — RequestForm / onClick
Source `src/space-pass-forms.tsx:106–106`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I169.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className={secondary} onClick={() => setLinkedForm(true)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setLinkedForm(true)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-170 — RequestForm / onChange
Source `src/space-pass-forms.tsx:108–108`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `EquipmentPicker`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I170.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<EquipmentPicker state={ownState} start={request.start} end={request.end} items={request.items} onChange={items => update({ items })} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{items => update({ items })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-171 — RequestForm / onClick
Source `src/space-pass-forms.tsx:110–110`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I171.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className={secondary} onClick={() => onSave({ ...request, status: 'Draft' })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onSave({ ...request, status: 'Draft' })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-172 — RequestForm / onClick
Source `src/space-pass-forms.tsx:110–110`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I172.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className={secondary} onClick={onCancel}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onCancel}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-173 — RequestForm / onClick
Source `src/space-pass-forms.tsx:115–115`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I173.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => setSign(true)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSign(true)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-174 — RequestForm / onClick
Source `src/space-pass-forms.tsx:115–115`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I174.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setReview(false)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setReview(false)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-175 — RequestForm / onClose
Source `src/space-pass-forms.tsx:118–118`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I175.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title="Linked Equipment Request Form" onClose={() => setLinkedForm(false)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setLinkedForm(false)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-176 — RequestForm / onChange
Source `src/space-pass-forms.tsx:120–120`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onChange on `EquipmentPicker`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I176.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<EquipmentPicker state={ownState} start={request.start} end={request.end} items={request.items} onChange={items => update({ items })} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{items => update({ items })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-177 — RequestForm / onClick
Source `src/space-pass-forms.tsx:121–121`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I177.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => setLinkedForm(false)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setLinkedForm(false)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-178 — RequestForm / onCancel
Source `src/space-pass-forms.tsx:123–123`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onCancel on `SignDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I178.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<SignDialog user={user} signature={state.signatures[user.id]} action="Submit request" documents={[`${request.id} · ${formTitle(request, state.resources)}`, ...(type === 'Facility' ? [`${request.id} · LOI`, ...(request.items.length ? [`${request.id}-EQ · Linked Equipment Request Form`] : []), ...(user.role === 'Adviser' ? [`${request.id} · Applicable Adviser self-endorsement`] : [])] : [])]} onCancel={() => setSign(false)} onConfirm={() => { setSign(false); onSave({ ...request, signature: state.signatures[user.id] || 'Demo consent only', status: 'Pending Approval' }); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSign(false)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-179 — RequestForm / onConfirm
Source `src/space-pass-forms.tsx:123–123`; screens SCR-018, SCR-019, SCR-020, SCR-021, SCR-022, SCR-023, SCR-024; components CMP-018.
Trigger onConfirm on `SignDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I179.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<SignDialog user={user} signature={state.signatures[user.id]} action="Submit request" documents={[`${request.id} · ${formTitle(request, state.resources)}`, ...(type === 'Facility' ? [`${request.id} · LOI`, ...(request.items.length ? [`${request.id}-EQ · Linked Equipment Request Form`] : []), ...(user.role === 'Adviser' ? [`${request.id} · Applicable Adviser self-endorsement`] : [])] : [])]} onCancel={() => setSign(false)} onConfirm={() => { setSign(false); onSave({ ...request, signature: state.signatures[user.id] || 'Demo consent only', status: 'Pending Approval' }); }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { setSign(false); onSave({ ...request, signature: state.signatures[user.id] || 'Demo consent only', status: 'Pending Approval' }); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-180 — ResourceManagement / onClick
Source `src/space-pass-management.tsx:23–23`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I180.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => setEditing(fresh())}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setEditing(fresh())}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-181 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:24–24`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I181.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="search" value={search} onChange={event => setSearch(event.target.value)} className={fieldClass} placeholder="Name, owner or category" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setSearch(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-182 — ResourceManagement / onClick
Source `src/space-pass-management.tsx:27–27`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I182.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setView(resource)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setView(resource)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-183 — ResourceManagement / onClick
Source `src/space-pass-management.tsx:27–27`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I183.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setEditing({ ...resource })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setEditing({ ...resource })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-184 — ResourceManagement / onClick
Source `src/space-pass-management.tsx:27–27`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I184.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onSave({ ...resource, active: !resource.active })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onSave({ ...resource, active: !resource.active })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-185 — ResourceManagement / onClick
Source `src/space-pass-management.tsx:27–27`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I185.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onSave({ ...resource, unavailable: resource.unavailable ? 0 : 1 })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onSave({ ...resource, unavailable: resource.unavailable ? 0 : 1 })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-186 — ResourceManagement / onClick
Source `src/space-pass-management.tsx:27–27`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I186.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setRemove(resource)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setRemove(resource)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-187 — ResourceManagement / onClose
Source `src/space-pass-management.tsx:36–36`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I187.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title={`${state.resources.some(resource => resource.id === editing.id) ? 'Edit' : 'Add'} ${editing.kind.toLowerCase()}`} onClose={() => { setEditing(null); setError(''); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { setEditing(null); setError(''); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-188 — ResourceManagement / onSubmit
Source `src/space-pass-management.tsx:36–36`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I188.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form onSubmit={save} className="space-y-5">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{save}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-189 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:37–37`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I189.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required value={editing.name} onChange={event => setEditing({ ...editing, name: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, name: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-190 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:38–38`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I190.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="number" min={1} required value={editing.capacity || ''} onChange={event => setEditing({ ...editing, capacity: Number(event.target.value) })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, capacity: Number(event.target.value) })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-191 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:38–38`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I191.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="number" min={0} required value={editing.total} onChange={event => setEditing({ ...editing, total: Number(event.target.value) })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, total: Number(event.target.value) })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-192 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:38–38`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I192.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="number" min={0} max={editing.total} required value={editing.unavailable} onChange={event => setEditing({ ...editing, unavailable: Number(event.target.value) })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, unavailable: Number(event.target.value) })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-193 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:38–38`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I193.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input value={editing.category} onChange={event => setEditing({ ...editing, category: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, category: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-194 — ResourceManagement / onChange
Source `src/space-pass-management.tsx:40–40`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onChange on `textarea`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I194.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<textarea required rows={3} value={editing.description} onChange={event => setEditing({ ...editing, description: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, description: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-195 — ResourceManagement / onClose
Source `src/space-pass-management.tsx:43–43`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I195.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title={view.name} onClose={() => setView(null)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setView(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-196 — ResourceManagement / onCancel
Source `src/space-pass-management.tsx:44–44`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onCancel on `ReasonDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I196.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ReasonDialog title={`Remove ${remove.name}?`} onCancel={() => setRemove(null)} onConfirm={() => {
      const counts = stock(remove, state.requests);
      if (counts.borrowed || counts.reserved || state.requests.some(request => request.items.some(item => item.resourceId === remove.id))) { setError('This resource is referenced by request history or active borrowing. Deactivate it instead.'); setRemove(null); return; }
      onRemove(remove.id); setRemove(null);
    }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setRemove(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-197 — ResourceManagement / onConfirm
Source `src/space-pass-management.tsx:44–48`; screens SCR-043, SCR-044, SCR-045, SCR-046, SCR-047, SCR-048, SCR-049, SCR-050, SCR-051; components CMP-019.
Trigger onConfirm on `ReasonDialog`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I197.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<ReasonDialog title={`Remove ${remove.name}?`} onCancel={() => setRemove(null)} onConfirm={() => {
      const counts = stock(remove, state.requests);
      if (counts.borrowed || counts.reserved || state.requests.some(request => request.items.some(item => item.resourceId === remove.id))) { setError('This resource is referenced by request history or active borrowing. Deactivate it instead.'); setRemove(null); return; }
      onRemove(remove.id); setRemove(null);
    }} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => {
      const counts = stock(remove, state.requests);
      if (counts.borrowed || counts.reserved || state.requests.some(request => request.items.some(item => item.resourceId === remove.id))) { setError('This resource is referenced by request history or active borrowing. Deactivate it instead.'); setRemove(null); return; }
      onRemove(remove.id); setRemove(null);
    }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-198 — ReleaseReturn / onChange
Source `src/space-pass-management.tsx:78–78`; screens SCR-052, SCR-053, SCR-054, SCR-055; components CMP-020.
Trigger onChange on `Tabs`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I198.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Tabs values={['Release Equipment', 'Return & Inspection', 'Overdue Records']} value={tab} onChange={setTab} label="Equipment accountability" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{setTab}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-199 — ReleaseReturn / onClick
Source `src/space-pass-management.tsx:79–79`; screens SCR-052, SCR-053, SCR-054, SCR-055; components CMP-020.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I199.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => { setSelection({ request, resourceId: item.resourceId }); setError(''); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { setSelection({ request, resourceId: item.resourceId }); setError(''); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-200 — ReleaseReturn / onClose
Source `src/space-pass-management.tsx:81–81`; screens SCR-052, SCR-053, SCR-054, SCR-055; components CMP-020.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I200.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title={tab === 'Release Equipment' ? 'Release equipment' : 'Return & inspect equipment'} onClose={() => setSelection(null)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setSelection(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-201 — ReleaseReturn / onSubmit
Source `src/space-pass-management.tsx:81–81`; screens SCR-052, SCR-053, SCR-054, SCR-055; components CMP-020.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I201.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="space-y-5" onSubmit={submit}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{submit}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-202 — AdminPage / onSubmit
Source `src/space-pass-management.tsx:104–104`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I202.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="space-y-6" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); onSettings(Object.fromEntries(Array.from(data.entries()).map(([key, value]) => [key, String(value)]))); setMessage('Configuration preview saved on this device. Integrations remain disconnected.'); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => { event.preventDefault(); const data = new FormData(event.currentTarget); onSettings(Object.fromEntries(Array.from(data.entries()).map(([key, value]) => [key, String(value)]))); setMessage('Configuration preview saved on this device. Integrations remain disconnected.'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-203 — AdminPage / onClick
Source `src/space-pass-management.tsx:112–112`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I203.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => setEditing({ id: `user-demo-${Date.now()}`, name: '', email: '', role: 'Adviser', department: departments[0], active: true, created: localDate() })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setEditing({ id: `user-demo-${Date.now()}`, name: '', email: '', role: 'Adviser', department: departments[0], active: true, created: localDate() })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-204 — AdminPage / onChange
Source `src/space-pass-management.tsx:113–113`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I204.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="search" value={search} onChange={event => setSearch(event.target.value)} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setSearch(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-205 — AdminPage / onClick
Source `src/space-pass-management.tsx:116–116`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I205.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setEditing({ ...user })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setEditing({ ...user })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-206 — AdminPage / onClick
Source `src/space-pass-management.tsx:116–116`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I206.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onUsers(state.users.map(item => item.id === user.id ? { ...item, active: !item.active } : item), `${user.active ? 'Deactivated' : 'Activated'} ${user.name}`)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onUsers(state.users.map(item => item.id === user.id ? { ...item, active: !item.active } : item), `${user.active ? 'Deactivated' : 'Activated'} ${user.name}`)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-207 — AdminPage / onClick
Source `src/space-pass-management.tsx:116–116`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I207.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setMessage(`Password reset preview prepared for ${user.email}. No email was sent and no password was changed.`)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setMessage(`Password reset preview prepared for ${user.email}. No email was sent and no password was changed.`)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-208 — AdminPage / onClose
Source `src/space-pass-management.tsx:119–119`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I208.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title="Personnel account details" onClose={() => setEditing(null)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setEditing(null)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-209 — AdminPage / onSubmit
Source `src/space-pass-management.tsx:119–125`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I209.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="space-y-5" onSubmit={event => {
      event.preventDefault();
      if (state.users.some(user => user.id !== editing.id && user.email === editing.email)) { setMessage('An account already uses that email address.'); return; }
      if (['Student', 'Adviser', 'Dean'].includes(editing.role) && !departments.includes(editing.department)) { setMessage('Assign one of the eight official departments to this account.'); return; }
      if (['Adviser', 'Dean'].includes(editing.role) && state.users.some(user => user.id !== editing.id && user.role === editing.role && user.department === editing.department && user.active && editing.active)) { setMessage(`An active ${editing.role} is already assigned to this department. Update the existing assignment first.`); return; }
      onUsers([...state.users.filter(user => user.id !== editing.id), editing], `Saved ${editing.name} · ${editing.role}`); setEditing(null); setMessage('');
    }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
      event.preventDefault();
      if (state.users.some(user => user.id !== editing.id && user.email === editing.email)) { setMessage('An account already uses that email address.'); return; }
      if (['Student', 'Adviser', 'Dean'].includes(editing.role) && !departments.includes(editing.department)) { setMessage('Assign one of the eight official departments to this account.'); return; }
      if (['Adviser', 'Dean'].includes(editing.role) && state.users.some(user => user.id !== editing.id && user.role === editing.role && user.department === editing.department && user.active && editing.active)) { setMessage(`An active ${editing.role} is already assigned to this department. Update the existing assignment first.`); return; }
      onUsers([...state.users.filter(user => user.id !== editing.id), editing], `Saved ${editing.name} · ${editing.role}`); setEditing(null); setMessage('');
    }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-210 — AdminPage / onChange
Source `src/space-pass-management.tsx:126–126`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I210.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input required value={editing.name} onChange={event => setEditing({ ...editing, name: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, name: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-211 — AdminPage / onChange
Source `src/space-pass-management.tsx:127–127`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I211.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="email" required pattern={'[^@]+@dwcc\\.edu\\.ph'} value={editing.email} onChange={event => setEditing({ ...editing, email: event.target.value })} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, email: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-212 — AdminPage / onChange
Source `src/space-pass-management.tsx:128–128`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I212.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={editing.role} onChange={event => setEditing({ ...editing, role: event.target.value as User['role'] })} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, role: event.target.value as User['role'] })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-213 — AdminPage / onChange
Source `src/space-pass-management.tsx:129–129`; screens SCR-057, SCR-058, SCR-059, SCR-060, SCR-061, SCR-062; components CMP-021.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I213.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={editing.department} onChange={event => setEditing({ ...editing, department: event.target.value })} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setEditing({ ...editing, department: event.target.value })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-214 — RequestTable / onChange
Source `src/space-pass-records.tsx:23–23`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `Tabs`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I214.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Tabs values={['Facility Requests', 'Equipment Requests']} value={type} onChange={setType} label="My request type" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{setType}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-215 — RequestTable / onChange
Source `src/space-pass-records.tsx:25–25`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I215.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="search" value={search} onChange={event => setSearch(event.target.value)} placeholder="Request ID, activity, requester…" className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setSearch(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-216 — RequestTable / onChange
Source `src/space-pass-records.tsx:26–26`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I216.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={status} onChange={event => setStatus(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setStatus(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-217 — RequestTable / onChange
Source `src/space-pass-records.tsx:27–27`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I217.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" value={date} onChange={event => setDate(event.target.value)} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setDate(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-218 — RequestTable / onChange
Source `src/space-pass-records.tsx:28–28`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I218.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={department} onChange={event => setDepartment(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setDepartment(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-219 — RequestTable / onChange
Source `src/space-pass-records.tsx:29–29`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I219.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={classification} onChange={event => setClassification(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setClassification(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-220 — RequestTable / onChange
Source `src/space-pass-records.tsx:30–30`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I220.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={facility} onChange={event => setFacility(event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => setFacility(event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-221 — RequestTable / onClick
Source `src/space-pass-records.tsx:38–38`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I221.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onOpen(request.id)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onOpen(request.id)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-222 — RequestTable / onClick
Source `src/space-pass-records.tsx:38–38`; screens SCR-025, SCR-026, SCR-027, SCR-028, SCR-029, SCR-030; components CMP-022.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I222.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onEdit(request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onEdit(request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-223 — RequestDetail / onClick
Source `src/space-pass-records.tsx:56–56`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I223.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button onClick={onBack} className={secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onBack}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-224 — RequestDetail / onClick
Source `src/space-pass-records.tsx:59–59`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I224.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => { if (!printDocument(formTitle(request, state.resources), ['Field', 'Details'], requestRows(request, state.resources))) onAction('popup', request); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { if (!printDocument(formTitle(request, state.resources), ['Field', 'Details'], requestRows(request, state.resources))) onAction('popup', request); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-225 — RequestDetail / onClick
Source `src/space-pass-records.tsx:87–87`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I225.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => onAction('approve', tracked)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('approve', tracked)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-226 — RequestDetail / onClick
Source `src/space-pass-records.tsx:88–88`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I226.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('reject', tracked)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('reject', tracked)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-227 — RequestDetail / onClick
Source `src/space-pass-records.tsx:89–89`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I227.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('revision', tracked)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('revision', tracked)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-228 — RequestDetail / onClick
Source `src/space-pass-records.tsx:91–91`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I228.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('classify', tracked)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('classify', tracked)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-229 — RequestDetail / onClick
Source `src/space-pass-records.tsx:92–92`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I229.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('edit', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('edit', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-230 — RequestDetail / onClick
Source `src/space-pass-records.tsx:93–93`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I230.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('cancel', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('cancel', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-231 — RequestDetail / onClick
Source `src/space-pass-records.tsx:94–94`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I231.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => onAction('appeal', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('appeal', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-232 — RequestDetail / onClick
Source `src/space-pass-records.tsx:95–95`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I232.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => onAction('appeal-authorize', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('appeal-authorize', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-233 — RequestDetail / onClick
Source `src/space-pass-records.tsx:95–95`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I233.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('appeal-deny', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('appeal-deny', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-234 — RequestDetail / onClick
Source `src/space-pass-records.tsx:96–96`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I234.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => onAction('revoke', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('revoke', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-235 — RequestDetail / onClick
Source `src/space-pass-records.tsx:97–97`; screens SCR-031, SCR-032, SCR-033; components CMP-023.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I235.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => onAction('complete', request)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onAction('complete', request)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-236 — Reports / onChange
Source `src/space-pass-records.tsx:127–127`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `Tabs`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I236.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Tabs values={reportTypes} value={type} onChange={value => { setType(value); setFilters(previous => ({ ...previous, resource: '' })); }} label="Report type" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{value => { setType(value); setFilters(previous => ({ ...previous, resource: '' })); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-237 — Reports / onChange
Source `src/space-pass-records.tsx:129–129`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I237.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="search" value={filters.search} onChange={event => update('search', event.target.value)} className={fieldClass} placeholder="Request, activity, requester, equipment…" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('search', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-238 — Reports / onChange
Source `src/space-pass-records.tsx:130–130`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I238.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={filters.status} onChange={event => update('status', event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('status', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-239 — Reports / onChange
Source `src/space-pass-records.tsx:131–131`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I239.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={filters.department} onChange={event => update('department', event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('department', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-240 — Reports / onChange
Source `src/space-pass-records.tsx:132–132`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I240.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" value={filters.from} onChange={event => update('from', event.target.value)} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('from', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-241 — Reports / onChange
Source `src/space-pass-records.tsx:133–133`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I241.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="date" min={filters.from} value={filters.to} onChange={event => update('to', event.target.value)} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('to', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-242 — Reports / onChange
Source `src/space-pass-records.tsx:134–134`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I242.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="time" value={filters.after} onChange={event => update('after', event.target.value)} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('after', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-243 — Reports / onChange
Source `src/space-pass-records.tsx:135–135`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `input`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I243.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<input type="time" min={filters.after} value={filters.before} onChange={event => update('before', event.target.value)} className={fieldClass} />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('before', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-244 — Reports / onChange
Source `src/space-pass-records.tsx:136–136`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onChange on `select`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I244.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<select value={filters.resource} onChange={event => update('resource', event.target.value)} className={fieldClass}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => update('resource', event.target.value)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-245 — Reports / onClick
Source `src/space-pass-records.tsx:138–138`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I245.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={primary} onClick={() => downloadCsv('space-pass-demo-report', columns, filtered.map(values))}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => downloadCsv('space-pass-demo-report', columns, filtered.map(values))}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-246 — Reports / onClick
Source `src/space-pass-records.tsx:138–138`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I246.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => { if (!printDocument(`${user.role} · ${type}`, columns, filtered.map(values))) setMessage('Allow pop-ups to open the PDF print preview.'); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => { if (!printDocument(`${user.role} · ${type}`, columns, filtered.map(values))) setMessage('Allow pop-ups to open the PDF print preview.'); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-247 — Reports / onClick
Source `src/space-pass-records.tsx:138–138`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I247.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} aria-pressed={showCharts} onClick={() => setShowCharts(!showCharts)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setShowCharts(!showCharts)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-248 — Reports / onClick
Source `src/space-pass-records.tsx:138–138`; screens SCR-063, SCR-064, SCR-065; components CMP-024.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I248.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} onClick={() => setFilters({ search: '', status: '', from: '', to: '', after: '', before: '', department: '', resource: '' })}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setFilters({ search: '', status: '', from: '', to: '', after: '', before: '', department: '', resource: '' })}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-249 — Tabs / onClick
Source `src/space-pass-ui.tsx:29–29`; screens Delegated/internal; see owner/callers; components CMP-029.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I249.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={tab} role="tab" id={`${base}-${index}`} aria-selected={tab === value} tabIndex={tab === value ? 0 : -1}
      onClick={() => onChange(tab)} onKeyDown={event => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? values.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : values.length - 1)) % values.length;
        onChange(values[next]); document.getElementById(`${base}-${next}`)?.focus();
      }} className={tab === value ? primary : secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => onChange(tab)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-250 — Tabs / onKeyDown
Source `src/space-pass-ui.tsx:29–34`; screens Delegated/internal; see owner/callers; components CMP-029.
Trigger onKeyDown on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I250.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button key={tab} role="tab" id={`${base}-${index}`} aria-selected={tab === value} tabIndex={tab === value ? 0 : -1}
      onClick={() => onChange(tab)} onKeyDown={event => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? values.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : values.length - 1)) % values.length;
        onChange(values[next]); document.getElementById(`${base}-${next}`)?.focus();
      }} className={tab === value ? primary : secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? values.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : values.length - 1)) % values.length;
        onChange(values[next]); document.getElementById(`${base}-${next}`)?.focus();
      }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-251 — Modal / onMouseDown
Source `src/space-pass-ui.tsx:57–57`; screens Delegated/internal; see owner/callers; components CMP-030.
Trigger onMouseDown on `div`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I251.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<div className="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#183527]/60 p-4" onMouseDown={event => { if (event.target === event.currentTarget) onClose(); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => { if (event.target === event.currentTarget) onClose(); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-252 — Modal / onClick
Source `src/space-pass-ui.tsx:59–59`; screens Delegated/internal; see owner/callers; components CMP-030.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I252.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button aria-label="Close dialog" className={secondary} onClick={onClose}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onClose}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-253 — SignaturePreview / onError
Source `src/space-pass-ui.tsx:66–66`; screens Delegated/internal; see owner/callers; components CMP-031.
Trigger onError on `img`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I253.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<img alt={`Uploaded electronic signature of ${name}`} src={src} onError={() => setFailed(true)} className="mx-auto h-20 max-w-full object-contain" />
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setFailed(true)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-254 — SignDialog / onClose
Source `src/space-pass-ui.tsx:74–74`; screens SCR-074; components CMP-032.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I254.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title={`${action} — confirmation`} onClose={onCancel}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onCancel}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-255 — SignDialog / onSubmit
Source `src/space-pass-ui.tsx:76–76`; screens SCR-074; components CMP-032.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I255.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form onSubmit={event => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('remarks') || 'Demo consent explicitly confirmed.')); }} className="mt-5 space-y-5">
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{event => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('remarks') || 'Demo consent explicitly confirmed.')); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-256 — SignDialog / onClick
Source `src/space-pass-ui.tsx:81–81`; screens SCR-074; components CMP-032.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I256.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" aria-pressed={show} className={secondary} onClick={() => setShow(!show)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setShow(!show)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-257 — SignDialog / onClick
Source `src/space-pass-ui.tsx:83–83`; screens SCR-074; components CMP-032.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I257.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" className={secondary} onClick={onCancel}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onCancel}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-258 — ReasonDialog / onClose
Source `src/space-pass-ui.tsx:88–88`; screens SCR-075; components CMP-033.
Trigger onClose on `Modal`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I258.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<Modal title={title} onClose={onCancel}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onCancel}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-259 — ReasonDialog / onSubmit
Source `src/space-pass-ui.tsx:88–88`; screens SCR-075; components CMP-033.
Trigger onSubmit on `form`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I259.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<form className="space-y-5" onSubmit={(event: FormEvent<HTMLFormElement>) => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('reason'))); }}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{(event: FormEvent<HTMLFormElement>) => { event.preventDefault(); onConfirm(String(new FormData(event.currentTarget).get('reason'))); }}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-260 — ReasonDialog / onClick
Source `src/space-pass-ui.tsx:90–90`; screens SCR-075; components CMP-033.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I260.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button type="button" onClick={onCancel} className={secondary}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{onCancel}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-261 — DataTable / onClick
Source `src/space-pass-ui.tsx:146–146`; screens Delegated/internal; see owner/callers; components CMP-036.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I261.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} disabled={current <= 1} onClick={() => setPage(current - 1)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setPage(current - 1)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

### INT-262 — DataTable / onClick
Source `src/space-pass-ui.tsx:146–146`; screens Delegated/internal; see owner/callers; components CMP-036.
Trigger onClick on `button`. Status VERIFIED binding; SIMULATED domain operation where mutation/auth involved. Test TC-I262.
Preconditions: Enclosing JSX/branch conditions and native required/min/max constraints; exact predicates in 08 and source-reference/conditions.json. Authorized role is inherited from those screen gates; frontend only.
Inputs/element attributes and handler (exact):
```tsx
<button className={secondary} disabled={current >= pages} onClick={() => setPage(current + 1)}>
```
State/data/navigation/success/failure effects: evaluate handler below and named callback implementation; do not substitute button-label meaning.
```tsx
{() => setPage(current + 1)}
```
Required backend: GET filters/pagination in URL; POST/PATCH/DELETE domain operations behind auth/policy/FormRequest/CSRF; transient popup/tab/sidebar state remains JavaScript.

## Production interpretation under Option A

Preserve current intended electronic approval/signature, eight departments, 11 roles, five owner offices, technical services, inventory accountability, appeals and administration. Exact code evidence may contain demo banners/passwords/localStorage/test toggles; those mechanisms are not production features. Use real server identity, policies, transactions, document/signature version audit and persistence. Documented defects require explicit corrections or policy decisions; see CURRENT_SYSTEM_REQUIREMENTS.md and source-reference/defect-register.json.
