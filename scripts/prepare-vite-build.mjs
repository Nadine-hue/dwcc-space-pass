import { rmSync } from 'node:fs';

// Laravel prefers the dev server while this marker exists, even after an
// interrupted Vite process has stopped. A production build must use its manifest.
rmSync(new URL('../public/hot', import.meta.url), { force: true });
