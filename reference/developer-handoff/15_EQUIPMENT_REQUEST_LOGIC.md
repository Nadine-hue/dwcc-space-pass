# Equipment, service allocation and physical accountability

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

EquipmentPicker lists active Equipment, searchable name/category and filterable by managing office; hidden selected office items remain selected. Quantity min0/maxavailable/step1 UI; positive quantities retained. Validate at least one Equipment item, active resource and period stock upper bound; add explicit positive integer validation server-side. Equipment location optional, dates are pickup/expected-return, no standalone LOI. Multiple owners allowed; independent reviews. Service select lists active Services; no physical stock. Source Service overlap blocks any same-service overlapping request except Rejected/Cancelled/Completed; this includes hidden Draft/Expired/Revoked states and differs from Facility. Preserve as evidence, resolve DEF-009 before altering statuses. No generic resource-owner substitution.

Canonical requests exclude parentId children. Physical outstanding quantities from legacy release movements remain counted across all statuses/dates. Standalone Equipment holds reserve requested quantities for Submitted/Pending Approval and unaccounted approved quantities for Approved; active linked Equipment also reserves while its Facility parent is Awaiting Requester Decision, only through the scheduled end boundary. Date-specific reservations use strict interval overlap; unscoped resource inventory totals reservations across dates except an expired Awaiting linked hold. available=max(0,total-unavailable-borrowed-reserved). The owner-approved Batch 3 return-only clarification supersedes older release-screen requirements: approved quantities are accounted through return, loss, or authorized never-collected reconciliation without fabricating release/custody records. Keep legacy release handling and historical movements for compatibility. Good or usable-damaged returns reduce the outstanding approved quantity without increasing unavailable stock; lost or unusable-damaged outcomes increase unavailable stock. Recovery of a lost item adjusts unavailable stock according to recorded inspection condition; broader institutional repair/recovery and stock-restoration policy remains unresolved. Cancel/revoke/expiry free unissued holds, never erase issued physical balances. No parent/child double count.

Resource manager owns every mutable item; total cannot drop below borrowed+reserved+unavailable; referenced/history Equipment cannot be removed, deactivate instead. Facility activate/availability toggle and capacity exist. Services are scheduled, not stock. Managing offices use return/inspection and overdue views for approved equipment; no operational release route is active. Return/loss/never-collected quantity cannot exceed approved outstanding quantity. Standalone Equipment may complete when all approved quantities are accounted through return, loss, or authorized never-collected reconciliation; unresolved incidents may remain visible and continue to restrict inventory. Facility does not auto-complete from linked returns. Record incidents responsible person/time/quantity/details and no fines/payments. The current lost-item recovery flow records inspection condition and adjusts unavailable stock accordingly; broader institutional repair/recovery policy remains unresolved. Fix counter discrepancies and use atomic movements/incidents/resource updates; do not hide corrupted negatives with a clamp alone.

## Server implementation

Lock all involved equipment and request rows in a deterministic order, re-read current physical balances and exact period reservations, validate positive integer quantities and active resource ownership, and commit all items or none. Do not count linked child copies. Without period the management view aggregates all reservations across dates; preserve that conservative source measure rather than silently switching to peak-per-period. Late/unreturned physical units continue to reduce availability even for future periods and after request cancellation/revocation. Service has its own schedule predicate and no stock.

Release and return record responsible real account/time/condition/remarks, check latest Approved status/remainder and enforce idempotency. Movement+incident+unavailable+request-completion writes must be atomic. Keep lost quantities distinct from returned and from actual borrower balance. No repair/replacement/loss-close workflow is invented; ISS-014 unresolved. No fines/payments entities or actions. Management total reduction and deletion checks must recheck under lock, not rely on displayed counts. Current seed quantities are examples, not a deployment stock audit.

Source `src/space-pass-model.ts:203–212`

```tsx
export function stock(resource: Resource, requests: RecordRequest[], start?: string, end?: string) {
  const canonical = requests.filter(request => !request.parentId);
  const borrowed = canonical.flatMap(request => request.items.filter(item => item.resourceId === resource.id))
    .reduce((total, item) => total + item.released - item.returned - (item.lost || 0), 0);
  const relevant = canonical.filter(request => ['Submitted', 'Pending Approval', 'Approved'].includes(request.status)
    && (!start || !end || request.start < end && request.end > start));
  const reserved = relevant.flatMap(request => request.items.filter(item => item.resourceId === resource.id))
    .reduce((total, item) => total + Math.max(0, item.quantity - item.released), 0);
  return { borrowed, reserved, available: Math.max(0, resource.total - resource.unavailable - borrowed - reserved) };
}
```

## Exact current catalog (source seed quantities, not certified physical counts)

