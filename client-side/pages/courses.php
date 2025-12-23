<?php
session_start();
require_once __DIR__ . '/../../server-side/core/Csrf.php';
$csrf_token = Csrf::getToken();

$path_to_root = '../';
$page_title = 'All Courses - Elimu Space';
$current_page = 'courses';
$extra_css = '<link rel="stylesheet" href="' . $path_to_root . 'assets/css/courses.css">';
$extra_scripts = '<script src="' . $path_to_root . 'assets/js/all-courses.js"></script>';

include $path_to_root . 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="container">
            <h1>Explore All Courses</h1>
            <p class="lead">Skill up. Transform your career. Learn from anywhere.</p>
        </div>
    </section>

    <!-- Filters Section -->
    <div class="container">
        <div class="filters-bar">
            <div class="filters-grid">
                <div class="search-box">
                    <input type="text" id="searchInput" class="form-control"
                        placeholder="Search for a skill or course...">
                </div>
                <div class="category-filter">
                    <select id="categorySelect" class="form-control">
                        <option value="all">All Categories</option>
                        <option value="Development">Development</option>
                        <option value="Design">Design</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Business">Business</option>
                    </select>
                </div>
                <div class="sort-filter">
                    <select id="sortSelect" class="form-control">
                        <option value="popular">Most Popular</option>
                        <option value="newest">Newest</option>
                        <option value="rating">Highest Rated</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="course-tabs">
            <button class="tab-btn active" data-filter="all">All Courses</button>
            <button class="tab-btn" data-filter="popular">Popular Courses</button>
            <button class="tab-btn" data-filter="free">Free Courses</button>
        </div>

        <!-- Courses Grid -->
        <div id="coursesGrid" class="grid grid-3">
            <!-- Courses will be injected here by JS -->
        </div>

        <div id="loading" class="text-center" style="padding: 4rem; display: none;">
            <p>Loading courses...</p>
        </div>

        <div id="noResults" class="text-center" style="padding: 4rem; display: none;">
            <h3>No courses found</h3>
            <p>Try adjusting your search or filters.</p>
        </div>
    </div>
</main>

<?php include $path_to_root . 'includes/footer.php'; ?>