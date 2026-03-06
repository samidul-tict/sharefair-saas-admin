# Design System – Law Manage

Standard color coding, ADA (WCAG 2.1 AA) compliance, and responsive UI.

## Color palette

All colors are chosen for **WCAG 2.1 AA** contrast (≥4.5:1 normal text, ≥3:1 large text and UI). **Single source of truth:** `public/frontend-assets/css/design-tokens.css`. Frontend `style.css` maps `--clr_*` to these tokens; backend `custom.css` repeats only the tokens it needs.

| Token | Hex | Use |
|-------|-----|-----|
| **Primary** | `#006691` | Buttons, links, focus ring, brand |
| **Primary hover** | `#0080b0` | Hover states |
| **Text** | `#1a1a1a` | Body and headings on light background |
| **Text muted** | `#505050` | Secondary text |
| **Success** | `#1e7e34` | Success messages, success buttons |
| **Warning** | `#856404` | Warnings |
| **Danger** | `#b52b2b` | Errors, delete, destructive actions |
| **Background** | `#ffffff` | Page background |
| **Background subtle** | `#f5f5f5` | Cards, sections |
| **Border** | `#ced4da` / `#dee2e6` | Borders, dividers |
| **Footer bg** | `#0a3b4c` | Footer / dark surfaces |
| **Footer link** | `#8fb4c4` | Footer links (on dark) |
| **Footer muted** | `#9ca3af` | Copyright text |

## Uniform & enterprise use

- **Uniform:** All UI colors are defined once in design-tokens; frontend and backend use the same semantic values. No hardcoded hex in footer or buttons; legacy `--clr_*` variables reference `--color-*` so changing the token updates the app.
- **Enterprise-grade:** Restrained palette (one primary blue, neutrals, semantic green/amber/red), WCAG AA contrast, and consistent semantic naming (primary, success, danger, etc.) so themes or rebrands can be done in one place.

## Optional color changes (if rebranding)

- **More corporate:** Use a deeper navy for primary (e.g. `#004b6b` or `#0d47a1`) and keep hover slightly lighter.
- **Softer primary:** Use `#0077b6` or `#0288d1` for a lighter but still accessible blue.
- **Footer:** To match a new primary, set `--color-footer-bg` to a darker shade of the brand (e.g. same hue, lower lightness). Keep `--color-footer-link` and `--color-footer-muted` for contrast on that background.

Do not introduce new ad-hoc hex values in views or CSS; add or change tokens in `design-tokens.css` and reference them.

## Where tokens live

- **Frontend:** `public/frontend-assets/css/design-tokens.css` (full tokens)  
  and `public/frontend-assets/css/style.css` (`:root` with `--clr_*` mapped to the palette).
- **Backend:** `public/backend-assets/css/custom.css` (same semantic colors and overrides).

Use CSS variables in both so one place controls the look.

## Accessibility (ADA / WCAG 2.1 AA)

- **Focus:** Visible 2px outline on keyboard focus (`:focus-visible`) for links, buttons, inputs, selects. No outline removal on `:focus` unless `:focus-visible` is used.
- **Touch targets:** Minimum 44×44px for buttons/links on touch devices (see `design-tokens.css`).
- **Reduced motion:** `prefers-reduced-motion: reduce` disables non-essential animations/transitions in tokens and backend custom CSS.
- **Contrast:** Text and UI use the palette above so contrast ratios meet AA.
- **Skip link:** “Skip to main content” link at top of both frontend and backend; visible on keyboard focus, targets `#main-content`.
- **Landmarks:** Frontend uses `<header role="banner">`, `<main id="main-content" role="main">`, `<footer role="contentinfo">`. Backend uses `<nav aria-label="...">`, `<main id="main-content" role="main">`, sidebar `aria-label="Sidebar"`.
- **Tables:** Data table headers use `scope="col"` (and `scope="row"` where applicable) for screen readers.
- **Forms:** Login and frontend contact/enquiry use `<label for="...">` with matching `id` on inputs. Backend: add `id` to inputs and `for="id"` on labels where missing (countries create/edit done as reference).
- **Images:** Meaningful images have descriptive `alt`; decorative images use `alt=""` and/or `aria-hidden="true"`. Icon-only buttons/links have `aria-label`.
- **Icon-only controls:** Sidebar toggle, fullscreen, user menu, social links, back-to-top have `aria-label` or equivalent.

