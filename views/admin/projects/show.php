<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">View Project: <?= htmlspecialchars($project['title']) ?></h4>
    <a href="<?= App::url('/admin/projects') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 text-center">
                <?php if (!empty($project['coverImage']['url'])): ?>
                    <img src="<?= htmlspecialchars($project['coverImage']['url']) ?>" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 250px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-secondary mb-3 mx-auto" style="width: 100%; height: 200px; font-size: 3rem;">
                        <i class="fa-solid fa-image"></i>
                    </div>
                <?php endif; ?>
                
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($project['title']) ?></h5>
                <p class="text-muted small mb-3">Category: <?= htmlspecialchars($project['category']['name'] ?? 'None') ?></p>
                
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge <?= $project['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?> py-2 px-3">
                        <?= ucfirst($project['status'] ?? 'draft') ?>
                    </span>
                    
                    <?php if (!empty($project['featured'])): ?>
                        <span class="badge bg-warning text-dark py-2 px-3"><i class="fa-solid fa-star"></i> Featured</span>
                    <?php endif; ?>
                </div>

                <div class="d-grid gap-2">
                    <?php if (!empty($project['projectUrl'])): ?>
                        <a href="<?= htmlspecialchars($project['projectUrl']) ?>" target="_blank" class="btn btn-outline-primary"><i class="fa-solid fa-external-link-alt"></i> Visit Live URL</a>
                    <?php endif; ?>
                    <a href="<?= App::url('/admin/projects/edit/' . $project['_id']) ?>" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Edit Project</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Project Details</h6>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="text-muted fw-bold mb-1">Slug</h6>
                        <p class="mb-0"><code><?= htmlspecialchars($project['slug'] ?? 'N/A') ?></code></p>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="text-muted fw-bold mb-1">Client Name</h6>
                        <p class="mb-0"><?= htmlspecialchars($project['clientName'] ?? 'N/A') ?></p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="text-muted fw-bold mb-1">Industry</h6>
                        <p class="mb-0"><?= htmlspecialchars($project['industry'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="text-muted fw-bold mb-1">Services Provided</h6>
                        <?php if (!empty($project['services'])): ?>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <?php foreach ($project['services'] as $service): ?>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars(trim($service)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="mb-0">N/A</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="text-muted fw-bold mb-2">Short Description</h6>
                    <p class="mb-0 border-start border-3 border-primary ps-3 py-1 bg-light">
                        <?= nl2br(htmlspecialchars($project['shortDescription'] ?? 'No short description.')) ?>
                    </p>
                </div>
                
                <div>
                    <h6 class="text-muted fw-bold mb-2">Detailed Description</h6>
                    <div class="p-3 bg-light rounded border">
                        <?= nl2br(htmlspecialchars($project['description'] ?? 'No detailed description.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
