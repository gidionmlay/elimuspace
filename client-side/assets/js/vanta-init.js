/**
 * Vanta.js Initialization (Placeholder)
 * Not enabled by default. Call initVanta() internally or from console to test.
 * Requires: Three.js and Vanta.js (specifically VANTA.NET)
 */

window.initVanta = () => {
    if (typeof VANTA === 'undefined' || typeof THREE === 'undefined') {
        console.warn('[Vanta] VANTA or THREE not loaded. Please include scripts in index.html');
        return;
    }

    const element = document.getElementById('vanta-bg');
    if (!element) return;

    console.log('[Vanta] Initializing Vanta Net effect...');

    VANTA.NET({
        el: "#vanta-bg",
        mouseControls: true,
        touchControls: true,
        gyroControls: false,
        minHeight: 200.00,
        minWidth: 200.00,
        scale: 1.00,
        scaleMobile: 1.00,
        color: 0xff8c2b,       // --brand-orange
        backgroundColor: 0x051032, // --brand-navy
        points: 8.00,
        maxDistance: 24.00,
        spacing: 18.00
    });
};

// Usage check
// console.log("Call initVanta() to enable background effect if scripts are loaded.");
