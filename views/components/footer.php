<?php
use App\Core\App;
?>
<footer class="footer">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">
            
            <!-- Brand -->
            <div>
                <a href="<?= App::url('/') ?>" class="logo" style="margin-bottom: 1rem; align-items: center;">
                    <img src="<?= App::asset('images/grm-logo.jpeg') ?>" alt="Logo" style="height: 48px; width: 48px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <span style="margin-left: 10px; font-weight: 700; color: var(--color-text-primary);">GRM Web Studio</span>
                </a>
                <p><?= htmlspecialchars($settings['company']['tagline'] ?? '') ?></p>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <?php if (!empty($settings['social']['linkedin']) && !empty($settings['social']['linkedin_active'])): ?>
                        <a href="<?= htmlspecialchars($settings['social']['linkedin']) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin" style="font-size: 1.5rem;"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social']['twitter']) && !empty($settings['social']['twitter_active'])): ?>
                        <a href="<?= htmlspecialchars($settings['social']['twitter']) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-twitter" style="font-size: 1.5rem;"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social']['instagram']) && !empty($settings['social']['instagram_active'])): ?>
                        <a href="<?= htmlspecialchars($settings['social']['instagram']) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-instagram" style="font-size: 1.5rem;"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Links -->
            <?php 
            $quickLinksActive = !isset($settings['footer']['quick_links_active']) || $settings['footer']['quick_links_active'] === true || $settings['footer']['quick_links_active'] === '1' || $settings['footer']['quick_links_active'] === 1 || $settings['footer']['quick_links_active'] === 'true';
            ?>
            <?php if ($quickLinksActive): ?>
            <div>
                <h4 style="margin-bottom: 1.5rem;">Quick Links</h4>
                <ul style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php if (isset($settings['footer_links']) && is_array($settings['footer_links'])): ?>
                        <?php foreach ($settings['footer_links'] as $link): ?>
                            <?php 
                            $isLinkActive = !isset($link['is_active']) || $link['is_active'] === true || $link['is_active'] === '1' || $link['is_active'] === 1 || $link['is_active'] === 'true';
                            ?>
                            <?php if ($isLinkActive): ?>
                                <li><a href="<?= App::url($link['url'] ?? '/') ?>"><?= htmlspecialchars($link['title'] ?? '') ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="<?= App::url('/') ?>">Home</a></li>
                        <li><a href="<?= App::url('/about') ?>">About Us</a></li>
                        <li><a href="<?= App::url('/services') ?>">Services</a></li>
                        <li><a href="<?= App::url('/projects') ?>">Portfolio</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Contact -->
            <div>
                <h4 style="margin-bottom: 1.5rem;">Contact</h4>
                <ul style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php if (!empty($settings['contact']['email'])): ?>
                        <li><i class="fa-solid fa-envelope" style="margin-right: 0.5rem; color: var(--color-primary);"></i> <a href="mailto:<?= htmlspecialchars($settings['contact']['email']) ?>"><?= htmlspecialchars($settings['contact']['email']) ?></a></li>
                    <?php endif; ?>
                        <li><i class="fa-solid fa-phone" style="margin-right: 0.5rem; color: var(--color-primary);"></i> +91 88256 87780</li>
                    <?php if (!empty($settings['contact']['address'])): ?>
                        <li><i class="fa-solid fa-location-dot" style="margin-right: 0.5rem; color: var(--color-primary);"></i> <?= htmlspecialchars($settings['contact']['address']) ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div style="text-align: center; border-top: 1px solid var(--color-border); padding-top: 2rem;">
            <p style="margin-bottom: 0;">
                <?= htmlspecialchars($settings['footer']['text'] ?? '© ' . date('Y') . ' Your Company. All rights reserved.') ?>
            </p>
        </div>
    </div>
</footer>
