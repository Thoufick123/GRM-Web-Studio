<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="mb-4">
    <h4 class="m-0 fw-bold mb-3">Manage Client Ratings</h4>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link" href="<?= App::url('/admin/testimonials') ?>"><i class="fa-solid fa-list me-1"></i> List Client Ratings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="<?= App::url('/admin/testimonials/create') ?>"><i class="fa-solid fa-plus me-1"></i> Create New</a>
        </li>
    </ul>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="<?= App::url('/admin/testimonials/store') ?>" method="POST" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role / Position</label>
                            <input type="text" name="role" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" class="form-control">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Client Review / Quote <span class="text-danger">*</span></label>
                        <textarea name="quote" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Rating (1-5)</label>
                        <select name="rating" class="form-select">
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sortOrder" class="form-control" value="0">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Avatar Image</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                        <small class="text-muted">Upload a profile picture for the client.</small>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-end">
                <a href="<?= App::url('/admin/testimonials') ?>" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Save Client Rating</button>
            </div>
        </form>
    </div>
</div>
