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

## Phase 5 - Médias externes (2026-12-04)
- `TmdbService` et `MusicBrainzService` ajoutés avec HTTP Laravel, cache, timeouts et erreurs gracieuses.
- Découverte films/séries TMDB, albums MusicBrainz par release-group, couvertures Cover Art Archive, recherche multi-type et détails Blade.
- Normalisation sans confondre notes externes et notes communautaires; métadonnées manquantes et dates partielles conservées sans invention.
- Tests `Http::fake()` couvrant succès, erreurs, credentials absents, normalisation et unicité locale.
- Le compte administrateur de démonstration reste limité à `local`/`testing`; les credentials API sont lus depuis `.env`.

### Validation Phase 5
| Check | Result |
|---|---|
| `php artisan route:list` | Routes médias nommées présentes |
| `php artisan test` | 20 tests passés, 69 assertions |
| `npm run build` | Succès, Vite 8.4.1 |
| `pint --test` | Succès |

### Écarts
- Fortify reste `1.x-dev`: aucune release stable affichée par Composer ne déclare encore Illuminate 13 dans cet environnement.
- Aucun smoke test TMDB réel n'est déclaré sans credential valide explicite.
- Un appel réel a été tenté avec la configuration locale et a renvoyé zéro résultat; il est donc considéré comme non validé (credential ou fournisseur à vérifier), tandis que les tests mockés restent la validation reproductible.

### Correction navigation et vues médias
- Correction de la vue `resources/views/media/show.blade.php` : les directives Blade inline imbriquées provoquaient un `ParseError` sur les pages de détail. Les conditions sont maintenant écrites en blocs explicites.
- Ajout de Films, Séries, Albums et Recherche dans `resources/views/partials/navbar.blade.php`, avec état actif et accès invité.
- Ajout des mêmes liens de découverte dans `resources/views/home.blade.php`.
- Tests de régression ajoutés pour la navigation publique et le rendu HTTP 200 des détails film, série et album avec `Http::fake()`.
- `php artisan view:clear` exécuté avant la suite complète.

### Validation de la correction
| Check | Result |
|---|---|
| `php artisan test` | 24 tests passés, 83 assertions |
| `php artisan view:clear` | Succès |
| `pint --test` | Succès |

### Correction MusicBrainz
- Cause racine : la recherche envoyait `type=album` comme paramètre séparé, alors que la recherche MusicBrainz doit utiliser la syntaxe Lucene dans `query`. Les erreurs fournisseur étaient également transformées en `[]` puis mises en cache, ce qui prolongeait un échec temporaire.
- Recherche corrigée avec `releasegroup:"terme"`, filtrage défensif sur `primary-type=Album`, cache versionné et journalisation du statut/corps tronqué sans credential.
- Les erreurs HTTP 429/5xx sont journalisées et retentées une fois après une seconde; les exceptions réseau sont journalisées sans exposer de secrets.
- Validation live Laravel réussie : recherche `Abbey Road` = 17 résultats; détail réel = `Abbey's Road`; Cover Art Archive = URL `front-500` disponible.

### Correction finale albums et recherche
- Cause complémentaire : `/albums` envoyait volontairement une liste vide sans terme de recherche, et le formulaire ne marquait jamais l'option courante `selected`.
- La découverte utilise maintenant la query MusicBrainz `primarytype:album`; une recherche utilisateur utilise `releasegroup:<premier terme> AND primarytype:album`, conforme à la query live validée.
- Le contrôleur transmet toujours `type=album` et la vue Blade conserve ce type dans la liste déroulante après soumission.
- Tests de régression ajoutés pour `/albums`, la recherche `Abbey Road`, le contenu album rendu et la sélection persistante.
- Vérification HTTP réelle sur `http://127.0.0.1:8000` : `/albums` affiche des albums réels et `/media/search?q=Abbey%20Road&type=album` affiche des résultats Abbey avec l'option Albums sélectionnée.

### Validation HTTP réelle
| URL | Résultat |
|---|---|
| `/albums` | HTTP 200, albums MusicBrainz affichés |
| `/media/search?q=Abbey%20Road&type=album` | HTTP 200, résultats Abbey affichés, `album` sélectionné |

### Qualité MusicBrainz avant clôture Phase 5
- Recherche album améliorée avec champs `artist` et `releasegroup`, regroupement Lucene, échappement, filtre local de pertinence et priorité aux correspondances exactes.
- Cartes album enrichies avec artistes et miniatures Cover Art Archive `front-250` lazy-loaded; fallback conservé si l'image est absente.
- Détails enrichis avec artistes, genres, tags et tracklist quand le release fournit les médias; couvertures carrées `front-500`.
- Validation HTTP réelle : Michael Jackson, The Beatles, Radiohead, Thriller, Abbey Road et OK Computer retournent des résultats avec artistes; Thriller commence par un album intitulé Thriller après le classement exact.
- Validation détail réelle Abbey Road/The Beatles : HTTP 200, artiste, couverture, genres et section titres présents.

