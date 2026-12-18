# Changelog

All notable changes to this project are documented here, following Keep a Changelog.

## [1.0.1] - 2026-12-18

### Security

- Updated Drupal core from 11.4.13, which Drupal.org marks insecure, to the 11.4.15 security release, with patch-level updates to its dependencies.

## [1.0.0] - 2026-12-17

### Added

- Drupal 11.4 recommended project with PHP 8.4, locked Composer dependencies and a `web` document root.
- Lando setup with MariaDB 10.6, local mail capture, database administration and Xdebug tooling.
- Automatic first-start installation from exported configuration, private files and a random hash salt; explicit reinstall tooling.
- Standard profile configuration with the Olivero front end and Gin administration theme.
- Contributed modules for structured content, media, editing, SEO, configuration, backups, mail and spam protection.
- Desktop and mobile Chromium smoke tests for the home page, login form, anonymous administration denial and administrator configuration access.
- CI for a fresh configuration install and smoke tests, grouped weekly dependency updates and contribution and security guidance.

[1.0.1]: https://github.com/roled-uk/drupal-lando-starter/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/roled-uk/drupal-lando-starter/releases/tag/v1.0.0
