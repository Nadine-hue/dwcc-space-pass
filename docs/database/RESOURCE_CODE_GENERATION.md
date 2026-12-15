# Automatic resource codes

Facility and equipment catalog codes are assigned by the Laravel server when an authorized office manager creates a resource. Codes use `<OFFICE>-FAC-0001` or `<OFFICE>-EQP-0001`; Facility and Equipment numbering is independent for each office. The authenticated manager's active office/role assignment determines the prefix. Submitted `code` values are rejected on create and update; the code is not mass assignable. Existing codes are not changed. Official property numbers, serial numbers, and per-item identifiers are separate from this catalog code.

The migration [2026_12_02_000001_create_resource_code_sequences_table.php](../../database/migrations/2026_12_02_000001_create_resource_code_sequences_table.php) creates a non-destructive `resource_code_sequences` table. Its `office_id` references `offices.id` with restricted deletion; `(office_id, kind)` is unique; `last_number` is an unsigned bigint. At migration time, each counter is initialized to the highest surviving code with its office prefix, resource type suffix, and a four-or-more-digit number. Matching is case-insensitive to match the typical MySQL unique-code collation. Legacy/nonmatching codes remain intact. The migration does not alter any resource row.

The reference seeder inserts missing zero-valued counters when offices are first seeded into an empty database. It never resets an existing counter, and it does not generate resource records.

Creation locks the office and sequence rows in one transaction, increments the counter, assigns the code directly, then saves the resource and audit event. A failed creation rolls back both counter and resource. The existing unique constraint on `resources.code` is a final collision guard. Application resource deletion is not exposed; deactivation is used. The counter is not decremented on deletion, so codes allocated after migration are not reused even if a record is later deleted. A code deleted before migration and absent from all surviving records cannot be recovered by the initializer; owners should reconcile any known historical gaps before migration. Avoid manually modifying sequence rows, office codes, or resource codes outside the application.

The migration intentionally refuses rollback: dropping counters would lose allocated-number history and could permit reuse. To reverse deployment, coordinate a reviewed data-preserving recovery instead of running a migration reset.

## Deployment and groupmate update

1. Pull/copy the resource-code change separately from the LOI navigation change. Keep local configuration and existing data; do not reset or wipe databases.
2. Back up the local application database, then confirm the configured connection and `SELECT DATABASE()` target. Check for manually removed historical codes or unusual office prefixes before migrating.
3. Run `php artisan migrate --force` in the application environment. This creates only the sequence table and initializes it. Do not use `migrate:fresh`, `migrate:reset`, `db:wipe`, or a schema SQL file for deployment.
4. Restart any long-running PHP workers, then create one Facility and one Equipment resource per authorized office to verify the expected independent next numbers. Confirm that prior codes remain unchanged.
5. For tests, use only an isolated MySQL database named `dwcc_space_pass_testing` with `APP_ENV=testing`. The test base class and worker refuse other databases. Run `php artisan test tests/Feature/ResourceCodeGenerationTest.php tests/Feature/ResourceCodeConcurrencyTest.php` and relevant regression tests. The concurrency test writes temporary test records and advances an isolated sequence; it must not run alongside other database-mutating tests.

Request routes, linked equipment, reservations, approvals, issuance, returns, property/serial numbers, and inventory item identifiers are unchanged. Resource listings and details show the code; request/approval details and equipment accountability also show it for context.
