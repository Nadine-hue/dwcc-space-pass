# Entity List

| # | Table | Purpose | Classification |
|---:|---|---|---|
| 1 | departments | Eight academic departments | Reference |
| 2 | roles | Eleven official roles | Reference |
| 3 | offices | Five inventory-owning offices | Reference |
| 4 | users | Authenticated accounts | Identity |
| 5 | personnel_assignments | Active Adviser/Dean designation history | Authorization |
| 6 | resources | Facilities, equipment, and services | Catalog |
| — | resource_code_sequences | Per-office, per-kind last allocated resource code number | Catalog integrity |
| 7 | resource_unavailability | Equipment unavailable quantities/periods | Catalog/accountability |
| 8 | requests | Facility, Equipment, and Service workflow aggregates | Transaction |
| 9 | request_items | Canonical requested equipment quantities | Transaction |
| 10 | request_documents | Logical request documents | Documents |
| 11 | document_versions | Immutable document content versions | Documents |
| 12 | attachments | Private uploaded objects | Documents |
| 13 | signature_versions | User-owned signature image versions | Evidence |
| 14 | approval_actions | Password-reauthenticated consent actions | Evidence |
| 15 | approval_action_documents | Documents included in an action | Evidence |
| 16 | request_approvals | Stage/role decisions and self-endorsements | Workflow |
| 17 | appeals | Rejection appeals and resolutions | Workflow |
| 18 | equipment_movements | Append-only release/return/loss ledger | Inventory |
| 19 | equipment_incidents | Damage/loss incident records | Inventory |
| 20 | schedule_blocks | Priority/unavailable owned schedule blocks | Scheduling |
| 21 | notifications | In-app notification records | Communication |
| 22 | audit_events | Append-only security/business audit trail | Governance |
| 23 | settings | System and user preferences | Configuration |
| 24 | idempotency_keys | Duplicate action protection | Integrity |
| 25 | request_events | Request lifecycle and tracking history | Tracking |

Reports, calendars, availability, approval queues, and dashboard metrics are read models/query results, not additional source-of-truth tables. Laravel infrastructure tables are `migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, and `failed_jobs`; they are framework support tables, not business entities.
