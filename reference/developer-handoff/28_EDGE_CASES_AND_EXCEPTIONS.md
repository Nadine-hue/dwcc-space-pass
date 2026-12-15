# Edge cases and source defects under Option A

**Phase 0 owner override:** VPAA is removed from the active system, including account creation, permissions, navigation, signatures, and approval stages. VPA remains an independent active role. VPAA entries below document the historical Make baseline only; do not implement them as current functionality.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## EDGE-001 — Unauthorized page/action

Trigger/precondition: scenario named above. Existing behavior: Frontend nav filters and some content guards; no server; JavaScript/storage editable.

Required frontend/backend response (PROPOSED): 403/404 after auth/policy even direct URL/HTTP; no mutation. Rule BR-025; test TC-025 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-002 — Invalid credentials/session expiry

Trigger/precondition: scenario named above. Existing behavior: No password verified; no session or expiry; always Student demo.

Required frontend/backend response (PROPOSED): Real credential/hash check and session-expiry redirect with safe old input. Rule BR-026; test TC-026 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-003 — Duplicate registration

Trigger/precondition: scenario named above. Existing behavior: Public registration does not create or check users; admin exact email duplicate only.

Required frontend/backend response (PROPOSED): Normalized unique email, validation and race-safe DB constraint. Rule BR-027; test TC-027 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-004 — Missing fields/invalid times

Trigger/precondition: scenario named above. Existing behavior: HTML required/type/min plus RequestForm.validate; Draft skips validate.

Required frontend/backend response (PROPOSED): Server distinguishes Draft from Submit; end>start, required strings and identity. Rule BR-011; test TC-011 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-005 — Past dates

Trigger/precondition: scenario named above. Existing behavior: New forms reject past start; existing Equipment may edit past; facility4–7days.

Required frontend/backend response (PROPOSED): Confirmed timezone/advance policy, server rejects invalid past interval on every path. Rule BR-009; test TC-009 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-006 — Schedule overlap

Trigger/precondition: scenario named above. Existing behavior: conflict helper only local; priority uses it; final approve does not.

Required frontend/backend response (PROPOSED): Stable facility lock and overlap recheck on create/edit/allocating outcome. Rule BR-008; test TC-008 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-007 — Insufficient/invalid quantity

Trigger/precondition: scenario named above. Existing behavior: Native min/max/step and upper bound; validate lacks explicit positive integer.

Required frontend/backend response (PROPOSED): Positive integer, active owner resource, transaction recheck and all-or-nothing. Rule BR-013; test TC-013 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-008 — Simultaneous users/submissions

Trigger/precondition: scenario named above. Existing behavior: No shared backend; same-device race/tab overwrites.

Required frontend/backend response (PROPOSED): One resource lock protocol, no overbooking, idempotency for retry/doubleclick. Rule BR-036; test TC-036 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-009 — Invalid status transition

Trigger/precondition: scenario named above. Existing behavior: Button gates+partial handler checks; some unchanged logs/no-op notices.

Required frontend/backend response (PROPOSED): Reject invalid transition with useful validation/409; never log success for no-op. Rule BR-005; test TC-005 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-010 — Cancelled/revoked borrowing

Trigger/precondition: scenario named above. Existing behavior: Derived unissued holds free; released outstanding still borrowed; cancellation blocked until resolved.

Required frontend/backend response (PROPOSED): Source policy; atomic status/event/hold updates, actual borrowing never disappears. Rule BR-016; test TC-016 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-011 — Rejected and appeal

Trigger/precondition: scenario named above. Existing behavior: Rejected→AppealPending; only rejectingRole authorize/deny; approvals retained.

Required frontend/backend response (PROPOSED): Confirm appeal scope/authority; editing remains locked until explicit approved revision. Rule BR-018; test TC-018 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-012 — Missing record

Trigger/precondition: scenario named above. Existing behavior: openId absent/inaccessible gets Unauthorized Notice; no404route.

Required frontend/backend response (PROPOSED): Scoped model-binding404/403 and safe request list back link. Rule BR-025; test TC-025 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-013 — Inactive/deleted resource

Trigger/precondition: scenario named above. Existing behavior: Options disabled/filtered,validation active; history removal blocked; existing refs can showundefined.

Required frontend/backend response (PROPOSED): FK/restrict delete/soft-inactive; latest validation, readable historical snapshot. Rule BR-023; test TC-023 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-014 — Empty search

Trigger/precondition: scenario named above. Existing behavior: No matching table/equipment/notification copy; no network.

Required frontend/backend response (PROPOSED): Scoped empty UI, clear filters action where exists, valid pagination. Rule BR-030; test TC-030 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-015 — Database/network failure

