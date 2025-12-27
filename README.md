# Simple E-commerce Cart – Laravel 12 + React + Tailwind

## Requirements
PHP 8.2+, MySQL, Node 20+, Composer

## Install
```bash
composer install
cp .env.example .env
# edit DB & mail credentials
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
php artisan queue:work   # in another terminal
set ADMIN_MAIL on .env file

Features
Session-cookie auth (SPA)
Add / update / remove cart items
Low-stock e-mail (≤ 4 units) via queued job
Daily sales report e-mail (23:59 cron)
