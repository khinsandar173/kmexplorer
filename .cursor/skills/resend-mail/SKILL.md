---
name: resend-mail
description: Send KM Explore email through the existing outbound Resend SMTP mailer. Use when changing contact notifications, password reset mail, email verification, MAIL_MAILER, RESEND_API_KEY, or when someone mentions Resend, inbound mail, or Receiving. Password reset and email verification do not need a Resend inbox.
---

# Resend mail

KM Explore sends mail. It does not receive mail. Resend Receiving (inbound) is not part of this app and is not required for forgot-password.

## Which mailer is live

Local `.env` uses SMTP, not the Resend transport:

- `MAIL_MAILER=smtp`
- `MAIL_HOST=smtp.resend.com`
- `MAIL_USERNAME=resend`
- `MAIL_PASSWORD` is the Resend API key
- `MAIL_FROM_ADDRESS=info@kmexplorer.com` (must stay on a domain verified in Resend)
- `RESEND_API_KEY` is empty

`config/services.php` `resend.key` is only read when `MAIL_MAILER=resend`. Do not flip the mailer to `resend` while that key is empty. New messages must go through Laravel `Mail::` or a notification `mail` channel so they use the default mailer above.

Never print, log, or commit `MAIL_PASSWORD` or `RESEND_API_KEY`.

## What each email does

| Flow | Recipient | Code |
|------|-----------|------|
| Contact form | `config('mail.admin_address')` (`ADMIN_NOTIFICATION_EMAIL`) | `ContactController` sends `ContactMessageNotification`. Reply-To is the visitor. If sending throws, keep the row and show `pages.contact.mail_failed`. |
| Password reset | The account's own email | `Password::sendResetLink` → `User::sendPasswordResetNotification` → `App\Notifications\ResetPasswordNotification`. |
| Email verification | The account's own email, never `mail.admin_address` | Register, an email change, and `verification.send` call `User::sendEmailVerificationNotification` → `App\Notifications\VerifyEmailNotification`. The link is `verification.verify` and expires in 60 minutes. |

An unknown address gets the same “link sent” session status as a real account. Do not reveal whether the email is registered. A second request for the same address inside 60 seconds uses the broker throttle (`pages.password.throttled`). Both POST routes also use `throttle:5,1`.

The reset link is `password.reset` (`/reset-password/{token}?email=`). `APP_URL` must be the public origin or the link in the email is wrong. Tokens expire in 60 minutes (`config/auth.php`).

## Tests

`phpunit.xml` sets `MAIL_MAILER=array`. Cover reset with `Notification::fake()` and `tests/Feature/Auth/PasswordResetTest.php`. Cover verification with `tests/Feature/Auth/EmailVerificationTest.php`. Do not send a live message from a test or from a browser check against a real account.
