# Project overview — current Figma Make baseline

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Owner-selected baseline

Option A is confirmed: implement the current application across all eight departments, the ten intended roles and all five inventory-owning offices, including electronic approvals/signatures, technical services, release/return, incidents, appeals, revocations, reports and administration. Current source rules take precedence over historical proposal restrictions. No new modules, roles, resources or generic approval hierarchy may be substituted.

Student and Adviser may submit Facility/Equipment/Service requests. Adviser/Dean departmental personnel designation is preserved through User Management. It does not limit facility requesting to a special person. System Administrator manages accounts/configuration/audit and read-only resource overview, not institutional approvals. Current VPAA/VPA routes and self-endorsement are authoritative; exact conditions below and 16.

## Actual architecture and production boundary

`index.html` → `src/main.tsx` → `src/SpacePass.tsx`. React19/TypeScript ES2020/Vite8/Tailwind4, Inter via Google Fonts, custom SVG Icon/Logo/Campus/CalendarView exports from `src/App.tsx`. Legacy default App is unmounted. Only React/ReactDOM are runtime npm dependencies; no server, API, Laravel, MySQL, React Router, icon/calendar/chart SDK exists here.

Current full DemoState persists in `dwcc-space-pass-role-prototype-v1` localStorage. Prototype starts demo-0, Login always enters Student demo and checks no credential; signature confirmation checks no password; account registration/email/recovery, notifications/push/calendar sync are simulated or disconnected. Replace these mechanisms with secure Laravel/PHP/MySQL/Blade MVC, real authentication, role/record policies, transactions, signature/document evidence and audit. Keep intended UI; exclude banners/role previews/testing controls/demo entry. Option A does not certify seeded identities/quantities, source defects or legal signature validity.

## Readiness

Ready for partial implementation: analysis, shared Blade UI, source-equivalent rules/tests and repository planning can proceed after owner implementation approval. Updated ERD/SQL/target repository are absent; database structures remain provisional. Institutional signature acceptance/version/retention, material-edit invalidation, timezone, external scheduling completeness, repair/facility completion, provider/reminder configuration and integrity defects require targeted decisions. They no longer block because of superseded scope disagreements. See32 and HANDOFF_UPDATE_REPORT.

## Package entry points

CURRENT_SYSTEM_REQUIREMENTS.md consolidates confirmed source features; DATABASE_REQUIREMENTS.md specifies provisional database requirements; REQUIREMENTS_DECISION_LOG.md records this decision; HANDOFF_UPDATE_REPORT.md lists exact changes and reassessments.35 numbered chapters are retained (16 renamed for electronic workflow); IDs SCR/CMP/INT/COND/BR/TC/RTE/TRN remain stable, new route/test IDs append only. AGENTS and master prompt require analysis first, waiting for implementation approval.
