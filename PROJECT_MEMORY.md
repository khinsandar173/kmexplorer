# PROJECT MEMORY — historical (May 2026)

> **Do not treat this file as the source of truth.**
> The live notes are in `knowledge/`. This file describes the app before destinations, comparisons, tours, and bookings existed. The public name is now **KM Explore**, not SilkRoad Voyages.

---

## 1. Project Overview & Core Logic

**Project Name:** SilkRoad Voyages
**Type:** Cross-Border Travel & Tour Comparison Website (South Korea vs. Myanmar)
**Purpose:** University thesis project — enables users to compare travel destinations, tour packages, food, weather, and culture between South Korea and Myanmar.
**Framework:** Laravel 12 (PHP ^8.2)
**Frontend:** Bootstrap 5.3.3 (CDN) + custom CSS in `public/assets/css/`. No Vite/Livewire for custom pages (Vite exists only for the default welcome scaffold).
**Database:** MySQL (`travelandtour`)
**Session/Cache/Queue:** All database-driven
**Testing:** Pest PHP with SQLite in-memory

### Brand Identity
- **Primary Color:** `#023446` (deep teal)
- **Secondary Color:** `#f6c144` (gold)
- **Background:** `#faf8f5` (warm off-white)

### Authentication & Authorization
- Custom auth (no Breeze/Jetstream UI kits — controllers are custom-built)
- Role-based access via `App\Enums\UserRole` enum: `ADMIN`, `USER`
- Admin redirect → `/admin/dashboard`
- User redirect → `/` (welcome page)
- Default seeded accounts:
  - Admin: `admin@silkroad.com` / `password`
  - User: `user@example.com` / `password`

---

## 2. Database Schema & Relationships

### 2.1 Existing Tables

#### `users`
| Column              | Type         | Notes                          |
|---------------------|--------------|--------------------------------|
| id                  | bigint (PK)  | Auto-increment                 |
| name                | string       |                                |
| email               | string       | Unique                         |
| email_verified_at   | timestamp    | Nullable                       |
| password            | string       | Hashed via cast                |
| role                | string(50)   | Default `'customer'` (migration), app uses `'admin'`/`'user'` |
| remember_token      | string       |                                |
| created_at / updated_at | timestamps |                              |

> **Known inconsistency:** Migration sets default role to `'customer'`, but the `UserRole` enum and seeder use `'admin'`/`'user'`. Functionally works because the seeder explicitly sets the role.

#### `password_reset_tokens`
| Column     | Type      | Notes   |
|------------|-----------|---------|
| email      | string (PK) |       |
| token      | string    |         |
| created_at | timestamp | Nullable |

#### `sessions`
| Column        | Type     | Notes              |
|---------------|----------|--------------------|
| id            | string (PK) |                 |
| user_id       | foreignId | Nullable, indexed |
| ip_address    | string(45) | Nullable         |
| user_agent    | text     | Nullable           |
| payload       | longText |                    |
| last_activity | integer  | Indexed            |

#### `cache` / `cache_locks` (Laravel framework)
#### `jobs` / `job_batches` / `failed_jobs` (Laravel queue)

### 2.2 Planned Tables (Not Yet Created)

These are the core domain tables required for the comparison platform:

- **`cities`** — Cities in Korea and Myanmar
- **`places`** / **`destinations`** — Tourist destinations within cities
- **`tours`** / **`tour_packages`** — Tour packages linking destinations
- **`bookings`** — User bookings for tour packages
- **`reviews`** — User reviews/ratings for destinations or tours (TBD)
- **`comparisons`** — Comparison data for food, weather, culture metrics (TBD)

### 2.3 Model Summary

| Model  | File                    | Relationships | Notes |
|--------|-------------------------|---------------|-------|
| `User` | `app/Models/User.php`   | None defined  | Schema-flexible; supports both `name`/`fullname`/`username` and `role`/`role_id` columns adaptively |

---

## 3. Current File Structure

