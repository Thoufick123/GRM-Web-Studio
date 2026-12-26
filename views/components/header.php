<?php
use App\Core\App;
$currentUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<header class="header" id="header">
    <div class="container nav-container">
        <!-- Logo -->
        <a href="<?= App::url('/') ?>" class="logo" id="header-logo-container">
            <?php 
                $siteSettingsModel = new \App\Models\SiteSettings();
                $headerSettings = $siteSettingsModel->getSettings();
                $logoUrl = !empty($headerSettings['company']['logo']['url']) ? $headerSettings['company']['logo']['url'] : App::asset('images/grm-logo.jpeg');
            ?>
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" id="header-logo-img" style="height: 48px; width: 48px; border-radius: 50%; object-fit: cover; opacity: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        </a>
        
        <!-- Center Floating Company Name -->
        <div class="header-center-text d-md-none">
            <span class="text-gradient fw-bold" style="font-size: 1.25rem; font-family: var(--font-heading); letter-spacing: 1px;">GRM</span>
        </div>

        <!-- Desktop Navigation -->
        <nav class="nav-links" id="nav-links">
            <a href="<?= App::url('/') ?>" class="nav-link <?= $currentUrl === '/' ? 'active' : '' ?>">Home</a>
            <a href="<?= App::url('/about') ?>" class="nav-link <?= $currentUrl === '/about' ? 'active' : '' ?>">About</a>
            <?php 
                $servicesPageActive = !isset($headerSettings['services_page']['is_active']) || $headerSettings['services_page']['is_active'] === true || $headerSettings['services_page']['is_active'] === '1' || $headerSettings['services_page']['is_active'] === 1 || $headerSettings['services_page']['is_active'] === 'true';
                $activeServicesCount = (new \App\Models\Service())->count(['status' => 'active']);
                if ($servicesPageActive && $activeServicesCount > 0): 
            ?>
                <a href="<?= App::url('/services') ?>" class="nav-link <?= str_starts_with($currentUrl, '/services') ? 'active' : '' ?>">Services</a>
            <?php endif; ?>
            <?php 
                $portfolioActive = !isset($headerSettings['portfolio']['is_active']) || $headerSettings['portfolio']['is_active'] === true || $headerSettings['portfolio']['is_active'] === '1' || $headerSettings['portfolio']['is_active'] === 1 || $headerSettings['portfolio']['is_active'] === 'true';
                $activeCategoriesCount = (new \App\Models\Category())->count(['status' => 'active']);
                if ($portfolioActive && $activeCategoriesCount > 0): 
            ?>
                <a href="<?= App::url('/projects') ?>" class="nav-link <?= str_starts_with($currentUrl, '/projects') ? 'active' : '' ?>">Works</a>
            <?php endif; ?>
            <a href="<?= App::url('/contact') ?>" class="btn btn-primary" style="margin-left: 1rem;">Let's Talk</a>
        </nav>

        <!-- Mobile Menu Button -->
        <button class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Toggle menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>
