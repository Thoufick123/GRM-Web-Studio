<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="mb-4">
    <h4 class="m-0 fw-bold mb-3">Manage Projects</h4>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link" href="<?= App::url('/admin/projects') ?>"><i class="fa-solid fa-list me-1"></i> List Projects</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="<?= App::url('/admin/projects/create') ?>"><i class="fa-solid fa-plus me-1"></i> Create New</a>
        </li>
    </ul>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/projects/store') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" required>
                        <div class="form-text">URL-friendly name. E.g., my-awesome-project</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="shortDescription" class="form-label">Short Description</label>
                        <textarea class="form-control" id="shortDescription" name="shortDescription" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Detailed Description</label>
                        <textarea class="form-control" id="description" name="description" rows="10"></textarea>
                    </div>
                    
                    <!-- SEO Section -->
                    <h5 class="mt-5 mb-3 border-bottom pb-2">SEO Settings</h5>
                    <div class="mb-3">
                        <label for="seoTitle" class="form-label">SEO Title</label>
                        <input type="text" class="form-control" id="seoTitle" name="seoTitle">
                    </div>
                    <div class="mb-3">
                        <label for="seoDescription" class="form-label">SEO Description</label>
                        <textarea class="form-control" id="seoDescription" name="seoDescription" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="seoKeywords" class="form-label">SEO Keywords</label>
                        <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" placeholder="Comma separated">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft">Draft</option>
                                    <option value="active">Active</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="categoryId" class="form-label">Category</label>
                                <select class="form-select" id="categoryId" name="categoryId">
                                    <option value="">None</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1">
                                <label class="form-check-label" for="featured">Featured Project</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="coverImage" class="form-label">Cover Image</label>
                        <input class="form-control" type="file" id="coverImage" name="coverImage" accept="image/jpeg,image/png,image/webp,image/avif">
                        <div class="form-text">Recommended size: 1200x800px. Max size: 10MB.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="clientName" class="form-label">Client Name</label>
                        <input type="text" class="form-control" id="clientName" name="clientName">
                    </div>
                    
                    <div class="mb-3">
                        <label for="industry" class="form-label">Industry</label>
                        <input type="text" class="form-control" id="industry" name="industry">
                    </div>
                    
                    <div class="mb-3">
                        <label for="services" class="form-label">Services Provided</label>
                        <input type="text" class="form-control" id="services" name="services" placeholder="Web Design, SEO">
                        <div class="form-text">Comma separated</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="projectUrl" class="form-label">Live URL</label>
                        <input type="url" class="form-control" id="projectUrl" name="projectUrl">
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">Save Project</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
