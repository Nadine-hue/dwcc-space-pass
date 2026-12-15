# Phase 6A Concurrency Verification

`ReservationLockCoordinator` locks all requested resource rows in ascending ID order. It is a coordination foundation; no reservation mutation workflow is enabled in Phase 6A.

Real MySQL verification must use only `dwcc_space_pass_testing`, confirm `SELECT DATABASE()` in each worker, acquire locks before re-reading committed state, and run sequentially as an orchestrated test. No application database connection or credential is permitted. Multi-resource request workflow locking remains a Phase 6B integration responsibility.

Current result: MySQL `REPEATABLE-READ` was confirmed. Seven committed-fixture worker scenarios passed using separate PHP processes and the restricted testing connection: facility allocation, equipment allocation, reservation versus restriction, reservation versus reduction, multi-resource rollback, deterministic lock ordering, and stale-snapshot revalidation. Workers independently verified `SELECT DATABASE()`, used explicit barriers with bounded timeouts, and were cleaned up. Final committed obligations never exceeded inventory.

Phase 6A.2 correction verification passed 1 concurrency test with 106 assertions, including linked-equipment stale-parent status. Rejections were checked by specific outcome codes rather than generic false results; the controlled rollback path inserted parent, child, and allocation fixtures before rolling back. The worker verifies the authenticated testing account and establishes the snapshot marker before waiting for the competing resource lock.
