<?php
// server-side/core/Response.php

class Response
{
    public static function json($success, $message, $data = [], $statusCode = 200)
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);

        $payload = [
            'success' => $success,
            'message' => $message
        ];

        if (!empty($data)) {
            $payload['data'] = $data;
        }

        echo json_encode($payload);
        exit;
    }

    public static function success($data = [], $message = 'Success')
    {
        self::json(true, $message, $data, 200);
    }

    public static function error($message, $statusCode = 400)
    {
        self::json(false, $message, [], $statusCode);
    }
}
