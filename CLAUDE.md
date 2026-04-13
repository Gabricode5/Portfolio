# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the site

This is a static PHP portfolio with no build step. Serve it with a local PHP server:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/index.php`.

## Architecture

The site is a multi-page PHP portfolio with a single shared stylesheet (`style.css`) and script (`main.js`).

**Entry point:** `index.php` — the homepage with sections for projects, skills, certifications, and tech watches (veilles).

**Shared includes:**
- `inc/barre.php` — the theme toggle button, included in every page's `<header>`
- `lib/common.php` — session start, error config, and cookie-based theme tracking; included at the top of all sub-pages
- `lib/track.php` — page tracking logic called by `common.php`

**Sub-pages** all live under `tout/` and follow a consistent pattern:
- Include `lib/common.php` at the very top
- Link back to `style.css` and `main.js` via relative paths (`../../../`)
- Use `<body class="light-theme">` as default; theme toggling is handled by `main.js` via `localStorage`

**Content structure:**
- `tout/projet/` — individual project pages (alternance, BTS project, stage, image classifier)
- `tout/Veille/` — tech watch pages (Cybersecurity, AGI/SLAM, Quantum computing)
- `tout/img/` — shared assets (CV PDF, social icons, certificates)

**Theme system:** Two CSS classes (`light-theme` / `dark-theme`) on `<body>`. CSS variables in `:root` define both palettes. `main.js` persists the choice to `localStorage`. `lib/common.php` also reads a `theme` cookie for server-side awareness (legacy from the `ancienne-v/` version).

**`ancienne-v/`** — archived old version of the site (PHP with cookie-based theming). Not actively maintained.

## Conventions

- All internal links use Windows-style backslashes in `index.php` (e.g., `tout\img\CVGABRIEL.pdf`). On Linux these may not resolve correctly — prefer forward slashes when editing links.
- Sub-pages navigate back to homepage sections using fragment URLs like `../../../index.php#projets-a`.
- Dark theme CSS rules are duplicated per-component (no CSS nesting or variables for dark overrides) — follow the same pattern when adding new components.
