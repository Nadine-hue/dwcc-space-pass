# Phase 6C implementation report

Date: 2026-11-30. Starting checkpoint: `5056d96` (clean `main`). No commit or push was made.

**Status: completed and accepted by the project owner.** The initial browser review passed 27/30 checks. All 10 targeted document-handling retests passed after the Phase 6C corrections, resolving the three failed checks. The final automated suite passed 119 tests and 1,010 assertions; read-only checks confirmed preservation of the application database and private storage. Outstanding requirements below remain assigned to future phases.

## Final targeted corrections (2026-12-01)

Owner browser acceptance passed 27 of 30 checks. Facility submission, standalone/linked equipment, workflow/tracking, and security/regression checks were accepted. Three document UI checks failed. These corrections remain part of Phase 6C.

### Browser defect findings and corrections

1. **Saved LOI appeared to disappear:** The actual form was already multipart and the JavaScript did not replace or strip its submission. The save controller stored uploaded files in a database transaction. A fresh read-only application fingerprint found three private request files and three attachment rows after the owner's browser checks, supporting actual storage. The edit view showed only “Current version saved,” while the file input was correctly blank on reload; it did not show the saved filename. A browser-shaped multipart POST with `_method=PATCH` now verifies saving, reopening, preserving the LOI during an unrelated edit, and submitting with the saved LOI. The edit view now displays each current file's original name, type, size, version, View, and Download. Optional floor plans receive the same treatment. No file input is prefilled.
2. **No replacement action:** The upload input accepted another file, and the document service already appended versions, but the interface never identified this as replacement. The draft view now labels the control **Replace File** when a file exists and says an empty selection keeps the current file. Replacement still requires an authorized editable draft, validates before changing the current version, preserves historical files and versions, and participates in the draft transaction. An invalid replacement test confirms the original file, metadata, and draft fields remain intact.
3. **No submitted View/Download controls:** Submitted details linked the document title to download only; no separate, named actions or filename were visible. The details page now shows both actions, name, type, and size. View uses inline disposition; Download uses attachment disposition. Both use the same authorized private retrieval path, verify request/document ownership and current file integrity, and return controlled 403/404 responses for unauthorized, cross-request, missing, or corrupt files. Submitted documents have no replacement action.

Submission now verifies the current LOI and any included floor plan belong to the canonical Facility parent, have one valid private attachment with consistent version/path/MIME/size/hash metadata, exist physically, and match the recorded SHA-256. A failed check returns field validation before availability holds, workflow initialization, status changes, and submission events. Linked equipment continues to reference the parent's LOI; no second upload is made. Draft deletion safeguards and after-commit attachment cleanup remain in place.

### Final verification

| Check | Result |
| --- | --- |
| Focused Phase 6C submission and concurrency | 21 tests / 232 assertions passed |
| Existing Phase 6A and 6B regressions | 43 tests / 379 assertions passed |
| Full isolated suite | 119 tests / 1,010 assertions passed |
| Institutional booking versus ordinary Facility submission | Real MySQL two-worker race: first booking succeeded, competing submission returned `facility_resource_id` availability conflict; request stayed Draft with no submission event or idempotency key. Adjacent booking succeeded. Workers bounded and joined. |
| PHP syntax / Blade / Vite / Git diff | 90 PHP files linted; Blade cache and Vite build passed; `git diff --check` passed. Vite repeated its existing optional `fontaine` warning. |
| Application database and private storage | Fresh read-only pre/post fingerprints matched for every tracked table and private request files. Counts remained 8 requests, 5 documents, 3 attachments, 3 private files. Testing connection and cross-database denial guard passed. No application data, uploaded file, schema, migration, credential, or dependency was changed. |

Correction files: `app/Http/Controllers/RequestController.php`, `app/Services/RequestDocumentService.php`, `app/Services/RequestSubmissionService.php`, `resources/views/requests/form.blade.php`, `resources/views/requests/show.blade.php`, `resources/css/app.css`, `routes/web.php`, `tests/Feature/Phase6CSubmissionTest.php`, `tests/Feature/Phase6CSubmissionConcurrencyTest.php`, `tests/Support/phase6c_submission_worker.php`, and this report plus `docs/DEVELOPMENT_PROGRESS.md`. No schema changes, installs, commits, or pushes.

Owner browser retest: all 10 targeted document-handling checks passed. These covered the saved LOI, optional floor plan, reopening and preservation, replacement, submission with a saved LOI, View/Download on draft and submitted pages, and document access controls. Authenticated browser verification was performed by the owner; the agent did not independently perform an authenticated browser session.

Remaining limitation: a process crash between writing a private file and transaction compensation can leave an orphan file. Operational reconciliation remains necessary; no existing application file was automatically deleted. Institutional document retention/acceptance rules and Phase 7 signature, approval, and post-submission editing decisions remain open. This correction adds no Phase 7 action.

