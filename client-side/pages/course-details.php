<?php
session_start();
require_once __DIR__ . '/../../server-side/core/Csrf.php';
$csrf_token = Csrf::getToken();

$path_to_root = '../';
$page_title = 'Course Details - Elimu Space';
$current_page = 'courses';
$extra_css = '
    <link rel="stylesheet" href="' . $path_to_root . 'assets/css/courses.css">
    <link rel="stylesheet" href="' . $path_to_root . 'assets/css/course-details-enhanced.css">
';
$extra_scripts = '<script src="' . $path_to_root . 'assets/js/course-details-enhanced.js"></script>';

include $path_to_root . 'includes/header.php';
?>

<!-- Sticky Enroll Bar -->
<div class="sticky-enroll-bar" id="stickyBar">
    <div class="container">
        <div class="sticky-bar-content">
            <div class="sticky-course-info">
                <h3 id="stickyTitle">Course Title</h3>
                <div class="sticky-meta">
                    <span><i class="bi bi-signal"></i> <span id="stickyLevel">Level</span></span>
                    <span><i class="bi bi-clock"></i> <span id="stickyDuration">Duration</span></span>
                    <span class="sticky-price" id="stickyPrice">Free</span>
                </div>
            </div>
            <button class="btn btn-primary sticky-enroll-btn">Enroll Now</button>
        </div>
    </div>
</div>

