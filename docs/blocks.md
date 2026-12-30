# Custom Blocks

Custom blocks live in `blocks/<block-dir>/` and are built with **ACF Pro** (defaulting to ACF block version `3` via `RH_Blocks::filter_acf_default_block_version()`) and rendered with **Sprig** (Twig).

## Autoloading & Discovery

You do not need to manually `require` new block files or register Twig paths:

- **PHP:** `functions.php` recursively requires every `.php` file inside `blocks/`.
- **Twig:** Both `functions.php` and `RH_Blocks::filter_sprig_roots()` add every subdirectory of `blocks/` to `sprig/roots`, so a block can call `Sprig::render( 'my-block.twig', $context )` by filename.
- **SCSS:** `gulp-config.js` includes `./blocks/**/*.scss` in `styleSRC`. A stylesheet at `blocks/my-block/my-block.scss` compiles to `assets/css/my-block/my-block.min.css`.
- **JS:** Any `blocks/**/*.src.js` file is picked up by `scriptSRC` and compiled in place to `*.js` + `*.js.map`.

## Standard Block Structure

```text
blocks/<block-name>/
├── class-rh-<block-name>.php   # Singleton class registering ACF block, fields, assets, and render methods
├── <block-name>.twig           # Twig template rendered via Sprig
└── <block-name>.scss           # Optional block stylesheet (compiled to assets/css/<block-name>/<block-name>.min.css)
```

### Existing Blocks

- `blocks/resume-section-block/` (`RH_Resume_Section_Block`)
- `blocks/tabs/` (`RH_Tabs_Block` — registers `acf/rh-tabs` and internal `acf/rh-tab-list`, with `the_content` parsing to inject tab lists)
- `blocks/talk-teaser-block/` (`RH_Talk_Teaser_Block`)
- `blocks/text-image-block/` (`RH_Text_Image_Block`)
- `blocks/timeline-list-block/` (`RH_Timeline_List_Block`)

## Registration & Rendering Pattern

Follow the pattern in `blocks/talk-teaser-block/class-rh-talk-teaser-block.php`:

1. **Singleton bootstrap:** Define `RH_<Name>_Block` with `get_instance()`, `setup_actions()`, and instantiate it at the bottom of the file (`RH_<Name>_Block::get_instance();`).
2. **Register assets on `init`:** Register block CSS with `wp_register_style( 'rh-<slug>', get_template_directory_uri() . '/assets/css/<dir>/<file>.min.css', array( 'rh' ), null, 'all' )`. Pass `null` for `$ver` (cache busting is handled automatically).
3. **Register block & fields on `acf/init`:**
   - Call `acf_register_block_type()` with `'category' => 'rh'` (registered in `RH_Blocks`), `'render_callback' => array( $this, 'render_from_block' )`, and optional `'enqueue_assets'`.
   - Register ACF fields in PHP via `acf_add_local_field_group()`.
4. **Separate `render()` from `render_from_block()`:**
   - `public static function render( $args = array() )` merges `$args` with `$defaults` via `RH_Blocks::do_context( $args, $defaults )`, enqueues block styles/scripts, and returns `Sprig::render( '<template>.twig', $context )`.
   - `public function render_from_block( $block, $content, $is_preview, $post_id )` pulls block attributes via `RH_Blocks::get_attributes_from_block( $block )` (handles `className`, `anchor` -> `id`, and `data-block-name`), reads ACF fields, and `echo`es `static::render( $args )`.
   - Keeping `render()` pure and static makes it reusable from PHP templates, `WP_Query` loops (`render_from_post()` / `render_from_wp_query()`), and the styleguide.

## Shared Helpers (`functions/class-rh-blocks.php`)

- `RH_Blocks::do_context( $args, $defaults )` — Parses args with defaults, converts `attributes` array into an HTML attribute string via `RH_Helpers::build_html_attributes()`, and normalizes `additional_css_classes`.
- `RH_Blocks::get_attributes_from_block( $block )` — Extracts `css_class` and `attributes` (`id`, `data-block-name`) from an ACF `$block` array.
- `RH_Blocks::get_acf_fields_for_block( $block_name )` — Looks up registered local ACF fields for a given block name.
- **Core code block customization:** `RH_Blocks` enables `wrapLines` by default on `core/code` and disables frontend styles from the Syntax Highlighting Code Block plugin (`syntax_highlighting_code_block_styling`).

## Adding a Styleguide Page for a Block

Create `styleguide/<block-name>.php` and call `get_template_part( 'styleguide', 'block', $args )` (see `styleguide/talk-teaser-block.php`):

- `block_name` — ACF block slug (e.g. `'rh-talk-teaser'`); `styleguide-block.php` queries published posts using that block.
- `the_title`, `the_description` — Heading and intro text.
- `examples` — Associative array of rendered HTML examples (`'basic' => RH_My_Block::render( ... )`).
- `block_directory_name` — Folder name under `blocks/` so `styleguide-block.php` automatically lists its source files with GitHub links.
