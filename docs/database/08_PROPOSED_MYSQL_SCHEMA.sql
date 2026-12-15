-- DWCC Space Pass proposed schema — REVIEW ONLY; DO NOT EXECUTE.
-- MySQL 8.0.30 / Laravel 13. All policies and constraints remain provisional.
-- No CREATE DATABASE, USE, DROP, TRUNCATE, seed, or migration commands are included.

CREATE TABLE departments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  code VARCHAR(50) NOT NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME(6) NOT NULL,
  updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_departments_name (name), UNIQUE KEY uq_departments_code (code)
);
CREATE TABLE roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL, code VARCHAR(60) NOT NULL,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_roles_name (name), UNIQUE KEY uq_roles_code (code)
);
CREATE TABLE offices (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL, code VARCHAR(60) NOT NULL,
  manager_role_id BIGINT UNSIGNED NULL, active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_offices_name (name), UNIQUE KEY uq_offices_code (code),
  KEY ix_offices_manager_role (manager_role_id),
  CONSTRAINT fk_offices_role FOREIGN KEY (manager_role_id) REFERENCES roles(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL, department_id BIGINT UNSIGNED NULL, office_id BIGINT UNSIGNED NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE, email_verified_at DATETIME(6) NULL, remember_token VARCHAR(100) NULL,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_users_email (email), KEY ix_users_department_role (department_id, role_id, active), KEY ix_users_office (office_id),
  FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (office_id) REFERENCES offices(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE personnel_assignments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, department_id BIGINT UNSIGNED NOT NULL, role_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL, assigned_by BIGINT UNSIGNED NOT NULL, active BOOLEAN NOT NULL DEFAULT TRUE,
  starts_at DATETIME(6) NOT NULL, ends_at DATETIME(6) NULL, created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  KEY ix_pa_department_role_active (department_id, role_id, active), KEY ix_pa_user (user_id),
  FOREIGN KEY (department_id) REFERENCES departments(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (assigned_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE resources (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, office_id BIGINT UNSIGNED NOT NULL,
  kind VARCHAR(20) NOT NULL, name VARCHAR(255) NOT NULL, code VARCHAR(80) NOT NULL, category VARCHAR(150) NULL,
  total_quantity INT UNSIGNED NOT NULL DEFAULT 1, unavailable_quantity INT UNSIGNED NOT NULL DEFAULT 0,
  capacity INT UNSIGNED NULL, active BOOLEAN NOT NULL DEFAULT TRUE, description TEXT NULL,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_resources_code (code), KEY ix_resources_kind_active (kind, active), KEY ix_resources_office (office_id),
  CHECK (kind IN ('Facility','Equipment')), CHECK (unavailable_quantity <= total_quantity),
  FOREIGN KEY (office_id) REFERENCES offices(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE resource_code_sequences (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  office_id BIGINT UNSIGNED NOT NULL, kind VARCHAR(20) NOT NULL,
  last_number BIGINT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_resource_code_sequences_office_kind (office_id, kind),
  FOREIGN KEY (office_id) REFERENCES offices(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE resource_unavailability (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, resource_id BIGINT UNSIGNED NOT NULL, quantity INT UNSIGNED NOT NULL DEFAULT 1,
  starts_at DATETIME(6) NOT NULL, ends_at DATETIME(6) NOT NULL, reason VARCHAR(500) NOT NULL, created_by BIGINT UNSIGNED NOT NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE, created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  KEY ix_ru_resource_period (resource_id, starts_at, ends_at),
  CHECK (ends_at > starts_at), CHECK (quantity > 0),
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (created_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, public_reference VARCHAR(100) NOT NULL, type VARCHAR(20) NOT NULL,
  requester_id BIGINT UNSIGNED NOT NULL, department_id BIGINT UNSIGNED NOT NULL, facility_resource_id BIGINT UNSIGNED NULL,
  parent_request_id BIGINT UNSIGNED NULL, title VARCHAR(255) NULL,
  classification VARCHAR(30) NULL, purpose TEXT NULL, location VARCHAR(255) NULL,
  starts_at DATETIME(6) NULL, ends_at DATETIME(6) NULL, applied_on DATE NOT NULL, status VARCHAR(40) NOT NULL DEFAULT 'Draft',
  requester_name_snapshot VARCHAR(255) NOT NULL, requester_role_snapshot VARCHAR(100) NOT NULL, department_snapshot VARCHAR(150) NOT NULL,
  rejection_reason TEXT NULL, revision_reason TEXT NULL, cancellation_reason TEXT NULL, revocation_reason TEXT NULL,
  optimistic_version BIGINT UNSIGNED NOT NULL DEFAULT 0, revision_number INT UNSIGNED NOT NULL DEFAULT 1,
  workflow_round INT UNSIGNED NOT NULL DEFAULT 1, submitted_at DATETIME(6) NULL, cancelled_at DATETIME(6) NULL,
  expired_at DATETIME(6) NULL, completed_at DATETIME(6) NULL, created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_requests_reference (public_reference), UNIQUE KEY uq_requests_one_linked_child (parent_request_id),
  KEY ix_requests_status_period (status, starts_at, ends_at), KEY ix_requests_requester (requester_id, status),
  KEY ix_requests_parent (parent_request_id), KEY ix_requests_parent_type (parent_request_id, type),
  CHECK (type IN ('Facility','Equipment')), CHECK (starts_at IS NULL OR ends_at IS NULL OR ends_at > starts_at), CHECK (parent_request_id IS NULL OR type = 'Equipment'),
  CHECK (status IN ('Draft','Submitted','Pending Approval','Approved','Returned for Revision','Rejected','Appeal Pending','Cancelled','Revoked','Expired','Completed')),
  FOREIGN KEY (requester_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (facility_resource_id) REFERENCES resources(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (parent_request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE request_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, resource_id BIGINT UNSIGNED NOT NULL,
  requested_quantity INT UNSIGNED NOT NULL, released_quantity INT UNSIGNED NOT NULL DEFAULT 0,
  returned_quantity INT UNSIGNED NOT NULL DEFAULT 0, lost_quantity INT UNSIGNED NOT NULL DEFAULT 0,
  latest_condition VARCHAR(30) NULL, created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_request_items_resource (request_id, resource_id), KEY ix_request_items_resource (resource_id),
  CHECK (requested_quantity > 0), CHECK (released_quantity <= requested_quantity),
  CHECK (returned_quantity + lost_quantity <= released_quantity),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE request_documents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, kind VARCHAR(50) NOT NULL,
  title VARCHAR(255) NOT NULL, shared_group_key VARCHAR(100) NULL, current_version_id BIGINT UNSIGNED NULL,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL, UNIQUE KEY uq_request_document_kind (request_id, kind),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE document_versions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, document_id BIGINT UNSIGNED NOT NULL, version_number INT UNSIGNED NOT NULL,
  content_snapshot JSON NULL, storage_path VARCHAR(500) NULL, content_sha256 CHAR(64) NOT NULL, created_by BIGINT UNSIGNED NOT NULL,
  superseded_at DATETIME(6) NULL, created_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_document_version (document_id, version_number), UNIQUE KEY uq_document_version_document (id, document_id), KEY ix_document_hash (content_sha256),
  FOREIGN KEY (document_id) REFERENCES request_documents(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (created_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
ALTER TABLE request_documents ADD CONSTRAINT fk_request_documents_current_version FOREIGN KEY (current_version_id, id) REFERENCES document_versions(id, document_id) ON UPDATE RESTRICT ON DELETE RESTRICT;
CREATE TABLE signature_versions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id BIGINT UNSIGNED NOT NULL, attachment_id BIGINT UNSIGNED NULL,
  version_number INT UNSIGNED NOT NULL, sha256 CHAR(64) NOT NULL, active BOOLEAN NOT NULL DEFAULT TRUE,
  uploaded_at DATETIME(6) NOT NULL, superseded_at DATETIME(6) NULL, UNIQUE KEY uq_signature_version (user_id, version_number),
  FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE attachments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, document_version_id BIGINT UNSIGNED NULL,
  uploaded_by BIGINT UNSIGNED NOT NULL, disk VARCHAR(50) NOT NULL, path VARCHAR(500) NOT NULL, original_name VARCHAR(255) NOT NULL,
  detected_mime VARCHAR(100) NOT NULL, byte_size BIGINT UNSIGNED NOT NULL, sha256 CHAR(64) NOT NULL, created_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_attachment_path (disk, path), KEY ix_attachment_document (document_version_id),
  FOREIGN KEY (document_version_id) REFERENCES document_versions(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
ALTER TABLE signature_versions ADD CONSTRAINT fk_signature_attachment FOREIGN KEY (attachment_id) REFERENCES attachments(id) ON UPDATE RESTRICT ON DELETE RESTRICT;
CREATE TABLE approval_actions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, actor_id BIGINT UNSIGNED NOT NULL,
  action_type VARCHAR(50) NOT NULL, stage_key VARCHAR(100) NOT NULL, workflow_round INT UNSIGNED NOT NULL,
  revision_number INT UNSIGNED NOT NULL, consent_text_version VARCHAR(100) NOT NULL,
  consent_snapshot TEXT NOT NULL, reauthenticated_at DATETIME(6) NOT NULL, confirmed_at DATETIME(6) NOT NULL,
  idempotency_key VARCHAR(128) NULL, request_lock_version BIGINT UNSIGNED NOT NULL, outcome VARCHAR(40) NOT NULL,
  UNIQUE KEY uq_approval_action_idempotency (actor_id, idempotency_key), KEY ix_actions_request_stage (request_id, stage_key, workflow_round),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (actor_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE approval_action_documents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, approval_action_id BIGINT UNSIGNED NOT NULL, document_version_id BIGINT UNSIGNED NOT NULL,
  signature_version_id BIGINT UNSIGNED NULL, signer_user_id BIGINT UNSIGNED NOT NULL, document_sha256 CHAR(64) NOT NULL, signer_name_snapshot VARCHAR(255) NOT NULL,
  signer_role_snapshot VARCHAR(100) NOT NULL, signed_at DATETIME(6) NOT NULL, UNIQUE KEY uq_action_document (approval_action_id, document_version_id),
  FOREIGN KEY (approval_action_id) REFERENCES approval_actions(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (document_version_id) REFERENCES document_versions(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (signature_version_id) REFERENCES signature_versions(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (signer_user_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE request_approvals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, approval_action_id BIGINT UNSIGNED NOT NULL,
  stage_key VARCHAR(100) NOT NULL, workflow_round INT UNSIGNED NOT NULL, revision_number INT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL, actor_id BIGINT UNSIGNED NOT NULL, decision VARCHAR(30) NOT NULL,
  remarks TEXT NULL, occurred_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_request_stage_role_round (request_id, stage_key, role_id, workflow_round), KEY ix_ra_request_stage (request_id, stage_key, workflow_round),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (approval_action_id) REFERENCES approval_actions(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (actor_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE appeals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, submitted_by BIGINT UNSIGNED NOT NULL,
  reason TEXT NOT NULL, status VARCHAR(40) NOT NULL DEFAULT 'Pending', reviewed_by BIGINT UNSIGNED NULL, reviewing_role_id BIGINT UNSIGNED NULL,
  resolution TEXT NULL, submitted_at DATETIME(6) NOT NULL, resolved_at DATETIME(6) NULL,
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (submitted_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (reviewed_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (reviewing_role_id) REFERENCES roles(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE equipment_movements (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_item_id BIGINT UNSIGNED NOT NULL, resource_id BIGINT UNSIGNED NOT NULL,
  actor_id BIGINT UNSIGNED NOT NULL, type VARCHAR(20) NOT NULL, quantity INT UNSIGNED NOT NULL, item_condition VARCHAR(30) NULL,
  remarks TEXT NULL, occurred_at DATETIME(6) NOT NULL, idempotency_key VARCHAR(128) NULL,
  UNIQUE KEY uq_movement_idempotency (actor_id, idempotency_key), KEY ix_movements_item (request_item_id, occurred_at),
  CHECK (quantity > 0), CHECK (type IN ('release','return','loss')),
  FOREIGN KEY (request_item_id) REFERENCES request_items(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (actor_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE equipment_incidents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, request_item_id BIGINT UNSIGNED NOT NULL,
  resource_id BIGINT UNSIGNED NOT NULL, movement_id BIGINT UNSIGNED NULL, reported_by BIGINT UNSIGNED NOT NULL,
  type VARCHAR(20) NOT NULL, quantity INT UNSIGNED NOT NULL, details TEXT NOT NULL, occurred_at DATETIME(6) NOT NULL,
  CHECK (type IN ('Damaged','Lost')), CHECK (quantity > 0),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (request_item_id) REFERENCES request_items(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (movement_id) REFERENCES equipment_movements(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (reported_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE schedule_blocks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, resource_id BIGINT UNSIGNED NOT NULL, kind VARCHAR(30) NOT NULL,
  starts_at DATETIME(6) NOT NULL, ends_at DATETIME(6) NOT NULL, title VARCHAR(255) NOT NULL, reason TEXT NOT NULL,
  created_by BIGINT UNSIGNED NOT NULL, active BOOLEAN NOT NULL DEFAULT TRUE, created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  KEY ix_schedule_resource_period (resource_id, starts_at, ends_at), CHECK (ends_at > starts_at),
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (created_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE notifications (
  id CHAR(36) PRIMARY KEY, type VARCHAR(255) NOT NULL, notifiable_type VARCHAR(255) NOT NULL,
  notifiable_id BIGINT UNSIGNED NOT NULL, data JSON NOT NULL, read_at DATETIME(6) NULL,
  request_id BIGINT UNSIGNED NULL, delivery_channel VARCHAR(30) NOT NULL DEFAULT 'database',
  delivery_status VARCHAR(30) NOT NULL DEFAULT 'created', delivery_error TEXT NULL,
  created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  KEY ix_notifications_notifiable_read (notifiable_type, notifiable_id, read_at, created_at),
  KEY ix_notifications_request (request_id),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE audit_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, actor_id BIGINT UNSIGNED NULL, actor_role_snapshot VARCHAR(100) NULL,
  actor_department_snapshot VARCHAR(150) NULL, action VARCHAR(100) NOT NULL, auditable_type VARCHAR(100) NULL, auditable_id BIGINT UNSIGNED NULL,
  outcome VARCHAR(30) NOT NULL, details JSON NULL, correlation_id CHAR(36) NULL, occurred_at DATETIME(6) NOT NULL,
  KEY ix_audit_actor_time (actor_id, occurred_at), KEY ix_audit_subject (auditable_type, auditable_id),
  FOREIGN KEY (actor_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE settings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id BIGINT UNSIGNED NULL, scope VARCHAR(30) NOT NULL,
  owner_key VARCHAR(100) NOT NULL,
  `key` VARCHAR(120) NOT NULL, value JSON NOT NULL, updated_by BIGINT UNSIGNED NULL, created_at DATETIME(6) NOT NULL, updated_at DATETIME(6) NOT NULL,
  UNIQUE KEY uq_settings_scope_owner_key (scope, owner_key, `key`), KEY ix_settings_user (user_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (updated_by) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE idempotency_keys (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, actor_id BIGINT UNSIGNED NOT NULL, `key` VARCHAR(128) NOT NULL,
  action VARCHAR(100) NOT NULL, request_id BIGINT UNSIGNED NULL, request_hash CHAR(64) NOT NULL, response_snapshot JSON NULL,
  created_at DATETIME(6) NOT NULL, expires_at DATETIME(6) NULL, UNIQUE KEY uq_idempotency_actor_key (actor_id, `key`),
  FOREIGN KEY (actor_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
CREATE TABLE request_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id BIGINT UNSIGNED NOT NULL, actor_id BIGINT UNSIGNED NULL,
  event_type VARCHAR(80) NOT NULL, from_status VARCHAR(40) NULL, to_status VARCHAR(40) NULL, details JSON NULL, occurred_at DATETIME(6) NOT NULL,
  KEY ix_request_events_request_time (request_id, occurred_at),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON UPDATE RESTRICT ON DELETE RESTRICT,
  FOREIGN KEY (actor_id) REFERENCES users(id) ON UPDATE RESTRICT ON DELETE RESTRICT
);
