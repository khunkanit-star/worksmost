# WorksMost architecture

## Goals
- Central portal for discovering and launching WorksMost applications.
- One identity and account lifecycle, with server-side authorization.
- Modular boundaries so products can be added without tightly coupling business logic.
- Shared-hosting-compatible deployment with one Laravel application initially.

## Components
- Portal UI: landing page, application directory, account pages, admin area.
- Identity: registration, login, email verification, password reset, session lifecycle.
- Authorization: roles, permissions, policies, application-level access checks.
- Application catalogue: metadata, visibility, status, links, subscription/access rules.
- Shared services: audit events, notifications, file handling, configuration.
- Persistence: MySQL via Laravel migrations and Eloquent.

## Initial data model (to implement)
- users
- roles and permissions
- applications
- application_user (access grants)
- audit_logs

Use foreign keys, indexes, unique constraints, and UTC timestamps. Add soft deletes only when recovery/retention requires them.

## Modularity
Start as a modular monolith: each product feature has its own namespace, controllers, services, policies, routes, and migrations where practical. Do not split into microservices until operational scale justifies it. Catalogue entries can link to separately deployed apps later.

## Shared-hosting constraints
Avoid requiring Redis, containers, long-running workers, WebSockets, or Node at runtime. Prefer database-backed sessions/cache/queues where appropriate. Confirm cron, Composer, SSH, and PHP CLI support with the host.
