# SOLAR LUCKNOW (`SolarLucknow`) — HTML, CSS, PHP & JavaScript Website + Admin Panel

Clean, responsive, SEO-ready web application and database-backed CMS Admin Panel for **SOLAR LUCKNOW** built with **HTML5**, **CSS3**, **Vanilla JavaScript**, and **PHP 8+ (PDO SQLite & MySQL)**.

## Quick Start (Built-in PHP Server)

```bash
php -S 127.0.0.1:8080 router.php
```

- **Public Website:** `http://127.0.0.1:8080`
- **PHP Admin Panel:** `http://127.0.0.1:8080/admin`
- **Starter Admin Login:** Username `admin` | Password `SolarLucknow@2027` *(change immediately under **Admin Account** after signing in)*

## Everything Editable in the PHP Admin Panel (`/admin`)

- **Customer Enquiries CRM:** Search/filter leads, update follow-up status (`New` → `Contacted` → `Site Visit Scheduled` → `Proposal Sent` → `Converted` → `Archived`), add notes, call/WhatsApp directly, and export CSV.
- **Brand, Contact, Hours, Map & SEO:** Update brand tagline, Lucknow service areas, phone, WhatsApp, email, office address, Google Maps URL/embed, operating hours, socials, and SEO meta tags.
- **Homepage & About Us:** Edit Hero copy/CTA/image, 4 animated Trust Statistics counters (and toggle off placeholder notices), 8 Why Choose cards, 5 How It Works steps, and About Us content.
- **Calculator Benchmarks & Tariffs:** Adjust ₹/kW pricing bands, Lucknow yield (`kWh/kW/day`), and indicative tariff rates.
- **Solar Solutions, Projects, Testimonials, Subsidy, FAQs & Blog:** Full CRUD management + JPG/PNG/WebP photo uploads into `assets/uploads/`.
- **Legal & Account Security:** Update Privacy Policy, Terms & Conditions, Media Library, and Admin password/username.

## XAMPP / MAMP / cPanel Deployment

1. Copy the folder into `htdocs/lucknowsolar/` (or `public_html/`).
2. Apache `.htaccess` handles clean URLs (`/about`, `/admin`, `/solutions/<slug>`, `/blog/<slug>`, `/api/enquiries`), and direct `.php` filenames also work out of the box.
3. **Database (Zero-Config SQLite by Default):** `config/database.php` stores everything inside `data/solar-lucknow.db`. Ensure `data/` and `assets/uploads/` are writable.
4. **Optional MySQL Mode:** Import `database.sql` into MySQL and set `SOLAR_DB_DRIVER=mysql` (`SOLAR_MYSQL_HOST`, `SOLAR_MYSQL_DB`, `SOLAR_MYSQL_USER`, `SOLAR_MYSQL_PASS`).
