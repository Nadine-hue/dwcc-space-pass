# Individual page and conditional-state specifications

## Current Batch 4 integration override

The owner approved a consistent responsive top-navigation shell, replacing the historical sidebar as the current page-navigation design. Apply the approved shared cards, typography, forms, tables, filters, buttons, badges, tabs, document controls, and modals across applicable modules while preserving each page's existing authorized actions, forms, state, routes, and functional hooks. Keep Service accessible within New Request and retain exactly three reservation types. Remove the activity-location input while preserving legacy values and historical evidence; use the approved server-side calendar visibility policy in `CURRENT_SYSTEM_REQUIREMENTS.md`. Detailed source-era sidebar/page geometry below remains historical reference unless compatible with this override.

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Current Laravel approval listing refinement

Approval Queue is actionable-only with no embedded history section. Request History is a separate `/approvals/history` listing with one parent request row per reviewer, latest personal decision, current request status, search, decision-date filters, and pagination. System Administrator uses `/approvals` for read-only Request Monitoring. Facility classification applies only to Facility requests; VPAA's Academic Facility scope needs no redundant type/classification controls. Linked equipment owners may review Facility parents. Historical Make specifications below remain source evidence, not current Laravel sidebar or route definitions.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## SCR-001 — Landing Page

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `PublicPages`. Parent `public`; kind `page`. Current roles: Public; frontend gates are not server security. Navigation: Public pages → Landing Page. Current URL: / (React state only; no URL router). Provisional Laravel route `/`, Blade `resources/views/landing-page.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
White Logo header with Login/Student Registration; 75dvh Campus hero with #163e2d/80 overlay; headline A space for every possibility.; three feature Cards.

Shared components CMP-015; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
PublicPages email/show/message/success local state. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Login, registration, Get started; Explore Student demo calls onEnter.

Conditions: Only when publicPage=Landing Page.

Interaction IDs INT-135, INT-136, INT-137, INT-138, INT-139, INT-140, INT-141, INT-142, INT-143, INT-144, INT-145, INT-146, INT-147, INT-148, INT-149. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-002 — Login

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `PublicPages`. Parent `authentication`; kind `page`. Current roles: Public; frontend gates are not server security. Navigation: Public pages → Login. Current URL: / (React state only; no URL router). Provisional Laravel route `/login`, Blade `resources/views/login.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Two-column Campus/logo aside (42%) and Welcome back form (58%); institutional email, demo password, show/hide; recovery/register buttons.

Shared components CMP-015; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
PublicPages email/show/message/success local state. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
submit email suffix validation then onEnter, always Student demo; password only HTML length 8.

Conditions: No credential lookup, no active/verified check; md aside hidden below 800px.

Interaction IDs INT-135, INT-136, INT-137, INT-138, INT-139, INT-140, INT-141, INT-142, INT-143, INT-144, INT-145, INT-146, INT-147, INT-148, INT-149. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-003 — Student Registration

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `PublicPages`. Parent `authentication`; kind `page`. Current roles: Public; frontend gates are not server security. Navigation: Public pages → Student Registration. Current URL: / (React state only; no URL router). Provisional Laravel route `/register`, Blade `resources/views/student-registration.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Same auth layout; first/last name, eight-department select, institutional email, demo password+confirmation.

Shared components CMP-015; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
PublicPages email/show/message/success local state. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
submit confirms passwords then opens Email Verification; does NOT add state.users.

Conditions: Students-only copy; no duplicate-email check and department has no name/submission binding.

Interaction IDs INT-135, INT-136, INT-137, INT-138, INT-139, INT-140, INT-141, INT-142, INT-143, INT-144, INT-145, INT-146, INT-147, INT-148, INT-149. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-004 — Email Verification

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `PublicPages`. Parent `authentication`; kind `page`. Current roles: Public; frontend gates are not server security. Navigation: Public pages → Email Verification. Current URL: / (React state only; no URL router). Provisional Laravel route `/email/verify`, Blade `resources/views/email-verification.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Same auth layout; explanation, Simulate verified email, Resend verification, confirmation.

Shared components CMP-015; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
PublicPages email/show/message/success local state. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
setSuccess(true); resend message only; Continue to Login.

Conditions: No token, request, persisted verification or sent email.

Interaction IDs INT-135, INT-136, INT-137, INT-138, INT-139, INT-140, INT-141, INT-142, INT-143, INT-144, INT-145, INT-146, INT-147, INT-148, INT-149. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-005 — Forgot Password

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `PublicPages`. Parent `authentication`; kind `page`. Current roles: Public; frontend gates are not server security. Navigation: Public pages → Forgot Password. Current URL: / (React state only; no URL router). Provisional Laravel route `/forgot-password`, Blade `resources/views/forgot-password.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Same auth layout; School email and recovery submit; conditional success notice.

Shared components CMP-015; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
PublicPages email/show/message/success local state. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
success flag; Preview Reset Password and Return to Login.

Conditions: Valid @dwcc.edu.ph only; no existence check or email delivery.

Interaction IDs INT-135, INT-136, INT-137, INT-138, INT-139, INT-140, INT-141, INT-142, INT-143, INT-144, INT-145, INT-146, INT-147, INT-148, INT-149. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-006 — Reset Password

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `PublicPages`. Parent `authentication`; kind `page`. Current roles: Public; frontend gates are not server security. Navigation: Public pages → Reset Password. Current URL: / (React state only; no URL router). Provisional Laravel route `/reset-password/{token}`, Blade `resources/views/reset-password.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Same auth layout; School email, new demo password, confirm, show/hide.

Shared components CMP-015; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
PublicPages email/show/message/success local state. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Password match → success notice → Return to Login.

Conditions: No recovery token, account lookup or persisted password change.

