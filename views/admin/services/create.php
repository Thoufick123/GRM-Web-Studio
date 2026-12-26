<?php
use App\Core\App;
use App\Core\Csrf;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-plus-circle me-2 text-primary"></i>Add New Service</h4>
        <small class="text-muted">Create a new service offering for your agency catalog</small>
    </div>
    <a href="<?= App::url('/admin/services') ?>" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Services
    </a>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/services/store') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Service Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title" placeholder="e.g. Custom Web Development" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light font-monospace text-muted" style="font-size: 0.85rem;">/services/</span>
                            <input type="text" class="form-control font-monospace" id="slug" name="slug" placeholder="custom-web-development" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="shortDescription" class="form-label fw-semibold">Short Summary / Tagline</label>
                        <textarea class="form-control" id="shortDescription" name="shortDescription" rows="2" placeholder="Brief 1-2 sentence description shown in cards"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Detailed Description</label>
                        <textarea class="form-control" id="description" name="description" rows="6" placeholder="Full service explanation, methodology, and advantages"></textarea>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="deliverables" class="form-label fw-semibold">Key Deliverables (1 per line)</label>
                            <textarea class="form-control font-monospace" id="deliverables" name="deliverables" rows="4" placeholder="Responsive Web App&#10;Custom CMS Architecture&#10;API Integrations"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="benefits" class="form-label fw-semibold">Key Benefits (1 per line)</label>
                            <textarea class="form-control font-monospace" id="benefits" name="benefits" rows="4" placeholder="Fast Loading Performance&#10;SEO Optimized&#10;Scalable Codebase"></textarea>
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
                                    <option value="active" selected>Active (Published)</option>
                                    <option value="draft">Draft (Hidden)</option>
                                </select>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="featured" name="featured" value="1">
                                <label class="form-check-label fw-semibold" for="featured">Featured Service</label>
                            </div>
                            
                            <div class="mb-3">
                                <label for="icon" class="form-label fw-semibold">FontAwesome Icon Class</label>
                                <input type="text" class="form-control font-monospace" id="icon" name="icon" placeholder="fa-solid fa-code" value="fa-solid fa-code">
                                <div class="form-text">e.g. fa-solid fa-desktop, fa-solid fa-cart-shopping</div>
                            </div>
                            
                            <div class="mb-0">
                                <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                <input type="number" class="form-control font-monospace" id="sortOrder" name="sortOrder" value="0">
                                <div class="form-text">Lower numbers appear first.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card bg-light border-0 rounded-3 mb-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-3">Cover Image</h6>
                            <input type="file" name="coverImage" class="form-control" accept="image/*">
                            <div class="form-text">Optional cover photo for service detail page.</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-check me-1"></i> Create Service
                </button>
                <a href="<?= App::url('/admin/services') ?>" class="btn btn-light border px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
