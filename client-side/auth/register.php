<?php
session_start();
require_once __DIR__ . '/../../server-side/core/Csrf.php';

$csrf_token = Csrf::getToken();

$path_to_root = '../';
$page_title = 'Join Elimu Space';
// Note: Header is intentionally omitted for this standalone registration page

$extra_css = '
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Main CSS (Required for Footer) -->
    <link rel="stylesheet" href="' . $path_to_root . 'assets/css/main.css">
    
    <style>
        /* --- Reset & Base --- */
        :root {
            --brand-orange: #ff8c2b;
            --brand-orange-soft: #ffe4d1;
            --brand-navy: #051032;
            --text-main: #212529;
            --text-muted: #6c757d;
            --white: #ffffff;
            --grad-bg: linear-gradient(135deg, #FFF0E6 0%, #FFE4D1 100%);
        }
        
        body {
            font-family: "Outfit", sans-serif; /* Assuming Outfit or similar is loaded globally, else fallback */
            background: var(--grad-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--text-main);
            overflow-x: hidden;
            margin: 0;
        }

        /* --- Layout --- */
        .register-page-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            width: 100%;
        }

        .register-container {
            width: 100%;
            max-width: 900px; /* Wider for side-by-side cards */
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            padding: 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.6);
            transition: max-width 0.4s ease;
        }

        /* Constrain width when showing form */
        .register-container.form-mode {
            max-width: 550px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--brand-navy);
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: var(--text-muted);
            margin-bottom: 3rem;
        }

        /* --- Role Selection Step --- */
        .role-selection-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .role-card {
            background: var(--white);
            border: 2px solid transparent;
            border-radius: 16px;
            padding: 2.5rem 1.5rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            position: relative;
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 140, 43, 0.15);
            border-color: var(--brand-orange-soft);
        }

        .role-card.active {
            border-color: var(--brand-orange);
            background: linear-gradient(to bottom right, #fff, #fffbf7);
        }

        .role-icon {
            font-size: 3rem;
            color: var(--brand-navy);
            transition: transform 0.3s;
        }

        .role-card:hover .role-icon {
            transform: scale(1.1);
            color: var(--brand-orange);
        }

        .role-label {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--brand-navy);
        }

        .role-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* --- Forms --- */
        .form-section {
            display: none; /* Hidden by default */
            text-align: left;
            animation: fadeInSlide 0.5s ease forwards;
        }

        @keyframes fadeInSlide {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-section.active {
            display: block;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            position: relative;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--brand-navy);
            margin-bottom: 0.4rem;
            display: block;
        }
        
        .form-input, .form-select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            font-size: 0.95rem;
            background: #f8f9fa;
            transition: all 0.2s;
            color: var(--text-main);
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--brand-orange);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(255, 140, 43, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, #ff8c2b, #ff6b08);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
            position: relative;
            overflow: hidden;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 8, 0.3);
        }
        
        /* Pulse Animation on Hover */
        .btn-submit:after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }
        
        .btn-submit:hover:after {
            width: 300px;
            height: 300px;
        }

        .back-to-roles {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .back-to-roles:hover {
            color: var(--brand-orange);
        }

        .helper-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 1rem;
            text-align: center;
        }

        .auth-footer-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        
        .auth-footer-link a {
            color: var(--brand-orange);
            font-weight: 600;
            text-decoration: none;
        }

        /* --- Validation --- */
        .validation-error {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            display: none;
        }

        /* --- Responsive --- */
        @media (max-width: 768px) {
            .role-selection-wrapper {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .register-container {
                padding: 2rem 1.5rem;
            }
        }
    </style>
';

// Pass CSRF token to JS via meta tag
$extra_head = '<meta name="csrf-token" content="' . $csrf_token . '">';
// Include the script
$extra_scripts = '<script src="' . $path_to_root . 'assets/js/register.js"></script>';

// Start Output - Manually constructed for this page since we are skipping standard header
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Core CSS (Fonts etc if needed) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php echo $extra_css; ?>
    <?php echo $extra_head; ?>
</head>

<body>

    <main class="register-page-wrapper">
        <div class="register-container" id="registerContainer">

            <!-- View 1: Role Selection -->
            <div id="roleSelectionView">
                <h1 class="page-title">Welcome to ElimuSpace</h1>
                <p class="page-subtitle">Choose how you want to join our community</p>

                <div class="role-selection-wrapper">
                    <!-- Student Card -->
                    <div class="role-card" onclick="selectRole('student')">
                        <i class="bi bi-mortarboard role-icon"></i>
                        <div class="role-label">Student</div>
                        <div class="role-desc">Learn new skills and grow your career</div>
                    </div>

                    <!-- Instructor Card -->
                    <div class="role-card" onclick="selectRole('instructor')">
                        <i class="bi bi-easel role-icon"></i>
                        <div class="role-label">Instructor</div>
                        <div class="role-desc">Teach, mentor, and share expertise</div>
                    </div>
                </div>

                <div class="auth-footer-link">
                    Already have an account? <a href="login.php">Log In</a>
                </div>
            </div>

            <!-- View 2: Registration Forms -->
            <div id="formView" style="display: none;">
                <div class="text-start">
                    <a onclick="resetRoleSelection()" class="back-to-roles"><i class="bi bi-arrow-left"></i> Change Role</a>
                </div>

                <!-- Student Form -->
                <form id="studentForm" class="form-section register-form" action="#">
                    <h2 class="page-title" style="font-size: 1.5rem; margin-bottom: 1.5rem;">Create Student Account</h2>
                    <input type="hidden" name="role" value="student">

                    <!-- Personal Info -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-input" name="firstname" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-input" name="lastname" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" name="email" id="student_email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-input" name="phone">
                    </div>

                    <!-- Learning Profile -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Purpose of Learning</label>
                            <select class="form-select" name="purpose">
                                <option value="career">Career Growth</option>
                                <option value="skill">Skill Upgrade</option>
                                <option value="academic">Academic Support</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Level</label>
                            <select class="form-select" name="level">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-input" name="password" id="student_pass" required minlength="8">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-input" id="student_confirm" required>
                            <div class="validation-error" id="student_pass_error">Passwords do not match</div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Create Student Account</button>
                    <div class="auth-footer-link">
                        Already have an account? <a href="login.php">Log In</a>
                    </div>
                </form>

                <!-- Instructor Form -->
                <form id="instructorForm" class="form-section register-form" action="#">
                    <h2 class="page-title" style="font-size: 1.5rem; margin-bottom: 1.5rem;">Apply as Instructor</h2>
                    <input type="hidden" name="role" value="instructor">

                    <!-- Personal Info -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-input" name="firstname" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-input" name="lastname" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" name="email" id="instructor_email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-input" name="phone">
                    </div>

                    <!-- Professional Profile -->
                    <div class="form-group">
                        <label class="form-label">Area of Expertise</label>
                        <input type="text" class="form-input" name="expertise" placeholder="e.g. Web Development, Mathematics">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Instructor Type</label>
                            <select class="form-select" name="instructor_type">
                                <option value="industry">Industry Professional</option>
                                <option value="academic">Academic Instructor</option>
                                <option value="coach">Freelancer / Coach</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Experience</label>
                            <select class="form-select" name="experience">
                                <option value="0-2">0-2 years</option>
                                <option value="3-5">3-5 years</option>
                                <option value="5+">5+ years</option>
                            </select>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-input" name="password" id="instructor_pass" required minlength="8">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-input" id="instructor_confirm" required>
                            <div class="validation-error" id="instructor_pass_error">Passwords do not match</div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Apply as Instructor</button>
                    <p class="helper-text">Instructor accounts are reviewed before publishing courses.</p>

                    <div class="auth-footer-link">
                        Already have an account? <a href="login.php">Log In</a>
                    </div>
                </form>
            </div>

        </div>
    </main>

    <!-- Footer (kept as requested) -->
    <div style="background: var(--white);">
        <?php include $path_to_root . 'includes/footer.php'; ?>
    </div>

    <?php echo $extra_scripts; ?>
</body>

</html>