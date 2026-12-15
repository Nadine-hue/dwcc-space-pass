# Physical Database Relationships

This table lists all **76 foreign-key constraints** found in local MySQL 8.0.46. Two are composite constraints (one with two columns, one with three), so there are 79 child-column mappings. A parent may have zero or more children unless the child FK is unique. A nullable child FK permits no parent value; when populated, the parent must exist. `RESTRICT` prevents deleting a referenced row; MySQL reports `NO ACTION` on update (effectively restrictive for these InnoDB constraints). No cascade deletion is configured.

| Parent table | Child table | Foreign key → referenced column | Relationship verb | Cardinality | ON DELETE | ON UPDATE | Explanation |
|---|---|---|---|---|---|---|---|
| `requests` | `appeals` | `request_id` → `id` (`appeals_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `appeals` | `reviewed_by` → `id` (`appeals_reviewed_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `roles` | `appeals` | `reviewing_role_id` → `id` (`appeals_reviewing_role_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `appeals` | `submitted_by` → `id` (`appeals_submitted_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `approval_actions` | `approval_action_documents` | `approval_action_id` → `id` (`approval_action_documents_approval_action_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `document_versions` | `approval_action_documents` | `document_version_id` → `id` (`approval_action_documents_document_version_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `signature_versions` | `approval_action_documents` | `signature_version_id` → `id` (`approval_action_documents_signature_version_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `approval_action_documents` | `signer_user_id` → `id` (`approval_action_documents_signer_user_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `approval_actions` | `actor_id` → `id` (`approval_actions_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `approval_actions` | `request_id` → `id` (`approval_actions_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `document_versions` | `attachments` | `document_version_id` → `id` (`attachments_document_version_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `attachments` | `uploaded_by` → `id` (`attachments_uploaded_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `audit_events` | `actor_id` → `id` (`audit_events_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `document_versions` | `created_by` → `id` (`document_versions_created_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `request_documents` | `document_versions` | `document_id` → `id` (`document_versions_document_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `equipment_movements` | `equipment_incidents` | `movement_id` → `id` (`equipment_incidents_movement_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `equipment_incidents` | `reported_by` → `id` (`equipment_incidents_reported_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `equipment_incidents` | `request_id` → `id` (`equipment_incidents_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `request_items` | `equipment_incidents` | `request_item_id` → `id` (`equipment_incidents_request_item_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `resources` | `equipment_incidents` | `resource_id` → `id` (`equipment_incidents_resource_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `equipment_movements` | `actor_id` → `id` (`equipment_movements_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `request_items` | `equipment_movements` | `request_item_id` → `id` (`equipment_movements_request_item_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `resources` | `equipment_movements` | `resource_id` → `id` (`equipment_movements_resource_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `idempotency_keys` | `actor_id` → `id` (`idempotency_keys_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `idempotency_keys` | `request_id` → `id` (`idempotency_keys_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `requests` | `notifications` | `request_id` → `id` (`notifications_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `requester_decision_cycles` | `notifications` | `requester_decision_cycle_id` → `id` (`notifications_requester_decision_cycle_id_foreign`) | is referenced by | 1 → 0..1 | RESTRICT | NO ACTION | Optional child reference. |
| `roles` | `offices` | `manager_role_id` → `id` (`offices_manager_role_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `personnel_assignments` | `assigned_by` → `id` (`personnel_assignments_assigned_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `departments` | `personnel_assignments` | `department_id` → `id` (`personnel_assignments_department_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `roles` | `personnel_assignments` | `role_id` → `id` (`personnel_assignments_role_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `personnel_assignments` | `user_id` → `id` (`personnel_assignments_user_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `request_approvals` | `actor_id` → `id` (`request_approvals_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `approval_actions` | `request_approvals` | `approval_action_id` → `id` (`request_approvals_approval_action_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `request_approvals` | `request_id` → `id` (`request_approvals_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `roles` | `request_approvals` | `role_id` → `id` (`request_approvals_role_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `document_versions` | `request_documents` | `current_version_id` → `id`<br>`id` → `document_id` (`request_documents_current_version_id_id_foreign`) | is referenced by | 1 → 0..1 | RESTRICT | NO ACTION | Optional child reference; composite key checks that the columns refer to the same parent record. |
| `requests` | `request_documents` | `request_id` → `id` (`request_documents_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `request_events` | `actor_id` → `id` (`request_events_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `requests` | `request_events` | `request_id` → `id` (`request_events_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `request_item_decisions` | `actor_id` → `id` (`request_item_decisions_actor_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `approval_actions` | `request_item_decisions` | `approval_action_id` → `id` (`request_item_decisions_approval_action_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requester_decision_cycles` | `request_item_decisions` | `cycle_id` → `id` (`request_item_decisions_cycle_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `request_item_decisions` | `linked_request_id` → `id` (`request_item_decisions_linked_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `offices` | `request_item_decisions` | `office_id` → `id` (`request_item_decisions_office_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `request_item_decisions` | `request_id` → `id` (`request_item_decisions_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `request_items` | `request_item_decisions` | `request_item_id` → `id` (`request_item_decisions_request_item_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `roles` | `request_item_decisions` | `role_id` → `id` (`request_item_decisions_role_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `request_item_decisions` | `request_items` | `excluded_by_item_decision_id` → `id`<br>`id` → `request_item_id`<br>`exclusion_decision` → `decision` (`fk_request_items_exclusion_decision`) | is referenced by | 1 → 0..1 | RESTRICT | NO ACTION | Optional child reference; composite key checks that the columns refer to the same parent record. |
| `requests` | `request_items` | `request_id` → `id` (`request_items_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `resources` | `request_items` | `resource_id` → `id` (`request_items_resource_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `requester_decision_cycles` | `linked_request_id` → `id` (`requester_decision_cycles_linked_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `requester_decision_cycles` | `request_id` → `id` (`requester_decision_cycles_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `approval_actions` | `requester_decision_cycles` | `terminated_by_action_id` → `id` (`requester_decision_cycles_terminated_by_action_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `requester_decisions` | `requester_decision_document_versions` | `requester_decision_id` → `id` (`fk_requester_decision_docs_decision`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `document_versions` | `requester_decision_document_versions` | `document_version_id` → `id` (`fk_requester_decision_docs_version`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `requester_decision_cycles` | `requester_decisions` | `cycle_id` → `id` (`requester_decisions_cycle_id_foreign`) | is referenced by | 1 → 0..1 | RESTRICT | NO ACTION | Required child reference. |
| `requests` | `requester_decisions` | `request_id` → `id` (`requester_decisions_request_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `requester_decisions` | `requester_id` → `id` (`requester_decisions_requester_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `departments` | `requests` | `department_id` → `id` (`requests_department_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `resources` | `requests` | `facility_resource_id` → `id` (`requests_facility_resource_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `requests` | `requests` | `parent_request_id` → `id` (`requests_parent_request_id_foreign`) | is referenced by | 1 → 0..1 | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `requests` | `requester_id` → `id` (`requests_requester_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `offices` | `resource_code_sequences` | `office_id` → `id` (`resource_code_sequences_office_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `resource_unavailability` | `created_by` → `id` (`resource_unavailability_created_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `resources` | `resource_unavailability` | `resource_id` → `id` (`resource_unavailability_resource_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `offices` | `resources` | `office_id` → `id` (`resources_office_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `schedule_blocks` | `created_by` → `id` (`schedule_blocks_created_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `resources` | `schedule_blocks` | `resource_id` → `id` (`schedule_blocks_resource_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `users` | `settings` | `updated_by` → `id` (`settings_updated_by_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `settings` | `user_id` → `id` (`settings_user_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `attachments` | `signature_versions` | `attachment_id` → `id` (`signature_versions_attachment_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `users` | `signature_versions` | `user_id` → `id` (`signature_versions_user_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |
| `departments` | `users` | `department_id` → `id` (`users_department_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `offices` | `users` | `office_id` → `id` (`users_office_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Optional child reference. |
| `roles` | `users` | `role_id` → `id` (`users_role_id_foreign`) | is referenced by | 1 → 0..N | RESTRICT | NO ACTION | Required child reference. |

## Intermediate tables and many-to-many concepts

- `request_items` joins `requests` to `resources` and adds requested/released/returned/lost quantities. It is a *join entity*, not a bare pivot; one request can contain multiple equipment resources and a resource can appear in many requests.
- `requester_decision_document_versions` joins `requester_decisions` to `document_versions`, with `document_kind` describing the linked evidence.
- `approval_action_documents` joins `approval_actions` to `document_versions` and also records `signature_version_id`, `signer_user_id`, hashes and signer snapshots. It is an evidence join entity.
- `personnel_assignments` links users, departments and roles with effective dates and active state; it is an authorization assignment entity, not a simple two-column pivot.

## Non-FK logical links and limits

- `notifications.notifiable_type` + `notifiable_id` is an Eloquent polymorphic relation; MySQL cannot enforce a conventional FK to several target tables. `notifications.request_id` and `requester_decision_cycle_id` *are* physical FKs.
- `audit_events.auditable_type` + `auditable_id` is a polymorphic subject reference without a physical FK. Audit actor is a nullable physical FK.
- `settings.scope` + `owner_key` define a logical setting owner; `settings.user_id` is the physical optional user FK.
- `requests.parent_request_id` is a self-reference for a linked Equipment child of a Facility parent; its unique constraint allows at most one linked child per parent.
- `request_documents.current_version_id` + `id` form a composite FK to `document_versions.id` + `document_id`. This ensures the current version actually belongs to the document. Likewise, `request_items` has a composite exclusion-evidence FK tying an excluded item to its own decision and decision value.
