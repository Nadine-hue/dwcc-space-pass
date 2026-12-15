# Phase 8A provisional design â€” linked equipment rejection and requester decision

**Design status:** owner-approved business policy, provisional technical design only. This package is not an implementation, migration, database operation, or authorization to change Phase 8A application behavior. Phase 8 remains accepted at local checkpoint `6594b29`.

## Final owner-approved policy baseline

- Equipment-owning officers decide only complete linked allocation rows owned by their active authorized office. Every rejection requires a reason; original quantities, documents, and evidence remain immutable.
- All applicable reviewers in the active parallel stage may finish. Any rejection prevents advancement, and all same-stage rejections are consolidated into one requester-decision cycle and one in-system notification.
- `Awaiting Requester Decision` pauses approval progression and issuance, retains the Facility and remaining eligible equipment under existing scheduling rules, releases rejected unissued holds, and has no response deadline or automatic cancellation.
- Only the original requester may Continue or Cancel. Both decisions require CSRF-protected current-password confirmation, explicit confirmation, optimistic locking, idempotency, and immutable audit evidence without storing or logging a password.
- Continue keeps the reference and unchanged data, permanently excludes rejected rows, revalidates constraints, creates revised documents and a fresh workflow round/route, and requires every applicable authority to approve again. Previous signatures remain historical only. Facility-only continuation is allowed when every linked row is rejected.
- Cancel preserves all history, cancels parent and child, releases Facility and unissued equipment holds, and is forbidden while physical custody is outstanding.
- Replacement/additional equipment and schedule editing are not offered in this interface. They require a separately authorized revision/rescheduling process.
- Notifications are database-only: one consolidated notification per cycle, normal unread/read handling, no email/SMS/push/reminders/escalation.
- Rejected equipment remains visible as original, rejected, and excluded history but never consumes active inventory, appears in issuance, or becomes Active in a later round.

## 1. Current architecture and capability gap

The canonical Facility request is one `requests` row. It may have one linked Equipment child because `requests.parent_request_id` is unique. Multiple equipment allocations are `request_items` rows on that child. Current approvals are immutable, version/round-bound `approval_actions` and `request_approvals`; generated request snapshots are `document_versions`; requester-facing delivery can use the existing database `notifications` table.

Current rejection is parent-level. `RequestApprovalService::act()` accepts approve/reject/revise for the canonical request, writes one approval decision, and synchronizes the linked child to Rejected. `stageComplete()` counts only Approved decisions. No row records an item decision, no field permanently excludes a request item, no requester-decision cycle exists, and the `requests_status_chk` constraint does not allow `Awaiting Requester Decision`. Phase 8 correctly blocks issuance unless the canonical request remains Approved, but it cannot distinguish an approved item from a rejected item within the linked child.

Therefore a dedicated item-decision record, durable fulfillment eligibility, consolidated cycle, and requester decision are necessary. Existing request events, audit events, notifications, document versions, workflow rounds, and optimistic locks should be reused rather than duplicated.

### Validation findings and corrections to the first draft

The proposed `BIGINT UNSIGNED` foreign keys match Laravel `foreignId()` and the current MySQL primary keys. DATETIME precision, restricted deletes, nullable legacy notification FK, JSON notification payload, CHECK constraints, and generated-column uniqueness are compatible with the project's MySQL 8 baseline.

Five first-draft flaws were corrected:

1. `(request_id, workflow_round, stage_key)` prevented duplicates in one round but did not enforce one unresolved cycle across rounds/stages. A stored nullable generated request ID plus a unique index now enforces that invariant while allowing unlimited resolved history.
2. Opening a cycle only at first rejection could not attach approvals recorded earlier. The cycle now opens on the first item decision and either completes normally or becomes Awaiting.
3. Notification deduplication depended on application retries. A unique nullable FK on `notifications` now provides a database guarantee.
4. Requester decision evidence lacked versioned confirmation and reauthentication time. Both are now explicit, while passwords remain transient.
5. The SQL used `START TRANSACTION`/`COMMIT`, which could falsely imply rollback safety for MySQL DDL. Those statements were removed and recovery is step-aware.

