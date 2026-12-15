# Complete Physical ERD — Mermaid

The attributes are deliberately one-per-line so Mermaid parsers can read the diagram. The complete type, nullability, default, index, and CHECK detail is in [03_DATA_DICTIONARY.md](./03_DATA_DICTIONARY.md). Polymorphic notification recipient fields are application relationships, not physical foreign keys.

```mermaid
erDiagram
  departments {
    BIGINT id PK
    VARCHAR name UK
    VARCHAR code UK
    BOOLEAN active
  }
  roles {
    BIGINT id PK
    VARCHAR name UK
    VARCHAR code UK
  }
  offices {
    BIGINT id PK
    VARCHAR name UK
    VARCHAR code UK
    BIGINT manager_role_id FK
    BOOLEAN active
  }
  users {
    BIGINT id PK
    VARCHAR name
    VARCHAR email UK
    VARCHAR password
    BIGINT role_id FK
    BIGINT department_id FK
    BIGINT office_id FK
    BOOLEAN active
  }
  personnel_assignments {
    BIGINT id PK
    BIGINT department_id FK
    BIGINT role_id FK
    BIGINT user_id FK
    BIGINT assigned_by FK
    BOOLEAN active
  }
  resources {
    BIGINT id PK
    BIGINT office_id FK
    VARCHAR kind
    VARCHAR name
    VARCHAR code UK
    INT total_quantity
    INT unavailable_quantity
    INT capacity
    BOOLEAN active
  }
  resource_unavailability {
    BIGINT id PK
    BIGINT resource_id FK
    INT quantity
    DATETIME starts_at
    DATETIME ends_at
    BIGINT created_by FK
  }
  resource_code_sequences {
    BIGINT id PK
    BIGINT office_id FK
    VARCHAR kind
    BIGINT last_number
    DATETIME created_at
    DATETIME updated_at
  }
  requests {
    BIGINT id PK
    VARCHAR public_reference UK
    VARCHAR type
    BIGINT requester_id FK
    BIGINT department_id FK
    BIGINT facility_resource_id FK
    BIGINT parent_request_id FK
    VARCHAR title
    VARCHAR classification
    TEXT purpose
    DATETIME starts_at
    DATETIME ends_at
    DATE applied_on
    VARCHAR status
    BIGINT optimistic_version
    INT revision_number
    INT workflow_round
  }
  request_items {
    BIGINT id PK
    BIGINT request_id FK
    BIGINT resource_id FK
    INT requested_quantity
    INT released_quantity
    INT returned_quantity
    INT lost_quantity
  }
  request_documents {
    BIGINT id PK
    BIGINT request_id FK
    VARCHAR kind
    BIGINT current_version_id FK
  }
  document_versions {
    BIGINT id PK
    BIGINT document_id FK
    INT version_number
    JSON content_snapshot
    CHAR content_sha256
    BIGINT created_by FK
  }
  attachments {
    BIGINT id PK
    BIGINT document_version_id FK
    BIGINT uploaded_by FK
    VARCHAR disk
    VARCHAR path
    CHAR sha256
  }
  signature_versions {
    BIGINT id PK
    BIGINT user_id FK
    BIGINT attachment_id FK
    INT version_number
    CHAR sha256
    BOOLEAN active
  }
  approval_actions {
    BIGINT id PK
    BIGINT request_id FK
    BIGINT actor_id FK
    VARCHAR action_type
    VARCHAR stage_key
    INT workflow_round
    INT revision_number
    VARCHAR idempotency_key
    BIGINT request_lock_version
  }
  approval_action_documents {
    BIGINT id PK
    BIGINT approval_action_id FK
    BIGINT document_version_id FK
    BIGINT signature_version_id FK
    BIGINT signer_user_id FK
    CHAR document_sha256
    DATETIME signed_at
  }
  request_approvals {
    BIGINT id PK
    BIGINT request_id FK
    BIGINT approval_action_id FK
    VARCHAR stage_key
    INT workflow_round
    INT revision_number
    BIGINT role_id FK
    BIGINT actor_id FK
    VARCHAR decision
  }
  appeals {
    BIGINT id PK
    BIGINT request_id FK
    BIGINT submitted_by FK
    VARCHAR status
    BIGINT reviewed_by FK
    BIGINT reviewing_role_id FK
  }
  equipment_movements {
    BIGINT id PK
    BIGINT request_item_id FK
    BIGINT resource_id FK
    BIGINT actor_id FK
    VARCHAR type
    INT quantity
    VARCHAR item_condition
    VARCHAR idempotency_key
  }
  equipment_incidents {
    BIGINT id PK
    BIGINT request_id FK
    BIGINT request_item_id FK
    BIGINT resource_id FK
    BIGINT movement_id FK
    BIGINT reported_by FK
    VARCHAR type
    INT quantity
  }
  schedule_blocks {
    BIGINT id PK
    BIGINT resource_id FK
    VARCHAR kind
    DATETIME starts_at
    DATETIME ends_at
    BIGINT created_by FK
    BOOLEAN active
  }
  notifications {
    CHAR id PK
    VARCHAR type
    VARCHAR notifiable_type
    BIGINT notifiable_id
    JSON data
    DATETIME read_at
    BIGINT request_id FK
    VARCHAR delivery_status
  }
  audit_events {
    BIGINT id PK
    BIGINT actor_id FK
    VARCHAR action
    VARCHAR auditable_type
    BIGINT auditable_id
    JSON details
    DATETIME occurred_at
  }
  settings {
    BIGINT id PK
    BIGINT user_id FK
    VARCHAR scope
    VARCHAR owner_key
    VARCHAR key
    JSON value
    BIGINT updated_by FK
  }
  idempotency_keys {
    BIGINT id PK
    BIGINT actor_id FK
    VARCHAR key
    VARCHAR action
    BIGINT request_id FK
    CHAR request_hash
  }
  request_events {
    BIGINT id PK
    BIGINT request_id FK
    BIGINT actor_id FK
    VARCHAR event_type
    VARCHAR from_status
    VARCHAR to_status
    JSON details
  }

  roles ||--o{ offices : manager_role_id
  roles ||--o{ users : role_id
  departments ||--o{ users : department_id
  offices ||--o{ users : office_id
  departments ||--o{ personnel_assignments : department_id
  roles ||--o{ personnel_assignments : role_id
  users ||--o{ personnel_assignments : user_id
  users ||--o{ personnel_assignments : assigned_by
  offices ||--o{ resources : office_id
  offices ||--o{ resource_code_sequences : office_id
  resources ||--o{ resource_unavailability : resource_id
  users ||--o{ resource_unavailability : created_by
  users ||--o{ requests : requester_id
  departments ||--o{ requests : department_id
  resources ||--o{ requests : facility_resource_id
  requests ||--o{ requests : parent_request_id
  requests ||--o{ request_items : request_id
  resources ||--o{ request_items : resource_id
  requests ||--o{ request_documents : request_id
  request_documents ||--o{ document_versions : document_id
  users ||--o{ document_versions : created_by
  document_versions ||--o{ request_documents : current_version_id
  document_versions ||--o{ attachments : document_version_id
  users ||--o{ attachments : uploaded_by
  users ||--o{ signature_versions : user_id
  attachments ||--o{ signature_versions : attachment_id
  requests ||--o{ approval_actions : request_id
  users ||--o{ approval_actions : actor_id
  approval_actions ||--o{ approval_action_documents : approval_action_id
  document_versions ||--o{ approval_action_documents : document_version_id
  signature_versions ||--o{ approval_action_documents : signature_version_id
  users ||--o{ approval_action_documents : signer_user_id
  requests ||--o{ request_approvals : request_id
  approval_actions ||--o{ request_approvals : approval_action_id
  roles ||--o{ request_approvals : role_id
  users ||--o{ request_approvals : actor_id
  requests ||--o{ appeals : request_id
  users ||--o{ appeals : submitted_by
  users ||--o{ appeals : reviewed_by
  roles ||--o{ appeals : reviewing_role_id
  request_items ||--o{ equipment_movements : request_item_id
  resources ||--o{ equipment_movements : resource_id
  users ||--o{ equipment_movements : actor_id
  requests ||--o{ equipment_incidents : request_id
  request_items ||--o{ equipment_incidents : request_item_id
  resources ||--o{ equipment_incidents : resource_id
  equipment_movements ||--o{ equipment_incidents : movement_id
  users ||--o{ equipment_incidents : reported_by
  resources ||--o{ schedule_blocks : resource_id
  users ||--o{ schedule_blocks : created_by
  requests ||--o{ notifications : request_id
  users ||--o{ audit_events : actor_id
  users ||--o{ settings : user_id
  users ||--o{ settings : updated_by
  users ||--o{ idempotency_keys : actor_id
  requests ||--o{ idempotency_keys : request_id
  requests ||--o{ request_events : request_id
  users ||--o{ request_events : actor_id
```