Interaction IDs INT-135, INT-136, INT-137, INT-138, INT-139, INT-140, INT-141, INT-142, INT-143, INT-144, INT-145, INT-146, INT-147, INT-148, INT-149. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-007 — Student Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: Student; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/student-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-008 — Adviser Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: Adviser; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/adviser-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-009 — Dean Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: Dean; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/dean-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Four additional LOI/department/upcoming metrics.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-010 — VPAA Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: VPAA; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/vpaa-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Four additional LOI/department/upcoming metrics.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-011 — VPA Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: VPA; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/vpa-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-012 — COMLAB Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: COMLAB; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/comlab-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-013 — ISSO Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: ISSO; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/isso-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-014 — Properties Personnel Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: Properties Personnel; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/properties-personnel-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-015 — GS Supervisor Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: GS Supervisor; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/gs-supervisor-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-016 — ISSO Lights and Sounds Personnel Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/isso-lights-and-sounds-personnel-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Upcoming activity card #fcfdf9 with 3px sage left border; View Request/date tile; progress. Four count cards; recent requests/notifications; upcoming activities table; expandable calendar. Four additional technical-service metrics.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-017 — System Administrator Dashboard

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass.dashboard`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Preview role → Dashboard. Current URL: / (React state only; no URL router). Provisional Laravel route `/dashboard`, Blade `resources/views/system-administrator-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Admin has eight user/request/audit count cards and recent log table; no upcoming activity section.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,notifications,pending,state.users/resources/logs; stock(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Open request, View all history/notifications, expand preview, Open calendar.

Conditions: Data derived from canSee; upcoming requires end >= UTC ISO now and Approved/Pending Approval/Submitted; admin distinct branch.

Interaction IDs INT-086, INT-087, INT-088, INT-089, INT-090, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-018 — COMLAB Facility Request

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm`. Parent `workspace`; kind `page`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: FACI Request or Equipment Request → Request Technical Service. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/facilities/create`, Blade `resources/views/comlab-facility-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; planned ApprovalProgress Card; COMLAB Request for Use of School Facilities; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel.

Shared components CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
RecordRequest, state.resources, stock, conflict; defaults +5 days 09:00–12:00, Academic,Draft. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
update request fields; uploads; facility selection; quantity selection; review; draft; cancel.

Conditions: Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate.

Interaction IDs INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-011 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-019 — AVR Facility Request

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm`. Parent `workspace`; kind `page`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: FACI Request or Equipment Request → Request Technical Service. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/facilities/create`, Blade `resources/views/avr-facility-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; planned ApprovalProgress Card; Adapted AVR Requisition Form; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel.

Shared components CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
RecordRequest, state.resources, stock, conflict; defaults +5 days 09:00–12:00, Academic,Draft. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
update request fields; uploads; facility selection; quantity selection; review; draft; cancel.

Conditions: Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate.

Interaction IDs INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-011 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-020 — Gymnasium Facility Request

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm`. Parent `workspace`; kind `page`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: FACI Request or Equipment Request → Request Technical Service. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/facilities/create`, Blade `resources/views/gymnasium-facility-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; planned ApprovalProgress Card; Gymnasium Requisition Form; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel.

Shared components CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
RecordRequest, state.resources, stock, conflict; defaults +5 days 09:00–12:00, Academic,Draft. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
update request fields; uploads; facility selection; quantity selection; review; draft; cancel.

Conditions: Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate.

Interaction IDs INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-011 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-021 — Standalone Equipment Request

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm`. Parent `workspace`; kind `page`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: FACI Request or Equipment Request → Request Technical Service. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/equipment/create`, Blade `resources/views/standalone-equipment-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; planned ApprovalProgress Card; EquipmentPicker plus optional activity location; borrowing/expected-return labels; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel.

Shared components CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
RecordRequest, state.resources, stock, conflict; defaults +5 days 09:00–12:00, Academic,Draft. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
update request fields; uploads; facility selection; quantity selection; review; draft; cancel.

Conditions: Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate.

Interaction IDs INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-011 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-022 — Technical Service Request

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm`. Parent `workspace`; kind `page`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: FACI Request or Equipment Request → Request Technical Service. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/services/create`, Blade `resources/views/technical-service-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; planned ApprovalProgress Card; Active technical-service select; no physical stock picker; requester/department readonly; title, organization, datetime start/end, purpose; buttons Review and Submit/Save Draft/Cancel.

Shared components CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
RecordRequest, state.resources, stock, conflict; defaults +5 days 09:00–12:00, Academic,Draft. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
update request fields; uploads; facility selection; quantity selection; review; draft; cancel.

Conditions: Facility only: classification, LOI required/floor plan optional, availability and Need equipment. Equipment at least one item. Service conflicts separate.

Interaction IDs INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-011 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-023 — Request Review

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm`. Parent `workspace`; kind `conditional`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: Request form → Review and Submit. Current URL: / (React state only; no URL router). Provisional Laravel route `/request-review`, Blade `resources/views/request-review.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; requestRows definition list; requested items or linked equipment summary; Submit with Electronic Signature and Back to edit.

Shared components CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Current unsaved request and item names. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Back sets review false; submit opens SignDialog.

Conditions: Only review=true after validate() returns empty; sign step itself does not re-run validate.

Interaction IDs INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-005 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-024 — Linked Equipment Request Form

### Identity, access and navigation
Source `src/space-pass-forms.tsx`, component `RequestForm / EquipmentPicker`. Parent `Modal`; kind `modal`. Current roles: Student, Adviser; frontend gates are not server security. Navigation: Facility form → Need equipment?. Current URL: / (React state only; no URL router). Provisional Laravel route `/linked-equipment-request-form`, Blade `resources/views/linked-equipment-request-form.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Linked notice, EquipmentPicker, Save Linked Equipment Form.

Shared components CMP-017, CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Parent activity dates/purpose/LOI; items stored in parent draft. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Editing quantities mutates parent request immediately; Save/close only closes modal.

Conditions: Facility only; closing does not discard item edits; no independent local transaction.

Interaction IDs INT-154, INT-155, INT-156, INT-157, INT-158, INT-159, INT-160, INT-161, INT-162, INT-163, INT-164, INT-165, INT-166, INT-167, INT-168, INT-169, INT-170, INT-171, INT-172, INT-173, INT-174, INT-175, INT-176, INT-177, INT-178, INT-179. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-014 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-025 — My Requests

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestTable`. Parent `workspace`; kind `page`. Current roles: Student; frontend gates are not server security. Navigation: Sidebar → My Requests. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests`, Blade `resources/views/my-requests.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request records Card; Own records; Facility/Equipment tabs. Search/status/activity date and queue filters; six-column paginated table.

Shared components CMP-022; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Scoped RecordRequest[] plus Resource lookups; currentStage(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Search/filter/tab changes; View/Track or Review; eligible Edit; pagination.

Conditions: queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation.

Interaction IDs INT-214, INT-215, INT-216, INT-217, INT-218, INT-219, INT-220, INT-221, INT-222. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-026 — Request History

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestTable`. Parent `workspace`; kind `page`. Current roles: Adviser, Dean, VPAA, VPA; frontend gates are not server security. Navigation: Sidebar → Request History. Current URL: / (React state only; no URL router). Provisional Laravel route `/request-history`, Blade `resources/views/request-history.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request records Card; Own, recorded approval-role or rejectingRole records. Search/status/activity date and queue filters; six-column paginated table.

Shared components CMP-022; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Scoped RecordRequest[] plus Resource lookups; currentStage(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Search/filter/tab changes; View/Track or Review; eligible Edit; pagination.

Conditions: queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation.

Interaction IDs INT-214, INT-215, INT-216, INT-217, INT-218, INT-219, INT-220, INT-221, INT-222. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-027 — Approval Queue

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestTable`. Parent `workspace`; kind `page`. Current roles: Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Approval Queue. Current URL: / (React state only; no URL router). Provisional Laravel route `/approval-queue`, Blade `resources/views/approval-queue.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request records Card; Only canApprove current requests; queue department/classification/facility filters. Search/status/activity date and queue filters; six-column paginated table.

Shared components CMP-022; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Scoped RecordRequest[] plus Resource lookups; currentStage(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Search/filter/tab changes; View/Track or Review; eligible Edit; pagination.

Conditions: queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation.

Interaction IDs INT-214, INT-215, INT-216, INT-217, INT-218, INT-219, INT-220, INT-221, INT-222. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-028 — FACI Requests

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestTable`. Parent `workspace`; kind `page`. Current roles: Dean, VPAA, VPA, COMLAB, ISSO; frontend gates are not server security. Navigation: Sidebar → FACI Requests. Current URL: / (React state only; no URL router). Provisional Laravel route `/faci-requests`, Blade `resources/views/faci-requests.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request records Card; Facility-only records; no type tabs. Search/status/activity date and queue filters; six-column paginated table.

Shared components CMP-022; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Scoped RecordRequest[] plus Resource lookups; currentStage(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Search/filter/tab changes; View/Track or Review; eligible Edit; pagination.

Conditions: queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation.

Interaction IDs INT-214, INT-215, INT-216, INT-217, INT-218, INT-219, INT-220, INT-221, INT-222. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-029 — Equipment Requests

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestTable`. Parent `workspace`; kind `page`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Equipment Requests. Current URL: / (React state only; no URL router). Provisional Laravel route `/equipment-requests`, Blade `resources/views/equipment-requests.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request records Card; Equipment and Service types, assigned ownership scope. Search/status/activity date and queue filters; six-column paginated table.

Shared components CMP-022; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Scoped RecordRequest[] plus Resource lookups; currentStage(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Search/filter/tab changes; View/Track or Review; eligible Edit; pagination.

Conditions: queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation.

Interaction IDs INT-214, INT-215, INT-216, INT-217, INT-218, INT-219, INT-220, INT-221, INT-222. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-030 — LOI Review

**Current owner decision:** This is a historical Make screen specification, not a separate Laravel page or current sidebar item. Dean and VPAA review Facility requests and their required LOIs through the existing Approval Queue and request/approval details. The legacy `/approvals?type=Facility&focus=loi` URL still reaches the Facility-filtered Approval Queue; no LOI-specific filter or workflow is added. See `REQUIREMENTS_DECISION_LOG.md`.

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestTable`. Parent `workspace`; kind `page`. Current roles: Dean, VPAA; frontend gates are not server security. Navigation: Sidebar → LOI Review. Current URL: / (React state only; no URL router). Provisional Laravel route `/loi-review`, Blade `resources/views/loi-review.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request records Card; Facility with LOI: Academic VPAA, Non-Academic same-department Dean. Search/status/activity date and queue filters; six-column paginated table.

Shared components CMP-022; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Scoped RecordRequest[] plus Resource lookups; currentStage(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Search/filter/tab changes; View/Track or Review; eligible Edit; pagination.

Conditions: queue uses canApprove; facilityOnly/equipmentOnly control tab/row filtering; locked own records show editing-lock explanation.

Interaction IDs INT-214, INT-215, INT-216, INT-217, INT-218, INT-219, INT-220, INT-221, INT-222. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-031 — Facility Request Detail

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestDetail`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Any record list → View / Track. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/{request}`, Blade `resources/views/facility-request-detail.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Back/status; current personnel progress; requestRows; Facility form title, LOI iframe or generated sample, optional floor plan; linked Equipment Card when linkedId. Resource availability; Tracker; optional appeal history/reason; Available actions Card.

Shared components CMP-023; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
request,parent,linked,tracked,state.resources,approvals,appeals; onAction dispatch. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Print authorized preview; edit/cancel/appeal; reviewer approve/reject/revision/classify; appeal resolution; revoke; complete service.

Conditions: canSee in shell; canDownload Approved/Completed for Student/Adviser, other roles any visible; canApprove tracked parent; each action independent predicate in source.

Interaction IDs INT-223, INT-224, INT-225, INT-226, INT-227, INT-228, INT-229, INT-230, INT-231, INT-232, INT-233, INT-234, INT-235. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-015 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-032 — Equipment Request Detail

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestDetail`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Any record list → View / Track. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/{request}`, Blade `resources/views/equipment-request-detail.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Back/status; current personnel progress; requestRows; Standalone/Linked Equipment title; linked parent reference; items availability; parent tracker if child. Resource availability; Tracker; optional appeal history/reason; Available actions Card.

Shared components CMP-023; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
request,parent,linked,tracked,state.resources,approvals,appeals; onAction dispatch. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Print authorized preview; edit/cancel/appeal; reviewer approve/reject/revision/classify; appeal resolution; revoke; complete service.

Conditions: canSee in shell; canDownload Approved/Completed for Student/Adviser, other roles any visible; canApprove tracked parent; each action independent predicate in source.

Interaction IDs INT-223, INT-224, INT-225, INT-226, INT-227, INT-228, INT-229, INT-230, INT-231, INT-232, INT-233, INT-234, INT-235. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-015 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-033 — Service Request Detail

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `RequestDetail`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Any record list → View / Track. Current URL: / (React state only; no URL router). Provisional Laravel route `/requests/{request}`, Blade `resources/views/service-request-detail.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Back/status; current personnel progress; requestRows; Technical Service title; no stock equipment rows; service availability empty copy. Resource availability; Tracker; optional appeal history/reason; Available actions Card.

Shared components CMP-023; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
request,parent,linked,tracked,state.resources,approvals,appeals; onAction dispatch. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Print authorized preview; edit/cancel/appeal; reviewer approve/reject/revision/classify; appeal resolution; revoke; complete service.

Conditions: canSee in shell; canDownload Approved/Completed for Student/Adviser, other roles any visible; canApprove tracked parent; each action independent predicate in source.

Interaction IDs INT-223, INT-224, INT-225, INT-226, INT-227, INT-228, INT-229, INT-230, INT-231, INT-232, INT-233, INT-234, INT-235. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-015 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-034 — Facility Calendar

### Identity, access and navigation
Source `src/SpacePass.tsx; src/App.tsx`, component `SpacePass.calendar / CalendarView`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, System Administrator; frontend gates are not server security. Navigation: Sidebar → Calendar or Schedule. Current URL: / (React state only; no URL router). Provisional Laravel route `/calendar`, Blade `resources/views/facility-calendar.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Calendar Card/status filter/legend/unavailable resource list; All facilities; unrelated activity details redacted. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel.

Shared components CMP-008, CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Redacted calendarRows from state.requests, allowedResources; 42-cell months, Monday-start weeks. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request.

Conditions: Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell.

Interaction IDs INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018, INT-082, INT-083, INT-084, INT-085, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-035 — Manager Facility Schedule

### Identity, access and navigation
Source `src/SpacePass.tsx; src/App.tsx`, component `SpacePass.calendar / CalendarView`. Parent `workspace`; kind `page`. Current roles: COMLAB, ISSO; frontend gates are not server security. Navigation: Sidebar → Calendar or Schedule. Current URL: / (React state only; no URL router). Provisional Laravel route `/schedule`, Blade `resources/views/manager-facility-schedule.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Calendar Card/status filter/legend/unavailable resource list; Owned facilities; priority/unavailable action. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel.

Shared components CMP-008, CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Redacted calendarRows from state.requests, allowedResources; 42-cell months, Monday-start weeks. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request.

Conditions: Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell.

Interaction IDs INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018, INT-082, INT-083, INT-084, INT-085, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-036 — Manager Equipment Schedule

### Identity, access and navigation
Source `src/SpacePass.tsx; src/App.tsx`, component `SpacePass.calendar / CalendarView`. Parent `workspace`; kind `page`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Calendar or Schedule. Current URL: / (React state only; no URL router). Provisional Laravel route `/schedule`, Blade `resources/views/manager-equipment-schedule.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Calendar Card/status filter/legend/unavailable resource list; Owned equipment assignments; no stock consumed by service. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel.

Shared components CMP-008, CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Redacted calendarRows from state.requests, allowedResources; 42-cell months, Monday-start weeks. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request.

Conditions: Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell.

Interaction IDs INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018, INT-082, INT-083, INT-084, INT-085, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-037 — Technical Service Schedule

### Identity, access and navigation
Source `src/SpacePass.tsx; src/App.tsx`, component `SpacePass.calendar / CalendarView`. Parent `workspace`; kind `page`. Current roles: ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Calendar or Schedule. Current URL: / (React state only; no URL router). Provisional Laravel route `/schedule`, Blade `resources/views/technical-service-schedule.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Calendar Card/status filter/legend/unavailable resource list; Owned technical-service schedule. Mini-calendar, resource checkboxes, plan card; Monthly/Weekly/Daily tabs, Today/arrows, main grid, selected event panel.

Shared components CMP-008, CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Redacted calendarRows from state.requests, allowedResources; 42-cell months, Monday-start weeks. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Status/mode/resource filters; date navigation; choose event; close event; create if requesters; Go to first request.

Conditions: Managers use Schedule; COMLAB/ISSO modes Facility/Equipment; LS Equipment/Service; other managers Equipment. allowMonthly=true in mounted shell.

Interaction IDs INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018, INT-082, INT-083, INT-084, INT-085, INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-038 — Monthly Calendar View

### Identity, access and navigation
Source `src/App.tsx`, component `CalendarView / ScheduleTimeline`. Parent `workspace`; kind `conditional`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Calendar/Schedule → Monthly. Current URL: / (React state only; no URL router). Provisional Laravel route `/calendar?view=monthly`, Blade `resources/views/monthly-calendar-view.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
42 cells, Monday first, 770px minimum canvas, two event snippets/day and +more; day opens Daily.

Shared components CMP-007, CMP-008; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
CalendarView local view/anchor/enabledVenues/activeRequest/todayNavigation. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles.

Conditions: Monthly tab gated allowMonthly; event detail only activeRequest.

Interaction IDs INT-004, INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-039 — Weekly Calendar View

### Identity, access and navigation
Source `src/App.tsx`, component `CalendarView / ScheduleTimeline`. Parent `workspace`; kind `conditional`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Calendar/Schedule → Weekly. Current URL: / (React state only; no URL router). Provisional Laravel route `/calendar?view=weekly`, Blade `resources/views/weekly-calendar-view.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Default; 7 columns, minimum 1050px plus 64px hour labels, 84px/hour; overlap lanes.

Shared components CMP-007, CMP-008; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
CalendarView local view/anchor/enabledVenues/activeRequest/todayNavigation. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles.

Conditions: Monthly tab gated allowMonthly; event detail only activeRequest.

Interaction IDs INT-004, INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-040 — Daily Calendar View

### Identity, access and navigation
Source `src/App.tsx`, component `CalendarView / ScheduleTimeline`. Parent `workspace`; kind `conditional`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Calendar/Schedule → Daily. Current URL: / (React state only; no URL router). Provisional Laravel route `/calendar?view=daily`, Blade `resources/views/daily-calendar-view.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
1 column minimum420px, hourly timeline; Today scrolls toward local time.

Shared components CMP-007, CMP-008; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
CalendarView local view/anchor/enabledVenues/activeRequest/todayNavigation. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles.

Conditions: Monthly tab gated allowMonthly; event detail only activeRequest.

Interaction IDs INT-004, INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-041 — Calendar Event Detail

### Identity, access and navigation
Source `src/App.tsx`, component `CalendarView / ScheduleTimeline`. Parent `workspace`; kind `conditional`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Calendar/Schedule → Calendar. Current URL: / (React state only; no URL router). Provisional Laravel route `/calendar?view=calendar`, Blade `resources/views/calendar-event-detail.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Inline selected-request section below grid: title/venue/status/date+time/purpose and × close.

Shared components CMP-007, CMP-008; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
CalendarView local view/anchor/enabledVenues/activeRequest/todayNavigation. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
move(),goToToday(),setView,setAnchor,setActiveRequest; resource checkbox toggles.

Conditions: Monthly tab gated allowMonthly; event detail only activeRequest.

Interaction IDs INT-004, INT-005, INT-006, INT-007, INT-008, INT-009, INT-010, INT-011, INT-012, INT-013, INT-014, INT-015, INT-016, INT-017, INT-018. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-031 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-042 — Priority or Unavailable Period

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `Modal`; kind `modal`. Current roles: COMLAB, ISSO; frontend gates are not server security. Navigation: Schedule → Priority / Unavailable Period. Current URL: / (React state only; no URL router). Provisional Laravel route `/priority-or-unavailable-period`, Blade `resources/views/priority-or-unavailable-period.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; type, institutional activity, assigned facility, start/end, reason/reference; Record Schedule Period.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
FormData → SCHEDULE-DEMO timestamp ID, purpose as authority text. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Submit creates Approved Facility scheduleKind record, no actual approvals; closes on success.

Conditions: end>start and conflict must be false; does not override; select only owned active available facilities, but handler does not independently revalidate selection.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-024 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-043 — Facility Management

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `workspace`; kind `page`. Current roles: COMLAB, ISSO; frontend gates are not server security. Navigation: Sidebar → Facility Management. Current URL: / (React state only; no URL router). Provisional Laravel route `/facility-management`, Blade `resources/views/facility-management.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Card/action; resource search; Facility/capacity/owner/status/actions table.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.resources and stock(state.requests); kind=Facility. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation.

Conditions: readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-044 — Equipment Management

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `workspace`; kind `page`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Equipment Management. Current URL: / (React state only; no URL router). Provisional Laravel route `/equipment-management`, Blade `resources/views/equipment-management.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Card/action; resource search; Resource/owner,type,total,available,reserved,borrowed,unavailable,status,actions table.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.resources and stock(state.requests); kind=Equipment. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation.

Conditions: readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-045 — Technical Services

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `workspace`; kind `page`. Current roles: ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Technical Services. Current URL: / (React state only; no URL router). Provisional Laravel route `/technical-services`, Blade `resources/views/technical-services.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Card/action; resource search; Resource/owner,type,total,available,reserved,borrowed,unavailable,status,actions table.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.resources and stock(state.requests); kind=Service. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation.

Conditions: readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-046 — Resource Overview

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → Resource Overview. Current URL: / (React state only; no URL router). Provisional Laravel route `/resources`, Blade `resources/views/resource-overview.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Card/action; resource search; Resource/owner,type,total,available,reserved,borrowed,unavailable,status,actions table.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.resources and stock(state.requests); kind=All. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
View; owned Add/Edit/Activate/Deactivate; Facility availability toggle; Equipment removal confirmation.

Conditions: readonly Overview hides mutations; resource.owner===user.role otherwise; Service uses Not stock labels.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-047 — Add or Edit Facility

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `Modal`; kind `modal`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Resource management → row action. Current URL: / (React state only; no URL router). Provisional Laravel route `/add-or-edit-facility`, Blade `resources/views/add-or-edit-facility.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Name, readonly owner, numeric capacity min1, description.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Resource and related requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Save/view close/remove confirm.

Conditions: editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-048 — Add or Edit Equipment

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `Modal`; kind `modal`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Resource management → row action. Current URL: / (React state only; no URL router). Provisional Laravel route `/add-or-edit-equipment`, Blade `resources/views/add-or-edit-equipment.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Name, readonly owner, total min0, unavailable min0/max total, description; stock consistency check.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Resource and related requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Save/view close/remove confirm.

Conditions: editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-049 — Add or Edit Service

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `Modal`; kind `modal`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Resource management → row action. Current URL: / (React state only; no URL router). Provisional Laravel route `/add-or-edit-service`, Blade `resources/views/add-or-edit-service.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Name, readonly owner, assigned personnel stored in category, description.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Resource and related requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Save/view close/remove confirm.

Conditions: editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-050 — Resource Detail

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `Modal`; kind `modal`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Resource management → row action. Current URL: / (React state only; no URL router). Provisional Laravel route `/resource-detail`, Blade `resources/views/resource-detail.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Owner/type/description/availability definition list; scheduled assignments table.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Resource and related requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Save/view close/remove confirm.

Conditions: editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-051 — Remove Equipment Confirmation

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ResourceManagement`. Parent `Modal`; kind `modal`. Current roles: COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Resource management → row action. Current URL: / (React state only; no URL router). Provisional Laravel route `/remove-equipment-confirmation`, Blade `resources/views/remove-equipment-confirmation.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
ReasonDialog requires explanation; removes only resource with no historical items or borrowed/reserved counts. Reason is not passed through onRemove.

Shared components CMP-019; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Resource and related requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Save/view close/remove confirm.

Conditions: editing/view/remove state; only owned editable; historic resource removal rejected with deactivate message.

Interaction IDs INT-180, INT-181, INT-182, INT-183, INT-184, INT-185, INT-186, INT-187, INT-188, INT-189, INT-190, INT-191, INT-192, INT-193, INT-194, INT-195, INT-196, INT-197. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-023 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-052 — Release Equipment

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ReleaseReturn`. Parent `workspace`; kind `tab`. The source snapshot lists COMLAB, ISSO, Properties Personnel, GS Supervisor, and ISSO Lights and Sounds Personnel; frontend gates are not server security. This source screen and its provisional route are historical evidence only. The later owner-approved Batch 3 return-only clarification supersedes the release action: do not implement an active release page or endpoint unless a newer owner decision approves it.

### Top-to-bottom/left-to-right structure
Four quantity summary cards; tabs; table request/requester,equipment,approved,released,returned,lost,remaining,expected return,action.

Shared components CMP-020; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
entries/visible/counts from request.items; counts[0] includes all entries, not Approved-only despite label. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Release or Return/Inspect opens quantity/condition/remarks dialog.

Conditions: Canonical parent-only items owned by role; Release Approved and released<quantity; others outstanding; Overdue end<localNow.

Interaction IDs INT-198, INT-199, INT-200, INT-201. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-021 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-053 — Return & Inspection

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ReleaseReturn`. Parent `workspace`; kind `tab`. The listed roles, navigation, and tab are historical Make source evidence, not the current production route contract. The later owner-approved Batch 3 return-only clarification supersedes release controls and allocation prerequisites. Current return/inspection behavior is defined by the approved clarification and existing application routes; do not reintroduce a release action.

### Top-to-bottom/left-to-right structure
Four quantity summary cards; tabs; table request/requester,equipment,approved,released,returned,lost,remaining,expected return,action.

Shared components CMP-020; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
entries/visible/counts from request.items; counts[0] includes all entries, not Approved-only despite label. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
The historical source tab combined release and return/inspection actions. Preserve only behavior supported by the current return-only requirements and application routes.

Current production behavior must not require a release movement or custody timestamp to inspect approved outstanding quantities. See the owner-approved Batch 3 return-only clarification for the current accountability conditions.

Interaction IDs INT-198, INT-199, INT-200, INT-201. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-021 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-054 — Overdue Records

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ReleaseReturn`. Parent `workspace`; kind `tab`. The listed roles, navigation, and tab are historical Make source evidence, not the current production route contract. The later owner-approved Batch 3 return-only clarification supersedes release controls. Current overdue behavior is defined by approved outstanding quantities and the existing application implementation.

### Top-to-bottom/left-to-right structure
Four quantity summary cards; tabs; table request/requester,equipment,approved,released,returned,lost,remaining,expected return,action.

Shared components CMP-020; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
entries/visible/counts from request.items; counts[0] includes all entries, not Approved-only despite label. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
The historical source tab combined release and return/inspection actions. Preserve only behavior supported by the current return-only requirements and application routes.

Current production behavior must not require a release movement or custody timestamp to identify overdue approved quantities. See the owner-approved Batch 3 return-only clarification for the current accountability conditions.

Interaction IDs INT-198, INT-199, INT-200, INT-201. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-021 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-055 — Release or Return Inspection Dialog

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `ReleaseReturn`. Parent `Modal`; kind `modal`. This combined release/return dialog and its listed roles are historical Make source evidence. The owner-approved Batch 3 return-only clarification supersedes the release branch; current inspection behavior is defined by that clarification and existing application routes.

### Top-to-bottom/left-to-right structure
Personnel/time notice; Quantity min1; Good condition or Good/Damaged/Lost on return; required remarks; Confirm.

Shared components CMP-020; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
selection,FormData,latest state requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
The source dialog combines release and return updates. Its release branch is superseded; preserve current return/inspection validation, incident, and unavailable-stock behavior without adding a release action.

Current standalone completion is based on all approved quantities being accounted through return, loss, or authorized never-collected reconciliation; it does not require full digital release.

Interaction IDs INT-198, INT-199, INT-200, INT-201. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-022 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-056 — Equipment Incidents

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `page`. Current roles: Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Equipment Incidents. Current URL: / (React state only; no URL router). Provisional Laravel route `/equipment-incidents`, Blade `resources/views/equipment-incidents.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Accountability Card; request,requester,equipment,incident,quantity,date,details/personnel table; no financial fields.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.incidents owned resources plus overdue item rows. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Read/paginate only.

Conditions: Navigation excludes COMLAB/ISSO; overdue calculation here does not subtract lost unlike ReleaseReturn.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-022 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-057 — User Management

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `AdminPage`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → User Management. Current URL: / (React state only; no URL router). Provisional Laravel route `/admin/users`, Blade `resources/views/user-management.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Create Personnel Account action; search; User ID/name,email,role,department/status/created/actions table.

Shared components CMP-021; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.users; matching name/email/role; default Adviser and first department. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Create/edit role assignment; Activate/Deactivate; Reset Password message only.

Conditions: Student not creatable from personnel modal unless editing preexisting Student.

Interaction IDs INT-202, INT-203, INT-204, INT-205, INT-206, INT-207, INT-208, INT-209, INT-210, INT-211, INT-212, INT-213. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-027 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-058 — Personnel Account Details

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `AdminPage`. Parent `Modal`; kind `modal`. Current roles: System Administrator; frontend gates are not server security. Navigation: User Management → Create or Edit. Current URL: / (React state only; no URL router). Provisional Laravel route `/admin/users/{user}/edit`, Blade `resources/views/personnel-account-details.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Required full name, institutional email pattern, one role select, department/office select; no password; errors/notice; save.

Shared components CMP-021; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
editing User; departments+office-role options. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Exact email duplicate and active Adviser/Dean uniqueness checks; replace-or-append user on save.

Conditions: No designation flag; role changes do not automatically adjust department; duplicates checked only form path.

Interaction IDs INT-202, INT-203, INT-204, INT-205, INT-206, INT-207, INT-208, INT-209, INT-210, INT-211, INT-212, INT-213. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-027 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-059 — Role Management

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `AdminPage`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → Role Management. Current URL: / (React state only; no URL router). Provisional Laravel route `/admin/role-management`, Blade `resources/views/role-management.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Official roles & permissions table: Role, Permission summary;11 rows.

Shared components CMP-021; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
roles/roleDescription. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Paginate directories/logs; System Settings saves named fields locally.

Conditions: Admin shell gate; Role and Department not CRUD screens.

Interaction IDs INT-202, INT-203, INT-204, INT-205, INT-206, INT-207, INT-208, INT-209, INT-210, INT-211, INT-212, INT-213. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-025 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-060 — Department Management

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `AdminPage`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → Department Management. Current URL: / (React state only; no URL router). Provisional Laravel route `/admin/department-management`, Blade `resources/views/department-management.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Department directory; Department | Account | Designated Adviser | Designated Dean;8 rows; footnote about User Management assignments.

Shared components CMP-021; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
departments; count users where department exact; first Adviser/Dean or numbered demo placeholder. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Paginate directories/logs; System Settings saves named fields locally.

Conditions: Admin shell gate; Role and Department not CRUD screens.

Interaction IDs INT-202, INT-203, INT-204, INT-205, INT-206, INT-207, INT-208, INT-209, INT-210, INT-211, INT-212, INT-213. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-028 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-061 — Audit Logs

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `AdminPage`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → Audit Logs. Current URL: / (React state only; no URL router). Provisional Laravel route `/admin/audit-logs`, Blade `resources/views/audit-logs.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
User | Role | Action | Affected Record | Date & Time | Details; latest logs prepended.

Shared components CMP-021; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.logs; mutate(). Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Paginate directories/logs; System Settings saves named fields locally.

Conditions: Admin shell gate; Role and Department not CRUD screens.

Interaction IDs INT-202, INT-203, INT-204, INT-205, INT-206, INT-207, INT-208, INT-209, INT-210, INT-211, INT-212, INT-213. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-062 — System Settings

### Identity, access and navigation
Source `src/space-pass-management.tsx`, component `AdminPage`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → System Settings. Current URL: / (React state only; no URL router). Provisional Laravel route `/admin/system-settings`, Blade `resources/views/system-settings.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Institutional name/domain; in-system preference; Firebase preference; disconnected Google/Firebase fields; readonly account security/private credential copy; save preview.

Shared components CMP-021; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.settings; FormData named fields only institution,inSystem,push. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Paginate directories/logs; System Settings saves named fields locally.

Conditions: Admin shell gate; Role and Department not CRUD screens.

Interaction IDs INT-202, INT-203, INT-204, INT-205, INT-206, INT-207, INT-208, INT-209, INT-210, INT-211, INT-212, INT-213. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-029 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-063 — Student Reports

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `Reports`. Parent `workspace`; kind `page`. Current roles: Student; frontend gates are not server security. Navigation: Sidebar → Reports/System Reports. Current URL: / (React state only; no URL router). Provisional Laravel route `/reports`, Blade `resources/views/student-reports.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Report-type tabs; search/status/department/date range/start-time range/resource filters; CSV/PDF/chart toggle/clear; four counts; status SVG+monthly bars; detail table; optional owner accountability/utilization or approval summary.

Shared components CMP-024; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records scoped by canSee; relevant/filtered/distribution/months; columns[9]. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Filters derive same filtered rows for all counts/exports; chart toggle; clear; print popup failure notice.

Conditions: Technical Service Reports only LS; manager extra summary; nonStudent utilization/approval history; no sorting.

Interaction IDs INT-236, INT-237, INT-238, INT-239, INT-240, INT-241, INT-242, INT-243, INT-244, INT-245, INT-246, INT-247, INT-248. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-030 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-064 — Personnel Reports

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `Reports`. Parent `workspace`; kind `page`. Current roles: Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Reports/System Reports. Current URL: / (React state only; no URL router). Provisional Laravel route `/reports`, Blade `resources/views/personnel-reports.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Report-type tabs; search/status/department/date range/start-time range/resource filters; CSV/PDF/chart toggle/clear; four counts; status SVG+monthly bars; detail table; optional owner accountability/utilization or approval summary.

Shared components CMP-024; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records scoped by canSee; relevant/filtered/distribution/months; columns[9]. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Filters derive same filtered rows for all counts/exports; chart toggle; clear; print popup failure notice.

Conditions: Technical Service Reports only LS; manager extra summary; nonStudent utilization/approval history; no sorting.

Interaction IDs INT-236, INT-237, INT-238, INT-239, INT-240, INT-241, INT-242, INT-243, INT-244, INT-245, INT-246, INT-247, INT-248. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-030 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-065 — System Reports

### Identity, access and navigation
Source `src/space-pass-records.tsx`, component `Reports`. Parent `workspace`; kind `page`. Current roles: System Administrator; frontend gates are not server security. Navigation: Sidebar → Reports/System Reports. Current URL: / (React state only; no URL router). Provisional Laravel route `/reports`, Blade `resources/views/system-reports.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Report-type tabs; search/status/department/date range/start-time range/resource filters; CSV/PDF/chart toggle/clear; four counts; status SVG+monthly bars; detail table; optional owner accountability/utilization or approval summary.

Shared components CMP-024; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records scoped by canSee; relevant/filtered/distribution/months; columns[9]. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Filters derive same filtered rows for all counts/exports; chart toggle; clear; print popup failure notice.

Conditions: Technical Service Reports only LS; manager extra summary; nonStudent utilization/approval history; no sorting.

Interaction IDs INT-236, INT-237, INT-238, INT-239, INT-240, INT-241, INT-242, INT-243, INT-244, INT-245, INT-246, INT-247, INT-248. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-030 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-066 — Notifications

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Sidebar or bell → Notification history. Current URL: / (React state only; no URL router). Provisional Laravel route `/notifications`, Blade `resources/views/notifications.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Header action Mark All as Read; articles with unread background/title/time/text; individual Mark as Read/View Request.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.notifications,notifications,unread. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
markRead(id/all) local mutation/log; request link opens authorized details.

Conditions: Only matching role,optional userId and scoped request; empty copy.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-029 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-067 — Notification Dropdown

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace overlay`; kind `dropdown`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Header bell. Current URL: / (React state only; no URL router). Provisional Laravel route `/notification-dropdown`, Blade `resources/views/notification-dropdown.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Right-aligned 340px/85vw white popup, three notification buttons, history action or caught-up empty state.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
notifications.slice(0,3),unread. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Bell toggle; click marks read then navigate history and optional detail.

Conditions: notificationPanel only; no outside click/escape handler in source.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-029 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-068 — Appeals

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `page`. Current roles: Student; frontend gates are not server security. Navigation: Sidebar → Appeal. Current URL: / (React state only; no URL router). Provisional Laravel route `/appeals`, Blade `resources/views/appeals.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request,rejection reason,rejecting personnel,appeal status/resolution,actions table.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
records,appeals last item,rejectingRole. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
View History; Appeal if Rejected; ReasonDialog.

Conditions: Own Rejected/Appeal Pending/Returned for Revision; does not itself unlock editing.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-018 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-069 — Technical Service Requests

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `page`. Current roles: ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Sidebar → Service Requests. Current URL: / (React state only; no URL router). Provisional Laravel route `/service-requests`, Blade `resources/views/technical-service-requests.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Request,activity/location,schedule,service,status,View/Review table.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
state.resources serviceId and service requests. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
View detail, approve simulation, complete approved service.

Conditions: Scoped type===Service; independent from equipment stock.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-012 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-070 — Profile Settings

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `AccountSettings`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Profile dropdown → Profile Settings. Current URL: / (React state only; no URL router). Provisional Laravel route `/account/profile-settings`, Blade `resources/views/profile-settings.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Readonly institutional email/role/department; editable full name; Firebase checkbox; save and notice.

Shared components CMP-016; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
user,state.signatures/settings; local message/error/show. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
onUser name + onSettings push-userid.

Conditions: All roles; key resets by page/user.

Interaction IDs INT-150, INT-151, INT-152, INT-153. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-032 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-071 — Signature Settings

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `AccountSettings`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Profile dropdown → Signature Settings. Current URL: / (React state only; no URL router). Provisional Laravel route `/account/signature-settings`, Blade `resources/views/signature-settings.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
SignaturePreview; PNG/JPEG upload/replace <=250KiB; no drawing.

Shared components CMP-016; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
user,state.signatures/settings; local message/error/show. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
FileReader dataURL; onSignature; read/type/size failure.

Conditions: All roles may manage their own signature image. Production must validate upload and retain historical signed-version evidence; no impersonation or delegation control exists.

Interaction IDs INT-150, INT-151, INT-152, INT-153. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-033 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-072 — Change Password

### Identity, access and navigation
Source `src/space-pass-account.tsx`, component `AccountSettings`. Parent `workspace`; kind `page`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Profile dropdown → Change Password. Current URL: / (React state only; no URL router). Provisional Laravel route `/account/change-password`, Blade `resources/views/change-password.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Current demo password min4, new/confirm min8; show toggle; notice/error; Update password.

Shared components CMP-016; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
user,state.signatures/settings; local message/error/show. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Compare new/confirm, success reset form only.

Conditions: No password verification or persistence.

Interaction IDs INT-150, INT-151, INT-152, INT-153. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-032 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-073 — Profile Dropdown

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace overlay`; kind `dropdown`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Header role summary. Current URL: / (React state only; no URL router). Provisional Laravel route `/profile-dropdown`, Blade `resources/views/profile-dropdown.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Native details/summary role pill; username,Profile Settings,Signature Settings,Change Password,Logout.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
user,role,publicPage. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Native toggle; page action closes details then navigate; Logout publicPage Landing Page.

Conditions: Logout does not revoke session or clear localStorage; no real session exists.

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-026 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-074 — Submit or Approve Signature Confirmation

### Identity, access and navigation
Source `src/space-pass-ui.tsx`, component `SignDialog`. Parent `Modal`; kind `modal`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel; frontend gates are not server security. Navigation: Submit review or eligible Approve. Current URL: / (React state only; no URL router). Provisional Laravel route `/submit-or-approve-signature-confirmation`, Blade `resources/views/submit-or-approve-signature-confirmation.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Notice; included-document list; printed name/role; SignaturePreview; optional remarks; demo password min4/show; required consent; Confirm and Sign/Cancel.

Shared components CMP-032; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
documents,user,signature; action name decides document list. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
onConfirm remarks only; HTML required validates consent/password; no password verification.

Conditions: Current source signature confirmation is simulated. Production preserves documents, printed name/role, remarks, password confirmation, explicit consent and separate action authorization; institutional evidence policy remains open.

Interaction IDs INT-254, INT-255, INT-256, INT-257. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-005 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-075 — Action Reason Confirmation

### Identity, access and navigation
Source `src/space-pass-ui.tsx`, component `ReasonDialog`. Parent `Modal`; kind `modal`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Request detail action or remove equipment. Current URL: / (React state only; no URL router). Provisional Laravel route `/action-reason-confirmation`, Blade `resources/views/action-reason-confirmation.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Dynamic title, required reason textarea min8, Confirm/Cancel.

Shared components CMP-033; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
action.name,action.request,reason. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Reason forwarded to confirmReason; remove path discards reason.

Conditions: Reject/revision/current stage; classification Adviser; cancellation owner; appeals/revocation conditional; exact gates in RequestDetail/confirmReason.

Interaction IDs INT-258, INT-259, INT-260. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-016 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-076 — Empty Data State

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/empty-data-state`, Blade `resources/views/empty-data-state.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Testing-only fixture state; no production control**.

### Top-to-bottom/left-to-right structure
records=[]; request tables empty, summaries zero; resources/users/notifications are NOT emptied.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: demoState===Empty Data

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-077 — Loading Preview State

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/loading-preview-state`, Blade `resources/views/loading-preview-state.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Testing-only fixture state; no production control**.

### Top-to-bottom/left-to-right structure
Card Loading preview with 20px motion-safe spinner; manually switch Normal Data; no actual fetch.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: demoState===Loading

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-078 — Validation Error Preview

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/validation-error-preview`, Blade `resources/views/validation-error-preview.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Testing-only fixture state; no production control**.

### Top-to-bottom/left-to-right structure
Error Notice then normal content; does not itself disable inputs or force validation.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: demoState===Validation Error

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-079 — Failed Submission Preview

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/failed-submission-preview`, Blade `resources/views/failed-submission-preview.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Testing-only fixture state; no production control**.

### Top-to-bottom/left-to-right structure
Form remains; saveRequest returns with simulation notice; no persistence; draft also prevented.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: demoState===Failed Submission

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-080 — Unauthorized Action Preview

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/unauthorized-action-preview`, Blade `resources/views/unauthorized-action-preview.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Testing-only fixture state; no production control**.

### Top-to-bottom/left-to-right structure
Only error Notice instead of page content; real request permission checks separately.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: demoState===Unauthorized Action

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-081 — Storage Failure Notice

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/storage-failure-notice`, Blade `resources/views/storage-failure-notice.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Device storage full/unavailable; session-only warning.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: storageError

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-082 — Request Missing or Unauthorized

### Identity, access and navigation
Source `src/SpacePass.tsx`, component `SpacePass`. Parent `workspace`; kind `state`. Current roles: Student, Adviser, Dean, VPAA, VPA, COMLAB, ISSO, Properties Personnel, GS Supervisor, ISSO Lights and Sounds Personnel, System Administrator; frontend gates are not server security. Navigation: Prototype state controls or conditional failure. Current URL: / (React state only; no URL router). Provisional Laravel route `/request-missing-or-unauthorized`, Blade `resources/views/request-missing-or-unauthorized.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED source / production backend MISSING. Production disposition: **Implement intended UI using real authenticated server data**.

### Top-to-bottom/left-to-right structure
Unauthorized selected request Notice when openId exists but not authorized found.

Shared components CMP-014; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
demoState,notice,storageError,openId,selectedRequest. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
State selector/dismiss notice; retry by choosing Normal Data.

Conditions: openId && !selectedRequest

Interaction IDs INT-114, INT-115, INT-116, INT-117, INT-118, INT-119, INT-120, INT-121, INT-122, INT-123, INT-124, INT-125, INT-126, INT-127, INT-128, INT-129, INT-130, INT-131, INT-132, INT-133, INT-134. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-035 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-083 — Legacy Login

### Identity, access and navigation
Source `src/App.tsx`, component `App`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-login.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Welcome back; Remember Me; demo login; Google sign-in placeholder.

Shared components CMP-013; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-084 — Legacy Create Account

### Identity, access and navigation
Source `src/App.tsx`, component `App`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-create-account.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Names/email/password/confirm; no real account creation.

Shared components CMP-013; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-085 — Legacy Dashboard

### Identity, access and navigation
Source `src/App.tsx`, component `App`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-dashboard.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Hardcoded next activity/date and Approved=01; Active requests=requests.length+1; manual preparation links.

Shared components CMP-013; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-086 — Legacy Facility Request

### Identity, access and navigation
Source `src/App.tsx`, component `App`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-facility-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
activity,venue,date/endDate,time,contact,participants1–500,purpose; old four venues.

Shared components CMP-013; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-087 — Legacy Equipment Request

### Identity, access and navigation
Source `src/App.tsx`, component `EquipmentRequestForm`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-equipment-request.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Six-item sample limits; location/contact; dates/times; return-condition checkbox.

Shared components CMP-012, CMP-018; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-047, INT-048. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-088 — Legacy Personal Requests

### Identity, access and navigation
Source `src/App.tsx`, component `App / RequestDetails`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-personal-requests.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Facility/Equipment tabs, old status filter, View/Edit inline detail; no stage editing lock.

Shared components CMP-011, CMP-013, CMP-023; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-032, INT-033, INT-034, INT-035, INT-036, INT-037, INT-038, INT-039, INT-040, INT-041, INT-042, INT-043, INT-044, INT-045, INT-046, INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-089 — Legacy Reports

### Identity, access and navigation
Source `src/App.tsx`, component `RequestSummaryList`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-reports.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
11 columns, date/time/search/status filters, CSV and browser-print exports; no pagination.

Shared components CMP-010; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-021, INT-022, INT-023, INT-024, INT-025, INT-026, INT-027, INT-028, INT-029, INT-030, INT-031. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-090 — Legacy Resources

### Identity, access and navigation
Source `src/App.tsx`, component `App`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-resources.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Native disclosure sections with repeated office/document guidance.

Shared components CMP-013; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-091 — Legacy Reservation Guide

### Identity, access and navigation
Source `src/App.tsx`, component `App`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-reservation-guide.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Four-step manual document submission guide.

Shared components CMP-013; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-049, INT-050, INT-051, INT-052, INT-053, INT-054, INT-055, INT-056, INT-057, INT-058, INT-059, INT-060, INT-061, INT-062, INT-063, INT-064, INT-065, INT-066, INT-067, INT-068, INT-069, INT-070, INT-071, INT-072, INT-073, INT-074, INT-075, INT-076, INT-077, INT-078, INT-079, INT-080, INT-081. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.

## SCR-092 — Legacy Request Detail and Edit

### Identity, access and navigation
Source `src/App.tsx`, component `RequestDetails`. Parent `legacy workspace`; kind `legacy`. Current roles: Legacy requester; frontend gates are not server security. Navigation: Not reachable from mounted SpacePass; default App is unmounted. Current URL: / (React state only; no URL router). Provisional Laravel route `UNRESOLVED — no route proposed for obsolete UI`, Blade `resources/views/legacy-request-detail-and-edit.blade.php`; reconcile with route-mapping.json and actual Laravel repository. Status VERIFIED / legacy unmounted. Production disposition: **Reference only; unmounted legacy**.

### Top-to-bottom/left-to-right structure
Inline detail/edit with heading focus restoration, old field set and sample quantities.

Shared components CMP-011, CMP-023; use06 for typed props and exact JSX. Layout geometry from03/04: workspace root#f7f9f3/text#254633, sidebar#dce6d7/w256px/lgfixed; sticky white header min80px; main max1450px,px20→32 at800px; shared Cards white,radius22,p20→24,20px gaps. Auth container max1024px,radius28,42/58 columns at800px,photo hidden below. Modal max768px/90dvh,radius24,p24. These apply only where the source actually uses each primitive; exact local classes override, not estimated dimensions.

### Data and formatting
Legacy Request[]; space-pass-requests storage; dates fixed2025. Current source shape/format exact in21/type/field manifests. Server must provide current authenticated actor, source-scoped records and derived stock/stage/progress/counts; domain data goes to MySQL, transient toggles JS and filters querystring. Data model remains provisional. Do not fabricate demo names, events, statistics or signature proof in production.

### Actions, dependencies and conditional UI
Handlers retained in App.tsx, see exhaustive interaction evidence.

Conditions: Do not port as additional scope or substitute for active screens.

Interaction IDs INT-032, INT-033, INT-034, INT-035, INT-036, INT-037, INT-038, INT-039, INT-040, INT-041, INT-042, INT-043, INT-044, INT-045, INT-046. Branch-level IF/ELSE conditions indexed in08/source-reference/conditions.json, including required/disabled/editable/readonly/role cases. Each handler body and element attributes exact in07/interaction-manifest. Conditions are preserved as functional baseline, with known source defects explicitly flagged rather than secretly copied. Prototype-only controls are excluded regardless of extracted binding count.

### UI states, validation and feedback
Use actual source default/hover/focus/active/disabled classes03/06. Shared controls min44px,radius8; primary#285e45/hover#1b4933,focus#59866c; tables min700px/scroll,header#edf3e7,alternate#fbfcf8; Status Badge colors in17. Form validation and success/error messages exactly13/handler evidence. Shared empty/pagination states only where DataTable used. Existing loading/error testing toggles are not real network handling; production maps genuine server loading/validation/failure/empty/success without exposing the testing selector. No absent toast/404/error page is invented as current UI.

### Responsive and accessibility behavior
Workspace sidebar hidden below1024px unless mobile toggle; margin-left0 below1024. Form/cards/filter grids stack then md800px two columns and applicable xl1280px three/four. Tables scroll locally, not clip page. Calendar minimum1050weekly/420daily/770monthly andmax740pxscroll; sidebar308px atxl. Modal90dvh internally scrolls, traps focus, Escape closes and restores trigger; native details/tab keyboard behavior retained. Public/auth stacks below800px. Capture matching1440×900,1366×768,1024×768,768×1024,390×844; no runtime visual verification claimed.

### Laravel implementation and verification
- Preserve intended structure/colors/typography/assets/conditional actions; reuse Blade components, not copy-paste a new role shell.
- Real authentication and active-account policies enforce current Student/Adviser requesting, current canSee/canApprove/canEdit and office ownership. No extra requester-exclusivity permission. Admin read scope does not grant approval.
- Form Requests enforce source validation; no client hidden input may select actor/role/status. Persist updates via controllers/transactions, lock resources/current request/version, recheck availability and authorized transition.
- Electronic submission/review requires actual password verification, explicit consent, own signature evidence and immutable document-version/actor/time history under16/26. Other actions use source reason/status conditions. Use secure files and CSRF.
- Remove demonstration banners, Preview role selectors, Explore demo entry and prototype state controls; replace local/auth/email/approval/notification mechanisms, not intended feature UI.
- Related BR-040 and matching TC rule test; all listed INT bindings have TC-I parity tests. Affected open policies/defects32 must be resolved before impacted production behavior; not all screens are blocked by all issues.
