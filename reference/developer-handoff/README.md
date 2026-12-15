# DWCC Space Pass — Updated developer handoff (Option A)

**Current owner decision:** Preserve all eight departments, ten intended system roles, five inventory-owning offices, and production-intended functionality except the superseded VPAA system role. Phase 0 completely removes VPAA users, account assignment, permissions, and approval stages after the approved targeted demo-data cleanup. VPA remains an independent active role. VPAA signs required documents manually before upload; full upload redesign is deferred. This handoff was originally generated from the Make prototype: VPAA references in historical chapters, manifests, and source snapshots are not current implementation instructions.

**Readiness: Ready for partial implementation.** Scope/routing choices are settled. Updated ERD/SQL/target Laravel repository and genuine institutional/security/version/edge-case decisions remain open. No current application source or source snapshot was changed.

## Export

[Download the complete Option A handoff ZIP](export/DWCC-Space-Pass-Option-A-Handoff.zip).

The archive contains the entire updated package,including immutable source snapshots and original asset bytes,excluding the ZIP itself. Recreate/validate with `python developer-handoff/verify-handoff.py --export`. No extra packages required.

## Read first

1. [CURRENT_SYSTEM_REQUIREMENTS.md](CURRENT_SYSTEM_REQUIREMENTS.md): current authoritative requirements and exact functional baseline.
2. [REQUIREMENTS_DECISION_LOG.md](REQUIREMENTS_DECISION_LOG.md): owner Option A and explicitly superseded historical choices.
3. [DATABASE_REQUIREMENTS.md](DATABASE_REQUIREMENTS.md): consolidated entities/attributes/keys/relationships/transactions,all PROVISIONAL pending updated ERD.
4. [32_UNRESOLVED_REQUIREMENTS.md](32_UNRESOLVED_REQUIREMENTS.md): every issue reassessed; resolved scope choices separate from real production blockers/defects.
5. [HANDOFF_UPDATE_REPORT.md](HANDOFF_UPDATE_REPORT.md): all changed/new/renamed/unchanged files,rule/test/route changes and readiness.
6. [34_MASTER_CODEX_PROMPT.md](34_MASTER_CODEX_PROMPT.md): comprehensive current prompt with self-contained original source appendix; Codex must assess target repository first and wait for implementation approval.
7. [AGENTS.md](AGENTS.md): persistent target Laravel instructions,not replacement for Make root instructions.
8. [COMPLETENESS_AUDIT.md](COMPLETENESS_AUDIT.md): verified count definitions,actual validation scope and limitations.

## Using the package

00–06 cover source/screens/design/layout/components;07–19 interactions,conditions,roles,rules,state,forms,current electronic workflows/statuses and calculations;20–27 mock replacement,data/assets/Laravel/routes/accessibility/security/risks;28–33 exceptions/tests/visual/traceability/issues/plan.16 is renamed to Electronic Approval and Signature Workflows. Stable IDs preserved,route/test additions append. Machine manifests retain exact source references/handlers/conditions and provisional mappings.

VERIFIED=source confirmed,not necessarily runtime tested;SIMULATED=mock/local;PARTIAL=incomplete;MISSING=absent;PROPOSED=recommendation;CONFLICT=genuine current inconsistency;UNRESOLVED=decision needed;INACCESSIBLE=unavailable evidence. Source snapshots/executable snippets may retain demo mechanisms as evidence,not implementation instructions. Do not reproduce preview role/state/banner controls as production features. Replace fake auth,local persistence,emails/reset/signatures/approvals/notifications with secure actual services,not generic replacement workflows.

No Laravel backend,MySQL schema or production integration has been created. No secrets/private browser uploads exported. No screenshots captured; screenshots/README.md lists matching state/viewports. Existing campus.jpg is a library interior and favicon an AG-like monogram; both preserved with asset-acceptance question. Current UI not redesigned. See19/32 for actual source defects/recommended corrections.

## Complete export file inventory

