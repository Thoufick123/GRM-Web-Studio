<?php
use App\Core\App;
use App\Core\Auth;
use App\Core\Session;
$user = Auth::user();
$siteSettings = $settings ?? (new \App\Models\SiteSettings())->getSettings();
$cmsLogoUrl = !empty($siteSettings['company']['logo']['url']) ? $siteSettings['company']['logo']['url'] : App::asset('images/grm-logo.jpeg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard' ?> | Admin Panel</title>
    <link rel="icon" href="<?= htmlspecialchars($cmsLogoUrl) ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS for Admin -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Admin CSS -->
    <link href="<?= App::asset('css/admin-theme.css') ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <nav id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon bg-transparent">
                <img src="<?= htmlspecialchars($cmsLogoUrl) ?>" alt="CMS Logo" style="width: 42px; height: 42px; border-radius: 10px; object-fit: cover; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            </div>
            <h5><?= htmlspecialchars(!empty($siteSettings['company']['name']) ? $siteSettings['company']['name'] : 'GRM Admin') ?></h5>
        </div>
        
        <?php $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
        
        <div class="nav-flex-column pb-4">
            <a href="<?= App::url('/admin') ?>" class="nav-link <?= $path === '/admin' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-simple"></i> <span class="nav-text">Dashboard</span>
            </a>
            
            <h6 class="sidebar-heading px-4 mt-3 mb-1 text-uppercase text-muted" style="font-size: 0.75rem; width: 100%;"><span class="nav-text">Content</span></h6>
            
            <a href="<?= App::url('/admin/projects') ?>" class="nav-link <?= str_starts_with($path, '/admin/projects') ? 'active' : '' ?>">
                <i class="fa-solid fa-briefcase"></i> <span class="nav-text">Projects</span>
            </a>
            
            <a href="<?= App::url('/admin/services') ?>" class="nav-link <?= str_starts_with($path, '/admin/services') ? 'active' : '' ?>">
                <i class="fa-solid fa-layer-group"></i> <span class="nav-text">Services</span>
            </a>
            
            <a href="<?= App::url('/admin/categories') ?>" class="nav-link <?= str_starts_with($path, '/admin/categories') ? 'active' : '' ?>">
                <i class="fa-solid fa-tags"></i> <span class="nav-text">Categories</span>
            </a>
            
            <h6 class="sidebar-heading px-4 mt-3 mb-1 text-uppercase text-muted" style="font-size: 0.75rem; width: 100%;"><span class="nav-text">Company</span></h6>
            
            <a href="<?= App::url('/admin/team') ?>" class="nav-link <?= str_starts_with($path, '/admin/team') ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> <span class="nav-text">Team</span>
            </a>
            
            <a href="<?= App::url('/admin/clients') ?>" class="nav-link <?= str_starts_with($path, '/admin/clients') ? 'active' : '' ?>">
                <i class="fa-solid fa-handshake"></i> <span class="nav-text">Hero Banner Clients</span>
            </a>
            
            <a href="<?= App::url('/admin/testimonials') ?>" class="nav-link <?= str_starts_with($path, '/admin/testimonials') ? 'active' : '' ?>">
                <i class="fa-solid fa-quote-left"></i> <span class="nav-text">Client Ratings</span>
            </a>
            
            <h6 class="sidebar-heading px-4 mt-3 mb-1 text-uppercase text-muted" style="font-size: 0.75rem; width: 100%;"><span class="nav-text">Management</span></h6>
            
            <a href="<?= App::url('/admin/inquiries') ?>" class="nav-link position-relative <?= str_starts_with($path, '/admin/inquiries') ? 'active' : '' ?>">
                <i class="fa-regular fa-envelope"></i> 
                <span class="nav-text d-flex justify-content-between align-items-center flex-grow-1 pe-2">
                    <span>Inquiries</span>
                    <?php if (!empty($todayInquiryCount) && $todayInquiryCount > 0): ?>
                        <span class="badge bg-danger rounded-pill px-2 py-0.5 ms-2 shadow-sm" style="font-size: 0.72rem; font-weight: 700;" title="<?= $todayInquiryCount ?> new inquiries today"><?= $todayInquiryCount ?></span>
                    <?php endif; ?>
                </span>
            </a>
            
            <a href="<?= App::url('/admin/media') ?>" class="nav-link <?= str_starts_with($path, '/admin/media') ? 'active' : '' ?>">
                <i class="fa-regular fa-image"></i> <span class="nav-text">Media Library</span>
            </a>
            
            <h6 class="sidebar-heading px-4 mt-3 mb-1 text-uppercase text-muted" style="font-size: 0.75rem; width: 100%;"><span class="nav-text">System</span></h6>
            
            <div class="nav-item-group <?= str_starts_with($path, '/admin/settings') ? 'active' : '' ?>">
                <a class="nav-link <?= str_starts_with($path, '/admin/settings') ? 'active' : '' ?>" href="<?= App::url('/admin/settings/general') ?>">
                    <i class="fa-solid fa-sliders"></i> 
                    <span class="nav-text w-100 d-flex justify-content-between align-items-center">
                        CMS Settings
                        <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; transition: transform 0.3s ease;"></i>
                    </span>
                </a>
                <div class="nav-submenu w-100">
                    <div class="nav-flex-column w-100 mt-1 pb-2">
                        <a href="<?= App::url('/admin/settings/general') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/general') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-cog" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">General</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/social') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/social') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-share-nodes" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Social Links</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/home') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/home') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-chart-line" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Success Story</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/seo') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/seo') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-search" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">SEO</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/hero') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/hero') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-image" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Hero Section</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/about') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/about') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-address-card" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">About Page</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/pricing') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/pricing') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-money-bill" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Pricing Cards</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/footer') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/footer') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-link" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Quick links</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/services') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/services') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-layer-group" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Services Section</span>
                        </a>
                        <a href="<?= App::url('/admin/settings/security') ?>" class="nav-link <?= str_starts_with($path, '/admin/settings/security') ? 'active' : 'text-secondary' ?>" style="height: 40px;">
                            <i class="fa-solid fa-shield-halved" style="font-size: 1rem;"></i> <span class="nav-text" style="font-size: 0.85rem;">Security</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="sidebar-bottom">
            <form action="<?= App::url('/admin/logout') ?>" method="POST" class="m-0 p-0 w-100">
                <input type="hidden" name="_csrf_token" value="<?= \App\Core\Csrf::token() ?>">
                <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> <span class="nav-text">Logout</span>
                </button>
            </form>
        </div>
    </nav>

    <div id="content">
        <header class="admin-header" style="padding: 1rem 2.25rem;">
            <div class="header-title">
                <h4 style="font-weight: 700; letter-spacing: -0.5px; font-size: 1.5rem; margin-bottom: 0.25rem;"><?= htmlspecialchars($title ?? 'Dashboard') ?></h4>
                <p style="font-size: 0.9rem;">Overview of your business performance</p>
            </div>
            
            <div class="header-actions">
                <div class="search-bar d-none d-md-block">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="global-search-input" class="form-control" placeholder="Search anything...">
                </div>
                
                <div class="dropdown">
                    <button class="action-icon border-0 bg-transparent" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                        <i class="fa-regular fa-bell"></i>
                        <?php if (isset($newInquiryCount) && $newInquiryCount > 0): ?>
                            <span class="badge bg-danger"><?= $newInquiryCount ?></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0 notification-dropdown" aria-labelledby="notificationDropdown" style="width: 360px; max-height: 480px; overflow: hidden; border-radius: 12px;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <h6 class="mb-0 fw-bold">Notifications</h6>
                            <?php if (!empty($newInquiryCount) && $newInquiryCount > 0): ?>
                                <span class="badge bg-danger rounded-pill"><?= $newInquiryCount ?> New</span>
                            <?php endif; ?>
                        </div>
                        <div style="overflow-y: auto; max-height: 360px;">
                            <?php if (!empty($recentInquiries)): ?>
                                <?php foreach ($recentInquiries as $inq): ?>
                                    <?php 
                                        $isNew = ($inq['status'] ?? 'new') === 'new';
                                        $createdAt = '';
                                        if (!empty($inq['createdAt'])) {
                                            try {
                                                $ts = $inq['createdAt'] instanceof \MongoDB\BSON\UTCDateTime
                                                    ? $inq['createdAt']->toDateTime()->setTimezone(new DateTimeZone('Asia/Kolkata'))
                                                    : (new DateTime($inq['createdAt']))->setTimezone(new DateTimeZone('Asia/Kolkata'));
                                                $createdAt = $ts->format('M d, h:i A');
                                            } catch(\Exception $e) { $createdAt = ''; }
                                        }
                                    ?>
                                    <a href="<?= App::url('/admin/inquiries/view/' . $inq['_id']) ?>" class="d-flex align-items-start p-3 border-bottom notification-item text-decoration-none text-dark <?= $isNew ? 'unread' : '' ?>" style="gap: 12px;">
                                        <div class="flex-shrink-0 mt-1">
                                            <div class="notification-avatar <?= $isNew ? 'new' : '' ?>">
                                                <i class="fa-solid fa-envelope"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="fw-semibold text-truncate" style="font-size: 0.875rem; max-width: 160px;"><?= htmlspecialchars($inq['name'] ?? 'Unknown') ?></span>
                                                <?php if ($isNew): ?><span class="badge bg-primary" style="font-size: 0.65rem;">NEW</span><?php endif; ?>
                                            </div>
                                            <p class="mb-1 text-truncate text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($inq['message'] ?? '') ?></p>
                                            <div class="d-flex align-items-center gap-2">
                                                <small class="text-muted" style="font-size: 0.72rem;"><i class="fa-regular fa-clock me-1"></i><?= $createdAt ?></small>
                                                <?php if (!empty($inq['service'])): ?>
                                                    <span class="badge bg-light text-dark" style="font-size: 0.65rem;"><?= htmlspecialchars($inq['service']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-bell-slash fa-2x mb-2 d-block"></i>
                                    <small>No notifications yet</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-2 border-top text-center bg-light">
                            <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-sm btn-primary w-100">
                                <i class="fa-solid fa-inbox me-1"></i> View All Inquiries
                            </a>
                        </div>
                    </div>
                </div>
                
                <a href="#" class="action-icon" id="dark-theme-toggle" title="Toggle Dark/Light Theme" aria-label="Toggle Dark/Light Theme">
                    <i class="fa-regular fa-moon"></i>
                </a>
                
                <div class="dropdown">
                    <button class="user-profile" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 50%; font-weight: 600;">
                            <?= strtoupper(substr($user['name'] ?? 'Super Admin', 0, 2)) ?>
                        </div>
                        <div class="user-info d-none d-md-flex">
                            <span class="name"><?= htmlspecialchars($user['name'] ?? 'Super Admin') ?></span>
                            <span class="role">Administrator</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-muted ms-1" style="font-size: 0.8rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="userMenu">
                        <li><a class="dropdown-item" href="<?= App::url('/') ?>" target="_blank"><i class="fa-solid fa-globe fa-fw me-2"></i> View Site</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?= App::url('/admin/logout') ?>" method="POST" class="m-0 p-0">
                                <input type="hidden" name="_csrf_token" value="<?= \App\Core\Csrf::token() ?>">
                                <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-sign-out-alt fa-fw me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="main-container">
            <?php if (Session::hasFlash('success') || Session::hasFlash('error')): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.onmouseenter = Swal.stopTimer;
                                toast.onmouseleave = Swal.resumeTimer;
                            }
                        });

                        <?php if (Session::hasFlash('success')): ?>
                            <?php foreach (Session::getFlash('success') as $msg): ?>
                                Toast.fire({
                                    icon: "success",
                                    title: <?= json_encode($msg) ?>
                                });
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (Session::hasFlash('error')): ?>
                            <?php foreach (Session::getFlash('error') as $msg): ?>
                                Toast.fire({
                                    icon: "error",
                                    title: <?= json_encode($msg) ?>
                                });
                            <?php endforeach; ?>
                        <?php endif; ?>
                    });
                </script>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if (isset($pageJs)): ?>
        <?php foreach ($pageJs as $jsFile): ?>
            <script src="<?= App::asset('js/admin/' . $jsFile) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Global Search Filter Logic
            const searchInput = document.getElementById('global-search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const tableBodies = document.querySelectorAll('table tbody');
                    
                    tableBodies.forEach(tbody => {
                        const rows = tbody.querySelectorAll('tr');
                        rows.forEach(row => {
                            // Don't hide 'No records found' rows if they are the only row
                            if (rows.length === 1 && row.cells.length === 1) {
                                return;
                            }
                            
                            const text = row.textContent.toLowerCase();
                            if (text.includes(searchTerm)) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        });
                    });
                });
            }

            // Dark Theme Toggle Logic
            const themeToggle = document.getElementById('dark-theme-toggle');
            if (themeToggle) {
                const themeIcon = themeToggle.querySelector('i');
                
                // Check saved theme or system preference
                const savedTheme = localStorage.getItem('adminTheme');
                if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.body.classList.add('dark-theme');
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
                
                themeToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.toggle('dark-theme');
                    
                    if (document.body.classList.contains('dark-theme')) {
                        localStorage.setItem('adminTheme', 'dark');
                        themeIcon.classList.remove('fa-moon');
                        themeIcon.classList.add('fa-sun');
                    } else {
                        localStorage.setItem('adminTheme', 'light');
                        themeIcon.classList.remove('fa-sun');
                        themeIcon.classList.add('fa-moon');
                    }
                });
            }

            // Find all file inputs that accept images
            const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
            
            fileInputs.forEach(input => {
                input.addEventListener('change', function(e) {
                    const file = this.files[0];
                    let previewContainer = input.previousElementSibling;
                    
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            let img;
                            
                            // Check if our preview container already exists
                            if (previewContainer && previewContainer.classList.contains('js-image-preview-container')) {
                                img = previewContainer.querySelector('img');
                            } else {
                                // Create the container if it doesn't exist
                                previewContainer = document.createElement('div');
                                previewContainer.className = 'mb-2 js-image-preview-container';
                                
                                img = document.createElement('img');
                                img.style.maxHeight = '150px';
                                img.className = 'img-thumbnail';
                                img.style.borderRadius = '4px';
                                
                                previewContainer.appendChild(img);
                                input.parentNode.insertBefore(previewContainer, input);
                            }
                            
                            previewContainer.style.position = 'relative';
                            previewContainer.style.display = 'inline-block';
                            
                            // Check if remove button exists
                            let removeBtn = previewContainer.querySelector('.js-image-remove-btn');
                            if (!removeBtn) {
                                removeBtn = document.createElement('button');
                                removeBtn.type = 'button';
                                removeBtn.className = 'btn btn-danger js-image-remove-btn rounded-circle shadow';
                                removeBtn.innerHTML = '<i class="fa-solid fa-times"></i>';
                                removeBtn.style.position = 'absolute';
                                removeBtn.style.top = '-10px';
                                removeBtn.style.right = '-10px';
                                removeBtn.style.width = '26px';
                                removeBtn.style.height = '26px';
                                removeBtn.style.padding = '0';
                                removeBtn.style.display = 'flex';
                                removeBtn.style.alignItems = 'center';
                                removeBtn.style.justifyContent = 'center';
                                removeBtn.style.fontSize = '12px';
                                removeBtn.style.zIndex = '10';
                                
                                removeBtn.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    input.value = '';
                                    previewContainer.style.display = 'none';
                                });
                                
                                previewContainer.appendChild(removeBtn);
                            }
                            
                            // Update the image source
                            img.src = e.target.result;
                            removeBtn.style.display = 'flex';
                        }
                        reader.readAsDataURL(file);
                    } else if (previewContainer && previewContainer.classList.contains('js-image-preview-container')) {
                        // User cancelled the file dialog
                        previewContainer.style.display = 'none';
                    }
                });
            });

            // Enhance native <select class="form-select"> with sleek #6E56CF custom dropdown
            function enhanceAdminSelect(selectEl) {
                if (!selectEl || selectEl.dataset.grmEnhanced === '1') return;
                selectEl.dataset.grmEnhanced = '1';

                const wrap = document.createElement('div');
                wrap.className = 'grm-select-wrap' + (selectEl.classList.contains('form-select-sm') ? ' is-sm' : '');

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'grm-select-trigger';

                const labelSpan = document.createElement('span');
                labelSpan.className = 'grm-select-label';

                const arrow = document.createElement('i');
                arrow.className = 'fa-solid fa-chevron-down grm-select-arrow';

                trigger.appendChild(labelSpan);
                trigger.appendChild(arrow);

                const menu = document.createElement('div');
                menu.className = 'grm-select-menu';

                function syncFromSelect() {
                    const selectedOpt = selectEl.options[selectEl.selectedIndex];
                    labelSpan.textContent = selectedOpt ? selectedOpt.text : '';
                    menu.innerHTML = '';
                    Array.from(selectEl.options).forEach((opt, idx) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'grm-select-option' + (idx === selectEl.selectedIndex ? ' is-selected' : '');
                        btn.textContent = opt.text;
                        if (idx === selectEl.selectedIndex) {
                            const check = document.createElement('i');
                            check.className = 'fa-solid fa-check';
                            check.style.fontSize = '0.75rem';
                            btn.appendChild(check);
                        }
                        btn.addEventListener('click', function(e) {
                            e.stopPropagation();
                            selectEl.selectedIndex = idx;
                            selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                            syncFromSelect();
                            wrap.classList.remove('open');
                        });
                        menu.appendChild(btn);
                    });
                }

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const wasOpen = wrap.classList.contains('open');
                    document.querySelectorAll('.grm-select-wrap.open').forEach(w => w.classList.remove('open'));
                    if (!wasOpen) wrap.classList.add('open');
                });

                selectEl.addEventListener('change', syncFromSelect);

                selectEl.style.display = 'none';
                selectEl.parentNode.insertBefore(wrap, selectEl);
                wrap.appendChild(selectEl);
                wrap.appendChild(trigger);
                wrap.appendChild(menu);
                syncFromSelect();
            }

            document.querySelectorAll('select.form-select').forEach(enhanceAdminSelect);

            document.addEventListener('click', function() {
                document.querySelectorAll('.grm-select-wrap.open').forEach(w => w.classList.remove('open'));
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.grm-select-wrap.open').forEach(w => w.classList.remove('open'));
                }
            });
        });
    </script>
</body>
</html>