Trigger/precondition: scenario named above. Existing behavior: No API so no real handling. FailedSubmission preview only.

Required frontend/backend response (PROPOSED): Rollback, safe error, preserve form, retry/idempotency, no false success. Rule BR-035; test TC-035 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-016 — Availability changes while reviewing

Trigger/precondition: scenario named above. Existing behavior: Review/sign does not re-run current stock/conflict; stale itemmax.

Required frontend/backend response (PROPOSED): Server revalidate under lock, validation feedback and preserved input. Rule BR-036; test TC-036 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-017 — Page refresh with unsaved form

Trigger/precondition: scenario named above. Existing behavior: Unsaved draft lost; savedDemoState persists; role/page reset.

Required frontend/backend response (PROPOSED): Confirm draft/autosave requirements; PRG after write; no accidental duplicate. Rule BR-035; test TC-035 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-018 — Signature documents and institutional evidence

Existing: LOI upload/optional floor plan/document-list/signature confirmation exist; no institutional legal/retention/version standards.

Production: Validate private attachments, actual identity/password/consent and immutable per-document hashes; obtain institutional requirements, never treat demo fallback as legal proof. Rule BR-037; matching TC rule test and defect register32. Status VERIFIED source / backend missing or unresolved as stated.


## EDGE-019 — Electronic routing conditions

Existing: workflow() VPAA/department/owners/office/VPA routes are selected; Admin not approver.

Production: Enforce exact route/current-stage logic; document revision/either-stage/version ambiguities, not an alternative final-role hierarchy. Rule BR-006; matching TC rule test and defect register32. Status VERIFIED source / backend missing or unresolved as stated.


## EDGE-020 — MultipleactiveAdviser/Dean

Trigger/precondition: scenario named above. Existing behavior: Saveformblocksduplicate;Activatebuttonbypasses.

Required frontend/backend response (PROPOSED): Enforce invariant in all writepaths,with correct approved schema. Rule BR-027; test TC-027 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-021 — Linkedchildstaleschedule

Trigger/precondition: scenario named above. Existing behavior: updateRecordcopiesitems/status/reasons/approvals but not all schedule/title/purpose;childcancelcanleaveparentlinkedId.

Required frontend/backend response (PROPOSED): Defineatomiccanonicalparentrelationshipandupdate/readalllinkedfieldsconsistently. Rule BR-014; test TC-014 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-022 — Lostunitsinreports

Trigger/precondition: scenario named above. Existing behavior: stockandReleaseReturnsubtractlost;dashboard/incidents/reportsdo notalways.

Required frontend/backend response (PROPOSED): Confirmcounterdefinitionsandderiveallfromcanonicalmovementledgerifapproved. Rule BR-022; test TC-022 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-023 — Uploadsquota/readfailure

Trigger/precondition: scenario named above. Existing behavior: MIME/sizeFileReadererrors;localStoragefailurewarns.

Required frontend/backend response (PROPOSED): Privateuploadvalidation/storageerrorUI,transaction-safeattachmentreferenceandcleanup. Rule BR-010; test TC-010 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-024 — Popupblocked

Trigger/precondition: scenario named above. Existing behavior: printDocumentfalse triggersNotice.

Required frontend/backend response (PROPOSED): Retainfriendlyallowpopupsorprovideauthorizedprintview;donotclaimPDFdownload. Rule BR-030; test TC-030 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-025 — Malformedstoreddata

Trigger/precondition: scenario named above. Existing behavior: loadchecks3arraysonly,other fields may missing.

Required frontend/backend response (PROPOSED): Do nottrustimportedbrowserdata;validateversionorusesafeconfirmedmigrationprocess. Rule BR-035; test TC-035 and relevant extra scenario test29. Error text: existing exact literals in source-reference; target wording not yet approved, preserve clear validation feedback without secrets. Status VERIFIED source/SIMULATED domain; backend MISSING; only affected current security/policy gaps in32 remain open.


## EDGE-026 — Preserve selected scope without generic expansion

Existing: Eight departments,11roles,fiveoffices,services/signatures/accountability/appeals are selected by Option A.

Production: Implement intended mounted features with secure production replacements; exclude demo controls/unmounted legacy root and do not invent unrelated modules. Rule BR-001; matching TC rule test and defect register32. Status VERIFIED source / backend missing or unresolved as stated.


All physical/account/request/inventory/action edge cases use current source as baseline. Do not silently repeat missing backend guards or demo mechanisms. Every DEF entry has a named test/BR; institution-dependent semantics remain unresolved.