The four proposed new tables are justified: item decisions are immutable row evidence; cycles coordinate parallel completion and consolidation; requester decisions enforce one authorized resolution; the document-version join gives relational proof of every revised snapshot. None is equivalent to current request events, approvals, or JSON notifications. The only existing-table additions are the request status, item fulfillment/exclusion fields, and notification deduplication FK.

## 2. Minimum additive schema

### Changes to existing tables

1. Extend `requests_status_chk` with `Awaiting Requester Decision`.
2. Add to `request_items`:
   - `fulfillment_status VARCHAR(20) NOT NULL DEFAULT 'Active'` with values `Active` or `Excluded`.
   - `excluded_at DATETIME(6) NULL`.
   - `excluded_by_item_decision_id BIGINT UNSIGNED NULL`, added as a foreign key after `request_item_decisions` exists.
   - index `(request_id, fulfillment_status, resource_id)`.

The quantities remain unchanged. `requested_quantity` remains the original requested quantity; movement columns remain physical accountability. Exclusion is a fulfillment decision, not deletion or quantity rewriting.

### `requester_decision_cycles`

One row coordinates the item decisions from one equipment-owner stage/round. It is created on the first item decision, completes without requester involvement when every item is approved, or becomes the single consolidated requester-decision cycle when any item is rejected. This corrects the earlier draft, which opened the row only at the first rejection and therefore could not attach immutable approvals recorded earlier.

| Column | Type | Rules |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | primary key |
| `request_id` | BIGINT UNSIGNED | canonical Facility FK to `requests`, restrict delete |
| `linked_request_id` | BIGINT UNSIGNED | linked Equipment FK to `requests`, restrict delete |
| `stage_key` | VARCHAR(100) | rejected parallel stage |
| `workflow_round` | INT UNSIGNED | round containing item decisions |
| `revision_number` | INT UNSIGNED | reviewed revision |
| `status` | VARCHAR(30) | `Collecting`, `Completed`, `Awaiting`, `Resolved`, or `Terminated` |
| `unresolved_request_id` | BIGINT UNSIGNED generated NULL | equals `request_id` only for Collecting/Awaiting; unique guard |
| `opened_at` | DATETIME(6) | first item decision time |
| `completed_at` | DATETIME(6) NULL | all-approved cycle completion |
| `awaiting_at` | DATETIME(6) NULL | all applicable reviewers finished |
| `notified_at` | DATETIME(6) NULL | consolidated notification committed |
| `resolved_at` | DATETIME(6) NULL | requester decision time |
| `terminated_at` | DATETIME(6) NULL | technical invalidation time |
| `termination_reason` | TEXT NULL | required explanation for Terminated |
| `terminated_by_action_id` | BIGINT UNSIGNED NULL | invalidating approval action, when applicable |
| timestamps | DATETIME(6) | Laravel timestamps |

Constraints: unique `(request_id, workflow_round, stage_key)`; unique generated `unresolved_request_id` enforces at most one Collecting/Awaiting cycle for a canonical request while permitting unlimited terminal history; indexes `(request_id, status)` and `(linked_request_id, workflow_round)`; check status/timestamp consistency. `Collecting` permits remaining reviewers. After every required reviewer finishes, it becomes `Completed` and advances only when no rejection exists; otherwise it atomically becomes `Awaiting`, changes both canonical/linked statuses, and inserts one database notification in that same transaction.

### `request_item_decisions`

Immutable per-allocation decisions made by the owning office.

| Column | Type | Rules |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | primary key |
| `cycle_id` | BIGINT UNSIGNED | FK to cycle, restrict delete |
| `request_id` | BIGINT UNSIGNED | canonical Facility FK, restrict delete |
| `linked_request_id` | BIGINT UNSIGNED | linked Equipment FK, restrict delete |
| `request_item_id` | BIGINT UNSIGNED | FK to allocation, restrict delete |
| `approval_action_id` | BIGINT UNSIGNED | FK to authenticated approval action, restrict delete |
| `office_id` | BIGINT UNSIGNED | owning-office snapshot FK, restrict delete |
| `actor_id` | BIGINT UNSIGNED | deciding user FK, restrict delete |
| `role_id` | BIGINT UNSIGNED | acting role FK, restrict delete |
| `stage_key` | VARCHAR(100) | current route stage |
| `workflow_round` | INT UNSIGNED | reviewed round |
| `revision_number` | INT UNSIGNED | reviewed revision |
| `decision` | VARCHAR(20) | `Approved` or `Rejected` |
| `reason` | TEXT NULL | mandatory and at least 8 trimmed characters when Rejected |
| `decided_at` | DATETIME(6) | immutable decision time |
| `created_at` | DATETIME(6) | evidence creation time |

