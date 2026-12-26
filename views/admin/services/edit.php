<?php
use App\Core\App;
use App\Core\Csrf;

$deliverablesText = !empty($service['deliverables']) && is_array($service['deliverables']) ? implode("\n", $service['deliverables']) : '';
$benefitsText = !empty($service['benefits']) && is_array($service['benefits']) ? implode("\n", $service['benefits']) : '';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Service</h4>
        <small class="text-muted">Update service details, descriptions, features, and visibility</small>
    </div>
    <a href="<?= App::url('/admin/services') ?>" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Services
    </a>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/services/update/' . $service['_id']) ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Service Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title" value="<?= htmlspecialchars($service['title'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light font-monospace text-muted" style="font-size: 0.85rem;">/services/</span>
                            <input type="text" class="form-control font-monospace" id="slug" name="slug" value="<?= htmlspecialchars($service['slug'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="shortDescription" class="form-label fw-semibold">Short Summary / Tagline</label>
                        <textarea class="form-control" id="shortDescription" name="shortDescription" rows="2"><?= htmlspecialchars($service['shortDescription'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Detailed Description</label>
                        <textarea class="form-control" id="description" name="description" rows="6"><?= htmlspecialchars($service['description'] ?? ($service['content'] ?? '')) ?></textarea>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="deliverables" class="form-label fw-semibold">Key Deliverables (1 per line)</label>
                            <textarea class="form-control font-monospace" id="deliverables" name="deliverables" rows="4"><?= htmlspecialchars($deliverablesText) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="benefits" class="form-label fw-semibold">Key Benefits (1 per line)</label>
                            <textarea class="form-control font-monospace" id="benefits" name="benefits" rows="4"><?= htmlspecialchars($benefitsText) ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card bg-light border-0 rounded-3 mb-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-3">Publishing Settings</h6>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?= ($service['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active (Published)</option>
                                    <option value="draft" <?= ($service['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Hidden)</option>
                                </select>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="featured" name="featured" value="1" <?= (!empty($service['featured']) || !empty($service['isFeatured'])) ? 'checked' : '' ?>>
                                <label class="form-check-label fw-semibold" for="featured">Featured Service</label>
                            </div>
                            
                            <div class="mb-3">
                                <label for="icon" class="form-label fw-semibold">FontAwesome Icon Class</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="<?= htmlspecialchars($service['icon'] ?? 'fa-solid fa-code') ?>"></i></span>
                                    <input type="text" class="form-control font-monospace" id="icon" name="icon" value="<?= htmlspecialchars($service['icon'] ?? 'fa-solid fa-code') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-0">
                                <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                <input type="number" class="form-control font-monospace" id="sortOrder" name="sortOrder" value="<?= htmlspecialchars($service['sortOrder'] ?? '0') ?>">
                                <div class="form-text">Lower numbers appear first.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card bg-light border-0 rounded-3 mb-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-3">Cover Image</h6>
                            <?php if (!empty($service['coverImage']['url'])): ?>
                                <div class="mb-2 p-2 bg-white border rounded-3 text-center">
                                    <img src="<?= htmlspecialchars($service['coverImage']['url']) ?>" alt="Current Cover" style="max-height: 90px; width: 100%; object-fit: cover; border-radius: 6px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="coverImage" class="form-control" accept="image/*">
                            <div class="form-text">Upload new file to replace, or leave empty.</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-check me-1"></i> Update Service
                </button>
                <a href="<?= App::url('/admin/services') ?>" class="btn btn-light border px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
