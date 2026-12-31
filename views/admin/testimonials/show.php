<?php
use App\Core\App;
use App\Core\Csrf;

$rating = max(0, min(5, (int)($testimonial['rating'] ?? 5)));
$status = $testimonial['status'] ?? 'active';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">Client Rating Details</h4>
    <div class="d-flex gap-2">
        <a href="<?= App::url('/admin/testimonials/edit/' . $testimonial['_id']) ?>" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
        </a>
        <a href="<?= App::url('/admin/testimonials') ?>" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-4 text-center border-end">
                <?php if (!empty($testimonial['avatar']['url'])): ?>
                    <img src="<?= htmlspecialchars($testimonial['avatar']['url']) ?>" alt="<?= htmlspecialchars($testimonial['name'] ?? '') ?>" class="rounded-circle shadow-sm mb-3" width="110" height="110" style="object-fit: cover;">
                <?php else: ?>
                    <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 110px; height: 110px; font-size: 2.5rem;">
                        <i class="fa-solid fa-user"></i>
                    </div>
                <?php endif; ?>

                <h5 class="fw-bold mb-1"><?= htmlspecialchars($testimonial['name'] ?? '') ?></h5>
                <?php if (!empty($testimonial['role']) || !empty($testimonial['company'])): ?>
                    <p class="text-muted mb-3">
                        <?= htmlspecialchars($testimonial['role'] ?? '') ?>
                        <?php if (!empty($testimonial['role']) && !empty($testimonial['company'])): ?> &bull; <?php endif; ?>
                        <?php if (!empty($testimonial['company'])): ?>@ <?= htmlspecialchars($testimonial['company']) ?><?php endif; ?>
                    </p>
                <?php endif; ?>

                <div class="mb-3">
                    <span class="badge <?= $status === 'active' ? 'bg-success' : 'bg-secondary' ?> px-3 py-2">
                        <?= ucfirst(htmlspecialchars($status)) ?>
                    </span>
                </div>

                <div class="small text-muted">
                    Sort Order: <strong><?= (int)($testimonial['sortOrder'] ?? 0) ?></strong>
                </div>
            </div>

            <div class="col-md-8">
                <div class="mb-3">
                    <label class="text-muted small text-uppercase fw-semibold d-block mb-1">Rating</label>
                    <div class="text-warning fs-5">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-<?= $i <= $rating ? 'solid' : 'regular' ?> fa-star"></i>
                        <?php endfor; ?>
                        <span class="text-muted fs-6 ms-2">(<?= $rating ?> / 5)</span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small text-uppercase fw-semibold d-block mb-2">Client Review / Quote</label>
                    <blockquote class="p-3 rounded-3 border-start border-4 border-primary bg-light mb-0" style="font-size: 1.05rem; line-height: 1.7;">
                        <?= nl2br(htmlspecialchars($testimonial['quote'] ?? '')) ?>
                    </blockquote>
                </div>

                <div class="d-flex justify-content-end">
                    <form action="<?= App::url('/admin/testimonials/delete/' . $testimonial['_id']) ?>" method="POST" onsubmit="return confirm('Delete this client rating?');">
                        <?= Csrf::field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fa-solid fa-trash me-1"></i> Delete Client Rating
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