- [00_PROJECT_OVERVIEW.md](00_PROJECT_OVERVIEW.md)
- [01_PROJECT_SOURCE_AUDIT.md](01_PROJECT_SOURCE_AUDIT.md)
- [02_SCREEN_INVENTORY.md](02_SCREEN_INVENTORY.md)
- [03_DESIGN_SYSTEM.md](03_DESIGN_SYSTEM.md)
- [04_LAYOUT_ARCHITECTURE.md](04_LAYOUT_ARCHITECTURE.md)
- [05_PAGE_SPECIFICATIONS.md](05_PAGE_SPECIFICATIONS.md)
- [06_COMPONENT_LIBRARY.md](06_COMPONENT_LIBRARY.md)
- [07_UI_INTERACTION_LOGIC.md](07_UI_INTERACTION_LOGIC.md)
- [08_CONDITIONAL_RENDERING.md](08_CONDITIONAL_RENDERING.md)
- [09_USER_ROLES_AND_PERMISSIONS.md](09_USER_ROLES_AND_PERMISSIONS.md)
- [10_BUSINESS_RULES.md](10_BUSINESS_RULES.md)
- [11_STATE_MANAGEMENT.md](11_STATE_MANAGEMENT.md)
- [12_NAVIGATION_AND_USER_FLOWS.md](12_NAVIGATION_AND_USER_FLOWS.md)
- [13_FORMS_AND_VALIDATION.md](13_FORMS_AND_VALIDATION.md)
- [14_FACILITY_RESERVATION_LOGIC.md](14_FACILITY_RESERVATION_LOGIC.md)
- [15_EQUIPMENT_REQUEST_LOGIC.md](15_EQUIPMENT_REQUEST_LOGIC.md)
- [16_ELECTRONIC_APPROVAL_AND_SIGNATURE_WORKFLOWS.md](16_ELECTRONIC_APPROVAL_AND_SIGNATURE_WORKFLOWS.md)
- [17_REQUEST_STATUS_TRANSITIONS.md](17_REQUEST_STATUS_TRANSITIONS.md)
- [18_CROSS_MODULE_DEPENDENCIES.md](18_CROSS_MODULE_DEPENDENCIES.md)
- [19_TABLES_DASHBOARDS_AND_CALENDARS.md](19_TABLES_DASHBOARDS_AND_CALENDARS.md)
- [20_MOCK_TO_BACKEND_MAPPING.md](20_MOCK_TO_BACKEND_MAPPING.md)
- [21_FRONTEND_BACKEND_DATA_MAPPING.md](21_FRONTEND_BACKEND_DATA_MAPPING.md)
- [22_ASSET_AND_ICON_INVENTORY.md](22_ASSET_AND_ICON_INVENTORY.md)
- [23_LARAVEL_IMPLEMENTATION_ARCHITECTURE.md](23_LARAVEL_IMPLEMENTATION_ARCHITECTURE.md)
- [24_LARAVEL_ROUTE_MAPPING.md](24_LARAVEL_ROUTE_MAPPING.md)
- [25_RESPONSIVE_AND_ACCESSIBILITY.md](25_RESPONSIVE_AND_ACCESSIBILITY.md)
- [26_SECURITY_REQUIREMENTS.md](26_SECURITY_REQUIREMENTS.md)
- [27_DEPENDENCIES_AND_RISKS.md](27_DEPENDENCIES_AND_RISKS.md)
- [28_EDGE_CASES_AND_EXCEPTIONS.md](28_EDGE_CASES_AND_EXCEPTIONS.md)
- [29_FUNCTIONAL_TEST_CASES.md](29_FUNCTIONAL_TEST_CASES.md)
- [30_VISUAL_ACCEPTANCE_CRITERIA.md](30_VISUAL_ACCEPTANCE_CRITERIA.md)
- [31_REQUIREMENTS_TRACEABILITY_MATRIX.md](31_REQUIREMENTS_TRACEABILITY_MATRIX.md)
- [32_UNRESOLVED_REQUIREMENTS.md](32_UNRESOLVED_REQUIREMENTS.md)
- [33_IMPLEMENTATION_ROADMAP.md](33_IMPLEMENTATION_ROADMAP.md)
- [34_MASTER_CODEX_PROMPT.md](34_MASTER_CODEX_PROMPT.md)
- [AGENTS.md](AGENTS.md)
- [COMPLETENESS_AUDIT.md](COMPLETENESS_AUDIT.md)
- [CURRENT_SYSTEM_REQUIREMENTS.md](CURRENT_SYSTEM_REQUIREMENTS.md)
- [DATABASE_REQUIREMENTS.md](DATABASE_REQUIREMENTS.md)
- [HANDOFF_UPDATE_REPORT.md](HANDOFF_UPDATE_REPORT.md)
- [README.md](README.md)
- [REQUIREMENTS_DECISION_LOG.md](REQUIREMENTS_DECISION_LOG.md)
- [assets/README.md](assets/README.md)
- [assets/campus.jpg](assets/campus.jpg)
- [assets/favicon.png](assets/favicon.png)
- [business-rules.json](business-rules.json)
- [component-manifest.json](component-manifest.json)
- [data-mapping.json](data-mapping.json)
- [design-tokens.css](design-tokens.css)
- [design-tokens.json](design-tokens.json)
- [diagrams/navigation.mmd](diagrams/navigation.mmd)
- [diagrams/request-lifecycle.mmd](diagrams/request-lifecycle.mmd)
- [export/DWCC-Space-Pass-Option-A-Handoff.zip](export/DWCC-Space-Pass-Option-A-Handoff.zip)
- [export/README.md](export/README.md)
- [interaction-manifest.json](interaction-manifest.json)
- [role-permissions.json](role-permissions.json)
- [route-mapping.json](route-mapping.json)
- [screen-manifest.json](screen-manifest.json)
- [screenshots/README.md](screenshots/README.md)
- [source-reference/.figma/README.md](source-reference/.figma/README.md)
- [source-reference/.figma/make/analyze-routes](source-reference/.figma/make/analyze-routes)
- [source-reference/.figma/make/deploy](source-reference/.figma/make/deploy)
- [source-reference/.figma/make/deploy-preview](source-reference/.figma/make/deploy-preview)
- [source-reference/.figma/make/deploy.json](source-reference/.figma/make/deploy.json)
- [source-reference/.figma/make/dev](source-reference/.figma/make/dev)
- [source-reference/.figma/make/dev.json](source-reference/.figma/make/dev.json)
- [source-reference/.figma/make/format](source-reference/.figma/make/format)
- [source-reference/.figma/make/install](source-reference/.figma/make/install)
- [source-reference/.figma/make/langserver](source-reference/.figma/make/langserver)
- [source-reference/.figma/make/site.json](source-reference/.figma/make/site.json)
- [source-reference/.gitattributes](source-reference/.gitattributes)
- [source-reference/.gitignore](source-reference/.gitignore)
- [source-reference/.mise.toml](source-reference/.mise.toml)
- [source-reference/CLAUDE.md](source-reference/CLAUDE.md)
- [source-reference/IMPLEMENTATION.md](source-reference/IMPLEMENTATION.md)
- [source-reference/README.md](source-reference/README.md)
- [source-reference/asset-manifest.json](source-reference/asset-manifest.json)
- [source-reference/audit-summary.json](source-reference/audit-summary.json)
- [source-reference/conditions.json](source-reference/conditions.json)
- [source-reference/database-requirements.json](source-reference/database-requirements.json)
- [source-reference/defect-register.json](source-reference/defect-register.json)
- [source-reference/field-manifest.json](source-reference/field-manifest.json)
- [source-reference/form-manifest.json](source-reference/form-manifest.json)
- [source-reference/function-manifest.json](source-reference/function-manifest.json)
- [source-reference/index.html](source-reference/index.html)
- [source-reference/package.json](source-reference/package.json)
- [source-reference/public/.gitattributes](source-reference/public/.gitattributes)
- [source-reference/requirements-decision-log.json](source-reference/requirements-decision-log.json)
- [source-reference/resource-catalog.json](source-reference/resource-catalog.json)
- [source-reference/scripts/verify-space-pass.mjs](source-reference/scripts/verify-space-pass.mjs)
- [source-reference/source-index.json](source-reference/source-index.json)
- [source-reference/src/App.tsx](source-reference/src/App.tsx)
- [source-reference/src/SpacePass.tsx](source-reference/src/SpacePass.tsx)
- [source-reference/src/index.css](source-reference/src/index.css)
- [source-reference/src/main.tsx](source-reference/src/main.tsx)
- [source-reference/src/space-pass-account.tsx](source-reference/src/space-pass-account.tsx)
- [source-reference/src/space-pass-forms.tsx](source-reference/src/space-pass-forms.tsx)
- [source-reference/src/space-pass-management.tsx](source-reference/src/space-pass-management.tsx)
- [source-reference/src/space-pass-model.ts](source-reference/src/space-pass-model.ts)
- [source-reference/src/space-pass-records.tsx](source-reference/src/space-pass-records.tsx)
- [source-reference/src/space-pass-ui.tsx](source-reference/src/space-pass-ui.tsx)
- [source-reference/src/vite-env.d.ts](source-reference/src/vite-env.d.ts)
- [source-reference/state-manifest.json](source-reference/state-manifest.json)
- [source-reference/tsconfig.json](source-reference/tsconfig.json)
- [source-reference/type-manifest.json](source-reference/type-manifest.json)
- [source-reference/unresolved-issues.json](source-reference/unresolved-issues.json)
- [source-reference/validation-report.json](source-reference/validation-report.json)
- [source-reference/vite.config.ts](source-reference/vite.config.ts)
- [status-transitions.json](status-transitions.json)
- [test-cases.json](test-cases.json)
- [verify-handoff.py](verify-handoff.py)
