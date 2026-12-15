# Complete Live Data Dictionary

Source: read-only MySQL 8.0.46 `information_schema` and `SHOW CREATE TABLE` inspection of local `dwcc_space_pass` on 2026-12-02. This describes **38 actual tables and 370 columns**, not the earlier proposed schema. `NULL` means nullable; `—` means no declared default. PK/AI = primary key/auto-increment. FK names and targets are physical constraints. Multi-column index order is listed under each table. No row data is included.

## Application-specific tables (30)

### `appeals`

Requester rejection appeals and resolutions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `appeals_request_id_foreign` → `requests.id` | NO | — | — | `appeals_request_id_foreign` | — |
| `submitted_by` | `bigint unsigned` | — | `appeals_submitted_by_foreign` → `users.id` | NO | — | — | `appeals_submitted_by_foreign` | — |
| `reason` | `text` | — | — | NO | — | — | — | — |
| `status` | `varchar(40)` | — | — | NO | `Pending` | — | — | — |
| `reviewed_by` | `bigint unsigned` | — | `appeals_reviewed_by_foreign` → `users.id` | YES | NULL | — | `appeals_reviewed_by_foreign` | — |
| `reviewing_role_id` | `bigint unsigned` | — | `appeals_reviewing_role_id_foreign` → `roles.id` | YES | NULL | — | `appeals_reviewing_role_id_foreign` | — |
| `resolution` | `text` | — | — | YES | NULL | — | — | — |
| `submitted_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `resolved_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `appeals_request_id_foreign` (`request_id`); `appeals_reviewed_by_foreign` (`reviewed_by`); `appeals_reviewing_role_id_foreign` (`reviewing_role_id`); `appeals_submitted_by_foreign` (`submitted_by`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `approval_action_documents`

Exact document/signature evidence for approval actions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `approval_action_id` | `bigint unsigned` | — | `approval_action_documents_approval_action_id_foreign` → `approval_actions.id` | NO | — | `uq_action_document` | `uq_action_document` | — |
| `document_version_id` | `bigint unsigned` | — | `approval_action_documents_document_version_id_foreign` → `document_versions.id` | NO | — | `uq_action_document` | `approval_action_documents_document_version_id_foreign`<br>`uq_action_document` | — |
| `signature_version_id` | `bigint unsigned` | — | `approval_action_documents_signature_version_id_foreign` → `signature_versions.id` | YES | NULL | — | `approval_action_documents_signature_version_id_foreign` | — |
| `signer_user_id` | `bigint unsigned` | — | `approval_action_documents_signer_user_id_foreign` → `users.id` | NO | — | — | `approval_action_documents_signer_user_id_foreign` | — |
| `document_sha256` | `char(64)` | — | — | NO | — | — | — | — |
| `signer_name_snapshot` | `varchar(255)` | — | — | NO | — | — | — | — |
| `signer_role_snapshot` | `varchar(100)` | — | — | NO | — | — | — | — |
| `signed_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `approval_action_documents_document_version_id_foreign` (`document_version_id`); `approval_action_documents_signature_version_id_foreign` (`signature_version_id`); `approval_action_documents_signer_user_id_foreign` (`signer_user_id`); `PRIMARY` (`id`); `uq_action_document` (`approval_action_id`, `document_version_id`)

**CHECK constraints:** none

### `approval_actions`

Signed reviewer actions and consent snapshots.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `approval_actions_request_id_foreign` → `requests.id` | NO | — | — | `approval_actions_request_id_stage_key_workflow_round_index` | — |
| `actor_id` | `bigint unsigned` | — | `approval_actions_actor_id_foreign` → `users.id` | NO | — | `approval_actions_actor_id_idempotency_key_unique` | `approval_actions_actor_id_idempotency_key_unique` | — |
| `action_type` | `varchar(50)` | — | — | NO | — | — | — | — |
| `stage_key` | `varchar(100)` | — | — | NO | — | — | `approval_actions_request_id_stage_key_workflow_round_index` | — |
| `workflow_round` | `int unsigned` | — | — | NO | — | — | `approval_actions_request_id_stage_key_workflow_round_index` | — |
| `revision_number` | `int unsigned` | — | — | NO | — | — | — | — |
| `consent_text_version` | `varchar(100)` | — | — | NO | — | — | — | — |
| `consent_snapshot` | `text` | — | — | NO | — | — | — | — |
| `reauthenticated_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `confirmed_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `idempotency_key` | `varchar(128)` | — | — | YES | NULL | `approval_actions_actor_id_idempotency_key_unique` | `approval_actions_actor_id_idempotency_key_unique` | — |
| `request_lock_version` | `bigint unsigned` | — | — | NO | — | — | — | — |
| `outcome` | `varchar(40)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `approval_actions_actor_id_idempotency_key_unique` (`actor_id`, `idempotency_key`); `approval_actions_request_id_stage_key_workflow_round_index` (`request_id`, `stage_key`, `workflow_round`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `attachments`

Private uploaded-file metadata and hash.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `document_version_id` | `bigint unsigned` | — | `attachments_document_version_id_foreign` → `document_versions.id` | YES | NULL | — | `attachments_document_version_id_index` | — |
| `uploaded_by` | `bigint unsigned` | — | `attachments_uploaded_by_foreign` → `users.id` | NO | — | — | `attachments_uploaded_by_foreign` | — |
| `disk` | `varchar(50)` | — | — | NO | — | `attachments_disk_path_unique` | `attachments_disk_path_unique` | — |
| `path` | `varchar(500)` | — | — | NO | — | `attachments_disk_path_unique` | `attachments_disk_path_unique` | — |
| `original_name` | `varchar(255)` | — | — | NO | — | — | — | — |
| `detected_mime` | `varchar(100)` | — | — | NO | — | — | — | — |
| `byte_size` | `bigint unsigned` | — | — | NO | — | — | — | — |
| `sha256` | `char(64)` | — | — | NO | — | — | — | — |
| `created_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `attachments_disk_path_unique` (`disk`, `path`); `attachments_document_version_id_index` (`document_version_id`); `attachments_uploaded_by_foreign` (`uploaded_by`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `audit_events`

Security and business audit trail.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `actor_id` | `bigint unsigned` | — | `audit_events_actor_id_foreign` → `users.id` | YES | NULL | — | `audit_events_actor_id_occurred_at_index` | — |
| `actor_role_snapshot` | `varchar(100)` | — | — | YES | NULL | — | — | — |
| `actor_department_snapshot` | `varchar(150)` | — | — | YES | NULL | — | — | — |
| `action` | `varchar(100)` | — | — | NO | — | — | — | — |
| `auditable_type` | `varchar(100)` | — | — | YES | NULL | — | `audit_events_auditable_type_auditable_id_index` | — |
| `auditable_id` | `bigint unsigned` | — | — | YES | NULL | — | `audit_events_auditable_type_auditable_id_index` | — |
| `outcome` | `varchar(30)` | — | — | NO | — | — | — | — |
| `details` | `json` | — | — | YES | NULL | — | — | — |
| `correlation_id` | `char(36)` | — | — | YES | NULL | — | — | — |
| `occurred_at` | `datetime(6)` | — | — | NO | — | — | `audit_events_actor_id_occurred_at_index` | — |

**Indexes (ordered columns):** `audit_events_actor_id_occurred_at_index` (`actor_id`, `occurred_at`); `audit_events_auditable_type_auditable_id_index` (`auditable_type`, `auditable_id`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `departments`

Academic department directory.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `name` | `varchar(150)` | — | — | NO | — | `departments_name_unique` | `departments_name_unique` | — |
| `code` | `varchar(50)` | — | — | NO | — | `departments_code_unique` | `departments_code_unique` | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `departments_code_unique` (`code`); `departments_name_unique` (`name`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `document_versions`

Immutable request-document versions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | `document_versions_id_document_id_unique` | `document_versions_id_document_id_unique`<br>`PRIMARY` | — |
| `document_id` | `bigint unsigned` | — | `document_versions_document_id_foreign` → `request_documents.id` | NO | — | `document_versions_document_id_version_number_unique`<br>`document_versions_id_document_id_unique` | `document_versions_document_id_version_number_unique`<br>`document_versions_id_document_id_unique` | — |
| `version_number` | `int unsigned` | — | — | NO | — | `document_versions_document_id_version_number_unique` | `document_versions_document_id_version_number_unique` | — |
| `content_snapshot` | `json` | — | — | YES | NULL | — | — | — |
| `storage_path` | `varchar(500)` | — | — | YES | NULL | — | — | — |
| `content_sha256` | `char(64)` | — | — | NO | — | — | `document_versions_content_sha256_index` | — |
| `created_by` | `bigint unsigned` | — | `document_versions_created_by_foreign` → `users.id` | NO | — | — | `document_versions_created_by_foreign` | — |
| `superseded_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `created_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `document_versions_content_sha256_index` (`content_sha256`); `document_versions_created_by_foreign` (`created_by`); `document_versions_document_id_version_number_unique` (`document_id`, `version_number`); `document_versions_id_document_id_unique` (`id`, `document_id`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `equipment_incidents`

Damage/loss incident records.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `equipment_incidents_request_id_foreign` → `requests.id` | NO | — | — | `equipment_incidents_request_id_foreign` | — |
| `request_item_id` | `bigint unsigned` | — | `equipment_incidents_request_item_id_foreign` → `request_items.id` | NO | — | — | `equipment_incidents_request_item_id_foreign` | — |
| `resource_id` | `bigint unsigned` | — | `equipment_incidents_resource_id_foreign` → `resources.id` | NO | — | — | `equipment_incidents_resource_id_foreign` | — |
| `movement_id` | `bigint unsigned` | — | `equipment_incidents_movement_id_foreign` → `equipment_movements.id` | YES | NULL | — | `equipment_incidents_movement_id_foreign` | — |
| `reported_by` | `bigint unsigned` | — | `equipment_incidents_reported_by_foreign` → `users.id` | NO | — | — | `equipment_incidents_reported_by_foreign` | — |
| `type` | `varchar(20)` | — | — | NO | — | — | — | `equipment_incidents_type_chk` |
| `quantity` | `int unsigned` | — | — | NO | — | — | — | `equipment_incidents_quantity_chk` |
| `details` | `text` | — | — | NO | — | — | — | — |
| `occurred_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `equipment_incidents_movement_id_foreign` (`movement_id`); `equipment_incidents_reported_by_foreign` (`reported_by`); `equipment_incidents_request_id_foreign` (`request_id`); `equipment_incidents_request_item_id_foreign` (`request_item_id`); `equipment_incidents_resource_id_foreign` (`resource_id`); `PRIMARY` (`id`)

**CHECK constraints:** `equipment_incidents_quantity_chk`: <code>(`quantity` &gt; 0)</code>; `equipment_incidents_type_chk`: <code>(`type` in (_utf8mb4'Damaged',_utf8mb4'Lost'))</code>

### `equipment_movements`

Equipment release/return/loss ledger.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_item_id` | `bigint unsigned` | — | `equipment_movements_request_item_id_foreign` → `request_items.id` | NO | — | — | `equipment_movements_request_item_id_occurred_at_index` | — |
| `resource_id` | `bigint unsigned` | — | `equipment_movements_resource_id_foreign` → `resources.id` | NO | — | — | `equipment_movements_resource_id_foreign` | — |
| `actor_id` | `bigint unsigned` | — | `equipment_movements_actor_id_foreign` → `users.id` | NO | — | `equipment_movements_actor_id_idempotency_key_unique` | `equipment_movements_actor_id_idempotency_key_unique` | — |
| `type` | `varchar(20)` | — | — | NO | — | — | — | `equipment_movements_type_chk` |
| `quantity` | `int unsigned` | — | — | NO | — | — | — | `equipment_movements_quantity_chk` |
| `item_condition` | `varchar(30)` | — | — | YES | NULL | — | — | — |
| `remarks` | `text` | — | — | YES | NULL | — | — | — |
| `occurred_at` | `datetime(6)` | — | — | NO | — | — | `equipment_movements_request_item_id_occurred_at_index` | — |
| `idempotency_key` | `varchar(128)` | — | — | YES | NULL | `equipment_movements_actor_id_idempotency_key_unique` | `equipment_movements_actor_id_idempotency_key_unique` | — |

**Indexes (ordered columns):** `equipment_movements_actor_id_idempotency_key_unique` (`actor_id`, `idempotency_key`); `equipment_movements_request_item_id_occurred_at_index` (`request_item_id`, `occurred_at`); `equipment_movements_resource_id_foreign` (`resource_id`); `PRIMARY` (`id`)

**CHECK constraints:** `equipment_movements_quantity_chk`: <code>(`quantity` &gt; 0)</code>; `equipment_movements_type_chk`: <code>(`type` in (_utf8mb4'release',_utf8mb4'return',_utf8mb4'loss'))</code>

### `idempotency_keys`

Duplicate-action protection.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `actor_id` | `bigint unsigned` | — | `idempotency_keys_actor_id_foreign` → `users.id` | NO | — | `idempotency_keys_actor_id_key_unique` | `idempotency_keys_actor_id_key_unique` | — |
| `key` | `varchar(128)` | — | — | NO | — | `idempotency_keys_actor_id_key_unique` | `idempotency_keys_actor_id_key_unique` | — |
| `action` | `varchar(100)` | — | — | NO | — | — | — | — |
| `request_id` | `bigint unsigned` | — | `idempotency_keys_request_id_foreign` → `requests.id` | YES | NULL | — | `idempotency_keys_request_id_foreign` | — |
| `request_hash` | `char(64)` | — | — | NO | — | — | — | — |
| `response_snapshot` | `json` | — | — | YES | NULL | — | — | — |
| `created_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `expires_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `idempotency_keys_actor_id_key_unique` (`actor_id`, `key`); `idempotency_keys_request_id_foreign` (`request_id`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `notifications`

In-system notifications and read state.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `char(36)` | PK | — | NO | — | — | `PRIMARY` | — |
| `type` | `varchar(255)` | — | — | NO | — | — | — | — |
| `notifiable_type` | `varchar(255)` | — | — | NO | — | — | `ix_notifications_recipient` | — |
| `notifiable_id` | `bigint unsigned` | — | — | NO | — | — | `ix_notifications_recipient` | — |
| `data` | `json` | — | — | NO | — | — | — | — |
| `read_at` | `datetime(6)` | — | — | YES | NULL | — | `ix_notifications_recipient` | — |
| `request_id` | `bigint unsigned` | — | `notifications_request_id_foreign` → `requests.id` | YES | NULL | — | `notifications_request_id_foreign` | — |
| `requester_decision_cycle_id` | `bigint unsigned` | — | `notifications_requester_decision_cycle_id_foreign` → `requester_decision_cycles.id` | YES | NULL | `uq_notifications_requester_cycle` | `uq_notifications_requester_cycle` | — |
| `delivery_channel` | `varchar(30)` | — | — | NO | `database` | — | — | — |
| `delivery_status` | `varchar(30)` | — | — | NO | `created` | — | — | — |
| `delivery_error` | `text` | — | — | YES | NULL | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | `ix_notifications_recipient` | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `ix_notifications_recipient` (`notifiable_type`, `notifiable_id`, `read_at`, `created_at`); `notifications_request_id_foreign` (`request_id`); `PRIMARY` (`id`); `uq_notifications_requester_cycle` (`requester_decision_cycle_id`)

**CHECK constraints:** none

### `offices`

Managing office directory.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `name` | `varchar(150)` | — | — | NO | — | `offices_name_unique` | `offices_name_unique` | — |
| `code` | `varchar(60)` | — | — | NO | — | `offices_code_unique` | `offices_code_unique` | — |
| `manager_role_id` | `bigint unsigned` | — | `offices_manager_role_id_foreign` → `roles.id` | YES | NULL | — | `offices_manager_role_id_foreign` | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `offices_code_unique` (`code`); `offices_manager_role_id_foreign` (`manager_role_id`); `offices_name_unique` (`name`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `personnel_assignments`

Departmental Adviser/Dean assignments.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `department_id` | `bigint unsigned` | — | `personnel_assignments_department_id_foreign` → `departments.id` | NO | — | — | `personnel_assignments_department_id_role_id_active_index` | — |
| `role_id` | `bigint unsigned` | — | `personnel_assignments_role_id_foreign` → `roles.id` | NO | — | — | `personnel_assignments_department_id_role_id_active_index`<br>`personnel_assignments_role_id_foreign` | — |
| `user_id` | `bigint unsigned` | — | `personnel_assignments_user_id_foreign` → `users.id` | NO | — | — | `personnel_assignments_user_id_index` | — |
| `assigned_by` | `bigint unsigned` | — | `personnel_assignments_assigned_by_foreign` → `users.id` | NO | — | — | `personnel_assignments_assigned_by_foreign` | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | `personnel_assignments_department_id_role_id_active_index` | — |
| `starts_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `ends_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `personnel_assignments_assigned_by_foreign` (`assigned_by`); `personnel_assignments_department_id_role_id_active_index` (`department_id`, `role_id`, `active`); `personnel_assignments_role_id_foreign` (`role_id`); `personnel_assignments_user_id_index` (`user_id`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `request_approvals`

Reviewer decisions and self-endorsements.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `request_approvals_request_id_foreign` → `requests.id` | NO | — | `uq_request_stage_role_round` | `request_approvals_request_id_stage_key_workflow_round_index`<br>`uq_request_stage_role_round` | — |
| `approval_action_id` | `bigint unsigned` | — | `request_approvals_approval_action_id_foreign` → `approval_actions.id` | NO | — | — | `request_approvals_approval_action_id_foreign` | — |
| `stage_key` | `varchar(100)` | — | — | NO | — | `uq_request_stage_role_round` | `request_approvals_request_id_stage_key_workflow_round_index`<br>`uq_request_stage_role_round` | — |
| `workflow_round` | `int unsigned` | — | — | NO | — | `uq_request_stage_role_round` | `request_approvals_request_id_stage_key_workflow_round_index`<br>`uq_request_stage_role_round` | — |
| `revision_number` | `int unsigned` | — | — | NO | — | — | — | — |
| `role_id` | `bigint unsigned` | — | `request_approvals_role_id_foreign` → `roles.id` | NO | — | `uq_request_stage_role_round` | `request_approvals_role_id_foreign`<br>`uq_request_stage_role_round` | — |
| `actor_id` | `bigint unsigned` | — | `request_approvals_actor_id_foreign` → `users.id` | NO | — | — | `request_approvals_actor_id_foreign` | — |
| `decision` | `varchar(30)` | — | — | NO | — | — | — | — |
| `remarks` | `text` | — | — | YES | NULL | — | — | — |
| `occurred_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `request_approvals_actor_id_foreign` (`actor_id`); `request_approvals_approval_action_id_foreign` (`approval_action_id`); `request_approvals_request_id_stage_key_workflow_round_index` (`request_id`, `stage_key`, `workflow_round`); `request_approvals_role_id_foreign` (`role_id`); `uq_request_stage_role_round` (`request_id`, `stage_key`, `role_id`, `workflow_round`)

**CHECK constraints:** none

### `request_documents`

Logical request documents.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | `request_documents_current_version_id_id_foreign` → `document_versions.document_id` | NO | — | — | `PRIMARY`<br>`request_documents_current_version_id_id_foreign` | — |
| `request_id` | `bigint unsigned` | — | `request_documents_request_id_foreign` → `requests.id` | NO | — | `request_documents_request_id_kind_unique` | `request_documents_request_id_kind_unique` | — |
| `kind` | `varchar(50)` | — | — | NO | — | `request_documents_request_id_kind_unique` | `request_documents_request_id_kind_unique` | — |
| `title` | `varchar(255)` | — | — | NO | — | — | — | — |
| `shared_group_key` | `varchar(100)` | — | — | YES | NULL | — | — | — |
| `current_version_id` | `bigint unsigned` | — | `request_documents_current_version_id_id_foreign` → `document_versions.id` | YES | NULL | — | `request_documents_current_version_id_id_foreign` | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `request_documents_current_version_id_id_foreign` (`current_version_id`, `id`); `request_documents_request_id_kind_unique` (`request_id`, `kind`)

**CHECK constraints:** none

### `request_events`

Request lifecycle event history.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `request_events_request_id_foreign` → `requests.id` | NO | — | — | `request_events_request_id_occurred_at_index` | — |
| `actor_id` | `bigint unsigned` | — | `request_events_actor_id_foreign` → `users.id` | YES | NULL | — | `request_events_actor_id_foreign` | — |
| `event_type` | `varchar(80)` | — | — | NO | — | — | — | — |
| `from_status` | `varchar(40)` | — | — | YES | NULL | — | — | — |
| `to_status` | `varchar(40)` | — | — | YES | NULL | — | — | — |
| `details` | `json` | — | — | YES | NULL | — | — | — |
| `occurred_at` | `datetime(6)` | — | — | NO | — | — | `request_events_request_id_occurred_at_index` | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `request_events_actor_id_foreign` (`actor_id`); `request_events_request_id_occurred_at_index` (`request_id`, `occurred_at`)

**CHECK constraints:** none

### `request_item_decisions`

Linked equipment item decisions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | `uq_item_decision_exclusion_evidence` | `PRIMARY`<br>`uq_item_decision_exclusion_evidence` | — |
| `cycle_id` | `bigint unsigned` | — | `request_item_decisions_cycle_id_foreign` → `requester_decision_cycles.id` | NO | — | `uq_item_decision_cycle_item` | `uq_item_decision_cycle_item` | — |
| `request_id` | `bigint unsigned` | — | `request_item_decisions_request_id_foreign` → `requests.id` | NO | — | — | `ix_item_decision_request_stage` | — |
| `linked_request_id` | `bigint unsigned` | — | `request_item_decisions_linked_request_id_foreign` → `requests.id` | NO | — | — | `request_item_decisions_linked_request_id_foreign` | — |
| `request_item_id` | `bigint unsigned` | — | `request_item_decisions_request_item_id_foreign` → `request_items.id` | NO | — | `uq_item_decision_action_item`<br>`uq_item_decision_cycle_item`<br>`uq_item_decision_exclusion_evidence` | `ix_item_decision_item_round`<br>`uq_item_decision_action_item`<br>`uq_item_decision_cycle_item`<br>`uq_item_decision_exclusion_evidence` | — |
| `approval_action_id` | `bigint unsigned` | — | `request_item_decisions_approval_action_id_foreign` → `approval_actions.id` | NO | — | `uq_item_decision_action_item` | `uq_item_decision_action_item` | — |
| `office_id` | `bigint unsigned` | — | `request_item_decisions_office_id_foreign` → `offices.id` | NO | — | — | `ix_item_decision_office_time` | — |
| `actor_id` | `bigint unsigned` | — | `request_item_decisions_actor_id_foreign` → `users.id` | NO | — | — | `request_item_decisions_actor_id_foreign` | — |
| `role_id` | `bigint unsigned` | — | `request_item_decisions_role_id_foreign` → `roles.id` | NO | — | — | `request_item_decisions_role_id_foreign` | — |
| `stage_key` | `varchar(100)` | — | — | NO | — | — | `ix_item_decision_request_stage` | — |
| `workflow_round` | `int unsigned` | — | — | NO | — | — | `ix_item_decision_item_round`<br>`ix_item_decision_request_stage` | — |
| `revision_number` | `int unsigned` | — | — | NO | — | — | — | — |
| `decision` | `varchar(20)` | — | — | NO | — | `uq_item_decision_exclusion_evidence` | `uq_item_decision_exclusion_evidence` | `item_decision_reason_chk`<br>`item_decision_value_chk` |
| `reason` | `text` | — | — | YES | NULL | — | — | `item_decision_reason_chk` |
| `decided_at` | `datetime(6)` | — | — | NO | — | — | `ix_item_decision_office_time` | — |
| `created_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `ix_item_decision_item_round` (`request_item_id`, `workflow_round`); `ix_item_decision_office_time` (`office_id`, `decided_at`); `ix_item_decision_request_stage` (`request_id`, `workflow_round`, `stage_key`); `PRIMARY` (`id`); `request_item_decisions_actor_id_foreign` (`actor_id`); `request_item_decisions_linked_request_id_foreign` (`linked_request_id`); `request_item_decisions_role_id_foreign` (`role_id`); `uq_item_decision_action_item` (`approval_action_id`, `request_item_id`); `uq_item_decision_cycle_item` (`cycle_id`, `request_item_id`); `uq_item_decision_exclusion_evidence` (`id`, `request_item_id`, `decision`)

**CHECK constraints:** `item_decision_reason_chk`: <code>(((`decision` = _utf8mb4'Approved') and (`reason` is null)) or ((`decision` = _utf8mb4'Rejected') and (`reason` is not null) and (char_length(trim(`reason`)) &gt;= 8)))</code>; `item_decision_value_chk`: <code>(`decision` in (_utf8mb4'Approved',_utf8mb4'Rejected'))</code>

### `request_items`

Requested equipment and accountability balances. `exclusion_decision` is a **STORED GENERATED** column: `CASE WHEN fulfillment_status = 'Excluded' THEN 'Rejected' ELSE NULL END`; it is not freely entered by the user.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | `fk_request_items_exclusion_decision` → `request_item_decisions.request_item_id` | NO | — | — | `fk_request_items_exclusion_decision`<br>`PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `request_items_request_id_foreign` → `requests.id` | NO | — | `request_items_request_id_resource_id_unique` | `ix_request_items_fulfillment`<br>`request_items_request_id_resource_id_unique` | — |
| `resource_id` | `bigint unsigned` | — | `request_items_resource_id_foreign` → `resources.id` | NO | — | `request_items_request_id_resource_id_unique` | `ix_request_items_fulfillment`<br>`request_items_request_id_resource_id_unique`<br>`request_items_resource_id_index` | — |
| `requested_quantity` | `int unsigned` | — | — | NO | — | — | — | `request_items_released_qty_chk`<br>`request_items_requested_qty_chk` |
| `released_quantity` | `int unsigned` | — | — | NO | `0` | — | — | `request_items_released_qty_chk`<br>`request_items_returned_qty_chk` |
| `returned_quantity` | `int unsigned` | — | — | NO | `0` | — | — | `request_items_returned_qty_chk` |
| `lost_quantity` | `int unsigned` | — | — | NO | `0` | — | — | `request_items_returned_qty_chk` |
| `latest_condition` | `varchar(30)` | — | — | YES | NULL | — | — | — |
| `fulfillment_status` | `varchar(20)` | — | — | NO | `Active` | — | `ix_request_items_fulfillment` | `request_items_exclusion_chk`<br>`request_items_fulfillment_chk` |
| `excluded_at` | `datetime(6)` | — | — | YES | NULL | — | — | `request_items_exclusion_chk` |
| `excluded_by_item_decision_id` | `bigint unsigned` | — | `fk_request_items_exclusion_decision` → `request_item_decisions.id` | YES | NULL | — | `fk_request_items_exclusion_decision` | `request_items_exclusion_chk` |
| `exclusion_decision` | `varchar(20)` | — | `fk_request_items_exclusion_decision` → `request_item_decisions.decision` | YES | NULL | — | `fk_request_items_exclusion_decision` | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `fk_request_items_exclusion_decision` (`excluded_by_item_decision_id`, `id`, `exclusion_decision`); `ix_request_items_fulfillment` (`request_id`, `fulfillment_status`, `resource_id`); `PRIMARY` (`id`); `request_items_request_id_resource_id_unique` (`request_id`, `resource_id`); `request_items_resource_id_index` (`resource_id`)

**CHECK constraints:** `request_items_exclusion_chk`: <code>(((`fulfillment_status` = _utf8mb4'Active') and (`excluded_at` is null) and (`excluded_by_item_decision_id` is null)) or ((`fulfillment_status` = _utf8mb4'Excluded') and (`excluded_at` is not null) and (`excluded_by_item_decision_id` is not null)))</code>; `request_items_fulfillment_chk`: <code>(`fulfillment_status` in (_utf8mb4'Active',_utf8mb4'Excluded'))</code>; `request_items_released_qty_chk`: <code>(`released_quantity` &lt;= `requested_quantity`)</code>; `request_items_requested_qty_chk`: <code>(`requested_quantity` &gt; 0)</code>; `request_items_returned_qty_chk`: <code>((`returned_quantity` + `lost_quantity`) &lt;= `released_quantity`)</code>

### `requester_decision_cycles`

Requester decision pause/cycle state. `unresolved_request_id` is a **STORED GENERATED** column: it equals `request_id` only while status is `Collecting` or `Awaiting`; otherwise it is NULL. Its UNIQUE index prevents multiple unresolved cycles for one request.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `request_id` | `bigint unsigned` | — | `requester_decision_cycles_request_id_foreign` → `requests.id` | NO | — | `uq_requester_cycle_round_stage` | `ix_requester_cycle_status`<br>`uq_requester_cycle_round_stage` | — |
| `linked_request_id` | `bigint unsigned` | — | `requester_decision_cycles_linked_request_id_foreign` → `requests.id` | NO | — | — | `ix_requester_cycle_linked_round` | — |
| `stage_key` | `varchar(100)` | — | — | NO | — | `uq_requester_cycle_round_stage` | `uq_requester_cycle_round_stage` | — |
| `workflow_round` | `int unsigned` | — | — | NO | — | `uq_requester_cycle_round_stage` | `ix_requester_cycle_linked_round`<br>`uq_requester_cycle_round_stage` | — |
| `revision_number` | `int unsigned` | — | — | NO | — | — | — | — |
| `status` | `varchar(30)` | — | — | NO | `Collecting` | — | `ix_requester_cycle_status` | `requester_cycle_status_chk`<br>`requester_cycle_times_chk` |
| `unresolved_request_id` | `bigint unsigned` | — | — | YES | NULL | `uq_requester_cycle_unresolved` | `uq_requester_cycle_unresolved` | — |
| `opened_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `completed_at` | `datetime(6)` | — | — | YES | NULL | — | — | `requester_cycle_times_chk` |
| `awaiting_at` | `datetime(6)` | — | — | YES | NULL | — | — | `requester_cycle_times_chk` |
| `notified_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `resolved_at` | `datetime(6)` | — | — | YES | NULL | — | — | `requester_cycle_times_chk` |
| `terminated_at` | `datetime(6)` | — | — | YES | NULL | — | — | `requester_cycle_times_chk` |
| `termination_reason` | `text` | — | — | YES | NULL | — | — | `requester_cycle_times_chk` |
| `terminated_by_action_id` | `bigint unsigned` | — | `requester_decision_cycles_terminated_by_action_id_foreign` → `approval_actions.id` | YES | NULL | — | `requester_decision_cycles_terminated_by_action_id_foreign` | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `ix_requester_cycle_linked_round` (`linked_request_id`, `workflow_round`); `ix_requester_cycle_status` (`request_id`, `status`); `PRIMARY` (`id`); `requester_decision_cycles_terminated_by_action_id_foreign` (`terminated_by_action_id`); `uq_requester_cycle_round_stage` (`request_id`, `workflow_round`, `stage_key`); `uq_requester_cycle_unresolved` (`unresolved_request_id`)

**CHECK constraints:** `requester_cycle_status_chk`: <code>(`status` in (_utf8mb4'Collecting',_utf8mb4'Completed',_utf8mb4'Awaiting',_utf8mb4'Resolved',_utf8mb4'Terminated'))</code>; `requester_cycle_times_chk`: <code>(((`status` = _utf8mb4'Collecting') and (`completed_at` is null) and (`awaiting_at` is null) and (`resolved_at` is null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Completed') and (`completed_at` is not null) and (`awaiting_at` is null) and (`resolved_at` is null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Awaiting') and (`completed_at` is null) and (`awaiting_at` is not null) and (`resolved_at` is null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Resolved') and (`completed_at` is null) and (`awaiting_at` is not null) and (`resolved_at` is not null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Terminated') and (`resolved_at` is null) and (`terminated_at` is not null) and (char_length(trim(`termination_reason`)) &gt;= 8)))</code>

### `requester_decision_document_versions`

Requester-decision to document-version join table.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `requester_decision_id` | `bigint unsigned` | — | `fk_requester_decision_docs_decision` → `requester_decisions.id` | NO | — | `uq_requester_decision_document`<br>`uq_requester_decision_kind` | `uq_requester_decision_document`<br>`uq_requester_decision_kind` | — |
| `document_version_id` | `bigint unsigned` | — | `fk_requester_decision_docs_version` → `document_versions.id` | NO | — | `uq_requester_decision_document` | `fk_requester_decision_docs_version`<br>`uq_requester_decision_document` | — |
| `document_kind` | `varchar(50)` | — | — | NO | — | `uq_requester_decision_kind` | `uq_requester_decision_kind` | `requester_decision_document_kind_chk` |

**Indexes (ordered columns):** `fk_requester_decision_docs_version` (`document_version_id`); `PRIMARY` (`id`); `uq_requester_decision_document` (`requester_decision_id`, `document_version_id`); `uq_requester_decision_kind` (`requester_decision_id`, `document_kind`)

**CHECK constraints:** `requester_decision_document_kind_chk`: <code>(`document_kind` in (_utf8mb4'main',_utf8mb4'linked_equipment'))</code>

### `requester_decisions`

Continue/Cancel choices and consent evidence.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `cycle_id` | `bigint unsigned` | — | `requester_decisions_cycle_id_foreign` → `requester_decision_cycles.id` | NO | — | `uq_requester_decision_cycle` | `uq_requester_decision_cycle` | — |
| `request_id` | `bigint unsigned` | — | `requester_decisions_request_id_foreign` → `requests.id` | NO | — | — | `ix_requester_decision_request_time` | — |
| `requester_id` | `bigint unsigned` | — | `requester_decisions_requester_id_foreign` → `users.id` | NO | — | `uq_requester_decision_idempotency` | `uq_requester_decision_idempotency` | — |
| `decision` | `varchar(20)` | — | — | NO | — | — | — | `requester_decision_target_chk`<br>`requester_decision_value_chk` |
| `from_workflow_round` | `int unsigned` | — | — | NO | — | — | — | — |
| `from_revision_number` | `int unsigned` | — | — | NO | — | — | — | — |
| `to_workflow_round` | `int unsigned` | — | — | YES | NULL | — | — | `requester_decision_target_chk` |
| `to_revision_number` | `int unsigned` | — | — | YES | NULL | — | — | `requester_decision_target_chk` |
| `request_lock_version` | `bigint unsigned` | — | — | NO | — | — | — | — |
| `idempotency_key` | `varchar(128)` | — | — | NO | — | `uq_requester_decision_idempotency` | `uq_requester_decision_idempotency` | — |
| `confirmation_text_version` | `varchar(100)` | — | — | NO | — | — | — | — |
| `confirmation_snapshot` | `text` | — | — | NO | — | — | — | — |
| `reauthenticated_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `decided_at` | `datetime(6)` | — | — | NO | — | — | `ix_requester_decision_request_time` | — |
| `created_at` | `datetime(6)` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `ix_requester_decision_request_time` (`request_id`, `decided_at`); `PRIMARY` (`id`); `uq_requester_decision_cycle` (`cycle_id`); `uq_requester_decision_idempotency` (`requester_id`, `idempotency_key`)

**CHECK constraints:** `requester_decision_target_chk`: <code>(((`decision` = _utf8mb4'Continue') and (`to_workflow_round` is not null) and (`to_revision_number` is not null)) or ((`decision` = _utf8mb4'Cancel') and (`to_workflow_round` is null) and (`to_revision_number` is null)))</code>; `requester_decision_value_chk`: <code>(`decision` in (_utf8mb4'Continue',_utf8mb4'Cancel'))</code>

### `requests`

Facility/Equipment requests and linked child records.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `public_reference` | `varchar(100)` | — | — | NO | — | `requests_public_reference_unique` | `requests_public_reference_unique` | — |
| `type` | `varchar(20)` | — | — | NO | — | — | `requests_parent_request_id_type_index` | `requests_parent_type_chk`<br>`requests_type_chk` |
| `requester_id` | `bigint unsigned` | — | `requests_requester_id_foreign` → `users.id` | NO | — | — | `requests_requester_id_status_index` | — |
| `department_id` | `bigint unsigned` | — | `requests_department_id_foreign` → `departments.id` | NO | — | — | `requests_department_id_foreign` | — |
| `facility_resource_id` | `bigint unsigned` | — | `requests_facility_resource_id_foreign` → `resources.id` | YES | NULL | — | `requests_facility_resource_id_foreign` | — |
| `parent_request_id` | `bigint unsigned` | — | `requests_parent_request_id_foreign` → `requests.id` | YES | NULL | `requests_parent_request_id_unique` | `requests_parent_request_id_index`<br>`requests_parent_request_id_type_index`<br>`requests_parent_request_id_unique` | `requests_parent_type_chk` |
| `title` | `varchar(255)` | — | — | YES | NULL | — | — | — |
| `classification` | `varchar(30)` | — | — | YES | NULL | — | — | — |
| `purpose` | `text` | — | — | YES | NULL | — | — | — |
| `location` | `varchar(255)` | — | — | YES | NULL | — | — | — |
| `starts_at` | `datetime(6)` | — | — | YES | NULL | — | `requests_status_starts_at_ends_at_index` | `requests_interval_chk` |
| `ends_at` | `datetime(6)` | — | — | YES | NULL | — | `requests_status_starts_at_ends_at_index` | `requests_interval_chk` |
| `applied_on` | `date` | — | — | NO | — | — | — | — |
| `status` | `varchar(40)` | — | — | NO | `Draft` | — | `requests_requester_id_status_index`<br>`requests_status_starts_at_ends_at_index` | `requests_status_chk` |
| `requester_name_snapshot` | `varchar(255)` | — | — | NO | — | — | — | — |
| `requester_role_snapshot` | `varchar(100)` | — | — | NO | — | — | — | — |
| `department_snapshot` | `varchar(150)` | — | — | NO | — | — | — | — |
| `rejection_reason` | `text` | — | — | YES | NULL | — | — | — |
| `revision_reason` | `text` | — | — | YES | NULL | — | — | — |
| `cancellation_reason` | `text` | — | — | YES | NULL | — | — | — |
| `revocation_reason` | `text` | — | — | YES | NULL | — | — | — |
| `optimistic_version` | `bigint unsigned` | — | — | NO | `0` | — | — | — |
| `revision_number` | `int unsigned` | — | — | NO | `1` | — | — | — |
| `workflow_round` | `int unsigned` | — | — | NO | `1` | — | — | — |
| `submitted_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `cancelled_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `expired_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `completed_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `requests_department_id_foreign` (`department_id`); `requests_facility_resource_id_foreign` (`facility_resource_id`); `requests_parent_request_id_index` (`parent_request_id`); `requests_parent_request_id_type_index` (`parent_request_id`, `type`); `requests_parent_request_id_unique` (`parent_request_id`); `requests_public_reference_unique` (`public_reference`); `requests_requester_id_status_index` (`requester_id`, `status`); `requests_status_starts_at_ends_at_index` (`status`, `starts_at`, `ends_at`)

**CHECK constraints:** `requests_interval_chk`: <code>((`starts_at` is null) or (`ends_at` is null) or (`ends_at` &gt; `starts_at`))</code>; `requests_parent_type_chk`: <code>((`parent_request_id` is null) or (`type` = _utf8mb4'Equipment'))</code>; `requests_status_chk`: <code>(`status` in (_utf8mb4'Draft',_utf8mb4'Submitted',_utf8mb4'Pending Approval',_utf8mb4'Awaiting Requester Decision',_utf8mb4'Approved',_utf8mb4'Returned for Revision',_utf8mb4'Rejected',_utf8mb4'Appeal Pending',_utf8mb4'Cancelled',_utf8mb4'Revoked',_utf8mb4'Expired',_utf8mb4'Completed'))</code>; `requests_type_chk`: <code>(`type` in (_utf8mb4'Facility',_utf8mb4'Equipment'))</code>

### `resource_code_sequences`

Per-office/type resource code counters.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `office_id` | `bigint unsigned` | — | `resource_code_sequences_office_id_foreign` → `offices.id` | NO | — | `resource_code_sequences_office_id_kind_unique` | `resource_code_sequences_office_id_kind_unique` | — |
| `kind` | `varchar(20)` | — | — | NO | — | `resource_code_sequences_office_id_kind_unique` | `resource_code_sequences_office_id_kind_unique` | — |
| `last_number` | `bigint unsigned` | — | — | NO | `0` | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `resource_code_sequences_office_id_kind_unique` (`office_id`, `kind`)

**CHECK constraints:** none

### `resource_unavailability`

Temporary resource restrictions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `resource_id` | `bigint unsigned` | — | `resource_unavailability_resource_id_foreign` → `resources.id` | NO | — | — | `resource_unavailability_resource_id_starts_at_ends_at_index` | — |
| `quantity` | `int unsigned` | — | — | NO | `1` | — | — | `resource_unavailability_quantity_chk` |
| `starts_at` | `datetime(6)` | — | — | NO | — | — | `resource_unavailability_resource_id_starts_at_ends_at_index` | `resource_unavailability_interval_chk` |
| `ends_at` | `datetime(6)` | — | — | NO | — | — | `resource_unavailability_resource_id_starts_at_ends_at_index` | `resource_unavailability_interval_chk` |
| `reason` | `varchar(500)` | — | — | NO | — | — | — | — |
| `created_by` | `bigint unsigned` | — | `resource_unavailability_created_by_foreign` → `users.id` | NO | — | — | `resource_unavailability_created_by_foreign` | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `resource_unavailability_created_by_foreign` (`created_by`); `resource_unavailability_resource_id_starts_at_ends_at_index` (`resource_id`, `starts_at`, `ends_at`)

**CHECK constraints:** `resource_unavailability_interval_chk`: <code>(`ends_at` &gt; `starts_at`)</code>; `resource_unavailability_quantity_chk`: <code>(`quantity` &gt; 0)</code>

### `resources`

Facility/Equipment catalog.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `office_id` | `bigint unsigned` | — | `resources_office_id_foreign` → `offices.id` | NO | — | — | `resources_office_id_foreign` | — |
| `kind` | `varchar(20)` | — | — | NO | — | — | `resources_kind_active_index` | `resources_kind_chk` |
| `name` | `varchar(255)` | — | — | NO | — | — | — | — |
| `code` | `varchar(80)` | — | — | NO | — | `resources_code_unique` | `resources_code_unique` | — |
| `category` | `varchar(150)` | — | — | YES | NULL | — | — | — |
| `total_quantity` | `int unsigned` | — | — | NO | `1` | — | — | `resources_quantity_chk` |
| `unavailable_quantity` | `int unsigned` | — | — | NO | `0` | — | — | `resources_quantity_chk` |
| `capacity` | `int unsigned` | — | — | YES | NULL | — | — | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | `resources_kind_active_index` | — |
| `description` | `text` | — | — | YES | NULL | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `resources_code_unique` (`code`); `resources_kind_active_index` (`kind`, `active`); `resources_office_id_foreign` (`office_id`)

**CHECK constraints:** `resources_kind_chk`: <code>(`kind` in (_utf8mb4'Facility',_utf8mb4'Equipment'))</code>; `resources_quantity_chk`: <code>(`unavailable_quantity` &lt;= `total_quantity`)</code>

### `roles`

Role directory.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `name` | `varchar(100)` | — | — | NO | — | `roles_name_unique` | `roles_name_unique` | — |
| `code` | `varchar(60)` | — | — | NO | — | `roles_code_unique` | `roles_code_unique` | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `roles_code_unique` (`code`); `roles_name_unique` (`name`)

**CHECK constraints:** none

### `schedule_blocks`

Institutional schedule blocks.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `resource_id` | `bigint unsigned` | — | `schedule_blocks_resource_id_foreign` → `resources.id` | NO | — | — | `schedule_blocks_resource_id_starts_at_ends_at_index` | — |
| `kind` | `varchar(30)` | — | — | NO | — | — | — | — |
| `starts_at` | `datetime(6)` | — | — | NO | — | — | `schedule_blocks_resource_id_starts_at_ends_at_index` | `schedule_blocks_interval_chk` |
| `ends_at` | `datetime(6)` | — | — | NO | — | — | `schedule_blocks_resource_id_starts_at_ends_at_index` | `schedule_blocks_interval_chk` |
| `title` | `varchar(255)` | — | — | NO | — | — | — | — |
| `reason` | `text` | — | — | NO | — | — | — | — |
| `created_by` | `bigint unsigned` | — | `schedule_blocks_created_by_foreign` → `users.id` | NO | — | — | `schedule_blocks_created_by_foreign` | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `schedule_blocks_created_by_foreign` (`created_by`); `schedule_blocks_resource_id_starts_at_ends_at_index` (`resource_id`, `starts_at`, `ends_at`)

**CHECK constraints:** `schedule_blocks_interval_chk`: <code>(`ends_at` &gt; `starts_at`)</code>

### `settings`

Scoped settings.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `user_id` | `bigint unsigned` | — | `settings_user_id_foreign` → `users.id` | YES | NULL | — | `settings_user_id_index` | — |
| `scope` | `varchar(30)` | — | — | NO | — | `settings_scope_owner_key_key_unique` | `settings_scope_owner_key_key_unique` | — |
| `owner_key` | `varchar(100)` | — | — | NO | — | `settings_scope_owner_key_key_unique` | `settings_scope_owner_key_key_unique` | — |
| `key` | `varchar(120)` | — | — | NO | — | `settings_scope_owner_key_key_unique` | `settings_scope_owner_key_key_unique` | — |
| `value` | `json` | — | — | NO | — | — | — | — |
| `updated_by` | `bigint unsigned` | — | `settings_updated_by_foreign` → `users.id` | YES | NULL | — | `settings_updated_by_foreign` | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `settings_scope_owner_key_key_unique` (`scope`, `owner_key`, `key`); `settings_updated_by_foreign` (`updated_by`); `settings_user_id_index` (`user_id`)

**CHECK constraints:** none

### `signature_versions`

Signer image versions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `user_id` | `bigint unsigned` | — | `signature_versions_user_id_foreign` → `users.id` | NO | — | `signature_versions_user_id_version_number_unique` | `signature_versions_user_id_version_number_unique` | — |
| `attachment_id` | `bigint unsigned` | — | `signature_versions_attachment_id_foreign` → `attachments.id` | YES | NULL | — | `signature_versions_attachment_id_foreign` | — |
| `version_number` | `int unsigned` | — | — | NO | — | `signature_versions_user_id_version_number_unique` | `signature_versions_user_id_version_number_unique` | — |
| `sha256` | `char(64)` | — | — | NO | — | — | — | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | — | — |
| `uploaded_at` | `datetime(6)` | — | — | NO | — | — | — | — |
| `superseded_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `signature_versions_attachment_id_foreign` (`attachment_id`); `signature_versions_user_id_version_number_unique` (`user_id`, `version_number`)

**CHECK constraints:** none

### `users`

Accounts and authorization assignments.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `name` | `varchar(255)` | — | — | NO | — | — | — | — |
| `email` | `varchar(255)` | — | — | NO | — | `users_email_unique` | `users_email_unique` | — |
| `email_verified_at` | `datetime(6)` | — | — | YES | NULL | — | — | — |
| `password` | `varchar(255)` | — | — | NO | — | — | — | — |
| `role_id` | `bigint unsigned` | — | `users_role_id_foreign` → `roles.id` | NO | — | — | `users_role_id_foreign` | — |
| `department_id` | `bigint unsigned` | — | `users_department_id_foreign` → `departments.id` | YES | NULL | — | `users_department_id_foreign` | — |
| `office_id` | `bigint unsigned` | — | `users_office_id_foreign` → `offices.id` | YES | NULL | — | `users_office_id_foreign` | — |
| `active` | `tinyint(1)` | — | — | NO | `1` | — | — | — |
| `remember_token` | `varchar(100)` | — | — | YES | NULL | — | — | — |
| `created_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |
| `updated_at` | `timestamp(6)` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `users_department_id_foreign` (`department_id`); `users_email_unique` (`email`); `users_office_id_foreign` (`office_id`); `users_role_id_foreign` (`role_id`)

**CHECK constraints:** none

## Laravel infrastructure tables (8)

These support sessions, recovery, cache, queues and migration tracking. Do not demonstrate token, payload or exception contents.

### `cache`

Laravel cache entries.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `key` | `varchar(255)` | PK | — | NO | — | — | `PRIMARY` | — |
| `value` | `mediumtext` | — | — | NO | — | — | — | — |
| `expiration` | `bigint` | — | — | NO | — | — | `cache_expiration_index` | — |

**Indexes (ordered columns):** `cache_expiration_index` (`expiration`); `PRIMARY` (`key`)

**CHECK constraints:** none

### `cache_locks`

Laravel cache locks.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `key` | `varchar(255)` | PK | — | NO | — | — | `PRIMARY` | — |
| `owner` | `varchar(255)` | — | — | NO | — | — | — | — |
| `expiration` | `bigint` | — | — | NO | — | — | `cache_locks_expiration_index` | — |

**Indexes (ordered columns):** `cache_locks_expiration_index` (`expiration`); `PRIMARY` (`key`)

**CHECK constraints:** none

### `failed_jobs`

Laravel failed queue jobs. `failed_at` has MySQL's generated default `CURRENT_TIMESTAMP` (not a computed data column).

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `uuid` | `varchar(255)` | — | — | NO | — | `failed_jobs_uuid_unique` | `failed_jobs_uuid_unique` | — |
| `connection` | `varchar(255)` | — | — | NO | — | — | `failed_jobs_connection_queue_failed_at_index` | — |
| `queue` | `varchar(255)` | — | — | NO | — | — | `failed_jobs_connection_queue_failed_at_index` | — |
| `payload` | `longtext` | — | — | NO | — | — | — | — |
| `exception` | `longtext` | — | — | NO | — | — | — | — |
| `failed_at` | `timestamp` | — | — | NO | `CURRENT_TIMESTAMP` | — | `failed_jobs_connection_queue_failed_at_index` | — |

**Indexes (ordered columns):** `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`); `failed_jobs_uuid_unique` (`uuid`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `job_batches`

Laravel queue batches.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `varchar(255)` | PK | — | NO | — | — | `PRIMARY` | — |
| `name` | `varchar(255)` | — | — | NO | — | — | — | — |
| `total_jobs` | `int` | — | — | NO | — | — | — | — |
| `pending_jobs` | `int` | — | — | NO | — | — | — | — |
| `failed_jobs` | `int` | — | — | NO | — | — | — | — |
| `failed_job_ids` | `longtext` | — | — | NO | — | — | — | — |
| `options` | `mediumtext` | — | — | YES | NULL | — | — | — |
| `cancelled_at` | `int` | — | — | YES | NULL | — | — | — |
| `created_at` | `int` | — | — | NO | — | — | — | — |
| `finished_at` | `int` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`)

**CHECK constraints:** none

### `jobs`

Laravel queued jobs.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `bigint unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `queue` | `varchar(255)` | — | — | NO | — | — | `jobs_queue_index` | — |
| `payload` | `longtext` | — | — | NO | — | — | — | — |
| `attempts` | `smallint unsigned` | — | — | NO | — | — | — | — |
| `reserved_at` | `int unsigned` | — | — | YES | NULL | — | — | — |
| `available_at` | `int unsigned` | — | — | NO | — | — | — | — |
| `created_at` | `int unsigned` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `jobs_queue_index` (`queue`); `PRIMARY` (`id`)

**CHECK constraints:** none

### `migrations`

Laravel migration history.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `int unsigned` | PK/AI | — | NO | — | — | `PRIMARY` | — |
| `migration` | `varchar(255)` | — | — | NO | — | — | — | — |
| `batch` | `int` | — | — | NO | — | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`id`)

**CHECK constraints:** none

### `password_reset_tokens`

Laravel password reset state.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `email` | `varchar(255)` | PK | — | NO | — | — | `PRIMARY` | — |
| `token` | `varchar(255)` | — | — | NO | — | — | — | — |
| `created_at` | `timestamp` | — | — | YES | NULL | — | — | — |

**Indexes (ordered columns):** `PRIMARY` (`email`)

**CHECK constraints:** none

### `sessions`

Laravel web sessions.

| Column | MySQL type | PK / AI | FK → target | Nullable | Default | Unique constraint(s) | Index membership(s) | CHECK constraint(s) |
|---|---|---|---|---|---|---|---|---|
| `id` | `varchar(255)` | PK | — | NO | — | — | `PRIMARY` | — |
| `user_id` | `bigint unsigned` | — | — | YES | NULL | — | `sessions_user_id_index` | — |
| `ip_address` | `varchar(45)` | — | — | YES | NULL | — | — | — |
| `user_agent` | `text` | — | — | YES | NULL | — | — | — |
| `payload` | `longtext` | — | — | NO | — | — | — | — |
| `last_activity` | `int` | — | — | NO | — | — | `sessions_last_activity_index` | — |

**Indexes (ordered columns):** `PRIMARY` (`id`); `sessions_last_activity_index` (`last_activity`); `sessions_user_id_index` (`user_id`)

**CHECK constraints:** none
