# Normalization and Intentional Denormalization

## 3NF structure

Departments, roles, offices, users, resources, requests, documents, approvals, inventory movements, notifications, and audit events each represent one subject. Names and ownership are not repeated as authoritative lookup data. Request items resolve resources through foreign keys. Approval stages resolve actors and roles through foreign keys.

## Intentional denormalization

Historical evidence stores actor name, role, department, signer identity, and document hash snapshots. This is intentional: later profile or assignment changes must not rewrite what was signed or approved.

`requests.optimistic_version` is concurrency state; `revision_number` identifies material request content revisions; `workflow_round` identifies an approval cycle. They are deliberately separate. The cumulative quantity columns on `request_items` are maintained transactionally as read-model helpers; the append-only movement ledger remains the audit and reconciliation source.

`document_versions.content_snapshot` may contain a canonical JSON representation while `storage_path` points to a rendered/private artifact. The hash covers the canonical version payload, not mutable UI state.

No dashboard totals, availability totals, calendar events, or reports are persisted. They are derived from current rows and ledger history.

`equipment_movements.resource_id` is retained as an immutable ledger snapshot and must equal the request item's resource at write time. `equipment_incidents.request_id` and `resource_id` are retained for scoped audit queries and must match the referenced item/request in the same transaction. These are intentional historical/query denormalizations, not independent authorities.

## Avoided duplication

Facilities and equipment use `resources.kind`; no separate resource tables are needed in the current scope. Linked equipment uses the request self-relation and child-owned request items; Facility-parent equipment items are invalid legacy representations and must be reported as integrity conflicts. Schedule blocks are separate because institutional bookings are not ordinary requests.
