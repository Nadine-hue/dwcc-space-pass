# Prototype mechanisms to production services

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

| Feature | Current mechanism | Required target behavior | Source |
| --- | --- | --- | --- |
| Login/roles | Starts demo-0; Login suffix/length only; Preview role switch | Actual account authentication/session and assigned role Dashboard; no demo selector/shortcut | SpacePass.enterRole; PublicPages.submit |
| Registration/verification/recovery | Navigation and success text, no account/email | Student registration across eight departments, real uniqueness/hash/verification/password broker | PublicPages |
| Personnel/profile/password | Local array edits; simulated resets/current-password change | Real one-role accounts, assignment invariant, permitted profile edits, real recovery/password check | AdminPage;AccountSettings |
| Signature settings | Image dataURL localStorage <=250KiB | Private signature versions; historical action evidence immutable; upload type/size/content validation | AccountSettings |
| Submission/electronic approval | Any password+consent, local Approval map/status | Reauthenticate actual account, check current stage/version, persist consent/per-document signed hashes and atomic audit/status | SignDialog;saveRequest;confirmApproval |
| Scheduling/inventory | Array interval/stock calculation, no concurrency | Exact selected conflict/stock rules with durable MySQL transactions/resource locks/current rechecks | conflict;stock;RequestForm |
| Release/return/incidents | Cumulative item edits; separate local incident write | Owner/status/remainder checks, append movements and atomic incident/unavailable/completion | ReleaseReturn |
| Requests/linked files | Local parent/child copies and iframe dataURLs | Canonical allocation, separate document/version identities, private authorized attachments | saveRequest/updateRecord/RequestDetail |
| Notifications/reminders | Local arrays, seeded3/2/1day examples, disconnected push | Persist account-scoped read state and after-commit status notifications; provider/deadline decision ISS-018 | markRead/seedState |
| Google/Firebase | Preference/disconnected copy, no API/SDK | Do not claim connection/delivery; configure approved providers securely only after integration clarification | SystemSettings/calendar/Profile |
| Reports | Local filters/charts/BlobCSV/windowprint | Same current interface/filters on scoped real data; browser print acceptable, not forced PDF SDK | Reports/downloadCsv/printDocument |
| Audit/settings | Mutable local logs/strings | Server actor/time append-only audit; authorized real settings/preferences, no secrets public | mutate/AdminPage |
| Testing controls/data | Banners/Preview role/state selectors/sample accounts/events | Exclude from production controls; isolated test fixtures only, real empty/loading/error UI | SpacePass shell;seedState |

Prototype DemoState storage key `dwcc-space-pass-role-prototype-v1`; legacy unmounted key `space-pass-requests` stays reference-only. No application fetch/API/database/session exists. Page/user/modal/filter state memory-only, saved requests/resources/users persist locally but not shared or secure. Source shape validation shallow and storage quota/filedataURLs unreliable. Do not blindly import private browser uploads or sample identities into production. No credentials copied by the handoff. Option A selects workflow features, never fake credential checks or browser storage as backend architecture.
