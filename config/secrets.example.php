<?php
// File: config/secrets.example.php
//
// Copy this file to config/secrets.php and fill in your own values.
// config/secrets.php is listed in .gitignore and must never be committed.
//
// Generate a strong JWT secret with:
//   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"

return [
    'jwt_secret'  => 'replace-with-a-long-random-value',

    'db_host'     => 'localhost',
    'db_user'     => 'root',
    'db_password' => '',
    'db_name'     => 'srs_db',
];
