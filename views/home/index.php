<?php
use App\Core\App;
$pageJs = [];
?>

<?php $heroLayout = $hero['hero_layout'] ?? 'normal'; ?>

<!-- Hero Section -->
<?php if ($heroLayout === 'slider' && !empty($hero['slider_data'])): ?>
    <section class="hero-slider-section responsive-hero">
        <div class="swiper main-hero-swiper" style="width: 100%; height: 100%;">
            <div class="swiper-wrapper" style="width: 100%; height: 100%;">
                <?php foreach ($hero['slider_data'] as $slide): ?>
                    <?php if (($slide['status'] ?? 'active') === 'inactive') continue; ?>
                    <?php
                        $slideHeadline = trim($slide['headline'] ?? '');
                        $slideSubheadline = trim($slide['subheadline'] ?? '');
                        $hasSlideText = ($slideHeadline !== '' || $slideSubheadline !== '');
                    ?>
                    <div class="swiper-slide" style="width: 100%; height: 100%; position: relative; background-image: url('<?= htmlspecialchars($slide['image_url'] ?? '') ?>'); background-size: cover; background-position: center;">
                        <?php if ($hasSlideText): ?>
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1;"></div> <!-- Overlay -->
                        <div class="container" style="position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                            <div class="hero-content reveal" style="max-width: 800px; margin: 0 auto;">
                                <?php if ($slideHeadline !== ''): ?>
                                <h1 class="hero-title" style="color: #ffffff; font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 800; text-shadow: 0 4px 15px rgba(0,0,0,0.3); margin-bottom: 1.5rem; line-height: 1.1;">
                                    <?= htmlspecialchars($slideHeadline) ?>
                                </h1>
                                <?php endif; ?>
                                <?php if ($slideSubheadline !== ''): ?>
                                <p class="hero-subtitle" style="color: #ffffff; font-size: clamp(1.1rem, 2vw, 1.25rem); max-width: 600px; margin: 0 auto; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                                    <?= htmlspecialchars($slideSubheadline) ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Add Navigation -->
            <div class="swiper-button-next text-white d-none d-md-flex"></div>
            <div class="swiper-button-prev text-white d-none d-md-flex"></div>
        </div>
    </section>
    
    <!-- Initialize Hero Swiper -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof Swiper !== 'undefined') {
            new Swiper('.main-hero-swiper', {
                loop: true,
                autoplay: { delay: 5000, disableOnInteraction: false },
                effect: 'fade',
                fadeEffect: { crossFade: true },
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
            });
        }
    });
    </script>

<?php elseif ($heroLayout === 'mixed'): ?>
    <?php $mixed = $hero['mixed_data'] ?? []; ?>
    <section class="hero-mixed-section py-5" style="background: var(--color-bg-base); min-height: 80vh; display: flex; align-items: center;">
        <div class="container relative">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="hero-content reveal">
                        <?php if (!empty($hero['eyebrow'])): ?>
                            <span class="hero-eyebrow"><?= htmlspecialchars($hero['eyebrow']) ?></span>
                        <?php endif; ?>
                        
                        <h1 class="hero-title" style="font-size: 3.5rem; line-height: 1.2;">
                            <?= htmlspecialchars($mixed['headline'] ?? '') ?>
                        </h1>
                        
                        <p class="hero-subtitle mt-4 mb-4">
                            <?= htmlspecialchars($mixed['subheadline'] ?? '') ?>
                        </p>
                        
                        <div class="hero-actions delay-200">
                            <?php if (!empty($hero['ctaPrimary']['url'])): ?>
                                <a href="<?= App::url($hero['ctaPrimary']['url']) ?>" class="btn btn-primary btn-glow">
                                    <?= htmlspecialchars($hero['ctaPrimary']['text']) ?>
                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if (!empty($hero['ctaSecondary']['url'])): ?>
                                <a href="<?= App::url($hero['ctaSecondary']['url']) ?>" class="btn btn-outline ms-3">
                                    <?= htmlspecialchars($hero['ctaSecondary']['text']) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-mixed-image reveal-fade delay-300">
                        <?php if(!empty($mixed['image_url'])): ?>
                            <img src="<?= htmlspecialchars($mixed['image_url']) ?>" alt="Hero Image" class="img-fluid rounded-4 shadow-lg" style="object-fit: cover; width: 100%; max-height: 600px;">
                        <?php else: ?>
                            <div class="bg-secondary rounded-4 shadow-lg d-flex align-items-center justify-content-center text-white" style="height: 500px; width: 100%;">
                                <i class="fa-solid fa-image fa-3x"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php else: ?>
