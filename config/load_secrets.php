<?php
// File: config/load_secrets.php
//
// Loads settings from config/secrets.php (gitignored). Environment variables
// (JWT_SECRET, DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) override the file, so the
// API can also run on a server without the file.

function load_secrets() {
    static $secrets = null;
    if ($secrets !== null) {
        return $secrets;
    }

    $file = __DIR__ . '/secrets.php';
    $secrets = file_exists($file) ? require $file : [];

    $env_map = [
        'jwt_secret'  => 'JWT_SECRET',
        'db_host'     => 'DB_HOST',
        'db_user'     => 'DB_USER',
        'db_password' => 'DB_PASSWORD',
        'db_name'     => 'DB_NAME',
    ];
    foreach ($env_map as $key => $env) {
        $value = getenv($env);
        if ($value !== false) {
            $secrets[$key] = $value;
        }
    }

    return $secrets;
}
