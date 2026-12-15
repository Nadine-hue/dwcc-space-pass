# State management

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Persistence classes

Database candidate: DemoState users/resources/requests/items/electronic approval/signature history/logs/notifications/incidents/settings (selected feature scope; ERD pending). Session: authenticated user ID/CSRF/flash and optional server-side filter preference, never arbitrary role selector. URL query: page/filter/report/calendar view/anchor if shareability desired. Client JS: sidebar/modal/dropdown/password visibility/review step/temporary quantity selection and local unsaved fields; server validates on submit. Server-calculated: canSee/canEdit/current handler, conflict, available stock, counts and percentages. No React Context/Redux exists.

UserId initializes demo-0 and pageDashboard on every refresh even if DemoState persisted. publicPage empty; prototype therefore starts in dashboard without auth. localStorage write catch warns and retains in-memory state. Loaded object only shallow-checks three arrays; missing logs/signatures/notifications can crash later; no migration/version validation despite v1 key. No storage event listener; tabs overwrite each other. UserId may reference missing/inactive user; fallback first user and no continuous active-account guard. Component remount keys clear state at page/role changes. on navigate clears editing/openId/notice/sidebar/notificationPanel and resets demo state; requests persist. Draft in progress is lost on refresh unless Save Draft. IDs Date.now-based collision risk; browser interval only while page open. UTC ISO comparisons in dashboard/incidents versus local datetime request strings are inconsistent; campus timezone unresolved.

## Every useState declaration

