<?php
use App\Core\App;
use App\Core\Csrf;
$isActive = ($category['status'] ?? 'active') === 'active';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="m-0 fw-bold">Edit Category</h4>
        <small class="text-muted">Update category details and active/inactive status</small>
    </div>
    <a href="<?= App::url('/admin/categories') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back To Categories</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/categories/update/' . $category['_id']) ?>" method="POST">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" value="<?= htmlspecialchars($category['slug'] ?? '') ?>" required>
                        <div class="form-text">URL-friendly unique identifier.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-4 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="fa-solid fa-sliders me-2 text-primary"></i>Settings</h6>
                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">Status</label>
                                <div class="form-check form-switch d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="statusSwitch" name="status_toggle" <?= $isActive ? 'checked' : '' ?> style="width: 2.4em; height: 1.25em; cursor: pointer;" onchange="document.getElementById('statusHidden').value = this.checked ? 'active' : 'inactive'; document.getElementById('statusLabel').textContent = this.checked ? 'Active' : 'Inactive'; document.getElementById('statusLabel').className = 'fw-bold ' + (this.checked ? 'text-success' : 'text-secondary');">
                                    <input type="hidden" name="status" id="statusHidden" value="<?= $isActive ? 'active' : 'inactive' ?>">
                                    <label class="form-check-label mb-0" for="statusSwitch">
                                        <span class="fw-bold <?= $isActive ? 'text-success' : 'text-secondary' ?>" id="statusLabel"><?= $isActive ? 'Active' : 'Inactive' ?></span>
                                    </label>
                                </div>
                                <div class="form-text small">Active categories appear in the website portfolio filter tabs.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                <input type="number" class="form-control" id="sortOrder" name="sortOrder" value="<?= htmlspecialchars($category['sortOrder'] ?? '0') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-2">
                <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Update Category</button>
            </div>
        </form>
    </div>
</div>