Constraints: unique `(cycle_id, request_item_id)`; unique `(approval_action_id, request_item_id)`; composite unique `(id, request_item_id, decision)` supports exact exclusion evidence; indexes `(request_item_id, workflow_round)`, `(request_id, workflow_round, stage_key)`, and `(office_id, decided_at)`; checks explicitly require `reason IS NOT NULL` and at least eight trimmed characters for Rejected. Application validation must also prove that the item belongs to `linked_request_id`, the child belongs to `request_id`, the resource belongs to `office_id`, the actor currently holds that office authority, and `released_quantity = 0` for rejection.

The `request_items` exclusion FK is composite: `(excluded_by_item_decision_id, request_items.id, generated exclusion_decision)` references `(request_item_decisions.id, request_item_id, decision)`. The generated value is `Rejected` only while the item is Excluded. This prevents another item's decision or an Approved decision from authorizing exclusion. Application services additionally prohibit Excluded-to-Active transitions and lock both rows; revision code retains excluded historical rows and filters them from active snapshots/routes rather than reactivating or deleting them.

### `requester_decisions`

A dedicated table is necessary. A request event alone cannot provide uniqueness, referential integrity, idempotency, or a safely locked single resolution for the cycle.

| Column | Type | Rules |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | primary key |
| `cycle_id` | BIGINT UNSIGNED | unique FK to cycle, restrict delete |
| `request_id` | BIGINT UNSIGNED | canonical Facility FK, restrict delete |
| `requester_id` | BIGINT UNSIGNED | deciding original requester FK, restrict delete |
| `decision` | VARCHAR(20) | stable codes `Continue` or `Cancel` |
| `from_workflow_round` | INT UNSIGNED | rejected round |
| `from_revision_number` | INT UNSIGNED | rejected revision |
| `to_workflow_round` | INT UNSIGNED NULL | new round for Continue |
| `to_revision_number` | INT UNSIGNED NULL | new revision for Continue |
| `request_lock_version` | BIGINT UNSIGNED | stale-form protection |
| `idempotency_key` | VARCHAR(128) | requester-scoped duplicate protection |
| `confirmation_text_version` | VARCHAR(100) | versioned explicit confirmation text |
| `confirmation_snapshot` | TEXT | confirmed action statement; never contains password |
| `reauthenticated_at` | DATETIME(6) | successful server-side password-check time |
| `decided_at` | DATETIME(6) | authoritative time |
| `created_at` | DATETIME(6) | evidence creation time |

Constraints: unique `cycle_id`; unique `(requester_id, idempotency_key)`; index `(request_id, decided_at)`; checks for allowed decisions and required/forbidden target round/revision values. The transaction verifies `requester_id` against the locked canonical request, uses Laravel `Hash::check` like the existing approval service, requires explicit confirmation, and excludes the submitted password from mass assignment, logs, notifications, events, audits, and persistence.

### Existing `notifications` extension

Add nullable `requester_decision_cycle_id BIGINT UNSIGNED`, unique and FK-restricted to `requester_decision_cycles`. Existing notifications remain NULL. The unique FK makes duplicate cycle notifications impossible. The notification row and matching `notified_at` are written inside the same transaction that changes the request and cycle to Awaiting; insertion failure rolls back the entire transition.

### `requester_decision_document_versions`

This small join preserves exactly which newly generated main and linked-equipment snapshots resulted from Continue.

| Column | Type | Rules |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | primary key |
| `requester_decision_id` | BIGINT UNSIGNED | FK, restrict delete |
| `document_version_id` | BIGINT UNSIGNED | FK, restrict delete |
| `document_kind` | VARCHAR(50) | `main` or `linked_equipment` |

