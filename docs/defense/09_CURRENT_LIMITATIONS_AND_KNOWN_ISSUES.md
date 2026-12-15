# Current limitations, unresolved requirements, and verification status

This document separates implemented behavior from confirmed inconsistencies, unresolved policy questions, and work not yet verified. A test file or implementation report is not evidence that the current working tree passed a fresh regression run.

## Confirmed defects and unresolved behavior

| Item | Classification | Current evidence and status |
|---|---|---|
| **DEF-009 — Facility/Service conflict-status mismatch** | Confirmed behavior difference; intended rule unresolved | `AvailabilityService::facility()` checks `FACILITY_BLOCKING` (Submitted, Pending Approval, Approved). `AvailabilityService::service()` checks `RequestStatus::BLOCKING` (Approved only). The intended Service reservation-blocking statuses are not approved; preserve this behavior until the requirement is confirmed. |
| **ISS-014 — equipment recovery/repair behavior** | Unresolved requirement | The application records recovery movements for eligible lost-item incidents and adjusts unavailable stock according to recorded condition. Institutional policy for repair, recovered equipment, stock restoration, incident closure, and final accounting remains unresolved. Do not treat the current recovery action as approval of a general repair/recovery policy. |
| **Dean requester and appeal scope** | Unresolved requirement | Current `RequestPolicy` permits Dean request creation, and Dean remains in the requester role list. The approved appeal/requester requirement still needs confirmation. Do not remove Dean or weaken server authorization to satisfy outdated tests. |
| **Completed/Confirmed calendar discrepancy** | Confirmed presentation inconsistency; product intent unresolved | `RequestStatus::CALENDAR_VISIBLE` includes Completed, so it can appear under All schedule states. `CALENDAR_CONFIRMED` contains Approved only, so Completed is omitted under Confirmed. This discrepancy remains unchanged. |
| **System Administrator Audit Logs access** | Confirmed route/navigation mismatch | The System Administrator navigation includes Audit Logs, but `/admin/audit` is restricted to VPA and `AdminAuditAccessTest` expects the administrator to receive 403. This conflicts with the project requirement that the administrator manages audit records. No code change was made in this documentation task. |

## Pending regression and visual verification

| Item | Classification | Current status |
|---|---|---|
| **Batch 4 Task 5 — batch-wide testing and regression** | Pending; database/environment blocker | Earlier broad results had failures and predate subsequent corrections; they are not final regression evidence. Counts are recorded in [development progress](../DEVELOPMENT_PROGRESS.md). Task 5 remains pending. |
| **Testing database isolation** | Environment/database issue | `.env.testing` is absent and no verified restricted test-only account is available. `phpunit.xml` selects MySQL and `dwcc_space_pass_testing`, but does not supply restricted credentials. The application database must never be used for automated tests. Both safety verifiers must pass before any database-backed test. |
| **Authenticated Reports-page visual review** | Verification limitation | Automated report coverage exists in `tests/Feature/Phase10ReportsTest.php`, but authenticated browser visual verification of the actual Reports page has not been completed. Do not claim visual acceptance or pixel parity. |

## Other open production and acceptance boundaries

- Institutional legal acceptance, identity assurance, retention, invalidation, and document-version policy for electronic signatures remain unresolved. Password-confirmed consent and stored evidence do not establish legal validity.
- The current print view uses browser printing/Save as PDF; server-generated PDF and final institutional paper-form fidelity are not established.
- External email/push delivery and external calendar synchronization are not established. In-system notifications do not prove external delivery.
- Repair/recovery policy, liability, fines, and Facility completion authority remain unresolved. No automatic Facility completion rule is inferred.
- Test coverage may target individual behaviors, but complete role, direct-URL, MySQL concurrency, signature-tampering, accessibility, responsive, and visual acceptance has not been re-established for the current working tree.

## Safe testing instructions

Read the [README isolated testing database instructions](../../README.md#isolated-testing-database) before tests. Do not run `migrate:fresh`, `db:wipe`, resets, or database-backed tests until an owner-approved restricted test account is configured and both read-only verifiers confirm the exact isolated database and denial of application-database access. Never weaken or bypass the guards.
