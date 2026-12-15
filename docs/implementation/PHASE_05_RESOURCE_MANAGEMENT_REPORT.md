# Phase 5 Resource Management Report

## Scope

Phase 5 implements the approved Facility and Equipment management slice without a schema change. Technical Services/Service remains excluded. The existing 8 departments, 11 roles, five offices, resource fields, and resource-unavailability table were reused.

## Implemented

- Added owner-scoped resource overview, create, edit, activate/deactivate, and detail screens.
- Facility creation/editing is limited to COMLAB and ISSO owners.
- Equipment creation/editing is limited to COMLAB, ISSO, Properties Personnel, GS Supervisor, and ISSO Lights and Sounds.
- Office ownership is derived from the authenticated role and active office mapping. Client-supplied office, creator, and activation values are ignored.
- Added transactional quantity validation and canonical linked-pair inventory calculations for borrowed and reserved quantities. All request statuses count for outstanding borrowed units; Submitted, Pending Approval, and Approved count for unissued reservations. A parent representation is preferred when both parent/child rows exist, with a linked-child fallback when it is the only item row.
- Added retained, activatable/deactivatable Facility and Equipment unavailability periods with campus-timezone parsing, row locks, overlap/adjacency rules, and conservative request-conflict rejection.
- Added resource and unavailability audit events: `resource.created`, `resource.updated`, `resource.activated`, `resource.deactivated`, and corresponding `resource_unavailability.*` events, with actor/role/department snapshots.
- Added resource navigation for the approved management roles and system-administrator overview.

## Integrity and safety

No migration, seeder, application-database write, account modification, credential change, commit, or push was performed. Database tests ran sequentially through the fail-closed guard. The effective connection was MySQL and `SELECT DATABASE()` returned exactly `dwcc_space_pass_testing`; the restricted test account was denied access to the application, validation, and recovery databases.

Application baseline before and after testing was unchanged: 11 users, 23 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, and 10 migrations.

## Correction safeguards

- Resource code/category validation matches the schema at 80/150 characters; unsigned integer fields are bounded to 4,294,967,295.
- Update forms require complete kind-specific fields and preserve immutable kind/office ownership.
- Deactivation is rejected when borrowed, reserved, or blocking request obligations exist. Resources and request statuses are never deleted or silently changed.
- Active temporary unavailability uses a sweep-line peak-overlap check. Adjacent periods are allowed; conflicting active periods and request-overlapping periods are rejected.
- Facility unavailability is one unit and is exposed on the facility detail screen. Permanent unavailable quantity and temporary period commitments are counted separately and never silently collapsed.

## Limitations

Issuance/return workflows, the complete Phase 6 scheduling engine, external booking coverage, and institutional policy for reservation conflicts remain future work. The current conservative safeguard rejects conflicting mutations rather than cancelling or revoking requests. The approved facility management reference specifies name, owner, capacity, and description; it does not require a separate facility-location field, and the existing schema has no such field.

## Manual verification

Log in as each owner role and verify that the Resource Management link shows only its owner office. Create and edit a Facility as COMLAB/ISSO, create and edit Equipment for each of the five owner roles, attempt a cross-office URL and tampered form submission, add and deactivate an unavailability period, and confirm inactive resources remain visible as inactive rather than deleted. Verify system administrators can view the overview but cannot create or edit owner resources.