<!-- Normal Hero Section -->
<?php $bgImage = !empty($hero['image']['url']) ? $hero['image']['url'] : App::url('/assets/images/hero-bg.jpg'); ?>
<section class="hero">
    <div class="hero-bg" style="background-image: url('<?= htmlspecialchars($bgImage) ?>'); background-size: cover; background-position: center;"></div>
    <div class="container relative">
        <div class="hero-content reveal">
            <?php if (!empty($hero['eyebrow'])): ?>
                <span class="hero-eyebrow"><?= htmlspecialchars($hero['eyebrow']) ?></span>
            <?php endif; ?>
            
            <h1 class="hero-title">
                <?= htmlspecialchars($hero['headline'] ?? 'We Build Digital Excellence') ?>
            </h1>
            
            <p class="hero-subtitle">
                <?= htmlspecialchars($hero['subheadline'] ?? 'Transforming ideas into exceptional digital experiences.') ?>
            </p>
            
            <div class="hero-actions delay-200">
                <?php if (!empty($hero['ctaPrimary']['url'])): ?>
                    <a href="<?= App::url($hero['ctaPrimary']['url']) ?>" class="btn btn-primary btn-glow">
                        <?= htmlspecialchars($hero['ctaPrimary']['text']) ?>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                <?php endif; ?>
                
                <?php if (!empty($hero['ctaSecondary']['url'])): ?>
                    <a href="<?= App::url($hero['ctaSecondary']['url']) ?>" class="btn btn-outline">
                        <?= htmlspecialchars($hero['ctaSecondary']['text']) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Trust Strip / Stats -->
<?php if (!empty($hero['stats'])): ?>
<section class="trust-strip reveal">
    <div class="container">
        <div class="trust-content">
            <?php foreach ($hero['stats'] as $stat): ?>
                <div class="trust-stat">
                    <span class="trust-stat-val"><?= htmlspecialchars($stat['value']) ?></span>
                    <span class="trust-stat-label"><?= htmlspecialchars($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Clients / Partners Section -->
<?php 
$heroClientsActive = !isset($settings['hero_clients']['is_active']) 
    || $settings['hero_clients']['is_active'] === true 
    || $settings['hero_clients']['is_active'] === '1' 
    || $settings['hero_clients']['is_active'] === 1 
    || $settings['hero_clients']['is_active'] === 'true';
?>
<?php if ($heroClientsActive && !empty($clients)): ?>
<section class="section py-4" style="background: var(--color-bg-base); border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <h5 class="text-center mb-4" style="color: var(--color-text-secondary); font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase;">Trusted by amazing companies</h5>
        <div class="swiper clients-swiper">
            <div class="swiper-wrapper align-items-center">
                <?php foreach ($clients as $client): ?>
                    <div class="swiper-slide text-center">
                        <?php if (!empty($client['url']) && $client['url'] !== '-'): ?>
                        <a href="<?= htmlspecialchars($client['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <?php endif; ?>
                        
                        <?php if (!empty($client['logo']['url'])): ?>
                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;">
                                <img src="<?= htmlspecialchars($client['logo']['url']) ?>" alt="<?= htmlspecialchars($client['name']) ?>" style="max-width: 140px; max-height: 50px; transition: all 0.3s ease;">
                                <span style="font-weight: 500; font-size: 0.9rem; color: var(--color-text-secondary);"><?= htmlspecialchars($client['name']) ?></span>
                            </div>
                        <?php else: ?>
                            <span style="font-weight: bold; font-size: 1.2rem; color: var(--color-text-secondary);"><?= htmlspecialchars($client['name']) ?></span>
                        <?php endif; ?>

                        <?php if (!empty($client['url']) && $client['url'] !== '-'): ?>
                        </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if(typeof Swiper !== 'undefined') {
        new Swiper('.clients-swiper', {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                640: { slidesPerView: 3, spaceBetween: 40 },
                768: { slidesPerView: 4, spaceBetween: 40 },
                1024: { slidesPerView: 5, spaceBetween: 50 },
            }
        });
    }
});
</script>
<?php endif; ?>

