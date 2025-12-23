<?php
session_start();
require_once __DIR__ . '/../../server-side/core/Csrf.php';

$csrf_token = Csrf::getToken();

$path_to_root = '../';
$page_title = 'Login - Elimu Space';
$current_page = 'login';
$extra_css = ''; // None specific beyond main.css
// Pass CSRF token to JS via meta tag
$extra_head = '<meta name="csrf-token" content="' . $csrf_token . '">';
$extra_scripts = '<script src="' . $path_to_root . 'assets/js/login.js"></script>';

include $path_to_root . 'includes/header.php';
?>

<main>
    <section class="login-section">
        <div class="container">
            <div class="login-wrapper">
                <div class="login-card">
                    <div class="text-center mb-4">
                        <h2>Welcome Back</h2>
                        <p class="text-muted">Login to continue your learning journey</p>
                    </div>

                    <form id="loginForm">
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" class="form-control" placeholder="name@example.com"
                                    required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label">Password</label>
                                <a href="#" class="forgot-link">Forgot Password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-icon"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" class="form-control"
                                    placeholder="Enter your password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

                        <div class="text-center">
                            <p class="mb-0">Don't have an account? <a href="register.php" class="primary-link">Sign Up</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include $path_to_root . 'includes/footer.php'; ?>