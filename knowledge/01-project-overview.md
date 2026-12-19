# Project Overview

**Product name:** KM Explore  
**Type:** Cross-border travel & tour comparison website  
**Purpose:** University thesis — help travelers compare destinations, food, weather, and culture between **Myanmar** and **South Korea**.  
**Status date:** 2026-11-19

The comparison engine accepts **any two places**, including two in the same country. Visitors always see food, culture, and weather side by side. An admin can still write a curated pairing — category, similarity, climate, and history — and that essay appears on the same page when it exists.

---

## 1. Users

| Role | Enum value | After login | Can do |
|------|------------|-------------|--------|
| Admin | `admin` | `/admin/dashboard` | Manage cities, places, categories, comparisons, tours, bookings, users (read-only list), contact inbox |
| User | `user` | `/` (homepage) | Browse places, compare, request/cancel pending bookings, contact, edit profile |
| Guest | — | — | Same public catalog + login/register |

Seeded local accounts (change before any public deploy):

- Admin: `admin@kmexplorer.com` / `password`
- User: `user@example.com` / `password`

---

## 2. Tech stack

| Layer | Choice |
|-------|--------|
| Backend | Laravel 12, PHP ^8.2 |
| Database | MySQL `travelandtour` (Pest uses SQLite in-memory) |
| Session / cache / queue | Database drivers |
| Frontend | Bootstrap 5.3.3 CDN + custom CSS in `public/assets/css/` |
| Icons | Bootstrap Icons 1.11.3 CDN |
| Fonts | Montserrat + Plus Jakarta Sans (public); Playfair Display + Jakarta (auth/dashboard) |
| Auth | Custom controllers (no Breeze / Jetstream UI) |
| Mail | Outbound Resend SMTP (`smtp.resend.com`). Contact mail goes to the admin address. Password reset and email verification go to the account email. Inbound receiving is not used. |
| i18n | Session locale: `en`, `my`, `ko` via `LanguageMiddleware` (`lang/{en,my,ko}/{messages,pages,catalog}.php`) |
| Testing | Pest PHP |
| Local server | XAMPP (Apache + MySQL) |
| Vite / Tailwind | Present in `package.json` only — **not used** on custom pages |

---

## 3. Layout architecture

```
<x-layouts.app>            Public pages (home, places, compare, contact)
  ├── <x-navbar />
  ├── <main>{{ $slot }}
  ├── <x-footer />
  ├── <x-chatbot-widget />
  ├── <x-toast />
  ├── @stack('styles')
  └── @stack('scripts')

<x-auth-layout>            Login / register
<x-dashboard-layout>       Admin + user dashboard shell
```

CSS rule: page CSS lives in `public/assets/css/`. Link it with `asset()` + `filemtime()` cache bust. Do not compile custom pages through Vite.

---

## 4. Domain model

```
Country (enum: Myanmar | Korea)
    └── City 1—N Place
                    ├── 1—N PlaceImage
                    ├── 1—N Tour 1—N Booking
                    └── N—N PlaceComparison (via place_a_id + place_b_id, either order)
                                        └── Category
User (role: admin | user)
ContactMessage
AiSetting (provider: gemini | openai)
KnowledgeBase (static RAG chunks)
```

### Tables that exist

| Table | Purpose |
|-------|---------|
| `users` | Auth; `role` (`admin` / `user`, default `'user'`) |
| `password_reset_tokens` | Forgot-password tokens. Link is emailed through the outbound mailer. |
| `sessions` | Database sessions |
| `cache`, `jobs`, … | Framework |
| `categories` | Comparison categories (heritage, nature, urban, coastal, spiritual) |
| `cities` | City + country + `has_airport` |
| `places` | Destination: slug, geo, food/weather/culture text, thumbnail |
| `place_images` | Gallery, `sort_order`, Wikimedia credit |
| `place_comparisons` | Optional written pair for any two places. Climate JSON uses `a` / `b` (legacy `myanmar` / `korea` keys are normalized). |
| `tours` | Single-destination or multi-stop bundle tour packages |
| `tour_stops` | Ordered day stops for multi-stop tours |
| `bookings` | User booking requests (`pending`, `confirmed`, `cancelled`) |
| `contact_messages` | Public inquiry inbox |
| `ai_settings` | Multi-provider LLM config (`gemini`, `openai`), encrypted `api_key`, `model_name`, `is_active`, `temperature`, `max_tokens` |
| `knowledge_bases` | Static domain knowledge chunks for Hybrid RAG (`ContextRetrieverService`) |
| `chat_messages` | Persistent AI concierge chat history for authenticated users |
| `content_translations` | Polymorphic dynamic translations (`locale`, `field`, `content`) managed directly from the Admin Dashboard |
| `reviews` | Polymorphic traveler ratings (1–5 stars) & reviews for `Place` and `Tour` (one review per user per item) |

