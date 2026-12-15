# Migration Verification

## Commands and results

| Command | Result |
|---|---|
| `php artisan migrate --force --no-ansi` | PASS |
| `php artisan migrate:status --no-ansi` | PASS at the original verification checkpoint; all 9 migrations present then ran |
| `php artisan db:seed --force --no-ansi` | PASS |
| Repeat `php artisan db:seed --force --no-ansi` | PASS; no duplicates |
| Metadata query through Laravel/MySQL | PASS |

## Database metadata

| Measure | Result |
|---|---:|
| Total application tables | 33 |
| Domain tables | 25 |
| Laravel infrastructure tables | 8 |
| Foreign keys | 58 |
| Domain CHECK constraints | 16 |
| Domain non-primary unique constraints | 22 |
| Total non-primary unique constraints including `failed_jobs.uuid` | 23 |
| Storage engine/collation | InnoDB / `utf8mb4_unicode_ci` |

The migration implementation uses Schema Builder where supported and narrow MySQL `ALTER TABLE ... ADD CONSTRAINT ... CHECK` statements because this Laravel installation does not expose `Blueprint::check()`. No migration runs against `dwcc_space_pass_validation`.

## Current migration inventory

The repository now contains **10 migration files**. The tenth migration, `2026_11_29_000008_remove_service_request_support.php`, was added after the original nine-migration verification above. The historical PASS result is preserved rather than relabeled as a test of the later migration.

For a fresh clone, configure the local MySQL application database first, then run `php artisan migrate` and `php artisan db:seed`. The default `DatabaseSeeder` calls `ReferenceDataSeeder`. Do not run migrations or tests against another developer's application database.

## Recovery notes

Two additive migration attempts exposed MySQL identifier-length limits. The index and unique names were shortened, and recovery branches complete interrupted additive runs without dropping tables or data. The final migration status is fully successful.
