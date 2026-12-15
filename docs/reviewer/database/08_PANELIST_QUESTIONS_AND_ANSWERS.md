# Database Panelist Questions and Beginner-Friendly Answers

These answers describe the implemented local schema and code, not an idealized design. Practice explaining the *why* and show a read-only query when helpful. Do not display real passwords, tokens, document contents or personal details.

### 1. What database is in use?

The inspected local application uses MySQL 8.0.46, database `dwcc_space_pass`, through Laravel's `mysql` connection.

### 2. How many tables are actually present?

38: 30 application tables and eight Laravel infrastructure tables. The older 25-table proposal is not current.

### 3. What is a primary key?

A column or column set that uniquely identifies a row. `requests.id` is the primary key of `requests`.

### 4. Why use foreign keys?

They reject references to nonexistent parent rows. `requests.requester_id` must refer to a valid `users.id`.

### 5. What is a unique constraint?

It rejects duplicate values or combinations. `resources.code` and `requests.public_reference` are unique.

### 6. What is the difference between a primary key and a unique key?

Both enforce uniqueness, but the primary key is the main row identity and cannot be NULL. A table has one primary-key constraint and may have several unique constraints.

### 7. Who owns a request?

`requests.requester_id` identifies the submitting user. A reviewer's approval does not change ownership.

### 8. How are roles assigned?

`users.role_id` references `roles.id`; department and managing office use `department_id` and `office_id`.

### 9. Why is `personnel_assignments` separate from `users`?

It records active departmental Adviser/Dean designations and assignment history; the user's role alone does not prove that department assignment.

### 10. What is a managing office?

An `offices` row owns resources through `resources.office_id` and has a manager role. Office-scoped authorization is checked in application code.

### 11. How are linked equipment requests represented?

A child Equipment row in `requests` points to the Facility parent through `parent_request_id`; its equipment lives in `request_items`.

### 12. Can one facility request have multiple linked child rows?

The current unique constraint on `requests.parent_request_id` limits each parent to at most one linked child; that child can have multiple items.

### 13. Does the database support a Service request type?

No. The live `requests_type_chk` constraint allows only Facility and Equipment.

### 14. Are individual physical items or serial numbers stored in a table?

No dedicated per-unit inventory table exists. `request_items` and movements track quantities; system resource codes identify catalog resources, not individual assets.

### 15. What is 1NF here?

Separate `request_items` rows represent equipment rather than repeated equipment columns. JSON snapshot fields are a qualified exception to strict classical atomicity.

### 16. What is 2NF here?

For business keys such as `(office_id, kind)` in `resource_code_sequences`, `last_number` belongs to the full pair, not only office or only kind.

### 17. What is 3NF here?

Roles, departments and offices are reference tables, so current names are not copied into every user/resource as authoritative live values.

### 18. Why are requester names and roles copied into `requests` snapshots?

They preserve historical context at submission time, even if a user's profile or assignment later changes.

### 19. Why have both `requests.status` and `request_events`?

Status answers 'what is true now'; events explain how the request reached that state. This deliberate redundancy supports tracking.

### 20. How are approval rounds preserved?

`workflow_round` and `revision_number` appear on requests and approval evidence; old `request_approvals` and actions remain after resubmission.

### 21. What proves a reviewer signed or consented?

`approval_actions` records reauthentication/consent and `approval_action_documents` pins document and signature versions plus hashes. Database evidence does not by itself establish legal validity.

### 22. How is an LOI stored?

`request_documents` identifies the logical document, `document_versions` records versions, and `attachments` points to private stored files and hashes.

### 23. Are uploaded file bytes stored in MySQL?

No; the database stores metadata and paths/hashes. The files live in private application storage.

### 24. How does a facility conflict check work?

`AvailabilityService` checks overlapping blocking requests, resource unavailability and active schedule blocks; a transaction rechecks while locking relevant resources.

### 25. Can a CHECK constraint alone prevent overlapping reservations?

No. Cross-row interval overlaps require application queries and transaction locking; the CHECK only validates a row's own interval.

### 26. What prevents two users from getting the same resource code?

The service locks the office and its office-kind sequence row in a transaction, increments it, then inserts a resource guarded by `resources.code` UNIQUE.

### 27. Why not generate codes with COUNT or MAX+1?

