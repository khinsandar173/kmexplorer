# Project ADRs

Architecture Decision Records for SilkRoad Voyages.  
Status date: **2026-09-27**.

Format: Context → Decision → Consequences.  
`Accepted` = current code. `Proposed` = needs a product call. `Superseded` = do not follow.

---

## ADR-001 — Product name and public mark

**Status:** Accepted

**Context:** Early screens mixed **SilkRoad Voyages**, **KM Explorer**, and a dashboard mark **SV**.

**Decision:** The public name is **KM Explore**. Navbar, footer, auth, dashboard, and `<title>` use that name. Do not reintroduce SilkRoad or SV in the UI.

**Consequences:** Root files `PROJECT_MEMORY.md` and `TRAE.md` still say SilkRoad. They are historical. This folder is the source of truth.

---

## ADR-002 — Laravel 12, custom auth, no Breeze UI

**Status:** Accepted

**Context:** The thesis needs login, roles, and branded screens. Breeze/Jetstream would fight the custom SilkRoad visual language.

**Decision:** Laravel 12 with hand-written `AuthenticatedSessionController` and `RegisteredUserController`. Session guard `web`. No Fortify UI kit.

**Consequences:** Password reset is a hand-written broker flow (`PasswordResetLinkController`, `NewPasswordController`). Email verification is `EmailVerificationController` plus `VerifyEmailNotification`. Both send through the default outbound mailer to the account email. New auth features must be built explicitly.

---

## ADR-003 — Two roles only (`admin`, `user`)

**Status:** Accepted

**Context:** `App\Enums\UserRole` is `ADMIN` / `USER`. The role migration default is still `'customer'`, a leftover name.

**Decision:** Application roles are only `admin` and `user`. Registration always assigns `USER`. Admin is seeded or assigned in code, never from a public form.

**Consequences:** No operator / editor role. The migration default is `'user'`. `role` is excluded from `$fillable` and assigned explicitly via `setRole()` or `forceFill()`.

---

## ADR-004 — Assets: Bootstrap CDN + files in `public/assets/css`

**Status:** Accepted

**Context:** Vite + Tailwind ship with the Laravel skeleton. Custom pages needed a stable look on XAMPP without a Node watch process.

**Decision:**
- Bootstrap 5.3.3 + Bootstrap Icons from CDN (with SRI hashes on both public and dashboard layouts)
- Tokens in `theme.css`
- Page CSS in `public/assets/css/` (`home.css`, `places.css`, `compare.css`, `contact.css`, `login.css`, `admin/dashboard.css`)
- Cache bust with `filemtime`
- Do not compile custom pages through Vite

**Consequences:** `package.json` scripts are unused for product CSS. A future Tailwind rewrite would be a new ADR, not a silent mix.

---

## ADR-005 — Comparison is curated pairs, not an algorithm

**Status:** Accepted

**Context:** The thesis compares food, weather, and culture between Myanmar and Korea. Building a live scoring engine needs APIs and research data the project does not have.

**Decision:** Visitors compare any two places. The page always shows each place's food, culture, and weather. An admin may add a `place_comparisons` row for that pair (`place_a_id`, `place_b_id`, category, prose, climate JSON keyed `a` / `b`, `is_featured`). Lookup matches either order. Same-country pairs are allowed. The same place cannot be compared with itself.

**Consequences:** A missing written pairing is still a useful page. Do not invent similarity scores. Food, weather, and culture on `places` stay editorial text. Existing Myanmar–Korea essays remain, with the Myanmar place stored as side A. The pair page keeps the public two-select form, prefilled, so a visitor who arrived from Add to Compare can change either place without returning to `/compare`.

---

## ADR-006 — Country is a PHP enum stored as `Myanmar` | `Korea`

**Status:** Accepted

**Context:** Need a closed set of countries for filters, admin forms, and pair validation.

**Decision:** `App\Enums\Country` with values `Myanmar` and `Korea`. Label for Korea is “South Korea”. DB columns are enums with those two values.

