# Normalization of the Implemented Database

Normalization reduces duplication and update anomalies. It is not a guarantee of zero redundancy: this system deliberately preserves historical snapshots and fast-changing balances. The examples below refer to the live tables, not the earlier design.

## First Normal Form (1NF)

A table is in 1NF when rows have a key and columns hold one value of their declared type, rather than repeating groups such as `equipment1`, `equipment2`. `requests.id`, `resources.id` and most other business tables identify rows. A request can contain many equipment resources through **separate rows** in `request_items`, rather than multiple resource columns. A document can have multiple versions through `document_versions`; approval decisions and equipment movements likewise each have their own rows.

**Qualification:** `notifications.data`, `audit_events.details`, `request_events.details`, `document_versions.content_snapshot`, and `settings.value` are JSON. MySQL treats each as a single typed value, but nested JSON can contain multiple attributes and is not strictly atomized in the classical relational sense. These fields are used for flexible snapshots/metadata, not as the main FK-based source of truth. `equipment_movements.remarks` is text containing serialized metadata in the service; it is similarly less relational than dedicated columns.

## Second Normal Form (2NF)

2NF requires 1NF and no non-key attribute depending on only part of a *composite candidate key*. Most application tables use a single-column surrogate PK, so partial dependence on that PK does not arise. Examples of meaningful composite uniqueness include `request_items(request_id, resource_id)`, `document_versions(document_id, version_number)`, and `resource_code_sequences(office_id, kind)`. The quantity in `request_items` applies to the **request-resource pair**; the sequence's `last_number` applies to the **office-kind pair**. These are appropriate full-key dependencies.

**Qualification:** A surrogate `id` alone does not prove a perfect 2NF/3NF design. Review the business keys and field meanings too. In particular, event snapshots and counters intentionally repeat derived facts.

## Third Normal Form (3NF)

3NF aims to keep non-key attributes dependent on the key, not on another non-key attribute. `users.role_id` points to `roles` instead of copying the current role name everywhere; `resources.office_id` points to `offices`; `requests.department_id` points to `departments`. That lets a role, department or office be maintained centrally. `request_documents` and `document_versions` separate the document's identity from its versions. `request_items` links requests and resources instead of copying resource names into every item.

**Intentional departures / denormalization:**

- `requests.requester_name_snapshot`, `requester_role_snapshot`, and `department_snapshot` duplicate identity labels at submission time. They preserve what a reviewer saw even if the user profile or assignment changes later.
- `approval_action_documents.signer_name_snapshot`, `signer_role_snapshot`, and `document_sha256` preserve immutable signing evidence. `approval_actions.consent_snapshot` and event/audit JSON serve similar historical purposes.
- `request_items.released_quantity`, `returned_quantity`, and `lost_quantity` summarize the `equipment_movements` ledger for current checks. The service updates both in a transaction; inconsistency is a risk if someone bypasses the service.
- `resources.unavailable_quantity` is a current balance, while `resource_unavailability` records time-bounded restrictions. These are different concepts, but careless direct SQL updates could make them disagree with business calculations.
- `requests.status` is the current state; `request_events`, `request_approvals`, and `appeals` preserve historical transitions. Keeping both is deliberate for efficient current-state queries and traceability.

A defensible answer is: **the core reference and transaction design largely follows 1NF–3NF, with documented snapshot and balance fields that intentionally trade strict normalization for auditability and performance.** It is inaccurate to claim the entire database is perfectly normalized or that MySQL alone enforces every workflow invariant.
