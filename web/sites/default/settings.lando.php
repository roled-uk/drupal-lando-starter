<?php

/**
 * @file
 * Lando database, trusted hosts and local mail delivery.
 */

$lando_info = json_decode(getenv('LANDO_INFO'), TRUE);
$database_service = $lando_info['database'];
$databases['default']['default'] = [
  'database' => $database_service['creds']['database'],
  'username' => $database_service['creds']['user'],
  'password' => $database_service['creds']['password'],
  'prefix' => '',
  'host' => $database_service['internal_connection']['host'],
  'port' => $database_service['internal_connection']['port'],
  'driver' => 'mysql',
  'namespace' => 'Drupal\\mysql\\Driver\\Database\\mysql',
  'autoload' => 'core/modules/mysql/src/Driver/Database/mysql/',
  'init_commands' => [
    'isolation_level' => 'SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED',
  ],
];

$settings['trusted_host_patterns'] = [
  '^(.+\\.)?lndo\\.site$',
  '^localhost$',
  '^127\\.0\\.0\\.1$',
];

$config['automated_cron.settings']['interval'] = 0;
$config['system.logging']['error_level'] = 'verbose';

// Send mail to this app's MailHog. Lando's internal hostnames use the project
// name (the app name without punctuation), so another app's MailHog is never
// picked up through the shared network.
$config['mailer_transport.mailer_transport.sendmail']['plugin'] = 'smtp';
$config['mailer_transport.mailer_transport.sendmail']['configuration'] = [
  'user' => '',
  'pass' => '',
  'host' => 'mailhog.' . getenv('LANDO_APP_PROJECT') . '.internal',
  'port' => 1025,
  'query' => [
    'verify_peer' => FALSE,
    'local_domain' => '',
    'restart_threshold' => NULL,
    'restart_threshold_sleep' => NULL,
    'ping_threshold' => NULL,
  ],
];
