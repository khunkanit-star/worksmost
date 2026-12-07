# Security baseline

This is a security plan, not a completed security certification.

## Platform security

- Keep PHP 8.5, Laravel, Composer dependencies, and hosting runtime patched.
- Use Laravel password hashing; never store plaintext passwords or implement custom cryptography.
- Use Eloquent/query builder or parameterized SQL; never concatenate untrusted input into SQL.
- Validate input with Form Requests and escape output by default. Do not permit arbitrary scripts or raw HTML in profile fields.
- Keep CSRF protection enabled for state-changing browser requests.
- Enforce HTTPS and secure, HttpOnly, SameSite cookies.
- Set APP_DEBUG=false in production; protect logs and backups from public access.
- Keep .env and secrets outside the web root and out of Git.
- Enforce authorization server-side with policies/gates; hiding UI is not access control.
- Rate-limit login, registration, password reset, username/subdomain changes, and sensitive endpoints.
- Verify email ownership; use expiring, single-use password reset links.
- Validate uploads by allowlisted extension, detected MIME, size, dimensions, and generated filename. Store outside public web root where practical.
- Use least-privilege MySQL credentials, not the database root account.
- Back up database and media; encrypt backups where possible and test restoration.

## Multi-tenant isolation

- Resolve tenant websites only from a validated host/subdomain mapping.
- Scope all reads and writes to the resolved website and authenticated owner.
- Add tests proving one member cannot view, edit, delete, or upload against another member's website.
- Reserve platform subdomains and reject malformed, deceptive, or conflicting slugs.
- Do not trust host headers from arbitrary proxy sources; configure trusted proxies and canonical host validation.
- Prevent private media from being served through guessable paths; authorize access or use controlled public delivery.

## Subscription and payment security

- Enforce plan entitlements on the server for every restricted action.
- Verify payment webhook signatures and process events idempotently using unique provider event IDs.
- Do not store card numbers, CVV, or raw payment credentials. Use a compliant payment provider's hosted checkout/tokenization.
- Treat provider callbacks as untrusted until signature and event state are verified.
- Record subscription state transitions and audit sensitive admin changes.
- Define cancellation, failed-payment grace period, refund, and downgrade rules.

## Session and authentication

Rotate session IDs after authentication and privilege changes. Invalidate sessions on logout/password reset. Require MFA for administrators if feasible.

## Release checklist

- [ ] Authentication and authorization tests
- [ ] Cross-tenant isolation tests
- [ ] CSRF/XSS/SQL injection review
- [ ] Upload validation and access-control tests
- [ ] Slug reservation and host-routing tests
- [ ] Payment webhook signature/idempotency tests
- [ ] Rate-limit and session tests
- [ ] Dependency vulnerability review
- [ ] Backup restore and production configuration review