Constraints: unique `(requester_decision_id, document_version_id)` and unique `(requester_decision_id, document_kind)`.

## 3. ERD â€” Mermaid

```mermaid
erDiagram
    REQUESTS ||--o| REQUESTS : "Facility has linked Equipment"
    REQUESTS ||--o{ REQUEST_ITEMS : contains
    REQUESTS ||--o{ REQUESTER_DECISION_CYCLES : canonical_request
    REQUESTS ||--o{ REQUESTER_DECISION_CYCLES : linked_request
    REQUESTER_DECISION_CYCLES ||--o{ REQUEST_ITEM_DECISIONS : consolidates
    REQUEST_ITEMS ||--o{ REQUEST_ITEM_DECISIONS : decided
    APPROVAL_ACTIONS ||--o{ REQUEST_ITEM_DECISIONS : authenticates
    APPROVAL_ACTIONS ||--o{ REQUESTER_DECISION_CYCLES : terminates
    REQUESTS ||--o{ REQUEST_ITEM_DECISIONS : canonical_request
    REQUESTS ||--o{ REQUEST_ITEM_DECISIONS : linked_request
    OFFICES ||--o{ REQUEST_ITEM_DECISIONS : owns
    USERS ||--o{ REQUEST_ITEM_DECISIONS : records
    ROLES ||--o{ REQUEST_ITEM_DECISIONS : role
    REQUESTER_DECISION_CYCLES ||--o| REQUESTER_DECISIONS : resolved_by
    REQUESTER_DECISION_CYCLES ||--o| NOTIFICATIONS : notifies
    USERS ||--o{ REQUESTER_DECISIONS : requester
    REQUESTS ||--o{ REQUESTER_DECISIONS : canonical_request
    REQUESTER_DECISIONS ||--o{ REQUESTER_DECISION_DOCUMENT_VERSIONS : generates
    DOCUMENT_VERSIONS ||--o{ REQUESTER_DECISION_DOCUMENT_VERSIONS : evidence
    REQUEST_ITEM_DECISIONS o|--o| REQUEST_ITEMS : excludes
```

The equivalent PlantUML source is in `PHASE_08A_ERD.puml`; the non-executed SQL is in `PHASE_08A_SCHEMA_PROPOSAL.sql`.

## 4. State transition matrix

| Current | Trigger | Preconditions | Next | Allocation effect |
| --- | --- | --- | --- | --- |
| Pending Approval | reviewer approves owned items | current stage/round/version, office scope, authenticated consent | Pending Approval or next existing stage | approved rows remain Active |
| Pending Approval | reviewer rejects owned rows | full rows, reasons, zero released, current office authority | Pending Approval while parallel reviewers remain | rejected rows become permanently Excluded immediately |
| Pending Approval | last applicable parallel reviewer finishes and any rejection exists | every required reviewer decided; one locked cycle | Awaiting Requester Decision | Facility and remaining Active equipment holds remain; rejected holds released |
| Pending Approval | authorized whole-request Reject or Return for Revision invalidates item review | existing authority and lifecycle rules | Rejected or Returned for Revision; cycle Terminated | item decisions remain historical; unresolved-cycle guard released |
| Awaiting Requester Decision | original requester chooses Continue | password/confirmation; no custody; server time strictly before original start; valid unchanged schedule; revalidated availability/conflicts | Pending Approval, new revision and workflow round | Excluded rows remain excluded; Active rows retained; route rebuilt; all applicable authorities approve afresh |
| Awaiting Requester Decision | original requester chooses Cancel | no outstanding physical custody; existing cancellation rules | Cancelled | Facility and all unissued Active holds released; all evidence retained |
| Awaiting Requester Decision | no response | none | Awaiting Requester Decision | no automatic cancellation or arbitrary deadline |
| Any approval state | whole parent rejected by an authorized non-item decision | existing workflow rules | Rejected | linked issuance prohibited; history retained |
| Approved | Phase 8 release | all Phase 8 timing, inventory, priority, office, status and item eligibility checks | Approved/accountability state derived separately | only Active linked rows may be issued |

