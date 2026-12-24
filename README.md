# WorksMost

WorksMost is a secure, modular web-application portal. The initial foundation targets PHP 8.5, Laravel 13, and MySQL, with deployment to compatible shared hosting.

## Project status

**Foundation setup — not production-ready yet.** This repository is being initialized with architecture, security guidance, and a minimal Laravel application entry point. Authentication, roles, application catalogue, database migrations, automated tests, and production deployment must be completed and verified before launch.

## Technology

- PHP 8.5
- Laravel 13 (`laravel/framework:^13.0`)
- MySQL
- Blade / server-rendered pages initially
- Composer for PHP dependencies
- node.js

## Architecture

- One central portal and account system.
- A catalogue of independently maintained WorksMost applications.
- Central authorization with roles and policies; each application must enforce authorization server-side.
- MySQL as the initial relational database.
- Keep secrets and environment-specific settings outside Git.

See:
- [Architecture](docs/ARCHITECTURE.md)
- [Security baseline](docs/SECURITY.md)
- [Shared-hosting deployment](docs/SHARED-HOSTING.md)

## Local setup

Requirements: PHP 8.5 with the Laravel-required extensions, Composer 2, and MySQL.

1. Clone the repository and install dependencies: `composer install`.
2. Copy `.env.example` to `.env`.
3. Create a MySQL database and configure the `DB_*` values in `.env`.
4. Generate the application key: `php artisan key:generate`.
5. Run migrations after they have been added: `php artisan migrate`.
6. Start the local server: `php artisan serve`.

Do not commit `.env`, credentials, database dumps, or production uploads.

## Shared hosting

The web server document root must point to Laravel's `public/` directory. Keep the application source, `.env`, `vendor/`, and writable storage outside the publicly served directory. Confirm PHP 8.5, required extensions, Composer/SSH access (or a controlled build-and-upload workflow), HTTPS, and cron support with the hosting provider before deployment.

## Development workflow

- Work on feature branches; do not develop directly on `main`.
- Use pull requests for review.
- Run tests and dependency/security checks before merging.
- Never deploy an unreviewed branch directly to production.

## License

No open-source license has been selected yet. All rights reserved unless a license is added.
