# Phase 3.1 — Authentication and Account Corrections

## Root cause

The existing administrator was active but unverified. The application uses Laravel's `log` mailer, so verification messages are written to the local Laravel log rather than delivered to a personal inbox. Mailpit was checked on ports 1025 and 8025 and is not running. Separately, `email_verified_at` is intentionally excluded from `User` mass-assignment attributes, so the old first-admin command silently ignored its attempt to set that field.

## Corrections

- Preserved the existing administrator record and password. The application database still contains one System Administrator; no account was created, deleted, or reset during this phase.
- Added `spacepass:admin:email --local`, which requires the current administrator password, normalizes and uniqueness-checks the new email, resets verification, clears the remember token, invalidates database sessions, and writes a credential-free audit event. Personal email is accepted only in local development.
- Corrected `spacepass:admin:create`: it refuses duplicate administrators, requires explicit local mode for personal email, rejects local mode in production, creates the account unverified, dispatches Laravel verification, and records bootstrap audit evidence. It does not weaken `User` fillable protection.
- Added administrator edit/update routes and form. Role, department, office, assignment, email-verification, historical-assignment, and last-admin protections are handled transactionally.
- Repeated Adviser/Dean assignment checks on activation and synchronized active assignment history on deactivation, role change, and department reassignment.
- Enforced exact office-to-role mappings for the five owner offices.
- Corrected verification and password-recovery copy to describe local transport behavior accurately.

## Subsequent professor clarification

System Administrator accounts must not appear in User Management. The listing query excludes them before search, filters, pagination, and totals. Create/Edit role options exclude the administrator role. Service and controller guards reject administrator targets and ordinary attempts to assign the administrator role, including direct HTTP requests. The existing administrator remains available through My Profile and secure Artisan commands. The sidebar correctly highlights User Management, and the listing renders a dedicated empty state when no manageable accounts exist.

## Account-management validation correction

Expected account-management business rules no longer escape as HTTP 500 responses. AccountManagementService raises Laravel ValidationException errors for duplicate Adviser/Dean assignments, missing departmental or office mappings, office-role mismatches, protected last-administrator actions, and other expected User Management rule violations. Laravel redirects the browser to the originating form, flashes non-sensitive input for repopulation, and excludes passwords through the normal validation error flow.

The transactional locking, rollback behavior, personnel-assignment history, administrator exclusion, authorization guards, and audit logging were preserved. Unexpected database and runtime errors are not broadly caught or suppressed.

HTTP regression tests cover duplicate Adviser and Dean creation, reassignment, and reactivation. They assert validation redirects, user-facing error bags, password non-repopulation, and unchanged account records.

## Final targeted corrections

- Added validation-error rendering to the User Management index so rejected reactivation and other index-originated actions show their messages after redirect.
- Admin-created Students now require an active department, matching public Student registration.
- New assignments and reassignments validate active departments and offices inside the locked service transaction.
- Office roles require an active office whose manager role matches the selected role. Adviser and Dean assignments require active departments and retain their historical assignment records. Student department validation is separate from Adviser/Dean assignment uniqueness.
- Added focused HTTP tests for inactive Student departments, inactive or mismatched office roles, inactive reassignment targets, and visible reactivation errors.

## Mail decision

No software was installed. Current local fallback is `MAIL_MAILER=log`; inspect `storage/logs/laravel.log` locally and never share URLs or tokens. Optional Mailpit configuration is documented below.

## Remaining policy items

Official administrator email, institutional SMTP, retention, legal email/signature status, and production branding/mail operations still require project-owner or institutional approval.
