# Shared hosting deployment plan

## Confirm with provider
- PHP 8.5 for the domain and CLI if Composer/Artisan will run on-host.
- Required extensions: PDO MySQL, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo, and cURL as required by dependencies.
- MySQL version, database/user creation, HTTPS, cron, storage permissions, and backup facilities.
- SSH and Composer 2, or an approved local/CI build-and-upload workflow.
- Ability to set the web document root to Laravel public/.

## Preferred layout
- /home/account/worksmost-app/ contains source, .env, vendor/, storage/.
- /home/account/public_html/ contains only the contents of Laravel public/.

Never expose the project root, .env, vendor/, storage, SQL dumps, archives, or source files through the web server.

## Deployment sequence
1. Build and test in an environment matching PHP 8.5.
2. Configure production environment securely; set APP_ENV=production and APP_DEBUG=false.
3. Back up the database, then run reviewed migrations.
4. Set minimal writable permissions for storage and bootstrap/cache.
5. Enforce HTTPS and secure cookies.
6. Smoke-test authentication, authorization, database, mail, and uploads.
7. Keep a rollback copy and test restoration.

Exact steps depend on the hosting provider. Do not deploy until document-root and CLI capabilities are confirmed.
