# CultPeak - Guide backend de la Phase 2

## Phases 3-4 : authentification et autorisation

L'authentification répond à « qui est cette personne ? ». Fortify vérifie l'e-mail et le mot de passe, ouvre une session et régénère l'identifiant de session. L'autorisation répond à « a-t-elle le droit de faire cette action ? ». Spatie fournit les rôles, permissions et middlewares ; `UserPolicy` vérifie ici la propriété d'un compte.

Fortify est configuré par `config/fortify.php`. Les routes `/login`, `/logout`, `/register`, `/forgot-password` et `/reset-password` sont fournies par le package. `app/Providers/FortifyServiceProvider.php` déclare les vues Blade, la limite de cinq connexions par minute et le callback de connexion qui refuse un utilisateur banni.

Le parcours d'inscription est : `resources/views/auth/register.blade.php` -> POST `/register` -> contrôleur Fortify -> `app/Actions/Fortify/CreateNewUser.php` -> validation et création -> `assignRole('user')` -> session -> redirection `/`. La connexion suit le même principe avec `auth/login.blade.php`, le hash stocké et une session régénérée. La déconnexion est un POST avec `@csrf`, jamais un lien GET.

La session est identifiée par un cookie ; ses données sont stockées par le driver configuré. Les routes protégées passent par `auth`, puis `not-banned` (`app/Http/Middleware/EnsureUserIsNotBanned.php`). Si un utilisateur est banni après sa connexion, ce middleware déconnecte la session, l'invalide et renvoie 403. Le cast `hashed` de `User` et `Hash::make()` empêchent de stocker un mot de passe en clair.

La réinitialisation utilise `password_reset_tokens`, un jeton à durée limitée et les vues `forgot-password.blade.php` / `reset-password.blade.php`. En local, `MAIL_MAILER=log` écrit le lien dans `storage/logs/laravel.log`.

`AccountController` expose `account.edit`, `account.profile.update` et `account.password.update`. Les règles sont dans `UpdateProfileRequest` et `UpdatePasswordRequest`; le contrôleur n'utilise que `validated()`. Toutes les mutations utilisent `@csrf`, `@method('PUT')` et le pattern Post/Redirect/Get. `UserPolicy::update()` refuse toute modification d'un autre compte. Les champs `role` et `permission` ne sont ni validés ni remplissables.

`User` utilise `HasRoles`. `RolePermissionSeeder` crée les rôles `user` et `admin` et la permission minimale `admin.access`. Les nouveaux comptes reçoivent toujours `user`. Le compte local de démonstration est `admin@cultpeak.test` / `password`.

La migration `2026_12_04_161854_create_permission_tables.php` ajoute les tables d'infrastructure `roles`, `permissions`, `model_has_roles`, `model_has_permissions` et `role_has_permissions`. Elles sont distinctes des dix tables métier. `bootstrap/app.php` déclare les alias `permission`, `role` et `not-banned`. `/admin` utilise `auth`, `not-banned` et `permission:admin.access`. `@can('admin.access')` ne fait que masquer le lien ; le middleware reste la protection serveur. `AppServiceProvider` donne tous les droits à l'admin, sauf si le compte est banni.

**Questions du professeur :** Fortify fournit déjà les routes et contrôleurs sensibles ; notre code fournit les vues, actions et configuration. Après cinq essais de connexion par minute, Fortify renvoie 429. Le rôle n'est jamais choisi dans le formulaire : il est fixé côté serveur. Un middleware protège une zone avant le contrôleur, tandis qu'une policy vérifie une ressource précise. `@can` adapte l'affichage mais ne remplace pas l'autorisation serveur. `@csrf` empêche un autre site de déclencher un formulaire au nom de la session.

Le cours `LARAVEL_P3_Securite_Auth.pdf` est appliqué sur les pages 28-36 (Fortify), 37-50 (Spatie), 60-67 (sécurité), 63-65 (bonnes pratiques) et 69-73 (bilan).

Ce document décrit la base de données et Eloquent de CultPeak en français. Le code reste volontairement simple : les migrations décrivent le schéma, les modèles décrivent les relations, et `DemoDataSeeder` fournit une petite base locale reproductible.

## Migrations et contraintes

Les migrations sont dans `database/migrations/`. Elles ont toutes été générées avec Artisan. La migration initiale des utilisateurs n'a pas été modifiée : `2026_12_04_155141_add_is_banned_to_users_table.php` ajoute `users.is_banned`.

Les tables métier sont créées dans cet ordre : `media`, `reviews`, `review_likes`, `review_reports`, `products`, `carts`, `cart_items`, `orders`, puis `order_items`. Les clés étrangères utilisent `foreignId()->constrained()`. Les contraintes importantes sont :

