# Phase 6A Test Results

Focused Phase 6A tests, Phase 5 regression tests, the complete isolated suite, and real-MySQL lock verification must be run sequentially by the main agent only after confirming the fail-closed guard and `SELECT DATABASE()` result. The application database must remain read-only.

`Phase6AvailabilityTest` covers half-open facility conflicts and self-exclusion, combined equipment peaks, exclusive linked-child ownership and parent-row conflicts, expiration eligibility, and timezone interval behavior.

Results: Phase 6A focused availability plus concurrency suites passed 12 tests/123 assertions; Phase 5 resource regression passed 16 tests/125 assertions; complete isolated regression passed 67 tests/522 assertions. The isolated connection was MySQL `dwcc_space_pass_testing` with 33 tables and 10 migrations. The application post-test baseline remained 11 users, 32 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 2 resources, 0 requests, 0 request items, 1 unavailability, and 0 schedule blocks.

No application database test was permitted. A full concurrent reservation harness is deferred because Phase 6A has no reservation mutation workflow; Phase 6B must integrate real workers around the lock coordinator.

Phase 6A.2 final correction results: authorization and availability focus passed 13 tests/58 assertions; the combined Phase 6A, concurrency, and Phase 5 run passed 30 tests/289 assertions; the complete isolated suite passed 69 tests/563 assertions. PHP syntax, Blade view caching, and the Vite production build passed.

Phase 6B verification addendum: the reservation-draft and calendar focus passed 5 tests/13 assertions. The combined Phase 6A availability, concurrency, and Phase 6B run passed 19 tests/177 assertions; Phase 5 regression passed 16 tests/125 assertions; and the complete isolated suite passed 74 tests/576 assertions. The fail-closed testing guard verified the isolated MySQL connection before database tests. The application database remained at 11 users, 32 audit events, 2 personnel assignments, 8 departments, 11 roles, 5 offices, 10 migrations, 2 resources, 1 unavailability record, 0 requests, 0 request items, and 0 schedule blocks before and after testing.

The subsequent consolidated Phase 6B manual-verification correction run passed 8 Phase 6B tests/34 assertions, 22 combined Phase 6A/concurrency/Phase 6B tests/198 assertions, and 77 complete-suite tests/597 assertions. The application baseline was refreshed read-only because manual browser verification had added 2 requests, 1 schedule block, and one audit event; those records and all protected fingerprints remained unchanged after testing.
