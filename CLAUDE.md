# CLAUDE.md — CultPeak

University Laravel project (team of two). Users discover, rate and review movies, TV shows and albums (data from TMDB and MusicBrainz), and buy vinyls and Blu-rays in a small shop. Admins handle moderation and the product catalogue.

## Roles in this project
- **ChatGPT** plans, makes architectural decisions and reviews.
- **Claude** carries out the assigned phase: inspect, implement, validate, report actual results.
- Never commit or push automatically. Ask before any destructive command.
- Do not expand scope, invent requirements or invent external API endpoints.

## Sources of truth (read before working)
| File | Role |
|---|---|
| `docs/laravel.pdf` | Specification: WHAT to build (BF01–BF22, UML, relational schema) |
| `docs/courses/*.pdf` | Professor's courses: HOW to build the backend (local only, not in Git) |
| `docs/DATABASE_SCHEMA.md` | Approved schema, including the departures from the PDF |
| `docs/BUSINESS_RULES.md` | Approved business rules |
| `docs/PROGRESS.md` | Phase status and next steps |

Implement each approved rule only in the phase that covers it.

## Backend conventions (from the courses — keep the code simple and explainable)
- Laravel 13, PHP ≥ 8.3, MySQL. Code in **English**. Displayed text and comments in **French**.
- Route → controller method → view, or a redirect after a write (Post/Redirect/Get with `to_route()->with('success', ...)`). **No closures in routes.**
- Route names: `controller.method`, singular, kebab-case (`page.home`, `product.show`). `Route::resource('product', ...)` with a singular first parameter. Admin routes: `prefix('admin')->name('admin.')`, controllers in `App\Http\Controllers\Admin`.
- Models are singular and declare `#[Fillable([...])]`. Relations use hasMany / belongsTo / belongsToMany. Use `with()` on lists to avoid N+1, and `paginate()`.
- Migrations are generated with Artisan; never edit a migration that has already run. Foreign keys use `foreignId()->constrained()`. Money uses `decimal`.
- Write validation in Form Requests, then `validated()`. Never use `$request->all()`. Validation messages in French.
- Auth: Laravel Fortify with our own Blade views. Roles: spatie/laravel-permission (`user`, `admin`). Policies with `#[Authorize]`. Pick one middleware style and use it everywhere.
- Views: `layouts.app` (public) and later `layouts.admin`, partials in `resources/views/partials`, anonymous components (`<x-alert>`, `<x-form.input>`). Always `@csrf` and `@method`. No `@php` and no calculations in views.
- Seeders must make `php artisan migrate:fresh --seed` reproducible.
- The frontend design has more creative freedom (Tailwind 4 via Vite), as long as it does not change the backend architecture.

## Commands
```
php artisan serve              # http://127.0.0.1:8000
npm run dev                    # Vite dev server (or: npm run build)
php artisan test
php artisan route:list --except-vendor
php artisan migrate:status
```
On Windows, if PowerShell blocks `npm`, use `npm.cmd` or Git Bash. Do not change the system script policy.

## Environment notes
- Do not commit machine-specific paths or credentials. `.env` is ignored, and `.env.example` holds only local defaults.
- Tests use the default `phpunit.xml` (SQLite in memory). Tests that touch the database will need the `pdo_sqlite` PHP extension, or a decision to use a MySQL test database.
- `npm run build` downloads the Instrument Sans font from fonts.bunny.net, so it needs internet access.