### STATE-001 — Campus `[failed, setFailed]`
- Source `src/App.tsx:46–46`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-002 — RequestDates `[startDate, setStartDate]`
- Source `src/App.tsx:55–55`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-003 — RequestDates `[endDate, setEndDate]`
- Source `src/App.tsx:56–56`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-004 — CalendarView `[view, setView]`
- Source `src/App.tsx:174–174`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Weekly'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-005 — CalendarView `[anchor, setAnchor]`
- Source `src/App.tsx:175–175`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
() => new Date()
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-006 — CalendarView `[enabledVenues, setEnabledVenues]`
- Source `src/App.tsx:176–176`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
calendarVenues
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-007 — CalendarView `[activeRequest, setActiveRequest]`
- Source `src/App.tsx:177–177`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-008 — CalendarView `[todayNavigation, setTodayNavigation]`
- Source `src/App.tsx:178–178`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
0
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-009 — RequestSummaryList `[filters, setFilters]`
- Source `src/App.tsx:319–319`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
emptyFilters
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-010 — RequestSummaryList `[requestType, setRequestType]`
- Source `src/App.tsx:320–320`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Facility'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-011 — RequestSummaryList `[exportNotice, setExportNotice]`
- Source `src/App.tsx:321–321`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-012 — RequestDetails `[draft, setDraft]`
- Source `src/App.tsx:481–484`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
() => ({
    ...request, endDate: request.endDate || request.date,
    equipment: request.equipment?.map(item => ({ ...item })),
  })
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-013 — RequestDetails `[error, setError]`
- Source `src/App.tsx:485–485`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-014 — EquipmentRequestForm `[quantities, setQuantities]`
- Source `src/App.tsx:552–552`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
{}
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-015 — EquipmentRequestForm `[error, setError]`
- Source `src/App.tsx:553–553`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-016 — App `[screen, setScreen]`
- Source `src/App.tsx:626–626`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Dashboard'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-017 — App `[menuOpen, setMenuOpen]`
- Source `src/App.tsx:627–627`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-018 — App `[requests, setRequests]`
- Source `src/App.tsx:628–630`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
() => {
    try { return JSON.parse(localStorage.getItem('space-pass-requests') || 'null') || initialRequests; } catch { return initialRequests; }
  }
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-019 — App `[search, setSearch]`
- Source `src/App.tsx:631–631`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-020 — App `[notice, setNotice]`
- Source `src/App.tsx:632–632`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-021 — App `[status, setStatus]`
- Source `src/App.tsx:633–633`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'All requests'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-022 — App `[personalType, setPersonalType]`
- Source `src/App.tsx:634–634`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Facility'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-023 — App `[showPassword, setShowPassword]`
- Source `src/App.tsx:635–635`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-024 — App `[email, setEmail]`
- Source `src/App.tsx:636–636`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-025 — App `[facilityError, setFacilityError]`
- Source `src/App.tsx:637–637`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-026 — App `[selectedRequest, setSelectedRequest]`
- Source `src/App.tsx:638–638`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-027 — SpacePass `[state, setState]`
- Source `src/SpacePass.tsx:25–25`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
loadDemo
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-028 — SpacePass `[userId, setUserId]`
- Source `src/SpacePass.tsx:26–26`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'demo-0'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-029 — SpacePass `[page, setPage]`
- Source `src/SpacePass.tsx:27–27`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Dashboard'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-030 — SpacePass `[publicPage, setPublicPage]`
- Source `src/SpacePass.tsx:28–28`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-031 — SpacePass `[sidebar, setSidebar]`
- Source `src/SpacePass.tsx:29–29`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-032 — SpacePass `[notice, setNotice]`
- Source `src/SpacePass.tsx:30–30`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-033 — SpacePass `[storageError, setStorageError]`
- Source `src/SpacePass.tsx:31–31`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-034 — SpacePass `[openId, setOpenId]`
- Source `src/SpacePass.tsx:32–32`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-035 — SpacePass `[editing, setEditing]`
- Source `src/SpacePass.tsx:33–33`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
undefined (no initializer argument)
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-036 — SpacePass `[action, setAction]`
- Source `src/SpacePass.tsx:34–34`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-037 — SpacePass `[notificationPanel, setNotificationPanel]`
- Source `src/SpacePass.tsx:35–35`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-038 — SpacePass `[calendarStatus, setCalendarStatus]`
- Source `src/SpacePass.tsx:36–36`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'All schedule states'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-039 — SpacePass `[scheduleMode, setScheduleMode]`
- Source `src/SpacePass.tsx:37–37`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Facility'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-040 — SpacePass `[priority, setPriority]`
- Source `src/SpacePass.tsx:38–38`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-041 — SpacePass `[priorityError, setPriorityError]`
- Source `src/SpacePass.tsx:39–39`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-042 — SpacePass `[demoState, setDemoState]`
- Source `src/SpacePass.tsx:40–40`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Normal Data'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-043 — PublicPages `[email, setEmail]`
- Source `src/space-pass-account.tsx:7–7`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-044 — PublicPages `[show, setShow]`
- Source `src/space-pass-account.tsx:8–8`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-045 — PublicPages `[message, setMessage]`
- Source `src/space-pass-account.tsx:9–9`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-046 — PublicPages `[success, setSuccess]`
- Source `src/space-pass-account.tsx:10–10`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-047 — AccountSettings `[message, setMessage]`
- Source `src/space-pass-account.tsx:54–54`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-048 — AccountSettings `[error, setError]`
- Source `src/space-pass-account.tsx:55–55`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-049 — AccountSettings `[show, setShow]`
- Source `src/space-pass-account.tsx:56–56`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-050 — EquipmentPicker `[office, setOffice]`
- Source `src/space-pass-forms.tsx:8–8`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'All offices'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-051 — EquipmentPicker `[search, setSearch]`
- Source `src/space-pass-forms.tsx:9–9`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-052 — RequestForm `[request, setRequest]`
- Source `src/space-pass-forms.tsx:32–38`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
() => existing ? { ...existing, items: existing.items.map(item => ({ ...item })) } : ({
    id: `${type === 'Facility' ? 'FACI' : type === 'Service' ? 'SRV' : 'EQ'}-DEMO-${Date.now().toString().slice(-7)}`,
    type, title: '', requesterId: user.id, requester: user.name, requesterRole: user.role, department: user.department,
    facilityId: type === 'Facility' ? state.resources.find(resource => resource.kind === 'Facility' && resource.active)?.id || '' : '',
    classification: 'Academic', purpose: '', start: `${localDate(5)}T09:00`, end: `${localDate(5)}T12:00`,
    applied: localDate(), status: 'Draft', items: [], approvals: {}, appeals: [],
  })
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-053 — RequestForm `[review, setReview]`
- Source `src/space-pass-forms.tsx:39–39`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-054 — RequestForm `[sign, setSign]`
- Source `src/space-pass-forms.tsx:40–40`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-055 — RequestForm `[linkedForm, setLinkedForm]`
- Source `src/space-pass-forms.tsx:41–41`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-056 — RequestForm `[error, setError]`
- Source `src/space-pass-forms.tsx:42–42`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-057 — ResourceManagement `[search, setSearch]`
- Source `src/space-pass-management.tsx:9–9`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-058 — ResourceManagement `[editing, setEditing]`
- Source `src/space-pass-management.tsx:10–10`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-059 — ResourceManagement `[remove, setRemove]`
- Source `src/space-pass-management.tsx:11–11`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-060 — ResourceManagement `[view, setView]`
- Source `src/space-pass-management.tsx:12–12`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-061 — ResourceManagement `[error, setError]`
- Source `src/space-pass-management.tsx:13–13`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-062 — ReleaseReturn `[tab, setTab]`
- Source `src/space-pass-management.tsx:55–55`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
'Release Equipment'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-063 — ReleaseReturn `[selection, setSelection]`
- Source `src/space-pass-management.tsx:56–56`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-064 — ReleaseReturn `[error, setError]`
- Source `src/space-pass-management.tsx:57–57`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-065 — AdminPage `[editing, setEditing]`
- Source `src/space-pass-management.tsx:93–93`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
null
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-066 — AdminPage `[search, setSearch]`
- Source `src/space-pass-management.tsx:94–94`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-067 — AdminPage `[message, setMessage]`
- Source `src/space-pass-management.tsx:95–95`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-068 — RequestTable `[type, setType]`
- Source `src/space-pass-records.tsx:9–9`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
equipmentOnly ? 'Equipment Requests' : 'Facility Requests'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-069 — RequestTable `[search, setSearch]`
- Source `src/space-pass-records.tsx:10–10`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-070 — RequestTable `[status, setStatus]`
- Source `src/space-pass-records.tsx:11–11`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-071 — RequestTable `[classification, setClassification]`
- Source `src/space-pass-records.tsx:12–12`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-072 — RequestTable `[date, setDate]`
- Source `src/space-pass-records.tsx:13–13`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-073 — RequestTable `[department, setDepartment]`
- Source `src/space-pass-records.tsx:14–14`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-074 — RequestTable `[facility, setFacility]`
- Source `src/space-pass-records.tsx:15–15`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-075 — Reports `[type, setType]`
- Source `src/space-pass-records.tsx:106–106`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
['Properties Personnel', 'GS Supervisor', 'ISSO Lights and Sounds Personnel'].includes(user.role) ? 'Equipment Request Reports' : 'Facility Request Reports'
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-076 — Reports `[filters, setFilters]`
- Source `src/space-pass-records.tsx:107–107`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
{ search: '', status: '', from: '', to: '', after: '', before: '', department: '', resource: '' }
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-077 — Reports `[showCharts, setShowCharts]`
- Source `src/space-pass-records.tsx:108–108`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
true
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-078 — Reports `[message, setMessage]`
- Source `src/space-pass-records.tsx:109–109`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
''
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-079 — SignaturePreview `[failed, setFailed]`
- Source `src/space-pass-ui.tsx:64–64`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-080 — SignDialog `[show, setShow]`
- Source `src/space-pass-ui.tsx:73–73`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
false
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

### STATE-081 — DataTable `[page, setPage]`
- Source `src/space-pass-ui.tsx:137–137`; explicit type `TypeScript inferred; see initializer`.
- Initialization/default:
```tsx
1
```
- Update triggers/dependencies: setter named in tuple; exact uses indexed in07/source callbacks, enclosing component code06. Reset on remount/unmount except parent-owned state. Persistence only through SpacePass state effect or legacy explicit storage writes; no implicit database state.
- Laravel: use classification above; domain data remains server-authoritative, presentation toggles small JS. Do not serialize passwords or uploaded file dataURLs into sessions/hidden HTML as trusted data.

## Production interpretation under Option A

Preserve current intended electronic approval/signature, eight departments, ten intended roles, five owner offices, technical services, inventory accountability, appeals and administration. Exact code evidence may contain demo banners/passwords/localStorage/test toggles; those mechanisms are not production features. Use real server identity, policies, transactions, document/signature version audit and persistence. Documented defects require explicit corrections or policy decisions; see CURRENT_SYSTEM_REQUIREMENTS.md and source-reference/defect-register.json.
