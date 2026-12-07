# Shared hosting deployment plan

## Critical requirement: wildcard subdomains

The chosen member URL format is `username.worksmost.com`. The hosting provider must support all of the following:

- Wildcard DNS record `*.worksmost.com` pointing to the application host.
- Wildcard SSL/TLS certificate covering `*.worksmost.com` (and a separate certificate/SAN for the root domain if needed).
- Wildcard subdomain or virtual-host routing so every member subdomain reaches the same Laravel `public/index.php`.
- Canonical host configuration and trusted-proxy behavior.
- Ability to reserve system subdomains such as www, app, admin, api, and mail.

A provider that only allows manually creating a limited number of subdomains may not be suitable. Confirm this before launch; otherwise use a platform-compatible alternative such as a path-based URL or move to a VPS/cloud host.

## Hosting prerequisites

- PHP 8.5 for the domain and CLI if Composer/Artisan will run on-host.
- Required extensions: PDO MySQL, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo, and cURL as required by dependencies.
- MySQL, database/user creation, HTTPS, cron, storage permissions, and backup facilities.
- SSH and Composer 2, or an approved local/CI build-and-upload workflow.
- Ability to set the document root to Laravel `public/`.

## Preferred directory layout

- `/home/account/worksmost-app/` contains source, `.env`, `vendor/`, and `storage/`.
- The domain and wildcard subdomains serve only Laravel's `public/` directory.

Never expose the project root, .env, vendor/, storage, SQL dumps, archives, or source files through the web server.

## Deployment sequence

1. Verify wildcard DNS, wildcard TLS, and wildcard vhost routing with the provider.
2. Build and test in an environment matching PHP 8.5.
3. Configure production environment securely; set APP_ENV=production and APP_DEBUG=false.
4. Back up the database, then run reviewed migrations.
5. Set minimal writable permissions for storage and bootstrap/cache.
6. Enforce HTTPS and secure cookies.
7. Smoke-test root domain, valid member subdomain, unknown subdomain, reserved subdomain, authentication, tenant isolation, mail, and media.
8. Keep a rollback copy and test restoration.

Do not deploy until wildcard routing and the web-root isolation are confirmed.
