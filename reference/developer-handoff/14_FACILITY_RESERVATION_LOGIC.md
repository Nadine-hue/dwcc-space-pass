# Facility requesting, scheduling and conflicts

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

Student and Adviser may create Facility, Equipment and Service requests. Admin does not approve. COMLAB/ISSO office scheduling is separate from ordinary requesting. Viewing is `canSee`: Student own ID; Adviser/Dean own or same-department Facility/linked; VPA Facility/linked; managers own facility or any owned item, Lights/Sounds service; Admin all. VPAA has been completely removed by the approved Phase 0 owner decision. `canApprove` requires visibility, Submitted/Pending Approval, no parentId, current stage includes role and no stage:role record. `canEdit` requires owner and (Returned for Revision OR Draft/Submitted/Pending Approval with zero approvals). Real server authorization must enforce these exact semantics on pages/actions/downloads/exports, not only buttons. Parent-linked detail uses parent tracker/authority.

Form defaults Draft, Academic, first active facility, local +5days09:00–12:00. Required title/purpose; end>start; new request start not past; Facility start4–7 calendar days using rounded local-noon difference; weekends/multiple dates allowed. Active/nonunavailable facility, no conflict and LOI required; floor plan optional. One facility per request; no recurrence or multi-facility request. No extra holiday/opening-hour/setup buffer policy. Facility-specific titles COMLAB Request for Use of School Facilities / Adapted AVR Requisition Form / Gymnasium Requisition Form. Upload PDF/PNG/JPEG<=1MiB. Facility linked equipment has separate document ID but one shared LOI. Draft save skips validate in source; production needs safe draft identity/types but must not require full submission fields just to save draft.

Availability conflict = another Facility record with the same facility in Submitted, Pending Approval, Awaiting Requester Decision, or Approved, with existing.start < proposed.end AND existing.end > proposed.start. An Awaiting Requester Decision Facility hold ends at its scheduled end boundary. Equal endpoints are not overlap. Draft/Returned for Revision/Rejected/Appeal Pending/Cancelled/Revoked/Expired/Completed do not block. Calendar may still show Completed. Unavailable/inactive resources are excluded by callers, not conflict() itself. Priority/unavailable office blocks are Approved Facility records with no ordinary approvals; COMLAB/ISSO only, valid owned active resource, no conflict, never silent displacement. External reservation import/complete registry absent; do not promise complete campus availability. Pending expires only at request end in current code; no earlier hold timeout is defined. Local timer every60seconds and load check are replaced by idempotent server scheduling; notification discrepancy and Facility completion path remain open.

## Laravel allocation protocol — PROPOSED implementation of selected rules

Student/Adviser authenticated request identity comes from session, never an arbitrary input role. Authorize create/edit by source role, owner and canEdit. Validate exact title/purpose/period/notice/doc/resource constraints. Begin transaction, lock stable facility/resource rows and canonical request/version if applicable using one global lock order; requery strict overlaps for Submitted, Pending Approval, Awaiting Requester Decision, and Approved, excluding self and ending an Awaiting hold at its scheduled end boundary. Validate resources/linked stock under the same protocol. Persist request/items/documents/holds/history/consent atomically, commit then notifications. A previously free calendar or review step is not approval of a stale allocation. Idempotency protects repeated form submits.

All interval writers (create/edit/cancel/revocation/expiry/schedule blocks/allocating actions) use same locks and canonical records. Do not rely on locking empty overlap result. Preserve immediate hold release from nonblocking statuses without erasing outstanding borrowing. A fully free resource cannot auto-approve itself; stage signatures remain required. No recurrence, drag/reschedule gesture, new advance policy or external integration is invented. Rescheduling only existing permitted edit; material signed-document changes remain ISS-012/013.

Known defects: alternatives use different self-exclusion from actual clash; source approval lacks final recheck; linked edit may count parent as self-stock. Correct consistency/security, document policy-dependent effects; no app code changed in this task.

Source `src/space-pass-model.ts:213–217`

```tsx
export function conflict(request: Pick<RecordRequest, 'id' | 'facilityId' | 'start' | 'end'>, records: RecordRequest[]) {
  return records.find(record => record.id !== request.id && record.type === 'Facility' && record.facilityId === request.facilityId
    && ['Submitted', 'Pending Approval', 'Approved'].includes(record.status)
    && record.start < request.end && record.end > request.start);
}
```
