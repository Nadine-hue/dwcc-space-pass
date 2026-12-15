# Schema Consistency Audit

## Exact counts

| Measure | Result |
|---|---:|
| Business `CREATE TABLE` statements | 25 |
| Physical foreign-key constraints | 58 |
| Laravel infrastructure tables proposed as domain tables | 0 |
| Deferred foreign-key `ALTER TABLE` statements | 2 |
| Mermaid entities | 25 |
| PlantUML entities | 25 |

## Foreign-key inventory

Each entry is one physical SQL constraint; deferred constraints are included.

| Child table | Child column → parent table.column | Count |
|---|---|---:|
| offices | manager_role_id → roles.id | 1 |
| users | role_id → roles.id; department_id → departments.id; office_id → offices.id | 3 |
| personnel_assignments | department_id → departments.id; role_id → roles.id; user_id → users.id; assigned_by → users.id | 4 |
| resources | office_id → offices.id | 1 |
| resource_unavailability | resource_id → resources.id; created_by → users.id | 2 |
| requests | requester_id → users.id; department_id → departments.id; facility_resource_id → resources.id; parent_request_id → requests.id | 4 |
| request_items | request_id → requests.id; resource_id → resources.id | 2 |
| request_documents | request_id → requests.id; current_version_id → document_versions.id | 2 |
| document_versions | document_id → request_documents.id; created_by → users.id | 2 |
| signature_versions | user_id → users.id; attachment_id → attachments.id | 2 |
| attachments | document_version_id → document_versions.id; uploaded_by → users.id | 2 |
| approval_actions | request_id → requests.id; actor_id → users.id | 2 |
| approval_action_documents | approval_action_id → approval_actions.id; document_version_id → document_versions.id; signature_version_id → signature_versions.id; signer_user_id → users.id | 4 |
| request_approvals | request_id → requests.id; approval_action_id → approval_actions.id; role_id → roles.id; actor_id → users.id | 4 |
| appeals | request_id → requests.id; submitted_by → users.id; reviewed_by → users.id; reviewing_role_id → roles.id | 4 |
| equipment_movements | request_item_id → request_items.id; resource_id → resources.id; actor_id → users.id | 3 |
| equipment_incidents | request_id → requests.id; request_item_id → request_items.id; resource_id → resources.id; movement_id → equipment_movements.id; reported_by → users.id | 5 |
| schedule_blocks | resource_id → resources.id; created_by → users.id | 2 |
| notifications | request_id → requests.id | 1 |
| audit_events | actor_id → users.id | 1 |
| settings | user_id → users.id; updated_by → users.id | 2 |
| idempotency_keys | actor_id → users.id; request_id → requests.id | 2 |
| request_events | request_id → requests.id; actor_id → users.id | 2 |
| **Total** |  | **58** |

## Static checks

- SQL, Mermaid, PlantUML, dictionary, and relationship documents use the same 25 business entities.
- All nullable SQL foreign keys are marked nullable in the dictionary and ERD.
- Deferred document/signature cycle constraints are explicitly documented.
- `notifications.notifiable_type/notifiable_id` is intentionally polymorphic and has no physical FK.
- Settings uniqueness uses non-null `owner_key`.
- Parent child uniqueness, request item quantity checks, and approval-round keys are represented in SQL.

Phase 1.2 execution validation confirmed the pre-Phase-4.1 SQL inventory in the isolated `dwcc_space_pass_validation` database: 25 tables, 58 foreign keys, 16 CHECK constraints, 22 non-primary unique constraints, and 25 InnoDB tables. Phase 4.1 removes the unused Service type and its request foreign key through a forward migration; the resulting inventory is recorded in the Phase 4.1 correction report.
