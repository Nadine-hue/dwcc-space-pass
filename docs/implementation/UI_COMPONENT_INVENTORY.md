# Shared UI Component Inventory

## Layouts

- `resources/views/components/layouts/app.blade.php` — authenticated-style application shell for later real session integration.
- `resources/views/components/sidebar.blade.php` — 256px navigation shell with future-module placeholders.
- `resources/views/components/header.blade.php` — page title, notification affordance, development preview identity, and mobile menu.

## Reusable components

- `card` — bordered rounded content panels.
- `kpi-card` — count cards using live controller data.
- `status-badge` — neutral and success status pills.
- `button` — primary and secondary accessible button styles.
- `empty-state` — reusable no-record presentation.

## Foundation page

`resources/views/foundation/preview.blade.php` is a development-only foundation preview. It is not a completed dashboard or business module and contains no fabricated request statistics.

## JavaScript

`resources/js/app.js` contains only the small mobile navigation toggle. No localStorage, fake authentication, mock approval, or prototype state controls were added.
