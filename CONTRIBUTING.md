# Contributing

Install Docker, Lando and Node.js 24. Clone the repository, enter its directory
and run:

```sh
lando start
```

The first start installs Composer dependencies and Drupal from `config/sync`.
Use the site URL shown by Lando. The local administrator is `admin`/`admin`;
the smoke tests require these default credentials.

Install and run the desktop and mobile Chromium smoke tests:

```sh
npm ci
npx playwright install chromium
PLAYWRIGHT_BASE_URL=https://example.com npm run test:e2e
```

Replace `https://example.com` with your local site URL. In PowerShell, set
`$env:PLAYWRIGHT_BASE_URL` to that URL, then run `npm run test:e2e`.
CI installs a fresh site without Lando, checks for configuration differences and
pending database updates, and runs the same smoke tests.

Follow Drupal coding standards, the existing code style and `.editorconfig`:
UTF-8, LF line endings and two-space indentation (four spaces in Composer JSON).
Use UK spelling and straight quotes. Keep dependencies locked and export
intentional configuration changes with `lando drush cex`. Keep credentials and
local settings out of commits.

Keep pull requests small. Describe what changed, why it is needed and the exact
checks you ran. Test changes before submitting and update documentation when
behaviour changes. Report vulnerabilities through [the security policy](SECURITY.md).
