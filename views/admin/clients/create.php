<?php
use App\Core\App;
use App\Core\Csrf;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-plus-circle me-2 text-primary"></i>Add Hero Banner Client</h4>
        <small class="text-muted">Add a new partner or client brand logo to display in the hero banner</small>
    </div>
    <a href="<?= App::url('/admin/clients') ?>" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Clients
    </a>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/clients/store') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Client / Brand Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="e.g. Acme Corporation" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="url" class="form-label fw-semibold">Website URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-globe text-muted"></i></span>
                            <input type="url" class="form-control" id="url" name="url" placeholder="https://example.com">
                        </div>
                        <div class="form-text">Optional link when visitor clicks the client logo.</div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card bg-light border-0 rounded-3 mb-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-3">Display Settings</h6>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" selected>Active (Show in Banner)</option>
                                    <option value="inactive">Inactive (Hide)</option>
                                </select>
                            </div>
                            
                            <div class="mb-0">
                                <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                <input type="number" class="form-control font-monospace" id="sortOrder" name="sortOrder" value="0">
                                <div class="form-text">Lower numbers appear first.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Client Logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <div class="form-text">PNG or SVG with transparent background recommended.</div>
                    </div>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-check me-1"></i> Create Client
                </button>
                <a href="<?= App::url('/admin/clients') ?>" class="btn btn-light border px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
