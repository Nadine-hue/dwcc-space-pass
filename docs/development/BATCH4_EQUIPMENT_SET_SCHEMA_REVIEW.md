# Batch 4 equipment set schema review

**Status: final schema approved by owner; additive migration applied to the authorized local demo database after a verified private backup.**

This document reconciles the approved bulk set and individual management requirements with the current Laravel schema and the provisional requirements in `reference/developer-handoff/DATABASE_REQUIREMENTS.md`. The live schema was inspected on MySQL 8.0.46 in `dwcc_space_pass_fresh`. The owner approved the exact two-column extension and pair check on 2026-12-14. The approved migration was applied to the authorized local demo database after creating and verifying a private backup.

## Existing schema verified

| Table | Relevant current columns | Keys and purpose |
| --- | --- | --- |
| `resources` | `id`, `office_id`, `kind`, `recording_method`, `is_set`, `borrow_mode`, `total_quantity`, `unavailable_quantity`, `active` | Parent catalog and canonical stock owner; office/resource restrictions and existing request availability. |
| `equipment_set_instances` | `id BIGINT UNSIGNED`, `resource_id BIGINT UNSIGNED NOT NULL`, `set_name VARCHAR(150) NULL`, `serial_number VARCHAR(150) NULL`, `manufacturer_name VARCHAR(150) NULL`, `normalized_serial VARCHAR(150) NULL`, `brand VARCHAR(150) NULL`, `model VARCHAR(150) NULL`, `accountable_person_name VARCHAR(255) NULL`, `date_purchased DATE NULL`, `date_deployed DATE NULL`, `technical_specifications JSON NULL`, `photo_path VARCHAR(255) NULL`, `condition VARCHAR(30) NOT NULL DEFAULT 'Good'`, `active TINYINT(1) NOT NULL DEFAULT 1`, timestamps | PK `id`; FK `resource_id → resources.id ON DELETE RESTRICT`; index `(resource_id, active)` and serial lookup `(manufacturer_name, normalized_serial)`. `active` is the existing individual deactivation/reactivation state. |
| `equipment_set_components` | `id`, `set_instance_id`, `component_type`, serial/manufacturer/normalized serial, `brand`, `model`, `property_code`, accountable person, dates, JSON specifications, photo, `condition`, `active`, timestamps | PK `id`; FK `set_instance_id → equipment_set_instances.id ON DELETE RESTRICT`; unique `(manufacturer_name, normalized_serial)`; index `(set_instance_id, active)`. Components are not requestable inventory. |
| `equipment_property_codes` | `id`, `code`, `normalized_code`, nullable owner IDs `resource_id`, `set_instance_id`, `component_id`, `active`, timestamps | Unique `code` and `normalized_code`; owner FKs to parent, set or component; migration check requires exactly one owner. Stores official property codes; generated internal identifiers must not be inserted here. |
| `equipment_serial_numbers` | `id`, `serial_number`, `normalized_serial`, `manufacturer_key`, nullable owner IDs `resource_serial_id`, `set_instance_id`, `component_id`, `active`, timestamps | Unique `(manufacturer_key, normalized_serial)`; owner FKs and exactly-one-owner check. Use only for actual manufacturer serials. |
| `request_items` | `id`, `request_id`, `resource_id`, `requested_quantity`, `released_quantity`, `returned_quantity`, `lost_quantity`, condition and fulfillment fields | Unique `(request_id, resource_id)`; FKs to request/resource. Quantities represent capacity and accountability, not named set assignments. |
| `equipment_movements` | `id`, `request_item_id`, `resource_id`, `actor_id`, `type`, `quantity`, `item_condition`, `remarks TEXT`, `occurred_at DATETIME(6)`, idempotency and recovery fields | FKs to request item/resource/actor; `(request_item_id, occurred_at)` index; actor/idempotency unique. Existing code stores physical set IDs in JSON `remarks` for per-request movement history. |
| `audit_events` | `id`, actor and role snapshots, `action`, `auditable_type`, `auditable_id`, `outcome`, `details JSON`, correlation ID, `occurred_at` | Polymorphic auditable reference with index `(auditable_type, auditable_id)`. A set action can target `App\\Models\\EquipmentSetInstance` and its ID and retain before/after/reason details. There is no FK for the polymorphic target. |

The database has existing seed and operational rows. All proposed columns below are nullable and leave those rows unchanged on an additive migration.

