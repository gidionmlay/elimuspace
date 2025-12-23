<?php
// server-side/api/lesson-complete.php

$app = require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../controllers/LessonController.php';

Middleware::cors();
Middleware::requirePost();

$middleware = new Middleware($app['auth']);
$middleware->requireAuth();

$controller = new LessonController($app['db']);
$userId = $app['auth']->getUserId();

// Get JSON Input
$input = json_decode(file_get_contents('php://input'), true);
$lessonId = $input['lesson_id'] ?? ($_POST['lesson_id'] ?? null);

$controller->complete($userId, $lessonId);