<main id="mainContent" style="min-height: 80vh;">
    <!-- Loading State -->
    <div id="loading" class="text-center" style="padding: 4rem;">
        <p>Loading course details...</p>
    </div>

    <!-- Error State -->
    <div id="errorState" style="text-align: center; display: none; padding: 4rem;">
        <h2>Course Not Found</h2>
        <p>The course you are looking for does not exist or has been removed.</p>
        <a href="<?php echo $path_to_root; ?>pages/courses.php" class="btn btn-primary">Back to All Courses</a>
    </div>

    <!-- Course Header -->
    <section class="course-hero" id="courseHero" style="display: none;">
        <div class="container">
            <div class="course-hero-content">
                <div class="course-hero-left">
                    <div class="course-meta-tags">
                        <span id="courseCategory">Category</span>
                        <span id="courseLevel">Level</span>
                    </div>
                    <h1 id="courseTitle">Course Title</h1>
                    <p class="course-subtitle" id="courseSubtitle">Course subtitle</p>

                    <div class="course-stats">
                        <div class="stat-item">
                            <i class="bi bi-star-fill"></i>
                            <span><strong id="courseRating">4.8</strong> (<span id="reviewCount">1,247</span>
                                reviews)</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-people-fill"></i>
                            <span><strong id="studentsEnrolled">12,500</strong> students</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-clock"></i>
                            <span id="courseDuration">8 weeks</span>
                        </div>
                    </div>

                    <div class="instructor-mini" id="instructorMini">
                        <img src="" alt="Instructor" class="instructor-mini-avatar" id="instructorMiniAvatar">
                        <div>
                            <p class="instructor-mini-label">Created by</p>
                            <p class="instructor-mini-name" id="instructorMiniName">Instructor Name</p>
                        </div>
                    </div>

                    <div class="course-actions">
                        <button class="btn btn-primary btn-lg" id="enrollButton" onclick="" method="post">
                            <i class="bi bi-play-circle"></i> <a href="login.php">Enroll Now</a>
                        </button>
                        <button class="btn btn-outline btn-lg">
                            <i class="bi bi-heart"></i> <a href="login.php">Add to Wishlist</a>
                        </button>
                    </div>
                </div>

                <div class="course-hero-right">
                    <div class="course-preview-card">
                        <img id="courseImage" src="" alt="Course Preview">
                        <div class="play-overlay">
                            <i class="bi bi-play-circle-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="course-main" id="detailsSection" style="display: none;">
        <div class="container">
            <div class="course-content-grid">
                <!-- Left Column -->
                <div class="left-col">
                    <!-- What You Will Learn -->
                    <div class="section-block">
                        <h2><i class="bi bi-lightbulb"></i> What You Will Learn</h2>
                        <ul id="learnList" class="learning-list">
                            <!-- Injected by JS -->
                        </ul>
                    </div>

                    <!-- Course Curriculum -->
                    <div class="section-block">
                        <h2><i class="bi bi-list-check"></i> Course Curriculum</h2>
                        <div id="curriculumList" class="curriculum-accordion">
                            <!-- Injected by JS -->
                        </div>
                    </div>

                    <!-- Requirements -->
                    <div class="section-block">
                        <h2><i class="bi bi-clipboard-check"></i> Requirements</h2>
                        <ul id="requirementsList" class="requirements-list">
                            <!-- Injected by JS -->
                        </ul>
                    </div>

                    <!-- Description -->
                    <div class="section-block">
                        <h2><i class="bi bi-info-circle"></i> About This Course</h2>
                        <p id="courseLongDesc" class="course-description">Course description goes here.</p>
                    </div>

                    <!-- Who This Course Is For -->
                    <div class="section-block">
                        <h2><i class="bi bi-people"></i> Who This Course Is For</h2>
                        <ul id="targetAudienceList" class="target-audience-list">
                            <!-- Injected by JS -->
                        </ul>
                    </div>

                    <!-- Instructor -->
                    <div class="section-block instructor-panel" id="instructorPanel">
                        <h2><i class="bi bi-person-circle"></i> Your Instructor</h2>
                        <div class="instructor-card">
                            <div class="instructor-header">
                                <img src="" alt="Instructor" class="instructor-avatar" id="instructorAvatar">
                                <div class="instructor-info">
                                    <h3 id="instructorName">Instructor Name</h3>
                                    <p id="instructorTitle">Title</p>
                                    <div class="instructor-social" id="instructorSocial">
                                        <!-- Injected by JS -->
                                    </div>
                                </div>
                            </div>
                            <p id="instructorBio" class="instructor-bio">Bio goes here.</p>
                            <div class="instructor-stats">
                                <div class="instructor-stat">
                                    <i class="bi bi-star-fill"></i>
                                    <div>
                                        <strong id="instructorRating">4.9</strong>
                                        <span>Instructor Rating</span>
                                    </div>
                                </div>
                                <div class="instructor-stat">
                                    <i class="bi bi-people-fill"></i>
                                    <div>
                                        <strong id="instructorStudents">45,000</strong>
                                        <span>Students</span>
                                    </div>
                                </div>
                                <div class="instructor-stat">
                                    <i class="bi bi-book-fill"></i>
                                    <div>
                                        <strong id="instructorCourses">8</strong>
                                        <span>Courses</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div class="section-block">
                        <h2><i class="bi bi-star"></i> Student Reviews</h2>
                        <div class="reviews-summary">
                            <div class="reviews-overview">
                                <div class="average-rating">
                                    <h3 id="avgRating">4.8</h3>
                                    <div class="stars" id="avgStars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </div>
                                    <p id="totalReviews">1,247 reviews</p>
                                </div>
                            </div>
                        </div>
                        <div id="reviewsList" class="reviews-list">
                            <!-- Injected by JS -->
                        </div>
                    </div>
                </div>

                <!-- Right Column (Sidebar) -->
                <div class="right-col course-sidebar">
                    <div class="enroll-card">
                        <div class="price-tag" id="coursePrice">Free</div>
                        <button class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">
                            <i class="bi bi-play-circle"></i> Enroll Now
                        </button>
                        <button class="btn btn-outline" style="width: 100%; margin-bottom: 1rem;">
                            <i class="bi bi-heart"></i> Add to Wishlist
                        </button>
                        <p class="text-center text-muted" style="font-size: 0.9rem;">30-Day Money-Back Guarantee</p>

                        <div class="course-includes">
                            <h4>This course includes:</h4>
                            <ul class="includes-list" id="includesList">
                                <!-- Injected by JS -->
                            </ul>
                        </div>

                        <ul class="sidebar-list">
                            <li><strong>Language</strong> <span id="sidebarLanguage">English</span></li>
                            <li><strong>Last Updated</strong> <span id="sidebarUpdated">December 2024</span></li>
                            <li><strong>Certificate</strong> <span>Yes</span></li>
                            <li><strong>Access</strong> <span>Lifetime</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include $path_to_root . 'includes/footer.php'; ?>