The implementation stores generated internal labels in the existing `equipment_set_instances.technical_specifications` JSON at `internal_identifier`. It does not create a property-code or manufacturer-serial row for a generated label, and it preserves unrelated JSON keys.

## Proposed minimal set lifecycle extension

Only `equipment_set_instances` requires new fields for the approved temporary-unavailability workflow. Keep existing `active` for permanent deactivation/reactivation and `condition` for physical condition. Do not overload either field with temporary status.

| Column | Type | Null/default | Meaning |
| --- | --- | --- | --- |
| `temporary_unavailability_reason` | `VARCHAR(255)` | NULL, no default | Current nonblank reason supplied by the authorized custodian; suggested entries include Repair, Preventive maintenance, Inspection, Troubleshooting, or Other with an explanation. |
| `temporarily_unavailable_at` | `DATETIME(6)` | NULL, no default | Server timestamp when the current temporary block began. Non-NULL means temporarily unavailable. |

Add a check constraint requiring these two values to be both NULL or both non-NULL. Restoration clears both values in the current row; append-only `audit_events` preserve mark/restore actions, actor, timestamp and reason. Audit actions target the set using `auditable_type` plus `auditable_id`, and `details` records the old/new temporary state. Existing `active` remains false for deactivated sets and is never changed by marking/restoring temporary unavailability. A deactivated set may retain a temporary block; reactivation will therefore not silently restore availability.

No additional index is proposed yet. Resource manager set lists are scoped by `resource_id`; their status filters can use the existing `(resource_id, active)` index and reason/timestamp fields. Add or extend an index only if measured query plans show a need.

## Allocation and movement identity review

The existing quantity workflow is appropriate for schedule-specific capacity reservation: `request_items.requested_quantity` and the canonical resource lock prevent requests from reserving more units than available. Individual set identities are selected at the existing physical allocation/release step and stored in the associated `equipment_movements.remarks` JSON. Returns reference those identities in later movement rows. This preserves history and requires no allocation table for the approved allocate-at-release behavior.

The current implementation is **not yet sufficient to prevent cross-request double allocation**: `EquipmentAccountabilityService::validateIdentities()` only reconstructs outstanding identities for the same `request_item_id`, and the current path does not lock the selected set rows. Before enabling operational allocation/release for individually tracked sets, the implementation must:

1. Lock the stable parent `resources` row, then lock selected set rows in ascending ID order inside the same transaction. All release, return, recovery, and set/component lifecycle mutations use that parent lock.
2. Recheck each set is active, not temporarily unavailable, condition/component eligible, and belongs to the requested parent and assigned facility rules.
3. Search movement histories across all request items for that resource and derive each selected set's outstanding custody from release/return/loss/recovery/never-collected records. Reject a second active assignment, including concurrent attempts serialized by the parent and set-row locks.
4. Write movement identity, quantity balance, request event and audit evidence atomically; never overwrite historical movement remarks.

This makes `equipment_movements` the append-only allocation/release/return identity ledger without introducing a second allocation store. It depends on all identity-changing operations following the same lock protocol and on legacy movement JSON being parsed defensively. If a future workflow assigns specific identities at reservation approval rather than at release, the present movement ledger cannot represent that pending assignment; that would require a separately reviewed relational allocation structure. The current approved direction assigns/confirms physical identities through the existing allocation/release workflow, so no such table is proposed.

## ERD (existing plus proposed fields)

