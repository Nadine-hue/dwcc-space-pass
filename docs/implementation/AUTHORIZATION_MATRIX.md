# Authorization Matrix — current implementation

This matrix describes current route, policy, workflow-service, and report-service behavior. Navigation visibility is not the security boundary: direct requests are enforced by middleware, policies, scoped queries, and service checks. Relevant sources are [routes](../../routes/web.php), [RequestPolicy](../../app/Policies/RequestPolicy.php), [ResourcePolicy](../../app/Policies/ResourcePolicy.php), [RequestWorkflowService](../../app/Services/RequestWorkflowService.php), and [ReservationReportService](../../app/Services/ReservationReportService.php).

## Active roles

| Role | Requests and review | Resource management | Equipment accountability | Reports |
|---|---|---|---|---|
| Student | Create and track own Facility, Equipment, and Service requests; no review authority. | None. | No office custody actions; own request history is visible through authorized request pages. | Own requests only. |
| Adviser | Create own requests and review assigned-department requests in eligible workflow stages. | None. | No office custody actions. | Own requests and authorized department Facility/linked Equipment records. |
| Dean | Currently permitted to create own requests and review assigned-department requests in eligible workflow stages. Retain the requester role unless an approved requirement excludes Dean; Dean appeal/requester scope still needs confirmation. | None. | No office custody actions. | Own requests and authorized department Facility/linked Equipment records. |
| VPA | Final Facility/linked Equipment review where the route requires it; no Service approval or generic office-owner authority. | None. | No office custody actions. | Facility and linked Equipment reports; no Service reports. |
| COMLAB | Review assigned-office requests; COMLAB participates in Facility workflows and standalone/linked Equipment review. | Facility and Equipment in the active assigned office. | Assigned-office equipment only. | Assigned-office Facility and Equipment scope. |
| ISSO | Review assigned-office requests; ISSO participates in Facility workflows and standalone/linked Equipment review. | Facility and Equipment in the active assigned office. | Assigned-office equipment only. | Assigned-office Facility and Equipment scope. |
| Properties Personnel | Review assigned-office Equipment requests. | Equipment in the active assigned office. | Assigned-office equipment only. | Assigned-office Facility/Equipment records where applicable to the assigned office. |
| GS Supervisor | Review assigned-office Equipment requests. | Equipment in the active assigned office. | Assigned-office equipment only. | Assigned-office Facility/Equipment records where applicable to the assigned office. |
| Technical Support (Lights/Sounds; role code `isso_lights_sounds`) | Review Lights/Sounds technical Service requests and assigned-office Equipment requests. | Equipment and Service in the active Lights/Sounds office. | Assigned-office equipment only. | Assigned-office reports, including Technical Service reports. |
| System Administrator | Manage accounts and directories; monitor records but cannot approve. | Read-only resource overview; no owner resource mutation. | Read-only monitoring; no release, return, or incident action. | Read-only access to all report types and authorized records. |

### VPAA and VPA are distinct

VPAA is completely removed from active and assignable account roles, requester permissions, reviewer permissions, and in-system workflow stages. Any required VPAA signature is obtained manually outside the application before documents are uploaded. VPA remains a separate active role with its existing final Facility/linked Equipment review and report access; no VPAA permission is transferred to VPA.

## Account and assignment enforcement

- Public self-registration creates a Student account. Self-service cannot change a user's role, department, office, or active status.
- System Administrator account management is restricted to the designated admin routes. Ordinary User Management does not list or manage System Administrator accounts; secure provisioning commands are separate.
- The account form submits the current `account_type` contract: `adviser`, `dean`, `office_personnel`, or `vpa`. `office_personnel` resolves to the role mapped to the selected active office; the client does not choose an arbitrary office role.
- Backend validation checks role eligibility and the required active department or active role-mapped office. Adviser/Dean assignments remain tied to the department; office personnel remain tied to the assigned office and role. Client-supplied role, department, or office values are not trusted.
- Active office ownership is required for resource operations. A role without a matching active office assignment cannot gain owner access by changing a URL or submitting a different office ID.

## Resource and custody boundaries

| Resource kind/action | Authorized roles |
|---|---|
| Facility management | COMLAB and ISSO, restricted to their active assigned office |
| Equipment management | COMLAB, ISSO, Properties Personnel, GS Supervisor, and Technical Support, restricted to the active assigned office |
| Service management | Technical Support (Lights/Sounds), restricted to its active assigned office |
| Resource overview | System Administrator may read; it does not grant resource create/update or custody authority |
| Return/inspection, never-collected reconciliation, recovery | Authorized personnel for the equipment's active owning office; System Administrator access is read-only |

Reservation holds are not physical loans. Submitted, Pending Approval, and Approved Equipment requests reserve unaccounted quantities over overlapping periods. Physical outstanding custody from legacy release movements is calculated separately from those holds and remains a physical obligation when request status changes; the active return-only workflow does not fabricate custody or release evidence. Unavailable stock (`resources.unavailable_quantity`) is a third, separate deduction: lost or unusable-damaged equipment increases it; good or usable-damaged returns reduce the outstanding approved balance without adding unavailable stock, restoring availability subject to other holds and restrictions. A later recovery can adjust unavailable stock according to its recorded inspection condition. Linked Equipment follows its Facility parent, and office personnel see/action only their assigned resource rows.

## Reports access

- Students see only their own report records.
- Advisers and Deans see their own records and authorized department Facility/linked Equipment records. Service reports remain limited to the requester's own scope for these roles.
- VPA may read Facility and Facility-linked Equipment reports, but cannot access Service reports.
- Resource-owner roles are scoped to their active office. Technical Support's Service reports are limited to the active Lights/Sounds office.
- System Administrator can read all report types; report endpoints are read-only.

Every listed scope is enforced in `ReservationReportService`, not only in the Blade interface. CSV export and print use the same authorized filtered result set.

## Workflow summary

- COMLAB Facility: Adviser then Dean; Academic ISSO Facility: Adviser **or** Dean; NonAcademic ISSO Facility: Dean.
- Other equipment-owning offices review in parallel where selected resources require them; the Facility-owning office review and VPA final review follow the approved route.
- Standalone Equipment is reviewed by its assigned owning office(s); linked Equipment follows its Facility parent.
- Lights/Sounds Service requests are routed to the active Lights/Sounds Technical Support office.
- System Administrator never approves. VPAA has no active in-system stage.

See [users and workflows](../defense/01_USERS_AND_WORKFLOWS.md) for role and lifecycle detail and [current known issues](../defense/09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md) for unresolved authorization requirements.
