<?php
use App\Core\App;
?>

<div class="container" style="padding-top: calc(var(--space-xl) + 2rem);">
    <!-- Breadcrumb -->
    <div class="reveal" style="margin-bottom: 2rem;">
        <a href="<?= App::url('/services') ?>" style="color: var(--color-text-secondary);"><i class="fa-solid fa-arrow-left"></i> Back to Services</a>
    </div>

    <!-- Header -->
    <div class="reveal-scale" style="display: flex; gap: 2rem; align-items: center; margin-bottom: 4rem; flex-wrap: wrap;">
        <div class="service-icon" style="width: 100px; height: 100px; font-size: 3rem; margin-bottom: 0;">
            <?php if (!empty($service['icon'])): ?>
                <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
            <?php else: ?>
                <i class="fa-solid fa-layer-group"></i>
            <?php endif; ?>
        </div>
        <div>
            <h1 style="font-size: clamp(2.5rem, 6vw, 4rem); margin-bottom: 0.5rem;"><?= htmlspecialchars($service['title']) ?></h1>
            <?php if (!empty($service['shortDescription'])): ?>
                <p style="font-size: 1.25rem; color: var(--color-accent); margin-bottom: 0;"><?= htmlspecialchars($service['shortDescription']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 4rem;">
        
        <?php $coverImageUrl = $service['coverImage']['url'] ?? $service['image']['url'] ?? ''; ?>
        <?php if (!empty($coverImageUrl)): ?>
            <div class="reveal delay-100">
                <img src="<?= htmlspecialchars($coverImageUrl) ?>" alt="<?= htmlspecialchars($service['title']) ?>" style="width: 100%; border-radius: var(--radius-lg); aspect-ratio: 21/9; object-fit: cover;">
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem;">
            <!-- Description -->
            <div class="reveal delay-200" style="font-size: 1.125rem; line-height: 1.8;">
                <h3 style="margin-bottom: 1.5rem;">Overview</h3>
                <?= nl2br(htmlspecialchars($service['description'])) ?>
            </div>

            <!-- Features / Deliverables -->
            <div class="reveal delay-300">
                <?php if (!empty($service['benefits'])): ?>
                    <div class="card" style="margin-bottom: 2rem;">
                        <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Key Benefits</h3>
                        <ul style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($service['benefits'] as $benefit): ?>
                                <li style="display: flex; gap: 1rem; align-items: flex-start;">
                                    <i class="fa-solid fa-check" style="color: var(--color-success); margin-top: 0.25rem;"></i>
                                    <span><?= htmlspecialchars($benefit) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['deliverables'])): ?>
                    <div class="card">
                        <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">What You Get</h3>
                        <ul style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($service['deliverables'] as $item): ?>
                                <li style="display: flex; gap: 1rem; align-items: flex-start;">
                                    <i class="fa-solid fa-box-open" style="color: var(--color-primary); margin-top: 0.25rem;"></i>
                                    <span><?= htmlspecialchars($item) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- CTA -->
<section class="section" style="margin-top: 4rem;">
    <div class="container reveal">
        <div style="text-align: center; border-top: 1px solid var(--color-border); padding-top: 4rem;">
            <h2 style="margin-bottom: 2rem;">Ready to elevate your <?= htmlspecialchars(strtolower($service['title'])) ?>?</h2>
            <a href="<?= App::url('/contact?service=' . urlencode($service['title'])) ?>" class="btn btn-primary btn-glow">Let's Discuss Your Needs</a>
        </div>
    </div>
</section>
