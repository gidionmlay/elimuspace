<?php
// server-side/api/my-courses.php

$app = require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../controllers/EnrollmentController.php';

Middleware::cors();

$middleware = new Middleware($app['auth']);
$middleware->requireAuth();

$controller = new EnrollmentController($app['db']);
$userId = $app['auth']->getUserId();

$controller->myCourses($userId);
