
Action: file_editor create /app/zentro-resort/README.md --file-text "# ZENTRO RESORT — Luxury Hotel Booking Platform

Production-ready PHP 8 + MySQL 8 + Bootstrap 5 booking application.

---

## 1. Quick Start (XAMPP / LAMP / Hosting)

1. **Clone / unzip** this folder into `htdocs/zentro-resort/` (XAMPP) or your web root.
2. **Create database**:
   ```bash
   mysql -u root -p < database/resort.sql
   ```
3. **Update credentials** in `includes/config.php`:
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
   - `APP_URL` (e.g., `http://localhost/zentro-resort`)
   - `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET` — [https://dashboard.razorpay.com/app/keys](https://dashboard.razorpay.com/app/keys)
   - `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` — [https://console.cloud.google.com/apis/credentials](https://console.cloud.google.com/apis/credentials) (set redirect URI = `APP_URL/login.php?google=callback`)
   - `RESEND_API_KEY` — [https://resend.com/api-keys](https://resend.com/api-keys)
4. **Set `uploads/` writable**: `chmod -R 775 uploads`
5. Open `http://localhost/zentro-resort/`

---

## 2. Default Credentials

| Role  | Email                        | Password   |
|-------|------------------------------|------------|
| Admin | admin@zentroresort.com       | Admin@123  |
| User  | aarav@example.com            | User@123   |

> ⚠️ **Re-hash these in production.** The seeded hashes are placeholder bcrypt strings. From a PHP shell run:
> ```php
> echo password_hash('YourNewPassword' . 'zEntR0$#PepPer!2026', PASSWORD_BCRYPT);
> ```
> then `UPDATE admins SET password='...' WHERE email='admin@zentroresort.com';`

---

## 3. Folder Structure

```
zentro-resort/
├── index.php · about · rooms · room-details · gallery · restaurant · spa
├── activities · offers · booking · contact · login · register · forgot-password · profile
├── sitemap.php · robots.txt
├── api/         (newsletter, quote, book, verify-payment)
├── includes/    (config, db, functions, header, navbar, footer)
├── assets/      (css, js, images, videos)
├── admin/       (login, dashboard, bookings, rooms, payments, users, gallery, offers, reviews, contact, settings, logout)
├── uploads/     (writable)
└── database/resort.sql
```

---

## 4. Features

- **Front**: Luxury home with hero video, sticky glass navbar, AOS+GSAP animations, Swiper testimonials, GLightbox gallery, dark mode toggle, WhatsApp + back-to-top floats, newsletter (AJAX), counter stats, Google Maps.
- **Booking flow**: Live quote API (`/api/quote.php`), availability check, coupon application, Razorpay checkout integration, fallback Cash on Arrival, booking confirmation page, Resend email confirmation.
- **Auth**: Email/password + Google OAuth 2.0, password reset via emailed token, password change, profile editing.
- **Admin**: Dashboard with KPIs, bookings CRUD, rooms CRUD (modal), payments ledger, user management, gallery upload, offer/coupon CRUD, review moderation, contact inbox, site settings.
- **Security**: PDO prepared statements, CSRF tokens, password hashing (bcrypt + pepper), HTML escaping, secure session cookies, SameSite=Lax, HTTPOnly.
- **SEO**: Meta tags, Open Graph, Twitter Cards, JSON-LD `Resort` schema, canonical URLs, `sitemap.php`, `robots.txt`.
- **Responsive**: Mobile-first via Bootstrap 5 grid + custom media queries.

---

## 5. Razorpay Setup

Test keys: get from Razorpay dashboard → Settings → API Keys. Place in `config.php`. Test card: `4111 1111 1111 1111`, any CVV, future expiry.

---

## 6. Google OAuth Setup

1. Create OAuth Client ID in Google Cloud Console (Web application).
2. **Authorized redirect URI**: `http://localhost/zentro-resort/login.php?google=callback`
3. Paste client ID + secret into `config.php`.

---

## 7. Resend Email Setup

1. Sign up at [https://resend.com](https://resend.com).
2. Verify your sending domain.
3. Generate an API key, paste into `config.php` (`RESEND_API_KEY`).
4. Update `RESEND_FROM` to a verified sender.

---

## 8. Production Hardening Checklist

- [ ] Turn off `display_errors` in `config.php`.
- [ ] Force HTTPS and update cookie params (`secure => true`).
- [ ] Re-hash admin password.
- [ ] Move DB credentials to environment variables (already supported via `getenv`).
- [ ] Set up cron for invoice cleanup if needed.
- [ ] Configure backup of `zentro_resort` database.

---

© ZENTRO RESORT — Crafted with intention.
"
Observation: Create successful: /app/zentro-resort/README.md