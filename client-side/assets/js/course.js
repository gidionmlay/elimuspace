// Course Page Interactions

document.addEventListener('DOMContentLoaded', () => {

    // 1. Description Expand/Collapse
    const descContent = document.getElementById('desc-content');
    const expandBtn = document.getElementById('expand-desc-btn');

    if (descContent && expandBtn) {
        expandBtn.addEventListener('click', () => {
            const isExpanded = descContent.classList.contains('expanded');

            if (isExpanded) {
                descContent.classList.remove('expanded');
                descContent.classList.add('collapsed');
                descContent.style.height = ''; // Reset inline height
                expandBtn.classList.remove('expanded');
                expandBtn.innerHTML = 'Show more <i class="bi bi-chevron-down"></i>';
            } else {
                descContent.classList.remove('collapsed');
                descContent.classList.add('expanded');
                // Auto height
                expandBtn.classList.add('expanded');
                expandBtn.innerHTML = 'Show less <i class="bi bi-chevron-up"></i>';
            }
        });
    }

    // 2. Curriculum Accordion
    const accordionHeaders = document.querySelectorAll('.accordion-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const targetId = header.getAttribute('data-target');
            const targetBody = document.getElementById(targetId);
            const isOpen = header.classList.contains('active');

            // Close all other items (optional - strict accordion behavior)
            // accordionHeaders.forEach(otherHeader => {
            //     if (otherHeader !== header) {
            //         otherHeader.classList.remove('active');
            //         const otherId = otherHeader.getAttribute('data-target');
            //         document.getElementById(otherId).classList.remove('active');
            //     }
            // });

            // Toggle current
            if (isOpen) {
                header.classList.remove('active');
                targetBody.classList.remove('active');
            } else {
                header.classList.add('active');
                targetBody.classList.add('active');
            }
        });
    });

    // 3. CTA Card Scroll Behavior (Mobile/Desktop)
    // Optional: Make CTA sticky on desktop if needed using JS intersection observer
    // But CSS position: sticky or fixed works better in most cases if structure allows.
    // For this implementation, we rely on the CSS absolute positioning.

    // 4. Smooth Scroll for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

});
