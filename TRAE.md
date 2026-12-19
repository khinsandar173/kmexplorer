# TRAE Summary — historical (May 2026)

> **Do not treat this file as the source of truth.** Read `knowledge/` instead. The notes below predate the catalogue, comparisons, tours, and bookings. The public name is **KM Explore**.

# TRAE Summary & Project State

## Project: Cross-Border Travel & Tour Comparison (Korea & Myanmar)

### Core Architecture Decisions
- **Framework**: Laravel 11 (actually Laravel 12.0.1 in `composer.json`).
- **RBAC**: Custom RBAC with `App\Enums\UserRole` (`admin`, `user`).
- **Assets**: Managed in `public/` folder directly. No Vite/Livewire.
- **Cache Busting**: Enforced using `?v={{ filemtime(public_path('assets/css/admin/dashboard.css')) }}` on CSS/JS links.
- **Database**: 
  - Schema-aware `User` model supporting both standard and remade schemas.
  - Tables for `places`, `tours`, `bookings`, `cities` based on university thesis requirements.

### Recent Updates
1. **Authentication System**:
   - Implemented `RegisteredUserController` with default `USER` role assignment.
   - Implemented `AuthenticatedSessionController` with rate limiting and role-based redirects.
   - Redirect Logic: `ADMIN` to `/admin/dashboard`, `USER` to `/` (Welcome page).
   - Created `DatabaseSeeder` with default Admin (`admin@silkroad.com`) and User (`user@example.com`) accounts.
4. **Notification System**:
   - Implemented a global Bootstrap Toast component (`x-toast`) in all layouts.
   - Automatically displays success messages, error messages, and validation errors from the session.
   - Refactored `UserRole` enum to strictly `ADMIN` and `USER`.
2. **Dashboard System**:
   - Created `DashboardController` fetching real project metrics (Active Tours, Destinations, Bookings).
   - Refactored `dashboard-layout.blade.php` to a professional sidebar/topbar architecture.
   - Updated `index.blade.php` with travel-specific sections:
     - Metric Comparison Engine (Food, Weather, Culture).
     - Myanmar vs Korea Destination Split.
     - Top Destinations table with Comparison Scores.
     - Recent Bookings tracker.
3. **Database & Schema**:
   - Added migration `2026_05_18_160000_add_role_to_users_table.php` to align live DB with RBAC logic.
   - Handled `SQLSTATE[42S22]` errors by making the `User` model flexible.

### Developer Instruction
**ALWAYS read this file before starting any session to maintain context of architectural decisions and strict project constraints.**

---
*Last Updated: 2026-05-18*
