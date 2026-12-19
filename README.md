# KM Explore — Cross-Border Travel & Tour Comparison Platform

**KM Explore** is a Laravel 12 web application that helps travelers explore and compare destinations, local food, weather, and culture between **Myanmar** and **South Korea**, browse curated tour packages, submit booking requests, and chat with an AI travel concierge.

---

## Features

- **Destination Catalog**: Browse cities and places across Myanmar and South Korea with food, weather, culture notes, and image galleries.
- **Place Comparison Engine**: Compare any two places side by side, plus admin-curated comparison essays (category, similarity, climate, and history).
- **Tour Packages & Booking Requests**: Browse single-destination or multi-stop bundle tours and submit/manage booking requests while signed in.
- **Traveler Reviews**: 1–5 star ratings and reviews for places and tours.
- **Multilingual Support**: English (`en`), Myanmar (`my`), and Korean (`ko`) UI and dynamic content translations.
- **AI Travel Concierge**: Hybrid RAG chatbot with admin-configurable LLM providers (Gemini / OpenAI).
- **Admin & User Dashboards**: Role-based access (`admin` and `user`) for managing cities, places, categories, comparisons, tours, bookings, translations, AI settings, and contact inquiries.

---

## Tech Stack

- **Backend**: PHP `^8.2`, Laravel `^12.0`
- **Database**: MySQL 8+ / MariaDB (`travelandtour`) — sessions, cache, and queue use database drivers
- **Frontend**: Blade components, Bootstrap 5.3.3 (CDN), Bootstrap Icons 1.11.3 (CDN), custom CSS in `public/assets/css/`
- **Mail**: Laravel Mail (default `log` locally; supports Resend SMTP for outbound delivery)
- **Testing**: Pest PHP (SQLite in-memory)

---

## Prerequisites

Make sure the following are installed on your machine:

- **PHP 8.2 or higher** (with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`)
- **Composer**
- **MySQL / MariaDB** (e.g., via XAMPP, Laragon, or local MySQL service)
- **Git**

> **Note:** Node.js / Vite is included in `package.json` from the Laravel starter template, but custom pages load Bootstrap via CDN and CSS directly from `public/assets/css/`. Running `npm install` / `npm run build` is optional.

---

## Local Setup Guide

### 1. Get the Source Code

Clone the repository or extract the project ZIP into your working folder (for example, `C:\xampp\htdocs\kmexplorer`), then open a terminal inside the project directory:

```bash
cd kmexplorer
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment File (`.env`)

Copy `.env.example` to `.env`:

**macOS / Linux / Git Bash:**
```bash
cp .env.example .env
```

**Windows (PowerShell / Command Prompt):**
```powershell
copy .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 4. Configure & Create the Database

1. Start **MySQL** (e.g., from XAMPP Control Panel).
2. Create an empty MySQL database named `travelandtour` (via phpMyAdmin or MySQL CLI):
   ```sql
   CREATE DATABASE travelandtour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Verify your database credentials in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=travelandtour
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 5. Run Database Migrations & Seed Sample Data

```bash
php artisan migrate --seed
```

> **Important:** Keep `APP_ENV=local` in `.env` when running `php artisan db:seed` / `migrate --seed`. For safety, `DatabaseSeeder` intentionally refuses to seed demo accounts if `APP_ENV=production`.

This seeds:
- Demo Admin & Traveler accounts
- 5 categories, 12 cities, 17 places (Myanmar & South Korea) with media galleries
- 14 curated place comparisons
- 10 published tour packages
- Default AI provider templates & Hybrid RAG knowledge base entries

### 6. Create the Public Storage Symlink

Required so uploaded place thumbnails and gallery images resolve via `public/storage`:

```bash
php artisan storage:link
```

### 7. Start the Application

```bash
php artisan serve
```

Open **http://localhost:8000** in your browser.

---

## Default Seeded Accounts (Local Development Only)

| Role | Email | Password | Dashboard / Redirect |
|------|-------|----------|----------------------|
| **Admin** | `admin@kmexplorer.com` | `password` | `/admin/dashboard` |
| **User** | `user@example.com` | `password` | `/` |

> **Security Reminder:** Change default passwords immediately before deploying to any public or production server.

---

## Optional Configuration

### Email (Password Reset, Email Verification & Contact Form)

- By default, `.env.example` sets `MAIL_MAILER=log`, which writes outgoing emails into `storage/logs/laravel.log` so you can test locally without an external mail service.
- To send real emails using **Resend SMTP**, update these keys in `.env`:
  ```env
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.resend.com
  MAIL_PORT=587
  MAIL_USERNAME=resend
  MAIL_PASSWORD=<YOUR_RESEND_API_KEY>
  MAIL_FROM_ADDRESS="info@yourdomain.com"
  MAIL_FROM_NAME="${APP_NAME}"
  ADMIN_NOTIFICATION_EMAIL=admin@yourdomain.com
  ```

### AI Travel Concierge

- Sign in as Admin and open the **AI Settings** section in `/admin/dashboard` to enter your Gemini or OpenAI API key and activate a provider. Keys are stored encrypted in the database.

### Telegram Database Backup Script (Server Optional)

- `deploy/db_backup_telegram.sh` supports automated MySQL backups to Telegram on Linux servers. It reads `DB_*` and `BACKUP_TG_*` values from `.env` (never hardcode secrets in scripts).

---

## Running Tests

Run the automated Pest test suite (uses an isolated SQLite in-memory database defined in `phpunit.xml`):

```bash
php artisan test
```

---

## Uploading to a New GitHub Repository

If you received this project as a clean source ZIP (without `.git`), you can initialize and push it to your own GitHub repository:

```bash
git init
git add .
git commit -m "Initial commit: KM Explore Laravel application"
git branch -M main
git remote add origin <YOUR_GITHUB_REPO_URL>
git push -u origin main
```

> **Security Note:** `.env`, `/vendor`, `/node_modules`, and log files are already excluded by `.gitignore`. Never commit `.env`, API keys, private keys, or database dumps.
