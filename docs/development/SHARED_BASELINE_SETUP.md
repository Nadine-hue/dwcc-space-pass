# Shared group demo setup

This guide is the single setup procedure for groupmates testing the reviewed `main` baseline from `https://github.com/peytachu/dwcc-space-pass-ui`. Each groupmate provisions and uses a separate local MySQL demo database. **You do not need the project owner's database, credentials, or private backup. Do not import another developer's database or operational records.** Joana's proposed UI changes are on `ui/joana-redesign`; reviewers may check out that branch for pre-approval UI testing after inspecting their local worktree.

The existing initializer is intentionally restricted to one schema name, `dwcc_space_pass_fresh`, on a local MySQL server. Use a separate local MySQL instance if that name already holds unrelated data. Do not change the guard to point it elsewhere.

## 1. Get the reviewed functional baseline

You need an invitation to the new private GitHub repository. In a new Windows PowerShell terminal:

```powershell
git clone --branch main https://github.com/peytachu/dwcc-space-pass-ui.git dwcc-space-pass-ui
Set-Location dwcc-space-pass-ui
git status --short --branch
```

Keep an existing worktree and its uncommitted work intact. If you already cloned the new repository, preserve local changes before updating and use the `main` branch for the reviewed functional baseline. Do not switch over unexplained changes.

For a clean existing checkout already on `main`, update it with:

```powershell
git status --short --branch
git fetch origin
git pull --ff-only origin main
```

Only pull when the worktree is clean and the current branch is `main`. Keep the ignored `.env`, its `APP_KEY`, and the existing local database. If local changes exist or the branch differs, stop and preserve them before updating.
To test Joana's proposed UI version, first inspect `git status --short --branch`, preserve local work, then fetch and switch only from a clean worktree:

```powershell
git fetch origin
git switch ui/joana-redesign
git pull --ff-only origin ui/joana-redesign
```

The two branches initially share the same baseline. `main` remains the reviewed baseline; the UI branch is a pre-approval testing branch and its changes require maintainer review before integration.

## 2. Install local tools and prepare the checkout

Use Windows 10/11 with Laragon or an equivalent local MySQL installation. Required versions:

- PHP 8.3+ with PDO MySQL
- Composer 2
- Node.js 20.19+ or 22.12+ and npm
- MySQL 8.0.16+ with InnoDB

From the project root, install locked dependencies and build assets:

```powershell
.\setup.ps1 -InstallDependencies
```

The script uses `composer install` and `npm ci`, builds the frontend, creates `.env` from `.env.example` only if it is absent, and generates `APP_KEY` only if blank. It never overwrites an existing `.env` or runs any database command during this preparation step.

If it created `.env`, continue only after a local MySQL administrator has provisioned your own authorized schema and accounts below. Keep `.env` ignored and private. Preserve its `APP_KEY` when updating this checkout.

## 3. Have your local MySQL administrator provision the new target

This step must run in a trusted local DBA session for **your own** MySQL server. The app initializer does not create schemas or MySQL accounts. It requires all of the following:

- MySQL host `127.0.0.1` and your local instance's port.
- A new, empty schema named exactly `dwcc_space_pass_fresh`.
- MySQL 8.0.16 or later, InnoDB, and no triggers or views in the target.
- A dedicated `dwcc_baseline@localhost` account with exactly the privileges below on this schema and no active roles or other grants.
- The server UUID from this same local MySQL instance.

Connect using your own administrator account; enter its password only at the hidden client prompt:

```powershell
mysql --no-defaults --protocol=TCP --host=127.0.0.1 --port=3306 --user=YOUR_LOCAL_DBA_ACCOUNT --password
```

First inspect the instance. Use its actual port instead of `3306` if different:

```sql
SELECT VERSION() AS mysql_version, @@server_uuid AS server_uuid,
       @@port AS server_port, @@GLOBAL.partial_revokes AS partial_revokes;
```

Stop unless the version is at least `8.0.16`. If this is a new local target, create it and the dedicated initializer account. `IDENTIFIED BY RANDOM PASSWORD` returns a generated password; save it in your own private password manager, never in a command, chat, source file, or shared document.

```sql
CREATE DATABASE dwcc_space_pass_fresh
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dwcc_baseline'@'localhost' IDENTIFIED BY RANDOM PASSWORD;
```

Grant only the schema-scoped privileges required for forward migrations and guarded initialization. Choose the statement that matches the `partial_revokes` value you just read.

When `partial_revokes` is `0`, escape underscores so MySQL treats them literally:

```sql
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES, TRIGGER
ON `dwcc\_space\_pass\_fresh`.* TO 'dwcc_baseline'@'localhost';
```

When `partial_revokes` is `1`, use the literal schema name:

```sql
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES, TRIGGER
ON `dwcc_space_pass_fresh`.* TO 'dwcc_baseline'@'localhost';
```

Do not grant global privileges, roles, or access to another database. Verify from a separate client session using `dwcc_baseline` and the same TCP host and port Laravel will use:

```powershell
mysql --no-defaults --protocol=TCP --host=127.0.0.1 --port=3306 --user=dwcc_baseline --password --database=dwcc_space_pass_fresh
```

```sql
SELECT DATABASE(), VERSION(), @@server_uuid, @@port,
       CURRENT_USER(), CURRENT_ROLE(), @@GLOBAL.partial_revokes;
SHOW GRANTS;
```

Confirm `dwcc_space_pass_fresh`, the UUID and port from your DBA session, MySQL 8.0.16+, `dwcc_baseline@localhost`, no active roles, and only `USAGE` plus the literal schema grant. The initializer compares these exact values and grants.