- unicité d'un média par `(api_source, type, external_id)` ;
- une review par `(user_id, media_id)` ;
- un like et un report par `(user_id, review_id)` ;
- un seul panier par utilisateur ;
- une ligne unique par produit dans un panier ou une commande ;
- cascade vers les lignes quand un panier ou une commande est supprimé ;
- suppression d'un produit commandé interdite avec `restrictOnDelete()` ;
- suppression physique d'une review signalée interdite, afin de préserver l'historique de modération. Une suppression normale de review est logique grâce à `deleted_at`.

Les timestamps suivent le sujet : les tables principales ont `created_at` et `updated_at`, les likes et reports ont seulement `created_at`, et les lignes de panier/commande n'ont aucun timestamp.

## Modèles Eloquent et relations

Les dix modèles sont dans `app/Models/`. Chaque modèle utilise l'attribut PHP `#[Fillable([...])]` du cours. Les identifiants d'utilisateur (`user_id`) ne sont pas remplissables depuis un formulaire : ils viennent d'une relation basée sur l'utilisateur authentifié.

- `User` possède des reviews, likes, reports, un panier et des commandes.
- `Media` possède des reviews et des produits.
- `Review` appartient à `User` et `Media`, possède des reports et expose `likes()` en `belongsToMany()`.
- `ReviewLike` est le pivot personnalisé de `review_likes`. Il garde les timestamps Eloquent actifs mais redéfinit la mise à jour pour ne remplir que `created_at`.
- `ReviewReport` est un modèle indépendant, avec `UPDATED_AT = null`.
- `Product` appartient à `Media` et possède les lignes de panier et de commande.
- `Cart` appartient à `User` et possède ses `CartItem`.
- `CartItem` et `OrderItem` sont des modèles indépendants sans timestamps.
- `Order` appartient à `User` et possède ses `OrderItem`.

Les relations de type pivot indiquent explicitement le nom `review_likes` et le modèle `ReviewLike`. Dans un écran de liste, on utilisera par exemple `Review::with(['user', 'media'])->paginate(10)` pour éviter le problème N+1, conformément au chapitre 4 de la Partie 2.

## Mass assignment et suppression logique

`#[Fillable]` limite les colonnes acceptées par `create()` et `update()`. On ne doit jamais utiliser `$request->all()` : la suite du projet utilisera une Form Request et `$request->validated()`. Les prix, totaux et identifiants de l'utilisateur ne doivent pas venir directement du navigateur.

`Review` utilise `SoftDeletes`. `delete()` renseigne `deleted_at`, et la review disparaît des requêtes normales. En modération, `Review::withTrashed()` permet de retrouver la review supprimée et ses reports restent présents.

## Factories et seeder

Les factories sont dans `database/factories/`. `database/seeders/DemoDataSeeder.php` crée trois utilisateurs, trois médias, trois produits, des reviews, un like, un report, un panier avec une ligne, et une commande avec une ligne. Il n'utilise aucune API externe. `php artisan migrate:fresh --seed` recrée une démonstration locale cohérente.

## Exemples Tinker

```php
$review = App\Models\Review::with(['user', 'media'])->first();
$review->rating;
$review->likes()->count();
$review->delete();
App\Models\Review::withTrashed()->find($review->id)->trashed();
$cart = App\Models\User::first()->cart;
$cart->items()->with('product')->get();
App\Models\Order::with('items.product')->first();
```

## Phase 5 : consommation des médias externes

La Phase 5 étend le MVC du cours : une route nommée appelle `MediaController`, qui délègue à `TmdbService` ou `MusicBrainzService`; le service envoie une requête HTTP JSON, normalise la réponse et la vue Blade l'affiche. Les fichiers sont dans `app/Services/`, `app/Http/Controllers/MediaController.php`, `app/Http/Requests/SearchMediaRequest.php` et `resources/views/media/`.

TMDB v3 fournit la découverte et les détails films/séries via `/discover/movie`, `/discover/tv`, `/search/movie`, `/search/tv`, `/search/multi`, `/movie/{id}` et `/tv/{id}`. MusicBrainz fournit la recherche d'albums par `/ws/2/release-group` puis le lookup d'un release-group; Cover Art Archive fournit `/release-group/{mbid}/front-500`. Les services lisent `.env`, appliquent timeout, cache et gestion d'erreur; MusicBrainz reçoit un User-Agent identifiable et ses appels restent limités conformément à sa règle d'une requête par seconde.

Les réponses deviennent un tableau commun `api_source`, `type`, `external_id`, `title`, `description`, `image_url` et `release_date`. Les votes TMDB restent dans `external_rating` et ne sont pas les futures notes CultPeak. Une image ou une description manquante reste `null`; une date partielle n'est pas complétée artificiellement. La consultation ne persiste pas automatiquement un média : une future review ou un produit pourra utiliser `Media::updateOrCreate` avec l'unicité `(api_source, type, external_id)`.

