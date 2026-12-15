# Database Test Plan

## Schema tests

- Import the reviewed SQL into a disposable MySQL 8.0.30 database.
- Verify all foreign keys, indexes, checks, unique keys, UTC datetime precision, and JSON columns.
- Confirm no production database or existing records are used.

## Feature and integrity tests

- Eight department and eleven role catalog completeness.
- Duplicate active Adviser/Dean assignment attempts.
- Facility strict overlap, adjacent endpoints, blocking statuses, and unavailable resources.
- Concurrent requests for the final facility slot.
- Concurrent equipment allocation and deterministic lock ordering.
- Parent/child linked request canonical allocation and no double counting.
- Every valid and invalid status transition.
- Duplicate and stale approval/signature actions.
- Wrong password, foreign signature version, changed document hash, and stale request version.
- Return-only accounting for approved quantities, legacy release-history compatibility, return, loss, damage, incidents, and unavailable balances.
- Scoped request, document, attachment, notification, report, and export access.
- Append-only audit and request-event history.

## Manual/visual tests

Database tests must be combined later with the handoff’s 338 functional cases, role/direct-HTTP checks, five viewport checks, keyboard checks, and source-screen comparisons. No tests are claimed as passed by this design phase.