<!-- Services Overview -->
<?php if (!empty($services) && (!isset($servicesSection['is_active']) || $servicesSection['is_active'] === '1')): ?>
<section class="section modern-services-section" id="services">
    <div class="container ">
        <!-- Main Split Layout -->
        <div class="ms-split-layout">
            
            <!-- Left Side: Header & Service List -->
            <div class="ms-left-col reveal">
                <?php
                    $ss = $servicesSection ?? [];
                    $ssEyebrow  = htmlspecialchars($ss['section_eyebrow']  ?? 'OUR SERVICES');
                    $ssTitle    = htmlspecialchars($ss['section_title']    ?? 'What we build for modern businesses.');
                    $ssSubtitle = htmlspecialchars($ss['section_subtitle'] ?? 'We deliver end-to-end digital solutions that help your brand grow, scale and lead in the digital world.');
                ?>
                <div class="ms-header">
                    <span class="ms-eyebrow"><i class="fa-solid fa-layer-group"></i> <?= $ssEyebrow ?></span>
                    <h2 class="ms-title"><?= $ssTitle ?></h2>
                    <p class="ms-subtitle"><?= $ssSubtitle ?></p>
                </div>
                
                <div class="ms-service-list">
                    <?php 
                        // We will display up to 6 services, or use fallbacks if there are fewer
                        $default_services = [
                            ['title' => 'Web Development', 'desc' => 'Fast, secure and scalable websites that drive results.', 'icon' => 'fa-solid fa-desktop'],
                            ['title' => 'Mobile Development', 'desc' => 'Cross-platform mobile apps that deliver seamless experiences.', 'icon' => 'fa-solid fa-mobile-screen'],
                            ['title' => 'E-Commerce Solutions', 'desc' => 'Powerful online stores with smooth payments and inventory control.', 'icon' => 'fa-solid fa-cart-shopping'],
                            ['title' => 'UI/UX Design', 'desc' => 'Beautiful, intuitive designs that enhance user experience.', 'icon' => 'fa-solid fa-pen-nib'],
                            ['title' => 'Cloud Solutions', 'desc' => 'Scalable cloud infrastructure for performance and reliability.', 'icon' => 'fa-solid fa-cloud'],
                            ['title' => 'Digital Marketing', 'desc' => 'Data-driven strategies to increase visibility and grow your brand.', 'icon' => 'fa-solid fa-bullhorn']
                        ];
                        
                        // Use DB services if they exist and are enough, otherwise map DB services onto defaults or just use DB services
                        $display_services = !empty($services) ? $services : $default_services;
                        
                        foreach(array_slice($display_services, 0, 6) as $index => $svc):
                            $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                            $icon = !empty($svc['icon']) ? $svc['icon'] : $default_services[$index]['icon'];
                            $title = htmlspecialchars($svc['title']);
                            $desc = htmlspecialchars(!empty($svc['shortDescription']) ? $svc['shortDescription'] : $default_services[$index]['desc']);
                            
                            // Features for right pane (mock data if not in DB)
                            $features = 'Responsive Design,Clean & Modern UI,SEO Friendly,High Performance,Secure & Scalable';
                    ?>
                    <div class="ms-service-item <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>" data-title="<?= $title ?>" data-desc="<?= htmlspecialchars($desc) ?>" data-features="<?= $features ?>">
                        <div class="ms-item-num"><?= $num ?></div>
                        <div class="ms-item-icon"><i class="<?= htmlspecialchars($icon) ?>"></i></div>
                        <div class="ms-item-content">
                            <h4><?= $title ?></h4>
                            <p><?= $desc ?></p>
                        </div>
                        <div class="ms-item-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Right Side: Preview Mockup -->
            <div class="ms-right-col reveal delay-200">
                <div class="ms-preview-pane">
                    
                    <!-- Dynamic Header -->
                    <div class="ms-preview-header">
                        <span class="ms-badge">FEATURED SERVICE</span>
                        <h3 id="ms-preview-title"><?= htmlspecialchars($display_services[0]['title'] ?? 'Web Development') ?></h3>
                        <p id="ms-preview-desc"><?= htmlspecialchars($display_services[0]['shortDescription'] ?? $default_services[0]['desc']) ?></p>
                    </div>
                    
                    <!-- Split Preview Body -->
                    <div class="ms-preview-body">
                        <!-- Left: Features List -->
                        <div class="ms-preview-features" id="ms-preview-features">
                            <div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>Responsive Design</span></div>
                            <div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>Clean & Modern UI</span></div>
                            <div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>SEO Friendly</span></div>
                            <div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>High Performance</span></div>
                            <div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>Secure & Scalable</span></div>
                        </div>
                        
                        <!-- Right: Browser Graphic Mockup -->
                        <div class="ms-browser-graphic">
                            <div class="ms-browser-top">
                                <span class="ms-dot red"></span>
                                <span class="ms-dot yellow"></span>
                                <span class="ms-dot green"></span>
                            </div>
                            <div class="ms-browser-content">
                                <div class="ms-browser-hero">
                                    <h4 id="ms-browser-title">We build digital products that drive success</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Floating Stat Cards -->
                    <div class="ms-stat-card ms-stat-left">
                        <span class="ms-stat-label">Growth This Month</span>
                        <span class="ms-stat-val">+48.2% <i class="fa-solid fa-arrow-trend-up"></i></span>
                        <div class="ms-stat-chart">
                            <svg viewBox="0 0 100 30"><path d="M0,25 Q10,25 20,20 T40,15 T60,25 T80,10 T100,5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        </div>
                    </div>
                    
                    <div class="ms-stat-card ms-stat-right">
                        <div class="ms-circular-progress">
                            <svg viewBox="0 0 36 36" class="circular-chart">
                              <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                              <path class="circle" stroke-dasharray="98, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                              <text x="18" y="20.35" class="percentage">98%</text>
                            </svg>
                        </div>
                        <span class="ms-stat-desc">Project Success Rate</span>
                    </div>
                    
                </div>
            </div>
            
        </div>
        
        <!-- Bottom Trust Strip -->
        <?php
            $defaultTrust = [
                ['icon' => 'fa-solid fa-shield-check', 'title' => 'Quality Focused',  'desc' => 'We follow best practices to ensure top-notch quality.'],
                ['icon' => 'fa-solid fa-rocket',        'title' => 'Timely Delivery',   'desc' => 'On-time delivery with agile and efficient process.'],
                ['icon' => 'fa-solid fa-headset',       'title' => '24/7 Support',      'desc' => "We're here to support you whenever you need."],
                ['icon' => 'fa-solid fa-user-group',    'title' => 'Client First',      'desc' => 'Your success is our priority and we work like your partner.'],
            ];
            $trustItems = !empty(($servicesSection ?? [])['trust_items']) ? $servicesSection['trust_items'] : $defaultTrust;
        ?>
        <div class="ms-bottom-strip reveal delay-300">
            <?php foreach ($trustItems as $ti): ?>
            <div class="ms-trust-item">
                <div class="ms-trust-icon"><i class="<?= htmlspecialchars($ti['icon']) ?>"></i></div>
                <div class="ms-trust-text">
                    <h5><?= htmlspecialchars($ti['title']) ?></h5>
                    <p><?= htmlspecialchars($ti['desc'] ?? '') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceItems = document.querySelectorAll('.ms-service-item');
    const previewTitle = document.getElementById('ms-preview-title');
    const previewDesc = document.getElementById('ms-preview-desc');
    const previewFeatures = document.getElementById('ms-preview-features');
    const browserTitle = document.getElementById('ms-browser-title');
    
    if(serviceItems.length > 0) {
        serviceItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                // Remove active class
                serviceItems.forEach(el => el.classList.remove('active'));
                
                // Add active class
                this.classList.add('active');
                
                // Update preview pane
                const title = this.getAttribute('data-title');
                const desc = this.getAttribute('data-desc');
                const featuresStr = this.getAttribute('data-features');
                
                // Animate out
                previewTitle.style.opacity = '0';
                previewDesc.style.opacity = '0';
                
                setTimeout(() => {
                    previewTitle.innerText = title;
                    previewDesc.innerText = desc;
                    browserTitle.innerText = "We build " + title.toLowerCase() + " that drive success";
                    
                    // Features update
                    if (featuresStr) {
                        const featuresArray = featuresStr.split(',');
                        previewFeatures.innerHTML = '';
                        featuresArray.forEach(f => {
                            previewFeatures.innerHTML += `<div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>${f}</span></div>`;
                        });
                    }
                    
                    // Animate in
                    previewTitle.style.opacity = '1';
                    previewDesc.style.opacity = '1';
                }, 200);
            });
        });
    }
});
</script>
<?php endif; ?>