```
app/
├── Enums/
│   └── UserRole.php                    # ADMIN, USER enum
├── Http/
│   └── Controllers/
│       ├── Controller.php              # Abstract base
│       ├── DashboardController.php     # admin(), user(), users(), buildStats()
│       └── Auth/
│           ├── AuthenticatedSessionController.php   # Login/Logout
│           └── RegisteredUserController.php         # Registration
├── Models/
│   └── User.php                        # Only model so far
└── Providers/
    └── AppServiceProvider.php          # Bootstrap 5 paginator

resources/views/
├── welcome.blade.php                   # Homepage content only (uses <x-layouts.app>)
├── login.blade.php                     # SilkRoad branded login
├── register.blade.php                  # Registration form
├── components/layouts/
│   └── app.blade.php                   # Public-facing master layout (<html>, <head>, assets, @stack) → <x-layouts.app>
├── dashboard/
│   ├── index.blade.php                 # Shared admin/user dashboard (demo data)
│   └── users.blade.php                 # Admin user management list
└── components/
    ├── navbar.blade.php                # <x-navbar /> — site navbar + mobile menu
    ├── footer.blade.php                # <x-footer /> — site footer with links & social
    ├── auth-layout.blade.php           # Auth pages shell
    ├── dashboard-layout.blade.php      # Sidebar + topbar layout
    └── toast.blade.php                 # Bootstrap toast notifications

public/assets/css/
├── home.css                            # Homepage styling (~560 lines, responsive, animations)
├── login.css                           # Auth pages styling (~506 lines)
└── admin/
    └── dashboard.css                   # Dashboard styling (~325 lines)

routes/
├── web.php                             # Main routes
├── auth.php                            # Auth routes (login/register/logout)
└── console.php                         # Artisan commands

database/
├── migrations/                         # 4 migration files
├── seeders/DatabaseSeeder.php          # Admin + User seed
└── factories/UserFactory.php           # Standard factory
```

---

## 4. Route Map

| Method | URI                | Name              | Middleware | Controller/Handler                  |
|--------|--------------------|--------------------|------------|--------------------------------------|
| GET    | `/`                | `welcome`          | —          | Closure → `welcome` view            |
| GET    | `/login`           | `login`            | `guest`    | `AuthenticatedSessionController@create`  |
| POST   | `/login`           | `login.store`      | `guest`    | `AuthenticatedSessionController@store`   |
| GET    | `/register`        | `register`         | `guest`    | `RegisteredUserController@create`        |
| POST   | `/register`        | `register.store`   | `guest`    | `RegisteredUserController@store`         |
| POST   | `/logout`          | `logout`           | `auth`     | `AuthenticatedSessionController@destroy` |
| GET    | `/admin/dashboard` | `admin.dashboard`  | `auth`     | `DashboardController@admin`              |
| GET    | `/admin/users`     | `admin.users`      | `auth`     | `DashboardController@users`              |
| GET    | `/user/dashboard`  | `user.dashboard`   | `auth`     | `DashboardController@user`               |

---

## 5. Current Development State

### Completed
- [x] Laravel 12 project scaffolding
- [x] Custom authentication system (login, register, logout)
- [x] Role-based access control (UserRole enum: ADMIN / USER)
- [x] Admin dashboard with travel-themed UI (stats cards, comparison analytics shell)
- [x] User dashboard route (shares same view as admin)
- [x] Admin user management page (read-only paginated list)
- [x] Toast notification system (success, error, validation)
- [x] Database seeder with test accounts
- [x] Pest auth tests (login, register, logout, role redirect)
- [x] SilkRoad Voyages brand styling (login page, dashboard)
- [x] Bootstrap 5 pagination integration

### In Progress
- (none currently)

### Recently Completed
- [x] Refactored homepage into DRY Blade architecture (layout + navbar/footer components) — 2026-05-27
- [x] Custom homepage (replaced default Laravel welcome.blade.php) — 2026-05-27

### Known Issues & Inconsistencies
1. ~~**`welcome.blade.php`** is still the default Laravel page~~ — **RESOLVED**: Custom homepage created (2026-05-27)
2. **Login/Register redirect** sends users to `welcome` route, but `user.dashboard` route exists unused
3. **Role migration default** is `'customer'` vs enum values `'admin'`/`'user'`
4. **Dashboard sidebar links** for Destinations, Tours, Bookings point to `#` (not wired)
5. **Dashboard stats** fall back to hardcoded dummy values (12 tours, 48 destinations, 156 bookings)
6. **No images** exist in public assets
7. **Vite/Tailwind** still in scaffold but custom pages use direct CSS — minor inconsistency

