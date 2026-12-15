# Unresolved Database Decisions

| Issue | Database accommodation | Approval still required |
|---|---|---|
| Signature validity/retention | Immutable action, signature, document, hash, and consent rows | Institutional legal/records authority |
| Reauthentication recency | Store exact reauthentication and confirmation timestamps | Owner/institution policy |
| Material edits | Version numbers, hashes, supersession timestamps, request lock version | Which stages invalidate and whether resubmission resets route |
| External bookings | Resource/schedule structure can later accept external origin rows | Who records them and whether coverage is complete |
| Damaged recovery | Incident and unavailable quantity records preserve current state | Repair, recovery, replacement, and stock return rules |
| Lost closure | Loss movements remain outstanding and unavailable | Closure/completion policy |
| Overdue handling | Movement dates and request end support queries | Reminder, escalation, and status policy |
| Facility completion | Completion timestamp/status supported | Actor/cutoff and linked-equipment relationship |
| Expiration | `expired_at`, request events, notification delivery fields | Notification timing and idempotent scheduler policy |
| Personnel history | Assignment rows retain starts/ends and assigning actor | Reassignment visibility and retention |
| Notification delivery | Channel/status/error fields | Firebase/email/calendar providers, retries, consent |
| Institutional templates | Document versions and private storage support templates | Required official layouts and retention |
| Branding assets | No schema dependency | Production asset, alt text, and licensing acceptance |

These are not silently resolved by the proposed schema.