`Awaiting Requester Decision` is a persisted lifecycle state because it controls authorization, workflow pausing, notification/UI, and allocation semantics. It is not an accountability status. Physical accountability remains movement/incident-derived.

## 5. Approval workflow

```mermaid
flowchart TD
    A[Current linked-equipment parallel stage] --> B[Each authorized owner reviews its complete rows]
    B --> C{All required reviewers finished?}
    C -- No --> B
    C -- Yes, no rejection --> D[Advance existing route]
    C -- Yes, one or more rejected --> E[Finalize one consolidated cycle]
    E --> F[Awaiting Requester Decision]
    F --> G{Original requester decision}
    G -- Continue --> H[Keep canonical reference; preserve rejected rows as Excluded]
    H --> I[Revalidate schedule, priority, conflicts and Active equipment]
    I --> J[Generate new document versions; increment revision and workflow round]
    J --> K[Rebuild route and require all applicable approvals afresh]
    G -- Cancel --> L{Any outstanding custody?}
    L -- Yes --> M[Reject cancellation; accountability remains enforceable]
    L -- No --> N[Cancel parent and child; release unissued holds]
```

Each reviewer action uses the existing password confirmation, consent, document hashes, approval action, immutable version evidence, optimistic version, idempotency, transaction, and audit mechanisms. A reviewer who rejects any owned row records a stage decision that means â€œitem review completed with rejectionâ€; stage completion must count completed reviewers without treating the overall request as approved. Advancement is a separate condition: all reviewers completed **and** no rejected item.

## 6. Transaction and concurrency rules

- Lock in deterministic order: canonical request, linked child, cycle, requester/actor, affected items, resources, current route evidence, then availability competitors.
- Reject stale request version, workflow round, document version, stage, ownership, or duplicate idempotency key.
- A complete allocation row is the atomic decision unit; never update requested quantity to express rejection.
- Mark a rejected, unissued row Excluded in the same transaction that records its immutable rejection decision. Never exclude a row with released custody.
- Finalize the cycle only once after all current parallel reviewers finish. Enforce one requester decision with the unique cycle constraint.
- Insert the single database notification and set `notified_at` inside the Awaiting transaction. The unique cycle FK prevents duplicates; insertion failure rolls back Awaiting and a retry repeats the locked finalization safely.
- Continue and Cancel both lock the cycle and canonical request. Continue performs all revalidation, document creation, round/revision increment, route snapshot, events, audit, and status changes atomically. Cancel fails if any linked/standalone relevant item has outstanding custody.
- Passwords are validated in memory with the existing Laravel hash mechanism, then discarded. Only the confirmation text/version and successful `reauthenticated_at` are evidence.
- An authorized whole-request reject or return-for-revision action invalidating a Collecting cycle changes it to Terminated in the same transaction and records the cause/action. Future authorized cancellation/revocation implementations must use the same termination operation. Awaiting suppresses ordinary approval actions; requester Continue/Cancel resolves it normally. Terminated cycles reject stale reviewer/requester actions, release the generated unresolved key, preserve every item decision, and never fabricate a requester decision.

## 7. Notification and requester UI

Reuse Laravel database notifications only. The notification payload contains cycle ID, request reference, Facility name and interval, each rejected equipment name/quantity/office/reason, remaining Active equipment, and a route to the decision screen. A unique `notifications.requester_decision_cycle_id` prevents duplicates. Existing unread/read behavior is retained. It must not claim email or push delivery, and Phase 8A adds no reminders, jobs, or escalation.

The requester detail page shows an Awaiting Requester Decision banner, original-versus-revised comparison, removed equipment, rejection reasons and officers, earlier approval history, workflow round/revision badge, remaining eligible equipment, and exactly two actions: Continue without rejected equipment or Cancel entire reservation. Both actions require confirmation, current optimistic version, and authenticated ownership. The office view shows collection progress but cannot decide for the requester. Multiple rejections in the same stage/round appear in one cycle and one notification.

After Continue, comparison UI must identify unchanged request information and removed rows, but every applicable reviewer must explicitly approve the new versions. Previous signatures remain visible historical evidence and are never copied to the new document versions.

