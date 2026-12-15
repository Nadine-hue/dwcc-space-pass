# Phase 6A Requirements Reconciliation

The approved Phase 6A contract is Facility/Equipment availability foundations only, using the existing schema and preserving current application records. Technical Services and Service resources are not reintroduced.

## Confirmed decisions

- Asia/Manila normalized half-open intervals.
- Blocking statuses are Submitted, Pending Approval, and Approved.
- Submitted/Pending Approval may become expiration-eligible at or after scheduled end; Approved does not automatically expire.
- Linked Equipment child ownership is exclusive. Parent-owned Equipment rows are integrity conflicts, not a competing canonical representation.
- Temporary unavailability and reserved-unissued quantities use one combined simultaneous peak.
- Institutional booking conflicts are rejected conservatively; no displacement/cancel/revoke behavior is implemented.
- Results expose privacy-safe messages and no requester/private workflow data.
- Self-exclusion is represented only by an actor-authorized `ReservationEditContext`, which resolves the parent/child group and never excludes borrowed obligations, schedule blocks, or restrictions.
- Inactive, wrong-kind, invalid-interval, and integrity-conflicted equipment results are diagnostics only: `reservable=false` and `available=0`.

## Current baseline

Read-only application baseline: database `dwcc_space_pass`; 11 users; 32 audit events; 2 personnel assignments; 8 departments; 11 roles; 5 offices; 10 migrations; 2 resources; 0 requests; 0 request items; 1 resource unavailability; 0 schedule blocks. The two newest audit events are preserved manual browser verification activation/deactivation events.

## Schema limitation

The existing schema has no request-item-specific interval, so equipment allocation intervals are derived from the standalone request or linked Facility parent. No migration or data conversion is authorized. Request workflow writes, schedule-block writes, automatic expiration execution, and Phase 6B remain deferred.

MySQL uses `REPEATABLE-READ`; authoritative availability reads in active transactions use fresh locking reads after deterministic resource locks.
