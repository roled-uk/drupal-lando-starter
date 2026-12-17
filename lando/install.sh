#!/usr/bin/env bash
set -eu

cd "$(dirname "${BASH_SOURCE[0]}")/.."

mkdir -p private/files web/sites/default/files
if [ ! -s private/salt.txt ]; then
  php -r 'file_put_contents($argv[1], bin2hex(random_bytes(32)) . PHP_EOL);' private/salt.txt
fi

if [ "${1:-}" = "--force" ]; then
  # Lando's MariaDB has no TLS, which newer clients require unless told not to,
  # so empty the database here rather than through the installer's own drop.
  vendor/bin/drush --root=web sql:drop -y --extra=--skip-ssl
fi

if [ "$(vendor/bin/drush --root=web status --field=bootstrap 2>/dev/null || true)" != "Successful" ]; then
  vendor/bin/drush --root=web site:install --existing-config -y \
    --account-name=admin --account-pass=admin --account-mail=admin@example.com
  # Build the XML sitemap now rather than waiting for the first cron run.
  vendor/bin/drush --root=web simple-sitemap:generate
fi

vendor/bin/drush --root=web cr
