# CultPeak — Progress

## Phase 0 — Inspection ✅ (2026-12-04)
- Repository, specification and the 4 course PDFs reviewed; environment inspected.
- Conflicts between the specification and the courses resolved. See `DATABASE_SCHEMA.md` and `BUSINESS_RULES.md`.
- Prerequisites fixed on the first PC: PHP zip extension enabled, MySQL started, Node 26 installed.

## Phase 1 — Initialization ✅ (2026-12-04)
- Laravel 13 (framework 13.45.0) scaffolded with no starter kit, in a temporary folder with setup scripts skipped, then copied into the repository root. Git history, `README.md` and `docs/` were kept.
- The template's agent files (`CLAUDE.md`, `AGENTS.md`, which recommend Laravel Boost) were not copied; the project's own `CLAUDE.md` replaces them.
- Composer and npm dependencies installed. Lockfiles: `composer.lock`, `package-lock.json`.
- MySQL database `cultpeak` (utf8mb4) created. `.env` / `.env.example` set to MySQL, `APP_NAME=CultPeak`, `APP_LOCALE=fr`, `APP_URL=http://127.0.0.1:8000`.
- Application key generated; Laravel's default migrations run (users, password_reset_tokens, sessions, cache, jobs).
- MVC homepage in the course style: `PageController@home`, route `page.home`, `layouts.app` + `partials.navbar` / `partials.footer`, view `home`. The default `welcome` view and the closure route were removed.
- `.gitignore`: Laravel defaults + `/docs/courses/` (course PDFs stay local until sharing is confirmed).
- Documentation: `CLAUDE.md`, `README.md`, this file.

### Validation (actual results)
| Check | Result |
|---|---|
| `php artisan about` | Laravel 13.45.0, PHP 8.3.33, locale `fr`, database driver mysql |
| `php artisan db:show` | MySQL 8.0.30, database `cultpeak` |
| `php artisan migrate:status` | 3 default migrations run |
| `php artisan route:list --except-vendor` | `GET / → page.home → PageController@home` |
| `npm run build` | Succeeded (Vite 8.4.1). The first attempt failed on a network timeout while downloading the fonts |
| `php artisan test` | 2 passed, 2 assertions |
| HTTP | `/` → 200, built assets loaded; unknown URL → 404 |

## Next
- Phase 2 onwards: follow ChatGPT's plan. External API credentials (TMDB) are needed in Phase 7.

## Open items
- Commit the documentation and the specification after validation. Commit the course PDFs only if sharing is permitted.
- Testing strategy for database tests (`pdo_sqlite` vs a MySQL test database).
