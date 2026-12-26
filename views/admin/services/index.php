<?php
use App\Core\App;
use App\Core\Csrf;

$items = isset($services['items']) ? $services['items'] : $services;
$totalCount = $stats['total'] ?? count($items);
$activeCount = $stats['active'] ?? count(array_filter($items, fn($s) => ($s['status'] ?? 'draft') === 'active'));
$draftCount = $stats['draft'] ?? ($totalCount - $activeCount);
$featuredCount = $stats['featured'] ?? count(array_filter($items, fn($s) => !empty($s['featured']) || !empty($s['isFeatured'])));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-layer-group me-2 text-primary"></i>Services Catalog</h4>
        <small class="text-muted">Manage agency offerings, service details, pricing features, and active/inactive visibility</small>
    </div>
    
    <div class="d-flex align-items-center gap-3">
        <!-- Master Services Section Switch -->
        <div class="form-check form-switch d-inline-flex align-items-center gap-2 border px-3 py-2 rounded-pill bg-white shadow-sm m-0">
            <input class="form-check-input m-0" type="checkbox" role="switch" id="servicesPageSwitch" <?= $servicesPageActive ? 'checked' : '' ?> style="width: 2.6em; height: 1.3em; cursor: pointer;" title="Toggle Services section visibility on public website">
            <label class="form-check-label fw-bold mb-0" for="servicesPageSwitch" id="servicesPageLabel" style="cursor: pointer;">
                <?= $servicesPageActive 
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Section Active</span>' 
                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Section Inactive</span>' ?>
            </label>
        </div>

        <a href="<?= App::url('/services') ?>" target="_blank" class="btn btn-outline-secondary shadow-sm">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Site
        </a>
        
        <a href="<?= App::url('/admin/services/create') ?>" class="btn btn-primary shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Service
        </a>
    </div>
</div>

<!-- Warning Banner when Master Section is Inactive -->
<div id="sectionInactiveBanner" class="alert alert-warning d-flex align-items-center gap-3 mb-4 rounded-3 shadow-sm border-warning" role="alert" style="<?= $servicesPageActive ? 'display: none !important;' : '' ?>">
    <i class="fa-solid fa-eye-slash fs-4 text-warning"></i>
    <div class="flex-grow-1">
        <strong>Services Section is Inactive:</strong> The Services page and homepage services section are currently hidden from the public website. Turn the switch above to <strong>Section Active</strong> to display them live.
    </div>
</div>

<!-- Stat Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Total Services</div>
                    <div class="fs-4 fw-bold text-dark mt-1" id="stat-total"><?= $totalCount ?></div>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-layer-group fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Active in Catalog</div>
                    <div class="fs-4 fw-bold text-success mt-1" id="stat-active"><?= $activeCount ?></div>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-circle-check fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Draft / Hidden</div>
                    <div class="fs-4 fw-bold text-secondary mt-1" id="stat-draft"><?= $draftCount ?></div>
                </div>
                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-eye-slash fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Featured Services</div>
                    <div class="fs-4 fw-bold text-warning mt-1"><?= $featuredCount ?></div>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-star fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Services Table Card -->
