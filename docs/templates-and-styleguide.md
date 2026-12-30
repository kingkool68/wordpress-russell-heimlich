# Templates, Theme Classes & Styleguide

## Sprig & Twig Templating

This theme uses the **Sprig** `mu-plugin` (not Timber) to render Twig templates:

- `Sprig::out( 'template.twig', $context )` — Echoes a rendered template (used by root WordPress templates like `single.php`, `archive.php`, `page.php`).
- `Sprig::render( 'partial.twig', $context )` — Returns the rendered HTML string (used by block and helper classes).

### Template Lookup Paths (`sprig/roots`)

Sprig searches for `.twig` files in:
1. `twig/` (default Sprig root)
2. `styleguide/` (added in `functions.php`)
3. Every subdirectory under `blocks/` (added in `functions.php` and `RH_Blocks`)

### Custom Twig Filters & Functions

Registered via `sprig/twig/filters` and `sprig/twig/functions`:
- **Filters:** `sanitize_title` (`functions.php`), `randomize_svg_id` (`RH_SVG`).
- **Functions:** `get_language_attributes`, `get_template_directory_uri` (`functions.php`).

### Layout Hierarchy

- `twig/base.twig` is the base HTML shell (`wp_head()`, `get_header()`, `{% block content '' %}`, `get_footer()`, `wp_footer()`).
- Root PHP templates (`front-page.php`, `index.php`, `single.php`, `single-talk.php`, `archive.php`, `archive-talk.php`, `page.php`, `page-contact.php`, `page-money.php`, `404.php`, `header.php`, `footer.php`, `sidebar-site-nav.php`) act as thin controllers that gather WordPress data into `$context` and delegate markup to `twig/*.twig`.

## Theme PHP Architecture (`functions/`)

`functions.php` explicitly requires each active file in `functions/`:

- `debugging.php` — Debugging utilities.
- `class-rh-admin.php` — WordPress admin customizations.
- `class-rh-helpers.php` — Shared utilities (`css_class()`, `build_html_attributes()`, `get_date_values()`, `render_from_wp_query()`, `generate_post_type_labels()`, `get_current_url()`).
- `class-rh-svg.php` — Inline SVG icon/logo loaders (`assets/icons/`).
- `class-rh-pagination.php`, `class-rh-menus.php`, `class-rh-breadcrumbs.php` — UI component renderers.
- `class-rh-media.php` — Image and media rendering helpers.
- `class-rh-scripts-and-styles.php` — Asset registration, enqueuing, and `filemtime` cache busting.
- `class-rh-search.php`, `class-rh-post-type-archives.php`, `class-rh-posts.php` — Query/post helpers.
- `class-rh-talks.php` — Registers the `talk` custom post type (`has_archive => 'talks'`, rewrite slug `talk`), its ACF fields (`talk_slides_url`, `talk_slide_source_url`, `talk_video_url`, `talk_video_embed`, `talk_event_name`, `talk_event_url`), `rh-single-talk` stylesheet, and `RH_Talks::get_data()`.
- `class-rh-blocks.php` — Shared ACF block infrastructure.
- `class-rh-cli.php` — WP-CLI commands under `wp rh` (currently `wp rh query_posts_to_csv`).

> **Note:** `class-rh-cdn.php`, `class-rh-comments.php`, `class-rh-share-tools.php`, and `class-rh-sprig.php` also exist in `functions/` but are not currently required in `functions.php`.

## Styleguide (`styleguide/`)

The theme includes a built-in component/block styleguide powered by the **Styleguide** `mu-plugin`:

- Entrypoint: `styleguide/index.php` -> `styleguide/twig/styleguide-index.twig`.
- General styleguide pages (`colors.php`, `typography.php`, `icons.php`, `cards.php`, `comments.php`, `common-html.php`, `pagination.php`, `text.php`, `inspiration.php`, `talk-archive-item.php`) render Twig templates in `styleguide/twig/`.
- Block showcase pages (`talk-teaser-block.php`, `text-image-block.php`, `timeline-list-block.php`) pass `$args` to `get_template_part( 'styleguide', 'block', $args )`, handled by `styleguide-block.php` -> `twig/styleguide-block.twig`.
- `styleguide-block.php` sets `noindex, nofollow` via Rank Math, lists published posts containing the block, and links source files back to GitHub (`master` or `staging` based on `wp_get_environment_type()`).
