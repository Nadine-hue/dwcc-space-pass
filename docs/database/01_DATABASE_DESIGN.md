# DWCC Space Pass — Proposed Database Design

Status: **PROVISIONAL — Phase 1 review only.** This document proposes a MySQL 8.0.30 design for Laravel 13. It does not authorize migrations or database execution.

## Architecture summary

The design uses one normalized resource catalog for facilities and equipment in the current supported scope. Requests are the workflow aggregate. A facility request may have one linked equipment child: the parent owns facility reservation context and shared workflow, while the child exclusively owns equipment allocation and movement history. Documents, document versions, signatures, approvals, movements, incidents, notifications, request events, and audit events are separate append-oriented records.

The proposal contains **25 business-domain tables** and **58 declared foreign-key constraints**. Laravel infrastructure tables are separate and described in the migration plan. Derived dashboard, calendar, availability, and report values remain queries rather than stored report snapshots.

## Confirmed behavior represented

- Eight departments, eleven roles, and five owner offices.
- Student/Adviser requesting; administrator management without approval authority.
- Exact source approval routes, parallel owner stages, Adviser self-endorsement, VPA final review, appeals, revisions, cancellations, revocations, and expiry.
- Strict facility overlap: `existing_start < proposed_end AND existing_end > proposed_start`.
- Hybrid inventory: physical borrowed balance is global; unissued reservation is date-overlap scoped.
- Return-only accountability for approved quantities, including return, lost, damaged, incident, and unavailable-stock accounting; preserve legacy release movement evidence without an operational release route.
- Private attachments, immutable document versions, signature versions, approval evidence, and audit history.
- Incomplete Drafts may omit submission fields; Laravel submission validation requires complete title, purpose, classification, schedule, resource, and document data.

## Provisional design choices

- BIGINT unsigned surrogate keys are used for internal records; public request references remain separate unique strings.
- Statuses, stages, resource kinds, and action types use VARCHAR plus application enums/constants rather than MySQL ENUM, allowing reviewed additions without destructive schema changes.
- UTC is stored for instants; `Asia/Manila` is the campus display and scheduling timezone.
- `requests.optimistic_version`, `revision_number`, and `workflow_round` are separate identities for concurrency, material edits, and approval cycles.
- Requester and approval actor snapshots are retained for historical evidence while foreign keys preserve the current identity relationship.
- The database stores evidence and invariants; Laravel services enforce workflow predicates, scoped visibility, conflict checks, and deterministic locking.

## Not approved by this proposal

Legal validity or retention of electronic signatures, external booking completeness, damaged-stock recovery, lost-item closure, facility completion, reminder deadlines, provider delivery, original paper templates, and branding/licensing acceptance remain unresolved.

## Review gate

Owner/database review is required before translating this proposal into migrations. No SQL in this phase has been executed.
