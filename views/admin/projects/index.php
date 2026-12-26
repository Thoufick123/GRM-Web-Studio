<?php
use App\Core\App;
use App\Core\Csrf;

$totalCount = $stats['total'] ?? (isset($projects['items']) ? count($projects['items']) : 0);
$activeCount = $stats['active'] ?? 0;
$draftCount = $stats['draft'] ?? 0;
$catCount = $stats['categories'] ?? 0;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="m-0 fw-bold"><i class="fa-solid fa-briefcase me-2 text-primary"></i>Projects & Portfolio</h4>
        <small class="text-muted">Manage portfolio showcase projects, client deliverables, and case studies</small>
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <a href="<?= App::url('/projects') ?>" target="_blank" class="btn btn-outline-secondary shadow-sm">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Site
        </a>
        <a href="<?= App::url('/admin/projects/create') ?>" class="btn btn-primary shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Project
        </a>
    </div>
</div>

<!-- Stat Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Total Projects</div>
                    <div class="fs-4 fw-bold text-dark mt-1" id="stat-total"><?= $totalCount ?></div>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-briefcase fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Active & Published</div>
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
                    <i class="fa-solid fa-pen-ruler fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Categories</div>
                    <div class="fs-4 fw-bold text-info mt-1"><?= $catCount ?></div>
                </div>
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-tags fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card with Integrated Filters -->
<div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
    <!-- Filter Bar Header -->
    <div class="card-header bg-white border-bottom p-3">
        <form action="<?= App::url('/admin/projects') ?>" method="GET" class="row g-2 align-items-center" id="projectFilterForm">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                    <input type="text" class="form-control bg-light border-start-0" name="q" placeholder="Search by title, client, slug..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <select name="category" class="form-select bg-light" onchange="document.getElementById('projectFilterForm').submit()">
                    <option value="">All Categories</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['_id'] ?>" <?= ($selectedCategory ?? '') == (string)$cat['_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <div class="col-6 col-md-3">
                <select name="status" class="form-select bg-light" onchange="document.getElementById('projectFilterForm').submit()">
                    <option value="">All Statuses</option>
                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Active (Published)</option>
                    <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Hidden)</option>
                </select>
            </div>
            
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
                <?php if (!empty($search) || !empty($status) || !empty($selectedCategory)): ?>
                    <a href="<?= App::url('/admin/projects') ?>" class="btn btn-outline-secondary" title="Clear Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- Table Body -->
    <div class="table-responsive w-100">
        <table class="table table-hover align-middle mb-0 w-100" id="projectsTable">
            <thead class="table-light">
                <tr>
                    <th class="ps-4 text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 90px;">PREVIEW</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 32%;">PROJECT TITLE & SLUG</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 20%;">CATEGORY</th>
                    <th class="text-uppercase text-secondary text-center" style="font-size: 0.75rem; font-weight: 600; width: 14%;">FEATURED</th>
                    <th class="text-uppercase text-secondary" style="font-size: 0.75rem; font-weight: 600; width: 18%;">STATUS</th>
                    <th class="pe-4 text-uppercase text-secondary text-end" style="font-size: 0.75rem; font-weight: 600; width: 140px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($projects['items'])): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="py-4">
                                <i class="fa-solid fa-briefcase fs-1 mb-3 text-secondary opacity-50"></i>
                                <h6 class="fw-bold text-dark">No projects found</h6>
                                <p class="text-muted small mb-3">No showcase projects match your filter query. Create a new project or clear filters.</p>
                                <a href="<?= App::url('/admin/projects/create') ?>" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-plus me-1"></i> Create Project
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($projects['items'] as $project): 
                        $isActive = ($project['status'] ?? 'draft') === 'active';
                        $isFeatured = !empty($project['isFeatured']);
                    ?>
                        <tr id="project-row-<?= $project['_id'] ?>" class="<?= $isActive ? '' : 'table-light opacity-75' ?>">
                            <td class="ps-4">
                                <?php if (!empty($project['coverImage']['url'])): ?>
                                    <div class="rounded-3 border overflow-hidden shadow-2xs d-flex align-items-center justify-content-center bg-white" style="width: 68px; height: 48px;">
                                        <img src="<?= htmlspecialchars($project['coverImage']['url']) ?>" alt="<?= htmlspecialchars($project['title']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                <?php else: ?>
                                    <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-secondary" style="width: 68px; height: 48px;">
                                        <i class="fa-solid fa-image fs-5 opacity-50"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($project['title']) ?></div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <code class="text-primary bg-light px-2 py-0.5 rounded font-monospace" style="font-size: 0.78rem;">/projects/<?= htmlspecialchars($project['slug']) ?></code>
                                    <?php if (!empty($project['clientName'])): ?>
                                        <span class="text-muted small"><i class="fa-solid fa-user-tag me-1"></i><?= htmlspecialchars($project['clientName']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($project['category']['name'])): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill fw-medium">
                                        <i class="fa-solid fa-tag me-1"></i><?= htmlspecialchars($project['category']['name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border px-2.5 py-1.5 rounded-pill">Uncategorized</span>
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
                            <td>
                                <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                    <input class="form-check-input project-toggle-switch" 
                                           type="checkbox" 
                                           role="switch" 
                                           data-id="<?= $project['_id'] ?>" 
                                           <?= $isActive ? 'checked' : '' ?> 
                                           style="cursor: pointer; width: 2.4em; height: 1.25em;" 
                                           title="Toggle Active / Draft">
                                    <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?> status-badge-<?= $project['_id'] ?>" style="min-width: 74px; text-align: center;">
                                        <?= $isActive ? '<i class="fa-solid fa-check me-1"></i>Active' : '<i class="fa-solid fa-pen-ruler me-1"></i>Draft' ?>
                                    </span>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= App::url('/projects/' . $project['slug']) ?>" target="_blank" class="btn btn-outline-secondary" title="View Public Page">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a href="<?= App::url('/admin/projects/edit/' . $project['_id']) ?>" class="btn btn-outline-primary" title="Edit Project">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="<?= App::url('/admin/projects/delete/' . $project['_id']) ?>" method="POST" class="d-inline delete-project-form">
                                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                        <button type="button" class="btn btn-outline-danger btn-delete-project" title="Delete Project">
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
    
    <!-- Pagination Footer -->
    <?php if ($projects['totalPages'] > 1): ?>
        <div class="card-footer bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Showing page <strong><?= $projects['currentPage'] ?></strong> of <strong><?= $projects['totalPages'] ?></strong> (<?= $projects['total'] ?> total projects)
            </small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= $projects['currentPage'] <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $projects['currentPage'] - 1 ?><?= $search ? '&q='.urlencode($search) : '' ?><?= $status ? '&status='.$status : '' ?><?= !empty($selectedCategory) ? '&category='.$selectedCategory : '' ?>">
                            <i class="fa-solid fa-chevron-left"></i>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $projects['totalPages']; $i++): ?>
                        <li class="page-item <?= $i === $projects['currentPage'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= $search ? '&q='.urlencode($search) : '' ?><?= $status ? '&status='.$status : '' ?><?= !empty($selectedCategory) ? '&category='.$selectedCategory : '' ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $projects['currentPage'] >= $projects['totalPages'] ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $projects['currentPage'] + 1 ?><?= $search ? '&q='.urlencode($search) : '' ?><?= $status ? '&status='.$status : '' ?><?= !empty($selectedCategory) ? '&category='.$selectedCategory : '' ?>">
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = '<?= Csrf::token() ?>';

    // 1. Interactive Project Active/Draft Toggle Switches via AJAX
    const projectSwitches = document.querySelectorAll('.project-toggle-switch');
    projectSwitches.forEach(sw => {
        sw.addEventListener('change', function() {
            const projectId = this.getAttribute('data-id');
            const isChecked = this.checked;
            const row = document.getElementById('project-row-' + projectId);
            const badge = document.querySelector('.status-badge-' + projectId);
            const toggleEl = this;

            if (isChecked) {
                if (row) row.classList.remove('table-light', 'opacity-75');
                if (badge) {
                    badge.className = 'badge bg-success-subtle text-success border border-success-subtle status-badge-' + projectId;
                    badge.innerHTML = '<i class="fa-solid fa-check me-1"></i>Active';
                }
            } else {
                if (row) row.classList.add('table-light', 'opacity-75');
                if (badge) {
                    badge.className = 'badge bg-secondary-subtle text-secondary border border-secondary-subtle status-badge-' + projectId;
                    badge.innerHTML = '<i class="fa-solid fa-pen-ruler me-1"></i>Draft';
                }
            }

            // Update stats cards live
            updateStatsCounts();

            const formData = new FormData();
            formData.append('_csrf_token', csrfToken);

            fetch('<?= App::url("/admin/projects/toggle/") ?>' + projectId, {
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
                        title: data.message || 'Project status updated'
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
                        text: 'Failed to update project status. Please try again.'
                    });
                }
            });
        });
    });

    // Helper to calculate active & draft counts
    function updateStatsCounts() {
        const switches = document.querySelectorAll('.project-toggle-switch');
        let activeCount = 0;
        switches.forEach(s => { if (s.checked) activeCount++; });
        const draftCount = switches.length - activeCount;

        const statActive = document.getElementById('stat-active');
        const statDraft = document.getElementById('stat-draft');
        if (statActive) statActive.textContent = activeCount;
        if (statDraft) statDraft.textContent = draftCount;
    }

    // 2. SweetAlert Delete Confirmation
    const deleteButtons = document.querySelectorAll('.btn-delete-project');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Delete Project?',
                    text: "This project will be permanently removed from your portfolio.",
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
                if (confirm('Are you sure you want to delete this project?')) {
                    form.submit();
                }
            }
        });
    });
});
</script>
