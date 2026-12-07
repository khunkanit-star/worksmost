# WorksMost architecture

## Product model

WorksMost is a multi-tenant personal website SaaS. Each registered member owns one personal website published at `{username}.worksmost.com`. The Free plan provides one profile page. Paid plans grant additional capabilities through explicit entitlements.

## Application architecture

Start with a modular monolith in Laravel. Avoid microservices until scale or team boundaries justify them.

- **Public marketing site:** product information, plans, FAQs, registration.
- **Identity:** registration, login, email verification, password reset, session management.
- **Member dashboard:** profile editor, preview, publish/unpublish, subdomain settings, plan and billing status.
- **Public website renderer:** resolves the incoming subdomain to an active website and renders its selected template.
- **Content module:** structured profile data in Free; additional content types gated by plan entitlements.
- **Subscription module:** plans, entitlements, subscriptions, invoices/payment references, webhook processing.
- **Admin module:** member, website, plan, payment status, abuse reports, and audit management.
- **Shared services:** media processing, notifications, audit events, moderation, and backups.

## Tenant resolution and isolation

1. Parse and normalize the request host.
2. Treat the root domain and reserved system subdomains (for example www, app, admin, api, mail) as platform routes.
3. Resolve a member subdomain to a website using a unique normalized slug.
4. Confirm the website is published and not suspended.
5. Scope every website/content/media query by the resolved website ID and owner ID.
6. Never trust a submitted owner ID or website ID as authorization.

The subdomain slug must be unique, normalized, validated, and protected against reserved words, impersonation, and confusing Unicode. Allow members to change it only through a controlled flow with collision checks and redirects/notice policy.

## Initial database model

- `users`: member identity and email verification.
- `websites`: user_id, slug, status, template_key, published_at, timestamps; unique slug and unique user_id for one site per member.
- `profiles`: website_id, display_name, headline, biography, profile_image_id, contact fields, social links; one profile per website.
- `media`: website_id, owner_id, storage key, MIME, size, dimensions, visibility.
- `plans`: code, name, billing interval, active status.
- `plan_entitlements`: plan_id, feature_key, limit/value.
- `subscriptions`: user_id, plan_id, provider, provider reference, status, period dates, cancellation state.
- `payments`: subscription_id, provider reference, amount, currency, status, paid_at; store provider tokens/references, never raw card data.
- `webhook_events`: provider event ID, type, processed_at, status; unique provider event ID for idempotency.
- `audit_logs`: actor, action, target, safe metadata, timestamp.

Use foreign keys, indexes, unique constraints, UTC timestamps, and transactional updates. Final schema should be reviewed before migrations are written.

## Subscription and feature gating

Represent plan capabilities as entitlements, not scattered plan-name checks. Example keys: `profile.enabled`, `content.items.max`, `portfolio.enabled`, `gallery.enabled`, `custom_domain.enabled`, `analytics.enabled`. Enforce limits in server-side services and policies on create/update/publish operations. Define graceful downgrade behavior so existing paid content is not silently deleted when a subscription expires.

## Content model

The Free profile is a structured profile record, not an arbitrary HTML editor. Render user text with escaping. Avoid allowing arbitrary scripts or raw HTML. Paid features can add typed content such as portfolio projects, articles, galleries, and extra pages.

## Shared-hosting constraints

Use database-backed sessions/cache/queues if necessary and available. Avoid runtime dependencies on Redis, containers, WebSockets, or long-running workers. A payment provider with signed webhooks may require cron/retry handling; verify hosting support. Confirm wildcard subdomain routing and TLS before implementation.
