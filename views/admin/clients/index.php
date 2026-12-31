<?php
use App\Core\App;
use App\Core\Csrf;

$items = isset($clients['items']) ? $clients['items'] : $clients;
$totalClients = count($items);
$activeClientsCount = count(array_filter($items, fn($c) => ($c['status'] ?? 'active') === 'active'));
$inactiveClientsCount = $totalClients - $activeClientsCount;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-handshake me-2 text-primary"></i>Hero Banner Clients</h4>
        <small class="text-muted">Manage client logos and brand partnerships displayed in the homepage hero banner</small>
    </div>
    
    <div class="d-flex align-items-center gap-3">
        <!-- Master Hero Clients Section Toggle -->
        <div class="form-check form-switch d-inline-flex align-items-center gap-2 border px-3 py-2 rounded-pill bg-white shadow-sm m-0">
            <input class="form-check-input m-0" type="checkbox" role="switch" id="heroClientsSwitch" <?= $heroClientsActive ? 'checked' : '' ?> style="width: 2.6em; height: 1.3em; cursor: pointer;" title="Toggle Hero Banner Clients section visibility on homepage">
            <label class="form-check-label fw-bold mb-0" for="heroClientsSwitch" id="heroClientsLabel" style="cursor: pointer;">
                <?= $heroClientsActive 
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Section Active</span>' 
                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Section Inactive</span>' ?>
            </label>
        </div>

        <a href="<?= App::url('/admin/clients/create') ?>" class="btn btn-primary shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Client
        </a>
    </div>
</div>

<!-- Warning Banner when Master Section is Inactive -->
<div id="sectionInactiveBanner" class="alert alert-warning d-flex align-items-center gap-3 mb-4 rounded-3 shadow-sm border-warning" role="alert" style="<?= $heroClientsActive ? 'display: none !important;' : '' ?>">
    <i class="fa-solid fa-eye-slash fs-4 text-warning"></i>
    <div class="flex-grow-1">
        <strong>Hero Banner Clients Section is Inactive:</strong> The entire client logos strip is currently hidden from the public homepage. Turn the switch above to <strong>Section Active</strong> to display it live.
    </div>
</div>

