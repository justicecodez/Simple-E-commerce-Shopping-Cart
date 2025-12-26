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