| ID | Name | Owner | Kind/category | Total | Capacity | Unavailable/active |
| --- | --- | --- | --- | --- | --- | --- |
| facility-COMLAB-0 | COMLAB 1 | COMLAB | Facility / Laboratory | 1 | 40 | 0 / True |
| facility-COMLAB-1 | COMLAB 2 | COMLAB | Facility / Laboratory | 1 | 40 | 0 / True |
| facility-COMLAB-2 | COMLAB 3 | COMLAB | Facility / Laboratory | 1 | 35 | 0 / True |
| facility-COMLAB-3 | M-310 | COMLAB | Facility / Laboratory | 1 | 50 | 0 / True |
| facility-ISSO-0 | Audio-Visual Room (AVR) | ISSO | Facility / Activity Space | 1 | 100 | 0 / True |
| facility-ISSO-1 | Gymnasium (GYM) | ISSO | Facility / Activity Space | 1 | 500 | 0 / True |
| equipment-COMLAB-0 | Arduino Kits | COMLAB | Equipment / Computer accessories | 20 | — | 0 / True |
| equipment-COMLAB-1 | Keyboard | COMLAB | Equipment / Computer accessories | 40 | — | 0 / True |
| equipment-COMLAB-2 | Mouse | COMLAB | Equipment / Computer accessories | 40 | — | 0 / True |
| equipment-COMLAB-3 | Mousepad | COMLAB | Equipment / Computer accessories | 40 | — | 0 / True |
| equipment-COMLAB-4 | Webcam | COMLAB | Equipment / Computer accessories | 12 | — | 0 / True |
| equipment-COMLAB-5 | Extension Cord | COMLAB | Equipment / Computer accessories | 10 | — | 0 / True |
| equipment-ISSO-0 | Speaker | ISSO | Equipment / Audio / visual | 8 | — | 0 / True |
| equipment-ISSO-1 | Subwoofer | ISSO | Equipment / Audio / visual | 4 | — | 0 / True |
| equipment-ISSO-2 | Microphone | ISSO | Equipment / Audio / visual | 12 | — | 0 / True |
| equipment-ISSO-3 | Speaker Stand | ISSO | Equipment / Audio / visual | 8 | — | 0 / True |
| equipment-ISSO-4 | Mixer | ISSO | Equipment / Audio / visual | 3 | — | 0 / True |
| equipment-ISSO-5 | XLR Cable | ISSO | Equipment / Audio / visual | 20 | — | 0 / True |
| equipment-ISSO-6 | Audio Cable | ISSO | Equipment / Audio / visual | 15 | — | 0 / True |
| equipment-ISSO-7 | PL Cable | ISSO | Equipment / Audio / visual | 15 | — | 0 / True |
| equipment-ISSO-8 | Mic Stand | ISSO | Equipment / Audio / visual | 10 | — | 0 / True |
| equipment-ISSO-9 | Extension Cable | ISSO | Equipment / Audio / visual | 15 | — | 0 / True |
| equipment-ISSO-10 | Big Projector | ISSO | Equipment / Audio / visual | 2 | — | 0 / True |
| equipment-Properties Personnel-0 | Small Projector | Properties Personnel | Equipment / Audio / visual | 5 | — | 0 / True |
| equipment-GS Supervisor-0 | Chairs | GS Supervisor | Equipment / Furniture & ventilation | 300 | — | 0 / True |
| equipment-GS Supervisor-1 | Long Table | GS Supervisor | Equipment / Furniture & ventilation | 30 | — | 0 / True |
| equipment-GS Supervisor-2 | Round Table | GS Supervisor | Equipment / Furniture & ventilation | 20 | — | 0 / True |
| equipment-GS Supervisor-3 | Industrial Fan | GS Supervisor | Equipment / Furniture & ventilation | 12 | — | 0 / True |
| equipment-GS Supervisor-4 | Big Fan (Ceiling Fan) | GS Supervisor | Equipment / Furniture & ventilation | 8 | — | 0 / True |
| equipment-ISSO Lights and Sounds Personnel-0 | Sound | ISSO Lights and Sounds Personnel | Equipment / Audio / visual | 4 | — | 0 / True |
| equipment-ISSO Lights and Sounds Personnel-1 | Light | ISSO Lights and Sounds Personnel | Equipment / Audio / visual | 12 | — | 0 / True |
| equipment-ISSO Lights and Sounds Personnel-2 | LED Wall | ISSO Lights and Sounds Personnel | Equipment / Audio / visual | 2 | — | 0 / True |
| service-0 | Sound technical support | ISSO Lights and Sounds Personnel | Service / Technical service | 0 | — | 0 / True |
| service-1 | Light technical support | ISSO Lights and Sounds Personnel | Service / Technical service | 0 | — | 0 / True |
| service-2 | LED Wall technical support | ISSO Lights and Sounds Personnel | Service / Technical service | 0 | — | 0 / True |
