# Laravel Course Catalog

SENG 494 Assignment 2. Browse fictional courses and view their descriptions and instructors.

## Setup

Requires PHP 8.2+ with PDO SQLite and Composer. From the project directory in PowerShell run:

```powershell
composer install
Copy-Item .env.example .env
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000/courses. Use `cp .env.example .env` and `touch database/database.sqlite` in a Unix shell.

## Laravel request lifecycle

The public entry point loads Composer and boots Laravel. The framework runs the request through middleware and matches the URL and method against the route table. The matched route calls a controller, which uses Eloquent to query courses and instructors. Laravel renders the Blade view and sends the resulting HTTP response to the browser. A missing course ID produces a 404 response through Laravel's exception handling.

## AI use and sources

OpenAI ChatGPT (Codex) reviewed the Assignment 2 brief, generated the initial controller, models, migrations, seed data and views, and drafted this documentation. Sources include the SENG 494 Assignment 2 brief and the [Laravel 12 documentation](https://laravel.com/docs/12.x).

Review and revise the lifecycle paragraph in your own words. Keep regular Git commits during development and submit the repository link, the project ZIP without `vendor/`, and this README. Keep local settings and secrets in the ignored `.env` file.
