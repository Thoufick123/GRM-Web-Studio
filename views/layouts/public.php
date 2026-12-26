<?php
use App\Core\App;
use App\Models\SiteSettings;
$settings = (new SiteSettings())->getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <?php include __DIR__ . '/../partials/seo-meta.php'; ?>
    
    <!-- Favicon -->
    <?php if (!empty($settings['company']['favicon']['url'])): ?>
        <link rel="icon" href="<?= htmlspecialchars($settings['company']['favicon']['url']) ?>" type="image/x-icon">
    <?php else: ?>
        <link rel="icon" href="<?= App::asset('images/grm-logo.jpeg') ?>" type="image/jpeg">
    <?php endif; ?>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= App::asset('css/variables.css') ?>">
    <link rel="stylesheet" href="<?= App::asset('css/base.css') ?>">
    <link rel="stylesheet" href="<?= App::asset('css/components.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= App::asset('css/home.css') ?>">

    <link rel="stylesheet" href="<?= App::asset('css/pages.css') ?>">
    <link rel="stylesheet" href="<?= App::asset('css/animations.css') ?>">
    <link rel="stylesheet" href="<?= App::asset('css/responsive.css') ?>">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- FontAwesome (Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSRF Token -->
    <?= \App\Core\Csrf::meta() ?>

    <!-- Theme Auto-Detect -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('grm-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
</head>
<body>
<div style="overflow-x: hidden; width: 100%; position: relative; max-width: 100vw;">
    <!-- Preloader (Desktop: Logo Spinner, Mobile: Fast Skeleton UI) -->
    <div id="preloader">
        <div class="loader-wrapper">
            <div class="loader-ring"></div>
            <?php $logoUrl = !empty($settings['company']['logo']['url']) ? $settings['company']['logo']['url'] : App::asset('images/grm-logo.jpeg'); ?>
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Loading..." id="loader-logo">
        </div>
        <div class="mobile-skeleton-loader" aria-hidden="true">
            <div class="skeleton-nav">
                <div class="skeleton-circle"></div>
                <div class="skeleton-pill" style="width: 96px; height: 34px;"></div>
            </div>
            <div class="skeleton-hero">
                <div class="skeleton-pill" style="width: 140px; height: 22px; margin-bottom: 14px;"></div>
                <div class="skeleton-line" style="width: 88%; height: 28px; margin-bottom: 10px;"></div>
                <div class="skeleton-line" style="width: 68%; height: 28px; margin-bottom: 16px;"></div>
                <div class="skeleton-line" style="width: 95%; height: 14px; margin-bottom: 8px;"></div>
                <div class="skeleton-line" style="width: 78%; height: 14px; margin-bottom: 22px;"></div>
                <div class="d-flex gap-2 mb-4">
                    <div class="skeleton-pill" style="width: 130px; height: 42px;"></div>
                    <div class="skeleton-pill" style="width: 110px; height: 42px;"></div>
                </div>
                <div class="skeleton-card" style="height: 180px;"></div>
            </div>
            <div class="skeleton-grid">
                <div class="skeleton-card" style="height: 130px;"></div>
                <div class="skeleton-card" style="height: 130px;"></div>
            </div>
        </div>
    </div>
    
    <!-- Header -->
    <?php include __DIR__ . '/../components/header.php'; ?>

    <!-- Main Content -->
    <main id="main-content">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/../components/footer.php'; ?>
</div>

    <!-- Theme Toggle -->
    <div style="position: fixed; bottom: 30px; left: 30px; z-index: 9999;">
        <button id="theme-toggle" style="width: 50px; height: 50px; border-radius: 50%; padding: 0; background: var(--color-bg-elevated); border: 1px solid var(--color-border); box-shadow: 0 4px 6px rgba(0,0,0,0.1); color: var(--color-text-primary); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
            <i class="fa-solid fa-moon" id="theme-icon" style="font-size: 1.25rem;"></i>
        </button>
    </div>

    <!-- WhatsApp Floating Button -->
    <?php 
    $waPhone = '918825687780';
    $waText = urlencode("Hello GRM Web Studio! I'm interested in starting a new project.");
    ?>
    <div style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;">
        <a href="https://wa.me/<?= $waPhone ?>?text=<?= $waText ?>" target="_blank" rel="noopener noreferrer" style="width: 60px; height: 60px; border-radius: 50%; padding: 0; background: #25D366; color: white; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(37, 211, 102, 0.4); text-decoration: none; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';">
            <i class="fa-brands fa-whatsapp" style="font-size: 2rem;"></i>
        </a>
    </div>

    <!-- JavaScript -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- No Lenis -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="<?= App::asset('js/anime-effects.js') ?>"></script>
    <script src="<?= App::asset('js/click-spark.js') ?>"></script>

    <script src="<?= App::asset('js/app.js') ?>"></script>
    <script src="<?= App::asset('js/animations.js') ?>"></script>
    
    <?php if (isset($pageJs)): ?>
        <?php foreach ($pageJs as $jsFile): ?>
            <script src="<?= App::asset('js/' . $jsFile) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggle = document.getElementById('theme-toggle');
            const themeIcon = document.getElementById('theme-icon');
            
            function updateIcon() {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                if (isDark) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                } else {
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                }
            }
            
            if (themeToggle) {
                updateIcon();
                themeToggle.addEventListener('click', () => {
                    const currentTheme = document.documentElement.getAttribute('data-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-theme', newTheme);
                    localStorage.setItem('grm-theme', newTheme);
                    updateIcon();
                });
            }
        });
    </script>
</div>
</body>
</html>
