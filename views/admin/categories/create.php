<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="m-0 fw-bold">Add Category</h4>
        <small class="text-muted">Create a new project category for portfolio grouping</small>
    </div>
    <a href="<?= App::url('/admin/categories') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back To Categories</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/categories/store') ?>" method="POST">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Web Development" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" placeholder="e.g. web-development" required>
                        <div class="form-text">URL-friendly unique identifier.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Brief description of this category..."></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-4 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="fa-solid fa-sliders me-2 text-primary"></i>Settings</h6>
                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">Status</label>
                                <div class="form-check form-switch d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="statusSwitch" name="status_toggle" checked style="width: 2.4em; height: 1.25em; cursor: pointer;" onchange="document.getElementById('statusHidden').value = this.checked ? 'active' : 'inactive'; document.getElementById('statusLabel').textContent = this.checked ? 'Active' : 'Inactive'; document.getElementById('statusLabel').className = 'fw-bold ' + (this.checked ? 'text-success' : 'text-secondary');">
                                    <input type="hidden" name="status" id="statusHidden" value="active">
                                    <label class="form-check-label mb-0" for="statusSwitch">
                                        <span class="fw-bold text-success" id="statusLabel">Active</span>
                                    </label>
                                </div>
                                <div class="form-text small">Active categories appear in the website portfolio filter tabs.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                <input type="number" class="form-control" id="sortOrder" name="sortOrder" value="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-2">
                <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="fa-solid fa-check me-2"></i>Create Category</button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-generate slug from name if slug is untouched
document.getElementById('name').addEventListener('input', function() {
    const slugInput = document.getElementById('slug');
    if (!slugInput.dataset.touched) {
        slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    }
});
document.getElementById('slug').addEventListener('input', function() {
    this.dataset.touched = true;
});
</script>
