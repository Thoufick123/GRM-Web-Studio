<?php
use App\Core\App;
use App\Core\Csrf;
?>


        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">SEO Settings</h5>
            </div>
            <div class="card-body">
                <form action="<?= App::url('/admin/settings/seo') ?>" method="POST">
                    <?= Csrf::field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Default Page Title</label>
                        <input type="text" name="defaultTitle" class="form-control" value="<?= htmlspecialchars($seo['defaultTitle'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Title Suffix (e.g. | My Brand)</label>
                        <input type="text" name="titleSuffix" class="form-control" value="<?= htmlspecialchars($seo['titleSuffix'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Default Meta Description</label>
                        <textarea name="defaultDescription" class="form-control" rows="3"><?= htmlspecialchars($seo['defaultDescription'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Default Meta Keywords</label>
                        <input type="text" name="defaultKeywords" class="form-control" value="<?= htmlspecialchars($seo['defaultKeywords'] ?? '') ?>">
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
                    </div>
                </form>
            </div>

