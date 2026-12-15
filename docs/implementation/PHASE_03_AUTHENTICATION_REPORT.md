# Phase 3 — Authentication, Authorization and Account Management

## Outcome

Implemented the Phase 3 authentication boundary without adding an authentication package. Laravel sessions, hashed passwords, CSRF, active-account enforcement, email verification, password recovery, role middleware, administrator account management, and audit events are now wired to the approved 25-table schema.

## Implemented

- Student registration normalizes email, requires `@dwcc.edu.ph`, an active department, confirmation, and a strong password. Registration always assigns the seeded `student` role; role, office, and privilege fields are not accepted from the public form.
- Login uses hashed credentials, active-account filtering, session regeneration, remember-me support, and rate limiting. Logout is POST-only and invalidates the session and CSRF token.
- Verification uses Laravel's `MustVerifyEmail` boundary. Delivery is only claimed when the configured mail transport accepts the message; local mail configuration must be supplied for real delivery.
- Password reset uses Laravel's password broker and expiry configuration. Tokens are never rendered as public account data.
- `EnsureActiveUser` invalidates sessions for deactivated accounts. Stable role codes are enforced with `EnsureRole`.
- Admin account creation and activation/deactivation are transactionally audited. Adviser and Dean active assignments are checked under row locks; the last active System Administrator cannot be deactivated.
- Profile changes are limited to the name. Email, role, department, office, and active state are not self-service fields.

## Explicit boundary

Full dashboards, request/resource workflows, approval/signature actions, electronic-signature legal validity, and complete office personnel editing remain later phases. The signature model is not used to claim approval or legal acceptance.

Phase 3.1 corrected administrator provisioning and account editing. The existing administrator was inspected without exposing its email, password, or tokens and was preserved unchanged.

## Phase 2 corrections

The public root now redirects guests to login and authenticated users to the dashboard. The old foundation preview is no longer the public entry point. Branding is Divine Word College of Calapan / DWCC Space Pass. The original handoff asset copies were used; the source favicon is an AG-like monogram rather than an institutional seal, so it remains documented as a temporary source asset pending approved branding.

## Files

Application changes are in `app/Http`, `app/Models/User.php`, `app/Services`, `bootstrap/app.php`, `routes`, `resources`, `database/factories/UserFactory.php`, and `phpunit.xml`. No executed migration was modified and no application database was reset.
