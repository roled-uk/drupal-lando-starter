# Changelog

All notable changes to this project are documented here, following Keep a Changelog.

## [1.1.0] - 2026-12-23

### Changed

- Updated Drupal core from 11.4.15 to 11.5.1.
- Updated Config Pages to 4, Field Group to 4, Image Effects to 5 and Symfony Mailer to 2, with minor updates to other modules.
- The site no longer uses the Standard install profile. From Drupal 11.5 that profile can't be installed from exported configuration; the starter's own configuration already holds everything it provided.
- Dependabot no longer proposes new Drupal core minor versions, which need every core package updated together.

### Fixed

- Pointed the local mail settings at Symfony Mailer 2's renamed transport, so Lando mail still goes to MailHog.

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

[1.1.0]: https://github.com/roled-uk/drupal-lando-starter/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/roled-uk/drupal-lando-starter/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/roled-uk/drupal-lando-starter/releases/tag/v1.0.0
