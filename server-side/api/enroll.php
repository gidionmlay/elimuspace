<?php
// server-side/api/enroll.php

$app = require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../controllers/EnrollmentController.php';

Middleware::cors();
Middleware::requirePost();

// Check Method first
$middleware = new Middleware($app['auth']);
$middleware->requireAuth();

$controller = new EnrollmentController($app['db']);
$userId = $app['auth']->getUserId();

// Get JSON Input
$input = json_decode(file_get_contents('php://input'), true);
$courseId = $input['course_id'] ?? ($_POST['course_id'] ?? null);

$controller->enroll($userId, $courseId);
