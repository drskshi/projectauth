================================================================================
Secure System — README (plain text)
================================================================================

This folder is a small Laravel 13 app I use for coursework / a secure login demo.
The app name defaults to "Secure System" in .env (APP_NAME). There is also a
README.md in this folder if you prefer the markdown version with tables.

--------------------------------------------------------------------------------
What you can do in the app
--------------------------------------------------------------------------------

Register with a username (letters, numbers, underscore only), email, date of
birth, and password. You have to be 18 or older — the server checks that, not
just the browser. Registration uses Google reCAPTCHA v2; the response is checked
on the server.

After sign-up you get a 6-digit code by email. It lasts about five minutes.
The code is hashed in the database, not saved as plain text. When it works,
you land on the login page with a message that your account is verified.

To log in you enter email and password first. If that matches and your email
is verified, you get another 6-digit code by email. Only after that step are
you actually logged in. There is a "remember me" option that kicks in after the
OTP step.

Forgot password uses Laravel's normal reset flow (email with a link, then set
a new password). New passwords follow the same rules as registration.

Once you're in, there's a simple dashboard with your profile info including
date of birth if we stored it.

The UI has light/dark mode (saved in the browser's localStorage), show/hide
password on the forms, and a custom favicon.

POST routes that matter are rate-limited so people can't hammer login or OTP
endpoints forever — see routes/web.php for the exact numbers.

--------------------------------------------------------------------------------
Tech I used
--------------------------------------------------------------------------------

PHP 8.3+, Laravel 13, SQLite by default (you can switch to MySQL in .env like
any Laravel project). Front end is Vite + Tailwind, plus a tiny bit of vanilla
JS for the theme switch and password eye icon. Mail goes out over SMTP (Gmail
works if you set up an app password). reCAPTCHA talks to Google's siteverify
API from RecaptchaService.php.

On Windows / Laragon, PHP sometimes throws cURL error 77 when calling Google.
The project can use a CA bundle at storage/certs/cacert.pem — check .env.example
for CURL_CA_BUNDLE_PATH if you need to point somewhere else.

--------------------------------------------------------------------------------
Rough flow
--------------------------------------------------------------------------------

Sign-up: form → validate → reCAPTCHA OK → user row created (not verified yet) →
OTP row created → email sent → you type code → email_verified_at set → session
tidied up → redirect to login with a green message.

Login: email + password checked → must be verified → login OTP issued and
emailed → you type code → session regenerated → Auth::login → dashboard.

Logout clears the session properly (invalidate + new CSRF token).

--------------------------------------------------------------------------------
Security
--------------------------------------------------------------------------------

Passwords are bcrypt via Laravel's hashed cast. OTPs are bcrypt in the DB.
After a successful OTP check that row is deleted so the same code can't be used
twice. Issuing a new OTP for the same email + purpose wipes the old one.
Session is regenerated after verify / login verify / logout. Forms use CSRF.

Email OTP is better than password-only, but it's not as strong as an authenticator
app — if someone owns your inbox they could get the codes. Fine for a student
project; for a bank you'd want more layers.

--------------------------------------------------------------------------------
Main URLs (route names in brackets where I remember them)
--------------------------------------------------------------------------------

GET  /                          home — landing page
GET  /favicon.ico               serves public/favicon.png

Register / login (guest only):
GET/POST  /register, /register/verify
GET/POST  /login, /login/verify

Password reset:
GET/POST  /forgot-password
GET       /reset-password/{token}
POST      /reset-password

Logged in:
GET   /dashboard
POST  /logout

Laravel also exposes GET /up for a health check.

--------------------------------------------------------------------------------
Where stuff lives
--------------------------------------------------------------------------------

app/Http/Controllers/AuthController.php       — register, login, OTP, logout
app/Http/Controllers/PasswordResetController.php
app/Http/Controllers/DashboardController.php  — single dashboard view
app/Models/User.php
app/Models/Otp.php                            — issue() and verify()
app/Services/RecaptchaService.php
app/Mail/OtpMail.php

database/migrations/   — users, sessions, password_reset_tokens, otps, DOB column
database/seeders/      — DemoUsersSeeder.php for local test accounts (don't use
                         those passwords in production)

resources/views/       — Blade: welcome, layouts, auth screens, email template
resources/js/          — theme.js, password-toggle.js, pulled in through app.js
public/favicon.png

Blade bits worth knowing: theme-toggle, theme-script, favicon-links,
password-input.

--------------------------------------------------------------------------------
Getting it running
--------------------------------------------------------------------------------

From this directory:

  composer install
  copy .env.example .env          (on Linux/Mac: cp .env.example .env)
  php artisan key:generate
  php artisan migrate
  npm install
  npm run build
  php artisan serve

Fill in .env: APP_URL, database, MAIL_*, RECAPTCHA_SITE_KEY and
RECAPTCHA_SECRET_KEY. In Google's reCAPTCHA admin, add the host you're using
(localhost, 127.0.0.1, etc.).

Optional: php artisan db:seed — creates/updates demo users; open
DemoUsersSeeder.php to see emails and the password (local use only).

If the theme or password toggle does nothing, you probably need npm run build
or npm run dev so Vite produces public/build/manifest.json (or the hot file).

--------------------------------------------------------------------------------
License
--------------------------------------------------------------------------------

Laravel is MIT. Treat the app code the same way unless you've been told
otherwise for your assignment.

================================================================================
End of README.txt
================================================================================
