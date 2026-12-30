# Deployment

Deployment is handled by `.github/workflows/deploy.yml` (**Cache Deploy**).

## How It Works

1. Triggers on pushes to `master` (or `actions/cache`), or manually via `workflow_dispatch` (with an optional `debug_enabled` tmate input).
2. Checks out the repo and sets up **Node 24**.
3. Deletes `scripts.postinstall` from `package.json` so `npm ci` does not launch the Gulp watch task.
4. Installs dependencies (`npm ci --no-audit --fund=false`) and builds production assets:
   - `npm run styles`
   - `npm run scripts`
5. Swaps `.gitignore` for `.gitignore-build` so compiled `assets/css/` and `*.js` files are included in the build commit while `node_modules/`, `vendor/`, and build config files (`package.json`, `composer.json`, `gulpfile.mjs`, `gulp-config.js`) are excluded.
6. Generates a diff against the `<branch>-build` orphan branch (e.g., `master-build`), applies it, commits, and force-pushes `<branch>-build`.

## Implications for Contributors & Agents

- **Do not commit compiled assets** (`assets/css/`, compiled `*.js`, `*.js.map`) to `master`; CI builds them fresh on deploy.
- **Test builds before pushing:** Run `npm run styles:test` and `npm run scripts` locally to verify Sass and esbuild succeed before opening a PR or pushing to `master`.
- **Docs in production:** `AGENTS.md`, `CLAUDE.md`, and `docs/` are tracked on `master` and deployed to `master-build` as part of the theme.