## 8. Inventory, availability, and Phase 8 issuance integration

Every active-reservation calculation must ignore `request_items.fulfillment_status = 'Excluded'`. This affects exact availability previews, monthly calendars, submission/revision checks, resource summaries/deactivation safeguards, and Phase 8 release eligibility. Facility allocation and Active remaining equipment continue to block under existing rules while Awaiting; rejected rows stop consuming inventory as soon as their exclusion transaction commits.

Phase 8 release must additionally require `fulfillment_status = 'Active'`, no item-level rejection in the effective history, canonical and linked statuses Approved, current office ownership, and all existing timing/inventory/conflict/priority checks. Direct POST enforcement is mandatory. Returns remain allowed after successful issuance even if a later parent lifecycle action occurs; however, this design prevents rejection/cancellation once custody exists.

## 9. Existing-data compatibility and backfill

- Add `fulfillment_status` with default Active, then explicitly backfill every existing item to Active. No accepted historical item is inferred Rejected because the current schema has no item-level rejection evidence.
- Existing requests retain their statuses, revision numbers, workflow rounds, approvals, movements, incidents, and document versions unchanged.
- New tables begin empty. No synthetic decision history is created.
- Run read-only pre/post counts and quantity invariants. Verify every request item remains Active and every movement/incident FK/count is unchanged before enabling new code.
- Standalone Equipment, Facility-only, linked, Approved, Rejected, movement/incident, approval, signature, document, request-event, and audit rows remain valid. The nullable notification-cycle FK leaves existing notifications unchanged. No legacy row receives a fabricated item decision or cycle.

## 10. Migration, rollback, and backup

Use additive migrations only, after separate implementation/schema approval. Before migration, create and verify a restorable, credential-protected MySQL backup of the application database plus a schema-only dump; record checksums and table counts without committing credentials or dumps. Rehearse on the isolated testing database first.

Migration order: create cycles including termination evidence; add the nullable unique notification-cycle FK; create item decisions with composite exclusion evidence; alter request items and add the composite exclusion FK; create requester decisions; create decision/document join; replace the request-status CHECK in one ALTER while preserving every existing allowed value and adding Awaiting; verify legacy defaults; then deploy code behind an application-safe maintenance boundary. Rollback is safe only before Phase 8A evidence exists. Once decisions exist, a normal `down()` must fail closed or require an explicitly approved archival/export procedure; silently dropping immutable approval/requester evidence is prohibited.

## 11. Expiration and advance-notice policy

No response deadline or automatic cancellation is introduced. The request remains Awaiting with evidence intact. The exact server boundary for **allocation expiry** is `now >= ends_at`, evaluated in `config('reservations.timezone')` (currently Asia/Manila). At that boundary the Facility and remaining Active unissued equipment cease blocking availability; status is not automatically changed. Unscoped inventory summaries must apply the same boundary so a historical Awaiting row does not reserve stock forever.

For **Continue**, the owner-approved boundary requires server time to be strictly before `starts_at`. At `now >= starts_at`, Continue is blocked because a fresh approval round cannot validly authorize the original interval, even though the allocation remains protected through `ends_at`. At `now >= ends_at`, applicable holds expire without changing Awaiting status or deleting evidence. Cancel remains allowed after either boundary when no physical equipment custody is outstanding; continuation then requires a separate authorized rescheduling/revision process.

Continue retains the unchanged submitted schedule. It rechecks the start boundary, operating hours, current facility/equipment availability, strict conflicts, active resources, and priority blocks, but a fresh approval round alone does **not** make the unchanged schedule a new booking and does not impose a new four-calendar-day minimum after approval delays. Actual rescheduling is separate and must rerun the centralized notice rule: `today` to proposed start must be at least four calendar days in the configured timezone, there is no maximum horizon, and 4â€“7 days is guidance. The existing exception is only an authenticated COMLAB/ISSO Institutional Priority **schedule-block** operation; Phase 8A requester actions cannot set or expand that exemption.

## 12. Affected modules and minimal implementation sequence

Expected areas (names provisional):

