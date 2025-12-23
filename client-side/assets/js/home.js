/**
 * HOME PAGE FLOATING BUTTONS
 * Handles visibility and interactions for floating action buttons
 */

(function () {
    'use strict';

    // Check if we're on the home page
    const isHomePage = document.body.classList.contains('home-page');

    if (!isHomePage) {
        // Not on home page, exit early
        return;
    }

    // Initialize floating buttons
    function initFloatingButtons() {
        const whatsappBtn = document.querySelector('.floating-whatsapp');
        const enrollBtn = document.querySelector('.floating-enroll');

        // Verify buttons exist
        if (!whatsappBtn || !enrollBtn) {
            console.warn('Floating buttons not found in DOM');
            return;
        }

        // Add click tracking (optional analytics)
        whatsappBtn.addEventListener('click', function () {
            console.log('WhatsApp button clicked');
            // Add analytics tracking here if needed
        });

        enrollBtn.addEventListener('click', function () {
            console.log('Enroll Now button clicked');
            // Add analytics tracking here if needed
        });

        // Optional: Hide buttons on scroll down, show on scroll up
        let lastScrollTop = 0;
        const scrollThreshold = 100;

        window.addEventListener('scroll', function () {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            // Only apply scroll behavior on larger screens
            if (window.innerWidth > 768) {
                if (scrollTop > lastScrollTop && scrollTop > scrollThreshold) {
                    // Scrolling down - optional: could hide buttons
                    // whatsappBtn.style.opacity = '0.6';
                    // enrollBtn.style.opacity = '0.6';
                } else {
                    // Scrolling up - show buttons
                    whatsappBtn.style.opacity = '1';
                    enrollBtn.style.opacity = '1';
                }
            }

            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        }, false);
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFloatingButtons);
    } else {
        initFloatingButtons();
    }

})();
