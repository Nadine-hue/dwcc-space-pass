# Proposed local demonstration credentials

Nadine must approve this revision before activation or publication. The addresses below are synthetic demonstration identities. The default initializer keeps the approved `@spacepass.test` roster and its existing credential flow.

## Retrieve the approved code and preserve your setup

After approval and publication, run `git status --short --branch`, fetch with `git fetch origin`, and verify the exact owner-approved commit with `git show -s APPROVED_COMMIT_ID`. Preserve local changes and any local data before updating. Use a separate worktree if switching would overwrite local work. Keep the existing ignored `.env`, application key, uploads, and database records. For group installation, use the [Shared baseline setup](SHARED_BASELINE_SETUP.md); it uses each tester's own database and does not require the project owner's database or backup.

## Local email capture: Laravel log (preferred)

The shared demo uses Laravel's `log` mail transport so verification and recovery messages stay in a private local file without contacting an SMTP server. In the ignored local `.env`, set:

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8002
MAIL_MAILER=log
MAIL_LOG_CHANNEL=demo_mail_capture
MAIL_FROM_ADDRESS=no-reply@spacepass.test
```

The application verifies the active MySQL session and resolved Laravel mail transport. The `demo_mail_capture` channel must resolve to its single local file handler at `storage/logs/demo-mail.log`; stacked, forwarded, alternate, or externally named mailers are refused in the opted-in demo context. Clear cached configuration after changing `.env`, then set the opt-in in every app and queue-worker terminal before starting it:

```powershell
php artisan config:clear
$env:DWCC_INSTITUTIONAL_DEMO = '1'
```

Verification notifications are available through **Resend Verification Email**. For recovery, use **Forgot Password**. Open your own local log privately and search for the synthetic account address and message subject; copy only your own link into the same browser origin configured in `APP_URL`:

```powershell
code storage/logs/demo-mail.log
```

This log contains complete authentication links and recovery tokens. Treat it as sensitive, do not share it, and never commit or upload it. Generated `*.log` files are ignored by Git. The common demo password is entered at hidden prompts and is not stored in source or `.env`.

## Optional alternative: isolated Mailpit

Use a dedicated Mailpit process with its HTTP and SMTP listeners on loopback. Shut down an existing listener through its normal controls if it already owns either port. Preserve its inbox and data. Start the approved local Mailpit executable with a clean Mailpit environment, a newly generated label, and recipient filtering. This example uses PowerShell.

```powershell
$env:DWCC_INSTITUTIONAL_DEMO = '1'
$env:DWCC_DEMO_MAILPIT_LABEL = 'dwcc-demo-' + [guid]::NewGuid().ToString('N')
$mailpitExecutable = 'PATH_TO_MAILPIT_EXE'
$mailpitPattern = '^(.*@dwcc\.edu\.ph|.*@spacepass\.test|' + $env:DWCC_DEMO_MAILPIT_LABEL + '@check\.invalid)$'
$mailpitInherited = @(Get-ChildItem Env: | Where-Object Name -Like 'MP_*')
try {
    foreach ($setting in $mailpitInherited) {
        [Environment]::SetEnvironmentVariable($setting.Name, $null, 'Process')
    }
    Start-Process -FilePath $mailpitExecutable -WindowStyle Hidden -ArgumentList @(
        '--listen=127.0.0.1:8025',
        '--smtp=127.0.0.1:1025',
        '--disable-version-check',
        '--smtp-disable-rdns',
        ('--label=' + $env:DWCC_DEMO_MAILPIT_LABEL),
        ('--smtp-allowed-recipients="' + $mailpitPattern + '"')
    )
} finally {
    foreach ($setting in $mailpitInherited) {
        [Environment]::SetEnvironmentVariable($setting.Name, $setting.Value, 'Process')
    }
}
```

Do not enable relay, forwarding, webhooks, or SMTP authentication. To select this option, set `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`, `MAIL_SCHEME=smtp`, and a synthetic sender in the ignored `.env`. Keep the label and opt-in set in the terminal when starting Laravel. Before an apply or fresh institutional initialization, the application checks the labeled Mailpit web endpoint, rejects enabled relay there, and probes the SMTP listener's recipient restrictions without transmitting a message. Mailpit's web endpoint does not report all forwarding settings. Start Mailpit as shown with inherited Mailpit settings cleared, and keep that capture instance isolated for the lifetime of the demo. The upgrade `--dry-run` is read-only and checks the authorized database and roster without requiring either mail capture service.

Leave mail URLs and SMTP username and password unset when using Mailpit. Use the default database session and password-reset tables. Keep the web and worker processes stopped during credential maintenance.

Use the dedicated `dwcc_baseline` MySQL account with the literal schema grants in the shared baseline guide. Keep database URLs, socket overrides, and split connections unset. Verify the intended server UUID with the database administrator and set:

```powershell
$env:DWCC_SHARED_BASELINE_TARGET = 'dwcc_space_pass_fresh'
$env:DWCC_SHARED_BASELINE_SERVER_UUID = 'VERIFIED_LOCAL_SERVER_UUID'
```

Use a private configuration source or hidden prompt for the MySQL credential. If the web app normally uses the narrower runtime account, temporarily select the initializer account for maintenance and restore the runtime account configuration before serving the app.

## Procedure A — Existing seeded demonstration

Keep the existing schema and records. Run the read-only preview, then apply in the same authorized terminal.

```powershell
php artisan spacepass:baseline:upgrade-credentials --confirm-target=dwcc_space_pass_fresh --dry-run
php artisan spacepass:baseline:upgrade-credentials --confirm-target=dwcc_space_pass_fresh --apply
```

Confirm the change and enter the separately communicated demo password twice in the hidden prompts. The password requires at least eight characters, uppercase and lowercase letters, and a number. Use at most 72 bytes and no null characters.

The upgrade verifies the exact original roster and seeded account history, refuses collisions and mixed states, updates the intended users transactionally, clears their obsolete authentication state, and adds one audit event. IDs, names, roles, assignments, signatures, inventory, requests, approvals, and prior audit records are preserved. Verify the counts after applying. A repeat reports that the institutional roster is installed and preserves passwords and verification. After a failure, preserve the database and begin diagnosis with the preview.

## Procedure B — New demonstration

Follow the [shared baseline schema and grant setup](SHARED_BASELINE_SETUP.md), then run:

```powershell
php artisan spacepass:baseline:init --confirm-target=dwcc_space_pass_fresh --institutional-demo --common-password
```

Enter and confirm the demo password in the hidden prompts. Expect eight schools, ten roles, five offices, 31 accounts, two facilities, ten equipment rows, one service and 17 property codes. For a migration interruption, preserve and inspect the schema and ledger first. Append `--resume-migration` to the same command only after confirming that the pending migrations can safely run. Keep the same flags and common password when resuming after administrator provisioning. Omitting `--institutional-demo` retains the synthetic domain. Omitting `--common-password` preserves the normal administrator prompt and individually generated credentials for the remaining accounts.

Fresh institutional initialization uses baseline integrity version 3. Synthetic initialization retains version 2. Upgraded working databases retain their original baseline audit marker and receive a separate upgrade audit marker. The pristine initializer refuses an upgraded working database.

## Start the app and complete verification

```powershell
npm.cmd run build
.\start.ps1 -Port 8002
```

Use the loopback URL printed by `start.ps1` for sign-in and signed links; it sets `APP_URL` for the selected free port. Request **Resend Verification Email** for each account needed and retrieve its own message from `storage/logs/demo-mail.log` when using the preferred log transport (or the isolated Mailpit inbox when using that optional alternative). Accounts with forced password change may need to choose their own compliant password before normal access. **Forgot Password** uses the same selected local capture transport. Keep log contents, inbox contents, signed links, and passwords private.

## Institutional-format demonstration addresses

| School | Student | Adviser | Dean |
|---|---|---|---|
| Information Technology | student.it@dwcc.edu.ph | adviser.it@dwcc.edu.ph | dean.it@dwcc.edu.ph |
| Accountancy | student.acct@dwcc.edu.ph | adviser.acct@dwcc.edu.ph | dean.acct@dwcc.edu.ph |
| Business, Hospitality and Tourism Management | student.bhtm@dwcc.edu.ph | adviser.bhtm@dwcc.edu.ph | dean.bhtm@dwcc.edu.ph |
| Criminal Justice | student.cj@dwcc.edu.ph | adviser.cj@dwcc.edu.ph | dean.cj@dwcc.edu.ph |
| Education | student.edu@dwcc.edu.ph | adviser.edu@dwcc.edu.ph | dean.edu@dwcc.edu.ph |
| Engineering | student.eng@dwcc.edu.ph | adviser.eng@dwcc.edu.ph | dean.eng@dwcc.edu.ph |
| Architecture and Fine Arts | student.afa@dwcc.edu.ph | adviser.afa@dwcc.edu.ph | dean.afa@dwcc.edu.ph |
| Arts and Sciences | student.as@dwcc.edu.ph | adviser.as@dwcc.edu.ph | dean.as@dwcc.edu.ph |

| Role | Email |
|---|---|
| System Administrator | admin@dwcc.edu.ph |
| VPA | vpa@dwcc.edu.ph |
| COMLAB Personnel | personnel.comlab@dwcc.edu.ph |
| ISSO Personnel | personnel.isso@dwcc.edu.ph |
| Properties Personnel | personnel.properties@dwcc.edu.ph |
| GS Supervisor | personnel.gs@dwcc.edu.ph |
| Technical Support | personnel.lights-sounds@dwcc.edu.ph |

## Verification for reviewers

Run both existing database safety verifiers before the focused SharedBaselineSeederTest suite. Keep the testing and demonstration schemas separate. Verify the capture, signed links, and required password-change screens with authorized local accounts after activation approval.
