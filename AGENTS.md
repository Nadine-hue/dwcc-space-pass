# DWCC Space Pass — Laravel project instructions

## Authority and scope

The owner selected Option A. Use this order of authority: latest owner decisions → current Make source and verified behavior → updated confirmed requirements → updated approved ERD/schema once supplied → handoff recommendations. Read `reference/developer-handoff/CURRENT_SYSTEM_REQUIREMENTS.md`, `reference/developer-handoff/REQUIREMENTS_DECISION_LOG.md`, `reference/developer-handoff/DATABASE_REQUIREMENTS.md`, `reference/developer-handoff/README.md`, and all detailed chapters and manifests in `reference/developer-handoff/`. The original Make source snapshot is in `reference/developer-handoff/source-reference/`.

The current eight departments, ten intended system roles, five owner offices, and all production-intended mounted features are in scope. The owner has approved complete VPAA removal in Phase 0: VPAA is not a requester, reviewer, assignable account role, or active workflow stage. VPA remains independent with its existing responsibilities; never transfer VPAA permissions to VPA. VPAA's signature is obtained manually before required documents are uploaded; the full upload redesign belongs to the later Request Management phase. Preserve original source snapshots as historical evidence, not current requirements. Do not substitute historical restrictions, alternate reviewers, or a generic approval hierarchy, and do not reintroduce superseded requirements.

## Analysis, approval, and phased implementation

Start with analysis only. Inspect the whole existing target Laravel repository, its actual PHP, Laravel, frontend, authentication, schema, and test configuration, the original Make source, and the complete handoff. Report versions, screen verification, UI/backend/database mapping, provisional schema, genuine unresolved issues, a plan, expected files, and dependencies. Wait for project owner implementation approval before implementation edits or installations. A missing target repository or updated ERD is an explicit input, not permission to invent an approved schema.

After approval, follow `reference/developer-handoff/33_IMPLEMENTATION_ROADMAP.md` phase by phase. All database entities, fields, constraints, and migrations remain provisional until the updated ERD/schema is reviewed. Reuse approved target structures and obtain the required database approval before implementing the schema.

## Laravel prerequisites and agent setup

Verify that PHP and Composer are available with `php -v` and `composer -V`. If either is unavailable, identify the operating system and, subject to owner approval before installation, use the appropriate original setup command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If a restarted shell is needed to continue, ask them to reopen the terminal and rerun their original prompt.

Before application changes, install Laravel Boost from the application root after obtaining the required owner approval for implementation and installation:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces its bootstrap instructions with application-specific guidelines. Read the root `AGENTS.md` again after installation and continue using the generated guidelines together with the applicable Option A instructions in this file; preserve those instructions if the installer changes this file.

## Current business rules

Students and Advisers request Facility, Equipment, or Service. Admin manages accounts, settings, and audit and can read all, but does not approve. Preserve active departmental Adviser/Dean assignment through User Management and current approved workflow behavior without an in-system VPAA stage: COMLAB Adviser then Dean; Academic ISSO Adviser OR Dean; NonAcademic ISSO Dean; other owners in parallel; office combined review; VPA final review; standalone owners only; and Lights/Sounds service. Applicable Adviser Facility self-endorsement is pre-recorded on signed non-Draft submission, not added as a new reviewer. Historical Make workflow references to VPAA are superseded by the owner's Phase 0 removal decision.

Preserve source conflict statuses and strict overlaps, the 4–7 day facility notice, canonical parent hybrid stock, the owner-approved Batch 3 return-only accountability workflow, partial return/loss/damage, appeals, revocations, cancellation, revision, tracking, notifications, and reports. Keep legacy release service handling and historical movement evidence, but do not expose an operational release route unless a newer owner decision approves it. Consult `reference/developer-handoff/16_ELECTRONIC_APPROVAL_AND_SIGNATURE_WORKFLOWS.md` and `reference/developer-handoff/32_UNRESOLVED_REQUIREMENTS.md` for exact conditions and genuine version, service, and completion gaps. Never silently copy known prototype defects or invent missing policies.

## UI fidelity and production replacement