### Tables that do **not** exist yet

None for the core thesis scope. Tours, tour stops, bookings, reviews, AI settings, chat history, knowledge base chunks, and dynamic content translations all exist. Dashboard counts come from those tables.

### Seeded sample data

- 5 categories
- 12 cities (Yangon, Bagan, Mandalay, Inle Lake, Naypyidaw, Ngapali, Kalaw, Seoul, Busan, Gyeongju, Jeju, Incheon)
- 17 places (9 Myanmar + 8 South Korea) with Wikimedia Commons thumbnails & galleries (`PlaceMediaSeeder`)
- 14 curated comparisons across all 5 categories
- 10 published tours (single-place & multi-stop bundles)
- 2 AI provider configurations (`gemini` / `gemini-3.8-flash` active by default, `openai` / `gpt-4o`) + 6 Hybrid RAG `knowledge_bases` chunks (`AiSeeder`)
- Full `en` / `my` / `ko` translations for all seeded cities, categories, places, comparisons, and tours (`lang/{en,my,ko}/catalog.php`)

---

## 5. Route map

### Public

| Method | URI | Name | Notes |
|--------|-----|------|-------|
| GET | `/` | `welcome` | Homepage |
| GET | `/language/{locale}` | `language.switch` | `en` / `my` / `ko` only |
| GET | `/places` | `places.index` | Multilingual search `q` (`en`/`my`/`ko`), filter `country`, `city_id` |
| GET | `/places/{place:slug}` | `places.show` | |
| GET | `/compare` | `compare.index` | Optional `place_id`. `place_a_id` + `place_b_id` redirect to the pair page. |
| GET | `/compare/pair/{place}/{other}` | `compare.pair` | Any two places. Same picker as `/compare`, prefilled. Written notes if they exist, otherwise place fields side by side. |
| POST | `/compare/add/{place:slug}` | `compare.add` | Session two-step picker. JSON fetch sends the form `_token` in the body and `X-CSRF-TOKEN`. |
| GET | `/compare/{comparison}` | `compare.show` | Redirects to `compare.pair` |
| GET | `/tours` | `tours.index` | |
| GET | `/tours/{tour:slug}` | `tours.show` | |
| GET | `/about` | `about` | Thesis purpose, curated compare, photo credits |
| GET | `/privacy` | `privacy` | |
| GET | `/terms` | `terms` | |
| GET | `/contact` | `contact.create` | |
| POST | `/contact` | `contact.store` | Throttled `throttle:contact` |
| POST | `/chatbot/message` | `chatbot.message` | Throttled `20,1`; Hybrid RAG + active LLM provider |
| DELETE | `/chatbot/history` | `chatbot.clear` | Auth; clears authenticated user's chat history |
| GET/POST | `/login`, `/register` | `login`, `register` | Guest |
| GET/POST | `/forgot-password` | `password.request`, `password.email` | Guest. Unknown emails get the same success message. |
| GET/POST | `/reset-password/{token}` | `password.reset`, `password.update` | Guest. Token expires in 60 minutes. |
| POST | `/logout` | `logout` | Auth |

### Authenticated (`auth`)