**Consequences:** Never persist `South Korea` or `KR`. Adding a third country is a migration + enum change. `opposite()` remains on the enum for labels, and comparison no longer requires the opposite country.

---

## ADR-007 — i18n via session locale, three languages (`en`, `my`, `ko`)

**Status:** Accepted (full UI + catalog coverage)

**Context:** Thesis audience is Myanmar + Korea + English readers.

**Decision:** `GET /language/{locale}` stores `locale` in session. `LanguageMiddleware` sets `App::setLocale` for `en` | `my` | `ko`. UI strings live in `lang/{locale}/messages.php` and `lang/{locale}/pages.php`. Seeded catalog content (cities, categories, places, comparisons, tours) lives in `lang/{locale}/catalog.php` and is resolved transparently on public/user routes via Eloquent `Attribute` accessors on `City`, `Category`, `Place`, `PlaceComparison`, and `Tour` without altering database schemas or breaking admin edit forms.

**Consequences:** If an admin edits a seeded record in English so that its DB value diverges from `lang/en/catalog.php`, the custom admin value takes precedence over the static catalog translation.

---

## ADR-008 — Images on the public disk

**Status:** Accepted

**Context:** Admins upload a thumbnail and gallery per place.

**Decision:** `PlaceImageService` stores UUID-named files on the `public` disk under `places/thumbnails` and `places/gallery`. URLs via `asset('storage/...')` or pass-through if the path is already `http`.

**Consequences:** Requires `php artisan storage:link`. Default `.env` `FILESYSTEM_DISK=local` does not affect these calls (disk is passed explicitly). Validate mime/size; prefer `$file->extension()` over the client filename.

---

## ADR-009 — Schema-flexible `User` model

**Status:** Superseded (retired)

**Context:** During early development the `users` table was remade (`name` vs `fullname`/`username`, `role` vs `role_id`). Accessors called `Schema::hasColumn` on every read/write.

**Decision now:** Removed legacy `Schema::hasColumn` accessors from `User.php`. The `users` table uses `name` and `role` (cast to `UserRole`, default `'user'`).

---

## ADR-010 — Admin gate: middleware + FormRequest checks

**Status:** Accepted

**Context:** All `/admin/*` routes sit inside `middleware(['auth', 'admin'])`, and all admin `FormRequest` classes (`PlaceRequest`, `TourRequest`, `StoreCityRequest`, `StoreCategoryRequest`, `StorePlaceComparisonRequest`, `UpdateBookingStatusRequest`) verify `$this->user()?->role === UserRole::ADMIN` in `authorize()`.

---

## ADR-011 — Contact is stored then emailed

**Status:** Accepted

**Context:** Need an inquiry path for the thesis demo without a ticket system.

**Decision:** Validate + insert `contact_messages`. Then `Mail::to(config('mail.admin_address'))` `ContactMessageNotification` with Reply-To = sender. If mail throws, keep the row and show a distinct error. Throttled via `throttle:contact` + honeypot/timing/link checks. Admins can mark messages as read or delete them.

---

## ADR-012 — Guest-first public catalog

**Status:** Accepted

**Context:** A comparison thesis must be usable in a supervisor demo without creating an account.

**Decision:** Places, compare, tours, and contact are public. Auth is required for profile, dashboards, bookings, and all admin writes.

**Consequences:** Compare cart is session-based and disappears when the session expires (120 minutes).

---

## ADR-013 — Testing: Pest + SQLite memory

**Status:** Accepted

**Context:** Laravel default.

**Decision:** Pest feature tests with `RefreshDatabase` covering auth, verification, password reset, public pages, multilingual catalog + search, comparison engine, contact anti-abuse + admin delete, and tour bookings + user cancellation.

---

## ADR-014 — Real dashboard metrics

**Status:** Superseded (real queries shipped)

**Context:** `tours`, `places`, and `bookings` tables are all live and queried directly in `DashboardController::buildStats()`.

---

## ADR-015 — Multi-Provider AI Concierge (`Gemini` / `OpenAI`) with Hybrid RAG

**Status:** Accepted

