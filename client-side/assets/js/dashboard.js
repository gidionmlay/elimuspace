document.addEventListener('DOMContentLoaded', () => {

    // --- Elements ---
    const grid = document.getElementById('enrolledCoursesGrid');
    const loading = document.getElementById('loading');
    const emptyState = document.getElementById('emptyState');
    const logoutBtn = document.getElementById('logoutBtn');

    // Stats
    const totalCoursesEl = document.getElementById('totalCourses');
    const completedCoursesEl = document.getElementById('completedCourses');

    // --- Logout Logic ---
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
            if (confirm('Are you sure you want to logout?')) {
                try {
                    await fetch('/elimuspace/server-side/api/logout.php');
                    window.location.href = '../auth/login.php';
                } catch (e) {
                    console.error(e);
                    window.location.href = '../auth/login.php';
                }
            }
        });
    }

    // --- Fetch Data ---
    async function loadDashboard() {
        try {
            const response = await fetch('/elimuspace/server-side/api/my-courses.php');
            const result = await response.json();

            if (result.success) {
                renderCourses(result.data);
                updateStats(result.data);
            } else {
                // If unauthorized, redirect
                if (result.message === 'Unauthorized') {
                    window.location.href = '../auth/login.php';
                } else {
                    console.error('Failed to load courses:', result.message);
                    grid.innerHTML = '<p class="text-danger">Failed to load courses.</p>';
                }
            }
        } catch (error) {
            console.error('Error:', error);
            grid.innerHTML = '<p class="text-danger">Unexpected error occurred.</p>';
        } finally {
            loading.style.display = 'none';
        }
    }

    function updateStats(courses) {
        totalCoursesEl.innerText = courses.length;
        // Mock completed logic: if completed_lessons == total_lessons (assuming API returns this)
        // Or if we have a specific 'status' field.
        // For now, count courses with 100% progress.
        const completed = courses.filter(c => c.completed_lessons >= c.total_lessons && c.total_lessons > 0).length;
        completedCoursesEl.innerText = completed;
    }

    function renderCourses(courses) {
        if (!courses || courses.length === 0) {
            emptyState.style.display = 'block';
            return;
        }

        grid.innerHTML = courses.map(course => {
            const progress = course.total_lessons > 0
                ? Math.round((course.completed_lessons / course.total_lessons) * 100)
                : 0;

            const image = course.image || 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';

            return `
                <div class="col-md-6 col-lg-4">
                    <div class="card course-progress-card h-100">
                        <img src="${image}" class="img-fluid-cover card-img-top" alt="${course.title}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-3">${course.title}</h5>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Progress</span>
                                    <span>${progress}%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: ${progress}%" 
                                         aria-valuenow="${progress}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                
                                <a href="course-details.php?id=${course.id}" class="btn btn-outline-primary w-100 mt-3 rounded-pill btn-sm">
                                    ${progress === 100 ? 'Review Course' : 'Continue Learning'}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Init
    loadDashboard();
});
