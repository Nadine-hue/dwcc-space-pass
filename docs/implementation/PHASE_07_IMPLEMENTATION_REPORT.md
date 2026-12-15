# Phase 7 implementation report — electronic approvals and workflow execution

**Status: completed and accepted by the project owner.** Manual acceptance progressed from **22/28** initial checks, to **9/10** targeted retests, to **4/4** final UI verification checks. All identified Phase 7 manual acceptance issues are resolved. Phase 6C remains completed and accepted. Phase 7 uses the approved schema without a migration, dependency, or application-data change. No commit, push, or Phase 8 work was performed.

## Final feedback presentation correction

- Rejected and Returned for Revision requests now place a prominent feedback panel immediately below the request status and details. Rejected feedback uses a red warning treatment; returned feedback uses amber. Both show the recorded reason, reviewer name, role, and decision timestamp with dedicated spacing.
- Eligible returned requests show a prominent **Edit and Resubmit Request** action through the existing policy-protected edit route. Rejected requests never show that action.
- Request history is now a readable timeline with timestamps, human labels, reviewer identity, and outcome indicators. Labels include Request Submitted, Approved by the recorded role, Returned for Revision, and Request Rejected. Reviewer reasons appear in a separate quoted block instead of being merged into event labels.
- The timeline continues to use all persisted request events, so earlier decisions and feedback remain visible after resubmission. Existing document-version and decision storage was unchanged.

## Final targeted acceptance corrections

- Approval visibility now follows the immutable workflow snapshot. A reviewer can access an approval queue result, reviewer detail URL, request detail URL, or private document only while eligible for the active stage or after recording a decision. Alternative and parallel stages expose the request to all simultaneously eligible reviewers. Future reviewers receive a server-side 403 and the request is absent from queue search and approval dashboard data. Requesters retain their own records and complete tracking; administrators retain read-only monitoring and cannot decide; calendar title visibility and independent office resource dashboards retain their prior operational scopes.
- Rejection was already transactionally recording the supplied reason, actor, role, time, immutable approval action, request approval, request event, audit event, Rejected status, and hold release. The browser defect was requester presentation: the requester detail page displayed returned feedback but had no corresponding rejection decision card. Rejected and returned requests now show the recorded reason, reviewer, role, timestamp, revision, and workflow round. Returned requests also place the Edit and resubmit action beside that feedback and explain preserved history.
- ISSO Academic was verified as a single `department_either` alternative stage. Adviser and Dean can both see and act while that stage is current; the first valid approval completes it, and the other cannot see or approve it afterward unless they previously participated. COMLAB Academic remains VPAA then Adviser then Dean, and ISSO NonAcademic remains Dean only. No workflow rewrite was needed.

## Delivered behavior

- The approval queue separates actionable requests from visible history and supports search and request filters. Review pages show requester, department, classification, schedule, equipment, private document actions, route progress, decision history, and the current review stage. Role navigation and dashboard entry points lead to the real queue.
- The existing immutable submission route snapshot drives decisions. ISSO Academic follows VPAA → Adviser **or** Dean → other linked owners → ISSO → VPA. ISSO NonAcademic follows Dean → other linked owners → ISSO → VPA. COMLAB Academic follows VPAA → Adviser → Dean → other linked owners → COMLAB → VPA. COMLAB NonAcademic omits VPAA. Standalone Equipment requires each unique owning office within one parallel stage. The facility office reviews its own linked equipment at its office stage; linked equipment has no independent route.
- Each approval rechecks the current actor, stage, route ownership, request version, document version IDs, password, explicit consent, document integrity, live fields against submitted snapshots, and reservation availability under transaction and resource locks. Departmental assignments must still be active. Inactive, unverified, reassigned, future-stage, duplicate, and unauthorized actors cannot decide. Final approval marks parent and active linked child Approved atomically.
- Reject and Return for Revision require an eight-character reason, record actor and role in `request_approvals` plus immutable action/event/audit history, change status atomically, and release unissued holds through the existing status-based availability rules. Earlier approval/document evidence remains intact.
- An assigned Adviser submitting an eligible Facility request supplies separate explicit endorsement consent and their current password. The endorsement is recorded in the same submission transaction and current revision/round, without skipping VPAA, Dean, owner, or VPA stages. A previously submitted request is never backfilled with assumed consent.
- The requester may edit Returned for Revision and pre-approval Submitted/Pending requests. Updates require the displayed optimistic version, locked eligibility, availability validation, and canonical parent/child handling. A revision starts a new revision number and workflow round; resubmission creates new main/linked snapshots and a fresh route. Old actions cannot satisfy the new round. Historical zero-item linked children are retained but excluded from the active allocation and review display.

## Electronic evidence and security boundary

This phase uses **authenticated electronic consent evidence**, not a fabricated handwritten signature or certified digital-signature claim. `approval_actions` records the actor, action, stage, round, revision, password reauthentication time, consent text, request lock version, and idempotency key. `approval_action_documents` records the exact signed document-version IDs, SHA-256 hashes, signer name/role snapshots, and signing time. `request_approvals`, `request_events`, and `audit_events` preserve decisions and transitions. Rejection and return actions retain the reviewer and reason without marking a document signed. Approval signing scope follows the relevant stage; an office manager's consent records assigned linked resource IDs, names, quantities, and office snapshots, while the shared linked document remains one physical logical version.

