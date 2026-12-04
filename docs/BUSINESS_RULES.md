# CultPeak — Business rules (approved)

Every implementation phase must follow these rules. Each rule is implemented only in the phase that covers it.
Schema details are in `DATABASE_SCHEMA.md`. Sources of truth: `docs/laravel.pdf` (WHAT to build) and `docs/courses/*.pdf` (HOW to build it).

## Scope
- MVP = BF01–BF22. No features outside it.
- Keep the ten business entities. Laravel and Spatie infrastructure tables are allowed.

## Roles and access
- Spatie laravel-permission is the **single source of truth** for roles. `users.role` is dropped (departure D1).
- The `User` model uses the `HasRoles` trait.
- The roles `user` and `admin` are created by a seeder. Every new account gets the `user` role, and the role is never chosen in a form.
- Banned users (`is_banned = true`) cannot log in or perform protected actions. This also applies to sessions already open when the ban happens.

## Security
- Never trust user IDs, prices or totals sent by the client. Take the user from the authenticated session and prices from the database.
- Validate writes with Form Requests and `validated()`, and allow columns through `#[Fillable]` (course Part 3).

## Reviews and ratings
- A rating is a required integer between 1 and 5. Review `content` is nullable.
- One review per user per media item.
- Reviews use soft deletes (`SoftDeletes` trait, `deleted_at` column, departure D2).
- Deleted reviews disappear from public pages, profiles and rating calculations. They are never shown publicly.
- Reports on a deleted review are kept, for moderation history.

## Likes and reports
- Users cannot like or report their own reviews.
- Likes and reports always reference the acting (authenticated) user.
- A user can like a given review only once, and report it only once.
- **Likes:** a `belongsToMany` relation through the `review_likes` pivot table (shows the pivot concept from Part 2). The custom pivot model `ReviewLike` is attached with `using()` and has `const UPDATED_AT = null;`, with timestamps enabled, so only `created_at` is filled.
- **Reports:** the independent model `ReviewReport` (`created_at` only).

## Moderation (admin reports page)
- Lists reports and can filter them by `pending`, `resolved` or `dismissed`.
- Loads the linked review with `withTrashed()` (in the moderation context only) and shows whether the review has been deleted.
- When an admin deletes a review, its `pending` reports are set to `resolved`.

## Shop and checkout
- `products.media_id` is required.
- Cart lines (`CartItem`) and order lines (`OrderItem`) are independent models.
- Deleting a cart or an order cascades to its lines.
- A product referenced by any order cannot be deleted.
- Checkout runs inside `DB::transaction()`: check stock, create the order and its lines, decrease stock, then empty the cart. Either everything is saved or nothing is.
- `order_items.unit_price` keeps the product price at purchase time. `orders.total` is computed on the server.

## External media
- Media is fetched from TMDB (movies, TV shows) and MusicBrainz (albums).
- Media is stored locally in `media` when needed, e.g. when it is reviewed or linked to a product. It is identified by (`api_source`, `type`, `external_id`).

## Timestamps
- Keep the PDF's timestamp structure: `review_likes` and `review_reports` have `created_at` only, `cart_items` and `order_items` have none, and every other table has both.
