# Phase 1.1 Database Review and Corrections

## Corrections made

1. Corrected the exact count to **25 business tables and 58 physical foreign keys**.
2. Added `UNIQUE(parent_request_id)` so one parent can have at most one linked child. MySQL permits multiple NULLs, which is correct for unlinked requests.
3. Added a database check for parent-linked Equipment type. MySQL 8.0.46 rejected a CHECK referring to the AUTO_INCREMENT `id` (`ERROR 3818`), so self-parent prevention is enforced by Laravel transaction/service validation together with circular-chain, nested-child, parent type, requester/department/schedule consistency, and direct child approval rules.
4. Replaced the single approval-cycle interpretation of `lock_version` with `optimistic_version`, `revision_number`, and `workflow_round`.
5. Added released-not-greater-than-requested inventory validation.
6. Replaced nullable-user settings uniqueness with required `owner_key`; `system` is used for global settings and a canonical user key for preferences.
7. Selected Laravel's native database notification channel and aligned the table with the framework's polymorphic `notifiable_type/notifiable_id` structure.
8. Documented intentional historical snapshots and consistency checks for ledger/resource/request references.
9. Added complete attribute-level dictionary, physical ERD attributes, module ERDs, and a SQL foreign-key inventory.
10. Made submission fields nullable for incomplete Draft persistence while retaining application-level completeness validation at submit.
11. Added a composite current-version/document FK, removed the reverse attachment-to-signature FK, and added `signer_user_id` to signed-document evidence.

## Approval retention and invalidation

Approval rows and signed-document bindings are append-only. A new material revision increments `revision_number`; a new approval cycle increments `workflow_round`. Old evidence is retained and may be marked superseded only after the unresolved institutional invalidation policy is approved. No historical approval or signature is deleted or silently reused.

## Resource model decision

The shared `resources` table remains preferable to subtype tables because the source uses common ownership, active state, name, scheduling, and authorization concepts. Laravel services enforce kind-specific rules: only facilities accept facility references/capacity, only equipment participates in physical stock, and services are schedulable but not physical inventory.

## Business versus framework tables

The design has 25 business-domain tables. Laravel support tables—migrations, password reset tokens, sessions, cache/cache locks, jobs, job batches, and failed jobs—are infrastructure and are created only when required by the approved configuration. They are not duplicate business entities.
