## UI change summary

Describe the pages and visual changes. Confirm that no protected backend behavior was changed.

## Required review

- [ ] I reviewed every changed file and `git diff --check` passes.
- [ ] No routes, controllers, models, services, policies, middleware, validation, database, authorization, workflow, report calculation, dependency, setup, startup, or functional test expectations changed.
- [ ] Existing form names, values, actions, methods, CSRF, validation output, route references, role conditions, data bindings, selectors, events, and payload structures remain intact.
- [ ] I checked applicable roles, filters, exports/print, navigation destinations, and interactive controls.
- [ ] I included desktop, tablet, and mobile screenshots or recordings for affected pages.
- [ ] Relevant database-independent tests, Blade compilation, JavaScript syntax, and Vite build were reviewed.
- [ ] Any database-backed test was run only after the existing isolated database guard passed.

## Integration maintainer review

- [ ] Semantic review of Blade/JavaScript confirms functional equivalence.
- [ ] Functional regression risks and required follow-up checks are documented.
- [ ] This change is approved for selective integration into the authoritative integration repository.
