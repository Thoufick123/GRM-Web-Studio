<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">Media Library</h4>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light rounded-top">
        <p class="mb-0 text-muted">View all uploaded images in your Cloudinary storage.</p>
    </div>
    
    <div class="card-body">
        <?php if (!empty($media)): ?>
            <div class="row g-3">
                <?php foreach ($media as $item): ?>
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                        <div class="card h-100 border-0 shadow-sm overflow-hidden position-relative group">
                            <a href="<?= htmlspecialchars($item['url']) ?>" target="_blank" class="d-block bg-light" style="height: 150px;">
                                <img src="<?= htmlspecialchars($item['url']) ?>" alt="Media Item" class="w-100 h-100" style="object-fit: cover;">
                            </a>
                            <div class="p-2 small text-truncate">
                                <?= htmlspecialchars($item['publicId'] ?? 'Unknown') ?>
                            </div>
                            <form action="<?= App::url('/admin/media/delete/' . (string)$item['_id']) ?>" method="POST" class="position-absolute top-0 end-0 p-1" onsubmit="return confirm('Delete this media item permanently from Cloudinary?');">
                                <?= Csrf::field() ?>
                                <button type="submit" class="btn btn-sm btn-danger rounded-circle" style="width: 28px; height: 28px; padding: 0; line-height: 28px;"><i class="fa-solid fa-trash fa-xs"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-regular fa-images fa-4x mb-3 text-light"></i>
                <h5>No Media Found</h5>
                <p>Images uploaded in the application will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
