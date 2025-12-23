<?php
// server-side/controllers/AuthController.php

require_once __DIR__ . '/../core/Response.php';

class AuthController
{
    private $auth;

    public function __construct($auth)
    {
        $this->auth = $auth;
    }

    public function register()
    {
        // Handle JSON or Form Data
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        $username = $input['username'] ?? '';

        if (empty($email) || empty($password) || empty($username)) {
            Response::error('All fields are required.');
        }

        try {
            $userId = $this->auth->register($email, $password, $username, function ($selector, $token) {
                // In a real app, send verification email
                // error_log("Verification link: selector=$selector&token=$token");
            });

            Response::success(['userId' => $userId], 'Registration successful! Please check your email.');
        } catch (\Delight\Auth\InvalidEmailException $e) {
            Response::error('Invalid email address.');
        } catch (\Delight\Auth\InvalidPasswordException $e) {
            Response::error('Invalid password.');
        } catch (\Delight\Auth\UserAlreadyExistsException $e) {
            Response::error('User already exists.', 409);
        } catch (\Delight\Auth\TooManyRequestsException $e) {
            Response::error('Too many requests.', 429);
        } catch (Exception $e) {
            Response::error('An error occurred during registration.', 500);
        }
    }

    public function login()
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        // Remember Me logic can be added if frontend sends it
        $rememberDuration = null; // (int) (60 * 60 * 24 * 30); 

        if (empty($email) || empty($password)) {
            Response::error('Email and password are required.');
        }

        try {
            $this->auth->login($email, $password, $rememberDuration);
            Response::success([], 'Login successful!');
        } catch (\Delight\Auth\InvalidEmailException $e) {
            Response::error('Wrong email address.', 401);
        } catch (\Delight\Auth\InvalidPasswordException $e) {
            Response::error('Wrong password.', 401);
        } catch (\Delight\Auth\EmailNotVerifiedException $e) {
            Response::error('Email not verified.', 401);
        } catch (\Delight\Auth\TooManyRequestsException $e) {
            Response::error('Too many requests.', 429);
        } catch (Exception $e) {
            Response::error('An error occurred during login.', 500);
        }
    }

    public function logout()
    {
        $this->auth->logout();
        Response::success([], 'Happily logged out');
    }
}
