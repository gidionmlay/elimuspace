<?php
// server-side/api/courses.php

$app = require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../controllers/CourseController.php';

Middleware::cors();

$controller = new CourseController($app['db']);

if (isset($_GET['id'])) {
    $controller->show($_GET['id']);
} else {
    $controller->index();
}
