# CultPeak

Laravel web application for discovering, rating and reviewing movies, TV shows and music albums, with a small vinyl / Blu-ray shop and an administration area.

University project: Habib Ayadi, Youssef Ben Ameur.

## Requirements

| Tool | Version | Notes |
|---|---|---|
| PHP | 8.3 or newer | extensions: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `curl`; `zip` recommended for Composer |
| Composer | 2.x | |
| Node.js / npm | Node 20.19+ (tested with 26.14) | needed for Vite |
| MySQL | 8.x | |
| Git | any recent version | |

On Windows, [Laragon](https://laragon.org/) provides PHP, MySQL and Composer. Laragon's bundled Node.js may be too old: check `node -v` and install a recent Node.js if needed.

## Installation

```bash
# 1. Get the code
git clone git@github.com:youssefBa1/ProjetWebLaravel.git
cd ProjetWebLaravel

# 2. PHP dependencies
composer install

# 3. Environment file
cp .env.example .env          # PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

4. **Database.** Start MySQL and create an empty database named `cultpeak`, for example with HeidiSQL or phpMyAdmin, or with:
   ```sql
   CREATE DATABASE cultpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   If your MySQL user or password is not `root` with an empty password, change `DB_USERNAME` / `DB_PASSWORD` in `.env`. Do not edit `.env.example`.

```bash
# 5. Tables
php artisan migrate

# 6. Frontend (polices système locales)
npm install
npm run build
```

> **PowerShell:** if `npm` fails with "running scripts is disabled on this system", use `npm.cmd install` / `npm.cmd run build`, or run the commands from Git Bash.

## Running the application

```bash
php artisan serve        # http://127.0.0.1:8000
```

During frontend work, run `npm run dev` in a second terminal (live reload) instead of `npm run build`.

## Useful commands

```bash
php artisan test                         # run the tests
php artisan route:list --except-vendor   # list the application routes
php artisan migrate:status               # migration status
php artisan config:clear                 # after editing .env
php artisan db:seed                      # rôles et données de démonstration
php artisan permission:cache-reset       # après une modification des permissions
```

## Authentification et démonstration

L'authentification utilise Laravel Fortify, sans Breeze ni Jetstream. Les vues sont dans `resources/views/auth/`; le mot de passe oublié utilise `MAIL_MAILER=log` et écrit le lien dans `storage/logs/laravel.log`. Spatie Laravel Permission gère les rôles `user` et `admin`.

Après `php artisan migrate --seed` en environnement local, le compte administrateur de démonstration est `admin@cultpeak.test` avec le mot de passe `password`. Les nouveaux comptes reçoivent automatiquement le rôle `user`. Le back-office minimal est accessible sur `/admin` uniquement avec `admin.access`; les comptes bannis sont refusés à la connexion et déconnectés lorsqu'ils tentent une action protégée.

Les tests utilisent la base MySQL isolée `cultpeak_test`, configurée dans `phpunit.xml`.

### E-mails et SMTP

Le développement utilise volontairement `MAIL_MAILER=log` par défaut : Fortify génère le lien de réinitialisation et Laravel l’écrit dans `storage/logs/laravel.log`, sans tenter de contacter un serveur SMTP. Le message est en français et contient une URL `reset-password/{token}` à usage limité.

Pour tester une livraison réelle, renseignez uniquement dans votre fichier `.env` local les paramètres fournis par votre serveur SMTP (ne les ajoutez jamais à Git) :

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=votre-compte-smtp
MAIL_PASSWORD=votre-mot-de-passe-ou-token-smtp
MAIL_SCHEME=tls
MAIL_TIMEOUT=10
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Après toute modification de `.env`, exécutez `php artisan config:clear` puis demandez un lien depuis `/forgot-password`. La présence du message dans le log ou sa génération par un test ne prouve pas sa livraison : seule la réception dans la boîte cible ou la confirmation du fournisseur SMTP valide la livraison réelle. En cas d’échec SMTP, Laravel remonte l’exception de transport et l’enregistre via son gestionnaire d’erreurs ; l’application ne doit donc pas être considérée comme ayant livré le message.

## Documentation

- `docs/laravel.pdf`: project specification (requirements BF01–BF22, UML, relational schema)
- `docs/DATABASE_SCHEMA.md`: approved database schema
- `docs/BUSINESS_RULES.md`: approved business rules
- `docs/PROGRESS.md`: progress by phase
- `CLAUDE.md`: coding conventions for the project

The course PDFs (`docs/courses/`) are not stored in Git. Copy them in by hand if needed.

## Audit final

La couverture BF01-BF22, les vérifications de sécurité, les mesures MusicBrainz et la checklist de démonstration sont disponibles dans `docs/FINAL_AUDIT.md`. Le compte administrateur de démonstration est créé uniquement en environnement `local` ou `testing` et ne doit jamais être utilisé en production.