---

## 6. Pending Tasks / Todo List

### Phase 1: Core Domain (Database & Models)
- [ ] Create `cities` migration and model (name, country [korea/myanmar], description, image, etc.)
- [ ] Create `places`/`destinations` migration and model (city_id FK, name, description, images, category, country, coordinates, etc.)
- [ ] Create `tours`/`tour_packages` migration and model (destination_id FK, title, description, price, duration, itinerary, etc.)
- [ ] Create `bookings` migration and model (user_id FK, tour_id FK, booking_date, status, guests, total_price, etc.)
- [ ] Create `reviews` migration and model (user_id FK, reviewable polymorphic, rating, comment)
- [ ] Create `comparisons` migration/seeder (food, weather, culture metrics for Korea vs Myanmar)
- [ ] Define all Eloquent relationships across models

### Phase 2: Admin CRUD
- [ ] Admin CRUD for Cities
- [ ] Admin CRUD for Destinations/Places
- [ ] Admin CRUD for Tour Packages
- [ ] Admin booking management
- [ ] Wire dashboard sidebar links to actual routes
- [ ] Replace dummy dashboard stats with real queries

### Phase 3: User-Facing Features
- [x] Custom landing page (replace default welcome.blade.php) — DONE 2026-05-27
- [ ] Destination browsing & search (Korea vs Myanmar comparison view)
- [ ] Tour package listing & detail pages
- [ ] Booking flow (select tour → book → confirmation)
- [ ] User booking history
- [ ] Review/rating system

### Phase 4: Comparison Engine
- [ ] Food comparison (Korean cuisine vs Myanmar cuisine)
- [ ] Weather comparison (climate data by month/season)
- [ ] Culture comparison (festivals, customs, travel tips)
- [ ] Side-by-side destination comparison tool

### Phase 5: Polish & Extras
- [ ] Password reset / forgot password flow
- [ ] Image upload and management
- [ ] SEO and meta tags
- [ ] Social login (Google/Apple) — UI exists, backend needed
- [ ] API layer (if needed)
- [ ] Performance optimization
- [ ] Comprehensive test coverage

---

## 7. Tech Stack Summary

| Layer       | Technology                          |
|-------------|--------------------------------------|
| Backend     | Laravel 12 (PHP 8.2+)              |
| Database    | MySQL                               |
| Frontend    | Bootstrap 5.3.3 (CDN), custom CSS  |
| Icons       | Bootstrap Icons (CDN)               |
| Auth        | Custom (no Breeze/Jetstream UI)     |
| Testing     | Pest PHP + PHPUnit                  |
| Dev Server  | XAMPP (Apache + MySQL)              |
| Bundler     | Vite (scaffold only, not actively used for custom pages) |

---

## 8. Operational Rules

> These rules govern all AI interactions with this project:

1. **BEFORE** starting any task → READ this `PROJECT_MEMORY.md` to regain full context.
2. **AFTER** completing any task → UPDATE this `PROJECT_MEMORY.md` with changes made.
3. All CSS goes in `public/assets/css/` — do NOT use Vite for custom pages.
4. Use Bootstrap 5.3.3 CDN for all UI components.
5. Follow existing naming conventions (controllers, views, routes).
6. Cache-bust CSS with `?v={{ filemtime() }}` pattern.
7. Maintain role-based access control on all new routes.

---

### Layout Architecture (DRY Pattern)
```
<x-layouts.app>          → Master layout for all public-facing pages
  ├── <x-navbar />       → Reusable navbar + mobile menu component
  ├── <main>{{ $slot }}  → Page-specific content injected here
  ├── <x-footer />       → Reusable footer component
  ├── <x-toast />        → Toast notifications
  ├── @stack('styles')   → Per-page CSS injection point
  └── @stack('scripts')  → Per-page JS injection point

<x-auth-layout>          → Auth pages layout (login, register)
<x-dashboard-layout>     → Dashboard pages layout (admin, user)
```

*Last Updated: 2026-05-27*
*Last Action: Refactored homepage into DRY Blade architecture — extracted layouts/app.blade.php, components/navbar.blade.php, components/footer.blade.php*
