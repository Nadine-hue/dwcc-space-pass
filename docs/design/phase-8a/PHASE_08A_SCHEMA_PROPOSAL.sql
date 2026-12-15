-- PHASE 8A PROVISIONAL / NON-EXECUTED MYSQL 8.0 DESIGN
-- Do not run without owner schema/implementation approval, verified backup,
-- isolated rehearsal, and an application-safe deployment plan.
-- MySQL DDL implicitly commits. This file deliberately does not claim that a
-- surrounding transaction can roll back completed schema statements.

CREATE TABLE requester_decision_cycles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id BIGINT UNSIGNED NOT NULL,
    linked_request_id BIGINT UNSIGNED NOT NULL,
    stage_key VARCHAR(100) NOT NULL,
    workflow_round INT UNSIGNED NOT NULL,
    revision_number INT UNSIGNED NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Collecting',
    unresolved_request_id BIGINT UNSIGNED GENERATED ALWAYS AS
        (CASE WHEN status IN ('Collecting','Awaiting') THEN request_id ELSE NULL END) STORED,
    opened_at DATETIME(6) NOT NULL,
    completed_at DATETIME(6) NULL,
    awaiting_at DATETIME(6) NULL,
    notified_at DATETIME(6) NULL,
    resolved_at DATETIME(6) NULL,
    terminated_at DATETIME(6) NULL,
    termination_reason TEXT NULL,
    terminated_by_action_id BIGINT UNSIGNED NULL,
    created_at DATETIME(6) NULL,
    updated_at DATETIME(6) NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_requester_cycle_round_stage UNIQUE (request_id, workflow_round, stage_key),
    CONSTRAINT uq_requester_cycle_unresolved UNIQUE (unresolved_request_id),
    CONSTRAINT fk_requester_cycle_request FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE RESTRICT,
    CONSTRAINT fk_requester_cycle_linked FOREIGN KEY (linked_request_id) REFERENCES requests(id) ON DELETE RESTRICT,
    CONSTRAINT fk_requester_cycle_termination_action FOREIGN KEY (terminated_by_action_id) REFERENCES approval_actions(id) ON DELETE RESTRICT,
    CONSTRAINT requester_cycle_status_chk CHECK (status IN ('Collecting','Completed','Awaiting','Resolved','Terminated')),
    CONSTRAINT requester_cycle_times_chk CHECK (
        (status = 'Collecting' AND completed_at IS NULL AND awaiting_at IS NULL AND resolved_at IS NULL AND terminated_at IS NULL) OR
        (status = 'Completed' AND completed_at IS NOT NULL AND awaiting_at IS NULL AND resolved_at IS NULL AND terminated_at IS NULL) OR
        (status = 'Awaiting' AND completed_at IS NULL AND awaiting_at IS NOT NULL AND resolved_at IS NULL AND terminated_at IS NULL) OR
        (status = 'Resolved' AND completed_at IS NULL AND awaiting_at IS NOT NULL AND resolved_at IS NOT NULL AND terminated_at IS NULL) OR
        (status = 'Terminated' AND resolved_at IS NULL AND terminated_at IS NOT NULL AND CHAR_LENGTH(TRIM(termination_reason)) >= 8)
    ),
    INDEX ix_requester_cycle_status (request_id, status),
    INDEX ix_requester_cycle_linked_round (linked_request_id, workflow_round)
) ENGINE=InnoDB;

ALTER TABLE notifications
    ADD COLUMN requester_decision_cycle_id BIGINT UNSIGNED NULL AFTER request_id,
    ADD CONSTRAINT uq_notifications_requester_cycle UNIQUE (requester_decision_cycle_id),
    ADD CONSTRAINT fk_notifications_requester_cycle FOREIGN KEY (requester_decision_cycle_id)
        REFERENCES requester_decision_cycles(id) ON DELETE RESTRICT;

