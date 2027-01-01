<?php
use App\Core\App;
use App\Core\Csrf;

$items = isset($team['items']) ? $team['items'] : $team;
$totalCount = count($items);
$activeCount = count(array_filter($items, fn($m) => ($m['status'] ?? 'active') === 'active'));
$inactiveCount = $totalCount - $activeCount;
?>

<!-- Header Action Strip -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <ul class="nav nav-tabs border-bottom-0 mb-0">
        <li class="nav-item">
            <a class="nav-link active fw-semibold" href="<?= App::url('/admin/team') ?>">
                <i class="fa-solid fa-users me-1 text-primary"></i> Team List
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold" href="<?= App::url('/admin/team/create') ?>">
                <i class="fa-solid fa-plus me-1 text-success"></i> Create New
            </a>
        </li>
    </ul>
    
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small">
            Total: <strong><?= $totalCount ?></strong>
        </span>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small">
            Active: <strong><?= $activeCount ?></strong>
        </span>
        <?php if ($inactiveCount > 0): ?>
        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill small">
            Inactive: <strong><?= $inactiveCount ?></strong>
        </span>
        <?php endif; ?>
        <a href="<?= App::url('/admin/team/create') ?>" class="btn btn-primary shadow-sm ms-2">
            <i class="fa-solid fa-user-plus me-1"></i> Add Team Member
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary ps-4" style="font-size: 0.75rem; font-weight: 600; width: 70px;">PHOTO</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; min-width: 220px;">MEMBER INFO</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; min-width: 160px;">ROLE</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; min-width: 170px;">SOCIAL / ICONS</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600; width: 120px;">IMAGE ORDER</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600; width: 140px;">STATUS</th>
                    <th class="text-uppercase text-secondary text-end pe-4" style="font-size: 0.75rem; font-weight: 600; width: 130px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-users-slash fs-2 mb-2 d-block opacity-50"></i>
                            No team members found. Click "Add Team Member" above to create one.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $member): 
                        $isActive = ($member['status'] ?? 'active') === 'active';
                        $social = $member['social'] ?? [];
                        $customs = $social['customs'] ?? [];
                        $hasCustomUrl = !empty($social['customUrl']) && !empty($social['customIcon']);
                    ?>
                        <tr id="team-row-<?= $member['_id'] ?>" class="<?= $isActive ? '' : 'table-light opacity-75' ?>">
                            <!-- Photo -->
                            <td class="ps-4">
                                <div class="position-relative d-inline-block">
                                    <?php if (!empty($member['photo']['url'])): ?>
                                        <img src="<?= htmlspecialchars($member['photo']['url']) ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="rounded-circle border shadow-sm bg-white" style="width: 48px; height: 48px; object-fit: contain;">
                                    <?php else: ?>
                                        <div class="bg-light rounded-circle border d-flex align-items-center justify-content-center text-secondary shadow-sm" style="width: 48px; height: 48px;">
                                            <i class="fa-solid fa-user fs-5"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="position-absolute bottom-0 end-0 p-1 rounded-circle <?= $isActive ? 'bg-success' : 'bg-secondary' ?> border border-white" style="width: 12px; height: 12px;" title="<?= $isActive ? 'Active' : 'Inactive' ?>"></span>
                                </div>
                            </td>

                            <!-- Member Info -->
                            <td>
                                <div class="fw-bold <?= $isActive ? 'text-dark' : 'text-muted text-decoration-line-through' ?> member-name">
                                    <?= htmlspecialchars($member['name']) ?>
                                </div>
                                <?php if (!empty($member['teamRolesDef']) && (!isset($member['teamRolesDef_active']) || $member['teamRolesDef_active'] === '1')): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0 mt-1" style="font-size: 0.72rem;">
                                        <?= htmlspecialchars($member['teamRolesDef']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($member['bio'])): ?>
                                    <div class="text-muted small text-truncate mt-1" style="max-width: 260px;" title="<?= htmlspecialchars($member['bio']) ?>">
                                        <?= htmlspecialchars($member['bio']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- Role -->
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-medium" style="font-size: 0.85rem;">
                                    <?= htmlspecialchars($member['role']) ?>
                                </span>
                            </td>

                            <!-- Social Links & Custom Icons Preview -->
                            <td>
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <?php if (!empty($social['linkedin']) && (!isset($social['linkedin_active']) || $social['linkedin_active'] === '1')): ?>
                                        <a href="<?= htmlspecialchars($social['linkedin']) ?>" target="_blank" rel="noopener" class="text-primary text-decoration-none" title="LinkedIn"><i class="fa-brands fa-linkedin fs-5"></i></a>
                                    <?php endif; ?>
                                    <?php if (!empty($social['twitter']) && (!isset($social['twitter_active']) || $social['twitter_active'] === '1')): ?>
                                        <a href="<?= htmlspecialchars($social['twitter']) ?>" target="_blank" rel="noopener" class="text-info text-decoration-none" title="Twitter/X"><i class="fa-brands fa-twitter fs-5"></i></a>
                                    <?php endif; ?>
                                    <?php if (!empty($social['github']) && (!isset($social['github_active']) || $social['github_active'] === '1')): ?>
                                        <a href="<?= htmlspecialchars($social['github']) ?>" target="_blank" rel="noopener" class="text-dark text-decoration-none" title="GitHub"><i class="fa-brands fa-github fs-5"></i></a>
                                    <?php endif; ?>
                                    <?php if (!empty($customs) && is_array($customs)): ?>
                                        <?php foreach ($customs as $custom): ?>
                                            <?php if (!empty($custom['url']) && (!isset($custom['active']) || $custom['active'] === '1' || $custom['active'] === true)): ?>
                                                <a href="<?= htmlspecialchars($custom['url']) ?>" target="_blank" rel="noopener" class="text-secondary text-decoration-none" title="Custom Link"><i class="<?= htmlspecialchars($custom['icon'] ?: 'fa-solid fa-globe') ?> fs-5"></i></a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php elseif ($hasCustomUrl): ?>
                                        <a href="<?= htmlspecialchars($social['customUrl']) ?>" target="_blank" rel="noopener" class="text-secondary text-decoration-none" title="Custom Link"><i class="<?= htmlspecialchars($social['customIcon'] ?: 'fa-solid fa-globe') ?> fs-5"></i></a>
                                    <?php endif; ?>
                                    <?php if (empty($social['linkedin']) && empty($social['twitter']) && empty($social['github']) && empty($customs) && !$hasCustomUrl): ?>
                                        <span class="text-muted small fst-italic">None</span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Image Order (Sort Order) with Instant Live Update -->
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center">
                                    <input type="number" min="0" class="form-control form-control-sm text-center fw-bold text-primary order-input" 
                                           style="width: 75px; border-radius: 6px;" 
                                           value="<?= (int)($member['sortOrder'] ?? 0) ?>" 
                                           data-id="<?= $member['_id'] ?>"
                                           title="Change order number and press Enter or click away to save">
                                </div>
                            </td>

                            <!-- Status Toggle -->
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-flex align-items-center gap-2 m-0">
                                    <input class="form-check-input team-status-toggle" type="checkbox" role="switch" data-id="<?= $member['_id'] ?>" <?= $isActive ? 'checked' : '' ?> style="cursor: pointer; width: 2.3em; height: 1.2em;" title="Toggle Active / Inactive">
                                    <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?> team-status-badge-<?= $member['_id'] ?>" style="min-width: 60px;">
                                        <?= $isActive ? '<i class="fa-solid fa-check me-1"></i>Active' : '<i class="fa-solid fa-xmark me-1"></i>Inactive' ?>
                                    </span>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <a href="<?= App::url('/admin/team/view/' . $member['_id']) ?>" class="btn btn-sm btn-outline-info" title="View Profile"><i class="fa-solid fa-eye"></i></a>
                                    <a href="<?= App::url('/admin/team/edit/' . $member['_id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit Profile"><i class="fa-solid fa-pen"></i></a>
                                    <form action="<?= App::url('/admin/team/delete/' . $member['_id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete <?= htmlspecialchars(addslashes($member['name'])) ?>?');">
                                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Member"><i class="fa-solid fa-trash"></i></button>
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

    // Status toggle logic
    document.querySelectorAll('.team-status-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const memberId = this.dataset.id;
            const isChecked = this.checked;
            const badge = document.querySelector('.team-status-badge-' + memberId);
            const row = document.getElementById('team-row-' + memberId);
            const toggleEl = this;

            if (badge) {
                if (isChecked) {
                    badge.className = 'badge bg-success-subtle text-success border border-success-subtle team-status-badge-' + memberId;
                    badge.innerHTML = '<i class="fa-solid fa-check me-1"></i>Active';
                    if (row) {
                        row.classList.remove('table-light', 'opacity-75');
                        const nameEl = row.querySelector('.member-name');
                        if (nameEl) nameEl.classList.remove('text-muted', 'text-decoration-line-through');
                    }
                } else {
                    badge.className = 'badge bg-secondary-subtle text-secondary border border-secondary-subtle team-status-badge-' + memberId;
                    badge.innerHTML = '<i class="fa-solid fa-xmark me-1"></i>Inactive';
                    if (row) {
                        row.classList.add('table-light', 'opacity-75');
                        const nameEl = row.querySelector('.member-name');
                        if (nameEl) nameEl.classList.add('text-muted', 'text-decoration-line-through');
                    }
                }
            }

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);

            fetch('<?= App::url("/admin/team/toggle/") ?>' + memberId, {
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
                        title: isChecked ? 'Team member activated' : 'Team member deactivated'
                    });
                }
            })
            .catch(err => {
                console.error('Failed to toggle status:', err);
                toggleEl.checked = !isChecked;
            });
        });
    });

    // Instant Image Order (sortOrder) Update
    document.querySelectorAll('.order-input').forEach(function(input) {
        let initialValue = input.value;

        function saveOrder(el) {
            const memberId = el.dataset.id;
            const newOrder = el.value.trim();
            if (newOrder === initialValue) return;

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);
            formData.append('sortOrder', newOrder);

            fetch('<?= App::url("/admin/team/order/") ?>' + memberId, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                initialValue = newOrder;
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
                        title: 'Image order set to ' + newOrder
                    });
                }
            })
            .catch(err => {
                console.error('Failed to update order:', err);
                el.value = initialValue;
            });
        }

        input.addEventListener('change', function() { saveOrder(this); });
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.blur();
            }
        });
    });
});
</script>
