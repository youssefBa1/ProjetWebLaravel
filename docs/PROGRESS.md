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

## Phase 2 - Database and Eloquent ✅ (2026-12-04)
- Dix tables métier implémentées : extension de `users` avec `is_banned`, `media`, `reviews`, `review_likes`, `review_reports`, `products`, `carts`, `cart_items`, `orders` et `order_items`.
- Contraintes uniques, clés étrangères, cascades, restrictions de suppression et `reviews.deleted_at` conformes aux documents approuvés.
- Dix modèles et factories Eloquent ajoutés avec `#[Fillable]`, relations typées, pivot `ReviewLike`, casts et `SoftDeletes`.
- `DemoDataSeeder` local et reproductible ajouté, sans appels réseau.
- Tests MySQL isolés configurés sur `cultpeak_test` et couvrant relations, contraintes, doublons, soft delete, historique de modération, cascades et restriction produit commandé.
- Dépendance de build vers Bunny Fonts supprimée ; les polices système sont utilisées temporairement.
- Guide français ajouté dans `docs/BACKEND_GUIDE.md`.

### Validation Phase 2 (actual results)
| Check | Result |
|---|---|
| `php artisan migrate` | Succès sur `cultpeak` ; 10 migrations Phase 2 exécutées |
| `php artisan migrate:status` | Toutes les migrations en état `Ran` |
| `php artisan db:show` | MySQL 8.4.13, base `cultpeak` |
| `cultpeak_test` verification | Base explicitement vérifiée avant `migrate:fresh --seed` |
| `php artisan migrate:fresh --seed` | Succès sur `cultpeak_test`, données de démonstration créées |
| `php artisan test` | 7 tests passés, 14 assertions |

### Notes et écarts
- Le pivot `review_likes` possède seulement `created_at`. Laravel tente normalement d'écrire `updated_at` sur un pivot personnalisé ; `ReviewLike::updateTimestamps()` est donc limité à `created_at`, sans ajouter de colonne non approuvée.
- Les suppressions physiques de reviews signalées sont bloquées par la FK `review_reports.review_id`; la suppression métier normale reste logique.
- Aucun contrôleur, authentification, autorisation, API externe ou interface métier n'a été ajouté.

## Phases 3-4 - Authentication and Authorization ✅ (2026-12-04)
- Laravel Fortify installé et configuré pour inscription, connexion, déconnexion, limitation des tentatives, réinitialisation par e-mail log et mises à jour de compte.
- Vues Blade d'authentification françaises et composants anonymes ajoutés.
- Spatie Laravel Permission 7.4.0 installé ; `HasRoles`, migration et `RolePermissionSeeder` ajoutés.
- Rôles `user` et `admin`, permission minimale `admin.access`, attribution automatique à l'inscription et compte de démonstration local.
- Middleware `not-banned`, `UserPolicy`, routes compte protégées et landing page `/admin` ajoutés.
- Tests d'authentification et d'autorisation ajoutés pour inscription, rôles, connexion, déconnexion, hash, compte banni, accès invité, admin, anti-élévation et propriété.

### Validation Phases 3-4
| Check | Result |
|---|---|
| `php artisan migrate` | Succès sur `cultpeak`, migration Spatie exécutée |
| `php artisan migrate:status` | Toutes les migrations en état `Ran` |
| `php artisan route:list` | Routes Fortify, compte et administration présentes |
| `php artisan test` | 15 tests passés, 57 assertions |
| `npm run build` | Succès, Vite 8.4.1 |
| `pint --test` | Succès |

### Déviations documentées
- La branche stable Fortify exposée par Packagist ne déclarait pas encore Illuminate 13 dans cet environnement. La branche officielle `1.x` est installée comme `laravel/fortify 1.x-dev` via une archive GitHub déclarée dans `composer.json`; Spatie reste en version stable `7.4.0`.
- Les fonctionnalités 2FA et passkeys générées facultativement par `fortify:install` ont été retirées car elles ne font pas partie du périmètre Phases 3-4.

## Next
- Phase 2 onwards: follow ChatGPT's plan. External API credentials (TMDB) are needed in Phase 7.

## Open items
- Commit the documentation and the specification after validation. Commit the course PDFs only if sharing is permitted.
- La stratégie de test MySQL est maintenant fixée sur `cultpeak_test` dans `phpunit.xml`.
