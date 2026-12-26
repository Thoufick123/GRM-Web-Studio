<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">Edit Project</h4>
    <a href="<?= App::url('/admin/projects') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/projects/update/' . $project['_id']) ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($project['title']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" value="<?= htmlspecialchars($project['slug']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="shortDescription" class="form-label">Short Description</label>
                        <textarea class="form-control" id="shortDescription" name="shortDescription" rows="2"><?= htmlspecialchars($project['shortDescription'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Detailed Description</label>
                        <textarea class="form-control" id="description" name="description" rows="10"><?= htmlspecialchars($project['description'] ?? '') ?></textarea>
                    </div>
                    
                    <h5 class="mt-5 mb-3 border-bottom pb-2">SEO Settings</h5>
                    <div class="mb-3">
                        <label for="seoTitle" class="form-label">SEO Title</label>
                        <input type="text" class="form-control" id="seoTitle" name="seoTitle" value="<?= htmlspecialchars($project['seo']['title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="seoDescription" class="form-label">SEO Description</label>
                        <textarea class="form-control" id="seoDescription" name="seoDescription" rows="2"><?= htmlspecialchars($project['seo']['description'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="seoKeywords" class="form-label">SEO Keywords</label>
                        <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" value="<?= htmlspecialchars($project['seo']['keywords'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft" <?= ($project['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="active" <?= ($project['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="categoryId" class="form-label">Category</label>
                                <select class="form-select" id="categoryId" name="categoryId">
                                    <option value="">None</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['_id'] ?>" <?= ($project['categoryId'] ?? '') === (string)$cat['_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1" <?= !empty($project['featured']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="featured">Featured Project</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="coverImage" class="form-label">Cover Image</label>
                        <div class="mb-2 js-image-preview-container" <?= empty($project['coverImage']['url']) ? 'style="display: none;"' : '' ?>>
                            <img src="<?= htmlspecialchars($project['coverImage']['url'] ?? '') ?>" class="img-thumbnail" style="max-height: 150px; object-fit: contain;">
                        </div>
                        <input class="form-control" type="file" id="coverImage" name="coverImage" accept="image/jpeg,image/png,image/webp,image/avif">
                        <div class="form-text">Leave blank to keep current image. Recommended size: 1200x800px. Max size: 10MB.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="clientName" class="form-label">Client Name</label>
                        <input type="text" class="form-control" id="clientName" name="clientName" value="<?= htmlspecialchars($project['clientName'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="industry" class="form-label">Industry</label>
                        <input type="text" class="form-control" id="industry" name="industry" value="<?= htmlspecialchars($project['industry'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="services" class="form-label">Services Provided</label>
                        <input type="text" class="form-control" id="services" name="services" value="<?= htmlspecialchars(implode(', ', $project['services'] ?? [])) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="projectUrl" class="form-label">Live URL</label>
                        <input type="url" class="form-control" id="projectUrl" name="projectUrl" value="<?= htmlspecialchars($project['projectUrl'] ?? '') ?>">
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">Update Project</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
