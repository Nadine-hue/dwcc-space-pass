# Relationships and Cardinalities

| Parent → child | Verb/cardinality | Optionality and delete rule |
|---|---|---|
| departments → users | department contains 0..N users | User department nullable; restrict department deletion |
| roles → users | role is assigned to 0..N users | Required; restrict deletion |
| offices → users | office contains 0..N personnel | Nullable for academic users; restrict deletion |
| departments → personnel_assignments | department designates 0..N historical assignments | Restrict deletion |
| users → personnel_assignments | user receives 0..N assignments | Restrict deletion; deactivate instead |
| offices → resources | office owns 0..N resources | Restrict deletion |
| offices → resource_code_sequences | office owns one counter per supported resource kind | Required office FK; restrict office deletion. No FK from a sequence to a resource; the counter survives resource deactivation or deletion. |
| resources → resource_unavailability | resource has 0..N blocks | Cascade only if resource deletion is approved; production resources are deactivated |
| users → requests | user submits 0..N requests | Restrict deletion |
| departments → requests | request belongs to one department snapshot/reference | Restrict deletion |
| requests → requests | Facility parent has 0..1 linked Equipment child | Self-FK `parent_request_id` plus unique key; no self-parent, circular chain, nested child, or invalid parent is accepted by Laravel validation/transaction logic |
| requests → request_items | request contains 0..N items | Cascade only for Draft cleanup; preserve submitted history |
| resources → request_items | resource appears in 0..N items | Restrict deletion |
| requests → request_documents | request owns 0..N logical documents | Restrict deletion |
| request_documents → document_versions | document has 1..N immutable versions | Restrict deletion |
| document_versions → attachments | version references 0..N private files | Restrict deletion |
| users → signature_versions | user owns 0..N versions | Restrict deletion |
| requests → approval_actions | request has 0..N actions | Restrict deletion |
| approval_actions → approval_action_documents | action signs 1..N document versions | Cascade only before persisted action; otherwise restrict |
| requests → request_approvals | request has 0..N stage decisions | Restrict deletion |
| requests → appeals | request has 0..N appeal attempts | Restrict deletion |
| request_items → equipment_movements | item has 0..N ledger movements | Restrict deletion |
| equipment_movements → equipment_incidents | movement may cause 0..N incidents | Nullable reference; restrict deletion |
| resources → schedule_blocks | resource has 0..N blocks | Restrict deletion |
| notifications → users | polymorphic notifiable receives 0..N notifications | Native Laravel notification channel uses `notifiable_type/id`; user deletion is restricted by policy |
| requests → notifications | request generates 0..N notifications | Nullable; preserve notification history |
| users → audit_events | actor creates 0..N events | Nullable for system jobs; restrict deletion |
| requests → request_events | request has 0..N tracking events | Restrict deletion |
| users → settings | user has 0..N preferences | Cascade user preference rows only if approved |

The physical SQL contains exactly 58 foreign-key constraints. The rows above group some distinct physical FKs; the complete one-constraint-per-FK inventory is in [16_SCHEMA_CONSISTENCY_AUDIT.md](./16_SCHEMA_CONSISTENCY_AUDIT.md).

All foreign keys use `ON UPDATE RESTRICT`. Deletes are generally restricted because submitted requests, evidence, movements, notifications, and audit records are historical records. Laravel should deactivate records instead of deleting them.
