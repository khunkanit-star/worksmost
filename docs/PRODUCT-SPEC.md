# WorksMost product specification

## Vision
A professional personal website service where anyone can create and manage a personal website without coding.

## Member experience
1. Visitor registers and verifies their email address.
2. Platform provisions one personal website with a unique subdomain: `username.worksmost.com`.
3. Member completes a profile: profile image, display name, professional headline, biography, contact details, and social links.
4. Member previews the site and publishes it.
5. Member can upgrade to a paid subscription to unlock additional features.

## Free plan — initial definition
- One website per member.
- One structured profile page/content item.
- One platform subdomain.
- One starter template.
- Basic profile fields and links.
- WorksMost branding.
- No arbitrary HTML or JavaScript injection.

## Paid plan candidates (scope/pricing TBD)
- Multiple content items and extra pages.
- Portfolio/projects and image galleries.
- More templates and advanced visual customization.
- Custom domain.
- Analytics and visitor insights.
- Additional media storage and upload limits.
- Contact form and lead-management features.
- Remove WorksMost branding.

These are candidate features, not finalized plan promises. Exact tiers, quotas, prices, billing intervals, taxes, cancellation, grace periods, and downgrade rules require product decisions.

## Public URL and identity
- Format: `{slug}.worksmost.com`.
- One unique slug per website, one website per member.
- Reserve system names (www, app, admin, api, mail, support, help, billing, status).
- Normalize slug to lowercase ASCII letters, numbers, and hyphens; define length limits and prevent leading/trailing hyphens.
- Slug changes require collision checks and clear user confirmation.

## Admin experience
Manage members, websites, reserved slugs, plan catalogue, subscriptions, payment status, abuse reports, and audit history.

## MVP acceptance criteria
- Registration, email verification, login/logout, and password reset work.
- Each member can create exactly one website.
- Free member can create and publish exactly one profile.
- Public profile resolves on the correct wildcard subdomain.
- Unknown, reserved, unpublished, or suspended subdomains show safe error pages.
- Member A cannot access or mutate Member B's website or media.
- Server-side entitlement enforcement blocks paid-only features.
- Admin can suspend a site and manage member status.
- Production secrets and private files are not web-accessible.
- Shared-hosting wildcard DNS, TLS, and routing are proven before production.

## Product principles
Professional presentation, mobile-first responsive design, accessible forms, simple editing, privacy-aware contact information, and no-code member experience.
