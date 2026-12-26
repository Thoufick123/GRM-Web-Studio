<?php
use App\Core\App;
?>

<div class="container" style="padding-top: calc(var(--space-xl) + 2rem);">
    <!-- Breadcrumb -->
    <div class="reveal" style="margin-bottom: 2rem;">
        <a href="<?= App::url('/projects') ?>" style="color: var(--color-text-secondary);"><i class="fa-solid fa-arrow-left"></i> Back to Portfolio</a>
    </div>

    <!-- Header -->
    <div class="reveal-scale">
        <h1 style="font-size: clamp(2.5rem, 6vw, 5rem); margin-bottom: 1rem;"><?= htmlspecialchars($project['title']) ?></h1>
        <?php if (!empty($project['shortDescription'])): ?>
            <p style="font-size: 1.5rem; color: var(--color-text-primary); max-width: 800px;"><?= htmlspecialchars($project['shortDescription']) ?></p>
        <?php endif; ?>
    </div>

    <!-- Hero Image -->
    <?php if (!empty($project['coverImage']['url'])): ?>
        <div class="project-hero reveal delay-100">
            <img src="<?= htmlspecialchars($project['coverImage']['url']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
        </div>
    <?php endif; ?>

    <!-- Meta Information -->
    <div class="project-meta reveal delay-200">
        <?php if (!empty($project['clientName'])): ?>
            <div class="meta-item">
                <span class="meta-label">Client</span>
                <span class="meta-value"><?= htmlspecialchars($project['clientName']) ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($project['industry'])): ?>
            <div class="meta-item">
                <span class="meta-label">Industry</span>
                <span class="meta-value"><?= htmlspecialchars($project['industry']) ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($project['services'])): ?>
            <div class="meta-item">
                <span class="meta-label">Services</span>
                <span class="meta-value"><?= htmlspecialchars(implode(', ', $project['services'])) ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($project['projectUrl'])): ?>
            <div class="meta-item">
                <span class="meta-label">Live Preview</span>
                <a href="<?= htmlspecialchars($project['projectUrl']) ?>" target="_blank" rel="noopener" class="meta-value" style="color: var(--color-primary); display: flex; align-items: center; gap: 0.5rem;">
                    Visit Site <i class="fa-solid fa-external-link-alt" style="font-size: 0.8em;"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <?php if (!empty($project['description'])): ?>
        <div class="project-content reveal delay-300">
            <!-- Using nl2br for simple formatting. In a real app, you might use a markdown parser or HTML sanitizer here -->
            <div style="font-size: 1.125rem; line-height: 1.8;">
                <?= nl2br(htmlspecialchars($project['description'])) ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- CTA -->
<section class="section" style="margin-top: 4rem;">
    <div class="container reveal">
        <div style="text-align: center; border-top: 1px solid var(--color-border); padding-top: 4rem;">
            <h2 style="margin-bottom: 2rem;">Like what you see?</h2>
            <a href="<?= App::url('/contact') ?>" class="btn btn-primary btn-glow">Start a Project</a>
        </div>
    </div>
</section>
