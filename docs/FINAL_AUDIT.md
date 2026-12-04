# CultPeak — Audit final Phase 11

Date de l'audit : 4 décembre 2026. La base de développement existante n'a pas été réinitialisée ni détruite.

## 1. Matrice BF01–BF22

| BF | Exigence | État vérifié | Preuves principales |
|---|---|---|---|
| BF01 | Inscription | Conforme | Fortify, AuthenticationAuthorizationTest, formulaire Blade |
| BF02 | Connexion | Conforme | Fortify, hash, tests valides/invalides, navigateur |
| BF03 | Déconnexion | Conforme | Fortify, test logout, formulaire CSRF |
| BF04 | Gestion du compte | Conforme | AccountController, Form Requests, tests |
| BF05 | Profil, notes et critiques | Conforme | ProfileController, tests et page réelle |
| BF06 | Recherche média | Conforme | MediaController, routes, tests TMDB/MusicBrainz |
| BF07 | APIs externes | Conforme avec dépendance externe | Services HTTP, cache, User-Agent, Http::fake |
| BF08 | Détails média | Conforme | Film, série et album rendus par tests et navigateur |
| BF09 | Notation 1–5 | Conforme | ReviewRequest, contrainte unique, tests |
| BF10 | Publication critique | Conforme | ReviewController, Form Request, SoftDeletes |
| BF11 | Aimer une critique | Conforme | Pivot review_likes, policy anti-auto-like |
| BF12 | Signaler une critique | Conforme | ReviewReport, doublon/auto-report interdits |
| BF13 | Consulter les produits | Conforme | Catalogue paginé et navigateur |
| BF14 | Ajouter au panier | Conforme | Authentification, stock, ownership |
| BF15 | Gérer le panier | Conforme | Mise à jour/suppression, limite de stock |
| BF16 | Valider une commande | Conforme | Transaction, lockForUpdate, prix serveur |
| BF17 | Consulter les signalements | Conforme | Admin reports, filtres, withTrashed |
| BF18 | Supprimer une critique | Conforme | SoftDeletes et résolution des reports |
| BF19 | Bannir un utilisateur | Conforme | Policy, permission, middleware, écran admin |
| BF20 | Débannir un utilisateur | Conforme | Policy, route admin, tests |
| BF21 | Gérer les produits | Conforme | Resource controller, Form Request, policy |
| BF22 | Gérer le stock | Conforme | Validation serveur et checkout transactionnel |

Les statuts « conforme » signifient que le code et les tests présents couvrent l'exigence. Les appels live TMDB restent conditionnés à un credential local ; MusicBrainz a été testé depuis Laravel avec des données réelles.

## 2. Workflows vérifiés

- Invité : accueil, navigation Films/Séries/Albums/Recherche, boutique publique, connexion et redirection de /admin vers /login.
- Utilisateur connecté : profil et panier ouverts dans le navigateur réel ; les tests couvrent évaluations, édition, likes, signalements, panier et checkout.
- Administrateur : connexion réelle avec le compte local, /admin, /admin/products et /admin/reports rendus correctement.
- API : tests et validation locale pour médias, produits, login, /me, token invalide, logout et CRUD d'évaluation.
- Responsive : accueil et boutique inspectés en mobile ; accueil inspecté en desktop ; menu mobile fonctionnel.

## 3. Performance

Mesure sur http://127.0.0.1:8000 avec une recherche MusicBrainz unique puis répétée :

| Scénario | Résultat |
|---|---:|
| Recherche MusicBrainz froide | environ 8 215 ms |
| Même recherche en cache | environ 300 ms |
| Réponses | HTTP 200, 3 995 octets |

La mesure confirme que la latence froide vient principalement du fournisseur externe. Le cache Laravel réutilise la réponse. Le service applique un timeout de 10 secondes, un User-Agent identifiable et une limitation locale d'environ une requête par seconde.

