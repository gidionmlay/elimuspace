document.addEventListener('DOMContentLoaded', () => {
    // Elements
    const ids = {
        loading: document.getElementById('loading'),
        error: document.getElementById('errorState'),
        courseHero: document.getElementById('courseHero'),
        detailsSection: document.getElementById('detailsSection'),
        stickyBar: document.getElementById('stickyBar'),

        // Hero elements
        title: document.getElementById('courseTitle'),
        subtitle: document.getElementById('courseSubtitle'),
        category: document.getElementById('courseCategory'),
        level: document.getElementById('courseLevel'),
        rating: document.getElementById('courseRating'),
        reviewCount: document.getElementById('reviewCount'),
        studentsEnrolled: document.getElementById('studentsEnrolled'),
        duration: document.getElementById('courseDuration'),
        image: document.getElementById('courseImage'),
        price: document.getElementById('coursePrice'),

        // Instructor mini
        instructorMiniAvatar: document.getElementById('instructorMiniAvatar'),
        instructorMiniName: document.getElementById('instructorMiniName'),

        // Main content
        longDesc: document.getElementById('courseLongDesc'),
        learnList: document.getElementById('learnList'),
        curriculumList: document.getElementById('curriculumList'),
        requirementsList: document.getElementById('requirementsList'),
        targetAudienceList: document.getElementById('targetAudienceList'),

        // Instructor panel
        instructorAvatar: document.getElementById('instructorAvatar'),
        instructorName: document.getElementById('instructorName'),
        instructorTitle: document.getElementById('instructorTitle'),
        instructorBio: document.getElementById('instructorBio'),
        instructorRating: document.getElementById('instructorRating'),
        instructorStudents: document.getElementById('instructorStudents'),
        instructorCourses: document.getElementById('instructorCourses'),
        instructorSocial: document.getElementById('instructorSocial'),

        // Reviews
        avgRating: document.getElementById('avgRating'),
        totalReviews: document.getElementById('totalReviews'),
        reviewsList: document.getElementById('reviewsList'),

        // Sidebar
        includesList: document.getElementById('includesList'),
        sidebarLanguage: document.getElementById('sidebarLanguage'),
        sidebarUpdated: document.getElementById('sidebarUpdated'),

        // Sticky bar
        stickyTitle: document.getElementById('stickyTitle'),
        stickyLevel: document.getElementById('stickyLevel'),
        stickyDuration: document.getElementById('stickyDuration'),
        stickyPrice: document.getElementById('stickyPrice')
    };

    // Helper: Get Query Param
    function getCourseId() {
        const params = new URLSearchParams(window.location.search);
        return params.get('id');
    }

    // Helper: Format number
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    // Helper: Generate stars
    function generateStars(rating) {
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        let html = '';

        for (let i = 0; i < fullStars; i++) {
            html += '<i class="bi bi-star-fill"></i>';
        }
        if (hasHalfStar) {
            html += '<i class="bi bi-star-half"></i>';
        }
        const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
        for (let i = 0; i < emptyStars; i++) {
            html += '<i class="bi bi-star"></i>';
        }
        return html;
    }

    // Fetch and Render
    async function loadCourseDetails() {
        const courseId = getCourseId();

        if (!courseId) {
            showError();
            return;
        }

        try {
            const response = await fetch('../data/courses.json');
            if (!response.ok) throw new Error('Data fetch failed');

            const courses = await response.json();
            const course = courses.find(c => c.id === courseId);

            if (course) {
                renderCourse(course);
            } else {
                showError();
            }
        } catch (error) {
            console.error(error);
            showError();
        }
    }

    function renderCourse(course) {
        // Hide loading
        ids.loading.style.display = 'none';
        ids.courseHero.style.display = 'block';
        ids.detailsSection.style.display = 'block';

        // Hero Data
        ids.title.textContent = course.title;
        ids.subtitle.textContent = course.subtitle || course.short_desc;
        ids.category.textContent = course.category;
        ids.level.textContent = course.level;
        ids.rating.textContent = course.rating;
        ids.reviewCount.textContent = formatNumber(course.review_count || 0);
        ids.studentsEnrolled.textContent = formatNumber(course.students_enrolled || 0);
        ids.duration.textContent = course.duration;
        ids.image.src = course.image;
        ids.image.alt = course.title;
        ids.price.textContent = course.price;

        // Instructor mini
        if (course.instructor) {
            ids.instructorMiniAvatar.src = course.instructor.avatar;
            ids.instructorMiniName.textContent = course.instructor.name;
        }

        // Main Content
        ids.longDesc.textContent = course.long_desc;

        // What you learn list
        ids.learnList.innerHTML = course.what_you_learn.map(item => `
            <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>${item}</span>
            </li>
        `).join('');

        // Curriculum (Accordion)
        if (course.modules && course.modules.length > 0) {
            ids.curriculumList.innerHTML = course.modules.map((mod, index) => `
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(this)">
                        <div class="accordion-title">
                            <span class="module-number">${String(index + 1).padStart(2, '0')}</span>
                            <span>${mod}</span>
                        </div>
                        <i class="bi bi-chevron-down accordion-icon"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="lesson-item">
                            <i class="bi bi-play-circle"></i>
                            <span>Introduction to ${mod}</span>
                            <span class="lesson-duration">12:30</span>
                        </div>
                        <div class="lesson-item locked">
                            <i class="bi bi-lock"></i>
                            <span>Advanced ${mod} Techniques</span>
                            <span class="lesson-duration">18:45</span>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Requirements
        if (course.requirements) {
            ids.requirementsList.innerHTML = course.requirements.map(req => `
                <li>
                    <i class="bi bi-check2"></i>
                    <span>${req}</span>
                </li>
            `).join('');
        }

        // Target Audience
        if (course.target_audience) {
            ids.targetAudienceList.innerHTML = course.target_audience.map(audience => `
                <li>
                    <i class="bi bi-person-check"></i>
                    <span>${audience}</span>
                </li>
            `).join('');
        }

        // Instructor Panel
        if (course.instructor) {
            ids.instructorAvatar.src = course.instructor.avatar;
            ids.instructorName.textContent = course.instructor.name;
            ids.instructorTitle.textContent = course.instructor.title;
            ids.instructorBio.textContent = course.instructor.bio;
            ids.instructorRating.textContent = course.instructor.rating;
            ids.instructorStudents.textContent = formatNumber(course.instructor.students);
            ids.instructorCourses.textContent = course.instructor.courses;

            // Social links
            if (course.instructor.social) {
                ids.instructorSocial.innerHTML = `
                    ${course.instructor.social.linkedin ? `<a href="${course.instructor.social.linkedin}"><i class="bi bi-linkedin"></i></a>` : ''}
                    ${course.instructor.social.twitter ? `<a href="${course.instructor.social.twitter}"><i class="bi bi-twitter-x"></i></a>` : ''}
                    ${course.instructor.social.website ? `<a href="${course.instructor.social.website}"><i class="bi bi-globe"></i></a>` : ''}
                `;
            }
        }

        // Reviews
        ids.avgRating.textContent = course.rating;
        ids.totalReviews.textContent = `${formatNumber(course.review_count || 0)} reviews`;

        if (course.reviews && course.reviews.length > 0) {
            ids.reviewsList.innerHTML = course.reviews.map(review => `
                <div class="review-card">
                    <div class="review-header">
                        <img src="${review.avatar}" alt="${review.name}" class="review-avatar">
                        <div class="review-info">
                            <h4>${review.name}</h4>
                            <div class="review-meta">
                                <div class="review-stars">${generateStars(review.rating)}</div>
                                <span class="review-date">${review.date}</span>
                            </div>
                        </div>
                    </div>
                    <p class="review-comment">${review.comment}</p>
                </div>
            `).join('');
        }

        // Sidebar - Course Includes
        if (course.resources) {
            ids.includesList.innerHTML = `
                <li><i class="bi bi-play-btn"></i> ${course.resources.videos} video lessons</li>
                <li><i class="bi bi-file-earmark-text"></i> ${course.resources.articles} articles</li>
                <li><i class="bi bi-download"></i> ${course.resources.downloadable} downloadable resources</li>
                <li><i class="bi bi-clipboard-check"></i> ${course.resources.exercises} practical exercises</li>
            `;
        }

        ids.sidebarLanguage.textContent = course.language || 'English';
        ids.sidebarUpdated.textContent = course.last_updated || 'Recently';

        // Sticky Bar
        ids.stickyTitle.textContent = course.title;
        ids.stickyLevel.textContent = course.level;
        ids.stickyDuration.textContent = course.duration;
        ids.stickyPrice.textContent = course.price;
    }

    function showError() {
        ids.loading.style.display = 'none';
        ids.courseHero.style.display = 'none';
        ids.detailsSection.style.display = 'none';
        ids.error.style.display = 'block';
    }

    // Sticky Bar Scroll Logic
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 600) {
            ids.stickyBar.classList.add('visible');
        } else {
            ids.stickyBar.classList.remove('visible');
        }

        lastScroll = currentScroll;
    });

    // Init
    loadCourseDetails();
});

// Accordion Toggle Function (Global scope for onclick)
function toggleAccordion(header) {
    const item = header.parentElement;
    const content = item.querySelector('.accordion-content');
    const icon = header.querySelector('.accordion-icon');

    // Close all other accordions
    document.querySelectorAll('.accordion-item').forEach(otherItem => {
        if (otherItem !== item) {
            otherItem.classList.remove('active');
        }
    });

    // Toggle current accordion
    item.classList.toggle('active');
}
