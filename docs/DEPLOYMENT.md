# Baby Bloom — Deployment
## Server
- PHP 8.2+, MySQL 8, Composer, Node 20, Nginx or Apache, Redis optional.
- Create DB: `CREATE DATABASE baby_bloom CHARACTER SET utf8mb4;`
## Steps
```bash
git clone <repo> && cd baby-bloom-laravel
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
# Set APP_ENV=production, APP_DEBUG=false, DB_*, ESEWA_/KHALTI_ keys
php artisan migrate --force --seed
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
npm install && npm run build
```
## Nginx (example)
Root to `public/`, `try_files $uri $uri/ /index.php?$query_string;`, PHP-FPM socket, `client_max_body_size 10M`.
## Queue & cron
`QUEUE_CONNECTION=database`; run `php artisan queue:work` via Supervisor; add cron `* * * * * php artisan schedule:run`.
## HTTPS & security
- Force HTTPS (`APP_URL=https://…`, HSTS), `SESSION_SECURE_COOKIE=true`.
- Run `php artisan storage:link`, set `storage/` and `bootstrap/cache/` writable, keep `.env` out of git.
- Back up MySQL daily (`mysqldump baby_bloom`).
## eSewa / Khalti
Fill `ESEWA_MERCHANT_ID/SECRET_KEY`, `KHALTI_PUBLIC_KEY/SECRET_KEY` in `.env`; verify callbacks in `CheckoutController::paymentCallback` before marking orders paid.
