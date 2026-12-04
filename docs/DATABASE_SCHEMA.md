# CultPeak — Database schema (approved)

Base: section 5 of `docs/laravel.pdf` (ten business tables).
This file records the approved schema, including the deliberate departures from the PDF.
Business behaviour lives in `BUSINESS_RULES.md`.

## Departures from the PDF

| # | Departure | Reason |
|---|---|---|
| D1 | `users.role` is **dropped** | Spatie laravel-permission (course Part 3) is the single source of truth for roles. |
| D2 | `reviews.deleted_at` is **added** (`$table->softDeletes()`) | Keeps moderation history: reports stay linked to deleted reviews. |

Every other column and timestamp follows the PDF exactly.

## Infrastructure tables (allowed, not business entities)

- Laravel: `migrations`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`
- Spatie: `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`

## Allowed values

| Field | Values |
|---|---|
| Spatie roles | `user`, `admin` (created by a seeder) |
| `media.type` | `movie`, `tv_show`, `album` |
| `media.api_source` | `tmdb`, `musicbrainz` |
| `products.format` | `vinyl`, `bluray` |
| `review_reports.status` | `pending`, `resolved`, `dismissed` |
| `orders.status` | `confirmed`, `cancelled` |

## Tables

Timestamps: **both** = `created_at` + `updated_at` (`$table->timestamps()`). **created_at only** = `created_at` with no `updated_at`.

### users — timestamps: both
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| name | VARCHAR(255) | |
| email | VARCHAR(255) | **unique** |
| password | VARCHAR(255) | hashed (`hashed` cast) |
| is_banned | BOOLEAN | default `false` |
| ~~role~~ | — | **dropped (D1)**: roles are handled by Spatie |

### media — timestamps: both
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| external_id | VARCHAR(255) | |
| api_source | VARCHAR(50) | `tmdb` / `musicbrainz` |
| title | VARCHAR(255) | |
| type | VARCHAR(20) | `movie` / `tv_show` / `album` |
| description | TEXT | |
| image_url | VARCHAR(2048) | |
| release_date | DATE | |

Unique: (`api_source`, `type`, `external_id`).

### reviews — timestamps: both + `deleted_at` (D2)
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| user_id | FK → users.id | |
| media_id | FK → media.id | |
| rating | INT | required, 1–5 |
| content | TEXT | nullable |
| deleted_at | TIMESTAMP NULL | `softDeletes()` |

Unique: (`user_id`, `media_id`).

### review_likes — timestamps: created_at only
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| user_id | FK → users.id | |
| review_id | FK → reviews.id | |
| created_at | TIMESTAMP | |

Unique: (`user_id`, `review_id`).
Pivot between users and reviews (`belongsToMany`). Custom pivot model `ReviewLike` with `const UPDATED_AT = null;`.

### review_reports — timestamps: created_at only
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| user_id | FK → users.id | reporter |
| review_id | FK → reviews.id | |
| reason | VARCHAR(255) | |
| status | VARCHAR(20) | default `pending` |
| created_at | TIMESTAMP | |

Unique: (`user_id`, `review_id`). Independent model `ReviewReport` with `const UPDATED_AT = null;`.

### products — timestamps: both
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| media_id | FK → media.id | **required** |
| name | VARCHAR(255) | |
| format | VARCHAR(20) | `vinyl` / `bluray` |
| price | DECIMAL(10,2) | |
| stock | INT | |

### carts — timestamps: both
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| user_id | FK → users.id | **unique** |

### cart_items — no timestamps
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| cart_id | FK → carts.id | cascade on delete |
| product_id | FK → products.id | |
| quantity | INT | |

Unique: (`cart_id`, `product_id`). Independent model `CartItem` with `$timestamps = false`.

### orders — timestamps: both
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| user_id | FK → users.id | |
| total | DECIMAL(10,2) | computed on the server |
| status | VARCHAR(20) | `confirmed` / `cancelled` |

### order_items — no timestamps
| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| order_id | FK → orders.id | cascade on delete |
| product_id | FK → products.id | **restrict on delete** |
| quantity | INT | |
| unit_price | DECIMAL(10,2) | price at purchase time |

Unique: (`order_id`, `product_id`). Independent model `OrderItem` with `$timestamps = false`.

## Foreign-key delete behaviour

| Foreign key | On delete |
|---|---|
| `cart_items.cart_id` | cascade |
| `order_items.order_id` | cascade |
| `order_items.product_id` | restrict (a product that has been ordered cannot be deleted) |
| Other foreign keys | to be set in the migrations phase, consistent with `BUSINESS_RULES.md` (reviews are soft-deleted, so their reports are kept) |
