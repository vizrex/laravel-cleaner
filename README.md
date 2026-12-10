# Laravel Cleaner

[![Latest Version](https://img.shields.io/packagist/v/vizrex/laravel-cleaner.svg)](https://packagist.org/packages/vizrex/laravel-cleaner)
[![Total Downloads](https://img.shields.io/packagist/dt/vizrex/laravel-cleaner.svg)](https://packagist.org/packages/vizrex/laravel-cleaner)
[![PHP Version](https://img.shields.io/packagist/dependency-v/vizrex/laravel-cleaner/php.svg)](https://packagist.org/packages/vizrex/laravel-cleaner)
[![License](https://img.shields.io/packagist/l/vizrex/laravel-cleaner.svg)](LICENSE)

Clear the caches, sessions, logs and other temporary files of a Laravel application with a single Artisan command.

> [!WARNING]
> These commands delete data immediately, without asking for confirmation. Clearing sessions signs users out, and deleted log files cannot be recovered. Take care in production.

## Requirements

| Package version | PHP    | Laravel    |
|-----------------|--------|------------|
| 2.x             | 8.2+   | 12.x, 13.x |

Laravel 13 itself requires PHP 8.3 or later.

## Installation

```bash
composer require vizrex/laravel-cleaner
```

The service provider is registered automatically through Laravel's package discovery. There is nothing to configure.

## Usage

### `app:cleanup`

Runs several cleanup commands in one go. Without any option, it runs all of them:

```bash
php artisan app:cleanup
```

Pass one or more options to run only those:

```bash
php artisan app:cleanup --view --cache
```

| Option       | Command it runs     | What it clears                                   |
|--------------|---------------------|--------------------------------------------------|
| `--auth`     | `auth:clear-resets` | Expired password reset tokens                    |
| `--cache`    | `cache:clear`       | Application cache                                |
| `--config`   | `config:clear`      | Cached configuration                             |
| `--debugbar` | `debugbar:clear`    | Debugbar storage                                 |
| `--route`    | `route:clear`       | Cached routes                                    |
| `--view`     | `view:clear`        | Compiled Blade views                             |
| `--session`  | `session:clear`     | Session files (provided by this package)         |
| `--log`      | `log:clear`         | Laravel log files (provided by this package)     |
| `--all`      | All of the above    | Same as passing no option                        |

- A command that is not registered in your application, such as `debugbar:clear` when [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar) is not installed, is skipped. Run with `-v` to see what was skipped.
- If a command fails, the remaining ones still run and `app:cleanup` exits with a non-zero status.
- `auth:clear-resets` needs a working database connection when your password reset tokens are stored in the database.
- `--config` and `--route` remove cached files. If you rely on them in production, rebuild them afterwards with `php artisan config:cache` and `php artisan route:cache`.

### `session:clear`

Deletes all session files from the directory set by `session.files` (by default `storage/framework/sessions`). Hidden files such as `.gitignore` are kept.

```bash
php artisan session:clear
```

Only the `file` session driver is supported. With any other driver, including Laravel's default `database` driver, the command prints a warning and deletes nothing.

### `log:clear`

Deletes the `laravel*.log` files in `storage/logs`, which covers the `single` and `daily` log channels. Other files in that directory are kept.

```bash
php artisan log:clear
```

## Upgrading from 1.x

- PHP 8.2+ and Laravel 12 or 13 are now required.
- `vizrex/laraviz` is no longer a dependency. If your own code uses it, require it in your application.
- Command names and options are unchanged.
- `app:cleanup --all` now also runs `auth:clear-resets`.
- Commands now exit with a non-zero status when they fail. Check any deployment script that stops on errors.
- Commands are registered only in the console, so `Artisan::call()` can no longer reach them from an HTTP request.
- To override the messages, put your file in `lang/vendor/laravel-cleaner/en/strings.php`.
- The license changed from proprietary to MIT.

## Testing

```bash
composer install
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

Released under the [MIT License](LICENSE).