`tests/Feature/MediaIntegrationTest.php` utilise `Http::fake()` et `Http::preventStrayRequests()` pour tester succès, normalisation, erreurs, credentials absents, images/dates manquantes et idempotence de la persistance. Les tests sont mockés; aucun smoke test réel n'est déclaré sans credential disponible. Références : [TMDB](https://developer.themoviedb.org/docs), [MusicBrainz](https://musicbrainz.org/doc/MusicBrainz_API) et [Cover Art Archive](https://musicbrainz.org/doc/Cover_Art_Archive/API). Cette consommation d'API est une extension au-delà du cours.

### Qualité de la recherche album

La recherche MusicBrainz construit une requête Lucene groupée : les mots sont recherchés dans les champs `artist` et `releasegroup`, avec `primarytype:album`. Les guillemets et antislashs sont échappés. Le résultat est ensuite filtré localement pour conserver les albums dont le titre ou les artistes contiennent réellement les termes saisis, puis classé par correspondance exacte avant le score fournisseur. Le `release-group` reste l'identifiant utilisé, donc les éditions ne sont pas dupliquées.

Les cartes utilisent directement l'URL Cover Art Archive `release-group/{mbid}/front-250` avec `loading="lazy"`; elles ne font aucun appel MusicBrainz supplémentaire. Une erreur d'image révèle le fallback. Le détail utilise `front-500`, affiche les crédits artistes, date, genres, tags et la tracklist lorsque le release fournit `media.tracks`. Les champs absents restent absents.

## Phases 6-7 : communauté et modération

Une évaluation est créée par `ReviewController` après résolution du média externe et `Media::updateOrCreate`. La contrainte unique `(user_id, media_id)` et la vérification applicative garantissent une évaluation par utilisateur et par média. `ReviewRequest` valide la note de 1 à 5 et le texte facultatif. Les affichages utilisent les reviews non supprimées par défaut, avec moyenne et compteur calculés dans `MediaController`, jamais dans Blade.

Les likes et signalements ont chacun une route nommée et un formulaire CSRF. `ReviewPolicy` interdit les auto-likes, auto-signalements, actions sur une review supprimée et actions d'un utilisateur banni. Les contraintes uniques de la base complètent ces contrôles. Le profil (`ProfileController`) affiche les évaluations publiques de l'utilisateur, et les reviews supprimées sont exclues automatiquement par `SoftDeletes`.

La modération est sous `admin` et `permission:admin.access`. `Admin\ReportController` filtre les signalements et charge les reviews avec `withTrashed()` pour conserver l'historique. `Admin\ReviewController` effectue une suppression logique dans une transaction et résout les signalements encore pending. `Admin\UserController` applique les policies `ban`/`unban`; un administrateur ne peut pas se bannir lui-même ni bannir un autre administrateur. Les contrôleurs utilisent `validated()`, les policies sont appelées par `authorize()` et les vues utilisent `@csrf`, `@method`, `@auth` et des messages flash.

Références cours : Partie 2, relations/pivots et SoftDeletes (chapitres modèles et relations), Partie 3, Form Requests, middleware, policies et autorisation. Fichiers principaux : `app/Http/Controllers/ReviewController.php`, `ProfileController.php`, `app/Policies/ReviewPolicy.php`, `app/Http/Requests/ReviewRequest.php`, `routes/web.php`, `resources/views/media/show.blade.php` et `resources/views/admin/`.

## Phase 9 : API REST et Sanctum

Le site consomme les APIs TMDB/MusicBrainz, tandis que cette phase expose une petite API REST CultPeak à des clients externes. `routes/api.php` est préfixé automatiquement par `/api` et chaque route appelle un contrôleur sous `app/Http/Controllers/Api`. Les collections publiques paginent les médias, reviews et produits locaux ; elles ne renvoient jamais directement un modèle complet.

Les classes de `app/Http/Resources/` sont des listes blanches JSON : `MediaResource`, `ReviewResource`, `ProductResource` et `UserResource` choisissent explicitement les champs envoyés. Les verbes suivent REST : `GET` lit, `POST` crée une review et renvoie `201`, `PUT` modifie sa review parente et renvoie `200`, et les erreurs renvoient `401` (jeton absent/invalide), `403` (compte banni ou ownership), `404` (ressource absente) ou `422` (validation).

Sanctum 4.5 est installé pour Laravel 13. `User` utilise `HasApiTokens`; `POST /api/login` vérifie le hash du mot de passe et renvoie une seule fois le `plainTextToken`. Le client le présente dans `Authorization: Bearer ...`. `POST /api/logout` révoque les tokens de l'utilisateur, et `auth:sanctum` protège `/api/me`, la création et la modification des reviews. Le middleware `not-banned` s'applique aussi aux routes API et renvoie un JSON `403` sans utiliser la session.

