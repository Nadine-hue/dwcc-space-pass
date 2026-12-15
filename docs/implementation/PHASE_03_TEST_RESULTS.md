# Phase 3 Test Results

## Commands

- `php artisan view:cache --no-ansi` — passed.
- `php artisan test --no-ansi` — passed: 6 tests, 24 assertions, isolated MySQL database `dwcc_space_pass_testing`.
- `npm.cmd run build` — passed; only the existing optional `fontaine` warning was reported.
- `php artisan route:list --no-ansi` — passed; auth, verification, password, dashboard, profile, and admin routes are present.

## Covered tests

Guest redirect; protected dashboard access; institutional registration rejection; Student role assignment; inactive login rejection; session-backed login and logout; profile name update; attempted role escalation ignored; valid and expired verification links; verification notification dispatch; password reset; local administrator provisioning; production local-mode rejection; existing administrator email change; administrator audit; all non-administrator role boundaries; Adviser uniqueness; last-administrator protection; unverified access restriction. Migrations and reference seeding execute in the separate testing database through `RefreshDatabase`.

Phase 3.1 clarification tests additionally verify administrator exclusion from listing/search totals, visible authorized users, absent System Administrator role options, direct endpoint rejection, ordinary role-escalation rejection, empty-state rendering, active sidebar navigation, and continued administrator access to My Profile and User Management. The account-management correction additionally verifies validation redirects and unchanged records for duplicate Adviser/Dean creation, reassignment, and reactivation, with passwords excluded from repopulation. Final targeted-correction suite result: 25 tests and 130 assertions passed; final full-suite result: 26 tests and 131 assertions passed against dwcc_space_pass_testing.

The final targeted tests also cover User Management index error rendering, active-department requirements for admin-created Students, active-office requirements, office-to-role matching, and rejection of inactive department or office reassignments.

## Not yet claimed

No test claims real email delivery, legal signature validity, approval routing, concurrent production workflows, or later domain modules. Browser smoke confirmed the login page renders at desktop size; responsive and complete role-specific screens remain later verification work.
