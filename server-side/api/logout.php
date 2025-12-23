<?php
// server-side/api/logout.php

$app = require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../controllers/AuthController.php';

Middleware::cors();

$controller = new AuthController($app['auth']);
$controller->logout();