## Scope and implementation

Phase 6C adds final Facility and standalone Equipment submission from new or saved drafts. A Facility submission can activate one linked Equipment child. Server validation distinguishes incomplete draft saving from final submission. The requester, role, and department come from a fresh locked account row, and submitted requests can no longer be edited or deleted through draft endpoints. A form version protects browser edits from stale tabs.

The submission transaction locks the canonical request and selected resource rows, checks current account and draft state, reuses `AvailabilityService`, initializes an ordered route snapshot, changes parent/child status to `Pending Approval`, and writes request events, audit evidence, and an actor-scoped idempotency record. Facility and Equipment holds follow the existing blocking statuses; submission does not change physical stock or create equipment movements. Repeated identical submissions return the existing request; a changed payload with the same key is rejected. A failed step rolls back the database transaction.

The route snapshot is stored in the existing `request_events.details` JSON because the approved schema has no workflow-stage table. It records sequential, alternative, and parallel stages with current stage and reviewer requirements. Current active Adviser/Dean assignments are resolved by the requester's department. Current office manager roles come from selected resource ownership. Missing required reviewers fail closed. No approval action, signature, or invented reviewer is recorded. Adviser Facility self-endorsement remains pending Phase 7 consent/signature functionality; its route stage is retained and is **not** silently marked complete.

Facility LOI and optional floor plan uploads accept PDF, PNG, or JPEG up to 1 MiB. The server checks upload success, extension, detected content type, PDF markers or image structure, and size. Files receive random names under the private `local` disk. A version and attachment row record hash, original display name, MIME, and size. Replacement appends a document version and keeps the previous file/version. Submission also records immutable main-form and linked-equipment content snapshots with SHA-256 hashes. The linked snapshot references the parent LOI document instead of copying its physical file. Authorized downloads check request visibility, document ownership, path prefix, existence, and hash. Newly written files are removed when the enclosing transaction fails; draft deletion removes only eligible unsent document records and schedules their physical files for deletion after commit.

## Implementation matrix

| Component | Implementation status | Automated verification | Browser verification | Remaining limitations |
| --- | --- | --- | --- | --- |
| Facility submission | Completed | Facility/linked flow and MySQL competing submissions | Owner: 6/6 passed | Requires configured reviewers and LOI |
| Standalone equipment submission | Completed | Direct submission, missing fields, authorization | Owner: 5/5 passed | No LOI requirement |
| Linked equipment submission | Completed | Parent/child status, stock, route and evidence checks | Owner: 4/4 passed | Child follows parent route |
| Document upload and validation | Completed and accepted | Multipart persistence, replacement, integrity and rollback tests | Owner: initial document checks 3/6; final targeted retests 10/10 | No institutional document acceptance policy |
| Private document storage and retrieval | Completed and accepted for Phase 6C | Private disk, authorized View/Download, unauthorized and missing/corrupt file tests | Owner: final targeted document retests 10/10 | A process crash between file write and transaction cleanup can leave an unreferenced file; operational reconciliation is still needed |
| Document versioning | Completed | Previous version retained; submitted content snapshots checked | Owner accepted Phase 6C | Signed-document invalidation policy belongs to later phases |
| Final availability verification | Completed | Stock conflict, two-worker Facility and Equipment races, Phase 6A regression | Owner accepted Phase 6C | External campus bookings remain outside the current registry |
| Reservation hold activation | Completed | Blocking statuses, unchanged physical stock and no movement checks | Owner accepted Phase 6C | No early hold timeout policy approved |
| Workflow initialization | Partial | Four Facility route shapes, alternative/parallel stages, office deduplication | Owner accepted Phase 6C scope | Adviser self-endorsement requires Phase 7 consent/signature evidence; current stage is an event snapshot |
| Request details and initial tracking | Completed | Rendered details and status tests | Owner accepted Phase 6C | No completed approval/signature dates are shown |
| Duplicate submission prevention | Completed | Retry, conflicting key and concurrent same-draft tests | Owner accepted Phase 6C | User interface button disable complements server checks |
| Audit and request events | Completed | Submission/status/workflow/document events and rollback checks | Owner accepted Phase 6C | No final notification delivery |

## Files

Created: `app/Services/RequestDocumentService.php`, `app/Services/RequestSubmissionService.php`, `app/Services/RequestWorkflowService.php`, `resources/views/requests/show.blade.php`, `scripts/phase6c_readonly_baseline.php`, `scripts/phase6c_verify_testing_connection.php`, `tests/Feature/Phase6CSubmissionTest.php`, `tests/Feature/Phase6CSubmissionConcurrencyTest.php`, `tests/Support/phase6c_submission_worker.php`, and this report.

