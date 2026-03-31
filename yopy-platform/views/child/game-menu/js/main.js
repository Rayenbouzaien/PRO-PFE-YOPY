// assets/js/main.js - Final Fixed Version for Loader

document.addEventListener('DOMContentLoaded', () => {
    
    const loader = document.getElementById('loader');
    const loaderBar = document.getElementById('loaderBar');
    const loaderLogo = document.querySelector('.loader-logo');
    const loaderText = document.querySelector('.loader-text');

    if (!loader || !loaderBar) {
        // Fallback if loader is missing
        initializeMainContent();
        return;
    }

    // === FORCE RESET LOADER VISIBILITY ===
    loader.style.display = 'flex';
    loader.style.opacity = '1';
    
    // Make sure logo and text are visible at start
    if (loaderLogo) loaderLogo.style.opacity = '1';
    if (loaderText) loaderText.style.opacity = '1';

    // Animate progress bar
    gsap.to(loaderBar, {
        width: '100%',
        duration: 1.5,
        ease: 'power2.inOut',
        onComplete: () => {
            // Fade out the entire loader
            gsap.to(loader, {
                opacity: 0,
                duration: 0.8,
                ease: 'power2.in',
                onComplete: () => {
                    loader.style.display = 'none';
                    initializeMainContent();
                }
            });
        }
    });
});

function initializeMainContent() {
    setTimeout(() => {
        if (typeof initBuddy === 'function') initBuddy();
        if (typeof initParticles === 'function') initParticles();
        if (typeof startMainAnims === 'function') startMainAnims();
    }, 150);
}