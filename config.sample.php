<?php
/**
 * config.sample.php — sanitized config using environment variables.
 * Copy to config.php and adjust values via your .env or container env.
 */

return [
  'app' => [
    'env'       => getenv('APP_ENV') ?: 'local',
    'url'       => getenv('APP_URL') ?: 'http://localhost:8080',
    'timezone'  => getenv('APP_TIMEZONE') ?: 'Asia/Manila',
    'locale'    => getenv('APP_LOCALE') ?: 'en',
  ],
  'db' => [
    'host'     => getenv('DB_HOST') ?: 'mysql',
    'port'     => (int)(getenv('DB_PORT') ?: 3306),
    'name'     => getenv('DB_DATABASE') ?: 'corehr',
    'user'     => getenv('DB_USERNAME') ?: 'corehr_user',
    'password' => getenv('DB_PASSWORD') ?: 'ChangeMeNow_123!',
    'charset'  => 'utf8mb4',
  ],
  'security' => [
    'session_secret' => getenv('SESSION_SECRET') ?: 'dev_only_change_me',
  ],
];
