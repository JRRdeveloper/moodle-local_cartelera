# Changelog

## 1.0.0 (2026-12-22)
- First stable release (`MATURITY_STABLE`).
- Added External API (REST) service `local_cartelera_get_pases`.
- Added scheduled task `cleanup_visits` to remove old visit passes (>30 days).
- Added event `pase_created` for scheduled pass creation.
- Added PHPUnit test suite covering external API, scheduled task, and event.
- Added GitHub Actions CI workflow using `moodlehq/moodle-plugin-ci`.
- Full compliance with Moodle coding standards (`phpcs` and `phpdoc`).
