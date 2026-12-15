# GDA — documentation and requirements reviewer

## What the system is solving

DWCC Space Pass records who wants a college facility or equipment, when it is needed, who must review it, and what actually happened to borrowed items. This replaces fragmented manual coordination with a searchable request history, schedule checks, evidence records, and accountable stock movements. The implemented request types are Facility and Equipment in the current [request policy](../../app/Policies/RequestPolicy.php#L15) and [routes](../../routes/web.php#L52). The older [Option A handoff](../../reference/developer-handoff/CURRENT_SYSTEM_REQUIREMENTS.md#L13) describes the broader intended scope; the [Service removal migration](../../database/migrations/2026_11_29_000008_remove_service_request_support.php) is a later implementation decision and must take priority when describing the running system.

## Objectives, scope, limits

Objectives supported in code: authenticated Student/Adviser requests; validated schedule and stock; exact route generation; protected reviewer decisions; digital evidence and history; equipment custody; scoped monitoring and reports. Sources: [authentication](../../app/Http/Controllers/AuthController.php#L21), [workflow](../../app/Services/RequestWorkflowService.php#L16), [availability](../../app/Services/AvailabilityService.php), [approval](../../app/Services/RequestApprovalService.php), [custody](../../app/Services/EquipmentAccountabilityService.php), [reports](../../app/Services/ReservationReportService.php). The scope includes eight seeded departments, 11 role codes and five offices ([seeder](../../database/seeders/ReferenceDataSeeder.php#L13)). Access still depends on active verified users and staffing; a seeded role is not proof that an office has an eligible reviewer.

Limitations: no supported Service submission flow; no external email/push delivery assurance; no external calendar synchronization; browser print rather than server PDF; no approved legal equivalence or retention policy for electronic signature images; no automated repair/recovery/liability process; no defined Facility completion authority; original institutional paper layouts not supplied. The [Phase 10A report](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L17) states authenticated owner browser and print acceptance remain pending. Historical [unresolved handoff](../../reference/developer-handoff/32_UNRESOLVED_REQUIREMENTS.md) must be read as an issue catalog, not a current defect list.

## Current architecture diagram

```mermaid
flowchart TD
  U[Guest / requester / reviewer / admin] --> R[web.php routes]
  R --> M[auth, active, verified, role middleware]
  M --> C[Controller + Form Request]
  C --> P[record policy]
  C --> S[workflow / availability / approval / custody services]
  S --> DB[(MySQL application tables)]
  C --> V[Blade + Vite]
  V --> U
```

See [web.php](../../routes/web.php#L28), [middleware registration](../../bootstrap/app.php), [RequestPolicy](../../app/Policies/RequestPolicy.php#L15), and [composer.json](../../composer.json#L8). In the defense, explain that middleware checks broad access before controller actions, policies check a particular record, and services enforce the business rule inside a database transaction.

## Workflow diagram

```mermaid
flowchart LR
  Requester[Student or Adviser] --> Draft[Draft / signed submit]
  Draft --> Route[Generated review route]
  Route --> Review[Department and owner reviews]
  Review --> VPA[VPA final Facility review]
  Review --> Decision[Rejected item: requester Continue/Cancel]
  Decision -->|Continue| Route
  VPA --> Custody[Approved / optional equipment custody]
  Review --> Appeal[Rejection / appeal / revision]
  Custody --> History[Events, documents, reports]
```

The diagram summarizes [RequestWorkflowService](../../app/Services/RequestWorkflowService.php#L16), [RequesterDecisionService](../../app/Services/RequesterDecisionService.php), [RequestLifecycleService](../../app/Services/RequestLifecycleService.php#L26), and [EquipmentAccountabilityService](../../app/Services/EquipmentAccountabilityService.php). It does not mean every request visits VPA: standalone Equipment uses owner reviews only ([workflow](../../app/Services/RequestWorkflowService.php#L28)).

## Documentation-to-code reconciliation

| Documentation statement | Current evidence and how to present it |
|---|---|
| [Handoff overview](../../reference/developer-handoff/CURRENT_SYSTEM_REQUIREMENTS.md#L13) says Facility, Equipment and Service | Current [policy](../../app/Policies/RequestPolicy.php#L15) permits Facility and Equipment; [migration](../../database/migrations/2026_11_29_000008_remove_service_request_support.php) removes Service schema. Service is historical/proposed, not a current working feature. |
| [Handoff database requirements](../../reference/developer-handoff/DATABASE_REQUIREMENTS.md#L9) call the schema provisional | The repository has applied migrations and a current MySQL schema, catalogued in [Lance's reviewer](02_DATABASE_REVIEWER_LANCE.md). Use live schema for implemented facts; keep unresolved institutional policy separate. |
| [Phase 9/10 report](../implementation/PHASE_09_10_COMPLETION_REPORT.md#L7) says four requester-choice scenarios still await manual verification | Later [progress](../DEVELOPMENT_PROGRESS.md#L5) reports owner 8/8 acceptance. Do not erase the dated older statement; say what the later owner report covers and that this audit did not reproduce it. |
| [Phase 10A report](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L23) reports guest browser checks | It also says authenticated browser and physical print acceptance remain pending. Do not claim comprehensive UI parity. |
| [Reference source](../../reference/developer-handoff/source-reference/) contains a React prototype | Runtime is [Laravel routes](../../routes/web.php#L28), [Blade](../../resources/views/) and [Vite](../../package.json#L10); prototype sample state is historical only. |

## How GDA should answer scope questions

Use four labels: **implemented in code**, **verified in the current audit**, **historically reported/accepted**, and **pending**. Cite a current source line for behavior, the audit date for live DB observations, and the exact report date for prior tests. Do not call a role or table “approved by the institution” simply because it exists in code. The [decision log](../../reference/developer-handoff/REQUIREMENTS_DECISION_LOG.md#L11) records Option A and superseded scope restrictions; the [project decision log](../DECISION_LOG.md) and implementation reports explain later deviations.

## Acceptance evidence

The [Phase 8 report](../implementation/PHASE_08_IMPLEMENTATION_REPORT.md#L3) reports 54/54 owner checks; [progress](../DEVELOPMENT_PROGRESS.md#L5) records owner 8/8 final manual scenarios; [Phase 10A report](../implementation/PHASE_10A_UI_REFINEMENT_REPORT.md#L29) records 180 tests and 1,687 assertions in a prior isolated run. None were rerun for this read-only review. The [test guard](../../tests/TestCase.php#L17) requires the isolated MySQL testing database. For defense, show the test files and quote the reports as historical evidence; do not say the application database was reset or tested destructively.
