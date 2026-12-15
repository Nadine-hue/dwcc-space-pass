# Database reviewer â€” Lance

## Evidence and terms

**Verified on 2 December 2026:** Laravel's configured `mysql` connection returned `SELECT DATABASE() = dwcc_space_pass`; the server reported MySQL 8.0.46. Read-only `information_schema` queries found **38 base tables** and all **12** current migration names in `migrations`. The schema catalog below is generated from that live connection, rather than copied from a provisional ERD. The queries did not read user content or alter records. See [database connection configuration](../../config/database.php#L44), [migration sources](../../database/migrations/), and [test isolation guard](../../tests/TestCase.php#L18).

An **entity/table** stores one type of record. A **primary key (PK)** uniquely identifies a row; a **foreign key (FK)** requires a referenced row to exist. A **unique key (UQ)** prevents duplicate values or combinations. An **index (IX)** speeds lookup but does not inherently prevent duplicates. A **CHECK** rejects values outside a rule. `NULL` means a value can be absent. `ON DELETE RESTRICT` prevents deleting a referenced row. MySQL may create backing indexes for FKs and unique keys; all indexes in the catalog are those actually reported by MySQL.

## What the tables do

**Domain and application tables (30):**

| Table | Purpose |
|---|---|
| `departments`, `roles`, `offices` | Organizational catalogs and office manager role |
| `users`, `personnel_assignments` | Accounts and active departmental adviser/dean assignments |
| `resources`, `resource_code_sequences`, `resource_unavailability`, `schedule_blocks` | Facility/equipment catalog, sequential codes, blocked quantities and calendar blocks |
| `requests`, `request_items` | Parent/linked requests and requested/released/returned/lost equipment quantities |
| `request_documents`, `document_versions`, `attachments`, `signature_versions` | Versioned document and file/signature evidence |
| `approval_actions`, `approval_action_documents`, `request_approvals`, `appeals` | Signed actions, document association, workflow decisions and appeals |
| `requester_decision_cycles`, `request_item_decisions`, `requester_decisions`, `requester_decision_document_versions` | Linked equipment item decisions and requester continue/cancel evidence |
| `equipment_movements`, `equipment_incidents` | Release, return, loss and damage/loss incidents |
| `notifications`, `audit_events`, `request_events`, `idempotency_keys`, `settings` | User messages, audit/history, replay protection and settings |

