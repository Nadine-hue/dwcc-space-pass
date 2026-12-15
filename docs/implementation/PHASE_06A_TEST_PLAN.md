# Phase 6A Test Plan

All database tests must run sequentially by the main agent only against `dwcc_space_pass_testing`, with the fail-closed guard and actual `SELECT DATABASE()` verified first. The application database must remain read-only and unchanged.

## Focused coverage

Test half-open facility boundaries, active/inactive resources, blocking statuses, self-exclusion, current/future/expired restrictions, permanent/temporary/reserved/borrowed equipment obligations, combined sweep-line peaks, returned/lost arithmetic, standalone and linked child ownership, conflicting parent rows, all eleven statuses, Asia/Manila parsing, privacy-safe conflicts, and deterministic lock coordination.

## Concurrency

Real MySQL workers must verify resource-row locking and current committed reads using only the isolated testing database. Future Phase 6B integration must add concurrent facility submissions, equipment quantity conflicts, unavailability/reservation races, inventory reductions, optimistic versions, idempotency, and deterministic multi-resource lock ordering.

## Acceptance

Assertions must verify result meaning, conflict codes, and persisted isolated-test state. Reports must distinguish automated assertions from manual browser checks. No application migration, seeder, reset, or demonstration record is permitted.

Phase 6A.1 adds fail-closed result eligibility, authorized self-exclusion, malformed existing-interval handling, effective parent status, transaction-required locks, current-read behavior under REPEATABLE READ, committed-fixture worker tests, and the approved 10-unit/5-and-5 non-simultaneous peak regression.
