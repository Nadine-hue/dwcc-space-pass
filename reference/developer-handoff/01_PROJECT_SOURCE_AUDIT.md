# Project source audit and evidence boundaries

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| File Path | File Type | Purpose | Related Module | Related Screens | Dependencies | Laravel Equivalent | Implementation Status |
| --- | --- | --- | --- | --- | --- | --- | --- |
| src/App.tsx | .tsx | Active shared logo/image/icon/calendar exports plus unmounted legacy app | Calendar/public plus legacy | See screen-manifest source | Exact imports retained in source-reference | components/icons,calendar,branding; archive legacy | VERIFIED; domain data SIMULATED |
| src/SpacePass.tsx | .tsx | Active shared shell, routing by state, domain action handlers | all active | See screen-manifest source | Exact imports retained in source-reference | layouts/app.blade.php + controllers | VERIFIED; domain data SIMULATED |
| src/index.css | .css | Inter and Tailwind theme | all | See screen-manifest source | Exact imports retained in source-reference | resources/css/app.css | VERIFIED; domain data SIMULATED |
| src/main.tsx | .tsx | React mount | all | See screen-manifest source | Exact imports retained in source-reference | Blade/Vite entry | VERIFIED; domain data SIMULATED |
| src/space-pass-account.tsx | .tsx | Public and account pages | auth/account | See screen-manifest source | Exact imports retained in source-reference | auth/account Blade + auth/profile controllers | VERIFIED; domain data SIMULATED |
| src/space-pass-forms.tsx | .tsx | Facility/equipment/service/linked intake | request create/edit | See screen-manifest source | Exact imports retained in source-reference | Form Requests + request views/controllers | VERIFIED; domain data SIMULATED |
| src/space-pass-management.tsx | .tsx | Resource CRUD,release/return,admin directories | management | See screen-manifest source | Exact imports retained in source-reference | resource/admin Blade/controllers | VERIFIED; domain data SIMULATED |
| src/space-pass-model.ts | .ts | TS types,seed catalog,roles,permissions,workflow,stock/conflict | all domain | See screen-manifest source | Exact imports retained in source-reference | Eloquent/policies/confirmed calculation service | VERIFIED; domain data SIMULATED |
| src/space-pass-records.tsx | .tsx | Lists/details/reports | requests/reporting | See screen-manifest source | Exact imports retained in source-reference | query controllers + record/report views | VERIFIED; domain data SIMULATED |
| src/space-pass-ui.tsx | .tsx | Shared primitives,dialogs,progress,export/print | all active | See screen-manifest source | Exact imports retained in source-reference | Blade components + small JS | VERIFIED; domain data SIMULATED |
| src/vite-env.d.ts | .ts | Vite TS declarations | build | See screen-manifest source | Exact imports retained in source-reference | not needed for plain Blade JS | VERIFIED; domain data SIMULATED |
| package.json | .json | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| tsconfig.json | .json | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| vite.config.ts | .ts | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| index.html | .html | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .mise.toml | .toml | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| IMPLEMENTATION.md | .md | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| scripts/verify-space-pass.mjs | .mjs | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| CLAUDE.md | .md | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .gitignore | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .gitattributes | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| public/.gitattributes | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/README.md | .md | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/langserver | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/install | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/dev.json | .json | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/analyze-routes | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/deploy | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/format | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/dev | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/site.json | .json | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/deploy-preview | config/script | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |
| .figma/make/deploy.json | .json | Build/config/test/platform evidence | tooling | See screen-manifest source | Exact imports retained in source-reference | Preserve target setup; no blind copy | VERIFIED supporting evidence |

## Audit boundaries

All application-authored `src/*` files were read in full, including all 797 lines of legacy App.tsx; all scripts/verify-space-pass.mjs and IMPLEMENTATION.md read. Vite configuration and platform scripts were inspected without execution. Root AGENTS.md was already supplied as durable instructions; no replacement was made. pnpm-lock importer records and installed Tailwind theme inspected; transitive dependency implementation, Git internals, node_modules library internals, external font bytes, previous transient image attachments, original Figma nodes, unavailable target Laravel repository, ERD and SQL are not claimed inspected. Source copies are byte-for-byte evidence, not new production code. Exact hashes in source-reference/source-index.json.

## Duplicated/unmounted logic

Legacy default App, Field, RequestDates, PersonalRequestTabs,RequestSummaryList,RequestDetails and EquipmentRequestForm are not mounted. Their old `space-pass-requests` storage, For Review statuses, sample equipment limits, Google sign-in button and manual guide are not the active model. Shared exported CalendarView uses internal ScheduleTimeline/RequestSchedule and is active. Do not delete old code or silently merge conflicting behavior.

## Backend/integration search

No application fetch/axios calls, API endpoints, sessionStorage, useContext or createContext. Only remote runtime request explicitly coded is Google Fonts CSS; photo is local. Vite contains optional platform analytics/custom-script injection but site.json has no configured analytics ID or custom scripts. Firebase/Google Calendar are text/preferences only. Clipboard/download/print/FileReader/storage are browser APIs, not backend integrations.

## Full extracted executable evidence

source-reference/function-manifest.json retains all named function bodies; interaction-manifest.json retains every JSX event binding; conditions.json every if/ternary/logical-and predicate; field/form manifests exact controls/attributes. Runtime source is not changed by this package.

## Option A update review

All 100 original handoff files were read for evidence/metadata and historical instruction review. All 33 source snapshots match their source-index hashes and current originals; snapshots and asset bytes are retained unchanged. Active instruction documents and metadata are revised to current source authority, not the original restriction set. Original code embedded in manifests remains exact evidence; demonstration handlers are explicitly replaced in production. See HANDOFF_UPDATE_REPORT.md for file-by-file changes and review dispositions.
