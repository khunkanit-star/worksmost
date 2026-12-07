# WorksMost — Personal Website Platform

WorksMost lets anyone create and manage one professional personal website without coding. Every member receives a subdomain such as `username.worksmost.com`. The Free plan starts with a personal profile; paid subscriptions unlock additional content and professional features.

## Product direction

- One account owns one personal website.
- Free: one profile page containing profile photo, name, headline, biography, contact details, and social links.
- Paid tiers: expanded content capacity, portfolio/projects, galleries, extra pages, themes/customization, custom domain, analytics, and other premium capabilities.
- Member dashboard for profile editing, preview, publishing, and subscription management.
- Admin dashboard for member, website, plan, subscription, and moderation management.

Feature limits must be enforced server-side through plan entitlements, not only hidden in the UI. Pricing and exact paid limits are intentionally not fixed yet.

## Technology

- PHP 8.5
- Laravel 13 (`laravel/framework:^13.0`)
- MySQL
- Blade / server-rendered pages initially
- Composer 2

## Architecture

A modular Laravel monolith with shared member identity, website ownership, tenant-aware public website routing, plan entitlements, subscription lifecycle, and payment-provider integration. Each member's website is logically isolated by owner ID and a unique subdomain slug.

See:
- [Product specification](docs/PRODUCT-SPEC.md)
- [Architecture and data model](docs/ARCHITECTURE.md)
- [Security baseline](docs/SECURITY.md)
- [Shared-hosting and wildcard subdomain requirements](docs/SHARED-HOSTING.md)

## Local setup

Requirements: PHP 8.5 with Laravel-required extensions, Composer 2, and MySQL.

1. Clone the repository and run `composer install`.
2. Copy `.env.example` to `.env`.
3. Create a MySQL database and configure `DB_*` in `.env`.
4. Run `php artisan key:generate`.
5. Run migrations when implemented: `php artisan migrate`.
6. Start locally with `php artisan serve`.

Do not commit `.env`, credentials, database dumps, or production uploads.

## Deployment status

**Not production-ready.** The repository currently contains an initial scaffold and product/architecture guidance. Authentication, tenant subdomain resolution, profile editor, migrations, subscription billing, full Laravel bootstrapping, automated security tests, and deployment verification remain to be implemented.

Shared hosting must support wildcard DNS and wildcard HTTPS for `*.worksmost.com`, plus routing all member subdomains to the Laravel public entry point. Confirm these capabilities with the provider before committing to this URL design.

## Development workflow

Use feature branches and pull requests. Run tests and dependency/security checks before merging. Never deploy an unreviewed branch directly to production.

## License

Proprietary. All rights reserved.
