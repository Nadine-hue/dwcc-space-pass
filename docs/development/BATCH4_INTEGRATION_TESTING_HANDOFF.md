# DWCC Space Pass group-testing handoff

## Checkpoint

- Reviewed functional branch: `main`
- Joana's pre-approval UI and testing branch: `ui/joana-redesign`
- Status: reviewed functional baseline prepared for group testing; not a claim that every workflow passed end-to-end regression.
- Application URL used locally: `http://127.0.0.1:8002` (choose another free port with `start.ps1 -Port <port>` when needed).

After receiving an invitation, groupmates clone the private repository and use [Shared baseline setup](SHARED_BASELINE_SETUP.md), the single Windows-first installation and database initialization procedure. Start on `main` for the reviewed functional baseline; test proposed designs on `ui/joana-redesign` after preserving local work. Each person uses a newly DBA-provisioned local schema and their own accounts; no owner database, credentials, or private backup is needed. The guide covers prerequisite checks, the dedicated initializer and runtime accounts, explicit authorization, server UUID checks, guarded initialization, and local mail capture. Do not initialize any schema containing existing work.
The repository is for the whole authorized project group, not Joana alone. Faith maintains the functional baseline and approves UI integration; Nadine coordinates functional review and verification; Joana alone independently implements UI changes; Gda and Lance install and test both branches and report defects. Do not invent GitHub usernames or share invitation links publicly. Repository owners invite each person by their verified GitHub username from the repository's **Settings → Collaborators** page. Give Joana contribution access; give testers the least-privileged access available. If a personal-account repository cannot provide read-only tester access, state that limitation and rely on protected `main`, pull-request review, and the contribution policy; do not claim technical read-only enforcement.

After publication, the owner should protect `main`, require pull requests and the configured UI-only/safe-verification/semantic-review checks, and configure trusted reviewers for the `ui-semantic-review` environment where supported. These settings and collaborator invitations are not complete until verified in GitHub.

Configure only the local ignored `.env`, retaining that worktree's valid `APP_KEY`. The setup guide's `setup.ps1 -InstallDependencies` runs locked dependency installation and builds assets. After initialization, use the CRUD-only runtime account. Set `$env:DWCC_INSTITUTIONAL_DEMO = '1'` in the same PowerShell session, then run `start.ps1 -Port 8002` (or select a free port). The launcher sets that process's `APP_URL` and per-port session/remember-me identities. Sign in separately on each port. Email verification and password recovery use the private local log-mail capture; never share its links or log.

## Demo accounts and data

The guarded baseline defines 31 synthetic development identities across eight schools, five managing offices, VPA, and System Administrator. The default addresses use `@spacepass.test`; the individual accounts receive independently generated local passwords. Use the approved local recovery flow to set passwords for assigned test accounts. The proposed institutional `@dwcc.edu.ph` roster and common-password mode in [Demo credentials](DEMO_CREDENTIALS.md) still requires owner approval; do not assume it is active or share a common password.

Seeded resources include two development facilities, ten Equipment catalog rows, a Service resource, and a workstation-set example with two individually identified sets and four components per set. The 30-desktop-set equipment record documented in the equipment continuation handoff was created manually in one local demo database and is **not** part of the shared baseline. Groupmates can create a clearly labelled test resource through Equipment Management; do not export arbitrary local database rows or operational activity as fixtures.

## Included implementation areas

- Responsive role-aware top navigation, dashboard, calendar, management views, reports, and responsive requester pages.
- Unified Facility, Equipment, and Facility with Equipment request workflows, pickers, supporting documents, draft handling, approval/revision paths, and notification routing.
- Facility and Equipment Management, bulk equipment-set generation, individual set/component management, temporary unavailability, activation, accountability, and related histories.
- School, office, user, calendar visibility, authorization, report, and export functionality.
- Guarded shared-baseline initialization, demo log-mail controls, portable startup, and regression coverage.

This summary describes included source areas, not a claim that every workflow has passed end-to-end testing.

## Recommended role-based manual testing

Use separate private browser profiles or sign out between roles. Complete verification and any required profile/signature setup using the local guides before testing actions.

1. **Student:** Dashboard, calendar visibility, New Request for all three reservation types, facility/equipment search and eligibility, document uploads, acknowledgments, draft save/reopen, submission, My Requests, notification destinations, and request detail access.
2. **Adviser and Dean:** assigned-school queues, permitted review/return/revision actions, notification links, and direct-route authorization boundaries.
3. **Managing-office personnel:** office-scoped requests and resource visibility, facility/equipment management, availability updates, exact-set accountability, and denial of another office's actions.
4. **VPA:** final-review responsibilities and permitted calendar/request views; confirm no VPAA role or workflow stage is present.
5. **System Administrator:** users, schools, offices, monitoring, reports, filters, CSV export, and print view; confirm administrative monitoring does not grant approval or inspection actions.

For equipment, generate a clearly named multi-set test inventory through the UI, verify four component records per intended desktop set, exercise individual edit/component replacement, temporary unavailability/restoration, deactivate/reactivate, and check quantity availability. Use demo requests to test exact allocation/return and accountability. Do not create manufacturer serial numbers or official property codes that were not assigned.

## Known gaps and verification status

- Database-backed regression tests remain outstanding; the prior test-only MySQL connection check was blocked, so those tests must run only after the owner-approved isolated testing database and both repository safety verifiers pass. Never point tests at the demo database.
- Authenticated full browser workflows and MySQL concurrency/double-allocation checks have not been established by the source-only/startup review. Group testing should record role, URL, request/set identifiers, steps, expected result, actual result, and sanitized screenshots/log excerpts.
- The accountability release picker has a documented filtering defect: `EquipmentAccountabilityController::show()` computes filtered choices but sends unfiltered choices to the view. The corresponding server-side rejection of every invalid choice has not been verified. Avoid reporting release-picklist correctness as passed; capture the invalid-option behavior for a focused fix.
- The 30-set test inventory exists only in a prior local database and is not seeded for groupmates. Create fresh labelled records on each authorized baseline when needed; do not import local operational rows.
- Institutional-format/common-password credentials are pending owner approval. The default baseline uses synthetic identities and per-account generated passwords.

## Reporting defects

Use the repository's **Issues → New issue → UI or functional test defect** template. Include tester, branch/commit, role, page/module, device/browser, reproduction steps, expected and actual behavior, severity, and whether the issue existed before the UI update. Attach only sanitized screenshots. Never include passwords, `.env`, credentials, signed links, mail logs, database exports, private uploaded documents, signatures, or unredacted user data. Keep this as a testing checkpoint until outstanding database-backed and manual regression scenarios have actual results.
