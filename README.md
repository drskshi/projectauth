# Secure System — Laravel Authentication Application

A Laravel **13** web application that demonstrates **multi-step authentication**: strong password rules, **Google reCAPTCHA v2** on registration, **email OTP** for signup verification and for every login, **password reset**, optional **“remember me”**, **rate limiting**, and a **light/dark** theme. The default product name is **Secure System** (`APP_NAME`).

---

## Table of contents

1. [Features](#features)
2. [Technology stack](#technology-stack)
3. [User flows](#user-flows)
4. [Security measures](#security-measures)
5. [Project structure (high level)](#project-structure-high-level)
6. [Environment configuration](#environment-configuration)
7. [Installation and local setup](#installation-and-local-setup)
8. [Additional documentation (report text files)](#additional-documentation-report-text-files)

---

## Features

| Area | Description |
|------|-------------|
| **Registration** | Username (alphanumeric + underscore), unique email, **date of birth** (must be **18+**), strong password with confirmation, reCAPTCHA v2. |
| **Signup OTP** | After register, a **6-digit code** is emailed; valid **5 minutes**; stored **hashed**; success redirects to **login** with a “account verified” message. |
| **Login** | Email + password; user must be **email-verified**; then **login OTP** emailed; “Remember me” supported after OTP success. |
| **Password reset** | Laravel’s built-in reset flow: forgot password → email link → new password (same strength rules as register). |
| **Dashboard** | Authenticated area showing profile summary including date of birth when set. |
| **UI/UX** | Tailwind CSS v4-style setup, teal/slate branding, **theme toggle** (persisted in `localStorage`), **show/hide password** on forms, custom **favicon**. |
| **Throttling** | Per-route limits on sensitive POST endpoints (see [Routes](#routes-summary)). |

---

## Technology stack

- **PHP** `^8.3`
- **Laravel** `^13.0`
- **Database**: SQLite by default in `.env.example` (MySQL/MariaDB supported via standard Laravel config)
- **Frontend**: Vite, Tailwind CSS, minimal vanilla JS (`theme.js`, `password-toggle.js`)
- **Mail**: SMTP (e.g. Gmail) for OTP and password reset emails
- **Third party**: Google reCAPTCHA v2 (server-side verify via `RecaptchaService`)

---

## User flows

### Registration and verification

1. User opens **Register**, completes form + reCAPTCHA.
2. Server validates input and reCAPTCHA; creates user with `email_verified_at = null`.
3. `Otp::issue()` creates a **signup** OTP (deletes prior signup OTPs for that email).
4. `OtpMail` sends the plain code (only in email).
5. User enters code on **Register verify**; on success, `email_verified_at` is set, session key cleared, session regenerated, redirect to **Login** with status message.

### Login with second factor (email OTP)

1. User submits email + password on **Login**.
2. Credentials checked with `Auth::validate`; user must be verified.
3. **Login** OTP issued and emailed; `login_otp_user_id` and `login_remember` stored in session.
4. User submits 6-digit code on **Login verify**; on success, OTP row removed, session regenerated, `Auth::login` with remember flag, redirect to **Dashboard** (or intended URL).

### Password reset

1. **Forgot password** → `Password::sendResetLink`.
2. User follows emailed link → **Reset password** with token + new password.

### Logout

- POST **logout** invalidates session and regenerates CSRF token.

---

## Security measures

- **Passwords**: Bcrypt (Laravel `hashed` cast); minimum **8** characters with **mixed case**, **numbers**, and **symbols** (register + reset).
- **OTP storage**: **bcrypt hash** of the 6-digit code; not stored in plain text.
- **OTP lifecycle**: **5-minute** expiry; successful verify **deletes** the row; new issue **deletes** previous OTPs for same email + purpose.
- **Session**: Regenerated after sensitive steps (verify, login verify, logout).
- **reCAPTCHA**: Server-side POST to Google `siteverify` with secret key.
- **TLS for reCAPTCHA**: Configurable CA bundle; default **`storage/certs/cacert.pem`** to reduce **cURL error 77** on Windows when system CA is misconfigured.
- **Rate limiting** (Laravel `throttle` middleware on routes): e.g. register/login POST **5 per minute**, forgot-password **3 per minute**, reset **5 per minute**, OTP verify endpoints **10 per minute** (see `routes/web.php`).

---

## Routes summary

| Method | Path | Name | Notes |
|--------|------|------|--------|
| GET | `/` | `home` | Welcome page |
| GET | `/favicon.ico` | `favicon` | Serves `public/favicon.png` |
| GET/POST | `/register`, `/register/verify` | `register`, `register.store`, `register.verify`, `register.verify.store` | Guest |
| GET/POST | `/login`, `/login/verify` | `login`, `login.store`, `login.verify`, `login.verify.store` | Guest |
| GET/POST | `/forgot-password`, `/reset-password/{token}`, POST `/reset-password` | Password reset names | Guest + throttle |
| GET | `/dashboard` | `dashboard` | Auth |
| POST | `/logout` | `logout` | Auth |
| GET | `/up` | (health) | Laravel default |

---

## Project structure (high level)

```
app/
  Http/Controllers/     AuthController, PasswordResetController, DashboardController
  Mail/OtpMail.php      OTP mailable
  Models/User.php       Authenticatable, username, DOB, hashed password
  Models/Otp.php        issue(), verify(), purposes signup|login
  Services/RecaptchaService.php
database/migrations/    users, sessions, password_reset_tokens, otps, date_of_birth
database/seeders/       DemoUsersSeeder (optional demo accounts)
resources/views/        welcome, layouts (auth, dashboard), auth/*, components, emails/otp
resources/js/           app.js → bootstrap, theme, password-toggle
public/favicon.png      Site favicon
storage/certs/cacert.pem  Optional bundled CA for outbound HTTPS (reCAPTCHA)
```

Key Blade components: `theme-toggle`, `theme-script`, `favicon-links`, `password-input`.

---

## Environment configuration

Copy `.env.example` to `.env` and set at minimum:

- `APP_KEY` — `php artisan key:generate`
- `APP_URL` — must match how users open the site (affects password reset links)
- `DB_*` — SQLite path or MySQL credentials
- **Mail** — `MAIL_*` for sending OTPs and reset emails
- **reCAPTCHA** — `RECAPTCHA_SITE_KEY` (frontend), `RECAPTCHA_SECRET_KEY` (backend)
- Optional: `CURL_CA_BUNDLE_PATH` — custom CA file, or `false` to disable verify (not recommended)

reCAPTCHA keys must allow your **hostname** (e.g. `localhost`, `127.0.0.1`) in the Google admin console.

---

## Installation and local setup

From the `auth-app` directory:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Optional demo users:

```bash
php artisan db:seed
```

During development you can use `npm run dev` for Vite HMR. Ensure `public/build/manifest.json` exists or `public/hot` is present for Vite; otherwise some layouts skip loading compiled assets (theme/password toggle may not run without JS).

---

## Additional documentation (report text files)

Plain-text chapters for reports and submissions live in **`docs/`**:

| File | Contents |
|------|----------|
| `docs/REPORT-01-Project-Overview.txt` | Purpose, scope, stakeholders, summary |
| `docs/REPORT-02-System-Architecture.txt` | Layers, data model, components, integrations |
| `docs/REPORT-03-Features-And-Security.txt` | Detailed feature list and security analysis |
| `docs/REPORT-04-Setup-Testing-And-Operations.txt` | Install, env vars, testing notes, troubleshooting |

---

## License

This project uses the Laravel framework (MIT). Application-specific code follows the same spirit as the default Laravel application unless you specify otherwise.
