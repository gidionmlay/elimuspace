document.addEventListener('DOMContentLoaded', () => {
    const coursesGrid = document.getElementById('coursesGrid');
    const searchInput = document.getElementById('searchInput');
    const categorySelect = document.getElementById('categorySelect');
    const sortSelect = document.getElementById('sortSelect');
    const tabBtns = document.querySelectorAll('.tab-btn');
    const loading = document.getElementById('loading');
    const noResults = document.getElementById('noResults');

    let allCourses = [];
    let currentFilter = 'all'; // 'all', 'popular', 'free'

    // Fetch Data
    async function fetchCourses() {
        showLoading(true);
        try {
            const response = await fetch('../data/courses.json');
            if (!response.ok) throw new Error('Failed to load courses');
            allCourses = await response.json();
            renderCourses(allCourses);
        } catch (error) {
            console.error('Error:', error);
            coursesGrid.innerHTML = '<p class="text-center">Error loading courses. Please try again later.</p>';
        } finally {
            showLoading(false);
        }
    }

    // Render Courses
    function renderCourses(courses) {
        coursesGrid.innerHTML = '';

        if (courses.length === 0) {
            noResults.style.display = 'block';
            return;
        } else {
            noResults.style.display = 'none';
        }

        courses.forEach(course => {
            const card = document.createElement('div');
            card.className = 'card course-card';
            card.innerHTML = `
                <div class="card-img-wrapper" style="overflow: hidden;">
                    <img src="${course.image}" alt="${course.title}" class="card-img">
                </div>
                <div class="card-body">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="font-size: 0.8rem; color: #ff5722; text-transform: uppercase; font-weight: bold;">${course.category}</span>
                        <span style="font-size: 0.8rem; color: #aaaaaa;">${course.level}</span>
                    </div>
                    <h3 class="card-title">${course.title}</h3>
                    <p class="card-text">${course.short_desc}</p>
                    
                    <div class="card-footer">
                        <span class="price">${course.price}</span>
                        <div class="meta">
                            <span class="rating"><i class="bi bi-star-fill"></i> ${course.rating}</span>
                        </div>
                    </div>
                    <a href="course-details.php?id=${course.id}" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">View Course</a>
                </div>
            `;
            coursesGrid.appendChild(card);
        });
    }

    // Filter Logic
    function filterCourses() {
        const searchTerm = searchInput.value.toLowerCase();
        const category = categorySelect.value;
        const sortBy = sortSelect.value;

        let filtered = allCourses.filter(course => {
            const matchesSearch = course.title.toLowerCase().includes(searchTerm) ||
                course.category.toLowerCase().includes(searchTerm);
            const matchesCategory = category === 'all' || course.category === category;

            let matchesTab = true;
            if (currentFilter === 'free') {
                matchesTab = course.price.toLowerCase() === 'free';
            } else if (currentFilter === 'popular') {
                matchesTab = course.rating >= 4.8;
            }

            return matchesSearch && matchesCategory && matchesTab;
        });

        // Sorting
        if (sortBy === 'rating') {
            filtered.sort((a, b) => b.rating - a.rating);
        } else if (sortBy === 'newest') {
            // Assuming simplified mock logic for 'newest' since we don't have date field
            // We can reverse generic list or shuffle for random feeling
        }

        renderCourses(filtered);
    }

    // Event Listeners
    searchInput.addEventListener('input', filterCourses);
    categorySelect.addEventListener('change', filterCourses);
    sortSelect.addEventListener('change', filterCourses);

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            currentFilter = btn.dataset.filter;
            filterCourses();
        });
    });

    function showLoading(show) {
        loading.style.display = show ? 'block' : 'none';
        coursesGrid.style.display = show ? 'none' : 'grid';
    }

    // Init
    fetchCourses();
});
