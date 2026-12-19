# Feature Roadmap

Status date: **2026-11-19**  
Legend: **Done** · **Partial** · **Not started**

This is the live backlog. Update this file when a feature ships or is abandoned.

---

## Now vs next (short)

| State | Features |
|-------|----------|
| **Shipped** | Custom auth, roles, homepage, destinations, curated comparisons, tours and booking requests (with user pending cancellation), polymorphic user ratings & reviews (places + tours + admin moderation), contact inbox (with admin delete), profile/password, real dashboard counts, separate user dashboard, About / Privacy / Terms, full EN / MY / KO localization across UI chrome, seeded catalog content, and dynamic Admin Dashboard translations (including climate fields & dynamic search), Multi-Provider AI Concierge Chatbot (Gemini + OpenAI with Admin live switching & Hybrid RAG context), Wikimedia photos with credits |
| **In progress / incomplete** | None blocking thesis demo |
| **Next build** | Optional: map polish, monthly climate charts |
| **Later / optional** | Social login, API, live weather, payment |

---

## Phase 0 — Platform (done)

| Item | Status | Notes |
|------|--------|-------|
| Laravel 12 scaffold | Done | PHP ^8.2 |
| MySQL + migrations | Done | `travelandtour` |
| Database session/cache/queue | Done | |
| Custom login / register / logout | Done | Rate-limited login |
| `UserRole` ADMIN / USER | Done | |
| Role redirect after auth | Done | Admin → dashboard, user → `/` |
| Seeded demo accounts | Done | Change before public deploy |
| Pest auth tests | Done | `tests/Feature/Auth/*` |
| Bootstrap 5 + custom CSS | Done | Vite unused on custom pages |
| Theme tokens | Done | `theme.css` |
| Toast component | Done | |
| Blade layouts (app / auth / dashboard) | Done | |
| Language switch EN / MY / KO | Done | Full UI chrome (`messages.php`, `pages.php`) + seeded catalog (`catalog.php`) + dynamic Admin Dashboard multilingual translation management (`content_translations`) + multilingual `/places?q=` search |

---

## Phase 1 — Core catalog (done)

| Item | Status | Notes |
|------|--------|-------|
| `categories` + seeder | Done | 5 thesis categories |
| `cities` + admin CRUD | Done | Delete blocked if places exist |
| `places` + slug + geo + food/weather/culture | Done | |
| Place images + thumbnail service | Done | Needs `storage:link` |
| Public `/places` search + country/city filter | Done | Multilingual keyword search (`en`/`my`/`ko`) |
| Public `/places/{slug}` | Done | |
| Admin place create/edit/delete | Done | |

---

## Phase 2 — Comparison engine (done, curated)

| Item | Status | Notes |
|------|--------|-------|
| `place_comparisons` | Done | Any two places. Written notes are optional. Same-country pairs are allowed. |
| Admin comparison CRUD | Done | Climate JSON builder |
| Public compare index | Done | Dual select. `place_a_id` + `place_b_id` redirect to the pair page. |
| Session two-step “add to compare” | Done | Any other place. Fetch posts the form `_token` with the session cookie. |
| Compare pair page | Done | Side-by-side result plus the same picker, prefilled, so the visitor can choose another pair. |
| Featured flag | Done | |
| Pest comparison test | Done | Covered in `ComparisonEngineTest.php` and `PublicPagesTest.php` |

**Not in this phase (still backlog):** live weather API, numeric scoring, food/culture as separate datasets (they are text fields on `places` + notes on the pair).

---

## Phase 3 — Contact & account (done)

| Item | Status | Notes |
|------|--------|-------|
| Public contact form | Done | Throttled `throttle:contact` |
| Persist `contact_messages` | Done | |
| Email notify admin | Done | Uses `config('mail.admin_address')` |
| Admin inbox + mark read + delete | Done | `Admin\ContactMessageController` |
| Profile name/email | Done | |
| Change password | Done | |
| Email verification | Done | Signed link to the account email. Resend on profile and the user dashboard. |
| Forgot / reset password | Done | Outbound mail to the account email. No inbound inbox. |
| Social login | Not started | Optional |

---

## Phase 4 — Admin operations (done)

| Item | Status | Notes |
|------|--------|-------|
| Admin dashboard shell | Done | |
| Real place / tour / booking counts | Done | `buildStats()` queries real tables |
| User list (read-only) | Done | `/admin/users` |
| User edit / ban / role change | Not started | Do not add without extra authz |
| Sidebar Tours / Bookings | Done | Linked to `admin.tours.*` and `admin.bookings.*` |
| Contact message delete | Done | `DELETE /admin/contact-messages/{contactMessage}` |

---

## Phase 5 — Tours & bookings (done) — request only, no payment

| Item | Status | Notes |
|------|--------|-------|
| `tours` + `tour_stops` | Done | One place or a multi-stop bundle |
| Admin tour CRUD | Done | |
| Public tour list / detail | Done | |
| `bookings` | Done | user, tour, date, guests, status, prices |
| Booking request | Done | Pending until an admin confirms. No payment. |
| User booking history & cancel | Done | `/user/bookings` + `PATCH /user/bookings/{booking}/cancel` |
| Admin booking status | Done | pending / confirmed / cancelled |
| Dashboard counts | Done | Real queries |

---

## Phase 6 — Reviews & richer compare (partial — reviews done)

| Item | Status |
|------|--------|
| Polymorphic `reviews` | Done |
| Ratings on places / tours | Done |
| Admin review moderation (`/admin/reviews`) | Done |
| Food / weather / culture as structured metrics | Not started (plain text today) |
| Monthly climate charts | Not started |
| Map (lat/long already on places) | Not started |

---

## Phase 7 — Content, brand, polish (done)

| Item | Status | Notes |
|------|--------|-------|
| Custom homepage | Done | |
| Real photography | Done | Wikimedia Commons via `PlaceMediaSeeder`, with credits |
| Public name KM Explore | Done | ADR-001 |
| About | Done | `/about` — thesis purpose, curated compare, photo credits |
| Privacy / Terms | Done | `/privacy`, `/terms` |
| Footer country filters | Done | `?country=Myanmar` / `Korea` |
| Public page chrome + Catalog i18n | Done | Home, places, compare, tours, bookings, about/legal + all seeded cities, categories, places, comparisons, and tours in `en`/`my`/`ko` |
| SEO titles/meta per page | Done | Layout has title + description |
| User dashboard distinct from admin | Done | `dashboard/user.blade.php` |
| Password reset | Done | `/forgot-password`. |
| Email verification | Done | `/email/verify/{id}/{hash}`. Resend does not mail the admin. |
| Security pass | Done | See `04-security-check.md` |
| Admin / upload / contact / booking tests | Done | 55 Pest tests passing |
| API | Not started | Not required for thesis unless specified |

---

## Suggested build order

1. **Reviews / richer climate charts / interactive map** if optional Phase 6 features are desired after the core thesis demo.

---

## Out of scope unless the brief changes

- Payment gateway
- Live flight/hotel APIs
- Multi-country beyond Myanmar + Korea
- Mobile native apps
- Livewire / Inertia rewrite
- Vite/Tailwind on custom pages
