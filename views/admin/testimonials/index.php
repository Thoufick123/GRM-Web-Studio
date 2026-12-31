<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="mb-4">
    <h4 class="m-0 fw-bold mb-3">Manage Client Ratings</h4>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" href="<?= App::url('/admin/testimonials') ?>"><i class="fa-solid fa-list me-1"></i> List Client Ratings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= App::url('/admin/testimonials/create') ?>"><i class="fa-solid fa-plus me-1"></i> Create New</a>
        </li>
    </ul>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light rounded-top">
        <p class="mb-0 text-muted">View, edit, and organize client ratings shown on your website.</p>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">Avatar</th>
                    <th>Name</th>
                    <th>Role / Company</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($testimonials)): ?>
                    <?php foreach ($testimonials as $testimonial): ?>
                        <tr>
                            <td>
                                <?php if (!empty($testimonial['avatar']['url'])): ?>
                                    <img src="<?= htmlspecialchars($testimonial['avatar']['url']) ?>" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold"><?= htmlspecialchars($testimonial['name']) ?></td>
                            <td>
                                <div class="small">
                                    <?= htmlspecialchars($testimonial['role'] ?? '') ?>
                                    <?php if(!empty($testimonial['company'])): ?>
                                        <span class="text-muted">@ <?= htmlspecialchars($testimonial['company']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php 
                                $rating = (int)($testimonial['rating'] ?? 5);
                                for($i=1; $i<=5; $i++) {
                                    echo $i <= $rating ? '<i class="fa-solid fa-star text-warning small"></i>' : '<i class="fa-regular fa-star text-muted small"></i>';
                                }
                                ?>
                            </td>
                            <td>
                                <form action="<?= App::url('/admin/testimonials/toggle/' . $testimonial['_id']) ?>" method="POST" class="d-inline">
                                    <?= Csrf::field() ?>
                                    <button type="submit" class="badge <?= ($testimonial['status'] ?? 'active') === 'active' ? 'bg-success' : 'bg-secondary' ?> border-0">
                                        <?= ucfirst(htmlspecialchars($testimonial['status'] ?? 'active')) ?>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="<?= App::url('/admin/testimonials/view/' . $testimonial['_id']) ?>" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?= App::url('/admin/testimonials/edit/' . $testimonial['_id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="<?= App::url('/admin/testimonials/delete/' . $testimonial['_id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this client rating?');">
                                    <?= Csrf::field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fa-regular fa-comment-dots fa-3x mb-3 text-light"></i>
                            <p class="mb-0">No client ratings found.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