La Form Request `ApiReviewRequest` réutilise les règles métier de note 1-5 et l'ownership est contrôlé par `ReviewPolicy`. Un utilisateur ne peut pas modifier la review d'un autre ni créer deux reviews pour le même média. Le JSON public exclut automatiquement les reviews SoftDeletes et ne contient ni mot de passe, ni token, ni permission administrative.

Références : annexe API REST, chapitres 1 (API/JSON/verbes/codes, pages 5-10), 2 (install:api, Resources, contrôleurs et routes, pages 11-18), 3 (tests HTTP et erreurs 404/422, pages 19-21), 4 (Sanctum, Bearer, login/logout et middleware, pages 22-26). Cette exposition JSON est distincte des vues Blade mais réutilise les mêmes modèles, contraintes et policies.

## Questions probables du professeur

## Audit final

La matrice BF01-BF22, les résultats de sécurité, la mesure MusicBrainz et la checklist d'installation sont dans `docs/FINAL_AUDIT.md`. Le contrôleur `MediaController` eager-load maintenant l'état du like courant sur les avis affichés, ce qui évite un appel `review_likes` par avis. Les audits de dépendances sont à relancer avec accès réseau avant une mise en production.

## Phase 8 : boutique, panier et checkout

La migration `2026_12_04_174815_make_media_release_date_nullable` rend `media.release_date` nullable. Une date externe absente reste donc `null`, sans valeur inventée. La persistance d'un média utilisée par une review accepte maintenant les métadonnées partielles.

Le catalogue public est servi par `ProductController` et les vues `resources/views/shop/`. Les produits sont liés à `Media`; le format `vinyl` exige un album et `bluray` exige un film ou une série. Le CRUD se trouve dans `Admin\ProductController`, avec `ProductRequest`, la permission Spatie `manage-products` et `ProductPolicy`. La contrainte `restrictOnDelete()` de `order_items.product_id` protège l'historique des commandes.

`CartController` récupère toujours le panier par `auth()->user()->cart()`, ce qui empêche l'accès aux lignes d'un autre utilisateur. Les quantités sont validées côté serveur et comparées au stock. Les prix et sous-totaux affichés sont issus d'Eloquent, jamais d'un champ envoyé par le navigateur.

`CheckoutController` exécute le checkout dans `DB::transaction()`. Chaque produit est relu avec `lockForUpdate()`, le stock est revérifié, le prix courant est copié dans `order_items.unit_price`, le total est calculé côté serveur, puis le stock et le panier sont modifiés. Une exception de validation annule toute la transaction. `OrderPolicy` limite l'accès d'une commande à son propriétaire ou à un administrateur.

Le cours Partie 2 sur les relations, contraintes et transactions explique les modèles `Product`, `Cart`, `CartItem`, `Order` et `OrderItem`; la Partie 3 couvre les Form Requests, policies, middleware et protection CSRF. Les routes principales sont dans `routes/web.php`, les tests dans `tests/Feature/ShopCheckoutTest.php`. La validation du panier et du checkout est une extension MVC simple au-delà des exemples CRUD du cours, sans paiement réel.

**Pourquoi une nouvelle migration pour `is_banned` ?** Parce qu'une migration déjà exécutée ne se modifie pas : on ajoute une nouvelle page à l'historique.

**Pourquoi `users.role` n'existe-t-il pas ?** Les rôles seront gérés par Spatie en Phase 3 ; il ne doit y avoir qu'une source de vérité.

**Pourquoi ne pas supprimer physiquement une review ?** `SoftDeletes` conserve l'historique et les reports de modération.

**Pourquoi le prix est-il recopié dans `order_items.unit_price` ?** Le prix du produit peut changer après l'achat ; la commande conserve le prix historique.

**Pourquoi `restrictOnDelete()` sur `order_items.product_id` ?** Un produit déjà commandé doit rester référencé par les anciennes commandes.

**À quoi sert la table pivot ?** Elle représente la relation plusieurs-à-plusieurs entre utilisateurs et reviews, et porte ici la date du like.

## Cours utilisés

La Partie 2, `docs/courses/LARAVEL_P2_BDD_CRUD.pdf`, a guidé les migrations (pages 9-16), les modèles et `#[Fillable]` (pages 18-25), les relations et pivots (pages 26-37), les seeders (pages 38-40), ainsi que les conseils de validation (pages 77-84). La Partie 3, `LARAVEL_P3_Securite_Auth.pdf`, a guidé la protection contre l'affectation de masse et la séparation entre données du formulaire et utilisateur authentifié (pages 53, 60-65). La spécification `docs/laravel.pdf` et les décisions approuvées dans `DATABASE_SCHEMA.md` et `BUSINESS_RULES.md` restent la source de vérité fonctionnelle.
