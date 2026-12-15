# Phase 4 — Role-Specific Dashboards and Navigation

## Implemented scope

Phase 4 adds a shared, role-aware dashboard shell for all 11 approved roles. Dashboard values are queried from users, requests, request items, resources, notifications, and audit events. No demonstration business records were inserted.

The dashboard preserves the Figma Make structure: role workspace heading, KPI cards, upcoming activity, recent requests or approval activity, notifications, resource availability for office managers, upcoming activities, and the administrator audit table. Empty data produces explicit empty states.

Role navigation follows the approved source order. Implemented modules route to their existing server pages. Future modules use a clear coming-soon state and are still checked by the server against the authenticated role navigation map.

## Visibility rules

- Students see their own requests.
- Advisers and Deans see their own requests plus department facility records.
- VPAA sees Academic facility records.
- VPA sees facility and equipment records.
- Office personnel see records associated with resources owned by their assigned office role.
- System Administrators see system-wide dashboard counts and audit activity but do not receive approval authority.

## Phase 4.1 metric definitions and visibility corrections

- `Active Resources` counts active resources owned by the authenticated office role. It does not claim period-based availability; that belongs to the future availability engine.
- `Pending Requests` counts visible requests in `Submitted` or `Pending Approval`. It does not claim that the current user can act on or approve each request because the approval engine is not implemented here.
- `Overdue Items` counts owned equipment items whose request `ends_at` expected-return boundary has passed and whose released quantity still exceeds returned plus lost quantity. It excludes fully returned or fully lost quantities.
- Adviser and Dean department-scoped visibility is applied only when the authenticated account has a non-null department assignment. Their own authorized requests remain visible regardless of department assignment.

The dashboard still loads the visible request collection for combined recent-request, pending, borrowing, and overdue presentation. Converting these related views to independent aggregate queries would require the future workflow and period-availability services; substantial optimization is intentionally deferred rather than implying unsupported semantics.

These dashboard queries are informational only; future request actions still require their own policies and workflow services.

## User Management filters

User Management now supports role, department, office, status, and text search filters. Filters persist through pagination. The backend excludes System Administrators before all filters, pagination, and counts.

## Deferred work

Request creation, approval, electronic signature, calendar synchronization, equipment movement, technical service completion, reports, and notification actions remain future workflow modules. The dashboard does not fabricate values for those modules.
