# DWCC Space Pass — Database Overview

## What was verified

This reviewer describes the **implemented local development database** `dwcc_space_pass`, MySQL **8.0.46**, inspected read-only on **2026-12-02** through Laravel's effective `mysql` connection. It is a snapshot, not a promise that every groupmate's local copy is identical. The current Git HEAD was `468eac50d93b63beb05feec7e989e922b0b4d0b8` (`fix: enforce personal request ownership and add request filters`), on `main`; the working tree was clean before these reviewer files. All **12** current Laravel migrations showed **Ran**, including the resource-code migration.

| Measured item | Live count | How counted |
|---|---:|---|
| All base tables | 38 | `information_schema.TABLES` |
| Application tables | 30 | All tables except the eight Laravel infrastructure tables below |
| Infrastructure tables | 8 | `migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |
| Columns | 370 | `information_schema.COLUMNS` |
| Physical foreign-key constraints | 76 | `information_schema.TABLE_CONSTRAINTS`; 79 column mappings because two FKs are composite |
| Non-primary unique constraints | 34 | `TABLE_CONSTRAINTS` |
| CHECK constraints | 25 | `TABLE_CONSTRAINTS` |
| Indexes including 38 primary-key indexes | 146 | Distinct table/index names in `information_schema.STATISTICS` |
| Non-primary indexes | 108 | Same, excluding `PRIMARY` |

The database is organized around **identity and authorization** (`users`, `roles`, `departments`, `offices`, `personnel_assignments`), **resource catalog and schedules** (`resources`, `resource_code_sequences`, `resource_unavailability`, `schedule_blocks`), **requests and decisions** (`requests`, `request_items`, approvals, appeals, decision cycles), **document/signature evidence**, **equipment accountability**, **notifications**, **audits**, and **Laravel infrastructure**. See [the complete dictionary](./02_COMPLETE_DATA_DICTIONARY.md), [relationships](./03_DATABASE_RELATIONSHIPS.md), and [schema SQL](./12_CURRENT_DATABASE_SCHEMA.sql).

## Implemented versus earlier proposal

The older `docs/database/02_ENTITY_LIST.md` and `docs/database/16_SCHEMA_CONSISTENCY_AUDIT.md` describe **25 business tables** and **58 foreign keys** from an earlier design/validation state. They are not the live inventory. The current additional application tables are `resource_code_sequences`, `request_item_decisions`, `requester_decision_cycles`, `requester_decisions`, and `requester_decision_document_versions`. The implemented `requests.type` CHECK permits only **Facility** and **Equipment**; earlier text that includes **Service** is superseded. The live structure also has newer linked-item and requester-decision constraints and notification links. The old proposed SQL is therefore not a safe description or reconstruction script for the current system. Use the migration history for upgrades, and this reviewer for study.

All migration files and the live migration status were inspected; no migration was pending. Live `SHOW CREATE TABLE` was used as the authority for types, keys and constraints. This was **not** a fresh rebuild comparison, and no migrations or seeders were executed. If another local database has pending migrations or manual drift, compare its own `information_schema` before asserting parity.

The repository contains **12 migration files, 29 Eloquent model files and two seeders**. `resource_code_sequences` deliberately has no dedicated Eloquent model; `ResourceManagementService` accesses it through Laravel's query builder. `DatabaseSeeder` calls `ReferenceDataSeeder`, which defines eight departments, 11 roles and five managing offices and inserts missing office/kind sequence rows without overwriting existing counters. Seeders were read, **not run**.

One residual source/schema mismatch remains: `RequestLifecycleService::lockResources` still reads `service_resource_id` from a request, although the applied Service-removal migration dropped that column. The live schema has no such column. This documentation task did not change code or establish whether the stale attribute read affects a runtime path; it merits a separate code review. The older database documents also omit the newer decision-cycle tables and use pre-implementation counts.

## Key ideas for a defense

- A **primary key** identifies one row; a **foreign key** preserves a valid reference between tables. Most business tables use `id` as an unsigned BIGINT primary key.
- A request is owned by `requests.requester_id`; being its reviewer does not change ownership. A linked Equipment request is a child `requests` row whose `parent_request_id` points to the Facility request.
- `request_items` is the authoritative requested equipment allocation; `equipment_movements` and `equipment_incidents` explain custody and loss/damage. Do not present physical items as separate per-serial rows: the implemented schema tracks quantities, not individual serial-numbered assets.
- `request_approvals` and `approval_actions` preserve decisions/evidence across workflow rounds. `request_events` and `audit_events` provide tracking and governance history. They are not replacements for the current `requests.status`.
- Resource codes are allocated by a transaction-locked `resource_code_sequences` row for each office and Facility/Equipment kind. `resources.code` is unique. The counter is not the same as a property number or physical inventory identifier.
- The database enforces some rules with FKs, UNIQUE and CHECK constraints. Authorization, document visibility, approval stages, interval overlap and dynamic inventory calculations require application services too.
- Stored file bytes are private filesystem objects; `attachments` stores metadata and hashes, not the file body. Do not expose passwords, reset tokens, session payloads, document contents or personal records in a demonstration.

## Safety and provenance

This is documentation only. No records, schema, application code, migrations, models, seeders, packages or Git history were changed during inspection. The SQL demonstration file contains read-only queries; the schema SQL file is a **reference structure snapshot**, not a migration to execute against a populated database.
