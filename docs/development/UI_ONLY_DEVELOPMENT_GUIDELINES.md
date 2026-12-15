# UI-only development guidelines

This repository contains the complete DWCC Space Pass functional baseline. UI work must preserve all existing system behavior. The Laravel backend, role permissions, routes, workflow rules, database design, seed data, dependency manifests, and tests are not redesign targets.

## Allowed presentation work

- Color palettes, typography, hierarchy, spacing, alignment, borders, shadows, icons, buttons, cards, tables, forms, modals, charts, navigation appearance, responsive layouts, accessibility, loading states, empty states, and consistent page styling.
- Approved visual assets under `public/images/` and `public/assets/`.
- UI/UX documentation under `docs/design/`.
- Carefully reviewed presentation changes in Blade and JavaScript. Preserve the existing component contract, bindings, form and route behavior, selectors, event handlers, visibility rules, and keyboard interactions.

## Protected behavior and files

Do not change controllers, models, services, policies, middleware, Form Requests, route definitions, APIs, authentication, authorization, approval rules, request types, request transitions, availability or conflict calculations, reporting scopes or calculations, notifications, migrations, seeders, factories, test expectations, database configuration, environment guards, Composer/npm manifests or lockfiles, setup scripts, or startup scripts.

Do not remove features or functional controls for visual simplicity. Do not alter form input names, values, actions, methods, CSRF protection, validation/error rendering, route references, authorization directives, hidden values, data bindings, selectors, or payload structures. Do not introduce mock or hardcoded data in place of real application data. Do not use a UI change to expose a destination or action to an unauthorized role.

If an approved visual improvement cannot be achieved without changing protected behavior, record the specific blocker and request review from the integration maintainer. Do not make the backend change in this repository.

## Change review and verification

The pull request workflow rejects changes outside these UI paths: `resources/css/`, `resources/views/`, `resources/js/`, `public/images/`, `public/assets/`, and `docs/design/`. This path check is only a first guard. It cannot recognize behavior changes inside Blade or JavaScript.

Every UI pull request therefore requires a human semantic review of the full diff. Reviewers must check the affected roles, routes, conditions, forms, selectors, interactions, validation, and data bindings; run relevant functional regression checks; and request screenshots or recordings for representative roles and desktop, tablet, and mobile states. Do not weaken or remove existing tests to make a change pass.

The workflow has a `semantic-review` job gated by the GitHub environment `ui-semantic-review`. Before relying on it, the repository owner must configure that environment with trusted integration-maintainer reviewers and require the `semantic-review` check on `main`. Without those repository settings, the job does not provide enforced human approval.

Before submitting, inspect `git status`, `git diff`, and `git diff --check`. Run the safe checks listed in the repository README. Do not point tests at a developer's working database. Run database-backed tests only when the existing project safety guards confirm the approved isolated testing database.

## Branch and integration process

1. Work only on `ui/joana-redesign` for design changes.
2. Preserve behavior and the complete feature set.
3. Run safe verification and inspect every changed file.
4. Open a pull request to `main` with the semantic-review checklist completed.
5. The integration maintainer reviews the change and selects only approved UI work for integration into the authoritative integration repository.
6. Complete functional regression review before release.

Never replace the original integration application wholesale with this branch. Branch protection and required reviews are repository-owner settings and must be configured and verified separately; this document does not claim they are enabled.
