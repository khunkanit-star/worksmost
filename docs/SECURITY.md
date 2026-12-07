# Security baseline

This is a security plan, not a completed security certification.

## Required before production
- Keep PHP, Laravel, Composer dependencies, and hosting runtime patched and supported.
- Use Laravel password hashing; never store plaintext passwords or implement custom cryptography.
- Use Eloquent/query builder or parameterized SQL; never concatenate untrusted input into SQL.
- Validate input with Form Requests and escape output by default.
- Keep CSRF protection enabled for state-changing browser requests.
- Enforce HTTPS and secure, HttpOnly, SameSite cookies in production.
- Set APP_DEBUG=false in production and protect logs from public access.
- Keep .env and secrets outside the web root and out of Git.
- Enforce authorization server-side with policies/gates; hiding UI is not access control.
- Rate-limit login, registration, password reset, OTP, and sensitive endpoints.
- Verify email ownership; use expiring, single-use password reset links.
- Validate uploads by allowlisted extension, detected MIME, size, and generated filename; store outside public web root unless public delivery is intentional.
- Use least-privilege MySQL credentials, not the database root account.
- Back up database and uploads, encrypt backups where possible, and test restoration.
- Maintain dependency audits, automated tests, security logging, and an update process.

## Session and authentication
Use a maintained Laravel authentication starter approach. Rotate session IDs after authentication and privilege changes. Invalidate sessions on logout/password reset. Require MFA for administrators if feasible.

## Review checklist
- [ ] Authentication and authorization tests
- [ ] CSRF/XSS/SQL injection review
- [ ] Upload validation and access-control tests
- [ ] Rate-limit and session tests
- [ ] Dependency vulnerability review
- [ ] Backup restore test
- [ ] Production configuration review
