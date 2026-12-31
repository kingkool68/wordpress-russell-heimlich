# Site Architecture — Russell Heimlich v4

## Hosting, Multisite & Legacy Redirects

- **Network:** Hosted as a subsite on the `wp.russellheimlich.com` WordPress Multisite installation.
- **Public domain:** `russellheimlich.com` mapped to this subsite.
- **Archived site versions:**
	- `https://v1.russellheimlich.com/`
	- `https://v2.russellheimlich.com/`
	- `https://v3.russellheimlich.com/`
	- `https://blog.v3.russellheimlich.com/`
- **Legacy v3 redirects:** Handled at the server level in **Nginx** (not WordPress) so legacy `russellheimlich.com` URLs redirect cleanly to `v3.russellheimlich.com` / `blog.v3.russellheimlich.com` without adding PHP/WP overhead.

## Information Architecture & Navigation

### Header & Primary Navigation

- **Phase 1:** Keep navigation intentionally minimal—start with a single `Contact` link alongside the site identity/home link.
- **Expansion:** Add top-level links (`Blog`, `Quips`, `Talks`, `Photos`, `Projects`, `About`, etc.) incrementally as each section is built and populated.

### Homepage (`/`)

- Brief personal introduction.
- Latest Blog post(s).
- Latest Quip(s).
- Latest Photo.
- *(Later)* Featured Projects once the `project` CPT is built out.

### Footer

- List of Russell's social media accounts (mirroring the directory at `https://kingkool68.net/`).
- Secondary links to key slash pages (e.g., `/slash`, `/colophon`, `/styleguide`) as they launch.

### Route & URL Map

| Path | Purpose | Template / Handler | Phase |
| --- | --- | --- | --- |
| `/` | Homepage (intro, latest blog, quips, photo) | `front-page.php` -> `twig/front-page.twig` | Phase 1 |
| `/blog/` (or posts archive) & `/{post-slug}/` | Blog posts (`post`) | `index.php`, `single.php`, `archive.php` | Phase 1 |
| `/quips/` & `/quips/{slug}/` | Quips (`quip` CPT) | `archive-quip.php`, `single-quip.php` | Phase 1 |
| `/talks/` & `/talk/{slug}/` | Talks (`talk` CPT, existing `RH_Talks`) | `archive-talk.php`, `single-talk.php` | Phase 1 |
| `/contact/` | Contact form (`form-dump` plugin) | `page-contact.php` -> `twig/page-contact.twig` | Phase 1 |
| `/styleguide/` (alias `/style/`) | Living design system & block inventory | `styleguide/` (`Styleguide` mu-plugin) | Phase 1 |
| `/projects/` & `/projects/{slug}/` | Projects (`project` CPT) | `archive-project.php`, `single-project.php` | Phase 2 |
| `/photos/` & `/photo/` | Curated photo stream & latest-photo slash page | TBD (depends on Quips vs. Photos split) | Phase 2 |
| `/resume/` | Work history (custom blocks mirroring LinkedIn) | `page.php` + custom blocks | Phase 2 |
| `/about/` | Personal bio | `page.php` | Phase 2 |
| `/colophon/` | Stack details & `v1`/`v2`/`v3` site history | `page.php` | Phase 2 |
| `/slash/` | Directory of all slash pages | `page.php` | Phase 2 |
| `/give-me-money/` (aliases `/pay/`, `/$/`) | Ways to pay/support Russell | `page-money.php` + redirects | Phase 2 |
| `/now/` | Current status (static in Phase 2; live telemetry in Phase 3) | `page.php` / custom template | Phase 2 / 3 |
| `/posse/`, `/domains/`, `/blank/`, `/chipotle/` | IndieWeb & playful slash pages | `page.php` / custom templates | Phase 2 |
| `/uses/` | Curated gear & life-stack showcase | Custom template / blocks | Phase 3 |

## Content Model

### `post` (Blog)

- Built-in WordPress post type for long-form writing.
- Uses existing `RH_Posts`, `single.php`, `archive.php`, and syntax-highlighted code blocks.

### `quip` (Custom Post Type)

