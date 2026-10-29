# NR Awesome Groupware

A groupware application built for learning New Relic observability.  
Combines a full-featured business system built with Laravel 12 and the New Relic PHP agent,  
so you can experience APM, logs, custom events, and alerts with real traffic.

---

## Features

| Domain | Description |
|--------|-------------|
| **OrganizationUser** | Organization/department CRUD, user profiles and avatar management |
| **Authentication** | Email/password auth (Laravel Breeze), password reset, admin flag |
| **NotificationSystem** | In-app notifications, unread badge (5-second polling), read management |
| **CalendarManagement** | Event creation, monthly view, attendee invitations, attendance status |
| **Messaging** | Internal mail (inbox, sent, reply), unread management |
| **Chat** | Group chat, file attachments, read-by count (5-second polling) |
| **FileManagement** | Folder management, file upload/download, version control |
| **BulletinBoard** | Category-based bulletin board, comment posting |
| **FileSharing** | Shared link generation (public/restricted), expiration and password protection |
| **TaskManagement** | Kanban boards (personal/team), column movement, assignee, due date, priority, comments |
| **Workflow** | Application templates, form field definitions, single-stage approval flow |
| **ContactManagement** | Contact CRUD, group management, CSV import |
| **DailyReport** | Daily report creation, list view, monthly view, supervisor comments |
| **WebDatabase** | Custom table definitions (text/number/date/select/boolean), record management, CSV import |
| **Search** | Cross-domain keyword search (bulletin board, tasks, daily reports, contacts), domain filtering |
| **VisualCollaboration** | Sticky-note board (fixed grid), node edges, templates (KPT/Brainstorm/Blank) |
| **FacilityManagement** | Facility master management, reservations with conflict checks, monthly view |
| **SystemAdministration** | Admin panel (/admin), user invitation/suspension, demo data generation |

---

## Tech Stack

- **PHP 8.5 + Laravel 12**
- **Laravel Breeze** (Blade + Tailwind CSS)
- **SQLite** (development) / **MySQL** (Docker)
- **New Relic PHP Agent** (APM, logs, custom attributes, custom events)
- **Polling** (no WebSocket; 5-second interval)
- **Playwright** (scenario tests)

---

## Directory Structure

```
app/
  Domains/              ← Domain-driven design (Controllers/Models/Services per domain)
  Http/
    Middleware/         ← New Relic instrumentation middleware
resources/views/
  layouts/              ← Base layout with global navigation
  domains/              ← Domain-specific Blade views
routes/
  web.php               ← All route definitions
database/
  migrations/           ← Migrations for all domains
scenario-tests/         ← Playwright scenario tests
docker/                 ← nginx and supervisord configuration
```

---

## Local Development Setup

```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Create SQLite database
touch database/database.sqlite

# Run migrations and seed
php artisan migrate --seed

# Build frontend assets
npm run dev

# Start development server
php artisan serve
```

---

## Running with Docker

The build context root is `nr-awesome-groupware-work/`.  
Pass secrets such as the New Relic license key via `.env`.

```bash
# Run from nr-awesome-groupware-work/
docker compose up --build
```

---

## New Relic Instrumentation Levels

The app supports three instrumentation levels, switchable via the `nr-php-security-extension` packages.

| Level | Description |
|-------|-------------|
| **base** | New Relic PHP agent only (transaction naming, exception handling) |
| **lv1** | base + custom transaction attributes (user.id, http.route, etc.) |
| **lv2** | lv1 + security event detection (pattern matching and business-logic instrumentation) |

---

## Testing

```bash
# PHPUnit (Unit/Feature)
php artisan test

# Playwright scenario tests (scenario-tests/)
cd scenario-tests
npm install
npx playwright test
```

---

## Development Guidelines

- Place Controllers, Models, and Services under `app/Domains/{DomainName}/` per domain.
- Consolidate all routes in `routes/web.php`.
- Consult `docs/features-mvp.md` for the MVP scope before implementing new features.
- The full ideal implementation is documented in `docs/features-full.md`.
- Keep New Relic instrumentation code out of application logic; put it in middleware or the `nr-php-security-extension` packages.
- UI: Blade + Tailwind CSS only (no external UI libraries).
- Real-time updates use polling (no WebSocket).
- File storage uses `storage disk local` (no external storage).
