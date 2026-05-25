# sd-wp-theme-boilerplate

WordPress theme boilerplate for Solución Digital projects.

**Stack:** PHP 8.2+, WordPress 6.5+, Vite, SCSS/BEM, Alpine.js, GSAP (dynamic), Gutenberg custom blocks.

---

## Quick start

```bash
git clone git@github.com:israelumaña/sd-wp-theme-boilerplate.git my-client-theme
cd my-client-theme
bash scripts/init.sh
npm install
npm run dev
```

`init.sh` replaces all placeholders (`THEME_NAME`, `THEME_SLUG`, `THEME_PREFIX_`, `THEME_TEXTDOMAIN`, `THEME_VERSION`) throughout the project in one pass.

---

## Development

```bash
npm run dev      # Vite HMR at localhost:5173
npm run build    # Production build → assets/dist/
```

Activate the theme in WordPress admin, then open your Local site. Vite injects assets automatically in dev mode.

---

## Project structure

```
├── functions.php          Loader only (max 50 lines)
├── inc/
│   └── hooks/
│       ├── enqueue.php    Vite dev/prod asset loading
│       └── theme-setup.php  add_theme_support, nav menus
├── src/
│   ├── js/main.js         Alpine.js entry
│   └── scss/
│       ├── main.scss      Entry — imports only
│       ├── abstracts/     Variables and mixins (tokens)
│       └── base/          Reset and typography
├── blocks/                Custom Gutenberg blocks
├── project-context/       Client brief, PRD, issues
└── scripts/init.sh        Theme initializer
```

---

## Claude Code workflow

Open in Claude Code and run `/sd-wp-project-driver` — it reads `project-context/` and guides the full development pipeline.

```
/sd-wp-project-driver          Check current phase and next step
/sd-wp-project-driver status   Full phase checklist
/sd-wp-project-driver phase:3  Jump to a specific phase
```

---

## Rules (enforced by CLAUDE.md)

- `functions.php` is a loader only — all logic in `inc/`
- Prefix all PHP functions with `THEME_PREFIX_`
- No ACF, no Meta Box, no jQuery
- GSAP loaded dynamically per component, never globally
- Sanitize inputs, escape outputs — always
- WCAG 2.1 AA on all Gutenberg blocks
