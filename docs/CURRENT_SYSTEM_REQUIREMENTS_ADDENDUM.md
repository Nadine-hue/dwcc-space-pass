# Current System Requirements Addendum

## Professor-approved clarification — Phase 3.1

The System Administrator account is an operational provisioning and authentication account and must not appear in the User Management interface.

- User Management backend queries exclude every `system_administrator` account, including search, filters, pagination, and listing totals.
- Create and Edit Account role options exclude `system_administrator`.
- Ordinary User Management HTTP endpoints reject System Administrator targets and role assignments, including direct URLs and manually constructed requests.
- The existing System Administrator account, password, email, verification state, My Profile access, secure Artisan provisioning, email-change command, last-active protection, and audit logging remain intact.
- An appropriate empty state is shown when no manageable accounts exist.
- User Management receives the active sidebar state on all its pages.

This is a subsequent professor-approved clarification to the current project implementation. The original developer handoff remains unchanged as historical evidence.
