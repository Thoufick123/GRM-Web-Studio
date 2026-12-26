document.addEventListener('DOMContentLoaded', () => {
    // 1. Logo Preloader Animation (Desktop) / Fast Skeleton UI (Mobile)
    const preloader = document.getElementById('preloader');
    const loaderLogo = document.getElementById('loader-logo');
    const headerLogoImg = document.getElementById('header-logo-img');
    const isMobileViewport = window.matchMedia('(max-width: 767.98px)').matches;

    if (preloader && isMobileViewport) {
        if (headerLogoImg) headerLogoImg.style.opacity = '1';
        setTimeout(() => {
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.display = 'none';
                initHeroAnimations();
            }, 250);
        }, 250);
    } else if (preloader && loaderLogo && headerLogoImg) {
        // Force scroll to top so target coordinates are accurate
        window.scrollTo(0, 0);
        
        // Step 1: Spinner effect in the center
        const spinTimeline = anime.timeline({
            loop: false
        });

        spinTimeline
            .add({
                targets: loaderLogo,
                duration: 1500, // Let the CSS spinner run
                complete: function() {
                    // Loading finished, start fly-in
                    flyToHeader();
                }
            });

        function flyToHeader() {
            // Get target coordinates of the header logo placeholder
            const targetRect = headerLogoImg.getBoundingClientRect();
            const loaderRect = loaderLogo.getBoundingClientRect();
            
            // Calculate center of target
            const targetCenterX = targetRect.left + targetRect.width / 2;
            const targetCenterY = targetRect.top + targetRect.height / 2;
            
            // Calculate center of loader
            const loaderCenterX = loaderRect.left + loaderRect.width / 2;
            const loaderCenterY = loaderRect.top + loaderRect.height / 2;
            
            // Calculate translation needed
            const translateX = targetCenterX - loaderCenterX;
            const translateY = targetCenterY - loaderCenterY;
            
            // Calculate scale needed
            const scaleX = targetRect.width / loaderRect.width;
            
            anime({
                targets: loaderLogo,
                translateX: translateX,
                translateY: translateY,
                scale: scaleX,
                easing: 'easeInOutExpo',
                duration: 1000,
                complete: function() {
                    // Show the actual header logo and hide preloader completely
                    headerLogoImg.style.opacity = '1';
                    preloader.style.opacity = '0';
                    setTimeout(() => {
                        preloader.style.display = 'none';
                        // Start hero animations after loader finishes
                        initHeroAnimations();
                    }, 100);
                }
            });
            
            // Fade out the preloader background smoothly while logo flies
            const loaderRing = document.querySelector('.loader-ring');
            anime({
                targets: [preloader, loaderRing],
                opacity: (el) => el.classList.contains('loader-ring') ? 0 : 1, // Only fade opacity of ring here
                backgroundColor: (el) => el.id === 'preloader' ? 'rgba(255, 255, 255, 0)' : undefined,
                easing: 'easeInOutExpo',
                duration: 1000
            });
        }
    } else {
        // If no loader, just run hero animations immediately
        if (headerLogoImg) headerLogoImg.style.opacity = '1';
        initHeroAnimations();
    }

    // 2. Hero Section Animations
    function initHeroAnimations() {
        const heroTitle = document.querySelector('.hero-title');
        
        if (heroTitle) {
            // Wrap every letter in a span, preserving spaces
            const text = heroTitle.textContent;
            heroTitle.innerHTML = '';
            for (let i = 0; i < text.length; i++) {
                const char = text[i];
                if (char === ' ') {
                    heroTitle.innerHTML += ' ';
                } else {
                    heroTitle.innerHTML += `<span class='letter' style='display:inline-block; opacity:0; transform:translateY(40px);'>${char}</span>`;
                }
            }

            anime({
                targets: '.hero-title .letter',
                translateY: [40, 0],
                opacity: [0, 1],
                easing: "easeOutExpo",
                duration: 1200,
                delay: anime.stagger(30)
            });
        }
        
        // Add parallax scroll effect to hero background
        const heroBg = document.querySelector('.hero-bg');
        if (heroBg) {
            window.addEventListener('scroll', () => {
                const scrolled = window.scrollY;
                heroBg.style.transform = `translateY(${scrolled * 0.4}px)`;
            });
        }
    }
});