<div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
    <!-- Header with Live Search -->
    <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark">Services List</span>
            <span class="badge bg-light text-secondary border rounded-pill" id="service-count-pill"><?= $totalCount ?> Services</span>
        </div>
        <div class="d-flex align-items-center gap-2" style="max-width: 320px; width: 100%;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                <input type="text" id="serviceSearchInput" class="form-control bg-light border-start-0" placeholder="Search services...">
            </div>
        </div>
    </div>
    
    <!-- Full-Width Optimized Table -->
    <div class="table-responsive w-100">
        <table class="table table-hover align-middle mb-0 w-100" id="servicesTable">
            <thead class="table-light">
                <tr>
                    <th class="ps-4 text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 80px;">ICON</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 32%;">SERVICE TITLE & SLUG</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 24%;">DESCRIPTION & DETAILS</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600; width: 110px;">FEATURED</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600; width: 100px;">ORDER</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 160px;">STATUS</th>
                    <th class="pe-4 text-uppercase text-secondary text-end" style="font-size: 0.75rem; font-weight: 600; width: 130px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr id="no-services-row">
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="py-4">
                                <i class="fa-solid fa-layer-group fs-1 mb-3 text-secondary opacity-50"></i>
                                <h6 class="fw-bold text-dark">No services found</h6>
                                <p class="text-muted small mb-3">Add your first agency service offering to display on the website.</p>
                                <a href="<?= App::url('/admin/services/create') ?>" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-plus me-1"></i> Add Service
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $service): 
                        $isActive = ($service['status'] ?? 'draft') === 'active';
                        $isFeatured = !empty($service['featured']) || !empty($service['isFeatured']);
                        $iconClass = !empty($service['icon']) ? $service['icon'] : 'fa-solid fa-cube';
                    ?>
                        <tr id="service-row-<?= $service['_id'] ?>" class="service-table-row <?= $isActive ? '' : 'table-light opacity-75' ?>" data-title="<?= htmlspecialchars(strtolower($service['title'] ?? '')) ?>" data-slug="<?= htmlspecialchars(strtolower($service['slug'] ?? '')) ?>">
                            <td class="ps-4">
                                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: rgba(110, 86, 207, 0.1); color: #6e56cf;">
                                    <i class="<?= htmlspecialchars($iconClass) ?> fs-5"></i>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6 service-title-text"><?= htmlspecialchars($service['title'] ?? '') ?></div>
                                <code class="text-primary bg-light px-2 py-0.5 rounded font-monospace" style="font-size: 0.78rem;">/services/<?= htmlspecialchars($service['slug'] ?? '') ?></code>
                            </td>
                            <td>
                                <div class="text-muted text-truncate" style="max-width: 280px; font-size: 0.85rem;">
                                    <?= htmlspecialchars($service['shortDescription'] ?? ($service['description'] ?? '')) ?>
                                </div>
                                <?php if (!empty($service['deliverables']) && is_array($service['deliverables'])): ?>
                                    <small class="text-secondary"><i class="fa-solid fa-check-circle text-success me-1"></i><?= count($service['deliverables']) ?> Deliverables</small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isFeatured): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-semibold">
                                        <i class="fa-solid fa-star me-1 text-warning"></i>Featured
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <input type="number" 
                                       class="form-control form-control-sm text-center font-monospace sort-order-input" 
                                       data-id="<?= $service['_id'] ?>" 
                                       value="<?= (int)($service['sortOrder'] ?? 0) ?>" 
                                       style="width: 60px; font-weight: 600;" 
                                       title="Change display sequence">
                            </td>
                            <td>
                                <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                    <input class="form-check-input service-toggle-switch" 
                                           type="checkbox" 
                                           role="switch" 
                                           data-id="<?= $service['_id'] ?>" 
                                           <?= $isActive ? 'checked' : '' ?> 
                                           style="cursor: pointer; width: 2.4em; height: 1.25em;" 
                                           title="Toggle Active / Draft">
                                    <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?> status-badge-<?= $service['_id'] ?>" style="min-width: 74px; text-align: center;">
                                        <?= $isActive ? '<i class="fa-solid fa-check me-1"></i>Active' : '<i class="fa-solid fa-pen-ruler me-1"></i>Draft' ?>
                                    </span>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= App::url('/services/' . $service['slug']) ?>" target="_blank" class="btn btn-outline-secondary" title="View Public Page">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a href="<?= App::url('/admin/services/edit/' . $service['_id']) ?>" class="btn btn-outline-primary" title="Edit Service">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="<?= App::url('/admin/services/delete/' . $service['_id']) ?>" method="POST" class="d-inline delete-service-form">
                                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                        <button type="button" class="btn btn-outline-danger btn-delete-service" title="Delete Service">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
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

    // 1. Master Services Section Toggle Switch
    const pageSwitch = document.getElementById('servicesPageSwitch');
    const pageLabel = document.getElementById('servicesPageLabel');
    const pageBanner = document.getElementById('sectionInactiveBanner');

    if (pageSwitch) {
        pageSwitch.addEventListener('change', function() {
            const isChecked = this.checked;
            const toggleEl = this;

            if (isChecked) {
                pageLabel.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Section Active</span>';
                if (pageBanner) pageBanner.style.setProperty('display', 'none', 'important');
            } else {
                pageLabel.innerHTML = '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Section Inactive</span>';
                if (pageBanner) {
                    pageBanner.style.removeProperty('display');
                    pageBanner.style.display = 'flex';
                }
            }

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);
            formData.append('is_active', isChecked ? '1' : '0');

            fetch('<?= App::url("/admin/services/toggle-page") ?>', {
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
                        title: data.message || 'Services section status updated'
                    });
                }
            })
            .catch(err => {
                console.error(err);
                toggleEl.checked = !isChecked;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update section status. Please try again.'
                    });
                }
            });
        });
    }

    // 2. Individual Service Toggle Switches
    const serviceSwitches = document.querySelectorAll('.service-toggle-switch');
    serviceSwitches.forEach(sw => {
        sw.addEventListener('change', function() {
            const serviceId = this.getAttribute('data-id');
            const isChecked = this.checked;
            const row = document.getElementById('service-row-' + serviceId);
            const badge = document.querySelector('.status-badge-' + serviceId);
            const toggleEl = this;

            if (isChecked) {
                if (row) row.classList.remove('table-light', 'opacity-75');
                if (badge) {
                    badge.className = 'badge bg-success-subtle text-success border border-success-subtle status-badge-' + serviceId;
                    badge.innerHTML = '<i class="fa-solid fa-check me-1"></i>Active';
                }
            } else {
                if (row) row.classList.add('table-light', 'opacity-75');
                if (badge) {
                    badge.className = 'badge bg-secondary-subtle text-secondary border border-secondary-subtle status-badge-' + serviceId;
                    badge.innerHTML = '<i class="fa-solid fa-pen-ruler me-1"></i>Draft';
                }
            }

            // Update stats cards live
            updateStatsCounts();

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);

            fetch('<?= App::url("/admin/services/toggle/") ?>' + serviceId, {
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
                        title: data.message || 'Service status updated'
                    });
                }
            })
            .catch(err => {
                console.error(err);
                toggleEl.checked = !isChecked;
                updateStatsCounts();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update service status. Please try again.'
                    });
                }
            });
        });
    });

    // Helper to calculate active & draft counts
    function updateStatsCounts() {
        const switches = document.querySelectorAll('.service-toggle-switch');
        let activeCount = 0;
        switches.forEach(s => { if (s.checked) activeCount++; });
        const draftCount = switches.length - activeCount;

        const statActive = document.getElementById('stat-active');
        const statDraft = document.getElementById('stat-draft');
        if (statActive) statActive.textContent = activeCount;
        if (statDraft) statDraft.textContent = draftCount;
    }

    // 3. Inline Sort Order Update
    const orderInputs = document.querySelectorAll('.sort-order-input');
    orderInputs.forEach(input => {
        input.addEventListener('change', function() {
            const serviceId = this.getAttribute('data-id');
            const sortOrder = this.value;

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);
            formData.append('sortOrder', sortOrder);

            fetch('<?= App::url("/admin/services/order/") ?>' + serviceId, {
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
                        timer: 1500,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Order updated'
                    });
                }
            })
            .catch(err => console.error(err));
        });
    });

    // 4. Live Table Search Filter
    const searchInput = document.getElementById('serviceSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const term = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.service-table-row');

            rows.forEach(row => {
                const title = row.getAttribute('data-title') || '';
                const slug = row.getAttribute('data-slug') || '';
                if (title.includes(term) || slug.includes(term)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // 5. SweetAlert Delete Confirmation
    const deleteButtons = document.querySelectorAll('.btn-delete-service');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Delete Service?',
                    text: "This service offering will be removed from your catalog.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('Are you sure you want to delete this service?')) {
                    form.submit();
                }
            }
        });
    });
});
</script>