<!-- Featured Projects -->
<?php if (!empty($projects)): ?>
<section class="section" style="padding-top: 6rem; padding-bottom: 2rem;">
    <div class="container">
        <!-- Section Header -->
        <div class="reveal" style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 1.5rem; margin-bottom: 3rem;">
            <div style="max-width: 700px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <span class="hero-eyebrow" style="margin-top: 0;">MY WORK</span>
                <h2 style="margin-top: 0; margin-bottom: 1rem;">Featured Projects</h2>
                <p style="color: var(--color-text-secondary); font-size: 1.1rem; line-height: 1.6; margin: 0;">
                    Here are some of the projects I've worked on. Each project<br>reflects my passion for building robust and user-friendly applications.
                </p>
            </div>
            <a href="<?= App::url('/projects') ?>" class="btn btn-outline">View All Works</a>
        </div>
        
        <!-- Projects Carousel -->
        <div class="scroll-container reveal delay-200">
            <div class="infinite-scroll">
                <?php 
                $carousel_projects = array_slice($projects, 0, 4);
                // Duplicate projects for seamless infinite loop
                $duplicated_projects = array_merge($carousel_projects, $carousel_projects);
                foreach ($duplicated_projects as $index => $project): 
                ?>
                <div class="featured-portfolio-card" onclick="this.classList.toggle('flipped')">
                    <!-- Project Image -->
                    <div class="card-image-wrapper">
                        <?php if (!empty($project['coverImage']['url'])): ?>
                            <img src="<?= htmlspecialchars($project['coverImage']['url']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                        <?php else: ?>
                            <div class="placeholder-img"></div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Project Content -->
                    <div class="card-content">
                        <?php
                            $cardBadge = trim((string)($project['industry'] ?? '')) !== ''
                                ? $project['industry']
                                : ($project['category']['name'] ?? '');
                            $cardDesc = trim((string)($project['shortDescription'] ?? ''));
                            if ($cardDesc === '') {
                                $fullDesc = trim(strip_tags((string)($project['description'] ?? '')));
                                if ($fullDesc !== '') {
                                    $cardDesc = mb_strlen($fullDesc) > 120 ? mb_substr($fullDesc, 0, 117) . '...' : $fullDesc;
                                } else {
                                    $cardDesc = 'A comprehensive project showcasing modern development practices and scalable architecture.';
                                }
                            }
                        ?>
                        <?php if (trim((string)$cardBadge) !== ''): ?>
                            <span class="card-category"><?= htmlspecialchars(strtoupper($cardBadge)) ?></span>
                        <?php endif; ?>
                        
                        <h3 class="card-title"><?= htmlspecialchars($project['title']) ?></h3>
                        
