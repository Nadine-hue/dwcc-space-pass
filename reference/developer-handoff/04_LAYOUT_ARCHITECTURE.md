# Application layout architecture

## Current Batch 4 integration override

The owner approved a responsive top-navigation shell for the Batch 4 integration branch in place of the historical fixed sidebar. Use one shared authenticated shell, role-aware links (including Calendar for applicable roles and Schedule for managing offices), accessible mobile navigation, account/notification controls, and consistent page containers. Existing route authorization remains authoritative. The original sidebar layout below is retained as a record of the source baseline, not the current shell requirement.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Active workspace tree

React.StrictMode→SpacePass→root min-h-dvh overflow-x-clip bg#f7f9f3 font-sans text#254633.
- Fixed left aside inset-y0,w256px,z40,p20,bg#dce6d7,border#d3dece,overflow-y-auto; hidden below lg unless sidebar=true; lg always flex. Logo→My Workspace→role nav→help card/footer. A toggle at desktop changes state but lg:flex keeps aside visible; **no actual collapsed desktop rail**.
- When sidebar true, full viewport overlay button z30 #183527/50, lg:hidden; click closes. No mobile-sidebar focus trap or explicit Escape logic.
- Content wrapper lg:ml-64,min-w0. Sticky top0 header z20,min-height80px,flex-wrap,px20→32,py12,border#e6ecdf,white,shadow-sm. Left toggle+Workspace breadcrumb/current page/ID; right bell/popup and native profile details.
- Demo toolbar bg#edf3e5, border#d5e0cd,px20→32,py12; role selector+Public pages. **Not production auth**; exclude from target production per Option A, never use for authorization.
- Main relative isolate,min-height calc(100dvh-160px),px20→32,py28. Campus backdrop starts top80=320px behind content with sage gradient overlay; no black presentation frame. Center max1450px stack gap20. Header shows DWCC label,h1,role/department, two requester CTA buttons. Prototype state details, notices,selected page,simulation footer.
- No arbitrary page footer outside main, no global footer links, no drawer other than mobile nav, no authenticated avatar image in active header.

## Public/auth tree

Landing white header and hero image, dark green overlay—not a black presentation background. Authentication main flex-centered background#dce4d6,p16→md40. Container max64rem,radius28px,white,shadow-lg,grid42%/58% at md. Photo aside hidden<800px,min-height720px,p40. Form sectionp28→48. Back-to-landing then h1,description,prototype notice,conditional form/success,footer copy. Account settings reuse workspace Cards, not auth layout.

## Blade mapping — PROPOSED

`layouts/app.blade.php` contains sidebar,header,main/footer; `layouts/guest.blade.php` for auth; landing separate guest section. Extract `components/sidebar`, `header`, `breadcrumb`, `card`, `field`, `badge`, `tabs`, `modal`, `request-progress`,`request-tracker`,`data-table`. Controllers send authorized nav and view models; Blade @can controls convenience only, policies protect actions/queries. CSS remains Tailwind with md50rem; preserve exact class strings and source tokens. Component props become @props, React map becomes @foreach, conditions @if; all user text escaped via {{ }}. No copy-pasted role-specific shell.

## Scrolling and overlays

Root clips horizontal overflow only; tables/calendar have own horizontal scroll; modal90dvh scroll and body scroll-lock; sidebar scrolls independently. Dropdown positioned absolute right0 top56px,wmin(340px,85vw) bell and w256px profile. Modal overlay fixedinset0,z50,p16,bg#183527/60; outside mousedown closes only if target=currentTarget. Focus trap/restore implemented; nested dialogs not explicitly designed. Preserve sticky behavior; replacing overflow-x-clip with overflow-x-hidden on ancestor can affect stickiness.
