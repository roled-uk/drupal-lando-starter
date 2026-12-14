<?php

/**
 * @file
 * Shared Drupal settings, with environment-specific overrides.
 */

require __DIR__ . '/default.settings.php';

$settings['config_sync_directory'] = '../config/sync';
$settings['file_private_path'] = '../private/files';
$salt_file = dirname(__DIR__, 3) . '/private/salt.txt';
if (is_readable($salt_file)) {
  $settings['hash_salt'] = trim(file_get_contents($salt_file));
}

if (getenv('LANDO_INFO')) {
  require __DIR__ . '/settings.lando.php';
}

if (file_exists(__DIR__ . '/settings.local.php')) {
  include __DIR__ . '/settings.local.php';
}
