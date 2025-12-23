// Course Listing Page Logic

document.addEventListener('DOMContentLoaded', () => {

    // --- Mock Data ---
    const courses = [
        {
            id: 1,
            title: "Digital Marketing Mastery",
            slug: "digital-marketing-mastery",
            image: "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Marketing & Finance",
            price: 49.99,
            rating: 4.8,
            duration: "4 Weeks",
            description: "Master SEO, social media, and content marketing strategies to grow any business online.",
            isFeatured: true,
            isPopular: true,
            dateAdded: "2023-01-15"
        },
        {
            id: 2,
            title: "Full-Stack Web Dev",
            slug: "full-stack-web-dev",
            image: "https://images.unsplash.com/photo-1587620962725-abab7fe55159?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Technology",
            price: 89.99,
            rating: 4.9,
            duration: "12 Weeks",
            description: "Build modern websites from scratch using HTML, CSS, JavaScript, and React.",
            isFeatured: true,
            isPopular: true,
            dateAdded: "2023-03-10"
        },
        {
            id: 3,
            title: "Data Analysis Basics",
            slug: "data-analysis-basics",
            image: "https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Technology",
            price: 0, // Free
            rating: 4.7,
            duration: "8 Weeks",
            description: "Learn to interpret data, create visualizations, and make data-driven decisions.",
            isFeatured: false,
            isPopular: true,
            dateAdded: "2023-02-20"
        },
        {
            id: 4,
            title: "Graphic Design Fundamentals",
            slug: "graphic-design-fundamentals",
            image: "https://images.unsplash.com/photo-1626785774573-4b799312afc2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Creative",
            price: 39.99,
            rating: 4.6,
            duration: "6 Weeks",
            description: "Learn color theory, typography, and layout design using industry-standard tools.",
            isFeatured: false,
            isPopular: false,
            dateAdded: "2023-05-05"
        },
        {
            id: 5,
            title: "Entrepreneurship 101",
            slug: "entrepreneurship-101",
            image: "https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Entrepreneurship",
            price: 0,
            rating: 4.9,
            duration: "5 Weeks",
            description: "Start your own business with a solid plan, funding strategies, and growth hacks.",
            isFeatured: true,
            isPopular: false,
            dateAdded: "2023-06-12"
        },
        {
            id: 6,
            title: "Python for Beginners",
            slug: "python-for-beginners",
            image: "https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Technology",
            price: 29.99,
            rating: 4.8,
            duration: "6 Weeks",
            description: "Learn the basics of Python programming, one of the most versatile languages today.",
            isFeatured: false,
            isPopular: true,
            dateAdded: "2023-04-01"
        },
        {
            id: 7,
            title: "Agri-Business Management",
            slug: "agri-business-management",
            image: "https://images.unsplash.com/photo-1625246333195-f8196ba9473b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Agriculture",
            price: 19.99,
            rating: 4.5,
            duration: "4 Weeks",
            description: "Modern farming techniques and business management for agricultural success.",
            isFeatured: false,
            isPopular: false,
            dateAdded: "2023-07-20"
        },
        {
            id: 8,
            title: "Financial Literacy",
            slug: "financial-literacy",
            image: "https://images.unsplash.com/photo-1579539616958-92c8b07c9297?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
            category: "Market & Finance",
            price: 0,
            rating: 4.9,
            duration: "3 Weeks",
            description: "Learn to manage your personal finances, invest wisely, and plan for the future.",
            isFeatured: false,
            isPopular: true,
            dateAdded: "2023-08-15"
        }
    ];

    // --- State ---
    let state = {
        filters: {
            search: "",
            category: "all",
            sort: "popularity", // popularity, newest, price-asc, alpha
            tab: "all" // all, popular, free
        },
        pagination: {
            currentPage: 1,
            itemsPerPage: 6
        }
    };

    // --- DOM Elements ---
    const gridEl = document.getElementById('course-grid');
    const paginationEl = document.getElementById('pagination');
    const searchInput = document.getElementById('course-search');
    const categorySelect = document.getElementById('category-filter');
    const sortSelect = document.getElementById('sort-filter');
    const tabBtns = document.querySelectorAll('.tab-btn');
    const recommendedGrid = document.getElementById('recommended-grid');


    // --- Initialization ---
    function init() {
        renderCourses();
        renderRecommended();
        setupEventListeners();
    }

    // --- API Call ---
    async function fetchCourses() {
        showLoading(true);
        try {
            // Updated API endpoint
            const response = await fetch('/elimuspace/server-side/api/courses.php');
            const result = await response.json();

            // Handle API response structure { success: true, data: [...] }
            if (result.success) {
                courses = result.data;
                // Add fake rating/reviews if missing from DB for UI consistency
                courses.forEach(c => {
                    if (!c.rating) c.rating = (4 + Math.random()).toFixed(1);
                    if (!c.review_count) c.review_count = Math.floor(Math.random() * 500) + 10;
                    if (!c.image) c.image = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; // Fallback
                });
            } else {
                console.error('Failed to fetch courses:', result.message);
                courses = [];
            }

            // No need to call filterAndSortCourses here, renderCourses will do it.
        } catch (error) {
            console.error('Error fetching courses:', error);
            showError();
        } finally {
            showLoading(false);
        }
    }

    // --- Utility Functions for UI Feedback ---
    function showLoading(isLoading) {
        if (loadingSpinner) {
            loadingSpinner.style.display = isLoading ? 'block' : 'none';
        }
        if (gridEl) {
            gridEl.style.opacity = isLoading ? '0.5' : '1';
            gridEl.style.pointerEvents = isLoading ? 'none' : 'auto';
        }
        if (errorMessage) {
            errorMessage.style.display = 'none'; // Hide error when loading
        }
    }

    function showError() {
        if (errorMessage) {
            errorMessage.style.display = 'block';
            errorMessage.innerHTML = '<p class="text-danger">Failed to load courses. Please try again later.</p>';
        }
        if (gridEl) {
            gridEl.innerHTML = `<div class="col-12 text-center" style="grid-column: 1/-1; padding: 4rem;">
                <i class="bi bi-exclamation-triangle" style="font-size: 2rem; color: #dc3545;"></i>
                <p class="mt-3 text-danger">There was an error loading courses.</p>
            </div>`;
        }
    }

    // --- Event Listeners ---
    function setupEventListeners() {
        // Search
        searchInput.addEventListener('input', (e) => {
            state.filters.search = e.target.value;
            state.pagination.currentPage = 1; // Reset to page 1 on filter change
            renderCourses();
        });

        // Category Filter
        categorySelect.addEventListener('change', (e) => {
            state.filters.category = e.target.value;
            state.pagination.currentPage = 1;
            renderCourses();
        });

        // Sort Filter
        sortSelect.addEventListener('change', (e) => {
            state.filters.sort = e.target.value;
            renderCourses();
        });

        // Tabs
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update UI
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Update State
                state.filters.tab = btn.dataset.tab;
                state.pagination.currentPage = 1;
                renderCourses();
            });
        });
    }


    // --- Filtering & Sorting Logic ---
    function getFilteredCourses() {
        let filtered = courses.filter(course => {
            // Search Filter
            const matchesSearch = course.title.toLowerCase().includes(state.filters.search.toLowerCase()) ||
                course.description.toLowerCase().includes(state.filters.search.toLowerCase());

            // Category Filter
            const matchesCategory = state.filters.category === 'all' || course.category === state.filters.category;

            // Tab Filter
            let matchesTab = true;
            if (state.filters.tab === 'popular') {
                matchesTab = course.isPopular;
            } else if (state.filters.tab === 'free') {
                matchesTab = course.price === 0;
            }

            return matchesSearch && matchesCategory && matchesTab;
        });

        // Sorting
        filtered.sort((a, b) => {
            switch (state.filters.sort) {
                case 'newest':
                    return new Date(b.dateAdded) - new Date(a.dateAdded);
                case 'price-asc':
                    return a.price - b.price;
                case 'alpha':
                    return a.title.localeCompare(b.title);
                case 'popularity':
                default:
                    // Mocking popularity with ID or specific flag order; here simple stable sort or rating
                    return b.rating - a.rating;
            }
        });

        return filtered;
    }


    // --- Rendering ---
    function renderCourses() {
        const filteredCourses = getFilteredCourses();

        // Pagination Logic
        const totalPages = Math.ceil(filteredCourses.length / state.pagination.itemsPerPage);
        const startIndex = (state.pagination.currentPage - 1) * state.pagination.itemsPerPage;
        const endIndex = startIndex + state.pagination.itemsPerPage;
        const currentCourses = filteredCourses.slice(startIndex, endIndex);

        // Generate Grid HTML
        if (currentCourses.length === 0) {
            gridEl.innerHTML = `<div class="col-12 text-center" style="grid-column: 1/-1; padding: 4rem;">
                <i class="bi bi-search" style="font-size: 2rem; color: #ccc;"></i>
                <p class="mt-3 text-muted">No courses found matching your criteria.</p>
            </div>`;
        } else {
            gridEl.innerHTML = currentCourses.map(course => createCardHTML(course)).join('');
        }

        renderPagination(totalPages);
    }

    function createCardHTML(course) {
        // reuse existing card structure
        const priceLabel = course.price === 0 ? "Free" : `$${course.price}`;

        return `
            <div class="card course-card">
                <div class="course-img">
                    <img src="${course.image}" alt="${course.title}">
                </div>
                <div class="course-content">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-light text-dark border">${course.category}</span>
                        <div class="rating text-warning">
                            <i class="bi bi-star-fill"></i> ${course.rating}
                        </div>
                    </div>
                    <h3>${course.title}</h3>
                    <p class="course-description">${course.description}</p>
                    <div class="course-footer">
                        <div class="course-price">
                            <span class="price-label">${priceLabel}</span>
                        </div>
                        <a href="course.html?slug=${course.slug}" class="btn-view">
                            View Course <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        `;
    }

    function renderPagination(totalPages) {
        if (totalPages <= 1) {
            paginationEl.innerHTML = '';
            return;
        }

        let paginationHTML = `
            <button class="page-btn" ${state.pagination.currentPage === 1 ? 'disabled' : ''} onclick="changePage(${state.pagination.currentPage - 1})">
                <i class="bi bi-chevron-left"></i>
            </button>
        `;

        for (let i = 1; i <= totalPages; i++) {
            paginationHTML += `
                <button class="page-btn ${state.pagination.currentPage === i ? 'active' : ''}" onclick="changePage(${i})">
                    ${i}
                </button>
            `;
        }

        paginationHTML += `
            <button class="page-btn" ${state.pagination.currentPage === totalPages ? 'disabled' : ''} onclick="changePage(${state.pagination.currentPage + 1})">
                <i class="bi bi-chevron-right"></i>
            </button>
        `;

        paginationEl.innerHTML = paginationHTML;
    }

    // Expose changePage to global scope for button clicks
    window.changePage = (page) => {
        state.pagination.currentPage = page;
        renderCourses();
        // Scroll to top of grid
        document.querySelector('.course-filters-section').scrollIntoView({ behavior: 'smooth' });
    };

    function renderRecommended() {
        // Just pick 3 random courses or specifically popular ones
        const recommended = courses.filter(c => c.rating >= 4.8).slice(0, 3);
        recommendedGrid.innerHTML = recommended.map(course => createCardHTML(course)).join('');
    }

    // Start
    init();

});
