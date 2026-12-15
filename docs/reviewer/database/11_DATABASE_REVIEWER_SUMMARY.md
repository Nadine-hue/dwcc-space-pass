# Database Reviewer — One-Page Defense Summary

This is the quick study sheet. Read the [overview](./01_DATABASE_OVERVIEW.md) first, then use the [dictionary](./02_COMPLETE_DATA_DICTIONARY.md) for exact types/keys, [relationships](./03_DATABASE_RELATIONSHIPS.md) and [ERDs](./06_DATABASE_ERD.mmd) for structure, [workflows](./05_DATABASE_WORKFLOWS.md) for behavior, [52 questions](./08_PANELIST_QUESTIONS_AND_ANSWERS.md) for practice, and [41 read-only SQL queries](./09_SQL_DEMONSTRATION.sql) with their [guide](./10_SQL_DEMONSTRATION_GUIDE.md) for a demonstration. [The PlantUML ERD](./07_DATABASE_ERD.puml) and [structure-only SQL](./12_CURRENT_DATABASE_SCHEMA.sql) are alternate reference formats.

## Numbers to memorize

| Live local database at inspection | Count |
|---|---:|
| MySQL version | 8.0.46 |
| Total tables | **38** |
| Application tables | **30** |
| Laravel infrastructure tables | **8** |
| Columns | **370** |
| Physical foreign-key constraints | **76** |
| FK column mappings | **79** (two composite constraints) |
| Non-primary unique constraints | **34** |
| CHECK constraints | **25** |
| All indexes, including PK indexes | **146** |
| Non-primary indexes | **108** |
| Applied migrations | **12** |

The earlier 25-business-table/58-FK proposal is outdated. The current request types are **Facility** and **Equipment**, not Service.

## Thirty-second explanation

“DWCC Space Pass uses a relational MySQL database. Users have roles, departments and possibly a managing office. Facility and Equipment requests belong to a requester. Equipment selections are separate request-item rows. A Facility may have one linked Equipment child request. Approval actions, decisions, document versions, appeal rows, request events and audit events preserve history. Equipment movements and incidents account for physical custody. Foreign keys and unique/check constraints protect structural integrity; Laravel authorization, transactions, row locks and rechecks handle rules such as reviewer scope and reservation overlaps.”

## Six useful relationship examples

1. `users.id` → `requests.requester_id`: one user can submit many requests.
2. `requests.id` → `requests.parent_request_id`: at most one linked Equipment child per Facility parent.
3. `requests.id` → `request_items.request_id` → `resources.id`: requested equipment, quantities and inventory balances.
4. `requests.id` → `request_approvals.request_id`: many decisions across rounds; `approval_actions` records signed action evidence.
5. `requests.id` → `appeals.request_id`: rejection appeal history.
6. `offices.id` → `resource_code_sequences.office_id`: separate locked counters for Facility and Equipment codes.

## Common panelist traps

- **“Everything is fully normalized.”** No. Historical snapshots, JSON metadata and cached balances are intentional departures from strict normalization; the core reference/transaction relationships are normalized.
- **“The database CHECK stops double-booking.”** No. Cross-row overlaps need `AvailabilityService` plus transactions and locks.
- **“The resource code is the physical serial number.”** No. `resources.code` identifies a catalog resource. No per-unit serial-number table is implemented.
- **“Appeal authorization approves the request.”** No. It returns the same request for revision.
- **“All foreign keys cascade delete.”** No. Live FKs use RESTRICT on delete and NO ACTION on update.
- **“Every relationship is physically enforced.”** No. Polymorphic notification/audit references and some workflow invariants rely on application logic.
- **“A signed approval row proves legal validity.”** The schema preserves technical evidence; institutional legal validity requires separate policy/legal confirmation.
- **“An empty SQL demo result means the feature is missing.”** No. It can mean no matching historical rows in this local database.

## Defense preparation

Practice drawing the path `users → requests → request_items → resources` and `requests → approval_actions → approval_action_documents → document_versions`. Run a few read-only queries in MySQL Workbench against the **correct local schema** and explain what the query *can* and *cannot* prove. Never reveal account emails, password hashes, reset tokens, session payloads, private file paths or document contents.

## Limits of this verification

This reviewer was produced from one local development database and current source. All 12 migrations were applied at inspection, but no fresh rebuild or cross-machine comparison was run. No live data was changed and no browser/manual acceptance testing was performed for this documentation task. If a groupmate's schema differs, verify that copy independently before using these exact counts.

The active lifecycle service still references the removed `service_resource_id` attribute in one lock-resource list. Its runtime effect was not established here; no application code was changed.
