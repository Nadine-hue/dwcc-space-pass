# Phase 5 Test Results

Executed by the main agent only, sequentially, after isolation verification.

| Check | Result |
|---|---|
| Focused Phase 5.1 regression | Passed — 16 tests, 124 assertions |
| Complete automated suite | Passed — 55 tests, 398 assertions |
| PHP syntax checks | Passed for all new PHP files |
| Blade compilation | Passed — `php artisan view:cache` |
| Vite production build | Passed — `npm.cmd run build` |
| Git diff check | Passed — `git diff --check` |
| Testing database | `dwcc_space_pass_testing` confirmed by `SELECT DATABASE()` |
| Testing account isolation | Application, validation, and recovery database access denied |

The application baseline before and after testing was unchanged: `dwcc_space_pass` confirmed by `SELECT DATABASE()`, 11 users, 30 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 0 requests, 0 request items, and 1 resource-unavailability row. Schema verification remained 25 domain tables, 57 foreign keys, 16 CHECK constraints, and 22 domain unique constraints. No migrations or seeders were run against the application database.

The added regression coverage verifies obligation-aware proposed unavailability, edit replacement without double-counting, expired-period exclusion from the current recorded balance, linked parent/child conflict rejection, dedicated Facility/Equipment filter context, and separate equipment inventory breakdown labels.
