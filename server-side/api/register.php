<?php
// server-side/api/register.php

$app = require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../controllers/AuthController.php';

Middleware::cors();
Middleware::requirePost();

$controller = new AuthController($app['auth']);
$controller->register();
