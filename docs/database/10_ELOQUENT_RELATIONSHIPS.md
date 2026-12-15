# Eloquent Relationship Plan

## Core models

`Department` hasMany `users`, `personnelAssignments`, and `requests`. `Role` hasMany `users` and `personnelAssignments`. `Office` hasMany `users` and `resources`. `User` belongsTo `role`, nullable `department`/`office`, and hasMany requests, assignments, approval actions, notifications, settings, and audit events.

`Resource` belongsTo `office` and hasMany unavailability rows, request items, incidents, and schedule blocks. `Request` belongsTo requester, department, optional facility/service resource, and optional parent request; it hasMany items, documents, approvals, actions, appeals, notifications, and events.

## Evidence and inventory

`RequestDocument` belongsTo request and hasMany versions. `DocumentVersion` belongsTo document and creator and hasMany attachments/action-document bindings. `SignatureVersion` belongsTo user and optional attachment. `ApprovalAction` belongsTo request/actor and hasMany action documents and approvals. `RequestApproval` belongsTo request/action/role/actor. `workflow_round` and `revision_number` are required to match the request and action in the approval service; `optimistic_version` is not used as approval identity.

`RequestItem` belongsTo request/resource and hasMany movements/incidents. `EquipmentMovement` belongsTo item/resource/actor. `EquipmentIncident` belongsTo request/item/resource/movement/reporter.

## Implementation guidance

Use explicit `$fillable` lists or guarded models, casts for JSON/booleans/datetimes, Laravel's native `DatabaseNotification` model/channel, and route-model policies. Do not expose unrestricted nested relationship loading. Domain services should issue `lockForUpdate()` in a deterministic resource/request order before recalculating availability or writing approvals/movements.
