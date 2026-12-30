# Assets & Build Pipeline

Asset compilation is driven by **Gulp 5** (`gulpfile.mjs` + `gulp-config.js`) using Node 24. Compiled CSS and JS are git-ignored (`.gitignore`) and built locally during development or in GitHub Actions during deploy.

## npm Scripts

| Command | What it does |
| --- | --- |
| `npm run styles` | Compiles all SCSS to minified CSS in `assets/css/`. |
| `npm run styles:test` | Runs `clean`, `styles`, then checks `assets/css/russell-heimlich.min.css` for known CSS minification regressions (`svg + xml`, `rem+3);`). |
| `npm run scripts` | Bundles and minifies all `**/*.src.js` files with esbuild. |
| `npm run prettier` | Checks formatting of JS and SCSS files against `@wordpress/prettier-config`. |
| `npm run prettier:fix` | Auto-formats JS and SCSS files with Prettier. |
| `npm run clean` | Deletes compiled CSS (`assets/css/`) and compiled JS/maps in `assets/js/`. |
| `npm start` | Runs `clean`, `styles`, `scripts`, and starts file watchers. |

> **Note:** `package.json` defines `"postinstall": "npm run setup"`, which runs `gulp setup && gulp` (starting the watcher). Use `--ignore-scripts` when installing packages in non-interactive environments.

## Stylesheets (SCSS)

- **Sources (`styleSRC`):** `./assets/scss/**/*.scss` and `./blocks/**/*.scss`.
- **Output (`styleDestination`):** `./assets/css/`, preserving subdirectories and adding `.min.css`.
  - `assets/scss/russell-heimlich.scss` -> `assets/css/russell-heimlich.min.css` (main frontend stylesheet, registered as `rh`).
  - `assets/scss/russell-heimlich--editor-styles.scss` -> `assets/css/russell-heimlich--editor-styles.min.css` (block editor styles via `add_editor_style()`).
  - `assets/scss/russell-heimlich--single-talk.scss` -> `assets/css/russell-heimlich--single-talk.min.css` (registered in `RH_Talks` as `rh-single-talk`).
  - `assets/scss/lite-youtube-embed.scss` -> `assets/css/lite-youtube-embed.min.css`.
  - `blocks/<dir>/<name>.scss` -> `assets/css/<dir>/<name>.min.css`.
- **Sass load path:** `loadPaths: ['./assets/scss']`, so partials can `@use "base/..."` or `@use "components/..."` from anywhere (including inside `blocks/`).
- **PostCSS & minification:** `autoprefixer` (`last 10 versions`) -> `postcss-sort-media-queries` -> `.min` rename -> `gulp-csso` -> LF line endings.

## JavaScript

- **Sources (`scriptSRC`):** `./**/*.src.js` (excluding `vendor/` and `node_modules/`).
- **Output:** Bundled with `gulp-esbuild` (`bundle: true`, `minify: true`, `sourcemap: true`, `target: ['es2015']`), written next to the source file with `.src` stripped (e.g., `assets/js/rh-main-nav.src.js` -> `assets/js/rh-main-nav.js` + `.js.map`).
- **Existing scripts:**
  - `assets/js/admin/editor.src.js` — Enqueued in the block editor (`rh-editor`).
  - `assets/js/instant.page.src.js` — Enqueued on the frontend (`instant.page`).
  - `assets/js/vana11y-tabs.src.js` — Registered globally (`vana11y-tabs`), enqueued by `RH_Tabs_Block`.
  - `assets/js/rh-main-nav.src.js`, `assets/js/lite-youtube-embed.src.js`, `assets/js/imports/coderpad-helpers.src.js`.

## Enqueuing & Cache Busting (`functions/class-rh-scripts-and-styles.php`)

- Always pass `null` for `$ver` when calling `wp_register_style()` / `wp_register_script()` for local theme files.
- `RH_Scripts_And_Styles::filter_cache_busting_file_src()` hooks into `script_loader_src` and `style_loader_src` to append `?ver=Y-m-d_G-i` using the file's `filemtime()`.
- **Intentionally removed frontend assets:**
  - `wp-block-library`, `classic-theme-styles`, `automatic-upload-images` (CSS & JS)
  - `wp_enqueue_global_styles`, `wp_global_styles_render_svg_filters`, `wp_render_layout_support_flag`, `wp_render_elements_support`
  - `wp-embed` and `jquery-migrate`
- Styles are moved after scripts in `<head>` (`wp_print_styles` reprioritized from `8` to `9`).

## Inline SVGs (`functions/class-rh-svg.php`)

- Icons live in `assets/icons/*.svg`.
- Render inline with `RH_SVG::get_icon( 'slug', $args )` (adds `class="icon icon-<slug>"` and `role="img"`).
- `RH_SVG::get_all_icons()` and `RH_SVG::get_all_icons_for_acf()` enumerate available icons (cached per request).
- When rendering the same SVG multiple times on a page, use the `randomize_svg_id` Twig filter so internal `id="..."` / `url(#...)` references stay unique.