<<<<<<< HEAD
                        <?php if (!empty($project['shortDescription'])): ?>
                            <p class="card-desc">
                                <?= htmlspecialchars($project['shortDescription']) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($project['coverImage']['url'])): ?>
                            <div class="card-hover-logo">
                                <img src="<?= htmlspecialchars($project['coverImage']['url']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                            </div>
                        <?php endif; ?>
=======
                        <p class="card-desc">
                            <?= htmlspecialchars($cardDesc) ?>
                        </p>
>>>>>>> 1f67ffed7ae171c6493a298ef6d2925c460cc831
                        
                        <!-- Tech Stack / Services -->
                        <?php $techs = array_values(array_filter(array_map('trim', (array)($project['services'] ?? [])))); ?>
                        <?php if (!empty($techs)): ?>
                            <div class="card-tech-stack">
                                <?php foreach ($techs as $tech): ?>
                                    <span class="tech-pill"><?= htmlspecialchars($tech) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Actions -->
                        <div class="card-actions">
                            <?php if (!empty($project['projectUrl'])): ?>
                                <a href="<?= htmlspecialchars($project['projectUrl']) ?>" class="card-btn-primary" target="_blank" rel="noopener">
                                    Live Demo <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="<?= App::url('/projects/' . $project['slug']) ?>" class="card-btn-secondary">
                                    View Details <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?= App::url('/projects/' . $project['slug']) ?>" class="card-btn-primary">
                                    View Details <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- CTA Banner -->
        <div class="portfolio-cta-banner reveal delay-300">
            <div class="cta-banner-content">
                <div class="cta-icon-box">
                    <i class="fa-solid fa-rocket"></i>
                </div>
                <div class="cta-text">
                    <h4>Have a project in mind?</h4>
                    <p>Let's work together to bring your ideas to life.</p>
                </div>
            </div>
            <a href="<?= App::url('/contact') ?>" class="cta-banner-btn">
                Contact Me <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        
    </div>
</section>
<?php endif; ?>

<!-- Pricing Section -->
<?php $pricing = $settings['pricing'] ?? []; ?>
<?php 
    $activePricing = array_filter($pricing, function($plan) {
        return ($plan['status'] ?? 'active') !== 'inactive';
    });
?>
<?php if (!empty($activePricing)): ?>
<section class="section" id="pricing" style="background: var(--color-bg-elevated); padding-top: 3rem;">
    <div class="container">
        <div class="reveal" style="text-align: center; margin-bottom: 2rem;">
            <span class="hero-eyebrow">Pricing & Plans</span>
            <h2>Transparent Pricing for Every Need</h2>
            <p class="hero-subtitle" style="margin: 0 auto; color: var(--color-text-secondary);">Choose the right plan to accelerate your digital growth.</p>
        </div>
        
        <!-- Slider View for Pricing Cards -->
        <div class="swiper pricing-swiper reveal delay-200" style="padding-bottom: 3rem;">
            <div class="swiper-wrapper">
                <?php foreach ($activePricing as $plan): ?>
                    <div class="swiper-slide">
                        <div class="card pricing-card h-100 d-flex flex-column <?= !empty($plan['isFeatured']) ? 'featured' : '' ?>" style="margin: 0 auto; width: 100%; max-width: 360px;" data-tag="<?= htmlspecialchars($plan['featuredTag'] ?? 'Popular') ?>">
                            <div class="pricing-icon"><i class="<?= htmlspecialchars($plan['icon'] ?? 'fa-solid fa-star') ?>"></i></div>
                            <h3 class="pricing-title"><?= htmlspecialchars($plan['title']) ?></h3>
                            <?php 
                                $priceVal = htmlspecialchars($plan['price']);
                                if (preg_match('/^[0-9]/', $priceVal)) {
                                    $priceVal = '₹' . $priceVal;
                                }
                            ?>
                            <div class="pricing-price"><?= $priceVal ?><span class="pricing-period"><?= htmlspecialchars($plan['period']) ?></span></div>
                            <p class="pricing-desc"><?= htmlspecialchars($plan['description']) ?></p>
                            <ul class="pricing-features">
                                <?php foreach ($plan['features'] ?? [] as $feat): ?>
                                    <?php if (!empty($feat['included']) && $feat['included'] !== 'false'): ?>
                                        <li><i class="fa-solid fa-check"></i> <?= htmlspecialchars($feat['text']) ?></li>
                                    <?php else: ?>
                                        <li class="disabled"><i class="fa-solid fa-xmark"></i> <?= htmlspecialchars($feat['text']) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                            <div class="mt-auto pt-4 w-100">
                                <a href="<?= App::url($plan['buttonUrl'] ?? '/contact') ?>" class="btn <?= !empty($plan['isFeatured']) ? 'btn-primary' : 'btn-outline' ?>" style="width: 100%;"><?= htmlspecialchars($plan['buttonText'] ?? 'Get Started') ?></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if(typeof Swiper !== 'undefined') {
                new Swiper('.pricing-swiper', {
                    slidesPerView: 1,
                    slidesPerGroup: 1,
                    spaceBetween: 20,
                    pagination: { el: '.swiper-pagination', clickable: true },
                    breakpoints: {
                        768: { slidesPerView: 2, slidesPerGroup: 2, spaceBetween: 30 },
                        1024: { slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 30 }
                    }
                });
            }
        });
        </script>
    </div>
