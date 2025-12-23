<?php
session_start();
require_once __DIR__ . '/../../server-side/core/Csrf.php';

// Redirect if not logged in
// In a real app, Auth::check() would be better but simple session check works for now
if (!isset($_SESSION['auth_logged_in']) && !isset($_SESSION['auth_user_id'])) {
    // Check if remember me or other auth cookie exists via Auth library?
    // For now, simple redirect
    header('Location: ../auth/login.php');
    exit;
}

$csrf_token = Csrf::getToken();
$path_to_root = '../';
$page_title = 'My Dashboard - Elimu Space';
$current_page = 'dashboard';

// Dynamic CSS
$extra_css = '
<style>
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        padding: 6rem 0 3rem;
        color: white;
        margin-top: -80px;
    }
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }
    .stats-card:hover {
        transform: translateY(-5px);
    }
    .course-progress-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
        overflow: hidden;
    }
    .course-progress-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .progress {
        height: 8px;
        border-radius: 4px;
        margin-top: 1rem;
    }
    .img-fluid-cover {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
</style>
';

// CSRF Token for JS
$extra_head = '<meta name="csrf-token" content="' . $csrf_token . '">';
$extra_scripts = '<script src="' . $path_to_root . 'assets/js/dashboard.js"></script>';

include $path_to_root . 'includes/header.php';
?>

<main>
    <!-- Dashboard Header -->
    <section class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold mb-2">Welcome Back!</h1>
                    <p class="lead opacity-75">Track your progress and continue learning.</p>
                </div>
                <div class="col-md-4 text-center text-md-end mt-4 mt-md-0">
                    <button class="btn btn-light rounded-pill px-4 py-2" id="logoutBtn">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-5 bg-light">
        <div class="container">

            <!-- Stats Row -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stats-card d-flex align-items-center">
                        <div class="icon-box bg-primary-subtle text-primary p-3 rounded-circle me-3">
                            <i class="bi bi-book fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0" id="totalCourses">0</h3>
                            <p class="text-muted mb-0">Enrolled Courses</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card d-flex align-items-center">
                        <div class="icon-box bg-success-subtle text-success p-3 rounded-circle me-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0" id="completedCourses">0</h3>
                            <p class="text-muted mb-0">Completed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card d-flex align-items-center">
                        <div class="icon-box bg-warning-subtle text-warning p-3 rounded-circle me-3">
                            <i class="bi bi-trophy fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0" id="certificates">0</h3>
                            <p class="text-muted mb-0">Certificates</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses Grid -->
            <h3 class="fw-bold mb-4">My Courses</h3>

            <div id="loading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <div id="enrolledCoursesGrid" class="row g-4">
                <!-- Courses injected via JS -->
            </div>

            <div id="emptyState" class="text-center py-5" style="display: none;">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 200px; opacity: 0.6;">
                <h4 class="mt-3">No courses yet</h4>
                <p class="text-muted">Explore our catalog and start learning today!</p>
                <a href="courses.php" class="btn btn-primary mt-2">Browse Courses</a>
            </div>

        </div>
    </section>
</main>

<?php include $path_to_root . 'includes/footer.php'; ?>