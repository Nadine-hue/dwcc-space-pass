# MySQL Execution Validation

## Scope

Phase 1.2 validated the proposed schema only in the isolated database `dwcc_space_pass_validation`. The application database `dwcc_space_pass` was not modified, and the `.env` database configuration was not changed. The validation database is intentionally retained for review; it must not be dropped or reset without explicit approval.

## Environment

| Item | Result |
|---|---|
| Server version | MySQL Community Server 8.0.46 (the installed server is newer than the requested 8.0.30 target) |
| Validation database | `dwcc_space_pass_validation` |
| Application database | `dwcc_space_pass` — read-only checked and not modified |
| Storage engine | InnoDB for all 25 domain tables |
| Character set/collation | `utf8mb4` / `utf8mb4_unicode_ci` |

## Import history

The first import intentionally exposed a compatibility defect. MySQL returned error `3818 (HY000)` for `CHECK (parent_request_id IS NULL OR parent_request_id <> id)` because MySQL does not permit a check constraint to refer to an auto-increment column in this schema context. The constraint was removed from the proposed SQL. Self-parent prevention remains a Laravel transaction/service validation that must reject `parent_request_id = id` before insert or update.

After that correction, the complete SQL imported successfully with exit code 0. No important foreign key or domain check was removed to conceal an import failure.

## Verified metadata

| Metadata | Count/result |
|---|---:|
| Tables | 25 |
| Foreign-key constraints | 58 |
| CHECK constraints | 16 |
| Non-primary UNIQUE constraints | 22 |
| InnoDB domain tables | 25 |

Information Schema queries and `SHOW CREATE TABLE` checks verified primary keys, unique keys, nullability, defaults, indexes, referential actions, and the corrected composite current-document-version foreign key.

## Corrections included in the final SQL

- Draft request fields that the source permits users to leave incomplete are nullable; submit-time completeness is a Laravel validation rule.
- The invalid auto-increment self-parent check was removed and replaced with application validation.
- `request_documents.current_version_id` uses `(current_version_id, id) → document_versions(id, document_id)` so the current version must belong to the same logical document.
- The reverse attachment-to-signature foreign key was not added, avoiding a circular ownership dependency. Signature attachment ownership is validated transactionally.
- `approval_action_documents.signer_user_id` records the actual signer and is constrained to an existing user. The service must additionally verify that it matches the approval actor and signature-version owner.
- Settings use non-null canonical `owner_key` and `UNIQUE(scope, owner_key, key)`; user preferences use the same unique key with a user owner key.
- Parent linked equipment requests use a unique nullable parent key, allowing at most one linked child per parent at the database layer.

## ERD rendering

No Mermaid CLI (`mmdc`) or PlantUML executable was available in the existing environment, and no diagram software was installed. The ERD files were statically reconciled against the SQL and relationship inventory. Rendering remains a follow-up verification once an approved existing renderer is available.