### Validation qualité
| Check | Result |
|---|---|
| `php artisan test` | 29 tests passés, 101 assertions |
| `pint --test` | Succès |
| Cartes albums live | URLs Cover Art Archive `front-250` présentes |
| Détail album live | Métadonnées et couverture rendues |

### Phases 6-7 : communauté et modération
- Ajout des évaluations 1-5, avis facultatifs, modification propriétaire, moyennes et compteurs CultPeak.
- Ajout des likes/unlikes, signalements avec motif, profil utilisateur et persistance locale du média à la première évaluation.
- Ajout de l'interface admin des signalements, suppression logique des reviews avec résolution transactionnelle des reports pending, et bannissement/débannissement des utilisateurs.
- Les policies, Form Requests, contraintes uniques, middleware `not-banned` et permissions Spatie protègent les écritures et les routes d'administration.
- Tests ciblés dans `tests/Feature/CommunityModerationTest.php` couvrant workflows, doublons, ownership, SoftDeletes, rapports et administration.

### Validation intermédiaire Phases 6-7
| Check | Result |
|---|---|
| `php artisan test --filter=CommunityModerationTest` | 4 tests passés, 24 assertions |

### Phase 8 : boutique, panier et checkout
- Migration ajoutée pour autoriser `media.release_date = null` sans modifier une migration déjà exécutée.
- Catalogue public de vinyles et Blu-ray, détails produit et ajout au panier.
- Panier propriétaire avec mise à jour, suppression, stock maximal et total calculé côté serveur.
- Checkout transactionnel avec `lockForUpdate()`, prix d'achat historiques, décrément du stock et vidage du panier.
- CRUD admin des produits avec permission `manage-products`, validation du format selon le type de média et protection des produits commandés.
- Navigation `Boutique` et `Panier`, seeders/factories de démonstration et tests ciblés `ShopCheckoutTest`.

### Validation Phase 8
| Check | Result |
|---|---|
| `php artisan test --filter=ShopCheckoutTest` | 6 tests passés, 28 assertions |
| Validation HTTP locale | Invité, utilisateur et administrateur testés sur `127.0.0.1:8000` |

### Phase 9 : API REST et Sanctum
- Sanctum 4.5 installé pour Laravel 13 avec migration `personal_access_tokens`.
- Routes API sous `routes/api.php`, contrôleurs `app/Http/Controllers/Api` et Resources JSON paginées.
- Endpoints publics pour médias, reviews et produits locaux ; login/logout Bearer, profil courant et création/modification ownership des reviews.
- Middleware `auth:sanctum` et `not-banned`, validation JSON, policies et exclusion des données sensibles.
- Collection Postman importable dans `docs/postman/CultPeak-Phase9.postman_collection.json`, sans credential réel.

### Validation Phase 9
| Check | Result |
|---|---|
| `php artisan test --filter=ApiTest` | 5 tests passés, 28 assertions |
| Validation HTTP locale | Médias/produits publics, login, `/me`, token invalide, logout et CRUD review testés |

## Open items
- Commit the documentation and the specification after validation. Commit the course PDFs only if sharing is permitted.
- La stratégie de test MySQL est maintenant fixée sur `cultpeak_test` dans `phpunit.xml`.
## Phase 10 — Refonte frontend premium

- Interface Blade transformée avec une identité sombre cinématographique et des composants Tailwind réutilisables.
- Navigation responsive avec menu mobile, états actifs, catégories médias, boutique, panier et compte conservés.
- Accueil, découverte, détails média, boutique et panier adaptés aux artworks réels, aux fallback d’images et aux états vides existants.
- Documentation du système visuel : `docs/DESIGN_SYSTEM.md`.
- Validation finale à effectuer après compilation Vite : tests Laravel, build frontend, Pint et inspection navigateur desktop/mobile.

## Phase 11 — Audit final

- Matrice BF01-BF22, contrôle sécurité, reproductibilité et limitations consignés dans `docs/FINAL_AUDIT.md`.
- Mesure MusicBrainz effectuée sur l'application réelle : premier appel observé à environ 8,2 s et réponse identique en cache à environ 0,3 s.
- Correction ciblée du chargement des likes sur les détails médias pour éviter le N+1 ; test de régression ajouté.
- `composer audit` et `npm audit` n'ont pas pu joindre leurs registres dans cet environnement ; aucune mise à jour aveugle n'a été faite.
