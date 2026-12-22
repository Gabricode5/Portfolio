# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the site

Static PHP portfolio, no build step:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/index.php`.

## Architecture

```
index.php                 homepage (#parcours, #projets, #competences, #certifications)
style.css / main.js       single shared stylesheet and script
favicon.svg               tab icon, light theme (indigo tile, white G, cyan dot); favicon-sombre.svg = dark theme (navy tile, cyan G); apple-touch-icon.png (180×180, light design)
lib/common.php            config + data: $experiences, $formations, $engagements, $projets, SITE_AUTEUR, SITE_URL, SITE_DESCRIPTION, e()
inc/header.php            <!DOCTYPE> → </header> (needs $base, $pageTitle, optional $bodyClass)
inc/footer.php            <footer> → </html> (needs $base)
inc/theme-toggle.php      theme toggle button
inc/project-cards.php     project card grid built from $projets (skips $currentSlug)
inc/related-projects.php  "Autres projets" section for project pages
inc/timeline.php          parcours timeline (needs $entrees; dates formatted by formatPeriode(), "En cours" badge by estEnCours())
assets/                   CV + certificats/
projets/<slug>/index.php  one folder per project, local files in img/ (sources/ for .md/.puml)
```

**Page pattern:** set `$base` (`''` at root, `'../../'` in `projets/*`), `require lib/common.php`, set `$pageTitle` (and `$currentSlug`, plus `$pageDescription` for the share preview), include `inc/header.php`, write `<main>`, include `inc/footer.php`.

**Adding a project:** create `projets/<slug>/index.php` from an existing project page and add an entry to `$projets` in `lib/common.php` (with `image`, a thumbnail from the project's `img/`; add `'cadrage' => 'contain'` for small or very wide images) — homepage and "Autres projets" cards update automatically. Experiences (alternances, stages) go in `$experiences` for the parcours timeline (detail page linked via `lien`); if they have a detail page, also add them to `$projets` so they appear as cards.

**Project page template** (`projets/embedding-lab/` is the reference): `.project-hero` (breadcrumb, title, tags, `.project-lead`, `.project-links` buttons for code/demo/site, `.project-stack` of `.skill-badge` items) → `.project-showcase` (main video or screenshot, optional `.key-figures`; add `.is-narrow` for small images) → `.project-sections` holding numbered `.project-section`s without cards: "Le problème" (or "Le contexte"), "Ce que j'ai construit" (list, then `.block-heading` sub-parts such as Architecture, L'interface, Documents), "Ce que j'en retiens" (paragraph + `.competences-grid.is-grid`). BTS projects keep their codes in `.comp-code` under a "Compétences du référentiel BTS SIO" heading. Pages with two projects repeat the pattern after an `<hr class="project-divider">`, with an `<h2>` title.

**Cache busting:** `style.css` and `main.js` are linked through `fichierVersionne()` (lib/common.php), which appends a hash of the file content, so browsers reload them after every change.

**Share preview:** `inc/header.php` outputs meta description, canonical and Open Graph / Twitter tags built from `SITE_URL` (absolute URLs required). The share image is `assets/apercu-partage.png` (1200×630); regenerate it if the photo, title or employer changes.

**Theme system:** `light-theme` / `dark-theme` class on `<body>`. Each class only redefines the colour tokens (`--bg`, `--surface`, `--raised`, `--text`, `--text-2`, `--text-3`, `--line`, `--accent`…); components use the tokens and are written once. An inline script in `inc/header.php` applies the saved theme before first paint; `main.js` handles the toggle and persists it in `localStorage` (falls back to `prefers-color-scheme`). Both also swap the `#favicon` href (`data-clair` / `data-sombre`) so the tab icon follows the theme.

**Design direction:** indigo accent on a light blue-white background (light), cyan on near-black navy (dark); "AI" background kept on purpose: particle canvas (`main.js`, colour from `--particle`), dot grid and two blurred orbs (`.hero-orb`). IBM Plex Sans + IBM Plex Mono (mono for dates and meta). Weights 400–600, sentence case, no emoji, no gradient text. Spacing on a 4px grid; radii 6 (tags) / 10 (buttons, rows) / 14 (cards).

**Magnetic buttons:** `main.js` pulls the `.btn`, `.social-links a` or `.theme-toggle` nearest to the mouse toward it (spring on the `translate` property, so `transform` stays free for `:active`). New `.btn` elements get it automatically; mouse only, off with `prefers-reduced-motion`.

**Association page (`projets/college-neurodiversite/`):** the association is named (`ASSO_NOM_AUTORISE = true`). Set it to false in `lib/common.php` to hide the name, production site and GitHub links; screenshots in `img/` are cropped to hide the logo (re-copy the originals from the association repo once authorised). `$engagements` feeds the "Engagement associatif" timeline; `'fin' => null` means ongoing.

**Loading skeletons:** every image or video poster sits in a `.skeleton` wrapper (a `<span>`, the image's `<a>`, or `.card-media`), an overlay that fades out once the media has loaded (`.is-ready`, set by the inline script in `inc/header.php`; `.is-instant` skips the fade for cached files). Always set `width` and `height` on the `<img>` / `<video>` so the space is reserved.

**Screenshots:** wrap desktop screenshots in `<a class="browser-frame">` (with a `.browser-bar` of three `<i>` dots + `.browser-url`) and mobile ones in `<a class="phone-frame">`; lay them out with `.gallery-duo` (2 columns) or `.gallery-device` (desktop + phone). Plain diagrams use `.project-image`. Capture new screenshots at `--force-device-scale-factor=2`, export as WebP ≤ 1600 px wide, and check both themes.

## Conventions

- File, folder and image names: lowercase kebab-case, no spaces (e.g. `schema-bdd-pmb.png`).
- Use relative links to local files, never absolute `etu.bts-malraux72.net` URLs to this site.
- Section anchors on the homepage: `#parcours`, `#projets`, `#competences`, `#certifications`.
- New components use the theme tokens, never hard-coded colours; only add a `.dark-theme .x` override when a token can't express it (e.g. `.project-logo`).
- Document links in project pages use `.doc-card` with the arrow SVG `.doc-icon` (no emoji).
