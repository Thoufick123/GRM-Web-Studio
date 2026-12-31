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
                    <?php if (!empty($settings['contact']['phone'])): ?>
                        <li><i class="fa-solid fa-phone" style="margin-right: 0.5rem; color: var(--color-primary);"></i> <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $settings['contact']['phone'])) ?>"><?= htmlspecialchars($settings['contact']['phone']) ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($settings['contact']['address'])): ?>
                        <li><i class="fa-solid fa-location-dot" style="margin-right: 0.5rem; color: var(--color-primary);"></i> <?= htmlspecialchars($settings['contact']['address']) ?></li>
                    <?php endif; ?>
                </ul>
            </div>

            <?php if (!empty($settings['footer']['showNewsletter'])): ?>
            <!-- Newsletter Signup -->
            <div>
                <h4 style="margin-bottom: 1rem;">Newsletter</h4>
                <p style="margin-bottom: 1rem; color: var(--color-text-secondary);">Subscribe to get our latest updates, insights, and project news.</p>
                <form id="footer-newsletter-form" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <input type="hidden" name="_csrf_token" value="<?= \App\Core\Csrf::token() ?>">
                    <input type="email" name="email" required placeholder="Enter your email" aria-label="Email address for newsletter" style="flex: 1; min-width: 180px; padding: 0.65rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--color-border); background: var(--color-bg-card); color: var(--color-text-primary);">
                    <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.25rem; border-radius: var(--radius-md);">Subscribe</button>
                </form>
                <small id="footer-newsletter-msg" style="display: none; margin-top: 0.5rem;"></small>
            </div>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const nlForm = document.getElementById('footer-newsletter-form');
                const nlMsg = document.getElementById('footer-newsletter-msg');
                if (!nlForm) return;
                nlForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const email = nlForm.querySelector('input[name="email"]').value.trim();
                    const csrf = nlForm.querySelector('input[name="_csrf_token"]').value;
                    if (!email) return;
                    const formData = new FormData();
                    formData.append('_csrf_token', csrf);
                    formData.append('name', 'Newsletter Subscriber');
                    formData.append('email', email);
                    formData.append('phone', '0000000000');
                    formData.append('company', 'Newsletter');
                    formData.append('service', 'Newsletter');
                    formData.append('message', 'Newsletter signup from footer: ' + email);
                    fetch('<?= App::url('/api/contact') ?>', {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(async res => {
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok || !data.success) {
                            throw new Error(data.message || data.error || 'Subscription failed. Please try again.');
                        }
                        nlMsg.style.display = 'block';
                        nlMsg.style.color = 'var(--color-success, #10b981)';
                        nlMsg.textContent = 'Thank you for subscribing!';
                        nlForm.reset();
                    })
                    .catch(err => {
                        nlMsg.style.display = 'block';
                        nlMsg.style.color = 'var(--color-danger, #ef4444)';
                        nlMsg.textContent = err.message || 'Could not subscribe right now.';
                    });
                });
            });
            </script>
            <?php endif; ?>
        </div>

        <div style="text-align: center; border-top: 1px solid var(--color-border); padding-top: 2rem;">
            <p style="margin-bottom: 0;">
                <?= htmlspecialchars($settings['footer']['text'] ?? '© ' . date('Y') . ' Your Company. All rights reserved.') ?>
            </p>
        </div>
    </div>
</footer>