## Icons

- **Backend:** Sidebar uses **Feather Icons** (`data-feather="monitor"`, etc.). All other actions use **Font Awesome 5** (e.g. `fas fa-plus`, `fas fa-arrow-left`, `fas fa-edit`, `fas fa-trash`, `fas fa-cog`, `fas fa-sign-out-alt`). Sizes: `--icon-size-sm` (1rem) in buttons, `--icon-size-md` (1.25rem) in sidebar.
- **Frontend:** Font Awesome 4.7 CDN + SVG images (e.g. telephone, social). Use `alt=""` for decorative images and `aria-label` for icon-only links.
- **Sizing:** Use CSS variables `--icon-size-sm`, `--icon-size-md`, `--icon-size-lg` from design-tokens so icons scale consistently.

## Buttons

- **Backend:** Use Bootstrap classes: `btn btn-primary` (primary action), `btn btn-secondary` (cancel/secondary), `btn btn-success` (filter/submit), `btn btn-warning` (edit), `btn btn-danger` (delete). Use `btn-sm` for table actions. Buttons with icons: put icon first, then label; `.btn` has `display: inline-flex`, `gap: var(--btn-icon-gap)` so no extra margin classes (e.g. `mr-1`) are needed.
- **Frontend:** Use semantic classes: `btn btn_primary` (primary CTA), `btn btn_secondary` (secondary), `btn_call`, `cta_btn`, `cta_white_btn`, `btn_bg_transparent`. Same rule: icon + label with gap from design tokens; min height respects `--touch-target-min` on touch devices.
- **Pattern:** Always pair icon with text for main actions (e.g. "Add New", "Back", "Edit", "Delete"). Icon-only is OK only when `aria-label` is set (e.g. sidebar collapse, back-to-top).

## Responsive

- **Viewport:** All layouts use `<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">`.
- **Breakpoints (Bootstrap 4 / custom):** xs &lt; 576px, sm ≥ 576px, md ≥ 768px, lg ≥ 992px, xl ≥ 1200px. Frontend uses the same in media queries and Bootstrap grid.
- **Container:**  `max-width: min(1380px, 100vw - 2rem)` with horizontal padding that scales (1rem → 1.5rem → 2rem).
- **Typography:** `clamp()` used for key font sizes in `global.css` (e.g. headings, body).
- **Spacing:** Use the spacing scale in `design-tokens.css` (`--space-1` … `--space-12`) for consistency.
- **Frontend:** Navbar collapses to hamburger below 992px (Bootstrap `navbar-expand-lg`). Footer uses Bootstrap `row`/`col-*` (e.g. `col-12 col-lg-5`, `col-12 col-sm-6 col-lg-4`) so columns stack on small screens; policy links show in footer on mobile (`d-lg-none`) and in sidebar on desktop (`d-none d-lg-block`).
- **Backend:** Top nav and sidebar use template’s collapse/overlay on small screens. Tables are wrapped in `table-responsive`. Section headers and card-header filter forms stack on extra-small screens (custom.css); use `flex-wrap` and full-width controls below 576px.

## Do’s and don’ts

- **Do** use `var(--color-primary)`, `var(--clr_secondary)`, etc. in CSS.
- **Do** add `aria-label` to icon-only buttons/links.
- **Do** use semantic HTML (`<header>`, `<nav>`, `<main>`, `<footer>`, `<button>` vs `<div>`).
- **Don’t** remove focus outlines without providing a visible `:focus-visible` style.
- **Don’t** hardcode hex colors in views; use classes or CSS variables.
- **Do** use one icon set per area (Feather in backend sidebar, Font Awesome elsewhere in backend; FA + SVGs on frontend).
- **Don't** mix arbitrary icon margins; use `.btn` (and its `gap`) for icon+text alignment.
