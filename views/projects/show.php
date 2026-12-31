<?php
use App\Core\App;

$badge = trim((string)($project['industry'] ?? '')) !== ''
    ? $project['industry']
    : ($project['category']['name'] ?? '');
?>

<div class="container project-detail-container">
    <!-- Breadcrumb -->
    <div class="reveal" style="margin-bottom: 1.5rem;">
        <a href="<?= App::url('/projects') ?>" class="project-back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Portfolio
        </a>
    </div>

    <!-- Split Hero -->
    <div class="project-detail-hero reveal-scale">
        <div class="project-detail-info">
            <?php if (trim((string)$badge) !== ''): ?>
                <span class="project-detail-badge"><?= htmlspecialchars(strtoupper($badge)) ?></span>
            <?php endif; ?>

            <h1 class="project-detail-title"><?= htmlspecialchars($project['title']) ?></h1>

            <?php if (!empty($project['shortDescription'])): ?>
                <p class="project-detail-summary"><?= htmlspecialchars($project['shortDescription']) ?></p>
            <?php endif; ?>

            <!-- Meta Info -->
            <div class="project-detail-meta">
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
            </div>

            <?php if (!empty($project['services'])): ?>
                <div class="project-detail-services">
                    <?php foreach ($project['services'] as $svc): ?>
                        <span class="project-service-pill"><?= htmlspecialchars($svc) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="project-detail-actions">
                <?php if (!empty($project['projectUrl'])): ?>
                    <a href="<?= htmlspecialchars($project['projectUrl']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-glow">
                        Visit Live Site <i class="fa-solid fa-arrow-up-right-from-square ms-2"></i>
                    </a>
                <?php endif; ?>
                <a href="<?= App::url('/contact') ?>" class="btn btn-outline">
                    Start Similar Project
                </a>
            </div>
        </div>

        <?php if (!empty($project['coverImage']['url'])): ?>
            <div class="project-detail-media">
                <img src="<?= htmlspecialchars($project['coverImage']['url']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <?php if (!empty($project['description'])): ?>
        <div class="project-detail-body reveal delay-200">
            <h2 class="project-detail-section-title">Project Overview</h2>
            <div class="project-detail-description">
                <?= nl2br(htmlspecialchars($project['description'])) ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- CTA -->
<section class="section" style="padding: 3rem 0 4rem;">
    <div class="container reveal">
        <div style="text-align: center; border-top: 1px solid var(--color-border); padding-top: 3rem;">
            <h2 style="margin-bottom: 1.5rem;">Like what you see?</h2>
            <a href="<?= App::url('/contact') ?>" class="btn btn-primary btn-glow">Start a Project</a>
        </div>
    </div>
</section>