Concurrent transactions can read the same count/max, and deletion can reuse numbers. A stored locked counter is safer.

### 28. What happens to a code when a resource is deactivated?

The resource row and code remain; the sequence is not decremented. Normal application operations do not reuse the code.

### 29. What is a database transaction?

A group of changes committed together or rolled back together. Request submission and equipment movement update several related tables atomically.

### 30. What is row locking?

`lockForUpdate()` asks InnoDB to serialize writes to the selected rows until transaction end. The services use it for requests, resources and balances.

### 31. How are duplicate form submissions prevented?

Idempotency keys, unique indexes and service checks avoid recording the same action twice; examples include `idempotency_keys` and movement `idempotency_key`.

### 32. How is equipment borrowing recorded?

`request_items` states requested quantity; a release adds an `equipment_movements` ledger row and increases `released_quantity`.

### 33. How do partial returns work?

Each partial return adds a movement and increases `returned_quantity`; outstanding equals released minus returned minus lost.

### 34. How is damage recorded?

The return movement has Damaged condition, `equipment_incidents` records the incident, and unavailable resource quantity rises.

### 35. How is loss recorded?

A loss movement and incident are written, `request_items.lost_quantity` rises, and unavailable stock rises.

### 36. What ensures quantity consistency?

MySQL CHECKs enforce bounds such as returned plus lost not exceeding released; services recheck inventory and update ledger/balances within transactions.

### 37. Who can appeal?

The owning Student or Adviser may appeal a currently rejected parent request with rejection evidence, subject to authorization.

### 38. What happens when an appeal is authorized?

The same request moves to Returned for Revision; it is not automatically approved. Revisions and subsequent submission recheck requirements.

### 39. How are notifications stored?

`notifications` has recipient identity, request/cycle links, message JSON and `read_at`. Lifecycle notices use deterministic IDs to prevent duplicates.

### 40. Can MySQL enforce every notification recipient?

No. Polymorphic `notifiable_type`/`notifiable_id` is not a physical FK; application authorization and scoping are required.

### 41. What is an audit trail?

`audit_events` stores actor/action/subject/outcome snapshots; `request_events` stores request-specific lifecycle events.

### 42. Is the audit subject always a foreign key?

No. `audit_events.auditable_type` and `auditable_id` are a polymorphic logical reference, not an SQL FK.

### 43. Are rows soft-deleted?

The live tables do not generally have `deleted_at`. Accounts/resources/blocks use `active` flags, and history tables retain evidence; do not call this Laravel SoftDeletes.

### 44. What does `ON DELETE RESTRICT` mean?

A referenced parent cannot be deleted while child rows point to it. The live FKs report RESTRICT and no cascading deletes.

### 45. What are indexes for?

They help locate rows and enforce PK/UNIQUE keys. Examples include request status/schedule and requester/status indexes.

### 46. Can indexes make every query fast?

No. Query shape, selectivity, joins and data size matter. Use `EXPLAIN` for performance review; indexes also add write cost.

### 47. How is SQL injection avoided?

Laravel Eloquent/query-builder parameter binding keeps user values separate from SQL syntax. Raw SQL, if used, still needs careful binding.

### 48. How are passwords stored?

`User` uses Laravel's `hashed` cast; password hashes, not plaintext passwords, are stored in `users.password`.

### 49. What does email verification change?

Laravel records verification time in `users.email_verified_at`; actual mail delivery depends on the configured mail service.

### 50. What is a Laravel migration?

Version-controlled schema change. The `migrations` table records which migration ran and its batch; all 12 inspected migrations are applied locally.

### 51. Why should we not run the schema snapshot SQL on a populated database?

It is a study reference generated from `SHOW CREATE TABLE`, not a safe upgrade script. Use reviewed migrations and backups for changes.

### 52. What are the main database limitations to admit?

No physical per-unit serial inventory, polymorphic links without FKs, intentional JSON/snapshot redundancy, app-level conflict/authorization rules, and mail/legal-signature claims that schema inspection cannot prove.

See [the live dictionary](./02_COMPLETE_DATA_DICTIONARY.md), [workflows](./05_DATABASE_WORKFLOWS.md) and [SQL demonstrations](./10_SQL_DEMONSTRATION_GUIDE.md) for evidence.
