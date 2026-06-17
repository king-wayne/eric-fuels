# Backend

This folder contains the Laravel 12 API backend for the petrol station ERP.

## Setup

1. Copy `.env.example` to `.env`.
2. Set database connection to MySQL or SQLite.
3. Run `composer install`.
4. Run `php artisan key:generate`.
5. Run `php artisan migrate`.
6. Use `php artisan serve` to start the API.

## Features

- User authentication with Sanctum
- Station and fuel product management
- Sales and inventory tracking
- Purchases and supplier management
- Accounting entries and reporting
