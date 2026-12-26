<?php
use App\Core\App;
use App\Core\Csrf;
?>


        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Social Links</h5>
            </div>
            <div class="card-body">
                <form action="<?= App::url('/admin/settings/social') ?>" method="POST">
                    <?= Csrf::field() ?>
                    
                    <?php 
                    $platforms = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'github'];
                    foreach($platforms as $p): 
                    ?>
                    <div class="mb-3 border rounded p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-capitalize mb-0"><?= $p ?> URL</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="<?= $p ?>_active" value="1" <?= isset($social[$p . '_active']) && $social[$p . '_active'] ? 'checked' : '' ?>>
                                <label class="form-check-label">Enable</label>
                            </div>
                        </div>
                        <input type="text" name="<?= $p ?>" class="form-control" value="<?= htmlspecialchars($social[$p] ?? '') ?>">
                    </div>
                    <?php endforeach; ?>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
                    </div>
                </form>
            </div>