`signature_versions` is an optional approved-schema table for signature-image versions. No image was invented or enrolled, so the nullable `signature_version_id` remains null. Institutional identity assurance, presentation, retention, legal acceptance, and signature-image policy remain unresolved under ISS-003/009/012/020. Student and non-endorsing Adviser submission remains a recorded authenticated session submission, without a separate password-confirmed submitter signature; this distinction must be resolved before claiming every submitted document is electronically signed.

Reviewer access is enforced on direct routes and document retrieval, not only in Blade. Private LOI/floor-plan files remain under the `local` disk, with the Phase 6C request/document authorization, hash checks, and controlled 403/404 responses. No public URL, filesystem path, plaintext password, or third-party provider was added. Approval decisions use the shared request → actor → linked child → resource lock order. Rejection and revision preserve history and status transitions within one transaction.

## Files changed

| Area | Files |
| --- | --- |
| Approval execution and HTTP | `app/Services/RequestApprovalService.php`, `app/Http/Controllers/ApprovalController.php`, `app/Http/Controllers/CalendarController.php`, `routes/web.php` |
| Revision, submission, policy, reservation guards | `app/Services/RequestDraftService.php`, `app/Services/RequestSubmissionService.php`, `app/Http/Controllers/RequestController.php`, `app/Http/Requests/UpdateRequestDraftRequest.php`, `app/Policies/RequestPolicy.php`, `app/Support/ReservationEditContext.php` |
| Queue, review, requester tracking, navigation | `resources/views/approvals/index.blade.php`, `resources/views/approvals/show.blade.php`, `resources/views/requests/form.blade.php`, `resources/views/requests/index.blade.php`, `resources/views/requests/show.blade.php`, `resources/views/components/sidebar.blade.php`, `resources/views/dashboard.blade.php`, `app/Services/DashboardDataService.php`, `app/Support/RoleNavigation.php`, `resources/css/app.css`, `resources/js/app.js` |
| Automated verification | `tests/Feature/Phase7ApprovalTest.php`, `tests/Feature/Phase7ApprovalConcurrencyTest.php`, `tests/Support/phase7_approval_worker.php`; updated Phase 4.1, 6B, and 6C tests for active-stage visibility, mandatory optimistic versions, and restored edit eligibility |
| Reporting | This report, `docs/DEVELOPMENT_PROGRESS.md`, and the provisional Phase 7 record in `reference/developer-handoff/REQUIREMENTS_DECISION_LOG.md` |

## Verification and preservation

The effective restricted MySQL testing connection, denial of application-database access by testing credentials, and fixture cleanup were verified with `scripts/phase6c_verify_testing_connection.php`. Only the main agent ran database tests. For this final UI correction, the focused Phase 7 rendering/regression run passed **12 tests / 232 assertions** and the complete sequential suite passed **133 tests / 1,279 assertions**. The preceding targeted run passed 12/220, Phase 7 bounded MySQL approval races passed 2/34, and the Phase 6C submission and Institutional Priority concurrency suite passed 4/94; these historical results remain unchanged. Existing Phase 6A, 6B, and 6C regressions passed in the new full run.

PHP syntax checks for the touched controller and test passed; `php artisan view:cache` compiled Blade; `npm run build` completed; and `git diff --check` passed. Vite repeated its pre-existing optional `fontaine` warning; no package was installed.

Read-only pre/post hashes matched for **all 26 tracked application database tables** and private request storage across the final full suite. The application still had **10 requests, 8 request documents, 10 document versions, 5 attachments, and 5 private files**. The private file aggregate SHA-256 remained `5f4465a929a94d1bef959d26f825fd92dac069babf1dbca758696202888ed827`. No application record, credential, schema, migration, or existing uploaded file was changed. The bounded Phase 7 worker directory check found no leftover `p7-*` test directory. Test fixtures used only `dwcc_space_pass_testing` and isolated test storage.

For the final targeted correction run, fresh pre/post fingerprints again matched across all 26 tables. The current application baseline remained **10 requests, 15 request documents, 20 document versions, 6 attachments, and 6 private request files**; private storage remained SHA-256 `bfee0ed51c349d6a839141341ae705729c633c8069c67ed830ba23e6cd48d435`. This newer baseline records owner activity that existed before these corrections; the earlier Phase 7 verification result above is retained as historical evidence.

Fresh fingerprints captured before and after this presentation-only correction also matched across all 26 tables. Owner retesting had added legitimate application history before work began, including 8 request approvals and 8 approval actions; those records remained unchanged. Private request storage remained 6 files with the same SHA-256 `bfee0ed51c349d6a839141341ae705729c633c8069c67ed830ba23e6cd48d435`.

## Remaining limits and future-phase boundaries

- Institutional signature-image/legal acceptance, identity assurance, consent retention, and exact approval-invalidation policy require owner decisions. The conservative interim rule starts a fresh workflow round after an eligible edit and never reuses old approvals.
- A historical linked child with all items removed stays as an inactive Draft record to preserve its prior document/event history. The active parent route and UI exclude it; a future lifecycle policy can clarify its archival status.
- The Phase 6C process-crash interval between file write and transaction compensation can leave an orphan private file; operational reconciliation remains necessary. No existing application file was automatically deleted.
- Notifications/provider delivery, equipment issuance/return, appeals, revocations, and other later-phase actions remain outstanding. Phase 8 requires separate authorization and was not started.

## Owner manual acceptance results

- Initial acceptance: **22/28 passed**.
- Targeted retest after workflow, authorization, rejection, alternative-stage, and revision corrections: **9/10 passed**.
- Final feedback presentation verification: **4/4 passed**.
- Final disposition: all previously identified manual acceptance issues are resolved and Phase 7 is accepted.