La page de détail média avait un risque N+1 : la vue demandait la relation likes après que le contrôleur avait seulement chargé le compteur. Le contrôleur charge maintenant l'état du like courant en eager loading. Le test test_media_detail_eager_loads_like_state_without_one_query_per_review vérifie que le nombre de requêtes review_likes reste borné.

Les listes principales utilisent paginate ou des relations eager-loaded. Les images de découverte utilisent loading="lazy". Les cartes album utilisent directement les URLs Cover Art Archive et ne font pas de requête MusicBrainz par carte.

## 4. Sécurité

Constats vérifiés :

- Fortify gère sessions, hash, login throttling et reset ; les comptes bannis sont refusés à la connexion.
- not-banned protège les routes web et API, invalide la session et renvoie HTTP 403 en JSON pour Sanctum.
- Spatie est la source unique des rôles ; aucun rôle n'est accepté dans les formulaires publics.
- Policies et Form Requests protègent ownership, likes, reports, commandes et produits.
- Prix, totaux, stock et utilisateur sont déterminés côté serveur ; checkout utilise transaction et verrouillage.
- Fillable limite la mass assignment et les Resources JSON excluent mot de passe, token et permissions.
- CSRF est présent sur les formulaires web ; Blade échappe les sorties par défaut.
- Le compte administrateur de démonstration est créé seulement en local ou testing.

Limitations :

- Fortify est encore 1.x-dev. Aucune release stable compatible Laravel 13 n'a pu être vérifiée dans l'environnement disponible ; aucune mise à jour aveugle n'a été faite.
- composer audit n'a pas pu joindre Packagist et npm audit n'a pas pu joindre le registre npm. Leur état de vulnérabilités est donc non vérifié dans ce run.
- Les credentials TMDB ne sont pas présents dans .env.example et ne sont pas exposés ; un smoke test TMDB live reste conditionné à un credential local.
- Le mot de passe de démonstration est acceptable uniquement pour local/testing et doit être remplacé avant tout déploiement.

## 5. Reproductibilité

Le README décrit composer install, copie de .env, key:generate, migration, npm install, npm run build, puis php artisan serve. Les variables TMDB/MusicBrainz sont dans .env.example avec des placeholders.

La base de test est explicitement cultpeak_test dans phpunit.xml, distincte de cultpeak. Les migrations de développement sont toutes Ran, y compris Spatie, Sanctum et la migration rendant media.release_date nullable. migrate:fresh --seed reste la procédure reproductible pour une base de démonstration neuve.

## 6. Validation finale

| Commande | Résultat |
|---|---|
| php artisan test | 45 tests réussis, 185 assertions |
| php artisan test --filter=MediaNavigationAndDetailsTest | 8 tests réussis, 28 assertions |
| npm run build | Réussi, Vite 8.4.1 |
| pint --test | Réussi |
| php artisan migrate:status | 16 migrations Ran |
| php artisan route:list --except-vendor | 47 routes applicatives |
| composer audit | Non concluant : registre Packagist inaccessible |
| npm audit | Non concluant : endpoint npm inaccessible |

## 7. Checklist de démonstration

1. Copier .env.example vers .env, générer la clé et configurer MySQL.
2. Renseigner TMDB uniquement si les appels live sont nécessaires.
3. Exécuter php artisan migrate --seed, puis npm install et npm run build.
4. Lancer php artisan serve et ouvrir http://127.0.0.1:8000.
5. Démontrer compte utilisateur, recherche, évaluation, like/report, produit, panier et commande.
6. Démontrer l'administration avec admin@cultpeak.test/password uniquement en local/testing.
7. Importer docs/postman/CultPeak-Phase9.postman_collection.json sans ajouter de token réel dans Git.
8. Avant déploiement, exécuter de nouveau les audits de dépendances, remplacer les credentials et vérifier APP_DEBUG=false.

## 8. Conclusion

Les 22 besoins fonctionnels sont couverts par l'implémentation actuelle et les tests associés. Les limitations non vérifiées sont l'audit distant des dépendances et un smoke test TMDB sans credential local. La latence MusicBrainz froide reste dépendante du fournisseur, mais le cache réduit fortement les appels répétés.
