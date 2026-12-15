# Data Integrity and Concurrency

## Database-enforced rules

- Unique department, role, office, resource, user-email, request-reference, document-version, request-item, and setting keys.
- Positive quantities and valid movement types.
- `ends_at > starts_at` for timed records.
- Request item return plus loss cannot exceed released quantity.
- Foreign-key existence and restricted historical deletion.
- Canonical status vocabulary through MySQL CHECK constraints plus Laravel transition constants.

MySQL cannot express the active Adviser/Dean-per-department rule with a portable partial unique index. Laravel must lock the department row, verify active assignments, write the assignment, and enforce a reviewed supporting strategy if needed.

## Laravel transaction rules

Availability and approval services must:

1. Validate authorization and current request version.
2. Lock the request and then referenced facilities/resources in deterministic ascending-ID order.
3. Re-read status, active flags, intervals, stock, stage, and document versions.
4. Apply strict overlap and exclusive-child stock calculations; parent-owned equipment rows are integrity conflicts, not a hybrid canonical source.
5. Write request, items, approval/movement/event/audit rows atomically.
6. Store an idempotency key and reject a repeated or stale action.
7. Dispatch notifications only after commit.

Adjacent facility endpoints are allowed because overlap uses strict inequalities. Draft, returned, rejected, appeal-pending, cancelled, revoked, expired, and completed records do not block facility availability under the current source rule.

## Evidence integrity

Approval actions store reauthentication time, consent text version/snapshot, stage, request version, actor, and outcome. Signed-document rows bind immutable document and signature versions by SHA-256. Historical actor snapshots are never updated by profile changes.

## Unresolved behavior

The schema can record invalidation, supersession, repair, closure, delivery status, and completion decisions, but does not choose institutional policy for them. Those decisions must be approved before corresponding services are implemented.
# Phase 6A availability implementation note

The implemented Phase 6A reader uses the existing schema without migration. Reservation intervals are Asia/Manila normalized and half-open. Equipment obligations use exclusive linked-child ownership: a Facility parent owns facility context, while its Equipment child owns equipment items and movements. Parent-owned equipment rows are integrity conflicts. Date-specific equipment availability deducts permanent unavailable, outstanding movement-derived borrowed, and one combined temporary/reserved simultaneous peak. Resource mutation workflows must lock resources in ascending ID order and recheck committed state before writes; the Phase 6A lock coordinator is a foundation only.
