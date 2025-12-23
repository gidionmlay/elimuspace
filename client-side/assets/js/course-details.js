document.addEventListener('DOMContentLoaded', () => {
    // Elements
    const ids = {
        loading: document.getElementById('loading'),
        error: document.getElementById('errorState'),
        content: document.getElementById('courseContent'),
        detailsSection: document.getElementById('detailsSection'),
        title: document.getElementById('courseTitle'),
        category: document.getElementById('courseCategory'),
        level: document.getElementById('courseLevel'),
        rating: document.getElementById('courseRating'),
        lessons: document.getElementById('courseLessons'),
        duration: document.getElementById('courseDuration'),
        image: document.getElementById('courseImage'),
        longDesc: document.getElementById('courseLongDesc'),
        learnList: document.getElementById('learnList'),
        curriculumList: document.getElementById('curriculumList'),
        price: document.getElementById('coursePrice')
    };

    // Helper: Get Query Param
    function getCourseId() {
        const params = new URLSearchParams(window.location.search);
        return params.get('id');
    }

    // Fetch and Render
    async function fetchCourseDetails() {
        const urlParams = new URLSearchParams(window.location.search);
        const courseId = urlParams.get('id');

        if (!courseId) {
            showError('No course specified.');
            return;
        }

        try {
            // New API Endpoint
            const response = await fetch(`/elimuspace/server-side/api/courses.php?id=${courseId}`);
            const result = await response.json();

            if (!result.success) {
                showError(result.message || 'Course not found.');
                return;
            }

            const course = result.data;

            // Normalize data if DB fields differ from JSON used previously
            // Ensure lessons exists
            if (!course.lessons) course.lessons = [];

            displayCourseDetails(course);

            // Setup Enroll Button
            const enrollBtn = document.querySelector('.sticky-enroll-btn');
            if (enrollBtn) {
                enrollBtn.addEventListener('click', () => enrollInCourse(courseId));
            }

        } catch (error) {
            console.error('Error fetching details:', error);
            showError('Failed to load course details.');
        }
    }

    async function enrollInCourse(courseId) {
        const btn = document.querySelector('.sticky-enroll-btn');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Enrolling...';

        try {
            const formData = new FormData();
            formData.append('course_id', courseId);

            // Need CSRF token here. It should be in meta tag if head-section included it.
            // If header.php wasn't fully refactored to include it on ALL pages, we might miss it.
            // But we can check.
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const token = csrfMeta ? csrfMeta.getAttribute('content') : '';

            const response = await fetch('/elimuspace/server-side/api/enroll.php', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert('Successfully enrolled!');
                window.location.href = 'dashboard.php';
            } else {
                if (result.message.includes('Unauthorized')) {
                    alert('Please login to enroll.');
                    window.location.href = '../auth/login.php';
                } else {
                    alert('Enrollment failed: ' + result.message);
                }
            }
        } catch (error) {
            console.error('Enroll error:', error);
            alert('An error occurred.');
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
        }
    }

    function displayCourseDetails(course) {
        // Hide loading
        ids.loading.style.display = 'none';
        ids.content.style.display = 'block';
        ids.detailsSection.style.display = 'block';

        // Header Data
        ids.title.textContent = course.title;
        ids.category.textContent = course.category;
        ids.level.textContent = course.level;
        ids.rating.textContent = course.rating;
        ids.lessons.textContent = `${course.lessons} Lessons`;
        ids.duration.textContent = course.duration;

        // Main Content
        ids.image.src = course.image;
        ids.image.alt = course.title;
        ids.longDesc.textContent = course.long_desc;
        ids.price.textContent = course.price;

        // What you learn list
        ids.learnList.innerHTML = course.what_you_learn.map(item => `
            <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>${item}</span>
            </li>
        `).join('');

        // Curriculum
        if (course.modules && course.modules.length > 0) {
            ids.curriculumList.innerHTML = course.modules.map((mod, index) => `
                <div class="module-item">
                    <span style="font-weight: bold; color: white;">
                        <span style="color: #ff5722; margin-right: 10px;">0${index + 1}</span> 
                        ${mod}
                    </span>
                    <i class="bi bi-play-circle text-muted"></i>
                </div>
            `).join('');
        } else {
            ids.curriculumList.innerHTML = '<p>Curriculum details coming soon.</p>';
        }
    }

    function showError() {
        ids.loading.style.display = 'none';
        ids.content.style.display = 'none';
        ids.detailsSection.style.display = 'none';
        ids.error.style.display = 'block';
    }

    // Init
    loadCourseDetails();
});
