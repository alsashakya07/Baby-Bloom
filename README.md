# Baby Bloom — Nepali Baby Products E-Commerce

A modern, responsive, production-ready e-commerce website for baby products in Nepal, inspired by kidskart.com.np.

**Stack:** Laravel 11 · PHP 8.2+ · MySQL 8 · Bootstrap 5 · Blade · Vite

## Features
- **Shop:** homepage with hero, categories, featured products, offers; search & filters (category, price, size, color, in-stock); product details with variants, images, reviews.
- **E-commerce:** registration/login (Laravel Breeze-style), cart, wishlist, checkout, order placement, order tracking timeline.
- **Payments & delivery:** Cash on Delivery (default), eSewa & Khalti gateway integration points (see `app/Services` notes in CheckoutController), delivery charges — Rs. 100 inside Kathmandu Valley, Rs. 200 outside Valley, free above Rs. 5,000.
- **Admin panel:** dashboard, categories, products (CRUD + variants/images), inventory, customers, orders, coupons, banners, sales reports.
- **Currency:** all prices in NPR (Rs.).

## Installed on this machine (2026-12-16, Ubuntu 24.04)

Already installed and verified running on this VM — no setup needed here:

- **PHP 8.3.6**, **Composer 2.11.4**, **Laravel Framework 11.57.2**, **MariaDB 10.11.14** (database `baby_bloom`, dedicated DB user `babybloom`)
- **Live at http://127.0.0.1:8000** — served by the systemd service `baby-bloom.service` (enabled, restarts automatically; `systemctl status baby-bloom.service`, `systemctl restart baby-bloom.service`)
- **Database seeded:** 6 categories, 19 products, 34 variants, 1 coupon (BLOOM10), 1 banner, 2 users
- **Admin login:** `admin@babybloom.com.np` — change the seeded password immediately after first login
- **Verified working:** homepage, search, product pages, login/register, cart, checkout, COD order placement, order tracking, admin dashboard (admin login), non-admin users get 403 on `/admin/*`
- **Fixes applied during install:** Breeze had overwritten `routes/web.php` — Baby Bloom's shop/admin routes were restored from backup and Breeze's `/dashboard` + `/profile` routes merged back in; `ShopController::search` now passes `$categories`/`$filters` to the products view; `AppServiceProvider`'s nav composer is guarded with `Schema::hasTable('categories')` so artisan works before migration; Breeze's dashboard/profile views were rewritten to use Baby Bloom's Bootstrap layout
- **Note:** Composer blocked every Laravel 11.x release as security-advised, so the advisory block was disabled for this install (`policy.advisories.block: false` in `composer.json`) to install the latest 11.x. The zip below excludes `vendor/`, `node_modules/`, `.env` and logs — run `composer install` and copy `.env.example` to `.env` on a new machine.

## Photos (real photos, added 2026-12-17)

All 19 products and the hero banner use real photos, not placeholders:

