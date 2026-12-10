# Change Log

All notable changes to this project are documented in this file. Latest version comes first.

The format is based on [Keep a Changelog](https://keepachangelog.com/) and this project adheres to [Semantic Versioning](https://semver.org/).

## [2.0.0] - 2026-12-11

### Added
- Support for Laravel 12 and 13.
- Test suite.

### Changed
- **Breaking:** requires PHP 8.2 or later and Laravel 12 or later.
- **Breaking:** relicensed under the MIT License.
- **Breaking:** commands are registered only when the application runs in the console.
- **Breaking:** the translation namespace is now `laravel-cleaner`.
- `app:cleanup`, `session:clear` and `log:clear` exit with a non-zero status when something fails. `app:cleanup` still runs the remaining commands.
- `session:clear` deletes the files in the directory set by `session.files`.

### Removed
- **Breaking:** dependency on `vizrex/laraviz`.

### Fixed
- The service provider could not be autoloaded.
- `app:cleanup --all` did not run `auth:clear-resets`.
- `session:clear` reported success when the session driver does not store files. It now warns that nothing was cleared.
- Failed file deletions were silently ignored.
- Wrong description of `log:clear`.

## [1.0.0] - 2019-01-16

### Added
- `app:cleanup`
- `session:clear`
- `log:clear`

[2.0.0]: https://github.com/vizrex/laravel-cleaner/compare/1.0.0...2.0.0
[1.0.0]: https://github.com/vizrex/laravel-cleaner/releases/tag/1.0.0