Preserve `reference/developer-handoff/03_DESIGN_SYSTEM.md`, `reference/developer-handoff/04_LAYOUT_ARCHITECTURE.md`, `reference/developer-handoff/05_PAGE_SPECIFICATIONS.md`, `reference/developer-handoff/06_COMPONENT_LIBRARY.md`, design tokens, and assets under `reference/developer-handoff/`: Inter, custom 800px md breakpoint, green palette, shared spacing/radii, custom SVGs, calendar, and conditional states. The owner approved the Batch 4 integration branch's responsive top-navigation shell in place of the prior fixed 256px sidebar; this newer decision governs current UI implementation and is recorded in the requirements decision log. Keep historical sidebar specifications as source evidence only. Use shared Blade components and small JavaScript. Exclude demo banners, preview role selectors, Explore demo, and prototype state controls.

Replace any-password authentication/signing, hardcoded accounts/reservations/statistics, and localStorage/email/reset/push simulations with real services; do not treat simulations as production features. The legacy default App is unmounted; only shared exports are active. Do not delete source snapshots or original assets.

## Security, approvals, and data integrity

Use real Laravel sessions, password hashes and checks, verification and recovery, active-account enforcement, CSRF protection, record/action policies, scoped queries, fillable whitelists, escaped output, private validated files, and rate limits. Enforce GET and direct HTTP mutation restrictions, not merely Blade visibility.

Approval and signing require actual current-password verification, explicit action/document consent, the actor's own immutable signature/version evidence, current stage/version checks, and actor, role, time, document hashes, and audit evidence. Login does not imply a signature. Institutional legal, retention, invalidation, and missing-image policies remain unresolved where identified; do not claim secure legal validity without confirmation and tests.

Do not use destructive commands, `migrate:fresh`, resets, drops, truncation, deleted migrations or records, unjustified overwrites, or exposed secrets. Lock stable facility, resource, and request rows consistently inside transactions; recheck exact availability, stock, stage, and version; use deterministic ordering and idempotency; and make linked approval, movement, and history changes all-or-nothing. Send notifications after commit and do not falsely claim delivery or synchronization.

## Maintainability, verification, and reporting

Use maintainable Laravel MVC, Blade, Eloquent, Form Requests, Policies, Vite, and the existing target authentication/build architecture. Keep the implementation understandable for BSIT student developers; avoid unnecessary packages, SPA layers, and API abstractions.

Use `reference/developer-handoff/29_FUNCTIONAL_TEST_CASES.md`, `reference/developer-handoff/30_VISUAL_ACCEPTANCE_CRITERIA.md`, `reference/developer-handoff/31_REQUIREMENTS_TRACEABILITY_MATRIX.md`, the manifests, exact source handlers, and defect tests. Test persistence; roles and direct URL/HTTP bypasses; valid and invalid transitions; actual MySQL concurrency; signature tampering and versions; and keyboard, responsive, and visual parity. Capture matching screens, roles, states, and viewports. Do not claim pixel-perfect or backend completion without evidence.

Report created and modified files, assumptions, remaining blockers, actual commands and results, setup/run/testing instructions, and credential-free database configuration instructions. Escalate genuine current unresolved issues in `reference/developer-handoff/32_UNRESOLVED_REQUIREMENTS.md`, not superseded scope choices. Document every policy decision and unavoidable visual deviation.

---

## Multi-Agent Development and Execution Strategy

### Objective

Improve development efficiency without compromising security, correctness, maintainability, or the approved DWCC Space Pass requirements.

### Agent Coordination

The main agent acts as the project lead and is responsible for task delegation, architectural consistency, integration, final validation, and consolidated reporting.

Use specialized subagents when independent work can be performed in parallel:

- Backend Agent: Laravel, Eloquent, controllers, services, and business logic.
- Frontend Agent: Blade, CSS, JavaScript, responsive design, and Figma Make fidelity.
- Database Agent: MySQL, schema consistency, transactions, and data integrity.
- Testing and Security Agent: Automated tests, authentication, authorization, and security validation.
- Review Agent: Requirements compliance, code review, and documentation.

### Agent Allocation

