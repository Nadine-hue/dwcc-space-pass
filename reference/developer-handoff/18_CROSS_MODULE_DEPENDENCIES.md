# Cross-module dependency requirements

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| ID | Dependency | Trigger | Affected UI/data | Backend |
| --- | --- | --- | --- | --- |
| DEP-001 | Auth→navigation | Real session actor/role | Server-scoped source nav/current records/pending/actions; remove preview controls. | Auth/active/policies; no client-provided role authority. |
| DEP-002 | Personnel→directory/handler | User/role/active assignment change | All-account count, active designated Adviser/Dean and current handler recalculate; previous signed actor retained. | Atomic invariant and immutable historical snapshots. |
| DEP-003 | Facility→calendar | Create/edit/cancel/revoke/expire/block | Exact blocking-status interval query, calendar redaction and scoped dashboard update. | Facility lock, transaction/version, after-commit notifications. |
| DEP-004 | Equipment→stock | Submit/release/return/loss/damage/status | Canonical parent stock, picker limits, reports and borrower balances update consistently. | Sorted resource locks, atomic movement/incident and no duplicate child allocation. |
| DEP-005 | Electronic action→tracking | Signed stage/rejection/revision | Next route/current personnel/progress/queue/docs/notification state updated. | Password+consent, immutable document/signature versions, atomic audit/status. |
| DEP-006 | Linked document→parent | Parent/child save/edit/cancel | One allocation, separate documents, intended schedule/item/status mirrors consistent. | Resolve DEF-003; no half-synced linkage or stale signatures. |
| DEP-007 | Resource management→requests | Deactivate/edit totals/remove | Option availability/status/history protected; ongoing stale forms rechecked. | Owner policy, FK/restrict history and stock transaction. |
| DEP-008 | Filters→exports/charts | Report filter/tab | Same scoped query for cards/table/chart/CSV/print. | Source filter semantics, proper lost/metric definitions and CSV safety. |
| DEP-009 | Expiry→availability | End passed on pending record | Free unissued holds, preserve issued stock, consistent event/notification. | Idempotent scheduler plus read/write guard; completion policy remains open. |
| DEP-010 | Signature/profile→evidence | Replace image/name/role | Current profile changes; historic documents/signatures unchanged. | Immutable versions, server identity audit; provider preferences not fake delivery. |

All committed actions refresh canonical requests, details, queues, calendars, stock, scoped dashboards/reports and notifications as relevant. Do not store independently editable availability/count caches as truth. No WebSockets or real-time framework exists; ordinary redirect-after-post and scoped availability fetches are sufficient unless separately required. Update profile signatures must not retroactively alter approval evidence. All source defects remain explicit32.
