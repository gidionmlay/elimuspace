<?php
// server-side/core/Csrf.php

// Removed namespace for simplicity in this flat structure, or keep it if autoloading
// Since we are using manual requires in some places or composer autoload, let's stick to global or a simple namespace
// For now, let's keep it simple class as per other core files (Response, Middleware)

class Csrf
{
    public static function getToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['csrf_token'])) {
            self::generate();
        }

        return $_SESSION['csrf_token'];
    }

    public static function generate()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function validate($token)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($token) || !isset($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }
}
