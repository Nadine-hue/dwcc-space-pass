# Production security and electronic evidence requirements

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Real identity and account authorization

Replace demo-0 startup, any-password Login, Preview role selector, localStorage authority and fake reset/verification. Real Laravel sessions, password hashing/checking, email verification/recovery, active accounts, HTTPS/secure cookies, session regeneration on login and invalidation/CSRF regeneration on logout; rate-limit sensitive authentication routes. Registered Students from any of eight departments and administrator-created personnel with exactly one often intended roles; no public personnel role picker. Profile cannot self-promote. Unique normalized institutional email, assignment invariants on all writes. No raw password/token values in logs/documents/HTML.

Every protected GET/write/file/export/notification/calendar response must enforce source record scope and operation policy. Student/Adviser creation, manager owned resources, department Adviser/Dean scope, current stage and source status locks server-side. Admin all-read is not approve. Reject direct URL/HTTP bypass, identity/role/status mass-assignment, foreign signature/image attachment use, invalid transition and stale request version. Form Requests+Policies, CSRF all mutations, escaped Blade output, safe Eloquent bindings and fillable whitelists.

## Electronic approval/signature integrity

Preserve current UI password confirmation, documents, printed identity/role, signature preview, optional remarks and explicit per-action consent. Verify real current password on server; do not simply check length/nonempty or reuse login as consent. Recheck stage/role/ownership/status/version and availability under lock. Bind every included document/version/hash, signature image version, actual actor/account/role/department snapshot, action type, consent text/version, server time and result. Treat submission self-endorsement as an actual signed action with traceable chronology. Maintain immutable historical evidence; replacing profile image/name/role never rewrites it. Keep separate per-document bindings Facility/LOI/linked Equipment and manager item scope.

Source uploaded image is not cryptographic/legally accepted proof. Institution must confirm acceptable identity assurance, missing-image handling, reauthentication recency, document canonicalization/invalidation, audit tamper evidence and retention/privacy. No delegation/drawing/e-sign provider or legal certification is invented. Block affected signoff until ISS-003/009/011/012/020 resolved; electronic workflow itself is selected scope.

## Private files and safe output

Validate MIME/content/extension consistency, current source limits (documents1MiB PDF/PNG/JPEG; signature250KiB PNG/JPEG), random private nonexecutable storage, owner/record-authorized reads and safe content disposition/CSP. Source iframe dataURL not secure production storage. Bind hashes after canonical upload/document rendering; reject forged foreign image/version IDs. Escape all request/profile/report text, print HTML and spreadsheet formula prefixes in CSV. Never expose uploaded private signatures/LOI publicly or dump credentials in generated package.

## Atomicity, events and audit

Stable facility/resource/request locks, deterministic order shared by every writer, exact conflict/hybrid stock recheck, integer/remainder constraints, current stage/version and idempotency. Commit request/items/linked docs/approval/signature/physical movement/incident/stock/history atomically. Concurrent either-stage or parallel owner approval must not double-complete/repeat events. Invalid action fails explicitly, not unchanged success log. Notifications after commit; scheduler idempotent; database/network error rolls back and preserves safe inputs without SQL/secrets. Real MySQL concurrency tests, not sequential or SQLite substitutes.

Append server-identified actor/time/role/department/action/version/hash/reason/outcome and correlation data according to privacy policy. Restrict audit mutation/read permissions; retention/tamper design institutional decision. Real Firebase/Google integration configuration only after confirmation, private secrets environment-managed; no delivered/connected claim from preference field. Preserve existing target config/DB, no destructive migration commands or unnecessary secret changes.
