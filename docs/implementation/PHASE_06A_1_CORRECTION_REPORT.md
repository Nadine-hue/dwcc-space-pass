# Phase 6A.1 Correction and Verification Report

## Corrections

- Equipment fixtures now preserve explicit total and permanent-unavailable quantities. The 10 total/1 permanent/4 temporary/3 reserved case correctly reports 2 date-specific units.
- Equipment availability is fail-closed: inactive, wrong-kind, malformed-interval, and integrity-conflicted results report `reservable=false` and `available=0` while retaining diagnostics.
- Self-exclusion now requires an actor-authorized `ReservationEditContext`; arbitrary request IDs cannot exclude another request or physical obligations.
- Existing malformed blocking intervals produce explicit safe conflicts instead of being skipped.
- Linked child status and intervals are authoritative for equipment obligations through the Facility parent. Resource deactivation and unavailability checks use effective parent status.
- Resource locks require an active transaction. Availability reads use fresh locking reads after resource locks, preserving current committed visibility under MySQL `REPEATABLE-READ`.
- Added committed-fixture, separate-process MySQL concurrency verification with bounded synchronization and cleanup.

## Verification

- Focused availability and concurrency suites: 9 tests, 105 assertions — passed.
- Phase 5 regression suite: 16 tests, 125 assertions — passed.
- Full isolated suite: 64 tests, 504 assertions — passed.
- PHP lint, Blade cache, problem checks, and `git diff --check` passed.
- MySQL isolation: `REPEATABLE-READ`.
- Testing connection: `dwcc_space_pass_testing`; workers independently verified the actual database.

## Database integrity

The application baseline before and after testing remained: 11 users, 32 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 1 unavailability, 0 requests, 0 request items, and 0 schedule blocks. Credential-free fingerprints for users, assignments, resources, and unavailability matched before and after. No application migrations, seeders, resets, or records were executed.

## Concurrency scenarios

The worker harness passed facility allocation, equipment allocation, reservation versus temporary restriction, reservation versus quantity reduction, multi-resource rollback, deterministic lock ordering, and stale-snapshot regression. Each conflicting pair produced exactly one committed operation where applicable; rollback left no partial request. Workers used committed fixtures outside test transactions and exited cleanly.

## Limitations

This remains Phase 6A foundation work. Production request editing/submission, approvals, scheduling UI, issuance/return, notifications, and automatic expiration execution remain deferred. No Phase 6B implementation was added.