| Method | URI | Name | Extra check |
|--------|-----|------|-------------|
| GET | `/user/dashboard` | `user.dashboard` | Controller `ensureRole(USER)` |
| GET | `/user/bookings` | `bookings.index` | User booking history |
| POST | `/tours/{tour:slug}/bookings` | `bookings.store` | Create pending booking |
| PATCH | `/user/bookings/{booking}/cancel` | `bookings.cancel` | Cancel own pending booking |
| POST | `/places/{place:slug}/reviews` | `reviews.places.store` | Throttled `10,1`; create/update own place review |
| POST | `/tours/{tour:slug}/reviews` | `reviews.tours.store` | Throttled `10,1`; create/update own published tour review |
| DELETE | `/reviews/{review}` | `reviews.destroy` | Owner or admin only |
| GET/PATCH | `/profile` | `profile.edit` / `profile.update` | Any auth user |
| PUT | `/profile/password` | `profile.password` | Current password required |
| GET | `/email/verify/{id}/{hash}` | `verification.verify` | Signed. Marks that account verified. |
| POST | `/email/verification-notification` | `verification.send` | Resend to the account email. 3 per minute. |

### Admin CRUD (`auth` + `admin`)

`/admin/dashboard`, `/admin/users`, `/admin/places`, `/admin/cities`, `/admin/categories`, `/admin/comparisons`, `/admin/tours`, `/admin/bookings`, `/admin/reviews`  
`/admin/contact-messages` (index, show, mark read, destroy)  
`/admin/ai-settings` (index, update provider/keys, store/delete RAG knowledge chunks)

---

## 6. Key application files

| Area | Path |
|------|------|
| Routes | `routes/web.php`, `routes/auth.php` |
| Admin gate | `app/Http/Middleware/EnsureUserIsAdmin.php` |
| Locale | `app/Http/Middleware/LanguageMiddleware.php` |
| Roles / countries | `app/Enums/UserRole.php`, `app/Enums/Country.php` |
| Image uploads | `app/Services/PlaceImageService.php` |
| AI Module (Strategy + Hybrid RAG) | `app/Services/AI/Contracts/AiProviderInterface.php`, `app/Services/AI/Providers/{GeminiProvider,OpenAiProvider}.php`, `app/Services/AI/{AiManager,ContextRetrieverService}.php`, `app/Providers/AiServiceProvider.php` |
| Theme tokens | `public/assets/css/theme.css` |
| Page CSS | `home.css`, `places.css`, `compare.css`, `contact.css`, `chatbot.css`, `login.css`, `admin/dashboard.css` |
| Lang keys | `lang/{en,my,ko}/messages.php`, `pages.php`, `catalog.php` |

---

## 7. Comparison flow (current product)

1. Visitor adds Place A → session stores `compare_source_id`.
2. Visitor adds any other place. The same place is rejected. Country does not matter.
3. App opens `/compare/pair/{place}/{other}`.
4. That page shows the same two selects as `/compare`, already set to the current pair, so the visitor can choose a different pair without going back.
5. Food, culture, and weather from each place are always shown.
6. If one or more `place_comparisons` rows match that pair in either order, those written notes are shown too.

`/compare/{comparison}` redirects to the pair page. There is no auto-score or live weather API.

Add to Compare is `fetch` from the places index. It posts to the page's own path with `credentials: 'same-origin'`, puts the form `_token` in the body, and also sends `X-CSRF-TOKEN`. A header-only request can 419 when that header does not match the session. On 419 the script retries with the `XSRF-TOKEN` cookie, then submits the form normally.

---

## 8. Known product notes

1. i18n covers both UI chrome (`messages.php`, `pages.php`) and all seeded catalog content (`catalog.php` via model attribute accessors on `City`, `Category`, `Place`, `PlaceComparison`, and `Tour`). Admin edit forms continue to show/edit the canonical English DB columns.
2. Password reset and email verification email the account owner. Neither needs a Resend inbound inbox.
3. Unverified accounts can still browse. The badge clears when they open the signed link.
4. Root docs `PROJECT_MEMORY.md` / `TRAE.md` describe the May 2026 app. Use `knowledge/` instead.
5. Login “remember me” keeps the browser signed in. Idle sessions still end after `SESSION_LIFETIME` (120 minutes) when remember is off.

---

## 9. Local run

```bash
composer install
copy .env.example .env
php artisan key:generate
# set DB_* to MySQL travelandtour
php artisan migrate --seed
php artisan storage:link
```

Serve via XAMPP Apache document root `htdocs/travelandtour/public` or `php artisan serve`.
