<?php
// server-side/bootstrap.php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Delight\Auth\Auth;

// 1. Load Environment Variables
try {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();
} catch (\Exception $e) {
    // .env might be missing or invalid
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Environment configuration error']);
    exit;
}

// 2. Start Session (Required for Auth)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Database Connection
$pdo = require __DIR__ . '/config/database.php';

// 4. Initialize Auth
// Delight-Auth requires a PDO instance
$auth = new Auth($pdo);

// 5. Global Container (Simple approach for this scale)
// In a larger app, we'd use a DI container
return [
    'db' => $pdo,
    'auth' => $auth
];
