# Design System

Single token file: `public/assets/css/theme.css`.  
Every page CSS must consume these variables. Do not invent a second palette.

---

## 1. Brand

| Item | Value | Where used |
|------|--------|------------|
| Product name | SilkRoad Voyages | Titles, footer, auth header, emails |
| Navbar wordmark | KM Explorer | `x-navbar` (needs unification — see UI rules) |
| Dashboard mark | SV | `x-dashboard-layout` |
| Voice | Curated, warm, editorial travel. “Ancient paths, modern soul.” |
| Thesis framing | Myanmar ↔ South Korea, never generic worldwide travel |

Until a brand decision is recorded in ADR-001, **SilkRoad Voyages** is the official product name. New UI should not introduce a third name.

---

## 2. Color tokens

```css
--color-primary:        #141414;   /* ink — navbar, headings, primary buttons */
--color-primary-light:  #2C2C2C;
--color-secondary:      #C5A46A;   /* champagne gold — accents, hover, prices */
--color-secondary-hover:#B08F4E;
--color-bg-warm:        #FAFAF8;   /* near-white page canvas */
--color-bg-cream:       #F3F1EC;
--color-text-dark:      #141414;
--color-text-body:      #3D3D3D;
--color-text-muted:     #7A7A7A;
--color-text-light:     #ffffff;
--color-card:           #FFFFFF;
--color-border:         #E8E6E1;
--color-input-bg:       #FFFFFF;
```

Compatibility aliases already exist (`--color-dark`, `--places-primary`, etc.). Prefer the canonical `--color-*` names in new CSS.

### Semantic usage

| Role | Token | Do not |
|------|-------|--------|
| Navbar / hero / headings / primary buttons | `--color-primary` | Use raw `#141414` in new CSS |
| Icons / highlights / hover / prices / labels | `--color-secondary` | Use Bootstrap `btn-warning` |
| Page canvas / main sections | `--color-bg-warm` | Pure `#ffffff` full-bleed except cards |
| Cards / text areas | `--color-card` | Warm beige on form fields |
| Body text | `--color-text-dark` | Navy for long paragraphs |
| Success toast | Bootstrap `bg-success` | Custom green unless added to theme.css |
| Danger / delete | Bootstrap `btn-outline-danger` | Red headings |

Ink headings + champagne gold accents on near-white. Gold hover on primary buttons. Avoid gold-on-white body text (contrast).

---

## 3. Typography

| Token | Stack | Use |
|-------|--------|-----|
| `--font-serif` | Montserrat | Display titles on public pages (`sv-hero__title`, places heroes) |
| `--font-sans` / `--font-family` | Plus Jakarta Sans | Body, UI, forms |
| Auth / dashboard display | Playfair Display (hardcoded in those layouts) | Editorial auth split + dashboard titles |

**Rule:** public marketing pages = Montserrat display + Jakarta body.  
Do not add a fourth family. If dashboard/auth are redesigned, migrate Playfair → Montserrat so the product has one display face.

Weights in use: 400, 500, 600, 700, 800.

Scale (public):

| Style | Treatment |
|-------|-----------|
| Hero title | `clamp` ~2.5–4.5rem, Montserrat 800, tight tracking |
| Section title | Montserrat 700–800, 2–3rem |
| Kicker | 0.75–0.8rem, uppercase, wide letter-spacing, champagne gold |
| Body | 1rem, line-height 1.7–1.85, `--color-text-body` |
| Muted | `--color-text-muted` |

---

## 4. Spacing, radius, shadow

```css
--spacing-xs: 0.5rem;
--spacing-sm: 1rem;
--spacing-md: 1.5rem;
--spacing-lg: 2rem;
--spacing-xl: 3rem;

--radius-sm: 0.5rem;
--radius-md: 0.75rem;
--radius-lg: 1rem;
--radius-xl: 1.5rem;

--shadow-sm: 0 2px 8px rgba(20, 20, 20, 0.08);
--shadow-md: 0 8px 30px rgba(20, 20, 20, 0.12);
--shadow-lg: 0 20px 60px rgba(20, 20, 20, 0.14);
--shadow-card: 0 24px 60px rgba(20, 20, 20, 0.12);

--transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
--container-page: 1200px;
--sidebar-width: 280px;
```

Public content width in CSS is often **1280px** via `.container-site`. Keep that, not Bootstrap `container` alone, on marketing/catalog pages.

Cards: `--radius-lg` or `--radius-xl`, `--shadow-card` or `--shadow-soft`, 1px ink-tinted border `rgba(20, 20, 20, 0.08)`.

---

## 5. CSS file map