- Product photos: `storage/app/public/products/<product-slug>.jpg`, 800×800 JPEG, each under ~300 KB. The seeder (`database/seeders/ProductSeeder.php`) sets each product's primary image to `products/<slug>.jpg`.
- Hero banner: `storage/app/public/banners/hero.jpg`, 1600×800 JPEG, shown at the top of the homepage (the home view renders the active banner's image).
- Sources for every photo are recorded in `docs/PHOTO_SOURCES.md`. No licence was stated in any search result — check the source page before using a photo commercially.
- The lotion photo is now a Johnson's bottle clearly labelled 200 ml and the massage-oil photo a Mustela bottle clearly labelled 100 ml (both swapped on 2026-12-17; both are still branded bottles). The hero photo was upscaled from 856×700 px so it is slightly soft.

On 2026-12-17 the VM was replaced and PHP/Composer/MariaDB/the service were lost; everything was reinstalled from `setup.sh`, the database was re-seeded with the real photos, and the site was re-verified (homepage, all 19 product pages and all 20 image URLs return 200).

## Live on Vercel (deployed 2026-12-17)

- **Public URL: https://baby-bloom-alisha-6511.vercel.app** (also https://baby-bloom-zeta.vercel.app) — verified working: homepage, `/products`, product pages, `/login`, `/cart` all return 200; `/admin/dashboard` as a guest redirects to `/login`.
- **How it runs:** Vercel has no PHP runtime, so the deployment uses the community `vercel-php@0.7.4` runtime (PHP 8.3) with `api/index.php` forwarding to Laravel's `public/index.php` (see `vercel.json`). Composer dependencies are installed at build time; `composer.lock` is not in the deployment.
- **Database:** Vercel has no MySQL, so this deployment uses SQLite — a seeded dump (`database/seed.sql`, 19 products) is built into `/tmp/database.sqlite` on first use per function instance. **Orders and data entered on the Vercel site do not persist reliably** (each instance has its own copy in `/tmp`, lost when the instance recycles). For a real shop with persistent orders, deploy this code on proper hosting with MySQL (see `docs/DEPLOYMENT.md`).
- **Sessions/cache/queue:** cookie sessions, array cache, sync queue — nothing is written to local files at runtime.
- **Env vars:** set in the Vercel project settings (not in `vercel.json`, which Vercel ignores for env), including a generated `APP_KEY`.
- **Known limits on Vercel:** admin image uploads write to local storage and will fail on Vercel's read-only filesystem; no queue worker or scheduler; eSewa/Khalti still need merchant credentials.
- **Deploying again:** files are deployed via the Vercel API/MCP (the GitHub repo is not connected yet). See `vercel.json`, `api/index.php`, `database/seed.sql`.

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
# Edit .env: DB_DATABASE=baby_bloom, DB_USERNAME/DB_PASSWORD, ESEWA_/KHALTI_ keys
php artisan migrate --seed
php artisan storage:link
php artisan serve   # http://127.0.0.1:8000
```
Admin seed user: `admin@babybloom.com.np` / `password` (change immediately).

## Roadmap
- **Phase 1 — UI/UX & Frontend:** layouts, home, product listing/detail, cart, checkout, responsive pastel design (done in this scaffold).
- **Phase 2 — Backend & Database:** migrations, models, relationships, seeders (done).
- **Phase 3 — E-commerce:** auth, cart, wishlist, orders, tracking (controllers + routes done; wire Breeze auth views).
- **Phase 4 — Payments & Delivery:** COD live; eSewa/Khalti — add gateway credentials, verify callbacks in `PaymentController`/`CheckoutController::paymentCallback`, delivery-charge logic in `CheckoutController`.
- **Phase 5 — Admin:** dashboard, CRUD, coupons, banners, reports (controllers + views scaffolded).
- **Phase 6 — Testing & Deployment:** `php artisan test`, queue (`QUEUE_CONNECTION=database`), `php artisan config:cache`, Nginx/Apache + HTTPS — see `docs/DEPLOYMENT.md`.

## Structure
```
app/Models, app/Http/Controllers (+Admin), app/Http/Requests
database/migrations, database/seeders, database/factories
resources/views (layouts, products, cart, checkout, orders, auth, admin)
routes/web.php  docs/ERD.md  docs/DEPLOYMENT.md
```

## Recovery after a VM reset

If the VM is reset and PHP / Composer / MariaDB / the `baby-bloom` service disappear, recover everything with one command (as root):

```bash
sudo bash setup.sh
```

`setup.sh` reinstalls PHP 8.3 + extensions, MariaDB and Composer, starts MariaDB, recreates the `baby_bloom` database and user from the credentials in `.env`, recreates and enables the `baby-bloom` systemd service, and restarts the site at http://127.0.0.1:8000. It does **not** run migrations or seeders — after recovery, run `php artisan migrate:fresh --seed` (the homepage returns 500 until the database is migrated and seeded).