Create a separate least-privilege web runtime account for the application. Generate and privately store its password in the same authorized DBA session:

```sql
CREATE USER 'dwcc_runtime'@'localhost' IDENTIFIED BY RANDOM PASSWORD;
```

Grant it only data access to the literal target schema, using the same `partial_revokes` escaping rule above:

```sql
GRANT SELECT, INSERT, UPDATE, DELETE
ON `dwcc\_space\_pass\_fresh`.* TO 'dwcc_runtime'@'localhost';
```

When `partial_revokes` is `1`, use ``ON `dwcc_space_pass_fresh`.*`` instead. Verify this account's grants too. Keep both local passwords private; no groupmate needs an owner's database account or backup.

## 4. Configure your ignored local `.env`

Edit only your local `.env`. Keep the generated key and set the initializer connection and local log mail capture:

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8002
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dwcc_space_pass_fresh
DB_USERNAME=dwcc_baseline
DB_PASSWORD=YOUR_PRIVATE_LOCAL_BASELINE_PASSWORD
MAIL_MAILER=log
MAIL_LOG_CHANNEL=demo_mail_capture
MAIL_FROM_ADDRESS=no-reply@spacepass.test
```

Use your local MySQL port. Replace the password value directly in the ignored file; do not pass it on a command line. Leave `DB_URL`, `DB_SOCKET`, `MYSQL_ATTR_SSL_CA`, and `MAIL_URL` unset. Do not set split `read`, `write`, or direct database connections. Use a loopback `APP_URL` with the port you plan to serve. `DemoMailSafety` accepts loopback HTTP ports selected by `start.ps1`.

## 5. Initialize a new baseline

Run this only for the new, empty schema that you and your local owner/DBA authorized. The setup script prompts for the server UUID, clears cached Laravel config, and runs the existing read-only `spacepass:baseline --check` first. It then requires a second exact confirmation before calling the guarded initializer:

```powershell
.\setup.ps1 -Initialize
```

The existing initializer applies the checked-in forward migrations and creates the catalogs, **31 demo accounts**, assignments, facilities, Service and Equipment inventory, including workstation sets and components. It asks for a local administrator password using hidden prompts. The default roster uses synthetic `@spacepass.test` emails and independently generated passwords for the other accounts. No groupmate must create seeded accounts or equipment by hand.

The script sets `DWCC_SHARED_BASELINE_TARGET`, `DWCC_SHARED_BASELINE_SERVER_UUID`, and the required local demo-mail opt-in only in its process, then restores their prior values. It does not create MySQL accounts, alter `.env`, reset a database, run `migrate:fresh`, or use common-password/institutional-email options.

After successful initialization, replace `DB_USERNAME` and `DB_PASSWORD` in `.env` with the separately provisioned `dwcc_runtime` CRUD-only account. Do not run the web application with the migration-capable `dwcc_baseline` account.

For an existing installation, keep its authorized `dwcc_runtime` configuration and run `setup.ps1` without `-Initialize`; the script checks local prerequisites without requiring initializer credentials or connecting to the database. Skip the new-database procedure entirely. Never initialize or reseed an already active installation.

## 6. Start the application and access seeded accounts

Build assets if they are not present, then set the local mail-safety opt-in in the same PowerShell terminal used to run the server:

```powershell
npm.cmd run build
$env:DWCC_INSTITUTIONAL_DEMO = '1'
.\start.ps1 -Port 8002
```

Choose any free port in range; `start.ps1` refuses a port already in use and sets the matching loopback `APP_URL`. Open the URL it prints. The app writes verification and password recovery messages to your private `storage/logs/demo-mail.log`. Keep that log and its signed links private.

The seeded System Administrator uses `admin@spacepass.test` and the password chosen during initialization. Other accounts use independently generated local passwords; use **Forgot Password** and your own log capture to set the assigned accounts' passwords, then complete email verification. The account roster is in [Demo credentials](./DEMO_CREDENTIALS.md). The proposed institutional `@dwcc.edu.ph` roster and common-password mode remains subject to owner approval; do not enable or distribute it without that approval.

For roles, features, and test scenarios, see [Batch 4 integration testing handoff](./BATCH4_INTEGRATION_TESTING_HANDOFF.md). The 30-set test record described there was local-only; create a labelled test record through Equipment Management when needed. Do not import it or any owner's demo records.

## Existing installations and recovery

- **Already have an initialized, active demo database?** Do not run `setup.ps1 -Initialize` again and do not reset/reseed it. Preserve its records. Use the approved update instructions for that checkout and continue with its existing account setup.
- **The target schema already exists with unrelated, partial, or operational data?** Stop. The initializer accepts only an exact compatible baseline state. Never delete records or apply `--resume-migration` by guesswork. Ask your local DBA to provide a separate authorized MySQL instance/target matching the guard.
- **Read-only preflight reports connection or grant mismatch?** Verify host/port, `CURRENT_USER()`, `CURRENT_ROLE()`, database name, server UUID, and literal `SHOW GRANTS` output. Do not broaden privileges to make the check pass.
- **Migration is incomplete or setup stops after a schema error?** Preserve the schema and migration ledger. Do not rerun automatically or use `--resume-migration` until the owner has reviewed the exact migration state and confirmed a safe forward continuation.
- **Verification/recovery email is missing?** Check the local mail log privately. Correct the loopback `APP_URL` and mailer settings, then request a new message through the account UI.

`DatabaseSeeder` alone seeds reference catalogs; it does not create the shared 31-account demo. For Batch 4 use only the guarded `spacepass:baseline:init` command via `setup.ps1`. Never use `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, database drops, truncation, or manual cleanup.