- Minor corrections: Main agent alone or 1–2 subagents.
- Moderate development tasks: Up to 3 subagents.
- Complex development phases: Up to 4–5 subagents when justified.
- Do not spawn unnecessary agents.
- If subagents are unavailable, continue using the main agent.

### Execution Rules

1. Perform independent tasks in parallel whenever practical.
2. Assign clear file ownership before allowing parallel modifications.
3. Prevent multiple agents from modifying the same files simultaneously.
4. Coordinate changes to shared routes, models, migrations, services, and configuration files.
5. Use read-only subagents for independent code reviews when appropriate.
6. Read only the relevant handoff documents and implementation files required for the current task.
7. Reuse approved architectural decisions instead of repeatedly analyzing the entire system.
8. Preserve the latest approved requirements and professor-approved clarifications.
9. Do not introduce unnecessary dependencies or architectural changes.
10. Never expose credentials, passwords, verification tokens, or other secrets.
11. Never perform destructive operations against the application or validation databases.
12. Run destructive automated tests only against the verified isolated testing database.
13. Do not run concurrent destructive tests against the same testing database.
14. The main agent must review and integrate all subagent changes.
15. Run final validation after integration.
16. Avoid unnecessary repeated analysis, builds, and test executions.
17. Do not automatically commit or push Git changes.
18. Stop after completing the authorized development phase.

### Mandatory database safety guard

- Never execute destructive tests against the application database.
- Verify the effective Laravel database connection and `SELECT DATABASE()` result, not merely environment variables.
- Automated database tests must fail closed unless `APP_ENV=testing`, the MySQL driver is active, and the connected database is exactly `dwcc_space_pass_testing`.
- Never run concurrent database-resetting or database-mutating tests.
- Only the main agent may execute migrations and database tests; delegated agents may write tests but must not execute database-mutating tests independently.
- Create and verify a backup before significant schema changes.
- Stop immediately and report if unexpected database changes are detected.

### Reporting

Provide one concise consolidated completion report containing:

- Implemented changes.
- Files created or modified.
- Automated test results.
- Remaining issues or limitations.
- Required manual testing steps.
- Confirmation that project restrictions were followed.

Avoid lengthy duplicate reports from individual subagents.

### Priority

Correctness and security take precedence over execution speed. Use parallel development only when it provides a meaningful benefit.

These instructions supplement the existing project requirements and do not override existing security, database, architecture, or development-phase restrictions.

## Dedicated UI/UX contribution rules

This repository is the complete functional baseline for the dedicated UI/UX workstream. Keep every existing feature, route, role restriction, request payload, report calculation, and server-side behavior intact. Treat the existing Laravel implementation and approved requirements as authoritative; do not replace it with a frontend prototype or mock data.

### Changes Joana may make

- Visual styling, color, typography, spacing, alignment, iconography, responsive presentation, accessibility, and loading or empty-state appearance.
- Presentation-only Blade and JavaScript edits when all existing data bindings, selectors, event handlers, forms, route references, authorization conditions, and interactive behavior remain functionally equivalent.
- Approved visual assets and UI/UX design documentation.

### Protected implementation

Do not modify controllers, models, services, policies, middleware, form requests, route definitions, API contracts, authentication, authorization, approval or request workflows, availability calculations, report calculations, notifications, database configuration, migrations, seeders, factories, setup/startup scripts, environment safety guards, or functional tests. Do not weaken tests, remove controls, change form names/actions/methods, remove CSRF or validation rendering, change hidden values or payload structures, or bypass server restrictions through the interface.

The UI-only CI path policy rejects changes outside `resources/css/`, `resources/views/`, `resources/js/`, `public/images/`, `public/assets/`, and `docs/design/`. Blade and JavaScript remain behavior-bearing code: every such change requires semantic review and regression checks by the integration maintainer. The workflow cannot prove functional equivalence by file path alone. Configure the `ui-semantic-review` GitHub environment with trusted integration-maintainer reviewers and require the `semantic-review` status check before merging.

If a visual improvement requires a protected backend change, stop and document the need for the integration maintainer. Do not implement it in this repository. Work on `ui/joana-redesign`, inspect the full diff, run the safe checks in the README, and submit a pull request to `main`; approved changes are selectively integrated into the authoritative integration repository after regression review.
