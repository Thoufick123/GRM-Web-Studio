<?php
$pageCss = ['home.css'];
use App\Core\App;
?>

<header class="page-header reveal" style="padding: 6.5rem 0 2.5rem;">
    <div class="container">
        <span class="hero-eyebrow">Our Expertise</span>
        <h1 class="page-title">Services</h1>
        <p style="font-size: 1.25rem; max-width: 600px; margin: 0 auto;">
            Comprehensive digital solutions tailored to elevate your business.
        </p>
    </div>
</header>

<section class="section pt-0 modern-services-section" style="background: transparent; padding: 2rem 0 4rem;">
    <div class="container">
        <?php if (empty($services)): ?>
            <div style="text-align: center; padding: 4rem 0;">
                <p>No services found.</p>
            </div>
        <?php else: ?>
            <!-- Main Split Layout -->
            <div class="ms-split-layout">
                
                <!-- Left Side: Header & Service List -->
                <div class="ms-left-col reveal">
                    <div class="ms-header">
                        <span class="ms-eyebrow"><i class="fa-solid fa-layer-group"></i> OUR EXPERTISE</span>
                        <h2 class="ms-title">Comprehensive digital solutions.</h2>
                        <p class="ms-subtitle">We deliver end-to-end digital solutions tailored to elevate your business in the modern landscape.</p>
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
                        <div class="ms-service-item <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>" data-title="<?= $title ?>" data-desc="<?= htmlspecialchars($desc) ?>" data-features="<?= $features ?>" onclick="window.location.href='<?= App::url('/services/' . ($svc['slug'] ?? '')) ?>'">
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
            <div class="ms-bottom-strip reveal delay-300">
                <div class="ms-trust-item">
                    <div class="ms-trust-icon"><i class="fa-solid fa-shield-check"></i></div>
                    <div class="ms-trust-text">
                        <h5>Quality Focused</h5>
                        <p>We follow best practices to ensure top-notch quality.</p>
                    </div>
                </div>
                <div class="ms-trust-item">
                    <div class="ms-trust-icon"><i class="fa-solid fa-rocket"></i></div>
                    <div class="ms-trust-text">
                        <h5>Timely Delivery</h5>
                        <p>On-time delivery with agile and efficient process.</p>
                    </div>
                </div>
                <div class="ms-trust-item">
                    <div class="ms-trust-icon"><i class="fa-solid fa-headset"></i></div>
                    <div class="ms-trust-text">
                        <h5>24/7 Support</h5>
                        <p>We're here to support you whenever you need.</p>
                    </div>
                </div>
                <div class="ms-trust-item">
                    <div class="ms-trust-icon"><i class="fa-solid fa-user-group"></i></div>
                    <div class="ms-trust-text">
                        <h5>Client First</h5>
                        <p>Your success is our priority and we work like your partner.</p>
                    </div>
                </div>
            </div>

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
                            serviceItems.forEach(el => el.classList.remove('active'));
                            this.classList.add('active');
                            
                            const title = this.getAttribute('data-title');
                            const desc = this.getAttribute('data-desc');
                            const featuresStr = this.getAttribute('data-features');
                            
                            previewTitle.style.opacity = '0';
                            previewDesc.style.opacity = '0';
                            
                            setTimeout(() => {
                                previewTitle.innerText = title;
                                previewDesc.innerText = desc;
                                browserTitle.innerText = "We build " + title.toLowerCase() + " that drive success";
                                
                                if (featuresStr) {
                                    const featuresArray = featuresStr.split(',');
                                    previewFeatures.innerHTML = '';
                                    featuresArray.forEach(f => {
                                        previewFeatures.innerHTML += `<div class="ms-feature-item"><i class="fa-solid fa-circle-check"></i> <span>${f}</span></div>`;
                                    });
                                }
                                
                                previewTitle.style.opacity = '1';
                                previewDesc.style.opacity = '1';
                            }, 200);
                        });
                    });
                }
            });
            </script>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="section-sm">
    <div class="container reveal">
        <div class="cta-section float-anim">
            <h2>Not sure what you need?</h2>
            <p style="margin-bottom: 2rem;">Let's discuss your project and find the right solution together.</p>
            <a href="<?= App::url('/contact') ?>" class="btn btn-primary btn-glow">Get a Free Consultation</a>
        </div>
    </div>
</section>
