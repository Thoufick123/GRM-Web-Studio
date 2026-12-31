<?php
use App\Core\App;
?>

<header class="page-header reveal" style="padding: 6.5rem 0 2.5rem;">
    <div class="container">
        <span class="hero-eyebrow">Our Portfolio</span>
        <h1 class="page-title">Selected Works</h1>
        <p style="font-size: 1.25rem; max-width: 600px; margin: 0 auto;">
            A collection of our best work across various industries.
        </p>
    </div>
</header>

<section class="section" style="padding: 2rem 0 4rem;">
    <div class="container">
        
        <!-- Filters -->
        <?php if (!empty($categories)): ?>
            <div class="portfolio-filters reveal delay-100" style="margin-bottom: 1.5rem;">
                <a href="<?= App::url('/projects') ?>" class="filter-btn <?= empty($currentCategoryId) ? 'active' : '' ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <?php if (($cat['status'] ?? 'active') === 'active'): ?>
                        <a href="<?= App::url('/projects?category=' . $cat['_id']) ?>" class="filter-btn <?= $currentCategoryId === (string)$cat['_id'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['name']) ?> <?php if (isset($cat['projectCount']) && $cat['projectCount'] > 0): ?><span class="badge-count" style="opacity: 0.65; font-size: 0.8em; margin-left: 4px;">(<?= $cat['projectCount'] ?>)</span><?php endif; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Grid -->
        <div class="reveal delay-200">
            <?php if (empty($projects['items'])): ?>
                <div style="text-align: center; padding: 4rem 0;">
                    <i class="fa-solid fa-folder-open" style="font-size: 3rem; color: var(--color-border-hover); margin-bottom: 1rem;"></i>
                    <h3>No projects found</h3>
                    <p>Try selecting a different category.</p>
                </div>
            <?php else: ?>
                <div class="featured-portfolio-grid" style="gap: 2rem; margin-top: 1rem;">
                    <?php foreach ($projects['items'] as $project): ?>
                        <div class="featured-portfolio-card" onclick="this.classList.toggle('flipped')" style="width: 100%;">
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
            <?php endif; ?>
        </div>

        <!-- Pagination (simplified for MVP) -->
        <?php if ($projects['totalPages'] > 1): ?>
            <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 4rem;">
                <?php for ($i = 1; $i <= $projects['totalPages']; $i++): ?>
                    <a href="?page=<?= $i ?><?= $currentCategoryId ? '&category='.$currentCategoryId : '' ?>" 
                       class="btn <?= $i === $projects['currentPage'] ? 'btn-primary' : 'btn-outline' ?>" 
                       style="padding: 0.5rem 1rem; border-radius: var(--radius-md);">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
