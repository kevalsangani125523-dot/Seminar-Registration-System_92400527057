# Seminar Registration (Laravel 13)

A small Laravel application for managing seminars and the people who register for them.
Everything is server-rendered with Blade. The UI uses a hand-written stylesheet (`public/css/app.css`) and a small script (`public/js/app.js`), so there are no CDN or `npm` build dependencies.

## UI highlights

- Aurora gradient background, glass navbar, staggered fade-in on every page
- Dashboard stat cards with count-up numbers
- Seminar cards with animated seat meters (green, amber from 80% full, red when full)
- Toast notifications, shake-on-error validation, and a styled delete confirmation dialog
- Responsive layout and automatic dark mode (`prefers-color-scheme`); animations respect `prefers-reduced-motion`

## Screenshots

Located in `docs/screenshots/`. They were rendered from the real Blade views and model classes with sample data, using a small Blade emulator, not from a running Laravel server.

| | |
| --- | --- |
| ![Dashboard](docs/screenshots/01-seminars-dashboard.png) | ![Seminar details](docs/screenshots/02-seminar-details.png) |
| ![Validation](docs/screenshots/03-seminar-form-validation.png) | ![Registrations](docs/screenshots/04-registrations-list.png) |
| ![Delete dialog](docs/screenshots/07-delete-confirmation.png) | ![Dark mode](docs/screenshots/08-dark-mode.png) |

Animation preview: `docs/screenshots/animation-preview.gif` (animations slowed 4x so the frames can be captured).

## Modules

| Module | What it does |
| --- | --- |
| **Seminars** | Create, list (search + pagination), view details with attendee list, edit, delete |
| **Registrations** | Record an attendee, list (search + seminar/status filters), view details, edit, delete |

Business rules:

- Each registration belongs to one seminar; deleting a seminar deletes its registrations.
- An email can register only once per seminar.
- A seminar cannot take more non-cancelled registrations than its capacity, and capacity cannot be lowered below the seats already taken.
- Registration status is `confirmed`, `pending` or `cancelled`; cancelled registrations do not use a seat.

## Requirements

PHP 8.3+, Composer 2, and the `sqlite3`/`pdo_sqlite` PHP extensions (SQLite is the default database).

## Setup

```bash
./setup.sh
php artisan serve
```

Then open http://127.0.0.1:8000 (it redirects to the seminar list).

`setup.sh` runs the equivalent of:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

To start without sample data, run `php artisan migrate` instead of `php artisan migrate --seed`.

## Tests

```bash
php artisan test
```

## Routes

`php artisan route:list` shows everything. The two resource controllers give:

| Method | URI | Action |
| --- | --- | --- |
| GET | `/seminars`, `/registrations` | list |
| GET | `/seminars/create`, `/registrations/create` | entry form |
| POST | `/seminars`, `/registrations` | store |
| GET | `/seminars/{id}`, `/registrations/{id}` | detail view |
| GET | `/seminars/{id}/edit`, `/registrations/{id}/edit` | edit form |
| PUT | `/seminars/{id}`, `/registrations/{id}` | update |
| DELETE | `/seminars/{id}`, `/registrations/{id}` | delete |

## Where things live

- `app/Models` – `Seminar`, `Registration`
- `app/Http/Controllers` – `SeminarController`, `RegistrationController`
- `app/Http/Requests` – form validation
- `database/migrations` – `seminars`, `registrations` tables
- `resources/views` – `layouts/`, `partials/`, `seminars/`, `registrations/`
- `tests/Feature/SeminarRegistrationTest.php` – feature tests

Built on the Laravel application skeleton (MIT licensed).
