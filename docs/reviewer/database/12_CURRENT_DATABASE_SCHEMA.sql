-- DWCC Space Pass: structure-only snapshot of local MySQL 8.0.46 (2026-12-02).
-- Source: SHOW CREATE TABLE on dwcc_space_pass; no INSERTs, records, credentials, or private file contents.
-- Reference only. Do not execute this against an existing database; use Laravel migrations for upgrades.
-- Tables are alphabetical, not dependency-ordered. Circular foreign keys require special handling if rebuilding an empty schema.

CREATE TABLE `appeals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `submitted_by` bigint unsigned NOT NULL,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewing_role_id` bigint unsigned DEFAULT NULL,
  `resolution` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `submitted_at` datetime(6) NOT NULL,
  `resolved_at` datetime(6) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appeals_request_id_foreign` (`request_id`),
  KEY `appeals_submitted_by_foreign` (`submitted_by`),
  KEY `appeals_reviewed_by_foreign` (`reviewed_by`),
  KEY `appeals_reviewing_role_id_foreign` (`reviewing_role_id`),
  CONSTRAINT `appeals_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `appeals_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `appeals_reviewing_role_id_foreign` FOREIGN KEY (`reviewing_role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `appeals_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `approval_action_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `approval_action_id` bigint unsigned NOT NULL,
  `document_version_id` bigint unsigned NOT NULL,
  `signature_version_id` bigint unsigned DEFAULT NULL,
  `signer_user_id` bigint unsigned NOT NULL,
  `document_sha256` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `signer_name_snapshot` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `signer_role_snapshot` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `signed_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_action_document` (`approval_action_id`,`document_version_id`),
  KEY `approval_action_documents_document_version_id_foreign` (`document_version_id`),
  KEY `approval_action_documents_signature_version_id_foreign` (`signature_version_id`),
  KEY `approval_action_documents_signer_user_id_foreign` (`signer_user_id`),
  CONSTRAINT `approval_action_documents_approval_action_id_foreign` FOREIGN KEY (`approval_action_id`) REFERENCES `approval_actions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `approval_action_documents_document_version_id_foreign` FOREIGN KEY (`document_version_id`) REFERENCES `document_versions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `approval_action_documents_signature_version_id_foreign` FOREIGN KEY (`signature_version_id`) REFERENCES `signature_versions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `approval_action_documents_signer_user_id_foreign` FOREIGN KEY (`signer_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `approval_actions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned NOT NULL,
  `action_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `stage_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `workflow_round` int unsigned NOT NULL,
  `revision_number` int unsigned NOT NULL,
  `consent_text_version` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `consent_snapshot` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reauthenticated_at` datetime(6) NOT NULL,
  `confirmed_at` datetime(6) NOT NULL,
  `idempotency_key` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_lock_version` bigint unsigned NOT NULL,
  `outcome` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `approval_actions_actor_id_idempotency_key_unique` (`actor_id`,`idempotency_key`),
  KEY `approval_actions_request_id_stage_key_workflow_round_index` (`request_id`,`stage_key`,`workflow_round`),
  CONSTRAINT `approval_actions_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `approval_actions_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_version_id` bigint unsigned DEFAULT NULL,
  `uploaded_by` bigint unsigned NOT NULL,
  `disk` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `detected_mime` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `byte_size` bigint unsigned NOT NULL,
  `sha256` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attachments_disk_path_unique` (`disk`,`path`),
  KEY `attachments_uploaded_by_foreign` (`uploaded_by`),
  KEY `attachments_document_version_id_index` (`document_version_id`),
  CONSTRAINT `attachments_document_version_id_foreign` FOREIGN KEY (`document_version_id`) REFERENCES `document_versions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `attachments_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint unsigned DEFAULT NULL,
  `actor_role_snapshot` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_department_snapshot` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auditable_id` bigint unsigned DEFAULT NULL,
  `outcome` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` json DEFAULT NULL,
  `correlation_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occurred_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_events_actor_id_occurred_at_index` (`actor_id`,`occurred_at`),
  KEY `audit_events_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  CONSTRAINT `audit_events_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_name_unique` (`name`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `document_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_id` bigint unsigned NOT NULL,
  `version_number` int unsigned NOT NULL,
  `content_snapshot` json DEFAULT NULL,
  `storage_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_sha256` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `superseded_at` datetime(6) DEFAULT NULL,
  `created_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_versions_document_id_version_number_unique` (`document_id`,`version_number`),
  UNIQUE KEY `document_versions_id_document_id_unique` (`id`,`document_id`),
  KEY `document_versions_created_by_foreign` (`created_by`),
  KEY `document_versions_content_sha256_index` (`content_sha256`),
  CONSTRAINT `document_versions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `document_versions_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `request_documents` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `equipment_incidents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `request_item_id` bigint unsigned NOT NULL,
  `resource_id` bigint unsigned NOT NULL,
  `movement_id` bigint unsigned DEFAULT NULL,
  `reported_by` bigint unsigned NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int unsigned NOT NULL,
  `details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `occurred_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `equipment_incidents_request_id_foreign` (`request_id`),
  KEY `equipment_incidents_request_item_id_foreign` (`request_item_id`),
  KEY `equipment_incidents_resource_id_foreign` (`resource_id`),
  KEY `equipment_incidents_movement_id_foreign` (`movement_id`),
  KEY `equipment_incidents_reported_by_foreign` (`reported_by`),
  CONSTRAINT `equipment_incidents_movement_id_foreign` FOREIGN KEY (`movement_id`) REFERENCES `equipment_movements` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_incidents_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_incidents_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_incidents_request_item_id_foreign` FOREIGN KEY (`request_item_id`) REFERENCES `request_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_incidents_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_incidents_quantity_chk` CHECK ((`quantity` > 0)),
  CONSTRAINT `equipment_incidents_type_chk` CHECK ((`type` in (_utf8mb4'Damaged',_utf8mb4'Lost')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `equipment_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_item_id` bigint unsigned NOT NULL,
  `resource_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int unsigned NOT NULL,
  `item_condition` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `occurred_at` datetime(6) NOT NULL,
  `idempotency_key` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `equipment_movements_actor_id_idempotency_key_unique` (`actor_id`,`idempotency_key`),
  KEY `equipment_movements_resource_id_foreign` (`resource_id`),
  KEY `equipment_movements_request_item_id_occurred_at_index` (`request_item_id`,`occurred_at`),
  CONSTRAINT `equipment_movements_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_movements_request_item_id_foreign` FOREIGN KEY (`request_item_id`) REFERENCES `request_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_movements_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `equipment_movements_quantity_chk` CHECK ((`quantity` > 0)),
  CONSTRAINT `equipment_movements_type_chk` CHECK ((`type` in (_utf8mb4'release',_utf8mb4'return',_utf8mb4'loss')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `idempotency_keys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint unsigned NOT NULL,
  `key` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_id` bigint unsigned DEFAULT NULL,
  `request_hash` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `response_snapshot` json DEFAULT NULL,
  `created_at` datetime(6) NOT NULL,
  `expires_at` datetime(6) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idempotency_keys_actor_id_key_unique` (`actor_id`,`key`),
  KEY `idempotency_keys_request_id_foreign` (`request_id`),
  CONSTRAINT `idempotency_keys_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `idempotency_keys_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` json NOT NULL,
  `read_at` datetime(6) DEFAULT NULL,
  `request_id` bigint unsigned DEFAULT NULL,
  `requester_decision_cycle_id` bigint unsigned DEFAULT NULL,
  `delivery_channel` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'database',
  `delivery_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `delivery_error` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_notifications_requester_cycle` (`requester_decision_cycle_id`),
  KEY `notifications_request_id_foreign` (`request_id`),
  KEY `ix_notifications_recipient` (`notifiable_type`,`notifiable_id`,`read_at`,`created_at`),
  CONSTRAINT `notifications_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `notifications_requester_decision_cycle_id_foreign` FOREIGN KEY (`requester_decision_cycle_id`) REFERENCES `requester_decision_cycles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `offices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `manager_role_id` bigint unsigned DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `offices_name_unique` (`name`),
  UNIQUE KEY `offices_code_unique` (`code`),
  KEY `offices_manager_role_id_foreign` (`manager_role_id`),
  CONSTRAINT `offices_manager_role_id_foreign` FOREIGN KEY (`manager_role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personnel_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `assigned_by` bigint unsigned NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `starts_at` datetime(6) NOT NULL,
  `ends_at` datetime(6) DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personnel_assignments_role_id_foreign` (`role_id`),
  KEY `personnel_assignments_assigned_by_foreign` (`assigned_by`),
  KEY `personnel_assignments_department_id_role_id_active_index` (`department_id`,`role_id`,`active`),
  KEY `personnel_assignments_user_id_index` (`user_id`),
  CONSTRAINT `personnel_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `personnel_assignments_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `personnel_assignments_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `personnel_assignments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `request_approvals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `approval_action_id` bigint unsigned NOT NULL,
  `stage_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `workflow_round` int unsigned NOT NULL,
  `revision_number` int unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned NOT NULL,
  `decision` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `occurred_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_request_stage_role_round` (`request_id`,`stage_key`,`role_id`,`workflow_round`),
  KEY `request_approvals_approval_action_id_foreign` (`approval_action_id`),
  KEY `request_approvals_role_id_foreign` (`role_id`),
  KEY `request_approvals_actor_id_foreign` (`actor_id`),
  KEY `request_approvals_request_id_stage_key_workflow_round_index` (`request_id`,`stage_key`,`workflow_round`),
  CONSTRAINT `request_approvals_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_approvals_approval_action_id_foreign` FOREIGN KEY (`approval_action_id`) REFERENCES `approval_actions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_approvals_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_approvals_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `request_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `kind` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `shared_group_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_version_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_documents_request_id_kind_unique` (`request_id`,`kind`),
  KEY `request_documents_current_version_id_id_foreign` (`current_version_id`,`id`),
  CONSTRAINT `request_documents_current_version_id_id_foreign` FOREIGN KEY (`current_version_id`, `id`) REFERENCES `document_versions` (`id`, `document_id`) ON DELETE RESTRICT,
  CONSTRAINT `request_documents_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `request_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned DEFAULT NULL,
  `event_type` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_status` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` json DEFAULT NULL,
  `occurred_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `request_events_actor_id_foreign` (`actor_id`),
  KEY `request_events_request_id_occurred_at_index` (`request_id`,`occurred_at`),
  CONSTRAINT `request_events_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_events_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `request_item_decisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cycle_id` bigint unsigned NOT NULL,
  `request_id` bigint unsigned NOT NULL,
  `linked_request_id` bigint unsigned NOT NULL,
  `request_item_id` bigint unsigned NOT NULL,
  `approval_action_id` bigint unsigned NOT NULL,
  `office_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `stage_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `workflow_round` int unsigned NOT NULL,
  `revision_number` int unsigned NOT NULL,
  `decision` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `decided_at` datetime(6) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_item_decision_cycle_item` (`cycle_id`,`request_item_id`),
  UNIQUE KEY `uq_item_decision_action_item` (`approval_action_id`,`request_item_id`),
  UNIQUE KEY `uq_item_decision_exclusion_evidence` (`id`,`request_item_id`,`decision`),
  KEY `request_item_decisions_linked_request_id_foreign` (`linked_request_id`),
  KEY `request_item_decisions_actor_id_foreign` (`actor_id`),
  KEY `request_item_decisions_role_id_foreign` (`role_id`),
  KEY `ix_item_decision_item_round` (`request_item_id`,`workflow_round`),
  KEY `ix_item_decision_request_stage` (`request_id`,`workflow_round`,`stage_key`),
  KEY `ix_item_decision_office_time` (`office_id`,`decided_at`),
  CONSTRAINT `request_item_decisions_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_approval_action_id_foreign` FOREIGN KEY (`approval_action_id`) REFERENCES `approval_actions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_cycle_id_foreign` FOREIGN KEY (`cycle_id`) REFERENCES `requester_decision_cycles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_linked_request_id_foreign` FOREIGN KEY (`linked_request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_request_item_id_foreign` FOREIGN KEY (`request_item_id`) REFERENCES `request_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_item_decisions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_decision_reason_chk` CHECK ((((`decision` = _utf8mb4'Approved') and (`reason` is null)) or ((`decision` = _utf8mb4'Rejected') and (`reason` is not null) and (char_length(trim(`reason`)) >= 8)))),
  CONSTRAINT `item_decision_value_chk` CHECK ((`decision` in (_utf8mb4'Approved',_utf8mb4'Rejected')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `request_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `resource_id` bigint unsigned NOT NULL,
  `requested_quantity` int unsigned NOT NULL,
  `released_quantity` int unsigned NOT NULL DEFAULT '0',
  `returned_quantity` int unsigned NOT NULL DEFAULT '0',
  `lost_quantity` int unsigned NOT NULL DEFAULT '0',
  `latest_condition` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fulfillment_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `excluded_at` datetime(6) DEFAULT NULL,
  `excluded_by_item_decision_id` bigint unsigned DEFAULT NULL,
  `exclusion_decision` varchar(20) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case when (`fulfillment_status` = _utf8mb4'Excluded') then _utf8mb4'Rejected' else NULL end)) STORED,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_items_request_id_resource_id_unique` (`request_id`,`resource_id`),
  KEY `request_items_resource_id_index` (`resource_id`),
  KEY `ix_request_items_fulfillment` (`request_id`,`fulfillment_status`,`resource_id`),
  KEY `fk_request_items_exclusion_decision` (`excluded_by_item_decision_id`,`id`,`exclusion_decision`),
  CONSTRAINT `fk_request_items_exclusion_decision` FOREIGN KEY (`excluded_by_item_decision_id`, `id`, `exclusion_decision`) REFERENCES `request_item_decisions` (`id`, `request_item_id`, `decision`) ON DELETE RESTRICT,
  CONSTRAINT `request_items_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_items_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `request_items_exclusion_chk` CHECK ((((`fulfillment_status` = _utf8mb4'Active') and (`excluded_at` is null) and (`excluded_by_item_decision_id` is null)) or ((`fulfillment_status` = _utf8mb4'Excluded') and (`excluded_at` is not null) and (`excluded_by_item_decision_id` is not null)))),
  CONSTRAINT `request_items_fulfillment_chk` CHECK ((`fulfillment_status` in (_utf8mb4'Active',_utf8mb4'Excluded'))),
  CONSTRAINT `request_items_released_qty_chk` CHECK ((`released_quantity` <= `requested_quantity`)),
  CONSTRAINT `request_items_requested_qty_chk` CHECK ((`requested_quantity` > 0)),
  CONSTRAINT `request_items_returned_qty_chk` CHECK (((`returned_quantity` + `lost_quantity`) <= `released_quantity`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `requester_decision_cycles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `linked_request_id` bigint unsigned NOT NULL,
  `stage_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `workflow_round` int unsigned NOT NULL,
  `revision_number` int unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Collecting',
  `unresolved_request_id` bigint unsigned GENERATED ALWAYS AS ((case when (`status` in (_utf8mb4'Collecting',_utf8mb4'Awaiting')) then `request_id` else NULL end)) STORED,
  `opened_at` datetime(6) NOT NULL,
  `completed_at` datetime(6) DEFAULT NULL,
  `awaiting_at` datetime(6) DEFAULT NULL,
  `notified_at` datetime(6) DEFAULT NULL,
  `resolved_at` datetime(6) DEFAULT NULL,
  `terminated_at` datetime(6) DEFAULT NULL,
  `termination_reason` text COLLATE utf8mb4_unicode_ci,
  `terminated_by_action_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_requester_cycle_round_stage` (`request_id`,`workflow_round`,`stage_key`),
  UNIQUE KEY `uq_requester_cycle_unresolved` (`unresolved_request_id`),
  KEY `requester_decision_cycles_terminated_by_action_id_foreign` (`terminated_by_action_id`),
  KEY `ix_requester_cycle_status` (`request_id`,`status`),
  KEY `ix_requester_cycle_linked_round` (`linked_request_id`,`workflow_round`),
  CONSTRAINT `requester_decision_cycles_linked_request_id_foreign` FOREIGN KEY (`linked_request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_decision_cycles_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_decision_cycles_terminated_by_action_id_foreign` FOREIGN KEY (`terminated_by_action_id`) REFERENCES `approval_actions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_cycle_status_chk` CHECK ((`status` in (_utf8mb4'Collecting',_utf8mb4'Completed',_utf8mb4'Awaiting',_utf8mb4'Resolved',_utf8mb4'Terminated'))),
  CONSTRAINT `requester_cycle_times_chk` CHECK ((((`status` = _utf8mb4'Collecting') and (`completed_at` is null) and (`awaiting_at` is null) and (`resolved_at` is null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Completed') and (`completed_at` is not null) and (`awaiting_at` is null) and (`resolved_at` is null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Awaiting') and (`completed_at` is null) and (`awaiting_at` is not null) and (`resolved_at` is null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Resolved') and (`completed_at` is null) and (`awaiting_at` is not null) and (`resolved_at` is not null) and (`terminated_at` is null)) or ((`status` = _utf8mb4'Terminated') and (`resolved_at` is null) and (`terminated_at` is not null) and (char_length(trim(`termination_reason`)) >= 8))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `requester_decision_document_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `requester_decision_id` bigint unsigned NOT NULL,
  `document_version_id` bigint unsigned NOT NULL,
  `document_kind` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_requester_decision_document` (`requester_decision_id`,`document_version_id`),
  UNIQUE KEY `uq_requester_decision_kind` (`requester_decision_id`,`document_kind`),
  KEY `fk_requester_decision_docs_version` (`document_version_id`),
  CONSTRAINT `fk_requester_decision_docs_decision` FOREIGN KEY (`requester_decision_id`) REFERENCES `requester_decisions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_requester_decision_docs_version` FOREIGN KEY (`document_version_id`) REFERENCES `document_versions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_decision_document_kind_chk` CHECK ((`document_kind` in (_utf8mb4'main',_utf8mb4'linked_equipment')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `requester_decisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cycle_id` bigint unsigned NOT NULL,
  `request_id` bigint unsigned NOT NULL,
  `requester_id` bigint unsigned NOT NULL,
  `decision` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_workflow_round` int unsigned NOT NULL,
  `from_revision_number` int unsigned NOT NULL,
  `to_workflow_round` int unsigned DEFAULT NULL,
  `to_revision_number` int unsigned DEFAULT NULL,
  `request_lock_version` bigint unsigned NOT NULL,
  `idempotency_key` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `confirmation_text_version` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `confirmation_snapshot` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reauthenticated_at` datetime(6) NOT NULL,
  `decided_at` datetime(6) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_requester_decision_cycle` (`cycle_id`),
  UNIQUE KEY `uq_requester_decision_idempotency` (`requester_id`,`idempotency_key`),
  KEY `ix_requester_decision_request_time` (`request_id`,`decided_at`),
  CONSTRAINT `requester_decisions_cycle_id_foreign` FOREIGN KEY (`cycle_id`) REFERENCES `requester_decision_cycles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_decisions_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_decisions_requester_id_foreign` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requester_decision_target_chk` CHECK ((((`decision` = _utf8mb4'Continue') and (`to_workflow_round` is not null) and (`to_revision_number` is not null)) or ((`decision` = _utf8mb4'Cancel') and (`to_workflow_round` is null) and (`to_revision_number` is null)))),
  CONSTRAINT `requester_decision_value_chk` CHECK ((`decision` in (_utf8mb4'Continue',_utf8mb4'Cancel')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `public_reference` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `requester_id` bigint unsigned NOT NULL,
  `department_id` bigint unsigned NOT NULL,
  `facility_resource_id` bigint unsigned DEFAULT NULL,
  `parent_request_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `classification` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `starts_at` datetime(6) DEFAULT NULL,
  `ends_at` datetime(6) DEFAULT NULL,
  `applied_on` date NOT NULL,
  `status` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `requester_name_snapshot` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `requester_role_snapshot` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_snapshot` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revision_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancellation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revocation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `optimistic_version` bigint unsigned NOT NULL DEFAULT '0',
  `revision_number` int unsigned NOT NULL DEFAULT '1',
  `workflow_round` int unsigned NOT NULL DEFAULT '1',
  `submitted_at` datetime(6) DEFAULT NULL,
  `cancelled_at` datetime(6) DEFAULT NULL,
  `expired_at` datetime(6) DEFAULT NULL,
  `completed_at` datetime(6) DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `requests_public_reference_unique` (`public_reference`),
  UNIQUE KEY `requests_parent_request_id_unique` (`parent_request_id`),
  KEY `requests_department_id_foreign` (`department_id`),
  KEY `requests_facility_resource_id_foreign` (`facility_resource_id`),
  KEY `requests_status_starts_at_ends_at_index` (`status`,`starts_at`,`ends_at`),
  KEY `requests_requester_id_status_index` (`requester_id`,`status`),
  KEY `requests_parent_request_id_index` (`parent_request_id`),
  KEY `requests_parent_request_id_type_index` (`parent_request_id`,`type`),
  CONSTRAINT `requests_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requests_facility_resource_id_foreign` FOREIGN KEY (`facility_resource_id`) REFERENCES `resources` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requests_parent_request_id_foreign` FOREIGN KEY (`parent_request_id`) REFERENCES `requests` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requests_requester_id_foreign` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `requests_interval_chk` CHECK (((`starts_at` is null) or (`ends_at` is null) or (`ends_at` > `starts_at`))),
  CONSTRAINT `requests_parent_type_chk` CHECK (((`parent_request_id` is null) or (`type` = _utf8mb4'Equipment'))),
  CONSTRAINT `requests_status_chk` CHECK ((`status` in (_utf8mb4'Draft',_utf8mb4'Submitted',_utf8mb4'Pending Approval',_utf8mb4'Awaiting Requester Decision',_utf8mb4'Approved',_utf8mb4'Returned for Revision',_utf8mb4'Rejected',_utf8mb4'Appeal Pending',_utf8mb4'Cancelled',_utf8mb4'Revoked',_utf8mb4'Expired',_utf8mb4'Completed'))),
  CONSTRAINT `requests_type_chk` CHECK ((`type` in (_utf8mb4'Facility',_utf8mb4'Equipment')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `resource_code_sequences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `office_id` bigint unsigned NOT NULL,
  `kind` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_number` bigint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resource_code_sequences_office_id_kind_unique` (`office_id`,`kind`),
  CONSTRAINT `resource_code_sequences_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `resource_unavailability` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `resource_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `starts_at` datetime(6) NOT NULL,
  `ends_at` datetime(6) NOT NULL,
  `reason` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resource_unavailability_created_by_foreign` (`created_by`),
  KEY `resource_unavailability_resource_id_starts_at_ends_at_index` (`resource_id`,`starts_at`,`ends_at`),
  CONSTRAINT `resource_unavailability_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `resource_unavailability_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `resource_unavailability_interval_chk` CHECK ((`ends_at` > `starts_at`)),
  CONSTRAINT `resource_unavailability_quantity_chk` CHECK ((`quantity` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `resources` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `office_id` bigint unsigned NOT NULL,
  `kind` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_quantity` int unsigned NOT NULL DEFAULT '1',
  `unavailable_quantity` int unsigned NOT NULL DEFAULT '0',
  `capacity` int unsigned DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resources_code_unique` (`code`),
  KEY `resources_office_id_foreign` (`office_id`),
  KEY `resources_kind_active_index` (`kind`,`active`),
  CONSTRAINT `resources_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `resources_kind_chk` CHECK ((`kind` in (_utf8mb4'Facility',_utf8mb4'Equipment'))),
  CONSTRAINT `resources_quantity_chk` CHECK ((`unavailable_quantity` <= `total_quantity`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `schedule_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `resource_id` bigint unsigned NOT NULL,
  `kind` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `starts_at` datetime(6) NOT NULL,
  `ends_at` datetime(6) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schedule_blocks_created_by_foreign` (`created_by`),
  KEY `schedule_blocks_resource_id_starts_at_ends_at_index` (`resource_id`,`starts_at`,`ends_at`),
  CONSTRAINT `schedule_blocks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `schedule_blocks_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `schedule_blocks_interval_chk` CHECK ((`ends_at` > `starts_at`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `scope` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` json NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_scope_owner_key_key_unique` (`scope`,`owner_key`,`key`),
  KEY `settings_updated_by_foreign` (`updated_by`),
  KEY `settings_user_id_index` (`user_id`),
  CONSTRAINT `settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `signature_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `attachment_id` bigint unsigned DEFAULT NULL,
  `version_number` int unsigned NOT NULL,
  `sha256` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `uploaded_at` datetime(6) NOT NULL,
  `superseded_at` datetime(6) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `signature_versions_user_id_version_number_unique` (`user_id`,`version_number`),
  KEY `signature_versions_attachment_id_foreign` (`attachment_id`),
  CONSTRAINT `signature_versions_attachment_id_foreign` FOREIGN KEY (`attachment_id`) REFERENCES `attachments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `signature_versions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` datetime(6) DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `department_id` bigint unsigned DEFAULT NULL,
  `office_id` bigint unsigned DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_department_id_foreign` (`department_id`),
  KEY `users_office_id_foreign` (`office_id`),
  CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `users_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
