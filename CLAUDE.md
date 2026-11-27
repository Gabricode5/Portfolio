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
index.php                 homepage (#parcours, #projets, #competences, #certifications, #veilles)
style.css / main.js       single shared stylesheet and script
favicon.svg
lib/common.php            config + data: $experiences, $formations, $projets, $veilles, SITE_AUTEUR, LIEN_COMPETENCES, e(), veilleSuivante()
inc/header.php            <!DOCTYPE> → </header> (needs $base, $pageTitle, optional $bodyClass)
inc/footer.php            <footer> → </html> (needs $base)
inc/theme-toggle.php      theme toggle button
inc/project-cards.php     project card grid built from $projets (skips $currentSlug)
inc/related-projects.php  "Autres projets" section for project pages
inc/veille.php            template shared by all veille pages
inc/timeline.php          parcours timeline (needs $entrees; dates formatted by formatPeriode(), "En cours" badge by estEnCours())
assets/                   CV + certificats/
projets/<slug>/index.php  one folder per project, local files in img/ (sources/ for .md/.puml)
veilles/<slug>/index.php  sets variables then includes inc/veille.php
```

**Page pattern:** set `$base` (`''` at root, `'../../'` in `projets/*` and `veilles/*`), `require lib/common.php`, set `$pageTitle` (and `$currentSlug`), include `inc/header.php`, write `<main>`, include `inc/footer.php`.

**Adding a project:** create `projets/<slug>/index.php` from an existing project page and add an entry to `$projets` in `lib/common.php` — homepage and "Autres projets" cards update automatically. Same for veilles with `$veilles`. Experiences (alternances, stages) go in `$experiences` for the parcours timeline (detail page linked via `lien`); if they have a detail page, also add them to `$projets` so they appear as cards.

**Theme system:** `light-theme` / `dark-theme` class on `<body>`, CSS variables in `:root`. `main.js` persists the choice in `localStorage` (falls back to `prefers-color-scheme`).

**Association page (`projets/college-neurodiversite/`):** the association is named (`ASSO_NOM_AUTORISE = true`). Set it to false in `lib/common.php` to hide the name, production site and GitHub links; screenshots in `img/` are cropped to hide the logo (re-copy the originals from the association repo once authorised). `$engagements` feeds the "Engagement associatif" timeline; `'fin' => null` means ongoing.

**Screenshots:** wrap desktop screenshots in `<a class="browser-frame">` (with a `.browser-bar` of three `<i>` dots + `.browser-url`) and mobile ones in `<a class="phone-frame">`; lay them out with `.gallery-duo` (2 columns) or `.gallery-device` (desktop + phone). Plain diagrams use `.project-image`. Capture new screenshots at `--force-device-scale-factor=2`, export as WebP ≤ 1600 px wide, and check both themes.

## Conventions

- File, folder and image names: lowercase kebab-case, no spaces (e.g. `schema-bdd-pmb.png`).
- Use relative links to local files, never absolute `etu.bts-malraux72.net` URLs to this site.
- Section anchors on the homepage: `#parcours`, `#projets`, `#competences`, `#certifications`, `#veilles`.
- Dark theme CSS rules are duplicated per component (`.light-theme .x` / `.dark-theme .x`) — follow the same pattern for new components.
