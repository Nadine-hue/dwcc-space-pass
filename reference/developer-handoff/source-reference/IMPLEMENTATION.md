# DWCC Space Pass — UI/UX implementation summary

## Scope and architecture

This remains a **React/Vite UI prototype**, not a replacement for the planned Laravel/MySQL application. The green institutional theme, Inter typography, sidebar/header language, existing logo treatment, campus image, and calendar are reused. The previous single-view prototype is retained in `src/App.tsx` for its shared assets/calendar; `src/SpacePass.tsx` is now the mounted, role-aware workspace.

All records are labeled demonstration/local data. Each demo account has **one of exactly 11 official roles**. The banner's role switcher is explicitly a prototype exploration control, not public registration or real access control. The eight departments and resource ownership catalog follow the provided requirements.

## Completed interface coverage

| Workspace | Implemented screens / interactions |
| --- | --- |
| Public | Landing, institutional-email Login, Student-only Registration, Email Verification, Forgot Password, Reset Password; validation and simulated confirmation states. |
| Student | Dashboard, FACI Request, Equipment Request, separate linked equipment form, My Requests tabs, details, approval tracker, eligible editing/cancellation, appeals/history, notifications, personal reports. Technical-service intake is available from Equipment Request. |
| Adviser | Own requesting, department-scoped records, endorsement queue, classification correction and Academic redirection, explicit self-endorsement consent, history, notifications, reports. |
| Dean | Department facility queue, Non-Academic LOI review, Academic ISSO alternative endorsement, COMLAB Dean stage, revision/rejection, history, reports. |
| VPAA | Academic facility/LOI queue only, combined Academic document confirmation, linked equipment preview, authorized revisions, history, reports. |
| VPA | Preceding-stage-gated final queue, facility and linked-equipment final signing confirmation, separate per-document demo signature records, authorized revocation, institutional reports. Standalone equipment is excluded. |
| COMLAB | Assigned facility/inventory CRUD, facility/equipment review, owner-combined action, schedule, priority/unavailable periods, releases/returns, utilization/accountability reports. |
| ISSO | AVR/Gymnasium and assigned equipment management, applicable forms/review, owner-combined action, scheduling, priorities/unavailable periods, releases/returns and reports. |
| Properties Personnel | Small Projector inventory, equipment requests, equipment schedule, release/return/inspection, overdue/incident records and reports; no facility management. |
| GS Supervisor | Assigned quantity-based stock, requests, scheduling, partial release/return/inspection, incidents, accountability reports; no unrelated equipment or facilities. |
| ISSO Lights and Sounds Personnel | Sound/Light/LED Wall stock, independently scheduled technical services, service review/completion, equipment requests/releases/returns/incidents, equipment/service schedules and reports. Big Projector is excluded from ownership. |
| System Administrator | User creation/edit/activation/role/department assignment/reset-preview, 11-role permissions directory, eight-department directory, read-only resource overview, system reports, audit records, institutional/notification/integration/security settings. No approval actions. |
| Account menu | Profile, signature upload/replace/preview, password-change validation and Logout to landing. No drawing or delegated signing. |

## Updated interfaces and policies

- Digital FACI variations use facility-specific titles: COMLAB Request for Use of School Facilities, Gymnasium Requisition Form, and Adapted AVR Requisition Form.
- Facility and equipment are separate records/documents when linked, with one LOI.
- Facility submissions enforce the 4–7-day window, valid multi-day times, resource availability and schedule conflicts. Drafts do not reserve a time slot.
- Ownership-based equipment availability checks support multiple offices, independent owner approvals, quantity reservations, partial release, partial return, and loss/damage incidents. Lost stock is not falsely counted as returned.
- All nine requested approval configurations (four facility routes, four linked variants, standalone equipment) are represented. Technical service has its own assigned-owner review.
- Editing locks after an approval except an explicitly authorized revision. Appeal Pending does not unlock editing. Approved cancellation requires a reason; outstanding borrowing must be resolved. Revocation is limited to a recorded approving role.
- Calendar has monthly/weekly/daily views, facility/resource and status filters, temporary/confirmed/priority/unavailable labels, anonymized unrelated activity details, Today navigation and separate equipment/service schedules.
- Reports use scoped data, summary cards, date/time/status/department/resource/search filters, pagination, status/trend charts, Show/Hide Charts, accountability summaries, CSV, and print-to-PDF.
- Notifications include role/account/request scoping, unread count, dropdown, history, read/all-read, request links, action-generated events and illustrative 3/2/1-day reminder states.
- Prototype controls expose empty, loading, validation, failed-submission and unauthorized states. Other states are reached through normal workflow actions.

## Reusable components

- `space-pass-model.ts`: official catalog, demo accounts, access scope, approval routes, stages, edit locks, scheduling and stock calculations.
- `space-pass-ui.tsx`: cards, fields, badges, tabs, pagination/data table, summary cards, accessible focus-trapped dialogs, signature preview/confirmation, reasons, tracker, CSV and PDF helpers.
- `space-pass-forms.tsx`: facility/equipment/service request form, equipment picker, review and linked-document flow.
- `space-pass-records.tsx`: request table, detail/document preview, action controls, reports/charts.
- `space-pass-management.tsx`: reusable owner-scoped resource management, release/return/inspection, administrative directories/settings.
- `space-pass-account.tsx`: public account states and profile/signature/security pages.
- Existing exported `CalendarView`, `Campus`, `Logo`, and `Icon` are reused rather than duplicated.

## Remaining incomplete / intentionally unconnected

1. **No real backend:** no Laravel endpoints, MySQL persistence, authentication/authorization enforcement, account provisioning, password verification/recovery email, Firebase delivery, Google Calendar synchronization, secure document storage, or legal electronic signing. These require the actual application/integrations; all UI copy distinguishes simulation from a real transaction.
2. **Institutional printable fidelity:** original COMLAB/Gymnasium/AVR paper-form references were not supplied. Facility-specific digital forms and printable field/value previews exist, but exact institutional paper layouts, document control numbers and original signature placements remain incomplete.
3. **Production background work:** expiry is simulated locally when loading and while the app is open. Real reminder jobs, expiration enforcement, concurrent first-come locking and conflict/stock transactions must be implemented server-side.
4. **Advanced production reporting:** charts and utilization/accountability summaries are representative UI demonstrations, not certified statistical reports. Export PDF uses browser Print / Save as PDF, not a server-generated PDF.
5. **Some domain details are intentionally not invented:** holiday calendars, formal facility-specific technical rules, authorized appeal-review delegation, legal signature policy, document retention, and priority-displacement procedures require institutional confirmation. Priority scheduling does not silently override existing reservations.
6. **Resource identity:** existing logo treatment and campus image are reused. No new official school asset or original paper form has been fabricated.
7. **Runtime visual verification:** the preview-browser service was not connected during this turn. TypeScript and pure workflow/model checks are available; a visual and assistive-technology pass across all role/device combinations is still recommended.

## Validation

`node scripts/verify-space-pass.mjs` exercises official roles/departments/ownership, all approval routes, independent owners, Adviser-or-Dean alternatives, scope/permission restrictions, edit locks, conflicts and inventory accountability. `tsc --noEmit` checks all React/TypeScript source.
