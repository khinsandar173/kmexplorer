# Security Check

Reviewed against the codebase on **2026-09-27**.  
This is a thesis/local app, but several issues will hurt demos and any future public deploy.

Severity: **P0** fix before sharing the app outside localhost · **P1** fix in the next security pass · **P2** harden when time allows.

---

## Already in good shape

| Control | Where |
|---------|--------|
| CSRF on state-changing forms | Blade `@csrf`; Laravel web middleware. Places “Add to Compare” posts the form `_token` in the body as well as `X-CSRF-TOKEN`. A header-only fetch returned 419 in production when the header did not match the session. |
| Login throttle | 5 attempts per email+IP (`AuthenticatedSessionController`) |
| Session regenerate on login | `store()` |
| Logout invalidates session + regenerates token | `destroy()` |
| Passwords hashed | `User` cast `'password' => 'hashed'` |
| Password change requires current password | `ProfileController@updatePassword` |
| Admin CRUD behind `auth` + `admin` | `routes/web.php` |
| Contact POST throttled | 3 per minute and 8 per hour per IP (`throttle:contact`) |
| Contact anti-bot | Honeypot, 4-second minimum on the form, at most one link, duplicate subject blocked for 30 minutes |
| Image upload mime + size | jpeg/jpg/png/webp, max 4096 KB |
| Slug uniqueness | resolved in admin `PlaceController` |
| Country/city consistency | `PlaceRequest` closure |
| Compare pair rules | Any two different places. Same country is allowed. The same place is rejected in `PublicComparisonController` and `StorePlaceComparisonRequest`. |
| Locale allow-list | `en`, `my`, `ko` only |
| Blade escaping | Almost no `{!! !!}` of user input |
| Bootstrap CDN SRI | Public `layouts/app` and `dashboard-layout` |
| Hidden password / remember token | `User::$hidden` |
| City/category delete guards | Refuse if children exist |
| AI provider API keys encrypted at rest | `AiSetting::apiKey()` attribute uses `Crypt::encryptString` |
| Chatbot endpoint rate-limited | `POST /chatbot/message` uses `throttle:20,1` and `max:500` input validation |
| Reviews throttled & authorized | `POST /places/{place}/reviews` and `POST /tours/{tour}/reviews` require `auth` + `throttle:10,1`, integer `rating` 1–5, and one review per user per item; `DELETE /reviews/{review}` enforces owner or `admin` role |

---

## P0 — status

### 1. Default credentials in seeder — guarded

Local seed still creates `admin@kmexplorer.com` / `password` and `user@example.com` / `password`. `DatabaseSeeder` throws if `APP_ENV=production`, so those accounts are not created on a production host by `migrate --seed`.

### 2. `role` mass-assignment — fixed

`User::$fillable` is `name`, `email`, `password`. Admin role is applied with `forceFill` in the seeder.

### 3. Admin routes — fixed

`/admin/dashboard` and `/admin/users` sit in the `auth` + `admin` group with the rest of the admin CRUD.

### 4. Inbox email — fixed

`ContactController` uses `config('mail.admin_address')`, which reads `ADMIN_NOTIFICATION_EMAIL`.

### 5. Forgot-password — fixed

`/forgot-password` and `/reset-password/{token}` use the Laravel password broker and `password_reset_tokens`. The email goes out through the same outbound Resend SMTP mailer as contact mail. Unknown addresses get the same “link sent” message as real accounts. A second request for the same address within 60 seconds is throttled, and the POST routes also use `throttle:5,1`.

---

## P1 — next pass

### 6. FormRequest `authorize()` — fixed

All admin FormRequests (`PlaceRequest`, `TourRequest`, `StoreCityRequest`, `StoreCategoryRequest`, `StorePlaceComparisonRequest`, `UpdateBookingStatusRequest`) explicitly check `$this->user()?->role === UserRole::ADMIN` in addition to route middleware.

### 7. Upload extension — fixed

`PlaceImageService` stores `Str::uuid().'.'.$file->extension()`. The extension comes from the validated file, not the client filename.