| File | Owns |
|------|------|
| `theme.css` | Tokens only |
| `home.css` | Reset, navbar (`km-*`), homepage (`sv-*`), footer |
| `places.css` | Destination index/show (`places-*`) |
| `compare.css` | Compare index and the pair-page picker + duplicated `.sv-btn` |
| `contact.css` | Contact page (`contact-*`) |
| `chatbot.css` | Floating AI Concierge widget (`sv-chatbot__*`) |
| `login.css` | Auth split card (`auth-*`, `.primary-button`) |
| `admin/dashboard.css` | Sidebar shell + `.btn-brand` |

New feature page: new file under `public/assets/css/` + `@push('styles')`. Do not dump large page CSS into a Blade `<style>` block.

---

## 6. Class prefixes

| Prefix | Surface |
|--------|---------|
| `sv-` | Public marketing & floating AI chatbot (`sv-chatbot__*`) |
| `km-` | Navbar / language toggle |
| `places-` | Destination catalog |
| `compare-` | Comparison UI |
| `auth-` / `field-` | Login & register |
| `dashboard-` | Admin/user shell |
| `contact-` | Contact page |

Do not mix prefixes on one component. New public buttons should be `.sv-btn` variants, not a new `.xyz-btn`.

---

## 7. Components

### Buttons

**Public**

```html
<a class="sv-btn sv-btn--primary sv-btn--lg">Primary action</a>
<a class="sv-btn sv-btn--gold">Gold accent / price CTA</a>
<a class="sv-btn sv-btn--white-outline">On dark/hero</a>
```

**Auth**

```html
<button class="primary-button" type="submit">Begin Exploration</button>
```

**Admin**

```html
<button class="btn btn-brand">Save</button>
<a class="btn btn-outline-secondary">Cancel</a>
<button class="btn btn-sm btn-outline-danger">Delete</button>
```

Never use raw Bootstrap `btn-primary` (Bootstrap blue) on branded surfaces.

### Navbar

- Floating glass pill: `rgba(255, 255, 255, 0.7)` + `blur(22px)`. Scrolled: `0.86` opacity. Mobile collapse is a white panel with ink links.
- Adds `.scrolled` after 20px (`layouts/app` script).
- Active link: ink text + gold underline. Beat Bootstrap `.navbar-nav .nav-link.active` with `.km-navbar .navbar-nav .nav-link.km-nav-link.active`.
- Language: globe dropdown, labels EN / MY / KO.
- Auth CTA: ink `.km-nav-cta` on glass; gold hover.

### Forms

- Label above field, muted small helper under.
- Auth inputs: `.field-input` on `--color-input-bg`.
- Always `@csrf` on POST/PATCH/PUT/DELETE.
- Show `@error` inline **and** rely on `<x-toast />` for aggregated validation.

### Toast

`<x-toast />` in every layout. Session keys: `success`, `error`, plus `$errors`. Auto-hide 5s. Bottom-end.

### Cards / stats

Admin dashboard: Bootstrap card, `border-0 shadow-sm`, radius `1rem`, ink stat number.
Places hero stats: glass tiles on ink hero.

### Images

- `display: block; max-width: 100%; height: auto` (home reset).
- Place thumbs: `storage/` via `Place::thumbnailUrl()` or remote `http` URL.
- Prefer `loading="lazy"` below the fold; hero images may be `eager`.
- Do not keep `picsum.photos` in production thesis screenshots.

### Icons

Bootstrap Icons only (`bi bi-*`). Category seeder already stores icon class names (`bi-bank`, `bi-tree`, …).

---

## 8. Motion

Allowed:

- Navbar shadow / background on scroll
- `.sv-fade-up` + IntersectionObserver (threshold 0.15)
- Button hover 0.3s `--transition`
- Smooth in-page anchors

Avoid: long parallax, auto-playing carousels, layout-shifting animations. Honor `prefers-reduced-motion` on any new animation.

---

## 9. Breakpoints

Follow Bootstrap 5: `sm 576`, `md 768`, `lg 992`, `xl 1200`, `xxl 1400`.

Navbar collapses at `xl` (`navbar-expand-xl`).  
Dashboard sidebar: off-canvas below `lg`.  
Places grids: 1 → 2 → 3 columns.

Minimum touch target: 44px for primary nav and form submits.

---

## 10. Assets & cache

```blade
<link href="{{ asset('assets/css/theme.css') }}?v={{ filemtime(public_path('assets/css/theme.css')) }}" rel="stylesheet">
```

Public layout already SRI-hashes Bootstrap CDN. Dashboard layout does **not** — add integrity when touching that layout.

Images uploaded by admin go to `storage/app/public/places/{thumbnails|gallery}` and need `php artisan storage:link`.
