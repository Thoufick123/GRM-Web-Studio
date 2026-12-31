<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">Edit Client Rating</h4>
    <a href="<?= App::url('/admin/testimonials') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back to List</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="<?= App::url('/admin/testimonials/update/' . $testimonial['_id']) ?>" method="POST" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($testimonial['name']) ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role / Position</label>
                            <input type="text" name="role" class="form-control" value="<?= htmlspecialchars($testimonial['role'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" class="form-control" value="<?= htmlspecialchars($testimonial['company'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Client Review / Quote <span class="text-danger">*</span></label>
                        <textarea name="quote" class="form-control" rows="4" required><?= htmlspecialchars($testimonial['quote']) ?></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Rating (1-5)</label>
                        <select name="rating" class="form-select">
                            <?php $rating = (int)($testimonial['rating'] ?? 5); ?>
                            <option value="5" <?= $rating === 5 ? 'selected' : '' ?>>5 - Excellent</option>
                            <option value="4" <?= $rating === 4 ? 'selected' : '' ?>>4 - Good</option>
                            <option value="3" <?= $rating === 3 ? 'selected' : '' ?>>3 - Average</option>
                            <option value="2" <?= $rating === 2 ? 'selected' : '' ?>>2 - Poor</option>
                            <option value="1" <?= $rating === 1 ? 'selected' : '' ?>>1 - Terrible</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= ($testimonial['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ($testimonial['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sortOrder" class="form-control" value="<?= (int)($testimonial['sortOrder'] ?? 0) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Avatar Image</label>
                        <?php if (!empty($testimonial['avatar']['url'])): ?>
                            <div class="mb-2">
                                <img src="<?= htmlspecialchars($testimonial['avatar']['url']) ?>" alt="Avatar" class="img-thumbnail" style="height: 60px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                        <small class="text-muted">Upload a new picture to replace the current one, or leave empty to keep it.</small>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-end">
                <a href="<?= App::url('/admin/testimonials') ?>" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Update Client Rating</button>
            </div>
        </form>
    </div>
</div>
