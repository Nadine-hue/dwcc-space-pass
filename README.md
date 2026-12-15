# DWCC Space Pass

DWCC Space Pass is a Laravel application for facility and equipment requests, approvals, private documents, reservations, and resource accountability at Divine Word College of Calapan.

Authoritative integration source: <https://github.com/peytachu/dwcc-space-pass.git>

Approved destination: private `peytachu/dwcc-space-pass-ui` (publication and remote verification pending).

Primary branch: `main`

## Current project status

Batch 4 Tasks 1–4 are reported accepted. **Batch 4 Task 5 — Batch-wide Testing and Regression remains pending.** The current isolated testing environment is not ready because `.env.testing` and a verified restricted testing account are unavailable. Do not run regression tests against the application database. See [development progress](docs/DEVELOPMENT_PROGRESS.md) and [known issues](docs/defense/09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md).

## What GitHub contains

The repository contains source code, migrations, the reference-data seeder, dependency lock files, configuration templates, tests, and documentation. A clone does **not** contain another developer's MySQL records, accounts, uploaded documents, `.env`, application key, installed dependencies, or locally built assets. Each groupmate creates an independent local database and administrator.

Never commit `.env`, database exports, credentials, tokens, `storage/app/private` contents, or personal documents.

## Requirements

| Software | Project minimum | Version verified here |
|---|---|---|
| Windows | Windows 10/11, 64 bit | Windows with Laragon 6.0.0 |
| Laragon | Current 64 bit Full release with PHP 8.3+ and MySQL 8 | 6.0.0 |
| PHP | 8.3+ with Laravel/MySQL extensions | 8.5.11 |
| Composer | Composer 2 | 2.10.3 |
| Laravel | Installed from `composer.lock` | 13.44.1 |
| MySQL | MySQL 8.0+, InnoDB, `utf8mb4` | 8.0.30 |
| Node.js | `^20.19.0` or `>=22.12.0` | 26.13.1 |
| npm | Version bundled with a supported Node release | 11.20.0 |
| Git | Current Git for Windows with Git Credential Manager | 2.50.0.windows.1 |

Use `composer install` and `npm ci`; normal setup must not update the locked dependencies.

## Install Windows tools