</section>
<?php endif; ?>

<!-- Stats Detail Card Section -->
<section class="section pt-5 pb-5">
    <div class="container reveal delay-200">
        <!-- Section Title -->
        <div class="text-center mb-5" style="z-index: 2; position: relative;">
            <span class="hero-eyebrow">Impact in Numbers</span>
            <h2 style="font-size: 2.5rem; font-weight: 700;">Our Success Story</h2>
        </div>

        <div class="stats-grid">
            <?php 
                $homeSettings = $settings['home'] ?? [];
                $defaultStats = [
                    ['icon' => 'fa-solid fa-briefcase', 'target' => '5', 'suffix' => '', 'decimals' => '0', 'title' => 'PROJECTS', 'subtitle' => 'Successfully Delivered'],
                    ['icon' => 'fa-solid fa-users', 'target' => '5', 'suffix' => '', 'decimals' => '0', 'title' => 'CLIENTS', 'subtitle' => 'Happy & Satisfied'],
                    ['icon' => 'fa-regular fa-calendar', 'target' => '1', 'suffix' => '+', 'decimals' => '0', 'title' => 'YEARS', 'subtitle' => 'Of Experience'],
                    ['icon' => 'fa-regular fa-star', 'target' => '4.6', 'suffix' => '', 'decimals' => '1', 'title' => 'RATING', 'subtitle' => 'Client Satisfaction'],
                ];
                $statsData = $homeSettings['stats'] ?? $defaultStats;
                
                $colors = [
                    ['c1' => '#a855f7', 'c2' => '#d946ef'],
                    ['c1' => '#3b82f6', 'c2' => '#60a5fa'],
                    ['c1' => '#10b981', 'c2' => '#34d399'],
                    ['c1' => '#f43f5e', 'c2' => '#fb923c']
                ];
            ?>
            <?php foreach ($statsData as $index => $stat): ?>
                <?php if (($stat['status'] ?? 'active') === 'inactive') continue; ?>
                <?php $color = $colors[$index % count($colors)]; ?>
                <div class="outer">
                    <div class="dot"></div>
                    <div class="uiverse-card">
                        <div class="ray"></div>
                        <div class="stat-icon-wrapper" style="--c1: <?= $color['c1'] ?>; --c2: <?= $color['c2'] ?>;">
                            <i class="<?= htmlspecialchars($stat['icon']) ?>"></i>
                        </div>
                        <div class="text count-up" data-target="<?= htmlspecialchars($stat['target']) ?>" <?= !empty($stat['suffix']) ? 'data-suffix="'.htmlspecialchars($stat['suffix']).'"' : '' ?> <?= !empty($stat['decimals']) && $stat['decimals'] > 0 ? 'data-decimals="'.htmlspecialchars($stat['decimals']).'"' : '' ?>>0</div>
                        <div class="stat-title"><?= htmlspecialchars($stat['title']) ?></div>
                        <div class="stat-subtitle"><?= htmlspecialchars($stat['subtitle']) ?></div>
                        <div class="line topl"></div>
                        <div class="line leftl"></div>
                        <div class="line bottoml"></div>
                        <div class="line rightl"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    gap: 2rem;
    text-align: center;
}

