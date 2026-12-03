# Meridian Financial Academy — Fintech Education Landing Page

A fast-loading, mobile-first homepage built for **Meridian Financial Academy** (a fictional independent financial education company), delivered both as a standalone static site and as a WordPress + Elementor integration package.

## Project Structure

```text
Fintech_landingpage/
├── index.html                                    # Standalone responsive homepage
├── assets/
│   ├── css/styles.css                            # Mobile-first CSS Grid/Flexbox design system
│   └── js/main.js                                # Vanilla JS (mobile nav, filters, planner, form)
├── elementor/
│   └── meridian-homepage-template.json           # Importable Elementor Flexbox Container template
└── wordpress-theme/
    └── meridian-academy/                         # Self-contained WordPress theme
        ├── style.css
        ├── functions.php                         # Asset deferring, WP head cleanup, AJAX form handler
        ├── header.php
        ├── footer.php
        ├── front-page.php
        ├── page-elementor.php
        ├── index.php
        ├── template-parts/homepage-sections.php
        └── assets/
```

## Key Features Included

- **Responsive Sticky Navigation**: Desktop navigation bar with accessible mobile drawer (`aria-expanded`, Escape key close, focus management).
- **Hero Section & Vector Wealth Dashboard**: Clear fiduciary value proposition, dual CTAs, trust metrics, and an inline SVG portfolio trajectory preview (zero raster image weight).
- **Services & Learning Resources**: 4 service pillars plus an interactive filterable resource hub (`All`, `Playbooks`, `Toolkits`, `Workshops`).
- **Interactive Compounding Planner**: Real-time slider calculator showing total contributions vs. compounded growth.
- **Validated Contact Form**: Client-side validation with `aria-live` feedback, wired to work standalone or via WordPress `admin-ajax.php` (`meridian_contact` action with nonce verification and sanitization).

## Performance & Optimization Highlights

- **Zero external CSS/JS frameworks**: Custom CSS (`styles.css`) + ~4 KB vanilla JS (`main.js` loaded with `defer`).
- **Non-blocking font loading**: `preconnect` + `preload` + `media="print" onload="this.media='all'"` with instant system font fallback.
- **0-request iconography**: Inline SVGs for brand mark, icons, and chart graphics.
- **Rendering optimization**: `content-visibility: auto` on below-the-fold sections and `prefers-reduced-motion` support.
- **WordPress bloat removal**: `functions.php` removes emoji scripts, generator tags, oEmbed discovery links, and frontend Dashicons for logged-out visitors.

## Usage

### 1. Standalone Preview
Open `index.html` directly in a browser or serve the directory with any static HTTP server.

### 2. WordPress + Elementor Deployment
1. Zip the `wordpress-theme/meridian-academy/` folder and upload it in **WordPress Admin → Appearance → Themes → Add New → Upload Theme**, then activate it.
2. *(Optional for visual editing in Elementor)*: In **WordPress Admin → Templates → Saved Templates → Import Templates**, upload `elementor/meridian-homepage-template.json`, create a **Home** page using the **Meridian Elementor Full Width** template, insert the imported template, and set it as your static Homepage under **Settings → Reading**.
