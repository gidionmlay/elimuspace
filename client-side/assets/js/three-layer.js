/**
 * Three.js Background Layer for Elimu Space Hero
 * Lazy loads and initializes a minimal particle scene.
 */

const initThreeLayer = () => {
    const canvas = document.getElementById('three-layer');
    if (!canvas) return;

    // Check availability
    if (typeof THREE === 'undefined') {
        console.warn('Three.js not found. Falling back to CSS visuals.');
        canvas.style.display = 'none';
        return;
    }

    if (!isWebGLAvailable()) {
        console.warn('WebGL not supported. Falling back to CSS visuals.');
        canvas.style.display = 'none';
        return;
    }

    // Setup Scene
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 30;

    const renderer = new THREE.WebGLRenderer({
        canvas: canvas,
        alpha: true,
        antialias: true
    });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    // Responsive Particle Count
    const isMobile = window.innerWidth < 768;
    const particleCount = isMobile ? 50 : 200;

    // Particles
    const particlesGeometry = new THREE.BufferGeometry();
    const posArray = new Float32Array(particleCount * 3);

    for (let i = 0; i < particleCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 60; // Spread
    }

    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

    const particlesMaterial = new THREE.PointsMaterial({
        size: 0.15,
        color: 0xff8c2b, // Brand Orange
        transparent: true,
        opacity: 0.8,
        blending: THREE.AdditiveBlending
    });

    const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
    scene.add(particlesMesh);

    // Optional Halo (Sprite)
    // Using a generated canvas texture for the gradient halo to avoid external image deps if possible,
    // but code structure allows texture loading.
    const textureLoader = new THREE.TextureLoader();
    // Placeholder for nebula or halo if we had the asset. 
    // Implementing a simple generated glow for now to be self-contained.

    // Animation Loop
    let animationId;
    const animate = () => {
        animationId = requestAnimationFrame(animate);

        particlesMesh.rotation.y += 0.0005;
        particlesMesh.rotation.x += 0.0002;

        renderer.render(scene, camera);
    };

    animate();

    // Resize Handler
    const handleResize = () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    };

    window.addEventListener('resize', handleResize);
};

// WebGL Support Check
function isWebGLAvailable() {
    try {
        const canvas = document.createElement('canvas');
        return !!(window.WebGLRenderingContext && (canvas.getContext('webgl') || canvas.getContext('experimental-webgl')));
    } catch (e) {
        return false;
    }
}

// Lazy Init Observer
document.addEventListener('DOMContentLoaded', () => {
    const heroSection = document.getElementById('hero');
    if (!heroSection) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                initThreeLayer();
                observer.disconnect(); // Run once
            }
        });
    }, { threshold: 0.1 });

    observer.observe(heroSection);
});
