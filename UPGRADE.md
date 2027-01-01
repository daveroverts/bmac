# Upgrade Guide

## Upgrading from v6 to v7

### PHP 8.3 and 8.4 Support Dropped

PHP 8.3 and 8.4 are no longer supported. Please upgrade to PHP 8.5 or higher, then run `composer install`.

**If you use Docker:**

- The bundled Laravel Sail setup now uses PHP 8.5. Rebuild the image with `./vendor/bin/sail build --no-cache`.
- If your fork uses its own PHP image, move it to PHP 8.5 or higher.
- The bundled Sail setup (`docker-compose.yml` and `.devcontainer`) is deprecated and will be removed in a future major version.

### Node 22 Support Dropped

Node 22 is no longer supported. The minimum is now Node 24, and the latest LTS (Node 26) is recommended.
Run `npm ci` and `npm run build` after upgrading.

### Activity Log

`spatie/laravel-activitylog` has been upgraded from v4 to v5.

Logging fails until the migration has run, which also breaks actions such as logging in and booking. Upgrade in maintenance mode:

1. Run `php artisan down` and back up your database.
2. Pull the new version and run `composer install`.
3. Run `php artisan migrate`.
4. Restart your queue workers with `php artisan queue:restart`, or `php artisan horizon:terminate` if you use Horizon.
5. Run `php artisan up`.

**What changed:**

- A migration moves the recorded changes in the `activity_log` table from `properties` to the new `attribute_changes` column, and removes the unused `batch_uuid` column. Existing rows are kept.
- Rename `ACTIVITY_LOGGER_ENABLED` to `ACTIVITYLOG_ENABLED` in your `.env` file.
- The log now stores the old and new values of changed bookings, flights and events, and of changes to a user's admin rights. Admins can open the history of a booking or event from the bookings overview and the event page. Changes to admin rights are only in the `activity_log` table. Entries from before the upgrade do not have these values.
- Logins, logouts, and changes to airports, links and FAQs are no longer logged.
- Logged values can include a pilot's VATSIM ID. Entries are deleted after 365 days, which you can change with `clean_after_days` in `config/activitylog.php`.
- `ACTIVITY_LOGGER_DB_CONNECTION` is no longer supported. If you set it, move the `activity_log` table to your default database before migrating.
- If you added custom code that uses the package, or changed `config/activitylog.php`, follow the [package's upgrade guide](https://github.com/spatie/laravel-activitylog/blob/main/UPGRADING.md).

### Unversioned API Removed

The deprecated unversioned API routes have been removed and now return a 404. Use the `/api/v1` routes instead:

| Removed | Replacement |
|---------|-------------|
| `/api/events` | `/api/v1/events` |
| `/api/events/upcoming/{limit?}` | `/api/v1/events/upcoming/{limit?}` |
| `/api/events/{event}` | `/api/v1/events/{event}` |
| `/api/events/{event}/bookings` | `/api/v1/events/{event}/bookings` |
| `/api/bookings/{booking}` | `/api/v1/bookings/{booking}` |
| `/api/airports` | `/api/v1/airports` |
| `/api/airports/{airport}` | `/api/v1/airports/{airport}` |

The v1 booking responses do not include `full_name`, which the unversioned routes still returned.

### Old Environment Variables Removed

The fallbacks for the old variable names, kept since v5, have been removed. Rename these in your `.env` file **before** upgrading:

| Old name | New name |
|----------|----------|
| `CACHE_DRIVER` | `CACHE_STORE` |
| `QUEUE_DRIVER` | `QUEUE_CONNECTION` |
| `BROADCAST_DRIVER` | `BROADCAST_CONNECTION` |
| `DATABASE_URL` | `DB_URL` |
| `MAIL_ENCRYPTION` | `MAIL_SCHEME` |

> **Warning:** Old names are ignored without an error.
>
> - With only `QUEUE_DRIVER` set, the queue falls back to `sync`, so jobs run during the request instead of on your queue worker.
> - With only `CACHE_DRIVER` set, the cache falls back to `file`.
> - With only `BROADCAST_DRIVER` set, broadcasting is turned off.
> - With only `DATABASE_URL` set, the app connects with the `DB_*` values instead, which may be a different database.

`MAIL_SCHEME` takes different values than `MAIL_ENCRYPTION`:

- `MAIL_ENCRYPTION=ssl` becomes `MAIL_SCHEME=smtps`.
- `MAIL_ENCRYPTION=tls` becomes `MAIL_SCHEME=smtp`. STARTTLS is still used when the mail server supports it.
- If `MAIL_SCHEME` is not set, port 465 uses `smtps` and every other port uses `smtp`.

If you cache your config, run `php artisan config:cache` again after changing `.env`.

## Upgrading from v5 to v6

### Node 20 Support Dropped

Node 20 is no longer supported. The minimum is now Node 22, and the latest LTS (Node 26) is recommended.
Run `npm ci` and `npm run build` after upgrading.

### Laravel 13

BMAC now runs on Laravel 13.

**After pulling:**

- Run `composer install`.
- No `.env` changes are needed. The cache prefix and session cookie names are set explicitly in the config files, so existing cache keys and sessions keep working.
- Cached values are no longer unserialized into PHP objects (`cache.serializable_classes` is `false`).
  If you added custom code that caches objects, cache arrays or scalars instead, or list the classes in `config/cache.php`.
- The airport, airport link type and event type dropdown caches now use new cache keys.
  The old entries expire on their own within an hour.

## Upgrading from v4 to v5

### PHP 8.2 Support Dropped

PHP 8.2 is no longer supported. Please upgrade to PHP 8.3 or higher.

### Environment Variables

Environment variable names now follow standard Laravel 12 conventions. Fallbacks for the old variable names have been added for now, but these will be removed in a future release.

It is recommended to re-create your `.env` file from `.env.example` and fill in your values.

### Laravel Mix Replaced by Vite

The frontend build tooling has been migrated from Laravel Mix (Webpack) to Vite.

**What changed:**

- `webpack.mix.js` has been removed and replaced by `vite.config.js`.
- The `mix()` Blade helper has been replaced by the `@vite` directive.
- NPM scripts have changed: use `npm run dev` (Vite dev server) and `npm run build` (production build).
- Built assets are now output to `public/build/` instead of `public/js/` and `public/css/`.

**After pulling:**

- Run `npm install` to install the new dependencies.
- Run `npm run build` to compile assets.
- The `.gitignore` has been updated to match Vite's output. You may see unstaged changes in the `public/` folder from the old Mix output (`public/js/`, `public/css/`, `public/mix-manifest.json`). These can safely be removed.
