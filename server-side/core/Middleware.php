<?php
// server-side/core/Middleware.php

use Delight\Auth\Auth;

class Middleware
{
    private $auth;

    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }

    public function requireAuth()
    {
        if (!$this->auth->isLoggedIn()) {
            Response::error('Unauthorized', 401);
        }
    }

    public static function requirePost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::error('Method Not Allowed', 405);
        }
    }

    public static function cors()
    {
        // Allow from same origin mainly, but good practice if decoupled
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS");
        header("Access-Control-Max-Age: 3600");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
