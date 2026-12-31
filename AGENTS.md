# AGENTS.md

Guidance for AI coding agents working in the **Russell Heimlich** WordPress theme (`russell-heimlich`).

## Stack & Architecture

- **Platform:** Custom WordPress theme (PHP `^8.2`, WordPress Coding Standards).
- **Templating:** **Sprig** (Twig-based `mu-plugin`, *not* Timber). Root PHP templates (`single.php`, `page.php`, `archive.php`, etc.) build a `$context` array and call `Sprig::out( 'template.twig', $context )`.
- **Blocks:** ACF Pro v3 blocks (`acf/blocks/default_block_version` returns `3`), auto-loaded from `blocks/`.
- **Build tooling:** Node 24, Gulp 5 (`gulpfile.mjs` + `gulp-config.js`), Dart Sass + PostCSS (`autoprefixer`, `postcss-sort-media-queries`) + `csso`, and `esbuild` for JS.

## Directory Map

| Path | Purpose |
| --- | --- |
| `functions.php` | Loads Composer autoloader, `functions/class-rh-*.php`, auto-requires `blocks/**/*.php`, and registers Sprig roots/filters/functions. |
| `functions/` | Singleton PHP feature classes (`RH_*` using `::get_instance()`). |
| `blocks/` | Self-contained ACF blocks; each folder holds PHP class, `.twig` template(s), and `.scss` stylesheet. |
| `twig/` | Theme Twig templates (`base.twig` layout + page/post/partial templates). |
| `styleguide/` | Component/block showcase pages and Twig templates, backed by `styleguide-block.php`. |
| `assets/scss/` | Sass source (`base/`, `components/`, and top-level entrypoints). |
| `assets/js/` | Source JS files named `*.src.js` (compiled in place to `*.js`). |
| `assets/icons/` | Inline SVG icons loaded via `RH_SVG::get_icon()`. |
| `docs/` | Detailed reference docs (see index below). |

## Common Commands

> **Watch out:** `npm install` runs a `postinstall` script (`gulp setup && gulp`) that starts a long-running file watcher. In CI or non-interactive shells, use `npm ci --ignore-scripts` or `npm install --ignore-scripts`.

- `npm run styles` — Compile Sass (`assets/scss/**/*.scss`, `blocks/**/*.scss`) to `assets/css/**/*.min.css`.
- `npm run styles:test` — Clean, compile CSS, and run regression checks on `assets/css/russell-heimlich.min.css`.
- `npm run scripts` — Bundle and minify `**/*.src.js` via esbuild to `*.js` + `*.js.map`.
- `npm run prettier` / `npm run prettier:fix` — Check or fix JS and SCSS formatting (`@wordpress/prettier-config`).
- `npm run clean` — Remove compiled CSS and JS artifacts.
- `npm start` — Run `gulp` (clean, build, and watch).
- `vendor/bin/phpcs` — Lint PHP against `phpcs.ruleset.xml` (WordPress Coding Standards; requires `composer install`).

## Key Conventions

- **Never edit compiled assets:** `assets/css/` and compiled `*.js` / `*.js.map` files are git-ignored and built by Gulp/CI. Edit `*.scss` and `*.src.js` instead.
- **Git branches:** Use the `rh/` prefix for branches (e.g., `rh/reset-basic-layout-grid-lines`), not `t3/`. If a worktree starts on a `t3/` branch, rename it with `git branch -m rh/<slug>`.
- **Formatting:** Tabs for indentation (`.editorconfig`), except `*.yml` (2 spaces). LF line endings.
- **PHP standards:** WordPress Coding Standards (`phpcs.ruleset.xml`), with Yoda conditions explicitly **disabled** (`WordPress.PHP.YodaConditions` excluded) and asset `$ver` omitted (`null`) because `RH_Scripts_And_Styles` automatically appends `filemtime`-based `?ver=` cache busting.
- **Class pattern:** Feature and block classes use a `RH_` prefix and singleton `get_instance()` bootstrapping `setup_actions()` and `setup_filters()`, instantiated at the bottom of the file.
- **Plugins:** Keep plugins to a minimum—do not introduce new plugin dependencies.
	- **Active plugins:**
		- **Advanced Custom Fields PRO** (custom fields and ACF v3 blocks)
		- **Query Monitor** (developer debugging/profiling info)
		- **Syntax-highlighting Code Block (with Server-side Rendering)** (server-side code syntax highlighting; frontend styles are intentionally disabled in `RH_Blocks`)
	- **Must-use plugins (`mu-plugins`):**
		- **Sprig** (Twig templating engine)
		- **Styleguide** (routes and serves `/styleguide/` templates from `styleguide/`)
- **Frontend performance:** Core WordPress block CSS (`wp-block-library`), `classic-theme-styles`, inline global styles, `wp-embed`, and `jquery-migrate` are intentionally dequeued. Register block/page styles separately and enqueue them only when rendered.

## Detailed Docs

Read these on demand when working in the relevant area:

- [`docs/requirements.md`](docs/requirements.md) — Site vision, goals, audience, functional requirements, slash pages, and non-goals for v4.
- [`docs/site-architecture.md`](docs/site-architecture.md) — Multisite/domain setup, IA, route map, content model (`post`, `quip`, `talk`, `project`, photos), and POSSE/PWA integrations.
- [`docs/roadmap.md`](docs/roadmap.md) — Phased delivery plan (branding exploration, Phase 1 MVP, Phase 2, Phase 3), decisions log, and open questions.
- [`docs/blocks.md`](docs/blocks.md) — Creating or modifying ACF blocks, Twig/SCSS co-location, `RH_Blocks` helpers, and block styleguide pages.
- [`docs/assets-and-build.md`](docs/assets-and-build.md) — Gulp pipeline, SCSS entrypoints/imports, `.src.js` bundling, SVG icons, and cache busting.
- [`docs/templates-and-styleguide.md`](docs/templates-and-styleguide.md) — Sprig/Twig setup, template hierarchy, custom post types (`talk`), WP-CLI commands, and the `/styleguide/` system.
- [`docs/deployment.md`](docs/deployment.md) — GitHub Actions build and `master` -> `master-build` deployment flow.
