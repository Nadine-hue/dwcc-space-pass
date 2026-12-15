# Users, roles, and workflows

## Exact reference catalog

The [reference seeder](../../database/seeders/ReferenceDataSeeder.php#L13) defines eight departments: Information Technology (IT); Accountancy (ACCT); Business, Hospitality and Tourism Management (BHTM); Criminal Justice (CJ); Education (EDU); Engineering (ENG); Architecture and Fine Arts (AFA); Arts and Sciences (AS). It defines five owner offices: COMLAB, ISSO, Properties, GS, Lights and Sounds ([seeder](../../database/seeders/ReferenceDataSeeder.php#L48)). This is a source catalog; check actual active rows in the live database before claiming all are staffed.

| Role code / displayed name | Primary permissions and responsibility | Navigation evidence |
|---|---|---|
| `student` / Student | Create and track own Facility, Equipment, and Service requests; reports are self-scoped | [role navigation](../../app/Support/RoleNavigation.php#L12) |
| `adviser` / Adviser | Create own requests and review eligible requests assigned to the Adviser’s department | [role navigation](../../app/Support/RoleNavigation.php#L13) |
| `dean` / Dean | Currently permitted to create own requests and review eligible requests assigned to the Dean’s department; requester/appeal scope remains pending confirmation | [role navigation](../../app/Support/RoleNavigation.php#L14), [request policy](../../app/Policies/RequestPolicy.php#L15) |
| `vpa` / VPA | Independent final Facility/linked Equipment review; not a Service reviewer | [workflow](../../app/Services/RequestWorkflowService.php#L56) |
| `comlab` / COMLAB | Own Facility/Equipment, schedule, reviews, custody | [navigation](../../app/Support/RoleNavigation.php#L16) |
| `isso` / ISSO | Own Facility/Equipment, schedule, reviews, custody | [navigation](../../app/Support/RoleNavigation.php#L16) |
| `properties_personnel` / Properties Personnel | Own equipment review, custody, incidents | [navigation](../../app/Support/RoleNavigation.php#L17) |
| `gs_supervisor` / GS Supervisor | Own equipment review, custody, incidents | [navigation](../../app/Support/RoleNavigation.php#L17) |
| `isso_lights_sounds` / Technical Support (Lights/Sounds) | Assigned-office Service and Equipment review/custody | [navigation](../../app/Support/RoleNavigation.php#L17) |
| `system_administrator` / System Administrator | Account/directory administration and read-only monitoring/reports; no approval decision | [navigation](../../app/Support/RoleNavigation.php#L15), [approval policy](../../app/Services/RequestApprovalService.php) |

VPAA is completely removed from active and assignable account roles, requester permissions, reviewer permissions, and workflow stages. Any required VPAA signature is obtained manually outside the application. VPA remains independent; the removed VPAA role does not transfer permissions to VPA. The active role list is also summarized in the [authorization matrix](../implementation/AUTHORIZATION_MATRIX.md).

Dashboard cards differ by role through [DashboardDataService](../../app/Services/DashboardDataService.php); the sidebar is built from [RoleNavigation](../../app/Support/RoleNavigation.php#L9). A menu item is only a convenience: [role middleware](../../app/Http/Middleware/EnsureRole.php) and [record policies](../../app/Policies/RequestPolicy.php#L15) enforce direct URL/HTTP access. The shared dashboard route is [web.php](../../routes/web.php#L45).

## Requester designation and accounts

Student, Adviser, and Dean accounts can create Facility, Equipment, and Service requests under the current [RequestPolicy](../../app/Policies/RequestPolicy.php#L15) and [request routes](../../routes/web.php#L52). Dean remains a requester unless an approved requirement explicitly excludes the role; Dean requester/appeal scope still needs confirmation. Adviser/Dean reviewers are assigned by active department personnel records; [workflow lookup](../../app/Services/RequestWorkflowService.php#L65) checks assignment, active user, verified email, department, and role. User Management uses the `account_type` values `adviser`, `dean`, `office_personnel`, and `vpa`; backend validation maps office personnel to an active office's assigned role and rejects invalid department/office assignments ([AdminUserController](../../app/Http/Controllers/AdminUserController.php), [AccountManagementService](../../app/Services/AccountManagementService.php)). Self-registration creates only a Student with a selected active department and emits Laravel's Registered event ([AuthController](../../app/Http/Controllers/AuthController.php#L33)). System Administrator creates other manageable accounts through [admin routes](../../routes/web.php#L104). Login checks password and `active`, rate limits failures, and regenerates session ([AuthController](../../app/Http/Controllers/AuthController.php#L21)). The verified route group blocks unverified accounts from operational pages ([routes](../../routes/web.php#L40)); password recovery routes are [web.php](../../routes/web.php#L34). Successful login alone is not approval consent.

## Route and status story

The [status constants](../../app/Support/RequestStatus.php#L9) are Draft, Submitted, Pending Approval, Awaiting Requester Decision, Approved, Returned for Revision, Rejected, Appeal Pending, Cancelled, Revoked, Expired, and Completed. Facility conflicts use Submitted, Pending Approval, and Approved; Equipment holds also reserve unissued quantities for those statuses. Service availability currently checks Approved only, creating the unresolved Facility/Service status difference tracked as **DEF-009**. Do not infer the intended Service conflict policy from the Facility rule. Automatic-expiration eligibility is narrower: Submitted/Pending at or after the request end ([RequestStatus](../../app/Support/RequestStatus.php#L17)); a scheduled caller is not established by this eligibility helper alone.

Drafts may be saved before all final-submission fields are complete. Final Equipment submissions require a purpose; a unified reservation requires a purpose when Equipment is selected. Facility-only and Service request validation keep their separate rules. Draft updates validate the incoming PATCH payload and a failed validation does not save partial changes. Requesters see their own records; reviewer access is limited to the applicable active stage/assignment, while System Administrator monitoring is read-only.

```mermaid
flowchart TD
  Draft -->|signed submit| Pending[Pending Approval]
  Pending -->|all required reviews| Approved
  Pending -->|revision request| Revision[Returned for Revision]
  Pending -->|rejection| Rejected
  Pending -->|item rejection| Awaiting[Awaiting Requester Decision]
  Awaiting -->|Continue, new round| Pending
  Awaiting -->|Cancel, no custody| Cancelled
  Rejected -->|appeal| Appeal[Appeal Pending]
  Appeal -->|authorized revision| Revision
  Revision -->|edit and resubmit| Pending
  Approved -->|standalone equipment fully returned| Completed
  Approved -->|recorded approver revokes| Revoked
```

This is a presentation simplification. The actual signed submit sets **Pending Approval** directly ([RequestSubmissionService](../../app/Services/RequestSubmissionService.php#L134)); `Submitted` is in the status vocabulary but is not the current submit result. Exact guards, parent/child behavior, and actor authorization are in [RequestLifecycleService](../../app/Services/RequestLifecycleService.php#L26), [RequestApprovalService](../../app/Services/RequestApprovalService.php), and [RequesterDecisionService](../../app/Services/RequesterDecisionService.php). [RequestStatus](../../app/Support/RequestStatus.php#L17) defines expiry eligibility, but this audit has not confirmed a scheduled automatic-expiration caller; not every request uses every branch.

## Approval route

Standalone Equipment goes to its distinct managing offices in parallel ([workflow](../../app/Services/RequestWorkflowService.php#L28)). Facility routes use the current approved rules: COMLAB Adviser then Dean; Academic ISSO Adviser or Dean; NonAcademic ISSO Dean; other equipment owners in parallel where needed; managing-office review; and VPA final review. Linked Equipment follows its Facility parent. Lights/Sounds Service requests are routed to their active assigned Technical Support office. Multi-office requests remain pending until all required offices decide; linked-item rejection can open the requester Continue/Cancel decision. Applicable Adviser Facility self-endorsement is recorded on signed non-Draft submission. A route snapshot retains the intended reviewers for that submission. Current-stage visibility limits nonparticipants, while the requester and recorded reviewers retain appropriate history (see [approval service](../../app/Services/RequestApprovalService.php)).

## Batch 3 accountability demonstration boundary

Managing offices use the Returns & Inspection table for approved equipment accountability. Pooled quantities remain quantity-based; exact serial or set-instance identities are required where registries exist. Inspections can record partial Good, Damaged, or Lost/Missing outcomes with applicable remarks and damaged-usability selection. Mark All as Good and Clear affect only unsaved inspection selections. The current operational workflow is return-only; historical release movements remain evidence and availability inputs, not proof that a current office release endpoint is exposed. No Show is an explicit authorized lifecycle action, never a scheduled-time inference. An item recovery action exists, but repair, stock restoration, incident closure, replacement policy, financial penalties, and legal retention remain unresolved; see [ISS-014](09_CURRENT_LIMITATIONS_AND_KNOWN_ISSUES.md).

The table submits selected inspection rows rather than a separate quantity field. Blank conditional fields are ignored, while damaged and missing/lost rows require their applicable remarks. Authorized personnel can separately reconcile approved quantities that were never collected; this produces a distinct audit/movement record and does not imply return, damage, loss, allocation, or custody.

Standalone equipment completion is separate from physical borrowing and incident resolution. Approved quantities are accounted through return, loss, or authorized never-collected reconciliation; no manual allocation or digital before-use inspection is required. A completed request may retain an unresolved damage or loss incident, which remains visible and continues to restrict inventory until authorized resolution. Deactivation checks only the selected equipment's approved reservations, outstanding quantities, and incidents rather than unrelated equipment in the same multi-office request.
### Accountability detail and recovery

Managing-office personnel use Returns & Inspection as a compact listing and open each record for Overview, Inspection, and History. Ongoing returns retain checkbox inspection and never-collected reconciliation. Unresolved loss incidents expose Record Recovery; recovery requires remarks, inspection condition, password confirmation, and office authorization. Recovery preserves the original request and loss record while recording a separate recovery movement and resolution state.
