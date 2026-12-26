// Core Application Scripts
document.addEventListener('DOMContentLoaded', () => {
    


    
    // Header Scroll Effect
    const header = document.getElementById('header');
    if (header) {
        const handleScroll = () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll(); // Initial check
    }

    // Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const navLinks = document.getElementById('nav-links');
    
    if (mobileBtn && navLinks) {
        mobileBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            header.classList.toggle('menu-active');
            
            // Toggle icon
            const icon = mobileBtn.querySelector('i');
            const whatsappBtn = document.querySelector('div[style*="z-index: 9999"]');
            
            if (navLinks.classList.contains('active')) {
                mobileBtn.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                mobileBtn.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
                document.documentElement.style.overflow = 'hidden';
                if (whatsappBtn) whatsappBtn.style.display = 'none';
            } else {
                mobileBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
                mobileBtn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
                document.documentElement.style.overflow = '';
                if (whatsappBtn) whatsappBtn.style.display = 'block';
            }
        });

        // Close menu when clicking a link
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                header.classList.remove('menu-active');
                const icon = mobileBtn.querySelector('i');
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
                document.body.style.overflow = '';
            });
        });
    }
});