1. additive migration(s), new models/relations for cycles, item decisions, requester decisions and decision documents;
2. request status support and all blocking/allocation queries;
3. approval service/controller/form request to capture office-scoped whole-row item decisions and finalize a parallel cycle;
4. requester-decision service, policy/form request/controller/routes;
5. document snapshot/version and workflow-route rebuild integration;
6. database notification class and requester/office decision UI;
7. Phase 8 service hard block for Excluded/rejected items;
8. request details, approval history, reports, filters, navigation, and audit presentation;
9. targeted tests, then complete regression and owner acceptance.

Implement schema first only after backup and approval; then models/query filters; rejection collection; consolidated notification; requester Continue/Cancel; issuance defense; UI; tests. Do not mix this work into the accepted Phase 8 checkpoint.

Expected implementation paths (provisional names, to be created/modified only after authorization):

- `database/migrations/<timestamp>_add_phase_8a_linked_equipment_decisions.php`
- `app/Models/RequesterDecisionCycle.php`, `RequestItemDecision.php`, `RequesterDecision.php`, and `RequesterDecisionDocumentVersion.php`
- existing `app/Models/Request.php`, `RequestItem.php`, `Notification.php`, and `User.php`
- `app/Support/RequestStatus.php` and `ReservationTimePolicy.php`
- existing `app/Services/RequestApprovalService.php`, `RequestWorkflowService.php`, `RequestDocumentService.php`, `AvailabilityService.php`, `AvailabilityMonthService.php`, `ResourceManagementService.php`, and `EquipmentAccountabilityService.php`
- new `app/Services/RequesterDecisionService.php`
- new `app/Http/Requests/RecordLinkedEquipmentDecisionsRequest.php` and `ResolveRequesterDecisionRequest.php`
- existing `app/Http/Controllers/ApprovalController.php` and `RequestController.php`, plus new `RequesterDecisionController.php`
- `app/Notifications/LinkedEquipmentRejected.php` using the database channel only
- `routes/web.php`
- existing approval/request detail and history Blade views plus `resources/views/requests/requester-decision.blade.php`
- targeted `tests/Feature/Phase8ALinkedEquipmentDecisionTest.php`, `Phase8ARequesterDecisionTest.php`, `Phase8AConcurrencyTest.php`, and affected Phase 5â€“8 regression tests
- the Phase 8A implementation report, development progress, decision log, and schema documentation after implementation acceptance.

## 13. Automated and manual acceptance plan

Automated tests must cover: per-office visibility and direct POST denial; complete-row-only rejection/reason; mixed approvals/rejections across multiple parallel owners in either order; one cycle/notification; no stage advancement after rejection; Awaiting status and blocking semantics; rejected inventory release; remaining allocation/facility retention; excluded-row permanence across new rounds; Continue requester ownership, idempotency, stale version, revalidation failure rollback, new snapshots/round/route, fresh all-authority approvals, and facility-only continuation; Cancel ownership, no-custody requirement, allocation release and evidence preservation; parent rejection/cancellation/revocation enforcement; Phase 8 direct issuance denial for rejected/excluded/Awaiting/parent-rejected items; existing returns/accountability survival; concurrent final-review and requester decisions; notification retry; migrations/backfill/constraints; and full regression.

Manual acceptance must verify requester and every participating office screen, consolidated wording/data/link, original-versus-revised comparison, prior signature history, workflow badges, remaining/excluded inventory in calendars and office pages, fresh approver notifications, cross-office and administrator restrictions, keyboard/responsive behavior, and Phase 8 release/return pages. Passing backend tests does not establish frontend accessibility.

Simplified owner run:

1. Submit one Facility request with linked rows from at least two owner offices; approve one row and reject two rows with distinct reasons in either reviewer order.
2. Confirm all current-stage reviewers can finish, no later stage advances, exactly one unread notification appears, and the request becomes Awaiting only after the stage is complete.
3. Confirm rejected rows remain visible but disappear from availability/issuance, while the Facility and remaining eligible equipment stay held.
4. As anyone except the original requester, attempt both decision routes and direct POSTs; confirm denial. As requester, confirm wrong password, stale version, duplicate key, and replay fail without state changes.
5. Continue with the correct password. Confirm automatic revised snapshots/comparison, permanent exclusions, new revision/round/route, fresh approvals, historical signatures, and facility-only behavior when all rows were rejected.
6. Repeat and choose Cancel; confirm parent/child cancellation and hold release. Confirm cancellation is denied when custody is outstanding.
7. Pass the original start/end boundaries; confirm Continue is blocked at the approved boundary, Awaiting history persists, expired holds no longer block after end, and cancellation remains possible without custody.
8. Confirm no email/push/reminder is claimed, notification read state works, and accepted Phase 8 release/return/history behavior still passes on desktop, keyboard, and responsive layouts.