1. Install current [Laragon Full](https://laragon.org/download/). In **Menu > PHP > Version**, select PHP 8.3 or newer; select MySQL 8 under **Menu > MySQL > Version**.
2. Install [Composer 2](https://getcomposer.org/download/) if the Laragon terminal cannot find it.
3. Install a supported [Node.js](https://nodejs.org/) release. Node 22 LTS is suitable when it meets the requirement above.
4. Install current [Git for Windows](https://git-scm.com/download/win) with Git Credential Manager.
5. Restart Laragon and all terminals, then check:

   ```powershell
   php -v
   composer -V
   node --version
   npm --version
   git --version
   where.exe git
   ```

`where.exe git` lists executables in precedence order. This project machine had Laragon Git 2.37.3 and standalone Git 2.50.0; the current standalone version should appear first. Do not copy the owner's installation paths. Correct Windows `PATH` or use Git Bash from the current installation, then reopen the terminal.

## Clone and authenticate

After publication and collaborator invitation, clone the private destination repository:

```powershell
cd C:\laragon\www
git clone https://github.com/peytachu/dwcc-space-pass-ui.git
cd dwcc-space-pass-ui
git switch main
git status
```

Git Credential Manager should open a browser or secure prompt. Check it with `git credential-manager version`. Never put a password or token in a remote URL, script, `.env`, or plaintext `credential.helper store`.

If clone, pull, or push waits indefinitely:

1. Press **Ctrl+C** once.
2. Check `git --version` and `where.exe git`; correct `PATH` and restart the terminal.
3. Check the network and GitHub status, then test access with `git ls-remote https://github.com/peytachu/dwcc-space-pass.git`.
4. Remove an obsolete GitHub entry through **Windows Credential Manager > Windows Credentials**, then retry authentication.
5. Run `git remote -v`; the URL must not contain credentials.

## Choose a local setup path

For **Batch 4 group testing**, follow [Shared baseline setup](docs/development/SHARED_BASELINE_SETUP.md) from beginning to end. It provisions the approved `dwcc_space_pass_fresh` demo schema through the guarded initializer, including the demo roster and inventory. Do not combine that procedure with the independent developer-database commands below. The [Demo setup](docs/development/DEMO_SETUP.md) page summarizes the same guarded flow.

The following database and administrator steps are for an **independent local development install**, not the shared Batch 4 test baseline.

## Create an independent local database

Start MySQL with Laragon **Start All** or **Menu > MySQL**, open a Laragon terminal, and connect as a local MySQL administrator:

```powershell
mysql -u root -p
```

Replace the password placeholders below with separate strong local passwords. Database-scoped `ALL PRIVILEGES` permits Laravel migrations without server-wide access.

```sql
CREATE DATABASE dwcc_space_pass
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dwcc_space_pass_app'@'localhost'
  IDENTIFIED BY 'REPLACE_WITH_A_STRONG_LOCAL_APP_PASSWORD';
GRANT ALL PRIVILEGES ON dwcc_space_pass.*
  TO 'dwcc_space_pass_app'@'localhost';
```

The isolated regression database and its restricted account are provisioned separately after project-owner/database-administrator approval. Do not assume the account name, create credentials, or reuse application credentials.

## Install an independent local copy

From the cloned folder:

```powershell
Copy-Item .env.example .env
composer install
npm ci
php artisan key:generate
```

Set these values in the untracked `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dwcc_space_pass
DB_USERNAME=dwcc_space_pass_app
DB_PASSWORD=REPLACE_WITH_YOUR_LOCAL_APP_PASSWORD
```

Then create the schema, seed reference catalogs, and compile assets:

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
npm.cmd run build
```

`DatabaseSeeder` calls the idempotent `ReferenceDataSeeder`. It seeds the role, school, and office catalogs. It leaves account and operational records alone.

## First System Administrator and local email

For a reproducible local demonstration, read the [demo setup guide](docs/development/DEMO_SETUP.md) and follow the [guarded shared baseline setup](docs/development/SHARED_BASELINE_SETUP.md). The shared demo uses Laravel's local `log` mailer and the private `storage/logs/demo-mail.log`; Mailpit is an optional alternative. The proposed institutional-format account and common-password revision is documented in [Demo credentials](docs/development/DEMO_CREDENTIALS.md); it requires owner approval before use. The steps below apply to a regular local installation.

For group testing of this prepared baseline, use the approved `main` baseline and follow the Windows-first shared setup guide. It uses a fresh database on each tester's own MySQL instance and the checked-in 31-account shared seed. Do not use the generic `migrate`/`db:seed` path below to provision that demo; `DatabaseSeeder` alone does not create the demo roster. The complete steps and exact guard requirements are in [Shared baseline setup](docs/development/SHARED_BASELINE_SETUP.md).

Create the first administrator interactively.

```powershell
php artisan spacepass:admin:create --local
```

The command requires a valid, unique email address and a matching password of at least eight characters. It creates an active administrator who must verify their email. Production provisioning requires an institutional email and uses the command without `--local`.

For a regular local installation, use a local SMTP capture service and keep its inbox private. For shared demos, message bodies and signed verification/reset links are written to `storage/logs/demo-mail.log`; treat that file as sensitive and never share it. Set `APP_URL` to the exact scheme, host, and port you use in the browser. To recover a local account, choose **Forgot Password**, open the reset link from the selected local capture, and set a unique password. Sign in, choose **Resend Verification Email** if needed, and open that account's signed verification link.

Previously committed credential-like values may remain in Git history. The owner should review them and coordinate rotation for any live or reused values.

## Run locally on Windows

After installing the locked dependencies, configuring the ignored `.env`, and building the frontend assets, start the app from any PowerShell working directory with the repository launcher:

```powershell
& 'C:\path\to\dwcc-space-pass\start.ps1'
```

The default URL is <http://127.0.0.1:8000>. To run alongside another local copy, choose a free port explicitly:

```powershell
& 'C:\path\to\dwcc-space-pass\start.ps1' -Port 8002
```

The launcher resolves the project root from its own location, checks PHP, Composer-installed dependencies, `.env`, compiled assets, and the selected port, then clears stale Laravel configuration and starts `artisan serve` on loopback. It refuses an occupied port without stopping or reusing its process and never changes to another port silently. During that server process it sets `APP_URL` to the selected origin and uses port-specific session and authentication guard names; browser sign-in and remember-me state are therefore separate per port. A first sign-in is needed on each port. Password reset and verification links generated during a run use that run's selected origin. Stop the server with Ctrl+C; restart on the same port to retain that port's browser session.

It does not install packages, build assets, generate an application key, run migrations, seed data, or change `.env`. If `public/build/manifest.json` is absent, run `npm ci` and `npm.cmd run build` explicitly before starting. Keep the database and local mail capture configured according to [shared baseline setup](docs/development/SHARED_BASELINE_SETUP.md), [demo setup](docs/development/DEMO_SETUP.md), and [demo credentials](docs/development/DEMO_CREDENTIALS.md). Private request files remain in Laravel-managed private storage; do not expose them with `storage:link`.

## Isolated testing database

Database-backed tests are currently blocked: `.env.testing` is absent and a verified restricted test-only account is unavailable. Do not create a database/account or run tests as part of routine setup without explicit authorization. Never reuse `.env` application credentials or point tests at `dwcc_space_pass`.

After an owner-approved restricted account is provisioned, use its credentials from the approved secure source to prepare an ignored, untracked `.env.testing`:

```dotenv
APP_ENV=testing
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dwcc_space_pass_testing
DB_USERNAME=REPLACE_WITH_OWNER_APPROVED_TEST_ONLY_ACCOUNT
DB_PASSWORD=REPLACE_WITH_SECRET_FROM_APPROVED_SECURE_SOURCE
```

`.gitignore` excludes `.env.testing`; verify the file remains untracked before running any checks.
`phpunit.xml` forces `APP_ENV=testing`, MySQL, `DB_DATABASE=dwcc_space_pass_testing`, and a blank `DB_URL`; it does not supply credentials. `tests/TestCase.php` checks the effective driver and database. Before any database-backed test, run the two read-only safety checks sequentially in a fresh PowerShell terminal. The first standalone script needs `APP_ENV=testing` in the process environment:

```powershell
$env:APP_ENV = 'testing'
php tests/Support/verify_testing_database.php
php scripts/phase6c_verify_testing_connection.php
```

Proceed only if both succeed. The second verifier also confirms that the test-only account is denied access to the application database and checks Phase 6C fixture cleanup. Do not weaken or bypass either guard.

The approved Batch 4 Task 5 regression selectors are run one command at a time, only after both verifiers pass:

```powershell
php artisan test --compact tests/Feature/Phase5ResourceManagementTest.php
php artisan test --compact tests/Feature/Phase6CSubmissionTest.php
php artisan test --compact tests/Feature/Phase6AvailabilityTest.php
php artisan test --compact tests/Feature/Batch3ReturnOnlyAccountabilityTest.php
php artisan test --compact tests/Feature/Phase8ALinkedEquipmentDecisionTest.php
php artisan test --compact tests/Feature/Phase9LifecycleTest.php
php artisan test --compact tests/Feature/Phase8EquipmentConcurrencyTest.php
php artisan test --compact tests/Feature/Phase10ReportsTest.php
```

Run the concurrency selector separately and never concurrently with another database-mutating test. Do not run destructive reset commands such as `migrate:fresh`, `db:wipe`, or manual database cleanup. The safety verifiers and database-backed regression tests were **not run during the latest Task 5 continuation** because `.env.testing` remains absent. Earlier broad and focused results are historical, predate the latest local corrections, and are not final regression evidence; see [development progress](docs/DEVELOPMENT_PROGRESS.md) and the phase reports for results kept separately.

## Collaborate safely

Before switching branches or pulling, inspect the working tree:

```powershell
git status
git diff
git diff --cached
git switch main
git pull --ff-only origin main
composer install
npm ci
php artisan migrate
npm run build
```

Do not switch or pull over unexplained changes. Commit intentional work on its feature branch first or ask a teammate. Review new migrations, verify the local database name, and back up important local records before `php artisan migrate`. Never use `migrate:fresh` for routine updates.

Create and publish a feature branch:

```powershell
git switch main
git pull --ff-only origin main
git switch -c feature/short-description
git status
# edit and test
git diff
git add path/to/first-file path/to/second-file
git diff --cached
git commit -m "Describe the focused change"
git push -u origin feature/short-description
```

Avoid `git add .`, `git add -A`, and broad wildcards. Ensure credentials, `.env`, logs, uploads, exports, generated files, and unrelated work are absent from `git diff --cached`. Open a pull request into `main`, describe verification, and request review.

For conflicts, preserve intentional work, update `main` with `git pull --ff-only origin main`, return to the feature branch, and run `git merge main`. Understand both versions, remove conflict markers, test, stage resolved paths individually, and review the staged diff. If unclear and the merge is uncommitted, run `git merge --abort` and ask the author. Do not reset, force-push, or discard another person's work.

## Composer setup script recommendation

The current `composer setup` script is **not recommended for onboarding**. It may migrate before the target database is verified, uses `npm install --ignore-scripts` instead of `npm ci`, and omits reference seeding and administrator creation. Use the explicit steps above.

A future separately approved change should add a fail-closed database preflight, use `npm ci`, seed explicitly, and keep interactive administrator creation deliberate. This task does not change `composer.json`.

## Documentation and status

- `docs/implementation/MIGRATION_VERIFICATION.md` records schema verification.
- `docs/implementation/ACCOUNT_MANAGEMENT_GUIDE.md` covers account workflows.
- `docs/development/BATCH4_INTEGRATION_TESTING_HANDOFF.md` is the role-based integration group-testing handoff.
- `reference/developer-handoff/` contains approved requirements and decisions.
- `AGENTS.md` contains mandatory repository and database safety instructions.

The documented commands, paths, environment names, dependency constraints, migrations, seeders, and administrator command were checked against this repository. A separate fresh-clone installation was not executed in this documentation task and must not be treated as passed.
## Dedicated UI/UX development

This private-repository baseline preserves the complete functional integration source, including reviewed uncommitted Batch 4 reports work. Publication is approved and pending GitHub remote access. The integration repository remains authoritative for functionality. Joana's design work belongs only on `ui/joana-redesign`; preserve routes, server behavior, permissions, validation, payloads, data, and every existing feature. Read [UI-only development guidelines](docs/development/UI_ONLY_DEVELOPMENT_GUIDELINES.md) and the root [AGENTS.md](AGENTS.md) before editing.

After publication and collaborator invitation, clone the private repository and switch to the UI branch:

```powershell
git clone https://github.com/peytachu/dwcc-space-pass-ui.git
Set-Location dwcc-space-pass-ui
git switch ui/joana-redesign
git status --short --branch
```

Install the locked application dependencies and build assets using the versions in the requirements table above:

```powershell
composer install
npm ci
npm.cmd run build
```

For local application use, follow the existing [shared baseline setup](docs/development/SHARED_BASELINE_SETUP.md) and [demo setup](docs/development/DEMO_SETUP.md). Each developer must use their own authorized local MySQL instance, database, `.env`, and application key. Repository cloning does not copy live records, uploaded files, credentials, or another developer's database. Do not connect to Faith's or Nadine's local database. Do not initialize an existing database; use the official guarded setup only for a new local target that you are authorized to initialize. Never run destructive database commands as part of UI work.

Run `./start.ps1 -Port 8002` from PowerShell after completing the authorized local setup. To review a UI change, inspect the entire diff and run:

```powershell
git status --short --branch
git diff --check
node --check resources/js/app.js
php artisan view:cache
php artisan view:clear
npm.cmd run build
php artisan route:list
```

Run the database-independent unit tests relevant to the affected UI. Database-backed tests require the existing isolated database safety guards and must never use a developer's application database. For Blade or JavaScript changes, document role, form, route, and interaction checks plus desktop/tablet/mobile screenshots in the pull request. Commit only to `ui/joana-redesign` and submit a pull request to `main`; do not integrate by replacing the authoritative application.