```mermaid
erDiagram
    RESOURCES ||--o{ EQUIPMENT_SET_INSTANCES : contains
    EQUIPMENT_SET_INSTANCES ||--o{ EQUIPMENT_SET_COMPONENTS : contains
    RESOURCES ||--o{ REQUEST_ITEMS : canonical_inventory
    REQUESTS ||--o{ REQUEST_ITEMS : requests
    REQUEST_ITEMS ||--o{ EQUIPMENT_MOVEMENTS : movement_history
    RESOURCES ||--o{ EQUIPMENT_MOVEMENTS : stock_owner
    USERS ||--o{ EQUIPMENT_MOVEMENTS : actor
    USERS ||--o{ AUDIT_EVENTS : actor
    EQUIPMENT_SET_INSTANCES ||--o{ AUDIT_EVENTS : polymorphic_audit_target
    EQUIPMENT_SET_INSTANCES ||--o| EQUIPMENT_PROPERTY_CODES : optional_set_code
    EQUIPMENT_SET_COMPONENTS ||--o| EQUIPMENT_PROPERTY_CODES : optional_component_code
    EQUIPMENT_SET_INSTANCES ||--o{ EQUIPMENT_MOVEMENTS : set_ids_in_remarks_json

    RESOURCES {
        bigint id PK
        unsigned_int total_quantity
        unsigned_int unavailable_quantity
        boolean active
    }
    EQUIPMENT_SET_INSTANCES {
        bigint id PK
        bigint resource_id FK
        varchar set_name
        varchar serial_number
        varchar condition
        boolean active
        varchar temporary_unavailability_reason "proposed nullable"
        datetime6 temporarily_unavailable_at "proposed nullable"
    }
    EQUIPMENT_SET_COMPONENTS {
        bigint id PK
        bigint set_instance_id FK
        varchar component_type
        varchar condition
        boolean active
    }
    REQUESTS {
        bigint id PK
    }
    REQUEST_ITEMS {
        bigint id PK
        bigint request_id FK
        bigint resource_id FK
        unsigned_int requested_quantity
        unsigned_int released_quantity
        unsigned_int returned_quantity
        unsigned_int lost_quantity
    }
    EQUIPMENT_MOVEMENTS {
        bigint id PK
        bigint request_item_id FK
        bigint resource_id FK
        unsigned_int quantity
        text remarks "set identities retained in JSON"
    }
    AUDIT_EVENTS {
        bigint id PK
        varchar auditable_type "EquipmentSetInstance class"
        bigint auditable_id "set id"
        json details
    }
```

The dashed/JSON set-to-movement identity is not a database FK. Correctness relies on the transaction lock and global outstanding-identity check described above.

## Constraints and indexes

- Retain the current PK/FK/restrict-delete rules and all existing unique serial/property-code registries.
- Add a pair-consistency `CHECK` on `(temporary_unavailability_reason, temporarily_unavailable_at)`.
- No new unique constraint is needed for internal generated labels because they are display identifiers, not official property codes. The generator must check collisions against parent/set/component identifiers before rendering and again server-side before persistence; persistent official codes and serials continue using their existing normalized unique registries.
- No allocation table or set FK on `equipment_movements` is proposed for allocate-at-release; movement identity remains in JSON under the verified lock protocol. Do not claim database-enforced referential integrity for those JSON IDs.

## Migration and rollback strategy (proposal only)

1. Migration `database/migrations/2026_12_14_120000_add_temporary_unavailability_to_equipment_sets.php` adds the two nullable columns and named pair-consistency check to `equipment_set_instances`. It rejects non-MySQL and MySQL older than 8.0.16. Do not edit or delete earlier migrations.
2. Existing rows naturally read as not temporarily unavailable because both fields are NULL. No seed, backfill, demo-data update, or default status rewrite is required.
3. The migration was applied only after the owner authorized `dwcc_space_pass_fresh` and a private backup was verified. Code protects both status actions with the parent resource lock, then the set row lock, scoped office policy, trimmed nonblank reason validation, reservation balance revalidation, and one audit insert in the same transaction.
4. The down migration preview was inspected and contains only the new check and these two columns. It was not executed. Rollback after the new workflow has been used would discard current temporary state; therefore operational rollback requires first restoring/recording that state or an explicit owner decision. Historical audit rows remain append-only.
5. Do not execute this migration against `dwcc_space_pass_fresh`; use a reviewed isolated testing database for migration verification.

## Availability and compatibility impact

- Total recorded sets remain parent `resources.total_quantity`; components remain non-borrowable.
- A usable set is active, has no current temporary block, has acceptable set condition, and satisfies the existing required desktop-component completeness checks.
- Parent availability must derive usable set capacity once, then apply existing reservation, borrowed, permanent unavailable and facility restrictions without double-counting a set. Schedule-specific availability remains separate from the unscoped recorded inventory summary.
- Mark/restore changes only one set. Deactivation/reactivation changes existing `active` only; neither action affects another set or destroys identity/history.
- Quantity-based request items remain attached to the parent resource. Set identities are attached to release/return movement history, preserving Batch 3 accountability and existing report joins.
- Existing parent-level deactivation and current seeded records remain compatible. No new request type, maintenance subsystem, inventory parent or independently requestable component is introduced.

## Review decision requested

The owner approved the exact two columns, pair check, and movement-lock protocol. Migration `2026_12_14_120000_add_temporary_unavailability_to_equipment_sets` is recorded as applied. The effective application database remains `dwcc_space_pass_fresh`; existing set/component IDs were compared with the pre-migration private backup and remain intact.
