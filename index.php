<?php
session_start();
require_once __DIR__ . '/server-side/core/Csrf.php';
$csrf_token = Csrf::getToken();
$path_to_root = 'client-side/';
$page_title = 'Elimu Space - Learn Without Limits';
$current_page = 'home';
$body_class = 'home-page';
$extra_css = '
    <link rel="stylesheet" href="' . $path_to_root . 'assets/css/hero.css">
    <link rel="stylesheet" href="' . $path_to_root . 'assets/css/floating-buttons.css">
';
$extra_scripts = '
    <script src="' . $path_to_root . 'assets/js/studentSpotlight.js"></script>
    <script src="' . $path_to_root . 'assets/js/home.js"></script>
    <script src="' . $path_to_root . 'assets/js/three-layer.js" defer></script>
    <script src="' . $path_to_root . 'assets/js/hero-orbits.js" defer></script>
    <script src="' . $path_to_root . 'assets/js/vanta-init.js" defer></script>
';

include 'client-side/includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <!-- Hero Section (Orbit System) -->
    <!-- Hero Section (Orbit System) -->
    <section id="hero" class="hero-section" aria-label="Elimu Space hero">
        <div id="vanta-bg" class="vanta-bg" aria-hidden="true"></div>
        <canvas id="three-layer" class="three-canvas" aria-hidden="true"></canvas>

        <div class="container hero-container">
            <div class="hero-visual-col">
                <div class="orbit-system" role="application" aria-roledescription="interactive career orbits">
                    <div class="sun">
                        <img src="<?php echo $path_to_root; ?>assets/img/logo/favicon.ico.png" alt="Elimu Space logo" id="elimu-logo" />
                    </div>

                    <div class="orbit orbit--1">
                        <button class="planet" data-key="business" aria-label="Business" title="Business">
                            <i class="bi bi-briefcase-fill" style="color: rgb(255, 60, 0)"></i>
                        </button>
                    </div>
                    <div class="orbit orbit--2">
                        <button class="planet" data-key="entrepreneurship" aria-label="Entrepreneurship"
                            title="Entrepreneurship">
                            <i class="bi bi-lightbulb-fill" style="color: rgb(255, 60, 0)"></i>
                        </button>
                    </div>
                    <div class="orbit orbit--3">
                        <button class="planet" data-key="market" aria-label="Market" title="Market">
                            <i class="bi bi-currency-bitcoin" style="color: rgb(255, 60, 0)"></i>
                        </button>
                    </div>
                    <div class="orbit orbit--4">
                        <button class="planet" data-key="technology" aria-label="Technology" title="Technology">
                            <i class="bi bi-laptop-fill" style="color: rgb(255, 60, 0)"></i>
                        </button>
                    </div>
                    <div class="orbit orbit--5">
                        <button class="planet" data-key="health" aria-label="Health" title="Health">
                            <i class="bi bi-heart-pulse-fill" style="color: rgb(255, 60, 0)"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="hero-text-col">
                <p class="hero-lead">Learn industry-relevant skills, get verified assessments, and access real
                    <span style="color: orangered">career opportunities.</span>
                </p>
                <a href="#" class="btn btn-primary btn-pulse">Get Started</a>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills-section" id="skills">
        <div class="container">
            <div class="skills-grid">
                <!-- Left Column: Text Block -->
                <div class="skills-text">
                    <h2 class="skills-title">Learn essential career and life skills</h2>
                    <p class="skills-subtitle">Elimu Space helps you build in-demand skills fast and advance your
                        career in a changing job market.</p>
                </div>

                <!-- Right Column: Card Grid -->
                <div class="skills-cards-grid">
                    <!-- Card 1: Generative AI -->
                    <div class="skill-card">
                        <div class="skill-card-img">
                            <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Generative AI">
                        </div>
                        <div class="skill-card-body">
                            <div class="skill-badge">
                                <i class="bi bi-people"></i> 1.7M+
                            </div>
                            <h3 class="skill-card-title">Generative AI</h3>
                            <div class="skill-card-footer">
                                <i class="bi bi-arrow-right skill-arrow"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: IT Certifications -->
                    <div class="skill-card">
                        <div class="skill-card-img">
                            <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="IT Certifications">
                        </div>
                        <div class="skill-card-body">
                            <div class="skill-badge">
                                <i class="bi bi-people"></i> 14M+
                            </div>
                            <h3 class="skill-card-title">IT Certifications</h3>
                            <div class="skill-card-footer">
                                <i class="bi bi-arrow-right skill-arrow"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Data Science -->
                    <div class="skill-card">
                        <div class="skill-card-img">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Data Science">
                        </div>
                        <div class="skill-card-body">
                            <div class="skill-badge">
                                <i class="bi bi-people"></i> 8.1M+
                            </div>
                            <h3 class="skill-card-title">Data Science</h3>
                            <div class="skill-card-footer">
                                <i class="bi bi-arrow-right skill-arrow"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses -->
    <section class="courses" id="courses">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Popular Courses</h2>
                <p class="section-subtitle">Start learning from our most in-demand programs.</p>
            </div>

            <div class="grid grid-3">
                <!-- Course 1 -->
                <div class="card course-card">
                    <div class="course-img">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Digital Marketing">
                    </div>
                    <div class="course-content">
                        <h3>Digital Marketing Mastery</h3>
                        <p>Master SEO, social media, and content marketing strategies to grow any business online.
                        </p>
                        <div class="course-meta">
                            <span><i class="bi bi-clock"></i> 4 Weeks</span>
                            <a href="#" class="btn-link">View Course <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Course 2 -->
                <div class="card course-card">
                    <div class="course-img">
                        <img src="https://images.unsplash.com/photo-1587620962725-abab7fe55159?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Web Development">
                    </div>
                    <div class="course-content">
                        <h3>Full-Stack Web Dev</h3>
                        <p>Build modern websites from scratch using HTML, CSS, JavaScript, and React.</p>
                        <div class="course-meta">
                            <span><i class="bi bi-clock"></i> 12 Weeks</span>
                            <a href="#" class="btn-link">View Course <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Course 3 -->
                <div class="card course-card">
                    <div class="course-img">
                        <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Data Science">
                    </div>
                    <div class="course-content">
                        <h3>Data Analysis Basics</h3>
                        <p>Learn to interpret data, create visualizations, and make data-driven decisions.</p>
                        <div class="course-meta">
                            <span><i class="bi bi-clock"></i> 8 Weeks</span>
                            <a href="#" class="btn-link">View Course <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center" style="margin-top: 3rem;">
                <a href="#" class="btn btn-primary">View All Courses</a>
            </div>
        </div>
    </section>

    <!-- Mesh Skills Section -->
    <section class="mesh-skills-section" id="mesh-skills">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Skills to Transform Your Career and Life</h2>
                <p class="section-subtitle">Explore trending skills curated to boost your career and personal
                    growth.</p>
            </div>

            <div class="mesh-grid">
                <!-- Skill 1 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-robot"></i>
                    </div>
                    <h3 class="mesh-title">Artificial Intelligence</h3>
                    <p class="mesh-desc">Master AI tools and concepts to future-proof your career.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 2 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-code-square"></i>
                    </div>
                    <h3 class="mesh-title">Web Development</h3>
                    <p class="mesh-desc">Build modern, responsive websites and applications.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 3 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h3 class="mesh-title">Data Science</h3>
                    <p class="mesh-desc">Analyze data to drive business decisions and strategy.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 4 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-megaphone"></i>
                    </div>
                    <h3 class="mesh-title">Digital Marketing</h3>
                    <p class="mesh-desc">Reach audiences and grow brands in the digital space.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 5 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-palette"></i>
                    </div>
                    <h3 class="mesh-title">UX/UI Design</h3>
                    <p class="mesh-desc">Create intuitive and beautiful user experiences.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 6 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h3 class="mesh-title">Business Strategy</h3>
                    <p class="mesh-desc">Lead teams and drive organizational success.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 7 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-cloud"></i>
                    </div>
                    <h3 class="mesh-title">Cloud Computing</h3>
                    <p class="mesh-desc">Architect scalable solutions on AWS, Azure, and Google Cloud.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Skill 8 -->
                <div class="mesh-card">
                    <div class="mesh-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h3 class="mesh-title">Cybersecurity</h3>
                    <p class="mesh-desc">Protect systems and networks from digital attacks.</p>
                    <a href="#" class="mesh-link">Explore Courses <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Career Pathways -->
    <section class="career-pathways" id="career-pathways">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Explore Your Career Pathways</h2>
                <p class="section-subtitle">Discover the fields you can grow in with Elimu Space. Click a path to
                    learn more.</p>
            </div>

            <div class="grid grid-auto">
                <!-- Path 1 -->
                <div class="pathway-card">
                    <div class="icon-box">
                        <i class="bi bi-code-slash"></i>
                    </div>
                    <h3>Software Dev</h3>
                    <p>Build apps & websites.</p>
                    <span class="learn-more">Learn more <i class="bi bi-arrow-right"></i></span>
                </div>

                <!-- Path 2 -->
                <div class="pathway-card">
                    <div class="icon-box">
                        <i class="bi bi-megaphone"></i>
                    </div>
                    <h3>Digital Marketing</h3>
                    <p>Grow brands online.</p>
                    <span class="learn-more">Learn more <i class="bi bi-arrow-right"></i></span>
                </div>

                <!-- Path 3 -->
                <div class="pathway-card">
                    <div class="icon-box">
                        <i class="bi bi-palette"></i>
                    </div>
                    <h3>Graphic Design</h3>
                    <p>Create visual content.</p>
                    <span class="learn-more">Learn more <i class="bi bi-arrow-right"></i></span>
                </div>

                <!-- Path 4 -->
                <div class="pathway-card">
                    <div class="icon-box">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <h3>Data Analysis</h3>
                    <p>Interpret complex data.</p>
                    <span class="learn-more">Learn more <i class="bi bi-arrow-right"></i></span>
                </div>

                <!-- Path 5 -->
                <div class="pathway-card">
                    <div class="icon-box">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <h3>Content Creation</h3>
                    <p>Video & audio production.</p>
                    <span class="learn-more">Learn more <i class="bi bi-arrow-right"></i></span>
                </div>

                <!-- Path 6 -->
                <div class="pathway-card">
                    <div class="icon-box">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h3>Business Skills</h3>
                    <p>Management & strategy.</p>
                    <span class="learn-more">Learn more <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title text-white">How It Works</h2>
                <p class="section-subtitle text-white">Start your learning journey in 3 simple steps.</p>
            </div>

            <div class="grid grid-3">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h3>Choose a Course</h3>
                    <p>Browse our catalog and select a skill you want to master.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="bi bi-play-circle"></i>
                    </div>
                    <h3>Learn Anytime</h3>
                    <p>Access lessons on your schedule, even with low data.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h3>Grow Your Career</h3>
                    <p>Apply your new skills to get hired or start a business.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Spotlight Section -->
    <section class="student-spotlight" id="student-spotlight">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Student Spotlight</h2>
                <p class="section-subtitle">Real stories from learners growing their skills with Elimu Space.</p>
            </div>

            <div class="spotlight-container">
                <div class="spotlight-slider">
                    <!-- Slide 1 -->
                    <div class="spotlight-slide active">
                        <div class="student-image-wrapper">
                            <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Sarah K." class="student-img">
                        </div>
                        <div class="student-content">
                            <i class="bi bi-quote quote-icon"></i>
                            <h3 class="student-quote">"Elimu Space gave me the practical skills I needed to switch
                                careers. I went from admin to a Junior Dev in 6 months!"</h3>
                            <div class="student-info">
                                <h4>Sarah K.</h4>
                                <p>Full-Stack Web Development Graduate</p>
                            </div>
                            <div class="achievements">
                                <div class="achievement-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Completed 5 Courses</span>
                                </div>
                                <div class="achievement-item">
                                    <i class="bi bi-briefcase-fill"></i>
                                    <span>Landed Tech Job</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="spotlight-slide">
                        <div class="student-image-wrapper">
                            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="David M." class="student-img">
                        </div>
                        <div class="student-content">
                            <i class="bi bi-quote quote-icon"></i>
                            <h3 class="student-quote">"The Data Science path is incredible. The projects are
                                real-world, which helped me build a portfolio that employers loved."</h3>
                            <div class="student-info">
                                <h4>David M.</h4>
                                <p>Data Science Specialist</p>
                            </div>
                            <div class="achievements">
                                <div class="achievement-item">
                                    <i class="bi bi-trophy-fill"></i>
                                    <span>Top 10% in Class</span>
                                </div>
                                <div class="achievement-item">
                                    <i class="bi bi-graph-up-arrow"></i>
                                    <span>Promoted at Work</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="spotlight-slide">
                        <div class="student-image-wrapper">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Grace A." class="student-img">
                        </div>
                        <div class="student-content">
                            <i class="bi bi-quote quote-icon"></i>
                            <h3 class="student-quote">"I started my own digital marketing agency after taking the
                                courses here. The business skills module was a game changer."</h3>
                            <div class="student-info">
                                <h4>Grace A.</h4>
                                <p>Digital Marketing Entrepreneur</p>
                            </div>
                            <div class="achievements">
                                <div class="achievement-item">
                                    <i class="bi bi-building-fill"></i>
                                    <span>Started Business</span>
                                </div>
                                <div class="achievement-item">
                                    <i class="bi bi-people-fill"></i>
                                    <span>Hired 3 Employees</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slider-controls">
                    <button class="control-btn prev-btn"><i class="bi bi-arrow-left"></i></button>
                    <button class="control-btn next-btn"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Floating Action Buttons (Home Page Only) -->
<!-- WhatsApp Floating Button -->
<a href="https://wa.me/255752607104" class="floating-btn floating-whatsapp" target="_blank" rel="noopener noreferrer"
    aria-label="Contact us on WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Enroll Now Floating Button -->
<a href="<?php echo $path_to_root; ?>auth/register.php" class="floating-btn floating-enroll" aria-label="Enroll Now">
    <span>Enroll Now</span>
    <i class="bi bi-arrow-right-circle"></i>
</a>

<?php include 'client-side/includes/footer.php'; ?>