- **Purpose:** Short, tweet-like thoughts and quick updates owned on `russellheimlich.com`.
- **Authoring:** Primarily submitted via a custom distraction-free PWA calling the WordPress REST API; WP Admin remains available as a fallback.
- **Planned metadata:**
	- `lat` / `lng` — Coordinates recorded when posted.
	- `place` — Human-readable location name derived from coordinates.
	- `weather` — Weather snapshot at publish time (temperature, condition, icon/code).
	- `syndication_urls` — Canonical URLs returned after POSSE syndication (Bluesky, Mastodon, optional manual Facebook link).
	- Optional media attachments (pending final Quips vs. Photos decision).

### `talk` (Custom Post Type — Existing)

- Already registered in `functions/class-rh-talks.php` (`has_archive => 'talks'`, rewrite slug `talk`).
- Existing ACF fields: `talk_slides_url`, `talk_slide_source_url`, `talk_video_url`, `talk_video_embed`, `talk_event_name`, `talk_event_url`.

### `project` (Custom Post Type)

- **Purpose:** Dedicated showcase for personal, open-source, and professional projects.
- **Status:** Schema TBD. Candidate fields to evaluate: summary, role, timeframe/status, live URL, repository URL, tech stack taxonomy, featured media/screenshots, and long-form case study body.

### Photos (`photo` CPT vs. Quip Attachments — TBD)

Two models under consideration before Phase 2 implementation:

- **Option A (Split):** Quips accept 1–4 casual photo attachments (matching Bluesky-style social snaps), while a separate `photo` CPT holds curated photography with EXIF metadata (camera, lens, aperture, shutter, ISO) and backstory.
- **Option B (Unified `photo` CPT):** All standalone photos live in `photo` (with optional EXIF/story and a "curated" flag) so there is one canonical photo stream.
- In either model, `/photo` renders the single most recent photo and links to the broader stream.

### Resume (`page`)

- Standard WordPress Page composed with custom blocks (building on or extending `blocks/timeline-list/` and related blocks) structured to mirror Russell's LinkedIn work history.

## Integrations & Companion Architecture

### Quips Distraction-Free PWA

- Installable PWA usable on phone and desktop for low-friction publishing.
- Authenticates against the WordPress REST API (e.g., WP Application Passwords over HTTPS).
- Captures browser Geolocation (`lat`/`lng`) on compose/submit; either the PWA or a server-side WP hook resolves place name and fetches the weather snapshot so credentials stay off the client.

### POSSE & IndieWeb Flow

```mermaid
flowchart LR
	PWA["Quips PWA / WP Admin"] -->|REST API| WP["WordPress (quip CPT)"]
	WP -->|Syndicate on publish| BSKY["Bluesky (kingkool68.com)"]
	WP -->|Syndicate on publish| MASTO["Mastodon (@kingkool68@mastodon.social)"]
	WP -.->|Manual copy/paste| FB["Facebook"]
	BSKY -->|Webmentions / Bridgy| WM["Webmention Backfeed"]
	MASTO -->|Webmentions / Bridgy| WM
	WM --> WP
```

- **Phase 1:** Outbound POSSE syndication on publish + storing remote syndication URLs on the Quip (with microformats2 `u-syndication` links).
- **Phase 2:** Inbound Webmentions backfeed rendered alongside posts/Quips.
- **Future:** Evaluate ActivityPub if/when moving primary Fediverse identity to `russellheimlich.com`.

### Contact Form (`form-dump`)

- Powered by Russell's [`form-dump`](https://github.com/Form-Dump/form-dump) WordPress plugin.
- Integrated into `page-contact.php` / `twig/page-contact.twig` with theme styling.

### `/now` Real-Time Telemetry (Phase 3)

- Authenticated WP REST ingest endpoint(s) accepting periodic updates from personal automations (e.g., iOS Shortcuts, macOS scripts, music scrobbler).
- Stored in WP options/transients with per-metric `updated_at` timestamps so the `/now` page degrades gracefully when a device is offline or stale.

## Theme Code Organization

New features should follow existing theme conventions (see [`docs/blocks.md`](blocks.md) and [`docs/templates-and-styleguide.md`](templates-and-styleguide.md)):

- Feature & CPT classes in `functions/class-rh-<feature>.php` using the `RH_` singleton pattern, explicitly required in `functions.php`.
- Root PHP templates (`single-*.php`, `archive-*.php`, `page-*.php`) as thin controllers calling `Sprig::out()`.
- Twig templates in `twig/` and co-located ACF blocks in `blocks/<block-name>/`.
- Every custom block and design token documented in `styleguide/`.
