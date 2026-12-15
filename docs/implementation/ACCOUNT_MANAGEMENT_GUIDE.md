# Account Management Guide

## Reviewer signature image

Students and authorized reviewers may manage only their own private, versioned signature image from the header account menu → **Electronic Signature** (`/account/signature`). Upload/replacement requires the current password and explicit consent; prior versions remain attached to their original approval evidence. System Administrators do not have this enrollment action. Student enrollment does not grant reviewer authority. Institutional legal acceptance and retention requirements remain unresolved. See the [electronic signature and request form guide](./ELECTRONIC_SIGNATURE_USER_GUIDE.md) for the exact steps. Uploading an image does not approve a request.

## First administrator

On a fresh clone, migrations and reference-data seeding do not create an administrator. After `php artisan migrate` and `php artisan db:seed`, create the first one interactively:

```powershell
php artisan spacepass:admin:create --local
```

Use `--local` only for local development when an accessible non-institutional mailbox is necessary. Production refuses it. Without `--local`, the command requires an `@dwcc.edu.ph` address. It refuses duplicate administrators, requires a valid unique email and matching password of at least eight characters, creates an active but unverified account, and dispatches normal email verification. It does not write credentials to source or logs and does not bypass verification.

If an administrator already exists, preserve it. To change its email locally, run `php artisan spacepass:admin:email --local`, enter the current administrator password, and enter the new personal email. This resets verification and invalidates existing sessions; it does not change the password. Before deployment, run the command without `--local` and use the official `@dwcc.edu.ph` address.

## Local verification procedure

1. Confirm `.env` uses `APP_ENV=local`, `MAIL_MAILER=log`, a suitable `MAIL_FROM_ADDRESS`, and the correct `APP_URL`; then run `php artisan config:clear`.
2. Start the app with `php artisan serve` and sign in at `http://127.0.0.1:8000/login`.
3. Open the verification notice and choose **Request verification message**.
4. Open `storage/logs/laravel.log` locally and locate the newest verification message. Do not copy its signed URL into chat, Git, screenshots, or documentation.
5. Open the signed link only in the local browser. Invalid or expired links are rejected.
6. Sign in again after verification and open User management.
7. Test password recovery by signing out, choosing **Forgot password?**, entering the administrator email, and opening the newest reset URL from `storage/logs/laravel.log`. Complete the reset through the application; do not edit database records.
8. Before deployment, replace the personal development address with the institutional address using `php artisan spacepass:admin:email` without `--local`, then request verification again.

## Student account

Use `/register`, select one of the eight active departments, and verify the institutional email. The account receives only the seeded `student` role. Email suffix validation is not treated as proof of mailbox ownership; verification remains required.

## Administrator accounts

An authenticated, verified System Administrator opens User management. Account creation validates role, institutional email, department/office fields, and password. Adviser and Dean assignment uniqueness is enforced transactionally. Accounts are deactivated rather than deleted so historical foreign keys remain valid. The last active System Administrator is protected.

System Administrator accounts do not appear in User Management listings, searches, filters, totals, or Create/Edit role choices. The account form submits `account_type` using the current values `adviser`, `dean`, `office_personnel`, or `vpa`; office personnel are mapped server-side to the selected active office's configured role. Backend validation enforces active department, office, and role assignment requirements. Use the secure Artisan commands for administrator provisioning and email changes; do not attempt to manage administrator accounts through ordinary User Management endpoints. If no manageable accounts exist, the page shows a dedicated empty state.

## Local email

The current development transport is `log`, and Mailpit was not detected on ports 1025/8025. Optional Mailpit configuration, after it is installed separately, is:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="no-reply@dwcc.edu.ph"
APP_URL=http://127.0.0.1:8000
```

Configure an approved institutional provider before production. Do not claim external delivery from a log or array mailer.
