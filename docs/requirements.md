# Requirements — Russell Heimlich v4

## Vision & Goals

This theme powers **v4** of `russellheimlich.com`, a clean-slate personal website replacing the 2006 v3 site. It is built on the existing WordPress + Sprig (Twig) + ACF Pro v3 + Gulp/Sass/esbuild stack and runs as a subsite inside the `wp.russellheimlich.com` WordPress Multisite network.

Primary goals:

- **Personal digital garden & technical playground:** A space to write, publish quick thoughts and photos, and experiment with web and WordPress ideas.
- **Showcase of work & writing:** Highlight blog posts, speaking/talks, projects, and work history in a way Russell is proud of.
- **Own content centrally (POSSE / IndieWeb):** Publish on `russellheimlich.com` first and syndicate outward so third-party platform or API shutdowns (such as Twitter's API shutdown; archived at `https://tweets.kingkool68.com/`) never lock out personal history again.

## Audience

- **Primary:** Russell (personal publishing hub, archive, and creative/technical sandbox).
- **Secondary:** Engineering peers and prospective hiring managers.

## Functional Requirements

### Content Types

- **Blog (`post`):** Standard WordPress posts for long-form writing and essays.
- **Quips (`quip` CPT):** Short, tweet-like posts authored primarily from a custom distraction-free PWA installed on personal devices (with WP Admin as a fallback).
	- Captures latitude/longitude coordinates, place name, and a weather snapshot at publish time.
	- Syndicates outward via POSSE to existing Bluesky and Mastodon accounts.
- **Talks (`talk` CPT):** Archive of talks and presentations with links to slides, slide source, video links/embeds, and event details (already scaffolded in `RH_Talks`).
- **Photos:** Support both casual one-off social photos (similar to Russell's Bluesky feed at `https://bsky.app/profile/kingkool68.com`) and a curated photography stream with EXIF data and caption/backstory (inspired by `https://paulstamatiou.com/photos`), plus the `/photo` slash page showing the latest photo.
- **Projects (`project` CPT):** Custom post type showcasing notable projects and work (exact field schema TBD).
- **Resume & Work History:** Dedicated page built with custom blocks mirroring Russell's LinkedIn profile.

### IndieWeb & POSSE

- **Outbound syndication (Phase 1):** Publish Quips on `russellheimlich.com` first, then syndicate to:
	- Bluesky (`https://bsky.app/profile/kingkool68.com`)
	- Mastodon (`https://mastodon.social/@kingkool68`)
	- Facebook remains manual (no automated API).
- **Backfeed (Phase 2):** Accept Webmentions so replies, likes, and reposts from syndicated platforms appear back on posts and Quips.
- **Historical backport (Phase 3):** Explore importing past Bluesky, Mastodon, and Twitter archive posts as Quips so all social history lives centrally.
- **ActivityPub (Deferred):** Not required at launch; revisit if/when migrating Fediverse identity off `mastodon.social` to `russellheimlich.com`.

### Pages & Slash Pages

Inspired by [slashpages.net](https://slashpages.net/):

- **Homepage (`/`):** Brief intro, latest blog post(s), latest Quip(s), and latest photo (Projects added once built out).
- **Core & Slash Pages:**
	- `/about` — Personal bio and background.
	- `/contact` — Contact form powered by Russell's [`form-dump`](https://github.com/Form-Dump/form-dump) plugin.
	- `/colophon` — How the site is built, plus site history linking archived versions (`v1`, `v2`, `v3`, `blog.v3`).
	- `/slash` — Directory of all slash pages on the site.
	- `/pay` (or `/give-me-money`, with `/$` and `/pay` redirects) — Ways to send money / pay Russell.
	- `/now` — What Russell is up to now; later enhanced with live personal telemetry (phone battery %, charging state, currently playing song, inbox email count, etc.).
	- `/photo` — Latest photo (`https://slashpages.net/#photo`, e.g., `https://robertbirming.com/photo/`).
	- `/styleguide` (optional `/style` redirect) — Living inventory of custom blocks, where they are used, colors, typography, and design tokens.
	- `/uses` *(v2 / Phase 3)* — High-craft gear and life-stack page (inspired by [Paul Stamatiou](https://paulstamatiou.com/gear), [Aaron Parecki](https://aaronparecki.com/life-stack/), [Leo](https://leo.fm/i-use-this/), [Zach Leatherman](https://www.zachleat.com/uses/), and [Sal Ferrarello](https://salferrarello.com/uses/)).
	- `/posse`, `/domains`, `/blank`, `/chipotle` — Additional IndieWeb and playful slash pages.

### Site History & Legacy URL Preservation

- Archive links preserved and highlighted in site history:
	- `https://v1.russellheimlich.com/`
	- `https://v2.russellheimlich.com/`
	- `https://v3.russellheimlich.com/` and `https://blog.v3.russellheimlich.com/` (the outgoing 2006+ site)
- Server-level Nginx redirects from legacy v3 URLs on `russellheimlich.com` to `v3.russellheimlich.com` / `blog.v3.russellheimlich.com` so old inbound links continue to work.

## Non-Functional Requirements & Constraints

- **Multisite compatibility:** Must run cleanly as a subsite in the `wp.russellheimlich.com` WordPress Multisite network with `russellheimlich.com` domain-mapped.
- **Minimal plugins:** Avoid plugin bloat. Stick to the active core stack (ACF PRO, Query Monitor, Syntax-highlighting Code Block, Sprig & Styleguide mu-plugins), Russell's own `form-dump` plugin, and selectively vetted lightweight IndieWeb plugins (e.g., Webmention / WebFinger) only where justified.
- **Performance:** Maintain the theme's lean frontend posture (no core `wp-block-library` or inline global styles; per-block and per-page CSS registered and enqueued only when rendered).
- **Branding:** Visual identity, typography, and color direction are an explicit design-exploration milestone documented in `/styleguide`.
- **Standards:** Follow WordPress Coding Standards (`vendor/bin/phpcs`) and existing Sprig/Twig + Gulp/SCSS conventions.

## Non-Goals (for v4 Launch)

- Migrating legacy 2006+ v3 content into the v4 WordPress database (clean slate + Nginx redirects to v3 instead).
- Running ActivityPub or migrating Fediverse identity at launch.
- Automated syndication to Facebook.
- Migrating ACF Pro v3 blocks to native Gutenberg blocks prior to launch (evaluate after core features ship).
