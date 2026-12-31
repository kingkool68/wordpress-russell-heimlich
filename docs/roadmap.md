# Roadmap & Decisions — Russell Heimlich v4

## Milestones & Phased Plan

### Milestone 0 — Branding & Design Exploration

Treat branding as an explicit design-exploration track prototyped directly in `/styleguide`:

- Define visual identity, color palette, typography scale, spacing rhythm, and editorial voice.
- Document tokens and reusable components in `styleguide/` (`colors`, `typography`, `icons`, `cards`, custom blocks).
- Establish base layout shell (`twig/base.twig`, header, footer) before building out full sections.

### Phase 1 — v4 Launch MVP

Minimum scope required to flip `russellheimlich.com` from v3 (2006) to v4:

- [ ] **Core layout & branding:** Header with minimal `Contact` navigation link; footer with social media links (from `https://kingkool68.net/`).
- [ ] **Homepage (`/`):** Brief intro, latest blog post(s), latest Quip(s), and latest photo slot.
- [ ] **Blog (`post`):** Polished single post, archive, and code block presentation.
- [ ] **Talks (`talk`):** Refine existing `RH_Talks` CPT, archive (`/talks/`), and single talk templates.
- [ ] **Quips (`quip` CPT) + PWA + POSSE:**
	- Register `quip` CPT, REST API support, and metadata (`lat`/`lng`, place, weather snapshot, syndication URLs).
	- Build/connect distraction-free PWA for posting Quips from mobile and desktop.
	- Outbound POSSE syndication to Bluesky (`kingkool68.com`) and Mastodon (`@kingkool68@mastodon.social`).
- [ ] **Contact (`/contact/`):** Integrate Russell's [`form-dump`](https://github.com/Form-Dump/form-dump) plugin.
- [ ] **Legacy redirects:** Configure Nginx server-level redirects from legacy v3 URLs on `russellheimlich.com` to `v3.russellheimlich.com` / `blog.v3.russellheimlich.com`.

### Phase 2 — Digital Garden, Portfolio & Slash Pages

- [ ] **Projects (`project` CPT):** Finalize field schema, build archive + single templates, and feature Projects on the homepage and nav.
- [ ] **Resume (`/resume/`):** Build structured custom blocks mirroring LinkedIn work history.
- [ ] **Photos & `/photo`:** Finalize Quips-vs-Photos model, build curated photo stream with EXIF + backstory, and ship `/photo` slash page.
- [ ] **Webmentions backfeed:** Add Webmention support + microformats2 markup so replies/likes/reposts from Bluesky/Mastodon display on posts and Quips.
- [ ] **Core & playful slash pages:** `/about`, `/colophon` (including `v1`/`v2`/`v3` site history), `/slash`, `/give-me-money` (with `/pay` and `/$` redirects), `/now` (static v1), `/posse`, `/domains`, `/blank`, `/chipotle`.
- [ ] **Navigation expansion:** Expand primary nav beyond `Contact` as sections go live.

### Phase 3 — Technical Playground & Deep Cuts

- [ ] **`/now` real-time telemetry:** Authenticated ingest endpoint + iOS Shortcuts/scripts for phone battery %, charging state, currently playing song, inbox count, etc., with staleness timestamps.
- [ ] **`/uses` showcase:** Dedicated v2 build of a high-craft gear and life-stack page.
- [ ] **Social archive backport:** Import historical Bluesky, Mastodon, and Twitter (`tweets.kingkool68.com`) posts into Quips.
- [ ] **IndieWeb evolution:** Re-evaluate ActivityPub / WebFinger for making `russellheimlich.com` a standalone Fediverse actor.
- [ ] **Block architecture evolution:** Evaluate migrating ACF Pro v3 blocks to native WordPress blocks once features stabilize.

## Key Decisions Log

| Topic | Decision | Rationale |
| --- | --- | --- |
| Stack | Keep WordPress + Sprig + ACF Pro v3 + Gulp/Sass/esbuild on `wp.russellheimlich.com` Multisite | Proven stack Russell likes; focus energy on features, content types, and branding first. |
| Legacy v3 content | Clean-slate database; Nginx redirects to `v3.russellheimlich.com` / `blog.v3.russellheimlich.com` | Avoids carrying 20 years of legacy WP baggage while keeping old links alive. |
| Contact form | Use Russell's `form-dump` plugin | Aligns with minimal-plugin philosophy and dogfoods own tooling. |
| Fediverse / POSSE | Syndicate Quips to existing Bluesky & Mastodon accounts first; defer ActivityPub | Avoids splitting identity or double-posting at launch; keeps migration open for later. |
| Initial navigation | Start with only `Contact` in primary nav; social links in footer | Keeps v1 focused and avoids empty/stub sections in the header. |

## Open Questions

Resolve these before starting implementation of the corresponding phase:

1. **Quips vs. Photos split (Phase 1/2):** Should casual social photos attach directly to `quip` posts with a separate curated `photo` CPT (EXIF + backstory), or should all photos live in one `photo` CPT? Which source drives the homepage "latest photo" and `/photo`?
2. **Quips PWA architecture (Phase 1):** Will the PWA live in a separate repository/subdomain or be served from this WordPress site? Which weather API and reverse-geocoding provider will supply the weather + place snapshot?
3. **POSSE syndication implementation (Phase 1):** Build a custom PHP syndicator on `publish_quip` (Bluesky ATProto + Mastodon REST API) or use an existing bridge/plugin?
4. **Legacy v3 Nginx redirect map (Phase 1):** Inventory the exact URL patterns from `russellheimlich.com` / `blog.v3.russellheimlich.com` that need 301 redirects before DNS cutover.
5. **`project` CPT schema (Phase 2):** Define exact fields, taxonomies, and card/single layout for Projects.
6. **`/now` telemetry sources (Phase 3):** Pick the specific metrics, update cadence, and privacy boundaries (e.g., which stats are safe to publish publicly).