**Context:** Travelers need an interactive assistant on public pages to ask about Myanmar ↔ South Korea destinations, food, weather, and comparisons without incurring high token costs or vendor lock-in.

**Decision:**
- Strategy Pattern via `App\Services\AI\Contracts\AiProviderInterface`, implemented by `GeminiProvider` (default `gemini-3.8-flash`) and `OpenAiProvider` (default `gpt-4o`), orchestrated by `AiManager`.
- Active provider and encrypted API keys live in `ai_settings` and are cached via `Cache::rememberForever('ai_settings.active')`, automatically invalidated when an admin saves settings in `/admin/ai-settings`.
- `ContextRetrieverService` builds a compact Hybrid RAG prompt context (`< 500 tokens`) combining up to 2 dynamic rows from `places` (with multilingual keyword resolution) and up to 2 static chunks from `knowledge_bases`.

---

## ADR-016 — Dynamic Dashboard Multilingual Content Translations

**Status:** Accepted

**Context:** Static `catalog.php` files require code edits by developers whenever admins add or modify destinations, tours, cities, categories, or comparisons. Admins need direct multilingual authoring capability from the Admin Dashboard without developer intervention.

**Decision:**
- Polymorphic `content_translations` table (`translatable_type`, `translatable_id`, `locale`, `field`, `content`).
- Trait `App\Models\Concerns\HasContentTranslations` added to `Place`, `Tour`, `City`, `Category`, and `PlaceComparison`.
- In Admin Create/Edit forms, dedicated translation tabs allow admins to input Burmese (`my`) and Korean (`ko`) content.
- Attribute accessors prioritize: (1) Database translations entered by admin, (2) Fallback to static `catalog.php` for seeded content, (3) Fallback to canonical English DB columns.
- `AiSeeder` updated with idempotent `firstOrNew` checks ensuring stored API keys are never overwritten on seed execution.

---

## ADR-017 — Polymorphic Traveler Ratings & Reviews (`reviews`)

**Status:** Accepted

**Context:** Travelers need to rate (1–5 stars) and review both Destinations (`Place`) and Tour Packages (`Tour`), while keeping the schema clean, preventing duplicate spam reviews per user, and giving admins a moderation panel.

**Decision:**
- Single polymorphic `reviews` table (`user_id`, `reviewable_type`, `reviewable_id`, `rating` 1–5, optional `title`, `comment`) with a unique constraint on `(user_id, reviewable_type, reviewable_id)`.
- Shared `App\Models\Concerns\HasReviews` trait on `Place` and `Tour` providing `reviews()`, `averageRating()`, `reviewsCount()`, `ratingBreakdown()`, and cascade cleanup on model deletion.
- Reusable `<x-reviews-section>` Blade component styled via `public/assets/css/reviews.css` using `theme.css` tokens, mobile-first down to 320px with 44px touch targets.
- Authenticated users create/update their own review (`throttle:10,1`) and can delete their own review; admins moderate and delete any review at `/admin/reviews`.

---

## Decision log (quick)

| ID | Topic | Status |
|----|--------|--------|
| 001 | Brand name KM Explore | Accepted |
| 002 | Custom Laravel auth | Accepted |
| 003 | Two roles | Accepted |
| 004 | CDN + public CSS | Accepted |
| 005 | Curated comparisons | Accepted |
| 006 | Country enum | Accepted |
| 007 | Session i18n + catalog translation | Accepted |
| 008 | Public-disk images | Accepted |
| 009 | Flexible User model | Superseded (Retired) |
| 010 | Admin middleware + FormRequests | Accepted |
| 011 | Contact persist+mail+delete | Accepted |
| 012 | Guest catalog | Accepted |
| 013 | Pest / SQLite | Accepted |
| 014 | Real dashboard stats | Superseded (Real queries) |
| 015 | Multi-Provider AI Chatbot + Hybrid RAG | Accepted |
| 016 | Dynamic Dashboard Multilingual Translations | Accepted |
| 017 | Polymorphic Traveler Ratings & Reviews | Accepted |

When you overturn one of these, add a new ADR and mark the old one Superseded. Do not silently contradict them in code.

