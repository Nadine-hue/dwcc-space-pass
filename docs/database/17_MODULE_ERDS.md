# Module ERDs

These smaller views use the same entities and keys as the complete physical ERDs.

## Identity and authorization

```mermaid
erDiagram
  departments ||--o{ users : department_id
  roles ||--o{ users : role_id
  offices ||--o{ users : office_id
  departments ||--o{ personnel_assignments : department_id
  roles ||--o{ personnel_assignments : role_id
  users ||--o{ personnel_assignments : user_id
  users ||--o{ personnel_assignments : assigned_by
```

## Requests and documents

```mermaid
erDiagram
  users ||--o{ requests : requester_id
  departments ||--o{ requests : department_id
  resources ||--o{ requests : facility_or_service
  requests ||--o{ requests : parent_request_id
  requests ||--o{ request_items : request_id
  resources ||--o{ request_items : resource_id
  requests ||--o{ request_documents : request_id
  request_documents ||--o{ document_versions : document_id
  document_versions ||--o{ attachments : document_version_id
```

## Approval and signatures

```mermaid
erDiagram
  requests ||--o{ approval_actions : request_id
  users ||--o{ approval_actions : actor_id
  approval_actions ||--o{ approval_action_documents : action_id
  document_versions ||--o{ approval_action_documents : document_version_id
  signature_versions ||--o{ approval_action_documents : signature_version_id
  requests ||--o{ request_approvals : request_id
  approval_actions ||--o{ request_approvals : action_id
  roles ||--o{ request_approvals : role_id
  users ||--o{ request_approvals : actor_id
```

## Inventory and scheduling

```mermaid
erDiagram
  offices ||--o{ resources : office_id
  resources ||--o{ resource_unavailability : resource_id
  request_items ||--o{ equipment_movements : request_item_id
  resources ||--o{ equipment_movements : resource_id
  users ||--o{ equipment_movements : actor_id
  request_items ||--o{ equipment_incidents : request_item_id
  equipment_movements ||--o{ equipment_incidents : movement_id
  resources ||--o{ schedule_blocks : resource_id
```

## Governance and tracking

```mermaid
erDiagram
  requests ||--o{ appeals : request_id
  users ||--o{ appeals : submitter_or_reviewer
  requests ||--o{ notifications : request_id
  users ||--o{ audit_events : actor_id
  users ||--o{ settings : user_id_or_updated_by
  users ||--o{ idempotency_keys : actor_id
  requests ||--o{ idempotency_keys : request_id
  requests ||--o{ request_events : request_id
  users ||--o{ request_events : actor_id
```

The compact diagrams group some distinct FKs for readability; the complete physical inventory is [16_SCHEMA_CONSISTENCY_AUDIT.md](./16_SCHEMA_CONSISTENCY_AUDIT.md).