### 8. Auth layout CSS link — fixed

`resources/views/components/auth-layout.blade.php` now links `public/assets/css/login.css` with `<link>` and `filemtime()` cache busting instead of `{!! file_get_contents(...) !!}`.

### 9. Dashboard Bootstrap CDN SRI — fixed

`resources/views/components/dashboard-layout.blade.php` now includes the same `integrity` and `crossorigin="anonymous"` attributes on Bootstrap 5.3.3 CSS and JS CDN links as the public layout.

### 10. Language switch is GET that writes session

`GET /language/{locale}` changes locale. A third-party page could force `ko` via an image/link (low impact).

**Do:** optional POST + CSRF, or accept as low risk for a thesis.

### 11. Register throttle — fixed

`register.store` uses `throttle:5,1`. Contact uses a tighter named limiter: 3 per minute and 8 per hour.

### 12. Email verification — fixed

`User` implements `MustVerifyEmail`. Register, email change, and the profile/dashboard Resend buttons send `VerifyEmailNotification` to that account through the same outbound mailer. The link is a 60-minute signed URL (`verification.verify`). It does not go to the admin inbox. Resend is limited to 3 per minute per account. The rest of the site stays open while the badge is unverified.

### 13. Double `Hash::make` + `hashed` cast

Register, profile password, and seeder call `Hash::make` while the model casts `password` as `hashed`. Laravel 12 skips re-hash if already hashed, so login works — but it is easy to break if the cast behavior changes.

**Do:** assign the plain password (`'password' => $request->password`) and let the cast hash it.

### 14. Session not encrypted

`SESSION_ENCRYPT=false` in `.env.example`. Compare cart lives in session (`compare_source_id`) — low sensitivity, but cookies should be `secure` + `http_only` + `same_site=lax` in any public deploy.

### 15. Debug and empty DB password in `.env.example`

`APP_DEBUG=true`, `APP_ENV=local`, `DB_USERNAME=root`, `DB_PASSWORD=`. Correct for XAMPP. Dangerous if copied to production.

**Do:** add a short “production checklist” at the bottom of this file (already listed).

---

## P2 — harden later

| Issue | Note |
|-------|------|
| `User` schema-flexible accessors | Fixed — removed legacy `Schema::hasColumn` accessors from `User.php` and updated migration default to `'user'`. |
| No CSP / security headers | Add in `bootstrap/app.php` or middleware for production. |
| No HTTPS force | Needed only on a public URL. |
| Contact stored in plaintext | Expected; do not log full messages. Mail failure already logs `error` message only. |
| Contact email check | `email:rfc` only, so a DNS outage does not block the form. |
| Reply-To uses submitter email | Correct for inbox reply; beware header injection (Laravel Address object is fine). |
| Admin users page is read-only | Good. Do not add role-edit without an extra confirmation + audit. |
| Tests | Contact abuse, admin deletion, user booking cancellation, and multilingual catalog translation are covered in Pest feature tests. |

---

## Production checklist (when the thesis goes online)

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, strong `APP_KEY`
- [ ] HTTPS, `SESSION_SECURE_COOKIE=true`, consider `SESSION_ENCRYPT=true`
- [ ] Non-root DB user, strong password
- [ ] Do not run `DatabaseSeeder` with default passwords
- [ ] `ADMIN_NOTIFICATION_EMAIL` in env
- [ ] `php artisan storage:link` and deny PHP execution in `storage/`
- [ ] Rate limits on login, register, contact
- [x] Password reset and email verification (same outbound mailer; both go to the account email).
- [ ] Remove `role` from fillable
- [ ] Admin routes all use `admin` middleware
- [ ] Real destination images (no picsum)
- [ ] Hide unfinished nav items

---

## Suggested fix order

1. Email verification now sends a real link to the account email.
2. SRI hashes on the dashboard Bootstrap CDN.
3. Password reset and email verification are built. Remaining auth gap is optional stricter blocking of unverified accounts.
4. Pest test that a normal user cannot open `/admin/users` or `/admin/places`.
