<?php
// Handle CORS for Web Browsers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/load_secrets.php';

// Database settings come from config/secrets.php (gitignored) or environment
// variables. The defaults match a fresh local XAMPP install.
$secrets = load_secrets();
$host = $secrets['db_host'] ?? "localhost";
$user = $secrets['db_user'] ?? "root";
$password = $secrets['db_password'] ?? "";
$database = $secrets['db_name'] ?? "srs_db";
unset($secrets);

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]));
}
?>