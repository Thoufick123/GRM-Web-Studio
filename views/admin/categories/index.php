<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-tags me-2 text-primary"></i>Manage Categories</h4>
        <small class="text-muted">Control project categories and their active/inactive status across the website</small>
    </div>
    
    <div class="d-flex align-items-center gap-3">
        <!-- Master Works / Portfolio Page Toggle -->
        <div class="form-check form-switch d-inline-flex align-items-center gap-2 border px-3 py-2 rounded-pill bg-white shadow-sm m-0">
            <input class="form-check-input m-0" type="checkbox" role="switch" id="portfolioPageSwitch" <?= $portfolioActive ? 'checked' : '' ?> style="width: 2.6em; height: 1.3em; cursor: pointer;" title="Toggle entire Works / Portfolio page visibility">
            <label class="form-check-label fw-bold mb-0" for="portfolioPageSwitch" id="portfolioPageLabel" style="cursor: pointer;">
                <?= $portfolioActive 
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Page Active</span>' 
                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Page Inactive</span>' ?>
            </label>
        </div>

        <a href="<?= App::url('/admin/categories/create') ?>" class="btn btn-primary shadow-sm"><i class="fa-solid fa-plus me-1"></i> Add Category</a>
    </div>
</div>

<!-- Warning Banner when Page is Inactive -->
<div id="pageInactiveBanner" class="alert alert-warning d-flex align-items-center gap-3 mb-4" role="alert" style="<?= $portfolioActive ? 'display: none !important;' : '' ?>">
    <i class="fa-solid fa-eye-slash fs-4 text-warning"></i>
    <div>
        <strong>Works / Portfolio Page is Inactive:</strong> The entire Works page and navigation link are currently hidden from the public website. Turn the switch above to <strong>Page Active</strong> to display it.
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary ps-4" style="font-size: 0.75rem; font-weight: 600;">NAME</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600;">SLUG</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600;">PROJECTS</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600;">STATUS</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600;">SORT ORDER</th>
                    <th class="text-uppercase text-secondary text-end pe-4" style="font-size: 0.75rem; font-weight: 600;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted"><i class="fa-solid fa-tags fs-2 mb-2 d-block opacity-50"></i>No categories found. Click "Add Category" to create one.</td></tr>
                <?php else: ?>
                    <?php 
                    $items = isset($categories['items']) ? $categories['items'] : $categories;
                    foreach ($items as $category): 
                        $isActive = ($category['status'] ?? 'active') === 'active';
                    ?>
                        <tr id="category-row-<?= $category['_id'] ?>" class="<?= $isActive ? '' : 'table-light opacity-75' ?>">
                            <td class="ps-4">
                                <div class="fw-semibold <?= $isActive ? 'text-dark' : 'text-muted text-decoration-line-through' ?>"><?= htmlspecialchars($category['name']) ?></div>
                                <?php if (!empty($category['description'])): ?>
                                    <small class="text-muted text-truncate d-block" style="max-width: 250px;"><?= htmlspecialchars($category['description']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <code class="text-primary bg-light px-2 py-1 rounded" style="font-size: 0.85rem;"><?= htmlspecialchars($category['slug']) ?></code>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">
                                    <?= (int)($category['projectCount'] ?? 0) ?>
                                </span>
                            </td>
                            <td>
                                <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                    <input class="form-check-input category-toggle-switch" type="checkbox" role="switch" data-id="<?= $category['_id'] ?>" <?= $isActive ? 'checked' : '' ?> style="cursor: pointer; width: 2.4em; height: 1.25em;" title="Toggle Active / Inactive">
                                    <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?> status-badge-<?= $category['_id'] ?>">
                                        <?= $isActive ? '<i class="fa-solid fa-check me-1"></i>Active' : '<i class="fa-solid fa-xmark me-1"></i>Inactive' ?>
                                    </span>
                                </div>
                            </td>
                            <td><?= (int)($category['sortOrder'] ?? 0) ?></td>
                            <td class="text-end pe-4">
                                <a href="<?= App::url('/admin/categories/edit/' . $category['_id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit Category"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= App::url('/admin/categories/delete/' . $category['_id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Category"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = '<?= Csrf::token() ?>';

    // Master Page Toggle Switch
    const pageSwitch = document.getElementById('portfolioPageSwitch');
    const pageLabel = document.getElementById('portfolioPageLabel');
    const pageBanner = document.getElementById('pageInactiveBanner');

    if (pageSwitch) {
        pageSwitch.addEventListener('change', function() {
            const isChecked = this.checked;
            const toggleEl = this;

            if (isChecked) {
                pageLabel.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Page Active</span>';
                if (pageBanner) pageBanner.style.setProperty('display', 'none', 'important');
            } else {
                pageLabel.innerHTML = '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Page Inactive</span>';
                if (pageBanner) {
                    pageBanner.style.removeProperty('display');
                    pageBanner.style.display = 'flex';
                }
            }

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);
            formData.append('is_active', isChecked ? '1' : '0');

            fetch('<?= App::url("/admin/categories/toggle-page") ?>', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (typeof Swal !== 'undefined') {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: isChecked ? 'Works / Portfolio page activated' : 'Works / Portfolio page deactivated'
                    });
                }
            })
            .catch(err => {
                console.error('Failed to toggle page status:', err);
                toggleEl.checked = !isChecked;
            });
        });
    }

    // Individual Category Status Toggle
    document.querySelectorAll('.category-toggle-switch').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const catId = this.dataset.id;
            const isChecked = this.checked;
            const badge = document.querySelector('.status-badge-' + catId);
            const row = document.getElementById('category-row-' + catId);
            const toggleEl = this;
            
            // Optimistic UI update
            if (badge) {
                if (isChecked) {
                    badge.className = 'badge bg-success-subtle text-success border border-success-subtle status-badge-' + catId;
                    badge.innerHTML = '<i class="fa-solid fa-check me-1"></i>Active';
                    if (row) {
                        row.classList.remove('table-light', 'opacity-75');
                        const nameEl = row.querySelector('.fw-semibold');
                        if (nameEl) nameEl.classList.remove('text-muted', 'text-decoration-line-through');
                    }
                } else {
                    badge.className = 'badge bg-secondary-subtle text-secondary border border-secondary-subtle status-badge-' + catId;
                    badge.innerHTML = '<i class="fa-solid fa-xmark me-1"></i>Inactive';
                    if (row) {
                        row.classList.add('table-light', 'opacity-75');
                        const nameEl = row.querySelector('.fw-semibold');
                        if (nameEl) nameEl.classList.add('text-muted', 'text-decoration-line-through');
                    }
                }
            }

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);

            fetch('<?= App::url("/admin/categories/toggle/") ?>' + catId, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (typeof Swal !== 'undefined') {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: isChecked ? 'Category activated' : 'Category deactivated'
                    });
                }
            })
            .catch(err => {
                console.error('Failed to toggle status:', err);
                toggleEl.checked = !isChecked;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update category status.'
                    });
                }
            });
        });
    });
});
</script>
