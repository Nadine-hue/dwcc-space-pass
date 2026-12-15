# Database Requirements Traceability

| Requirement/source | Design response |
|---|---|
| BR-001, BR-027 | departments, roles, users, personnel_assignments |
| BR-002–004, BR-025–026 | user role/department/office FKs; Laravel policies and scoped queries |
| BR-008–009 | request intervals, facility resource FK, indexed status/period queries |
| BR-010, BR-014–015 | request documents, versions, attachments, parent request relation |
| BR-005–007 | approval actions, approvals, action documents, signature versions |
| BR-013, BR-021–023 | request items, movement ledger, incidents, unavailable quantities |
| BR-016–020 | request status, reason timestamps, request events, appeals |
| BR-024, BR-031 | schedule blocks, resource/request visibility policies |
| BR-029–030 | notifications, settings, query-based reports |
| BR-032–033 | users, settings, signature versions, approval reauthentication evidence |
| BR-035–036 | transactions, lock versions, idempotency keys, audit/events |
| BR-037–038 | immutable versions and provisional schema boundary |
| BR-039 | schema supports scoped data; UI/accessibility remains application work |
| DEF-001–014 | lock/version/ledger/audit/private attachment structures and explicit unresolved decisions |

The authoritative details remain in [CURRENT_SYSTEM_REQUIREMENTS.md](../../reference/developer-handoff/CURRENT_SYSTEM_REQUIREMENTS.md), [DATABASE_REQUIREMENTS.md](../../reference/developer-handoff/DATABASE_REQUIREMENTS.md), and [business-rules.json](../../reference/developer-handoff/business-rules.json).

## Individual business-rule coverage

| Rule | Database support |
|---|---|
| BR-001 | departments catalog |
| BR-002 | users/roles/departments; service policy |
| BR-003 | request visibility policy |
| BR-004 | requests/resources; requester policy |
| BR-005 | approval_actions/request_approvals/action_documents |
| BR-006 | stage_key/workflow service |
| BR-007 | approval decision/self-endorsement action |
| BR-008 | requests interval/status indexes |
| BR-009 | requests UTC interval plus campus timezone service |
| BR-010 | request_documents/document_versions/attachments |
| BR-011 | requests and resources typed validation |
| BR-012 | offices/resources |
| BR-013 | request_items/resources/movements |
| BR-014 | parent requests and exclusive child equipment items (historical canonical-parent wording superseded in Phase 6A) |
| BR-015 | optimistic_version/revision_number |
| BR-016 | request status/reason/events |
| BR-017 | action outcome/reason/event history |
| BR-018 | appeals and workflow rounds |
| BR-019 | revocation reason/action/event history |
| BR-020 | expired_at/request events/notifications |
| BR-021 | movement ledger and cumulative item quantities |
| BR-022 | incidents/unavailable quantity |
| BR-023 | resources and ledger reconciliation |
| BR-024 | schedule_blocks |
| BR-025 | department/office/request policy scopes |
| BR-026 | users active/verified/password fields |
| BR-027 | personnel_assignments |
| BR-028 | departments/users count query |
| BR-029 | native notifications/settings |
| BR-030 | derived report queries and audit scope |
| BR-031 | request/resource schedule queries |
| BR-032 | users/settings/password infrastructure |
| BR-033 | signature_versions/approval actions |
| BR-034 | resources/offices |
| BR-035 | all domain tables and Laravel persistence |
| BR-036 | idempotency_keys/versions/transactions |
| BR-037 | document/signature versions and hashes |
| BR-038 | this provisional schema boundary |
| BR-039 | scoped records support accessible UI |
| BR-040 | no legacy source table or behavior added |

## Individual defect coverage

| Defect | Correction/storage support |
|---|---|
| DEF-001 | lock/version plus final availability recheck |
| DEF-002 | revision/workflow round and immutable document bindings |
| DEF-003 | parent request context and exclusive child allocation |
| DEF-004 | movement ledger and derived outstanding calculation |
| DEF-005 | atomic movement/incident/resource transaction |
| DEF-006 | assignment history and locked active invariant |
| DEF-007 | outcome and request-event records |
| DEF-008 | UTC storage and campus-local service |
| DEF-009 | typed service status policy remains explicit |
| DEF-010 | expiry/completion timestamps and events |
| DEF-011 | derived metrics rather than stale counters |
| DEF-012 | resource/status query source |
| DEF-013 | persistent users, requests, and native notifications |
| DEF-014 | private attachments, hashes, MIME/size validation, and export service |
