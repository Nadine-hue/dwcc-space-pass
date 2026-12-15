# Phase 6A Availability Engine Design

## Approved scope

Phase 6A provides read-only availability foundations only. It does not implement request submission, approval, signatures, issuance, returns, notifications, schedulers, migrations, or Phase 6B.

## Intervals and status

`ReservationInterval` normalizes values to Asia/Manila and uses half-open overlap: `existing.start < candidate.end && existing.end > candidate.start`. Equal endpoints are adjacent. Facility conflicts read active blocking requests (`Submitted`, `Pending Approval`, `Approved`), active `resource_unavailability`, and active institutional `schedule_blocks`; conflicts are rejected without displacement. Submitted and Pending Approval are eligible for future end-time expiration; Approved is not automatically expired and no scheduler is activated.

## Equipment calculation

The structured result includes total, permanent unavailable, outstanding borrowed, temporary peak, reserved peak, combined peak, recorded balance, date-specific available, and privacy-safe conflicts. The date-specific formula is:

```text
max(0, total - permanent_unavailable - outstanding_borrowed - combined_peak)
```

`combined_peak` is one sweep-line peak over overlapping temporary unavailability and reserved-unissued obligations, so simultaneous quantities are deducted once. Borrowed is movement-derived (`released - returned - lost`) across statuses and dates. Reserved is `max(requested - released, 0)` only for blocking requests whose effective interval overlaps the candidate. The existing recorded balance remains a conservative summary and is not date-specific availability.

## Linked equipment ownership

Approved decision: exclusive child ownership (Option A). A Facility parent owns facility reservation context, event, shared approval workflow, and tracking. Its linked Equipment child exclusively owns equipment items, movements, incidents, and quantities. Standalone Equipment requests own their own items. Child status and interval are derived from the parent. Facility-parent equipment items are legacy/inconsistent representations: they are reported as integrity conflicts and are not silently canonicalized, deleted, or discarded. Authorized self-exclusion excludes the reservation hold for the parent/child group only; borrowed physical obligations remain counted.

## External bookings and concurrency

`schedule_blocks` is read as the existing institutional-booking source; `resource_unavailability` remains operational downtime. A record must have one source of truth. Future mutation workflows must lock resources in ascending ID order, read current committed state after the lock, revalidate, mutate, audit, and commit atomically. `ReservationLockCoordinator` requires an active transaction. Availability queries use locking reads inside a transaction so MySQL REPEATABLE READ snapshots do not permit stale revalidation.

## Schema and limits

No schema change is required or made. Current allocation intervals use the request or linked parent interval because request-item-specific intervals do not exist. Institutional priority/displacement, external booking writes, automatic expiration execution, and request workflow integration remain deferred. Self-exclusion requires an actor-authorized `ReservationEditContext`; arbitrary request IDs are not accepted.