CREATE TABLE request_item_decisions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    cycle_id BIGINT UNSIGNED NOT NULL,
    request_id BIGINT UNSIGNED NOT NULL,
    linked_request_id BIGINT UNSIGNED NOT NULL,
    request_item_id BIGINT UNSIGNED NOT NULL,
    approval_action_id BIGINT UNSIGNED NOT NULL,
    office_id BIGINT UNSIGNED NOT NULL,
    actor_id BIGINT UNSIGNED NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,
    stage_key VARCHAR(100) NOT NULL,
    workflow_round INT UNSIGNED NOT NULL,
    revision_number INT UNSIGNED NOT NULL,
    decision VARCHAR(20) NOT NULL,
    reason TEXT NULL,
    decided_at DATETIME(6) NOT NULL,
    created_at DATETIME(6) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_item_decision_cycle_item UNIQUE (cycle_id, request_item_id),
    CONSTRAINT uq_item_decision_action_item UNIQUE (approval_action_id, request_item_id),
    CONSTRAINT fk_item_decision_cycle FOREIGN KEY (cycle_id) REFERENCES requester_decision_cycles(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_request FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_linked FOREIGN KEY (linked_request_id) REFERENCES requests(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_item FOREIGN KEY (request_item_id) REFERENCES request_items(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_action FOREIGN KEY (approval_action_id) REFERENCES approval_actions(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_office FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_actor FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_decision_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT,
    CONSTRAINT item_decision_value_chk CHECK (decision IN ('Approved','Rejected')),
    CONSTRAINT item_decision_reason_chk CHECK (
        (decision = 'Approved' AND reason IS NULL) OR
        (decision = 'Rejected' AND reason IS NOT NULL AND CHAR_LENGTH(TRIM(reason)) >= 8)
    ),
    CONSTRAINT uq_item_decision_exclusion_evidence UNIQUE (id, request_item_id, decision),
    INDEX ix_item_decision_item_round (request_item_id, workflow_round),
    INDEX ix_item_decision_request_stage (request_id, workflow_round, stage_key),
    INDEX ix_item_decision_office_time (office_id, decided_at)
) ENGINE=InnoDB;

ALTER TABLE request_items
    ADD COLUMN fulfillment_status VARCHAR(20) NOT NULL DEFAULT 'Active' AFTER latest_condition,
    ADD COLUMN excluded_at DATETIME(6) NULL AFTER fulfillment_status,
    ADD COLUMN excluded_by_item_decision_id BIGINT UNSIGNED NULL AFTER excluded_at,
    ADD COLUMN exclusion_decision VARCHAR(20) GENERATED ALWAYS AS
        (CASE WHEN fulfillment_status = 'Excluded' THEN 'Rejected' ELSE NULL END) STORED AFTER excluded_by_item_decision_id,
    ADD CONSTRAINT request_items_fulfillment_chk CHECK (fulfillment_status IN ('Active','Excluded')),
    ADD CONSTRAINT request_items_exclusion_chk CHECK (
        (fulfillment_status = 'Active' AND excluded_at IS NULL AND excluded_by_item_decision_id IS NULL) OR
        (fulfillment_status = 'Excluded' AND excluded_at IS NOT NULL AND excluded_by_item_decision_id IS NOT NULL)
    ),
    ADD CONSTRAINT fk_request_items_exclusion_decision FOREIGN KEY
        (excluded_by_item_decision_id, id, exclusion_decision)
        REFERENCES request_item_decisions(id, request_item_id, decision) ON DELETE RESTRICT,
    ADD INDEX ix_request_items_fulfillment (request_id, fulfillment_status, resource_id);

CREATE TABLE requester_decisions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    cycle_id BIGINT UNSIGNED NOT NULL,
    request_id BIGINT UNSIGNED NOT NULL,
    requester_id BIGINT UNSIGNED NOT NULL,
    decision VARCHAR(20) NOT NULL,
    from_workflow_round INT UNSIGNED NOT NULL,
    from_revision_number INT UNSIGNED NOT NULL,
    to_workflow_round INT UNSIGNED NULL,
    to_revision_number INT UNSIGNED NULL,
    request_lock_version BIGINT UNSIGNED NOT NULL,
    idempotency_key VARCHAR(128) NOT NULL,
    confirmation_text_version VARCHAR(100) NOT NULL,
    confirmation_snapshot TEXT NOT NULL,
    reauthenticated_at DATETIME(6) NOT NULL,
    decided_at DATETIME(6) NOT NULL,
    created_at DATETIME(6) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_requester_decision_cycle UNIQUE (cycle_id),
    CONSTRAINT uq_requester_decision_idempotency UNIQUE (requester_id, idempotency_key),
    CONSTRAINT fk_requester_decision_cycle FOREIGN KEY (cycle_id) REFERENCES requester_decision_cycles(id) ON DELETE RESTRICT,
    CONSTRAINT fk_requester_decision_request FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE RESTRICT,
    CONSTRAINT fk_requester_decision_user FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE RESTRICT,
    CONSTRAINT requester_decision_value_chk CHECK (decision IN ('Continue','Cancel')),
    CONSTRAINT requester_decision_target_chk CHECK (
        (decision = 'Continue' AND to_workflow_round IS NOT NULL AND to_revision_number IS NOT NULL) OR
        (decision = 'Cancel' AND to_workflow_round IS NULL AND to_revision_number IS NULL)
    ),
    INDEX ix_requester_decision_request_time (request_id, decided_at)
) ENGINE=InnoDB;

CREATE TABLE requester_decision_document_versions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    requester_decision_id BIGINT UNSIGNED NOT NULL,
    document_version_id BIGINT UNSIGNED NOT NULL,
    document_kind VARCHAR(50) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_requester_decision_document UNIQUE (requester_decision_id, document_version_id),
    CONSTRAINT uq_requester_decision_kind UNIQUE (requester_decision_id, document_kind),
    CONSTRAINT fk_requester_decision_document_decision FOREIGN KEY (requester_decision_id)
        REFERENCES requester_decisions(id) ON DELETE RESTRICT,
    CONSTRAINT fk_requester_decision_document_version FOREIGN KEY (document_version_id)
        REFERENCES document_versions(id) ON DELETE RESTRICT,
    CONSTRAINT requester_decision_document_kind_chk CHECK (document_kind IN ('main','linked_equipment'))
) ENGINE=InnoDB;

ALTER TABLE requests
    DROP CHECK requests_status_chk,
    ADD CONSTRAINT requests_status_chk CHECK (
        status IN ('Draft','Submitted','Pending Approval','Awaiting Requester Decision','Approved',
                   'Returned for Revision','Rejected','Appeal Pending','Cancelled','Revoked','Expired','Completed')
    );

-- Deployment verification must run after each implicitly committed DDL step:
-- 1. every request_item is Active;
-- 2. all pre-migration row counts and custody quantity invariants match;
-- 3. new tables are empty;
-- 4. the application code that understands these columns/statuses is ready at
--    the approved maintenance/deployment boundary.
