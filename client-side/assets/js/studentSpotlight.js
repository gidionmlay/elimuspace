document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.spotlight-slide');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let currentSlide = 0;
    let slideInterval;

    // Function to show a specific slide
    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));

        // Handle wrapping
        if (index >= slides.length) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = slides.length - 1;
        } else {
            currentSlide = index;
        }

        slides[currentSlide].classList.add('active');
    }

    // Function to advance to next slide
    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    // Function to go to previous slide
    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    // Start auto-slide
    function startSlideShow() {
        slideInterval = setInterval(nextSlide, 6000); // 6 seconds
    }

    // Stop auto-slide (on interaction)
    function stopSlideShow() {
        clearInterval(slideInterval);
    }

    // Event Listeners
    if (prevBtn && nextBtn) {
        nextBtn.addEventListener('click', () => {
            stopSlideShow();
            nextSlide();
            startSlideShow(); // Restart timer
        });

        prevBtn.addEventListener('click', () => {
            stopSlideShow();
            prevSlide();
            startSlideShow(); // Restart timer
        });

        // Pause on hover
        const container = document.querySelector('.spotlight-container');
        if (container) {
            container.addEventListener('mouseenter', stopSlideShow);
            container.addEventListener('mouseleave', startSlideShow);
        }
    }

    // Initialize
    if (slides.length > 0) {
        startSlideShow();
    }
});
