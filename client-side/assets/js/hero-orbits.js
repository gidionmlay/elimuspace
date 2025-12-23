/**
 * Orbit System Interactivity
 * Handles planet interactions, keyboard support, and animation control.
 */

const OrbitSystem = (() => {
    // 1. Planet Interactions
    const initPlanets = () => {
        const planets = document.querySelectorAll('.planet');

        planets.forEach(planet => {
            planet.addEventListener('click', (e) => {
                const key = planet.getAttribute('data-key');
                openCareerModal(key);
            });

            // Keyboard Support (Enter/Space) handled natively by <button>, 
            // but we can ensure standard behavior if needed.
            // <button> click fires on Enter/Space automatically.
        });
    };

    // 2. Open Career Modal (Stub)
    const openCareerModal = (key) => {
        console.log(`[OrbitSystem] Opening Career Modal for: ${key}`);
        // TODO: Implement actual modal logic here
        // alert(`You selected: ${key}`); 
    };

    // 3. Global Speed Control API
    window.setOrbitSpeed = (orbitIndex, durationSeconds) => {
        const orbit = document.querySelector(`.orbit--${orbitIndex}`);
        if (orbit) {
            orbit.style.animationDuration = `${durationSeconds}s`;

            // We also need to update the counter-rotation of the planet inside
            const planet = orbit.querySelector('.planet');
            if (planet) {
                planet.style.animationDuration = `${durationSeconds}s`;
            }
            console.log(`[OrbitSystem] Set orbit ${orbitIndex} duration to ${durationSeconds}s`);
        } else {
            console.warn(`[OrbitSystem] Orbit ${orbitIndex} not found.`);
        }
    };

    // 4. Initialization
    const init = () => {
        initPlanets();

        // Check Reduced Motion
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (reducedMotion.matches) {
            console.log('[OrbitSystem] Reduced motion detected. Animations paused via CSS.');
        }
    };

    return {
        init
    };
})();

// Start interactions when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    OrbitSystem.init();
});
