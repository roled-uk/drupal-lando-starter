# Drupal Lando starter

[![CI](https://github.com/roled-uk/drupal-lando-starter/actions/workflows/ci.yml/badge.svg)](https://github.com/roled-uk/drupal-lando-starter/actions/workflows/ci.yml) [![Licence: GPL-2.0-or-later](https://img.shields.io/badge/licence-GPL--2.0--or--later-blue.svg)](LICENSE)

A public Drupal 11.5 starter based on Drupal's recommended project, with PHP 8.4
and a `web` document root. A fresh clone installs itself from the committed
configuration on the first `lando start`.

## Requirements

Install Lando and Docker. Node.js is also needed to run the optional smoke tests.

## Quick start

```sh
git clone <your-repository-url> drupal-lando-starter
cd drupal-lando-starter
lando start
```

Open https://drupal-starter.lndo.site and log in at `/user/login` with username
`admin` and password `admin`. Change the password immediately on your account page.
These are local development defaults.

Lando runs Composer, creates an ignored random hash salt and private files
directory, then installs Drupal from `config/sync` without an install profile.
Later starts preserve the installed site; rebuilds check before installing.

## Included

- Drupal 11 recommended project: locked dependencies and Composer-managed core.
- Content: Address, Config Pages, Paragraphs, Paragraphs Admin and Storage.
- Editing: Admin Toolbar, Field Group and Weight; Gin provides the admin theme.
- Media: Image Effects and SVG Image.
- SEO: Metatag, Pathauto, Redirect, Simple XML Sitemap and Token.
- Configuration and backups: Config Split and Backup and Migrate.
- Development and integration: Chaos Tool Suite (ctools), REST UI, Twig Tweak and Drush.
- Mail and spam protection: Symfony Mailer and reCAPTCHA (supply your own keys to use it).
- Olivero front end and committed configuration in `config/sync`.
- MariaDB 10.6: local `drupal` database, username and password; a separate
  `drupal_testing` database is available for PHPUnit.
- MailHog at https://mail.drupal-starter.lndo.site captures local email.
- phpMyAdmin at https://pma.drupal-starter.lndo.site provides database access.
- Xdebug tooling for debugging PHP; Playwright smoke tests cover the home page,
  login form, anonymous admin denial and administrator configuration access.

## Everyday commands

```sh
lando drush cex          # Export configuration changes.
lando install            # Install only if needed, then rebuild caches.
lando reinstall          # Delete database contents and reinstall from config.
lando xon                # Enable Xdebug.
lando xoff               # Disable Xdebug.
```

`lando reinstall` resets the administrator to `admin`/`admin`. It replaces the
database contents; export any configuration you want to keep first.

Run the smoke tests against a fresh local install with the default credentials:

```sh
npm ci
npx playwright install chromium
PLAYWRIGHT_BASE_URL=https://drupal-starter.lndo.site npm run test:e2e
```

In PowerShell, set the URL with
`$env:PLAYWRIGHT_BASE_URL = 'https://drupal-starter.lndo.site'`, then run
`npm run test:e2e`.

## Make it your own

Rename the app and proxy hostnames in `.lando.yml` before starting a new project.
Change the site name in Drupal's Basic site settings and export it with
`lando drush cex`. Add custom modules under `web/modules/custom` and themes under
`web/themes/custom`. Keep local overrides in the ignored
`web/sites/default/settings.local.php`; keep private data under ignored `private/`.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for setup, tests and pull request guidance.

## Security

See [SECURITY.md](SECURITY.md) for supported versions and private vulnerability reporting.