## 14. Migration safety procedure for Laragon/MySQL

This is a proposed procedure, not an executed command record. MySQL DDL implicitly commits; neither a SQL `START TRANSACTION` nor Laravel migration transaction guarantees rollback of these schema changes.

1. Put the application in an approved maintenance window and prevent writers. From the application root, verify `php artisan about`, `php artisan db:show --database=mysql`, and an authenticated read-only `SELECT DATABASE()` all identify the intended application database. Stop if the name is `dwcc_space_pass_testing`, blank, unexpected, or credentials resolve differently from the application connection.
2. Create a backup directory outside the repository, for example `<backup-directory-outside-repository>`. Use a timestamped name produced by PowerShell, not a hardcoded overwrite. Invoke Laragon's `<Laragon-MySQL-installation>\bin\mysqldump.exe` with `--single-transaction --routines --triggers --events --hex-blob --set-gtid-purged=OFF --result-file=<timestamped-file>` and obtain credentials interactively or from an approved protected option file; never place a password in shell history or this repository.
3. Verify a nonzero dump, compute `Get-FileHash -Algorithm SHA256`, inspect the dump for its database/table headers, and run `mysqlcheck` read-only against the source. A usable-backup claim requires restoring the dump into a newly created isolated validation database and comparing table counts/key invariantsâ€”not merely checking file existence.
4. Copy the application schema/data only into that isolated validation database. Configure the validation command through a temporary process-scoped connection or separate approved testing configuration; do not modify `.env`. Verify `SELECT DATABASE()` equals the isolated name before any migration. Never use `migrate:fresh`, reset, truncate, or seed against the application database.
5. Rehearse the additive migration on the isolated copy. Validate MySQL 8 CHECK enforcement, generated-column unique behavior, FKs/indexes, legacy rows defaulting Active, all row counts, quantity equations, document/signature relations, and full tests. Exercise a forced failure after each DDL step because preceding DDL may already be committed.
6. For the approved production-like run, take a second immediately pre-change backup and fingerprints, verify the effective database again, then execute one reviewed additive migration. Record each completed DDL step. Do not deploy application code that writes new states before the schema is ready; use an approved maintenance boundary to avoid mixed-version writers.
7. Verify new tables/columns/constraints through `information_schema`, zero new decision rows, all legacy items Active, unchanged request/movement/incident/document/approval counts, custody equations, application read paths, and targeted smoke tests. Remove maintenance mode only after verification.
8. If a step fails, stop writers and inspect which DDL statements committed. Do not blindly run `down()`. If no Phase 8A evidence exists, apply a reviewed compensating migration in reverse dependency order or restore the verified backup into a separately prepared recovery database and switch only after validation. Once decision evidence exists, destructive rollback requires explicit owner-approved export/archive and recovery planning.

## 15. Final policy disposition and remaining technical risks

All Phase 8A business-policy decisions are finalized. The owner expressly approved blocking Continue at `now >= starts_at`, expiring applicable holds at `now >= ends_at`, retaining unanswered requests in Awaiting Requester Decision without automatic cancellation, and permitting Cancel after either boundary only when no physical custody remains outstanding. Every boundary uses the configured reservation timezone, currently Asia/Manila.

No owner policy decision remains open for schema review. Implementation risks that still require careful verificationâ€”but not new policyâ€”are MySQL DDL implicit commits, generated-column unique behavior, deterministic concurrent reviewer finalization, notification retry races, availability-query coverage, and mixed-version deployment safety. These are addressed by the backup, isolated rehearsal, locking, constraint, and test plans above.
