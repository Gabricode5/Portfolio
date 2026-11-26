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
index.php                 homepage (#projets, #competences, #certifications, #veilles)
style.css / main.js       single shared stylesheet and script
favicon.svg
lib/common.php            config + data: $projets, $veilles, SITE_AUTEUR, LIEN_COMPETENCES, e(), veilleSuivante()
inc/header.php            <!DOCTYPE> → </header> (needs $base, $pageTitle, optional $bodyClass)
inc/footer.php            <footer> → </html> (needs $base)
inc/theme-toggle.php      theme toggle button
inc/project-cards.php     project card grid built from $projets (skips $currentSlug)
inc/related-projects.php  "Autres projets" section for project pages
inc/veille.php            template shared by all veille pages
assets/                   CV + certificats/
projets/<slug>/index.php  one folder per project, local files in img/ (sources/ for .md/.puml)
veilles/<slug>/index.php  sets variables then includes inc/veille.php
```

**Page pattern:** set `$base` (`''` at root, `'../../'` in `projets/*` and `veilles/*`), `require lib/common.php`, set `$pageTitle` (and `$currentSlug`), include `inc/header.php`, write `<main>`, include `inc/footer.php`.

**Adding a project:** create `projets/<slug>/index.php` from an existing project page and add an entry to `$projets` in `lib/common.php` — homepage and "Autres projets" cards update automatically. Same for veilles with `$veilles`.

**Theme system:** `light-theme` / `dark-theme` class on `<body>`, CSS variables in `:root`. `main.js` persists the choice in `localStorage` (falls back to `prefers-color-scheme`).

## Conventions

- File, folder and image names: lowercase kebab-case, no spaces (e.g. `schema-bdd-pmb.png`).
- Use relative links to local files, never absolute `etu.bts-malraux72.net` URLs to this site.
- Section anchors on the homepage: `#projets`, `#competences`, `#certifications`, `#veilles`.
- Dark theme CSS rules are duplicated per component (`.light-theme .x` / `.dark-theme .x`) — follow the same pattern for new components.