**Laravel infrastructure tables (8):** `cache` and `cache_locks` store cache values/locks; `jobs`, `job_batches`, and `failed_jobs` store queue work and failures; `migrations` records applied schema changes; `password_reset_tokens` stores recovery tokens; `sessions` stores web sessions. `users` is counted above as application domain data because it also carries role, department, office, and active status. Evidence: [reference catalogs migration](../../database/migrations/0000_12_31_235900_create_reference_catalogs_table.php#L11), [user migration](../../database/migrations/0001_01_01_000000_create_users_table.php#L14), [cache migration](../../database/migrations/0001_01_01_000001_create_cache_table.php#L14), [queue migration](../../database/migrations/0001_01_01_000002_create_jobs_table.php#L14), [catalog migration](../../database/migrations/0001_01_01_000003_create_catalog_support_tables.php#L12), [request migration](../../database/migrations/0001_01_01_000004_create_requests_tables.php#L12), [approval migration](../../database/migrations/0001_01_01_000005_create_evidence_and_approval_tables.php#L57), [operations migration](../../database/migrations/0001_01_01_000006_create_operations_and_support_tables.php#L29), [linked decision migration](../../database/migrations/2026_12_01_180500_add_phase8a_linked_equipment_decisions.php#L12), [resource sequence migration](../../database/migrations/2026_12_02_000001_create_resource_code_sequences_table.php#L12).

**Current design note:** Service was removed from the allowable resource/request kinds and the `requests.service_resource_id` column in [the Service removal migration](../../database/migrations/2026_11_29_000008_remove_service_request_support.php#L30). Do not present Service booking as current functionality.

## Live schema catalog

The next section is an exact read-only snapshot of `information_schema.COLUMNS`, `STATISTICS`, `KEY_COLUMN_USAGE`/`REFERENTIAL_CONSTRAINTS`, and `CHECK_CONSTRAINTS` for the connected `dwcc_space_pass` schema. Data types use MySQL's own `COLUMN_TYPE`, including width and unsignedness. `AI` means auto increment; `generated` identifies a computed column. Empty defaults are shown as `â€”`. For indexes, column order follows `SEQ_IN_INDEX`; `UQ` means unique and `IX` means nonunique. Every column, index, FK and CHECK reported by MySQL is listed.

### `appeals`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `submitted_by` | `bigint unsigned` | NO | — |
| `reason` | `text` | NO | — |
| `status` | `varchar(40)` | NO | Pending |
| `reviewed_by` | `bigint unsigned` | YES | — |
| `reviewing_role_id` | `bigint unsigned` | YES | — |
| `resolution` | `text` | YES | — |
| `submitted_at` | `datetime(6)` | NO | — |
| `resolved_at` | `datetime(6)` | YES | — |

**Indexes:** `appeals_request_id_foreign` (IX: `request_id`); `appeals_reviewed_by_foreign` (IX: `reviewed_by`); `appeals_reviewing_role_id_foreign` (IX: `reviewing_role_id`); `appeals_submitted_by_foreign` (IX: `submitted_by`); `PRIMARY` (PK: `id`).

**Foreign keys:** `appeals_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `appeals_reviewed_by_foreign` (`reviewed_by` -> `users.id`; DELETE RESTRICT); `appeals_reviewing_role_id_foreign` (`reviewing_role_id` -> `roles.id`; DELETE RESTRICT); `appeals_submitted_by_foreign` (`submitted_by` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `approval_action_documents`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `approval_action_id` | `bigint unsigned` | NO | — |
| `document_version_id` | `bigint unsigned` | NO | — |
| `signature_version_id` | `bigint unsigned` | YES | — |
| `signer_user_id` | `bigint unsigned` | NO | — |
| `document_sha256` | `char(64)` | NO | — |
| `signer_name_snapshot` | `varchar(255)` | NO | — |
| `signer_role_snapshot` | `varchar(100)` | NO | — |
| `signed_at` | `datetime(6)` | NO | — |

**Indexes:** `approval_action_documents_document_version_id_foreign` (IX: `document_version_id`); `approval_action_documents_signature_version_id_foreign` (IX: `signature_version_id`); `approval_action_documents_signer_user_id_foreign` (IX: `signer_user_id`); `PRIMARY` (PK: `id`); `uq_action_document` (UQ: `approval_action_id, document_version_id`).

**Foreign keys:** `approval_action_documents_approval_action_id_foreign` (`approval_action_id` -> `approval_actions.id`; DELETE RESTRICT); `approval_action_documents_document_version_id_foreign` (`document_version_id` -> `document_versions.id`; DELETE RESTRICT); `approval_action_documents_signature_version_id_foreign` (`signature_version_id` -> `signature_versions.id`; DELETE RESTRICT); `approval_action_documents_signer_user_id_foreign` (`signer_user_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `approval_actions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `actor_id` | `bigint unsigned` | NO | — |
| `action_type` | `varchar(50)` | NO | — |
| `stage_key` | `varchar(100)` | NO | — |
| `workflow_round` | `int unsigned` | NO | — |
| `revision_number` | `int unsigned` | NO | — |
| `consent_text_version` | `varchar(100)` | NO | — |
| `consent_snapshot` | `text` | NO | — |
| `reauthenticated_at` | `datetime(6)` | NO | — |
| `confirmed_at` | `datetime(6)` | NO | — |
| `idempotency_key` | `varchar(128)` | YES | — |
| `request_lock_version` | `bigint unsigned` | NO | — |
| `outcome` | `varchar(40)` | NO | — |

**Indexes:** `approval_actions_actor_id_idempotency_key_unique` (UQ: `actor_id, idempotency_key`); `approval_actions_request_id_stage_key_workflow_round_index` (IX: `request_id, stage_key, workflow_round`); `PRIMARY` (PK: `id`).

**Foreign keys:** `approval_actions_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT); `approval_actions_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT).

**CHECKs:** none.

### `attachments`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `document_version_id` | `bigint unsigned` | YES | — |
| `uploaded_by` | `bigint unsigned` | NO | — |
| `disk` | `varchar(50)` | NO | — |
| `path` | `varchar(500)` | NO | — |
| `original_name` | `varchar(255)` | NO | — |
| `detected_mime` | `varchar(100)` | NO | — |
| `byte_size` | `bigint unsigned` | NO | — |
| `sha256` | `char(64)` | NO | — |
| `created_at` | `datetime(6)` | NO | — |

**Indexes:** `attachments_disk_path_unique` (UQ: `disk, path`); `attachments_document_version_id_index` (IX: `document_version_id`); `attachments_uploaded_by_foreign` (IX: `uploaded_by`); `PRIMARY` (PK: `id`).

**Foreign keys:** `attachments_document_version_id_foreign` (`document_version_id` -> `document_versions.id`; DELETE RESTRICT); `attachments_uploaded_by_foreign` (`uploaded_by` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `audit_events`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `actor_id` | `bigint unsigned` | YES | — |
| `actor_role_snapshot` | `varchar(100)` | YES | — |
| `actor_department_snapshot` | `varchar(150)` | YES | — |
| `action` | `varchar(100)` | NO | — |
| `auditable_type` | `varchar(100)` | YES | — |
| `auditable_id` | `bigint unsigned` | YES | — |
| `outcome` | `varchar(30)` | NO | — |
| `details` | `json` | YES | — |
| `correlation_id` | `char(36)` | YES | — |
| `occurred_at` | `datetime(6)` | NO | — |

**Indexes:** `audit_events_actor_id_occurred_at_index` (IX: `actor_id, occurred_at`); `audit_events_auditable_type_auditable_id_index` (IX: `auditable_type, auditable_id`); `PRIMARY` (PK: `id`).

**Foreign keys:** `audit_events_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `cache`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `key` | `varchar(255)` | NO | — |
| `value` | `mediumtext` | NO | — |
| `expiration` | `bigint` | NO | — |

**Indexes:** `cache_expiration_index` (IX: `expiration`); `PRIMARY` (PK: `key`).

**Foreign keys:** none.

**CHECKs:** none.

### `cache_locks`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `key` | `varchar(255)` | NO | — |
| `owner` | `varchar(255)` | NO | — |
| `expiration` | `bigint` | NO | — |

**Indexes:** `cache_locks_expiration_index` (IX: `expiration`); `PRIMARY` (PK: `key`).

**Foreign keys:** none.

**CHECKs:** none.

### `departments`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `name` | `varchar(150)` | NO | — |
| `code` | `varchar(50)` | NO | — |
| `active` | `tinyint(1)` | NO | 1 |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `departments_code_unique` (UQ: `code`); `departments_name_unique` (UQ: `name`); `PRIMARY` (PK: `id`).

**Foreign keys:** none.

**CHECKs:** none.

### `document_versions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `document_id` | `bigint unsigned` | NO | — |
| `version_number` | `int unsigned` | NO | — |
| `content_snapshot` | `json` | YES | — |
| `storage_path` | `varchar(500)` | YES | — |
| `content_sha256` | `char(64)` | NO | — |
| `created_by` | `bigint unsigned` | NO | — |
| `superseded_at` | `datetime(6)` | YES | — |
| `created_at` | `datetime(6)` | NO | — |

**Indexes:** `document_versions_content_sha256_index` (IX: `content_sha256`); `document_versions_created_by_foreign` (IX: `created_by`); `document_versions_document_id_version_number_unique` (UQ: `document_id, version_number`); `document_versions_id_document_id_unique` (UQ: `id, document_id`); `PRIMARY` (PK: `id`).

**Foreign keys:** `document_versions_created_by_foreign` (`created_by` -> `users.id`; DELETE RESTRICT); `document_versions_document_id_foreign` (`document_id` -> `request_documents.id`; DELETE RESTRICT).

**CHECKs:** none.

### `equipment_incidents`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `request_item_id` | `bigint unsigned` | NO | — |
| `resource_id` | `bigint unsigned` | NO | — |
| `movement_id` | `bigint unsigned` | YES | — |
| `reported_by` | `bigint unsigned` | NO | — |
| `type` | `varchar(20)` | NO | — |
| `quantity` | `int unsigned` | NO | — |
| `details` | `text` | NO | — |
| `occurred_at` | `datetime(6)` | NO | — |

**Indexes:** `equipment_incidents_movement_id_foreign` (IX: `movement_id`); `equipment_incidents_reported_by_foreign` (IX: `reported_by`); `equipment_incidents_request_id_foreign` (IX: `request_id`); `equipment_incidents_request_item_id_foreign` (IX: `request_item_id`); `equipment_incidents_resource_id_foreign` (IX: `resource_id`); `PRIMARY` (PK: `id`).

**Foreign keys:** `equipment_incidents_movement_id_foreign` (`movement_id` -> `equipment_movements.id`; DELETE RESTRICT); `equipment_incidents_reported_by_foreign` (`reported_by` -> `users.id`; DELETE RESTRICT); `equipment_incidents_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `equipment_incidents_request_item_id_foreign` (`request_item_id` -> `request_items.id`; DELETE RESTRICT); `equipment_incidents_resource_id_foreign` (`resource_id` -> `resources.id`; DELETE RESTRICT).

**CHECKs:** `equipment_incidents_quantity_chk`: `(quantity > 0)`; `equipment_incidents_type_chk`: `(type in (_utf8mb4\'Damaged\',_utf8mb4\'Lost\'))`.

### `equipment_movements`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_item_id` | `bigint unsigned` | NO | — |
| `resource_id` | `bigint unsigned` | NO | — |
| `actor_id` | `bigint unsigned` | NO | — |
| `type` | `varchar(20)` | NO | — |
| `quantity` | `int unsigned` | NO | — |
| `item_condition` | `varchar(30)` | YES | — |
| `remarks` | `text` | YES | — |
| `occurred_at` | `datetime(6)` | NO | — |
| `idempotency_key` | `varchar(128)` | YES | — |

**Indexes:** `equipment_movements_actor_id_idempotency_key_unique` (UQ: `actor_id, idempotency_key`); `equipment_movements_request_item_id_occurred_at_index` (IX: `request_item_id, occurred_at`); `equipment_movements_resource_id_foreign` (IX: `resource_id`); `PRIMARY` (PK: `id`).

**Foreign keys:** `equipment_movements_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT); `equipment_movements_request_item_id_foreign` (`request_item_id` -> `request_items.id`; DELETE RESTRICT); `equipment_movements_resource_id_foreign` (`resource_id` -> `resources.id`; DELETE RESTRICT).

**CHECKs:** `equipment_movements_quantity_chk`: `(quantity > 0)`; `equipment_movements_type_chk`: `(type in (_utf8mb4\'release\',_utf8mb4\'return\',_utf8mb4\'loss\'))`.

### `failed_jobs`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `uuid` | `varchar(255)` | NO | — |
| `connection` | `varchar(255)` | NO | — |
| `queue` | `varchar(255)` | NO | — |
| `payload` | `longtext` | NO | — |
| `exception` | `longtext` | NO | — |
| `failed_at` | `timestamp` | NO | CURRENT_TIMESTAMP; DEFAULT_GENERATED |

**Indexes:** `failed_jobs_connection_queue_failed_at_index` (IX: `connection, queue, failed_at`); `failed_jobs_uuid_unique` (UQ: `uuid`); `PRIMARY` (PK: `id`).

**Foreign keys:** none.

**CHECKs:** none.

### `idempotency_keys`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `actor_id` | `bigint unsigned` | NO | — |
| `key` | `varchar(128)` | NO | — |
| `action` | `varchar(100)` | NO | — |
| `request_id` | `bigint unsigned` | YES | — |
| `request_hash` | `char(64)` | NO | — |
| `response_snapshot` | `json` | YES | — |
| `created_at` | `datetime(6)` | NO | — |
| `expires_at` | `datetime(6)` | YES | — |

**Indexes:** `idempotency_keys_actor_id_key_unique` (UQ: `actor_id, key`); `idempotency_keys_request_id_foreign` (IX: `request_id`); `PRIMARY` (PK: `id`).

**Foreign keys:** `idempotency_keys_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT); `idempotency_keys_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT).

**CHECKs:** none.

### `job_batches`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `varchar(255)` | NO | — |
| `name` | `varchar(255)` | NO | — |
| `total_jobs` | `int` | NO | — |
| `pending_jobs` | `int` | NO | — |
| `failed_jobs` | `int` | NO | — |
| `failed_job_ids` | `longtext` | NO | — |
| `options` | `mediumtext` | YES | — |
| `cancelled_at` | `int` | YES | — |
| `created_at` | `int` | NO | — |
| `finished_at` | `int` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`).

**Foreign keys:** none.

**CHECKs:** none.

### `jobs`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `queue` | `varchar(255)` | NO | — |
| `payload` | `longtext` | NO | — |
| `attempts` | `smallint unsigned` | NO | — |
| `reserved_at` | `int unsigned` | YES | — |
| `available_at` | `int unsigned` | NO | — |
| `created_at` | `int unsigned` | NO | — |

**Indexes:** `jobs_queue_index` (IX: `queue`); `PRIMARY` (PK: `id`).

**Foreign keys:** none.

**CHECKs:** none.

### `migrations`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `int unsigned` | NO | —; auto_increment |
| `migration` | `varchar(255)` | NO | — |
| `batch` | `int` | NO | — |

**Indexes:** `PRIMARY` (PK: `id`).

**Foreign keys:** none.

**CHECKs:** none.

### `notifications`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `char(36)` | NO | — |
| `type` | `varchar(255)` | NO | — |
| `notifiable_type` | `varchar(255)` | NO | — |
| `notifiable_id` | `bigint unsigned` | NO | — |
| `data` | `json` | NO | — |
| `read_at` | `datetime(6)` | YES | — |
| `request_id` | `bigint unsigned` | YES | — |
| `requester_decision_cycle_id` | `bigint unsigned` | YES | — |
| `delivery_channel` | `varchar(30)` | NO | database |
| `delivery_status` | `varchar(30)` | NO | created |
| `delivery_error` | `text` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `ix_notifications_recipient` (IX: `notifiable_type, notifiable_id, read_at, created_at`); `notifications_request_id_foreign` (IX: `request_id`); `PRIMARY` (PK: `id`); `uq_notifications_requester_cycle` (UQ: `requester_decision_cycle_id`).

**Foreign keys:** `notifications_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `notifications_requester_decision_cycle_id_foreign` (`requester_decision_cycle_id` -> `requester_decision_cycles.id`; DELETE RESTRICT).

**CHECKs:** none.

### `offices`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `name` | `varchar(150)` | NO | — |
| `code` | `varchar(60)` | NO | — |
| `manager_role_id` | `bigint unsigned` | YES | — |
| `active` | `tinyint(1)` | NO | 1 |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `offices_code_unique` (UQ: `code`); `offices_manager_role_id_foreign` (IX: `manager_role_id`); `offices_name_unique` (UQ: `name`); `PRIMARY` (PK: `id`).

**Foreign keys:** `offices_manager_role_id_foreign` (`manager_role_id` -> `roles.id`; DELETE RESTRICT).

**CHECKs:** none.

### `password_reset_tokens`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `email` | `varchar(255)` | NO | — |
| `token` | `varchar(255)` | NO | — |
| `created_at` | `timestamp` | YES | — |

**Indexes:** `PRIMARY` (PK: `email`).

**Foreign keys:** none.

**CHECKs:** none.

### `personnel_assignments`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `department_id` | `bigint unsigned` | NO | — |
| `role_id` | `bigint unsigned` | NO | — |
| `user_id` | `bigint unsigned` | NO | — |
| `assigned_by` | `bigint unsigned` | NO | — |
| `active` | `tinyint(1)` | NO | 1 |
| `starts_at` | `datetime(6)` | NO | — |
| `ends_at` | `datetime(6)` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `personnel_assignments_assigned_by_foreign` (IX: `assigned_by`); `personnel_assignments_department_id_role_id_active_index` (IX: `department_id, role_id, active`); `personnel_assignments_role_id_foreign` (IX: `role_id`); `personnel_assignments_user_id_index` (IX: `user_id`); `PRIMARY` (PK: `id`).

**Foreign keys:** `personnel_assignments_assigned_by_foreign` (`assigned_by` -> `users.id`; DELETE RESTRICT); `personnel_assignments_department_id_foreign` (`department_id` -> `departments.id`; DELETE RESTRICT); `personnel_assignments_role_id_foreign` (`role_id` -> `roles.id`; DELETE RESTRICT); `personnel_assignments_user_id_foreign` (`user_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `request_approvals`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `approval_action_id` | `bigint unsigned` | NO | — |
| `stage_key` | `varchar(100)` | NO | — |
| `workflow_round` | `int unsigned` | NO | — |
| `revision_number` | `int unsigned` | NO | — |
| `role_id` | `bigint unsigned` | NO | — |
| `actor_id` | `bigint unsigned` | NO | — |
| `decision` | `varchar(30)` | NO | — |
| `remarks` | `text` | YES | — |
| `occurred_at` | `datetime(6)` | NO | — |

**Indexes:** `PRIMARY` (PK: `id`); `request_approvals_actor_id_foreign` (IX: `actor_id`); `request_approvals_approval_action_id_foreign` (IX: `approval_action_id`); `request_approvals_request_id_stage_key_workflow_round_index` (IX: `request_id, stage_key, workflow_round`); `request_approvals_role_id_foreign` (IX: `role_id`); `uq_request_stage_role_round` (UQ: `request_id, stage_key, role_id, workflow_round`).

**Foreign keys:** `request_approvals_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT); `request_approvals_approval_action_id_foreign` (`approval_action_id` -> `approval_actions.id`; DELETE RESTRICT); `request_approvals_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `request_approvals_role_id_foreign` (`role_id` -> `roles.id`; DELETE RESTRICT).

**CHECKs:** none.

### `request_documents`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `kind` | `varchar(50)` | NO | — |
| `title` | `varchar(255)` | NO | — |
| `shared_group_key` | `varchar(100)` | YES | — |
| `current_version_id` | `bigint unsigned` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `request_documents_current_version_id_id_foreign` (IX: `current_version_id, id`); `request_documents_request_id_kind_unique` (UQ: `request_id, kind`).

**Foreign keys:** `request_documents_current_version_id_id_foreign` (`current_version_id, id` -> `document_versions.id, document_id`; DELETE RESTRICT); `request_documents_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT).

**CHECKs:** none.

### `request_events`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `actor_id` | `bigint unsigned` | YES | — |
| `event_type` | `varchar(80)` | NO | — |
| `from_status` | `varchar(40)` | YES | — |
| `to_status` | `varchar(40)` | YES | — |
| `details` | `json` | YES | — |
| `occurred_at` | `datetime(6)` | NO | — |

**Indexes:** `PRIMARY` (PK: `id`); `request_events_actor_id_foreign` (IX: `actor_id`); `request_events_request_id_occurred_at_index` (IX: `request_id, occurred_at`).

**Foreign keys:** `request_events_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT); `request_events_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT).

**CHECKs:** none.

### `request_item_decisions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `cycle_id` | `bigint unsigned` | NO | — |
| `request_id` | `bigint unsigned` | NO | — |
| `linked_request_id` | `bigint unsigned` | NO | — |
| `request_item_id` | `bigint unsigned` | NO | — |
| `approval_action_id` | `bigint unsigned` | NO | — |
| `office_id` | `bigint unsigned` | NO | — |
| `actor_id` | `bigint unsigned` | NO | — |
| `role_id` | `bigint unsigned` | NO | — |
| `stage_key` | `varchar(100)` | NO | — |
| `workflow_round` | `int unsigned` | NO | — |
| `revision_number` | `int unsigned` | NO | — |
| `decision` | `varchar(20)` | NO | — |
| `reason` | `text` | YES | — |
| `decided_at` | `datetime(6)` | NO | — |
| `created_at` | `datetime(6)` | NO | — |

**Indexes:** `ix_item_decision_item_round` (IX: `request_item_id, workflow_round`); `ix_item_decision_office_time` (IX: `office_id, decided_at`); `ix_item_decision_request_stage` (IX: `request_id, workflow_round, stage_key`); `PRIMARY` (PK: `id`); `request_item_decisions_actor_id_foreign` (IX: `actor_id`); `request_item_decisions_linked_request_id_foreign` (IX: `linked_request_id`); `request_item_decisions_role_id_foreign` (IX: `role_id`); `uq_item_decision_action_item` (UQ: `approval_action_id, request_item_id`); `uq_item_decision_cycle_item` (UQ: `cycle_id, request_item_id`); `uq_item_decision_exclusion_evidence` (UQ: `id, request_item_id, decision`).

**Foreign keys:** `request_item_decisions_actor_id_foreign` (`actor_id` -> `users.id`; DELETE RESTRICT); `request_item_decisions_approval_action_id_foreign` (`approval_action_id` -> `approval_actions.id`; DELETE RESTRICT); `request_item_decisions_cycle_id_foreign` (`cycle_id` -> `requester_decision_cycles.id`; DELETE RESTRICT); `request_item_decisions_linked_request_id_foreign` (`linked_request_id` -> `requests.id`; DELETE RESTRICT); `request_item_decisions_office_id_foreign` (`office_id` -> `offices.id`; DELETE RESTRICT); `request_item_decisions_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `request_item_decisions_request_item_id_foreign` (`request_item_id` -> `request_items.id`; DELETE RESTRICT); `request_item_decisions_role_id_foreign` (`role_id` -> `roles.id`; DELETE RESTRICT).

**CHECKs:** `item_decision_reason_chk`: `(((decision = _utf8mb4\'Approved\') and (reason is null)) or ((decision = _utf8mb4\'Rejected\') and (reason is not null) and (char_length(trim(reason)) >= 8)))`; `item_decision_value_chk`: `(decision in (_utf8mb4\'Approved\',_utf8mb4\'Rejected\'))`.

### `request_items`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `resource_id` | `bigint unsigned` | NO | — |
| `requested_quantity` | `int unsigned` | NO | — |
| `released_quantity` | `int unsigned` | NO | 0 |
| `returned_quantity` | `int unsigned` | NO | 0 |
| `lost_quantity` | `int unsigned` | NO | 0 |
| `latest_condition` | `varchar(30)` | YES | — |
| `fulfillment_status` | `varchar(20)` | NO | Active |
| `excluded_at` | `datetime(6)` | YES | — |
| `excluded_by_item_decision_id` | `bigint unsigned` | YES | — |
| `exclusion_decision` | `varchar(20)` | YES | —; STORED GENERATED; expression: (case when (`fulfillment_status` = _utf8mb4\'Excluded\') then _utf8mb4\'Rejected\' else NULL end) |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `fk_request_items_exclusion_decision` (IX: `excluded_by_item_decision_id, id, exclusion_decision`); `ix_request_items_fulfillment` (IX: `request_id, fulfillment_status, resource_id`); `PRIMARY` (PK: `id`); `request_items_request_id_resource_id_unique` (UQ: `request_id, resource_id`); `request_items_resource_id_index` (IX: `resource_id`).

**Foreign keys:** `fk_request_items_exclusion_decision` (`excluded_by_item_decision_id, id, exclusion_decision` -> `request_item_decisions.id, request_item_id, decision`; DELETE RESTRICT); `request_items_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `request_items_resource_id_foreign` (`resource_id` -> `resources.id`; DELETE RESTRICT).

**CHECKs:** `request_items_exclusion_chk`: `(((fulfillment_status = _utf8mb4\'Active\') and (excluded_at is null) and (excluded_by_item_decision_id is null)) or ((fulfillment_status = _utf8mb4\'Excluded\') and (excluded_at is not null) and (excluded_by_item_decision_id is not null)))`; `request_items_fulfillment_chk`: `(fulfillment_status in (_utf8mb4\'Active\',_utf8mb4\'Excluded\'))`; `request_items_released_qty_chk`: `(released_quantity <= requested_quantity)`; `request_items_requested_qty_chk`: `(requested_quantity > 0)`; `request_items_returned_qty_chk`: `((returned_quantity + lost_quantity) <= released_quantity)`.

### `requester_decision_cycles`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `request_id` | `bigint unsigned` | NO | — |
| `linked_request_id` | `bigint unsigned` | NO | — |
| `stage_key` | `varchar(100)` | NO | — |
| `workflow_round` | `int unsigned` | NO | — |
| `revision_number` | `int unsigned` | NO | — |
| `status` | `varchar(30)` | NO | Collecting |
| `unresolved_request_id` | `bigint unsigned` | YES | —; STORED GENERATED; expression: (case when (`status` in (_utf8mb4\'Collecting\',_utf8mb4\'Awaiting\')) then `request_id` else NULL end) |
| `opened_at` | `datetime(6)` | NO | — |
| `completed_at` | `datetime(6)` | YES | — |
| `awaiting_at` | `datetime(6)` | YES | — |
| `notified_at` | `datetime(6)` | YES | — |
| `resolved_at` | `datetime(6)` | YES | — |
| `terminated_at` | `datetime(6)` | YES | — |
| `termination_reason` | `text` | YES | — |
| `terminated_by_action_id` | `bigint unsigned` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `ix_requester_cycle_linked_round` (IX: `linked_request_id, workflow_round`); `ix_requester_cycle_status` (IX: `request_id, status`); `PRIMARY` (PK: `id`); `requester_decision_cycles_terminated_by_action_id_foreign` (IX: `terminated_by_action_id`); `uq_requester_cycle_round_stage` (UQ: `request_id, workflow_round, stage_key`); `uq_requester_cycle_unresolved` (UQ: `unresolved_request_id`).

**Foreign keys:** `requester_decision_cycles_linked_request_id_foreign` (`linked_request_id` -> `requests.id`; DELETE RESTRICT); `requester_decision_cycles_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `requester_decision_cycles_terminated_by_action_id_foreign` (`terminated_by_action_id` -> `approval_actions.id`; DELETE RESTRICT).

**CHECKs:** `requester_cycle_status_chk`: `(status in (_utf8mb4\'Collecting\',_utf8mb4\'Completed\',_utf8mb4\'Awaiting\',_utf8mb4\'Resolved\',_utf8mb4\'Terminated\'))`; `requester_cycle_times_chk`: `(((status = _utf8mb4\'Collecting\') and (completed_at is null) and (awaiting_at is null) and (resolved_at is null) and (terminated_at is null)) or ((status = _utf8mb4\'Completed\') and (completed_at is not null) and (awaiting_at is null) and (resolved_at is null) and (terminated_at is null)) or ((status = _utf8mb4\'Awaiting\') and (completed_at is null) and (awaiting_at is not null) and (resolved_at is null) and (terminated_at is null)) or ((status = _utf8mb4\'Resolved\') and (completed_at is null) and (awaiting_at is not null) and (resolved_at is not null) and (terminated_at is null)) or ((status = _utf8mb4\'Terminated\') and (resolved_at is null) and (terminated_at is not null) and (char_length(trim(termination_reason)) >= 8)))`.

### `requester_decision_document_versions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `requester_decision_id` | `bigint unsigned` | NO | — |
| `document_version_id` | `bigint unsigned` | NO | — |
| `document_kind` | `varchar(50)` | NO | — |

**Indexes:** `fk_requester_decision_docs_version` (IX: `document_version_id`); `PRIMARY` (PK: `id`); `uq_requester_decision_document` (UQ: `requester_decision_id, document_version_id`); `uq_requester_decision_kind` (UQ: `requester_decision_id, document_kind`).

**Foreign keys:** `fk_requester_decision_docs_decision` (`requester_decision_id` -> `requester_decisions.id`; DELETE RESTRICT); `fk_requester_decision_docs_version` (`document_version_id` -> `document_versions.id`; DELETE RESTRICT).

**CHECKs:** `requester_decision_document_kind_chk`: `(document_kind in (_utf8mb4\'main\',_utf8mb4\'linked_equipment\'))`.

### `requester_decisions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `cycle_id` | `bigint unsigned` | NO | — |
| `request_id` | `bigint unsigned` | NO | — |
| `requester_id` | `bigint unsigned` | NO | — |
| `decision` | `varchar(20)` | NO | — |
| `from_workflow_round` | `int unsigned` | NO | — |
| `from_revision_number` | `int unsigned` | NO | — |
| `to_workflow_round` | `int unsigned` | YES | — |
| `to_revision_number` | `int unsigned` | YES | — |
| `request_lock_version` | `bigint unsigned` | NO | — |
| `idempotency_key` | `varchar(128)` | NO | — |
| `confirmation_text_version` | `varchar(100)` | NO | — |
| `confirmation_snapshot` | `text` | NO | — |
| `reauthenticated_at` | `datetime(6)` | NO | — |
| `decided_at` | `datetime(6)` | NO | — |
| `created_at` | `datetime(6)` | NO | — |

**Indexes:** `ix_requester_decision_request_time` (IX: `request_id, decided_at`); `PRIMARY` (PK: `id`); `uq_requester_decision_cycle` (UQ: `cycle_id`); `uq_requester_decision_idempotency` (UQ: `requester_id, idempotency_key`).

**Foreign keys:** `requester_decisions_cycle_id_foreign` (`cycle_id` -> `requester_decision_cycles.id`; DELETE RESTRICT); `requester_decisions_request_id_foreign` (`request_id` -> `requests.id`; DELETE RESTRICT); `requester_decisions_requester_id_foreign` (`requester_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** `requester_decision_target_chk`: `(((decision = _utf8mb4\'Continue\') and (to_workflow_round is not null) and (to_revision_number is not null)) or ((decision = _utf8mb4\'Cancel\') and (to_workflow_round is null) and (to_revision_number is null)))`; `requester_decision_value_chk`: `(decision in (_utf8mb4\'Continue\',_utf8mb4\'Cancel\'))`.

### `requests`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `public_reference` | `varchar(100)` | NO | — |
| `type` | `varchar(20)` | NO | — |
| `requester_id` | `bigint unsigned` | NO | — |
| `department_id` | `bigint unsigned` | NO | — |
| `facility_resource_id` | `bigint unsigned` | YES | — |
| `parent_request_id` | `bigint unsigned` | YES | — |
| `title` | `varchar(255)` | YES | — |
| `classification` | `varchar(30)` | YES | — |
| `purpose` | `text` | YES | — |
| `location` | `varchar(255)` | YES | — |
| `starts_at` | `datetime(6)` | YES | — |
| `ends_at` | `datetime(6)` | YES | — |
| `applied_on` | `date` | NO | — |
| `status` | `varchar(40)` | NO | Draft |
| `requester_name_snapshot` | `varchar(255)` | NO | — |
| `requester_role_snapshot` | `varchar(100)` | NO | — |
| `department_snapshot` | `varchar(150)` | NO | — |
| `rejection_reason` | `text` | YES | — |
| `revision_reason` | `text` | YES | — |
| `cancellation_reason` | `text` | YES | — |
| `revocation_reason` | `text` | YES | — |
| `optimistic_version` | `bigint unsigned` | NO | 0 |
| `revision_number` | `int unsigned` | NO | 1 |
| `workflow_round` | `int unsigned` | NO | 1 |
| `submitted_at` | `datetime(6)` | YES | — |
| `cancelled_at` | `datetime(6)` | YES | — |
| `expired_at` | `datetime(6)` | YES | — |
| `completed_at` | `datetime(6)` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `requests_department_id_foreign` (IX: `department_id`); `requests_facility_resource_id_foreign` (IX: `facility_resource_id`); `requests_parent_request_id_index` (IX: `parent_request_id`); `requests_parent_request_id_type_index` (IX: `parent_request_id, type`); `requests_parent_request_id_unique` (UQ: `parent_request_id`); `requests_public_reference_unique` (UQ: `public_reference`); `requests_requester_id_status_index` (IX: `requester_id, status`); `requests_status_starts_at_ends_at_index` (IX: `status, starts_at, ends_at`).

**Foreign keys:** `requests_department_id_foreign` (`department_id` -> `departments.id`; DELETE RESTRICT); `requests_facility_resource_id_foreign` (`facility_resource_id` -> `resources.id`; DELETE RESTRICT); `requests_parent_request_id_foreign` (`parent_request_id` -> `requests.id`; DELETE RESTRICT); `requests_requester_id_foreign` (`requester_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** `requests_interval_chk`: `((starts_at is null) or (ends_at is null) or (ends_at > starts_at))`; `requests_parent_type_chk`: `((parent_request_id is null) or (type = _utf8mb4\'Equipment\'))`; `requests_status_chk`: `(status in (_utf8mb4\'Draft\',_utf8mb4\'Submitted\',_utf8mb4\'Pending Approval\',_utf8mb4\'Awaiting Requester Decision\',_utf8mb4\'Approved\',_utf8mb4\'Returned for Revision\',_utf8mb4\'Rejected\',_utf8mb4\'Appeal Pending\',_utf8mb4\'Cancelled\',_utf8mb4\'Revoked\',_utf8mb4\'Expired\',_utf8mb4\'Completed\'))`; `requests_type_chk`: `(type in (_utf8mb4\'Facility\',_utf8mb4\'Equipment\'))`.

### `resource_code_sequences`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `office_id` | `bigint unsigned` | NO | — |
| `kind` | `varchar(20)` | NO | — |
| `last_number` | `bigint unsigned` | NO | 0 |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `resource_code_sequences_office_id_kind_unique` (UQ: `office_id, kind`).

**Foreign keys:** `resource_code_sequences_office_id_foreign` (`office_id` -> `offices.id`; DELETE RESTRICT).

**CHECKs:** none.

### `resource_unavailability`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `resource_id` | `bigint unsigned` | NO | — |
| `quantity` | `int unsigned` | NO | 1 |
| `starts_at` | `datetime(6)` | NO | — |
| `ends_at` | `datetime(6)` | NO | — |
| `reason` | `varchar(500)` | NO | — |
| `created_by` | `bigint unsigned` | NO | — |
| `active` | `tinyint(1)` | NO | 1 |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `resource_unavailability_created_by_foreign` (IX: `created_by`); `resource_unavailability_resource_id_starts_at_ends_at_index` (IX: `resource_id, starts_at, ends_at`).

**Foreign keys:** `resource_unavailability_created_by_foreign` (`created_by` -> `users.id`; DELETE RESTRICT); `resource_unavailability_resource_id_foreign` (`resource_id` -> `resources.id`; DELETE RESTRICT).

**CHECKs:** `resource_unavailability_interval_chk`: `(ends_at > starts_at)`; `resource_unavailability_quantity_chk`: `(quantity > 0)`.

### `resources`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `office_id` | `bigint unsigned` | NO | — |
| `kind` | `varchar(20)` | NO | — |
| `name` | `varchar(255)` | NO | — |
| `code` | `varchar(80)` | NO | — |
| `category` | `varchar(150)` | YES | — |
| `total_quantity` | `int unsigned` | NO | 1 |
| `unavailable_quantity` | `int unsigned` | NO | 0 |
| `capacity` | `int unsigned` | YES | — |
| `active` | `tinyint(1)` | NO | 1 |
| `description` | `text` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `resources_code_unique` (UQ: `code`); `resources_kind_active_index` (IX: `kind, active`); `resources_office_id_foreign` (IX: `office_id`).

**Foreign keys:** `resources_office_id_foreign` (`office_id` -> `offices.id`; DELETE RESTRICT).

**CHECKs:** `resources_kind_chk`: `(kind in (_utf8mb4\'Facility\',_utf8mb4\'Equipment\'))`; `resources_quantity_chk`: `(unavailable_quantity <= total_quantity)`.

### `roles`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `name` | `varchar(100)` | NO | — |
| `code` | `varchar(60)` | NO | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `roles_code_unique` (UQ: `code`); `roles_name_unique` (UQ: `name`).

**Foreign keys:** none.

**CHECKs:** none.

### `schedule_blocks`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `resource_id` | `bigint unsigned` | NO | — |
| `kind` | `varchar(30)` | NO | — |
| `starts_at` | `datetime(6)` | NO | — |
| `ends_at` | `datetime(6)` | NO | — |
| `title` | `varchar(255)` | NO | — |
| `reason` | `text` | NO | — |
| `created_by` | `bigint unsigned` | NO | — |
| `active` | `tinyint(1)` | NO | 1 |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `schedule_blocks_created_by_foreign` (IX: `created_by`); `schedule_blocks_resource_id_starts_at_ends_at_index` (IX: `resource_id, starts_at, ends_at`).

**Foreign keys:** `schedule_blocks_created_by_foreign` (`created_by` -> `users.id`; DELETE RESTRICT); `schedule_blocks_resource_id_foreign` (`resource_id` -> `resources.id`; DELETE RESTRICT).

**CHECKs:** `schedule_blocks_interval_chk`: `(ends_at > starts_at)`.

### `sessions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `varchar(255)` | NO | — |
| `user_id` | `bigint unsigned` | YES | — |
| `ip_address` | `varchar(45)` | YES | — |
| `user_agent` | `text` | YES | — |
| `payload` | `longtext` | NO | — |
| `last_activity` | `int` | NO | — |

**Indexes:** `PRIMARY` (PK: `id`); `sessions_last_activity_index` (IX: `last_activity`); `sessions_user_id_index` (IX: `user_id`).

**Foreign keys:** none.

**CHECKs:** none.

### `settings`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `user_id` | `bigint unsigned` | YES | — |
| `scope` | `varchar(30)` | NO | — |
| `owner_key` | `varchar(100)` | NO | — |
| `key` | `varchar(120)` | NO | — |
| `value` | `json` | NO | — |
| `updated_by` | `bigint unsigned` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `settings_scope_owner_key_key_unique` (UQ: `scope, owner_key, key`); `settings_updated_by_foreign` (IX: `updated_by`); `settings_user_id_index` (IX: `user_id`).

**Foreign keys:** `settings_updated_by_foreign` (`updated_by` -> `users.id`; DELETE RESTRICT); `settings_user_id_foreign` (`user_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `signature_versions`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `user_id` | `bigint unsigned` | NO | — |
| `attachment_id` | `bigint unsigned` | YES | — |
| `version_number` | `int unsigned` | NO | — |
| `sha256` | `char(64)` | NO | — |
| `active` | `tinyint(1)` | NO | 1 |
| `uploaded_at` | `datetime(6)` | NO | — |
| `superseded_at` | `datetime(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `signature_versions_attachment_id_foreign` (IX: `attachment_id`); `signature_versions_user_id_version_number_unique` (UQ: `user_id, version_number`).

**Foreign keys:** `signature_versions_attachment_id_foreign` (`attachment_id` -> `attachments.id`; DELETE RESTRICT); `signature_versions_user_id_foreign` (`user_id` -> `users.id`; DELETE RESTRICT).

**CHECKs:** none.

### `users`

| Column | MySQL type | Null | Default / extra |
|---|---|---|---|
| `id` | `bigint unsigned` | NO | —; auto_increment |
| `name` | `varchar(255)` | NO | — |
| `email` | `varchar(255)` | NO | — |
| `email_verified_at` | `datetime(6)` | YES | — |
| `password` | `varchar(255)` | NO | — |
| `role_id` | `bigint unsigned` | NO | — |
| `department_id` | `bigint unsigned` | YES | — |
| `office_id` | `bigint unsigned` | YES | — |
| `active` | `tinyint(1)` | NO | 1 |
| `remember_token` | `varchar(100)` | YES | — |
| `created_at` | `timestamp(6)` | YES | — |
| `updated_at` | `timestamp(6)` | YES | — |

**Indexes:** `PRIMARY` (PK: `id`); `users_department_id_foreign` (IX: `department_id`); `users_email_unique` (UQ: `email`); `users_office_id_foreign` (IX: `office_id`); `users_role_id_foreign` (IX: `role_id`).

**Foreign keys:** `users_department_id_foreign` (`department_id` -> `departments.id`; DELETE RESTRICT); `users_office_id_foreign` (`office_id` -> `offices.id`; DELETE RESTRICT); `users_role_id_foreign` (`role_id` -> `roles.id`; DELETE RESTRICT).

**CHECKs:** none.


## Current ERD and cardinalities

The diagrams below show every actual FK reported by MySQL, including infrastructure links. A crow's foot means many possible child rows; `o|` means an optional single row. The child may refer to zero or one parent when its FK is nullable. Composite FKs are labelled with all columns. A unique child FK (for example `requests.parent_request_id`) limits a parent to at most one child. These are database cardinalities, not a claim that every relationship is always populated. Polymorphic `notifications.notifiable_*` and `audit_events.auditable_*` are application-level links without database FKs and therefore are omitted.

```mermaid
erDiagram
    appeals {
        bigint id
    }
    approval_action_documents {
        bigint id
    }
    approval_actions {
        bigint id
    }
    attachments {
        bigint id
    }
    audit_events {
        bigint id
    }
    cache {
        string key
    }
    cache_locks {
        string key
    }
    departments {
        bigint id
    }
    document_versions {
        bigint id
    }
    equipment_incidents {
        bigint id
    }
    equipment_movements {
        bigint id
    }
    failed_jobs {
        bigint id
    }
    idempotency_keys {
        bigint id
    }
    job_batches {
        string id
    }
    jobs {
        bigint id
    }
    migrations {
        int id
    }
    notifications {
        string id
    }
    offices {
        bigint id
    }
    password_reset_tokens {
        string email
    }
    personnel_assignments {
        bigint id
    }
    request_approvals {
        bigint id
    }
    request_documents {
        bigint id
    }
    request_events {
        bigint id
    }
    request_item_decisions {
        bigint id
    }
    request_items {
        bigint id
    }
    requester_decision_cycles {
        bigint id
    }
    requester_decision_document_versions {
        bigint id
    }
    requester_decisions {
        bigint id
    }
    requests {
        bigint id
    }
    resource_code_sequences {
        bigint id
    }
    resource_unavailability {
        bigint id
    }
    resources {
        bigint id
    }
    roles {
        bigint id
    }
    schedule_blocks {
        bigint id
    }
    sessions {
        string id
    }
    settings {
        bigint id
    }
    signature_versions {
        bigint id
    }
    users {
        bigint id
    }
    requests ||--o{ appeals : "request_id"
    users o|--o{ appeals : "reviewed_by"
    roles o|--o{ appeals : "reviewing_role_id"
    users ||--o{ appeals : "submitted_by"
    approval_actions ||--o{ approval_action_documents : "approval_action_id"
    document_versions ||--o{ approval_action_documents : "document_version_id"
    signature_versions o|--o{ approval_action_documents : "signature_version_id"
    users ||--o{ approval_action_documents : "signer_user_id"
    users ||--o{ approval_actions : "actor_id"
    requests ||--o{ approval_actions : "request_id"
    document_versions o|--o{ attachments : "document_version_id"
    users ||--o{ attachments : "uploaded_by"
    users o|--o{ audit_events : "actor_id"
    users ||--o{ document_versions : "created_by"
    request_documents ||--o{ document_versions : "document_id"
    equipment_movements o|--o{ equipment_incidents : "movement_id"
    users ||--o{ equipment_incidents : "reported_by"
    requests ||--o{ equipment_incidents : "request_id"
    request_items ||--o{ equipment_incidents : "request_item_id"
    resources ||--o{ equipment_incidents : "resource_id"
    users ||--o{ equipment_movements : "actor_id"
    request_items ||--o{ equipment_movements : "request_item_id"
    resources ||--o{ equipment_movements : "resource_id"
    users ||--o{ idempotency_keys : "actor_id"
    requests o|--o{ idempotency_keys : "request_id"
    requests o|--o{ notifications : "request_id"
    requester_decision_cycles o|--o| notifications : "requester_decision_cycle_id"
    roles o|--o{ offices : "manager_role_id"
    users ||--o{ personnel_assignments : "assigned_by"
    departments ||--o{ personnel_assignments : "department_id"
    roles ||--o{ personnel_assignments : "role_id"
    users ||--o{ personnel_assignments : "user_id"
    users ||--o{ request_approvals : "actor_id"
    approval_actions ||--o{ request_approvals : "approval_action_id"
    requests ||--o{ request_approvals : "request_id"
    roles ||--o{ request_approvals : "role_id"
    document_versions o|--o| request_documents : "current_version_id,id"
    requests ||--o{ request_documents : "request_id"
    users o|--o{ request_events : "actor_id"
    requests ||--o{ request_events : "request_id"
    users ||--o{ request_item_decisions : "actor_id"
    approval_actions ||--o{ request_item_decisions : "approval_action_id"
    requester_decision_cycles ||--o{ request_item_decisions : "cycle_id"
    requests ||--o{ request_item_decisions : "linked_request_id"
    offices ||--o{ request_item_decisions : "office_id"
    requests ||--o{ request_item_decisions : "request_id"
    request_items ||--o{ request_item_decisions : "request_item_id"
    roles ||--o{ request_item_decisions : "role_id"
    request_item_decisions o|--o| request_items : "excluded_by_item_decision_id,id,exclusion_decision"
    requests ||--o{ request_items : "request_id"
    resources ||--o{ request_items : "resource_id"
    requests ||--o{ requester_decision_cycles : "linked_request_id"
    requests ||--o{ requester_decision_cycles : "request_id"
    approval_actions o|--o{ requester_decision_cycles : "terminated_by_action_id"
    requester_decisions ||--o{ requester_decision_document_versions : "requester_decision_id"
    document_versions ||--o{ requester_decision_document_versions : "document_version_id"
    requester_decision_cycles ||--o| requester_decisions : "cycle_id"
    requests ||--o{ requester_decisions : "request_id"
    users ||--o{ requester_decisions : "requester_id"
    departments ||--o{ requests : "department_id"
    resources o|--o{ requests : "facility_resource_id"
    requests o|--o| requests : "parent_request_id"
    users ||--o{ requests : "requester_id"
    offices ||--o{ resource_code_sequences : "office_id"
    users ||--o{ resource_unavailability : "created_by"
    resources ||--o{ resource_unavailability : "resource_id"
    offices ||--o{ resources : "office_id"
    users ||--o{ schedule_blocks : "created_by"
    resources ||--o{ schedule_blocks : "resource_id"
    users o|--o{ settings : "updated_by"
    users o|--o{ settings : "user_id"
    attachments o|--o{ signature_versions : "attachment_id"
    users ||--o{ signature_versions : "user_id"
    departments o|--o{ users : "department_id"
    offices o|--o{ users : "office_id"
    roles ||--o{ users : "role_id"
```

```plantuml
@startuml
hide circle
skinparam linetype ortho
entity "appeals" as appeals
entity "approval_action_documents" as approval_action_documents
entity "approval_actions" as approval_actions
entity "attachments" as attachments
entity "audit_events" as audit_events
entity "cache" as cache
entity "cache_locks" as cache_locks
entity "departments" as departments
entity "document_versions" as document_versions
entity "equipment_incidents" as equipment_incidents
entity "equipment_movements" as equipment_movements
entity "failed_jobs" as failed_jobs
entity "idempotency_keys" as idempotency_keys
entity "job_batches" as job_batches
entity "jobs" as jobs
entity "migrations" as migrations
entity "notifications" as notifications
entity "offices" as offices
entity "password_reset_tokens" as password_reset_tokens
entity "personnel_assignments" as personnel_assignments
entity "request_approvals" as request_approvals
entity "request_documents" as request_documents
entity "request_events" as request_events
entity "request_item_decisions" as request_item_decisions
entity "request_items" as request_items
entity "requester_decision_cycles" as requester_decision_cycles
entity "requester_decision_document_versions" as requester_decision_document_versions
entity "requester_decisions" as requester_decisions
entity "requests" as requests
entity "resource_code_sequences" as resource_code_sequences
entity "resource_unavailability" as resource_unavailability
entity "resources" as resources
entity "roles" as roles
entity "schedule_blocks" as schedule_blocks
entity "sessions" as sessions
entity "settings" as settings
entity "signature_versions" as signature_versions
entity "users" as users
requests ||--o{ appeals : request_id
users o|--o{ appeals : reviewed_by
roles o|--o{ appeals : reviewing_role_id
users ||--o{ appeals : submitted_by
approval_actions ||--o{ approval_action_documents : approval_action_id
document_versions ||--o{ approval_action_documents : document_version_id
signature_versions o|--o{ approval_action_documents : signature_version_id
users ||--o{ approval_action_documents : signer_user_id
users ||--o{ approval_actions : actor_id
requests ||--o{ approval_actions : request_id
document_versions o|--o{ attachments : document_version_id
users ||--o{ attachments : uploaded_by
users o|--o{ audit_events : actor_id
users ||--o{ document_versions : created_by
request_documents ||--o{ document_versions : document_id
equipment_movements o|--o{ equipment_incidents : movement_id
users ||--o{ equipment_incidents : reported_by
requests ||--o{ equipment_incidents : request_id
request_items ||--o{ equipment_incidents : request_item_id
resources ||--o{ equipment_incidents : resource_id
users ||--o{ equipment_movements : actor_id
request_items ||--o{ equipment_movements : request_item_id
resources ||--o{ equipment_movements : resource_id
users ||--o{ idempotency_keys : actor_id
requests o|--o{ idempotency_keys : request_id
requests o|--o{ notifications : request_id
requester_decision_cycles o|--o| notifications : requester_decision_cycle_id
roles o|--o{ offices : manager_role_id
users ||--o{ personnel_assignments : assigned_by
departments ||--o{ personnel_assignments : department_id
roles ||--o{ personnel_assignments : role_id
users ||--o{ personnel_assignments : user_id
users ||--o{ request_approvals : actor_id
approval_actions ||--o{ request_approvals : approval_action_id
requests ||--o{ request_approvals : request_id
roles ||--o{ request_approvals : role_id
document_versions o|--o| request_documents : current_version_id,id
requests ||--o{ request_documents : request_id
users o|--o{ request_events : actor_id
requests ||--o{ request_events : request_id
users ||--o{ request_item_decisions : actor_id
approval_actions ||--o{ request_item_decisions : approval_action_id
requester_decision_cycles ||--o{ request_item_decisions : cycle_id
requests ||--o{ request_item_decisions : linked_request_id
offices ||--o{ request_item_decisions : office_id
requests ||--o{ request_item_decisions : request_id
request_items ||--o{ request_item_decisions : request_item_id
roles ||--o{ request_item_decisions : role_id
request_item_decisions o|--o| request_items : excluded_by_item_decision_id,id,exclusion_decision
requests ||--o{ request_items : request_id
resources ||--o{ request_items : resource_id
requests ||--o{ requester_decision_cycles : linked_request_id
requests ||--o{ requester_decision_cycles : request_id
approval_actions o|--o{ requester_decision_cycles : terminated_by_action_id
requester_decisions ||--o{ requester_decision_document_versions : requester_decision_id
document_versions ||--o{ requester_decision_document_versions : document_version_id
requester_decision_cycles ||--o| requester_decisions : cycle_id
requests ||--o{ requester_decisions : request_id
users ||--o{ requester_decisions : requester_id
departments ||--o{ requests : department_id
resources o|--o{ requests : facility_resource_id
requests o|--o| requests : parent_request_id
users ||--o{ requests : requester_id
offices ||--o{ resource_code_sequences : office_id
users ||--o{ resource_unavailability : created_by
resources ||--o{ resource_unavailability : resource_id
offices ||--o{ resources : office_id
users ||--o{ schedule_blocks : created_by
resources ||--o{ schedule_blocks : resource_id
users o|--o{ settings : updated_by
users o|--o{ settings : user_id
attachments o|--o{ signature_versions : attachment_id
users ||--o{ signature_versions : user_id
departments o|--o{ users : department_id
offices o|--o{ users : office_id
roles ||--o{ users : role_id
@enduml
```

## Normalization and deliberate snapshots

The main relationships use separate tables: role/department/office catalogs avoid repeating organization labels on every account; `request_items` separates a request from its many equipment resources; `request_approvals` and `approval_actions` separate workflow decisions from the request's current status. This is broadly consistent with third normal form for live facts. `requests.requester_name_snapshot`, `requester_role_snapshot`, and `department_snapshot` deliberately preserve what appeared on a submitted request even if the person or department later changes; `approval_actions` and `audit_events` likewise keep actor context and evidence. These are deliberate historical copies, so do not claim the schema is perfectly normalized. `request_items` also stores running quantity totals next to movement history; the service must keep both in sync. The `notifications` recipient and `audit_events` subject use polymorphic type/ID pairs, so MySQL does not enforce those links with an FK. See [request migration](../../database/migrations/0001_01_01_000004_create_requests_tables.php#L29), [approval migration](../../database/migrations/0001_01_01_000005_create_evidence_and_approval_tables.php#L121), and [operations migration](../../database/migrations/0001_01_01_000006_create_operations_and_support_tables.php#L74).

## Transactions, concurrent requests, and integrity

A **transaction** groups multiple writes so they commit together or roll back together. A **row lock** (`FOR UPDATE` through Eloquent `lockForUpdate()`) makes a concurrent writer wait while the current transaction rechecks the same row. The implementation uses both in [submission](../../app/Services/RequestSubmissionService.php#L33), [approval](../../app/Services/RequestApprovalService.php#L122), [equipment movement](../../app/Services/EquipmentAccountabilityService.php#L40), and [resource management](../../app/Services/ResourceManagementService.php#L24). [ReservationLockCoordinator](../../app/Services/ReservationLockCoordinator.php#L13) requires a transaction and locks resource IDs in sorted order to reduce inconsistent lock ordering. [AvailabilityService](../../app/Services/AvailabilityService.php#L25) rechecks facility conflicts and equipment quantities under lock when called inside a transaction. The database adds unique keys for one linked child per parent, one item per resource/request, one decision per cycle/item, and idempotency keys; CHECKs protect intervals, allowed statuses, quantity bounds and decision evidence. See [request checks](../../database/migrations/0001_01_01_000004_create_requests_tables.php#L50), [equipment checks](../../database/migrations/0001_01_01_000006_create_operations_and_support_tables.php#L43), and [linked decision constraints](../../database/migrations/2026_12_01_180500_add_phase8a_linked_equipment_decisions.php#L30).

The DB cannot enforce every business rule: for example, a FK proves a request item points to an existing resource, but the service must check that it is an Equipment resource and that its quantities can be reserved for the time window. The presentation should say **database constraints plus transactional application checks**, rather than treating CHECKs alone as complete workflow enforcement. Restricting deletes preserves dependent records. Document files and signature images are referenced by paths, so DB FKs alone do not prove that a file still exists or is private. See [document migration](../../database/migrations/0001_01_01_000005_create_evidence_and_approval_tables.php#L68) and [signature service](../../app/Services/SignatureImageService.php#L94).

## Migrations, seeders, and isolated tests

The `migrations` table confirms the 12 migration names through [resource code sequences](../../database/migrations/2026_12_02_000001_create_resource_code_sequences_table.php#L12); it records what Laravel applied, while the live catalog above confirms current structures. [ReferenceDataSeeder](../../database/seeders/ReferenceDataSeeder.php#L15) upserts eight departments, eleven roles and five offices, and seeds Facility/Equipment code sequence rows. [DatabaseSeeder](../../database/seeders/DatabaseSeeder.php#L15) calls that seeder. Seeders populate reference data; migrations define or change structure. No seeder or migration was run for this review.

The test guard in [TestCase](../../tests/TestCase.php#L20) runs before database reset traits and refuses tests unless `APP_ENV=testing`, both configured drivers are MySQL, configured database is exactly `dwcc_space_pass_testing`, and a live `SELECT DATABASE()` returns that exact name. [verify_testing_database.php](../../tests/Support/verify_testing_database.php#L7) provides the same explicit preflight for worker scripts. The test database was **not** inspected or changed for this review; these are verified code safeguards, not proof that every possible external test command uses them. Do not run `migrate:fresh`, seeders, or resetting tests against `dwcc_space_pass`.

## Read-only SQL for the live defense

Run these in a MySQL client connected to the **application** database. First confirm the connection name. They use only `SELECT` and `SHOW`, return no passwords, tokens, signatures, email addresses, or personal names, and do not change records. Counts and statuses may differ by presentation day.

```sql
SELECT DATABASE() AS connected_database, VERSION() AS mysql_version;
SELECT COUNT(*) AS table_count
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE';
SELECT COUNT(*) AS applied_migrations FROM migrations;

SELECT code, name FROM departments ORDER BY code;
SELECT code, name FROM roles ORDER BY code;
SELECT o.code AS office_code, r.code AS manager_role
FROM offices o LEFT JOIN roles r ON r.id = o.manager_role_id
ORDER BY o.code;

SELECT kind, active, COUNT(*) AS resource_count,
       SUM(total_quantity) AS total_units,
       SUM(unavailable_quantity) AS unavailable_units
FROM resources GROUP BY kind, active ORDER BY kind, active;
SELECT type, status, COUNT(*) AS request_count
FROM requests GROUP BY type, status ORDER BY type, status;
SELECT public_reference, type, status, starts_at, ends_at,
       revision_number, workflow_round
FROM requests ORDER BY id DESC LIMIT 5;

SELECT p.public_reference AS facility_request,
       c.public_reference AS linked_equipment_request, c.status
FROM requests p JOIN requests c ON c.parent_request_id = p.id
ORDER BY p.id DESC LIMIT 5;
SELECT r.public_reference, ra.stage_key, ro.code AS reviewer_role,
       ra.decision, ra.occurred_at
FROM request_approvals ra
JOIN requests r ON r.id = ra.request_id
JOIN roles ro ON ro.id = ra.role_id
ORDER BY ra.id DESC LIMIT 10;
SELECT r.public_reference, em.type AS movement_type, em.quantity,
       em.item_condition, em.occurred_at
FROM equipment_movements em
JOIN request_items ri ON ri.id = em.request_item_id
JOIN requests r ON r.id = ri.request_id
ORDER BY em.id DESC LIMIT 10;
SELECT status, COUNT(*) AS cycles
FROM requester_decision_cycles GROUP BY status ORDER BY status;

SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'requests'
ORDER BY ORDINAL_POSITION;
SELECT TABLE_NAME, CONSTRAINT_NAME, CONSTRAINT_TYPE
FROM information_schema.TABLE_CONSTRAINTS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'request_items'
ORDER BY CONSTRAINT_TYPE, CONSTRAINT_NAME;
SHOW CREATE TABLE request_items;
```

**Demo explanation:** Start with `SELECT DATABASE()` to prove which schema is under inspection. Show table and migration counts, then reference catalogs. Show request status totals before selecting five recent nonpersonal request references. Follow one linked parent and child, trace its approval rows and movement rows, then inspect `request_items` constraints. If a query returns zero rows, say that it demonstrates the schema/query, not a currently populated workflow. The actual read-only snapshot on 2 December 2026 had 8 departments, 11 roles, 5 offices, 7 resources, 26 requests, 18 request items, 38 approval actions, 3 equipment movements, and 7 requester decision cycles. These are sample counts, not fixed system rules.

## Defense prompts for Lance

1. **Why 38 tables?** Thirty hold application/domain data, including accounts and evidence; eight are Laravel session, recovery, cache, queue, and migration infrastructure.
2. **Why use a FK?** It stops a row from pointing to an absent parent. It does not prove that the parent has the right business type or stage.
3. **Why are request snapshots duplicated?** A submitted form must retain the historical requester/department text even if the account later changes.
4. **Why are `request_items` totals stored if movements exist?** They allow direct current accountability checks. The transaction must keep totals and movement evidence consistent.
5. **How is double booking reduced?** Lock the relevant resource/request rows, recheck exact overlapping intervals or stock inside the transaction, and rely on constrained writes. A normal read outside that transaction is only advisory.
6. **Why unique idempotency keys?** Repeated browser or network submissions with the same actor/key cannot create duplicate action evidence.
7. **What do CHECKs enforce?** Examples include valid intervals, positive quantities and allowed decision values. Workflow stage ordering remains application logic.
8. **Why inspect `information_schema`?** It reports the live database structures, including what actually survived migration history and MySQL's own indexes.
9. **What does test isolation prove?** The base test class refuses the wrong environment/driver/database before reset traits; it does not mean tests were run today.
10. **Why is Service absent?** The current migration explicitly removed Service request/resource support; only Facility and Equipment are allowed now.
