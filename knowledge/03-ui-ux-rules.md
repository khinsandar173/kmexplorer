# UI / UX Rules

These rules apply to every new or edited screen. If a current page breaks a rule, treat it as debt and do not copy the mistake.

---

## 1. Product principles

1. **Two countries, one decision.** Every browse/compare screen must make Myanmar vs South Korea obvious. Never hide country.
2. **Curated, not marketplace.** Copy is editorial (“curated journey”, “ancient paths”). Do not look like a booking OTA until tours/bookings exist.
3. **Guests can explore.** Destinations, compare, and contact work without login. Only ask for an account when the action needs identity (profile, admin, future booking).
4. **Any two different places.** Same-country pairs are valid. Reject only when both selects are the same place, and say so. Country stays visible on each place.
5. **Honest UI.** Do not show working Tour / Booking / Forgot Password / Privacy links if the feature is not built. Use disabled state + “Coming soon” or hide the item.

---

## 2. Information architecture

### Public

| Nav label | Target | Rule |
|-----------|--------|------|
| Welcome | `/` | Homepage |
| Destinations | `/places` | Catalog |
| Comparison | `/compare` | Pair picker + results |
| Experiences | `/#why` | Homepage section only until a real page exists |
| About | `/about` | Real page: thesis purpose, curated compare, photo credits |
| Contact | `/contact` | Working form |
| Login / Get Started | `/login`, `/register` | Guest only |
| Dashboard | Role home | Auth only |

Footer **Explore Myanmar / Explore Korea** must pass `country` query (`Myanmar` or `Korea`), not dump users on unfiltered `/places`.

### Admin sidebar

Show wired destinations: Dashboard, Profile, Places, Cities, Categories, Comparisons, Tours, Bookings, Users, Contact Messages, AI Chatbot Settings.

User sidebar must **not** reuse admin analytics copy. A traveler needs: profile, saved/compare shortcut, destinations. Not “Total Bookings: 156”.

---

## 3. Page patterns

### Homepage

- Hero: kicker + title + two CTAs. Primary gold = start journey / register. Outline = destinations (must go to `/places` or `#journeys` if that section lists real places).
- Below fold: philosophy, featured journeys, comparison teaser, final CTA.
- Images need real `alt` text naming place + country.
- Do not use `picsum.photos` for thesis demos if local assets exist.

### Destinations index

- Teal hero with live counts (matched places, countries, cities in filter).
- Filters: keyword, country, city. City list must shrink when a country is selected (already implemented — keep it).
- Empty state: explain filters + link to clear them.
- Each card: thumbnail, name, city, country badge, short description, compare action.
- Pagination: Bootstrap 5 (`Paginator::useBootstrapFive()`).

### Destination show

- Gallery + thumbnail fallback.
- Sections: description, food, weather, culture (hide empty sections).
- Related curated comparisons if any.
- Compare CTA invites any second place. Country stays visible on each card.

### Compare

- Step 1: pick the first place.
- Step 2: pick any other place.
- Session banner when `compare_source_id` is set: name, country, “choose another place”.
- No written pair in the database → still open the side-by-side page from each place's own notes. Do not invent scores.
- Result page keeps the same two-select form, prefilled with the current pair, then side-by-side places, then written category, similarity, climate, and history when they exist. Submitting the form opens the new pair. Do not send the visitor back to `/compare` just to change one place.

### Auth

- Split visual + form. CSRF on every form.
- Login: email, password, remember, and a link to `/forgot-password`. The remember label must not claim “30 days”. Idle sessions last two hours unless remember is checked.
- Register: name, email, password, confirm. Marketing checkbox is optional and currently unused — do not imply it does something.
- After login: admin → admin dashboard; user → homepage (current behavior). Do not surprise users with the admin-looking user dashboard unless that page is redesigned.
- Validation: toast + inline errors. Preserve `old()` on register (login should too).

### Contact

- Fields: name, email, subject, message (min 10).
- Success and “saved but email failed” are different messages — keep both.
- No fake phone/map unless real.

### Admin CRUD

- List → Create / Edit / Delete with confirm on delete.
- Block delete when children exist (city with places, category with comparisons) — already done; keep that UX.
- Image fields: show current thumb + gallery, allow remove checkboxes.
- Country + city must stay consistent (validation already rejects mismatch).
- After save: back to index + success toast.

### Profile

- Name + email; password change in a separate form (`updatePassword` bag).
- Unverified badge is honest today (no verify flow). Either implement verify or remove the badge so it does not look broken.

---

## 4. Interaction rules

