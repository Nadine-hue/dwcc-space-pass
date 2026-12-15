# Batch 4 demo setup

Use the [Shared baseline setup](SHARED_BASELINE_SETUP.md) for the complete groupmate installation procedure from the private `peytachu/dwcc-space-pass-ui` repository's reviewed `main` branch. It uses each groupmate's own local MySQL instance and guarded `dwcc_space_pass_fresh` database. It does not depend on the project owner's database, credentials, or private backup. For testing Joana's proposed UI changes, use `ui/joana-redesign` after preserving local work and confirming the checkout is clean.

Do not combine this flow with the README's independent developer database commands. Do not run `php artisan db:seed` to create the full demo: `DatabaseSeeder` installs reference catalogs only. The guarded initializer creates the complete 31-account roster, role assignments, and sample facilities/equipment/service data.

## Accounts and email

The default roster uses synthetic `@spacepass.test` addresses. The administrator chooses a local password during initialization. Other seeded accounts have independently generated passwords; each assigned tester uses the local **Forgot Password** flow and private `storage/logs/demo-mail.log` to set a password, then completes email verification. No shared default password is provided.

The proposed institutional `@dwcc.edu.ph` roster and common-password mode in [Demo credentials](DEMO_CREDENTIALS.md) remain subject to owner approval. Do not activate them or share a common password without that approval.

For local mail safety, set `DWCC_INSTITUTIONAL_DEMO=1` in the same process that starts the app and use `start.ps1` with a loopback origin. The mail guard accepts the port selected by the launcher; verification and recovery links must be opened using that same origin. Keep the mail log, inbox, and links private.

## Sample data and manual test scenarios

The shared seed includes eight schools, ten active roles, five offices, 31 accounts, two facilities, ten Equipment catalog rows, a Service resource, and a workstation inventory example with two sets and four components each. No seeded account or equipment record needs to be manually created by groupmates.

Use the [integration testing handoff](BATCH4_INTEGRATION_TESTING_HANDOFF.md) for role-based scenarios and known limitations. The 30-set desktop equipment record in the continuation handoff was created in one private local database only; it is intentionally not exported. Create a clearly labelled group-local test resource through Equipment Management when testing bulk generation.

Never reset an active demo. Do not run destructive migration commands, export local operational data, or place credentials, private documents, mail logs, or database backups in Git.
