# Laravel implementation architecture — selected source baseline

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Laravel target, source conversion and controller responsibilities

Inspect actual Laravel/PHP/composer/npm/build/auth architecture before editing. Prefer Blade/Eloquent/MVC with Vite, existing authentication and small JS; no unnecessary SPA/API layer, role package, calendar/chart package, microservices or generic workflow engine. Preserve existing configuration, approved database, working routes/features and secrets. No target versions or replacement schema assumed.

```text
app/Http/Controllers/
  AuthController, RegistrationController, VerificationController, PasswordController
  DashboardController, RequestController, FacilityRequestController, EquipmentRequestController
  ServiceRequestController, ApprovalController, RequestActionController, AppealController
  ResourceController, AvailabilityController, CalendarController, ScheduleBlockController
  SignatureController, RequestDocumentController, AttachmentController, ProfileController
  EquipmentMovementController, EquipmentIncidentController, ReportController
  NotificationController, AdminUserController, AdminDirectoryController, AuditController, SettingsController
app/Http/Requests/                  # one validation/authorization contract per actual write
app/Http/Middleware/EnsureAccountIsActive.php
app/Models/                        # existing/updated approved ERD models, names provisional
app/Policies/                      # request, resource, user, signature, attachment/notification scope
app/Services/AvailabilityService.php
app/Services/ApprovalService.php    # only shared concrete source route/signature transaction logic
resources/views/layouts/{app,guest}.blade.php
resources/views/components/        # card,field,badge,tabs,modal,table,progress,tracker,logo,icon
resources/views/{auth,dashboard,requests,calendar,resources,account,reports,admin,notifications}/
resources/css/app.css
resources/js/{app,calendar,modal}.js
public/images/campus.jpg public/favicon.png
routes/web.php                     # authenticated Blade and same-origin JSON if needed
# routes/api.php only if an actual external API consumer is approved
# database/migrations and seeders only after updated ERD review, additive and safe
# tests/Feature and tests/Unit; real MySQL concurrency integration tests
```

These are conceptual controller groups, not a mandate to duplicate existing target classes. Auth uses real session/password broker/verification; registered Student and administrator-created personnel, role-specific Dashboard. Request create/update controllers derive actor identity, enforce source requester/editability, validate type/doc/period and lock allocation. ApprovalController verifies password, consent, current stage/version, documents/signature and atomic outcome/status/event. RequestAction preserves rejection/revision/classification/cancel/revoke gates, fixes missing guards, and does not infer a new invalidation policy. AppealController source owner/rejectingRole checks. Resource/Movement/Incident restrict owned resources/items and commit physical balances/audit atomically. Calendar redacts foreign title/purpose and separates visible from blocking statuses; Availability advisory GET rechecked inside write transaction. ReportController uses one scoped query for charts/table/exports. SignatureController manages own private versioned image, not signing by login or delegated upload. Admin accounts/assignments enforce invariants on every activation/edit, not only form save. Attachments/print/notifications as strict as source record scope.

## React→Blade conversion

Props become Blade @props; JSX maps→@foreach, source conditions→@if/@can but also policies; controlled inputs→old(name,recordValue), errors→@error and accessible feedback. React transient state/effects→small JS DOM state/focus trap/tab/calendar modules; source expiry effect→idempotent scheduled server work/read/write guard. page/setPage→named route navigation, filters→querystring, localStorage writes→explicit controller/transaction persistence. No arbitrary client userId/role is trusted. Private files replace dataURLs. Signature/action records bind stable document hashes and versions, not mutable DOM or demo string. Exact UI classes/tokens/custommd800 preserved; Tailwind4 can be retained via Laravel Vite if compatible. React runtime unnecessary in plain Blade target but remove only after parity, not from this reference source. Do not copy Make platform Vite plugins/deploy scripts to Laravel blindly.

## Models and data integrity

DATABASE_REQUIREMENTS.md lists provisional keys/attributes/cardinalities/constraints/transactions. Reconcile current source concepts with updated ERD; no destructive operations or replacement DDL. Real data replaces demos while exact current office/catalog names preserved. Stable resource-row locks serialize overlap and hybrid stock; deterministic lock order, current-state/version recheck, idempotency and audit across all writes. Immutable historical actor/signature/document binding; stage invalidation/legal/retention open issues must be decided before affected production behavior. No generic permission CRUD or unrelated school module introduced.

## Source conversion map

| Source | Laravel responsibility |
| --- | --- |
| src/SpacePass.tsx | Shared app layout, scoped controllers, action services and notifications |
| src/space-pass-model.ts | Roles/catalog, policies, source workflow, availability calculations and provisional models |
| src/space-pass-ui.tsx | Reusable Blade primitives/dialog/progress/tracker and safe CSV/print helpers |
| src/space-pass-forms.tsx | Facility/Equipment/Service/linked forms, Form Requests, upload/validation |
| src/space-pass-records.tsx | Scoped record list/detail/report views and queries |
| src/space-pass-management.tsx | Owner resource/movement/incident/admin controllers/views |
| src/space-pass-account.tsx | Public/auth/profile/password/signature views and secure auth services |
| src/App.tsx | Only active Icon/Logo/Campus/CalendarView helpers; unmounted root reference-only |
| src/index.css | Inter/Tailwind tokens and custom800px md |
| src/main.tsx,index.html | Blade/Vite layout entry; target bootstrapping preserved |