1. **Toasts** for success/error/validation. Do not invent a second alert system.
2. **Destructive actions** always `method=POST/DELETE` + `@csrf` + confirm dialog.
3. **Compare add** may be fetch/AJAX (`expectsJson`). Return the JSON shape already used: `status`, `compare_ready`, `message`, optional `redirect_url` / `source_place`. The request must send the form `_token` in the body and `X-CSRF-TOKEN`, with `credentials: 'same-origin'` and a same-origin path. On 419, retry once with `X-XSRF-TOKEN`, then fall back to a normal form POST. Do not send the header alone.
4. **Language switch** is GET + session. Do not lose the current page (`redirect()->back()`).
5. **Active nav** uses `request()->routeIs(...)`.
6. **Loading:** disable compare submit while waiting if AJAX is used; keep the button label explicit (“Comparing…”).
7. **Don’t trap guests.** Footer “My Dashboard” / “My Profile” currently 302 to login — acceptable, but label them so it is obvious.

---

## 5. Content & language

- UI chrome (nav, sidebar) uses `__('messages.*')`.
- Page bodies are English today. When translating a page, move copy into `lang/{en,my,ko}` — do not hardcode three versions in Blade.
- Korean locale code is `ko`. Country enum value is `Korea` (label “South Korea”). Do not store `South Korea` in the DB enum.
- Myanmar copy in `lang/my/messages.php` is formal. Keep that tone.
- Mixed Burmese/English on dashboard metric tiles is allowed as a thesis cue; do not sprinkle Burmese randomly on public English pages unless locale is `my`.

---

## 6. Accessibility

- Every layout: `lang="{{ str_replace('_', '-', app()->getLocale()) }}"`.
- Icon-only controls need `aria-label` (footer socials already do).
- Navbar toggler must keep `aria-expanded` / `aria-controls` (Bootstrap handles this).
- Form inputs have visible `<label for>`.
- Do not use `<section>` as a generic wrapper for form rows (auth pages over-use this). Prefer `<div>` / `<p>` so landmark navigation stays sane.
- Color is not the only country signal — use text badge (“Myanmar” / “South Korea”).
- Navbar **Get Started** / primary CTA must be `--color-primary` on white text (or the reverse). Do not put coral/gold text on a coral button.
- Focus visible on custom buttons (`.sv-btn`, `.km-nav-link`, `.primary-button`).
- Toast: `role="alert"` already set — keep it.

---

## 7. Responsive and professional mobile

The site must look professional from **320px** (iPhone SE / small Android) up to desktop. This is a hard rule, not a nice-to-have.

- Design public pages mobile first. If it breaks at 320px, it is not done.
- At 320px: no horizontal scroll, no overlapping navbar, no truncated primary CTAs, tap targets at least 44px.
- Navbar: hamburger below `xl`. Myanmar and Korean labels must stay on one desktop row (use `nav_*` short strings). Collapse menu stacks full-width buttons.
- Hero buttons stack full-width at 360px and below.
- Place cards and compare columns stack on small screens.
- Compare flow is three steps: first place → second place → read the side-by-side page. Also offer ready written pairs. Do not add a second “compare cart” mental model.
- Admin tables become stacked cards below `md`.
- Booking / tours are planned for later. Do not show them as live features.

Check EN, MY, and KO, and check 320 / 768 / 1280 before finishing UI work.

---

## 8. Empty, error, and edge states

| State | UX |
|-------|-----|
| No places | Seed hint for local; “No destinations match” + clear filters for guests |
| No written comparison | Still show the pair page and the picker. Say the editorial notes are not written yet. |
| Same place twice | Error, keep the visitor on the picker |
| Contact mail fail | Message still saved; tell the user |
| Delete blocked | Error toast with reason |
| 404 place slug | Laravel 404 |
| Validation | Inline + toast |
| Unauthenticated admin URL | Redirect login |
| User hits admin CRUD | Redirect `user.dashboard` (middleware) |

Never show dummy “156 bookings” as if they were real. If the table is missing, hide the stat or label it “Not available yet”.

---

## 9. Do / don’t

**Do**

- Use theme tokens and existing prefixes.
- Cache-bust CSS.
- Keep guest compare + contact working.
- State country on every place chip.
- Confirm deletes.

**Don’t**

- Add Tailwind or Vite-built CSS to custom pages.
- Ship Bootstrap blue primary buttons.
- Link Tours / Bookings / Forgot / Privacy to `#`.
- Auto-generate comparison scores.
- Reuse the admin dashboard for travelers.
- Introduce a new brand name in a single component.
