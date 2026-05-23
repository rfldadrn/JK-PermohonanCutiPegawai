# AGENTS.md

## Purpose
This file provides essential instructions and conventions for AI coding agents and developers working on the Aplikasi Cuti Pegawai Pemkot Padang (Laravel 12.x). It summarizes build/test commands, architecture, conventions, pitfalls, and key files. For full details, see [README.md](README.md).

---

## Build & Test Commands
- `composer install` — Install PHP dependencies
- `npm install` — Install Node.js dependencies
- `php artisan migrate` — Run database migrations
- `php artisan db:seed` — Seed database with demo data
- `npm run dev` — Start Vite development server (frontend)
- `npm run build` — Build frontend assets for production
- `php artisan test` — Run all tests
- `vendor/bin/phpunit` — Run PHPUnit tests

## Architecture & Conventions
- **Backend:** Laravel MVC (Controllers, Services, Models, Policies)
- **Frontend:** Blade templates, Bootstrap 5, Tailwind CSS, Vite
- **Authorization:** Spatie Laravel Permission
- **Exports:** Maatwebsite Excel, Barryvdh DomPDF
- **Naming:** Domain in Bahasa Indonesia (e.g., Pegawai, PermohonanCuti)
- **Role-based Routing:** Route groups for admin, super-admin, pegawai, atasan, pejabat
- **Validation:** Dedicated Request classes per form
- **Testing:** Feature & Unit tests in tests/Feature and tests/Unit
- **UI:** Custom Tailwind config, Inter font, reusable Blade components

## Common Pitfalls
- Use correct foreign keys (kode, not id) for OPD/UnitKerja in tests
- File uploads: use disk 'public', validate in controllers
- Use `Route::currentRouteName()` for route names
- Seeder must be run for quota cuti and demo users
- Requires PHP >= 8.2, Node.js, MySQL 8.x
- .env must be configured from .env.example

## Key Files & Directories
- Controllers: [app/Http/Controllers/](app/Http/Controllers/)
- Services: [app/Services/](app/Services/)
- Models: [app/Models/](app/Models/)
- Policies: [app/Policies/](app/Policies/)
- Routes: [routes/web.php](routes/web.php)
- Tests: [tests/](tests/)
- Frontend: [resources/views/](resources/views/), [tailwind.config.js](tailwind.config.js)
- Config: [config/](config/)
- Database: [database/migrations/](database/migrations/), [database/seeders/](database/seeders/)

## Documentation
- Main: [README.md](README.md)
- BRD: See `References/` (if available)

---

**For more details, always refer to the README.md and in-code comments.**
