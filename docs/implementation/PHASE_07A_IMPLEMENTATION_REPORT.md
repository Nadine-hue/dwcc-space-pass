# Phase 7A implementation report — pending owner manual acceptance

> Historical report: the Phase 7A statement below excluding students from signature enrollment is superseded by the latest owner decision. Students may now enroll and replace only their own electronic-signature image for existing requester workflows; enrollment does not confer reviewer approval authority. The report's original delivery/verification history is retained unchanged.

## Recovered work and scope

The interrupted working tree contained partial independent work for signature image enrollment, form rendering, and submission review, plus previously accepted Phase 8A/9/10 work. Integration was completed in place; no changes were discarded. Existing `signature_versions`, `attachments`, and `approval_action_documents.signature_version_id` supplied the required schema. No migration or application-database write was performed for Phase 7A.

## Delivered

- Authorized reviewer roles can upload or replace their own PNG/JPEG image (maximum 2 MiB) from **My profile**, after current-password verification and explicit storage consent. The upload is decoded and re-encoded, stored on the private local disk, SHA-256 checked on access, and versioned. Older images and approval references remain intact. Students and administrators cannot enroll through this action.
- Approval continues to require the current password, explicit document/action consent, current stage and version checks, and transaction/idempotency safeguards. Each per-document evidence row now binds the reviewer's active image version when present. Legacy consent evidence without an image remains readable; no image is fabricated or attached retroactively.
- Submitted Facility, Equipment, and linked Equipment snapshot versions have a protected, printable HTML form. The form shows reference, requester, department, purpose, schedule, resource IDs and current catalog/office labels, supporting-document references, the current approval route, version/hash, evidence reference, and only that version's authenticated approval evidence with reviewer, role, action, stage, round, time, consent and image when bound. Historical snapshots are hash checked before rendering. The browser print dialog supports printing and Save as PDF.
- The request editor has a **Review and Submit** preview of entered values and selected equipment before submission. The server revalidates submitted input. The request details page exposes current and historical form versions. Phase 8A Continue creates new snapshots and a fresh approval round while rejected equipment is excluded from the new linked snapshot; old evidence stays on old versions.

## Verification

The testing connection script verified the effective MySQL connection was `dwcc_space_pass_testing` and cross-database denial. Final focused Phase 7A/8A binding, image, form and revision tests passed **11 tests / 98 assertions**. The final full isolated suite passed **176 tests / 1,633 assertions**. PHP lint of modified Phase 7A PHP files, JavaScript syntax, Blade compilation, Vite production build (`npm.cmd run build`), and `git diff --check` passed. PowerShell blocks `npm.ps1`; `npm.cmd` succeeds. The read-only application baseline after testing reports the same counts as the pre-change baseline and the same 11-file request-document fingerprint (`8911ba86ce1394f2b20922ca0eeb42a75b8a0b55b43bd8e34550045de3674360`).

## Limits requiring owner or institutional input

- Original institutional paper form templates are unavailable (ISS-011). Field data and workflow evidence are implemented, but exact institutional layout cannot be verified.
- Linked Equipment snapshots store parent reference and equipment/schedule, but not a historical copy of the parent title/purpose or historical resource names. Open the associated Facility version for parent details. Catalog labels on print are explicitly current labels. A future approved schema/policy decision is needed for fully self-contained historical labels.
- Image-free authenticated consent remains possible because the institutional missing-image rule is unresolved. An uploaded image is a visual accompaniment to authenticated electronic approval evidence, not proof of a handwritten signature or a certificate-based cryptographic digital signature. Legal acceptance, retention and exact print placement are unresolved.
- Phase 7A browser-level visual and print acceptance awaits the owner. The previously reported 8/8 Phase 8A/9/10 final manual scenarios remain accepted; this Phase 7A work does not reopen them. No legal or institutional compliance claim is made.

No migration, database reset, stage, commit, push, or Phase 11 finalization occurred.
