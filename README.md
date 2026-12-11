# Laravel bug-fix showcase

A small demo app made to show how I work on bug-fix jobs. It is not client work and holds no real data.

The app lists orders with their items and totals. The `main` branch ships with one real bug, and the open pull request shows the fix the way I deliver it to clients:

1. **Reproduce:** a failing test that proves the bug.
2. **Fix on a branch:** the smallest change that makes the test pass, nothing else touched.
3. **Pull request:** the change, ready for review.
4. **Written report:** what caused it, what changed, how to test it.

## Run it

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000/orders.

## Run the tests

```bash
php artisan test
```

## Stack

Laravel 13, PHP 8.3, SQLite for local use.
