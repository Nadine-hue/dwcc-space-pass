# Laravel Migration Plan

Do not implement these migrations until this Phase 1 design is approved.

1. Create Laravel infrastructure tables required by the approved configuration (`migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, and `failed_jobs`) and the domain departments, roles, and offices.
2. Create users using Laravel's existing users-table convention; do not create a second users table.
3. Create personnel assignments and resources.
4. Create resource unavailability, requests, and request items.
5. Create request documents, document versions, and attachments.
6. Create signature versions, approval actions, action documents, and request approvals.
7. Create appeals, movements, incidents, and schedule blocks.
8. Create notifications, request events, audit events, settings, and idempotency keys.
9. Add reviewed indexes/check constraints and seed only approved reference catalogs.

Every migration must be additive and reversible where safe. Production data must never be reset. Foreign-key cycles between request documents and current versions should be handled by creating the tables first and adding the nullable `current_version_id` constraint afterward.

The native Laravel database notification channel is selected. The domain `notifications` table therefore uses Laravel's `id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, and timestamps, with optional request/delivery metadata. No custom duplicate notification table should be introduced.

The first implementation migration set must be tested against MySQL 8.0.30, not only SQLite. SQLite tests may be retained for fast unit tests but cannot replace MySQL constraint/concurrency verification.