Modified: `app/Http/Controllers/RequestController.php`, `app/Http/Requests/UpdateRequestDraftRequest.php`, `app/Policies/RequestPolicy.php`, `app/Services/AvailabilityService.php`, `app/Services/RequestDraftService.php`, `resources/css/app.css`, `resources/js/app.js`, `resources/views/requests/form.blade.php`, `resources/views/requests/index.blade.php`, `routes/web.php`, and `docs/DEVELOPMENT_PROGRESS.md`.

No migrations, schema, seeders, authentication credentials, or application records were changed. Laravel Boost was already in `composer.json`; no dependency install was needed. PHP 8.5.11, Composer 2.10.3, Laravel 13, MySQL 8.0.46, Blade and Vite 8.4.0 were verified.

## Original implementation verification and database safety (2026-11-30)

The test runner's pre-trait guard requires `APP_ENV=testing`, the MySQL driver, and an actual `SELECT DATABASE()` result of `dwcc_space_pass_testing`. A separate read-only check confirmed the restricted `dwcc_space_pass_testing` account cannot read `dwcc_space_pass.users`. MySQL worker tests used that account, bounded barriers, serial test execution, and scoped fixture cleanup. No database migration or seeder was executed against the application database.

| Command/check | Result |
| --- | --- |
| Focused Phase 6C submission | 15 tests / 99 assertions |
| Focused Phase 6C concurrency | 3 tests / 77 assertions |
| Phase 6B regression | 29 tests / 215 assertions |
| Phase 6A availability | 13 tests / 58 assertions |
| Phase 6A concurrency | 1 test / 106 assertions |
| Phase 5 resources | 16 tests / 125 assertions |
| Complete isolated suite | 116 tests / 954 assertions |
| PHP syntax | 90 PHP files passed |
| Blade compilation | Passed (`php artisan view:cache`) |
| Vite production build | Passed; existing optional `fontaine` warning only |
| Git diff whitespace check | Passed |
| Application database and storage | All table counts and SHA-256 fingerprints matched the fresh read-only pre-test baseline |

Application baseline before and after: users 11, personnel assignments 2, departments 8, roles 11, offices 5, resources 2, resource unavailability 1, requests 4, request items 1, schedule blocks 1, audit events 38, migrations 10. Request documents, document versions, attachments, approval actions, request approvals, request events, idempotency keys, and private request files remained at 0. The read-only script also compared every listed business table fingerprint, including account data, without printing credentials or private contents. Test worker processes were joined before the suite returned. The test-only fixture cleanup check passed.

## Remaining decisions and phase boundary

The agent did not perform authenticated Phase 6C browser acceptance. The owner later completed 30 checks and reported 27 passes and three document defects, corrected above. The original source allows owner edits to Submitted/Pending Approval requests before approval; those edits are blocked in this phase because a safe hold recheck and signed-document invalidation rule is unresolved (`ISS-012`, `ISS-013`, `ISS-020`). This policy boundary should be resolved before enabling post-submission editing. Missing/ambiguous department assignments also block the affected submission until the administrator resolves them. Institutional acceptance, retention, signature evidence, and process-crash orphan reconciliation remain open; no legal electronic signature validity is claimed. Current operating hours remain provisional. No Phase 7 approval action, electronic signature, rejection/revision, appeal, issuance/return, notification delivery, reporting, or deployment was implemented.

## Original manual browser acceptance checklist (completed across the initial review and targeted retests)

Use a non-production or appropriately backed-up local environment with configured active reviewers. Verify at desktop and narrow widths:

1. Student and Adviser can save incomplete Facility and Equipment drafts and reopen/delete eligible drafts.
2. Direct Facility submission requires title, purpose, classification, facility, valid period, and LOI. Optional floor plan and linked items persist. Check a conflict and missing reviewer message.
3. Direct standalone Equipment submission requires at least one positive quantity and valid pickup/return period, with no Facility LOI or four-day minimum.
4. After successful submission, confirm `Pending Approval` in My Requests, no Delete Draft action, correct details, document links, actual route/current stage, initial history, dashboard count, and calendar block.
5. Check unauthorized document URLs and other users' requests; verify no approval or signature is shown as completed.
6. Repeat Submit and refresh after the redirect; confirm one request and no duplicate hold.
7. Recheck compact date/time controls, equipment picker, keyboard access, monthly/weekly/daily calendars, and responsive layout against Phase 6B.

Local checks: use Laragon's PHP 8.5 and Composer from their installed paths, configure database credentials in local `.env` and `.env.testing` without committing them, ensure testing points to `dwcc_space_pass_testing`, run `php scripts/phase6c_verify_testing_connection.php`, then `php artisan test`. Use `php artisan view:cache` and `npm run build` for presentation checks. Do not run database tests unless the isolated account and actual database guard pass.
