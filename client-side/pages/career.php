<?php
session_start();
require_once __DIR__ . '/../../server-side/core/Csrf.php';
$csrf_token = Csrf::getToken();

$path_to_root = '../';
$page_title = 'Career Pathways - Elimu Space';
$current_page = 'career';
$extra_css = '<link rel="stylesheet" href="' . $path_to_root . 'assets/css/career.css">';
$extra_scripts = '<script src="' . $path_to_root . 'assets/js/career.js"></script>';

include $path_to_root . 'includes/header.php';
?>

<main>
    <!-- 1. Upgrade Hero Section -->
    <!-- 1. Upgrade Hero Section -->
    <section class="career-hero-v2">
        <!-- Background & Overlay -->
        <div class="hero-bg-wrapper">
            <img src="<?php echo $path_to_root; ?>assets/img/logo/banner/mask_group.png" alt="Background" class="hero-bg-img">
            <div class="hero-overlay"></div>
            <div class="hero-bottom-fade"></div>
        </div>

        <!-- Floating Particles (Anti-Gravity) -->
        <div class="hero-particles">
            <div class="h-particle p1"><i class="bi bi-code-slash"></i></div>
            <div class="h-particle p2"><i class="bi bi-palette"></i></div>
            <div class="h-particle p3"><i class="bi bi-graph-up"></i></div>
            <div class="h-particle p4"><i class="bi bi-shield-lock"></i></div>
        </div>

        <div class="container hero-content-v2">
            <!-- Typography -->
            <div class="text-center-layout">
                <h1 class="hero-title-v2">Shape Your Future With a <span class="highlight">Guided Career
                        Pathway</span></h1>
                <p class="hero-subtitle-v2">Achieve your dream profession with clear, job-ready learning tracks
                    designed for real-world success.</p>
            </div>

            <!-- CTAs -->
            <div class="hero-actions-v2">
                <a href="#pathways-list" class="btn-glass primary-glass">Browse Pathways</a>
                <a href="#career-outlook" class="btn-glass secondary-glass">Careers in Demand</a>
            </div>

            <!-- Search Bar -->
            <div class="hero-search-wrapper">
                <div class="glass-search-bar">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" placeholder="What career do you want to pursue?" aria-label="Search Careers">
                </div>
            </div>

            <!-- Quick Tags -->
            <div class="hero-tags-wrapper">
                <span class="p-tag disabled-link">Popular:</span>
                <a href="#technology" class="glass-pill"><i class="bi bi-laptop"></i> Software Development</a>
                <a href="#creative" class="glass-pill"><i class="bi bi-vector-pen"></i> UI/UX Design</a>
                <a href="#data" class="glass-pill"><i class="bi bi-bar-chart-fill"></i> Data Analytics</a>
                <a href="#security" class="glass-pill"><i class="bi bi-shield-check"></i> Cybersecurity</a>
                <a href="#business" class="glass-pill"><i class="bi bi-megaphone"></i> Marketing</a>
            </div>
        </div>

        <!-- Stats Strip -->
        <div class="hero-stats-strip">
            <div class="container">
                <div class="stats-glass-bar">
                    <div class="h-stat">
                        <i class="bi bi-journal-album"></i>
                        <span><strong>120+</strong> Career Pathways</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="h-stat">
                        <i class="bi bi-people-fill"></i>
                        <span><strong>5,000+</strong> Learners</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="h-stat">
                        <i class="bi bi-star-fill"></i>
                        <span><strong>90%</strong> Satisfaction Rate</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="h-stat">
                        <i class="bi bi-briefcase-fill"></i>
                        <span><strong>Market-Relevant</strong> Skills</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Overview Section -->
    <section class="career-overview section-light">
        <div class="container text-center">
            <div class="overview-box">
                <h2>Your Roadmap to Success</h2>
                <p>Career Pathways are expertly curated sequences of courses, hands-on projects, and mentorship
                    designed to guide you from zero experience to being hired by top companies. Stop guessing what
                    to learn next—follow the path.</p>
            </div>
        </div>
    </section>

    <!-- 3 & 4. Categories & Featured Grid -->
    <section id="pathways-list" class="career-explorer section">
        <div class="container">
            <div class="section-header center-header">
                <h2>Explore Pathways</h2>
            </div>

            <!-- Filters -->
            <div class="career-tabs-wrapper">
                <div class="career-tabs" id="category-filters">
                    <button class="tab-btn active" data-filter="all">All</button>
                    <button class="tab-btn" data-filter="technology">Technology</button>
                    <button class="tab-btn" data-filter="business">Business</button>
                    <button class="tab-btn" data-filter="creative">Creative</button>
                    <button class="tab-btn" data-filter="data">Data & Analytics</button>
                    <button class="tab-btn" data-filter="personal">Personal Dev</button>
                </div>
            </div>

            <!-- Pathways Grid -->
            <div id="pathways-grid" class="pathways-grid grid-3">
                <!-- Dynamic Content -->
            </div>
        </div>
    </section>

    <!-- 5. Interactive Roadmap Section -->
    <section class="roadmap-section section-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Your Learning Journey</h2>
            </div>
            <div class="roadmap-timeline">
                <div class="roadmap-node">
                    <div class="node-circle">1</div>
                    <h4>Fundamentals</h4>
                    <p>Learn core concepts</p>
                </div>
                <div class="roadmap-node">
                    <div class="node-circle">2</div>
                    <h4>Intermediate Skills</h4>
                    <p>Deepen your knowledge</p>
                </div>
                <div class="roadmap-node">
                    <div class="node-circle">3</div>
                    <h4>Real Projects</h4>
                    <p>Build a portfolio</p>
                </div>
                <div class="roadmap-node">
                    <div class="node-circle">4</div>
                    <h4>Certification</h4>
                    <p>Earn your verified badge</p>
                </div>
                <div class="roadmap-node active-glow">
                    <div class="node-circle">5</div>
                    <h4>Get Hired</h4>
                    <p>Interview prep & jobs</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Career Outlook -->
    <section class="career-outlook section-light">
        <div class="container">
            <div class="outlook-layout">
                <div class="outlook-text">
                    <h2>Career Outlook</h2>
                    <p>The tech industry is growing faster than ever. Investing in these skills pays off with higher
                        salaries and future-proof career stability.</p>
                </div>
                <div class="outlook-stats">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
                        <h3>$60k - $120k</h3>
                        <p>Average Salary Range</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <h3>+22% Growth</h3>
                        <p>Annual Job Demand</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Course Bundles (Dynamic - Sample) -->
    <section class="course-bundles section">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Curriculum Sneak Peek</h2>
            </div>
            <div class="grid grid-3" id="bundles-grid">
                <!-- Example reused Main Course Cards -->
                <div class="card course-card">
                    <div class="card-img-top">
                        <img src="https://images.unsplash.com/photo-1587620962725-abab7fe55159?ixlib=rb-4.0.3&w=800&q=80"
                            alt="React">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">React Fundamentals</h3>
                        <p class="card-text">Part of the <strong>Full-Stack Pathway</strong></p>
                        <div class="card-footer">
                            <span><i class="bi bi-bar-chart"></i> Beginner</span>
                            <a href="#" class="btn-text">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="card course-card">
                    <div class="card-img-top">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&w=800&q=80"
                            alt="Data">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Python for Data Science</h3>
                        <p class="card-text">Part of the <strong>Data Science Pathway</strong></p>
                        <div class="card-footer">
                            <span><i class="bi bi-bar-chart"></i> Beginner</span>
                            <a href="#" class="btn-text">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="card course-card">
                    <div class="card-img-top">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&w=800&q=80"
                            alt="UX">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">UX Research Methods</h3>
                        <p class="card-text">Part of the <strong>UX Design Pathway</strong></p>
                        <div class="card-footer">
                            <span><i class="bi bi-bar-chart"></i> Intermediate</span>
                            <a href="#" class="btn-text">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- 8. Tools & Technologies -->
    <section class="tools-section section-light">
        <div class="container text-center">
            <h2 class="mb-4">Tools You Will Master</h2>
            <div class="tools-grid">
                <div class="tool-item"><i class="bi bi-github"></i> Git</div>
                <div class="tool-item"><i class="bi bi-code-square"></i> VS Code</div>
                <div class="tool-item"><i class="bi bi-flower1"></i> React</div>
                <div class="tool-item"><i class="bi bi-database"></i> SQL</div>
                <div class="tool-item"><i class="bi bi-box-seam"></i> Docker</div>
                <div class="tool-item"><i class="bi bi-bezier"></i> Figma</div>
                <div class="tool-item"><i class="bi bi-filetype-py"></i> Python</div>
            </div>
        </div>
    </section>

    <!-- 9. Testimonials -->
    <section class="testimonials-section section">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Student Success Stories</h2>
            </div>
            <div class="grid grid-3">
                <div class="testimonial-card">
                    <div class="t-header">
                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                            alt="User">
                        <div>
                            <h4>Sarah K.</h4>
                            <span>Full-Stack Dev</span>
                        </div>
                    </div>
                    <p class="t-quote">"I went from zero coding knowledge to a hired junior developer in 6 months
                        using the Full-Stack pathway. The roadmap kept me on track."</p>
                </div>
                <div class="testimonial-card">
                    <div class="t-header">
                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                            alt="User">
                        <div>
                            <h4>David M.</h4>
                            <span>Data Scientist</span>
                        </div>
                    </div>
                    <p class="t-quote">"The projects were challenging but real. Employers loved seeing my portfolio,
                        which I built directly from the coursework."</p>
                </div>
                <div class="testimonial-card">
                    <div class="t-header">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                            alt="User">
                        <div>
                            <h4>Grace A.</h4>
                            <span>UX Designer</span>
                        </div>
                    </div>
                    <p class="t-quote">"Structured, clear, and practical. The UX/UI pathway didn't just teach me
                        theory, it taught me how to work in a real design team."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. FAQ -->
    <section class="faq-section section-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="faq-container">
                <div class="faq-item">
                    <button class="faq-toggle">How long does a pathway take? <i
                            class="bi bi-chevron-down"></i></button>
                    <div class="faq-content">
                        <p>Most pathways are designed to be completed in 4-6 months if you dedicate 10-15 hours per
                            week. However, learning is self-paced.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-toggle">Do I get a certificate? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-content">
                        <p>Yes! Upon completing all courses and the capstone project in a pathway, you receive a
                            verified industry-recognized certificate.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-toggle">Is it beginner-friendly? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-content">
                        <p>Absolutely. Our pathways start with foundational modules assuming no prior experience and
                            gradually build up to advanced topics.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-toggle">How do I access career support? <i
                            class="bi bi-chevron-down"></i></button>
                    <div class="faq-content">
                        <p>All pathway students get access to our career discord, monthly mentor sessions, and
                            resume review workshops.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. CTA Banner -->
    <section class="cta-banner">
        <div class="container text-center">
            <h2>Start your career transformation today.</h2>
            <a href="#pathways-list" class="btn btn-primary btn-lg">Explore Pathways</a>
        </div>
    </section>

    <!-- Detail Layout (Preserved but hidden initially, populated via JS) -->

</main>

<?php include $path_to_root . 'includes/footer.php'; ?>