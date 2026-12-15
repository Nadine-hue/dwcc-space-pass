# Request lifecycle and electronic status transitions

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| ID | Current | Trigger | Actor | Preconditions | Next | Effects |
| --- | --- | --- | --- | --- | --- | --- |
| TRN-001 | new or editable | Save Draft | Student/Adviser | Role permitted; existing canEdit; bypass validate | Draft | No stock/time hold; linked child may exist |
| TRN-002 | Draft / Submitted / Pending Approval / Returned for Revision | Review → Sign confirm | Student/Adviser | validate then HTML consent; no confirm-time revalidate; existing canEdit | Pending Approval | Time/quantity reservation starts; existing source approvals retained; applicable Adviser Facility self-endorsement is automatically pre-recorded after explicit submission consent, not an optional separate reviewer. |
| TRN-003 | Submitted / Pending Approval | Confirm approval, more stages remain | Current stage role | canApprove; demo sign; no stock/conflict recheck | Pending Approval | Approval map updated, next role notified; still holds |
| TRN-004 | Submitted / Pending Approval | Confirm approval, all stages complete | Current stage role | workflow.every(stageComplete) | Approved | Same held allocation; calendar confirmed |
| TRN-005 | Submitted / Pending Approval | Reject | Current stage role | canApprove and reason | Rejected | rejection and rejectingRole stored; held unissued allocation released by derived status |
| TRN-006 | Submitted / Pending Approval | Request revision | Current stage role | canApprove and reason | Returned for Revision | revision reason; approvals retained; no pending holds |
| TRN-007 | Draft / Submitted / Pending Approval / Approved / Returned for Revision | Cancel | Owner | No released-returned-lost outstanding; reason | Cancelled | cancellation reason; parent/child status sync; derived holds free |
| TRN-008 | Approved | Revoke | Any recorded approving role | Role exists in approvals; reason | Revoked | Unissued holds free, actual borrowed stays counted |
| TRN-009 | Rejected | Appeal | Owner | reason | Appeal Pending | Appeal appended; edits remain locked; no holds |
| TRN-010 | Appeal Pending | Authorize revision | rejectingRole | reason; same role not necessarily original individual | Returned for Revision | Latest appeal resolution stored; edit unlock |
| TRN-011 | Appeal Pending | Deny appeal | rejectingRole | reason | Rejected | Latest appeal Denied; edit locked |
| TRN-012 | Submitted / Pending Approval | Local expiry | Browser load/timer | request.end < localNow | Expired | Held time/quantity frees; timer creates notification, load does not |
| TRN-013 | Approved | All standalone Equipment approved quantities are accounted | Authorized managing-office actor | Every active item has no outstanding approved quantity after return, loss, and/or authorized never-collected reconciliation; type Equipment | Completed | Does not require digital release or custody evidence; unresolved incidents remain visible and may continue to restrict inventory |
| TRN-014 | Approved | Mark Service Completed | ISSO Lights and Sounds Personnel | UI requires Approved; handler lacks status guard | Completed | Service marked done, remarks stored; no physical stock |
| TRN-015 | new | Record priority/unavailable | COMLAB/ISSO | End>start and conflict false; owned facility from select | Approved | Schedule block immediately blocks as Facility; approvals empty intentionally |
| TRN-016 | any parent status | Parent update | Authorized parent mutation path | linkedId child exists | parent status copied | Copies items/status/approval documents/reasons, but not all schedule/title/purpose fields |

## Canonical status presentation and effects

| Status | Badge | Facility blocking / unissued equipment reservation | Physical borrowing |
| --- | --- | --- | --- |
| Draft | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Submitted | amber50/amber800 | Yes | Always calculated released-returned-lost regardless of status |
| Pending Approval | amber50/amber800 | Yes | Always calculated released-returned-lost regardless of status |
| Approved | #dcebd7/#285e45 | Yes | Always calculated released-returned-lost regardless of status |
| Returned for Revision | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Rejected | red50/red800 | No | Always calculated released-returned-lost regardless of status |
| Appeal Pending | amber50/amber800 | No | Always calculated released-returned-lost regardless of status |
| Cancelled | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Revoked | red50/red800 | No | Always calculated released-returned-lost regardless of status |
| Expired | slate100/slate700 | No | Always calculated released-returned-lost regardless of status |
| Completed | #dcebd7/#285e45 | No | Always calculated released-returned-lost regardless of status |

Submitted is a defined status but ordinary submit writes Pending Approval. Draft may be saved from editable Pending/Returned and skips full validation. Sequential/either/parallel stage recording updates Pending until all route complete→Approved. Rejected reversible via appeal resolution only; Appeal Pending locked; Returned for Revision owner-editable. Cancelled/Revoked/Expired/Completed have no normal undo route. Facility has no normal Completed action, while standalone full physical return and LS Service have completion paths. Scheduled office blocks enter Approved without ordinary approvals intentionally.

Source complete service handler lacks Approved check beyond UI; invalid reason action may log unchanged record. These are server defects to correct. Role-based revocation/appeal authority must be enforced with actual actor audit, no generic Admin override. Revision/classification retains source approvals; document version invalidation unresolved. Current ordinary status actions must be preserved but may not silently bind old signatures to changed documents. Expiry at end, not earlier invented hold timeout. All existing statuses retained; no extra statuses implied by actor audit or notification delivery.

## Mermaid lifecycle

```mermaid
stateDiagram-v2
 [*] --> Draft: Save draft
 Draft --> Pending_Approval: submit simulation
 Pending_Approval --> Pending_Approval: stage recorded
 Submitted --> Pending_Approval: stage recorded
 Pending_Approval --> Approved: all current route stages complete
 Pending_Approval --> Rejected: current reviewer rejects
 Pending_Approval --> Returned_for_Revision: authorized revision
 Rejected --> Appeal_Pending: owner appeal
 Appeal_Pending --> Returned_for_Revision: rejecting role authorizes
 Appeal_Pending --> Rejected: denying appeal
 Returned_for_Revision --> Pending_Approval: owner resubmits
 Pending_Approval --> Expired: local end-time timer
 Submitted --> Expired: local end-time timer
 Draft --> Cancelled: eligible owner
 Pending_Approval --> Cancelled: eligible owner
 Approved --> Cancelled: owner no outstanding borrowing
 Approved --> Revoked: recorded approving role
 Approved --> Completed: standalone fully returned or service marked completed
```

Open points: Submitted has no ordinary active form entry; submit writes Pending Approval; Facility Completed has no normal transition; No restored/undo cancellation route; No automatic appeal escalation/delegation; Revision/classification changes retain source approvals; secure document-version invalidation policy unresolved; Service conflict status predicate differs from Facility and calendar visibility; resolve DEF-009; Legacy For Review, Pending, Declined and Received labels are not canonical statuses
