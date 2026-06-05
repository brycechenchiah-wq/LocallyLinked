<?php
// bootstrap file - runs on pretty much every page
// starts session + connects to mysql

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die('Database connection failed: ' . htmlspecialchars($mysqli->connect_error));
}

$mysqli->set_charset('utf8mb4');

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/schema.php';

// make sure db has what we need + demo products
ensureDatabaseSchema($mysqli);
seedSampleData($mysqli);
ensureFeaturedListings($mysqli);
ensureDefaultAdmin($mysqli);