<!-- Stat Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Total Clients</div>
                    <div class="fs-4 fw-bold text-dark mt-1" id="stat-total"><?= $totalClients ?></div>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-handshake fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Active in Banner</div>
                    <div class="fs-4 fw-bold text-success mt-1" id="stat-active"><?= $activeClientsCount ?></div>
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Inactive Clients</div>
                    <div class="fs-4 fw-bold text-secondary mt-1" id="stat-inactive"><?= $inactiveClientsCount ?></div>
                </div>
                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-circle-pause fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Hero Section</div>
                    <div class="fs-5 fw-bold mt-1" id="stat-visibility">
                        <?= $heroClientsActive ? '<span class="text-success"><i class="fa-solid fa-broadcast-tower me-1"></i>Visible</span>' : '<span class="text-danger"><i class="fa-solid fa-eye-slash me-1"></i>Hidden</span>' ?>
                    </div>
                </div>
                <div class="rounded-circle <?= $heroClientsActive ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?> d-flex align-items-center justify-content-center" id="stat-visibility-icon" style="width: 44px; height: 44px;">
                    <i class="fa-solid <?= $heroClientsActive ? 'fa-eye' : 'fa-eye-slash' ?> fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark">Client List</span>
            <span class="badge bg-light text-secondary border rounded-pill" id="client-count-pill"><?= $totalClients ?> Brands</span>
        </div>
        <div class="d-flex align-items-center gap-2" style="max-width: 320px; width: 100%;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                <input type="text" id="clientSearchInput" class="form-control bg-light border-start-0" placeholder="Search by name or URL...">
            </div>
        </div>
    </div>
    
    <div class="table-responsive w-100">
        <table class="table table-hover align-middle mb-0 w-100" id="clientsTable">
            <thead class="table-light">
                <tr>
                    <th class="ps-4 text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 110px;">LOGO</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 28%;">CLIENT / BRAND</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 25%;">WEBSITE URL</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600; width: 120px;">SORT ORDER</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 160px;">STATUS</th>
                    <th class="pe-4 text-uppercase text-secondary text-end" style="font-size: 0.75rem; font-weight: 600; width: 120px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr id="no-clients-row">
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="py-4">
                                <i class="fa-solid fa-handshake fs-1 mb-3 text-secondary opacity-50"></i>
                                <h6 class="fw-bold text-dark">No clients found</h6>
                                <p class="text-muted small mb-3">Add your first partner or client logo to display in the hero banner.</p>
                                <a href="<?= App::url('/admin/clients/create') ?>" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-plus me-1"></i> Add Client
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $client): 
                        $isActive = ($client['status'] ?? 'active') === 'active';
                        $url = !empty($client['url']) ? $client['url'] : (!empty($client['website']) ? $client['website'] : '');
                    ?>
                        <tr id="client-row-<?= $client['_id'] ?>" class="client-table-row <?= $isActive ? '' : 'table-light opacity-75' ?>" data-name="<?= htmlspecialchars(strtolower($client['name'] ?? '')) ?>" data-url="<?= htmlspecialchars(strtolower($url)) ?>">
                            <td class="ps-4">
                                <?php if (!empty($client['logo']['url'])): ?>
                                    <div class="rounded-3 border p-1 bg-white d-flex align-items-center justify-content-center shadow-2xs" style="width: 72px; height: 48px;">
                                        <img src="<?= htmlspecialchars($client['logo']['url']) ?>" alt="<?= htmlspecialchars($client['name']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    </div>
                                <?php else: ?>
                                    <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-secondary" style="width: 72px; height: 48px;">
                                        <i class="fa-solid fa-image fs-5 opacity-50"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6 client-name-text"><?= htmlspecialchars($client['name'] ?? '') ?></div>
                                <div class="text-muted small">ID: <span class="font-monospace" style="font-size: 0.75rem;"><?= substr((string)$client['_id'], -6) ?></span></div>
                            </td>
                            <td>
                                <?php if (!empty($url) && $url !== '-'): ?>
                                    <?php 
                                        $displayUrl = preg_replace('#^https?://(www\.)?#i', '', rtrim($url, '/'));
                                    ?>
                                    <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light border text-primary text-decoration-none d-inline-flex align-items-center gap-1 text-truncate" style="max-width: 220px;" title="<?= htmlspecialchars($url) ?>">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-muted" style="font-size: 0.75rem;"></i>
                                        <span class="text-truncate"><?= htmlspecialchars($displayUrl) ?></span>
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border px-2 py-1"><i class="fa-solid fa-minus me-1"></i>No URL</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center">
                                    <input type="number" 
                                           class="form-control form-control-sm text-center font-monospace sort-order-input" 
                                           data-id="<?= $client['_id'] ?>" 
                                           value="<?= (int)($client['sortOrder'] ?? 0) ?>" 
                                           style="width: 65px; font-weight: 600;" 
                                           title="Change display sequence">
                                </div>
                            </td>
                            <td>
                                <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                    <input class="form-check-input client-toggle-switch" 
                                           type="checkbox" 
                                           role="switch" 
                                           data-id="<?= $client['_id'] ?>" 
                                           <?= $isActive ? 'checked' : '' ?> 
                                           style="cursor: pointer; width: 2.4em; height: 1.25em;" 
                                           title="Toggle Active / Inactive">
                                    <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?> status-badge-<?= $client['_id'] ?>" style="min-width: 74px; text-align: center;">
                                        <?= $isActive ? '<i class="fa-solid fa-check me-1"></i>Active' : '<i class="fa-solid fa-xmark me-1"></i>Inactive' ?>
                                    </span>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= App::url('/admin/clients/edit/' . $client['_id']) ?>" class="btn btn-outline-primary" title="Edit Client">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="<?= App::url('/admin/clients/delete/' . $client['_id']) ?>" method="POST" class="d-inline delete-client-form">
                                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                        <button type="button" class="btn btn-outline-danger btn-delete-client" title="Delete Client">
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

    // 1. Master Hero Clients Section Toggle Switch
    const heroSwitch = document.getElementById('heroClientsSwitch');
    const heroLabel = document.getElementById('heroClientsLabel');
    const heroBanner = document.getElementById('sectionInactiveBanner');
    const statVisibility = document.getElementById('stat-visibility');
    const statVisIcon = document.getElementById('stat-visibility-icon');

    if (heroSwitch) {
        heroSwitch.addEventListener('change', function() {
            const isChecked = this.checked;
            const toggleEl = this;

            if (isChecked) {
                heroLabel.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Section Active</span>';
                if (heroBanner) heroBanner.style.setProperty('display', 'none', 'important');
                if (statVisibility) statVisibility.innerHTML = '<span class="text-success"><i class="fa-solid fa-broadcast-tower me-1"></i>Visible</span>';
                if (statVisIcon) {
                    statVisIcon.className = 'rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center';
                    statVisIcon.innerHTML = '<i class="fa-solid fa-eye fs-5"></i>';
                }
            } else {
                heroLabel.innerHTML = '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Section Inactive</span>';
                if (heroBanner) {
                    heroBanner.style.removeProperty('display');
                    heroBanner.style.display = 'flex';
                }
                if (statVisibility) statVisibility.innerHTML = '<span class="text-danger"><i class="fa-solid fa-eye-slash me-1"></i>Hidden</span>';
                if (statVisIcon) {
                    statVisIcon.className = 'rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center';
                    statVisIcon.innerHTML = '<i class="fa-solid fa-eye-slash fs-5"></i>';
                }
            }

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);
            formData.append('is_active', isChecked ? '1' : '0');

            fetch('<?= App::url("/admin/clients/toggle-section") ?>', {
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
                        title: data.message || 'Hero Banner Clients status updated'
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

    // 2. Individual Client Toggle Switches
    const clientSwitches = document.querySelectorAll('.client-toggle-switch');
    clientSwitches.forEach(sw => {
        sw.addEventListener('change', function() {
            const clientId = this.getAttribute('data-id');
            const isChecked = this.checked;
            const row = document.getElementById('client-row-' + clientId);
            const badge = document.querySelector('.status-badge-' + clientId);
            const toggleEl = this;

            if (isChecked) {
                if (row) row.classList.remove('table-light', 'opacity-75');
                if (badge) {
                    badge.className = 'badge bg-success-subtle text-success border border-success-subtle status-badge-' + clientId;
                    badge.innerHTML = '<i class="fa-solid fa-check me-1"></i>Active';
                }
            } else {
                if (row) row.classList.add('table-light', 'opacity-75');
                if (badge) {
                    badge.className = 'badge bg-secondary-subtle text-secondary border border-secondary-subtle status-badge-' + clientId;
                    badge.innerHTML = '<i class="fa-solid fa-xmark me-1"></i>Inactive';
                }
            }

            // Update stats cards live
            updateStatsCounts();

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);

            fetch('<?= App::url("/admin/clients/toggle/") ?>' + clientId, {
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
                        title: data.message || 'Client status updated'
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
                        text: 'Failed to update client status. Please try again.'
                    });
                }
            });
        });
    });

    // Helper to calculate active & inactive counts
    function updateStatsCounts() {
        const switches = document.querySelectorAll('.client-toggle-switch');
        let activeCount = 0;
        switches.forEach(s => { if (s.checked) activeCount++; });
        const inactiveCount = switches.length - activeCount;

        const statActive = document.getElementById('stat-active');
        const statInactive = document.getElementById('stat-inactive');
        if (statActive) statActive.textContent = activeCount;
        if (statInactive) statInactive.textContent = inactiveCount;
    }

    // 3. Inline Sort Order Update
    const sortClientRows = () => {
        const tbody = document.querySelector('#clientsTable tbody');
        if (!tbody) return;
        const rows = Array.from(tbody.querySelectorAll('tr.client-table-row'));
        if (rows.length === 0) return;

        rows.sort((a, b) => {
            const orderA = parseInt(a.querySelector('.sort-order-input')?.value ?? '0', 10) || 0;
            const orderB = parseInt(b.querySelector('.sort-order-input')?.value ?? '0', 10) || 0;
            if (orderA !== orderB) return orderA - orderB;
            const nameA = a.getAttribute('data-name') || '';
            const nameB = b.getAttribute('data-name') || '';
            return nameA.localeCompare(nameB);
        });

        rows.forEach(row => tbody.appendChild(row));
    };

    const orderInputs = document.querySelectorAll('.sort-order-input');
    orderInputs.forEach(input => {
        input.addEventListener('change', function() {
            const clientId = this.getAttribute('data-id');
            const sortOrder = this.value;

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);
            formData.append('sortOrder', sortOrder);

            fetch('<?= App::url("/admin/clients/order/") ?>' + clientId, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    throw new Error(data.error || data.message || 'Failed to update sort order.');
                }
                return data;
            })
            .then(data => {
                sortClientRows();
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
            .catch(err => {
                console.error(err);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Order Update Failed',
                        text: err.message || 'Could not save sort order. Please refresh and try again.'
                    });
                }
            });
        });
    });

    // 4. Live Table Search Filter
    const searchInput = document.getElementById('clientSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const term = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.client-table-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const url = row.getAttribute('data-url') || '';
                if (name.includes(term) || url.includes(term)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // 5. SweetAlert Delete Confirmation
    const deleteButtons = document.querySelectorAll('.btn-delete-client');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Delete Client?',
                    text: "This brand logo will be removed from the hero banner carousel.",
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
                if (confirm('Are you sure you want to delete this client?')) {
                    form.submit();
                }
            }
        });
    });
});
</script>
