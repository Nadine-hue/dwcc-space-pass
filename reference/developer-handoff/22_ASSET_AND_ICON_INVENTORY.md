# Assets and icons

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| ID | Name | Source | Format | Usage | Dimensions/behavior | Laravel path PROPOSED | Availability |
| --- | --- | --- | --- | --- | --- | --- | --- |
| AST-001 | Campus image | public/assets/campus.jpg | JPEG1800×1200 | Campus component; landing/auth/background | object-cover,parent fullwidth/height; no lazy | public/images/campus.jpg | Local accessible; original licensing/officialidentity UNRESOLVED |
| AST-002 | Favicon | public/favicon.png | PNG96×96RGBA | Vite site head | Browser favicon intrinsic96 | public/favicon.png | Local accessible; branding authenticity UNRESOLVED |
| AST-003 | Building wordmark | src/App.tsx:42–44 | Inline SVG+HTML | Logo in workspace/public/auth | circle44px,border2,building28px; subtitle10px,wordmark20px | Blade components/logo | Source accessible; no original institutional logo file |
| AST-004 | Campus error illustration | src/App.tsx:45–48 | Inline SVGviewBox600×500 | Campus failed img fallback | parenth/w100%; threefillcolors | Blade campus fallback | Source accessible; retain onerror behavior |
| AST-005 | Icon set | src/App.tsx:26–40 | Inline SVGviewBox24×24 | Nav/buttons/help/print controls | 20×20default,stroke1.6,currentColor,round caps/joins | components/icon | 11namedpaths,notLucide |
| AST-006 | Interfont | src/index.css:1 | External GoogleFontsCSS | Entireapplication | weights400/500/600/700/800,sans-serif fallback | resources/css/app.css fontimport | External network/fontbinary not downloaded or bundled |

## Exact icon names

`grid,calendar,check,file,building,search,bell,arrow,logout,menu,shield`. Custom `Icon` helper in App.tsx,not library; unknownname fallsback file. SVGaria-hidden=true,fillnone,stroke=currentColor,width/height20pxdefault,stroke1.6,roundcap/join. className overrides h/w sizes where supplied16,24,28px; `Logo`28px, footer16px, calendarToday16px. Nav gridDashboard,calendarCalendar/Schedule,bellNotifications,buildingManagement,elsefile. `search`,`check`,`logout` remain in legacy plus helper even if fewer active uses. Native text symbols ×,‹,›,⌄,+,✓ and arrow← are not libraryicons. No real avatarimage in active shell.

Two original accessible binaryfiles copied byte-for-byte to assets/; no screenshots cropped and no newbranding manufactured. Missing/upload-only assets include per-user signatures/LOI/floorplan dataURLs in browser storage—not accessible as repository assets,not exported because potentiallyprivate. Earlier Unsplash provenance from conversation is not embedded in source; source does not certify photoasDWCC. No libraryorremoteimage URL remains in app. Font network fallback can alter measured fidelity.

## Original binary visual inspection — VERIFIED

The file named `campus.jpg` actually depicts an **indoor library aisle with bookshelves**, not a photographed DWCC campus building or outdoor grounds. `Campus` uses alt text “College campus and grounds”; that text is inaccurate for this image. Preserve the existing bytes for fidelity, but request owner-approved photography/alt-text correction separately. The 96×96 favicon is a dark rounded tile with a white handwritten **AG**-like monogram, not the green SPACE PASS building wordmark. These asset/branding discrepancies are non-blocking but require owner clarification; no application change was made.