@media (min-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

.responsive-hero {
    position: relative;
    overflow: hidden;
    height: 60vh;
    min-height: 400px;
}
@media (min-width: 768px) {
    .responsive-hero {
        height: 100vh;
        min-height: 600px;
    }
}

/* Base (Light Theme) */
.outer {
  width: 100%;
  border-radius: 10px;
  padding: 1px;
  background: radial-gradient(circle 230px at 0% 0%, #dcdcdc, #ffffff);
  position: relative;
  overflow: hidden;
}

[data-theme="dark"] .outer {
  background: radial-gradient(circle 230px at 0% 0%, #ffffff, #0c0d0d);
}

.dot {
  width: 5px;
  aspect-ratio: 1;
  position: absolute;
  background-color: #555;
  box-shadow: 0 0 10px #888;
  border-radius: 100px;
  z-index: 2;
  right: 10%;
  top: 10%;
  animation: moveDot 6s linear infinite;
}

[data-theme="dark"] .dot {
  background-color: #fff;
  box-shadow: 0 0 10px #ffffff;
}

@keyframes moveDot {
  0%, 100% { top: 10%; right: 10%; }
  25% { top: 10%; right: calc(100% - 35px); }
  50% { top: calc(100% - 30px); right: calc(100% - 35px); }
  75% { top: calc(100% - 30px); right: 10%; }
}

/* Internal Card */
.uiverse-card {
  z-index: 1;
  width: 100%;
  height: 100%;
  border-radius: 9px;
  border: solid 1px #e0e0e0;
  background-size: 20px 20px;
  background: radial-gradient(circle 280px at 0% 0%, #f9f9f9, #ffffff);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  flex-direction: column;
  color: var(--color-text-main);
  padding: 1.5rem 1rem;
}

[data-theme="dark"] .uiverse-card {
  border: solid 1px #202222;
  background: radial-gradient(circle 280px at 0% 0%, #444444, #0c0d0d);
  color: #fff;
}

.ray {
  width: 100%;
  height: 45px;
  border-radius: 100px;
  position: absolute;
  background-color: #888;
  opacity: 0.1;
  box-shadow: 0 0 50px #000;
  filter: blur(10px);
  transform-origin: 10%;
  top: 0%;
  left: 0;
  transform: rotate(40deg);
  pointer-events: none;
}

[data-theme="dark"] .ray {
  background-color: #c7c7c7;
  opacity: 0.15;
  box-shadow: 0 0 50px #fff;
}

/* Text gradient */
.uiverse-card .text {
  font-weight: bolder;
  font-size: 2.5rem;
  background: linear-gradient(45deg, #ffffff 4%, #333, #ffffff);
  background-clip: text;
  -webkit-background-clip: text;
  color: transparent;
  margin-bottom: 0.5rem;
  line-height: 1;
  z-index: 2;
}

[data-theme="dark"] .uiverse-card .text {
  background: linear-gradient(45deg, #000000 4%, #fff, #000);
  background-clip: text;
  -webkit-background-clip: text;
}

.line {
  width: 100%;
  height: 1px;
  position: absolute;
  background-color: #eaeaea;
  pointer-events: none;
}

[data-theme="dark"] .line {
  background-color: #2c2c2c;
}

.topl { top: 10%; background: linear-gradient(90deg, #dddddd 30%, #f0f0f0 70%); }
[data-theme="dark"] .topl { background: linear-gradient(90deg, #888888 30%, #1d1f1f 70%); }

.bottoml { bottom: 10%; }

.leftl { left: 10%; width: 1px; height: 100%; background: linear-gradient(180deg, #dddddd 30%, #f0f0f0 70%); }
[data-theme="dark"] .leftl { background: linear-gradient(180deg, #747474 30%, #222424 70%); }

.rightl { right: 10%; width: 1px; height: 100%; }

/* Icon wrappers */
.stat-icon-wrapper {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    position: relative;
    color: var(--c1);
    background: rgba(0,0,0,0.03);
    margin-top: 15px;
    margin-bottom: 1rem;
    z-index: 2;
}

[data-theme="dark"] .stat-icon-wrapper {
    background: rgba(255,255,255,0.02);
}

.stat-icon-wrapper::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 50%;
    padding: 2px;
    background: linear-gradient(135deg, var(--c1), transparent, transparent, var(--c2));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    opacity: 0.6;
}

.stat-title {
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    z-index: 2;
}

.stat-subtitle {
    font-size: 0.8rem;
    z-index: 2;
    margin-bottom: 0;
    color: var(--color-text-secondary);
}
</style>

<!-- Testimonials Section -->
<?php if (!empty($testimonials)): ?>
<section class="section" id="testimonials" style="background: var(--color-bg-alt); padding-top: 4rem; padding-bottom: 4rem;">
    <div class="container">
        <div class="reveal" style="text-align: center; margin-bottom: 3rem;">
            <span class="hero-eyebrow">Client Feedback</span>
            <h2>What People Say</h2>
            <p class="hero-subtitle" style="margin: 0 auto; color: var(--color-text-secondary);">Real words from our amazing clients and partners.</p>
        </div>
        
        <div class="swiper testimonials-swiper reveal delay-200" style="padding-bottom: 3rem;">
            <div class="swiper-wrapper">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="swiper-slide">
                        <div class="card h-100 d-flex flex-column testimonial-card" style="border: 1px solid var(--color-border); border-radius: 12px; padding: 2rem; background: var(--color-bg-elevated);">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <?php if (!empty($testimonial['avatar']['url'])): ?>
                                    <img src="<?= htmlspecialchars($testimonial['avatar']['url']) ?>" alt="<?= htmlspecialchars($testimonial['name']) ?>" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--color-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">
                                        <?= strtoupper(substr($testimonial['name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h5 style="margin: 0; font-weight: bold; font-size: 1.1rem;"><?= htmlspecialchars($testimonial['name']) ?></h5>
                                    <span style="font-size: 0.85rem; color: var(--color-text-secondary);"><?= htmlspecialchars($testimonial['role'] ?? '') ?><?= !empty($testimonial['company']) ? ' @ ' . htmlspecialchars($testimonial['company']) : '' ?></span>
                                </div>
                            </div>
                            
                            <div class="mb-3" style="color: #f59e0b;">
                                <?php 
                                    $rating = intval($testimonial['rating'] ?? 5);
                                    for($i=1; $i<=5; $i++) {
                                        echo $i <= $rating ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
                                    }
                                ?>
                            </div>
                            
                            <p style="font-size: 1rem; line-height: 1.6; color: var(--color-text-primary); font-style: italic; margin-bottom: 0;">
                                "<?= htmlspecialchars($testimonial['quote'] ?? '') ?>"
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if(typeof Swiper !== 'undefined') {
                new Swiper('.testimonials-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                    },
                    pagination: { el: '.testimonials-swiper .swiper-pagination', clickable: true },
                    breakpoints: {
                        768: { slidesPerView: 2, spaceBetween: 30 },
                        1024: { slidesPerView: 3, spaceBetween: 30 }
                    }
                });
            }
        });
        </script>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section-sm">
    <div class="container reveal">
        <div class="cta-section float-anim">
            <h2>Ready to start your next project?</h2>
            <p style="font-size: 1.125rem; max-width: 600px; margin: 0 auto; color: rgba(255,255,255,0.8);">
                Let's collaborate to build something extraordinary. Our team is ready to turn your vision into reality.
            </p>
            <a href="<?= App::url('/contact') ?>" class="btn btn-primary btn-glow" style="font-size: 1.125rem; padding: 1rem 2rem;">
                Get in Touch <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pricingGrid = document.querySelector('.pricing-grid');
    if (pricingGrid && window.innerWidth <= 768) {
        let scrollAmount = 0;
        let slideTimer;
        
        const autoSlide = () => {
            const card = pricingGrid.querySelector('.pricing-card');
            if (!card) return;
            
            const cardWidth = card.offsetWidth + 20;
            scrollAmount += cardWidth;
            
            if (scrollAmount >= (pricingGrid.scrollWidth - pricingGrid.clientWidth + 10)) {
                scrollAmount = 0;
            }
            
            pricingGrid.scrollTo({
                top: 0,
                left: scrollAmount,
                behavior: 'smooth'
            });
        };
        
        slideTimer = setInterval(autoSlide, 3500);
        
        // Pause on manual interaction
        pricingGrid.addEventListener('touchstart', () => clearInterval(slideTimer));
        pricingGrid.addEventListener('mouseenter', () => clearInterval(slideTimer));
    }

    // Stats counter animation
    const countElements = document.querySelectorAll('.count-up');
    const statsSection = document.querySelector('.stats-grid');
    let counted = false;

    if (countElements.length > 0 && statsSection) {
        const startCounting = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !counted) {
                    counted = true;
                    countElements.forEach(el => {
                        const target = parseFloat(el.getAttribute('data-target'));
                        const duration = 2500; // 2.5 seconds
                        const decimals = parseInt(el.getAttribute('data-decimals')) || 0;
                        const suffix = el.getAttribute('data-suffix') || '';
                        
                        let startTimestamp = null;
                        const step = (timestamp) => {
                            if (!startTimestamp) startTimestamp = timestamp;
                            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                            
                            // EaseInOut function for slow start, fast middle, slow end
                            const easeInOutQuad = t => t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
                            const easeProgress = easeInOutQuad(progress);
                            const current = easeProgress * target;
                            
                            el.innerText = current.toFixed(decimals) + suffix;
                            
                            if (progress < 1) {
                                window.requestAnimationFrame(step);
                            } else {
                                el.innerText = target.toFixed(decimals) + suffix;
                            }
                        };
                        window.requestAnimationFrame(step);
                    });
                }
            });
        };
        
        const statsObserver = new IntersectionObserver(startCounting, {
            threshold: 0.15
        });
        statsObserver.observe(statsSection);
    }
});
</script>
