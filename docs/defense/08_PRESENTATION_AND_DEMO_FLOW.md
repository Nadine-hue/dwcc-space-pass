# Presentation and complete demonstration flow

## Before the panel

Use a prepared nonproduction dataset with authorized demo accounts; confirm each role's active and verified state without displaying passwords or hashes. Have desktop and narrow viewport windows ready. Confirm Laravel serves built Vite assets; the prior [Phase 10A report](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L23) documents a stale `public/hot` marker incident. Use only existing authorized test or demonstration records. Keep private supporting documents private. A database demonstration may use the SELECT statements in [Lance's reviewer](02_DATABASE_REVIEWER_LANCE.md); no INSERT, UPDATE, DELETE, migration, or seed is needed.

## Suggested speaking order

1. **GDA, 2 minutes:** problem, objectives, current Facility/Equipment scope, limitations. Show [system overview](00_SYSTEM_OVERVIEW.md) and [documentation reconciliation](05_DOCUMENTATION_REVIEWER_GDA.md).
2. **Joana, 3 minutes:** landing, Student registration/login, dashboard, responsive sidebar, form validation, calendar, request details. Explain Blade's server-rendered data and Vite browser behavior using [frontend reviewer](04_FRONTEND_REVIEWER_JOANA.md).
3. **Faith, 3 minutes:** create a Facility draft with linked equipment, preview availability, submit with current-password/document consent. Trace [routes](../../routes/web.php#L52) to [submission service](../../app/Services/RequestSubmissionService.php).
4. **Nadine, 3 minutes:** switch to relevant reviewers, show Approval Queue, stage order and signed decision evidence; reject an item if safe prepared fixtures exist, then demonstrate Continue and fresh round. Explain direct URL protection and historical versions from [backend reviewer](03_BACKEND_REVIEWER_FAITH_NADINE.md).
5. **Lance, 3 minutes:** show read-only schema count, role/office catalog, a request with child/items and approval rounds, then custody movements via exact SELECTs in [database reviewer](02_DATABASE_REVIEWER_LANCE.md). Explain foreign keys and transaction locks.
6. **Group, 3 minutes:** owner office release and partial return on a prepared approved request; requester sees tracking, notification, history; Admin sees read-only monitoring, audit and report CSV. Close with known limits in [limitations](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md).

## Live path and expected checkpoints

| Step | Screen or action | Expected evidence |
|---|---|---|
| 1 | Guest `/` → Login or Student Registration | Public landing and guest-only auth [routes](../../routes/web.php#L28) |
| 2 | Student `/dashboard` → FACI Request | Authenticated, active, verified route; requester permission [routes](../../routes/web.php#L40) |
| 3 | Save Draft → edit → availability preview → signed submit | Draft persists; conflict result and review/consent before submit [routes](../../routes/web.php#L52) |
| 4 | Reviewer `/approvals` | Only current eligible stage is actionable; completed personal history is separate [approval routes](../../routes/web.php#L76) |
| 5 | Item rejection → requester notification → Continue | Rejected items excluded; new round/version; old evidence retained [decision service](../../app/Services/RequesterDecisionService.php) |
| 6 | Final approval → office equipment accountability | Custody release/return with actual quantities and timestamps [routes](../../routes/web.php#L87) |
| 7 | Requester history → report and Admin audit | Scoped events, versions, CSV, and read-only admin pages [routes](../../routes/web.php#L47) |

If the prepared data cannot support a branch, explain it from code and show a historical sanitized report; never fabricate a live result. Avoid showing private records from another person.

## Panel backup demonstrations

Show a direct URL denial with a **dedicated demo account** of the wrong role, then the matching [role middleware](../../app/Http/Middleware/EnsureRole.php) and [policy](../../app/Policies/RequestPolicy.php#L21). Show a schedule adjacency example without saving by using the read-only availability preview route ([routes](../../routes/web.php#L58)). Show database `SELECT DATABASE()` and `SHOW CREATE TABLE` only after confirming the connection and no sensitive output. For a UI issue, use the safe browser exercise in [debugging guide](07_LIVE_DEBUGGING_GUIDE.md).

## Closing statement

“The current system implements Facility and Equipment requests, routing, availability, signed evidence, custody, and scoped reporting on Laravel/MySQL. Historical isolated tests and owner checks are documented. Institutional signature/legal policy, external delivery/sync, original paper layouts, and some authenticated browser/print acceptance remain open.” See [current limitations](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md).
