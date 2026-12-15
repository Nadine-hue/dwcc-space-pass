# Phase 4 Test Results

## Environment

- Testing database: dwcc_space_pass_testing
- MySQL server detected: 8.0.46
- Tests were run sequentially against the isolated testing database.

## Results

- Focused authentication and Phase 4 feature tests: 28 passed, 181 assertions.
- Full suite: 29 passed, 182 assertions.
- Blade view cache: passed.
- PHP syntax checks: passed for new and changed PHP files.
- Vite production build: passed. The existing optional fontaine warning remains.
- Problems scan: no errors found.
- git diff --check: passed.

## Phase 4.1 account-form correction

- Account-form regression tests: 4 passed, 47 assertions.
- Covered all ten manageable roles, role switching rules, hidden and disabled irrelevant controls in the rendered form, automatic office assignment, and backend rejection of tampered assignments.
- Blade compilation and Vite production build passed after the visibility correction.

## Latest Phase 4.1 dashboard regression

- Dashboard regression tests: 5 passed, 44 assertions.
- Covered Technical Services removal, student/department visibility, null-department Adviser protection, office-owned equipment isolation, corrected `Active Resources` and `Pending Requests` labels, borrowed units, and overdue expected-return semantics.
- The previously completed full-suite result remains separately recorded as 37 tests and 249 assertions; it was not rerun for this correction.

## Coverage

Tests cover all eleven dashboard roles, role-specific navigation, unauthorized direct module access, database-backed dashboard rendering, User Management role/department/office/status filters, pagination query persistence, and continued System Administrator exclusion.

## Limitations

No test claims completion of future request, approval, signature, inventory movement, calendar synchronization, or notification delivery workflows. Those services are not implemented in Phase 4.
